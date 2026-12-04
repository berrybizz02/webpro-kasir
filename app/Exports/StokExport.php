<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class StokExport implements WithMultipleSheets
{
    public function __construct(private array $data)
    {
    }

    public function sheets(): array
    {
        $produkRows = $this->data['produk']->map(fn ($item) => [
            $item->kode,
            $item->nama_produk,
            $item->kategori->nama_kategori ?? '-',
            $item->stok,
            $item->stok_minimal,
            $item->stok <= $item->stok_minimal ? 'Hampir habis' : 'Tersedia',
        ])->all();

        $hampirHabisRows = $this->data['hampirHabis']->map(fn ($item) => [
            $item->kode,
            $item->nama_produk,
            $item->kategori->nama_kategori ?? '-',
            $item->stok,
            $item->stok_minimal,
        ])->all();

        $stokTerbanyakRows = $this->data['stokTerbanyak']->values()->map(fn ($item, $index) => [
            $index + 1,
            $item->kode,
            $item->nama_produk,
            $item->kategori->nama_kategori ?? '-',
            $item->stok,
        ])->all();

        $riwayatRows = $this->data['riwayat']->map(fn ($item) => [
            $item->created_at->format('d/m/Y H:i'),
            $item->produk_kode,
            $item->nama_produk,
            ucfirst($item->jenis),
            $item->qty,
            $item->stok_sebelum,
            $item->stok_sesudah,
            $item->sumber,
            $item->catatan ?? '',
        ])->all();

        return [
            new ArraySheet('Ringkasan', ['Keterangan', 'Nilai'], [
                ['Laporan', $this->data['judul']],
                ['Jumlah produk', $this->data['totalProduk']],
                ['Total unit stok', $this->data['totalStok']],
                ['Produk hampir habis', $this->data['jumlahHampirHabis']],
                ['Riwayat dari', $this->data['dari'] ?: 'Semua tanggal'],
                ['Riwayat sampai', $this->data['sampai'] ?: 'Semua tanggal'],
            ]),
            new ArraySheet('Daftar Stok', ['Kode', 'Produk', 'Kategori', 'Stok', 'Stok Minimal', 'Status'], $produkRows),
            new ArraySheet('Hampir Habis', ['Kode', 'Produk', 'Kategori', 'Stok', 'Stok Minimal'], $hampirHabisRows),
            new ArraySheet('Stok Terbanyak', ['Peringkat', 'Kode', 'Produk', 'Kategori', 'Stok'], $stokTerbanyakRows),
            new ArraySheet('Riwayat Stok', ['Waktu', 'Kode', 'Produk', 'Pergerakan', 'Jumlah', 'Stok Sebelum', 'Stok Sesudah', 'Sumber', 'Catatan'], $riwayatRows),
        ];
    }
}
