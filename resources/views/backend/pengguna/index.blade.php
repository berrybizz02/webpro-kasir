@extends('layouts.backend')
@section('content')
<a href="{{ route('backend.pengguna.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Tambah</a>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-bordered datatable">
            <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>No. HP</th><th>Hak Akses</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach ($index as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->nama }}</td>
                    <td>{{ $row->email }}</td>
                    <td>{{ $row->hp ?: '-' }}</td>
                    <td>
                        @if ((int) $row->role === 2) <span class="badge bg-danger">Super Admin</span>
                        @elseif ((int) $row->role === 1) <span class="badge bg-primary">Admin</span>
                        @else <span class="badge bg-secondary">Kasir</span> @endif
                    </td>
                    <td>
                        @if ($row->status == 1) <span class="badge bg-success">Aktif</span>
                        @else <span class="badge bg-warning text-dark">Nonaktif</span> @endif
                    </td>
                    <td class="text-nowrap">
                        <a href="{{ route('backend.pengguna.edit', $row->id) }}" class="btn btn-info btn-sm text-white"><i class="bi bi-pencil"></i> Ubah</a>
                        @if ($row->id !== Auth::id())
                            <form method="POST" action="{{ route('backend.pengguna.destroy', $row->id) }}" class="d-inline">
                                @method('delete') @csrf
                                <button type="submit" class="btn btn-danger btn-sm show_confirm" data-konf-delete="{{ $row->nama }}"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
