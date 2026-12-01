@extends('layouts.app')

@section('title', 'Stok Menipis')
@section('page-title', 'Peringatan Stok Menipis')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h5 fw-bold text-dark mb-1">Pemantauan Stok Kritis</h2>
            <p class="text-muted small mb-0">Daftar produk yang stoknya habis atau sudah menyentuh batas stok minimum, diurutkan dari yang paling mendesak.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-box-seam me-1"></i> Kelola Produk
            </a>
            <a href="{{ route('stock-ins.create') }}" class="btn btn-primary btn-sm fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Catat Barang Masuk
            </a>
        </div>
    </div>

    {{-- Kartu Ringkasan Status Stok --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <a href="{{ route('low-stock.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 {{ !$status ? 'border-start border-4 border-primary' : '' }}">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted d-block fw-semibold">Total Perlu Restock</small>
                            <div class="fs-3 fw-bold text-dark mt-1">{{ $totalLowStockCount }}</div>
                            <small class="text-muted">Produk di bawah atau tepat batas minimum</small>
                        </div>
                        <div class="rounded-3 bg-primary-subtle text-primary p-3">
                            <i class="bi bi-exclamation-diamond fs-4"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-4">
            <a href="{{ route('low-stock.index', ['status' => 'out']) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 {{ $status === 'out' ? 'border-start border-4 border-danger' : '' }}">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-danger d-block fw-semibold">Stok Habis (0)</small>
                            <div class="fs-3 fw-bold text-danger mt-1">{{ $outOfStockCount }}</div>
                            <small class="text-muted">Prioritas kulakan paling utama</small>
                        </div>
                        <div class="rounded-3 bg-danger-subtle text-danger p-3">
                            <i class="bi bi-x-octagon fs-4"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-4">
            <a href="{{ route('low-stock.index', ['status' => 'warning']) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 {{ $status === 'warning' ? 'border-start border-4 border-warning' : '' }}">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-warning-emphasis d-block fw-semibold">Stok Menipis</small>
                            <div class="fs-3 fw-bold text-warning-emphasis mt-1">{{ $warningStockCount }}</div>
                            <small class="text-muted">Tersisa sedikit, segera jadwalkan restock</small>
                        </div>
                        <div class="rounded-3 bg-warning-subtle text-warning-emphasis p-3">
                            <i class="bi bi-exclamation-triangle fs-4"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Form Pencarian dan Filter --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('low-stock.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="search" class="form-label small fw-semibold text-muted mb-1">Cari Nama Produk</label>
                    <input
                        type="text"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Ketik nama produk..."
                    >
                </div>

                <div class="col-12 col-md-3">
                    <label for="category_id" class="form-label small fw-semibold text-muted mb-1">Kategori</label>
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label for="status" class="form-label small fw-semibold text-muted mb-1">Status Stok</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua Status Kritis</option>
                        <option value="out" {{ $status === 'out' ? 'selected' : '' }}>Stok Habis (0)</option>
                        <option value="warning" {{ $status === 'warning' ? 'selected' : '' }}>Stok Menipis</option>
                    </select>
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if ($search || $categoryId || $status)
                        <a href="{{ route('low-stock.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Daftar Produk Stok Menipis --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 5%;">No</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th class="text-center">Stok Saat Ini</th>
                            <th class="text-center">Stok Minimum</th>
                            <th class="text-center">Kekurangan</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-4" style="width: 20%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $index => $product)
                            @php
                                $isOut = $product->isOutOfStock();
                                $deficit = $product->stockDeficit();
                            @endphp
                            <tr class="{{ $isOut ? 'table-danger bg-opacity-10' : '' }}">
                                <td class="ps-4 text-muted small">{{ $products->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $product->name }}</div>
                                    <small class="text-muted">
                                        Harga beli: Rp {{ number_format($product->purchase_price, 0, ',', '.') }} / {{ $product->unit }}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $product->category->name ?? '-' }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="fw-bold fs-6 {{ $isOut ? 'text-danger' : 'text-warning-emphasis' }}">
                                        {{ $product->stock }}
                                    </span>
                                    <small class="text-muted d-block">{{ $product->unit }}</small>
                                </td>
                                <td class="text-center text-muted">
                                    {{ $product->min_stock }} {{ $product->unit }}
                                </td>
                                <td class="text-center small">
                                    @if ($deficit > 0)
                                        <span class="fw-semibold text-danger">-{{ $deficit }} {{ $product->unit }}</span>
                                    @else
                                        <span class="text-muted">Tepat batas</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($isOut)
                                        <span class="badge bg-danger">Stok Habis</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Menipis</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('stock-ins.create', ['product_id' => $product->id]) }}"
                                           class="btn btn-primary btn-sm fw-semibold"
                                           title="Catat Barang Masuk untuk Produk Ini">
                                            <i class="bi bi-box-arrow-in-down me-1"></i>Restock Cepat
                                        </a>
                                        <a href="{{ route('products.show', $product) }}"
                                           class="btn btn-outline-secondary btn-sm"
                                           title="Lihat Detail Produk">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    @if ($search || $categoryId || $status)
                                        <i class="bi bi-search fs-1 d-block mb-2 text-secondary"></i>
                                        <div class="fw-semibold">Tidak ada produk stok kritis yang cocok dengan filter</div>
                                        <small>Coba ubah kata kunci pencarian, kategori, atau status stok.</small>
                                    @else
                                        <i class="bi bi-check-circle-fill fs-1 d-block mb-2 text-success"></i>
                                        <div class="fw-semibold text-success">Semua Stok Aman!</div>
                                        <small>Saat ini tidak ada produk yang stoknya habis atau berada di bawah batas minimum.</small>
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