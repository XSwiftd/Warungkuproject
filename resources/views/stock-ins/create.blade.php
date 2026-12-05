@extends('layouts.app')

@section('title', 'Catat Barang Masuk')
@section('page-title', 'Catat Barang Masuk Baru')

@section('content')
    <div class="mb-3">
        <a href="{{ route('stock-ins.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Barang Masuk
        </a>
    </div>

    @if ($products->isEmpty())
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Belum ada produk terdaftar.</strong> Tambahkan minimal satu produk terlebih dahulu sebelum mencatat barang masuk.
                </div>
                <a href="{{ route('products.create') }}" class="btn btn-sm btn-warning fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Produk
                </a>
            </div>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold text-dark mb-1">Formulir Barang Masuk</h2>
            <p class="text-muted small mb-4">Jumlah yang dimasukkan akan otomatis menambah stok produk dan dicatat ke riwayat mutasi stok.</p>

            <form method="POST" action="{{ route('stock-ins.store') }}" novalidate>
                @csrf

                <div class="row g-3">
                    <div class="col-12 col-md-7">
                        <label for="product_id" class="form-label fw-semibold small">Pilih Produk <span class="text-danger">*</span></label>
                        <select class="form-select @error('product_id') is-invalid @enderror" id="product_id" name="product_id" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($products as $product)
                                <option
                                    value="{{ $product->id }}"
                                    data-price="{{ (float) $product->purchase_price }}"
                                    data-stock="{{ $product->stock }}"
                                    data-unit="{{ $product->unit }}"
                                    {{ (string) old('product_id', request('product_id')) === (string) $product->id ? 'selected' : '' }}
                                >
                                    {{ $product->name }} (Stok saat ini: {{ $product->stock }} {{ $product->unit }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="productInfoHint" class="form-text text-primary d-none"></div>
                    </div>

                    <div class="col-12 col-md-5">
                        <label for="entry_date" class="form-label fw-semibold small">Tanggal Masuk <span class="text-danger">*</span></label>
                        <input
                            type="date"
                            class="form-control @error('entry_date') is-invalid @enderror"
                            id="entry_date"
                            name="entry_date"
                            value="{{ old('entry_date', now()->toDateString()) }}"
                            required
                        >
                        @error('entry_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="quantity" class="form-label fw-semibold small">Jumlah Barang Masuk <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input
                                type="number"
                                class="form-control @error('quantity') is-invalid @enderror"
                                id="quantity"
                                name="quantity"
                                value="{{ old('quantity', max(1, (int) request('quantity', 1))) }}"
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
                        <label for="purchase_price" class="form-label fw-semibold small">Harga Beli per Satuan <span class="text-danger">*</span></label>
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
                        <label for="total_preview" class="form-label fw-semibold small">Estimasi Total Nilai</label>
                        <input
                            type="text"
                            class="form-control bg-light fw-bold text-primary"
                            id="total_preview"
                            value="Rp 0"
                            readonly
                        >
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                value="1"
                                id="update_purchase_price"
                                name="update_purchase_price"
                                {{ old('_token') ? (old('update_purchase_price') ? 'checked' : '') : 'checked' }}
                            >
                            <label class="form-check-label small text-dark" for="update_purchase_price">
                                Perbarui harga beli pada data master produk dengan harga beli kulakan ini
                            </label>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="supplier" class="form-label fw-semibold small">Sumber Pembelian / Supplier</label>
                        <input
                            type="text"
                            class="form-control @error('supplier') is-invalid @enderror"
                            id="supplier"
                            name="supplier"
                            value="{{ old('supplier') }}"
                            maxlength="150"
                            placeholder="Contoh: Agen Sembako Makmur / Pasar Induk"
                        >
                        @error('supplier')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="notes" class="form-label fw-semibold small">Catatan (Opsional)</label>
                        <input
                            type="text"
                            class="form-control @error('notes') is-invalid @enderror"
                            id="notes"
                            name="notes"
                            value="{{ old('notes') }}"
                            maxlength="500"
                            placeholder="Contoh: Nota pembelian #104, kondisi baik"
                        >
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('stock-ins.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary fw-semibold" {{ $products->isEmpty() ? 'disabled' : '' }}>
                        <i class="bi bi-save me-1"></i> Simpan Barang Masuk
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
        const quantityInput = document.getElementById('quantity');
        const priceInput = document.getElementById('purchase_price');
        const unitLabel = document.getElementById('unitLabel');
        const productInfoHint = document.getElementById('productInfoHint');
        const totalPreview = document.getElementById('total_preview');

        function formatRupiah(amount) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(amount || 0));
        }

        function updateTotalPreview() {
            const qty = parseFloat(quantityInput.value) || 0;
            const price = parseFloat(priceInput.value) || 0;
            totalPreview.value = formatRupiah(qty * price);
        }

        function syncProductMeta(shouldFillPrice) {
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            if (!selectedOption || !selectedOption.value) {
                unitLabel.textContent = 'satuan';
                productInfoHint.classList.add('d-none');
                productInfoHint.textContent = '';
                updateTotalPreview();
                return;
            }

            const unit = selectedOption.dataset.unit || 'satuan';
            const stock = selectedOption.dataset.stock || '0';
            const defaultPrice = selectedOption.dataset.price || '0';

            unitLabel.textContent = unit;
            productInfoHint.textContent = 'Stok saat ini: ' + stock + ' ' + unit + ' • Harga beli master: ' + formatRupiah(defaultPrice);
            productInfoHint.classList.remove('d-none');

            if (shouldFillPrice) {
                priceInput.value = defaultPrice;
            }

            updateTotalPreview();
        }

        productSelect.addEventListener('change', function () {
            syncProductMeta(true);
        });

        quantityInput.addEventListener('input', updateTotalPreview);
        priceInput.addEventListener('input', updateTotalPreview);

        // Sinkronisasi awal saat halaman dimuat (termasuk jika kembali dari validasi gagal)
        syncProductMeta(!priceInput.value);
    });
</script>
@endpush