<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul ?? 'Admin' }} - Kasir UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .sidebar { min-height: 100vh; width: 230px; background: #1f2937; }
        .sidebar a { color: #cbd5e1; text-decoration: none; display: block; padding: .65rem 1.25rem; }
        .sidebar a:hover, .sidebar a.active { background: #111827; color: #fff; }
        .sidebar .brand { color: #fff; font-weight: 700; padding: 1rem 1.25rem; font-size: 1.1rem; }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar flex-shrink-0">
        <div class="brand"><i class="bi bi-shop"></i> Kasir UMKM</div>
        <a href="{{ route('backend.beranda') }}" class="{{ request()->routeIs('backend.beranda') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Beranda</a>
        <a href="{{ route('backend.kategori.index') }}" class="{{ request()->routeIs('backend.kategori.*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Kategori</a>
        <a href="{{ route('backend.supplier.index') }}" class="{{ request()->routeIs('backend.supplier.*') ? 'active' : '' }}"><i class="bi bi-truck"></i> Supplier</a>
        <a href="{{ route('backend.produk.index') }}" class="{{ request()->routeIs('backend.produk.*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Produk &amp; Stok</a>
        <a href="{{ route('backend.transaksi.index') }}" class="{{ request()->routeIs('backend.transaksi.*') ? 'active' : '' }}"><i class="bi bi-receipt"></i> Transaksi</a>
        <a href="{{ route('backend.laporan.form') }}" class="{{ request()->routeIs('backend.laporan.*') ? 'active' : '' }}"><i class="bi bi-printer"></i> Laporan</a>
        <a href="{{ route('backend.tentang') }}" class="{{ request()->routeIs('backend.tentang') ? 'active' : '' }}"><i class="bi bi-info-circle"></i> Profil Aplikasi</a>
        <a href="{{ route('kasir.index') }}"><i class="bi bi-cash-coin"></i> Buka Kasir</a>
    </aside>

    <div class="flex-grow-1">
        <nav class="navbar bg-white border-bottom px-3">
            <span class="fw-semibold">{{ $judul ?? '' }}</span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">{{ Auth::user()->nama }} (Admin)</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                </form>
            </div>
        </nav>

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
