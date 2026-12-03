@extends('layouts.backend')
@section('content')
<a href="{{ route('backend.kategori.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Tambah</a>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-bordered datatable">
            <thead><tr><th>No</th><th>Nama Kategori</th><th>Jumlah Produk</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach ($index as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->nama_kategori }}</td>
                    <td>{{ $row->produk_count }}</td>
                    <td>
                        <a href="{{ route('backend.kategori.edit', $row->id) }}" class="btn btn-info btn-sm text-white"><i class="bi bi-pencil"></i> Ubah</a>
                        <form method="POST" action="{{ route('backend.kategori.destroy', $row->id) }}" class="d-inline">
                            @method('delete') @csrf
                            <button type="submit" class="btn btn-danger btn-sm show_confirm" data-konf-delete="{{ $row->nama_kategori }}"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
