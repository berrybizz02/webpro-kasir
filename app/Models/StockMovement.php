<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $table = 'stock_movements';

    protected $guarded = ['id'];

    public static function record(
        Produk $produk,
        string $jenis,
        int $qty,
        int $stokSebelum,
        int $stokSesudah,
        string $sumber,
        ?string $catatan = null,
        ?int $referensiId = null,
        ?int $userId = null
    ): self {
        return static::create([
            'produk_id' => $produk->id,
            'produk_kode' => $produk->kode,
            'nama_produk' => $produk->nama_produk,
            'jenis' => $jenis,
            'qty' => $qty,
            'stok_sebelum' => $stokSebelum,
            'stok_sesudah' => $stokSesudah,
            'sumber' => $sumber,
            'catatan' => $catatan,
            'referensi_id' => $referensiId,
            'user_id' => $userId,
        ]);
    }
}
