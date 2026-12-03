<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Produk;
use App\Models\Transaksi;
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
            'bayar' => 'required|numeric|min:0',
        ]);

        $transaksi = DB::transaction(function () use ($data) {
            $total = 0;
            $baris = [];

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
                    'subtotal' => $subtotal,
                ];

                $produk->decrement('stok', $item['qty']);
            }

            if ($data['bayar'] < $total) {
                throw ValidationException::withMessages(['bayar' => 'Uang bayar kurang dari total']);
            }

            $transaksi = Transaksi::create([
                'kode_transaksi' => 'TRX' . now()->format('YmdHis') . random_int(10, 99),
                'user_id' => auth()->id(),
                'total' => $total,
                'bayar' => $data['bayar'],
                'kembalian' => $data['bayar'] - $total,
            ]);

            foreach ($baris as $b) {
                DetailTransaksi::create($b + ['transaksi_id' => $transaksi->id]);
            }

            return $transaksi;
        });

        return response()->json([
            'message' => 'Transaksi berhasil',
            'id' => $transaksi->id,
            'kode' => $transaksi->kode_transaksi,
            'kembalian' => $transaksi->kembalian,
            'struk_url' => route('kasir.struk', $transaksi->id),
        ]);
    }

    public function struk(string $id)
    {
        return view('kasir.struk', [
            'trx' => Transaksi::with(['user', 'detail'])->findOrFail($id),
        ]);
    }
}
