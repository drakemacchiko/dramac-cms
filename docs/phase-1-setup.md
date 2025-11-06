# Phase 1 — Foundation & Core Setup (Dramac CMS)

This document contains step-by-step commands and explanations to bootstrap Phase 1 locally on Windows (PowerShell).

Prerequisites:
- PHP 8.1+ (compatible with Laravel 11)
- Composer
- Node.js 18+ and npm/yarn
- MySQL or MariaDB
- Git

1) Create Laravel project (if you haven't already):

```powershell
cd f:\dramac-cms
composer create-project laravel/laravel:^11 dramac-cms
cd dramac-cms
```

2) Install Breeze, Filament, Stancl/Tenancy, Spatie Permission, Tailwind (commands):

```powershell
# From project root
composer require laravel/breeze --dev
php artisan breeze:install
composer require filament/filament
composer require stancl/tenancy
composer require spatie/laravel-permission
npm install tailwindcss postcss autoprefixer --save-dev
npx tailwindcss init -p
```

3) Setup environment and migrate:

```powershell
copy .env.example .env
php artisan key:generate
# Update .env DB_* settings manually or via script
php artisan migrate
```

4) Compile assets and run dev server:

```powershell
npm install
npm run dev
php artisan serve --host=127.0.0.1 --port=8000
```

Notes & next steps:
- Follow Stancl/Tenancy docs to configure single-database multi-tenancy (migrations, tenant model).
- Use Filament resources to scaffold admin UI after installing Filament.
- This doc includes commands only; the repository also contains stub migrations and models to get started.
