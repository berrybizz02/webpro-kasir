<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransaksiController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

// Auth
Route::get('login', [LoginController::class, 'login'])->name('login');
Route::post('login', [LoginController::class, 'authenticate'])->name('login.proses');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Frontend kasir (admin & kasir)
Route::middleware('auth')->prefix('kasir')->group(function () {
    Route::get('/', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('transaksi', [KasirController::class, 'store'])->name('kasir.store');
    Route::get('struk/{id}', [KasirController::class, 'struk'])->name('kasir.struk');
});

// Backend admin (khusus admin)
Route::middleware(['auth', AdminOnly::class])->prefix('backend')->group(function () {
    Route::get('beranda', [BerandaController::class, 'index'])->name('backend.beranda');
    Route::view('tentang', 'backend.tentang.index', ['judul' => 'Profil Aplikasi'])
        ->name('backend.tentang');

    Route::resource('kategori', KategoriController::class)->names('backend.kategori');
    Route::resource('supplier', SupplierController::class)->names('backend.supplier');
    Route::resource('produk', ProdukController::class)->names('backend.produk');

    // laporan transaksi (didefinisikan sebelum resource agar tidak bentrok dengan {transaksi})
    Route::get('laporan/transaksi', [TransaksiController::class, 'formLaporan'])->name('backend.laporan.form');
    Route::post('laporan/transaksi', [TransaksiController::class, 'cetakLaporan'])->name('backend.laporan.cetak');
    Route::post('laporan/transaksi/export', [TransaksiController::class, 'exportLaporan'])->name('backend.laporan.export');

    Route::resource('transaksi', TransaksiController::class)
        ->only(['index', 'show', 'destroy'])
        ->names('backend.transaksi');
});
