@extends('layouts.backend')
@section('content')
<a href="{{ route('backend.supplier.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Tambah</a>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-bordered datatable">
            <thead><tr><th>No</th><th>Nama Supplier</th><th>Telepon</th><th>Alamat</th><th>Produk</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach ($index as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->nama_supplier }}</td>
                    <td>{{ $row->telepon }}</td>
                    <td>{{ $row->alamat }}</td>
                    <td>{{ $row->produk_count }}</td>
                    <td>
                        <a href="{{ route('backend.supplier.edit', $row->id) }}" class="btn btn-info btn-sm text-white"><i class="bi bi-pencil"></i> Ubah</a>
                        <form method="POST" action="{{ route('backend.supplier.destroy', $row->id) }}" class="d-inline">
                            @method('delete') @csrf
                            <button type="submit" class="btn btn-danger btn-sm show_confirm" data-konf-delete="{{ $row->nama_supplier }}"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
