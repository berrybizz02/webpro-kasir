@extends('layouts.backend')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Dashboard</h1>
        <p class="text-muted mb-0">Ringkasan performa penjualan dan operasional usaha.</p>
    </div>
    <span class="badge rounded-pill text-bg-light border px-3 py-2">
        <i class="bi bi-calendar3 me-1"></i> {{ now()->format('d/m/Y') }}
    </span>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 border-start border-4 border-primary shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small mb-1">Total Produk</div>
                    <div class="fs-3 fw-bold">{{ number_format($jumlahProduk) }}</div>
                    <div class="small text-muted">Produk terdaftar</div>
                </div>
                <span class="rounded-3 bg-primary-subtle text-primary p-3 fs-4"><i class="bi bi-box-seam"></i></span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 border-start border-4 border-success shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small mb-1">Jumlah Transaksi</div>
                    <div class="fs-3 fw-bold">{{ number_format($jumlahTransaksi) }}</div>
                    <div class="small text-muted">Seluruh transaksi</div>
                </div>
                <span class="rounded-3 bg-success-subtle text-success p-3 fs-4"><i class="bi bi-receipt"></i></span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 border-start border-4 border-warning shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small mb-1">Total Penjualan</div>
                    <div class="fs-3 fw-bold">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
                    <div class="small text-muted">Akumulasi seluruh transaksi</div>
                </div>
                <span class="rounded-3 bg-warning-subtle text-warning p-3 fs-4"><i class="bi bi-cash-stack"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h5 fw-semibold mb-1">Grafik Penjualan</h2>
            <p class="small text-muted mb-0">Pergerakan omzet selama 7 hari terakhir</p>
        </div>
        <span class="badge rounded-pill text-bg-light border">7 hari terakhir</span>
    </div>
    <div class="card-body px-4 pt-2">
        <div style="height: 300px;">
            <canvas id="grafikPenjualan" aria-label="Grafik penjualan tujuh hari terakhir" role="img"></canvas>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="h5 fw-semibold mb-1"><i class="bi bi-exclamation-triangle text-warning me-1"></i> Perlu Perhatian</h2>
                <p class="small text-muted mb-0">Produk yang stoknya sudah mencapai batas minimum.</p>
            </div>
            <span class="badge rounded-pill text-bg-warning">{{ $stokMenipis->count() }} produk</span>
        </div>
        @if ($stokMenipis->isEmpty())
            <div class="alert alert-success mb-0"><i class="bi bi-check-circle me-2"></i>Semua stok dalam kondisi aman.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>Kode</th><th>Produk</th><th>Kategori</th><th>Stok</th><th>Minimal</th></tr></thead>
                    <tbody>
                    @foreach ($stokMenipis as $p)
                        <tr>
                            <td class="text-muted">{{ $p->kode }}</td>
                            <td class="fw-semibold">{{ $p->nama_produk }}</td>
                            <td>{{ $p->kategori->nama_kategori }}</td>
                            <td><span class="badge text-bg-danger">{{ $p->stok }}</span></td>
                            <td>{{ $p->stok_minimal }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('grafikPenjualan'), {
        type: 'line',
        data: {
            labels: @json($grafikPenjualan->pluck('tanggal')),
            datasets: [{
                label: 'Penjualan (Rp)',
                data: @json($grafikPenjualan->pluck('total')),
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.12)',
                fill: true,
                tension: 0.35,
                pointRadius: 3,
                pointHoverRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            return ' Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function (value) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value);
                        }
                    }
                },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush
