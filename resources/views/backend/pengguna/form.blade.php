@extends('layouts.backend')
@section('content')
<div class="card border-0 shadow-sm">
    <form action="{{ $item ? route('backend.pengguna.update', $item->id) : route('backend.pengguna.store') }}" method="post">
        @if ($item) @method('put') @endif
        @csrf
        <div class="card-body">
            <h5 class="card-title">{{ $judul }}</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" value="{{ old('nama', $item->nama ?? '') }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Masukkan Nama">
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="text" name="email" value="{{ old('email', $item->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan Email">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="hp" value="{{ old('hp', $item->hp ?? '') }}" maxlength="13" class="form-control @error('hp') is-invalid @enderror" placeholder="08xxxxxxxxxx">
                    @error('hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Password {{ $item ? '(kosongkan jika tidak diganti)' : '' }}</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Hak Akses</label>
                    <select name="role" class="form-select @error('role') is-invalid @enderror">
                        <option value="">- Pilih Hak Akses -</option>
                        @foreach ($peran as $kode => $label)
                            <option value="{{ $kode }}" {{ (string) old('role', $item->role ?? '') === (string) $kode ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="1" {{ (string) old('status', $item->status ?? 1) === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ (string) old('status', $item->status ?? 1) === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <div class="card-footer bg-white">
            <button type="submit" class="btn btn-primary">{{ $item ? 'Perbaharui' : 'Simpan' }}</button>
            <a href="{{ route('backend.pengguna.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
