<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\StockMovement;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        DB::transaction(function () use ($id) {
            $transaksi = Transaksi::with('detail')->findOrFail($id);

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
                    'Pengembalian stok untuk transaksi ' . $transaksi->kode_transaksi,
                    $transaksi->id,
                    auth()->id()
                );
            }

            $transaksi->delete(); // detail ikut terhapus (cascade)
        });

        return redirect()->route('backend.transaksi.index')
            ->with('success', 'Transaksi dihapus dan stok dikembalikan');
    }

    public function formLaporan()
    {
        return view('backend.transaksi.form', ['judul' => 'Laporan Transaksi']);
    }

    public function cetakLaporan(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ]);

        $transaksi = Transaksi::with('user')
            ->whereDate('created_at', '>=', $request->tanggal_awal)
            ->whereDate('created_at', '<=', $request->tanggal_akhir)
            ->orderBy('created_at')
            ->get();

        return view('backend.transaksi.cetak', [
            'judul' => 'Laporan Transaksi',
            'tanggalAwal' => $request->tanggal_awal,
            'tanggalAkhir' => $request->tanggal_akhir,
            'cetak' => $transaksi,
        ]);
    }
}
