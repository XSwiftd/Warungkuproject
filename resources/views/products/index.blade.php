@extends('layouts.app')

@section('title', 'Daftar Produk')
@section('page-title', 'Manajemen Produk')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h5 fw-bold text-dark mb-1">Daftar Produk Warung</h2>
            <p class="text-muted small mb-0">Kelola informasi barang dagangan, harga jual, harga beli, dan batas stok minimum.</p>
        </div>
        <div>
            <a href="{{ route('products.create') }}" class="btn btn-primary fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Tambah Produk
            </a>
        </div>
    </div>

    {{-- Form Pencarian dan Filter Kategori --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('products.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-5">
                    <label for="search" class="form-label small fw-semibold text-muted mb-1">Cari Nama Produk</label>
                    <input
                        type="text"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Ketik nama barang (contoh: Beras, Mie Instan)..."
                    >
                </div>

                <div class="col-12 col-md-4">
                    <label for="category_id" class="form-label small fw-semibold text-muted mb-1">Filter Kategori</label>
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if ($search || $categoryId)
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Daftar Produk --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 5%;">No</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th class="text-end">Harga Beli</th>
                            <th class="text-end">Harga Jual</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-4" style="width: 18%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $index => $product)
                            @php
                                $isLowStock = $product->stock <= $product->min_stock;
                            @endphp
                            <tr>
                                <td class="ps-4 text-muted small">{{ $products->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $product->name }}</div>
                                    <small class="text-muted">Satuan: {{ $product->unit }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $product->category->name ?? '-' }}</span>
                                </td>
                                <td class="text-end text-muted">
                                    Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                                </td>
                                <td class="text-end fw-semibold text-dark">
                                    Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <span class="fw-bold {{ $isLowStock ? 'text-danger' : 'text-dark' }}">
                                        {{ $product->stock }}
                                    </span>
                                    <small class="text-muted d-block" style="font-size: 0.72rem;">
                                        Min: {{ $product->min_stock }}
                                    </small>
                                </td>
                                <td class="text-center">
                                    @if ($product->stock === 0)
                                        <span class="badge bg-danger">Habis</span>
                                    @elseif ($isLowStock)
                                        <span class="badge bg-warning text-dark">Menipis</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Aman</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-info" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-warning" title="Ubah Produk">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($product->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger rounded-end" title="Hapus Produk">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-box-seam fs-1 d-block mb-2 text-secondary"></i>
                                    @if ($search || $categoryId)
                                        <div class="fw-semibold">Produk tidak ditemukan</div>
                                        <small>Coba gunakan kata kunci pencarian atau pilihan kategori lain.</small>
                                    @else
                                        <div class="fw-semibold">Belum ada produk tercatat</div>
                                        <small>Klik tombol <strong>Tambah Produk</strong> untuk mulai mengisi daftar barang warung.</small>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($products->hasPages())
            <div class="card-footer bg-white border-top py-3 px-4">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection