<?php

namespace App\Http\Controllers;

use App\Services\AdminAuthService;
use App\Services\ImageOptimizerService;
use App\Services\PosterService;
use App\Services\SocialService;
use App\Services\TestimonialService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * Tampilkan halaman login CMS.
     */
    public function showLogin()
    {
        if (session('admin_authenticated')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    /**
     * Proses autentikasi berbasis AdminAuthService (Bcrypt / storage / .env).
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = $request->input('username');
        $password = $request->input('password');

        if (AdminAuthService::attempt($username, $password)) {
            $request->session()->regenerate();
            $request->session()->put('admin_authenticated', true);
            $request->session()->put('admin_user', $username);

            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang di Panel CMS XL SATU.');
        }

        return back()->withInput($request->only('username'))->with('error', 'Username atau Password salah!');
    }

    /**
     * Ubah kata sandi admin (Bcrypt).
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $username = session('admin_user', 'admin');
        $currentPass = $request->input('current_password');
        $newPass = $request->input('password');

        if (AdminAuthService::changePassword($username, $currentPass, $newPass)) {
            return redirect()->route('admin.dashboard')->with('success', 'Kata sandi admin berhasil diperbarui.');
        }

        return back()->with('error', 'Kata sandi saat ini salah!');
    }

    /**
     * Proses logout admin.
     */
    public function logout(Request $request)
    {
        $request->session()->forget(['admin_authenticated', 'admin_user']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Anda telah berhasil keluar.');
    }

    /**
     * Tampilkan dashboard pengelola poster CMS.
     */
    public function dashboard()
    {
        $slots = PosterService::slots();
        $saved = PosterService::all();
        $testimonials = TestimonialService::all();
        $socials = SocialService::all();
        $coverageButtonSize = PosterService::getCoverageButtonSize();

        return view('admin.dashboard', compact('slots', 'saved', 'testimonials', 'socials', 'coverageButtonSize'));
    }

    /**
     * Simpan perubahan poster (file upload atau custom URL).
     */
    public function update(Request $request)
    {
        $slots = PosterService::slots();

        // Validasi tipe file gambar atau video, maks 64MB
        $validationRules = [];
        $validationMessages = [];
        foreach ($slots as $key => $slotInfo) {
            $isTypeVideo = ($slotInfo['type'] ?? '') === 'video';
            if ($isTypeVideo) {
                $validationRules["file_{$key}"] = 'nullable|mimetypes:video/mp4,video/webm,video/ogg,video/quicktime|max:65536';
                $validationMessages["file_{$key}.mimetypes"] = "File untuk {$slotInfo['label']} harus berupa video (MP4, WebM, QuickTime).";
                $validationMessages["file_{$key}.max"] = "Ukuran video {$slotInfo['label']} tidak boleh lebih dari 64MB.";
            } else {
                $validationRules["file_{$key}"] = 'nullable|image|max:65536';
                $validationMessages["file_{$key}.image"] = "File untuk {$slotInfo['label']} harus berupa gambar.";
                $validationMessages["file_{$key}.max"] = "Ukuran gambar {$slotInfo['label']} tidak boleh lebih dari 64MB.";
            }
        }
        $request->validate($validationRules, $validationMessages);

        $uploadDir = public_path('uploads/posters');

        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $saved = PosterService::all();

        foreach ($slots as $key => $slotInfo) {
            // Simpan status Hide / Show banner
            if ($request->has("hide_{$key}")) {
                $shouldHide = $request->input("hide_{$key}") === '1';
                PosterService::setVisibility($key, ! $shouldHide);
            }

            // Cek apakah ada permintaan reset ke default
            if ($request->has("reset_{$key}")) {
                if (! empty($saved[$key]) && str_starts_with($saved[$key], '/uploads/posters/')) {
                    $oldPath = public_path(ltrim($saved[$key], '/'));
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                PosterService::set($key, null);

                continue;
            }

            // Cek apakah ada file yang diunggah
            if ($request->hasFile("file_{$key}")) {
                $file = $request->file("file_{$key}");
                if ($file->isValid()) {
                    // Hapus file lama jika ada
                    if (! empty($saved[$key]) && str_starts_with($saved[$key], '/uploads/posters/')) {
                        $oldPath = public_path(ltrim($saved[$key], '/'));
                        if (file_exists($oldPath)) {
                            @unlink($oldPath);
                        }
                    }

                    $isTypeVideo = ($slotInfo['type'] ?? '') === 'video';
                    if ($isTypeVideo) {
                        $ext = $file->getClientOriginalExtension() ?: 'mp4';
                        $filename = "{$key}_".time().'_'.Str::random(6).".{$ext}";
                        $file->move($uploadDir, $filename);
                    } else {
                        // Kompresi otomatis dan konversi ke WebP
                        $filename = ImageOptimizerService::optimizeToWebp($file, $uploadDir, $key);
                    }

                    PosterService::set($key, "/uploads/posters/{$filename}");

                    continue;
                }
            }

            // Cek apakah ada URL teks yang diinputkan
            if ($request->filled("url_{$key}")) {
                $newUrl = trim($request->input("url_{$key}"));
                PosterService::set($key, $newUrl);
            }
        }

        // Proses update komentar / testimoni pelanggan jika dikirim
        if ($request->has('testimonials')) {
            $inputTestimonials = $request->input('testimonials', []);
            $processed = [];

            foreach ($inputTestimonials as $i => $item) {
                $name = trim($item['name'] ?? '');
                $role = trim($item['role'] ?? '');
                $text = trim($item['text'] ?? '');
                $img = trim($item['img'] ?? '');
                $isHidden = ! empty($item['is_hidden']) && ($item['is_hidden'] === '1' || $item['is_hidden'] === 1 || $item['is_hidden'] === true);

                // Cek upload foto avatar profil baru
                if ($request->hasFile("file_testimonial_{$i}")) {
                    $file = $request->file("file_testimonial_{$i}");
                    if ($file->isValid()) {
                        $filename = ImageOptimizerService::optimizeToWebp($file, $uploadDir, "avatar_{$i}");
                        $img = "/uploads/posters/{$filename}";
                    }
                }

                // Cek jika ada input URL foto baru
                if ($request->filled("url_testimonial_{$i}")) {
                    $img = trim($request->input("url_testimonial_{$i}"));
                }

                if (! empty($name) || ! empty($text)) {
                    $processed[] = [
                        'id' => $item['id'] ?? ('testi_'.($i + 1)),
                        'name' => $name ?: 'Pelanggan',
                        'role' => $role,
                        'img' => $img ?: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=400&auto=format&fit=crop',
                        'text' => $text,
                        'is_hidden' => $isHidden,
                    ];
                }
            }

            if (! empty($processed)) {
                TestimonialService::save($processed);
            }
        }

        // Proses update link media sosial jika dikirim
        if ($request->has('socials')) {
            $inputSocials = $request->input('socials', []);
            if (is_array($inputSocials)) {
                SocialService::save($inputSocials);
            }
        }

        // Proses update ukuran tombol Cek Coverage jika dikirim
        if ($request->has('coverage_button_size')) {
            $btnSize = $request->input('coverage_button_size');
            if (in_array($btnSize, ['sm', 'md', 'lg', 'xl'], true)) {
                PosterService::set('coverage_button_size', $btnSize);
            }
        }

        return redirect()->route('admin.dashboard')->with('success', 'Semua banner, video, komentar, link sosial media, dan ukuran tombol coverage berhasil diperbarui!');
    }
}
