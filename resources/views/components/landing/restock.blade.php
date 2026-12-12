<div x-data="restock" class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom py-3 px-3 px-sm-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="fw-bold text-dark">
                    <i class="bi bi-arrow-repeat text-primary me-1" aria-hidden="true"></i> Rekomendasi Restock
                </div>
                <small class="text-muted">Dihitung dari penjualan, sisa stok, dan lama tunggu supplier.</small>
            </div>

            <div class="btn-group btn-group-sm" role="group" aria-label="Periode penjualan">
                <template x-for="period in [7, 14, 30]" :key="period">
                    <button
                        type="button"
                        class="btn"
                        :class="days === period ? 'btn-primary' : 'btn-outline-secondary'"
                        :aria-pressed="days === period"
                        @click="choose(period)"
                        x-text="period + ' hari'"
                    ></button>
                </template>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 px-sm-4 py-3 border-bottom">
            <span class="small text-muted">
                <strong class="text-dark tnum" x-text="rows.length"></strong> barang perlu dibeli
            </span>
            <span class="small text-muted">
                Perkiraan modal
                <strong class="text-primary tnum ms-1" x-text="fmt(budget)">Rp 1.067.000</strong>
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-preview">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3 ps-sm-4">Produk</th>
                        <th class="text-center d-none d-sm-table-cell">Stok / Min</th>
                        <th class="text-center">Saran</th>
                        <th class="text-end d-none d-md-table-cell">Est. Modal</th>
                        <th class="text-end pe-3 pe-sm-4">Prioritas</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="row in rows" :key="row.name">
                        <tr>
                            <td class="ps-3 ps-sm-4">
                                <div class="fw-semibold text-dark" x-text="row.name"></div>
                                <small class="text-muted">
                                    Terjual <span class="tnum" x-text="row.sold"></span>
                                    <span x-text="row.unit"></span> dalam <span x-text="days"></span> hari
                                </small>
                            </td>
                            <td class="text-center text-nowrap d-none d-sm-table-cell">
                                <span class="fw-bold" :class="row.stock <= 0 ? 'text-danger' : 'text-dark'" x-text="row.stock"></span>
                                <span class="text-muted small">/ <span x-text="row.minStock"></span> <span x-text="row.unit"></span></span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                    +<span x-text="row.quantity"></span> <span x-text="row.unit"></span>
                                </span>
                            </td>
                            <td class="text-end fw-semibold text-dark tnum text-nowrap d-none d-md-table-cell" x-text="fmt(row.estimatedCost)"></td>
                            <td class="text-end pe-3 pe-sm-4 text-nowrap">
                                <span class="badge" :class="badgeClass(row.priority)" x-text="row.priority"></span>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <div class="px-3 px-sm-4 py-3 border-top">
            <p class="text-muted mb-0" style="font-size: 0.75rem;">
                Contoh hitungan dari data ilustrasi. Jumlah saran dibulatkan ke atas dan ikut berubah saat periode penjualan diganti.
            </p>
        </div>
    </div>
</div>
