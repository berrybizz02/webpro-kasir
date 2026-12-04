<?php

namespace App\Services;

use App\Models\DetailTransaksi;
use Carbon\Carbon;

/** Mengambil baris item penjualan dari database dalam satu rentang waktu. */
class LaporanService
{
    public function rows(Carbon $dari, Carbon $sampai): array
    {
        return DetailTransaksi::query()
            ->join('transaksi', 'transaksi.id', '=', 'detail_transaksi.transaksi_id')
            ->whereBetween('transaksi.created_at', [$dari, $sampai])
            ->orderBy('transaksi.created_at')
            ->get([
                'detail_transaksi.transaksi_id',
                'detail_transaksi.produk_id',
                'detail_transaksi.nama_produk',
                'detail_transaksi.qty',
                'detail_transaksi.harga',
                'detail_transaksi.harga_beli',
                'detail_transaksi.subtotal',
                'transaksi.created_at as tanggal',
            ])
            ->map(fn ($d) => [
                'trx_id' => (int) $d->transaksi_id,
                'tanggal' => (string) $d->tanggal,
                'produk_id' => (int) $d->produk_id,
                'nama_produk' => $d->nama_produk,
                'qty' => (int) $d->qty,
                'harga' => (float) $d->harga,
                'harga_beli' => (float) $d->harga_beli,
                'subtotal' => (float) $d->subtotal,
            ])
            ->all();
    }
}
