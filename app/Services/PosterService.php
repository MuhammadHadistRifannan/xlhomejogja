<?php

namespace App\Services;

class PosterService
{
    /**
     * Definisi seluruh slot poster default di landing page.
     */
    public static function slots(): array
    {
        return [
            'site_logo' => [
                'label' => 'Logo Website',
                'section' => 'Navbar / Header',
                'description' => 'Logo yang tampil di navbar atas dengan latar belakang putih. Rekomendasi: format WebP/PNG background putih, rasio horizontal (misal 300×100px).',
                'default' => '',   // kosong = pakai teks "Xl | Home" bawaan
                'is_logo' => true,
            ],
            'site_favicon' => [
                'label' => 'Favicon (Icon Tab Browser)',
                'section' => 'Navbar / Header',
                'description' => 'Ikon kecil di tab browser & bookmark. Upload PNG transparan ukuran 32×32 atau 64×64px agar hasilnya bersih tanpa background.',
                'default' => '',
                'is_logo' => true,
            ],
            'hero_banner' => [
                'label' => 'Banner Promo Hero',
                'section' => 'Hero Section',
                'description' => 'Banner promo lebar yang terletak persis di bawah tombol Cek Area.',
                'default' => 'https://cdn.phototourl.com/member/2026-10-16-7d057154-6e53-4383-9a8f-bc284ca9d97e.png',
            ],
            'fwa_banner_1' => [
                'label' => 'Banner Wireless FWA (Atas)',
                'section' => 'Paket FWA Wireless',
                'description' => 'Banner promo 5G di bawah judul Paket Wireless.',
                'default' => 'https://www.image2url.com/r2/default/images/1786349065971-dd18e28f-ff6e-43b8-baa7-f78936da8f3b.png',
            ],
            'fwa_banner_3' => [
                'label' => 'Banner Wireless FWA (Tengah 2)',
                'section' => 'Paket FWA Wireless',
                'description' => 'Banner fitur perangkat/modem FWA.',
                'default' => 'https://www.image2url.com/r2/default/images/1785995744396-ba8ebcfa-36ac-420f-9517-2dab859c97d1.png',
            ],
            'fwa_banner_4' => [
                'label' => 'Banner Wireless FWA (Bawah)',
                'section' => 'Paket FWA Wireless',
                'description' => 'Banner penutup section paket wireless.',
                'default' => 'https://www.image2url.com/r2/default/images/1791428815463-6e324c8e-8ea3-4e76-87c8-07288507919d.jpg',
            ],
            'promo_1' => [
                'label' => 'Banner Promo Spesial 1',
                'section' => 'Promo Pelanggan',
                'description' => 'Poster promo diskon pelanggan.',
                'default' => 'https://www.image2url.com/r2/default/images/1779504319331-19825023-a90d-44ad-b551-966cf008b8b3.png',
            ],
            'promo_2' => [
                'label' => 'Banner Promo Spesial 2',
                'section' => 'Promo Pelanggan',
                'description' => 'Poster ketentuan dan rincian promo tambahan.',
                'default' => 'https://www.image2url.com/r2/default/images/1779505591349-bf0822dd-4463-4b8a-a8a5-7e93b6c154c2.png',
            ],
            'coverage_banner' => [
                'label' => 'Banner Coverage Area',
                'section' => 'Coverage Area',
                'description' => 'Banner promosi yang tampil di samping/bawah form Cek Coverage Area.',
                'default' => 'https://www.image2url.com/r2/default/images/1786067794115-ed971ec7-9db8-4211-8959-bba7013ab18a.png',
            ],
            'video_1_file' => [
                'label' => 'File / URL Video 1',
                'section' => 'Video Experience',
                'description' => 'Video vertikal (format 9:16) untuk video player 1. Format MP4/WebM maks 64MB atau URL video.',
                'default' => 'https://files.catbox.moe/zh4n91.mp4',
                'type' => 'video',
                'is_video' => true,
            ],
            'video_1_poster' => [
                'label' => 'Poster Thumbnail Video 1',
                'section' => 'Video Experience',
                'description' => 'Thumbnail cover sebelum video 1 diputar.',
                'default' => 'https://www.image2url.com/r2/default/images/1792124537502-e932d28b-c9c8-4558-80c9-16a95b15faaf.png',
                'type' => 'image',
                'is_video' => true,
            ],
            'video_2_file' => [
                'label' => 'File / URL Video 2',
                'section' => 'Video Experience',
                'description' => 'Video vertikal (format 9:16) untuk video player 2. Format MP4/WebM maks 64MB atau URL video.',
                'default' => 'https://files.catbox.moe/g4dulh.mp4',
                'type' => 'video',
                'is_video' => true,
            ],
            'video_2_poster' => [
                'label' => 'Poster Thumbnail Video 2',
                'section' => 'Video Experience',
                'description' => 'Thumbnail cover sebelum video 2 diputar.',
                'default' => 'https://www.image2url.com/r2/default/images/1779509062481-155fed39-1894-4f23-9b0b-e19a41ba7d12.png',
                'type' => 'image',
                'is_video' => true,
            ],
        ];
    }

