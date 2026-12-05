@extends('layouts.app')

@section('title', 'Detail Utang — ' . $debt->customer_name)
@section('page-title', 'Detail Piutang & Pembayaran')

@section('content')
    <div class="mb-3">
        <a href="{{ route('debts.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Utang
        </a>
    </div>

    <div class="row g-4">
        {{-- Kolom Kiri: Ringkasan Tagihan & Riwayat Cicilan --}}
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start gap-3 border-bottom pb-3 mb-3">
                        <div>
                            <h2 class="h5 fw-bold text-dark mb-1">{{ $debt->customer_name }}</h2>
                            @if ($debt->customer_phone)
                                <div class="text-muted small"><i class="bi bi-telephone me-1"></i>{{ $debt->customer_phone }}</div>
                            @endif
                            <div class="text-muted small mt-1">
                                Dicatat pada {{ $debt->created_at->format('d/m/Y H:i') }} WIB
                                @if ($debt->user)
                                    oleh <strong>{{ $debt->user->name }}</strong>
                                @endif
                            </div>
                        </div>
                        <div class="text-end">
                            @if ($debt->status === \App\Models\Debt::STATUS_PAID)
                                <span class="badge bg-success fs-6">Lunas</span>
                            @elseif ($debt->status === \App\Models\Debt::STATUS_PARTIAL)
                                <span class="badge bg-info text-dark fs-6">Dicicil</span>
                            @else
                                <span class="badge bg-warning text-dark fs-6">Belum Dibayar</span>
                            @endif

                            @if ($debt->due_date)
                                <div class="small mt-2 {{ $debt->isOverdue() ? 'text-danger fw-semibold' : 'text-muted' }}">
                                    Jatuh tempo: {{ $debt->due_date->format('d/m/Y') }}
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Angka Ringkasan Utang --}}
                    <div class="row g-2 text-center mb-3">
                        <div class="col-4">
                            <div class="bg-light rounded-3 p-2 border">
                                <small class="text-muted d-block">Total Utang</small>
                                <span class="fw-bold text-dark">Rp {{ number_format($debt->total_debt, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-success-subtle rounded-3 p-2 border border-success-subtle">
                                <small class="text-success d-block">Sudah Dibayar</small>
                                <span class="fw-bold text-success">Rp {{ number_format($debt->paid_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-danger-subtle rounded-3 p-2 border border-danger-subtle">
                                <small class="text-danger d-block">Sisa Utang</small>
                                <span class="fw-bold text-danger">Rp {{ number_format($debt->remaining_debt, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    @if ($debt->transaction)
                        <div class="alert alert-light border d-flex justify-content-between align-items-center py-2 px-3 mb-3 small">
                            <span>
                                <i class="bi bi-receipt me-1 text-primary"></i>
                                Berasal dari Nota Kasir: <strong>{{ $debt->transaction->invoice_number }}</strong>
                            </span>
                            <a href="{{ route('transactions.show', $debt->transaction) }}" class="btn btn-outline-primary btn-sm">
                                Lihat Nota
                            </a>
                        </div>
                    @endif

                    @if ($debt->notes)
                        <div class="small text-muted">
                            <strong>Catatan:</strong> {{ $debt->notes }}
                        </div>
                    @endif
                </div>
            </div>

            {{-- Riwayat Pembayaran Cicilan --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h3 class="h6 fw-bold text-dark mb-0">Riwayat Pembayaran Cicilan / Pelunasan</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Tanggal Bayar</th>
                                    <th>Penerima</th>
                                    <th>Catatan</th>
                                    <th class="text-end pe-4">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($debt->payments as $payment)
                                    <tr>
                                        <td class="ps-4 small text-dark">
                                            {{ $payment->payment_date->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="small text-muted">{{ $payment->user->name ?? '-' }}</td>
                                        <td class="small text-muted">{{ $payment->notes ?: '-' }}</td>
                                        <td class="text-end pe-4 fw-semibold text-success">
                                            + Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted small">
                                            Belum ada riwayat pembayaran untuk catatan utang ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Formulir Terima Cicilan / Pelunasan --}}
        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h3 class="h6 fw-bold text-dark mb-0">Catat Pembayaran Utang</h3>
                </div>
                <div class="card-body p-4">
                    @if ($debt->isPaid())
                        <div class="text-center py-4">
                            <i class="bi bi-check-circle-fill text-success fs-1 d-block mb-2"></i>
                            <div class="fw-bold text-success fs-5">Utang Sudah Lunas</div>
                            <p class="text-muted small mb-0">Seluruh tagihan atas nama {{ $debt->customer_name }} telah terbayar penuh.</p>
                        </div>
                    @else
                        <form method="POST" action="{{ route('debts.payments.store', $debt) }}" novalidate>
                            @csrf

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="amount" class="form-label fw-semibold small mb-0">Nominal Pembayaran <span class="text-danger">*</span></label>
                                    <button
                                        type="button"
                                        class="btn btn-outline-success btn-sm py-0 px-2"
                                        onclick="document.getElementById('amount').value = '{{ (float) $debt->remaining_debt }}'"
                                    >
                                        Lunasi Semua
                                    </button>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input
                                        type="number"
                                        class="form-control fw-bold @error('amount') is-invalid @enderror"
                                        id="amount"
                                        name="amount"
                                        value="{{ old('amount') }}"
                                        min="1"
                                        max="{{ (float) $debt->remaining_debt }}"
                                        step="any"
                                        placeholder="Maks. {{ number_format($debt->remaining_debt, 0, ',', '.') }}"
                                        required
                                    >
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="text-muted">Sisa tagihan: <strong>Rp {{ number_format($debt->remaining_debt, 0, ',', '.') }}</strong></small>
                            </div>

                            <div class="mb-3">
                                <label for="payment_date" class="form-label fw-semibold small">Tanggal Bayar</label>
                                <input
                                    type="date"
                                    class="form-control @error('payment_date') is-invalid @enderror"
                                    id="payment_date"
                                    name="payment_date"
                                    value="{{ old('payment_date', now()->toDateString()) }}"
                                >
                                @error('payment_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="notes" class="form-label fw-semibold small">Catatan Pembayaran (Opsional)</label>
                                <input
                                    type="text"
                                    class="form-control @error('notes') is-invalid @enderror"
                                    id="notes"
                                    name="notes"
                                    value="{{ old('notes') }}"
                                    maxlength="255"
                                    placeholder="Contoh: Cicilan ke-1 / Pelunasan tunai"
                                >
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-success w-100 py-2 fw-bold">
                                <i class="bi bi-cash-coin me-1"></i> Simpan Pembayaran
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection