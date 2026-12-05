<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <title>Struk {{ $trx->kode_transaksi }}</title>
    <style>
        body { font-family: 'Courier New', monospace; font-size: 12px; width: 280px; margin: 0 auto; }
        .c { text-align: center; }
        .r { text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        hr { border: 0; border-top: 1px dashed #000; }
    </style>
</head>
<body>
<div class="c">
    <strong>{{ strtoupper(config('whatsapp.toko.nama')) }}</strong><br>
    {{ $trx->created_at->format('d/m/Y H:i') }}<br>
    {{ $trx->kode_transaksi }}<br>
    Kasir: {{ $trx->user->nama }}
</div>
<hr>
<table>
    @foreach ($trx->detail as $d)
        <tr><td colspan="2">{{ $d->nama_produk }}</td></tr>
        <tr>
            <td>{{ $d->qty }} x {{ number_format($d->harga, 0, ',', '.') }}</td>
            <td class="r">{{ number_format($d->subtotal, 0, ',', '.') }}</td>
        </tr>
    @endforeach
</table>
<hr>
<table>
    <tr><td>Total</td><td class="r">{{ number_format($trx->total, 0, ',', '.') }}</td></tr>
    <tr><td>Metode</td><td class="r">{{ config('kasir.metode_bayar.' . $trx->metode_bayar, $trx->metode_bayar) }}</td></tr>
    <tr><td>Bayar</td><td class="r">{{ number_format($trx->bayar, 0, ',', '.') }}</td></tr>
    <tr><td>Kembalian</td><td class="r">{{ number_format($trx->kembalian, 0, ',', '.') }}</td></tr>
</table>
<hr>
<div class="c">Terima kasih!</div>
<script>window.onload = function () { window.print(); }</script>
</body>
</html>