    /**
     * Ambil path file json penyimpanan data poster.
     */
    protected static function getStoragePath(): string
    {
        return storage_path('app/posters.json');
    }

    /**
     * Ambil seluruh konfigurasi tersimpan.
     */
    public static function all(): array
    {
        $path = self::getStoragePath();
        if (! file_exists($path)) {
            return [];
        }

        $data = json_decode(file_get_contents($path), true);

        return is_array($data) ? $data : [];
    }

    /**
     * Cek apakah slot banner berstatus ditampilkan (visible).
     */
    public static function isVisible(string $key): bool
    {
        $saved = self::all();
        if (isset($saved["hide_{$key}"])) {
            return ! $saved["hide_{$key}"];
        }

        return true;
    }

    /**
     * Atur status visibilitas banner (Show / Hide).
     */
    public static function setVisibility(string $key, bool $visible): void
    {
        $saved = self::all();
        if ($visible) {
            unset($saved["hide_{$key}"]);
        } else {
            $saved["hide_{$key}"] = true;
        }

        $dir = dirname(self::getStoragePath());
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents(self::getStoragePath(), json_encode($saved, JSON_PRETTY_PRINT));
    }

    /**
     * Dapatkan URL poster untuk key tertentu (dengan fallback ke default).
     */
    public static function get(string $key): string
    {
        $saved = self::all();
        if (! empty($saved[$key])) {
            return $saved[$key];
        }

        $slots = self::slots();

        return $slots[$key]['default'] ?? '';
    }

    /**
     * Simpan nilai poster untuk slot tertentu.
     */
    public static function set(string $key, ?string $value): void
    {
        $saved = self::all();
        if ($value === null || trim($value) === '') {
            unset($saved[$key]);
        } else {
            $saved[$key] = trim($value);
        }

        $dir = dirname(self::getStoragePath());
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents(self::getStoragePath(), json_encode($saved, JSON_PRETTY_PRINT));
    }

    /**
     * Dapatkan pengaturan ukuran tombol Cek Coverage (sm, md, lg, xl).
     */
    public static function getCoverageButtonSize(): string
    {
        $saved = self::all();
        $size = $saved['coverage_button_size'] ?? 'md';

        return in_array($size, ['sm', 'md', 'lg', 'xl']) ? $size : 'md';
    }

    /**
     * Dapatkan class styling Tailwind berdasarkan ukuran tombol Cek Coverage.
     */
    public static function coverageButtonClasses(?string $size = null): array
    {
        $size = $size ?? self::getCoverageButtonSize();

        return match ($size) {
            'sm' => [
                'size' => 'sm',
                'label' => 'Kecil (Compact)',
                'form_btn' => 'py-2.5 px-4 text-sm rounded-xl',
                'floating_btn' => 'px-3.5 py-2.5 text-xs',
                'hero_btn' => 'px-4 py-2 text-sm rounded-lg',
            ],
            'lg' => [
                'size' => 'lg',
                'label' => 'Besar (Large)',
                'form_btn' => 'py-5 px-8 text-lg sm:text-xl rounded-2xl',
                'floating_btn' => 'px-6 py-4 text-base sm:text-lg',
                'hero_btn' => 'px-8 py-4 text-lg rounded-2xl',
            ],
            'xl' => [
                'size' => 'xl',
                'label' => 'Ekstra Besar (Jumbo)',
                'form_btn' => 'py-6 px-10 text-xl sm:text-2xl font-black rounded-3xl',
                'floating_btn' => 'px-7 py-5 text-lg font-black',
                'hero_btn' => 'px-10 py-5 text-xl font-black rounded-3xl',
            ],
            default => [ // 'md'
                'size' => 'md',
                'label' => 'Sedang (Standar)',
                'form_btn' => 'py-4 px-6 text-base rounded-2xl',
                'floating_btn' => 'px-5 py-4 text-sm sm:text-base',
                'hero_btn' => 'px-6 py-3 text-base rounded-xl',
            ],
        };
    }
}
