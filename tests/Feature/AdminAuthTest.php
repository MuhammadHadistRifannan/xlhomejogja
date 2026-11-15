<?php

namespace Tests\Feature;

use App\Services\AdminAuthService;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Bersihkan admin.json jika ada sisa test sebelumnya
        $adminFile = storage_path('app/admin.json');
        if (file_exists($adminFile)) {
            @unlink($adminFile);
        }
    }

    protected function tearDown(): void
    {
        $adminFile = storage_path('app/admin.json');
        if (file_exists($adminFile)) {
            @unlink($adminFile);
        }
        parent::tearDown();
    }

    public function test_admin_can_login_with_default_env_credentials(): void
    {
        $response = $this->post(route('admin.login.submit'), [
            'username' => 'admin',
            'password' => 'adminxlhome',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertTrue(session('admin_authenticated'));
        $this->assertEquals('admin', session('admin_user'));
    }

    public function test_admin_cannot_login_with_wrong_password(): void
    {
        $response = $this->post(route('admin.login.submit'), [
            'username' => 'admin',
            'password' => 'salah-password',
        ]);

        $response->assertRedirect();
        $this->assertFalse(session('admin_authenticated', false));
        $response->assertSessionHas('error');
    }

    public function test_authenticated_admin_can_change_password(): void
    {
        $response = $this->withSession(['admin_authenticated' => true, 'admin_user' => 'admin'])
            ->post(route('admin.password.update'), [
                'current_password' => 'adminxlhome',
                'password' => 'passwordBaruSuperAman123!',
                'password_confirmation' => 'passwordBaruSuperAman123!',
            ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('success');

        // Pastikan admin.json dibuat dan berisi hash
        $adminFile = storage_path('app/admin.json');
        $this->assertFileExists($adminFile);

        // Coba login dengan password lama (harus gagal)
        $this->post(route('admin.logout'));
        $failResponse = $this->post(route('admin.login.submit'), [
            'username' => 'admin',
            'password' => 'adminxlhome',
        ]);
        $failResponse->assertSessionHas('error');

        // Coba login dengan password baru (harus berhasil)
        $successResponse = $this->post(route('admin.login.submit'), [
            'username' => 'admin',
            'password' => 'passwordBaruSuperAman123!',
        ]);
        $successResponse->assertRedirect(route('admin.dashboard'));
    }

    public function test_changing_password_with_incorrect_current_password_fails(): void
    {
        $response = $this->withSession(['admin_authenticated' => true, 'admin_user' => 'admin'])
            ->post(route('admin.password.update'), [
                'current_password' => 'passwordSalah123',
                'password' => 'passwordBaruSuperAman123!',
                'password_confirmation' => 'passwordBaruSuperAman123!',
            ]);

        $response->assertSessionHas('error');
    }
}
