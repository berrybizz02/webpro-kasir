<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Carbon\CarbonPeriod;

class BerandaController extends Controller
{
    public function index()
    {
        $awalGrafik = today()->subDays(6)->startOfDay();
        $omzetHarian = Transaksi::query()
            ->selectRaw('DATE(created_at) as tanggal, SUM(total) as total')
            ->whereBetween('created_at', [$awalGrafik, now()->endOfDay()])
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');
        $grafikPenjualan = collect(CarbonPeriod::create($awalGrafik, today()))
            ->map(function ($tanggal) use ($omzetHarian) {
                $key = $tanggal->toDateString();

                return [
                    'tanggal' => $tanggal->format('d/m'),
                    'total' => (float) ($omzetHarian[$key] ?? 0),
                ];
            });

        return view('backend.beranda.index', [
            'judul' => 'Beranda',
            'jumlahProduk' => Produk::count(),
            'jumlahTransaksi' => Transaksi::count(),
            'totalPenjualan' => Transaksi::sum('total'),
            'grafikPenjualan' => $grafikPenjualan,
            'stokMenipis' => Produk::with('kategori')
                ->whereColumn('stok', '<=', 'stok_minimal')
                ->orderBy('stok')
                ->get(),
        ]);
    }
}
