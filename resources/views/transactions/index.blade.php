@extends('layouts.app')

@section('title', 'Transaksi Penjualan')
@section('page-title', 'Transaksi Penjualan')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h5 fw-bold text-dark mb-1">Riwayat Transaksi Kasir</h2>
            <p class="text-muted small mb-0">Kelola pencatatan penjualan tunai maupun kasbon pelanggan secara terintegrasi dengan stok barang.</p>
        </div>
        <div>
            <a href="{{ route('transactions.create') }}" class="btn btn-primary fw-semibold">
                <i class="bi bi-cart-plus me-1"></i> Transaksi Baru
            </a>
        </div>
    </div>

    {{-- Kartu Ringkasan Transaksi --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted d-block fw-semibold">Jumlah Transaksi</small>
                        <div class="fs-4 fw-bold text-dark mt-1">{{ number_format($totalTransactions, 0, ',', '.') }} Nota</div>
                        <small class="text-muted">Sesuai filter yang ditampilkan</small>
                    </div>
                    <div class="rounded-3 bg-primary-subtle text-primary p-3">
                        <i class="bi bi-receipt fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-success d-block fw-semibold">Total Nilai Penjualan</small>
                        <div class="fs-4 fw-bold text-success mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                        <small class="text-muted">Gabungan tunai dan kasbon</small>
                    </div>
                    <div class="rounded-3 bg-success-subtle text-success p-3">
                        <i class="bi bi-cash-stack fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-warning-emphasis d-block fw-semibold">Total Transaksi Kasbon</small>
                        <div class="fs-4 fw-bold text-warning-emphasis mt-1">Rp {{ number_format($totalDebtRevenue, 0, ',', '.') }}</div>
                        <small class="text-muted">Penjualan dengan metode utang</small>
                    </div>
                    <div class="rounded-3 bg-warning-subtle text-warning-emphasis p-3">
                        <i class="bi bi-journal-text fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Pencarian dan Filter --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('transactions.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="search" class="form-label small fw-semibold text-muted mb-1">Cari No. Nota / Pelanggan</label>
                    <input
                        type="text"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Contoh: TRX-2026 atau nama pelanggan..."
                    >
                </div>

                <div class="col-12 col-md-3">
                    <label for="payment_method" class="form-label small fw-semibold text-muted mb-1">Metode Pembayaran</label>
                    <select class="form-select" id="payment_method" name="payment_method">
                        <option value="">Semua Metode</option>
                        <option value="{{ \App\Models\Transaction::METHOD_CASH }}" {{ $paymentMethod === \App\Models\Transaction::METHOD_CASH ? 'selected' : '' }}>
                            Tunai
                        </option>
                        <option value="{{ \App\Models\Transaction::METHOD_DEBT }}" {{ $paymentMethod === \App\Models\Transaction::METHOD_DEBT ? 'selected' : '' }}>
                            Utang / Kasbon
                        </option>
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label for="date" class="form-label small fw-semibold text-muted mb-1">Tanggal Transaksi</label>
                    <input
                        type="date"
                        class="form-control"
                        id="date"
                        name="date"
                        value="{{ $date }}"
                    >
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if ($search || $paymentMethod || $date)
                        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Riwayat Transaksi --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 5%;">No</th>
                            <th>No. Nota</th>
                            <th>Waktu</th>
                            <th>Pelanggan</th>
                            <th class="text-center">Item</th>
                            <th class="text-center">Metode</th>
                            <th class="text-end">Total Belanja</th>
                            <th class="text-end pe-4" style="width: 12%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $index => $transaction)
                            <tr>
                                <td class="ps-4 text-muted small">{{ $transactions->firstItem() + $index }}</td>
                                <td>
                                    <a href="{{ route('transactions.show', $transaction) }}" class="fw-bold text-decoration-none text-primary">
                                        {{ $transaction->invoice_number }}
                                    </a>
                                    <small class="text-muted d-block">Kasir: {{ $transaction->user->name ?? '-' }}</small>
                                </td>
                                <td class="small text-dark">
                                    <div>{{ $transaction->transaction_date->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ $transaction->transaction_date->format('H:i') }} WIB</small>
                                </td>
                                <td>
                                    <div class="text-dark small fw-semibold">{{ $transaction->customer_name ?: 'Pelanggan Umum' }}</div>
                                    @if ($transaction->customer_phone)
                                        <small class="text-muted">{{ $transaction->customer_phone }}</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">{{ $transaction->items_count }} jenis</span>
                                </td>
                                <td class="text-center">
                                    @if ($transaction->isDebt())
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                            Utang / Kasbon
                                        </span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            Tunai
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-receipt me-1"></i>Nota
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-cart-x fs-1 d-block mb-2 text-secondary"></i>
                                    @if ($search || $paymentMethod || $date)
                                        <div class="fw-semibold">Transaksi tidak ditemukan</div>
                                        <small>Coba gunakan kata kunci nomor nota, metode bayar, atau tanggal lain.</small>
                                    @else
                                        <div class="fw-semibold">Belum ada transaksi penjualan</div>
                                        <small>Klik tombol <strong>Transaksi Baru</strong> untuk mulai melayani pembeli.</small>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($transactions->hasPages())
            <div class="card-footer bg-white border-top py-3 px-4">
                {{ $transactions->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection