<?php

namespace Tests\Unit;

use App\Services\ImageOptimizerService;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ImageOptimizerServiceTest extends TestCase
{
    public function test_it_converts_image_to_webp_format(): void
    {
        // Buat file gambar dummy (PNG)
        $tempPng = tempnam(sys_get_temp_dir(), 'test_img_') . '.png';
        $img = imagecreatetruecolor(100, 100);
        $blue = imagecolorallocate($img, 0, 120, 255);
        imagefilledrectangle($img, 0, 0, 100, 100, $blue);
        imagepng($img, $tempPng);
        imagedestroy($img);

        $uploadedFile = new UploadedFile(
            $tempPng,
            'test_hero.png',
            'image/png',
            null,
            true
        );

        $targetDir = sys_get_temp_dir() . '/test_uploads';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $filename = ImageOptimizerService::optimizeToWebp($uploadedFile, $targetDir, 'hero_banner');

        $this->assertStringEndsWith('.webp', $filename);
        $targetPath = $targetDir . '/' . $filename;
        $this->assertFileExists($targetPath);

        // Verifikasi header file WebP (RIFF .... WEBP)
        $header = file_get_contents($targetPath, false, null, 0, 12);
        $this->assertStringStartsWith('RIFF', $header);
        $this->assertStringContainsString('WEBP', $header);

        // Cleanup
        @unlink($tempPng);
        @unlink($targetPath);
        @rmdir($targetDir);
    }
}
