<?php

namespace App\Services;

/**
 * Perhitungan laporan murni (tanpa database) agar mudah diuji.
 *
 * Setiap baris ($rows) adalah satu item penjualan:
 * [trx_id, tanggal (Y-m-d H:i:s), produk_id, nama_produk, qty, harga, harga_beli, subtotal]
 */
class LaporanHitung
{
    public static function ringkasan(array $rows): array
    {
        $trx = [];
        $pendapatan = 0.0;
        $modal = 0.0;
        $qty = 0;

        foreach ($rows as $r) {
            $trx[$r['trx_id']] = true;
            $pendapatan += $r['subtotal'];
            $modal += $r['qty'] * ($r['harga_beli'] ?? 0);
            $qty += $r['qty'];
        }

        return self::bentuk(count($trx), $qty, $pendapatan, $modal);
    }

    /** Produk terlaris berdasarkan jumlah terjual. */
    public static function terlaris(array $rows, int $limit = 10): array
    {
        $by = [];
        foreach ($rows as $r) {
            $id = $r['produk_id'];
            $by[$id] ??= ['produk' => $r['nama_produk'], 'qty' => 0, 'pendapatan' => 0.0, 'untung' => 0.0];
            $by[$id]['qty'] += $r['qty'];
            $by[$id]['pendapatan'] += $r['subtotal'];
            $by[$id]['untung'] += $r['subtotal'] - $r['qty'] * ($r['harga_beli'] ?? 0);
        }

        $list = array_values($by);
        usort($list, fn ($a, $b) => [$b['qty'], $b['pendapatan']] <=> [$a['qty'], $a['pendapatan']]);

        return array_slice($list, 0, $limit);
    }

    /**
     * Rekap per periode. $format = format date() untuk kunci periode:
     * 'H' per jam, 'Y-m-d' harian, 'Y-m' bulanan, 'Y' tahunan.
     * $keys = daftar periode yang harus selalu muncul (diisi nol jika tidak ada penjualan).
     */
    public static function seri(array $rows, string $format, array $keys = []): array
    {
        $by = [];
        foreach ($keys as $k) {
            $by[$k] = ['trx' => [], 'qty' => 0, 'pendapatan' => 0.0, 'modal' => 0.0];
        }

        foreach ($rows as $r) {
            $k = date($format, strtotime($r['tanggal']));
            $by[$k] ??= ['trx' => [], 'qty' => 0, 'pendapatan' => 0.0, 'modal' => 0.0];
            $by[$k]['trx'][$r['trx_id']] = true;
            $by[$k]['qty'] += $r['qty'];
            $by[$k]['pendapatan'] += $r['subtotal'];
            $by[$k]['modal'] += $r['qty'] * ($r['harga_beli'] ?? 0);
        }

        ksort($by);

        $out = [];
        foreach ($by as $k => $v) {
            $out[] = ['periode' => (string) $k, 'label' => self::label((string) $k, $format)]
                + self::bentuk(count($v['trx']), $v['qty'], $v['pendapatan'], $v['modal']);
        }

        return $out;
    }

    public static function label(string $key, string $format): string
    {
        switch ($format) {
            case 'H':
                return $key . ':00';
            case 'Y-m-d':
                return date('d/m/Y', strtotime($key));
            case 'Y-m':
                return date('m/Y', strtotime($key . '-01'));
            default:
                return $key;
        }
    }

    private static function bentuk(int $jumlahTrx, int $qty, float $pendapatan, float $modal): array
    {
        $untung = $pendapatan - $modal;

        return [
            'jumlah_transaksi' => $jumlahTrx,
            'item_terjual' => $qty,
            'pendapatan' => $pendapatan,
            'modal' => $modal,
            'untung' => $untung,
            'margin' => $pendapatan > 0 ? round($untung / $pendapatan * 100, 1) : 0.0,
        ];
    }
}
