# eBazaar Panel — Laravel Backend (Phase 1)

Multi-vendor e-commerce **REST API** boilerplate designed for **Laravel 11/12**, **MySQL 8**, **Laravel Sanctum**, and **Spatie Permission**, ready for a future **Next.js / React** frontend.

> Note: Existing HTML/CSS/JS dashboard files in the parent folder were **not modified**.

## What's Included (Phase 1 — Core)
- **15 MySQL 8 migrations** (ordered cleanly by FK dependencies, `utf8mb4_unicode_ci`, `DECIMAL(12,2)` money columns, `SoftDeletes`, `FULLTEXT` search index on `products`)
- **17 Eloquent models** with relationships, casts, and useful query scopes
- **Seeders** (`RoleAndAdminSeeder` + `DatabaseSeeder`)
- **Versioned API skeleton** (`routes/api.php` → `/api/v1/store/*`, `/api/v1/vendor/*`, `/api/v1/admin/*`)
- **Reference Controller & Resource** (`ProductController`, `ProductResource`)

## Setup Steps (on Windows with Laragon / XAMPP / Herd)

1. Install PHP 8.2+, Composer, and MySQL 8 (if not already installed).
2. Create a fresh Laravel app in a temp folder and copy this `backend/` contents in, **or** install dependencies here:
   ```bash
   composer install
   ```
   *(If setting up from scratch via `composer create-project laravel/laravel ebazaar-api`, copy `app/`, `database/`, `routes/api.php`, and `.env.example` into it, then run:)*
   ```bash
   composer require laravel/sanctum spatie/laravel-permission
   php artisan install:api
   php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
   ```
3. Configure `.env` with your MySQL 8 database (`ebazaar`) and generate the app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Create the MySQL 8 database:
   ```sql
   CREATE DATABASE ebazaar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
5. Run migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```
   > **Important:** Publish Spatie Permission's migration (`permission_tables`) before running `migrate --seed`.
6. Start the API server:
   ```bash
   php artisan serve
   ```

## Default Seeded Accounts (`RoleAndAdminSeeder`)
- **Super Admin:** `admin@ebazaar.com` / `password` *(change immediately in production!)*
- **Roles:** `super-admin`, `admin`, `staff`, `vendor`, `customer`

## Next Phases
- **Phase 2 (Commerce):** Carts, Coupons, Orders, Multi-vendor Order Items, Invoices, Payments, Refunds, Shipping & Tracking
- **Phase 3 (Growth & Ops):** Inventory/Purchases, Tickets/Live Chat, Marketing, CMS/Customization, Settings, Reports
