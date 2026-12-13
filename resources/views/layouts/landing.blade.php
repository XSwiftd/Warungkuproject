<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'WarungKu: kasir, kasbon, dan stok untuk warung kelontong')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <meta name="description" content="Catat penjualan tunai dan kasbon di kasir. Stok ikut berkurang, sisa bon kelihatan, dan saran kulakan dihitung dari penjualan 7, 14, atau 30 hari terakhir.">
    <meta name="theme-color" content="#f8f9fa">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="WarungKu">
    <meta property="og:title" content="WarungKu: kasir, kasbon, dan stok warung">
    <meta property="og:description" content="Catat penjualan tunai dan kasbon di kasir. Stok ikut berkurang, sisa bon kelihatan, dan saran kulakan dihitung dari penjualan 7, 14, atau 30 hari terakhir.">

    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body>
    <a href="#isi" class="skip-link">Lewati ke isi halaman</a>

    @yield('content')
</body>
</html>
