<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman form registrasi toko & pemilik.
     */
    public function showRegister(): View
    {
        return view('auth.register', [
            'questions' => User::SECURITY_QUESTIONS,
        ]);
    }

    /**
     * Memproses pendaftaran toko baru dan akun pemilik.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'owner_name'        => ['required', 'string', 'max:255'],
            'store_name'        => ['required', 'string', 'max:255'],
            'username'          => ['required', 'string', 'alpha_dash', 'min:4', 'max:50', 'unique:users,username'],
            'password'          => ['required', 'string', 'min:6', 'confirmed'],
            'security_question' => ['required', 'string', Rule::in(User::SECURITY_QUESTIONS)],
            'security_answer'   => ['required', 'string', 'min:2', 'max:100'],
        ], [
            'owner_name.required'        => 'Nama pemilik wajib diisi.',
            'store_name.required'        => 'Nama toko wajib diisi.',
            'username.required'          => 'Username wajib diisi.',
            'username.alpha_dash'        => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.min'               => 'Username minimal 4 karakter.',
            'username.unique'            => 'Username sudah digunakan, silakan pilih username lain.',
            'password.required'          => 'Password wajib diisi.',
            'password.min'               => 'Password minimal 6 karakter.',
            'password.confirmed'         => 'Konfirmasi password tidak cocok.',
            'security_question.required' => 'Pertanyaan keamanan wajib dipilih.',
            'security_question.in'       => 'Pilihan pertanyaan keamanan tidak valid.',
            'security_answer.required'   => 'Jawaban keamanan wajib diisi.',
            'security_answer.min'        => 'Jawaban keamanan minimal 2 karakter.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $tenant = Tenant::create([
                'name' => $validated['store_name'],
            ]);

            return User::create([
                'tenant_id'         => $tenant->id,
                'name'              => $validated['owner_name'],
                'username'          => $validated['username'],
                'password'          => $validated['password'],
                'role'              => 'owner',
                'security_question' => $validated['security_question'],
                'security_answer'   => mb_strtolower(trim($validated['security_answer'])),
            ]);
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang di WarungKu.');
    }

    /**
     * Menampilkan halaman form login.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses autentikasi login dengan pembatasan percobaan gagal (maksimal 5x).
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $throttleKey = $this->throttleKey($request);
        $maxAttempts = 5;
        $decaySeconds = 60;

        // Cek apakah percobaan login sudah mencapai batas maksimum
        if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('username'))
                ->with('lockout_seconds', $seconds)
                ->withErrors([
                    'username' => "Terlalu banyak percobaan login gagal. Silakan coba lagi dalam {$seconds} detik.",
                ]);
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Login berhasil! Selamat beraktivitas.');
        }

        // Catat kegagalan login ke RateLimiter
        RateLimiter::hit($throttleKey, $decaySeconds);
        $remaining = RateLimiter::remaining($throttleKey, $maxAttempts);

        if ($remaining <= 0) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('username'))
                ->with('lockout_seconds', $seconds)
                ->withErrors([
                    'username' => "Terlalu banyak percobaan login gagal (5 kali salah). Form dikunci selama {$seconds} detik.",
                ]);
        }

        return back()
            ->withInput($request->only('username'))
            ->withErrors([
                'username' => "Username atau password salah. Sisa percobaan: {$remaining} kali lagi.",
            ]);
    }

    /**
     * Menampilkan halaman form lupa password.
     */
    public function showForgotPassword(): View
    {
        return view('auth.forgot-password', [
            'questions' => User::SECURITY_QUESTIONS,
        ]);
    }

    /**
     * Memproses verifikasi pertanyaan keamanan dan mengatur ulang password.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username'          => ['required', 'string'],
            'security_question' => ['required', 'string', Rule::in(User::SECURITY_QUESTIONS)],
            'security_answer'   => ['required', 'string'],
            'password'          => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'username.required'          => 'Username wajib diisi.',
            'security_question.required' => 'Pertanyaan keamanan wajib dipilih.',
            'security_question.in'       => 'Pilihan pertanyaan keamanan tidak valid.',
            'security_answer.required'   => 'Jawaban keamanan wajib diisi.',
            'password.required'          => 'Password baru wajib diisi.',
            'password.min'               => 'Password baru minimal 6 karakter.',
            'password.confirmed'         => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = User::where('username', $validated['username'])->first();

        if (! $user || empty($user->security_question) || empty($user->security_answer)) {
            return back()
                ->withInput($request->only('username', 'security_question'))
                ->withErrors([
                    'username' => 'Akun tidak ditemukan atau belum memiliki pertanyaan keamanan.',
                ]);
        }

        $normalizedAnswer = mb_strtolower(trim($validated['security_answer']));

        if ($user->security_question !== $validated['security_question'] || ! Hash::check($normalizedAnswer, $user->security_answer)) {
            return back()
                ->withInput($request->only('username', 'security_question'))
                ->withErrors([
                    'security_answer' => 'Pertanyaan keamanan atau jawaban yang Anda masukkan tidak sesuai.',
                ]);
        }

        $user->update([
            'password' => $validated['password'],
        ]);

        // Bersihkan kunci login jika akun sebelumnya terkunci akibat salah password
        RateLimiter::clear(Str::transliterate(Str::lower($user->username) . '|' . $request->ip()));

        return redirect()->route('login')
            ->with('success', 'Password berhasil diatur ulang! Silakan masuk menggunakan password baru Anda.');
    }

    /**
     * Mengakhiri sesi pengguna (logout).
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    /**
     * Membuat kunci unik pembatasan login berdasarkan username dan alamat IP.
     */
    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(Str::lower((string) $request->input('username')) . '|' . $request->ip());
    }
}