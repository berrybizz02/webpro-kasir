<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_wa', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaksi_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('no_invoice');
            $table->string('nama_pelanggan')->nullable();
            $table->string('no_tujuan', 20);
            $table->string('driver', 20);             // fonnte / manual
            $table->string('status', 20);             // terkirim / gagal / manual
            $table->text('pesan');
            $table->text('respons')->nullable();      // balasan API, atau link wa.me untuk mode manual
            $table->timestamps();

            // riwayat tetap tersimpan walau transaksinya dihapus
            $table->foreign('transaksi_id')->references('id')->on('transaksi')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_wa');
    }
};
