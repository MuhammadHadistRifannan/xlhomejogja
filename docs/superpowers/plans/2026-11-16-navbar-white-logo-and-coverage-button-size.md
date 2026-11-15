# Implementation Plan: Navbar White Logo & Configurable Coverage Button Size

## Overview
Address user request:
1. "untuk logo navbar jangan dibuat transparan tetapi tetap background putih":
   - Ensure the logo displayed in the navbar maintains a crisp, solid white background (not transparent).
   - In `ImageOptimizerService`, ensure `site_logo` maintains a solid white background (and composites onto white if needed) instead of stripping the white background.
   - Deploy `site_logo_white.webp` and ensure logo URLs have timestamp query strings for cache busting.
2. "dan juga untuk ukuran size button cek coverage bisa disesuaikan lewat menu admin CMS":
   - Add a CMS configuration option to adjust the size of the "Cek Coverage" button (`sm`, `md`, `lg`, `xl`).
   - Provide a live preview in the CMS dashboard.
   - Render the chosen button size dynamically on the frontend across coverage CTA buttons.

## User Review Required
> [!NOTE]
> The button sizes supported will be:
> - `sm`: Kecil (Compact)
> - `md`: Sedang (Standar / Default)
> - `lg`: Besar (Prominen)
> - `xl`: Ekstra Besar (Jumbo)
> These apply to the primary `#btnCoverage` form button, floating quick-check button, and hero "Cek Area" CTA button.

## Proposed Changes

### 1. Logo White Background Handling
#### `app/Services/ImageOptimizerService.php`
- Modify `optimizeToWebp()`:
  - Do NOT remove white background for `site_logo`. Only `site_favicon` (if requested) uses transparency.
  - For `site_logo`, if uploaded, composite onto a pure solid white canvas `(255, 255, 255)` so it is guaranteed to have a solid white background with no dark/gray or jagged alpha edges.

#### `public/uploads/posters/`
- Generate `site_logo_white.webp` and `site_logo_white.png` cropped to logo bounds with clean white padding on pure `#ffffff`.
- Overwrite `site_logo_transparent.webp` and `site_logo_transparent.png` with this solid white version so any cached or lingering path references display the white-background logo.

#### `storage/app/posters.json`
- Update `site_logo` setting to `/uploads/posters/site_logo_white.webp`.

### 2. Coverage Button Size Configuration in CMS
#### `app/Services/PosterService.php`
- Add `getCoverageButtonSize(): string` returning stored size (`sm`, `md`, `lg`, `xl`, default `md`).
- Add `coverageButtonClasses(?string $size = null): array` returning Tailwind classes for `form_btn`, `floating_btn`, `hero_btn`, and human-readable label.

#### `app/Http/Controllers/AdminController.php`
- In `dashboard()`: pass coverage button size to the view.
- In `update(Request $request)`: validate and persist `coverage_button_size` (`sm`, `md`, `lg`, `xl`) to `posters.json`.

#### `resources/views/admin/dashboard.blade.php`
- Add a new settings card in the CMS: "Ukuran Tombol Cek Coverage".
- Include size choices:
  - `sm`: Kecil (Compact)
  - `md`: Sedang (Standar)
  - `lg`: Besar (Prominen)
  - `xl`: Ekstra Besar (Jumbo)
- Add live preview element so admins see size changes in real-time.

#### `resources/views/partials/coverage.blade.php` & `resources/views/partials/hero.blade.php`
- Bind dynamic size classes from `PosterService::coverageButtonClasses()` to:
  - `#btnCoverage` ("Cek Coverage Sekarang")
  - Floating button ("📡 Cek Coverage")
  - Hero CTA button ("Cek Area")

### 3. Automated Tests
#### `tests/Feature/PosterUploadTest.php`
- Add `test_admin_can_update_coverage_button_size_and_renders_on_frontend()`:
  - POST to `admin.posters.update` with `coverage_button_size => 'lg'`.
  - Assert redirect and session success.
  - Assert `PosterService::getCoverageButtonSize() === 'lg'`.
  - Assert GET `/` contains the `lg` button classes.
  - Assert setting `sm` updates and renders `sm` button classes.
- Add `test_logo_maintains_white_background_on_upload()`:
  - Upload a test logo image.
  - Verify output file retains solid RGB white background without transparency.

### 4. Verification and Deployment
- Run `vendor/bin/pint --format agent`.
- Run `php artisan test --compact`.
- Sync changes to remote server (`103.143.12.123:/home/xlhomejogja`).
- Clear remote view and route caches: `docker exec xlhome_app php artisan view:clear && docker exec xlhome_app php artisan optimize:clear`.
- Verify live site via curl & Chrome DevTools Protocol.

## Plan Execution
- Step 1: Update `ImageOptimizerService` and generate white logo assets.
- Step 2: Implement button size methods in `PosterService` and `AdminController`.
- Step 3: Update `coverage.blade.php`, `hero.blade.php`, and `dashboard.blade.php`.
- Step 4: Write feature tests and run PHPUnit.
- Step 5: Format code with Pint.
- Step 6: Deploy to production and verify live site.
