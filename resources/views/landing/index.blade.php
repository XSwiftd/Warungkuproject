@extends('layouts.landing')

@section('title', 'WarungKu — Kasir, kasbon, dan stok untuk warung kelontong')

@section('content')
    {{-- Kepala halaman --}}
    <header class="sticky top-0 z-40 border-b border-tinta/10 bg-daun/95">
        <div class="wrap flex h-16 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 no-underline" aria-label="WarungKu, kembali ke atas">
                <span class="flex h-8 w-8 items-center justify-center rounded-[3px] bg-pandan text-kertas">
                    <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z" />
                        <path d="M9 8h6M9 12h4" />
                    </svg>
                </span>
                <span class="font-display text-lg font-semibold tracking-[-0.01em]">WarungKu</span>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-bold text-tinta/70 md:flex" aria-label="Bagian halaman">
                <a href="#produk" class="no-underline transition-colors hover:text-pandan">Produk</a>
                <a href="#cara-kerja" class="no-underline transition-colors hover:text-pandan">Cara kerja</a>
                <a href="#perbandingan" class="no-underline transition-colors hover:text-pandan">Sebelum &amp; sesudah</a>
                <a href="#tanya" class="no-underline transition-colors hover:text-pandan">Tanya</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="hidden text-sm font-bold text-tinta/70 no-underline transition-colors hover:text-pandan sm:inline">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="btn-primary px-4 py-2.5 text-sm">
                    Daftar
                </a>
            </div>
        </div>
    </header>

    <main id="isi">
        {{-- Pembuka --}}
        <section>
            <div class="wrap grid gap-14 pb-16 pt-10 sm:pt-14 lg:grid-cols-[1.16fr_0.84fr] lg:items-start lg:gap-14 lg:pb-24 lg:pt-20">
                <div class="max-w-[640px]">
                    <p class="text-sm font-bold text-pandan">Kasir untuk warung kelontong dan toko sembako</p>

                    <h1 class="mt-4 text-balance font-display text-[2.5rem] font-semibold leading-[1.04] tracking-[-0.025em] sm:text-[3.3rem] lg:text-[4rem]">
                        Bon, stok, dan laba harian ada di satu meja kasir.
                    </h1>

                    <p class="mt-6 max-w-xl text-[1.06rem] leading-relaxed text-tinta/70 sm:text-lg">
                        Setiap penjualan tunai mengurangi stok. Kalau pelanggannya bon,
                        nama dan sisa tagihannya ikut tersimpan, termasuk cicilan.
                    </p>
                    <p class="mt-3 max-w-xl text-[1.06rem] leading-relaxed text-tinta/70 sm:text-lg">
                        Laba di laporan memakai harga beli pada saat barang itu laku.
                    </p>

                    <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:gap-6">
                        <a href="{{ route('register') }}" class="btn-primary">
                            Daftarkan toko saya
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('login') }}" class="text-link text-sm">
                            Saya sudah punya akun
                        </a>
                    </div>

                    <p class="mt-6 max-w-md text-xs leading-relaxed text-tinta/65">
                        Form daftar meminta nama pemilik, nama toko, username, password,
                        dan satu pertanyaan keamanan.
                    </p>
                </div>

                <div id="nota" class="scroll-mt-24">
                    <x-landing.nota />
                </div>
            </div>
        </section>

        {{-- Masalah --}}
        <section class="border-t border-tinta/10">
            <div class="wrap py-16 lg:py-24">
                <div class="grid gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:gap-16">
                    <div class="lg:order-2">
                        <h2 class="text-balance font-display text-3xl font-semibold leading-tight tracking-[-0.015em] sm:text-4xl">
                            Yang biasanya tercecer di buku dan ingatan
                        </h2>
                        <p class="mt-4 max-w-md text-lg leading-relaxed text-tinta/70">
                            WarungKu dibuat untuk empat lubang yang paling sering bikin
                            hitungan toko meleset di penghujung hari.
                        </p>
                    </div>

                    <div class="paper relative overflow-hidden px-6 py-7 pl-10 lg:order-1 sm:px-8 sm:pl-12">
                        <span class="absolute inset-y-0 left-0 w-3 border-r border-cap/20 bg-cap/[0.06]" aria-hidden="true"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-tinta/65">Catatan pemilik</p>

                        <ol class="mt-5">
                            <li class="border-b border-dashed border-tinta/20 pb-4 font-display text-lg leading-snug sm:text-xl">
                                Bu Rini bon minyak 2 liter. Cicilan kemarin ada, sisanya tidak ketemu.
                            </li>
                            <li class="border-b border-dashed border-tinta/20 py-4 font-display text-lg leading-snug sm:text-xl">
                                Telur di etalase tinggal sedikit. Catatan stok masih bilang aman.
                            </li>
                            <li class="border-b border-dashed border-tinta/20 py-4 font-display text-lg leading-snug sm:text-xl">
                                Harga beli beras naik minggu lalu. Laba hari ini masih dihitung pakai harga lama.
                            </li>
                            <li class="pt-4 font-display text-lg leading-snug sm:text-xl">
                                Besok kulakan. Daftar belanja disusun dari ingatan, bukan dari barang yang laku dua minggu ini.
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        {{-- Produk --}}
        <section id="produk" class="scroll-mt-20 border-y border-tinta/10 bg-kertas/55">
            <div class="wrap py-16 lg:py-24">
                <div class="max-w-2xl">
                    <h2 class="text-balance font-display text-3xl font-semibold leading-tight tracking-[-0.015em] sm:text-4xl">
                        Satu catatan yang ikut bergerak saat ada yang beli
                    </h2>
                </div>

                <div x-data="produk" class="mt-9 grid gap-8 lg:grid-cols-[210px_1fr] lg:gap-12">
                    <div class="grid grid-cols-3 gap-1.5 rounded-[3px] border border-tinta/15 p-1.5 lg:flex lg:flex-col lg:self-start lg:border-0 lg:p-0" role="tablist" aria-label="Bagian produk">
                        <button
                            type="button"
                            id="tab-kasir"
                            role="tab"
                            aria-controls="panel-kasir"
                            :aria-selected="tab === 'kasir'"
                            class="rounded-[2px] px-3 py-2.5 text-sm font-bold transition-colors lg:border-l-2 lg:px-4 lg:py-3 lg:text-left"
                            :class="tab === 'kasir' ? 'bg-pandan text-kertas lg:border-pandan' : 'text-tinta/65 hover:text-tinta lg:border-tinta/15'"
                            @click="choose('kasir')"
                        >
                            Kasir
                        </button>
                        <button
                            type="button"
                            id="tab-bon"
                            role="tab"
                            aria-controls="panel-bon"
                            :aria-selected="tab === 'bon'"
                            class="rounded-[2px] px-3 py-2.5 text-sm font-bold transition-colors lg:border-l-2 lg:px-4 lg:py-3 lg:text-left"
                            :class="tab === 'bon' ? 'bg-pandan text-kertas lg:border-pandan' : 'text-tinta/65 hover:text-tinta lg:border-tinta/15'"
                            @click="choose('bon')"
                        >
                            Buku bon
                        </button>
                        <button
                            type="button"
                            id="tab-kulakan"
                            role="tab"
                            aria-controls="panel-kulakan"
                            :aria-selected="tab === 'kulakan'"
                            class="rounded-[2px] px-3 py-2.5 text-sm font-bold transition-colors lg:border-l-2 lg:px-4 lg:py-3 lg:text-left"
                            :class="tab === 'kulakan' ? 'bg-pandan text-kertas lg:border-pandan' : 'text-tinta/65 hover:text-tinta lg:border-tinta/15'"
                            @click="choose('kulakan')"
                        >
                            Kulakan
                        </button>
                    </div>

                    <div>
                        {{-- Panel kasir --}}
                        <div id="panel-kasir" role="tabpanel" aria-labelledby="tab-kasir" x-show="tab === 'kasir'">
                            <div class="grid gap-8 lg:grid-cols-[1fr_0.9fr] lg:items-start lg:gap-12">
                                <div>
                                    <h3 class="text-balance font-display text-2xl font-semibold leading-snug sm:text-[1.7rem]">
                                        Nota tunai atau kasbon, stok tidak boleh minus
                                    </h3>
                                    <p class="mt-3 leading-relaxed text-tinta/70">
                                        Pilih barang, isi jumlah, lalu pilih tunai atau kasbon.
                                        Tunai menghitung kembalian. Kasbon wajib punya nama pelanggan.
                                        Jumlah di atas stok ditolak, dan stok baru berkurang setelah nota tersimpan.
                                    </p>
                                    <a href="{{ route('register') }}" class="btn-primary mt-6">
                                        Daftarkan toko saya
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>

                                <div class="paper mx-auto w-full max-w-[360px] p-5 sm:p-6">
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="tnum text-[11px] text-tinta/65">TRX-20261211-0011</span>
                                        <span class="rounded-[2px] border border-pandan/25 bg-pandan/10 px-2 py-1 text-[10px] font-bold leading-none text-pandan">
                                            Tersimpan
                                        </span>
                                    </div>

                                    <div class="mt-4 space-y-2 text-sm">
                                        <div class="flex justify-between gap-3">
                                            <span>Beras 5 kg &times; 2</span>
                                            <span class="tnum">Rp144.000</span>
                                        </div>
                                        <div class="flex justify-between gap-3">
                                            <span>Telur 1 kg &times; 1</span>
                                            <span class="tnum">Rp28.000</span>
                                        </div>
                                        <div class="flex justify-between gap-3">
                                            <span>Indomie goreng &times; 5</span>
                                            <span class="tnum">Rp17.500</span>
                                        </div>
                                    </div>

                                    <div class="dashed-rule mt-3 flex justify-between gap-3 pt-3 font-bold">
                                        <span>Total tunai</span>
                                        <span class="tnum">Rp189.500</span>
                                    </div>

                                    <div class="mt-4 border-t border-tinta/10 pt-3">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-tinta/65">Stok setelah nota</p>
                                        <ul class="mt-2 space-y-1.5 text-xs">
                                            <li class="flex justify-between gap-3"><span class="text-tinta/65">Beras</span><span class="tnum font-bold">10 &rarr; 8</span></li>
                                            <li class="flex justify-between gap-3"><span class="text-tinta/65">Telur</span><span class="tnum font-bold">8 &rarr; 7</span></li>
                                            <li class="flex justify-between gap-3"><span class="text-tinta/65">Indomie</span><span class="tnum font-bold">40 &rarr; 35</span></li>
                                        </ul>
                                        <p class="mt-3 text-[11px] leading-relaxed text-tinta/65">
                                            Mutasi stok tercatat dengan stok sebelum, sesudah, dan penyebabnya.
                                        </p>
                                    </div>

                                    <p class="mt-4 text-[10px] text-tinta/65">Contoh. Bukan data toko sungguhan.</p>
                                </div>
                            </div>
                        </div>

                        {{-- Panel bon --}}
                        <div id="panel-bon" role="tabpanel" aria-labelledby="tab-bon" x-show="tab === 'bon'" x-cloak>
                            <div class="grid gap-8 lg:grid-cols-[1fr_0.9fr] lg:items-start lg:gap-12">
                                <div>
                                    <h3 class="text-balance font-display text-2xl font-semibold leading-snug sm:text-[1.7rem]">
                                        Sisa tagihan, cicilan, dan tanggal janji bayar
                                    </h3>
                                    <p class="mt-3 leading-relaxed text-tinta/70">
                                        Setiap kasbon dari kasir langsung masuk daftar bon.
                                        Statusnya belum bayar, dicicil, atau lunas. Cicilan menambah
                                        yang sudah dibayar dan mengurangi sisa.
                                    </p>
                                    <a href="{{ route('register') }}" class="btn-primary mt-6">
                                        Daftarkan toko saya
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>

                                <div class="mx-auto w-full max-w-[380px]">
                                    <div class="paper-stack">
                                        <div class="paper px-6 py-6">
                                            <div class="flex items-start justify-between gap-4">
                                                <div>
                                                    <p class="font-display text-2xl font-semibold leading-tight">Bu Siti</p>
                                                    <p class="mt-0.5 text-xs text-tinta/65">0812 &bull;&bull;&bull;&bull; 4417</p>
                                                </div>
                                                <span class="rounded-[2px] border border-pandan/25 bg-pandan/10 px-2 py-1 text-[10px] font-bold leading-none text-pandan">
                                                    Dicicil
                                                </span>
                                            </div>

                                            <div class="mt-5 space-y-1.5 border-t border-tinta/10 pt-4 text-sm">
                                                <div class="flex justify-between gap-3 text-tinta/65">
                                                    <span>Total bon</span>
                                                    <span class="tnum">Rp240.000</span>
                                                </div>
                                                <div class="flex justify-between gap-3 text-tinta/65">
                                                    <span>Sudah dibayar</span>
                                                    <span class="tnum">Rp100.000</span>
                                                </div>
                                                <div class="flex items-baseline justify-between gap-3 pt-1 font-bold text-cap">
                                                    <span>Sisa</span>
                                                    <span class="tnum font-display text-2xl font-semibold">Rp140.000</span>
                                                </div>
                                            </div>

                                            <div class="dashed-rule mt-4 pt-4">
                                                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-tinta/65">Cicilan masuk</p>
                                                <div class="mt-2 space-y-2 text-sm">
                                                    <div class="flex items-baseline justify-between gap-3">
                                                        <span class="text-tinta/65">11 Des &middot; tunai</span>
                                                        <span class="tnum font-bold">Rp50.000</span>
                                                    </div>
                                                    <div class="flex items-baseline justify-between gap-3">
                                                        <span class="text-tinta/65">14 Des &middot; tunai</span>
                                                        <span class="tnum font-bold">Rp50.000</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="dashed-rule mt-4 flex items-baseline justify-between gap-3 pt-3 text-xs">
                                                <span class="text-tinta/65">Jatuh tempo</span>
                                                <span class="tnum font-bold">18 Des 2026</span>
                                            </div>

                                            <p class="mt-5 text-[10px] leading-relaxed text-tinta/65">
                                                Contoh bon. Nama dan angka bukan data pelanggan sungguhan.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Panel kulakan --}}
                        <div id="panel-kulakan" role="tabpanel" aria-labelledby="tab-kulakan" x-show="tab === 'kulakan'" x-cloak>
                            <div class="max-w-2xl">
                                <h3 class="text-balance font-display text-2xl font-semibold leading-snug sm:text-[1.7rem]">
                                    Daftar belanja dari barang yang habis duluan
                                </h3>
                                <p class="mt-3 leading-relaxed text-tinta/70">
                                    WarungKu melihat penjualan 7, 14, atau 30 hari, stok sekarang,
                                    stok minimum, dan lama tunggu kulakan. Barang yang mendesak dapat
                                    label Segera Kulakan, Prioritas Tinggi, atau Perlu Dijadwalkan,
                                    plus jumlah saran dan perkiraan modal.
                                </p>
                            </div>

                            <div class="mt-6">
                                <x-landing.kulakan />
                            </div>

                            <a href="{{ route('register') }}" class="btn-primary mt-6">
                                Daftarkan toko saya
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Tiga langkah --}}
        <section id="cara-kerja" class="scroll-mt-20">
            <div class="wrap py-16 lg:py-24">
                <div class="max-w-xl">
                    <h2 class="text-balance font-display text-3xl font-semibold leading-tight tracking-[-0.015em] sm:text-4xl">
                        Tiga langkah sampai catatan itu jalan
                    </h2>
                </div>

                <ol class="mt-10 grid gap-9 sm:grid-cols-3 sm:gap-8">
                    <li class="border-t border-tinta/20 pt-5">
                        <span class="font-display text-4xl font-medium text-pandan/60">01</span>
                        <h3 class="mt-3 font-display text-xl font-semibold">Daftarkan toko</h3>
                        <p class="mt-2 text-sm leading-relaxed text-tinta/65">
                            Isi nama pemilik, nama warung, username, password, dan pertanyaan keamanan.
                        </p>
                    </li>
                    <li class="border-t border-tinta/20 pt-5 sm:mt-12">
                        <span class="font-display text-4xl font-medium text-pandan/60">02</span>
                        <h3 class="mt-3 font-display text-xl font-semibold">Masukkan barang</h3>
                        <p class="mt-2 text-sm leading-relaxed text-tinta/65">
                            Kategori, satuan, harga beli, harga jual, stok, stok minimum, dan lama tunggu kulakan.
                        </p>
                    </li>
                    <li class="border-t border-tinta/20 pt-5">
                        <span class="font-display text-4xl font-medium text-pandan/60">03</span>
                        <h3 class="mt-3 font-display text-xl font-semibold">Layani pembeli</h3>
                        <p class="mt-2 text-sm leading-relaxed text-tinta/65">
                            Simpan nota. Stok berkurang, mutasi tercatat, dan kasbon langsung punya sisa tagihan.
                        </p>
                    </li>
                </ol>
            </div>
        </section>

        {{-- Sebelum / sesudah --}}
        <section id="perbandingan" class="scroll-mt-20 border-y border-tinta/10 bg-kertas/55">
            <div class="wrap py-16 lg:py-24">
                <div class="max-w-2xl">
                    <h2 class="text-balance font-display text-3xl font-semibold leading-tight tracking-[-0.015em] sm:text-4xl">
                        Meja yang sama, catatan yang beda
                    </h2>
                    <p class="mt-4 max-w-xl leading-relaxed text-tinta/70">
                        Perbandingan ini menggambarkan cara catatannya bekerja,
                        bukan hasil dari toko tertentu.
                    </p>
                </div>

                <div class="mt-9 grid gap-6 lg:grid-cols-2 lg:gap-8">
                    <div class="paper relative overflow-hidden px-6 py-7 pl-10 sm:px-8 sm:pl-12">
                        <span class="absolute inset-y-0 left-0 w-3 border-r border-cap/20 bg-cap/[0.06]" aria-hidden="true"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-tinta/65">Buku di laci</p>

                        <div class="mt-4">
                            <div class="border-b border-dashed border-tinta/20 py-4 first:pt-0">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-tinta/65">Bon pelanggan</p>
                                <p class="mt-1 font-display text-lg leading-snug">Nama di halaman yang sudah penuh</p>
                            </div>
                            <div class="border-b border-dashed border-tinta/20 py-4">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-tinta/65">Stok minyak</p>
                                <p class="mt-1 font-display text-lg leading-snug">Dihitung ulang saat mau tutup</p>
                            </div>
                            <div class="border-b border-dashed border-tinta/20 py-4">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-tinta/65">Laba hari ini</p>
                                <p class="mt-1 font-display text-lg leading-snug">Omzet dikurangi perkiraan modal</p>
                            </div>
                            <div class="py-4 pb-0">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-tinta/65">Daftar kulakan</p>
                                <p class="mt-1 font-display text-lg leading-snug">Daftar dari ingatan</p>
                            </div>
                        </div>
                    </div>

                    <div class="paper relative overflow-hidden px-6 py-7 sm:px-8">
                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-pandan">Di WarungKu</p>

                        <div class="mt-4">
                            <div class="border-b border-dashed border-tinta/20 py-4 first:pt-0">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-tinta/65">Bon pelanggan</p>
                                <p class="mt-1 font-display text-lg font-semibold leading-snug">Sisa tagihan, status dicicil, tanggal jatuh tempo</p>
                            </div>
                            <div class="border-b border-dashed border-tinta/20 py-4">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-tinta/65">Stok minyak</p>
                                <p class="mt-1 font-display text-lg font-semibold leading-snug">Berkurang saat nota disimpan</p>
                            </div>
                            <div class="border-b border-dashed border-tinta/20 py-4">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-tinta/65">Laba hari ini</p>
                                <p class="mt-1 font-display text-lg font-semibold leading-snug">Omzet dikurangi harga beli yang tersimpan di tiap barang pada nota</p>
                            </div>
                            <div class="py-4 pb-0">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-tinta/65">Daftar kulakan</p>
                                <p class="mt-1 font-display text-lg font-semibold leading-snug">Jumlah saran dari penjualan 7, 14, atau 30 hari, plus perkiraan modal</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Pertanyaan --}}
        <section id="tanya" class="scroll-mt-20">
            <div class="wrap grid gap-10 py-16 lg:grid-cols-[0.7fr_1.3fr] lg:gap-16 lg:py-24">
                <div class="self-start lg:sticky lg:top-24">
                    <h2 class="text-balance font-display text-3xl font-semibold leading-tight tracking-[-0.015em] sm:text-4xl">
                        Yang biasanya ditanyakan sebelum pindah dari buku
                    </h2>
                    <p class="mt-4 max-w-xs leading-relaxed text-tinta/65">
                        Kalau pertanyaan Anda belum ada di sini, coba dulu halaman contoh nota di atas.
                    </p>
                </div>

                <div class="faq border-t border-tinta/15">
                    <details class="border-b border-tinta/10 py-4">
                        <summary class="flex items-start justify-between gap-5">
                            <span class="faq-question font-display text-lg font-semibold leading-snug">Apakah harus pasang aplikasi?</span>
                            <span class="faq-plus mt-0.5 shrink-0 text-2xl font-light leading-none text-tinta/65" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 max-w-xl pr-8 leading-relaxed text-tinta/70">
                            Tidak perlu. Buka lewat browser di HP atau komputer, lalu masuk dengan username.
                        </p>
                    </details>

                    <details class="border-b border-tinta/10 py-4">
                        <summary class="flex items-start justify-between gap-5">
                            <span class="faq-question font-display text-lg font-semibold leading-snug">Bon bisa dicicil?</span>
                            <span class="faq-plus mt-0.5 shrink-0 text-2xl font-light leading-none text-tinta/65" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 max-w-xl pr-8 leading-relaxed text-tinta/70">
                            Bisa. Kasir membuat bon, lalu pembayaran berikutnya mengurangi sisa sampai lunas.
                        </p>
                    </details>

                    <details class="border-b border-tinta/10 py-4">
                        <summary class="flex items-start justify-between gap-5">
                            <span class="faq-question font-display text-lg font-semibold leading-snug">Kenapa laba tidak sama dengan omzet?</span>
                            <span class="faq-plus mt-0.5 shrink-0 text-2xl font-light leading-none text-tinta/65" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 max-w-xl pr-8 leading-relaxed text-tinta/70">
                            Omzet adalah harga jual. Laba kotor mengurangi harga beli yang tersimpan saat barang itu terjual,
                            jadi kenaikan harga kulakan tidak menimpa nota lama.
                        </p>
                    </details>

                    <details class="border-b border-tinta/10 py-4">
                        <summary class="flex items-start justify-between gap-5">
                            <span class="faq-question font-display text-lg font-semibold leading-snug">Apakah stok bisa minus?</span>
                            <span class="faq-plus mt-0.5 shrink-0 text-2xl font-light leading-none text-tinta/65" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 max-w-xl pr-8 leading-relaxed text-tinta/70">
                            Tidak. Kasir menolak jumlah yang melebihi stok.
                        </p>
                    </details>

                    <details class="border-b border-tinta/10 py-4">
                        <summary class="flex items-start justify-between gap-5">
                            <span class="faq-question font-display text-lg font-semibold leading-snug">Toko sebelah bisa melihat data saya?</span>
                            <span class="faq-plus mt-0.5 shrink-0 text-2xl font-light leading-none text-tinta/65" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 max-w-xl pr-8 leading-relaxed text-tinta/70">
                            Tidak. Barang, nota, bon, dan laporan terikat ke toko Anda.
                        </p>
                    </details>

                    <details class="border-b border-tinta/10 py-4">
                        <summary class="flex items-start justify-between gap-5">
                            <span class="faq-question font-display text-lg font-semibold leading-snug">Lupa password, bagaimana?</span>
                            <span class="faq-plus mt-0.5 shrink-0 text-2xl font-light leading-none text-tinta/65" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 max-w-xl pr-8 leading-relaxed text-tinta/70">
                            Pakai pertanyaan keamanan yang Anda isi saat daftar.
                        </p>
                    </details>

                    <details class="border-b border-tinta/10 py-4">
                        <summary class="flex items-start justify-between gap-5">
                            <span class="faq-question font-display text-lg font-semibold leading-snug">Ada QRIS atau cetak struk?</span>
                            <span class="faq-plus mt-0.5 shrink-0 text-2xl font-light leading-none text-tinta/65" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 max-w-xl pr-8 leading-relaxed text-tinta/70">
                            Pembayaran di kasir saat ini tunai dan kasbon. QRIS, cetak struk, dan barcode belum ada.
                        </p>
                    </details>

                    <details class="border-b border-tinta/10 py-4">
                        <summary class="flex items-start justify-between gap-5">
                            <span class="faq-question font-display text-lg font-semibold leading-snug">Cocok untuk warung seperti apa?</span>
                            <span class="faq-plus mt-0.5 shrink-0 text-2xl font-light leading-none text-tinta/65" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 max-w-xl pr-8 leading-relaxed text-tinta/70">
                            Satu warung kelontong atau toko sembako dengan satu pemilik.
                            Akun kasir terpisah dan banyak cabang belum tersedia.
                        </p>
                    </details>
                </div>
            </div>
        </section>

        {{-- Penutup --}}
        <section class="bg-pandan text-kertas">
            <div class="wrap py-16 lg:py-24">
                <div class="max-w-3xl">
                    <h2 class="text-balance font-display text-3xl font-semibold leading-[1.1] tracking-[-0.02em] sm:text-4xl lg:text-[2.75rem]">
                        Siapkan nama toko dan satu pertanyaan yang hanya Anda yang tahu jawabannya.
                    </h2>
                    <p class="mt-5 max-w-xl text-lg leading-relaxed text-kertas/70">
                        Setelah daftar, langkah berikutnya adalah mengisi barang pertama:
                        harga beli, harga jual, dan stok yang ada di rak.
                    </p>

                    <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:gap-6">
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-[3px] bg-kertas px-6 py-3.5 text-[0.95rem] font-bold text-tinta no-underline transition-colors hover:bg-white">
                            Daftarkan toko saya
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('login') }}" class="text-sm font-bold text-kertas/80 underline decoration-1 underline-offset-4 transition-colors hover:text-kertas">
                            Saya sudah punya akun
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-tinta/10">
        <div class="wrap flex flex-col gap-4 py-8 text-sm text-tinta/65 sm:flex-row sm:items-center sm:justify-between">
            <p>WarungKu. Kasir, kasbon, stok, dan saran kulakan untuk satu toko.</p>
            <div class="flex items-center gap-5">
                <a href="{{ route('login') }}" class="font-bold no-underline transition-colors hover:text-pandan">Masuk</a>
                <a href="{{ route('register') }}" class="font-bold no-underline transition-colors hover:text-pandan">Daftar</a>
                <span class="tnum">&copy; {{ now()->year }}</span>
            </div>
        </div>
    </footer>
@endsection
