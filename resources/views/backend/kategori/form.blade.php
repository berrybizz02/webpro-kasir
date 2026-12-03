@extends('layouts.backend')
@section('content')
<div class="card border-0 shadow-sm">
    <form action="{{ $item ? route('backend.kategori.update', $item->id) : route('backend.kategori.store') }}" method="post">
        @if ($item) @method('put') @endif
        @csrf
        <div class="card-body">
            <h5 class="card-title">{{ $judul }}</h5>
            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $item->nama_kategori ?? '') }}"
                       class="form-control @error('nama_kategori') is-invalid @enderror" placeholder="Masukkan Nama Kategori">
                @error('nama_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="card-footer bg-white">
            <button type="submit" class="btn btn-primary">{{ $item ? 'Perbaharui' : 'Simpan' }}</button>
            <a href="{{ route('backend.kategori.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
