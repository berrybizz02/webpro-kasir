<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TransaksiExport implements WithMultipleSheets
{
    public function __construct(
        private string $tanggalAwal,
        private string $tanggalAkhir,
        private int $jumlahTransaksi,
        private float $totalOmzet,
        private array $transaksi,
        private array $rincianProduk
    ) {}

    public function sheets(): array
    {
        return [
            new ArraySheet('Ringkasan', ['Keterangan', 'Nilai'], [
                ['Periode', $this->tanggalAwal.' s/d '.$this->tanggalAkhir],
                ['Jumlah transaksi', $this->jumlahTransaksi],
                ['Total omzet (Rp)', $this->totalOmzet],
            ]),
            new ArraySheet('Transaksi', ['No', 'Kode transaksi', 'Tanggal', 'Kasir', 'Total (Rp)'], $this->transaksi),
            new ArraySheet('Produk Terjual', ['No', 'Nama produk', 'Jumlah terjual', 'Total penjualan (Rp)'], $this->rincianProduk),
        ];
    }
}
