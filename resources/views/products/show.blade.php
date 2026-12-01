@extends('layouts.app')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')

@section('content')
    @php
        $isLowStock = $product->stock <= $product->min_stock;
        $margin = $product->selling_price - $product->purchase_price;
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Produk
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm fw-semibold">
                <i class="bi bi-pencil me-1"></i> Ubah Produk
            </a>
            <form action="{{ route('products.destroy', $product) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($product->name) }}?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                        <div>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-2">
                                {{ $product->category->name ?? 'Tanpa Kategori' }}
                            </span>
                            <h2 class="h4 fw-bold text-dark mb-0">{{ $product->name }}</h2>
                        </div>
                        @if ($product->stock === 0)
                            <span class="badge bg-danger fs-6">Stok Habis</span>
                        @elseif ($isLowStock)
                            <span class="badge bg-warning text-dark fs-6">Stok Menipis</span>
                        @else
                            <span class="badge bg-success fs-6">Stok Aman</span>
                        @endif
                    </div>

                    <hr>

                    <div class="row g-3 mt-1">
                        <div class="col-6 col-md-4">
                            <small class="text-muted d-block">Satuan Barang</small>
                            <span class="fw-semibold text-dark">{{ $product->unit }}</span>
                        </div>
                        <div class="col-6 col-md-4">
                            <small class="text-muted d-block">Harga Beli</small>
                            <span class="fw-semibold text-dark">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="col-6 col-md-4">
                            <small class="text-muted d-block">Harga Jual</small>
                            <span class="fw-bold text-primary">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="col-6 col-md-4">
                            <small class="text-muted d-block">Estimasi Laba / Satuan</small>
                            <span class="fw-semibold {{ $margin >= 0 ? 'text-success' : 'text-danger' }}">
                                Rp {{ number_format($margin, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="col-6 col-md-4">
                            <small class="text-muted d-block">Lead Time Pemasok</small>
                            <span class="fw-semibold text-dark">
                                {{ $product->lead_time ? $product->lead_time . ' hari' : 'Menggunakan nilai bawaan' }}
                            </span>
                        </div>
                        <div class="col-6 col-md-4">
                            <small class="text-muted d-block">Terakhir Diperbarui</small>
                            <span class="fw-semibold text-dark">{{ $product->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <h3 class="h6 fw-bold text-dark mb-3">Ringkasan Persediaan</h3>
                        <div class="p-3 bg-light rounded-3 border mb-3 text-center">
                            <small class="text-muted d-block mb-1">Stok Saat Ini</small>
                            <div class="display-6 fw-bold {{ $isLowStock ? 'text-danger' : 'text-dark' }}">
                                {{ $product->stock }}
                            </div>
                            <span class="text-muted small">{{ $product->unit }}</span>
                        </div>

                        <div class="d-flex justify-content-between py-2 border-bottom small">
                            <span class="text-muted">Batas Stok Minimum</span>
                            <span class="fw-semibold text-dark">{{ $product->min_stock }} {{ $product->unit }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 small">
                            <span class="text-muted">Tanggal Ditambahkan</span>
                            <span class="fw-semibold text-dark">{{ $product->created_at->format('d/m/Y') }}</span>
                        </div>
                    </div>

                    <div class="alert alert-light border small text-muted mb-0 mt-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Perubahan jumlah stok dilakukan melalui menu <strong>Barang Masuk</strong> atau <strong>Transaksi Penjualan</strong> agar riwayat mutasi tetap tercatat.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection