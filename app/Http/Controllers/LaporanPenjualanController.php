<?php

namespace App\Http\Controllers;

use App\Exports\PenjualanExport;
use App\Models\Transaksi;
use App\Services\LaporanHitung;
use App\Services\LaporanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Laporan penjualan harian / bulanan, produk terlaris, grafik keuntungan, export PDF & Excel.
 */
class LaporanPenjualanController extends Controller
{
    public function index(Request $request)
    {
        return view('backend.laporan.penjualan', $this->kumpul($request));
    }

    public function pdf(Request $request)
    {
        $data = $this->kumpul($request);

        return Pdf::loadView('backend.laporan.penjualan_pdf', $data)
            ->setPaper('a4')
            ->download('laporan-penjualan-' . $data['jenis'] . '-' . now()->format('Ymd-His') . '.pdf');
    }

    public function excel(Request $request)
    {
        $data = $this->kumpul($request);

        return Excel::download(new PenjualanExport($data), 'laporan-penjualan-' . $data['jenis'] . '-' . now()->format('Ymd-His') . '.xlsx');
    }

    private function kumpul(Request $request): array
    {
        $request->validate([
            'jenis' => 'nullable|in:harian,bulanan',
            'tanggal' => 'nullable|date',
            'bulan' => 'nullable|date_format:Y-m',
        ]);

        $jenis = $request->input('jenis') === 'bulanan' ? 'bulanan' : 'harian';
        $tanggal = $request->input('tanggal', today()->toDateString());
        $bulan = $request->input('bulan', now()->format('Y-m'));

        if ($jenis === 'harian') {
            $dari = Carbon::parse($tanggal)->startOfDay();
            $sampai = Carbon::parse($tanggal)->endOfDay();
            $judul = 'Laporan Penjualan Harian - ' . $dari->format('d/m/Y');
            $format = 'H';
            $keys = [];
        } else {
            $dari = Carbon::createFromFormat('Y-m-d', $bulan . '-01')->startOfMonth();
            $sampai = $dari->copy()->endOfMonth();
            $judul = 'Laporan Penjualan Bulanan - ' . $dari->copy()->locale('id')->translatedFormat('F Y');
            $format = 'Y-m-d';
            $keys = [];
            for ($d = $dari->copy(); $d->lte($sampai); $d->addDay()) {
                $keys[] = $d->format('Y-m-d');
            }
        }

        $rows = app(LaporanService::class)->rows($dari, $sampai);

        // modal per transaksi
        $modalTrx = [];
        foreach ($rows as $r) {
            $modalTrx[$r['trx_id']] = ($modalTrx[$r['trx_id']] ?? 0) + $r['qty'] * $r['harga_beli'];
        }

        $daftar = Transaksi::with('user')
            ->whereBetween('created_at', [$dari, $sampai])
            ->orderBy('created_at')
            ->get()
            ->map(function ($t) use ($modalTrx) {
                $modal = $modalTrx[$t->id] ?? 0;

                return [
                    'kode' => $t->kode_transaksi,
                    'waktu' => $t->created_at->format('d/m/Y H:i'),
                    'kasir' => $t->user->nama ?? '-',
                    'pelanggan' => $t->nama_pelanggan ?: '-',
                    'metode' => config('kasir.metode_bayar.' . $t->metode_bayar, $t->metode_bayar),
                    'total' => (float) $t->total,
                    'modal' => (float) $modal,
                    'untung' => (float) $t->total - $modal,
                ];
            })->all();

        return [
            'jenis' => $jenis,
            'tanggal' => $tanggal,
            'bulan' => $bulan,
            'judul' => $judul,
            'ringkasan' => LaporanHitung::ringkasan($rows),
            'terlaris' => LaporanHitung::terlaris($rows, 10),
            'seri' => LaporanHitung::seri($rows, $format, $keys),
            'daftar' => $daftar,
        ];
    }
}
