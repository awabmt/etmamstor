# ETMAM Store — SaaS Multi-Store E-Commerce Platform

Full SaaS platform for creating isolated online stores. Each store has a unique URL (subdomain or custom domain), full data isolation, and plan-gated features.

## Tech Stack

- **Backend:** Laravel 10 (PHP 8.1+)
- **DB:** MySQL 8
- **Auth:** Laravel Sanctum + session
- **Roles:** spatie/laravel-permission (optional), store-scoped memberships (owner, admin, staff, marketer, customer)
- **UI:** Bootstrap 5 + Blade (+ Livewire optional)
- **Theme:** ETMAM — Navy `#1E3A5F`, Orange `#F97316`, Inter + Cairo fonts

## Requirements

- PHP 8.1+ with extensions: mbstring, openssl, PDO, tokenizer, xml, ctype, json, bcmath, fileinfo
- MySQL 8
- Redis (optional, for cache/queue)
- Composer (and PHP `zip` extension for installing Livewire)

## Setup

1. **Clone and install**
   ```bash
   cd etmam
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

2. **Environment**
   - Set `DB_*` for MySQL.
   - Set `APP_URL` to your app URL (e.g. `http://127.0.0.1:8000` when using `php artisan serve`).
   - Set `PLATFORM_DOMAIN=localhost` for local dev (platform at `http://localhost`).
   - For production: `PLATFORM_DOMAIN=etmamstore.com`.
   - **Store links:** When `APP_URL` host is `localhost` or `127.0.0.1`, dashboard links use path mode (`/s/{slug}`, `/s/{slug}/store-admin`). Set `STORE_URL_MODE=path` to force path mode on any host.

3. **Migrations and seed**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

4. **Publish config (if using Spatie Permission)**
   ```bash
   php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
   php artisan migrate  # permission tables
   ```

## Running

- **Platform (main domain):**  
  Open `http://localhost` (or `http://etmamstore.com` when `PLATFORM_DOMAIN=etmamstore.com`).  
  Landing, pricing, signup/login, onboarding (plan → payment stub → create store).

- **Storefront (subdomain):**  
  e.g. `http://demo.localhost` or `http://demo.etmamstore.com` (requires wildcard DNS/hosts).

- **Storefront (path mode — recommended for local dev):**  
  Use `php artisan serve` and open `http://127.0.0.1:8000`. Dashboard links point to `http://127.0.0.1:8000/s/demo` (storefront) and `http://127.0.0.1:8000/s/demo/store-admin` (store admin). No Apache subdomain needed.

## Demo Data (after `php artisan db:seed`)

- **Plans:** Starter, Pro, Enterprise (with plan features).
- **Demo store:** slug `demo`, owner `owner@etmamstore.com` / `password`.
- **URLs:**  
  - Path mode: `http://localhost/s/demo` (storefront), `http://localhost/s/demo/store-admin` (admin).

## Structure

- **Platform:** `app/Platform` (via `app/Http/Controllers/Platform`), landing, pricing, auth, onboarding.
- **Tenancy:** `app/Tenancy` — `Tenancy` singleton, `BelongsToStore` trait, `ResolveStore` / `RequireStore` / `RequireStoreMembership` middleware.
- **Billing:** `app/Billing/PlanGate` — plan/usage checks (products, staff, coupons, banners, custom domain, etc.).
- **Storefront:** `app/Storefront` — `CartService`, storefront controllers/views.
- **Store Admin:** `app/Http/Controllers/StoreAdmin` — dashboard, products, orders, banners (plan-gated where required).
- **Jobs:** `app/Jobs/VerifyDomainDnsJob`, `app/Jobs/InventoryLowStockAlertJob` (scheduled hourly/daily).

## Routes

- **Platform (main domain):** `/`, `/pricing`, `/login`, `/register`, `/dashboard`, `/onboarding/*`, `/locale/{locale}`.
- **Storefront (subdomain or path `/s/{store_slug}`):** `/`, `/products`, `/products/{slug}`, `/cart`, `/checkout`, `/categories`, `/page/{slug}`.
- **Store admin:** `/store-admin` (and `/s/{store_slug}/store-admin` in path mode).

## Security

- Store resolution by host (subdomain or custom domain) or path `s/{slug}`.
- All store-scoped models use `BelongsToStore` (global scope on `store_id`).
- Store admin requires `require.store.membership` (owner/admin/staff/marketer).

## Localization

- Arabic (ar) and English (en). Switch via `/locale/ar` or `/locale/en`; session + RTL in layout.

## License

MIT.
