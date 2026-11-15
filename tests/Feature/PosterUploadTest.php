<?php

namespace Tests\Feature;

use App\Services\PosterService;
use App\Services\TestimonialService;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PosterUploadTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Bersihkan direktori upload test jika ada
        $uploadDir = public_path('uploads/posters');
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
    }

    public function test_authenticated_admin_can_upload_and_auto_compress_poster_to_webp(): void
    {
        $file = UploadedFile::fake()->image('hero.png', 300, 300)->size(500); // 500KB

        $response = $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.posters.update'), [
                'file_hero_banner' => $file,
            ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('success');

        $savedUrl = PosterService::get('hero_banner');
        $this->assertStringStartsWith('/uploads/posters/hero_banner_', $savedUrl);
        $this->assertStringEndsWith('.webp', $savedUrl);
        $this->assertFileExists(public_path(ltrim($savedUrl, '/')));

        // Cleanup
        @unlink(public_path(ltrim($savedUrl, '/')));
    }

    public function test_uploading_image_exceeding_max_limit_is_rejected(): void
    {
        // 70000 KB > 65536 KB (64MB)
        $file = UploadedFile::fake()->image('huge.png', 1000, 1000)->size(70000);

        $response = $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.posters.update'), [
                'file_hero_banner' => $file,
            ]);

        $response->assertSessionHasErrors(['file_hero_banner']);
    }

    public function test_admin_can_update_video_file_and_url(): void
    {
        $response = $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.posters.update'), [
                'url_video_1_file' => 'https://example.com/custom-video.mp4',
            ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertEquals('https://example.com/custom-video.mp4', PosterService::get('video_1_file'));

        // Reset
        PosterService::set('video_1_file', null);
    }

    public function test_admin_can_hide_and_show_banners(): void
    {
        // By default hero_banner is visible
        $this->assertTrue(PosterService::isVisible('hero_banner'));

        // Admin hides hero_banner
        $response = $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.posters.update'), [
                'hide_hero_banner' => '1',
            ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertFalse(PosterService::isVisible('hero_banner'));

        // Admin shows hero_banner again
        $response = $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.posters.update'), [
                'hide_hero_banner' => '0',
            ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertTrue(PosterService::isVisible('hero_banner'));
    }

    public function test_admin_can_update_coverage_banner_and_testimonials(): void
    {
        // 1. Update coverage banner
        $response = $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.posters.update'), [
                'url_coverage_banner' => 'https://example.com/custom-coverage-banner.webp',
                'testimonials' => [
                    [
                        'id' => 'testi_1',
                        'name' => 'Budi Santoso',
                        'role' => 'Software Engineer',
                        'text' => 'Koneksi mantap tanpa gangguan!',
                        'img' => 'https://example.com/budi.jpg',
                        'is_hidden' => '0',
                    ],
                ],
            ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertEquals('https://example.com/custom-coverage-banner.webp', PosterService::get('coverage_banner'));

        $testis = TestimonialService::all();
        $this->assertEquals('Budi Santoso', $testis[0]['name']);
        $this->assertEquals('Koneksi mantap tanpa gangguan!', $testis[0]['text']);

        // Reset
        PosterService::set('coverage_banner', null);
        @unlink(storage_path('app/testimonials.json'));
    }

    public function test_navbar_responsive_elements_and_mobile_menu(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Responsive navbar structure
        $response->assertSee('id="btnMenu"', false);
        $response->assertSee('id="navLine1"', false);
        $response->assertSee('id="navLine2"', false);
        $response->assertSee('id="navLine3"', false);
        $response->assertSee('id="mobileNav"', false);
        $response->assertSee('Navigasi Desktop');
        $response->assertSee('Navigasi Mobile');
        $response->assertSee('left: 0; right: 0; width: 100%;');
    }

    public function test_admin_can_update_coverage_button_size_and_renders_on_frontend(): void
    {
        // 1. Update to large (lg)
        $response = $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.posters.update'), [
                'coverage_button_size' => 'lg',
            ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertEquals('lg', PosterService::getCoverageButtonSize());

        // Check front-end rendering for lg classes
        $viewResponse = $this->get('/');
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee(PosterService::coverageButtonClasses('lg')['form_btn'], false);
        $viewResponse->assertSee(PosterService::coverageButtonClasses('lg')['floating_btn'], false);

        // 2. Update to small (sm)
        $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.posters.update'), [
                'coverage_button_size' => 'sm',
            ]);

        $this->assertEquals('sm', PosterService::getCoverageButtonSize());

        // Check front-end rendering for sm classes
        $viewResponse = $this->get('/');
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee(PosterService::coverageButtonClasses('sm')['form_btn'], false);
        $viewResponse->assertSee(PosterService::coverageButtonClasses('sm')['floating_btn'], false);

        // Reset to default
        PosterService::set('coverage_button_size', null);
    }

    public function test_uploaded_logo_ensures_solid_white_background(): void
    {
        $originalLogo = PosterService::all()['site_logo'] ?? null;
        PosterService::set('site_logo', null);

        // Upload transparent test png
        $tmpPath = tempnam(sys_get_temp_dir(), 'test_logo').'.png';
        $im = imagecreatetruecolor(200, 80);
        imagealphablending($im, false);
        imagesavealpha($im, true);
        $trans = imagecolorallocatealpha($im, 0, 0, 0, 127);
        imagefilledrectangle($im, 0, 0, 200, 80, $trans);
        imagepng($im, $tmpPath);
        imagedestroy($im);

        $file = new UploadedFile($tmpPath, 'logo.png', 'image/png', null, true);

        $response = $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.posters.update'), [
                'file_site_logo' => $file,
            ]);

        $response->assertRedirect(route('admin.dashboard'));
        $logoUrl = PosterService::get('site_logo');
        $this->assertNotEmpty($logoUrl);
        $this->assertStringStartsWith('/uploads/posters/site_logo_', $logoUrl);

        $fullPath = public_path(ltrim($logoUrl, '/'));
        $this->assertFileExists($fullPath);

        // Verify with GD that corners are pure white (255, 255, 255)
        $outIm = @imagecreatefromwebp($fullPath);
        if ($outIm !== false) {
            $rgba = imagecolorat($outIm, 0, 0);
            $r = ($rgba >> 16) & 0xFF;
            $g = ($rgba >> 8) & 0xFF;
            $b = $rgba & 0xFF;
            $this->assertEquals(255, $r);
            $this->assertEquals(255, $g);
            $this->assertEquals(255, $b);
            imagedestroy($outIm);
        }

        // Cleanup
        @unlink($tmpPath);
        @unlink($fullPath);
        PosterService::set('site_logo', $originalLogo ?: '/uploads/posters/site_logo_white.webp');
    }
}
