<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <title>Login - Gegares</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #1f2937; }</style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">
<div class="card shadow" style="width: 380px;">
    <div class="card-body p-4">
        <div class="text-center mb-4">
            <img src="{{ asset('images/gegares-logo.svg') }}" alt="Gegares" style="width: 220px; max-width: 100%; height: auto;">
        </div>
        <p class="text-center text-muted mb-4">Silakan login</p>

        @if (session('error'))
            <div class="alert alert-danger py-2">{{ session('error') }}</div>
        @endif

        <form action="{{ route('login.proses') }}" method="post">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="text" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan Email">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan Password">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button class="btn btn-primary w-100" type="submit">Login</button>
        </form>
    </div>
</div>
</body>
</html>
