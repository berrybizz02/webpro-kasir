<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatWa extends Model
{
    protected $table = 'riwayat_wa';
    protected $guarded = ['id'];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
