<div x-data="kulakan" class="paper p-5 sm:p-7">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="font-display text-xl font-semibold">Daftar kulakan</p>
            <p class="mt-1 text-xs text-tinta/65">Contoh perhitungan untuk satu rak warung.</p>
        </div>

        <div class="grid grid-cols-3 gap-1 rounded-[3px] border border-tinta/15 p-1" role="group" aria-label="Lama data penjualan">
            <template x-for="period in [7, 14, 30]" :key="period">
                <button
                    type="button"
                    class="rounded-[2px] px-2.5 py-1.5 text-xs font-bold transition-colors"
                    :class="days === period ? 'bg-pandan text-kertas' : 'text-tinta/65 hover:text-tinta'"
                    :aria-pressed="days === period"
                    @click="choose(period)"
                    x-text="period + ' hari'"
                ></button>
            </template>
        </div>
    </div>

    <div class="mt-5 flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 border-y border-tinta/10 py-3">
        <p class="text-sm text-tinta/70">
            <span class="tnum font-bold text-tinta" x-text="rows.length"></span> barang perlu dibeli
        </p>
        <p class="text-sm text-tinta/70">
            Perkiraan modal
            <span class="tnum ml-1 font-display text-lg font-semibold text-cap" x-text="fmt(budget)">Rp1.025.000</span>
        </p>
    </div>

    <div class="hidden grid-cols-[1fr_5.5rem_6.5rem_7.5rem] gap-3 border-b border-tinta/10 py-2 text-[11px] font-bold uppercase tracking-[0.1em] text-tinta/65 sm:grid">
        <span>Barang</span>
        <span class="text-right">Sisa stok</span>
        <span class="text-right">Saran</span>
        <span class="text-right">Perkiraan modal</span>
    </div>

    <template x-for="row in rows" :key="row.name">
        <div class="grid grid-cols-2 gap-x-3 gap-y-2 border-b border-tinta/10 py-3 sm:grid-cols-[1fr_5.5rem_6.5rem_7.5rem] sm:items-center">
            <div class="col-span-2 sm:col-span-1">
                <div class="flex flex-wrap items-center gap-2">
                    <p class="font-bold" x-text="row.name"></p>
                    <span
                        class="rounded-[2px] border px-1.5 py-0.5 text-[10px] font-bold leading-none"
                        :class="{
                            'border-cap/30 bg-cap/10 text-cap': row.priority === 'Segera Kulakan',
                            'border-tinta/25 bg-tinta/[0.06] text-tinta': row.priority === 'Prioritas Tinggi',
                            'border-pandan/25 bg-pandan/10 text-pandan': row.priority === 'Perlu Dijadwalkan',
                        }"
                        x-text="row.priority"
                    ></span>
                </div>
                <p class="mt-1 text-xs text-tinta/65">
                    Terjual <span class="tnum" x-text="row.sold"></span>
                    <span x-text="row.unit"></span> dalam <span x-text="days"></span> hari
                </p>
            </div>

            <div class="text-sm sm:text-right">
                <span class="text-xs text-tinta/65 sm:hidden">Sisa stok </span>
                <span class="tnum font-bold" x-text="row.stock"></span>
                <span class="text-tinta/65" x-text="row.unit"></span>
                <span class="block text-[10px] text-tinta/65">min. <span x-text="row.minStock"></span></span>
            </div>

            <div class="text-sm sm:text-right">
                <span class="text-xs text-tinta/65 sm:hidden">Saran </span>
                <span class="tnum font-bold" x-text="row.quantity"></span>
                <span class="text-tinta/65" x-text="row.unit"></span>
            </div>

            <div class="text-sm sm:text-right">
                <span class="text-xs text-tinta/65 sm:hidden">Modal </span>
                <span class="tnum font-bold" x-text="fmt(row.estimatedCost)"></span>
            </div>
        </div>
    </template>

    <div class="mt-4 flex flex-wrap items-baseline justify-between gap-2">
        <p class="max-w-md text-[11px] leading-relaxed text-tinta/65">
            Contoh ilustrasi. Angka dihitung dari data contoh, bukan dari toko Anda.
            Saran mengikuti laju jual, lama tunggu kulakan, dan stok di rak.
        </p>
        <p class="text-[11px] text-tinta/65">Jumlah saran dibulatkan ke atas.</p>
    </div>
</div>
