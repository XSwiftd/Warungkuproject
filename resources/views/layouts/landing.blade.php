<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'WarungKu — Kasir, kasbon, dan stok untuk warung kelontong')</title>
    <meta name="description" content="Catat penjualan tunai dan kasbon, kurangi stok otomatis, lihat sisa bon, dan dapat saran kulakan dari barang yang benar-benar laku.">
    <meta name="theme-color" content="#e4ebe3">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="WarungKu">
    <meta property="og:title" content="WarungKu — Bon, stok, dan laba harian di satu meja kasir">
    <meta property="og:description" content="Catat penjualan tunai dan kasbon, kurangi stok otomatis, lihat sisa bon, dan dapat saran kulakan dari barang yang benar-benar laku.">

    @fonts(['petrona', 'atkinson-hyperlegible'])
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body>
    <a
        href="#isi"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-pandan focus:px-4 focus:py-3 focus:text-kertas focus:no-underline"
    >
        Lewati ke isi halaman
    </a>

    @yield('content')
</body>
</html>
