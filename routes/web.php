<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\LowStockController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RestockController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Halaman perkenalan. Pengguna yang sudah masuk langsung ke dasbor.
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('landing.index');
})->name('home');

// Rute khusus pengguna yang belum login (tamu)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Rute khusus pengguna yang sudah login dan terverifikasi tokonya
Route::middleware(['auth', 'tenant'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // STR-001 & STR-007: Dashboard Utama dan Laporan Penjualan & Keuntungan
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports.index');

    // STR-002: Manajemen Kategori dan Produk
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class);

    // STR-003: Pencatatan Barang Masuk, Koreksi, Penyesuaian Stok, dan Riwayat Mutasi
    Route::prefix('stock-ins')->name('stock-ins.')->group(function () {
        Route::get('/', [StockInController::class, 'index'])->name('index');
        Route::get('/create', [StockInController::class, 'create'])->name('create');
        Route::post('/', [StockInController::class, 'store'])->name('store');
        Route::get('/adjustment', [StockInController::class, 'createAdjustment'])->name('adjustment.create');
        Route::post('/adjustment', [StockInController::class, 'storeAdjustment'])->name('adjustment.store');
        Route::get('/mutations', [StockInController::class, 'mutations'])->name('mutations');
        Route::get('/{stockIn}/edit', [StockInController::class, 'edit'])->name('edit');
        Route::put('/{stockIn}', [StockInController::class, 'update'])->name('update');
    });

    // STR-006: Peringatan Stok Menipis
    Route::get('/low-stock', [LowStockController::class, 'index'])->name('low-stock.index');

    // STR-004: Transaksi Penjualan (Kasir)
    Route::resource('transactions', TransactionController::class)->only(['index', 'create', 'store', 'show']);

    // STR-005: Manajemen Utang / Kasbon Pelanggan
    Route::prefix('debts')->name('debts.')->group(function () {
        Route::get('/', [DebtController::class, 'index'])->name('index');
        Route::get('/create', [DebtController::class, 'create'])->name('create');
        Route::post('/', [DebtController::class, 'store'])->name('store');
        Route::get('/{debt}', [DebtController::class, 'show'])->name('show');
        Route::post('/{debt}/payments', [DebtController::class, 'storePayment'])->name('payments.store');
    });

    // STR-008: Rekomendasi Restock
    Route::get('/restock', [RestockController::class, 'index'])->name('restock.index');
});