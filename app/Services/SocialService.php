<?php

namespace App\Services;

class SocialService
{
    /**
     * Konfigurasi default link sosial media di footer.
     */
    public static function defaults(): array
    {
        return [
            'facebook' => [
                'key' => 'facebook',
                'label' => 'Facebook',
                'url' => 'https://www.facebook.com/share/14yV5jpWqRa/',
                'is_hidden' => false,
            ],
            'instagram' => [
                'key' => 'instagram',
                'label' => 'Instagram',
                'url' => 'https://www.instagram.com/xlhomefiberr',
                'is_hidden' => false,
            ],
            'tiktok' => [
                'key' => 'tiktok',
                'label' => 'TikTok',
                'url' => 'https://www.tiktok.com/',
                'is_hidden' => false,
            ],
            'email' => [
                'key' => 'email',
                'label' => 'Email',
                'url' => 'mailto:fadhilzul0328@gmail.com',
                'is_hidden' => false,
            ],
        ];
    }

    /**
     * Path file JSON penyimpanan data media sosial.
     */
    protected static function getStoragePath(): string
    {
        return storage_path('app/socials.json');
    }

    /**
     * Ambil seluruh konfigurasi media sosial (termasuk yang disembunyikan).
     */
    public static function all(): array
    {
        $defaults = self::defaults();
        $path = self::getStoragePath();

        if (! file_exists($path)) {
            return $defaults;
        }

        $saved = json_decode(file_get_contents($path), true);
        if (! is_array($saved)) {
            return $defaults;
        }

        $merged = [];
        foreach ($defaults as $key => $def) {
            if (isset($saved[$key])) {
                $merged[$key] = [
                    'key' => $key,
                    'label' => $def['label'],
                    'url' => trim($saved[$key]['url'] ?? $def['url']),
                    'is_hidden' => ! empty($saved[$key]['is_hidden']),
                ];
            } else {
                $merged[$key] = $def;
            }
        }

        return $merged;
    }

    /**
     * Ambil hanya media sosial yang aktif / visible dan memiliki URL.
     */
    public static function getVisible(): array
    {
        $all = self::all();

        return array_filter($all, function ($item) {
            return empty($item['is_hidden']) && ! empty($item['url']);
        });
    }

    /**
     * Simpan pembaruan data media sosial.
     */
    public static function save(array $socials): void
    {
        $current = self::all();

        foreach ($socials as $key => $data) {
            if (isset($current[$key])) {
                $current[$key]['url'] = trim($data['url'] ?? '');
                $current[$key]['is_hidden'] = ! empty($data['is_hidden']) && ($data['is_hidden'] === '1' || $data['is_hidden'] === 1 || $data['is_hidden'] === true);
            }
        }

        $dir = dirname(self::getStoragePath());
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents(self::getStoragePath(), json_encode($current, JSON_PRETTY_PRINT));
    }

    /**
     * Dapatkan SVG icon untuk media sosial tertentu.
     */
    public static function svg(string $key): string
    {
        return match ($key) {
            'facebook' => '<svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.5-3.88 3.78-3.88 1.1 0 2.25.2 2.25.2v2.47h-1.27c-1.25 0-1.64.77-1.64 1.56V12h2.8l-.45 2.89h-2.35v6.99A10 10 0 0 0 22 12Z"/></svg>',
            'instagram' => '<svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7Zm10 2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h10Zm-5 3.5A5.5 5.5 0 1 0 17.5 13 5.51 5.51 0 0 0 12 7.5Zm0 2A3.5 3.5 0 1 1 8.5 13 3.5 3.5 0 0 1 12 9.5Zm5.75-3a1.25 1.25 0 1 0 1.25 1.25A1.25 1.25 0 0 0 17.75 6.5Z"/></svg>',
            'tiktok' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6" fill="currentColor"><path d="M19.321 5.562a5.124 5.124 0 0 1-3.03-3.05A5.06 5.06 0 0 1 16.01 1h-4.02v14.16a2.91 2.91 0 0 1-2.92 2.91 2.91 2.91 0 0 1-2.91-2.91 2.91 2.91 0 0 1 2.91-2.91c.31 0 .61.05.89.14V8.28a7.1 7.1 0 0 0-.89-.06 6.94 6.94 0 1 0 6.94 6.94V8.04a9.05 9.05 0 0 0 5.29 1.7V5.73a5.1 5.1 0 0 1-1.98-.168Z"/></svg>',
            'email' => '<svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Zm0 2v.01L12 13 20 6.01V6H4Zm16 12V8.24l-7.4 6.17a1 1 0 0 1-1.28 0L4 8.24V18h16Z"/></svg>',
            default => '',
        };
    }
}
