@extends('layouts.backend')
@section('content')
<div class="card border-0 shadow-sm">
    <form action="{{ $item ? route('backend.supplier.update', $item->id) : route('backend.supplier.store') }}" method="post">
        @if ($item) @method('put') @endif
        @csrf
        <div class="card-body">
            <h5 class="card-title">{{ $judul }}</h5>
            <div class="mb-3">
                <label class="form-label">Nama Supplier</label>
                <input type="text" name="nama_supplier" value="{{ old('nama_supplier', $item->nama_supplier ?? '') }}"
                       class="form-control @error('nama_supplier') is-invalid @enderror" placeholder="Masukkan Nama Supplier">
                @error('nama_supplier') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon', $item->telepon ?? '') }}"
                       class="form-control @error('telepon') is-invalid @enderror" placeholder="Masukkan Telepon">
                @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $item->alamat ?? '') }}</textarea>
                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="card-footer bg-white">
            <button type="submit" class="btn btn-primary">{{ $item ? 'Perbaharui' : 'Simpan' }}</button>
            <a href="{{ route('backend.supplier.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
