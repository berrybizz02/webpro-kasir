<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // data pelanggan + lokasi file invoice pada transaksi
        Schema::table('transaksi', function (Blueprint $table) {
            $table->string('nama_pelanggan')->nullable()->after('user_id');
            $table->string('no_hp', 20)->nullable()->after('nama_pelanggan');
            $table->string('invoice_path')->nullable()->after('kembalian');
        });

        // snapshot harga beli saat transaksi (dasar hitung modal & laba rugi)
        Schema::table('detail_transaksi', function (Blueprint $table) {
            $table->double('harga_beli')->default(0)->after('harga');
        });

        // isi harga_beli untuk transaksi lama dari harga beli produk saat ini
        DB::table('detail_transaksi')->update([
            'harga_beli' => DB::raw('COALESCE((SELECT produk.harga_beli FROM produk WHERE produk.id = detail_transaksi.produk_id), 0)'),
        ]);
    }

    public function down(): void
    {
        Schema::table('detail_transaksi', function (Blueprint $table) {
            $table->dropColumn('harga_beli');
        });
        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropColumn(['nama_pelanggan', 'no_hp', 'invoice_path']);
        });
    }
};
