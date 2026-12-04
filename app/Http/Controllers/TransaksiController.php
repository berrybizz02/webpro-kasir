<?php

namespace App\Http\Controllers;

use App\Models\Produk;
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
                Produk::where('id', $d->produk_id)->increment('stok', $d->qty);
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
            ->values();
        $totalOmzet = $transaksi->sum('total');
        $filename = "laporan-transaksi-{$tanggalAwal}-{$tanggalAkhir}.csv";

        return response()->streamDownload(function () use ($transaksi, $rincianProduk, $totalOmzet, $tanggalAwal, $tanggalAkhir) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBFsep=;\r\n");

            $writeRow = function (array $row) use ($output) {
                $safeRow = array_map(function ($value) {
                    if (is_string($value) && preg_match('/^[=+\-@\t\r]/', $value)) {
                        return "'".$value;
                    }

                    return $value;
                }, $row);

                fputcsv($output, $safeRow, ';', '"', '\\');
            };

            $writeRow(['LAPORAN TRANSAKSI']);
            $writeRow(['Periode', $tanggalAwal.' s/d '.$tanggalAkhir]);
            $writeRow([]);
            $writeRow(['RINGKASAN']);
            $writeRow(['Jumlah transaksi', $transaksi->count()]);
            $writeRow(['Total omzet (Rp)', (int) $totalOmzet]);
            $writeRow([]);
            $writeRow(['DATA TRANSAKSI']);
            $writeRow(['No', 'Kode transaksi', 'Tanggal', 'Kasir', 'Total (Rp)']);

            foreach ($transaksi as $index => $row) {
                $writeRow([
                    $index + 1,
                    $row->kode_transaksi,
                    $row->created_at->format('Y-m-d H:i:s'),
                    $row->user->nama,
                    (int) $row->total,
                ]);
            }

            $writeRow([]);
            $writeRow(['RINCIAN PRODUK TERJUAL']);
            $writeRow(['No', 'Nama produk', 'Jumlah terjual', 'Total penjualan (Rp)']);

            foreach ($rincianProduk as $index => $produk) {
                $writeRow([
                    $index + 1,
                    $produk['nama_produk'],
                    $produk['qty'],
                    (int) $produk['subtotal'],
                ]);
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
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
