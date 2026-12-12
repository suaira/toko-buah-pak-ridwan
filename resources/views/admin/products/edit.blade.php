@extends('layouts.admin')

@section('title', 'Ubah Buah - Panel Pemilik')
@section('page_title', 'Perbarui Informasi Produk Buah')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-header bg-white py-3 px-4 border-bottom">
                <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-edit text-primary me-2"></i>Edit: {{ $produk->nama_produk }}</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.products.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Produk Buah <sup>*</sup></label>
                        <input type="text" name="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk', $produk->nama_produk) }}" required>
                        @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kategori <sup>*</sup></label>
                            <select name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror" required>
                                @foreach($kategoriList as $kat)
                                    <option value="{{ $kat->id_kategori }}" {{ old('id_kategori', $produk->id_kategori) == $kat->id_kategori ? 'selected' : '' }}>
                                        {{ $kat->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Satuan Penjualan <sup>*</sup></label>
                            <select name="satuan" id="satuanSelect" class="form-select @error('satuan') is-invalid @enderror" required>
                                <option value="kg" {{ old('satuan', $produk->satuan) == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                <option value="gram" {{ old('satuan', $produk->satuan) == 'gram' ? 'selected' : '' }}>Gram (gram)</option>
                                <option value="pcs" {{ old('satuan', $produk->satuan) == 'pcs' ? 'selected' : '' }}>Buah / Pack (pcs)</option>
                            </select>
                            @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Harga per Satuan (Rp) <sup>*</sup></label>
                            <input type="number" step="any" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $produk->harga) }}" min="0" required>
                            @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Sisa Stok Fisik (<span id="stokSatuanLabel">{{ $produk->satuan }}</span>) <sup>*</sup></label>
                            <input type="number" step="any" min="0" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', floatval($produk->stok)) }}" required>
                            @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-muted">Perubahan stok di sini akan otomatis dicatat ke riwayat stok.</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Ganti Foto Buah (Opsional)</label>
                        <div class="d-flex align-items-center mb-2">
                            <img src="{{ $produk->image_url }}" class="rounded me-3 border" style="width: 60px; height: 60px; object-fit: cover;" alt="{{ $produk->nama_produk }}">
                            <input type="file" name="gambar" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi Buah</label>
                        <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" name="aktif" value="1" class="form-check-input" id="checkAktif" {{ $produk->aktif ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="checkAktif">Tampilkan buah ini di katalog toko (Aktif)</label>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-5 text-white fw-bold shadow">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        const satuan = document.getElementById('satuanSelect');
        const label = document.getElementById('stokSatuanLabel');
        satuan?.addEventListener('change', function () {
            if (label) label.textContent = satuan.value;
        });
    })();
</script>
@endsection
