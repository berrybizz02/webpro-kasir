@extends('layouts.backend')
@section('content')
@php
    $f = fn ($k, $d = '') => old($k, $item->{$k} ?? $d);
    $field = function ($name, $label, $type = 'text', $default = '') use ($f, $errors) {
        $err = $errors->first($name);
        echo '<div class="col-md-6 mb-3"><label class="form-label">' . e($label) . '</label>'
           . '<input type="' . $type . '" name="' . $name . '" value="' . e($f($name, $default)) . '" '
           . 'class="form-control ' . ($err ? 'is-invalid' : '') . '">'
           . ($err ? '<div class="invalid-feedback">' . e($err) . '</div>' : '')
           . '</div>';
    };
@endphp
<div class="card border-0 shadow-sm">
    <form action="{{ $item ? route('backend.produk.update', $item->id) : route('backend.produk.store') }}" method="post" enctype="multipart/form-data">
        @if ($item) @method('put') @endif
        @csrf
        <div class="card-body">
            <h5 class="card-title">{{ $judul }}</h5>
            <div class="row">
                @php $field('kode', 'Kode Produk'); $field('nama_produk', 'Nama Produk'); @endphp

                <div class="col-md-6 mb-3">
                    <label class="form-label" for="image">Gambar Produk</label>
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('image') is-invalid @enderror">
                    <div class="form-text">Format JPG, PNG, atau WEBP, maksimal 2 MB.</div>
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if ($item && $item->image_path)
                        <img src="{{ asset('storage/' . $item->image_path) }}" alt="Gambar {{ $item->nama_produk }}" class="img-thumbnail mt-2" style="max-width: 180px; max-height: 180px; object-fit: cover;">
                    @endif
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategori as $k)
                            <option value="{{ $k->id }}" {{ $f('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror">
                        <option value="">-- Tanpa Supplier --</option>
                        @foreach ($supplier as $s)
                            <option value="{{ $s->id }}" {{ $f('supplier_id') == $s->id ? 'selected' : '' }}>{{ $s->nama_supplier }}</option>
                        @endforeach
                    </select>
                    @error('supplier_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                @php
                    $field('harga_beli', 'Harga Beli', 'number', 0);
                    $field('harga_jual', 'Harga Jual', 'number');
                    $field('stok', 'Stok', 'number', 0);
                    $field('stok_minimal', 'Stok Minimal (peringatan)', 'number', 5);
                @endphp
            </div>
        </div>
        <div class="card-footer bg-white">
            <button type="submit" class="btn btn-primary">{{ $item ? 'Perbaharui' : 'Simpan' }}</button>
            <a href="{{ route('backend.produk.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
