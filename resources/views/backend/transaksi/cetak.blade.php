<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $judul }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 6px; }
        .r { text-align: right; }
    </style>
</head>
<body>
<h3>{{ $judul }}</h3>
<p>Periode: {{ $tanggalAwal }} s/d {{ $tanggalAkhir }}</p>
<table>
    <thead><tr><th>No</th><th>Kode</th><th>Tanggal</th><th>Kasir</th><th>Total</th></tr></thead>
    <tbody>
    @foreach ($cetak as $row)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row->kode_transaksi }}</td>
            <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $row->user->nama }}</td>
            <td class="r">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
        <tr><th colspan="4" class="r">Total Omzet</th><th class="r">Rp {{ number_format($cetak->sum('total'), 0, ',', '.') }}</th></tr>
    </tfoot>
</table>
<script>window.onload = function () { window.print(); }</script>
</body>
</html>
