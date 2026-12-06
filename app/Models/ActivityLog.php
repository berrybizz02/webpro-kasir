<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Throwable;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = ['user_id', 'aktivitas', 'keterangan', 'ip_address'];

    public const JENIS = [
        'login'           => ['Login', 'success'],
        'logout'          => ['Logout', 'secondary'],
        'login_gagal'     => ['Login Gagal', 'danger'],
        'tambah_produk'   => ['Tambah Produk', 'primary'],
        'ubah_produk'     => ['Ubah Produk', 'warning'],
        'hapus_produk'    => ['Hapus Produk', 'danger'],
        'ubah_stok'       => ['Ubah Stok', 'info'],
        'transaksi'       => ['Transaksi', 'success'],
        'hapus_transaksi' => ['Hapus Transaksi', 'danger'],
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function catat(string $aktivitas, ?string $keterangan = null, $userId = 'auto'): void
    {
        try {
            static::create([
                'user_id'    => $userId === 'auto' ? auth()->id() : $userId,
                'aktivitas'  => $aktivitas,
                'keterangan' => $keterangan,
                'ip_address' => request()->ip(),
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }
}