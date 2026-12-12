@extends('layouts.backend')

@section('content')
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-download"></i> Unduh Backup</h5>
                <p class="text-muted">Unduh data aplikasi dan gambar produk dalam satu file ZIP.</p>
                <a href="{{ route('backend.backup.download') }}" class="btn btn-primary">
                    <i class="bi bi-download"></i> Unduh Backup
                </a>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-arrow-counterclockwise"></i> Pulihkan Backup</h5>
                <div class="alert alert-warning">
                    Pemulihan akan mengganti seluruh data aplikasi dan gambar produk saat ini dengan isi backup.
                    Pastikan unduh backup terbaru sebelum melanjutkan.
                </div>
                <form action="{{ route('backend.backup.restore') }}" method="POST" enctype="multipart/form-data"
                      onsubmit="return confirm('Semua data dan gambar saat ini akan diganti. Lanjutkan pemulihan backup?')">
                    @csrf
                    <div class="mb-3">
                        <label for="backup_file" class="form-label">File backup (.zip)</label>
                        <input type="file" id="backup_file" name="backup_file" accept=".zip"
                               class="form-control @error('backup_file') is-invalid @enderror" required>
                        @error('backup_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input @error('confirmation') is-invalid @enderror" type="checkbox"
                               name="confirmation" id="confirmation" value="1" required>
                        <label class="form-check-label" for="confirmation">
                            Saya paham bahwa data sekarang akan ditimpa.
                        </label>
                        @error('confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-arrow-counterclockwise"></i> Pulihkan Backup
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
