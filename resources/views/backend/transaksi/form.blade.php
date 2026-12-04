@extends('layouts.backend')
@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold mb-1">Laporan Transaksi</h1>
    <p class="text-muted mb-0">Pilih rentang tanggal untuk melihat atau mengunduh rekap transaksi.</p>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <form action="{{ route('backend.laporan.cetak') }}" method="post" target="_blank">
                @csrf
                <div class="card-body p-4">
                    <h2 class="h5 fw-semibold mb-1">Periode Laporan</h2>
                    <p class="small text-muted mb-4">Tanggal awal dan akhir dihitung termasuk dalam periode laporan.</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
                            <input id="tanggal_awal" type="date" name="tanggal_awal" value="{{ old('tanggal_awal', now()->startOfMonth()->toDateString()) }}" class="form-control @error('tanggal_awal') is-invalid @enderror" required>
                            @error('tanggal_awal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                            <input id="tanggal_akhir" type="date" name="tanggal_akhir" value="{{ old('tanggal_akhir', today()->toDateString()) }}" class="form-control @error('tanggal_akhir') is-invalid @enderror" required>
                            @error('tanggal_akhir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white p-3 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-outline-primary"><i class="bi bi-printer me-1"></i> Cetak Laporan</button>
                    <button type="submit" formaction="{{ route('backend.laporan.export') }}" formtarget="_self" class="btn btn-success">
                        <i class="bi bi-file-earmark-excel me-1"></i> Unduh Excel (.xlsx)
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h2 class="h6 fw-semibold"><i class="bi bi-info-circle text-primary me-2"></i>Isi Laporan Excel</h2>
                <ul class="small text-muted ps-3 mb-0">
                    <li class="mb-2">Ringkasan jumlah transaksi dan total omzet.</li>
                    <li class="mb-2">Daftar transaksi lengkap dengan kasir dan nilai penjualan.</li>
                    <li>Rekap jumlah serta nilai produk terjual.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
