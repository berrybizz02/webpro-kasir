@extends('layouts.backend')
@section('content')
<a href="{{ route('backend.produk.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Tambah</a>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered datatable">
                <thead>
                <tr><th>No</th><th>Gambar</th><th>Kode</th><th>Nama Produk</th><th>Kategori</th><th>Supplier</th><th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @foreach ($index as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($row->image_path)
                                <img src="{{ asset('storage/' . $row->image_path) }}" alt="Gambar {{ $row->nama_produk }}" width="56" height="56" class="rounded object-fit-cover">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $row->kode }}</td>
                        <td>{{ $row->nama_produk }}</td>
                        <td>{{ $row->kategori->nama_kategori }}</td>
                        <td>{{ $row->supplier->nama_supplier ?? '-' }}</td>
                        <td>Rp {{ number_format($row->harga_beli, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($row->harga_jual, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $row->stok <= $row->stok_minimal ? 'bg-danger' : 'bg-success' }}">{{ $row->stok }}</span>
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('backend.produk.edit', $row->id) }}" class="btn btn-info btn-sm text-white"><i class="bi bi-pencil"></i> Ubah</a>
                            <form method="POST" action="{{ route('backend.produk.destroy', $row->id) }}" class="d-inline">
                                @method('delete') @csrf
                                <button type="submit" class="btn btn-danger btn-sm show_confirm" data-konf-delete="{{ $row->nama_produk }}"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
