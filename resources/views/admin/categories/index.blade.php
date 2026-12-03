@extends('layouts.admin')

@section('title', 'Kategori Buah - Panel Pemilik')
@section('page_title', 'Kelola Kategori Buah')

@section('content')
<div class="row g-4">
    <!-- Form Tambah Kategori -->
    <div class="col-lg-4">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div class="d-flex align-items-center gap-3">
                    <span class="icon-box icon-green"><i class="fas fa-plus"></i></span>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Tambah Kategori</h5>
                        <small class="text-muted">Kelompok produk baru untuk katalog</small>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Nama Kategori Buah <sup>*</sup></label>
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Buah Organik / Paket Parsel" required>
                    </div>
                    <button type="submit" class="btn btn-primary rounded-pill w-100 py-2 fw-bold text-white shadow-sm">
                        <i class="fas fa-save me-1"></i> Simpan Kategori
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Daftar Kategori -->
    <div class="col-lg-8">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div class="d-flex align-items-center gap-3">
                    <span class="icon-box icon-amber"><i class="fas fa-folder-open"></i></span>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Daftar Kategori Buah</h5>
                        <small class="text-muted">Kelola nama kategori dan pantau jumlah produk di tiap kategori</small>
                    </div>
                </div>
                <span class="badge-soft badge-soft-primary">Total: {{ $categories->count() }} Kategori</span>
            </div>

            <div class="table-responsive">
                <table class="table admin-table align-middle text-center">
                    <thead>
                        <tr>
                            <th class="text-start ps-4">Nama Kategori</th>
                            <th>Jumlah Buah</th>
                            <th>Dibuat Tanggal</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $kat)
                        <tr>
                            <td class="text-start ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="icon-box icon-amber" style="width: 34px; height: 34px; font-size: 0.85rem;">
                                        <i class="fas fa-tag"></i>
                                    </span>
                                    <span class="fw-bold text-dark">{{ $kat->nama_kategori }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-primary">{{ $kat->produk_count }} Produk</span>
                            </td>
                            <td class="text-muted small">{{ $kat->created_at ? $kat->created_at->format('d/m/Y') : '-' }}</td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-action-icon" data-bs-toggle="modal" data-bs-target="#modalEditKat{{ $kat->id_kategori }}" title="Ubah Nama">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ route('admin.categories.destroy', $kat->id_kategori) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori {{ $kat->nama_kategori }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-action-icon" title="Hapus Kategori">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-5 text-muted">Belum ada kategori.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@foreach($categories as $kat)
<!-- Modal Edit Kategori -->
<div class="modal fade" id="modalEditKat{{ $kat->id_kategori }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow text-start">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-edit text-primary me-2"></i>Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.categories.update', $kat->id_kategori) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <label class="form-label fw-bold">Nama Kategori:</label>
                    <input type="text" name="nama_kategori" class="form-control" value="{{ $kat->nama_kategori }}" required>
                </div>
                <div class="modal-footer bg-light px-4 py-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 text-white fw-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
