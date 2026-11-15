# Admin Security & WebP Compression Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Implement admin password change with Bcrypt hashing, dynamic anti-subfinder route obfuscation with 404 decoys, and automatic WebP image compression capped at 2MB.

**Architecture:** 
- `AdminAuthService` handles authentication and password updates using Bcrypt hashing saved in `storage/app/admin.json` (fallback to `.env`).
- `ImageOptimizerService` intercepts uploaded images, validates the 2MB ceiling, converts them to `.webp` via `cwebp`/GD, and saves them to `public/uploads/posters/`.
- `routes/web.php` uses dynamic prefix from `env('ADMIN_PATH', 'admin')` while maintaining standard route names (`admin.login`, `admin.dashboard`, etc.), with a fallback decoy returning 404 for `/admin` when a custom path is configured.

**Tech Stack:** PHP 8.4/8.5, Laravel 11/12, Blade, Tailwind CSS, `libwebp-tools` (`cwebp`), PHP GD.

**Spec:** `docs/superpowers/specs/2026-11-15-admin-security-and-webp-compression-design.md`

## Global Constraints
- Maximum file upload size: 2MB (`max:2048`).
- Images must be output as `.webp` with quality ~82.
- Password minimum length: 8 characters.
- Hashing algorithm: Bcrypt via Laravel `Hash::make()`.
- Secret admin path must NOT be placed in `robots.txt`.
- Admin responses must include `X-Robots-Tag: noindex, nofollow, noarchive`.

## Review Focus
- Attempting to upload a non-image file or a file > 2MB must be rejected with a user-friendly error message.
- If `storage/app/admin.json` does not exist, authentication must seamlessly fallback to `.env` `ADMIN_USER` and `ADMIN_PASSWORD`.
- Changing password with an incorrect current password must fail validation without altering stored credentials.
- When `ADMIN_PATH` is set to a secret slug (e.g. `portal-satu`), direct hits to `/admin` must return 404 Not Found.
- Existing posters and URLs stored in `posters.json` must remain unaffected and fully functional.

---

### Task 1: WebP Image Compression Service and Upload Validation

**Files:**
- Create: `app/Services/ImageOptimizerService.php`
- Modify: `app/Http/Controllers/AdminController.php`
- Modify: `Dockerfile`
- Create: `tests/Unit/ImageOptimizerServiceTest.php`

- [ ] **Step 1: Write failing unit test for `ImageOptimizerService`**
Create a test ensuring `ImageOptimizerService::optimizeToWebp()` accepts an image file, produces a valid `.webp` file, and enforces max size constraint.

- [ ] **Step 2: Run test to verify failure**
Run `php artisan test --filter=ImageOptimizerServiceTest` to ensure it fails before implementation.

- [ ] **Step 3: Implement `ImageOptimizerService`**
Write `app/Services/ImageOptimizerService.php` with method `optimizeToWebp($uploadedFile, $destinationPath, $filenamePrefix)`:
- Check if `cwebp` command is available (`exec('which cwebp')`).
- If `cwebp` exists, run `cwebp -q 82 <input> -o <output.webp>`.
- If GD `imagewebp` is available, fallback to GD conversion.
- Return the webp filename.

- [ ] **Step 4: Update `AdminController::update` to validate 2MB and use `ImageOptimizerService`**
In `AdminController.php`:
- Add validation: `file_{$key}` max size 2048 KB and mimes: `jpg,jpeg,png,webp`.
- Use `ImageOptimizerService` to convert to `.webp`.
- Save file with `.webp` extension in `public/uploads/posters/`.

- [ ] **Step 5: Update `Dockerfile`**
Add `libwebp-tools` to the `apk add` list in `Dockerfile` so `cwebp` is permanently available in container builds.

- [ ] **Step 6: Run tests and verify success**
Run `php artisan test --filter=ImageOptimizerServiceTest` and ensure it passes.

- [ ] **Step 7: Commit Task 1**
Commit changes with descriptive message `feat: add WebP image optimizer and 2MB validation`.

---

### Task 2: Admin Password Management & Bcrypt Storage

**Files:**
- Create: `app/Services/AdminAuthService.php`
- Modify: `app/Http/Controllers/AdminController.php`
- Modify: `resources/views/admin/dashboard.blade.php`
- Modify: `resources/views/admin/login.blade.php`
- Create: `tests/Feature/AdminAuthTest.php`

- [ ] **Step 1: Write failing feature test for admin authentication and password change**
Test verifying:
- Login with `.env` fallback when no `admin.json` exists.
- Password change requires valid current password and min 8 characters.
- Updating password creates hashed password in `storage/app/admin.json`.
- Subsequent login succeeds with new password and fails with old password.
- Rate limiting throttle on login endpoint.

- [ ] **Step 2: Run test to verify failure**
Run `php artisan test --filter=AdminAuthTest`.

