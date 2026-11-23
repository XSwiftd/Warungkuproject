<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Arahkan halaman utama ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rute khusus pengguna yang belum login (tamu)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Rute khusus pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});