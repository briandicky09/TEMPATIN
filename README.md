<div align="center">
  <img src="public/assets/img/city-skyline.svg" alt="TEMPATIN Illustration" width="140" />
  <h1>TEMPATIN</h1>
  <p><strong>Full-Stack Boarding House Discovery, Booking &amp; Property Management Platform</strong></p>
  <p>
    <a href="#project-overview">Overview</a> ·
    <a href="#features">Features</a> ·
    <a href="#tech-stack">Tech Stack</a> ·
    <a href="#screenshots">Screenshots</a> ·
    <a href="#installation">Installation</a> ·
    <a href="#testing">Testing</a>
  </p>
</div>

---

## Project Overview

**TEMPATIN** is a full-stack web application built with **Laravel 12** for discovering, booking, and managing boarding houses (*kos*) in Indonesia. It supports three distinct roles — **Public Visitors / Members (Tenants)**, **Property Owners**, and **Platform Administrators** — combining property search and filtering, room-level inventory, booking approval workflows, digital rental contracts, internal messaging, Midtrans Snap payments, Google OAuth, and DomPDF document generation.

---

## Features

- **Public Discovery & Detail Pages:** Browse curated boarding houses (`/kos`) with keyword, type (*Putra/Putri/Campur*), city, price range, facility filtering, sorting, and detailed property views (`/kos/{slug}`) with photo galleries and verified tenant reviews.
- **Role-Separated Authentication:** Dedicated login/registration flows for Members (`/member`) and Owners (`/owner`), Google OAuth (`laravel/socialite`), password reset tokens, and role-based middleware + policy authorization.
- **Booking, Contracts & Payments:** Tenant booking requests (`/member/booking/{slug}`), owner approval/rejection/check-in/check-out lifecycle, digital rental contracts with electronic signing and PDF download (`/kontrak/*`), DomPDF payment receipts, and Midtrans Snap + webhook integration (`/payment/midtrans/notification`).
- **Tenant Services:** Persistent favorites, survey scheduling (`/kos/{slug}/survey`), room maintenance issue reporting (`/member/laporan-kerusakan`), internal chat (`/pesan`), and database notifications.
- **Owner & Admin Consoles:** Owner dashboard with property/room CRUD (`/owner/kos`, `/owner/kos/{slug}/rooms`), tenant tracking, review replies, and revenue statistics; plus a Superadmin console (`/admin`) for listing moderation, user/booking oversight, and review moderation.

---

## Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend & Framework** | Laravel `^12.0` · PHP `^8.2` |
| **Frontend & Templating** | Blade Templates · Bootstrap · FontAwesome · Owl Carousel |
| **Integrations** | `midtrans/midtrans-php` (`^2.6`) · `barryvdh/laravel-dompdf` (`^3.1`) · `laravel/socialite` (`^5.31`) |
| **Database** | SQLite (local/testing) · MySQL / PostgreSQL (configurable via `.env`) |
| **Testing & Tooling** | PHPUnit `^11.0` · Laravel Pint · Mockery · Faker |

---

## Screenshots

| Homepage | Boarding House Explorer (`/kos`) |
| :---: | :---: |
| ![TEMPATIN Homepage](docs/screenshots/homepage.png) | ![TEMPATIN Kos Explorer](docs/screenshots/kos-list.png) |

| Property Detail (`/kos/{slug}`) | Owner Dashboard (`/owner`) |
| :---: | :---: |
| ![TEMPATIN Property Detail](docs/screenshots/kos-detail.png) | ![TEMPATIN Owner Dashboard](docs/screenshots/owner-dashboard.png) |

| Role-Aware Login (`/login`) |
| :---: |
| ![TEMPATIN Login](docs/screenshots/login.png) |

---

## Installation

### Prerequisites

- PHP `8.2+` (with `pdo_sqlite` / `pdo_mysql`, `mbstring`, `gd`, `dom`)
- Composer `2.x`

### Local Setup

```powershell
git clone https://github.com/briandicky09/TEMPATIN.git
cd TEMPATIN
composer install
cp .env.example .env
php artisan key:generate
```

If using SQLite (default in `.env.example`), create the SQLite file and run migrations + seeders:

