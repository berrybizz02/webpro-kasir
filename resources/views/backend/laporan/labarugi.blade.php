@extends('layouts.backend')
@section('content')
@php $rp = fn ($n) => ($n < 0 ? '-Rp ' : 'Rp ') . number_format(abs($n), 0, ',', '.'); @endphp

<form method="get" class="card border-0 shadow-sm mb-3 d-print-none">
    <div class="card-body row g-2 align-items-end">
        <div class="col-auto"><label class="form-label mb-1">Dari</label>
            <input type="date" name="dari" value="{{ $dari }}" class="form-control"></div>
        <div class="col-auto"><label class="form-label mb-1">Sampai</label>
            <input type="date" name="sampai" value="{{ $sampai }}" class="form-control"></div>
        <div class="col-auto"><label class="form-label mb-1">Rekap per</label>
            <select name="grup" class="form-select">
                <option value="harian" {{ $grup === 'harian' ? 'selected' : '' }}>Hari</option>
                <option value="bulanan" {{ $grup === 'bulanan' ? 'selected' : '' }}>Bulan</option>
                <option value="tahunan" {{ $grup === 'tahunan' ? 'selected' : '' }}>Tahun</option>
            </select></div>
        <div class="col-auto"><button class="btn btn-primary"><i class="bi bi-search"></i> Tampilkan</button></div>
        <div class="col-auto ms-auto"><button type="button" class="btn btn-outline-dark" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button></div>
    </div>
</form>

@if ($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<p class="text-muted mb-2">Periode {{ date('d/m/Y', strtotime($dari)) }} s/d {{ date('d/m/Y', strtotime($sampai)) }}</p>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-muted small">Total Modal Barang Terjual</div>
        <div class="fs-4 fw-bold text-danger">{{ $rp($total['modal']) }}</div>
    </div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-muted small">Total Pendapatan</div>
        <div class="fs-4 fw-bold text-primary">{{ $rp($total['pendapatan']) }}</div>
    </div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-muted small">Estimasi Keuntungan</div>
        <div class="fs-4 fw-bold {{ $total['untung'] >= 0 ? 'text-success' : 'text-danger' }}">{{ $rp($total['untung']) }}</div>
    </div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-muted small">Margin Keuntungan</div>
        <div class="fs-4 fw-bold">{{ $total['margin'] }}%</div>
    </div></div></div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <h5 class="card-title">Grafik Rekap Keuntungan</h5>
        <div style="height:300px"><canvas id="grafik"></canvas></div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="card-title">Rekap Keuntungan per {{ ['harian' => 'Hari', 'bulanan' => 'Bulan', 'tahunan' => 'Tahun'][$grup] }}</h5>
        <div class="table-responsive">
        <table class="table table-sm table-striped">
            <thead><tr>
                <th>Periode</th><th class="text-end">Transaksi</th><th class="text-end">Pendapatan</th>
                <th class="text-end">Modal</th><th class="text-end">Keuntungan</th><th class="text-end">Margin</th>
            </tr></thead>
            <tbody>
            @foreach ($seri as $s)
                <tr>
                    <td>{{ $s['label'] }}</td>
                    <td class="text-end">{{ $s['jumlah_transaksi'] }}</td>
                    <td class="text-end">{{ $rp($s['pendapatan']) }}</td>
                    <td class="text-end">{{ $rp($s['modal']) }}</td>
                    <td class="text-end {{ $s['untung'] < 0 ? 'text-danger' : '' }}">{{ $rp($s['untung']) }}</td>
                    <td class="text-end">{{ $s['margin'] }}%</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot><tr class="fw-bold">
                <td>Total</td>
                <td class="text-end">{{ $total['jumlah_transaksi'] }}</td>
                <td class="text-end">{{ $rp($total['pendapatan']) }}</td>
                <td class="text-end">{{ $rp($total['modal']) }}</td>
                <td class="text-end">{{ $rp($total['untung']) }}</td>
                <td class="text-end">{{ $total['margin'] }}%</td>
            </tr></tfoot>
        </table>
        </div>
        <p class="small text-muted mb-0">Keuntungan dihitung dari harga jual dikurangi harga beli saat transaksi (estimasi, belum termasuk biaya operasional seperti listrik, sewa, atau gaji).</p>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const seri = @json($seri);
    const fmt = v => 'Rp ' + Number(v).toLocaleString('id-ID');
    new Chart(document.getElementById('grafik'), {
        type: 'bar',
        data: {
            labels: seri.map(s => s.label),
            datasets: [
                { label: 'Pendapatan', data: seri.map(s => s.pendapatan), backgroundColor: 'rgba(59,130,246,.55)' },
                { label: 'Modal', data: seri.map(s => s.modal), backgroundColor: 'rgba(239,68,68,.55)' },
                { label: 'Keuntungan', data: seri.map(s => s.untung), backgroundColor: 'rgba(22,163,74,.75)' }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            scales: { y: { ticks: { callback: fmt } } },
            plugins: { tooltip: { callbacks: { label: c => c.dataset.label + ': ' + fmt(c.parsed.y) } } }
        }
    });
</script>
@endpush
