@extends('layouts.guest')

@section('title', 'Masuk ke WarungKu')

@section('content')
    <h2 class="h5 fw-bold text-dark mb-1">Selamat Datang Kembali</h2>
    <p class="text-muted small mb-4">Masuk menggunakan username dan password toko Anda.</p>

    @if (session('lockout_seconds'))
        <div class="alert alert-warning border-warning-subtle small" id="lockoutAlert" role="alert">
            <i class="bi bi-lock-fill me-1"></i>
            Akses login sementara dikunci karena terlalu banyak percobaan gagal.
            Silakan tunggu <strong id="countdown">{{ session('lockout_seconds') }}</strong> detik.
        </div>
    @endif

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
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="form-label fw-semibold small mb-0">Password</label>
                <a href="{{ route('password.request') }}" class="text-decoration-none small">Lupa password?</a>
            </div>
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

        <button
            type="submit"
            id="loginBtn"
            class="btn btn-primary w-100 py-2 fw-semibold"
            {{ session('lockout_seconds') ? 'disabled' : '' }}
        >
            <i class="bi bi-box-arrow-in-right me-1"></i>
            <span id="loginBtnText">
                {{ session('lockout_seconds') ? 'Tunggu (' . session('lockout_seconds') . ' dtk)' : 'Masuk' }}
            </span>
        </button>
    </form>

    <hr class="my-4">

    <p class="text-center text-muted small mb-0">
        Belum mendaftarkan warung Anda?
        <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Daftar toko baru</a>
    </p>

    @if (session('lockout_seconds'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                let remaining = {{ (int) session('lockout_seconds') }};
                const countdownEl = document.getElementById('countdown');
                const loginBtn = document.getElementById('loginBtn');
                const loginBtnText = document.getElementById('loginBtnText');
                const lockoutAlert = document.getElementById('lockoutAlert');

                const timer = setInterval(function () {
                    remaining--;
                    if (remaining > 0) {
                        if (countdownEl) countdownEl.textContent = remaining;
                        if (loginBtnText) loginBtnText.textContent = 'Tunggu (' + remaining + ' dtk)';
                    } else {
                        clearInterval(timer);
                        if (loginBtn) loginBtn.disabled = false;
                        if (loginBtnText) loginBtnText.textContent = 'Masuk';
                        if (lockoutAlert) {
                            lockoutAlert.classList.remove('alert-warning');
                            lockoutAlert.classList.add('alert-info');
                            lockoutAlert.innerHTML = '<i class="bi bi-unlock-fill me-1"></i> Waktu tunggu selesai. Silakan coba masuk kembali.';
                        }
                    }
                }, 1000);
            });
        </script>
    @endif
@endsection