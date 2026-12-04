@extends('layouts.backend')
@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <h5 class="card-title">{{ $show->kode_transaksi }}</h5>
        <p class="text-muted">
            {{ $show->created_at->format('d/m/Y H:i') }} &middot; Kasir: {{ $show->user->nama }}
            @if ($show->nama_pelanggan) &middot; Pelanggan: {{ $show->nama_pelanggan }} @endif
            @if ($show->no_hp) ({{ $show->no_hp }}) @endif
        </p>
        <table class="table table-bordered">
            <thead><tr><th>No</th><th>Produk</th><th class="text-end">Harga</th><th class="text-end">Qty</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
            @foreach ($show->detail as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->nama_produk }}</td>
                    <td class="text-end">Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                    <td class="text-end">{{ $d->qty }}</td>
                    <td class="text-end">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
                <tr><th colspan="4" class="text-end">Total</th><th class="text-end">Rp {{ number_format($show->total, 0, ',', '.') }}</th></tr>
                <tr><th colspan="4" class="text-end">Bayar</th><td class="text-end">Rp {{ number_format($show->bayar, 0, ',', '.') }}</td></tr>
                <tr><th colspan="4" class="text-end">Kembalian</th><td class="text-end">Rp {{ number_format($show->kembalian, 0, ',', '.') }}</td></tr>
            </tfoot>
        </table>
    </div>
    <div class="card-footer bg-white">
        <a href="{{ route('backend.transaksi.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('kasir.struk', $show->id) }}" target="_blank" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak Struk</a>
    </div>
</div>

{{-- ====== INVOICE PDF + WHATSAPP ====== --}}
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="card-title"><i class="bi bi-whatsapp text-success"></i> Invoice &amp; WhatsApp</h5>

        @if (session('wa_link'))
            <div class="alert alert-success d-flex justify-content-between align-items-center">
                <span>Link WhatsApp siap. Lampirkan file invoice PDF (unduh dulu) saat chat terbuka.</span>
                <a href="{{ session('wa_link') }}" target="_blank" rel="noopener" class="btn btn-success btn-sm">Buka WhatsApp</a>
            </div>
        @endif

        <div class="mb-3">
            <a href="{{ route('kasir.invoice', $show->id) }}" target="_blank" class="btn btn-outline-primary"><i class="bi bi-file-earmark-pdf"></i> Lihat Invoice PDF</a>
            <a href="{{ route('backend.invoice.unduh', $show->id) }}" class="btn btn-outline-secondary"><i class="bi bi-download"></i> Unduh</a>
        </div>

        <form action="{{ route('backend.invoice.kirim', $show->id) }}" method="post" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-4">
                <label class="form-label mb-1">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', $show->nama_pelanggan) }}" class="form-control" placeholder="Opsional">
            </div>
            <div class="col-md-4">
                <label class="form-label mb-1">No. WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $show->no_hp) }}" class="form-control @error('no_hp') is-invalid @enderror" placeholder="08xxxxxxxxxx">
                @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <button class="btn btn-success"><i class="bi bi-send"></i> Kirim Invoice ke WhatsApp</button>
            </div>
        </form>

        <h6 class="mt-4">Riwayat pengiriman transaksi ini</h6>
        <table class="table table-sm">
            <thead><tr><th>Waktu</th><th>Tujuan</th><th>Mode</th><th>Status</th><th>Keterangan</th></tr></thead>
            <tbody>
            @forelse ($show->riwayatWa as $r)
                <tr>
                    <td>{{ $r->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $r->no_tujuan }}</td>
                    <td>{{ $r->driver }}</td>
                    <td>{{ $r->status }}</td>
                    <td class="small">
                        @if ($r->status === 'manual') <a href="{{ $r->respons }}" target="_blank" rel="noopener">Buka WhatsApp</a>
                        @else {{ $r->respons }} @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted text-center">Belum pernah dikirim.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
