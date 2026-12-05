@extends('layouts.app')

@section('title', 'Transaksi Baru')
@section('page-title', 'Kasir — Transaksi Penjualan Baru')

@section('content')
    <div class="mb-3">
        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Transaksi
        </a>
    </div>

    @if ($products->isEmpty())
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Belum ada produk tersedia.</strong> Tambahkan produk dan isi stok terlebih dahulu sebelum melakukan transaksi kasir.
                </div>
                <a href="{{ route('products.create') }}" class="btn btn-sm btn-warning fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Produk
                </a>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i> Periksa kembali input transaksi Anda:</div>
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $oldItems = old('items', [
            ['product_id' => '', 'quantity' => 1],
        ]);
        $initialMethod = old('payment_method', \App\Models\Transaction::METHOD_CASH);
    @endphp

    <form method="POST" action="{{ route('transactions.store') }}" id="posForm" novalidate>
        @csrf

        <div class="row g-4">
            {{-- Kolom Kiri: Keranjang Belanja Multi-Item --}}
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="h6 fw-bold text-dark mb-0">Daftar Barang Dibeli</h2>
                            <small class="text-muted">Pilih produk dan jumlah pembelian; stok akan otomatis berkurang saat disimpan.</small>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm fw-semibold" id="addItemBtn" {{ $products->isEmpty() ? 'disabled' : '' }}>
                            <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                        </button>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0" id="itemsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4" style="width: 42%;">Produk</th>
                                        <th class="text-end" style="width: 18%;">Harga Jual</th>
                                        <th class="text-center" style="width: 17%;">Jumlah</th>
                                        <th class="text-end" style="width: 18%;">Subtotal</th>
                                        <th class="text-center pe-3" style="width: 5%;"></th>
                                    </tr>
                                </thead>
                                <tbody id="itemsBody">
                                    @foreach ($oldItems as $rowIndex => $oldItem)
                                        <tr class="item-row">
                                            <td class="ps-4">
                                                <select
                                                    class="form-select form-select-sm product-select @error("items.{$rowIndex}.product_id") is-invalid @enderror"
                                                    name="items[{{ $rowIndex }}][product_id]"
                                                    required
                                                >
                                                    <option value="">-- Pilih Produk --</option>
                                                    @foreach ($products as $product)
                                                        <option
                                                            value="{{ $product->id }}"
                                                            data-price="{{ (float) $product->selling_price }}"
                                                            data-stock="{{ $product->stock }}"
                                                            data-unit="{{ $product->unit }}"
                                                            {{ (string) ($oldItem['product_id'] ?? '') === (string) $product->id ? 'selected' : '' }}
                                                            {{ $product->stock <= 0 ? 'disabled' : '' }}
                                                        >
                                                            {{ $product->name }} (Stok: {{ $product->stock }} {{ $product->unit }}){{ $product->stock <= 0 ? ' — HABIS' : '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <small class="text-muted stock-hint d-block mt-1"></small>
                                            </td>
                                            <td class="text-end small text-muted unit-price-display">Rp 0</td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <input
                                                        type="number"
                                                        class="form-control text-center qty-input @error("items.{$rowIndex}.quantity") is-invalid @enderror"
                                                        name="items[{{ $rowIndex }}][quantity]"
                                                        value="{{ $oldItem['quantity'] ?? 1 }}"
                                                        min="1"
                                                        step="1"
                                                        required
                                                    >
                                                    <span class="input-group-text unit-label">pcs</span>
                                                </div>
                                            </td>
                                            <td class="text-end fw-semibold text-dark subtotal-display">Rp 0</td>
                                            <td class="text-center pe-3">
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-row-btn" title="Hapus Baris">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer bg-light border-top py-3 px-4 d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Total Item: <strong id="totalItemsCount">0</strong> jenis</span>
                        <div class="text-end">
                            <small class="text-muted d-block">TOTAL BELANJA</small>
                            <span class="fs-4 fw-bold text-primary" id="grandTotalTop">Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Ringkasan Pembayaran & Identitas Pelanggan --}}
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h2 class="h6 fw-bold text-dark mb-0">Pembayaran &amp; Pelanggan</h2>
                    </div>

                    <div class="card-body p-4">
                        <div class="bg-primary-subtle border border-primary-subtle rounded-4 p-3 text-center mb-4">
                            <small class="text-primary fw-semibold d-block">TOTAL TAGIHAN</small>
                            <div class="fs-2 fw-bold text-primary" id="grandTotalCard">Rp 0</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small d-block">Metode Pembayaran <span class="text-danger">*</span></label>
                            <div class="btn-group w-100" role="group">
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="payment_method"
                                    id="methodCash"
                                    value="{{ \App\Models\Transaction::METHOD_CASH }}"
                                    {{ $initialMethod === \App\Models\Transaction::METHOD_CASH ? 'checked' : '' }}
                                >
                                <label class="btn btn-outline-success fw-semibold" for="methodCash">
                                    <i class="bi bi-cash-coin me-1"></i> Tunai
                                </label>

                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="payment_method"
                                    id="methodDebt"
                                    value="{{ \App\Models\Transaction::METHOD_DEBT }}"
                                    {{ $initialMethod === \App\Models\Transaction::METHOD_DEBT ? 'checked' : '' }}
                                >
                                <label class="btn btn-outline-warning text-dark fw-semibold" for="methodDebt">
                                    <i class="bi bi-journal-text me-1"></i> Utang / Kasbon
                                </label>
                            </div>
                        </div>

                        {{-- Bagian Pembayaran Tunai --}}
                        <div id="cashPaymentSection">
                            <div class="mb-2">
                                <label for="paid_amount" class="form-label fw-semibold small">Uang Diterima (Tunai) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input
                                        type="number"
                                        class="form-control fw-bold @error('paid_amount') is-invalid @enderror"
                                        id="paid_amount"
                                        name="paid_amount"
                                        value="{{ old('paid_amount') }}"
                                        min="0"
                                        step="any"
                                        placeholder="0"
                                    >
                                    @error('paid_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-1 mb-3">
                                <button type="button" class="btn btn-outline-secondary btn-sm quick-cash-btn" data-mode="exact">Uang Pas</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm quick-cash-btn" data-amount="10000">10rb</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm quick-cash-btn" data-amount="20000">20rb</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm quick-cash-btn" data-amount="50000">50rb</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm quick-cash-btn" data-amount="100000">100rb</button>
                            </div>

                            <div class="bg-light border rounded-3 p-3 mb-3 d-flex justify-content-between align-items-center">
                                <span class="small fw-semibold text-muted">Kembalian</span>
                                <span class="fs-5 fw-bold text-success" id="changeDisplay">Rp 0</span>
                            </div>
                        </div>

                        {{-- Peringatan Otomatis Saat Kasbon Dipilih --}}
                        <div id="debtNoticeSection" class="alert alert-warning border-0 small rounded-3 mb-3 d-none">
                            <i class="bi bi-info-circle-fill me-1"></i>
                            Transaksi ini akan tercatat sebagai <strong>Utang / Kasbon</strong> penuh atas nama pelanggan di bawah ini.
                        </div>

                        <div class="mb-3">
                            <label for="customer_name" class="form-label fw-semibold small">
                                Nama Pelanggan <span class="text-danger d-none" id="customerRequiredMark">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control @error('customer_name') is-invalid @enderror"
                                id="customer_name"
                                name="customer_name"
                                value="{{ old('customer_name') }}"
                                maxlength="150"
                                placeholder="Opsional untuk tunai, wajib untuk kasbon"
                            >
                            @error('customer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="customer_phone" class="form-label fw-semibold small">No. HP / WhatsApp (Opsional)</label>
                            <input
                                type="text"
                                class="form-control @error('customer_phone') is-invalid @enderror"
                                id="customer_phone"
                                name="customer_phone"
                                value="{{ old('customer_phone') }}"
                                maxlength="30"
                                placeholder="Contoh: 081234567890"
                            >
                            @error('customer_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="form-label fw-semibold small">Catatan Nota (Opsional)</label>
                            <input
                                type="text"
                                class="form-control @error('notes') is-invalid @enderror"
                                id="notes"
                                name="notes"
                                value="{{ old('notes') }}"
                                maxlength="500"
                                placeholder="Contoh: Titip diantar ke rumah"
                            >
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" {{ $products->isEmpty() ? 'disabled' : '' }}>
                            <i class="bi bi-check2-circle me-1"></i> Proses &amp; Simpan Transaksi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    {{-- Template Baris Item Baru untuk JavaScript --}}
    <template id="itemRowTemplate">
        <tr class="item-row">
            <td class="ps-4">
                <select class="form-select form-select-sm product-select" name="items[__INDEX__][product_id]" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        <option
                            value="{{ $product->id }}"
                            data-price="{{ (float) $product->selling_price }}"
                            data-stock="{{ $product->stock }}"
                            data-unit="{{ $product->unit }}"
                            {{ $product->stock <= 0 ? 'disabled' : '' }}
                        >
                            {{ $product->name }} (Stok: {{ $product->stock }} {{ $product->unit }}){{ $product->stock <= 0 ? ' — HABIS' : '' }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted stock-hint d-block mt-1"></small>
            </td>
            <td class="text-end small text-muted unit-price-display">Rp 0</td>
            <td>
                <div class="input-group input-group-sm">
                    <input
                        type="number"
                        class="form-control text-center qty-input"
                        name="items[__INDEX__][quantity]"
                        value="1"
                        min="1"
                        step="1"
                        required
                    >
                    <span class="input-group-text unit-label">pcs</span>
                </div>
            </td>
            <td class="text-end fw-semibold text-dark subtotal-display">Rp 0</td>
            <td class="text-center pe-3">
                <button type="button" class="btn btn-outline-danger btn-sm remove-row-btn" title="Hapus Baris">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    </template>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const itemsBody = document.getElementById('itemsBody');
        const addItemBtn = document.getElementById('addItemBtn');
        const rowTemplate = document.getElementById('itemRowTemplate').innerHTML;

        const grandTotalTop = document.getElementById('grandTotalTop');
        const grandTotalCard = document.getElementById('grandTotalCard');
        const totalItemsCount = document.getElementById('totalItemsCount');

        const methodCash = document.getElementById('methodCash');
        const methodDebt = document.getElementById('methodDebt');
        const cashPaymentSection = document.getElementById('cashPaymentSection');
        const debtNoticeSection = document.getElementById('debtNoticeSection');
        const customerRequiredMark = document.getElementById('customerRequiredMark');
        const paidAmountInput = document.getElementById('paid_amount');
        const changeDisplay = document.getElementById('changeDisplay');

        let rowCounter = itemsBody.querySelectorAll('.item-row').length;
        let currentGrandTotal = 0;

        function formatRupiah(amount) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(amount || 0));
        }

        function recalculateAll() {
            const rows = itemsBody.querySelectorAll('.item-row');
            let grandTotal = 0;
            let activeItemTypes = 0;

            rows.forEach(function (row) {
                const select = row.querySelector('.product-select');
                const qtyInput = row.querySelector('.qty-input');
                const unitPriceDisplay = row.querySelector('.unit-price-display');
                const subtotalDisplay = row.querySelector('.subtotal-display');
                const unitLabel = row.querySelector('.unit-label');
                const stockHint = row.querySelector('.stock-hint');

                const option = select.options[select.selectedIndex];
                if (!option || !option.value) {
                    unitPriceDisplay.textContent = 'Rp 0';
                    subtotalDisplay.textContent = 'Rp 0';
                    unitLabel.textContent = 'pcs';
                    stockHint.textContent = '';
                    return;
                }

                activeItemTypes++;
                const price = parseFloat(option.dataset.price) || 0;
                const stock = parseInt(option.dataset.stock, 10) || 0;
                const unit = option.dataset.unit || 'pcs';
                const qty = parseInt(qtyInput.value, 10) || 0;
                const subtotal = price * qty;

                unitLabel.textContent = unit;
                unitPriceDisplay.textContent = formatRupiah(price);
                subtotalDisplay.textContent = formatRupiah(subtotal);

                if (qty > stock) {
                    stockHint.className = 'text-danger fw-semibold stock-hint d-block mt-1';
                    stockHint.textContent = 'Melebihi stok tersedia (' + stock + ' ' + unit + ')!';
                } else {
                    stockHint.className = 'text-muted stock-hint d-block mt-1';
                    stockHint.textContent = 'Sisa stok: ' + stock + ' ' + unit;
                }

                grandTotal += subtotal;
            });

            currentGrandTotal = grandTotal;
            totalItemsCount.textContent = activeItemTypes;
            grandTotalTop.textContent = formatRupiah(grandTotal);
            grandTotalCard.textContent = formatRupiah(grandTotal);

            updateChange();
            updateRemoveButtons();
        }

        function updateChange() {
            const paid = parseFloat(paidAmountInput.value) || 0;
            const diff = paid - currentGrandTotal;

            if (paid === 0 && currentGrandTotal === 0) {
                changeDisplay.textContent = 'Rp 0';
                changeDisplay.className = 'fs-5 fw-bold text-success';
                return;
            }

            if (diff < 0) {
                changeDisplay.textContent = 'Kurang ' + formatRupiah(Math.abs(diff));
                changeDisplay.className = 'fs-6 fw-bold text-danger';
            } else {
                changeDisplay.textContent = formatRupiah(diff);
                changeDisplay.className = 'fs-5 fw-bold text-success';
            }
        }

        function updateRemoveButtons() {
            const buttons = itemsBody.querySelectorAll('.remove-row-btn');
            buttons.forEach(function (btn) {
                btn.disabled = buttons.length <= 1;
            });
        }

        function togglePaymentMethod() {
            if (methodDebt.checked) {
                cashPaymentSection.classList.add('d-none');
                debtNoticeSection.classList.remove('d-none');
                customerRequiredMark.classList.remove('d-none');
            } else {
                cashPaymentSection.classList.remove('d-none');
                debtNoticeSection.classList.add('d-none');
                customerRequiredMark.classList.add('d-none');
            }
        }

        addItemBtn.addEventListener('click', function () {
            const html = rowTemplate.replace(/__INDEX__/g, rowCounter++);
            itemsBody.insertAdjacentHTML('beforeend', html);
            recalculateAll();
        });

        itemsBody.addEventListener('change', function (e) {
            if (e.target.classList.contains('product-select')) {
                recalculateAll();
            }
        });

        itemsBody.addEventListener('input', function (e) {
            if (e.target.classList.contains('qty-input')) {
                recalculateAll();
            }
        });

        itemsBody.addEventListener('click', function (e) {
            const removeBtn = e.target.closest('.remove-row-btn');
            if (removeBtn && !removeBtn.disabled) {
                removeBtn.closest('.item-row').remove();
                recalculateAll();
            }
        });

        paidAmountInput.addEventListener('input', updateChange);

        document.querySelectorAll('.quick-cash-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (btn.dataset.mode === 'exact') {
                    paidAmountInput.value = Math.round(currentGrandTotal);
                } else {
                    paidAmountInput.value = btn.dataset.amount;
                }
                updateChange();
            });
        });

        methodCash.addEventListener('change', togglePaymentMethod);
        methodDebt.addEventListener('change', togglePaymentMethod);

        togglePaymentMethod();
        recalculateAll();
    });
</script>
@endpush