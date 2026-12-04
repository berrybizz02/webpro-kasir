@extends('layouts.backend')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <p class="text-muted small">Mode pengiriman saat ini: <b>{{ config('whatsapp.driver') }}</b>
            (ubah lewat <code>WA_DRIVER</code> di file <code>.env</code>).</p>
        <div class="table-responsive">
        <table class="table table-striped table-bordered datatable">
            <thead><tr><th>No</th><th>Waktu</th><th>Invoice</th><th>Pelanggan</th><th>No. Tujuan</th><th>Mode</th><th>Status</th><th>Oleh</th><th>Keterangan</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach ($index as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $row->no_invoice }}</td>
                    <td>{{ $row->nama_pelanggan ?: '-' }}</td>
                    <td>{{ $row->no_tujuan }}</td>
                    <td>{{ $row->driver }}</td>
                    <td>
                        @if ($row->status === 'terkirim')<span class="badge bg-success">Terkirim</span>
                        @elseif ($row->status === 'manual')<span class="badge bg-info">Link manual</span>
                        @else<span class="badge bg-danger">Gagal</span>@endif
                    </td>
                    <td>{{ $row->user->nama ?? '-' }}</td>
                    <td class="small">
                        @if ($row->status === 'manual')
                            <a href="{{ $row->respons }}" target="_blank" rel="noopener">Buka WhatsApp</a>
                        @else
                            {{ $row->respons }}
                        @endif
                    </td>
                    <td>
                        @if ($row->transaksi_id)
                            <a href="{{ route('backend.transaksi.show', $row->transaksi_id) }}" class="btn btn-warning btn-sm">Transaksi</a>
                        @else
                            <span class="text-muted small">transaksi dihapus</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
