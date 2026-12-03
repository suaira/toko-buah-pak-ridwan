@extends('layouts.kasir')

@section('title', 'Detail Pesanan #' . $order->kode_pesanan . ' - Panel Kasir')
@section('page_title', 'Rincian Transaksi Pesanan')

@section('styles')
<style>
    /* CSS KHUSUS UNTUK CETAK (PRINT) */
    @media print {
        /* Sembunyikan UI web */
        .no-print, .btn, .dropdown, .alert, .sidebar, .topbar, header, footer {
            display: none !important;
        }
        
        /* Pengaturan halaman kertas */
        @page {
            size: auto;
            margin: 15mm;
        }

        body, html {
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
            font-family: Arial, Helvetica, sans-serif !important;
            color: #333 !important;
            -webkit-print-color-adjust: exact;
        }
        
        .main-content {
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Area Struk */
        .print-area {
            width: 100% !important;
            max-width: 700px !important;
            margin: 0 auto !important;
        }

        .card, .card-body {
            border: none !important;
            box-shadow: none !important;
            background: transparent !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        /* Pengaturan Tabel */
        table {
            width: 100% !important;
            margin-bottom: 0 !important;
            border-collapse: collapse !important;
            table-layout: fixed !important;
        }
        
        th, td {
            padding: 10px 0 !important;
            border: none !important;
            font-size: 14px !important;
        }

        /* Garis Pemisah */
        .invoice-hr {
            border-top: 2px solid #81c408 !important; /* Hijau Daun */
            margin: 20px 0 !important;
        }
        .invoice-hr-light {
            border-top: 1px solid #e0e0e0 !important;
            margin: 15px 0 !important;
        }
        .border-bottom-dashed {
            border-bottom: 1px solid #e0e0e0 !important;
        }

        /* Warna Teks Sesuai Web */
        .text-primary-green {
            color: #81c408 !important; /* Hijau Daun */
        }
        .text-dark-bold {
            font-weight: bold !important;
            color: #111 !important;
        }
        .text-muted-print {
            color: #666 !important;
        }
        
        /* Kotak Lunas */
        .badge-lunas {
            background-color: #198754 !important; /* Hijau Gelap */
            color: #fff !important;
            border-radius: 4px;
        }
    }
</style>
@endsection

@section('content')
    <div class="row g-4 mb-4">

        <!-- 1. HEADER INFORMASI PESANAN (Hanya tampil di layar) -->
        <div class="col-12 no-print">
            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h3 class="fw-bold text-dark mb-1">
                            <i class="fas fa-receipt text-primary me-2"></i> {{ $order->kode_pesanan }}
                        </h3>
                        <p class="text-muted mb-0">
                            Tanggal: <strong>{{ $order->created_at->format('d M Y, H:i') }} WIB</strong>
                            | Kasir: <strong>{{ $order->kasir->name ?? 'Belum Ditugaskan' }}</strong>
                        </p>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mt-md-0">
                        @if($order->sumber !== 'toko' && $order->sumber !== 'pos')
                        <div class="dropdown">
                            <button class="btn btn-success dropdown-toggle rounded-pill px-4 fw-bold text-white shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-edit me-1"></i> Update Status
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                                <li><h6 class="dropdown-header">Ubah Status Alur</h6></li>
                                <li>
                                    <form action="{{ route('kasir.orders.status', $order->id_pesanan) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="dikonfirmasi">
                                        <button type="submit" class="dropdown-item"><i class="fas fa-check text-info me-2"></i> Konfirmasi</button>
                                    </form>
                                </li>
                                <li>
                                    <form action="{{ route('kasir.orders.status', $order->id_pesanan) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="diproses">
                                        <button type="submit" class="dropdown-item"><i class="fas fa-box text-primary me-2"></i> Sedang Diproses</button>
                                    </form>
                                </li>
                                @if($order->metode_ambil == 'ambil')
                                    <li>
                                        <form action="{{ route('kasir.orders.status', $order->id_pesanan) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="siap">
                                            <button type="submit" class="dropdown-item"><i class="fas fa-store text-secondary me-2"></i> Siap Diambil di Toko</button>
                                        </form>
                                    </li>
                                @else
                                    <li>
                                        <form action="{{ route('kasir.orders.status', $order->id_pesanan) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="dikirim">
                                            <button type="submit" class="dropdown-item"><i class="fas fa-shipping-fast text-info me-2"></i> Sedang Diantar Kurir</button>
                                        </form>
                                    </li>
                                @endif
                                <li>
                                    <form action="{{ route('kasir.orders.status', $order->id_pesanan) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit" class="dropdown-item text-success fw-bold"><i class="fas fa-check-double me-2"></i> Selesai (Lunas)</button>
                                    </form>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('kasir.orders.status', $order->id_pesanan) }}" method="POST" onsubmit="return confirm('Tolak pesanan ini dan kembalikan stok?')">
                                        @csrf
                                        <input type="hidden" name="status" value="ditolak">
                                        <button type="submit" class="dropdown-item text-danger"><i class="fas fa-ban me-2"></i> Tolak Pesanan</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                        @endif
                        <span class="{{ $order->status_badge }} px-3 py-2 fs-6 rounded-pill">
                            {{ $order->status_label }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. AREA KIRI (Tabel Produk & Info Pemesan) -->
        <div class="col-lg-8">
            
            <!-- ========================================== -->
            <!-- AREA CETAK STRUK (Tampilan Invoice) -->
            <!-- ========================================== -->
            <div class="print-area">
                
                <!-- Header Invoice -->
                <div class="d-none d-print-block mb-4">
                    <div class="d-flex justify-content-between align-items-end mb-4">
                        <div>
                            <h1 class="fw-bold mb-1" style="font-size: 36px; color: #111;">INVOICE</h1>
                            <div class="text-muted-print" style="font-size: 14px;">Toko Buah Pak Ridwan</div>
                        </div>
                        <div class="text-end">
                            <div class="text-primary-green fw-bold mb-1" style="font-size: 12px;">TANGGAL:</div>
                            <div class="text-dark-bold" style="font-size: 16px;">{{ $order->created_at->format('d F Y') }}</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="text-primary-green fw-bold mb-1" style="font-size: 12px;">DITUJUKAN KEPADA:</div>
                            <div class="text-dark-bold" style="font-size: 16px;">{{ $order->pelanggan->nama_pelanggan ?? ($order->catatan ?: 'Pembeli Toko') }}</div>
                            <div class="text-muted-print" style="font-size: 14px;">{{ $order->pelanggan->no_hp ?? '-' }}</div>
                        </div>
                        <div class="col-6 text-end">
                            <div class="text-primary-green fw-bold mb-1" style="font-size: 12px;">NO. PESANAN:</div>
                            <div class="text-dark-bold" style="font-size: 16px;">{{ $order->kode_pesanan }}</div>
                        </div>
                    </div>
                </div>

                <!-- Garis Tebal Pemisah -->
                <div class="invoice-hr d-none d-print-block"></div>

                <!-- Tabel Rincian Item -->
                <div class="card border-0 rounded-4 shadow-sm mb-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <!-- Mengatur Lebar Kolom agar Sejajar Sempurna -->
                                <colgroup class="d-none d-print-table-column-group">
                                    <col style="width: 40%;">
                                    <col style="width: 15%;">
                                    <col style="width: 20%;">
                                    <col style="width: 25%;">
                                </colgroup>
                                
                                <thead>
                                    <tr class="border-bottom-dashed d-none d-print-table-row">
                                        <th class="text-start text-primary-green fw-bold" style="font-size: 12px;">ITEM</th>
                                        <th class="text-center text-primary-green fw-bold" style="font-size: 12px;">QTY</th>
                                        <th class="text-end text-primary-green fw-bold" style="font-size: 12px;">HARGA</th>
                                        <th class="text-end text-primary-green fw-bold" style="font-size: 12px;">JUMLAH</th>
                                    </tr>
                                    <!-- Header Web -->
                                    <tr class="bg-light d-print-none">
                                        <th class="ps-4 text-start">Nama Produk Buah</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-end">Harga Satuan</th>
                                        <th class="text-end">Potongan Promo</th>
                                        <th class="text-end pe-4">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($order->details as $item)
                                        <tr class="border-bottom-dashed">
                                            <!-- Web & Print bersamaan -->
                                            <td class="ps-4 print-ps-0 text-start">
                                                <div class="fw-bold text-dark">{{ $item->produk->nama_produk ?? 'Buah' }}</div>
                                                <small class="text-muted d-print-none">{{ $item->produk->kategori->nama_kategori ?? 'Buah' }}</small>
                                            </td>
                                            <td class="text-center fw-bold">{{ floatval($item->jumlah) }} {{ $item->produk->satuan ?? 'kg' }}</td>
                                            <td class="text-end">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                            <td class="text-end d-print-none">
                                                @if($item->potongan > 0)
                                                    <span class="text-danger fw-bold">- Rp {{ number_format($item->potongan, 0, ',', '.') }}</span>
                                                    <small class="d-block text-muted">({{ floatval($item->persen_diskon) }}%)</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4 fw-bold text-dark print-pe-0">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">Belum ada produk dalam pesanan ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                
                                <tfoot>
                                    <!-- Subtotal & Ongkir (Sejajar Kanan) -->
                                    <tr>
                                        <td colspan="5" class="p-0">
                                            <div class="d-flex justify-content-end mt-3">
                                                <div style="width: 50%;">
                                                    <div class="d-flex justify-content-between mb-2" style="font-size: 14px;">
                                                        <span class="text-muted-print">Subtotal Buah</span>
                                                        <span class="fw-bold text-dark">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                                                    </div>
                                                    @if($order->total_diskon > 0)
                                                        <div class="d-flex justify-content-between mb-2" style="font-size: 14px;">
                                                            <span class="text-muted-print">Diskon Promo</span>
                                                            <span class="fw-bold text-danger">- Rp {{ number_format($order->total_diskon, 0, ',', '.') }}</span>
                                                        </div>
                                                    @endif
                                                    <div class="d-flex justify-content-between mb-2" style="font-size: 14px;">
                                                        <span class="text-muted-print">Ongkir</span>
                                                        <span class="fw-bold text-dark">Rp {{ number_format($order->ongkir, 0, ',', '.') }}</span>
                                                    </div>
                                                    
                                                    <div class="invoice-hr-light"></div>
                                                    
                                                    <!-- TOTAL BESAR -->
                                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                                        <span class="text-primary-green fw-bold" style="font-size: 16px;">TOTAL TAGIHAN</span>
                                                        <span class="fw-bold text-dark" style="font-size: 22px;">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Footer Khusus Cetak (Status Pembayaran) -->
                <div class="d-none d-print-block mt-5">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-primary-green fw-bold mb-1" style="font-size: 12px;">METODE PEMBAYARAN:</div>
                            <div class="text-dark-bold text-uppercase" style="font-size: 14px;">{{ optional($order->pembayaran)->metode ?? '-' }}</div>
                        </div>
                        <div class="text-end">
                            <div class="text-primary-green fw-bold mb-1" style="font-size: 12px;">STATUS PEMBAYARAN:</div>
                            <div class="text-dark-bold text-uppercase" style="font-size: 14px;">{{ optional($order->pembayaran)->status ?? 'LUNAS' }}</div>
                        </div>
                    </div>
                    
                    <!-- Kotak Bayar / Lunas -->
                    <div class="mt-4 text-end">
                        <span class="badge-lunas d-inline-block text-center px-4 py-2 fw-bold" style="min-width: 180px; font-size: 16px;">
                            {{ optional($order->pembayaran)->status == 'lunas' ? 'LUNAS' : 'BELUM BAYAR' }}
                        </span>
                    </div>

                    <div class="text-center mt-5 pt-4">
                        <small class="text-muted-print">Terima kasih telah berbelanja di Toko Buah Pak Ridwan.</small>
                    </div>
                </div>
            </div>

            <!-- Info Pemesan (Hanya tampil di layar web) -->
            <div class="card border-0 rounded-4 shadow-sm no-print">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-map-marked-alt text-primary me-2"></i>Informasi Pemesan & Pengantaran</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Nama Pembeli:</small>
                            <span class="fw-bold text-dark">{{ $order->pelanggan->nama_pelanggan ?? ($order->catatan ?: 'Pembeli Langsung') }}</span>
                        </div>
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Kontak WhatsApp / No HP:</small>
                            <span class="fw-bold text-dark">{{ $order->pelanggan->no_hp ?? '-' }}</span>
                        </div>
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Metode Pengambilan:</small>
                            <span class="badge {{ $order->metode_ambil == 'antar' ? 'bg-primary' : 'bg-success' }} text-uppercase">
                                {{ $order->metode_ambil == 'antar' ? 'Antar Kurir ke Rumah' : 'Ambil di Toko' }}
                            </span>
                        </div>
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Area Antar:</small>
                            <span class="fw-bold text-dark">{{ $order->area->nama_area ?? 'Ambil di Toko' }}</span>
                        </div>
                        @if($order->metode_ambil == 'antar')
                            <div class="col-12">
                                <small class="text-muted d-block">Alamat Pengantaran Lengkap:</small>
                                <div class="p-3 bg-light rounded-3 mt-1 text-dark border">{{ $order->alamat_antar ?: 'Alamat belum dicantumkan' }}</div>
                            </div>
                        @endif
                        @if($order->catatan)
                            <div class="col-12">
                                <small class="text-muted d-block">Catatan Pemesan:</small>
                                <div class="p-3 bg-light rounded-3 mt-1 text-muted fst-italic border">{{ $order->catatan }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. AREA KANAN (Status Pembayaran & Tombol) -->
        <div class="col-lg-4 d-flex flex-column no-print">
            
            <!-- Card Status Pembayaran (Web) -->
            <div class="card border-0 rounded-4 shadow-sm mb-3">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-money-check-alt text-primary me-2"></i>Status Pembayaran</h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <span class="text-muted">Metode Pembayaran:</span>
                        <span class="fw-bold text-dark text-uppercase">
                            <i class="fas {{ optional($order->pembayaran)->metode == 'transfer' || optional($order->pembayaran)->metode == 'qris' ? 'fa-university' : 'fa-hand-holding-usd' }} text-primary me-1"></i>
                            {{ optional($order->pembayaran)->metode ?? '-' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-muted">Status Verifikasi:</span>
                        <span class="badge {{ optional($order->pembayaran)->status == 'lunas' ? 'bg-success' : (optional($order->pembayaran)->status == 'ditolak' ? 'bg-danger' : 'bg-warning text-dark') }} fs-6 px-3 py-2">
                            {{ strtoupper(optional($order->pembayaran)->status ?? 'MENUNGGU') }}
                        </span>
                    </div>

                    @if(optional($order->pembayaran)->bukti_transfer)
                        <div class="mb-4">
                            <small class="text-muted d-block mb-2">Bukti Transfer Customer:</small>
                            <a href="{{ asset('storage/transfer_proofs/' . $order->pembayaran->bukti_transfer) }}" target="_blank">
                                <img src="{{ asset('storage/transfer_proofs/' . $order->pembayaran->bukti_transfer) }}" class="img-fluid rounded border shadow-sm w-100" style="max-height: 200px; object-fit: contain;" alt="Bukti Transfer">
                            </a>
                            <small class="text-muted d-block mt-1 text-center">Klik gambar untuk melihat resolusi penuh</small>
                        </div>
                    @elseif($order->sumber !== 'toko' && $order->sumber !== 'pos' && optional($order->pembayaran)->metode == 'transfer')
                        <div class="alert alert-secondary small py-2 mb-4">Customer belum mengunggah foto bukti transfer.</div>
                    @endif

                    @if($order->pembayaran && $order->sumber !== 'toko' && $order->sumber !== 'pos')
                        <div class="d-grid gap-2 mt-4">
                            @if($order->pembayaran->status !== 'lunas')
                                <form action="{{ route('kasir.payments.status', $order->pembayaran->id_pembayaran) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="lunas">
                                    <button type="submit" class="btn btn-success w-100 py-2 rounded-pill fw-bold text-white shadow-sm"><i class="fas fa-check-circle me-1"></i> Konfirmasi Lunas</button>
                                </form>
                            @endif
                            @if($order->pembayaran->status !== 'ditolak')
                                <form action="{{ route('kasir.payments.status', $order->pembayaran->id_pembayaran) }}" method="POST" onsubmit="return confirm('Tolak pembayaran ini?')">
                                    @csrf
                                    <input type="hidden" name="status" value="ditolak">
                                    <button type="submit" class="btn btn-outline-danger w-100 py-2 rounded-pill"><i class="fas fa-times-circle me-1"></i> Tolak Pembayaran</button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tombol Cetak & Kembali -->
            <div class="d-grid gap-2 mt-auto mb-4">
                <button onclick="window.print()" class="btn btn-outline-dark btn-lg rounded-pill py-3 fw-bold shadow-sm"><i class="fas fa-print me-2"></i> Cetak Struk</button>
                <a href="{{ route('kasir.orders') }}" class="btn btn-warning btn-lg rounded-pill py-3 fw-bold shadow-sm text-dark"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
            </div>
        </div>

    </div>
@endsection