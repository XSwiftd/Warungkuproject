@extends('layouts.landing')

@section('title', 'WarungKu: Kasir, Kasbon, dan Stok untuk Warung Kelontong')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

    $nav = ['#fitur' => 'Fitur', '#demo' => 'Contoh', '#cara-pakai' => 'Cara pakai', '#perbandingan' => 'Dulu & sekarang', '#tanya' => 'Tanya'];

    $problems = [
        'Sisa bon Bu Rini tinggal berapa?' => 'Sudah dua kali nyicil, catatannya terselip di halaman penuh.',
        'Telur masih cukup sampai besok?' => 'Hitungan terakhir minggu lalu, sebelum ada yang beli empat kilo.',
        'Hari ini untungnya berapa?' => 'Masih pakai harga kulakan lama, padahal beras naik Senin lalu.',
        'Besok belanja apa saja?' => 'Disusun dari ingatan. Yang paling laris justru sering kelewat.',
    ];

    $features = [
        ['bi-cart-check', 'primary', 'Kasir cepat', 'Pilih barang, isi jumlah, tentukan tunai atau kasbon. Jumlah di atas stok langsung ditolak.'],
        ['bi-journal-text', 'warning', 'Kasbon tertib', 'Tiap bon masuk daftar utang. Cicilan mengurangi sisa, yang lewat jatuh tempo ditandai merah.'],
        ['bi-box-seam', 'success', 'Stok jalan sendiri', 'Berkurang begitu transaksi disimpan. Menyentuh batas minimum, langsung muncul di daftar stok menipis.'],
        ['bi-graph-up-arrow', 'info', 'Laba yang jujur', 'Dihitung dari harga beli saat barang laku. Kulakan naik besok tidak mengubah laba kemarin.'],
        ['bi-arrow-repeat', 'purple', 'Saran kulakan', 'Daftar belanja dari penjualan 7, 14, atau 30 hari, sisa stok, dan lama tunggu supplier.'],
        ['bi-shield-check', 'secondary', 'Data terpisah', 'Barang, transaksi, kasbon, dan laporan terikat ke akun tokomu. Tidak terlihat toko lain.'],
    ];

    $tabs = [
        'kasir' => ['Kasir', 'bi-cart-check', 'Pilih barang, tunai atau kasbon, selesai', 'Stok baru berkurang setelah transaksi disimpan.', ['Jumlah di atas stok ditolak', 'Stok berkurang saat disimpan', 'Tunai dan kasbon satu alur']],
        'kasbon' => ['Kasbon', 'bi-journal-text', 'Siapa belum bayar, sisanya berapa', 'Catat pembayaran, sisa tagihan ikut berubah.', ['Belum dibayar, dicicil, lunas', 'Tiap cicilan mengurangi sisa', 'Lewat jatuh tempo ditandai merah']],
        'kulakan' => ['Kulakan', 'bi-arrow-repeat', 'Belanja dari yang paling cepat habis', 'Yang dibeli lebih dulu memang yang hampir habis.', ['Dari penjualan 7, 14, atau 30 hari', 'Ikut stok dan lama tunggu supplier', 'Lengkap dengan perkiraan modal']],
    ];

    $items = [['Beras 5 kg', 'Sisa 8 sak', 72000, 2, 'sak'], ['Telur 1 kg', 'Sisa 6 kg', 28000, 2, 'kg'], ['Indomie goreng', 'Sisa 35 bungkus', 3500, 5, 'bungkus']];
    $total = collect($items)->sum(fn ($i) => $i[2] * $i[3]);

    $bons = [
        ['Bu Siti', 'Jatuh tempo 18/12/2026', 240000, 100000, 'Dicicil', 'bg-info text-dark'],
        ['Pak Andi', 'Jatuh tempo 05/01/2027', 96000, 0, 'Belum Dibayar', 'bg-warning text-dark'],
        ['Mbak Rina', 'Lunas 09/12/2026', 45000, 45000, 'Lunas', 'bg-success'],
    ];

    $steps = [
        ['bi-person-plus', 'Bikin akun toko', 'Nama, nama warung, username, password, dan satu pertanyaan keamanan untuk jaga-jaga lupa password.'],
        ['bi-basket', 'Isi barang paling laku', 'Beras, telur, minyak, rokok. Isi harga kulakan, harga jual, stok di rak, dan batas stok tipis.'],
        ['bi-receipt', 'Jualan seperti biasa', 'Pilih barang, isi jumlah, tunai atau kasbon. Stok berkurang dan bon masuk daftar.'],
    ];

    $compare = [
        ['bi-journal-text', 'Bon pelanggan', 'Nama di halaman penuh, sisa dihitung manual, cicilan kadang terlupa.', 'Total, dibayar, sisa, dan tanggal janji bayar. Status: belum dibayar, dicicil, lunas.'],
        ['bi-droplet', 'Stok minyak', 'Dihitung ulang saat tutup warung, sering baru ketahuan besoknya.', 'Berkurang tiap transaksi. Menyentuh batas minimum, muncul di daftar stok menipis.'],
        ['bi-cash-stack', 'Laba hari ini', 'Omzet dikurangi perkiraan modal. Harga kulakan naik, angka meleset.', 'Omzet dikurangi harga beli yang tercatat waktu barang laku.'],
        ['bi-cart4', 'Belanja kulakan', 'Dari ingatan. Ada yang kelewat, ada yang kebanyakan.', 'Saran jumlah dari penjualan 7, 14, atau 30 hari, lengkap perkiraan modal.'],
    ];

    $faqs = [
        ['Harus pasang aplikasi dulu?', 'Tidak. Buka lewat browser di HP atau komputer, lalu masuk pakai username. Tidak ada yang perlu diunduh.'],
        ['Bon bisa dicicil?', 'Bisa. Kasbon dari kasir langsung masuk daftar utang. Tiap pembayaran mengurangi sisanya, dan statusnya berubah jadi dicicil atau lunas.'],
        ['Kenapa laba tidak sama dengan omzet?', 'Omzet itu semua uang dari penjualan. Laba kotor sudah dikurangi harga kulakan barang yang terjual, memakai harga saat barang itu laku.'],
        ['Stok bisa minus?', 'Tidak. Kasir menolak jumlah yang lebih besar dari stok yang tercatat.'],
        ['Data warung saya bisa dilihat toko lain?', 'Tidak. Barang, transaksi, kasbon, dan laporan terikat ke akun toko Anda.'],
        ['Lupa password, bagaimana?', 'Pakai pertanyaan keamanan yang Anda isi waktu daftar. Jawabannya Anda tentukan sendiri.'],
        ['Ada QRIS dan cetak struk?', 'Belum. Untuk sekarang pembayaran di kasir hanya tunai dan kasbon. QRIS, barcode, dan cetak struk belum masuk.'],
        ['Cocok untuk warung seperti apa?', 'Warung kelontong atau toko sembako yang dipegang satu pemilik. Akun kasir terpisah dan banyak cabang belum ada.'],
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
                        Jualan dicatat, <span class="text-gradient">stok dan kasbon</span> ikut beres.
                    </h1>
                    <p class="fs-5 text-body-secondary mt-4 mb-0" style="max-width: 34rem;">
                        Pilih barang di kasir, tentukan tunai atau kasbon. Stok berkurang, sisa bon tersimpan,
                        dan untung harian bisa dicek kapan saja.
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
                        @foreach (['Tanpa pasang aplikasi', 'Jalan di HP & komputer', 'Data tiap toko terpisah'] as $t)
                            <span><i class="bi bi-check-circle-fill" aria-hidden="true"></i> {{ $t }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-visual">
                        <x-landing.ringkasan />
                        <div class="float-chip chip-a d-none d-md-flex">
                            <span class="chip-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-exclamation-triangle"></i></span>
                            <span><strong>Telur menipis</strong><small>Sisa 6 kg, saatnya kulakan</small></span>
                        </div>
                        <div class="float-chip chip-b d-none d-md-flex">
                            <span class="chip-icon bg-success-subtle text-success"><i class="bi bi-check2-circle"></i></span>
                            <span><strong>Bu Siti cicil Rp 100.000</strong><small>Sisa bon Rp 140.000</small></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="hero-wave" aria-hidden="true">
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none" focusable="false">
                <path class="wave-back" d="M0,70 C180,110 360,116 540,96 C720,76 900,40 1080,46 C1260,52 1350,74 1440,90 L1440,120 L0,120 Z" />
                <path class="wave-front" d="M0,92 C180,120 360,120 540,108 C720,96 900,78 1080,82 C1260,86 1350,102 1440,110 L1440,120 L0,120 Z" />
            </svg>
        </div>
    </div>

    {{-- Masalah --}}
    <section class="py-5">
        <div class="container py-lg-4">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-5">
                    <h2 class="section-title fw-bold text-dark">Hitungan warung sering meleset karena semuanya di buku dan ingatan</h2>
                    <p class="text-body-secondary mt-3 mb-4" style="max-width: 26rem;">
                        Yang paling sering dicari malah paling lama ketemu. Empat pertanyaan ini hampir pasti muncul tiap mau tutup warung.
                    </p>
                    <a href="#fitur" class="fw-semibold text-decoration-none">Lihat cara WarungKu menjawabnya <i class="bi bi-arrow-down-short"></i></a>
                </div>
                <div class="col-lg-7">
                    <div class="paper">
                        <div class="paper-title"><i class="bi bi-pencil me-2" aria-hidden="true"></i>Catatan tutup warung</div>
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
                <h2 class="section-title fw-bold text-dark">Habis jualan, tidak perlu hitung ulang</h2>
                <p class="text-body-secondary mt-3">Yang diisi di kasir langsung dipakai untuk stok, kasbon, dan saran kulakan. Tidak ada catatan dobel.</p>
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
                <h2 class="section-title fw-bold text-dark">Klik tabnya, lihat langsung</h2>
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
                                <p class="text-body-secondary small mt-2 mb-0 text-center">Angka dan nama contoh, bukan data sungguhan.</p>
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
                <h2 class="section-title fw-bold text-dark">Tiga hal ini dulu, sisanya nyusul</h2>
                <p class="text-body-secondary mt-3">Tidak perlu mengisi semua barang di hari pertama. Mulai dari yang paling sering dicari pembeli.</p>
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
                <h2 class="section-title fw-bold text-dark">Isi catatannya sama, cara ceknya beda</h2>
                <p class="text-body-secondary mt-3">Sekarang bisa dicek sambil berdiri di depan rak.</p>
            </div>
            <div class="row g-3 g-lg-4 mt-3">
                @foreach ($compare as [$ikon, $label, $dulu, $kini])
                    <div class="col-md-6">
                        <div class="ba-card h-100">
                            <div class="ba-label"><i class="bi {{ $ikon }} me-2" aria-hidden="true"></i>{{ $label }}</div>
                            <div class="ba-before"><span>Dulu</span>{{ $dulu }}</div>
                            <div class="ba-after"><span><i class="bi bi-stars me-1"></i>Sekarang</span>{{ $kini }}</div>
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
                        <h2 class="section-title fw-bold text-dark">Sebelum pindah dari buku</h2>
                        <p class="text-body-secondary mt-3 mb-0">Delapan pertanyaan soal pemakaian sehari-hari.</p>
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
                        <h2 class="section-title fw-bold">Daftar sekarang, mulai jualan seperti biasa</h2>
                        <p class="mt-3 mb-0 opacity-75" style="max-width: 34rem;">
                            Isi barang yang paling sering laku: harga kulakan, harga jual, dan stok di rak. Kasir bisa langsung dipakai.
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
                <span class="text-body-secondary small">WarungKu. Kasir, kasbon, dan stok untuk satu warung.</span>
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