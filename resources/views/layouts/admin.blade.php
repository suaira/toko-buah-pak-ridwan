<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Panel Owner / Admin - Toko Buah Pak Ridwan')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="{{ asset('fruitables/css/bootstrap.min.css') }}" rel="stylesheet">

    <style>
        html, body {
            font-family: 'Poppins', sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            overflow-x: hidden;
        }
        .sidebar {
            width: 270px;
            height: 100vh;
            max-height: 100vh;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1040;
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .sidebar-menu {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding-bottom: 12px;
        }
        .sidebar-menu::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar-menu::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }
        .sidebar-footer {
            flex-shrink: 0;
            background: #ffffff;
        }
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1035;
        }
        .sidebar-backdrop.show {
            display: block;
        }
        .main-content {
            margin-left: 270px;
            padding: 28px 32px;
            min-height: 100vh;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 18px 16px;
            }
        }
        .sidebar-brand {
            flex-shrink: 0;
            padding: 22px 20px;
            border-bottom: 1px solid #eef2f6;
        }
        .sidebar .nav-link {
            padding: 11px 18px;
            color: #475569;
            font-weight: 500;
            border-radius: 12px;
            margin: 3px 12px;
            display: flex;
            align-items: center;
            transition: all 0.2s;
            font-size: 0.9rem;
        }
        .sidebar .nav-link i {
            width: 24px;
            font-size: 1rem;
            margin-right: 12px;
        }
        .sidebar .nav-link:hover {
            color: #5a8f00;
            background-color: #f0f9e8;
        }
        .sidebar .nav-link.active {
            color: #ffffff;
            background: linear-gradient(135deg, #74b306, #81c408);
            font-weight: 600;
            box-shadow: 0 6px 15px rgba(129, 196, 8, 0.28);
        }
        .card-stat {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            transition: transform 0.2s;
        }
        .card-stat:hover {
            transform: translateY(-4px);
        }
        .topbar {
            background: #ffffff;
            padding: 16px 26px;
            border-radius: 18px;
            border: 1px solid #e8eef4;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            margin-bottom: 24px;
        }
        /* Global Admin Design System */
        .admin-card {
            background: #ffffff;
            border: 1px solid #e8eef4;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }
        .admin-card-header {
            background: #ffffff;
            padding: 18px 24px;
            border-bottom: 1px solid #eef2f6;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .icon-box {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .icon-box-lg {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }
        .icon-green { background: rgba(129, 196, 8, 0.15); color: #5a8f00; }
        .icon-emerald { background: rgba(16, 185, 129, 0.14); color: #059669; }
        .icon-amber { background: rgba(245, 158, 11, 0.16); color: #d97706; }
        .icon-sky { background: rgba(14, 165, 233, 0.14); color: #0284c7; }
        .icon-rose { background: rgba(239, 68, 68, 0.14); color: #dc2626; }
        .icon-violet { background: rgba(139, 92, 246, 0.14); color: #7c3aed; }
        .kpi-card {
            background: #ffffff;
            border: 1px solid #e8eef4;
            border-radius: 18px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
            overflow: hidden;
        }
        .kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.08);
        }
        .kpi-accent {
            height: 4px;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
        }
        .admin-table {
            margin-bottom: 0;
        }
        .admin-table thead th {
            background-color: #f8fafc;
            font-size: 0.73rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            font-weight: 700;
            border-bottom: 1px solid #e8eef4;
            padding: 14px 16px;
            white-space: nowrap;
        }
        .admin-table tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .admin-table tbody tr:last-child td {
            border-bottom: none;
        }
        .admin-table tbody tr:hover {
            background-color: #f9fcf5;
        }
        .badge-soft {
            font-weight: 600;
            padding: 0.42em 0.85em;
            border-radius: 999px;
            font-size: 0.78rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .badge-soft-success { background: rgba(16, 185, 129, 0.14); color: #047857; }
        .badge-soft-primary { background: rgba(129, 196, 8, 0.16); color: #4d7c0f; }
        .badge-soft-warning { background: rgba(245, 158, 11, 0.16); color: #b45309; }
        .badge-soft-danger  { background: rgba(239, 68, 68, 0.14); color: #b91c1c; }
        .badge-soft-info    { background: rgba(14, 165, 233, 0.14); color: #0369a1; }
        .badge-soft-secondary { background: #f1f5f9; color: #475569; }
        .admin-card .form-control,
        .admin-card .form-select,
        .modal-content .form-control,
        .modal-content .form-select {
            border-radius: 10px;
            border-color: #dce3ec;
            padding: 0.55rem 0.85rem;
        }
        .admin-card .form-control:focus,
        .admin-card .form-select:focus,
        .modal-content .form-control:focus,
        .modal-content .form-select:focus {
            border-color: #81c408;
            box-shadow: 0 0 0 0.2rem rgba(129, 196, 8, 0.18);
        }
        .nav-pills .nav-link {
            border-radius: 999px;
            margin: 0;
            padding: 10px 22px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            font-weight: 600;
        }
        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, #74b306, #81c408);
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(129, 196, 8, 0.28);
        }
        .btn-action-icon {
            width: 34px;
            height: 34px;
            padding: 0;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        /* Fix Pagination Horizontal Layout */
        .pagination {
            display: flex !important;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            margin-bottom: 0 !important;
        }
        .pagination .page-item .page-link {
            border-radius: 10px !important;
            border: 1px solid #dce3ec;
            color: #334155;
            font-weight: 600;
            padding: 7px 14px;
            margin: 0;
            background: #ffffff;
            transition: all 0.2s ease;
        }
        .pagination .page-item .page-link:hover {
            background: #f0f9e8;
            border-color: #81c408;
            color: #5a8f00;
        }
        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #74b306, #81c408);
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(129, 196, 8, 0.28);
        }
        .pagination .page-item.disabled .page-link {
            background: #f8fafc;
            color: #94a3b8;
            border-color: #e2e8f0;
        }
        .pagination-wrap nav {
            width: 100%;
        }
        .pagination-wrap nav > div:last-child {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            width: 100%;
        }
        @media print {
            @page {
                margin: 12mm;
            }
            body {
                background: #ffffff !important;
                color: #000000 !important;
                font-size: 12px !important;
            }
            .sidebar,
            .topbar,
            .no-print,
            .alert,
            .pagination,
            .btn {
                display: none !important;
            }
            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
                min-height: auto !important;
                width: 100% !important;
            }
            .card,
            .dash-panel {
                box-shadow: none !important;
                border: 1px solid #dee2e6 !important;
                break-inside: avoid;
            }
            .table-responsive {
                overflow: visible !important;
                max-height: none !important;
            }
            .bg-primary {
                background-color: #f8fafc !important;
                color: #000000 !important;
                border: 1px solid #cbd5e1 !important;
            }
            .bg-primary .text-white,
            .bg-primary h3,
            .bg-primary span,
            .bg-primary small {
                color: #000000 !important;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Backdrop Sidebar Mobile -->
    <div class="sidebar-backdrop" id="adminSidebarBackdrop"></div>

    <!-- Sidebar Admin -->
    <div class="sidebar" id="adminSidebar">
        <div class="sidebar-brand d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <i class="fas fa-crown text-warning fa-2x me-2"></i>
                <div>
                    <h5 class="mb-0 fw-bold text-dark">Panel Pemilik</h5>
                    <small class="text-success fw-bold" style="font-size: 0.72rem;">PAK RIDWAN (OWNER)</small>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-light border d-lg-none" id="adminSidebarClose" aria-label="Tutup Menu">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="sidebar-menu">
            <div class="nav flex-column mt-3">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Dashboard Utama
                </a>

                <div class="px-3 pt-3 pb-1 text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Katalog & Stok</div>
                <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.index') || request()->routeIs('admin.products.create') || request()->routeIs('admin.products.edit') ? 'active' : '' }}">
                    <i class="fas fa-apple-alt"></i> Kelola Buah & Harga
                </a>
                <a href="{{ route('admin.products.stock-history') }}" class="nav-link {{ request()->routeIs('admin.products.stock-history') ? 'active' : '' }}">
                    <i class="fas fa-history"></i> Riwayat & Jejak Stok
                </a>
                <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fas fa-folder"></i> Kategori Buah
                </a>

                <div class="px-3 pt-3 pb-1 text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Promosi & Area</div>
                <a href="{{ route('admin.promos.index') }}" class="nav-link {{ request()->routeIs('admin.promos.*') ? 'active' : '' }}">
                    <i class="fas fa-percent"></i> Promo & Diskon
                </a>
                <a href="{{ route('admin.areas.index') }}" class="nav-link {{ request()->routeIs('admin.areas.*') ? 'active' : '' }}">
                    <i class="fas fa-map-marked-alt"></i> Area Antar & Ongkir
                </a>

                <div class="px-3 pt-3 pb-1 text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Pengguna & Transaksi</div>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users-cog"></i> Akun Kasir & Pelanggan
                </a>
                <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i> Semua Transaksi
                </a>

                <div class="px-3 pt-3 pb-1 text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Laporan</div>
                <a href="{{ route('admin.reports.sales') }}" class="nav-link {{ request()->routeIs('admin.reports.sales') ? 'active' : '' }}">
                    <i class="fas fa-file-invoice-dollar"></i> Laporan Penjualan
                </a>
            </div>
        </div>

        <div class="sidebar-footer p-3 border-top">
            <a href="{{ route('home') }}" class="nav-link text-primary mb-2">
                <i class="fas fa-globe"></i> Lihat Toko Web
            </a>
            @php
                $adminUser = Auth::user();
                $adminName = $adminUser->name ?? 'Pak Ridwan';
                $adminInitials = collect(explode(' ', trim($adminName)))
                    ->filter()
                    ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                    ->take(2)
                    ->implode('') ?: 'PR';
            @endphp
            <div class="d-flex align-items-center px-2 py-2">
                <div class="bg-success text-white fw-bold rounded-circle d-flex align-items-center justify-content-center me-2 flex-shrink-0" style="width: 38px; height: 38px;">
                    {{ $adminInitials }}
                </div>
                <div class="flex-grow-1 overflow-hidden me-2">
                    <h6 class="mb-0 text-truncate fw-bold text-dark" style="font-size: 0.85rem;">{{ $adminName }}</h6>
                    <small class="text-muted" style="font-size: 0.72rem;">Pemilik Toko</small>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-light text-danger rounded-circle p-2" title="Keluar">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    @php
        $adminStoreInfo = \App\Support\StoreInfo::all();
        $adminInstagram = $adminStoreInfo['instagram'] ?? '@rdwbuahsegar2';
        $adminInstagramUrl = \App\Support\StoreInfo::instagramUrl($adminInstagram);
    @endphp
    <div class="main-content">
        <!-- Print Header -->
        <div class="d-none d-print-block border-bottom pb-2 mb-3">
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <h4 class="fw-bold mb-0">Toko Buah Pak Ridwan</h4>
                    <div class="text-muted small">@yield('page_title', 'Laporan Toko Buah') &bull; Instagram: {{ $adminInstagram }}</div>
                </div>
                <div class="text-end small text-muted">
                    Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB
                </div>
            </div>
        </div>

        <!-- Topbar -->
        <div class="topbar d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-light border rounded-3 d-lg-none" id="adminSidebarToggle" aria-label="Buka Menu">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h4 class="fw-bold text-dark mb-0">@yield('page_title', 'Dashboard Pemilik Toko')</h4>
                    <small class="text-muted">{{ now()->translatedFormat('l, d F Y') }}</small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ $adminInstagramUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-light rounded-pill px-3 py-2 border d-none d-sm-inline-flex align-items-center" title="Instagram Resmi Toko">
                    <i class="fab fa-instagram text-danger me-2"></i>{{ $adminInstagram }}
                </a>
                <a href="{{ route('profile') }}" class="btn btn-light rounded-pill px-3 py-2 border">
                    <i class="fas fa-user-circle me-1"></i> Profil
                </a>
            </div>
        </div>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm d-flex align-items-center" role="alert">
                <i class="fas fa-check-circle fa-lg me-3 text-success"></i>
                <div class="flex-grow-1">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm d-flex align-items-center" role="alert">
                <i class="fas fa-exclamation-circle fa-lg me-3 text-danger"></i>
                <div class="flex-grow-1">{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                <div class="fw-bold mb-1"><i class="fas fa-exclamation-triangle me-2"></i>Terjadi kesalahan input:</div>
                <ul class="mb-0 small">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Scripts -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            const toggleBtn = document.getElementById('adminSidebarToggle');
            const closeBtn = document.getElementById('adminSidebarClose');

            function closeSidebar() {
                sidebar?.classList.remove('show');
                backdrop?.classList.remove('show');
            }

            toggleBtn?.addEventListener('click', function () {
                sidebar?.classList.toggle('show');
                backdrop?.classList.toggle('show');
            });

            closeBtn?.addEventListener('click', closeSidebar);
            backdrop?.addEventListener('click', closeSidebar);
        })();
    </script>
    @yield('scripts')
</body>
</html>
