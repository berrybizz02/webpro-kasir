<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <title>{{ $judul ?? 'Admin' }} - Gegares</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .sidebar { min-height: 100vh; width: 230px; background: #1f2937; }
        .sidebar a { color: #cbd5e1; text-decoration: none; display: block; padding: .65rem 1.25rem; }
        .sidebar a:hover, .sidebar a.active { background: #111827; color: #fff; }
        .sidebar .brand { padding: .85rem 1.25rem; }
        .sidebar .brand img { width: 190px; max-width: 100%; height: auto; display: block; }
        .sidebar .grup { color: #6b7280; font-size: .7rem; letter-spacing: .08em; padding: .9rem 1.25rem .25rem; text-transform: uppercase; }
        @media print { .sidebar, .navbar { display: none !important; } main { padding: 0 !important; } }
    </style>
</head>
<body>
@php
    $u = Auth::user();
    $role = (int) $u->role;              // 0 = Kasir, 1 = Admin, 2 = Super Admin
    $isSuper = $role === 2;
    $peran = match ($role) { 2 => 'Super Admin', 1 => 'Administrator', default => 'Kasir' };
@endphp
<div class="d-flex">
    <aside class="sidebar flex-shrink-0">
        <div class="brand">
            <img src="{{ asset('images/gegares-logo.svg') }}" alt="Gegares">
        </div>
        @if ($isSuper)
            <div class="grup">Super Admin</div>
            <a href="{{ route('backend.pengguna.index') }}" class="{{ request()->routeIs('backend.pengguna.*') ? 'active' : '' }}"><i class="bi bi-people"></i> Kelola Pengguna</a>
            <a href="{{ route('backend.activitylog') }}" class="{{ request()->routeIs('backend.activitylog') ? 'active' : '' }}"><i class="bi bi-clock-history"></i> Activity Log</a>
            <a href="{{ route('backend.backup') }}" class="{{ request()->routeIs('backend.backup') ? 'active' : '' }}"><i class="bi bi-download"></i> Backup Data</a>
        @else
            <a href="{{ route('backend.beranda') }}" class="{{ request()->routeIs('backend.beranda') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Beranda</a>

            <div class="grup">Data Master</div>
            <a href="{{ route('backend.kategori.index') }}" class="{{ request()->routeIs('backend.kategori.*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Kategori</a>
            <a href="{{ route('backend.supplier.index') }}" class="{{ request()->routeIs('backend.supplier.*') ? 'active' : '' }}"><i class="bi bi-truck"></i> Supplier</a>
            <a href="{{ route('backend.produk.index') }}" class="{{ request()->routeIs('backend.produk.*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Produk &amp; Stok</a>
            <a href="{{ route('backend.stok.index') }}" class="{{ request()->routeIs('backend.stok.*') ? 'active' : '' }}"><i class="bi bi-boxes"></i> Manajemen Stok</a>

            <div class="grup">Transaksi</div>
            <a href="{{ route('backend.transaksi.index') }}" class="{{ request()->routeIs('backend.transaksi.*') ? 'active' : '' }}"><i class="bi bi-receipt"></i> Transaksi</a>
            <a href="{{ route('backend.riwayatwa') }}" class="{{ request()->routeIs('backend.riwayatwa') ? 'active' : '' }}"><i class="bi bi-whatsapp"></i> Riwayat Invoice WA</a>

            <div class="grup">Laporan</div>
            <a href="{{ route('backend.laporan.penjualan') }}" class="{{ request()->routeIs('backend.laporan.penjualan*') ? 'active' : '' }}"><i class="bi bi-bar-chart-line"></i> Laporan Penjualan</a>
            <a href="{{ route('backend.laporan.stok') }}" class="{{ request()->routeIs('backend.laporan.stok*') ? 'active' : '' }}"><i class="bi bi-boxes"></i> Laporan Stok</a>
            <a href="{{ route('backend.laporan.labarugi') }}" class="{{ request()->routeIs('backend.laporan.labarugi') ? 'active' : '' }}"><i class="bi bi-cash-stack"></i> Laba Rugi</a>
            <a href="{{ route('backend.laporan.form') }}" class="{{ request()->routeIs('backend.laporan.form') ? 'active' : '' }}"><i class="bi bi-printer"></i> Cetak Transaksi</a>

            <div class="grup">Lainnya</div>
            <a href="{{ route('backend.tentang') }}" class="{{ request()->routeIs('backend.tentang') ? 'active' : '' }}"><i class="bi bi-info-circle"></i> Profile</a>
            <a href="{{ route('kasir.index') }}"><i class="bi bi-cash-coin"></i> Buka Kasir</a>
        @endif
    </aside>

    <div class="flex-grow-1" style="min-width:0">
        <nav class="navbar bg-white border-bottom px-3">
            <span class="fw-semibold">{{ $judul ?? '' }}</span>

            {{-- Menu user di kanan atas (seperti contoh modul): Profil Saya + Keluar --}}
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold" style="width:36px;height:36px;">{{ strtoupper(mb_substr($u->nama, 0, 1)) }}</span>
                    <span class="d-none d-md-block text-start lh-sm">
                        <span class="d-block small fw-semibold">{{ $u->nama }}</span>
                        <span class="d-block text-muted" style="font-size:.75rem">{{ $peran }}</span>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><h6 class="dropdown-header">{{ $u->email }}</h6></li>
                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalProfil"><i class="bi bi-person"></i> Profil Saya</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('form-keluar').submit();"><i class="bi bi-power"></i> Keluar</a></li>
                </ul>
                <form id="form-keluar" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </div>
        </nav>

        <div class="modal fade" id="modalProfil" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header"><h5 class="modal-title">Profil Saya</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <table class="table table-sm mb-0">
                            <tr><th style="width:35%">Nama</th><td>{{ $u->nama }}</td></tr>
                            <tr><th>Email</th><td>{{ $u->email }}</td></tr>
                            <tr><th>Hak Akses</th><td>{{ $peran }}</td></tr>
                            <tr><th>No. HP</th><td>{{ $u->hp ?: '-' }}</td></tr>
                        </table>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button></div>
                </div>
            </div>
        </div>

        <main class="p-4">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $('.datatable').DataTable({ language: { url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' } });

    @if (session('success'))
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: @json(session('success')) });
    @endif
    @if (session('error'))
        Swal.fire({ icon: 'error', title: 'Gagal', text: @json(session('error')) });
    @endif

    $(document).on('click', '.show_confirm', function (e) {
        e.preventDefault();
        const form = $(this).closest('form');
        Swal.fire({
            title: 'Konfirmasi Hapus Data?',
            html: 'Data <strong>' + $('<div>').text($(this).data('konf-delete')).html() + '</strong> tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then((r) => { if (r.isConfirmed) form.trigger('submit'); });
    });
</script>
@stack('scripts')
</body>
</html>