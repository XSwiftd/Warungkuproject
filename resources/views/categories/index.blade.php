@extends('layouts.app')

@section('title', 'Daftar Kategori')
@section('page-title', 'Manajemen Kategori')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="h5 fw-bold text-dark mb-1">Daftar Kategori Produk</h2>
            <p class="text-muted small mb-0">Kelompokkan barang dagangan warung agar pencarian dan laporan lebih rapi.</p>
        </div>
        <div>
            <a href="{{ route('categories.create') }}" class="btn btn-primary fw-semibold">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
            </a>
        </div>
    </div>

    {{-- Form Pencarian Kategori --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('categories.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-9">
                    <label for="search" class="form-label small fw-semibold text-muted mb-1">Cari Nama Kategori</label>
                    <input
                        type="text"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Ketik nama kategori (contoh: Sembako, Minuman)..."
                    >
                </div>

                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if ($search)
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary" title="Reset Pencarian">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Daftar Kategori --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 6%;">No</th>
                            <th style="width: 26%;">Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-center" style="width: 16%;">Jumlah Produk</th>
                            <th class="text-end pe-4" style="width: 16%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $index => $category)
                            <tr>
                                <td class="ps-4 text-muted small">{{ $categories->firstItem() + $index }}</td>
                                <td class="fw-semibold text-dark">{{ $category->name }}</td>
                                <td class="text-muted small">
                                    {{ $category->description ?: '-' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                        {{ $category->products_count }} Produk
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-outline-warning" title="Ubah Kategori">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori {{ addslashes($category->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger rounded-end" title="Hapus Kategori">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-tags fs-1 d-block mb-2 text-secondary"></i>
                                    @if ($search)
                                        <div class="fw-semibold">Kategori tidak ditemukan</div>
                                        <small>Coba gunakan kata kunci pencarian lain.</small>
                                    @else
                                        <div class="fw-semibold">Belum ada kategori tercatat</div>
                                        <small>Klik tombol <strong>Tambah Kategori</strong> untuk membuat kategori pertama warung Anda.</small>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($categories->hasPages())
            <div class="card-footer bg-white border-top py-3 px-4">
                {{ $categories->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection