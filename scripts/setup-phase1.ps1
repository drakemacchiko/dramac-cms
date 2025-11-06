# PowerShell script to bootstrap Phase 1 (local development)
# Run from project root: .\scripts\setup-phase1.ps1

param(
    [string]$projectDir = "f:\dramac-cms",
    [string]$php = "php",
    [string]$composer = "composer",
    [string]$node = "node",
    [string]$npm = "npm"
)

Set-Location $projectDir
Write-Host "Installing PHP dependencies..."
& $composer install

if (Test-Path .env -PathType Leaf) {
    Write-Host ".env already exists"
} else {
    Copy-Item .env.example .env
}

Write-Host "Generating app key..."
& $php artisan key:generate

Write-Host "Running migrations..."
& $php artisan migrate

Write-Host "Installing node modules..."
& $npm install

Write-Host "Building assets (dev)..."
& $npm run dev

Write-Host "Done. Start server with: php artisan serve --host=127.0.0.1 --port=8000"
