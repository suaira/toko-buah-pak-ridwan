@extends('layouts.admin')

@section('title', 'Kelola Buah & Stok - Panel Pemilik')
@section('page_title', 'Manajemen Produk Buah & Stok')

@section('content')
<!-- Ringkasan Produk & Stok -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card p-3 h-100">
            <div class="kpi-accent" style="background: linear-gradient(90deg, #81c408, #a3e635);"></div>
            <div class="d-flex align-items-center justify-content-between gap-3 pt-1">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block">Total Produk</span>
                    <h3 class="fw-bold text-dark mb-0">{{ $productStats['total'] }}</h3>
                </div>
                <div class="icon-box icon-green"><i class="fas fa-apple-alt"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card p-3 h-100">
            <div class="kpi-accent" style="background: linear-gradient(90deg, #10b981, #34d399);"></div>
            <div class="d-flex align-items-center justify-content-between gap-3 pt-1">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block">Aktif di Katalog</span>
                    <h3 class="fw-bold text-success mb-0">{{ $productStats['aktif'] }}</h3>
                </div>
                <div class="icon-box icon-emerald"><i class="fas fa-eye"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card p-3 h-100">
            <div class="kpi-accent" style="background: linear-gradient(90deg, #64748b, #94a3b8);"></div>
            <div class="d-flex align-items-center justify-content-between gap-3 pt-1">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block">Disembunyikan</span>
                    <h3 class="fw-bold text-secondary mb-0">{{ $productStats['nonaktif'] }}</h3>
                </div>
                <div class="icon-box" style="background: #f1f5f9; color: #475569;"><i class="fas fa-eye-slash"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card p-3 h-100">
            <div class="kpi-accent" style="background: linear-gradient(90deg, #ef4444, #f87171);"></div>
            <div class="d-flex align-items-center justify-content-between gap-3 pt-1">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block">Stok Habis</span>
                    <h3 class="fw-bold text-danger mb-0">{{ $productStats['habis'] }}</h3>
                </div>
                <div class="icon-box icon-rose"><i class="fas fa-exclamation-circle"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="admin-card mb-4">
    <div class="admin-card-header">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box icon-green"><i class="fas fa-boxes"></i></span>
            <div>
                <h5 class="fw-bold mb-0 text-dark">Katalog Buah &amp; Kontrol Stok</h5>
                <small class="text-muted">Produk yang tidak aktif / tidak terpakai dapat langsung dihapus dari tombol Hapus</small>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.products.stock-history') }}" class="btn btn-light border rounded-pill px-3 fw-semibold">
                <i class="fas fa-history text-muted me-1"></i> Jejak Riwayat Stok
            </a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary rounded-pill px-4 text-white fw-bold shadow-sm">
                <i class="fas fa-plus me-1"></i> Tambah Buah Baru
            </a>
        </div>
    </div>

    <div class="p-4 border-bottom" style="background-color: #fafcfe;">
        <form action="{{ route('admin.products.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 10px 0 0 10px; border-color: #dce3ec;">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" name="q" class="form-control border-start-0" style="border-radius: 0 10px 10px 0;" value="{{ request('q') }}" placeholder="Cari nama buah...">
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <select name="kategori" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ request('kategori') == $kat->id_kategori ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill px-4 text-white fw-semibold">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
                @if(request()->filled('q') || request()->filled('kategori'))
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light border rounded-pill px-3 fw-semibold">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table admin-table align-middle text-center">
            <thead>
                <tr>
                    <th class="text-start ps-4">Foto &amp; Nama Buah</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th class="text-end">Harga Jual</th>
                    <th class="text-center">Sisa Stok</th>
                    <th>Status Tampil</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                <tr>
                    <td class="text-start ps-4">
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ $p->image_url }}" class="rounded-3 border shadow-sm" style="width: 54px; height: 54px; object-fit: cover; flex-shrink: 0;" alt="{{ $p->nama_produk }}">
                            <div>
                                <div class="fw-bold text-dark">{{ $p->nama_produk }}</div>
                                <small class="text-muted">ID: #{{ $p->id_produk }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge-soft badge-soft-secondary">{{ $p->kategori->nama_kategori ?? '-' }}</span>
                    </td>
                    <td><span class="text-uppercase fw-bold text-muted small">{{ $p->satuan }}</span></td>
                    <td class="text-end fw-bold" style="color: #5a8f00;">
                        Rp {{ number_format($p->harga, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                        @if($p->is_habis)
                            <span class="badge-soft badge-soft-danger">
                                <i class="fas fa-times-circle"></i> Habis (0 {{ $p->satuan }})
                            </span>
                        @elseif($p->is_menipis)
                            <span class="badge-soft badge-soft-warning">
                                <i class="fas fa-exclamation-circle"></i> {{ floatval($p->stok) }} {{ $p->satuan }}
                            </span>
                        @else
                            <span class="badge-soft badge-soft-success">
                                <i class="fas fa-check-circle"></i> {{ floatval($p->stok) }} {{ $p->satuan }}
                            </span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.products.toggle', $p->id_produk) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold border-0 {{ $p->aktif ? 'badge-soft-primary' : 'badge-soft-secondary' }}" title="Klik untuk ubah status tampil">
                                <i class="fas {{ $p->aktif ? 'fa-eye' : 'fa-eye-slash' }} me-1"></i>
                                {{ $p->aktif ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </form>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-inline-flex align-items-center gap-2">
                            <button type="button" class="btn btn-sm rounded-pill px-3 fw-semibold border-0" style="background: rgba(245, 158, 11, 0.16); color: #b45309;" data-bs-toggle="modal" data-bs-target="#modalStok{{ $p->id_produk }}" title="Input Stok Masuk / Koreksi">
                                <i class="fas fa-boxes me-1"></i> Stok
                            </button>
                            <a href="{{ route('admin.products.edit', $p->id_produk) }}" class="btn btn-sm btn-outline-primary btn-action-icon" title="Edit Buah">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $p->id_produk) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus permanen buah {{ $p->nama_produk }}?')">
                                @csrf
                                @method('DELETE')
                                @if(!$p->aktif)
                                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3 fw-semibold" title="Hapus Permanen Buah Nonaktif">
                                        <i class="fas fa-trash me-1"></i> Hapus
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-action-icon" title="Hapus Buah">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endif
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-5 text-center text-muted">
                        <i class="fas fa-apple-alt fa-2x mb-2 opacity-50"></i>
                        <div>Belum ada buah yang terdaftar.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
        <div class="p-4 border-top pagination-wrap">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@foreach($products as $p)
<!-- Modal Sesuaikan Stok -->
<div class="modal fade" id="modalStok{{ $p->id_produk }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark"><i class="fas fa-boxes text-warning me-2"></i>Kelola Stok: {{ $p->nama_produk }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.products.stock-adjust') }}" method="POST">
                @csrf
                <input type="hidden" name="id_produk" value="{{ $p->id_produk }}">
                <div class="modal-body text-start p-4">
                    <div class="mb-3 p-3 bg-light rounded-3 border d-flex justify-content-between align-items-center">
                        <span class="text-muted small fw-semibold">Sisa Stok Fisik Saat Ini</span>
                        <h4 class="fw-bold text-dark mb-0">{{ floatval($p->stok) }} {{ $p->satuan }}</h4>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jenis Perubahan Stok:</label>
                        <select name="jenis" class="form-select" required>
                            <option value="masuk">1. Stok Masuk (Penambahan dari supplier)</option>
                            <option value="koreksi">2. Koreksi Stok (Penyesuaian buah rusak / selisih hitung)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah ({{ $p->satuan }}):</label>
                        <input type="number" step="any" name="jumlah" class="form-control" placeholder="{{ $p->satuan === 'gram' ? 'Contoh: 500 (atau -100 jika koreksi susut)' : 'Contoh: 20 (atau -3 jika koreksi susut)' }}" required>
                        <small class="text-muted">Untuk koreksi pengurangan buah rusak/busuk, gunakan tanda minus (-).</small>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-bold">Keterangan / Alasan:</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Kiriman pasokan baru, Sortir buah busuk, dll.">
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 text-white fw-bold shadow-sm">Simpan Riwayat Stok</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
