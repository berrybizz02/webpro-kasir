<?php

namespace App\Http\Controllers;

use App\Exports\TransaksiExport;
use App\Models\ActivityLog;
use App\Models\Produk;
use App\Models\StockMovement;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Backend (admin): lihat riwayat, detail, hapus (stok dikembalikan), dan laporan.
 * Pembuatan transaksi dilakukan lewat halaman kasir (KasirController).
 */
class TransaksiController extends Controller
{
    public function index()
    {
        return view('backend.transaksi.index', [
            'judul' => 'Data Transaksi',
            'index' => Transaksi::with('user')->orderBy('created_at', 'desc')->get(),
        ]);
    }

    public function show(string $id)
    {
        return view('backend.transaksi.show', [
            'judul' => 'Detail Transaksi',
            'show' => Transaksi::with(['user', 'detail'])->findOrFail($id),
        ]);
    }

    public function destroy(string $id)
    {
        $kode = null;
        $total = 0;

        DB::transaction(function () use ($id, &$kode, &$total) {
            $transaksi = Transaksi::with('detail')->findOrFail($id);
            $kode = $transaksi->kode_transaksi;
            $total = $transaksi->total;

            // kembalikan stok
            foreach ($transaksi->detail as $d) {
                $produk = Produk::lockForUpdate()->findOrFail($d->produk_id);
                $stokSebelum = $produk->stok;
                $produk->increment('stok', $d->qty);
                StockMovement::record(
                    $produk,
                    'masuk',
                    $d->qty,
                    $stokSebelum,
                    $stokSebelum + $d->qty,
                    'pembatalan',
                    'Pengembalian stok untuk transaksi '.$transaksi->kode_transaksi,
                    $transaksi->id,
                    auth()->id()
                );
            }

            $transaksi->delete(); // detail ikut terhapus (cascade)
        });

        ActivityLog::catat('hapus_transaksi', "Menghapus transaksi {$kode} (total Rp " . number_format($total, 0, ',', '.') . ') dan mengembalikan stok');

        return redirect()->route('backend.transaksi.index')
            ->with('success', 'Transaksi dihapus dan stok dikembalikan');
    }

    public function formLaporan()
    {
        return view('backend.transaksi.form', ['judul' => 'Laporan Transaksi']);
    }

    public function cetakLaporan(Request $request)
    {
        [$tanggalAwal, $tanggalAkhir] = $this->validasiPeriode($request);

        $transaksi = Transaksi::with('user')
            ->whereDate('created_at', '>=', $tanggalAwal)
            ->whereDate('created_at', '<=', $tanggalAkhir)
            ->orderBy('created_at')
            ->get();

        return view('backend.transaksi.cetak', [
            'judul' => 'Laporan Transaksi',
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'cetak' => $transaksi,
        ]);
    }

    public function exportLaporan(Request $request)
    {
        [$tanggalAwal, $tanggalAkhir] = $this->validasiPeriode($request);
        $protectText = static function (string $value): string {
            return preg_match('/^[\s]*[=+\-@]/u', $value) ? "'".$value : $value;
        };

        $transaksi = Transaksi::with(['user', 'detail'])
            ->whereDate('created_at', '>=', $tanggalAwal)
            ->whereDate('created_at', '<=', $tanggalAkhir)
            ->orderBy('created_at')
            ->get();
        $rincianProduk = $transaksi->flatMap(fn ($row) => $row->detail)
            ->groupBy('nama_produk')
            ->map(fn ($detail, $nama) => [
                'nama_produk' => $nama,
                'qty' => $detail->sum('qty'),
                'subtotal' => $detail->sum('subtotal'),
            ])
            ->sortBy('nama_produk')
            ->values()
            ->map(fn ($produk, $index) => [
                $index + 1,
                $protectText($produk['nama_produk']),
                $produk['qty'],
                (float) $produk['subtotal'],
            ])
            ->all();
        $daftarTransaksi = $transaksi->values()
            ->map(fn ($row, $index) => [
                $index + 1,
                $protectText($row->kode_transaksi),
                $row->created_at->format('Y-m-d H:i:s'),
                $protectText($row->user->nama),
                (float) $row->total,
            ])
            ->all();

        return Excel::download(
            new TransaksiExport(
                $tanggalAwal,
                $tanggalAkhir,
                $transaksi->count(),
                (float) $transaksi->sum('total'),
                $daftarTransaksi,
                $rincianProduk
            ),
            "laporan-transaksi-{$tanggalAwal}-sampai-{$tanggalAkhir}.xlsx"
        );
    }

    private function validasiPeriode(Request $request): array
    {
        $data = $request->validate([
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ]);

        return [$data['tanggal_awal'], $data['tanggal_akhir']];
    }
}