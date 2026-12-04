<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    // Batas waktu (menit) sebelum pesanan online dianggap terlambat dikonfirmasi
    public const BATAS_MENIT = 30;

    protected $fillable = [
        'kode_pesanan',
        'id_pelanggan',
        'id_kasir',
        'sumber',
        'metode_ambil',
        'id_area',
        'alamat_antar',
        'catatan',
        'status',
        'subtotal',
        'total_diskon',
        'ongkir',
        'total_bayar',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'float',
            'total_diskon' => 'float',
            'ongkir' => 'float',
            'total_bayar' => 'float',
        ];
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'id_kasir', 'id');
    }

    public function area()
    {
        return $this->belongsTo(AreaAntar::class, 'id_area', 'id_area');
    }

    public function details()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }

    // Dipakai di controller: Pesanan::terlambat()->count()
    public function scopeTerlambat($query)
    {
        return $query->where('status', 'menunggu')
            ->where('sumber', 'online')
            ->where('created_at', '<', now()->subMinutes(self::BATAS_MENIT));
    }

    // Dipakai di Blade: $order->is_terlambat
    public function getIsTerlambatAttribute(): bool
    {
        return $this->sumber === 'online'
            && $this->status === 'menunggu'
            && $this->created_at->lt(now()->subMinutes(self::BATAS_MENIT));
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'badge-soft badge-soft-warning',
            'dikonfirmasi' => 'badge-soft badge-soft-info',
            'diproses' => 'badge-soft badge-soft-primary',
            'siap' => 'badge-soft badge-soft-secondary',
            'dikirim' => 'badge-soft badge-soft-info',
            'selesai' => 'badge-soft badge-soft-success',
            'dibatalkan' => 'badge-soft badge-soft-danger',
            'ditolak' => 'badge-soft badge-soft-danger',
            default => 'badge-soft badge-soft-secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'Menunggu Konfirmasi',
            'dikonfirmasi' => 'Dikonfirmasi',
            'diproses' => 'Sedang Diproses',
            'siap' => 'Siap Diambil di Toko',
            'dikirim' => 'Sedang Diantar Kurir',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            'ditolak' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }
}