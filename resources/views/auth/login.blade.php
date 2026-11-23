@extends('layouts.guest')

@section('title', 'Masuk ke WarungKu')

@section('content')
    <h2 class="h5 fw-bold text-dark mb-1">Selamat Datang Kembali</h2>
    <p class="text-muted small mb-4">Masuk menggunakan username dan password toko Anda.</p>

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="username" class="form-label fw-semibold small">Username</label>
            <input
                type="text"
                class="form-control @error('username') is-invalid @enderror"
                id="username"
                name="username"
                value="{{ old('username') }}"
                placeholder="Masukkan username Anda"
                required
                autofocus
            >
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small">Password</label>
            <input
                type="password"
                class="form-control @error('password') is-invalid @enderror"
                id="password"
                name="password"
                placeholder="Masukkan password Anda"
                required
            >
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label small text-muted" for="remember">
                Ingat sesi saya di perangkat ini
            </label>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
        </button>
    </form>

    <hr class="my-4">

    <p class="text-center text-muted small mb-0">
        Belum mendaftarkan warung Anda?
        <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Daftar toko baru</a>
    </p>
@endsection