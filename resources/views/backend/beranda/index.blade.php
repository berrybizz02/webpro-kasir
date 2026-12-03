@extends('layouts.backend')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <div class="text-muted small">Jumlah Produk</div>
            <div class="fs-3 fw-bold">{{ $jumlahProduk }}</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <div class="text-muted small">Transaksi Hari Ini</div>
            <div class="fs-3 fw-bold">{{ $transaksiHariIni }}</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <div class="text-muted small">Omzet Hari Ini</div>
            <div class="fs-3 fw-bold">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</div>
        </div></div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="card-title text-danger"><i class="bi bi-exclamation-triangle"></i> Stok Menipis</h5>
        @if ($stokMenipis->isEmpty())
            <p class="text-muted mb-0">Semua stok aman.</p>
        @else
            <table class="table table-sm mb-0">
                <thead><tr><th>Kode</th><th>Produk</th><th>Kategori</th><th>Stok</th><th>Minimal</th></tr></thead>
                <tbody>
                @foreach ($stokMenipis as $p)
                    <tr>
                        <td>{{ $p->kode }}</td>
                        <td>{{ $p->nama_produk }}</td>
                        <td>{{ $p->kategori->nama_kategori }}</td>
                        <td><span class="badge bg-danger">{{ $p->stok }}</span></td>
                        <td>{{ $p->stok_minimal }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
