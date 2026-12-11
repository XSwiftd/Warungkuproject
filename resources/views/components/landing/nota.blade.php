<div x-data="nota" class="relative">
    <div class="paper-stack mx-auto w-full max-w-[370px]">
        <div class="paper px-5 pb-6 pt-6 sm:px-6">
            <div class="text-center">
                <p class="font-display text-xl font-semibold leading-tight">Warung Sumber Rejeki</p>
                <p class="mt-1 text-[11px] text-tinta/65">Contoh nota, bukan data toko sungguhan.</p>
            </div>

            <div class="mt-5 flex items-baseline justify-between gap-3 text-[11px] text-tinta/65">
                <span class="tnum">TRX-20261211-0007</span>
                <span class="tnum">11 Des 2026 &middot; 07.12</span>
            </div>

            <div class="dashed-rule mt-3 pt-2">
                <template x-for="item in items" :key="item.name">
                    <div class="flex items-start justify-between gap-3 py-1.5 text-sm">
                        <div>
                            <p class="font-bold leading-snug" x-text="item.name"></p>
                            <p class="text-xs text-tinta/65">
                                <span x-text="item.qty"></span>
                                <span x-text="item.unit"></span>
                                &times;
                                <span class="tnum" x-text="fmt(item.price)"></span>
                            </p>
                        </div>
                        <p class="tnum whitespace-nowrap pt-0.5" x-text="fmt(item.qty * item.price)">Rp195.000</p>
                    </div>
                </template>
                <template x-if="nextItems.length > 0">
                    <button
                        type="button"
                        class="mt-1 inline-flex items-center gap-1 text-xs font-bold text-pandan underline decoration-1 underline-offset-4 transition-colors hover:text-tinta"
                        @click="addItem()"
                    >
                        <span aria-hidden="true">+</span> Tambah barang
                    </button>
                </template>
            </div>

            <div class="dashed-rule mt-3 pt-3">
                <div class="flex items-baseline justify-between gap-3">
                    <span class="text-sm font-bold">Total</span>
                    <span class="tnum bg-kunyit/30 px-1.5 font-display text-2xl font-semibold" x-text="fmt(total)">Rp253.500</span>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-1 rounded-[3px] border border-tinta/15 p-1" role="group" aria-label="Cara bayar contoh">
                <button
                    type="button"
                    class="rounded-[2px] px-3 py-2 text-sm font-bold transition-colors"
                    :class="method === 'cash' ? 'bg-pandan text-kertas' : 'text-tinta/70 hover:text-tinta'"
                    :aria-pressed="method === 'cash'"
                    @click="choose('cash')"
                >
                    Tunai
                </button>
                <button
                    type="button"
                    class="rounded-[2px] px-3 py-2 text-sm font-bold transition-colors"
                    :class="method === 'debt' ? 'bg-cap text-kertas' : 'text-tinta/70 hover:text-tinta'"
                    :aria-pressed="method === 'debt'"
                    @click="choose('debt')"
                >
                    Kasbon
                </button>
            </div>

            <div class="mt-3 min-h-[74px] text-sm">
                <div x-show="method === 'cash'" class="space-y-1">
                    <div class="flex justify-between gap-3 text-tinta/70">
                        <span>Uang diterima</span>
                        <span class="tnum" x-text="fmt(paid)">Rp300.000</span>
                    </div>
                    <div class="flex justify-between gap-3 font-bold">
                        <span>Kembalian</span>
                        <span class="tnum" x-text="fmt(change)">Rp46.500</span>
                    </div>
                </div>

                <div x-show="method === 'debt'" x-cloak class="space-y-1">
                    <div class="flex justify-between gap-3 text-tinta/70">
                        <span>Pelanggan</span>
                        <span class="font-bold text-tinta">Bu Siti</span>
                    </div>
                    <div class="flex justify-between gap-3 text-tinta/70">
                        <span>Dibayar sekarang</span>
                        <span class="tnum" x-text="fmt(paid)">Rp100.000</span>
                    </div>
                    <div class="flex justify-between gap-3 font-bold text-cap">
                        <span>Sisa bon</span>
                        <span class="tnum" x-text="fmt(remaining)">Rp153.500</span>
                    </div>
                    <p class="text-xs text-tinta/65">Jatuh tempo 18 Des 2026</p>
                </div>
            </div>

            <div class="mt-1 flex items-center justify-between gap-3">
                <span
                    class="stamp"
                    :class="method === 'cash' ? 'text-pandan' : 'text-cap'"
                    x-text="method === 'cash' ? 'Lunas' : 'Kasbon'"
                >Lunas</span>

                <button
                    type="button"
                    class="btn-primary flex-1 py-2.5 text-sm"
                    :class="saved ? '!bg-tinta !border-tinta' : ''"
                    @click="save()"
                    x-text="saved ? 'Nota tersimpan' : 'Simpan nota'"
                >
                    Simpan nota
                </button>
            </div>

            <p class="mt-3 text-center text-[10px] leading-relaxed text-tinta/65">
                Tekan Tunai atau Kasbon untuk melihat yang ikut tercatat.
            </p>
        </div>
    </div>

    <div class="mx-auto mt-5 w-full max-w-[370px]">
        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-tinta/65">Di belakang nota</p>
        <dl class="mt-2 grid grid-cols-3 gap-3 border-y border-tinta/10 py-3">
            <div>
                <dt class="text-[10px] font-bold uppercase tracking-[0.08em] text-tinta/65">Stok</dt>
                <dd class="tnum mt-1 whitespace-pre-line text-[11px] font-bold leading-snug" x-text="stockNote">Beras 10 &rarr; 8<br>Telur 8 &rarr; 6<br>Indomie 40 &rarr; 35<br>Minyak 6 &rarr; 4</dd>
            </div>
            <div>
                <dt class="text-[10px] font-bold uppercase tracking-[0.08em] text-tinta/65">Bon baru</dt>
                <dd class="mt-1 text-[11px] font-bold leading-snug" x-text="method === 'debt' ? fmt(remaining) + ' · 18 Des' : 'Tidak ada'">Tidak ada</dd>
            </div>
            <div>
                <dt class="text-[10px] font-bold uppercase tracking-[0.08em] text-tinta/65">Laba kotor</dt>
                <dd class="tnum mt-1 text-[11px] font-bold leading-snug text-pandan" x-text="fmt(profit)">Rp23.000</dd>
            </div>
        </dl>
    </div>
</div>
