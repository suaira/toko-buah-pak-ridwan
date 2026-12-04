@extends('layouts.admin')

@section('title', 'Jejak Riwayat Stok - Panel Pemilik')
@section('page_title', 'Jejak Audit & Riwayat Perubahan Stok')

@section('content')
<div class="admin-card mb-4">
    <div class="admin-card-header">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box icon-sky"><i class="fas fa-history"></i></span>
            <div>
                <h5 class="fw-bold mb-0 text-dark">Log Audit Pergerakan Stok</h5>
                <small class="text-muted">Pantau setiap penambahan stok masuk, pengurangan transaksi, pembatalan, dan koreksi manual</small>
            </div>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-light border rounded-pill px-4 fw-semibold">
            <i class="fas fa-boxes text-primary me-1"></i> Kembali ke Produk
        </a>
    </div>

    <div class="p-4 border-bottom" style="background-color: #fafcfe;">
        <form action="{{ route('admin.products.stock-history') }}" method="GET" class="row g-3 align-items-center">
            <div class="col-md-5">
                <select name="id_produk" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Semua Buah --</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id_produk }}" {{ request('id_produk') == $p->id_produk ? 'selected' : '' }}>
                            {{ $p->nama_produk }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <select name="jenis" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Semua Jenis Perubahan --</option>
                    <option value="masuk" {{ request('jenis') == 'masuk' ? 'selected' : '' }}>Stok Masuk (Pasokan)</option>
                    <option value="pesanan" {{ request('jenis') == 'pesanan' ? 'selected' : '' }}>Pengurangan Pesanan</option>
                    <option value="batal" {{ request('jenis') == 'batal' ? 'selected' : '' }}>Pengembalian Batal</option>
                    <option value="koreksi" {{ request('jenis') == 'koreksi' ? 'selected' : '' }}>Koreksi Manual</option>
                </select>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.products.stock-history') }}" class="btn btn-light border rounded-pill w-100 fw-semibold">Reset Filter</a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table admin-table align-middle text-center">
            <thead>
                <tr>
                    <th class="text-start ps-4">Waktu &amp; Tanggal</th>
                    <th class="text-start">Nama Produk Buah</th>
                    <th>Jenis Perubahan</th>
                    <th>Perubahan Jumlah</th>
                    <th class="text-start">Keterangan / Alasan</th>
                    <th class="text-end pe-4">Diubah Oleh</th>
                </tr>
            </thead>
            <tbody>
                @forelse($history as $h)
                <tr>
                    <td class="text-start ps-4 text-muted small">
                        <i class="far fa-clock me-1"></i>{{ $h->created_at->format('d/m/Y H:i') }} WIB
                    </td>
                    <td class="text-start fw-bold text-dark">
                        {{ $h->produk->nama_produk ?? 'Buah (Dihapus)' }}
                    </td>
                    <td>
                        @php
                            $badgeClass = match($h->jenis) {
                                'masuk' => 'badge-soft-success',
                                'pesanan' => 'badge-soft-primary',
                                'batal' => 'badge-soft-info',
                                'koreksi' => 'badge-soft-warning',
                                default => 'badge-soft-secondary'
                            };
                        @endphp
                        <span class="badge-soft {{ $badgeClass }} text-uppercase">
                            {{ $h->jenis }}
                        </span>
                    </td>
                    <td>
                        @if($h->jumlah > 0)
                            <span class="badge-soft badge-soft-success">+{{ floatval($h->jumlah) }} {{ $h->produk->satuan ?? 'kg' }}</span>
                        @else
                            <span class="badge-soft badge-soft-danger">{{ floatval($h->jumlah) }} {{ $h->produk->satuan ?? 'kg' }}</span>
                        @endif
                    </td>
                    <td class="text-start text-muted small">
                        {{ $h->keterangan ?: '-' }}
                    </td>
                    <td class="text-end pe-4">
                        <span class="badge-soft badge-soft-secondary">
                            <i class="fas fa-user-edit text-primary"></i> {{ $h->user->name ?? 'Sistem' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-5 text-center text-muted">
                        <i class="fas fa-history fa-2x mb-2 opacity-50"></i>
                        <div>Belum ada riwayat pergerakan stok.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($history->hasPages())
        <div class="p-4 border-top pagination-wrap">
            {{ $history->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
