@extends('layouts.app')

@section('title', 'Riwayat Mutasi Stok')
@section('page-title', 'Riwayat Mutasi Stok')

@section('content')
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h2 class="h5 fw-bold text-dark mb-1">Buku Besar Mutasi Stok</h2>
            <p class="text-muted small mb-0">Pantau seluruh riwayat penambahan, pengurangan, koreksi, dan penyesuaian stok barang.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('stock-ins.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-box-arrow-in-down"></i>
                <span>Barang Masuk</span>
            </a>
            <a href="{{ route('stock-ins.adjustment.create') }}" class="btn btn-outline-warning text-dark btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-sliders"></i>
                <span>Penyesuaian Stok</span>
            </a>
            <a href="{{ route('stock-ins.create') }}" class="btn btn-primary btn-sm fw-semibold d-flex align-items-center gap-1">
                <i class="bi bi-plus-lg"></i>
                <span>Catat Barang Masuk</span>
            </a>
        </div>
    </div>

    {{-- Form Filter Produk dan Jenis Mutasi --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('stock-ins.mutations') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-5">
                    <label for="product_id" class="form-label small fw-semibold text-muted mb-1">Filter Produk</label>
                    <select class="form-select" id="product_id" name="product_id">
                        <option value="">Semua Produk</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" {{ (string) $productId === (string) $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label for="type" class="form-label small fw-semibold text-muted mb-1">Filter Jenis Mutasi</label>
                    <select class="form-select" id="type" name="type">
                        <option value="">Semua Jenis</option>
                        <option value="{{ \App\Models\StockMutation::TYPE_IN }}" {{ $type === \App\Models\StockMutation::TYPE_IN ? 'selected' : '' }}>
                            Barang Masuk
                        </option>
                        <option value="{{ \App\Models\StockMutation::TYPE_OUT }}" {{ $type === \App\Models\StockMutation::TYPE_OUT ? 'selected' : '' }}>
                            Penjualan
                        </option>
                        <option value="{{ \App\Models\StockMutation::TYPE_CORRECTION }}" {{ $type === \App\Models\StockMutation::TYPE_CORRECTION ? 'selected' : '' }}>
                            Koreksi Barang Masuk
                        </option>
                        <option value="{{ \App\Models\StockMutation::TYPE_ADJUSTMENT }}" {{ $type === \App\Models\StockMutation::TYPE_ADJUSTMENT ? 'selected' : '' }}>
                            Penyesuaian Stok
                        </option>
                    </select>
                </div>

                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Terapkan
                    </button>
                    @if ($productId || $type)
                        <a href="{{ route('stock-ins.mutations') }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Riwayat Mutasi Stok --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 5%;">No</th>
                            <th style="width: 15%;">Waktu</th>
                            <th>Produk</th>
                            <th style="width: 16%;">Jenis Mutasi</th>
                            <th class="text-center" style="width: 12%;">Perubahan</th>
                            <th class="text-center" style="width: 16%;">Stok (Awal &rarr; Akhir)</th>
                            <th class="pe-4">Alasan &amp; Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mutations as $index => $mutation)
                            @php
                                $badgeClass = match ($mutation->type) {
                                    \App\Models\StockMutation::TYPE_IN         => 'bg-success-subtle text-success border border-success-subtle',
                                    \App\Models\StockMutation::TYPE_OUT        => 'bg-primary-subtle text-primary border border-primary-subtle',
                                    \App\Models\StockMutation::TYPE_CORRECTION => 'bg-info-subtle text-info-emphasis border border-info-subtle',
                                    \App\Models\StockMutation::TYPE_ADJUSTMENT => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                    default                                    => 'bg-secondary-subtle text-secondary',
                                };
                                $isPositive = $mutation->quantity_change > 0;
                            @endphp
                            <tr>
                                <td class="ps-4 text-muted small">{{ $mutations->firstItem() + $index }}</td>
                                <td class="small text-dark">
                                    <div>{{ $mutation->created_at->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ $mutation->created_at->format('H:i') }} WIB</small>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $mutation->product->name ?? '-' }}</div>
                                    <small class="text-muted">Oleh: {{ $mutation->user->name ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge {{ $badgeClass }}">
                                        {{ $mutation->typeLabel() }}
                                    </span>
                                </td>
                                <td class="text-center fw-bold {{ $isPositive ? 'text-success' : 'text-danger' }}">
                                    {{ $isPositive ? '+' : '' }}{{ $mutation->quantity_change }}
                                    <small class="fw-normal text-muted">{{ $mutation->product->unit ?? '' }}</small>
                                </td>
                                <td class="text-center small">
                                    <span class="text-muted">{{ $mutation->stock_before }}</span>
                                    <i class="bi bi-arrow-right mx-1 text-muted"></i>
                                    <span class="fw-bold text-dark">{{ $mutation->stock_after }}</span>
                                    <span class="text-muted">{{ $mutation->product->unit ?? '' }}</span>
                                </td>
                                <td class="pe-4">
                                    <div class="fw-semibold text-dark small">{{ $mutation->reason }}</div>
                                    @if ($mutation->notes)
                                        <small class="text-muted d-block">{{ $mutation->notes }}</small>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-clock-history fs-1 d-block mb-2 text-secondary"></i>
                                    @if ($productId || $type)
                                        <div class="fw-semibold">Riwayat mutasi tidak ditemukan</div>
                                        <small>Coba ubah pilihan filter produk atau jenis mutasi.</small>
                                    @else
                                        <div class="fw-semibold">Belum ada riwayat mutasi stok</div>
                                        <small>Setiap barang masuk, koreksi, penyesuaian, atau penjualan akan tercatat otomatis di sini.</small>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($mutations->hasPages())
            <div class="card-footer bg-white border-top py-3 px-4">
                {{ $mutations->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection