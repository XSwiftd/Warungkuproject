@extends('layouts.app')

@section('title', 'Catat Utang Manual')
@section('page-title', 'Catat Utang Pelanggan Manual')

@section('content')
    <div class="mb-3">
        <a href="{{ route('debts.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Utang
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold text-dark mb-1">Formulir Catatan Utang Manual</h2>
                    <p class="text-muted small mb-4">Gunakan formulir ini untuk mencatat piutang pelanggan di luar transaksi kasir (misalnya saldo kasbon lama).</p>

                    <form method="POST" action="{{ route('debts.store') }}" novalidate>
                        @csrf

                        <div class="row g-3">
                            <div class="col-12 col-md-7">
                                <label for="customer_name" class="form-label fw-semibold small">Nama Pelanggan <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control @error('customer_name') is-invalid @enderror"
                                    id="customer_name"
                                    name="customer_name"
                                    value="{{ old('customer_name') }}"
                                    maxlength="150"
                                    placeholder="Contoh: Bu Siti / Pak RT"
                                    required
                                >
                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-5">
                                <label for="customer_phone" class="form-label fw-semibold small">No. HP / WhatsApp</label>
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

                            <div class="col-12 col-md-6">
                                <label for="total_debt" class="form-label fw-semibold small">Nominal Utang <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input
                                        type="number"
                                        class="form-control @error('total_debt') is-invalid @enderror"
                                        id="total_debt"
                                        name="total_debt"
                                        value="{{ old('total_debt') }}"
                                        min="100"
                                        step="any"
                                        placeholder="0"
                                        required
                                    >
                                    @error('total_debt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="due_date" class="form-label fw-semibold small">Tanggal Jatuh Tempo (Opsional)</label>
                                <input
                                    type="date"
                                    class="form-control @error('due_date') is-invalid @enderror"
                                    id="due_date"
                                    name="due_date"
                                    value="{{ old('due_date') }}"
                                >
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="notes" class="form-label fw-semibold small">Keterangan / Catatan</label>
                                <textarea
                                    class="form-control @error('notes') is-invalid @enderror"
                                    id="notes"
                                    name="notes"
                                    rows="3"
                                    maxlength="500"
                                    placeholder="Contoh: Pindahan buku kasbon bulan lalu"
                                >{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('debts.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-primary fw-semibold">
                                <i class="bi bi-save me-1"></i> Simpan Catatan Utang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection