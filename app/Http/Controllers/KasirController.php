<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\DetailTransaksi;
use App\Models\Produk;
use App\Models\StockMovement;
use App\Models\Transaksi;
use App\Services\InvoiceService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Frontend kasir (POS).
 */
class KasirController extends Controller
{
    public function index()
    {
        return view('kasir.index', [
            'judul' => 'Kasir',
            'produk' => Produk::with('kategori')->where('stok', '>', 0)->orderBy('nama_produk')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:produk,id',
            'items.*.qty' => 'required|integer|min:1',
            'metode_bayar' => 'required|in:' . implode(',', array_keys(config('kasir.metode_bayar'))),
            'bayar' => 'required|numeric|min:0',
            'nama_pelanggan' => 'nullable|string|max:100',
            'no_hp' => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
        ]);

        $transaksi = DB::transaction(function () use ($data) {
            $total = 0;
            $baris = [];
            $pergerakanStok = [];

            foreach ($data['items'] as $item) {
                $produk = Produk::lockForUpdate()->find($item['produk_id']);

                if ($produk->stok < $item['qty']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$produk->nama_produk} tidak cukup (sisa {$produk->stok})",
                    ]);
                }

                $subtotal = $produk->harga_jual * $item['qty'];
                $total += $subtotal;

                $baris[] = [
                    'produk_id' => $produk->id,
                    'nama_produk' => $produk->nama_produk,
                    'qty' => $item['qty'],
                    'harga' => $produk->harga_jual,
                    'harga_beli' => $produk->harga_beli, // snapshot modal untuk laporan laba rugi
                    'subtotal' => $subtotal,
                ];

                $stokSebelum = $produk->stok;
                $produk->decrement('stok', $item['qty']);
                $pergerakanStok[] = [
                    'produk' => $produk,
                    'qty' => $item['qty'],
                    'stok_sebelum' => $stokSebelum,
                ];
            }

            // non-tunai (transfer/QRIS/e-wallet) dibayar pas sesuai total, tanpa kembalian
            $bayar = $data['metode_bayar'] === 'tunai' ? (float) $data['bayar'] : (float) $total;

            if ($bayar < $total) {
                throw ValidationException::withMessages(['bayar' => 'Uang bayar kurang dari total']);
            }

            $transaksi = Transaksi::create([
                'kode_transaksi' => 'TRX' . now()->format('YmdHis') . random_int(10, 99),
                'user_id' => auth()->id(),
                'nama_pelanggan' => $data['nama_pelanggan'] ?? null,
                'no_hp' => $data['no_hp'] ?? null,
                'total' => $total,
                'bayar' => $bayar,
                'kembalian' => $bayar - $total,
                'metode_bayar' => $data['metode_bayar'],
            ]);

            foreach ($pergerakanStok as $pergerakan) {
                StockMovement::record(
                    $pergerakan['produk'],
                    'keluar',
                    $pergerakan['qty'],
                    $pergerakan['stok_sebelum'],
                    $pergerakan['stok_sebelum'] - $pergerakan['qty'],
                    'penjualan',
                    'Penjualan ' . $transaksi->kode_transaksi,
                    $transaksi->id,
                    auth()->id()
                );
            }

            foreach ($baris as $b) {
                DetailTransaksi::create($b + ['transaksi_id' => $transaksi->id]);
            }

            return $transaksi;
        });

        ActivityLog::catat(
            'transaksi',
            "Transaksi {$transaksi->kode_transaksi}, total Rp " . number_format($transaksi->total, 0, ',', '.') . ", metode {$transaksi->metode_bayar}"
        );

        // Invoice & WhatsApp dijalankan SETELAH transaksi tersimpan. Jika gagal (mis. paket PDF
        // belum terpasang atau API WA error), penjualan tetap sah dan tidak dibatalkan.
        $invoiceUrl = null;
        $waStatus = null;
        $waLink = null;
        $waPesan = null;

        try {
            app(InvoiceService::class)->generate($transaksi);
            $invoiceUrl = route('kasir.invoice', $transaksi->id);

            $kirimOtomatis = config('whatsapp.auto_kirim') || config('whatsapp.driver') !== 'fonnte';
            if ($transaksi->no_hp && $kirimOtomatis) {
                $log = app(WhatsAppService::class)->kirimInvoice($transaksi, $transaksi->no_hp, auth()->id());
                $waStatus = $log->status;
                $waLink = $log->status === 'manual' ? $log->respons : null;
                $waPesan = $log->pesan;
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json([
            'message' => 'Transaksi berhasil',
            'id' => $transaksi->id,
            'kode' => $transaksi->kode_transaksi,
            'kembalian' => $transaksi->kembalian,
            'struk_url' => route('kasir.struk', $transaksi->id),
            'invoice_url' => $invoiceUrl,
            'wa_status' => $waStatus,
            'wa_link' => $waLink,
            'wa_pesan' => $waPesan,
        ]);
    }

    public function struk(string $id)
    {
        return view('kasir.struk', [
            'trx' => Transaksi::with(['user', 'detail'])->findOrFail($id),
        ]);
    }
}