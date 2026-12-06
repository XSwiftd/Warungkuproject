@extends('layouts.app')

@section('title', 'Laporan Penjualan & Keuntungan')
@section('page-title', 'Laporan Penjualan & Keuntungan')

@section('content')
    <style>
        @media print {
            .sidebar-wrapper,
            header,
            footer,
            .no-print {
                display: none !important;
            }
            .main-wrapper {
                margin-left: 0 !important;
            }
            .card {
                box-shadow: none !important;
                border: 1px solid #dee2e6 !important;
            }
        }
    </style>

    {{-- Filter Periode Laporan --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 no-print">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="h6 fw-bold text-dark mb-1">Filter Periode Laporan</h2>
                    <small class="text-muted">Menampilkan data: <strong>{{ $periodLabel }}</strong></small>
                </div>

                <div class="btn-group" role="group" aria-label="Filter Cepat Periode">
                    <a href="{{ route('reports.index', ['period' => 'daily']) }}"
                       class="btn btn-sm {{ $period === 'daily' ? 'btn-primary' : 'btn-outline-primary' }}">
                        Harian
                    </a>
                    <a href="{{ route('reports.index', ['period' => 'weekly']) }}"
                       class="btn btn-sm {{ $period === 'weekly' ? 'btn-primary' : 'btn-outline-primary' }}">
                        Mingguan
                    </a>
                    <a href="{{ route('reports.index', ['period' => 'monthly']) }}"
                       class="btn btn-sm {{ $period === 'monthly' ? 'btn-primary' : 'btn-outline-primary' }}">
                        Bulanan
                    </a>
                </div>
            </div>

            <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-end border-top pt-3">
                <input type="hidden" name="period" value="custom">
                <div class="col-12 col-sm-4 col-md-3">
                    <label for="start_date" class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                    <input type="date" class="form-control form-control-sm" id="start_date" name="start_date" value="{{ $startDate }}" required>
                </div>
                <div class="col-12 col-sm-4 col-md-3">
                    <label for="end_date" class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                    <input type="date" class="form-control form-control-sm" id="end_date" name="end_date" value="{{ $endDate }}" required>
                </div>
                <div class="col-12 col-sm-4 col-md-6 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="bi bi-funnel me-1"></i> Tampilkan Rentang
                    </button>
                    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm">
                        Reset
                    </a>
                    <button type="button" onclick="window.print()" class="btn btn-outline-dark btn-sm ms-md-auto">
                        <i class="bi bi-printer me-1"></i> Cetak Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Header Khusus Saat Dicetak --}}
    <div class="d-none d-print-block mb-3">
        <h2 class="h4 fw-bold mb-0">Laporan Penjualan &amp; Keuntungan — {{ auth()->user()->tenant->name }}</h2>
        <p class="text-muted small mb-0">Periode: {{ $periodLabel }}</p>
    </div>

    {{-- 4 Kartu Ringkasan Keuangan --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold">Total Penjualan (Omzet)</span>
                        <span class="bg-primary-subtle text-primary rounded-3 p-2">
                            <i class="bi bi-cash-coin"></i>
                        </span>
                    </div>
                    <h3 class="h5 fw-bold text-dark mb-1">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </h3>
                    <small class="text-muted">
                        {{ number_format($totalTransactions, 0, ',', '.') }} transaksi &bull; {{ number_format($totalItemsSold, 0, ',', '.') }} item terjual
                    </small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold">Total Modal (HPP)</span>
                        <span class="bg-secondary-subtle text-secondary rounded-3 p-2">
                            <i class="bi bi-box-seam"></i>
                        </span>
                    </div>
                    <h3 class="h5 fw-bold text-dark mb-1">
                        Rp {{ number_format($totalCost, 0, ',', '.') }}
                    </h3>
                    <small class="text-muted">Akumulasi harga beli barang terjual</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold">Estimasi Keuntungan Kotor</span>
                        <span class="bg-success-subtle text-success rounded-3 p-2">
                            <i class="bi bi-graph-up-arrow"></i>
                        </span>
                    </div>
                    <h3 class="h5 fw-bold {{ $grossProfit >= 0 ? 'text-success' : 'text-danger' }} mb-1">
                        Rp {{ number_format($grossProfit, 0, ',', '.') }}
                    </h3>
                    @php
                        $marginPercent = $totalRevenue > 0 ? ($grossProfit / $totalRevenue) * 100 : 0;
                    @endphp
                    <small class="text-muted">
                        Margin keuntungan: <strong>{{ number_format($marginPercent, 1, ',', '.') }}%</strong>
                    </small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-muted small fw-semibold">Pembayaran Utang Masuk</span>
                        <span class="bg-info-subtle text-info rounded-3 p-2">
                            <i class="bi bi-wallet-fill"></i>
                        </span>
                    </div>
                    <h3 class="h5 fw-bold text-dark mb-1">
                        Rp {{ number_format($debtPaymentsCollected, 0, ',', '.') }}
                    </h3>
                    <small class="text-muted">Cicilan/pelunasan kasbon diterima</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Komposisi Metode Pembayaran (Tunai vs Utang/Bon) --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h3 class="h6 fw-bold text-dark mb-3">Komposisi Penjualan Berdasarkan Metode Bayar</h3>
            @php
                $cashPercent = $totalRevenue > 0 ? round(($cashRevenue / $totalRevenue) * 100, 1) : 0;
                $debtPercent = $totalRevenue > 0 ? round(($debtRevenue / $totalRevenue) * 100, 1) : 0;
            @endphp
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-success-subtle border border-success-subtle">
                        <small class="text-success fw-semibold d-block">Penjualan Tunai ({{ $cashPercent }}%)</small>
                        <span class="h6 fw-bold text-dark mb-0">Rp {{ number_format($cashRevenue, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-warning-subtle border border-warning-subtle">
                        <small class="text-warning-emphasis fw-semibold d-block">Penjualan Utang / Bon ({{ $debtPercent }}%)</small>
                        <span class="h6 fw-bold text-dark mb-0">Rp {{ number_format($debtRevenue, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="progress" style="height: 16px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $cashPercent }}%" aria-valuenow="{{ $cashPercent }}" aria-valuemin="0" aria-valuemax="100">
                            {{ $cashPercent > 15 ? $cashPercent . '%' : '' }}
                        </div>
                        <div class="progress-bar bg-warning text-dark" role="progressbar" style="width: {{ $debtPercent }}%" aria-valuenow="{{ $debtPercent }}" aria-valuemin="0" aria-valuemax="100">
                            {{ $debtPercent > 15 ? $debtPercent . '%' : '' }}
                        </div>
                    </div>
                    <small class="text-muted d-block mt-1">Perbandingan arus kas langsung vs piutang pelanggan</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Produk Terlaris & Rincian Transaksi --}}
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h3 class="h6 fw-bold text-dark mb-0">
                        <i class="bi bi-trophy text-warning me-1"></i> 5 Produk Terlaris
                    </h3>
                </div>
                <div class="card-body p-0">
                    @if ($topProducts->isEmpty())
                        <div class="text-center py-5 px-3">
                            <p class="text-muted small mb-0">Belum ada penjualan produk pada periode ini.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light small">
                                    <tr>
                                        <th class="ps-4">Produk</th>
                                        <th class="text-center">Terjual</th>
                                        <th class="text-end pe-4">Est. Laba</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    @foreach ($topProducts as $item)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-semibold text-dark">{{ $item->product_name }}</div>
                                                <small class="text-muted">Omzet: Rp {{ number_format($item->total_sales, 0, ',', '.') }}</small>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-primary-subtle text-primary">
                                                    {{ number_format($item->total_qty, 0, ',', '.') }}
                                                </span>
                                            </td>
                                            <td class="text-end pe-4 fw-semibold text-success">
                                                Rp {{ number_format($item->total_profit, 0, ',', '.') }}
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

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h3 class="h6 fw-bold text-dark mb-0">
                        <i class="bi bi-list-check text-primary me-1"></i> Rincian Transaksi Periode Ini
                    </h3>
                </div>
                <div class="card-body p-0">
                    @if ($transactions->isEmpty())
                        <div class="text-center py-5 px-3">
                            <p class="text-muted small mb-0">Tidak ada transaksi ditemukan pada rentang tanggal yang dipilih.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light small">
                                    <tr>
                                        <th class="ps-4">No. Transaksi</th>
                                        <th>Tanggal</th>
                                        <th>Metode</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-end pe-4 no-print">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    @foreach ($transactions as $tx)
                                        @php
                                            $txCode = $tx->invoice_number ?? $tx->transaction_code ?? $tx->code ?? ('TRX-' . str_pad($tx->id, 5, '0', STR_PAD_LEFT));
                                            $txDate = \Carbon\Carbon::parse($tx->{$txDateCol} ?? $tx->created_at)->translatedFormat('d M Y');
                                            $method = strtolower($tx->{$txPaymentCol} ?? $tx->payment_method ?? 'cash');
                                            $isDebt = in_array($method, ['debt', 'utang', 'kasbon'], true);
                                            $amount = (float) ($tx->{$txTotalCol} ?? $tx->total_amount ?? $tx->total ?? 0);
                                        @endphp
                                        <tr>
                                            <td class="ps-4 fw-semibold text-dark">{{ $txCode }}</td>
                                            <td class="text-muted">{{ $txDate }}</td>
                                            <td>
                                                @if ($isDebt)
                                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Utang</span>
                                                @else
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Tunai</span>
                                                @endif
                                            </td>
                                            <td class="text-end fw-semibold">
                                                Rp {{ number_format($amount, 0, ',', '.') }}
                                            </td>
                                            <td class="text-end pe-4 no-print">
                                                @if (Route::has('transactions.show'))
                                                    <a href="{{ route('transactions.show', $tx->id) }}" class="btn btn-outline-secondary btn-sm py-0 px-2">
                                                        Detail
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($transactions->hasPages())
                            <div class="p-3 border-top no-print">
                                {{ $transactions->links() }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection