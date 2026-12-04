@extends('layouts.backend')

@section('content')
<div class="card border-0 shadow-sm mb-4 overflow-hidden">
    <div class="card-body p-4 p-lg-5 text-white" style="background: linear-gradient(120deg, #1d4ed8, #0f172a);">
        <span class="badge rounded-pill text-bg-light text-primary mb-3">Profil Aplikasi</span>
        <h1 class="h2 fw-bold">Kasir &amp; Transaksi</h1>
        <p class="mb-0 opacity-75" style="max-width: 680px;">
            Gegares membantu pelaku UMKM mengelola penjualan, produk, stok, dan laporan transaksi dalam satu alur kerja yang praktis.
        </p>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h2 class="h5 fw-semibold"><i class="bi bi-bullseye text-primary me-2"></i>Tujuan Pembuatan</h2>
                <p class="text-muted mb-4">Menyederhanakan pencatatan penjualan dan membantu pemilik usaha memantau operasional secara lebih teratur, akurat, dan mudah ditinjau.</p>

                <div class="rounded-3 bg-light p-3 p-lg-4 mb-4">
                    <div class="small fw-semibold text-primary text-uppercase mb-2">Visi</div>
                    <p class="mb-0">Mendukung UMKM bertumbuh melalui pengelolaan usaha yang praktis dan keputusan bisnis yang lebih terinformasi.</p>
                </div>

                <h2 class="h5 fw-semibold mb-3"><i class="bi bi-signpost-split text-primary me-2"></i>Misi</h2>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="h-100 border rounded-3 p-3">
                            <i class="bi bi-receipt text-primary fs-4"></i>
                            <p class="small mb-0 mt-2">Memudahkan proses kasir dan pencatatan transaksi.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="h-100 border rounded-3 p-3">
                            <i class="bi bi-box-seam text-primary fs-4"></i>
                            <p class="small mb-0 mt-2">Membantu pengelolaan produk dan pemantauan stok.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="h-100 border rounded-3 p-3">
                            <i class="bi bi-graph-up-arrow text-primary fs-4"></i>
                            <p class="small mb-0 mt-2">Menyajikan ringkasan dan laporan penjualan yang jelas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <span class="rounded-3 bg-primary-subtle text-primary p-3 fs-4"><i class="bi bi-headset"></i></span>
                <h2 class="h5 fw-semibold mt-3">Kontak Pengembang</h2>
                <p class="small text-muted">Hubungi kami untuk pertanyaan atau masukan terkait aplikasi.</p>
                <div class="d-grid gap-2 mt-4">
                    <a class="btn btn-outline-primary text-start" href="mailto:gegares@kasirumkm.id">
                        <i class="bi bi-envelope me-2"></i> gegares@kasirumkm.id
                    </a>
                    <a class="btn btn-outline-primary text-start" href="tel:088290134992">
                        <i class="bi bi-telephone me-2"></i> 088290134992
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
