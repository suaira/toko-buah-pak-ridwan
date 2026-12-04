@extends('layouts.admin')

@section('title', 'Laporan Penjualan - Panel Pemilik')
@section('page_title', 'Laporan Penjualan Lengkap & Buah Terlaris')

@section('content')
<!-- Filter Period Buttons & Custom Date -->
<div class="admin-card mb-4 no-print">
    <div class="admin-card-header">
        <div class="btn-group" role="group">
            <a href="{{ route('admin.reports.sales', ['period' => 'day']) }}" class="btn {{ $period == 'day' ? 'btn-primary text-white fw-bold' : 'btn-outline-primary' }} rounded-start-pill px-4">
                <i class="fas fa-calendar-day me-1"></i> Hari Ini
            </a>
            <a href="{{ route('admin.reports.sales', ['period' => 'week']) }}" class="btn {{ $period == 'week' ? 'btn-primary text-white fw-bold' : 'btn-outline-primary' }} px-4">
                <i class="fas fa-calendar-week me-1"></i> Minggu Ini
            </a>
            <a href="{{ route('admin.reports.sales', ['period' => 'month']) }}" class="btn {{ $period == 'month' ? 'btn-primary text-white fw-bold' : 'btn-outline-primary' }} rounded-end-pill px-4">
                <i class="fas fa-calendar-alt me-1"></i> Bulan Ini
            </a>
        </div>

        <button onclick="window.print()" class="btn btn-light border rounded-pill px-4 fw-semibold">
            <i class="fas fa-print text-dark me-1"></i> Cetak / Simpan PDF
        </button>
    </div>

    <div class="p-4" style="background-color: #fafcfe;">
        <form action="{{ route('admin.reports.sales') }}" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="period" value="custom">
            <div class="col-sm-6 col-md-4 col-lg-3">
                <label class="form-label small fw-bold text-muted mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" required>
            </div>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <label class="form-label small fw-bold text-muted mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" required>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold text-white shadow-sm">
                    <i class="fas fa-filter me-1"></i> Filter Tanggal
                </button>
                <a href="{{ route('admin.reports.sales', ['period' => 'month']) }}" class="btn btn-light border rounded-pill px-3 fw-semibold">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Periode Label & Metric Cards -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h5 class="fw-bold text-dark mb-0">Laporan Penjualan: <span class="text-primary">{{ $label }}</span></h5>
    <span class="badge-soft badge-soft-success"><i class="fas fa-check-circle"></i> Khusus Pesanan Berstatus Selesai</span>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card p-4 h-100">
            <div class="kpi-accent" style="background: linear-gradient(90deg, #81c408, #a3e635);"></div>
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Total Omzet Penjualan</span>
                    <h3 class="fw-bold mb-2" style="color: #5a8f00;">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h3>
                    <small class="text-muted">Bersih setelah diskon &amp; ongkir</small>
                </div>
                <div class="icon-box-lg icon-green"><i class="fas fa-coins"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card p-4 h-100">
            <div class="kpi-accent" style="background: linear-gradient(90deg, #10b981, #34d399);"></div>
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Transaksi Selesai</span>
                    <h3 class="fw-bold text-success mb-2">{{ $totalTransaksi }}</h3>
                    <small class="text-muted">Pesanan tuntas diterima</small>
                </div>
                <div class="icon-box-lg icon-emerald"><i class="fas fa-check-double"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card p-4 h-100">
            <div class="kpi-accent" style="background: linear-gradient(90deg, #ef4444, #f87171);"></div>
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Total Diskon Promo</span>
                    <h3 class="fw-bold text-danger mb-2">Rp {{ number_format($totalDiskon, 0, ',', '.') }}</h3>
                    <small class="text-muted">Diberikan ke pelanggan</small>
                </div>
                <div class="icon-box-lg icon-rose"><i class="fas fa-tags"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card p-4 h-100">
            <div class="kpi-accent" style="background: linear-gradient(90deg, #0ea5e9, #38bdf8);"></div>
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Pendapatan Ongkir</span>
                    <h3 class="fw-bold mb-2" style="color: #0284c7;">Rp {{ number_format($totalOngkir, 0, ',', '.') }}</h3>
                    <small class="text-muted">Jasa kurir pengantaran</small>
                </div>
                <div class="icon-box-lg icon-sky"><i class="fas fa-truck"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Tabel Buah Terlaris -->
    <div class="col-lg-5">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div class="d-flex align-items-center gap-3">
                    <span class="icon-box icon-amber"><i class="fas fa-medal"></i></span>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Peringkat Buah Terlaris</h5>
                        <small class="text-muted">Urutan berdasarkan jumlah terjual</small>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table admin-table align-middle text-center">
                    <thead>
                        <tr>
                            <th class="text-start ps-4">Peringkat &amp; Buah</th>
                            <th>Total Terjual</th>
                            <th class="text-end pe-4">Total Omzet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $maxKg = $bestSellers->max('total_kg') ?: 1; @endphp
                        @forelse($bestSellers as $idx => $bs)
                        @php $pct = min(100, max(10, round(($bs->total_kg / $maxKg) * 100))); @endphp
                        <tr>
                            <td class="text-start ps-4">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="badge-soft {{ $idx == 0 ? 'badge-soft-warning' : ($idx == 1 ? 'badge-soft-info' : ($idx == 2 ? 'badge-soft-danger' : 'badge-soft-secondary')) }}">
                                        #{{ $idx + 1 }}
                                    </span>
                                    <div class="fw-bold text-dark">{{ $bs->produk->nama_produk ?? 'Buah' }}</div>
                                </div>
                                <div class="progress" style="height: 5px; border-radius: 99px; background: #e2e8f0; max-width: 180px;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $pct }}%; background: linear-gradient(90deg, #81c408, #10b981); border-radius: 99px;"></div>
                                </div>
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-success">
                                    {{ floatval($bs->total_kg) }} {{ $bs->produk->satuan ?? 'kg' }}
                                </span>
                            </td>
                            <td class="text-end pe-4 fw-bold" style="color: #5a8f00;">
                                Rp {{ number_format($bs->total_omzet_produk, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="py-5 text-muted">Belum ada buah terjual di periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Pesanan Selesai -->
    <div class="col-lg-7">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div class="d-flex align-items-center gap-3">
                    <span class="icon-box icon-green"><i class="fas fa-clipboard-check"></i></span>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Daftar Transaksi Selesai</h5>
                        <small class="text-muted">Rincian pesanan sukses pada periode terpilih</small>
                    </div>
                </div>
            </div>
            <div class="table-responsive" style="max-height: 480px; overflow-y: auto;">
                <table class="table admin-table align-middle text-center">
                    <thead class="sticky-top">
                        <tr>
                            <th class="text-start ps-4">Kode &amp; Tanggal</th>
                            <th class="text-start">Pelanggan</th>
                            <th>Sumber</th>
                            <th>Metode Bayar</th>
                            <th class="text-end pe-4">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $o)
                        <tr>
                            <td class="text-start ps-4">
                                <span class="fw-bold text-dark">{{ $o->kode_pesanan }}</span>
                                <div class="text-muted small">{{ $o->created_at->format('d/m/Y H:i') }}</div>
                            </td>
                            <td class="text-start">
                                <div class="fw-bold text-dark">{{ $o->pelanggan->nama_pelanggan ?? ($o->catatan ?: 'Pembeli Toko') }}</div>
                            </td>
                            <td><span class="badge-soft {{ $o->sumber == 'online' ? 'badge-soft-primary' : 'badge-soft-secondary' }}">{{ strtoupper($o->sumber) }}</span></td>
                            <td><span class="badge-soft badge-soft-secondary">{{ strtoupper(optional($o->pembayaran)->metode ?? '-') }}</span></td>
                            <td class="text-end pe-4 fw-bold" style="color: #5a8f00;">
                                Rp {{ number_format($o->total_bayar, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-5 text-center text-muted">
                                Tidak ada transaksi selesai pada periode ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
