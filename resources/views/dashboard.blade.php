@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Ringkasan Toko')

@section('content')
    {{-- Kartu Sambutan & Pintasan Cepat --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center g-3">
                <div class="col-lg-7">
                    <span class="badge bg-primary-subtle text-primary mb-2">
                        #TENANT-{{ str_pad($tenantId, 4, '0', STR_PAD_LEFT) }} &bull; Akun Pemilik Aktif
                    </span>
                    <h2 class="h4 fw-bold text-dark mb-1">Halo, {{ auth()->user()->name }}!</h2>
                    <p class="text-muted mb-0">
                        Ringkasan operasional <strong>{{ auth()->user()->tenant->name }}</strong> hari ini ({{ now()->translatedFormat('d F Y') }}).
                    </p>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                        @if (Route::has('transactions.create'))
                            <a href="{{ route('transactions.create') }}" class="btn btn-primary fw-semibold">
                                <i class="bi bi-plus-circle me-1"></i> Transaksi Baru
                            </a>
                        @endif
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-primary fw-semibold">
                            <i class="bi bi-bar-chart-line me-1"></i> Laporan Penjualan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 4 Kartu Ringkasan Metrik Real-Time --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('reports.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="text-muted small fw-semibold">Penjualan Hari Ini</span>
                            <span class="bg-primary-subtle text-primary rounded-3 p-2">
                                <i class="bi bi-cash-stack"></i>
                            </span>
                        </div>
                        <h3 class="h5 fw-bold text-dark mb-1">
                            Rp {{ number_format($todaySalesTotal, 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">Total omzet tercatat hari ini</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ Route::has('transactions.index') ? route('transactions.index') : route('reports.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="text-muted small fw-semibold">Jumlah Transaksi</span>
                            <span class="bg-success-subtle text-success rounded-3 p-2">
                                <i class="bi bi-receipt"></i>
                            </span>
                        </div>
                        <h3 class="h5 fw-bold text-dark mb-1">
                            {{ number_format($todayTransactionCount, 0, ',', '.') }} Transaksi
                        </h3>
                        <small class="text-muted">Transaksi selesai hari ini</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ Route::has('low-stock.index') ? route('low-stock.index') : '#' }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="text-muted small fw-semibold">Stok Menipis</span>
                            <span class="bg-warning-subtle text-warning rounded-3 p-2">
                                <i class="bi bi-exclamation-triangle"></i>
                            </span>
                        </div>
                        <h3 class="h5 fw-bold {{ $lowStockCount > 0 ? 'text-warning' : 'text-dark' }} mb-1">
                            {{ number_format($lowStockCount, 0, ',', '.') }} Produk
                        </h3>
                        <small class="text-muted">Stok menyentuh batas minimum</small>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ Route::has('debts.index') ? route('debts.index') : '#' }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="text-muted small fw-semibold">Utang Belum Lunas</span>
                            <span class="bg-danger-subtle text-danger rounded-3 p-2">
                                <i class="bi bi-wallet2"></i>
                            </span>
                        </div>
                        <h3 class="h5 fw-bold {{ $unpaidDebtTotal > 0 ? 'text-danger' : 'text-dark' }} mb-1">
                            Rp {{ number_format($unpaidDebtTotal, 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">Total sisa kasbon pelanggan</small>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Pemantauan Cepat: Transaksi Terbaru & Peringatan Stok Menipis --}}
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <h3 class="h6 fw-bold text-dark mb-0">
                        <i class="bi bi-clock-history text-primary me-1"></i> Transaksi Terbaru
                    </h3>
                    @if (Route::has('transactions.index'))
                        <a href="{{ route('transactions.index') }}" class="text-decoration-none small fw-semibold">
                            Lihat Semua
                        </a>
                    @endif
                </div>
                <div class="card-body p-0">
                    @if ($recentTransactions->isEmpty())
                        <div class="text-center py-5 px-3">
                            <i class="bi bi-receipt text-muted fs-2 d-block mb-2"></i>
                            <p class="text-muted small mb-0">Belum ada transaksi tercatat pada toko ini.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light small">
                                    <tr>
                                        <th class="ps-4">No. Invoice</th>
                                        <th>Tanggal</th>
                                        <th>Metode</th>
                                        <th class="text-end pe-4">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    @foreach ($recentTransactions as $tx)
                                        <tr>
                                            <td class="ps-4 fw-semibold">
                                                @if (Route::has('transactions.show'))
                                                    <a href="{{ route('transactions.show', $tx->id) }}" class="text-decoration-none">
                                                        {{ $tx->invoice_number }}
                                                    </a>
                                                @else
                                                    {{ $tx->invoice_number }}
                                                @endif
                                            </td>
                                            <td class="text-muted">
                                                {{ \Carbon\Carbon::parse($tx->transaction_date)->translatedFormat('d M Y') }}
                                            </td>
                                            <td>
                                                @if (in_array(strtolower($tx->payment_method), ['debt', 'utang', 'kasbon'], true))
                                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Utang</span>
                                                @else
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Tunai</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4 fw-semibold">
                                                Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <h3 class="h6 fw-bold text-dark mb-0">
                        <i class="bi bi-exclamation-circle text-warning me-1"></i> Peringatan Stok Menipis
                    </h3>
                    @if (Route::has('low-stock.index'))
                        <a href="{{ route('low-stock.index') }}" class="text-decoration-none small fw-semibold">
                            Cek Detail
                        </a>
                    @endif
                </div>
                <div class="card-body p-0">
                    @if ($lowStockProducts->isEmpty())
                        <div class="text-center py-5 px-3">
                            <i class="bi bi-check-circle text-success fs-2 d-block mb-2"></i>
                            <p class="text-muted small mb-0">Semua stok produk berada di atas batas minimum.</p>
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($lowStockProducts as $prod)
                                <li class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-semibold text-dark small">{{ $prod->name }}</div>
                                        <small class="text-muted">Batas minimum: {{ $prod->min_stock }} {{ $prod->unit }}</small>
                                    </div>
                                    <span class="badge {{ $prod->stock === 0 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                        Sisa {{ $prod->stock }} {{ $prod->unit }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection