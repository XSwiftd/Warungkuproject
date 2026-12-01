@extends('layouts.guest')

@section('title', 'Lupa Password')

@section('content')
    <h2 class="h5 fw-bold text-dark mb-1">Atur Ulang Password</h2>
    <p class="text-muted small mb-4">Masukkan username dan jawaban pertanyaan keamanan Anda untuk membuat password baru.</p>

    <form method="POST" action="{{ route('password.update') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="username" class="form-label fw-semibold small">Username Akun</label>
            <input
                type="text"
                class="form-control @error('username') is-invalid @enderror"
                id="username"
                name="username"
                value="{{ old('username') }}"
                placeholder="Masukkan username toko Anda"
                required
                autofocus
            >
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="security_question" class="form-label fw-semibold small">Pertanyaan Keamanan</label>
            <select
                class="form-select @error('security_question') is-invalid @enderror"
                id="security_question"
                name="security_question"
                required
            >
                <option value="" disabled {{ old('security_question') ? '' : 'selected' }}>-- Pilih pertanyaan keamanan Anda --</option>
                @foreach ($questions as $question)
                    <option value="{{ $question }}" {{ old('security_question') === $question ? 'selected' : '' }}>
                        {{ $question }}
                    </option>
                @endforeach
            </select>
            @error('security_question')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="security_answer" class="form-label fw-semibold small">Jawaban Keamanan</label>
            <input
                type="text"
                class="form-control @error('security_answer') is-invalid @enderror"
                id="security_answer"
                name="security_answer"
                value="{{ old('security_answer') }}"
                placeholder="Masukkan jawaban keamanan Anda"
                required
            >
            @error('security_answer')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <hr class="my-3">

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small">Password Baru</label>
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
            <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password Baru</label>
            <input
                type="password"
                class="form-control"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Ulangi password baru di atas"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-key me-1"></i> Simpan Password Baru
        </button>
    </form>

    <hr class="my-4">

    <p class="text-center text-muted small mb-0">
        Ingat password Anda?
        <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Kembali ke halaman login</a>
    </p>
@endsection