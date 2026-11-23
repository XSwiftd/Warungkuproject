@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Ringkasan Toko')

@section('content')
    {{-- Kartu Sambutan Toko --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="badge bg-primary-subtle text-primary mb-2">Akun Pemilik Aktif</span>
                    <h2 class="h4 fw-bold text-dark mb-1">Halo, {{ auth()->user()->name }}!</h2>
                    <p class="text-muted mb-0">
                        Selamat datang di panel pengelolaan <strong>{{ auth()->user()->tenant->name }}</strong>.
                        Pantau stok barang, transaksi harian, dan piutang pelanggan dalam satu tempat.
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="p-3 bg-light rounded-3 border d-inline-block text-start">
                        <small class="text-muted d-block">ID Toko (Multi-Tenant)</small>
                        <span class="fw-bold text-dark">#TENANT-{{ str_pad(auth()->user()->tenant_id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan Metrik Utama (Akan dihubungkan ke data transaksi pada STR-007) --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold">Penjualan Hari Ini</span>
                        <span class="bg-primary-subtle text-primary rounded-3 p-2">
                            <i class="bi bi-cash-stack"></i>
                        </span>
                    </div>
                    <h3 class="h5 fw-bold text-dark mb-1">Rp 0</h3>
                    <small class="text-muted">Total omzet hari ini</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold">Jumlah Transaksi</span>
                        <span class="bg-success-subtle text-success rounded-3 p-2">
                            <i class="bi bi-receipt"></i>
                        </span>
                    </div>
                    <h3 class="h5 fw-bold text-dark mb-1">0 Transaksi</h3>
                    <small class="text-muted">Transaksi tercatat hari ini</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold">Stok Menipis</span>
                        <span class="bg-warning-subtle text-warning rounded-3 p-2">
                            <i class="bi bi-exclamation-triangle"></i>
                        </span>
                    </div>
                    <h3 class="h5 fw-bold text-dark mb-1">0 Produk</h3>
                    <small class="text-muted">Perlu segera dicek</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold">Utang Belum Lunas</span>
                        <span class="bg-danger-subtle text-danger rounded-3 p-2">
                            <i class="bi bi-wallet2"></i>
                        </span>
                    </div>
                    <h3 class="h5 fw-bold text-dark mb-1">Rp 0</h3>
                    <small class="text-muted">Total bon pelanggan aktif</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Informasi Kesiapan Modul --}}
    <div class="alert alert-info border-0 shadow-sm rounded-4 mb-0">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-info-circle-fill fs-4"></i>
            <div>
                <div class="fw-semibold">Fondasi Sistem &amp; Multi-Tenant Siap</div>
                <small>Menu navigasi di sebelah kiri akan otomatis aktif seiring integrasi modul Produk, Stok Masuk, Kasir, Utang, Laporan, dan Rekomendasi Restock.</small>
            </div>
        </div>
    </div>
@endsection