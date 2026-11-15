<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageOptimizerService
{
    /**
     * Konversi dan kompres gambar ke format WebP dengan kualitas optimal.
     *
     * @param UploadedFile $file
     * @param string $destinationDir
     * @param string $prefix
     * @param int $quality
     * @return string Nama file baru (ekstensi .webp)
     */
    public static function optimizeToWebp(UploadedFile $file, string $destinationDir, string $prefix = 'poster', int $quality = 82): string
    {
        if (!is_dir($destinationDir)) {
            mkdir($destinationDir, 0755, true);
        }

        $filename = "{$prefix}_" . time() . '_' . Str::random(6) . '.webp';
        $outputPath = rtrim($destinationDir, '/') . '/' . $filename;
        $sourcePath = $file->getRealPath();

        // 1. Coba konversi via command line cwebp jika tersedia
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

        // 2. Fallback via PHP GD library jika mendukung imagewebp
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

        // 3. Fallback terakhir: simpan file apa adanya jika konversi gagal
        $fallbackExt = $file->getClientOriginalExtension() ?: 'png';
        $fallbackFilename = "{$prefix}_" . time() . '_' . Str::random(6) . ".{$fallbackExt}";
        $file->move($destinationDir, $fallbackFilename);

        return $fallbackFilename;
    }

    /**
     * Cek apakah utilitas cwebp tersedia di sistem.
     */
    protected static function hasCwebp(): bool
    {
        $check = @shell_exec('which cwebp 2>/dev/null');
        return !empty(trim((string) $check));
    }
}
