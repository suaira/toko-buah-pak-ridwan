@extends('layouts.admin')

@section('title', 'Promo & Diskon - Panel Pemilik')
@section('page_title', 'Kelola Promo & Diskon Buatan Owner')

@section('content')
<div class="row g-4">
    <!-- Form Buat Promo Baru -->
    <div class="col-lg-4">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div class="d-flex align-items-center gap-3">
                    <span class="icon-box icon-green"><i class="fas fa-plus"></i></span>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Buat Promo Baru</h5>
                        <small class="text-muted">Atur diskon khusus atau global</small>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <form action="{{ route('admin.promos.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Nama Promo <sup>*</sup></label>
                        <input type="text" name="nama_promo" class="form-control" placeholder="Contoh: Diskon Beli 3 kg Apel" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Buah yang Diberi Diskon</label>
                        <select name="id_produk" class="form-select">
                            <option value="">-- Berlaku untuk Semua Buah (Global) --</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id_produk }}">{{ $p->nama_produk }} ({{ $p->satuan }})</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Kosongkan jika berlaku untuk semua jenis buah di toko.</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase text-muted">Diskon (%) <sup>*</sup></label>
                            <input type="number" step="0.1" name="persen_diskon" class="form-control" placeholder="10.0" min="0.1" max="100" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase text-muted">Min. Beli <sup>*</sup></label>
                            <input type="number" step="any" name="min_jumlah" class="form-control" placeholder="3 (atau 500 utk gram)" min="0" value="0" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase text-muted">Tanggal Mulai <sup>*</sup></label>
                            <input type="date" name="tanggal_mulai" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase text-muted">Tanggal Selesai <sup>*</sup></label>
                            <input type="date" name="tanggal_selesai" class="form-control" value="{{ date('Y-m-d', strtotime('+30 days')) }}" required>
                        </div>
                    </div>

                    <div class="mb-4 p-3 rounded-3 bg-light border">
                        <div class="form-check mb-0">
                            <input type="checkbox" name="aktif" value="1" class="form-check-input" id="checkPromoAktif" checked>
                            <label class="form-check-label fw-bold text-dark" for="checkPromoAktif">Aktifkan jadwal promo ini</label>
                            <small class="d-block text-muted">Jika tanggal mulai diatur untuk hari mendatang, status otomatis menjadi <strong>Segera</strong>.</small>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary rounded-pill w-100 py-2 fw-bold text-white shadow-sm">
                        <i class="fas fa-save me-1"></i> Simpan &amp; Pasang Promo
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Promo -->
    <div class="col-lg-8">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div class="d-flex align-items-center gap-3">
                    <span class="icon-box icon-amber"><i class="fas fa-tags"></i></span>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Daftar Promo Diskon Aktif &amp; Riwayat</h5>
                        <small class="text-muted">Diskon otomatis terpasang saat pelanggan checkout</small>
                    </div>
                </div>
                <span class="badge-soft badge-soft-primary">Total: {{ $promos->total() }} Promo</span>
            </div>

            <div class="table-responsive">
                <table class="table admin-table align-middle text-center">
                    <thead>
                        <tr>
                            <th class="text-start ps-4">Nama Promo</th>
                            <th>Target Buah</th>
                            <th>Diskon</th>
                            <th>Min. Beli</th>
                            <th>Periode Promo</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($promos as $promo)
                        <tr>
                            <td class="text-start ps-4 fw-bold text-dark">
                                {{ $promo->nama_promo }}
                            </td>
                            <td>
                                @if($promo->produk)
                                    <span class="badge-soft badge-soft-secondary">{{ $promo->produk->nama_produk }}</span>
                                @else
                                    <span class="badge-soft badge-soft-info">Semua Buah</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-danger fw-bold">{{ floatval($promo->persen_diskon) }}%</span>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">{{ floatval($promo->min_jumlah) }} {{ $promo->produk ? $promo->produk->satuan : 'item' }}</span>
                            </td>
                            <td class="text-muted small">
                                {{ $promo->tanggal_mulai->format('d/m/y') }} s/d {{ $promo->tanggal_selesai->format('d/m/y') }}
                            </td>
                            <td>
                                @php
                                    $today = now()->toDateString();
                                    $startDate = $promo->tanggal_mulai ? $promo->tanggal_mulai->toDateString() : $today;
                                    $endDate = $promo->tanggal_selesai ? $promo->tanggal_selesai->toDateString() : $today;
                                @endphp
                                @if(!$promo->aktif)
                                    <span class="badge-soft badge-soft-secondary">Nonaktif</span>
                                @elseif($startDate > $today)
                                    <span class="badge-soft badge-soft-warning"><i class="fas fa-clock"></i> Segera</span>
                                @elseif($endDate < $today)
                                    <span class="badge-soft badge-soft-secondary">Berakhir</span>
                                @else
                                    <span class="badge-soft badge-soft-success"><i class="fas fa-check-circle"></i> Aktif</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-action-icon" data-bs-toggle="modal" data-bs-target="#modalEditPromo{{ $promo->id_promo }}" title="Edit Promo">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ route('admin.promos.destroy', $promo->id_promo) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus promo ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-action-icon" title="Hapus Promo">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-5 text-muted">Belum ada promo diskon yang dibuat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($promos->hasPages())
                <div class="p-4 border-top pagination-wrap">
                    {{ $promos->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>

@foreach($promos as $promo)
<!-- Modal Edit Promo -->
<div class="modal fade" id="modalEditPromo{{ $promo->id_promo }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow text-start">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-edit text-primary me-2"></i>Edit Promo: {{ $promo->nama_promo }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.promos.update', $promo->id_promo) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Promo <sup>*</sup></label>
                        <input type="text" name="nama_promo" class="form-control" value="{{ $promo->nama_promo }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Buah yang Diberi Diskon</label>
                        <select name="id_produk" class="form-select">
                            <option value="">-- Berlaku untuk Semua Buah (Global) --</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id_produk }}" {{ $promo->id_produk == $p->id_produk ? 'selected' : '' }}>
                                    {{ $p->nama_produk }} ({{ $p->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Persen Diskon (%) <sup>*</sup></label>
                            <input type="number" step="0.1" name="persen_diskon" class="form-control" value="{{ floatval($promo->persen_diskon) }}" min="0.1" max="100" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Min. Jumlah Beli <sup>*</sup></label>
                            <input type="number" step="any" name="min_jumlah" class="form-control" value="{{ floatval($promo->min_jumlah) }}" min="0" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Mulai <sup>*</sup></label>
                            <input type="date" name="tanggal_mulai" class="form-control" value="{{ $promo->tanggal_mulai ? $promo->tanggal_mulai->format('Y-m-d') : '' }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Selesai <sup>*</sup></label>
                            <input type="date" name="tanggal_selesai" class="form-control" value="{{ $promo->tanggal_selesai ? $promo->tanggal_selesai->format('Y-m-d') : '' }}" required>
                        </div>
                    </div>

                    <div class="form-check">
                        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="editPromoAktif{{ $promo->id_promo }}" {{ $promo->aktif ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="editPromoAktif{{ $promo->id_promo }}">Aktifkan jadwal promo ini</label>
                        <small class="d-block text-muted">Status otomatis <strong>Segera</strong> bila tanggal mulai di masa mendatang.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 text-white fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
