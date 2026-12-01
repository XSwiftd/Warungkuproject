@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk Baru')

@section('content')
    <div class="mb-3">
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Produk
        </a>
    </div>

    @if ($categories->isEmpty())
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Belum ada kategori produk.</strong> Tambahkan minimal satu kategori terlebih dahulu sebelum membuat produk.
                </div>
                @if (Route::has('categories.create'))
                    <a href="{{ route('categories.create') }}" class="btn btn-sm btn-warning fw-semibold">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
                    </a>
                @endif
            </div>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold text-dark mb-1">Formulir Produk Baru</h2>
            <p class="text-muted small mb-4">Lengkapi informasi produk di bawah ini sesuai barang yang dijual di warung.</p>

            <form method="POST" action="{{ route('products.store') }}" novalidate>
                @csrf

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label fw-semibold small">Nama Produk <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control @error('name') is-invalid @enderror"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Beras Ramos 5 kg"
                            required
                            autofocus
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="category_id" class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
                        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="unit" class="form-label fw-semibold small">Satuan Barang <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control @error('unit') is-invalid @enderror"
                            id="unit"
                            name="unit"
                            value="{{ old('unit') }}"
                            placeholder="Contoh: pcs, kg, bungkus, dus"
                            required
                        >
                        @error('unit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="purchase_price" class="form-label fw-semibold small">Harga Beli (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input
                                type="number"
                                class="form-control @error('purchase_price') is-invalid @enderror"
                                id="purchase_price"
                                name="purchase_price"
                                value="{{ old('purchase_price') }}"
                                min="0"
                                step="any"
                                placeholder="0"
                                required
                            >
                            @error('purchase_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="selling_price" class="form-label fw-semibold small">Harga Jual (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input
                                type="number"
                                class="form-control @error('selling_price') is-invalid @enderror"
                                id="selling_price"
                                name="selling_price"
                                value="{{ old('selling_price') }}"
                                min="0"
                                step="any"
                                placeholder="0"
                                required
                            >
                            @error('selling_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="stock" class="form-label fw-semibold small">Stok Awal <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            class="form-control @error('stock') is-invalid @enderror"
                            id="stock"
                            name="stock"
                            value="{{ old('stock', 0) }}"
                            min="0"
                            step="1"
                            required
                        >
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="min_stock" class="form-label fw-semibold small">Stok Minimum <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            class="form-control @error('min_stock') is-invalid @enderror"
                            id="min_stock"
                            name="min_stock"
                            value="{{ old('min_stock', 5) }}"
                            min="0"
                            step="1"
                            required
                        >
                        <div class="form-text">Peringatan muncul jika stok mencapai batas ini.</div>
                        @error('min_stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="lead_time" class="form-label fw-semibold small">Lead Time Pemasok (Hari)</label>
                        <input
                            type="number"
                            class="form-control @error('lead_time') is-invalid @enderror"
                            id="lead_time"
                            name="lead_time"
                            value="{{ old('lead_time') }}"
                            min="1"
                            max="365"
                            step="1"
                            placeholder="Opsional (contoh: 2)"
                        >
                        <div class="form-text">Kosongkan jika ingin memakai nilai bawaan sistem.</div>
                        @error('lead_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary fw-semibold" {{ $categories->isEmpty() ? 'disabled' : '' }}>
                        <i class="bi bi-save me-1"></i> Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection