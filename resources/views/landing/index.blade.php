@extends('layouts.landing')

@section('title', 'WarungKu: kasir, kasbon, dan stok untuk warung kelontong')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

    $nav = ['#fitur' => 'Fitur', '#demo' => 'Contoh', '#cara-pakai' => 'Cara pakai', '#perbandingan' => 'Dulu & sekarang', '#tanya' => 'Tanya'];

    $problems = [
        'Bon Bu Rini masih berapa?' => 'Sudah dua kali nyicil, tapi harus buka-buka catatan dulu untuk tahu sisa utangnya.',
        'Telur masih cukup untuk besok?' => 'Terakhir dihitung minggu lalu, belum termasuk yang dibeli pelanggan dalam jumlah banyak.',
        'Hari ini sebenarnya dapat untung berapa?' => 'Harga kulakan sudah berubah, tapi perhitungan masih memakai harga yang lama.',
        'Besok harus belanja apa saja?' => 'Mengandalkan ingatan saja sering bikin ada barang penting yang justru lupa dibeli.',
    ];

    $features = [
        ['bi-cart-check', 'primary', 'Kasir praktis', 'Pilih barang, masukkan jumlah, lalu bayar tunai atau bon. Stok tidak cukup? Transaksi otomatis ditolak.'],
        ['bi-journal-text', 'warning', 'Bon lebih teratur', 'Setiap bon dan cicilan tercatat otomatis. Sisa utang dan bon yang jatuh tempo mudah dipantau.'],
        ['bi-box-seam', 'success', 'Stok terpantau', 'Setiap penjualan mengurangi stok otomatis. Barang yang hampir habis langsung masuk daftar stok menipis.'],
        ['bi-graph-up-arrow', 'info', 'Hitung keuntungan', 'Laba dihitung berdasarkan harga beli saat barang terjual, bukan harga kulakan terbaru.'],
        ['bi-arrow-repeat', 'purple', 'Rekomendasi kulakan', 'Lihat barang yang perlu dibeli berdasarkan riwayat penjualan, sisa stok, dan waktu tunggu supplier.'],
        ['bi-shield-check', 'secondary', 'Data toko aman', 'Semua barang, transaksi, bon pelanggan, dan laporan tersimpan di akun toko masing-masing. Data tokomu hanya bisa diakses oleh akun tokomu sendiri.'],
    ];

    $tabs = [
        'kasir' => ['Kasir', 'bi-cart-check', 'Pilih barang, tentukan cara bayarnya', 'Mau bayar tunai atau bon, semuanya bisa dicatat langsung.', ['Jumlah melebihi stok otomatis ditolak', 'Stok berkurang setelah transaksi disimpan', 'Pembayaran bon masuk ke daftar utang']],
        'kasbon' => ['Kasbon', 'bi-journal-text', 'Bon siapa yang belum lunas?', 'Semua utang pelanggan tercatat, termasuk pembayaran cicilannya.', ['Status bon: belum dibayar, dicicil, atau lunas', 'Sisa utang otomatis berkurang saat dicicil', 'Bon jatuh tempo ditandai merah']],
        'kulakan' => ['Kulakan', 'bi-arrow-repeat', 'Tahu barang apa yang perlu dibeli', 'Nggak perlu menebak-nebak, lihat rekomendasi barang yang perlu diisi ulang.', ['Berdasarkan penjualan 7, 14, atau 30 hari', 'Memperhitungkan stok dan waktu tunggu supplier', 'Dilengkapi perkiraan biaya belanja']],
    ];

    $items = [['Beras 5 kg', 'Sisa 8 sak', 72000, 2, 'sak'], ['Telur 1 kg', 'Sisa 6 kg', 28000, 2, 'kg'], ['Indomie goreng', 'Sisa 35 bungkus', 3500, 5, 'bungkus']];
    $total = collect($items)->sum(fn ($i) => $i[2] * $i[3]);

    $bons = [
        ['Bu Siti', 'Jatuh tempo 18/12/2026', 240000, 100000, 'Dicicil', 'bg-info text-dark'],
        ['Pak Andi', 'Jatuh tempo 05/01/2027', 96000, 0, 'Belum Dibayar', 'bg-warning text-dark'],
        ['Mbak Rina', 'Lunas 09/12/2026', 45000, 45000, 'Lunas', 'bg-success'],
    ];

    $steps = [
        ['bi-person-plus', 'Buat akun toko', 'Isi data diri dan informasi warung untuk mulai menggunakan WarungKu.'],
        ['bi-basket', 'Masukkan barang dagangan', 'Catat nama barang, harga beli, harga jual, stok, dan batas stok minimum.'],
        ['bi-receipt', 'Mulai catat penjualan', 'Pilih barang, masukkan jumlah, lalu pilih tunai atau bon. Stok dan bon otomatis tercatat.'],
    ];

    $compare = [
        ['bi-journal-text', 'Bon pelanggan', 'Catatan bon bercampur di buku, cicilan harus dihitung sendiri.', 'Total bon, jumlah pembayaran, sisa utang, dan tanggal jatuh tempo tercatat jelas.'],
        ['bi-droplet', 'Stok minyak', 'Harus menghitung stok satu per satu, kadang baru sadar setelah barang habis.', 'Stok otomatis berkurang setiap penjualan. Barang yang hampir habis langsung terlihat.'],
        ['bi-cash-stack', 'Laba hari ini', 'Menghitung omzet dan modal secara manual. Harga kulakan berubah, hitungan ikut meleset.', 'Laba dihitung dari harga beli saat barang terjual.'],
        ['bi-cart4', 'Belanja kulakan', 'Mengandalkan ingatan, sering ada barang yang terlupa atau dibeli terlalu banyak.', 'Dapat rekomendasi jumlah belanja berdasarkan penjualan dan stok, lengkap dengan perkiraan modal.'],
    ];

    $faqs = [
        ['Harus instal aplikasi dulu?', 'Tidak perlu. Buka WarungKu lewat browser di HP atau komputer, lalu login dengan username.'],
        ['Bon bisa dicicil?', 'Bisa. Setiap pembayaran otomatis mengurangi sisa bon sampai lunas.'],
        ['Kenapa laba berbeda dengan omzet?', 'Omzet adalah total penjualan, sedangkan laba kotor sudah dikurangi harga beli barang yang terjual.'],
        ['Stok bisa minus?', 'Tidak bisa. Transaksi dengan jumlah melebihi stok akan otomatis ditolak.'],
        ['Data warung bisa dilihat toko lain?', 'Tidak. Setiap toko punya data sendiri yang hanya bisa diakses melalui akunnya.'],
        ['Bagaimana kalau lupa password?', 'Gunakan pertanyaan keamanan yang sudah dibuat saat mendaftar.'],
        ['Sudah mendukung QRIS dan cetak struk?', 'Belum. Saat ini pembayaran hanya tersedia melalui tunai dan bon.'],
        ['WarungKu cocok untuk usaha apa?', 'Cocok untuk warung kelontong dan toko sembako yang dikelola satu pemilik. Fitur banyak cabang dan akun kasir terpisah belum tersedia.'],
    ];
@endphp

<header class="sticky-top">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3 py-2 py-sm-3">
            <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none" aria-label="WarungKu, kembali ke atas">
                <span class="brand-mark"><i class="bi bi-shop" aria-hidden="true"></i></span>
                <span class="fw-bold text-dark fs-5">WarungKu</span>
            </a>
            <nav class="d-none d-lg-flex align-items-center gap-4" aria-label="Bagian halaman">
                @foreach ($nav as $href => $label)
                    <a href="{{ $href }}" class="nav-link-landing">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('login') }}" class="d-none d-sm-inline text-decoration-none fw-semibold text-body-secondary">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary fw-semibold px-3">Daftar</a>
            </div>
        </div>
    </div>
</header>

<main id="isi">
    {{-- Hero --}}
    <div class="hero-wrap">
        <section class="container pt-5 pb-5">
            <div class="row g-4 g-lg-5 align-items-center py-lg-4">
                <div class="col-lg-6">
                    <h1 class="hero-title fw-bold text-dark">
                        Temani setiap langkah <span class="text-primary">mengelola</span> warungmu.
                    </h1>
                    <p class="fs-5 text-body-secondary mt-4 mb-0" style="max-width: 34rem;">
                        Catat penjualan, pantau stok, dan kelola bon pelanggan dengan lebih mudah. Semua dalam satu tempat.
                    </p>
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 mt-4">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 fw-semibold">
                            Daftarkan toko saya <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                        </a>
                        <a href="#demo" class="btn btn-outline-secondary btn-lg px-4 fw-semibold bg-white">
                            <i class="bi bi-play-circle me-1" aria-hidden="true"></i> Lihat contoh
                        </a>
                    </div>
                    <div class="trust-strip">
                        @foreach (['Buka lewat browser', 'Bisa dari HP atau komputer', 'Data tiap toko terpisah'] as $t)
                            <span><i class="bi bi-check-circle-fill" aria-hidden="true"></i> {{ $t }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-visual">
                        <x-landing.ringkasan />
                    </div>
                </div>
            </div>
        </section>

        <div class="hero-wave" aria-hidden="true">
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none" focusable="false">
                <path class="wave-front" d="M0,52 C170,86 340,104 540,100 C760,96 940,54 1130,42 C1260,34 1360,42 1440,56 L1440,120 L0,120 Z" />
            </svg>
        </div>
    </div>

    {{-- Masalah --}}
    <section class="py-5">
        <div class="container py-lg-4">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-5">
                    <h2 class="section-title fw-bold text-dark">Setiap hari jualan, tapi urusan hitung-hitungan masih bikin repot?</h2>
                    <p class="text-body-secondary mt-3 mb-4" style="max-width: 26rem;">
                        Buku catatan mungkin sudah penuh, tapi beberapa hal tetap saja sering terlupa. Mulai dari bon pelanggan, stok barang, sampai menghitung hasil jualan hari ini.
                    </p>
                    <a href="#fitur" class="fw-semibold text-decoration-none">Lihat fitur-fiturnya <i class="bi bi-arrow-down-short"></i></a>
                </div>
                <div class="col-lg-7">
                    <div class="paper">
                        <div class="paper-title"><i class="bi bi-pencil me-2" aria-hidden="true"></i>Yang sering jadi pertanyaan saat warung tutup:</div>
                        <ol class="paper-list">
                            @foreach ($problems as $q => $a)
                                <li><strong>{{ $q }}</strong><span>{{ $a }}</span></li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur --}}
    <section id="fitur" class="scroll-target bg-white border-top border-bottom">
        <div class="container py-5">
            <div class="text-center mx-auto" style="max-width: 40rem;">
                <h2 class="section-title fw-bold text-dark">Selesai jualan, rekapnya sudah siap.</h2>
                <p class="text-body-secondary mt-3">Catat transaksi sekali, stok otomatis berkurang, bon pelanggan ikut tercatat, dan kebutuhan kulakan lebih mudah dipantau.</p>
            </div>
            <div class="row g-3 g-lg-4 mt-3">
                @foreach ($features as [$ikon, $tone, $judul, $isi])
                    <div class="col-md-6 col-lg-4">
                        <div class="bento-card h-100">
                            <span class="tone tone-{{ $tone }}"><i class="bi {{ $ikon }}" aria-hidden="true"></i></span>
                            <h3 class="fs-5 fw-bold text-dark mt-3">{{ $judul }}</h3>
                            <p class="text-body-secondary mb-0">{{ $isi }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Demo --}}
    <section id="demo" class="scroll-target py-5">
        <div class="container py-lg-4">
            <div class="text-center mx-auto mb-4" style="max-width: 40rem;">
                <h2 class="section-title fw-bold text-dark">Lihat bagaimana WarungKu membantu mengurus warung</h2>
            </div>

            <div x-data="produk">
                <div class="d-flex justify-content-center">
                    <div class="tab-pill" role="tablist" aria-label="Bagian fitur">
                        @foreach ($tabs as $key => $t)
                            <button type="button" id="tab-{{ $key }}" role="tab" aria-controls="panel-{{ $key }}"
                                :aria-selected="tab === '{{ $key }}'" :class="tab === '{{ $key }}' ? 'active' : ''"
                                @click="choose('{{ $key }}')">
                                <i class="bi {{ $t[1] }} me-1" aria-hidden="true"></i> {{ $t[0] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                @foreach ($tabs as $key => $t)
                    <div id="panel-{{ $key }}" role="tabpanel" aria-labelledby="tab-{{ $key }}"
                        x-show="tab === '{{ $key }}'" @if (! $loop->first) x-cloak @endif class="mt-4">
                        <div class="row g-4 g-lg-5 align-items-center">
                            <div class="col-lg-4">
                                <h3 class="fs-3 fw-bold text-dark">{{ $t[2] }}</h3>
                                <p class="text-body-secondary mt-2">{{ $t[3] }}</p>
                                <ul class="check-list mt-3">
                                    @foreach ($t[4] as $p)
                                        <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>{{ $p }}</span></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('register') }}" class="btn btn-primary fw-semibold mt-4">Coba untuk tokomu</a>
                            </div>

                            <div class="col-lg-8">
                                <div class="window">
                                    <div class="window-bar">
                                        <span></span><span></span><span></span>
                                        <div class="window-url"><i class="bi bi-lock-fill me-1"></i> warungku/{{ $key }}</div>
                                    </div>
                                    <div class="window-body">
                                        @if ($key === 'kasir')
                                            <div class="row g-3">
                                                <div class="col-md-7">
                                                    <div class="mini-card h-100">
                                                        <div class="fw-bold text-dark mb-2">Daftar Barang Dibeli</div>
                                                        @foreach ($items as [$nama, $stok, $harga, $qty, $satuan])
                                                            <div class="d-flex justify-content-between align-items-center py-2 border-top">
                                                                <div>
                                                                    <div class="fw-semibold text-dark">{{ $nama }}</div>
                                                                    <small class="text-body-secondary">{{ $stok }} · {{ $qty }} {{ $satuan }} × {{ $rp($harga) }}</small>
                                                                </div>
                                                                <span class="fw-semibold tnum text-nowrap">{{ $rp($harga * $qty) }}</span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div class="mini-card h-100">
                                                        <div class="total-box">
                                                            <small>Total tagihan</small>
                                                            <div class="tnum">{{ $rp($total) }}</div>
                                                        </div>
                                                        <div class="d-flex gap-2 mt-3">
                                                            <span class="btn btn-outline-success active flex-fill btn-sm fw-semibold"><i class="bi bi-cash-coin me-1"></i> Tunai</span>
                                                            <span class="btn btn-outline-warning text-dark flex-fill btn-sm fw-semibold"><i class="bi bi-journal-text me-1"></i> Kasbon</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mt-3 small"><span class="text-body-secondary">Diterima</span><span class="fw-semibold tnum">{{ $rp(250000) }}</span></div>
                                                        <div class="d-flex justify-content-between small"><span class="text-body-secondary">Kembalian</span><span class="fw-bold text-success tnum">{{ $rp(250000 - $total) }}</span></div>
                                                        <span class="btn btn-primary w-100 fw-semibold mt-3"><i class="bi bi-check2-circle me-1"></i> Simpan Transaksi</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif ($key === 'kasbon')
                                            <div class="row g-3 mb-3">
                                                @foreach ([['Total sisa piutang', $rp(collect($bons)->sum(fn ($b) => $b[2] - $b[3])), 'text-danger'], ['Belum lunas', '2 catatan', 'text-dark'], ['Lewat tempo', '1 catatan', 'text-dark']] as [$l, $v, $c])
                                                    <div class="col-4"><div class="mini-card"><small class="text-body-secondary d-block">{{ $l }}</small><div class="fw-bold {{ $c }} tnum">{{ $v }}</div></div></div>
                                                @endforeach
                                            </div>
                                            <div class="mini-card">
                                                <div class="fw-bold text-dark mb-2">Buku Piutang Pelanggan</div>
                                                @foreach ($bons as [$nama, $tempo, $tot, $bayar, $status, $badge])
                                                    <div class="d-flex justify-content-between align-items-center py-2 border-top gap-2">
                                                        <div>
                                                            <div class="fw-semibold text-dark">{{ $nama }}</div>
                                                            <small class="text-body-secondary">{{ $tempo }}</small>
                                                        </div>
                                                        <div class="text-end">
                                                            <div class="fw-bold tnum {{ $tot - $bayar ? 'text-danger' : 'text-body-secondary' }}">{{ $rp($tot - $bayar) }}</div>
                                                            <span class="badge {{ $badge }}">{{ $status }}</span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <x-landing.restock />
                                        @endif
                                    </div>
                                </div>
                                <p class="text-body-secondary small mt-2 mb-0 text-center">Angka dan nama di atas contoh, bukan data asli.</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cara pakai --}}
    <section id="cara-pakai" class="scroll-target bg-white border-top border-bottom">
        <div class="container py-5">
            <div class="text-center mx-auto" style="max-width: 40rem;">
                <h2 class="section-title fw-bold text-dark">Mulai dari tiga langkah sederhana</h2>
                <p class="text-body-secondary mt-3">Nggak perlu langsung memasukkan semua barang. Mulai saja dari barang yang paling sering dibeli pelanggan, sisanya bisa ditambahkan nanti.</p>
            </div>
            <div class="timeline mt-4">
                @foreach ($steps as $i => [$ikon, $judul, $isi])
                    <div class="timeline-step">
                        <div class="timeline-dot"><i class="bi {{ $ikon }}" aria-hidden="true"></i><span>{{ $i + 1 }}</span></div>
                        <h3 class="fs-5 fw-bold text-dark mt-3">{{ $judul }}</h3>
                        <p class="text-body-secondary mb-0">{{ $isi }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Dulu & sekarang --}}
    <section id="perbandingan" class="scroll-target py-5">
        <div class="container py-lg-4">
            <div class="text-center mx-auto" style="max-width: 40rem;">
                <h2 class="section-title fw-bold text-dark">Catatan warung lebih mudah dicek, kapan saja</h2>
                <p class="text-body-secondary mt-3">Nggak perlu lagi buka buku atau menghitung ulang. Semua catatan bisa dilihat langsung dari HP.</p>
            </div>
            <div class="row g-3 g-lg-4 mt-3">
                @foreach ($compare as [$ikon, $label, $dulu, $kini])
                    <div class="col-md-6">
                        <div class="ba-card h-100">
                            <div class="ba-label"><i class="bi {{ $ikon }} me-2" aria-hidden="true"></i>{{ $label }}</div>
                            <div class="ba-before"><span>Dulu</span>{{ $dulu }}</div>
                            <div class="ba-after"><span>Sekarang</span>{{ $kini }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Tanya --}}
    <section id="tanya" class="scroll-target bg-white border-top border-bottom">
        <div class="container py-5">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-4">
                    <div class="faq-heading">
                        <h2 class="section-title fw-bold text-dark">Masih ada yang ingin ditanyakan?</h2>
                        <p class="text-body-secondary mt-3 mb-0">Beberapa hal yang mungkin ingin kamu tahu sebelum mulai menggunakan WarungKu.</p>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="faq">
                        @foreach ($faqs as [$tanya, $jawab])
                            <details>
                                <summary class="d-flex align-items-start justify-content-between gap-4">
                                    <span class="faq-question fw-semibold text-dark">{{ $tanya }}</span>
                                    <span class="faq-plus text-body-secondary fs-5 lh-1" aria-hidden="true"><i class="bi bi-plus-lg"></i></span>
                                </summary>
                                <p class="text-body-secondary mt-2 mb-0">{{ $jawab }}</p>
                            </details>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Penutup --}}
    <section class="py-5">
        <div class="container py-lg-3">
            <div class="cta-card">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <h2 class="section-title fw-bold">Yuk, mulai kelola warung lebih mudah</h2>
                        <p class="mt-3 mb-0 opacity-75" style="max-width: 34rem;">
                            Masukkan barang dagangan, isi harga dan stoknya. Setelah itu, WarungKu siap membantu mencatat penjualanmu.
                        </p>
                    </div>
                    <div class="col-lg-5">
                        <div class="d-flex flex-column gap-3 align-items-lg-end">
                            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4 fw-semibold text-primary">Daftarkan toko saya <i class="bi bi-arrow-right ms-1"></i></a>
                            <a href="{{ route('login') }}" class="text-white fw-semibold text-decoration-underline">Saya sudah punya akun</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="bg-white border-top">
    <div class="container py-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <span class="brand-mark brand-sm"><i class="bi bi-shop" aria-hidden="true"></i></span>
                <span class="text-body-secondary small">WarungKu membantu mencatat jualan, bon, dan stok warung.</span>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-4 small">
                @foreach ($nav as $href => $label)
                    <a href="{{ $href }}" class="text-body-secondary text-decoration-none">{{ $label }}</a>
                @endforeach
                <span class="text-body-secondary tnum">&copy; {{ now()->year }}</span>
            </div>
        </div>
    </div>
</footer>
@endsection