@extends('layouts.guest')

@section('title', 'Daftar Toko Baru')

@section('content')
    <h2 class="h5 fw-bold text-dark mb-1">Daftarkan Warung Anda</h2>
    <p class="text-muted small mb-4">Buat akun pemilik dan mulai kelola stok warung secara digital.</p>

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="owner_name" class="form-label fw-semibold small">Nama Pemilik</label>
            <input
                type="text"
                class="form-control @error('owner_name') is-invalid @enderror"
                id="owner_name"
                name="owner_name"
                value="{{ old('owner_name') }}"
                placeholder="Contoh: Budi Santoso"
                required
                autofocus
            >
            @error('owner_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="store_name" class="form-label fw-semibold small">Nama Toko / Warung</label>
            <input
                type="text"
                class="form-control @error('store_name') is-invalid @enderror"
                id="store_name"
                name="store_name"
                value="{{ old('store_name') }}"
                placeholder="Contoh: Toko Ali Akbar"
                required
            >
            @error('store_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="username" class="form-label fw-semibold small">Username</label>
            <input
                type="text"
                class="form-control @error('username') is-invalid @enderror"
                id="username"
                name="username"
                value="{{ old('username') }}"
                placeholder="Minimal 4 karakter (huruf/angka)"
                required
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
                placeholder="Minimal 6 karakter"
                required
            >
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password</label>
            <input
                type="password"
                class="form-control"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Ulangi password di atas"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-shop-window me-1"></i> Daftar Sekarang
        </button>
    </form>

    <hr class="my-4">

    <p class="text-center text-muted small mb-0">
        Sudah punya akun toko?
        <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Masuk di sini</a>
    </p>
@endsection