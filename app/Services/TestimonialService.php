<?php

namespace App\Services;

class TestimonialService
{
    /**
     * Data default testimoni / komentar pelanggan.
     */
    public static function defaults(): array
    {
        return [
            [
                'id'        => 'testi_1',
                'name'      => 'Anisa Putri',
                'role'      => 'UI/UX Designer',
                'img'       => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=400&auto=format&fit=crop',
                'text'      => '“Instalasi cepat, sinyal stabil di semua ruangan. Streaming dan WFH jalan bareng tanpa buffering.”',
                'is_hidden' => false,
            ],
            [
                'id'        => 'testi_2',
                'name'      => 'Raka Mahendra',
                'role'      => 'Content Creator',
                'img'       => 'https://images.unsplash.com/photo-1502685104226-ee32379fefbe?q=80&w=400&auto=format&fit=crop',
                'text'      => '“Timnya responsif. Paket Family cukup untuk 5 perangkat aktif + TV box, anak-anak happy nonton.”',
                'is_hidden' => false,
            ],
            [
                'id'        => 'testi_3',
                'name'      => 'Agung Wijaya',
                'role'      => 'Photographer',
                'img'       => 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/66f2c7ac-8255-4693-8a1e-36b3763ca256.png',
                'text'      => '“Upgrade ke 150 Mbps bikin upload video kerjaan jauh lebih cepat. Worth it banget.”',
                'is_hidden' => false,
            ],
            [
                'id'        => 'testi_4',
                'name'      => 'Dwi Yuliana',
                'role'      => 'IT Support',
                'img'       => 'https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/64ebc3be-7cee-4704-90d4-ce9d3ce5dc60.png',
                'text'      => '“CS ramah, proses pasang rapi. Coverage Wi-Fi makin luas setelah dibantu setting.”',
                'is_hidden' => false,
            ],
        ];
    }

    /**
     * Path file JSON penyimpanan data komentar / testimoni.
     */
    protected static function getStoragePath(): string
    {
        return storage_path('app/testimonials.json');
    }

    /**
     * Ambil seluruh daftar testimoni.
     */
    public static function all(): array
    {
        $path = self::getStoragePath();
        if (!file_exists($path)) {
            return self::defaults();
        }

        $data = json_decode(file_get_contents($path), true);
        return is_array($data) ? $data : self::defaults();
    }

    /**
     * Ambil testimoni yang aktif / tidak disembunyikan.
     */
    public static function getVisible(): array
    {
        $all = self::all();
        return array_values(array_filter($all, function ($t) {
            return empty($t['is_hidden']);
        }));
    }

    /**
     * Simpan data seluruh testimoni.
     */
    public static function save(array $testimonials): void
    {
        $dir = dirname(self::getStoragePath());
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents(self::getStoragePath(), json_encode(array_values($testimonials), JSON_PRETTY_PRINT));
    }
}
