@extends('layouts.backend')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="GET" action="{{ route('backend.activitylog') }}" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="aktivitas" class="form-select form-select-sm">
                    <option value="">Semua aktivitas</option>
                    @foreach ($jenis as $kode => [$label])
                        <option value="{{ $kode }}" @selected(request('aktivitas') === $kode)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="dari" value="{{ request('dari') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('backend.activitylog') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr><th>No</th><th>Waktu</th><th>User</th><th>Aktivitas</th><th>Keterangan</th><th>IP</th></tr>
            </thead>
            <tbody>
            @forelse ($index as $row)
                @php [$label, $warna] = $jenis[$row->aktivitas] ?? [$row->aktivitas, 'dark']; @endphp
                <tr>
                    <td>{{ $index->firstItem() + $loop->index }}</td>
                    <td class="text-nowrap">{{ $row->created_at->format('d/m/Y H:i:s') }}</td>
                    <td>{{ $row->user->nama ?? 'Tidak diketahui' }}</td>
                    <td><span class="badge bg-{{ $warna }}">{{ $label }}</span></td>
                    <td class="small">{{ $row->keterangan }}</td>
                    <td class="small">{{ $row->ip_address }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada aktivitas tercatat</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>

        {{ $index->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection