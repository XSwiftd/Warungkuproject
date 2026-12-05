@extends('layouts.app')

@section('title', 'Detail Nota ' . $transaction->invoice_number)
@section('page-title', 'Detail Nota Transaksi')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 d-print-none">
        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Transaksi
        </a>
        <div class="d-flex gap-2">
            <button type="button" onclick="window.print()" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-printer me-1"></i> Cetak Nota
            </button>
            <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm fw-semibold">
                <i class="bi bi-cart-plus me-1"></i> Transaksi Baru
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    {{-- Header Toko & Nomor Nota --}}
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-start gap-3 border-bottom pb-4 mb-4">
                        <div>
                            <h2 class="h4 fw-bold text-dark mb-1">{{ $transaction->tenant->name ?? 'WarungKu' }}</h2>
                            @if ($transaction->tenant->address)
                                <div class="text-muted small">{{ $transaction->tenant->address }}</div>
                            @endif
                            @if ($transaction->tenant->phone)
                                <div class="text-muted small">Telp: {{ $transaction->tenant->phone }}</div>
                            @endif
                        </div>
                        <div class="text-sm-end">
                            <span class="badge {{ $transaction->isDebt() ? 'bg-warning text-dark' : 'bg-success' }} mb-2">
                                {{ $transaction->paymentMethodLabel() }}
                            </span>
                            <div class="fw-bold text-primary fs-5">{{ $transaction->invoice_number }}</div>
                            <small class="text-muted">{{ $transaction->transaction_date->format('d/m/Y H:i') }} WIB</small>
                        </div>
                    </div>

                    {{-- Info Pelanggan & Kasir --}}
                    <div class="row g-3 mb-4 small">
                        <div class="col-6">
                            <div class="text-muted">Pelanggan</div>
                            <div class="fw-semibold text-dark">{{ $transaction->customer_name ?: 'Pelanggan Umum' }}</div>
                            @if ($transaction->customer_phone)
                                <div class="text-muted">{{ $transaction->customer_phone }}</div>
                            @endif
                        </div>
                        <div class="col-6 text-end">
                            <div class="text-muted">Kasir</div>
                            <div class="fw-semibold text-dark">{{ $transaction->user->name ?? '-' }}</div>
                        </div>
                    </div>

                    {{-- Tabel Item Belanja --}}
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 6%;">No</th>
                                    <th>Nama Barang</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaction->items as $index => $item)
                                    <tr>
                                        <td class="text-center text-muted small">{{ $index + 1 }}</td>
                                        <td class="fw-semibold text-dark">{{ $item->product->name ?? '-' }}</td>
                                        <td class="text-end small">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                        <td class="text-center">{{ $item->quantity }} {{ $item->product->unit ?? '' }}</td>
                                        <td class="text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Ringkasan Total Pembayaran --}}
                    <div class="row justify-content-end">
                        <div class="col-12 col-sm-6">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td class="text-muted">Total Belanja</td>
                                    <td class="text-end fw-bold fs-5 text-dark">
                                        Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @if ($transaction->isDebt())
                                    <tr>
                                        <td class="text-muted">Status Pembayaran</td>
                                        <td class="text-end fw-semibold text-warning-emphasis">Dicatat ke Utang / Kasbon</td>
                                    </tr>
                                @else
                                    <tr>
                                        <td class="text-muted">Tunai Dibayar</td>
                                        <td class="text-end">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="fw-semibold text-success">Kembalian</td>
                                        <td class="text-end fw-bold text-success">
                                            Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    @if ($transaction->notes)
                        <div class="bg-light rounded-3 p-3 mt-4 small">
                            <span class="text-muted fw-semibold">Catatan:</span> {{ $transaction->notes }}
                        </div>
                    @endif

                    <div class="text-center text-muted small border-top pt-4 mt-4">
                        Terima kasih telah berbelanja di <strong>{{ $transaction->tenant->name ?? 'WarungKu' }}</strong>.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection