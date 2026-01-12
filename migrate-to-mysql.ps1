Write-Host "==================================================" -ForegroundColor Cyan
Write-Host "  SheCity India - MySQL Database Migration" -ForegroundColor Cyan
Write-Host "==================================================" -ForegroundColor Cyan
Write-Host ""

# Step 1: Check if .env file exists
if (-Not (Test-Path ".env")) {
    Write-Host "[ERROR] .env file not found!" -ForegroundColor Red
    Write-Host "Creating .env from template..." -ForegroundColor Yellow
    Copy-Item "env-template.txt" ".env"
    Write-Host "[SUCCESS] .env file created!" -ForegroundColor Green
}

# Step 2: Update .env file to use MySQL
Write-Host "[STEP 1] Updating .env file to use shecityindia database..." -ForegroundColor Yellow

$envContent = Get-Content ".env" -Raw

# Update database connection settings
$envContent = $envContent -replace "DB_CONNECTION=.*", "DB_CONNECTION=mysql"
$envContent = $envContent -replace "DB_HOST=.*", "DB_HOST=127.0.0.1"
$envContent = $envContent -replace "DB_PORT=.*", "DB_PORT=3306"
$envContent = $envContent -replace "DB_DATABASE=.*", "DB_DATABASE=shecityindia"
$envContent = $envContent -replace "DB_USERNAME=.*", "DB_USERNAME=root"
$envContent = $envContent -replace "DB_PASSWORD=.*", "DB_PASSWORD="

Set-Content ".env" $envContent

Write-Host "[SUCCESS] Database configuration updated!" -ForegroundColor Green
Write-Host ""

# Step 3: Clear Laravel cache
Write-Host "[STEP 2] Clearing Laravel configuration cache..." -ForegroundColor Yellow
d:\wampp\bin\php\php8.3.28\php.exe artisan config:clear
Write-Host "[SUCCESS] Cache cleared!" -ForegroundColor Green
Write-Host ""

# Step 4: Run migrations
Write-Host "[STEP 3] Running database migrations..." -ForegroundColor Yellow
Write-Host "This will create all tables in the shecityindia database..." -ForegroundColor Cyan
d:\wampp\bin\php\php8.3.28\php.exe artisan migrate:fresh

if ($LASTEXITCODE -eq 0) {
    Write-Host "[SUCCESS] Migrations completed successfully!" -ForegroundColor Green
} else {
    Write-Host "[ERROR] Migration failed! Please check the error above." -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "==================================================" -ForegroundColor Cyan
Write-Host "  Migration Complete!" -ForegroundColor Green
Write-Host "==================================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Your database 'shecityindia' is now ready!" -ForegroundColor Green
Write-Host "Tables created:" -ForegroundColor Yellow
Write-Host "  - podcasts" -ForegroundColor White
Write-Host "  - resource_items" -ForegroundColor White
Write-Host "  - migrations" -ForegroundColor White
Write-Host ""
Write-Host "Next steps:" -ForegroundColor Yellow
Write-Host "  1. Add data through the admin panel" -ForegroundColor White
Write-Host "  2. Or run seeders if available" -ForegroundColor White
Write-Host ""