- [ ] **Step 3: Implement `AdminAuthService`**
Write `app/Services/AdminAuthService.php`:
- `getCredentials()`: reads `storage/app/admin.json` if exists; else returns `[ 'username' => env('ADMIN_USER', 'admin'), 'password_hash' => Hash::make(env('ADMIN_PASSWORD', 'adminxlhome')) ]`.
- `attempt($username, $password)`: checks username and `Hash::check($password, $hash)`.
- `changePassword($currentPassword, $newPassword)`: verifies current password, hashes new password with `Hash::make()`, writes to `storage/app/admin.json`.

- [ ] **Step 4: Update `AdminController`**
- Refactor `login()` to use `AdminAuthService::attempt()`.
- Add `updatePassword(Request $request)` method with validation: `current_password` (required), `password` (required|min:8|confirmed).
- Redirect back with success/error alerts.

- [ ] **Step 5: Add UI Modal/Card in `dashboard.blade.php`**
Add an "Ubah Password" button in top navbar and a clean modal dialog with fields:
- Password Saat Ini
- Password Baru (min 8 karakter)
- Konfirmasi Password Baru
- Submit button with loading state and alert messages.

- [ ] **Step 6: Run tests and verify success**
Run `php artisan test --filter=AdminAuthTest` and ensure all assertions pass.

- [ ] **Step 7: Commit Task 2**
Commit changes with descriptive message `feat: add admin password change feature with bcrypt storage`.

---

### Task 3: Dynamic Admin Route Prefix & Anti-Subfinder / Scanner Protection

**Files:**
- Create: `app/Http/Middleware/AntiBotHeaders.php`
- Modify: `app/Http/Middleware/SimpleAdminAuth.php`
- Modify: `routes/web.php`
- Modify: `resources/views/admin/login.blade.php`
- Modify: `resources/views/admin/dashboard.blade.php`
- Modify: `.env.example`
- Create: `tests/Feature/AdminRouteProtectionTest.php`

- [ ] **Step 1: Write failing feature test for dynamic admin path & decoy 404**
Test verifying:
- With `ADMIN_PATH=secret-portal`, `GET /secret-portal/login` returns 200 OK.
- `GET /admin` and `GET /admin/login` return 404 Not Found.
- Response contains `X-Robots-Tag: noindex, nofollow, noarchive`.
- Rate limiting throttles after 5 failed login attempts.

- [ ] **Step 2: Run test to verify failure**
Run `php artisan test --filter=AdminRouteProtectionTest`.

- [ ] **Step 3: Implement `AntiBotHeaders` middleware**
Set header `$response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');` on admin responses.

- [ ] **Step 4: Update `routes/web.php`**
- Define `$adminPrefix = env('ADMIN_PATH', 'admin');`.
- Group login, logout, dashboard, poster update, and password update under `$adminPrefix`.
- Add throttle `throttle:5,1` on the login POST route.
- If `$adminPrefix !== 'admin'`, add a fallback route on `/admin` and `/admin/{any}` that returns `abort(404)`.
- Keep route names identical: `admin.login`, `admin.login.submit`, `admin.logout`, `admin.dashboard`, `admin.posters.update`, `admin.password.update`.

- [ ] **Step 5: Update views with anti-crawler meta tags**
Add `<meta name="robots" content="noindex, nofollow, noarchive">` in `login.blade.php` and `dashboard.blade.php`.

- [ ] **Step 6: Run tests and verify success**
Run `php artisan test --filter=AdminRouteProtectionTest` and test full test suite with `php artisan test`.

- [ ] **Step 7: Commit Task 3**
Commit changes with descriptive message `feat: implement dynamic admin route prefix and anti-subfinder protection`.

---

### Task 4: Deployment & Verification on Remote Production Server

**Files:**
- Remote host `/home/xlhomejogja`
- Container `xlhome_app`
- Remote `.env`

- [ ] **Step 1: Deploy code to remote server**
Rsync or git push/pull the latest commits to `/home/xlhomejogja`.

- [ ] **Step 2: Ensure `libwebp-tools` installed in container**
Verify `cwebp -version` in `xlhome_app` (already installed or rebuild container).

- [ ] **Step 3: Configure `ADMIN_PATH` in production `.env`**
Set custom secret prefix in `/home/xlhomejogja/.env` (e.g. `ADMIN_PATH=portal-satu` or user choice).
Run `docker exec xlhome_app php artisan config:clear && php artisan route:clear`.

- [ ] **Step 4: Verify live endpoints**
- Test `curl -sI https://xlhomejogja.site/admin` -> Returns 404 Not Found.
- Test `curl -sI https://xlhomejogja.site/<ADMIN_PATH>/login` -> Returns 200 OK with `X-Robots-Tag: noindex`.
- Test upload sample banner to verify automatic WebP conversion and 200 OK.
