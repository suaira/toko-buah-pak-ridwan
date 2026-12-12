<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Toko Buah Pak Ridwan - Buah Segar Pilihan Terbaik')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Toko Buah Pak Ridwan, Buah Segar Pekanbaru, Toko Buah Segar" name="keywords">
    <meta
        content="Toko Buah Pak Ridwan menyediakan buah lokal dan impor berkualitas, segar setiap hari dengan harga bersahabat dan layanan antar ke rumah."
        name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('fruitables/lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('fruitables/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Bootstrap Stylesheet -->
    <link href="{{ asset('fruitables/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('fruitables/css/style.css') }}" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', 'Open Sans', sans-serif;
        }

        .navbar-brand h1 {
            font-family: 'Raleway', sans-serif;
            font-weight: 800;
        }

        .badge-promo {
            background: linear-gradient(135deg, #ff4757, #ff6b81);
            color: #fff;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            position: absolute;
            top: 15px;
            right: 15px;
            box-shadow: 0 4px 10px rgba(255, 71, 87, 0.3);
            z-index: 2;
        }

        .badge-stock {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 2;
        }

        .fruite-item {
            border-radius: 18px;
            overflow: hidden;
            transition: all 0.3s ease-in-out;
            background: #ffffff;
        }

        .fruite-item:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
        }

        .fruite-img img {
            transition: transform 0.4s ease;
            height: 220px;
            object-fit: cover;
            width: 100%;
        }

        .fruite-item:hover .fruite-img img {
            transform: scale(1.06);
        }

        .hero-header {
            background: linear-gradient(rgba(244, 246, 248, 0.9), rgba(244, 246, 248, 0.9)), url("{{ asset('fruitables/img/hero-img.jpg') }}");
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .single-page-header {
            
            padding: 100px 0 60px 0;
        }

        .btn-primary {
            background-color: #81c408 !important;
            border-color: #81c408 !important;
            color: #ffffff !important;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #6da706 !important;
            border-color: #6da706 !important;
        }

        .text-primary {
            color: #81c408 !important;
        }

        .bg-primary {
            background-color: #81c408 !important;
        }

        .border-primary {
            border-color: #81c408 !important;
        }
        main {
            padding-top: 126px;
        }
        @media (max-width: 991.98px) {
            main {
                padding-top: 78px;
            }
        }
        .fixed-top .navbar {
            height: auto !important;
            min-height: 68px;
            padding-top: 8px !important;
            padding-bottom: 8px !important;
        }
        .fixed-top .navbar-brand h1 {
            font-size: clamp(1.55rem, 2.2vw, 2.05rem);
            line-height: 1.1;
        }
        /* Lebar penuh sejajar kanan-kiri agar tidak mengumpul di tengah layar lebar */
        .fixed-top .container,
        main .container,
        body > .container {
            max-width: 100% !important;
            width: 100% !important;
            padding-left: clamp(16px, 2.2vw, 32px) !important;
            padding-right: clamp(16px, 2.2vw, 32px) !important;
        }
        main > .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        .navbar .navbar-nav {
            gap: 4px;
            align-items: center;
        }
        .navbar .navbar-nav .nav-link {
            padding: 8px 15px !important;
            font-size: 15px !important;
            font-weight: 500 !important;
            line-height: 1.4 !important;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
        }
        .topbar {
            padding: 8px 22px !important;
            border-radius: 50px !important;
        }
        .topbar .top-info,
        .topbar .top-link {
            line-height: 1.4 !important;
            letter-spacing: 0.2px !important;
            font-size: 13px !important;
        }
        .topbar .top-info {
            min-width: 0;
            gap: 14px;
            flex-wrap: nowrap;
        }
        .topbar .top-info-address {
            max-width: clamp(200px, 28vw, 430px);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            display: inline-block;
            vertical-align: middle;
        }
        .topbar .top-info-item,
        .topbar .top-link {
            white-space: nowrap;
            flex-shrink: 0;
        }
        .footer .footer-item .btn-link {
            line-height: 28px !important;
            font-size: 0.9rem;
        }
        .footer .footer-item p {
            line-height: 1.6 !important;
            font-size: 0.88rem;
        }
    </style>

    @yield('styles')
</head>

<body>
    @php
        $shopStoreInfo = \App\Support\StoreInfo::all();
        $shopWhatsappUrl = \App\Support\StoreInfo::whatsappUrl($shopStoreInfo['telepon']);
        $shopInstagram = $shopStoreInfo['instagram'] ?? '@rdwbuahsegar2';
        $shopInstagramUrl = \App\Support\StoreInfo::instagramUrl($shopInstagram);
    @endphp

    <!-- Spinner Start -->
    <div id="spinner"
        class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <div class="container-fluid fixed-top px-0">

        <!-- Topbar -->
        <div class="container d-none d-lg-block pt-2 topbar-wrap">
            <div class="topbar bg-primary">
                <div class="d-flex justify-content-between align-items-center gap-3">
                    <div class="top-info ps-1">
                        <small class="text-white top-info-address" title="{{ $shopStoreInfo['alamat'] }}"><i class="fas fa-map-marker-alt me-1 text-secondary"></i> {{ $shopStoreInfo['alamat'] }}</small>
                        <small class="text-white top-info-item"><i class="fas fa-phone-alt me-1 text-secondary"></i> {{ $shopStoreInfo['telepon'] }}</small>
                        <small class="text-white top-info-item"><i class="fas fa-clock me-1 text-secondary"></i> {{ $shopStoreInfo['jam_operasional'] }}</small>
                        <a href="{{ $shopInstagramUrl }}" target="_blank" rel="noopener noreferrer" class="text-white top-info-item text-decoration-none" title="Instagram Toko">
                            <small class="text-white"><i class="fab fa-instagram me-1 text-secondary"></i> {{ $shopInstagram }}</small>
                        </a>
                    </div>
                    <div class="top-link pe-1">
                        @auth
                            <span class="text-white">Halo, <strong>{{ Auth::user()->name }}</strong> ({{ strtoupper(Auth::user()->role) }})</span>
                        @else
                            <a href="{{ route('login') }}" class="text-white">
                                <small class="text-white mx-2">
                                    <i class="fas fa-sign-in-alt me-1"></i> Masuk
                                </small>
                            </a>

                            |

                            <a href="{{ route('register') }}" class="text-white">
                                <small class="text-white mx-2">
                                    <i class="fas fa-user-plus me-1"></i> Daftar
                                </small>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Navbar -->
        <div class="container">
            <nav class="navbar navbar-light bg-white navbar-expand-xl px-0">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="navbar-brand">
                    <h1 class="text-primary display-6 mb-0">
                        <i class="fas fa-apple-alt text-secondary me-2"></i>Pak Ridwan
                    </h1>

                    <small class="text-muted d-block" style="font-size: 0.72rem; letter-spacing: 1px;">
                        TOKO BUAH SEGAR & ALAMI
                    </small>
                </a>

                <!-- Mobile Toggle -->
                <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars text-primary"></span>
                </button>

                <!-- Navigation Menu -->
                <div class="collapse navbar-collapse bg-white" id="navbarCollapse">

                    <div class="navbar-nav mx-auto">
                        <a href="{{ route('home') }}" class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                        <a href="{{ route('shop') }}" class="nav-item nav-link {{ request()->routeIs('shop*') ? 'active' : '' }}">Katalog Buah</a>
                        <a href="{{ route('contact') }}" class="nav-item nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Tentang & Kontak</a>
                        
                        @auth
                            @if(Auth::user()->isCustomer())
                                <a href="{{ route('orders.my') }}" class="nav-item nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">Pesanan Saya</a>
                            @elseif(Auth::user()->isKasir())
                                <a href="{{ route('kasir.dashboard') }}" class="nav-item nav-link text-warning">Panel Kasir <i class="fas fa-external-link-alt ms-1"></i></a>
                            @elseif(Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="nav-item nav-link text-success">Panel Admin <i class="fas fa-external-link-alt ms-1"></i></a>
                            @endif
                        @endauth
                    </div>
                    @php
                        $hideCart = request()->routeIs('profile') || request()->routeIs('contact');
                        $canUseCart = (!Auth::check() || Auth::user()->isCustomer()) && !$hideCart;
                    @endphp

                    @if($canUseCart)
                        <div class="d-flex m-3 me-0 align-items-center">
                            @php
                                $cartCount = 0;
                                if (Auth::check() && Auth::user()->isCustomer() && Auth::user()->pelanggan) {
                                    $cartCount = \App\Models\Keranjang::where('id_pelanggan', Auth::user()->pelanggan->id_pelanggan)->count();
                                }
                            @endphp
                            <a href="{{ route('cart') }}" class="position-relative me-4 my-auto" title="Keranjang Belanja">
                                <i class="fa fa-shopping-bag fa-2x text-primary"></i>
                                <span class="position-absolute bg-secondary rounded-circle d-flex align-items-center justify-content-center text-dark px-1" style="top: -5px; left: 15px; height: 20px; min-width: 20px;">
                                    {{ $cartCount }}
                                </span>
                            </a>
                        </div>
                    @endif

                    <!-- Account Menu -->
                    <div class="d-flex m-3 me-0 align-items-center">

                        @auth
                            <div class="dropdown my-auto">

                                <a href="#" class="dropdown-toggle text-dark fw-bold d-flex align-items-center"
                                    data-bs-toggle="dropdown">

                                    <i class="fas fa-user-circle fa-2x text-primary me-2"></i>

                                    <span>{{ Str::limit(Auth::user()->name, 12) }}</span>
                                </a>

                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">

                                    <li>
                                        <h6 class="dropdown-header text-uppercase text-muted" style="font-size: 0.75rem;">
                                            Akun: {{ Auth::user()->role }}
                                        </h6>
                                    </li>

                                    <li>
                                        <a class="dropdown-item" href="{{ route('profile') }}">
                                            <i class="fas fa-user-edit me-2 text-primary"></i>
                                            Profil Saya
                                        </a>
                                    </li>

                                    @if(Auth::user()->isCustomer())
                                        <li>
                                            <a class="dropdown-item" href="{{ route('orders.my') }}">
                                                <i class="fas fa-box me-2 text-primary"></i>
                                                Pesanan Saya
                                            </a>
                                        </li>

                                    @elseif(Auth::user()->isKasir())
                                        <li>
                                            <a class="dropdown-item text-primary fw-bold" href="{{ route('kasir.dashboard') }}">
                                                <i class="fas fa-cash-register me-2"></i>
                                                Panel Kasir
                                            </a>
                                        </li>

                                    @elseif(Auth::user()->isAdmin())
                                        <li>
                                            <a class="dropdown-item text-success fw-bold" href="{{ route('admin.dashboard') }}">
                                                <i class="fas fa-shield-alt me-2"></i>
                                                Panel Admin
                                            </a>
                                        </li>
                                    @endif

                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>

                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf

                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-sign-out-alt me-2"></i>
                                                Keluar
                                            </button>
                                        </form>
                                    </li>

                                </ul>
                            </div>

                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill px-3 py-1 my-auto">
                                <i class="fas fa-user me-1"></i>
                                Masuk
                            </a>
                        @endauth

                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->


    <!-- Main Content -->
    <main>
        @if(session('success') || session('error') || session('info'))
        <div class="container pt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3 d-flex align-items-center mb-2"
                    role="alert">
                    <i class="fas fa-check-circle fa-lg me-3 text-success"></i>
                    <div class="flex-grow-1">{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-3 d-flex align-items-center mb-2"
                    role="alert">
                    <i class="fas fa-exclamation-circle fa-lg me-3 text-danger"></i>
                    <div class="flex-grow-1">{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show shadow-sm rounded-3 d-flex align-items-center mb-2"
                    role="alert">
                    <i class="fas fa-info-circle fa-lg me-3 text-info"></i>
                    <div class="flex-grow-1">{{ session('info') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
        @endif

        @yield('content')
    </main>


    <!-- Footer Start -->
    <div class="container mt-4 mb-3">
        <div class="bg-dark text-white-50 footer rounded-4 overflow-hidden shadow-sm">
            <div class="px-4 px-lg-5 py-4">
                <div class="pb-3 mb-3" style="border-bottom: 1px solid rgba(226, 175, 24, 0.4);">
                    <div class="row g-3 align-items-center">
                        <div class="col-lg-4">
                            <a href="{{ route('home') }}">
                                <h4 class="text-primary fw-bold mb-0">Toko Buah Pak Ridwan</h4>
                                <small class="text-secondary">100% Buah Segar Berkualitas</small>
                            </a>
                        </div>
                        <div class="col-lg-5">
                            <p class="mb-0 text-light small">
                                Belanja buah segar harian, parcel sehat, buah lokal &amp; impor langsung ke rumah Anda di wilayah Pekanbaru!
                            </p>
                        </div>
                        <div class="col-lg-3 text-lg-end">
                            <div class="d-flex justify-content-lg-end">
                                <a class="btn btn-outline-secondary me-2 btn-sm-square rounded-circle" href="{{ $shopWhatsappUrl }}" target="_blank" title="WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <a class="btn btn-outline-secondary me-2 btn-sm-square rounded-circle" href="#">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a class="btn btn-outline-secondary btn-sm-square rounded-circle" href="{{ $shopInstagramUrl }}" target="_blank" rel="noopener noreferrer" title="Instagram {{ $shopInstagram }}">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- About -->
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-item">
                            <h5 class="text-light mb-2">Tentang Kami</h5>
                            <p class="mb-3">{{ \Illuminate\Support\Str::limit($shopStoreInfo['tentang_toko'], 140) }}</p>
                            <a href="{{ route('shop') }}" class="btn btn-sm border-secondary py-2 px-4 rounded-pill text-primary">
                                Mulai Belanja
                            </a>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="col-lg-4 col-md-6">
                        <div class="d-flex flex-column text-start footer-item">
                            <h5 class="text-light mb-2">Menu Cepat</h5>
                            <a class="btn-link" href="{{ route('home') }}">Beranda</a>
                            <a class="btn-link" href="{{ route('shop') }}">Katalog Buah Lengkap</a>
                            @if(!Auth::check() || Auth::user()->isCustomer())
                                <a class="btn-link" href="{{ route('cart') }}">Keranjang Belanja</a>
                            @endif
                            <a class="btn-link" href="{{ route('contact') }}">Hubungi Toko</a>
                            @auth
                                @if(Auth::user()->isCustomer())
                                    <a class="btn-link" href="{{ route('orders.my') }}">Pesanan Saya</a>
                                @elseif(Auth::user()->isAdmin())
                                    <a class="btn-link" href="{{ route('admin.dashboard') }}">Panel Admin</a>
                                @elseif(Auth::user()->isKasir())
                                    <a class="btn-link" href="{{ route('kasir.dashboard') }}">Panel Kasir</a>
                                @endif
                            @else
                                <a class="btn-link" href="{{ route('login') }}">Login Akun</a>
                                <a class="btn-link" href="{{ route('register') }}">Registrasi Pelanggan</a>
                            @endauth
                        </div>
                    </div>

                    <!-- Contact -->
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-item">
                            <h5 class="text-light mb-2">Kontak Toko</h5>
                            <p class="mb-2"><i class="fas fa-map-marker-alt me-2 text-primary"></i> {{ $shopStoreInfo['alamat'] }}</p>
                            <p class="mb-2"><i class="fas fa-envelope me-2 text-primary"></i> {{ $shopStoreInfo['email'] }}</p>
                            <p class="mb-2"><i class="fas fa-phone-alt me-2 text-primary"></i> {{ $shopStoreInfo['telepon'] }}</p>
                            <p class="mb-2"><i class="fab fa-instagram me-2 text-primary"></i> <a href="{{ $shopInstagramUrl }}" target="_blank" rel="noopener noreferrer" class="text-white-50">{{ $shopInstagram }}</a></p>
                            <p class="mb-0"><i class="fas fa-clock me-2 text-primary"></i> {{ $shopStoreInfo['jam_operasional'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Copyright Start -->
            <div class="copyright bg-dark px-4 px-lg-5 py-3" style="border-top: 1px solid rgba(255, 255, 255, 0.1);">
                <div class="row align-items-center small">
                    <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                        <span class="text-light">
                            <a href="{{ route('home') }}" class="text-white fw-bold">
                                <i class="fas fa-copyright text-light me-1"></i>
                                Toko Buah Pak Ridwan
                            </a>, All rights reserved.
                        </span>
                    </div>
                    <div class="col-md-6 text-center text-md-end text-white-50">
                        Projek Bengkel Pemrograman Framework 1 - Kelompok 3 (Puti Salwa, Syafiqah Zahra, Zulfika Madinatul Ilmi)
                    </div>
                </div>
            </div>
            <!-- Copyright End -->
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary border-3 border-primary rounded-circle back-to-top">
        <i class="fa fa-arrow-up"></i>
    </a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('fruitables/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('fruitables/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('fruitables/lib/lightbox/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('fruitables/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('fruitables/js/main.js') }}"></script>

    @yield('scripts')

</body>

</html>