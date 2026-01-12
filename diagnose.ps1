# Laravel Project Diagnostic Script
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "SheCity India - Laravel Diagnostic" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$issues = @()
$warnings = @()

# Check .env file
Write-Host "Checking .env file..." -ForegroundColor Yellow
if (Test-Path .env) {
    Write-Host "  ✓ .env file exists" -ForegroundColor Green
    $envContent = Get-Content .env -Raw
    if (($envContent -match "APP_KEY=\s*$") -or ($envContent -notmatch "APP_KEY=base64:" -and $envContent -match "APP_KEY=$")) {
        $warnings += "APP_KEY is not set. Run: php artisan key:generate"
        Write-Host "  ⚠ APP_KEY is not set" -ForegroundColor Yellow
    } else {
        Write-Host "  ✓ APP_KEY is set" -ForegroundColor Green
    }
} else {
    $issues += ".env file is missing"
    Write-Host "  ✗ .env file not found" -ForegroundColor Red
    if (Test-Path env-template.txt) {
        Write-Host "  → Creating .env from template..." -ForegroundColor Yellow
        Copy-Item env-template.txt .env
        Write-Host "  ✓ .env file created" -ForegroundColor Green
    }
}

# Check vendor directory
Write-Host "`nChecking Composer dependencies..." -ForegroundColor Yellow
if (Test-Path vendor) {
    Write-Host "  ✓ vendor directory exists" -ForegroundColor Green
} else {
    $issues += "Composer dependencies not installed"
    Write-Host "  ✗ vendor directory not found" -ForegroundColor Red
    Write-Host "  → Run: composer install" -ForegroundColor Yellow
}

# Check storage directories
Write-Host "`nChecking storage directories..." -ForegroundColor Yellow
$storageDirs = @(
    "storage\framework\cache",
    "storage\framework\sessions",
    "storage\framework\views",
    "storage\logs",
    "bootstrap\cache"
)

foreach ($dir in $storageDirs) {
    if (Test-Path $dir) {
        Write-Host "  ✓ $dir exists" -ForegroundColor Green
    } else {
        Write-Host "  → Creating $dir..." -ForegroundColor Yellow
        New-Item -ItemType Directory -Force -Path $dir | Out-Null
        Write-Host "  ✓ $dir created" -ForegroundColor Green
    }
}

# Check essential files
Write-Host "`nChecking essential files..." -ForegroundColor Yellow
$essentialFiles = @(
    "artisan",
    "bootstrap\app.php",
    "public\index.php",
    "routes\web.php"
)

foreach ($file in $essentialFiles) {
    if (Test-Path $file) {
        Write-Host "  ✓ $file exists" -ForegroundColor Green
    } else {
        $issues += "$file is missing"
        Write-Host "  ✗ $file not found" -ForegroundColor Red
    }
}

# Check PHP
Write-Host "`nChecking PHP..." -ForegroundColor Yellow
$phpPaths = @(
    "C:\wamp64\bin\php\php8.1.0\php.exe",
    "C:\wamp64\bin\php\php8.2.0\php.exe",
    "C:\wamp64\bin\php\php8.3.0\php.exe",
    "C:\xampp\php\php.exe"
)

$phpFound = $false
foreach ($phpPath in $phpPaths) {
    if (Test-Path $phpPath) {
        Write-Host "  ✓ PHP found at: $phpPath" -ForegroundColor Green
        $phpFound = $true
        $env:PHP_PATH = $phpPath
        break
    }
}

if (-not $phpFound) {
    try {
        $phpVersion = php -v 2>&1
        if ($LASTEXITCODE -eq 0) {
            Write-Host "  ✓ PHP is in PATH" -ForegroundColor Green
            $phpFound = $true
        }
    } catch {
        $warnings += "PHP not found in PATH or common locations"
        Write-Host "  ⚠ PHP not found" -ForegroundColor Yellow
        Write-Host "  → Add PHP to PATH or use full path to PHP" -ForegroundColor Yellow
    }
}

# Summary
Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "Summary" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

if ($issues.Count -eq 0 -and $warnings.Count -eq 0) {
    Write-Host "✓ All checks passed! Project should be ready to run." -ForegroundColor Green
    Write-Host "`nTo start the server:" -ForegroundColor Cyan
    if ($phpFound) {
        Write-Host "  php artisan serve" -ForegroundColor White
    } else {
        Write-Host "  Use the full path to PHP: C:\wamp64\bin\php\php8.1.0\php.exe artisan serve" -ForegroundColor White
    }
} else {
    if ($issues.Count -gt 0) {
        Write-Host "`nIssues found:" -ForegroundColor Red
        foreach ($issue in $issues) {
            Write-Host "  ✗ $issue" -ForegroundColor Red
        }
    }
    
    if ($warnings.Count -gt 0) {
        Write-Host "`nWarnings:" -ForegroundColor Yellow
        foreach ($warning in $warnings) {
            Write-Host "  ⚠ $warning" -ForegroundColor Yellow
        }
    }
    
    Write-Host "`nNext steps:" -ForegroundColor Cyan
    if ($issues -contains "Composer dependencies not installed") {
        Write-Host "  1. Run: composer install" -ForegroundColor White
    }
    if ($warnings -like "*APP_KEY*") {
        Write-Host "  2. Run: php artisan key:generate" -ForegroundColor White
    }
}

Write-Host ""

