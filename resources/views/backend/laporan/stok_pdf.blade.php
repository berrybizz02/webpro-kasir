<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $judul }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #111; }
        h2 { margin: 0 0 3px; } h3 { margin: 14px 0 5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th, td { border: 1px solid #999; padding: 4px 5px; }
        th { background: #e5e7eb; text-align: left; }
        .ringkasan td { border: 0; padding: 2px 0; }
        .kanan { text-align: right; }
    </style>
</head>
<body>
<h2>{{ config('whatsapp.toko.nama') }}</h2>
<div>{{ $judul }} &middot; dicetak {{ now()->format('d/m/Y H:i') }}</div>

<h3>Ringkasan Stok</h3>
<table class="ringkasan" style="width: 45%">
    <tr><td>Jumlah produk</td><td class="kanan">{{ $totalProduk }}</td></tr>
    <tr><td>Total unit stok</td><td class="kanan">{{ $totalStok }}</td></tr>
    <tr><td>Produk hampir habis</td><td class="kanan">{{ $jumlahHampirHabis }}</td></tr>
</table>

<h3>Daftar Stok Barang</h3>
<table>
    <thead><tr><th>Kode</th><th>Produk</th><th>Kategori</th><th class="kanan">Stok</th><th class="kanan">Minimal</th><th>Status</th></tr></thead>
    <tbody>
    @forelse ($produk as $item)
        <tr>
            <td>{{ $item->kode }}</td><td>{{ $item->nama_produk }}</td><td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
            <td class="kanan">{{ $item->stok }}</td><td class="kanan">{{ $item->stok_minimal }}</td>
            <td>{{ $item->stok <= $item->stok_minimal ? 'Hampir habis' : 'Tersedia' }}</td>
        </tr>
    @empty
        <tr><td colspan="6">Belum ada data produk.</td></tr>
    @endforelse
    </tbody>
</table>

<h3>Produk Hampir Habis</h3>
<table>
    <thead><tr><th>Kode</th><th>Produk</th><th>Kategori</th><th class="kanan">Stok</th><th class="kanan">Minimal</th></tr></thead>
    <tbody>
    @forelse ($hampirHabis as $item)
        <tr><td>{{ $item->kode }}</td><td>{{ $item->nama_produk }}</td><td>{{ $item->kategori->nama_kategori ?? '-' }}</td><td class="kanan">{{ $item->stok }}</td><td class="kanan">{{ $item->stok_minimal }}</td></tr>
    @empty
        <tr><td colspan="5">Tidak ada produk yang hampir habis.</td></tr>
    @endforelse
    </tbody>
</table>

<h3>10 Produk dengan Stok Terbanyak</h3>
<table>
    <thead><tr><th>No</th><th>Kode</th><th>Produk</th><th>Kategori</th><th class="kanan">Stok</th></tr></thead>
    <tbody>
    @forelse ($stokTerbanyak as $item)
        <tr><td>{{ $loop->iteration }}</td><td>{{ $item->kode }}</td><td>{{ $item->nama_produk }}</td><td>{{ $item->kategori->nama_kategori ?? '-' }}</td><td class="kanan">{{ $item->stok }}</td></tr>
    @empty
        <tr><td colspan="5">Belum ada data produk.</td></tr>
    @endforelse
    </tbody>
</table>

<h3>Riwayat Perubahan Stok</h3>
@if ($dari || $sampai)
    <div>Periode: {{ $dari ?: 'awal' }} s/d {{ $sampai ?: 'sekarang' }}</div>
@endif
<table>
    <thead><tr><th>Waktu</th><th>Kode</th><th>Produk</th><th>Pergerakan</th><th class="kanan">Jumlah</th><th class="kanan">Sebelum</th><th class="kanan">Sesudah</th><th>Sumber / Catatan</th></tr></thead>
    <tbody>
    @forelse ($riwayat as $row)
        <tr>
            <td>{{ $row->created_at->format('d/m/Y H:i') }}</td><td>{{ $row->produk_kode }}</td><td>{{ $row->nama_produk }}</td>
            <td>{{ ucfirst($row->jenis) }}</td><td class="kanan">{{ $row->qty }}</td><td class="kanan">{{ $row->stok_sebelum }}</td>
            <td class="kanan">{{ $row->stok_sesudah }}</td><td>{{ $row->sumber }}{{ $row->catatan ? ': ' . $row->catatan : '' }}</td>
        </tr>
    @empty
        <tr><td colspan="8">Belum ada riwayat stok pada periode ini.</td></tr>
    @endforelse
    </tbody>
</table>
</body>
</html>
