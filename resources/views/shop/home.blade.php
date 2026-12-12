@extends('layouts.shop')

@section('title', 'Toko Buah Pak Ridwan - Buah Segar Pilihan Setiap Hari')

@section('styles')
<style>
    /* Jarak hero Beranda agar sejajar kanan-kiri dan tidak berjarak jauh dari navbar */
    .hero-wrap {
        padding-top: 8px;
    }
    .hero-header {
        margin-top: 0 !important;
        padding-top: 2rem !important;
        padding-bottom: 2rem !important;
    }
    @media (max-width: 991.98px) {
        .hero-wrap {
            padding-top: 6px;
        }
        .hero-header {
            padding-top: 1.5rem !important;
            padding-bottom: 1.5rem !important;
        }
    }

    /* Ukuran pill kategori seragam */
    .fruite .tab-class .nav-pills .nav-item a {
        padding: 8px 18px !important;
        margin: 4px !important;
        white-space: nowrap;
        font-size: 0.92rem;
    }

    /* Bintang penilaian di form testimoni */
    .star-rating { direction: rtl; display: inline-flex; gap: 4px; }
    .star-rating input { position: absolute; opacity: 0; width: 1px; height: 1px; }
    .star-rating label { font-size: 2rem; color: #dee2e6; cursor: pointer; transition: color .15s; margin: 0; }
    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label { color: #ffb524; }
    .star-rating input:focus-visible + label { outline: 2px solid #81c408; border-radius: 4px; }

    /* Sembunyikan panah testimonial (carousel tetap jalan otomatis) */
    .testimonial-carousel .owl-nav { display: none !important; }
</style>
@endsection

@section('content')
<!-- Hero Start -->
<div class="container hero-wrap mb-4">
    <div class="hero-header rounded-4 px-4 px-lg-5 py-4 py-lg-5 shadow-sm">
        <div class="row g-4 align-items-center">
            <div class="col-md-12 col-lg-7">
                <h4 class="mb-3 text-secondary fw-bold text-uppercase" style="letter-spacing: 2px;">100% Buah Alami &amp; Segar</h4>
                <h1 class="mb-3 display-5 text-primary fw-extrabold">Buah Segar Pilihan Berkualitas Untuk Keluarga Sehat</h1>
                <p class="fs-6 text-muted mb-4">Nikmati kelezatan aneka ragam buah lokal dan impor pilihan di Pekanbaru. Dipetik segar, disortir higienis, dan diantar langsung ke depan pintu rumah Anda!</p>
                <div class="position-relative" style="max-width: 480px;">
                    <form action="{{ route('shop') }}" method="GET">
                        <input class="form-control border-2 border-secondary w-100 py-3 ps-4 pe-5 rounded-pill" type="text" name="q" placeholder="Cari buah kesukaan Anda...">
                        <button type="submit" class="btn btn-primary border-2 border-secondary py-3 px-4 position-absolute rounded-pill text-white h-100" style="top: 0; right: 0;">Cari Buah</button>
                    </form>
                </div>
            </div>
            <div class="col-md-12 col-lg-5">
                <div id="carouselId" class="carousel slide position-relative shadow-lg rounded-4 overflow-hidden" data-bs-ride="carousel">
                    <div class="carousel-inner" role="listbox">
                        <div class="carousel-item active rounded">
                            <img src="{{ asset('fruitables/img/hero-img-1.png') }}" class="img-fluid w-100 h-100 bg-secondary rounded" alt="First slide">
                            <a href="{{ route('shop') }}" class="btn px-4 py-2 text-white rounded bg-primary position-absolute top-50 start-50 translate-middle fw-bold">Buah Impor</a>
                        </div>
                        <div class="carousel-item rounded">
                            <img src="{{ asset('fruitables/img/hero-img-2.jpg') }}" class="img-fluid w-100 h-100 rounded" alt="Second slide">
                            <a href="{{ route('shop') }}" class="btn px-4 py-2 text-white rounded bg-primary position-absolute top-50 start-50 translate-middle fw-bold">Buah Lokal</a>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Hero End -->

<!-- Featurs Section Start -->
<div class="featurs py-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="featurs-item text-center rounded-4 bg-light p-4 shadow-sm h-100">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fas fa-car-side fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-center">
                        <h5 class="fw-bold">Pengantaran Cepat</h5>
                        <p class="mb-0 text-muted">Layanan antar langsung untuk seluruh wilayah Pekanbaru</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="featurs-item text-center rounded-4 bg-light p-4 shadow-sm h-100">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fas fa-user-shield fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-center">
                        <h5 class="fw-bold">Jaminan Segar 100%</h5>
                        <p class="mb-0 text-muted">Buah disortir ketat, manis, matang pas dan tanpa bahan pengawet</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="featurs-item text-center rounded-4 bg-light p-4 shadow-sm h-100">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fas fa-percent fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-center">
                        <h5 class="fw-bold">Promo Spesial</h5>
                        <p class="mb-0 text-muted">Dapatkan potongan diskon otomatis setiap beli dalam jumlah tertentu</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="featurs-item text-center rounded-4 bg-light p-4 shadow-sm h-100">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fas fa-phone-alt fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-center">
                        <h5 class="fw-bold">Pelayanan Ramah</h5>
                        <p class="mb-0 text-muted">Siap melayani pesanan online maupun datang langsung ke toko</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Featurs Section End -->

<!-- Fruits Shop Section Start -->
<div class="fruite py-4">
    <div class="container">
        <div class="tab-class text-center">
            <div class="row g-4 align-items-center mb-4">
                <div class="col-lg-4 text-start">
                    <h1 class="fw-bold text-dark mb-0">Koleksi Buah Pilihan</h1>
                    <p class="text-muted mb-0">Pilih buah segar favorit Anda hari ini</p>
                </div>
                <div class="col-lg-8 text-lg-end">
                    <ul class="nav nav-pills d-inline-flex flex-wrap justify-content-lg-end text-center mb-0">
                        <li class="nav-item">
                            <a class="d-flex bg-light rounded-pill active" data-bs-toggle="pill" href="#tab-all">
                                <span class="text-dark fw-bold">Semua Buah</span>
                            </a>
                        </li>
                        @foreach($kategoriList as $kat)
                        <li class="nav-item">
                            <a class="d-flex bg-light rounded-pill" data-bs-toggle="pill" href="#tab-kat-{{ $kat->id_kategori }}">
                                <span class="text-dark fw-bold">{{ $kat->nama_kategori }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="tab-content text-start">
                <!-- Tab Semua Buah -->
                <div id="tab-all" class="tab-pane fade show p-0 active">
                    <div class="row g-4">
                        @foreach($featuredProducts as $produk)
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="rounded position-relative fruite-item border border-secondary h-100 d-flex flex-column">
                                <div class="fruite-img position-relative overflow-hidden">
                                    <img src="{{ $produk->image_url }}" class="img-fluid w-100 rounded-top" alt="{{ $produk->nama_produk }}">
                                    
                                    {{-- Badge Stok --}}
                                    @if($produk->stok <= 0)
                                        <span class="badge bg-danger badge-stock"><i class="fas fa-times-circle me-1"></i> Habis</span>
                                    @else
                                        <span class="badge bg-success badge-stock"><i class="fas fa-check-circle me-1"></i> Stok {{ floatval($produk->stok) }} {{ $produk->satuan }}</span>
                                    @endif

                                    {{-- Badge Promo --}}
                                    @if($produk->active_promo)
                                        <span class="badge-promo">
                                            <i class="fas fa-tag me-1"></i> Diskon {{ floatval($produk->active_promo->persen_diskon) }}%
                                        </span>
                                    @endif
                                </div>
                                <div class="p-4 border-top-0 rounded-bottom d-flex flex-column flex-grow-1">
                                    <small class="text-secondary fw-bold text-uppercase">{{ $produk->kategori->nama_kategori ?? 'Buah Segar' }}</small>
                                    <h5 class="fw-bold text-dark mt-1 mb-2">{{ $produk->nama_produk }}</h5>
                                    <p class="text-muted small mb-3 text-truncate">{{ $produk->deskripsi ?: 'Buah segar kualitas nomor 1 dengan rasa manis alami.' }}</p>
                                    
                                    <div class="mt-auto">
                                        <p class="text-dark fs-5 fw-bold mb-3">Rp {{ number_format($produk->harga, 0, ',', '.') }} <span class="fs-6 text-muted font-monospace">/{{ $produk->satuan }}</span></p>
                                        <div class="d-grid">
                                            <a href="{{ route('shop.detail', $produk->id_produk) }}" class="btn border border-secondary rounded-pill px-3 text-primary">
                                                <i class="fa fa-shopping-bag me-2 text-primary"></i> Lihat Detail &amp; Beli
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Tab Per Kategori -->
                @foreach($kategoriList as $kat)
                <div id="tab-kat-{{ $kat->id_kategori }}" class="tab-pane fade show p-0">
                    <div class="row g-4">
                        @php
                            $katProducts = $featuredProducts->where('id_kategori', $kat->id_kategori);
                        @endphp
                        @forelse($katProducts as $produk)
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="rounded position-relative fruite-item border border-secondary h-100 d-flex flex-column">
                                <div class="fruite-img position-relative overflow-hidden">
                                    <img src="{{ $produk->image_url }}" class="img-fluid w-100 rounded-top" alt="{{ $produk->nama_produk }}">
                                    @if($produk->stok <= 0)
                                        <span class="badge bg-danger badge-stock"><i class="fas fa-times-circle me-1"></i> Habis</span>
                                    @else
                                        <span class="badge bg-success badge-stock"><i class="fas fa-check-circle me-1"></i> Stok {{ floatval($produk->stok) }} {{ $produk->satuan }}</span>
                                    @endif
                                    @if($produk->active_promo)
                                        <span class="badge-promo"><i class="fas fa-tag me-1"></i> Diskon {{ floatval($produk->active_promo->persen_diskon) }}%</span>
                                    @endif
                                </div>
                                <div class="p-4 border-top-0 rounded-bottom d-flex flex-column flex-grow-1">
                                    <small class="text-secondary fw-bold text-uppercase">{{ $kat->nama_kategori }}</small>
                                    <h5 class="fw-bold text-dark mt-1 mb-2">{{ $produk->nama_produk }}</h5>
                                    <p class="text-muted small mb-3 text-truncate">{{ $produk->deskripsi ?: 'Buah segar kualitas nomor 1 dengan rasa manis alami.' }}</p>
                                    <div class="mt-auto">
                                        <p class="text-dark fs-5 fw-bold mb-3">Rp {{ number_format($produk->harga, 0, ',', '.') }} <span class="fs-6 text-muted font-monospace">/{{ $produk->satuan }}</span></p>
                                        <div class="d-grid">
                                            <a href="{{ route('shop.detail', $produk->id_produk) }}" class="btn border border-secondary rounded-pill px-3 text-primary">
                                                <i class="fa fa-shopping-bag me-2 text-primary"></i> Lihat Detail &amp; Beli
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 py-5 text-center text-muted">
                            <i class="fas fa-box-open fa-3x mb-3 text-secondary"></i>
                            <p>Belum ada produk di kategori {{ $kat->nama_kategori }}.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-4 pt-2 text-center">
                <a href="{{ route('shop') }}" class="btn btn-primary rounded-pill px-5 py-3 fw-bold text-white shadow">
                    Lihat Semua Produk Buah Kami <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Fruits Shop Section End -->

<!-- Banner Promo Start -->
@if($activePromos->isNotEmpty())
<div class="container my-4">
    <div class="banner bg-secondary rounded-4 px-4 px-lg-5 py-4 shadow-sm">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <div>
                    <h2 class="text-white fw-bold mb-1">Promo Spesial Buah Segar</h2>
                    <p class="fs-5 text-dark mb-3">Diskon otomatis langsung di keranjang!</p>
                    <div class="bg-white p-3 rounded-4 shadow-sm mb-3">
                        @foreach($activePromos as $promo)
                        <div class="d-flex align-items-center {{ !$loop->last ? 'mb-2 pb-2 border-bottom' : '' }}">
                            <span class="badge bg-danger px-2 py-2 me-3 flex-shrink-0"><i class="fas fa-gift me-1"></i> Diskon {{ floatval($promo->persen_diskon) }}%</span>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">{{ $promo->nama_promo }}</h6>
                                <p class="mb-0 text-muted small">
                                    Berlaku untuk: <strong>{{ $promo->produk ? $promo->produk->nama_produk : 'Semua Buah' }}</strong> (Min. beli {{ floatval($promo->min_jumlah) }} {{ $promo->produk ? $promo->produk->satuan : 'kg/gram/item' }})
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <a href="{{ route('shop') }}" class="banner-btn btn border-2 border-white rounded-pill text-dark py-2 px-4 fw-bold">BELANJA PROMO SEKARANG</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="position-relative text-center">
                    <img src="{{ asset('fruitables/img/baner-1.png') }}" class="img-fluid rounded mx-auto" style="max-height: 250px; object-fit: contain;" alt="Promo Buah">
                    <div class="d-flex align-items-center justify-content-center bg-white rounded-circle position-absolute shadow-sm" style="width: 105px; height: 105px; top: 0; left: 0;">
                        <span style="font-size: 42px; line-height: 1;" class="text-danger fw-bold me-1">%</span>
                        <div class="d-flex flex-column text-start lh-sm">
                            <span class="small mb-0 text-dark fw-bold">Hemat</span>
                            <span class="small text-muted mb-0">Hingga {{ floatval($activePromos->max('persen_diskon')) }}%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
<!-- Banner Promo End -->

<!-- Testimonial Section Start -->
@php
    $testimonials = \App\Models\Testimoni::where('tampil', true)->latest()->take(10)->get();
    $isCustomer   = Auth::check() && Auth::user()->isCustomer() && Auth::user()->pelanggan;
    $myTesti      = $isCustomer
        ? \App\Models\Testimoni::where('id_pelanggan', Auth::user()->pelanggan->id_pelanggan)->first()
        : null;
    $warnaAvatar  = ['bg-secondary', 'bg-primary', 'bg-success'];
@endphp

<div class="testimonial py-4" id="testimoni">
    <div class="container">
        <div class="testimonial-header text-center">
            <h4 class="text-primary fw-bold text-uppercase" style="letter-spacing: 2px;">Testimonial Pelanggan</h4>
            <h1 class="display-5 mb-4 text-dark fw-bold">Apa Kata Pelanggan Toko Pak Ridwan?</h1>

            {{-- Tombol tulis testimoni --}}
            <div class="mb-5">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-5 py-3 fw-bold text-white shadow">
                        Masuk untuk Menulis Testimoni <i class="fas fa-sign-in-alt ms-1"></i>
                    </a>
                @else
                    @if($isCustomer)
                        <button type="button" class="btn btn-primary rounded-pill px-5 py-3 fw-bold text-white shadow"
                                data-bs-toggle="modal" data-bs-target="#testimoniModal">
                            {{ $myTesti ? 'Ubah Testimoni Saya' : 'Tulis Testimoni' }} <i class="fas fa-edit ms-1"></i>
                        </button>
                    @endif
                @endguest
            </div>
        </div>

        @if($testimonials->isEmpty())
            <div class="text-center py-5 bg-light rounded-4 border">
                <i class="fas fa-comments fa-3x text-secondary mb-3"></i>
                <p class="text-muted mb-0">Belum ada testimoni. Jadilah yang pertama berbagi pengalaman belanja Anda!</p>
            </div>
        @else
            <div class="owl-carousel testimonial-carousel">
                @foreach($testimonials as $t)
                    @php
                        $inisial = \Illuminate\Support\Str::of($t->nama_tampil)->explode(' ')->filter()->take(2)
                            ->map(fn($w) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($w, 0, 1)))
                            ->implode('');
                    @endphp
                    <div class="testimonial-item img-border-radius bg-light rounded p-4 shadow-sm">
                        <div class="position-relative">
                            <i class="fa fa-quote-right fa-2x text-secondary position-absolute" style="bottom: 30px; right: 0;"></i>
                            <div class="mb-4 pb-4 border-bottom border-secondary">
                                <p class="mb-0">"{{ $t->isi }}"</p>
                            </div>
                            <div class="d-flex align-items-center flex-nowrap">
                                <div class="{{ $warnaAvatar[$loop->index % 3] }} rounded-circle d-flex align-items-center justify-content-center text-white fw-bold me-3"
                                     style="width: 60px; height: 60px; font-size: 1.3rem;">
                                    {{ $inisial }}
                                </div>
                                <div class="ms-1">
                                    <h5 class="m-0 pb-1-text fw-bold">{{ $t->nama_tampil }}</h5>
                                    <p class="m-0 text-muted small">Pelanggan - {{ $t->created_at->translatedFormat('d M Y') }}</p>
                                    <div class="d-flex pe-5 small">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star" style="color: {{ $i <= $t->rating ? '#ffb524' : '#dee2e6' }};"></i>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
<!-- Testimonial Section End -->

{{-- Modal form testimoni (hanya untuk pelanggan yang login) --}}
@if($isCustomer)
<div class="modal fade" id="testimoniModal" tabindex="-1" aria-labelledby="testimoniModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('testimoni.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="testimoniModalLabel">
                        {{ $myTesti ? 'Ubah Testimoni Anda' : 'Tulis Testimoni Anda' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    @if($errors->has('rating') || $errors->has('isi'))
                        <div class="alert alert-danger small py-2">
                            @foreach(['rating', 'isi'] as $field)
                                @error($field) <div>{{ $message }}</div> @enderror
                            @endforeach
                        </div>
                    @endif

                    <label class="form-label fw-bold">Beri penilaian</label>
                    <div class="star-rating mb-3">
                        @php $nilai = old('rating', $myTesti->rating ?? 0); @endphp
                        @for($i = 5; $i >= 1; $i--)
                            <input type="radio" name="rating" id="bintang-{{ $i }}" value="{{ $i }}" {{ (int) $nilai === $i ? 'checked' : '' }} required>
                            <label for="bintang-{{ $i }}" title="{{ $i }} bintang"><i class="fas fa-star"></i></label>
                        @endfor
                    </div>

                    <label for="isi-testimoni" class="form-label fw-bold">Pengalaman belanja Anda</label>
                    <textarea name="isi" id="isi-testimoni" rows="4" maxlength="300" class="form-control"
                              placeholder="Ceritakan kualitas buah, pelayanan, atau pengantarannya..." required>{{ old('isi', $myTesti->isi ?? '') }}</textarea>
                    <div class="text-end text-muted small mt-1"><span id="hitung-karakter">0</span>/300</div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 text-white fw-bold">
                        <i class="fas fa-paper-plane me-1"></i> Kirim
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Penghitung karakter di form testimoni
    var teks = document.getElementById('isi-testimoni');
    var hitung = document.getElementById('hitung-karakter');
    if (teks && hitung) {
        var update = function () { hitung.textContent = teks.value.length; };
        teks.addEventListener('input', update);
        update();
    }

    // Buka kembali popup jika validasi gagal
    @if($errors->has('rating') || $errors->has('isi'))
        var modalEl = document.getElementById('testimoniModal');
        if (modalEl) { new bootstrap.Modal(modalEl).show(); }
    @endif
});
</script>
@endsection