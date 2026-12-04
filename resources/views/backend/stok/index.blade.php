@extends('layouts.backend')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Total Stok Tersedia</div>
            <div class="fs-3 fw-bold">{{ number_format($totalStok, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">unit</span></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Produk dengan Stok</div>
            <div class="fs-3 fw-bold">{{ number_format($produkTersedia, 0, ',', '.') }}</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Notifikasi Stok Menipis</div>
            <div class="fs-3 fw-bold {{ $stokMenipis->isNotEmpty() ? 'text-danger' : 'text-success' }}">{{ $stokMenipis->count() }}</div>
        </div></div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-arrow-left-right"></i> Catat Barang Masuk / Keluar</h5>
        <form action="{{ route('backend.stok.store') }}" method="POST">
            @csrf
            <div class="row align-items-end">
                <div class="col-lg-4 mb-3">
                    <label for="produk_id" class="form-label">Produk</label>
                    <select id="produk_id" name="produk_id" class="form-select @error('produk_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($produk as $item)
                            <option value="{{ $item->id }}" {{ old('produk_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->kode }} - {{ $item->nama_produk }} (stok: {{ $item->stok }})
                            </option>
                        @endforeach
                    </select>
                    @error('produk_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-sm-6 col-lg-2 mb-3">
                    <label for="jenis" class="form-label">Jenis Pergerakan</label>
                    <select id="jenis" name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
                        <option value="masuk" {{ old('jenis') === 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
                        <option value="keluar" {{ old('jenis') === 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
                    </select>
                    @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-sm-6 col-lg-2 mb-3">
                    <label for="qty" class="form-label">Jumlah</label>
                    <input id="qty" type="number" name="qty" min="1" value="{{ old('qty', 1) }}" class="form-control @error('qty') is-invalid @enderror" required>
                    @error('qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-lg-3 mb-3">
                    <label for="catatan" class="form-label">Catatan <span class="text-muted">(opsional)</span></label>
                    <input id="catatan" type="text" name="catatan" value="{{ old('catatan') }}" maxlength="1000" class="form-control @error('catatan') is-invalid @enderror" placeholder="Contoh: restok dari supplier">
                    @error('catatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-lg-1 mb-3 d-grid">
                    <button class="btn btn-primary" type="submit" aria-label="Simpan pergerakan stok"><i class="bi bi-check-lg"></i></button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="card-title text-danger"><i class="bi bi-exclamation-triangle"></i> Notifikasi Stok Menipis</h5>
        @if ($stokMenipis->isEmpty())
            <p class="text-muted mb-0">Semua stok berada di atas batas minimum.</p>
        @else
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead><tr><th>Kode</th><th>Produk</th><th>Kategori</th><th>Stok Tersedia</th><th>Batas Minimum</th></tr></thead>
                    <tbody>
                    @foreach ($stokMenipis as $item)
                        <tr>
                            <td>{{ $item->kode }}</td>
                            <td>{{ $item->nama_produk }}</td>
                            <td>{{ $item->kategori->nama_kategori }}</td>
                            <td><span class="badge bg-danger">{{ $item->stok }}</span></td>
                            <td>{{ $item->stok_minimal }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-box-seam"></i> Stok Barang Tersedia</h5>
        <div class="table-responsive">
            <table class="table table-striped table-bordered datatable">
                <thead><tr><th>No</th><th>Kode</th><th>Produk</th><th>Kategori</th><th>Stok</th><th>Batas Minimum</th><th>Status</th></tr></thead>
                <tbody>
                @foreach ($produk as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->nama_produk }}</td>
                        <td>{{ $item->kategori->nama_kategori }}</td>
                        <td>{{ $item->stok }}</td>
                        <td>{{ $item->stok_minimal }}</td>
                        <td><span class="badge {{ $item->stok <= $item->stok_minimal ? 'bg-danger' : 'bg-success' }}">{{ $item->stok <= $item->stok_minimal ? 'Menipis' : 'Tersedia' }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-clock-history"></i> Riwayat Barang Masuk / Keluar</h5>
        <div class="table-responsive">
            <table class="table table-striped table-bordered mb-0">
                <thead><tr><th>Waktu</th><th>Kode</th><th>Produk</th><th>Pergerakan</th><th>Jumlah</th><th>Stok Sebelum</th><th>Stok Sesudah</th><th>Sumber / Catatan</th></tr></thead>
                <tbody>
                @forelse ($riwayat as $row)
                    <tr>
                        <td class="text-nowrap">{{ $row->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $row->produk_kode }}</td>
                        <td>{{ $row->nama_produk }}</td>
                        <td><span class="badge {{ $row->jenis === 'masuk' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst($row->jenis) }}</span></td>
                        <td>{{ $row->qty }}</td>
                        <td>{{ $row->stok_sebelum }}</td>
                        <td>{{ $row->stok_sesudah }}</td>
                        <td>
                            {{ ['manual' => 'Penyesuaian manual', 'penjualan' => 'Penjualan', 'pembatalan' => 'Pembatalan transaksi', 'penyesuaian' => 'Penyesuaian produk', 'stok_awal' => 'Saldo awal'][$row->sumber] ?? $row->sumber }}
                            @if ($row->catatan)<div class="small text-muted">{{ $row->catatan }}</div>@endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">Belum ada riwayat stok.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $riwayat->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection
