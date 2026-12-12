<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    // Batas stok dianggap "menipis" (sama dengan peringatan di dashboard admin)
    public const BATAS_MENIPIS = 10;
    public const BATAS_MENIPIS_GRAM = 500;

    protected $fillable = [
        'id_kategori',
        'nama_produk',
        'deskripsi',
        'satuan',
        'harga',
        'stok',
        'gambar',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'float',
            'stok' => 'float',
            'aktif' => 'boolean',
        ];
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function promos()
    {
        return $this->hasMany(Promo::class, 'id_produk', 'id_produk');
    }

    public function riwayatStok()
    {
        return $this->hasMany(RiwayatStok::class, 'id_produk', 'id_produk');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'id_produk', 'id_produk');
    }

    /**
     * Cari promo aktif untuk produk ini
     */
    public function getActivePromoAttribute()
    {
        $today = now()->toDateString();
        // Cek promo spesifik untuk produk ini
        $promo = Promo::where('aktif', 1)
            ->where('id_produk', $this->id_produk)
            ->whereDate('tanggal_mulai', '<=', $today)
            ->whereDate('tanggal_selesai', '>=', $today)
            ->first();

        // Jika tidak ada promo spesifik, cek promo global (id_produk null)
        if (!$promo) {
            $promo = Promo::where('aktif', 1)
                ->whereNull('id_produk')
                ->whereDate('tanggal_mulai', '<=', $today)
                ->whereDate('tanggal_selesai', '>=', $today)
                ->first();
        }

        return $promo;
    }

    /**
     * Status stok otomatis (tidak perlu disimpan di database).
     * Dipakai di Blade: $produk->is_habis, $produk->status_stok, dst.
     */
    public function getIsHabisAttribute(): bool
    {
        return $this->stok <= 0;
    }

    public function getLowStockThresholdAttribute(): float
    {
        return $this->satuan === 'gram' ? self::BATAS_MENIPIS_GRAM : self::BATAS_MENIPIS;
    }

    public function getIsMenipisAttribute(): bool
    {
        return $this->stok > 0 && $this->stok <= $this->low_stock_threshold;
    }

    public function getStatusStokAttribute(): string
    {
        if ($this->is_habis) {
            return 'habis';
        }

        return $this->is_menipis ? 'menipis' : 'tersedia';
    }

    public function getStatusStokLabelAttribute(): string
    {
        return match ($this->status_stok) {
            'habis' => 'HABIS',
            'menipis' => 'MENIPIS',
            default => 'TERSEDIA',
        };
    }

    public function getStatusStokBadgeAttribute(): string
    {
        return match ($this->status_stok) {
            'habis' => 'badge bg-danger',
            'menipis' => 'badge bg-warning text-dark',
            default => 'badge bg-success',
        };
    }

    /**
     * URL foto produk yang aman: kalau foto kosong atau file tidak ada,
     * otomatis memakai gambar cadangan (tidak jadi gambar rusak).
     */
    public function getFotoUrlAttribute(): string
    {
        $cadangan = asset('fruitables/img/fruite-item-5.jpg');

        if (empty($this->gambar)) {
            return $cadangan;
        }

        if (is_file(public_path('storage/products/' . $this->gambar))) {
            return asset('storage/products/' . $this->gambar);
        }

        if (is_file(public_path('fruitables/img/' . $this->gambar))) {
            return asset('fruitables/img/' . $this->gambar);
        }

        return $cadangan;
    }

     
    /**
     * URL gambar buah yang aman untuk file upload maupun gambar bawaan tema
     */
    public function getImageUrlAttribute(): string
    {
        if (!empty($this->gambar)) {
            if (is_file(public_path('storage/products/' . $this->gambar))) {
                return asset('storage/products/' . $this->gambar);
            }
            if (is_file(storage_path('app/public/products/' . $this->gambar))) {
                return asset('storage/products/' . $this->gambar);
            }

            // Perbaiki pemetaan gambar template bawaan yang sebelumnya tertukar
            $legacyMap = [
                'Apel Fuji Super' => ['fruite-item-5.jpg' => 'best-product-6.jpg'],
                'Anggur Red Globe' => ['fruite-item-2.jpg' => 'fruite-item-5.jpg'],
                'Alpukat Mentega Super' => ['fruite-item-6.jpg' => 'alpukat.jpg'],
                'Semangka Merah Non-Biji' => ['vegetable-item-6.jpg' => 'semangka.jpg'],
                'Stroberi Organik Ciwidey' => ['fruite-item-2.jpg' => 'featur-2.jpg'],
                'Melon Madu Golden' => [
                    'vegetable-item-3.jpg' => 'melon.jpg',
                    'vegetable-item-3.png' => 'melon.jpg',
                ],
            ];
            $mapped = $legacyMap[$this->nama_produk][$this->gambar] ?? null;
            if ($mapped && is_file(public_path('fruitables/img/' . $mapped))) {
                return asset('fruitables/img/' . $mapped);
            }

            if (is_file(public_path('fruitables/img/' . $this->gambar))) {
                return asset('fruitables/img/' . $this->gambar);
            }
            $pngFallback = preg_replace('/\.jpe?g$/i', '.png', $this->gambar);
            if ($pngFallback !== $this->gambar && is_file(public_path('fruitables/img/' . $pngFallback))) {
                return asset('fruitables/img/' . $pngFallback);
            }
        }

        return asset('fruitables/img/best-product-6.jpg');
    }
}
