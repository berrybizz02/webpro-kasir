<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PenjualanExport implements WithMultipleSheets
{
    public function __construct(private array $data)
    {
    }

    public function sheets(): array
    {
        $d = $this->data;

        $transaksi = array_map(fn ($t) => [
            $t['kode'], $t['waktu'], $t['kasir'], $t['pelanggan'], $t['metode'], $t['total'], $t['modal'], $t['untung'],
        ], $d['daftar']);

        $terlaris = [];
        foreach ($d['terlaris'] as $i => $p) {
            $terlaris[] = [$i + 1, $p['produk'], $p['qty'], $p['pendapatan'], $p['untung']];
        }

        $periode = array_map(fn ($s) => [
            $s['label'], $s['jumlah_transaksi'], $s['pendapatan'], $s['modal'], $s['untung'], $s['margin'],
        ], $d['seri']);

        $r = $d['ringkasan'];
        $ringkasan = [
            ['Laporan', $d['judul']],
            ['Jumlah transaksi', $r['jumlah_transaksi']],
            ['Item terjual', $r['item_terjual']],
            ['Total penjualan', $r['pendapatan']],
            ['Total modal', $r['modal']],
            ['Estimasi keuntungan', $r['untung']],
            ['Margin (%)', $r['margin']],
        ];

        return [
            new ArraySheet('Ringkasan', ['Keterangan', 'Nilai'], $ringkasan),
            new ArraySheet('Transaksi', ['Kode', 'Waktu', 'Kasir', 'Pelanggan', 'Metode', 'Total', 'Modal', 'Untung'], $transaksi),
            new ArraySheet('Produk Terlaris', ['No', 'Produk', 'Qty Terjual', 'Pendapatan', 'Untung'], $terlaris),
            new ArraySheet('Per Periode', ['Periode', 'Jml Transaksi', 'Pendapatan', 'Modal', 'Untung', 'Margin (%)'], $periode),
        ];
    }
}
