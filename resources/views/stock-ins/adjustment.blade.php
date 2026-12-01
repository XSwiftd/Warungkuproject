@extends('layouts.app')

@section('title', 'Penyesuaian Stok')
@section('page-title', 'Penyesuaian Stok Barang')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('stock-ins.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Barang Masuk
        </a>
        <a href="{{ route('stock-ins.mutations') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-clock-history me-1"></i> Lihat Riwayat Mutasi
        </a>
    </div>

    @if ($products->isEmpty())
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Belum ada produk terdaftar.</strong> Tambahkan produk terlebih dahulu sebelum melakukan penyesuaian stok.
                </div>
                <a href="{{ route('products.create') }}" class="btn btn-sm btn-warning fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Produk
                </a>
            </div>
        </div>
    @endif

    <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4">
        <div class="d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-circle-fill fs-5 mt-1"></i>
            <div class="small">
                <strong>Kapan menggunakan Penyesuaian Stok?</strong> Gunakan formulir ini untuk mencatat barang rusak, hilang, kedaluwarsa, atau selisih hitung fisik (stok opname). Untuk pembelian/kulakan dari pemasok, tetap gunakan menu <strong>Catat Barang Masuk</strong>.
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold text-dark mb-1">Formulir Penyesuaian Stok</h2>
            <p class="text-muted small mb-4">Perubahan stok akan langsung diterapkan pada produk dan direkam otomatis di buku riwayat mutasi stok.</p>

            <form method="POST" action="{{ route('stock-ins.adjustment.store') }}" novalidate>
                @csrf

                <div class="row g-3">
                    <div class="col-12 col-md-7">
                        <label for="product_id" class="form-label fw-semibold small">Pilih Produk <span class="text-danger">*</span></label>
                        <select class="form-select @error('product_id') is-invalid @enderror" id="product_id" name="product_id" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($products as $product)
                                <option
                                    value="{{ $product->id }}"
                                    data-stock="{{ $product->stock }}"
                                    data-unit="{{ $product->unit }}"
                                    {{ (string) old('product_id') === (string) $product->id ? 'selected' : '' }}
                                >
                                    {{ $product->name }} (Stok saat ini: {{ $product->stock }} {{ $product->unit }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-5">
                        <label for="direction" class="form-label fw-semibold small">Jenis Penyesuaian <span class="text-danger">*</span></label>
                        <select class="form-select @error('direction') is-invalid @enderror" id="direction" name="direction" required>
                            <option value="decrease" {{ old('direction', 'decrease') === 'decrease' ? 'selected' : '' }}>
                                Kurangi Stok (Rusak / Hilang / Kedaluwarsa)
                            </option>
                            <option value="increase" {{ old('direction') === 'increase' ? 'selected' : '' }}>
                                Tambah Stok (Selisih Lebih Stok Opname)
                            </option>
                        </select>
                        @error('direction')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="quantity" class="form-label fw-semibold small">Jumlah Penyesuaian <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input
                                type="number"
                                class="form-control @error('quantity') is-invalid @enderror"
                                id="quantity"
                                name="quantity"
                                value="{{ old('quantity', 1) }}"
                                min="1"
                                step="1"
                                required
                            >
                            <span class="input-group-text" id="unitLabel">satuan</span>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="reason" class="form-label fw-semibold small">Alasan Penyesuaian <span class="text-danger">*</span></label>
                        <select class="form-select @error('reason') is-invalid @enderror" id="reason" name="reason" required>
                            <option value="">-- Pilih Alasan --</option>
                            @php
                                $reasons = [
                                    'Barang Rusak',
                                    'Barang Hilang',
                                    'Kedaluwarsa',
                                    'Selisih Stok Opname',
                                    'Retur ke Pemasok',
                                    'Lainnya',
                                ];
                            @endphp
                            @foreach ($reasons as $reasonOption)
                                <option value="{{ $reasonOption }}" {{ old('reason') === $reasonOption ? 'selected' : '' }}>
                                    {{ $reasonOption }}
                                </option>
                            @endforeach
                        </select>
                        @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="stock_preview" class="form-label fw-semibold small">Perkiraan Stok Akhir</label>
                        <input
                            type="text"
                            class="form-control bg-light fw-bold"
                            id="stock_preview"
                            value="-"
                            readonly
                        >
                        <div id="stockPreviewHint" class="form-text text-muted">Pilih produk untuk melihat simulasi stok.</div>
                    </div>

                    <div class="col-12">
                        <label for="notes" class="form-label fw-semibold small">Catatan Tambahan (Opsional)</label>
                        <textarea
                            class="form-control @error('notes') is-invalid @enderror"
                            id="notes"
                            name="notes"
                            rows="3"
                            maxlength="500"
                            placeholder="Contoh: Kemasan robek saat penataan rak, atau tanggal kedaluwarsa sudah lewat..."
                        >{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('stock-ins.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-warning fw-semibold" {{ $products->isEmpty() ? 'disabled' : '' }}>
                        <i class="bi bi-check2-circle me-1"></i> Simpan Penyesuaian Stok
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const productSelect = document.getElementById('product_id');
        const directionSelect = document.getElementById('direction');
        const quantityInput = document.getElementById('quantity');
        const unitLabel = document.getElementById('unitLabel');
        const stockPreview = document.getElementById('stock_preview');
        const stockPreviewHint = document.getElementById('stockPreviewHint');

        function updatePreview() {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            if (!selectedOption || !selectedOption.value) {
                unitLabel.textContent = 'satuan';
                stockPreview.value = '-';
                stockPreview.className = 'form-control bg-light fw-bold';
                stockPreviewHint.className = 'form-text text-muted';
                stockPreviewHint.textContent = 'Pilih produk untuk melihat simulasi stok.';
                return;
            }

            const currentStock = parseInt(selectedOption.dataset.stock, 10) || 0;
            const unit = selectedOption.dataset.unit || 'satuan';
            const qty = parseInt(quantityInput.value, 10) || 0;
            const direction = directionSelect.value;

            unitLabel.textContent = unit;

            const resultStock = direction === 'decrease'
                ? currentStock - qty
                : currentStock + qty;

            stockPreview.value = resultStock + ' ' + unit;

            if (resultStock < 0) {
                stockPreview.className = 'form-control bg-danger-subtle text-danger fw-bold border-danger';
                stockPreviewHint.className = 'form-text text-danger';
                stockPreviewHint.textContent = 'Stok tidak mencukupi! Stok saat ini hanya ' + currentStock + ' ' + unit + '.';
            } else {
                const sign = direction === 'decrease' ? '-' : '+';
                stockPreview.className = 'form-control bg-light text-dark fw-bold';
                stockPreviewHint.className = 'form-text text-muted';
                stockPreviewHint.textContent = 'Stok saat ini: ' + currentStock + ' ' + unit + ' (' + sign + qty + ' ' + unit + ').';
            }
        }

        productSelect.addEventListener('change', updatePreview);
        directionSelect.addEventListener('change', updatePreview);
        quantityInput.addEventListener('input', updatePreview);

        updatePreview();
    });
</script>
@endpush