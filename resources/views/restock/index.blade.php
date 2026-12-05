@extends('layouts.app')

@section('title', 'Rekomendasi Restock')
@section('page-title', 'Rekomendasi Restock & Estimasi Kulakan')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h5 fw-bold text-dark mb-1">Analisis Kebutuhan Kulakan Barang</h2>
            <p class="text-muted small mb-0">
                Dihitung otomatis berdasarkan laju penjualan <strong>{{ $days }} hari terakhir</strong>, sisa stok, batas minimum, dan waktu tunggu supplier (lead time).
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('low-stock.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-exclamation-triangle me-1"></i> Cek Stok Menipis
            </a>
            <a href="{{ route('stock-ins.create') }}" class="btn btn-primary btn-sm fw-semibold">
                <i class="bi bi-box-arrow-in-down me-1"></i> Catat Barang Masuk
            </a>
        </div>
    </div>

    {{-- Kartu Ringkasan Rekomendasi --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <a href="{{ route('restock.index', ['days' => $days, 'priority' => 'critical']) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 {{ $priority === 'critical' ? 'border-start border-4 border-danger' : '' }}">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-danger d-block fw-semibold">Segera Kulakan (Kritis)</small>
                            <div class="fs-3 fw-bold text-danger mt-1">{{ $criticalCount }} Produk</div>
                            <small class="text-muted">Stok habis atau habis &le; lead time</small>
                        </div>
                        <div class="rounded-3 bg-danger-subtle text-danger p-3">
                            <i class="bi bi-lightning-charge fs-4"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-4">
            <a href="{{ route('restock.index', ['days' => $days, 'priority' => 'high']) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 {{ $priority === 'high' ? 'border-start border-4 border-warning' : '' }}">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-warning-emphasis d-block fw-semibold">Prioritas Tinggi</small>
                            <div class="fs-3 fw-bold text-warning-emphasis mt-1">{{ $highCount }} Produk</div>
                            <small class="text-muted">Di bawah min. stok atau mendekati habis</small>
                        </div>
                        <div class="rounded-3 bg-warning-subtle text-warning-emphasis p-3">
                            <i class="bi bi-exclamation-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-primary d-block fw-semibold">Estimasi Modal Kulakan</small>
                        <div class="fs-4 fw-bold text-primary mt-1">Rp {{ number_format($totalEstimatedBudget, 0, ',', '.') }}</div>
                        <small class="text-muted">Berdasarkan harga beli master produk</small>
                    </div>
                    <div class="rounded-3 bg-primary-subtle text-primary p-3">
                        <i class="bi bi-calculator fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Periode Analisis, Kategori, & Prioritas --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('restock.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-3">
                    <label for="search" class="form-label small fw-semibold text-muted mb-1">Cari Produk</label>
                    <input
                        type="text"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Ketik nama produk..."
                    >
                </div>

                <div class="col-6 col-md-2">
                    <label for="days" class="form-label small fw-semibold text-muted mb-1">Periode Jual</label>
                    <select class="form-select" id="days" name="days">
                        <option value="7" {{ $days === 7 ? 'selected' : '' }}>7 Hari Terakhir</option>
                        <option value="14" {{ $days === 14 ? 'selected' : '' }}>14 Hari Terakhir</option>
                        <option value="30" {{ $days === 30 ? 'selected' : '' }}>30 Hari Terakhir</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label for="category_id" class="form-label small fw-semibold text-muted mb-1">Kategori</label>
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ $categoryId === $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label for="priority" class="form-label small fw-semibold text-muted mb-1">Tingkat Prioritas</label>
                    <select class="form-select" id="priority" name="priority">
                        <option value="">Semua Prioritas</option>
                        <option value="critical" {{ $priority === 'critical' ? 'selected' : '' }}>Segera Kulakan (Kritis)</option>
                        <option value="high" {{ $priority === 'high' ? 'selected' : '' }}>Prioritas Tinggi</option>
                        <option value="medium" {{ $priority === 'medium' ? 'selected' : '' }}>Perlu Dijadwalkan</option>
                    </select>
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Terapkan
                    </button>
                    @if ($search || $categoryId || $priority || $days !== 14)
                        <a href="{{ route('restock.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Rekomendasi Kulakan --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 5%;">No</th>
                            <th>Produk</th>
                            <th class="text-center">Stok / Min</th>
                            <th class="text-center">Rata-rata Jual</th>
                            <th class="text-center">Estimasi Habis</th>
                            <th class="text-center">Saran Kulakan</th>
                            <th class="text-end">Est. Modal</th>
                            <th class="text-center">Prioritas</th>
                            <th class="text-end pe-4" style="width: 16%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recommendations as $index => $item)
                            @php
                                /** @var \App\Models\Product $product */
                                $product = $item['product'];
                            @endphp
                            <tr class="{{ $item['priority'] === 'critical' ? 'table-danger bg-opacity-10' : '' }}">
                                <td class="ps-4 text-muted small">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $product->name }}</div>
                                    <small class="text-muted">
                                        {{ $product->category->name ?? '-' }} &bull; Lead time: {{ $item['lead_time'] }} hari
                                    </small>
                                </td>
                                <td class="text-center">
                                    <span class="fw-bold {{ $product->stock <= 0 ? 'text-danger' : 'text-dark' }}">
                                        {{ $product->stock }}
                                    </span>
                                    <span class="text-muted small">/ {{ $product->min_stock }} {{ $product->unit }}</span>
                                </td>
                                <td class="text-center small">
                                    <div class="fw-semibold text-dark">{{ number_format($item['avg_daily_sales'], 1, ',', '.') }} / hari</div>
                                    <small class="text-muted">({{ $item['total_sold'] }} terjual)</small>
                                </td>
                                <td class="text-center small">
                                    @if ($product->stock <= 0)
                                        <span class="fw-bold text-danger">Sudah Habis</span>
                                    @elseif ($item['days_until_empty'] !== null)
                                        <span class="fw-semibold {{ $item['days_until_empty'] <= $item['lead_time'] ? 'text-danger' : 'text-dark' }}">
                                            &plusmn; {{ number_format($item['days_until_empty'], 1, ',', '.') }} hari
                                        </span>
                                    @else
                                        <span class="text-muted">Belum ada penjualan</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-6">
                                        +{{ $item['recommended_qty'] }} {{ $product->unit }}
                                    </span>
                                </td>
                                <td class="text-end small fw-semibold text-dark">
                                    Rp {{ number_format($item['estimated_cost'], 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    @if ($item['priority'] === 'critical')
                                        <span class="badge bg-danger">{{ $item['priority_label'] }}</span>
                                    @elseif ($item['priority'] === 'high')
                                        <span class="badge bg-warning text-dark">{{ $item['priority_label'] }}</span>
                                    @else
                                        <span class="badge bg-info text-dark">{{ $item['priority_label'] }}</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('stock-ins.create', ['product_id' => $product->id, 'quantity' => $item['recommended_qty']]) }}"
                                       class="btn btn-primary btn-sm fw-semibold">
                                        <i class="bi bi-cart-check me-1"></i>Catat Kulakan
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-check2-circle fs-1 d-block mb-2 text-success"></i>
                                    <div class="fw-semibold text-success">Tidak Ada Produk yang Perlu Dikulak</div>
                                    <small>Seluruh stok produk masih mencukupi untuk memenuhi laju penjualan dan waktu tunggu supplier.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection