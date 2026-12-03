<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;

class BerandaController extends Controller
{
    public function index()
    {
        $hariIni = Transaksi::whereDate('created_at', today());

        return view('backend.beranda.index', [
            'judul' => 'Beranda',
            'jumlahProduk' => Produk::count(),
            'transaksiHariIni' => (clone $hariIni)->count(),
            'omzetHariIni' => (clone $hariIni)->sum('total'),
            'stokMenipis' => Produk::with('kategori')
                ->whereColumn('stok', '<=', 'stok_minimal')
                ->orderBy('stok')
                ->get(),
        ]);
    }
}
