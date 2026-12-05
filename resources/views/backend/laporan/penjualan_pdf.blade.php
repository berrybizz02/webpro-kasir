<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $judul }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111; }
        h2 { margin: 0 0 2px 0; } h4 { margin: 14px 0 4px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th, td { border: 1px solid #999; padding: 4px 5px; }
        th { background: #e5e7eb; }
        .r { text-align: right; } .c { text-align: center; }
        .bar { background: #16a34a; height: 8px; }
        .ringkas td { border: none; padding: 2px 0; }
    </style>
</head>
<body>
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
<h2>{{ config('whatsapp.toko.nama') }}</h2>
<div>{{ $judul }} &middot; dicetak {{ now()->format('d/m/Y H:i') }}</div>

<h4>Ringkasan</h4>
<table class="ringkas" style="width: 60%">
    <tr><td>Jumlah transaksi</td><td class="r">{{ $ringkasan['jumlah_transaksi'] }}</td></tr>
    <tr><td>Item terjual</td><td class="r">{{ $ringkasan['item_terjual'] }}</td></tr>
    <tr><td>Total penjualan</td><td class="r">{{ $rp($ringkasan['pendapatan']) }}</td></tr>
    <tr><td>Total modal</td><td class="r">{{ $rp($ringkasan['modal']) }}</td></tr>
    <tr><td><b>Estimasi keuntungan</b></td><td class="r"><b>{{ $rp($ringkasan['untung']) }}</b></td></tr>
    <tr><td>Margin</td><td class="r">{{ $ringkasan['margin'] }}%</td></tr>
</table>

<h4>Grafik Keuntungan {{ $jenis === 'harian' ? 'per Jam' : 'per Hari' }}</h4>
@php $maks = max(1, max(array_merge([0], array_column($seri, 'untung')))); @endphp
<table>
    <thead><tr><th style="width:14%">Periode</th><th class="r" style="width:20%">Penjualan</th><th class="r" style="width:20%">Untung</th><th>Grafik</th></tr></thead>
    <tbody>
    @foreach ($seri as $s)
        <tr>
            <td>{{ $s['label'] }}</td>
            <td class="r">{{ $rp($s['pendapatan']) }}</td>
            <td class="r">{{ $rp($s['untung']) }}</td>
            <td><div class="bar" style="width: {{ max(0, round($s['untung'] / $maks * 100)) }}%"></div></td>
        </tr>
    @endforeach
    </tbody>
</table>

<h4>Produk Paling Laris</h4>
<table>
    <thead><tr><th class="c" style="width:6%">No</th><th>Produk</th><th class="r">Terjual</th><th class="r">Pendapatan</th><th class="r">Untung</th></tr></thead>
    <tbody>
    @forelse ($terlaris as $p)
        <tr>
            <td class="c">{{ $loop->iteration }}</td>
            <td>{{ $p['produk'] }}</td>
            <td class="r">{{ $p['qty'] }}</td>
            <td class="r">{{ $rp($p['pendapatan']) }}</td>
            <td class="r">{{ $rp($p['untung']) }}</td>
        </tr>
    @empty
        <tr><td colspan="5" class="c">Belum ada penjualan.</td></tr>
    @endforelse
    </tbody>
</table>

<h4>Daftar Transaksi</h4>
<table>
    <thead><tr><th>Kode</th><th>Waktu</th><th>Kasir</th><th>Pelanggan</th><th>Metode</th><th class="r">Total</th><th class="r">Untung</th></tr></thead>
    <tbody>
    @forelse ($daftar as $t)
        <tr>
            <td>{{ $t['kode'] }}</td><td>{{ $t['waktu'] }}</td><td>{{ $t['kasir'] }}</td><td>{{ $t['pelanggan'] }}</td><td>{{ $t['metode'] }}</td>
            <td class="r">{{ $rp($t['total']) }}</td><td class="r">{{ $rp($t['untung']) }}</td>
        </tr>
    @empty
        <tr><td colspan="7" class="c">Tidak ada transaksi.</td></tr>
    @endforelse
    </tbody>
</table>
</body>
</html>
