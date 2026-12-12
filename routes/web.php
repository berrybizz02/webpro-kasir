<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LabaRugiController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\LaporanStokController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\SuperAdminOnly;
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
    Route::get('invoice/{id}', [InvoiceController::class, 'lihat'])->name('kasir.invoice');
});

// Backend admin (khusus admin)
Route::middleware(['auth', AdminOnly::class])->prefix('backend')->group(function () {
    Route::get('beranda', [BerandaController::class, 'index'])->name('backend.beranda');
    Route::view('tentang', 'backend.tentang.index', ['judul' => 'Profil Aplikasi'])
        ->name('backend.tentang');

    Route::resource('kategori', KategoriController::class)->names('backend.kategori');
    Route::resource('supplier', SupplierController::class)->names('backend.supplier');
    Route::resource('produk', ProdukController::class)->names('backend.produk');
    Route::get('stok', [StockController::class, 'index'])->name('backend.stok.index');
    Route::post('stok', [StockController::class, 'store'])->name('backend.stok.store');

    // laporan transaksi (cetak per tanggal)
    Route::get('laporan/transaksi', [TransaksiController::class, 'formLaporan'])->name('backend.laporan.form');
    Route::post('laporan/transaksi', [TransaksiController::class, 'cetakLaporan'])->name('backend.laporan.cetak');
    Route::post('laporan/transaksi/export', [TransaksiController::class, 'exportLaporan'])->name('backend.laporan.export');

    // laporan penjualan (harian/bulanan, terlaris, grafik, export)
    Route::get('laporan/penjualan', [LaporanPenjualanController::class, 'index'])->name('backend.laporan.penjualan');
    Route::get('laporan/penjualan/pdf', [LaporanPenjualanController::class, 'pdf'])->name('backend.laporan.penjualan.pdf');
    Route::get('laporan/penjualan/excel', [LaporanPenjualanController::class, 'excel'])->name('backend.laporan.penjualan.excel');
    Route::get('laporan/stok', [LaporanStokController::class, 'index'])->name('backend.laporan.stok');
    Route::get('laporan/stok/pdf', [LaporanStokController::class, 'pdf'])->name('backend.laporan.stok.pdf');
    Route::get('laporan/stok/excel', [LaporanStokController::class, 'excel'])->name('backend.laporan.stok.excel');

    // laporan laba rugi
    Route::get('laporan/laba-rugi', [LabaRugiController::class, 'index'])->name('backend.laporan.labarugi');

    // invoice PDF + WhatsApp
    Route::get('invoice/{id}/unduh', [InvoiceController::class, 'unduh'])->name('backend.invoice.unduh');
    Route::post('invoice/{id}/kirim', [InvoiceController::class, 'kirim'])->name('backend.invoice.kirim');
    Route::get('riwayat-wa', [InvoiceController::class, 'riwayat'])->name('backend.riwayatwa');

    // khusus Super Admin: kelola pengguna + activity log
    Route::middleware(SuperAdminOnly::class)->group(function () {
        Route::resource('pengguna', UserController::class)->names('backend.pengguna');
        Route::get('activity-log', [ActivityLogController::class, 'index'])->name('backend.activitylog');
        Route::get('backup', [BackupController::class, 'index'])->name('backend.backup');
        Route::get('backup/download', [BackupController::class, 'download'])->name('backend.backup.download');
        Route::post('backup/restore', [BackupController::class, 'restore'])->name('backend.backup.restore');
    });

    Route::resource('transaksi', TransaksiController::class)
        ->only(['index', 'show', 'destroy'])
        ->names('backend.transaksi');
});
