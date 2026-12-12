@extends('layouts.admin')

@section('title', 'Dashboard Owner - Toko Buah Pak Ridwan')
@section('page_title', 'Ringkasan Bisnis Toko Buah')

@section('styles')
<style>
    .hero-banner {
        background: linear-gradient(135deg, #6da706 0%, #81c408 60%, #98d824 100%);
        border-radius: 20px;
        color: #fff;
        box-shadow: 0 10px 25px rgba(129, 196, 8, 0.22);
        position: relative;
        overflow: hidden;
    }
    .hero-banner::after {
        content: '';
        position: absolute;
        right: -40px;
        top: -40px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        pointer-events: none;
    }
    .kpi-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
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
    .kpi-icon-box {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    .dash-panel {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 18px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
    }
    .rank-badge {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
        flex-shrink: 0;
    }
    .table-modern thead th {
        font-size: 0.74rem;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #64748b;
        font-weight: 600;
        border-bottom: 1px solid #eef2f6;
        padding-top: 14px;
        padding-bottom: 14px;
    }
    .table-modern tbody td {
        padding-top: 14px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }
</style>
@endsection

@section('content')
<!-- Welcome & Quick Actions Banner -->
<div class="hero-banner p-4 mb-4">
    <div class="row align-items-center g-3 position-relative" style="z-index: 1;">
        <div class="col-lg-7">
            <div class="d-inline-flex align-items-center px-3 py-1 rounded-pill mb-2" style="background: rgba(255,255,255,0.18); font-size: 0.8rem;">
                <i class="fas fa-seedling me-2"></i>Toko Buah Pak Ridwan &bull; Panel Pemilik
            </div>
            <h3 class="fw-bold mb-1">Selamat Datang, Pak Ridwan!</h3>
            <p class="mb-0" style="opacity: 0.92; font-size: 0.92rem;">
                Omzet hari ini: <strong>Rp {{ number_format($todaySales, 0, ',', '.') }}</strong>
                &bull; Pesanan aktif: <strong>{{ $pendingOrdersCount }} transaksi</strong>
                &bull; Promo berjalan: <strong>{{ $activePromosCount }} promo</strong>
            </p>
        </div>
        <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
            <a href="{{ route('admin.products.create') }}" class="btn btn-light text-dark fw-bold rounded-pill px-3 py-2 shadow-sm">
                <i class="fas fa-plus-circle text-success me-1"></i> Tambah Buah
            </a>
            <a href="{{ route('admin.promos.index') }}" class="btn rounded-pill px-3 py-2 fw-semibold text-white" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.35);">
                <i class="fas fa-percent me-1"></i> Kelola Promo
            </a>
            <a href="{{ route('admin.reports.sales') }}" class="btn rounded-pill px-3 py-2 fw-semibold text-white" style="background: rgba(0,0,0,0.16); border: 1px solid rgba(255,255,255,0.25);">
                <i class="fas fa-chart-bar me-1"></i> Laporan
            </a>
        </div>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card p-4 h-100">
            <div class="kpi-accent" style="background: linear-gradient(90deg, #81c408, #a3e635);"></div>
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block mb-1" style="letter-spacing: 0.4px;">Total Omzet</span>
                    <h3 class="fw-bold mb-2" style="color: #5a8f00;">Rp {{ number_format($totalSales, 0, ',', '.') }}</h3>
                    <span class="badge rounded-pill px-2 py-1" style="background: rgba(129, 196, 8, 0.14); color: #5a8f00; font-weight: 600;">
                        <i class="fas fa-check-double me-1"></i> Transaksi Selesai
                    </span>
                </div>
                <div class="kpi-icon-box" style="background: rgba(129, 196, 8, 0.15); color: #6da706;">
                    <i class="fas fa-coins"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card p-4 h-100">
            <div class="kpi-accent" style="background: linear-gradient(90deg, #10b981, #34d399);"></div>
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block mb-1" style="letter-spacing: 0.4px;">Omzet Bulan Ini</span>
                    <h3 class="fw-bold text-success mb-2">Rp {{ number_format($monthSales, 0, ',', '.') }}</h3>
                    <small class="text-muted"><i class="far fa-calendar-alt me-1"></i>{{ now()->translatedFormat('F Y') }}</small>
                </div>
                <div class="kpi-icon-box" style="background: rgba(16, 185, 129, 0.14); color: #059669;">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card p-4 h-100">
            <div class="kpi-accent" style="background: linear-gradient(90deg, #f59e0b, #fbbf24);"></div>
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block mb-1" style="letter-spacing: 0.4px;">Total Transaksi</span>
                    <h3 class="fw-bold text-dark mb-2">{{ $totalOrders }}</h3>
                    <small class="text-muted"><i class="fas fa-receipt me-1"></i>Online &amp; Kasir Toko</small>
                </div>
                <div class="kpi-icon-box" style="background: rgba(245, 158, 11, 0.16); color: #d97706;">
                    <i class="fas fa-shopping-bag"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card p-4 h-100">
            <div class="kpi-accent" style="background: linear-gradient(90deg, #0ea5e9, #38bdf8);"></div>
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block mb-1" style="letter-spacing: 0.4px;">Total Pelanggan</span>
                    <h3 class="fw-bold mb-2" style="color: #0284c7;">{{ $totalCustomers }}</h3>
                    <small class="text-muted"><i class="fas fa-apple-alt me-1"></i>{{ $totalProducts }} Jenis Buah Terdaftar</small>
                </div>
                <div class="kpi-icon-box" style="background: rgba(14, 165, 233, 0.14); color: #0284c7;">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Buah Terlaris (Top 5 Best Seller) -->
    <div class="col-lg-6">
        <div class="dash-panel h-100">
            <div class="py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="kpi-icon-box" style="width: 36px; height: 36px; border-radius: 10px; background: rgba(245, 158, 11, 0.16); color: #d97706; font-size: 0.95rem;">
                        <i class="fas fa-medal"></i>
                    </span>
                    <h5 class="fw-bold mb-0 text-dark">5 Buah Terlaris</h5>
                </div>
                <a href="{{ route('admin.reports.sales') }}" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold">Laporan Lengkap</a>
            </div>
            <div class="p-4">
                @php
                    $maxSold = $bestSellers->max('total_terjual') ?: 1;
                @endphp
                <div class="d-flex flex-column gap-3">
                    @forelse($bestSellers as $idx => $bs)
                    @php
                        $pct = min(100, max(10, round(($bs->total_terjual / $maxSold) * 100)));
                        $rankStyle = match($idx) {
                            0 => 'background: rgba(245, 158, 11, 0.18); color: #b45309;',
                            1 => 'background: rgba(100, 116, 139, 0.16); color: #334155;',
                            2 => 'background: rgba(180, 83, 9, 0.14); color: #9a3412;',
                            default => 'background: #f1f5f9; color: #475569;',
                        };
                    @endphp
                    <div class="p-3 rounded-3 bg-light border">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-3">
                                <span class="rank-badge" style="{{ $rankStyle }}">#{{ $idx + 1 }}</span>
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark">{{ $bs->produk->nama_produk ?? 'Buah' }}</h6>
                                    <small class="text-muted">Terjual <strong>{{ floatval($bs->total_terjual) }} {{ $bs->produk->satuan ?? 'kg' }}</strong></small>
                                </div>
                            </div>
                            <span class="fw-bold" style="color: #5a8f00;">Rp {{ number_format($bs->total_omzet, 0, ',', '.') }}</span>
                        </div>
                        <div class="progress" style="height: 6px; border-radius: 99px; background: #e2e8f0;">
                            <div class="progress-bar" role="progressbar" style="width: {{ $pct }}%; background: linear-gradient(90deg, #81c408, #10b981); border-radius: 99px;"></div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-chart-pie fa-2x mb-2 opacity-50"></i>
                        <div>Belum ada data penjualan selesai.</div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Peringatan Stok Menipis -->
    <div class="col-lg-6">
        <div class="dash-panel h-100">
            <div class="py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="kpi-icon-box" style="width: 36px; height: 36px; border-radius: 10px; background: rgba(239, 68, 68, 0.14); color: #dc2626; font-size: 0.95rem;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </span>
                    <h5 class="fw-bold mb-0 text-dark">Peringatan Stok Menipis</h5>
                </div>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold">Kelola Stok</a>
            </div>
            <div class="p-4">
                <div class="d-flex flex-column gap-3">
                    @forelse($lowStocks as $ls)
                    @php
                        $isEmpty = $ls->stok <= 0;
                        $maxThreshold = $ls->satuan === 'gram' ? 500 : 15;
                        $stockPct = min(100, max(4, round(($ls->stok / $maxThreshold) * 100)));
                    @endphp
                    <div class="p-3 rounded-3 bg-light border">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">{{ $ls->nama_produk }}</h6>
                                <small class="text-muted">Kategori: {{ $ls->kategori->nama_kategori ?? '-' }}</small>
                            </div>
                            <span class="badge rounded-pill px-3 py-2 fw-bold" style="{{ $isEmpty ? 'background: rgba(239, 68, 68, 0.15); color: #dc2626;' : 'background: rgba(245, 158, 11, 0.18); color: #b45309;' }}">
                                {{ $isEmpty ? 'Stok Habis' : 'Sisa ' . floatval($ls->stok) . ' ' . $ls->satuan }}
                            </span>
                        </div>
                        <div class="progress" style="height: 6px; border-radius: 99px; background: #e2e8f0;">
                            <div class="progress-bar" role="progressbar" style="width: {{ $stockPct }}%; background: {{ $isEmpty ? '#ef4444' : '#f59e0b' }}; border-radius: 99px;"></div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5 text-success">
                        <i class="fas fa-check-circle fa-2x mb-2 text-success"></i>
                        <div class="fw-semibold">Semua stok buah saat ini aman dan mencukupi!</div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transaksi Terkini -->
<div class="dash-panel overflow-hidden">
    <div class="py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <span class="kpi-icon-box" style="width: 36px; height: 36px; border-radius: 10px; background: rgba(129, 196, 8, 0.15); color: #6da706; font-size: 0.95rem;">
                <i class="fas fa-receipt"></i>
            </span>
            <h5 class="fw-bold mb-0 text-dark">Transaksi Pesanan Terbaru</h5>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold">Lihat Semua Transaksi</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-modern align-middle mb-0 text-center">
            <thead class="bg-light">
                <tr>
                    <th class="text-start ps-4">Kode Transaksi</th>
                    <th class="text-start">Pelanggan</th>
                    <th>Sumber</th>
                    <th>Metode Ambil</th>
                    <th>Metode Bayar</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td class="text-start ps-4 fw-bold text-dark">{{ $order->kode_pesanan }}</td>
                    <td class="text-start">{{ $order->pelanggan->nama_pelanggan ?? ($order->catatan ?: 'Pembeli Toko') }}</td>
                    <td>
                        <span class="badge rounded-pill px-2 py-1" style="{{ $order->sumber == 'online' ? 'background: rgba(129, 196, 8, 0.15); color: #5a8f00;' : 'background: #e2e8f0; color: #334155;' }}">
                            {{ strtoupper($order->sumber) }}
                        </span>
                    </td>
                    <td><span class="badge bg-light text-dark border rounded-pill px-2 py-1">{{ strtoupper($order->metode_ambil) }}</span></td>
                    <td><span class="badge bg-light text-dark border rounded-pill px-2 py-1">{{ strtoupper(optional($order->pembayaran)->metode ?? '-') }}</span></td>
                    <td class="fw-bold text-dark">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                    <td><span class="{{ $order->status_badge }} rounded-pill px-3 py-1 small">{{ $order->status_label }}</span></td>
                    <td class="text-end pe-4 text-muted small">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="py-4 text-muted">Belum ada transaksi pesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
