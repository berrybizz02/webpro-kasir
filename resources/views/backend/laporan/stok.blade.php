@extends('layouts.backend')
@section('content')
<form method="get" class="card border-0 shadow-sm mb-3">
    <div class="card-body row g-2 align-items-end">
        <div class="col-sm-4 col-lg-3">
            <label for="dari" class="form-label mb-1">Riwayat dari tanggal</label>
            <input id="dari" type="date" name="dari" value="{{ $dari }}" class="form-control @error('dari') is-invalid @enderror">
            @error('dari') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-sm-4 col-lg-3">
            <label for="sampai" class="form-label mb-1">Sampai tanggal</label>
            <input id="sampai" type="date" name="sampai" value="{{ $sampai }}" class="form-control @error('sampai') is-invalid @enderror">
            @error('sampai') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-sm-4 col-lg-2">
            <button class="btn btn-primary"><i class="bi bi-search"></i> Tampilkan</button>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('backend.laporan.stok.pdf', request()->query()) }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
            <a href="{{ route('backend.laporan.stok.excel', request()->query()) }}" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Export Excel</a>
        </div>
    </div>
</form>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-muted small">Jumlah Produk</div><div class="fs-4 fw-bold">{{ number_format($totalProduk, 0, ',', '.') }}</div>
    </div></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-muted small">Total Unit Stok</div><div class="fs-4 fw-bold">{{ number_format($totalStok, 0, ',', '.') }}</div>
    </div></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body">
        <div class="text-muted small">Produk Hampir Habis</div><div class="fs-4 fw-bold {{ $jumlahHampirHabis ? 'text-danger' : 'text-success' }}">{{ number_format($jumlahHampirHabis, 0, ',', '.') }}</div>
    </div></div></div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-box-seam"></i> Daftar Stok Barang</h5>
        <div class="table-responsive">
            <table class="table table-striped table-bordered datatable">
                <thead><tr><th>No</th><th>Kode</th><th>Produk</th><th>Kategori</th><th>Stok</th><th>Stok Minimal</th><th>Status</th></tr></thead>
                <tbody>
                @foreach ($produk as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td><td>{{ $item->kode }}</td><td>{{ $item->nama_produk }}</td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td><td>{{ $item->stok }}</td><td>{{ $item->stok_minimal }}</td>
                        <td><span class="badge {{ $item->stok <= $item->stok_minimal ? 'bg-danger' : 'bg-success' }}">{{ $item->stok <= $item->stok_minimal ? 'Hampir habis' : 'Tersedia' }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <h5 class="card-title text-danger"><i class="bi bi-exclamation-triangle"></i> Produk Hampir Habis</h5>
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead><tr><th>Kode</th><th>Produk</th><th>Stok</th><th>Minimal</th></tr></thead>
                    <tbody>
                    @forelse ($hampirHabis as $item)
                        <tr><td>{{ $item->kode }}</td><td>{{ $item->nama_produk }}</td><td>{{ $item->stok }}</td><td>{{ $item->stok_minimal }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Tidak ada produk yang hampir habis.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <h5 class="card-title"><i class="bi bi-trophy"></i> 10 Produk dengan Stok Terbanyak</h5>
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead><tr><th>#</th><th>Kode</th><th>Produk</th><th>Stok</th></tr></thead>
                    <tbody>
                    @forelse ($stokTerbanyak as $item)
                        <tr><td>{{ $loop->iteration }}</td><td>{{ $item->kode }}</td><td>{{ $item->nama_produk }}</td><td>{{ $item->stok }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada data produk.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div></div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-clock-history"></i> Riwayat Perubahan Stok</h5>
        <div class="table-responsive">
            <table class="table table-striped table-bordered mb-0">
                <thead><tr><th>Waktu</th><th>Kode</th><th>Produk</th><th>Pergerakan</th><th>Jumlah</th><th>Stok Sebelum</th><th>Stok Sesudah</th><th>Sumber / Catatan</th></tr></thead>
                <tbody>
                @forelse ($riwayat as $row)
                    <tr>
                        <td class="text-nowrap">{{ $row->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $row->produk_kode }}</td><td>{{ $row->nama_produk }}</td>
                        <td><span class="badge {{ $row->jenis === 'masuk' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst($row->jenis) }}</span></td>
                        <td>{{ $row->qty }}</td><td>{{ $row->stok_sebelum }}</td><td>{{ $row->stok_sesudah }}</td>
                        <td>{{ $row->sumber }} @if ($row->catatan)<div class="small text-muted">{{ $row->catatan }}</div>@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">Belum ada riwayat stok pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if (method_exists($riwayat, 'links'))
            <div class="mt-3">{{ $riwayat->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</div>
@endsection
