# Fieldnotes — Employee Management

A lightweight Laravel 11 app for managing an employee directory and the departments employees belong to. It includes a custom responsive admin interface and is intended for use by authenticated administrators only.

## Requirements

- PHP 8.2+
- Composer
- MySQL and the PHP PDO MySQL extension

## Get started (PowerShell)

Run these commands from the project directory:

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
composer install
php artisan key:generate
```

Create a MySQL database named `alisonsems` and set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` to match your local MySQL setup.

### Administrator sign-in

For a fresh database, configure at least one administrator in `.env` before seeding. You can configure both locally.

- **Local test administrator** — With `APP_ENV=local`, set `TEST_ADMIN_PASSWORD` to a unique password. Sign in with **`user@test.com`** and the password used when the account was created. You can leave `ADMIN_PASSWORD` blank for this setup.
- **Primary administrator** — Set `ADMIN_EMAIL` and a long, unique `ADMIN_PASSWORD`. Each seed run with a nonempty `ADMIN_PASSWORD` sets the primary account’s password to that value.

If the database is already migrated, run `php artisan db:seed` to add the local test administrator. Rerunning the seeder leaves an existing test account’s password unchanged.

For a fresh installation, finish setup with the following commands.

```powershell
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Visit the local URL printed by `php artisan serve` and sign in with the administrator credentials from `.env`. The seeder also creates starter departments. There is no public registration page.

> Keep `.env` private and do not use the example credentials in a deployed environment. Configure production-appropriate database, debug, and filesystem settings before deployment.

## What’s included

- Administrator sign-in and sign-out, with employee and department pages protected by authentication and an administrator check.
- Employee create, detail, edit, and delete screens.
- Employee name, email, phone, birth date, gender, address, department, and optional profile photo.
- Department management and a database-backed department selector on employee forms.
- Employee listing with search by name, phone, email, or department, plus pagination.
- Employee age derived from date of birth and the related department name shown in the directory.
- Validation for employee/department input and image uploads. A department cannot be deleted while employees are assigned to it.
- Responsive handcrafted dashboard with a sidebar, styled tables, forms, and profile pages.

## Profile photos

Photos are saved to Laravel’s `public` filesystem disk under `storage/app/public/employee-photos`. Run `php artisan storage:link` to expose them through `public/storage`. Accepted formats are JPEG, PNG, and WebP, up to 2 MB.

## Useful commands

```powershell
php artisan migrate --seed
php artisan serve
composer test
```

`composer test` runs the Laravel test suite.
