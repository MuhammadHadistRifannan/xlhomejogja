<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageOptimizerService
{
    /**
     * Konversi dan kompres gambar ke format WebP dengan kualitas optimal.
     *
     * @return string Nama file baru (ekstensi .webp)
     */
    public static function optimizeToWebp(UploadedFile $file, string $destinationDir, string $prefix = 'poster', int $quality = 82): string
    {
        if (! is_dir($destinationDir)) {
            mkdir($destinationDir, 0755, true);
        }

        $filename = "{$prefix}_".time().'_'.Str::random(6).'.webp';
        $outputPath = rtrim($destinationDir, '/').'/'.$filename;
        $sourcePath = $file->getRealPath();

        // 1. Jika untuk logo website, pastikan background tetap putih solid (tidak transparan)
        if ($prefix === 'site_logo' && function_exists('imagewebp')) {
            $content = file_get_contents($sourcePath);
            if ($content !== false) {
                $image = @imagecreatefromstring($content);
                if ($image !== false) {
                    $whiteImage = self::ensureWhiteBackground($image);
                    $success = imagewebp($whiteImage, $outputPath, 95);
                    imagedestroy($image);
                    imagedestroy($whiteImage);

                    if ($success && file_exists($outputPath) && filesize($outputPath) > 0) {
                        return $filename;
                    }
                }
            }
        }

        // 2. Jika untuk favicon, hilangkan background putih secara otomatis
        if ($prefix === 'site_favicon' && function_exists('imagewebp')) {
            $content = file_get_contents($sourcePath);
            if ($content !== false) {
                $image = @imagecreatefromstring($content);
                if ($image !== false) {
                    self::removeWhiteBackground($image);
                    $success = imagewebp($image, $outputPath, 100);
                    imagedestroy($image);

                    if ($success && file_exists($outputPath) && filesize($outputPath) > 0) {
                        return $filename;
                    }
                }
            }
        }

        // 2. Coba konversi via command line cwebp jika tersedia
        if (self::hasCwebp()) {
            $cmd = sprintf(
                'cwebp -quiet -q %d %s -o %s 2>&1',
                $quality,
                escapeshellarg($sourcePath),
                escapeshellarg($outputPath)
            );
            exec($cmd, $output, $returnCode);

            if ($returnCode === 0 && file_exists($outputPath) && filesize($outputPath) > 0) {
                return $filename;
            }
        }

        // 3. Fallback via PHP GD library jika mendukung imagewebp
        if (function_exists('imagewebp')) {
            $content = file_get_contents($sourcePath);
            if ($content !== false) {
                $image = @imagecreatefromstring($content);
                if ($image !== false) {
                    imagepalettetotruecolor($image);
                    imagealphablending($image, false);
                    imagesavealpha($image, true);

                    $success = imagewebp($image, $outputPath, $quality);
                    imagedestroy($image);

                    if ($success && file_exists($outputPath) && filesize($outputPath) > 0) {
                        return $filename;
                    }
                }
            }
        }

        // 4. Fallback terakhir: simpan file apa adanya jika konversi gagal
        $fallbackExt = $file->getClientOriginalExtension() ?: 'png';
        $fallbackFilename = "{$prefix}_".time().'_'.Str::random(6).".{$fallbackExt}";
        $file->move($destinationDir, $fallbackFilename);

        return $fallbackFilename;
    }

    /**
     * Cek apakah utilitas cwebp tersedia di sistem.
     */
    protected static function hasCwebp(): bool
    {
        $check = @shell_exec('which cwebp 2>/dev/null');

        return ! empty(trim((string) $check));
    }

    /**
     * Hilangkan background putih dan buat transparan menggunakan GD.
     *
     * @param  \GdImage|resource  $image
     */
    public static function removeWhiteBackground(&$image): void
    {
        $w = imagesx($image);
        $h = imagesy($image);

        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);

        for ($x = 0; $x < $w; $x++) {
            for ($y = 0; $y < $h; $y++) {
                $rgba = imagecolorat($image, $x, $y);
                $r = ($rgba >> 16) & 0xFF;
                $g = ($rgba >> 8) & 0xFF;
                $b = $rgba & 0xFF;
                $a = ($rgba >> 24) & 0x7F;

                // Hitung jarak Euclidian dari warna putih murni
                $dist = sqrt((255 - $r) ** 2 + (255 - $g) ** 2 + (255 - $b) ** 2);

                if ($dist < 25) {
                    // Transparan penuh (127 di GD)
                    $color = imagecolorallocatealpha($image, 0, 0, 0, 127);
                    imagesetpixel($image, $x, $y, $color);
                } elseif ($dist < 65) {
                    // Transisi halus (antialiasing)
                    $alphaRatio = ($dist - 25) / 40.0;
                    $gdAlpha = (int) round((1 - $alphaRatio) * 127);
                    $color = imagecolorallocatealpha($image, $r, $g, $b, max($a, $gdAlpha));
                    imagesetpixel($image, $x, $y, $color);
                }
            }
        }
    }

    /**
     * Pastikan gambar memiliki background putih solid (tidak transparan).
     *
     * @param  \GdImage|resource  $image
     * @return \GdImage|resource
     */
    public static function ensureWhiteBackground($image)
    {
        $w = imagesx($image);
        $h = imagesy($image);

        $canvas = imagecreatetruecolor($w, $h);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefilledrectangle($canvas, 0, 0, $w, $h, $white);

        imagealphablending($canvas, true);
        imagecopy($canvas, $image, 0, 0, 0, 0, $w, $h);

        return $canvas;
    }
}
