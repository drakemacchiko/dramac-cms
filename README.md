# Dramac CMS

Laravel-based multi-tenant CMS platform (Dramac CMS)

This repository contains the project scaffolding and AI-driven development prompts.

Quick start (Windows PowerShell):

```powershell
# Requires PHP, Composer, Node.js, npm installed and in PATH
cd f:\dramac-cms
# Create project (if not created yet) - uncomment if needed
# composer create-project laravel/laravel:^11 dramac-cms

# Install PHP dependencies
composer install

# Install Node dependencies and build assets
npm install
npm run dev

# Copy .env and set DB config
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate

# Start local dev server
php artisan serve --host=127.0.0.1 --port=8000
```

For full Phase 1 setup see `docs/phase-1-setup.md`.
