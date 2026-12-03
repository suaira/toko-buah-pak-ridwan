@extends('layouts.admin')

@section('title', 'Semua Transaksi - Panel Pemilik')
@section('page_title', 'Daftar Seluruh Transaksi & Pesanan')

@section('content')
<div class="admin-card mb-4">
    <div class="admin-card-header no-print">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box icon-green"><i class="fas fa-receipt"></i></span>
            <div>
                <h5 class="fw-bold text-dark mb-0">Daftar Semua Transaksi</h5>
                <small class="text-muted">Filter transaksi online maupun kasir toko, lalu cetak atau simpan ke PDF</small>
            </div>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-light border rounded-pill px-4 fw-semibold">
            <i class="fas fa-print text-dark me-1"></i> Cetak / Simpan PDF
        </button>
    </div>

    <div class="p-4 border-bottom no-print" style="background-color: #fafcfe;">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold text-muted mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold text-muted mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-sm-6 col-md-3">
                <label class="form-label small fw-bold text-muted mb-1">Status Pesanan</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="dikonfirmasi" {{ request('status') == 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="siap" {{ request('status') == 'siap' ? 'selected' : '' }}>Siap Ambil</option>
                    <option value="dikirim" {{ request('status') == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-sm-6 col-md-2">
                <label class="form-label small fw-bold text-muted mb-1">Sumber</label>
                <select name="sumber" class="form-select">
                    <option value="">Semua</option>
                    <option value="online" {{ request('sumber') == 'online' ? 'selected' : '' }}>Online</option>
                    <option value="toko" {{ request('sumber') == 'toko' ? 'selected' : '' }}>Toko</option>
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold text-white">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-light border rounded-pill px-3 fw-semibold">Reset</a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table admin-table align-middle text-center">
            <thead>
                <tr>
                    <th class="text-start ps-4">Kode Transaksi</th>
                    <th class="text-start">Pelanggan</th>
                    <th>Sumber</th>
                    <th>Metode Ambil</th>
                    <th class="text-end">Subtotal</th>
                    <th class="text-end">Diskon</th>
                    <th class="text-end">Ongkir</th>
                    <th class="text-end">Total Bayar</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="text-start ps-4">
                        <span class="fw-bold text-dark">{{ $order->kode_pesanan }}</span>
                        <div class="text-muted small">{{ $order->created_at->format('d/m/Y H:i') }} WIB</div>
                    </td>
                    <td class="text-start">
                        <div class="fw-bold text-dark">{{ $order->pelanggan->nama_pelanggan ?? ($order->catatan ?: 'Pembeli Toko') }}</div>
                        <small class="text-muted">{{ $order->pelanggan->no_hp ?? '-' }}</small>
                    </td>
                    <td>
                        <span class="badge-soft {{ $order->sumber == 'online' ? 'badge-soft-primary' : 'badge-soft-secondary' }}">
                            {{ strtoupper($order->sumber) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge-soft {{ $order->metode_ambil == 'antar' ? 'badge-soft-info' : 'badge-soft-secondary' }}">
                            {{ strtoupper($order->metode_ambil) }}
                        </span>
                    </td>
                    <td class="text-end text-muted">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                    <td class="text-end text-danger fw-semibold">- Rp {{ number_format($order->total_diskon, 0, ',', '.') }}</td>
                    <td class="text-end text-muted">Rp {{ number_format($order->ongkir, 0, ',', '.') }}</td>
                    <td class="text-end fw-bold" style="color: #5a8f00;">
                        Rp {{ number_format($order->total_bayar, 0, ',', '.') }}
                    </td>
                    <td>
                        @php $payStatus = optional($order->pembayaran)->status; @endphp
                        <span class="badge-soft {{ $payStatus == 'lunas' ? 'badge-soft-success' : ($payStatus == 'ditolak' ? 'badge-soft-danger' : 'badge-soft-warning') }}">
                            {{ strtoupper($payStatus ?? 'BELUM') }} ({{ strtoupper(optional($order->pembayaran)->metode ?? '-') }})
                        </span>
                    </td>
                    <td>
                        <span class="{{ $order->status_badge }}">
                            {{ $order->status_label }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="py-5 text-center text-muted">
                        <i class="fas fa-receipt fa-2x mb-2 opacity-50"></i>
                        <div>Tidak ada transaksi yang cocok dengan filter yang dipilih.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
        <div class="p-4 border-top pagination-wrap no-print">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
