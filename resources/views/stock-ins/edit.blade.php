@extends('layouts.app')

@section('title', 'Koreksi Barang Masuk')
@section('page-title', 'Koreksi Pencatatan Barang Masuk')

@section('content')
    <div class="mb-3">
        <a href="{{ route('stock-ins.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Barang Masuk
        </a>
    </div>

    <div class="alert alert-info border-0 shadow-sm rounded-4 mb-4">
        <div class="d-flex align-items-start gap-2">
            <i class="bi bi-info-circle-fill fs-5 mt-1"></i>
            <div class="small">
                <strong>Cara Kerja Koreksi:</strong> Jika Anda mengubah jumlah barang masuk, sistem akan menghitung selisihnya, memperbarui stok produk secara otomatis, dan mencatat riwayat <em>Koreksi Barang Masuk</em> di buku mutasi stok. Produk tidak dapat diganti pada halaman koreksi ini.
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold text-dark mb-1">Formulir Koreksi Barang Masuk</h2>
            <p class="text-muted small mb-4">Perbaiki jumlah barang, harga beli, tanggal masuk, atau sumber pembelian apabila terdapat kesalahan catat.</p>

            <form method="POST" action="{{ route('stock-ins.update', $stockIn) }}" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12 col-md-7">
                        <label for="product_name" class="form-label fw-semibold small">Produk (Terkunci)</label>
                        <input
                            type="text"
                            class="form-control bg-light"
                            id="product_name"
                            value="{{ $stockIn->product->name ?? '-' }} (Stok saat ini: {{ $stockIn->product->stock ?? 0 }} {{ $stockIn->product->unit ?? '' }})"
                            readonly
                            disabled
                        >
                    </div>

                    <div class="col-12 col-md-5">
                        <label for="entry_date" class="form-label fw-semibold small">Tanggal Masuk <span class="text-danger">*</span></label>
                        <input
                            type="date"
                            class="form-control @error('entry_date') is-invalid @enderror"
                            id="entry_date"
                            name="entry_date"
                            value="{{ old('entry_date', $stockIn->entry_date->format('Y-m-d')) }}"
                            required
                        >
                        @error('entry_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="quantity" class="form-label fw-semibold small">Jumlah Barang Masuk <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input
                                type="number"
                                class="form-control @error('quantity') is-invalid @enderror"
                                id="quantity"
                                name="quantity"
                                value="{{ old('quantity', $stockIn->quantity) }}"
                                min="1"
                                step="1"
                                required
                            >
                            <span class="input-group-text">{{ $stockIn->product->unit ?? 'satuan' }}</span>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text">Jumlah tercatat sebelumnya: <strong>{{ $stockIn->quantity }} {{ $stockIn->product->unit ?? '' }}</strong>.</div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="purchase_price" class="form-label fw-semibold small">Harga Beli per Satuan <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input
                                type="number"
                                class="form-control @error('purchase_price') is-invalid @enderror"
                                id="purchase_price"
                                name="purchase_price"
                                value="{{ old('purchase_price', (float) $stockIn->purchase_price) }}"
                                min="0"
                                step="any"
                                required
                            >
                            @error('purchase_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="supplier" class="form-label fw-semibold small">Sumber Pembelian / Supplier</label>
                        <input
                            type="text"
                            class="form-control @error('supplier') is-invalid @enderror"
                            id="supplier"
                            name="supplier"
                            value="{{ old('supplier', $stockIn->supplier) }}"
                            maxlength="150"
                            placeholder="Contoh: Agen Sembako Makmur"
                        >
                        @error('supplier')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="notes" class="form-label fw-semibold small">Alasan Koreksi / Catatan</label>
                        <input
                            type="text"
                            class="form-control @error('notes') is-invalid @enderror"
                            id="notes"
                            name="notes"
                            value="{{ old('notes', $stockIn->notes) }}"
                            maxlength="500"
                            placeholder="Contoh: Salah hitung saat terima barang dari agen"
                        >
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('stock-ins.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-warning fw-semibold">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Koreksi
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection