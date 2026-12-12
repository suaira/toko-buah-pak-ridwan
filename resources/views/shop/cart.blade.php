@extends('layouts.shop')

@section('title', 'Keranjang Belanja - Toko Buah Pak Ridwan')

@section('content')

<!-- Cart Page Start -->
<div class="container-fluid py-4">
    <div class="container py-2">
        @if($cartItems->isEmpty())
            <div class="text-center py-5 bg-light rounded-4 border shadow-sm">
                <i class="fas fa-shopping-basket fa-4x text-muted mb-3"></i>
                <h3 class="fw-bold text-dark">Keranjang Belanja Anda Masih Kosong</h3>
                <p class="text-muted">Ayo pilih buah segar pilihan Anda di katalog toko kami!</p>
                <a href="{{ route('shop') }}" class="btn btn-primary rounded-pill px-4 py-2 mt-2 fw-bold text-white">
                    <i class="fas fa-apple-alt me-2"></i> Belanja Buah Sekarang
                </a>
            </div>
        @else
            <div class="table-responsive shadow-sm rounded-4 overflow-hidden border">
                <table class="table align-middle text-center mb-0 bg-white">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th scope="col" class="py-3" style="width: 50px;">
                                <input type="checkbox" id="check-all" class="cart-check" title="Pilih semua" checked>
                            </th>
                            <th scope="col" class="py-3">Foto Buah</th>
                            <th scope="col" class="py-3 text-start">Nama Produk</th>
                            <th scope="col" class="py-3">Harga Satuan</th>
                            <th scope="col" class="py-3">Jumlah Beli</th>
                            <th scope="col" class="py-3">Diskon Promo</th>
                            <th scope="col" class="py-3">Subtotal</th>
                            <th scope="col" class="py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartCalculations['items'] as $item)
                        @php
                            $melebihiStok = $item['produk']->stok < $item['jumlah'];
                            $stokHabis = $item['produk']->stok <= 0;
                        @endphp
                        <tr>
                            {{-- Checkbox pilih item. Terkirim ke form checkout lewat atribut form="checkout-form" --}}
                            <td>
                                <input type="checkbox"
                                       class="cart-check item-check"
                                       name="selected_items[]"
                                       value="{{ $item['cart_id'] }}"
                                       form="checkout-form"
                                       data-kotor="{{ $item['subtotal_kotor'] }}"
                                       data-potongan="{{ $item['potongan'] }}"
                                       data-bersih="{{ $item['subtotal_setelah_diskon'] }}"
                                       data-over="{{ $melebihiStok ? 1 : 0 }}"
                                       checked>
                            </td>
                            <th scope="row">
                                <div class="d-flex align-items-center justify-content-center">
                                    <img src="{{ $item['produk']->image_url }}" class="img-fluid rounded-circle border shadow-sm" style="width: 75px; height: 75px; object-fit: cover;" alt="{{ $item['produk']->nama_produk }}">
                                </div>
                            </th>

                            <td class="text-start">
                                <h6 class="mb-0 fw-bold text-dark">{{ $item['produk']->nama_produk }}</h6>
                                <small class="text-muted">{{ $item['produk']->kategori->nama_kategori ?? 'Buah Segar' }}</small>
                                @if($stokHabis)
                                    <div class="text-danger small mt-1"><i class="fas fa-exclamation-triangle"></i> Stok habis, hapus dari keranjang</div>
                                @elseif($melebihiStok)
                                    <div class="text-danger small mt-1"><i class="fas fa-exclamation-triangle"></i> Melebihi sisa stok (tersisa {{ floatval($item['produk']->stok) }} {{ $item['produk']->satuan }})</div>
                                @endif
                            </td>
                            <td>
                                <p class="mb-0 fw-bold text-dark">Rp {{ number_format($item['harga_satuan'], 0, ',', '.') }}</p>
                                <small class="text-muted">/{{ $item['produk']->satuan }}</small>
                            </td>
                            <td>
                                <form action="{{ route('cart.update') }}" method="POST" class="qty-form d-inline-block">
                                    @csrf
                                    <input type="hidden" name="id_keranjang" value="{{ $item['cart_id'] }}">
                                    <div class="qty-box">
                                        <button type="button" class="qty-btn btn-minus" aria-label="Kurangi jumlah">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                        <input type="number" name="jumlah" class="qty-input"
                                               value="{{ floatval($item['jumlah']) }}"
                                               min="{{ $item['produk']->satuan === 'kg' ? '0.1' : '1' }}"
                                               max="{{ floatval($item['produk']->stok) }}"
                                               step="any"
                                               data-step="{{ $item['produk']->satuan === 'gram' ? 50 : 1 }}"
                                               data-min="{{ $item['produk']->satuan === 'kg' ? '0.1' : '1' }}"
                                               aria-label="Jumlah beli">
                                        <button type="button" class="qty-btn btn-plus" aria-label="Tambah jumlah">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                    <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                        Stok: {{ floatval($item['produk']->stok) }} {{ $item['produk']->satuan }}
                                    </div>
                                </form>
                            </td>
                            <td>
                                @if($item['potongan'] > 0)
                                    <span class="badge bg-danger mb-1">-{{ floatval($item['persen_diskon']) }}%</span>
                                    <div class="text-danger fw-bold small">- Rp {{ number_format($item['potongan'], 0, ',', '.') }}</div>
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">{{ $item['promo']->nama_promo ?? 'Promo' }}</small>
                                @else
                                    @if($item['promo'])
                                        <span class="text-muted small">Beli min. {{ floatval($item['promo']->min_jumlah) }} {{ $item['produk']->satuan }} utk diskon {{ floatval($item['promo']->persen_diskon) }}%</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                @endif
                            </td>
                            <td>
                                <p class="mb-0 fw-bold text-primary fs-6">
                                    Rp {{ number_format($item['subtotal_setelah_diskon'], 0, ',', '.') }}
                                </p>
                                @if($item['potongan'] > 0)
                                    <small class="text-muted text-decoration-line-through">Rp {{ number_format($item['subtotal_kotor'], 0, ',', '.') }}</small>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('cart.remove', $item['cart_id']) }}" method="POST" onsubmit="return confirm('Hapus buah {{ $item['produk']->nama_produk }} dari keranjang?')">
                                    @csrf
                                    <button type="submit" class="btn btn-md rounded-circle bg-light border text-danger" title="Hapus dari keranjang">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Ringkasan Total & Tombol Checkout -->
            <div class="row g-4 justify-content-between align-items-start mt-4">

                {{-- Kolom kiri: info tambahan --}}
                <div class="col-lg-6 col-md-12">
                    @php
                        $hampirDiskon = collect($cartCalculations['items'])->filter(
                            fn($i) => $i['promo'] && $i['potongan'] <= 0 && $i['jumlah'] < $i['promo']->min_jumlah
                        );
                    @endphp

                    @if($hampirDiskon->isNotEmpty())
                        <div class="alert alert-warning rounded-4 border-0 shadow-sm mb-4">
                            <h6 class="fw-bold mb-2"><i class="fas fa-tags me-2"></i>Hampir dapat diskon!</h6>
                            @foreach($hampirDiskon as $i)
                                <div class="small mb-1">
                                    Tambah <strong>{{ floatval($i['promo']->min_jumlah - $i['jumlah']) }} {{ $i['produk']->satuan }}</strong>
                                    {{ $i['produk']->nama_produk }} lagi untuk diskon
                                    <strong>{{ floatval($i['promo']->persen_diskon) }}%</strong>.
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="bg-light rounded-4 p-4 border shadow-sm mb-4">
                        <h5 class="fw-bold text-dark mb-3">Sebelum Checkout</h5>
                        <div class="d-flex mb-3">
                            <i class="fas fa-box-open text-primary mt-1 me-3"></i>
                            <div class="small text-muted">Stok buah disisihkan untuk Anda saat pesanan dikonfirmasi oleh toko.</div>
                        </div>
                        <div class="d-flex mb-3">
                            <i class="fas fa-truck text-primary mt-1 me-3"></i>
                            <div class="small text-muted">Pilih ambil di toko atau diantar saat checkout. Ongkos kirim dihitung otomatis sesuai area.</div>
                        </div>
                        <div class="d-flex">
                            <i class="fas fa-clock text-primary mt-1 me-3"></i>
                            <div class="small text-muted">Toko buka setiap hari pukul 07.30 - 21.30 WIB.</div>
                        </div>
                    </div>

                    <a href="{{ route('shop') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 text-dark">
                        <i class="fas fa-plus me-1"></i> Tambah Buah Lainnya
                    </a>
                </div>

                {{-- Kolom kanan: ringkasan belanja --}}
                <div class="col-sm-8 col-md-7 col-lg-6 col-xl-5">
                    <div class="bg-light rounded-4 p-4 border shadow-sm">
                        <h4 class="mb-1 fw-bold text-dark">Ringkasan Belanja</h4>
                        <p class="text-muted small mb-4"><span id="jumlah-dipilih">0</span> item dipilih</p>

                        <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                            <span class="text-muted">Total Subtotal:</span>
                            <span class="fw-bold text-dark" id="total-subtotal">Rp {{ number_format($cartCalculations['subtotal'], 0, ',', '.') }}</span>
                        </div>

                        <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                            <span class="text-success"><i class="fas fa-gift me-1"></i> Total Potongan Promo:</span>
                            <span class="fw-bold text-success" id="total-promo">- Rp {{ number_format($cartCalculations['total_diskon'], 0, ',', '.') }}</span>
                        </div>

                        <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                            <span class="text-muted">Ongkos Kirim:</span>
                            <span class="text-muted small font-italic">Dihitung saat checkout</span>
                        </div>

                        <div class="d-flex justify-content-between my-4 pt-2 border-top">
                            <h5 class="fw-bold mb-0 text-dark">Total Pembayaran:</h5>
                            <h4 class="fw-bold mb-0 text-primary" id="total-bayar">Rp {{ number_format($cartCalculations['total_bersih'], 0, ',', '.') }}</h4>
                        </div>

                        <div id="cart-warning" class="alert alert-danger small py-2 d-none"></div>

                        <form id="checkout-form" action="{{ route('checkout') }}" method="GET">
                            <button type="submit" id="btn-checkout" class="btn btn-primary rounded-pill px-4 py-3 text-uppercase text-white fw-bold w-100 shadow">
                                Lanjut ke Checkout <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        @endif
    </div>
</div>
<!-- Cart Page End -->
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkAll   = document.getElementById('check-all');
    const items      = () => document.querySelectorAll('.item-check');
    const STORE_KEY  = 'cart_unchecked';
    if (!checkAll) return;

    function formatRp(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }

    /* ---------- Simpan pilihan centang agar tidak reset saat halaman dimuat ulang ---------- */
    function saveSelection() {
        try {
            const unchecked = [...items()].filter(c => !c.checked).map(c => c.value);
            sessionStorage.setItem(STORE_KEY, JSON.stringify(unchecked));
        } catch (e) {}
    }
    function restoreSelection() {
        try {
            const unchecked = JSON.parse(sessionStorage.getItem(STORE_KEY) || '[]');
            items().forEach(c => { if (unchecked.includes(c.value)) c.checked = false; });
        } catch (e) {}
    }

    /* ---------- Hitung ringkasan hanya dari item yang dicentang ---------- */
    function hitungTotal() {
        let kotor = 0, potongan = 0, bersih = 0, adaMelebihiStok = false;
        const checked = document.querySelectorAll('.item-check:checked');

        checked.forEach(c => {
            kotor    += parseFloat(c.dataset.kotor)    || 0;
            potongan += parseFloat(c.dataset.potongan) || 0;
            bersih   += parseFloat(c.dataset.bersih)   || 0;
            if (c.dataset.over === '1') adaMelebihiStok = true;
        });

        document.getElementById('total-subtotal').textContent = formatRp(kotor);
        document.getElementById('total-promo').textContent    = '- ' + formatRp(potongan);
        document.getElementById('total-bayar').textContent    = formatRp(bersih);
        document.getElementById('jumlah-dipilih').textContent = checked.length;

        // Status checkbox "pilih semua": penuh / setengah / kosong
        const total = items().length;
        checkAll.checked = total > 0 && checked.length === total;
        checkAll.indeterminate = checked.length > 0 && checked.length < total;

        // Tombol checkout nonaktif jika tidak ada pilihan atau ada item melebihi stok
        const btn  = document.getElementById('btn-checkout');
        const warn = document.getElementById('cart-warning');
        let pesan = '';
        if (checked.length === 0) pesan = 'Pilih minimal satu buah untuk melanjutkan.';
        else if (adaMelebihiStok) pesan = 'Ada buah terpilih yang jumlahnya melebihi stok. Kurangi jumlahnya dulu.';

        btn.disabled = pesan !== '';
        warn.textContent = pesan;
        warn.classList.toggle('d-none', pesan === '');
    }

    checkAll.addEventListener('change', function () {
        items().forEach(c => c.checked = checkAll.checked);
        saveSelection();
        hitungTotal();
    });
    items().forEach(c => c.addEventListener('change', function () {
        saveSelection();
        hitungTotal();
    }));

    /* ---------- Tombol jumlah: +/- dan ketik manual ---------- */
    const timers = new WeakMap();

    function refreshButtons(box) {
        const input = box.querySelector('.qty-input');
        const min = parseFloat(input.dataset.min) || 1;
        const max = parseFloat(input.max) || 999999;
        const val = parseFloat(input.value) || min;
        box.querySelector('.btn-minus').disabled = val <= min;
        box.querySelector('.btn-plus').disabled  = val >= max;
    }

    // Kirim form setelah jeda singkat, jadi klik beruntun hanya memicu satu kali simpan
    function kirimSetelahJeda(form) {
        clearTimeout(timers.get(form));
        timers.set(form, setTimeout(() => { saveSelection(); form.submit(); }, 600));
    }

    document.querySelectorAll('.qty-form').forEach(form => {
        const box   = form.querySelector('.qty-box');
        const input = form.querySelector('.qty-input');
        const min   = parseFloat(input.dataset.min) || 1;
        const step  = parseFloat(input.dataset.step) || 1;
        const max   = parseFloat(input.max) || 999999;

        function setValue(v) {
            v = Math.min(Math.max(Math.round(v * 100) / 100, min), max);
            input.value = v;
            refreshButtons(box);
            kirimSetelahJeda(form);
        }

        form.querySelector('.btn-minus').addEventListener('click', () => setValue((parseFloat(input.value) || min) - step));
        form.querySelector('.btn-plus').addEventListener('click',  () => setValue((parseFloat(input.value) || min) + step));
        input.addEventListener('change', () => setValue(parseFloat(input.value) || min));
        form.addEventListener('submit', saveSelection);

        refreshButtons(box);
    });

    restoreSelection();
    hitungTotal();
});
</script>
@endsection
