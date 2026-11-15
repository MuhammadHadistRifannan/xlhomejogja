<?php

namespace Tests\Feature;

use App\Services\SocialService;
use Tests\TestCase;

class SocialMediaTest extends TestCase
{
    protected function tearDown(): void
    {
        @unlink(storage_path('app/socials.json'));
        parent::tearDown();
    }

    public function test_admin_can_update_social_media_links_and_toggle_visibility(): void
    {
        $payload = [
            'socials' => [
                'facebook' => [
                    'url' => 'https://facebook.com/custompage',
                    'is_hidden' => '0',
                ],
                'instagram' => [
                    'url' => 'https://instagram.com/custompage',
                    'is_hidden' => '0',
                ],
                'tiktok' => [
                    'url' => 'https://tiktok.com/@custompage',
                    'is_hidden' => '1',
                ],
                'email' => [
                    'url' => 'mailto:admin@xlhome.id',
                    'is_hidden' => '0',
                ],
            ],
        ];

        $response = $this->withSession(['admin_authenticated' => true])
            ->post(route('admin.posters.update'), $payload);

        $response->assertRedirect(route('admin.dashboard'));

        $saved = SocialService::all();
        $this->assertEquals('https://facebook.com/custompage', $saved['facebook']['url']);
        $this->assertEquals('https://instagram.com/custompage', $saved['instagram']['url']);
        $this->assertTrue($saved['tiktok']['is_hidden']);
        $this->assertEquals('mailto:admin@xlhome.id', $saved['email']['url']);

        $visible = SocialService::getVisible();
        $this->assertArrayHasKey('facebook', $visible);
        $this->assertArrayHasKey('instagram', $visible);
        $this->assertArrayNotHasKey('tiktok', $visible);
        $this->assertArrayHasKey('email', $visible);
    }

    public function test_footer_renders_updated_social_links_and_navbar_is_fixed(): void
    {
        SocialService::save([
            'facebook' => [
                'url' => 'https://facebook.com/mycustomfb',
                'is_hidden' => '0',
            ],
            'tiktok' => [
                'url' => 'https://tiktok.com/@mycustomtiktok',
                'is_hidden' => '1',
            ],
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('https://facebook.com/mycustomfb');
        $response->assertDontSee('https://tiktok.com/@mycustomtiktok');

        // Check that navbar has fixed top classes
        $response->assertSee('fixed top-0');
        $response->assertSee('pt-16');
    }
}
