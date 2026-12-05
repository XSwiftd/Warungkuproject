@extends('layouts.app')

@section('title', 'Utang Pelanggan')
@section('page-title', 'Utang / Kasbon Pelanggan')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h5 fw-bold text-dark mb-1">Buku Piutang Pelanggan</h2>
            <p class="text-muted small mb-0">Pantau kasbon dari transaksi kasir maupun catatan utang manual serta kelola pembayaran cicilannya.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('transactions.create') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-cart-plus me-1"></i> Kasir Kasbon
            </a>
            <a href="{{ route('debts.create') }}" class="btn btn-primary btn-sm fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Catat Utang Manual
            </a>
        </div>
    </div>

    {{-- Kartu Ringkasan Piutang --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-danger d-block fw-semibold">Total Sisa Piutang</small>
                        <div class="fs-4 fw-bold text-danger mt-1">Rp {{ number_format($totalRemainingDebt, 0, ',', '.') }}</div>
                        <small class="text-muted">Seluruh tagihan yang belum lunas</small>
                    </div>
                    <div class="rounded-3 bg-danger-subtle text-danger p-3">
                        <i class="bi bi-wallet2 fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-warning-emphasis d-block fw-semibold">Catatan Belum Lunas</small>
                        <div class="fs-4 fw-bold text-dark mt-1">{{ $activeDebtorsCount }} Catatan</div>
                        <small class="text-muted">Status belum dibayar atau dicicil</small>
                    </div>
                    <div class="rounded-3 bg-warning-subtle text-warning-emphasis p-3">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-secondary d-block fw-semibold">Lewat Jatuh Tempo</small>
                        <div class="fs-4 fw-bold {{ $overdueCount > 0 ? 'text-danger' : 'text-dark' }} mt-1">{{ $overdueCount }} Catatan</div>
                        <small class="text-muted">Melewati tanggal jatuh tempo</small>
                    </div>
                    <div class="rounded-3 bg-secondary-subtle text-secondary p-3">
                        <i class="bi bi-calendar-x fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Pencarian dan Filter --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('debts.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-5">
                    <label for="search" class="form-label small fw-semibold text-muted mb-1">Cari Pelanggan / No. Nota</label>
                    <input
                        type="text"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Ketik nama pelanggan, no. HP, atau TRX-..."
                    >
                </div>

                <div class="col-12 col-md-4">
                    <label for="status" class="form-label small fw-semibold text-muted mb-1">Status Pembayaran</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua Status</option>
                        <option value="{{ \App\Models\Debt::STATUS_UNPAID }}" {{ $status === \App\Models\Debt::STATUS_UNPAID ? 'selected' : '' }}>
                            Belum Dibayar
                        </option>
                        <option value="{{ \App\Models\Debt::STATUS_PARTIAL }}" {{ $status === \App\Models\Debt::STATUS_PARTIAL ? 'selected' : '' }}>
                            Dicicil
                        </option>
                        <option value="{{ \App\Models\Debt::STATUS_PAID }}" {{ $status === \App\Models\Debt::STATUS_PAID ? 'selected' : '' }}>
                            Lunas
                        </option>
                    </select>
                </div>

                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if ($search || $status)
                        <a href="{{ route('debts.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Daftar Piutang --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 5%;">No</th>
                            <th>Pelanggan</th>
                            <th>Sumber / Nota</th>
                            <th class="text-end">Total Utang</th>
                            <th class="text-end">Sudah Dibayar</th>
                            <th class="text-end">Sisa Utang</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-4" style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($debts as $index => $debt)
                            <tr>
                                <td class="ps-4 text-muted small">{{ $debts->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $debt->customer_name }}</div>
                                    @if ($debt->customer_phone)
                                        <small class="text-muted">{{ $debt->customer_phone }}</small>
                                    @endif
                                    @if ($debt->due_date)
                                        <small class="d-block {{ $debt->isOverdue() ? 'text-danger fw-semibold' : 'text-muted' }}">
                                            Jatuh tempo: {{ $debt->due_date->format('d/m/Y') }}
                                            {{ $debt->isOverdue() ? '(Terlewat)' : '' }}
                                        </small>
                                    @endif
                                </td>
                                <td class="small">
                                    @if ($debt->transaction)
                                        <a href="{{ route('transactions.show', $debt->transaction) }}" class="fw-semibold text-decoration-none">
                                            {{ $debt->transaction->invoice_number }}
                                        </a>
                                        <small class="text-muted d-block">{{ $debt->created_at->format('d/m/Y') }}</small>
                                    @else
                                        <span class="badge bg-light text-dark border">Input Manual</span>
                                        <small class="text-muted d-block">{{ $debt->created_at->format('d/m/Y') }}</small>
                                    @endif
                                </td>
                                <td class="text-end small text-muted">
                                    Rp {{ number_format($debt->total_debt, 0, ',', '.') }}
                                </td>
                                <td class="text-end small text-success">
                                    Rp {{ number_format($debt->paid_amount, 0, ',', '.') }}
                                </td>
                                <td class="text-end fw-bold {{ $debt->isPaid() ? 'text-muted' : 'text-danger' }}">
                                    Rp {{ number_format($debt->remaining_debt, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    @if ($debt->status === \App\Models\Debt::STATUS_PAID)
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif ($debt->status === \App\Models\Debt::STATUS_PARTIAL)
                                        <span class="badge bg-info text-dark">Dicicil</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Dibayar</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('debts.show', $debt) }}" class="btn btn-sm {{ $debt->isPaid() ? 'btn-outline-secondary' : 'btn-primary fw-semibold' }}">
                                        @if ($debt->isPaid())
                                            <i class="bi bi-eye me-1"></i>Detail
                                        @else
                                            <i class="bi bi-cash-coin me-1"></i>Bayar
                                        @endif
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-journal-check fs-1 d-block mb-2 text-secondary"></i>
                                    @if ($search || $status)
                                        <div class="fw-semibold">Catatan utang tidak ditemukan</div>
                                        <small>Coba ubah kata kunci pencarian atau filter status.</small>
                                    @else
                                        <div class="fw-semibold">Belum ada catatan utang pelanggan</div>
                                        <small>Transaksi kasir dengan metode <strong>Utang / Kasbon</strong> akan otomatis muncul di sini.</small>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($debts->hasPages())
            <div class="card-footer bg-white border-top py-3 px-4">
                {{ $debts->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection