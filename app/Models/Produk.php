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

    public function getIsMenipisAttribute(): bool
    {
        return $this->stok > 0 && $this->stok <= self::BATAS_MENIPIS;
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
}