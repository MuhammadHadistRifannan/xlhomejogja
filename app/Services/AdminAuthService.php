<?php

namespace App\Services;

use Illuminate\Support\Facades\Hash;

class AdminAuthService
{
    /**
     * Path file penyimpanan kredensial admin.
     */
    protected static function getStoragePath(): string
    {
        return storage_path('app/admin.json');
    }

    /**
     * Ambil kredensial admin saat ini (dari file storage atau fallback .env).
     */
    public static function getCredentials(): array
    {
        $path = self::getStoragePath();
        if (file_exists($path)) {
            $data = json_decode(file_get_contents($path), true);
            if (is_array($data) && !empty($data['username']) && !empty($data['password_hash'])) {
                return $data;
            }
        }

        // Fallback default ke .env jika file storage belum ada
        return [
            'username' => env('ADMIN_USER', 'admin'),
            'password_hash' => null, // Tandai belum di-hash
        ];
    }

    /**
     * Verifikasi kecocokan username dan password.
     */
    public static function attempt(string $username, string $password): bool
    {
        $credentials = self::getCredentials();

        // Cek username
        if ($username !== $credentials['username']) {
            return false;
        }

        // Cek password hash jika sudah pernah diubah
        if (!empty($credentials['password_hash'])) {
            return Hash::check($password, $credentials['password_hash']);
        }

        // Fallback cek password plain-text dari .env
        $fallbackPass = env('ADMIN_PASSWORD', 'adminxlhome');
        return $password === $fallbackPass;
    }

    /**
     * Ubah kata sandi admin dan simpan hash Bcrypt ke storage.
     */
    public static function changePassword(string $username, string $currentPassword, string $newPassword): bool
    {
        // Validasi kata sandi lama terlebih dahulu
        if (!self::attempt($username, $currentPassword)) {
            return false;
        }

        $dir = dirname(self::getStoragePath());
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $payload = [
            'username' => $username,
            'password_hash' => Hash::make($newPassword),
            'updated_at' => date('c'),
        ];

        return file_put_contents(self::getStoragePath(), json_encode($payload, JSON_PRETTY_PRINT)) !== false;
    }
}
