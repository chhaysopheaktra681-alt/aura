# AURA — Haute Parfumerie Paris

A luxury fragrance e-commerce platform and Maison administration suite built with **Laravel 13**, **PHP 8.3+**, **Bootstrap 5**, and **Laravel Sanctum**. Designed for bespoke perfumery retail, AURA delivers a dark-gold editorial storefront, a full-featured admin control panel, promotional coupon management, progressive security controls, and a versioned **REST API (`v1`)**.

---

## Table of Contents

- [Project Overview](#project-overview)
- [Key Features](#key-features)
  - [Customer Storefront](#customer-storefront)
  - [Admin Control Panel](#admin-control-panel)
  - [Security & Rate Limiting](#security--rate-limiting)
- [Tech Stack](#tech-stack)
- [Project Architecture](#project-architecture)
- [Database Schema](#database-schema)
- [Local Development Setup](#local-development-setup)
- [Default Seeded Admin Account](#default-seeded-admin-account)
- [REST API Overview (`v1`)](#rest-api-overview-v1)
- [Running Tests](#running-tests)
- [Deploying to GitHub & Vercel](#deploying-to-github--vercel)
  - [Push to GitHub](#1-push-to-github)
  - [Vercel Deployment Considerations](#2-vercel-deployment-considerations)
  - [Recommended Environment Variables (Production)](#3-recommended-environment-variables-production)
- [Developer Notes](#developer-notes)
- [License](#license)

---

## Project Overview

**AURA Haute Parfumerie Paris** is a full-stack Laravel web application enabling a luxury perfume house to showcase, curate, and sell fragrances online while managing inventory, collections, promotions, orders, and customer reviews from a dedicated back office.

The application supports:
- **Server-rendered Blade views** for the customer storefront and admin panel.
- **JSON REST API (`/api/v1`)** authenticated with **Laravel Sanctum** for mobile apps, headless frontends, or third-party integrations.
- **SQLite** (default for quick local setup) or **MySQL / PostgreSQL** for production environments.

---

## Key Features

### Customer Storefront
- **Editorial Home & Collections Showcase** — Featured fragrances, new arrivals, and curated olfactory collections displaying imagery, title, and formulation counts.
- **Catalogue & Dynamic Filtering** (`/products`) — Filter fragrances by **Category** (dynamically loaded from active database categories with live product counts), **Collection**, keyword search (name, notes, brand, family), and sorting (Featured, Price Low/High, Highest Rated, Newest).
- **Rich Product Details** (`/product/{id}`) — Multi-image flacon gallery, size variants, scent pyramid notes (Top, Heart, Base), pricing comparisons, stock visibility, and approved customer reviews.
- **Interactive Shopping Cart** (`/cart`) — Offcanvas slide-out cart drawer synced via `/cart/data`, AJAX add-to-cart, quantity updates, item removal, and free-shipping threshold progress bar.
- **Coupon / Promotional Code System** — Customers can apply and remove admin-managed promotional codes directly from the Cart or Checkout Order Manifest. Supports:
  - Percentage and fixed-amount discounts
  - Minimum spend validation
  - Expiration date enforcement
  - Maximum usage limits (automatically incrementing `used_count` on order placement)
- **Authenticated Checkout & Order Tracking** (`/checkout`, `/my-orders`) — Requires customer sign-in. Supports **Cash on Delivery (COD)**, **QR Code Scan (KHQR / Bank Pay)**, and **Credit / Debit Card** checkout records, with itemized receipts (`/my-orders/{order_number}`) showing coupon discounts and order status history.
- **Client Accounts & Reviews** — Customer registration, login/logout, saved shipping addresses, wishlist (via API), and product review submission.

### Admin Control Panel (`/admin`)
Protected by the `EnsureAdmin` middleware (requires an authenticated `admin` or `super_admin` role):
- **Dashboard** — Revenue metrics and order status summaries.
- **Product Management** — Create, edit, soft-delete, and paginate products (10 per page). Includes brand & category assignment, dynamic multi-image uploader (`+ Add More Image`), automatic SKU generation, and unique slug handling (including soft-deleted records).
- **Categories & Brands Management** — Full CRUD with deletion protection when products are still associated with a category.
- **Curated Collections Management** — Create/edit collections with cover image uploads and assign or remove products from a collection detail view.
- **Coupons Management** — Create, edit, activate/deactivate, and delete percentage or fixed-value promo codes with minimum spend, max uses, and expiry dates.
- **Orders Fulfillment** — View customer orders (including applied coupon badges and discounts) and update statuses (`pending`, `processing`, `shipped`, `delivered`, `cancelled`) with automatic payment status transitions on delivery.
- **Users / Clients Management** — Manage customer and admin accounts with built-in protection for the seeded **Super Admin** account.
- **Payments, Reviews & Settings** — Configure store settings (store name, contact info, currency, free shipping threshold, tax rate, complimentary samples, maintenance mode), manage payment configurations, and moderate product reviews.

### Security & Rate Limiting
- **Rapid Refresh Protection (`PreventRapidRefresh`)** — Monitors consecutive `GET` refreshes on the exact same URL (`10` refreshes within `60s`) on storefront routes. Navigating between different pages or pagination resets the counter automatically. Triggers an exponential progressive **HTTP 400** lockout (`60s` → `120s` → `240s`, etc.).
- **Progressive Login Rate Limiting (`LoginRateLimiter`)** — Protects authentication against brute-force attempts per identifier + IP:
  - `3` failed attempts → **1-minute** lockout
  - `4` failed attempts → **2-minute** lockout
  - `5+` failed attempts → **24-hour** lockout
- **Role-Based Admin Guard (`EnsureAdmin`)** — Blocks unauthenticated and non-admin requests from `/admin` and `/api/v1/admin/*` (returning redirects for web or `401`/`403` JSON for API).
- **Super Admin Protection** — Prevents accidental deletion of the primary Super Admin account.
- **CSRF & Sanctum Token Authentication** — Standard Laravel CSRF protection on web forms and Sanctum bearer tokens on API endpoints.

---

## Tech Stack

| Layer | Technology |
| --- | --- |
| **Backend Framework** | Laravel 13 (`^13.17`) |
| **Language** | PHP 8.3+ (tested on PHP 8.5) |
| **Authentication** | Laravel Session Auth (Web) & Laravel Sanctum `^4.3` (API) |
| **Database** | SQLite (local default), MySQL / PostgreSQL (production) |
| **Frontend Views** | Blade Templates, Bootstrap `5.3.3`, Bootstrap Icons `1.11.3` |
| **Typography** | Google Fonts (`Playfair Display`, `Cormorant Garamond`, `Plus Jakarta Sans`) |
| **Asset Bundling** | Vite `^8.0`, Tailwind CSS `^4.0`, `laravel-vite-plugin` `^3.1` |
| **Testing** | PHPUnit `^12.5` (Feature & Unit test suites) |
| **Code Style** | Laravel Pint `^1.27` |

---

## Project Architecture

```text
perfume_web/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── FrontController.php        # Primary storefront, cart, coupon, checkout & order flows
│   │   │   ├── Admin/                     # Back-office controllers (Products, Categories, Brands, Collections, Coupons, Orders, Users, Payments, Reviews, Settings)
│   │   │   └── Api/V1/                    # Public, Authenticated Client & Admin REST API controllers
│   │   └── Middleware/
│   │       ├── EnsureAdmin.php            # Admin & Super Admin route guard
│   │       └── PreventRapidRefresh.php    # Storefront rapid-refresh HTTP 400 limiter
│   ├── Models/                            # Eloquent models (Product, ProductVariant, Brand, Category, Collection, Coupon, Order, OrderItem, Payment, Review, Setting, User, UserAddress, Wishlist)
│   └── Services/
│       └── LoginRateLimiter.php           # Progressive failed-login lockout service
├── bootstrap/app.php                      # Routing, middleware aliases & JSON exception handling
├── config/                                # Laravel configuration files
├── database/
│   ├── factories/
│   ├── migrations/                        # 18 schema migrations
│   └── seeders/
│       └── DatabaseSeeder.php             # Clean-slate seeder (Super Admin + default settings)
├── public/
│   ├── css/front/style.css                # Storefront dark-gold luxury stylesheet
│   ├── js/front/front.js                  # Storefront interactivity (cart drawer, quick view, toast, etc.)
│   └── uploads/                           # Local uploads for perfumes & collections
├── resources/
│   ├── css/ & js/                         # Vite entrypoints
│   └── views/
│       ├── front/                         # Storefront Blade views & error/400 lockout page
│       └── admin/                         # Admin panel Blade views
├── routes/
│   ├── web.php                            # Storefront & Admin routes
│   └── api.php                            # REST API v1 routes
└── tests/
    └── Feature/                           # Comprehensive feature tests (57+ test cases)
```

---

## Database Schema

Key tables created via `database/migrations`:

- `users` — Customers, `admin`, and `super_admin` accounts with tier, preferred family, total spent, and status.
- `brands` — Fragrance houses / maisons.
- `categories` — Olfactory / product categories with `slug`, `oil_concentration`, `description`, `image`, and `status`.
- `collections` — Curated fragrance groupings with cover image and slug.
- `products` — Core product records with soft deletes, SKU, slug, price, stock, notes pyramid, rating, primary `image`, and flags (`is_featured`, `is_new`, `status`).
- `product_variants` — Size/SKU/price/stock variants per product.
- `coupons` — Promo codes (`percentage` or `fixed`), `value`, `min_spend`, `max_uses`, `used_count`, `expires_at`, and `status`.
- `orders` & `order_items` — Order lifecycle records linked to `user_id` and nullable `coupon_id`, storing `subtotal`, `discount_amount`, `shipping_cost`, `tax_amount`, `total_amount`, payment/order statuses, and gift notes.
- `payments` — Payment settlement records (`cash_on_delivery`, `qr_scan`, `card`, etc.).
- `reviews` — Customer ratings and reviews moderated by admins.
- `user_addresses` & `wishlists` — Client saved addresses and wishlist entries.
- `settings` — Key-value store configuration (`store_name`, `free_shipping_threshold`, `base_currency`, etc.).
- `personal_access_tokens` — Laravel Sanctum API tokens.
- `cache` & `jobs` — Framework cache (used by rate limiters) and queue tables.

---

## Local Development Setup

### Prerequisites
- **PHP** `>= 8.3` with extensions: `mbstring`, `openssl`, `pdo`, `pdo_sqlite` / `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`
- **Composer** `>= 2.x`
- **Node.js** `>= 18.x` & **npm**
- **MySQL / MariaDB** (optional, if not using SQLite)

### Quick Setup

1. **Clone the repository**
   ```bash
   git clone <your-github-repo-url>
   cd perfume_web
   ```

2. **Run the automated Composer setup script**
   ```bash
   composer run setup
   ```
   This installs PHP dependencies, copies `.env.example` to `.env`, generates `APP_KEY`, runs migrations, installs npm packages, and builds Vite assets.

   *(Or run steps manually:)*
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   npm install
   npm run build
   ```

3. **Configure your database in `.env`**
   - For **SQLite** (default): ensure `database/database.sqlite` exists and `DB_CONNECTION=sqlite`.
   - For **MySQL**:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=db_perfume
     DB_USERNAME=root
     DB_PASSWORD=
     ```

4. **Migrate & seed the database**
   ```bash
   php artisan migrate --seed
   ```
   > **Warning:** `DatabaseSeeder` truncates all catalog/order/user tables to provide a clean slate containing 1 protected Super Admin account and default store settings. **Do not run on a live production database with real data.**

5. **Start the development server**
   ```bash
   php artisan serve
   ```
   Or start the Laravel dev environment:
   ```bash
   composer run dev
   ```
   Access the app at:
   - Storefront: `http://localhost:8000`
   - Admin Panel: `http://localhost:8000/admin/login`
   - Health Check: `http://localhost:8000/up`

---

## Default Seeded Admin Account

After running `php artisan db:seed`, a single protected Super Admin account is created:

- **Login URL:** `/admin/login`
- **Email:** `admin@aura-parfume.com`
- **Password:** See `database/seeders/DatabaseSeeder.php`

> **Security Notice:** Always change the default Super Admin password immediately after deploying to staging or production, and avoid committing real credentials to version control.

---

## REST API Overview (`v1`)

All API routes are prefixed with `/api/v1` and return JSON responses.

### Public Endpoints
| Method | Endpoint | Description |
| --- | --- | --- |
| `POST` | `/auth/register` | Register a new customer account |
| `POST` | `/auth/login` | Authenticate and obtain a Sanctum token |
| `GET` | `/products` | List fragrances (with filters) |
| `GET` | `/products/featured` | List featured fragrances |
| `GET` | `/products/new-arrivals` | List new arrival fragrances |
| `GET` | `/products/{idOrSlug}` | Product details |
| `GET` | `/products/{idOrSlug}/reviews` | Approved reviews for a product |
| `GET` | `/brands` / `/brands/{idOrSlug}` | List or view brands |
| `GET` | `/categories` / `/categories/{idOrSlug}` | List or view categories |
| `GET` | `/collections` / `/collections/{idOrSlug}` | List or view collections |
| `POST` | `/coupons/validate` | Validate a coupon code against a subtotal |

### Authenticated Client Endpoints (`auth:sanctum`)
| Method | Endpoint | Description |
| --- | --- | --- |
| `GET` | `/auth/me` | Current user profile |
| `PUT` | `/auth/profile` | Update user profile |
| `POST` | `/auth/logout` | Revoke current access token |
| `POST` | `/products/{id}/reviews` | Submit a product review |
| `GET` / `POST` | `/orders` | List user orders / create new order |
| `GET` | `/orders/{orderNumber}` | View order details |
| `POST` | `/orders/{orderNumber}/cancel` | Cancel an eligible order |
| `CRUD` | `/addresses` | Manage client shipping addresses |
| `GET` / `POST` / `DELETE` | `/wishlist` / `/wishlist/{productId}` | Manage wishlist |

### Admin Endpoints (`auth:sanctum` + `admin`)
Prefixed with `/api/v1/admin`:
- `GET /dashboard` — Admin dashboard metrics
- `CRUD /products`, `/brands`, `/categories`, `/collections`, `/coupons`
- `GET /orders`, `GET /orders/{id}`, `PUT /orders/{id}/status`
- `GET /reviews`, `PUT /reviews/{id}/status`, `DELETE /reviews/{id}`
- `GET /settings`, `PUT /settings`

---

## Running Tests

Execute the PHPUnit test suite:

```bash
php artisan test
```

Or via Composer (clears config cache first):

```bash
composer test
```

Run a specific test file:

```bash
php artisan test --filter=OrderCheckoutAndCartTest
```

### Feature Test Coverage
- `AdminCategoryBrandCollectionTest` — Categories, brands, collections CRUD, deletion protection, and frontend collection rendering
- `DatabaseAndModelTest` — Eloquent relationships, scopes, and schema integrity
- `OrderCheckoutAndCartTest` — Cart lifecycle, guest checkout guard, COD/QR/Card orders, admin status updates, and coupon discounts (percentage, fixed, min spend, removal, usage count)
- `ProductMultiImageAndPaginationTest` — Admin 10-per-page pagination, multi-image handling, category editing, and frontend category sidebar filtering
- `RestApiTest` — Public, authenticated client, and admin API `v1` endpoints
- `SecurityRateLimitingAndAdminAuthTest` — Rapid refresh limiter and progressive login lockouts
- `SuperAdminProtectionTest` — Super Admin deletion safeguards
- `WebRouteTest` — Storefront and admin route smoke checks

---

## Deploying to GitHub & Vercel

### 1. Push to GitHub

Ensure `.env`, `vendor/`, and `node_modules/` are excluded by `.gitignore` (never commit secrets or local database files).

```bash
git init
git add .
git commit -m "Initial commit: AURA Haute Parfumerie platform"
git branch -M main
git remote add origin https://github.com/<your-username>/<your-repo>.git
git push -u origin main
```

### 2. Vercel Deployment Considerations

Because **Vercel** is a serverless platform with a **read-only filesystem** (except `/tmp`), deploying a Laravel application on Vercel requires a few important setup steps:

1. **Serverless PHP Entrypoint (`vercel.json` + `api/index.php`)**
   - Laravel is not natively detected by Vercel without a community PHP runtime such as `vercel-php`.
   - Create an `api/index.php` forwarding requests to `public/index.php`, and a `vercel.json` routing static assets (`public/css`, `public/js`, `public/build`, `public/uploads`) and forwarding dynamic routes to `/api/index.php`.
2. **External Managed Database (Required)**
   - Do **not** use SQLite on Vercel, as local files do not persist across invocations.
   - Connect a managed **PostgreSQL** (e.g., Neon, Supabase) or **MySQL** database (e.g., PlanetScale, Railway, Aiven).
   - Run `php artisan migrate --force` against the production database.
3. **Cache & Sessions**
   - Because `PreventRapidRefresh` and `LoginRateLimiter` rely on Laravel's `Cache`, configure `CACHE_STORE=database` (or Redis/Upstash) and `SESSION_DRIVER=cookie` or `database` so rate-limit state persists reliably across serverless function instances.
4. **File & Image Uploads (Important)**
   - Currently, admin product and collection uploads write to `public/uploads/perfumes/{sku}/` and `public/uploads/collections/`.
   - On Vercel, writes to `public/` are **not permitted at runtime** (only existing committed images in `public/uploads/` will be served).
   - For persistent live image uploads in production, update the upload logic to store media on **S3-compatible object storage** (e.g., AWS S3, Cloudflare R2, DigitalOcean Spaces, or Vercel Blob).
5. **Alternative Laravel-Native Hosting**
   - If you need persistent local disk storage, background queue workers, or scheduled tasks without refactoring uploads, consider deploying directly to **Laravel Cloud**, **Railway**, **Render**, or a standard PHP VPS alongside GitHub.

### 3. Recommended Environment Variables (Production)

Configure these in your hosting dashboard (e.g., Vercel → Project Settings → Environment Variables):

```env
APP_NAME="AURA Haute Parfumerie Paris"
APP_ENV=production
APP_KEY=base64:<generate-with-php-artisan-key:generate>
APP_DEBUG=false
APP_URL=https://your-domain.vercel.app

LOG_CHANNEL=stderr

# Database (use your managed MySQL or PostgreSQL credentials)
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=your-db-name
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-password

# Serverless-safe Laravel cache/view paths (required on Vercel)
APP_CONFIG_CACHE=/tmp/config.php
APP_ROUTES_CACHE=/tmp/routes.php
APP_SERVICES_CACHE=/tmp/services.php
APP_PACKAGES_CACHE=/tmp/packages.php
VIEW_COMPILED_PATH=/tmp

CACHE_STORE=database
SESSION_DRIVER=database
QUEUE_CONNECTION=sync
```

---

## Developer Notes

- **Active Storefront Controller:** Web storefront routes in `routes/web.php` are handled by `app/Http/Controllers/FrontController.php`.
- **Category Views Folder Naming:** Admin category Blade templates are located at `resources/views/admin/categoty/` (intentional match with `Admin\CategoryController`).
- **Product Images:** The primary cover image path is persisted in `products.image`. Additional product angles uploaded via the dynamic repeater are stored in `public/uploads/perfumes/{sku}/` and auto-discovered via the `$product->all_images` accessor on `App\Models\Product`.
- **Frontend Assets:** Storefront styles and scripts are loaded directly from `public/css/front/style.css` and `public/js/front/front.js`, while Vite is configured for `resources/css/` and `resources/js/`.
- **Cache Clearing:** After modifying views, routes, or config, run:
  ```bash
  php artisan optimize:clear
  ```

---

## License

This project is built on the [Laravel framework](https://laravel.com) and is licensed under the [MIT License](https://opensource.org/licenses/MIT). Update this section if distributing under a proprietary client license.
#   a u r a  
 