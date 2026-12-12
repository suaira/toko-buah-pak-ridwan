@extends('layouts.shop')

@section('title', 'Tentang & Kontak - Toko Buah Pak Ridwan')

@section('styles')
<style>
    .store-info-panel {
        background: #ffffff;
        border: 1px solid #e6ecf2;
        border-radius: 22px;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.05);
    }
    .info-tile {
        background: #f8fafc;
        border: 1px solid #e8eef4;
        border-radius: 18px;
        padding: 1.5rem;
        height: 100%;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        position: relative;
    }
    .info-tile:hover {
        transform: translateY(-3px);
        background: #ffffff;
        border-color: rgba(129, 196, 8, 0.45);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
    }
    .info-tile-icon {
        width: 54px;
        height: 54px;
        border-radius: 15px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }
</style>
@endsection

@section('content')

<!-- Contact Start -->
<div class="container-fluid contact py-4">
    <div class="container py-2">
        <div class="p-4 p-lg-5 bg-light rounded-4 border shadow-sm">
            <div class="row g-4">
                <div class="col-12">
                    <div class="text-center mx-auto" style="max-width: 720px;">
                        <h1 class="text-primary fw-bold">{{ $storeInfo['judul_halaman'] }}</h1>
                        <p class="mb-2 text-muted">
                            {{ $storeInfo['deskripsi_singkat'] }}
                        </p>
                    </div>
                </div>

                <!-- Peta Lokasi -->
                <div class="col-12">
                    <div class="rounded-4 overflow-hidden border bg-white shadow-sm">
                        <iframe class="rounded w-100 d-block"
                            style="height: 380px;"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127672.24726265787!2d101.37896472097654!3d0.5335048128456227!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5ac0855555555%3A0x70529ef8a1db5b27!2sPoliteknik%20Caltex%20Riau!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>

                <!-- Informasi Toko Lengkap (Digabung & Diperbesar di Bawah Peta) -->
                <div class="col-12">
                    <div class="store-info-panel p-4 p-lg-5">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-4 mb-4 border-bottom">
                            <div class="d-flex align-items-center gap-3">
                                <div class="info-tile-icon" style="background: rgba(129, 196, 8, 0.16); color: #5a8f00;">
                                    <i class="fas fa-store-alt"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold text-dark mb-1">Informasi Resmi Toko</h3>
                                    <p class="mb-0 text-muted small">Alamat lengkap, kontak layanan pelanggan, dan jam operasional Toko Buah Pak Ridwan</p>
                                </div>
                            </div>

                            @if(Auth::check() && Auth::user()->isAdmin())
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" class="btn btn-primary rounded-pill px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalEditStoreInfo">
                                        <i class="fas fa-edit me-2"></i>Edit Info Utama
                                    </button>
                                    <button type="button" class="btn btn-outline-success rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAddStoreItem">
                                        <i class="fas fa-plus me-1"></i>Tambah Info
                                    </button>
                                </div>
                            @endif
                        </div>

                        <div class="row g-4">
                            <!-- Alamat Toko -->
                            <div class="col-md-6">
                                <div class="info-tile d-flex align-items-start gap-3">
                                    <div class="info-tile-icon" style="background: rgba(129, 196, 8, 0.16); color: #5a8f00;">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 0.72rem; letter-spacing: 0.8px;">Alamat Toko</span>
                                        <h5 class="fw-bold text-dark mb-1">Lokasi Outlet</h5>
                                        <p class="mb-0 text-muted">{{ $storeInfo['alamat'] }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Email Resmi -->
                            <div class="col-md-6">
                                <div class="info-tile d-flex align-items-start gap-3">
                                    <div class="info-tile-icon" style="background: rgba(14, 165, 233, 0.14); color: #0284c7;">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 0.72rem; letter-spacing: 0.8px;">Email Resmi</span>
                                        <h5 class="fw-bold text-dark mb-1">Korespondensi</h5>
                                        <p class="mb-0 text-muted">{{ $storeInfo['email'] }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Telepon / WhatsApp -->
                            <div class="col-md-6">
                                <div class="info-tile d-flex align-items-start gap-3">
                                    <div class="info-tile-icon" style="background: rgba(16, 185, 129, 0.14); color: #059669;">
                                        <i class="fas fa-phone-alt"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 0.72rem; letter-spacing: 0.8px;">Telepon / WhatsApp</span>
                                        <h5 class="fw-bold text-dark mb-1">{{ $storeInfo['telepon'] }}</h5>
                                        <p class="mb-0 text-muted">{{ $storeInfo['catatan_telepon'] ?? 'Layanan Cepat' }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Jam Operasional -->
                            <div class="col-md-6">
                                <div class="info-tile d-flex align-items-start gap-3">
                                    <div class="info-tile-icon" style="background: rgba(245, 158, 11, 0.16); color: #d97706;">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 0.72rem; letter-spacing: 0.8px;">Jam Operasional</span>
                                        <h5 class="fw-bold text-dark mb-1">Waktu Buka Toko</h5>
                                        <p class="mb-0 text-muted">{{ $storeInfo['jam_operasional'] }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Instagram Resmi -->
                            @php
                                $contactInstagram = $storeInfo['instagram'] ?? '@rdwbuahsegar2';
                                $contactInstagramUrl = \App\Support\StoreInfo::instagramUrl($contactInstagram);
                            @endphp
                            <div class="col-md-6">
                                <div class="info-tile d-flex align-items-start gap-3">
                                    <div class="info-tile-icon" style="background: rgba(236, 72, 153, 0.14); color: #db2777;">
                                        <i class="fab fa-instagram"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 0.72rem; letter-spacing: 0.8px;">Instagram Resmi</span>
                                        <h5 class="fw-bold text-dark mb-1">
                                            <a href="{{ $contactInstagramUrl }}" target="_blank" rel="noopener noreferrer" class="text-dark text-decoration-none">
                                                {{ $contactInstagram }}
                                            </a>
                                        </h5>
                                        <p class="mb-0 text-muted">Update stok buah segar, promo harian, &amp; info parsel</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Item Info Tambahan (Hasil Tambah/Edit/Hapus Owner) -->
                            @foreach($storeInfo['info_tambahan'] as $item)
                                <div class="col-md-6">
                                    <div class="info-tile d-flex align-items-start gap-3">
                                        <div class="info-tile-icon" style="background: rgba(139, 92, 246, 0.14); color: #7c3aed;">
                                            <i class="{{ $item['ikon'] ?? 'fas fa-info-circle' }}"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start gap-2">
                                                <div>
                                                    <span class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 0.72rem; letter-spacing: 0.8px;">Informasi Tambahan</span>
                                                    <h5 class="fw-bold text-dark mb-1">{{ $item['judul'] }}</h5>
                                                </div>
                                                @if(Auth::check() && Auth::user()->isAdmin())
                                                    <div class="d-flex gap-1">
                                                        <button type="button" class="btn btn-sm btn-light border rounded-pill px-2" data-bs-toggle="modal" data-bs-target="#modalEditItem{{ $item['id'] }}" title="Edit Info">
                                                            <i class="fas fa-pen text-primary"></i>
                                                        </button>
                                                        <form action="{{ route('admin.store-info.items.destroy', $item['id']) }}" method="POST" onsubmit="return confirm('Hapus info {{ $item['judul'] }}?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-light border rounded-pill px-2" title="Hapus Info">
                                                                <i class="fas fa-trash text-danger"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endif
                                            </div>
                                            <p class="mb-0 text-muted">{{ $item['isi'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-4 mt-4 border-top">
                            <div class="text-muted small">
                                <i class="fas fa-apple-alt text-primary me-2"></i>Kunjungi toko kami langsung atau pesan buah segar secara online kapan saja.
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('shop') }}" class="btn btn-primary rounded-pill px-4 py-2">
                                    <i class="fas fa-shopping-basket me-2"></i>Belanja Buah Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->

@if(Auth::check() && Auth::user()->isAdmin())
<!-- Modal Edit Info Utama Toko -->
<div class="modal fade" id="modalEditStoreInfo" tabindex="-1" aria-labelledby="modalEditStoreInfoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark" id="modalEditStoreInfoLabel">
                    <i class="fas fa-store text-primary me-2"></i>Edit Info Toko &amp; Jam Operasional
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.store-info.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger rounded-3 mb-3">
                            <ul class="mb-0 small">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jam Operasional <span class="text-danger">*</span></label>
                            <input type="text" name="jam_operasional" class="form-control" value="{{ old('jam_operasional', $storeInfo['jam_operasional']) }}" placeholder="Contoh: Senin - Minggu: 07.30 - 21.30 WIB" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Resmi <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $storeInfo['email']) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Telepon / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $storeInfo['telepon']) }}" placeholder="+62 812-3456-7890" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Keterangan Telepon</label>
                            <input type="text" name="catatan_telepon" class="form-control" value="{{ old('catatan_telepon', $storeInfo['catatan_telepon']) }}" placeholder="Layanan Cepat">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Instagram Toko</label>
                            <input type="text" name="instagram" class="form-control" value="{{ old('instagram', $storeInfo['instagram'] ?? '@rdwbuahsegar2') }}" placeholder="@rdwbuahsegar2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Alamat Toko <span class="text-danger">*</span></label>
                            <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $storeInfo['alamat']) }}" required>
                        </div>

                        <hr class="my-2">

                        <div class="col-12">
                            <label class="form-label fw-semibold">Judul Halaman <span class="text-danger">*</span></label>
                            <input type="text" name="judul_halaman" class="form-control" value="{{ old('judul_halaman', $storeInfo['judul_halaman']) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi Singkat <span class="text-danger">*</span></label>
                            <textarea name="deskripsi_singkat" class="form-control" rows="2" required>{{ old('deskripsi_singkat', $storeInfo['deskripsi_singkat']) }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Info Tambahan -->
<div class="modal fade" id="modalAddStoreItem" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark">
                    <i class="fas fa-plus-circle text-success me-2"></i>Tambah Info Toko Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.store-info.items.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Info <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Instagram Toko / Info Parsel" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Isi / Detail Info <span class="text-danger">*</span></label>
                        <textarea name="isi" class="form-control" rows="3" placeholder="Tulis detail informasi yang ingin ditampilkan..." required></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Pilih Ikon</label>
                        <select name="ikon" class="form-select">
                            <option value="fas fa-info-circle">Info Umum</option>
                            <option value="fas fa-store">Cabang / Toko</option>
                            <option value="fas fa-truck">Pengiriman</option>
                            <option value="fas fa-credit-card">Pembayaran</option>
                            <option value="fas fa-gift">Parsel / Promo</option>
                            <option value="fab fa-instagram">Instagram</option>
                            <option value="fab fa-facebook">Facebook</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-plus me-1"></i>Tambah Info
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Info Tambahan -->
@foreach($storeInfo['info_tambahan'] as $item)
<div class="modal fade" id="modalEditItem{{ $item['id'] }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark">
                    <i class="fas fa-edit text-primary me-2"></i>Edit Info: {{ $item['judul'] }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.store-info.items.update', $item['id']) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Info <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" value="{{ $item['judul'] }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Isi / Detail Info <span class="text-danger">*</span></label>
                        <textarea name="isi" class="form-control" rows="3" required>{{ $item['isi'] }}</textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Pilih Ikon</label>
                        <select name="ikon" class="form-select">
                            <option value="fas fa-info-circle" {{ ($item['ikon'] ?? '') == 'fas fa-info-circle' ? 'selected' : '' }}>Info Umum</option>
                            <option value="fas fa-store" {{ ($item['ikon'] ?? '') == 'fas fa-store' ? 'selected' : '' }}>Cabang / Toko</option>
                            <option value="fas fa-truck" {{ ($item['ikon'] ?? '') == 'fas fa-truck' ? 'selected' : '' }}>Pengiriman</option>
                            <option value="fas fa-credit-card" {{ ($item['ikon'] ?? '') == 'fas fa-credit-card' ? 'selected' : '' }}>Pembayaran</option>
                            <option value="fas fa-gift" {{ ($item['ikon'] ?? '') == 'fas fa-gift' ? 'selected' : '' }}>Parsel / Promo</option>
                            <option value="fab fa-instagram" {{ ($item['ikon'] ?? '') == 'fab fa-instagram' ? 'selected' : '' }}>Instagram</option>
                            <option value="fab fa-facebook" {{ ($item['ikon'] ?? '') == 'fab fa-facebook' ? 'selected' : '' }}>Facebook</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endif
@endsection

@if(Auth::check() && Auth::user()->isAdmin() && $errors->any())
@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('modalEditStoreInfo');
        if (modalEl && typeof bootstrap !== 'undefined') {
            new bootstrap.Modal(modalEl).show();
        }
    });
</script>
@endsection
@endif
