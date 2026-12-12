<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

class StoreInfo
{
    public static function defaults(): array
    {
        return [
            'judul_halaman' => 'Hubungi Toko Buah Pak Ridwan',
            'deskripsi_singkat' => 'Kami selalu siap menyajikan buah-buahan kualitas terbaik untuk masyarakat Pekanbaru dan sekitarnya. Jika ada pertanyaan mengenai ketersediaan buah, pesanan parsel khusus, atau informasi layanan toko, silakan lihat detail lengkap di bawah ini.',
            'judul_tentang' => 'Tentang Toko Buah Pak Ridwan',
            'tagline' => 'Segar Langsung dari Kebun Pilihan',
            'tentang_toko' => 'Toko Buah Pak Ridwan hadir melayani kebutuhan buah segar harian keluarga di Pekanbaru dan sekitarnya. Setiap buah disortir langsung setiap pagi untuk menjaga kesegaran, rasa manis alami, dan kualitas terbaik—baik untuk konsumsi harian, jus sehat, maupun parsel acara spesial.',
            'alamat' => 'Jl. Umban Sari / Sail, Kec. Rumbai, Kota Pekanbaru, Riau 28265',
            'email' => 'admin@tokobuahpakridwan.com',
            'telepon' => '+62 812-3456-7890',
            'catatan_telepon' => 'Layanan Cepat',
            'instagram' => '@rdwbuahsegar2',
            'jam_operasional' => 'Senin - Minggu: 07.30 - 21.30 WIB',
            'keunggulan' => [
                'Sortir kesegaran setiap pagi',
                'Timbangan akurat & harga jujur',
                'Belanja online atau langsung di toko',
                'Pengemasan rapi & aman diantar',
            ],
            'info_tambahan' => [],
        ];
    }

    public static function path(): string
    {
        return storage_path('app/store_info.json');
    }

    public static function all(): array
    {
        $defaults = self::defaults();
        $path = self::path();

        if (!File::exists($path)) {
            return $defaults;
        }

        $decoded = json_decode(File::get($path), true);
        if (!is_array($decoded)) {
            return $defaults;
        }

        $merged = array_merge($defaults, $decoded);

        if (empty($merged['keunggulan']) || !is_array($merged['keunggulan'])) {
            $merged['keunggulan'] = $defaults['keunggulan'];
        }

        if (!isset($merged['info_tambahan']) || !is_array($merged['info_tambahan'])) {
            $merged['info_tambahan'] = [];
        }

        return $merged;
    }

    public static function save(array $data): array
    {
        $current = self::all();
        $updated = array_merge($current, $data);

        File::ensureDirectoryExists(dirname(self::path()));
        File::put(
            self::path(),
            json_encode($updated, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        return $updated;
    }

    public static function whatsappUrl(?string $telepon = null): string
    {
        $digits = preg_replace('/\D+/', '', $telepon ?? self::all()['telepon']);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '62') && $digits !== '') {
            $digits = '62' . $digits;
        }

        return 'https://wa.me/' . ($digits ?: '6281234567890');
    }

    public static function instagramUrl(?string $instagram = null): string
    {
        $raw = trim((string) ($instagram ?? self::all()['instagram'] ?? '@rdwbuahsegar2'));
        if ($raw === '') {
            return 'https://www.instagram.com/rdwbuahsegar2/';
        }

        if (preg_match('/^https?:\/\//i', $raw)) {
            return $raw;
        }

        $handle = ltrim($raw, '@/');
        return 'https://www.instagram.com/' . ($handle !== '' ? $handle : 'rdwbuahsegar2') . '/';
    }
}
