@extends('layouts.backend')
@section('content')
<div class="card border-0 shadow-sm" style="max-width: 520px;">
    <form action="{{ route('backend.laporan.cetak') }}" method="post" target="_blank">
        @csrf
        <div class="card-body">
            <h5 class="card-title">{{ $judul }}</h5>
            <div class="mb-3">
                <label class="form-label">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" value="{{ old('tanggal_awal') }}" class="form-control @error('tanggal_awal') is-invalid @enderror">
                @error('tanggal_awal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" value="{{ old('tanggal_akhir') }}" class="form-control @error('tanggal_akhir') is-invalid @enderror">
                @error('tanggal_akhir') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="card-footer bg-white">
            <button type="submit" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak</button>
            <button type="submit" formaction="{{ route('backend.laporan.export') }}" formtarget="_self" class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export Excel (CSV)
            </button>
        </div>
    </form>
</div>
@endsection
