@extends('layouts.backend')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="card-title">{{ $show->kode_transaksi }}</h5>
        <p class="text-muted">{{ $show->created_at->format('d/m/Y H:i') }} &middot; Kasir: {{ $show->user->nama }}</p>
        <table class="table table-bordered">
            <thead><tr><th>No</th><th>Produk</th><th class="text-end">Harga</th><th class="text-end">Qty</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
            @foreach ($show->detail as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->nama_produk }}</td>
                    <td class="text-end">Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                    <td class="text-end">{{ $d->qty }}</td>
                    <td class="text-end">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
                <tr><th colspan="4" class="text-end">Total</th><th class="text-end">Rp {{ number_format($show->total, 0, ',', '.') }}</th></tr>
                <tr><th colspan="4" class="text-end">Bayar</th><td class="text-end">Rp {{ number_format($show->bayar, 0, ',', '.') }}</td></tr>
                <tr><th colspan="4" class="text-end">Kembalian</th><td class="text-end">Rp {{ number_format($show->kembalian, 0, ',', '.') }}</td></tr>
            </tfoot>
        </table>
    </div>
    <div class="card-footer bg-white">
        <a href="{{ route('backend.transaksi.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('kasir.struk', $show->id) }}" target="_blank" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak Struk</a>
    </div>
</div>
@endsection
