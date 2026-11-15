# Design Specification: Admin Security & WebP Image Compression

## 1. Intent & Purpose
Tingkatkan keamanan CMS XL SATU dengan fitur ubah kata sandi admin (Bcrypt), penyamaran rute admin dari pemindai URL/subfinder (custom secret prefix & decoy 404), serta optimasi performa melalui kompresi otomatis gambar banner/poster ke format WebP (maks 2MB).

## 2. Goals, Non-Goals & Anti-Goals
- **Goals:**
  - Admin dapat mengubah kata sandi dari dashboard CMS (validasi sandi saat ini, sandi baru min 8 karakter).
  - Kata sandi disimpan dalam bentuk hash Bcrypt di `storage/app/admin.json` (fallback ke kredensial `.env` jika belum diubah).
  - Rate limiting login (maksimal 5 percobaan gagal per menit) untuk mencegah brute-force.
  - Prefix rute admin dinamis via `.env` (`ADMIN_PATH`), default `/admin` mengembalikan 404 seolah tidak ada.
  - Penambahan meta/header `noindex, nofollow` agar tidak diindeks mesin pencari/crawler (tanpa mengekspos rute di `robots.txt`).
  - Unggahan gambar dibatasi maksimal 2MB dan otomatis dikonversi serta dikompres ke format `.webp`.
  - Dukungan `cwebp` / `libwebp-tools` dimasukkan ke dalam `Dockerfile` dan container produksi.
- **Non-Goals:**
  - Multi-user role management (cukup 1 akun pengelola CMS).
  - Migrasi ke database server terpisah (tetap file/storage-based konsisten dengan `posters.json`).
- **Anti-Goals:**
  - Mengubah tampilan antarmuka publik atau merusak URL poster yang sudah aktif.
  - Memasukkan path admin rahasia ke dalam `robots.txt` yang justru membocorkan rute.

## 3. Approaches Considered
- **Approach 1 (Dipilih):** File-based secure storage (`storage/app/admin.json`) dengan Bcrypt hash, prefix dinamis via `ADMIN_PATH`, dan kompresi WebP berbasis `cwebp` / GD. Praktis, aman, dan selaras dengan struktur `posters.json` tanpa risiko permission SQLite.
- **Approach 2 (Ditolak):** SQLite Eloquent Auth. Ditolak karena menambah overhead perizinan file database di container Docker dan tidak diperlukan untuk CMS single-admin.

## 4. Implementation Details
- **Sandi Admin:**
  - Buat helper/service `AdminAuthService` untuk memverifikasi kredensial (`Hash::check`), membaca/menulis hash ke `storage/app/admin.json`.
  - Tambah form ubah sandi di `dashboard.blade.php` dengan pesan feedback sukses/gagal.
  - Tambah route POST `password.update`.
- **Rute Admin & Keamanan:**
  - Di `routes/web.php`, prefix grup admin membaca `env('ADMIN_PATH', 'admin')`.
  - Jika request mengakses rute `/admin` lama saat `ADMIN_PATH` bernilai lain, kembalikan `abort(404)`.
  - Rate limiter `throttle:5,1` pada route POST login.
  - Response header `X-Robots-Tag: noindex, nofollow, noarchive` via middleware.
- **Kompresi WebP:**
  - Di `AdminController::update`, validasi file `max:2048` (2MB).
  - Buat service `ImageOptimizerService` yang mengonversi file yang diunggah ke WebP (quality 82) menggunakan utilitas `cwebp` dengan fallback GD.
  - Simpan dengan ekstensi `.webp` di `public/uploads/posters/`.
  - Perbarui `Dockerfile` dengan package `libwebp-tools`.
