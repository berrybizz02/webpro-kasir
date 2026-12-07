<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $noInvoice }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111; }
        .judul { font-size: 20px; font-weight: bold; letter-spacing: 2px; text-align: right; }
        .toko { font-size: 14px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        .item th { background: #1f2937; color: #fff; padding: 5px; text-align: left; }
        .item td { border-bottom: 1px solid #ccc; padding: 5px; }
        .r { text-align: right; } .c { text-align: center; }
        .tot td { padding: 3px 5px; }
        .grand td { font-size: 12px; font-weight: bold; border-top: 2px solid #111; }
        .kecil { color: #555; font-size: 9px; }
    </style>
</head>
<body>
<table>
    <tr>
        <td style="width:55%">
            <div class="toko">{{ $toko['nama'] }}</div>
            @if (!empty($toko['alamat']))<div class="kecil">{{ $toko['alamat'] }}</div>@endif
            @if (!empty($toko['telp']))<div class="kecil">Telp: {{ $toko['telp'] }}</div>@endif
        </td>
        <td>
            <div class="judul">INVOICE</div>
            <div class="r">{{ $noInvoice }}</div>
        </td>
    </tr>
</table>

<hr>
<table>
    <tr>
        <td style="width:55%">
            <div class="kecil">Ditagihkan kepada</div>
            <b>{{ $trx->nama_pelanggan ?: 'Pelanggan Umum' }}</b>
            @if ($trx->no_hp)<div>{{ $trx->no_hp }}</div>@endif
        </td>
        <td class="r">
            <div>Tanggal: {{ $trx->created_at->format('d/m/Y H:i') }}</div>
            <div>Kasir: {{ $trx->user->nama ?? '-' }}</div>
            <div>Metode pembayaran: <b>{{ config('kasir.metode_bayar.' . $trx->metode_bayar, $trx->metode_bayar) }}</b></div>
        </td>
    </tr>
</table>

<br>
<table class="item">
    <thead>
        <tr><th class="c" style="width:6%">No</th><th>Produk</th><th class="c">Qty</th><th class="r">Harga</th><th class="r">Subtotal</th></tr>
    </thead>
    <tbody>
    @foreach ($trx->detail as $d)
        <tr>
            <td class="c">{{ $loop->iteration }}</td>
            <td>{{ $d->nama_produk }}</td>
            <td class="c">{{ $d->qty }}</td>
            <td class="r">Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
            <td class="r">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<br>
<table class="tot" style="width:55%; margin-left:45%">
    <tr class="grand"><td>Total</td><td class="r">Rp {{ number_format($trx->total, 0, ',', '.') }}</td></tr>
    <tr><td>Metode bayar</td><td class="r">{{ config('kasir.metode_bayar.' . $trx->metode_bayar, $trx->metode_bayar) }}</td></tr>
    <tr><td>Bayar</td><td class="r">Rp {{ number_format($trx->bayar, 0, ',', '.') }}</td></tr>
    <tr><td>Kembalian</td><td class="r">Rp {{ number_format($trx->kembalian, 0, ',', '.') }}</td></tr>
</table>

<br><br>
<div class="c kecil">Terima kasih telah berbelanja. Simpan invoice ini sebagai bukti pembayaran.</div>
</body>
</html>