```powershell
New-Item -ItemType File -Force -Path database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

---

## Environment Configuration

Template available in [`.env.example`](.env.example), plus Midtrans settings in [`config/midtrans.php`](config/midtrans.php):

| Variable | Description | Default / Example |
| :--- | :--- | :--- |
| `APP_NAME`, `APP_ENV`, `APP_URL`, `APP_TIMEZONE` | Application metadata and base URL | `TEMPATIN`, `local`, `http://localhost:8000`, `Asia/Jakarta` |
| `APP_KEY` | Laravel encryption key (`php artisan key:generate`) | *(generated)* |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Database driver and connection parameters | `sqlite` (or `mysql` with `tempatin`) |
| `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` | Session, cache, and queue backends | `database` |
| `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI` | Optional Google OAuth 2.0 credentials | `${APP_URL}/auth/google/callback` |
| `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_IS_PRODUCTION` | Midtrans payment gateway keys (from `config/midtrans.php`) | Sandbox / `false` |

---

## Usage

### Key Routes

- **Public:** `/`, `/kos`, `/kos/{slug}`, `/tentang`, `/kontak`, `/artikel`, `/promo`
- **Authentication:** `/login`, `/register`, `/lupa-password`, `/auth/google`
- **Member Area:** `/member`, `/member/kos`, `/member/favorit`, `/member/booking/{slug}`, `/member/invoice`, `/member/survei`, `/member/laporan-kerusakan`, `/pesan`, `/kontrak/booking/{booking_code}`
- **Owner Console:** `/owner`, `/owner/kos`, `/owner/kos/{slug}/rooms`, `/owner/bookings`, `/owner/survei`, `/owner/penghuni`, `/owner/laporan-kerusakan`, `/owner/statistik`
- **Admin Console:** `/admin`, `/admin/kos`, `/admin/users`, `/admin/bookings`, `/admin/reviews`

### Seeded Development Accounts (`DatabaseSeeder`)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Owner** | `owner@tempatin.id` | `password123` |
| **Member / Customer** | `dewi@email.com` | `password123` |

---

## Testing

[`phpunit.xml`](phpunit.xml) configures SQLite at `database/testing.sqlite`. Ensure the test SQLite file exists and is migrated before running the suite (because `Tests\TestCase` guards initialization and feature tests use `DatabaseTransactions`):

```powershell
New-Item -ItemType File -Force -Path database/testing.sqlite
$env:DB_CONNECTION="sqlite"; $env:DB_DATABASE="database/testing.sqlite"
php artisan migrate:fresh --seed --force
Remove-Item Env:\DB_CONNECTION, Env:\DB_DATABASE
php artisan test
```

**Observed result:** `Tests: 255 passed (873 assertions)`.

---

## Project Structure

```text
TEMPATIN/
├── app/
│   ├── Http/Controllers/       # Public, Auth, Member, Owner, Admin, Chat, Survey, Midtrans & PDF controllers
│   ├── Http/Requests/          # FormRequest input validation classes
│   ├── Models/ & Policies/     # Domain models & authorization policies
│   └── Providers/
├── config/                     # app.php, midtrans.php, services.php, database.php
├── database/
│   ├── migrations/             # 26 schema migrations (users, kos, rooms, bookings, invoices, contracts, chat, etc.)
│   └── seeders/                # FacilitySeeder & DatabaseSeeder
├── docs/screenshots/           # Captured application screenshots
├── packages/midtrans-php/      # Local Midtrans PHP SDK package
├── public/assets/              # Bootstrap, CSS, FontAwesome, SVG & property images
├── resources/views/            # Role-organized Blade views
├── routes/web.php              # Web & webhook routes
├── tests/                      # 255 PHPUnit feature & unit tests
├── DESIGN.md
└── composer.json
```

---

## Author

**Brian Dicky** — Informatics Student at UPN "Veteran" Jawa Timur  
- GitHub: [github.com/briandicky09](https://github.com/briandicky09)  
- LinkedIn: [linkedin.com/in/briandicky](https://www.linkedin.com/in/briandicky/)

### Verifikasi siklus kamar dan booking

Kamar opsional pada saat persetujuan harus tersedia di kos yang dipesan. Check-in mengubah kamar tersedia menjadi terisi. Check-out mengembalikan kamar terisi menjadi tersedia. Jika data kamar sudah berubah, periksa kembali detail booking sebelum mengulangi operasi.

Gunakan database SQLite khusus pengujian yang sudah dimigrasi dan di-seed sesuai workflow CI. Jalankan `php vendor/bin/phpunit tests/Feature/OwnerBookingTest.php`. SQLite memeriksa perubahan status dan otorisasi. Verifikasi penguncian baris dengan dua koneksi MySQL terpisah sebelum rilis.
