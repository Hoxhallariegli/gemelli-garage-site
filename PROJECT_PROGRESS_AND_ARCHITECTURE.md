# Gemelli Car Garage - Project Progress & Technical Architecture Documentation

## 1. Executive Summary & File Location
- **Documentation File Path:** `C:\laragon\www\gemelligaragesite\PROJECT_PROGRESS_AND_ARCHITECTURE.md`
- **Project Name:** Gemelli Car Garage (Multi-Tenant Car Detailing, Wrapping & Tinting Platform)
- **Production Domain:** `https://www.gemellicargarage.com`
- **System Architecture:**
  - **Backend:** Laravel 12 (PHP 8.3) REST API & Livewire 3 Admin Panel
  - **Frontend:** Blade, Alpine.js, Tailwind CSS & Native Guest Theme
  - **Multi-Tenancy & Permissions:** Spatie Laravel-Permission with Teams (`tenant_id`)
  - **Public Portal:** Multi-Language Interactive Booking Configurator (`/`) with 0ms Instant Client-Side Wizard State

---

## 2. Public Configurator Wizard & Multi-Service Architecture

### ⚡ 0ms Client-Side Alpine.js Reactivity
- **Instant Toggling & Range Calculation:**
  - Configurator state (`selected_services`, `material_id`, `selected_frontend_price_id`) is managed locally in browser memory with Alpine.js (`x-data`).
  - Selecting services, changing vehicle sizes, or picking wrapping materials computes prices in 0.000ms in client-side JS without HTTP network latency.
  - State is synchronized to Livewire in 1 single HTTP payload upon final booking submission at Step 3 (`submitAppointment`).
- **Services-First 3-Step User Flow:**
  - **Step 1 (Services First):** Visitor selects 1 or multiple services (*Oscuramento Vetri*, *Wrapping Totale*, *Lucidatura Auto*, *Detailing*, *Oscuramento Fari*).
  - **Step 2 (Vehicle Size & Film Material):** Visitor selects Vehicle Size (*Auto Piccola*, *Auto Media*, *Auto Grande / SUV*). If *Wrapping Totale* is selected, Step 2 dynamically expands the Wrapping Film/Material selector (*3M*, *Avery Dennison*, *APA S.p.A*).
  - **Step 3 (Contact & Booking Submission):** Visitor inputs contact info, car brand/model, and submits the booking request.
- **SVG & TIFF Image Support:**
  - `ImageUploadService.php` detects vector SVG and TIFF files and uploads them directly without raster GD conversion errors.
  - Validation rules support `mimes:jpeg,png,jpg,gif,svg,svg+xml,webp,tiff,tif`.

---

## 3. 🔒 Spatie Permissions & Multi-Tenant Access Matrix Architecture

### ⚠️ Critical Security & System Rule:
- **DO NOT TOUCH ROLES OR ASSIGN PERMISSIONS TO NON-ADMIN ROLES AUTOMATICALLY VIA SEEDER.**
- Roles like `Manager`, `Staff / Mechanist`, etc., are configured selectively by the Administrator via the Admin Panel UI (`/admin/settings/roles`).
- Seeding or syncing permissions must **ONLY** insert missing permission records into the `permissions` database table (`Permission::firstOrCreate`). It must **NEVER** iterate through non-admin roles or overwrite custom role permissions.

### 🌐 Global Roles vs Garage-Specific Roles:
- **Global Template Roles (`Admin`, `Manager`, `Staff`):**
  - Stored in `roles` table with `tenant_id = null` so Spatie's team query `WHERE (roles.tenant_id IS NULL OR roles.tenant_id = ?)` evaluates to `TRUE` across all garages.
- **Per-Garage Access Matrix (`Garages.php`):**
  - Located at `/admin/users/{user}/edit` under **Menaxhimi i Aksesit sipas Garazhit / Servisit**.
  - Maps specific role IDs to user IDs per garage tenant in `model_has_roles` (`model_id`, `model_type`, `role_id`, `tenant_id`).
  - Preserves UUID string role IDs during `insertOrIgnore`.

---

## 4. 🇮🇹 Italian Local Search SEO & Shared Hosting (Hostinger) Compatibility

### 🇮🇹 Italian Local SEO & Geo Targeting:
- **Meta Title & Description:** Optimized for Italian local search in Melegnano, Milano, Lombardia (*Car Detailing, Wrapping e Oscuramento Vetri Melegnano Milano*).
- **Geo Coordinates:** `<meta name="geo.region" content="IT-MI">`, `<meta name="geo.placename" content="Melegnano">`, `<meta name="geo.position" content="45.3582;9.3243">`.
- **Schema.org JSON-LD Structured Data:**
  - `AutoRepair` schema embedded in `<head>` with address (*Viale della Repubblica 30, Melegnano 20077*), phone (*+39 324 801 9211*), opening hours, and offer catalog.
  - `SiteNavigationElement` schema embedded for Google Search Sitelinks (*Car Wrapping Totale*, *Oscuramento Vetri*, *Lucidatura Auto*, *Configuratore*, *Contatti*).
- **Multi-Language `hreflang` & Sitemap:**
  - `sitemap.xml` registered in `public/sitemap.xml` and linked in `public/robots.txt`.
  - Canonical URL `<link rel="canonical" href="https://www.gemellicargarage.com">` and `hreflang` tags for `it`, `sq`, `en`.

### 🛡️ Shared Hosting Storage Route (`/storage-file/{path}`):
- Bypass for shared hosting environments where `php artisan storage:link` symlinks fail.
- Route `Route::get('storage-file/{path}', ...)` in `routes/web.php` streams storage files securely for authenticated users directly from `storage/app/public/`.
- `storage_url($file)` helper checks `public_path()` first, falling back to `storage-file` route.

---

## 5. 🛠️ Useful Commands for Hostinger Deployment

When deploying updates to Hostinger SSH:

```bash
git pull origin main
php artisan config:cache
php artisan view:clear
php artisan permission:cache-reset
```

To sync new system permissions without touching role assignments:

```bash
php artisan db:seed --class=PermissionSeeder
```
