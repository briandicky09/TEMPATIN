# Contributing to TEMPATIN

Thank you for your interest in contributing to **TEMPATIN**! Bug fixes, test improvements, and documentation updates are welcome.

## Prerequisites

- PHP `8.2+` (with `pdo_sqlite`, `pdo_mysql`, `mbstring`, `openssl`, `xml`, `gd`)
- Composer `2.x`

## Local Setup

1. Fork this repository and clone your fork:

   ```bash
   git clone https://github.com/<your-username>/TEMPATIN.git
   cd TEMPATIN
   ```

2. Install dependencies and configure your environment:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

3. Run migrations and seeders (MySQL or SQLite):

   ```bash
   php artisan migrate --seed
   php artisan serve
   ```

## Running Tests

`phpunit.xml` is configured to use SQLite at `database/testing.sqlite` with mock Midtrans sandbox credentials. On a fresh clone:

```bash
touch database/testing.sqlite
DB_CONNECTION=sqlite DB_DATABASE=database/testing.sqlite php artisan migrate:fresh --seed --force
php artisan test
```

On Windows PowerShell:

```powershell
New-Item -ItemType File -Force -Path database/testing.sqlite
$env:DB_CONNECTION="sqlite"; $env:DB_DATABASE="database/testing.sqlite"
php artisan migrate:fresh --seed --force
Remove-Item Env:\DB_CONNECTION, Env:\DB_DATABASE
php artisan test
```

## Code Style

Check PHP formatting with Laravel Pint before opening a pull request:

```bash
./vendor/bin/pint --test
```

## Pull Request Guidelines

1. Create a focused branch from `main` (e.g., `fix/booking-validation`, `docs/update-setup`).
2. Keep each pull request focused on a single fix, feature, or documentation improvement.
3. Add or update PHPUnit tests in `tests/Feature/` or `tests/Unit/` for behavior changes.
4. Ensure `php artisan test` passes cleanly before submitting your PR.
5. Never commit `.env` files, real payment gateway keys, or `database/*.sqlite`.
