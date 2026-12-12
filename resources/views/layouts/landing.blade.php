<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'WarungKu: Kasir, Kasbon, dan Stok untuk Warung Kelontong')</title>
    <meta name="description" content="Catat penjualan tunai dan kasbon di kasir. Stok ikut berkurang, sisa bon kelihatan, dan saran kulakan dihitung dari barang yang benar-benar laku.">
    <meta name="theme-color" content="#f8f9fa">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="WarungKu">
    <meta property="og:title" content="WarungKu: kasir, kasbon, dan stok warung dalam satu aplikasi">
    <meta property="og:description" content="Catat penjualan tunai dan kasbon di kasir. Stok ikut berkurang, sisa bon kelihatan, dan saran kulakan dihitung dari barang yang benar-benar laku.">

    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body>
    <a href="#isi" class="skip-link">Lewati ke isi halaman</a>

    @yield('content')
</body>
</html>
