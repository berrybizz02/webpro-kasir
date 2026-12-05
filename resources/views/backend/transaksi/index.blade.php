@extends('layouts.backend')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-bordered datatable">
            <thead><tr><th>No</th><th>Kode</th><th>Tanggal</th><th>Kasir</th><th>Total</th><th>Metode</th><th>Bayar</th><th>Kembalian</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach ($index as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->kode_transaksi }}</td>
                    <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $row->user->nama }}</td>
                    <td>Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                    <td>{{ config('kasir.metode_bayar.' . $row->metode_bayar, $row->metode_bayar) }}</td>
                    <td>Rp {{ number_format($row->bayar, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($row->kembalian, 0, ',', '.') }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('backend.transaksi.show', $row->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-eye"></i> Detail</a>
                        <form method="POST" action="{{ route('backend.transaksi.destroy', $row->id) }}" class="d-inline">
                            @method('delete') @csrf
                            <button type="submit" class="btn btn-danger btn-sm show_confirm" data-konf-delete="{{ $row->kode_transaksi }} (stok dikembalikan)"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
