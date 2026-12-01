<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — WarungKu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media (min-width: 992px) {
            .sidebar-wrapper {
                width: 260px;
                height: 100vh;
                position: fixed;
                top: 0;
                left: 0;
                z-index: 1030;
                overflow-y: auto;
            }
            .sidebar-wrapper .offcanvas-body {
                flex-grow: 1 !important;
            }
            .main-wrapper {
                margin-left: 260px;
            }
        }
        .sidebar-nav .nav-link {
            color: #495057;
            border-radius: 0.5rem;
            padding: 0.5rem 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: all 0.15s ease-in-out;
        }
        .sidebar-nav .nav-link:hover {
            background-color: #f1f5f9;
            color: #0d6efd;
        }
        .sidebar-nav .nav-link.active {
            background-color: #0d6efd;
            color: #ffffff;
        }
        .sidebar-nav .nav-link.disabled-link {
            color: #adb5bd;
            cursor: not-allowed;
        }
    </style>
</head>
<body class="bg-light">

    {{-- Navbar Khusus Layar Ponsel / Tablet --}}
    <nav class="navbar navbar-light bg-white border-bottom d-lg-none sticky-top px-3">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="fw-bold text-primary">WarungKu</span>
        </div>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle text-truncate" style="max-width: 160px;">
            {{ auth()->user()->tenant->name }}
        </span>
    </nav>

    {{-- Sidebar Navigasi Utama (Desktop & Offcanvas Mobile) --}}
    <aside class="offcanvas-lg offcanvas-start bg-white border-end sidebar-wrapper d-flex flex-column" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
        <div class="offcanvas-header border-bottom d-lg-none">
            <h5 class="offcanvas-title fw-bold text-primary" id="sidebarMenuLabel">
                <i class="bi bi-shop me-1"></i> WarungKu
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Tutup"></button>
        </div>

        {{-- Identitas Aplikasi & Nama Toko Aktif --}}
        <div class="p-3 border-bottom d-none d-lg-block">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="bg-primary text-white rounded-3 p-2 d-flex align-items-center justify-content-center">
                    <i class="bi bi-shop fs-5"></i>
                </div>
                <div>
                    <div class="fw-bold text-dark lh-1">WarungKu</div>
                    <small class="text-muted" style="font-size: 0.75rem;">Sistem Kasir &amp; Stok</small>
                </div>
            </div>
            <div class="bg-light rounded-3 p-2 border mt-2">
                <small class="text-muted d-block" style="font-size: 0.7rem;">TOKO AKTIF</small>
                <div class="fw-semibold text-dark small text-truncate" title="{{ auth()->user()->tenant->name }}">
                    {{ auth()->user()->tenant->name }}
                </div>
            </div>
        </div>

        {{-- Daftar Menu Utama --}}
        <div class="offcanvas-body flex-column justify-content-between p-3">
            <ul class="nav flex-column gap-1 sidebar-nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="nav-item mt-2">
                    <small class="text-uppercase text-muted fw-bold px-2" style="font-size: 0.7rem;">Master &amp; Persediaan</small>
                </li>
                <li class="nav-item">
                    @php $hasProducts = Route::has('products.index'); @endphp
                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : ($hasProducts ? '' : 'disabled-link') }}"
                       href="{{ $hasProducts ? route('products.index') : '#' }}">
                        <i class="bi bi-box-seam"></i>
                        <span>Produk</span>
                    </a>
                </li>
                <li class="nav-item">
                    @php $hasCategories = Route::has('categories.index'); @endphp
                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : ($hasCategories ? '' : 'disabled-link') }}"
                       href="{{ $hasCategories ? route('categories.index') : '#' }}">
                        <i class="bi bi-tags"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li class="nav-item">
                    @php $hasStockIn = Route::has('stock-ins.index'); @endphp
                    <a class="nav-link {{ request()->routeIs('stock-ins.*') ? 'active' : ($hasStockIn ? '' : 'disabled-link') }}"
                       href="{{ $hasStockIn ? route('stock-ins.index') : '#' }}">
                        <i class="bi bi-box-arrow-in-down"></i>
                        <span>Barang Masuk</span>
                    </a>
                </li>
                <li class="nav-item">
                    @php $hasLowStock = Route::has('low-stock.index'); @endphp
                    <a class="nav-link {{ request()->routeIs('low-stock.*') ? 'active' : ($hasLowStock ? '' : 'disabled-link') }}"
                       href="{{ $hasLowStock ? route('low-stock.index') : '#' }}">
                        <i class="bi bi-exclamation-triangle"></i>
                        <span>Stok Menipis</span>
                        @if (($lowStockBadgeCount ?? 0) > 0)
                            <span class="badge rounded-pill {{ request()->routeIs('low-stock.*') ? 'bg-white text-danger' : 'bg-danger' }} ms-auto">
                                {{ $lowStockBadgeCount }}
                            </span>
                        @endif
                    </a>
                </li>

                <li class="nav-item mt-2">
                    <small class="text-uppercase text-muted fw-bold px-2" style="font-size: 0.7rem;">Operasional</small>
                </li>
                <li class="nav-item">
                    @php $hasTransactions = Route::has('transactions.index'); @endphp
                    <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : ($hasTransactions ? '' : 'disabled-link') }}"
                       href="{{ $hasTransactions ? route('transactions.index') : '#' }}">
                        <i class="bi bi-cart-check"></i>
                        <span>Transaksi</span>
                    </a>
                </li>
                <li class="nav-item">
                    @php $hasDebts = Route::has('debts.index'); @endphp
                    <a class="nav-link {{ request()->routeIs('debts.*') ? 'active' : ($hasDebts ? '' : 'disabled-link') }}"
                       href="{{ $hasDebts ? route('debts.index') : '#' }}">
                        <i class="bi bi-journal-text"></i>
                        <span>Utang Pelanggan</span>
                    </a>
                </li>

                <li class="nav-item mt-2">
                    <small class="text-uppercase text-muted fw-bold px-2" style="font-size: 0.7rem;">Analisis</small>
                </li>
                <li class="nav-item">
                    @php $hasReports = Route::has('reports.index'); @endphp
                    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : ($hasReports ? '' : 'disabled-link') }}"
                       href="{{ $hasReports ? route('reports.index') : '#' }}">
                        <i class="bi bi-bar-chart-line"></i>
                        <span>Laporan</span>
                    </a>
                </li>
                <li class="nav-item">
                    @php $hasRestock = Route::has('restock.index'); @endphp
                    <a class="nav-link {{ request()->routeIs('restock.*') ? 'active' : ($hasRestock ? '' : 'disabled-link') }}"
                       href="{{ $hasRestock ? route('restock.index') : '#' }}">
                        <i class="bi bi-arrow-repeat"></i>
                        <span>Rekomendasi Restock</span>
                    </a>
                </li>
            </ul>

            {{-- Info Pengguna & Tombol Logout --}}
            <div class="border-top pt-3 mt-3">
                <div class="d-flex align-items-center gap-2 mb-2 px-1">
                    <div class="bg-secondary-subtle text-secondary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="fw-semibold text-dark small text-truncate">{{ auth()->user()->name }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">{{ '@' . auth()->user()->username }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-box-arrow-left"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Area Konten Utama --}}
    <div class="main-wrapper min-vh-100 d-flex flex-column">
        <header class="bg-white border-bottom px-4 py-3 d-none d-lg-flex align-items-center justify-content-between">
            <h1 class="h5 fw-bold text-dark mb-0">@yield('page-title', 'Dashboard')</h1>
            <span class="text-muted small">
                <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('d F Y') }}
            </span>
        </header>

        <main class="p-3 p-md-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white border-top px-4 py-3 text-center text-md-start">
            <small class="text-muted">&copy; {{ date('Y') }} WarungKu &bull; Manajemen Persediaan &amp; Kasir Warung</small>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>