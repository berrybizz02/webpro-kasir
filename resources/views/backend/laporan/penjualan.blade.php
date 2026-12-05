@extends('layouts.backend')
@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

<form method="get" class="card border-0 shadow-sm mb-3">
    <div class="card-body row g-2 align-items-end">
        <div class="col-auto">
            <label class="form-label mb-1">Jenis Laporan</label>
            <select name="jenis" id="jenis" class="form-select">
                <option value="harian" {{ $jenis === 'harian' ? 'selected' : '' }}>Harian</option>
                <option value="bulanan" {{ $jenis === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
            </select>
        </div>
        <div class="col-auto" id="box-harian">
            <label class="form-label mb-1">Tanggal</label>
            <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control">
        </div>
        <div class="col-auto" id="box-bulanan">
            <label class="form-label mb-1">Bulan</label>
            <input type="month" name="bulan" value="{{ $bulan }}" class="form-control">
        </div>
        <div class="col-auto">
            <button class="btn btn-primary"><i class="bi bi-search"></i> Tampilkan</button>
        </div>
        <div class="col-auto ms-auto">
            <a href="{{ route('backend.laporan.penjualan.pdf', request()->query()) }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
            <a href="{{ route('backend.laporan.penjualan.excel', request()->query()) }}" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Export Excel</a>
        </div>
    </div>
</form>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-muted small">Jumlah Transaksi</div><div class="fs-4 fw-bold">{{ $ringkasan['jumlah_transaksi'] }}</div>
    </div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-muted small">Item Terjual</div><div class="fs-4 fw-bold">{{ $ringkasan['item_terjual'] }}</div>
    </div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-muted small">Total Penjualan</div><div class="fs-4 fw-bold">{{ $rp($ringkasan['pendapatan']) }}</div>
    </div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-muted small">Estimasi Keuntungan</div><div class="fs-4 fw-bold text-success">{{ $rp($ringkasan['untung']) }}</div>
    </div></div></div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <h5 class="card-title">{{ $judul }}</h5>
        <h6 class="text-muted">Grafik Keuntungan ({{ $jenis === 'harian' ? 'per jam' : 'per hari' }})</h6>
        <div style="height:300px"><canvas id="grafik"></canvas></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <h5 class="card-title"><i class="bi bi-trophy"></i> Produk Paling Laris</h5>
            <table class="table table-sm">
                <thead><tr><th>#</th><th>Produk</th><th class="text-end">Terjual</th><th class="text-end">Untung</th></tr></thead>
                <tbody>
                @forelse ($terlaris as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p['produk'] }}</td>
                        <td class="text-end">{{ $p['qty'] }}</td>
                        <td class="text-end">{{ $rp($p['untung']) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada penjualan pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div></div>
    </div>
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <h5 class="card-title"><i class="bi bi-receipt"></i> Daftar Transaksi</h5>
            <div class="table-responsive">
            <table class="table table-sm table-striped">
                <thead><tr><th>Kode</th><th>Waktu</th><th>Kasir</th><th>Pelanggan</th><th>Metode</th><th class="text-end">Total</th><th class="text-end">Untung</th></tr></thead>
                <tbody>
                @forelse ($daftar as $t)
                    <tr>
                        <td>{{ $t['kode'] }}</td>
                        <td>{{ $t['waktu'] }}</td>
                        <td>{{ $t['kasir'] }}</td>
                        <td>{{ $t['pelanggan'] }}</td>
                        <td>{{ $t['metode'] }}</td>
                        <td class="text-end">{{ $rp($t['total']) }}</td>
                        <td class="text-end">{{ $rp($t['untung']) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Tidak ada transaksi.</td></tr>
                @endforelse
                </tbody>
            </table>
            </div>
        </div></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // tampilkan input tanggal / bulan sesuai jenis laporan
    function aturForm() {
        const bulanan = document.getElementById('jenis').value === 'bulanan';
        document.getElementById('box-harian').style.display = bulanan ? 'none' : '';
        document.getElementById('box-bulanan').style.display = bulanan ? '' : 'none';
    }
    document.getElementById('jenis').addEventListener('change', aturForm);
    aturForm();

    const seri = @json($seri);
    new Chart(document.getElementById('grafik'), {
        data: {
            labels: seri.map(s => s.label),
            datasets: [
                { type: 'bar', label: 'Penjualan', data: seri.map(s => s.pendapatan), backgroundColor: 'rgba(59,130,246,.35)' },
                { type: 'line', label: 'Keuntungan', data: seri.map(s => s.untung), borderColor: '#16a34a', backgroundColor: '#16a34a', tension: .25 }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + Number(v).toLocaleString('id-ID') } } },
            plugins: { tooltip: { callbacks: { label: c => c.dataset.label + ': Rp ' + Number(c.parsed.y).toLocaleString('id-ID') } } }
        }
    });
</script>
@endpush
