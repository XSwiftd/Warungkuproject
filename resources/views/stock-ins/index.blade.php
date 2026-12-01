@extends('layouts.app')

@section('title', 'Barang Masuk')
@section('page-title', 'Pencatatan Barang Masuk')

@section('content')
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h2 class="h5 fw-bold text-dark mb-1">Riwayat Barang Masuk</h2>
            <p class="text-muted small mb-0">Catat setiap pembelian atau kulakan barang agar stok warung otomatis terbarui.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('stock-ins.mutations') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat Mutasi</span>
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

    {{-- Form Pencarian dan Filter Produk --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('stock-ins.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-5">
                    <label for="search" class="form-label small fw-semibold text-muted mb-1">Cari Produk / Sumber Pembelian</label>
                    <input
                        type="text"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Ketik nama barang atau nama agen/supplier..."
                    >
                </div>

                <div class="col-12 col-md-4">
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

                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if ($search || $productId)
                        <a href="{{ route('stock-ins.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Riwayat Barang Masuk --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 5%;">No</th>
                            <th style="width: 12%;">Tanggal</th>
                            <th>Produk</th>
                            <th>Sumber Pembelian</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga Beli</th>
                            <th class="text-end">Total Nilai</th>
                            <th class="text-end pe-4" style="width: 11%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stockIns as $index => $stockIn)
                            @php
                                $totalValue = $stockIn->quantity * $stockIn->purchase_price;
                            @endphp
                            <tr>
                                <td class="ps-4 text-muted small">{{ $stockIns->firstItem() + $index }}</td>
                                <td class="small text-dark">
                                    {{ $stockIn->entry_date->format('d/m/Y') }}
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $stockIn->product->name ?? '-' }}</div>
                                    <small class="text-muted">Dicatat oleh: {{ $stockIn->user->name ?? '-' }}</small>
                                </td>
                                <td>
                                    <div class="text-dark small">{{ $stockIn->supplier ?: '-' }}</div>
                                    @if ($stockIn->notes)
                                        <small class="text-muted d-block text-truncate" style="max-width: 220px;" title="{{ $stockIn->notes }}">
                                            {{ $stockIn->notes }}
                                        </small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle fw-semibold">
                                        +{{ $stockIn->quantity }} {{ $stockIn->product->unit ?? '' }}
                                    </span>
                                </td>
                                <td class="text-end text-muted small">
                                    Rp {{ number_format($stockIn->purchase_price, 0, ',', '.') }}
                                </td>
                                <td class="text-end fw-semibold text-dark">
                                    Rp {{ number_format($totalValue, 0, ',', '.') }}
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('stock-ins.edit', $stockIn) }}" class="btn btn-outline-warning btn-sm" title="Koreksi Barang Masuk">
                                        <i class="bi bi-pencil-square me-1"></i>Koreksi
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-box-arrow-in-down fs-1 d-block mb-2 text-secondary"></i>
                                    @if ($search || $productId)
                                        <div class="fw-semibold">Data barang masuk tidak ditemukan</div>
                                        <small>Coba gunakan kata kunci pencarian atau pilihan produk lain.</small>
                                    @else
                                        <div class="fw-semibold">Belum ada riwayat barang masuk</div>
                                        <small>Klik tombol <strong>Catat Barang Masuk</strong> untuk mulai mencatat kulakan barang.</small>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($stockIns->hasPages())
            <div class="card-footer bg-white border-top py-3 px-4">
                {{ $stockIns->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection