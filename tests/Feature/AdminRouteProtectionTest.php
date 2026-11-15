<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminRouteProtectionTest extends TestCase
{
    public function test_admin_route_uses_configured_prefix(): void
    {
        // Jalankan request ke route login yang digenerate oleh named route
        $loginUrl = route('admin.login');
        $response = $this->get($loginUrl);

        $response->assertStatus(200);
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }

    public function test_login_endpoint_has_rate_limiting(): void
    {
        $loginUrl = route('admin.login.submit');

        // Lakukan 5 percobaan login gagal
        for ($i = 0; $i < 5; $i++) {
            $this->post($loginUrl, [
                'username' => 'admin',
                'password' => 'wrong-pass',
            ]);
        }

        // Percobaan ke-6 harus ditolak oleh throttle (HTTP 429 Too Many Requests)
        $rateLimitedResponse = $this->post($loginUrl, [
            'username' => 'admin',
            'password' => 'wrong-pass',
        ]);

        $rateLimitedResponse->assertStatus(429);
    }

    public function test_decoy_returns_404_when_route_is_not_admin(): void
    {
        $currentPrefix = trim((string) env('ADMIN_PATH', 'admin'), '/');
        if ($currentPrefix !== 'admin') {
            $response = $this->get('/admin/login');
            $response->assertStatus(404);

            $secretResponse = $this->get("/{$currentPrefix}/login");
            $secretResponse->assertStatus(200);
        } else {
            \Illuminate\Support\Env::getRepository()->set('ADMIN_PATH', 'secret-portal');
            $this->refreshApplication();

            try {
                $response = $this->get('/admin/login');
                $response->assertStatus(404);

                $secretResponse = $this->get('/secret-portal/login');
                $secretResponse->assertStatus(200);
            } finally {
                \Illuminate\Support\Env::getRepository()->set('ADMIN_PATH', 'admin');
                $this->refreshApplication();
            }
        }
    }
}
