@extends('layouts.admin')

@section('title', 'Area Antar & Ongkir - Panel Pemilik')
@section('page_title', 'Kelola Area Pengantaran & Ongkos Kirim')

@section('content')
<div class="row g-4">
    <!-- Form Tambah Area -->
    <div class="col-lg-4">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div class="d-flex align-items-center gap-3">
                    <span class="icon-box icon-green"><i class="fas fa-plus"></i></span>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Tambah Area Baru</h5>
                        <small class="text-muted">Wilayah pengantaran &amp; tarif kurir</small>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <form action="{{ route('admin.areas.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Nama Kecamatan / Wilayah <sup>*</sup></label>
                        <input type="text" name="nama_area" class="form-control" placeholder="Contoh: Rumbai, Sail, Bukit Raya" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Tarif Ongkos Kirim (Rp) <sup>*</sup></label>
                        <input type="number" name="ongkir" class="form-control" placeholder="Contoh: 12000" min="0" required>
                    </div>

                    <div class="mb-4 p-3 rounded-3 bg-light border">
                        <div class="form-check mb-0">
                            <input type="checkbox" name="aktif" value="1" class="form-check-input" id="checkAreaAktif" checked>
                            <label class="form-check-label fw-bold text-dark" for="checkAreaAktif">Aktifkan area ini saat checkout</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary rounded-pill w-100 py-2 fw-bold text-white shadow-sm">
                        <i class="fas fa-save me-1"></i> Simpan Area Antar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Area Antar -->
    <div class="col-lg-8">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div class="d-flex align-items-center gap-3">
                    <span class="icon-box icon-sky"><i class="fas fa-map-marked-alt"></i></span>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Daftar Area Antar Pekanbaru</h5>
                        <small class="text-muted">Tarif ongkir dihitung otomatis saat pelanggan memilih pengantaran</small>
                    </div>
                </div>
                <span class="badge-soft badge-soft-primary">Total: {{ $areas->count() }} Area</span>
            </div>

            <div class="table-responsive">
                <table class="table admin-table align-middle text-center">
                    <thead>
                        <tr>
                            <th class="text-start ps-4">Nama Wilayah / Kecamatan</th>
                            <th>Tarif Ongkir</th>
                            <th>Status Antar</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($areas as $area)
                        <tr>
                            <td class="text-start ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="icon-box icon-rose" style="width: 32px; height: 32px; font-size: 0.85rem;">
                                        <i class="fas fa-map-pin"></i>
                                    </span>
                                    <span class="fw-bold text-dark">{{ $area->nama_area }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-secondary fw-bold">Rp {{ number_format($area->ongkir, 0, ',', '.') }}</span>
                            </td>
                            <td>
                                <span class="badge-soft {{ $area->aktif ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                    <i class="fas {{ $area->aktif ? 'fa-check-circle' : 'fa-pause-circle' }}"></i>
                                    {{ $area->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-action-icon" data-bs-toggle="modal" data-bs-target="#modalEditArea{{ $area->id_area }}" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <form action="{{ route('admin.areas.destroy', $area->id_area) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus area ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-action-icon" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-5 text-muted">Belum ada area antar yang didaftarkan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@foreach($areas as $area)
<!-- Modal Edit Area -->
<div class="modal fade" id="modalEditArea{{ $area->id_area }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow text-start">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-edit text-primary me-2"></i>Edit Area &amp; Ongkir</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.areas.update', $area->id_area) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Area:</label>
                        <input type="text" name="nama_area" class="form-control" value="{{ $area->nama_area }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tarif Ongkir (Rp):</label>
                        <input type="number" name="ongkir" class="form-control" value="{{ $area->ongkir }}" min="0" required>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="checkA{{ $area->id_area }}" {{ $area->aktif ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="checkA{{ $area->id_area }}">Status Aktif</label>
                    </div>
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
