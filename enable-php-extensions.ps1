# PowerShell script to enable required PHP extensions for Laravel
$phpIniPath = "C:\xampp\php\php.ini"

Write-Host "Enabling required PHP extensions..." -ForegroundColor Green

# Read the current php.ini content
$content = Get-Content $phpIniPath

# Enable required extensions by removing semicolons
$content = $content -replace ';extension=intl', 'extension=intl'
$content = $content -replace ';extension=pdo_mysql', 'extension=pdo_mysql'
$content = $content -replace ';extension=mbstring', 'extension=mbstring'
$content = $content -replace ';extension=openssl', 'extension=openssl'
$content = $content -replace ';extension=curl', 'extension=curl'
$content = $content -replace ';extension=gd', 'extension=gd'
$content = $content -replace ';extension=zip', 'extension=zip'

# Write back to php.ini
$content | Set-Content $phpIniPath

Write-Host "PHP extensions enabled successfully!" -ForegroundColor Green
Write-Host "You may need to restart XAMPP for changes to take effect." -ForegroundColor Yellow