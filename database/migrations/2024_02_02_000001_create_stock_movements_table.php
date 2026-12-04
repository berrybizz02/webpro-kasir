<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produk_id')->nullable();
            $table->string('produk_kode', 50);
            $table->string('nama_produk');
            $table->string('jenis', 10);
            $table->unsignedInteger('qty');
            $table->unsignedInteger('stok_sebelum');
            $table->unsignedInteger('stok_sesudah');
            $table->string('sumber', 30);
            $table->text('catatan')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('referensi_id')->nullable();
            $table->timestamps();

            $table->foreign('produk_id')->references('id')->on('produk')->nullOnDelete();
            $table->foreign('user_id')->references('id')->on('user')->nullOnDelete();
            $table->index(['created_at', 'id']);
            $table->index(['produk_id', 'created_at']);
        });

        $now = now();
        $stokAwal = DB::table('produk')->where('stok', '>', 0)->get();

        foreach ($stokAwal as $produk) {
            DB::table('stock_movements')->insert([
                'produk_id' => $produk->id,
                'produk_kode' => $produk->kode,
                'nama_produk' => $produk->nama_produk,
                'jenis' => 'masuk',
                'qty' => $produk->stok,
                'stok_sebelum' => 0,
                'stok_sesudah' => $produk->stok,
                'sumber' => 'stok_awal',
                'catatan' => 'Saldo stok saat fitur manajemen stok diaktifkan',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
