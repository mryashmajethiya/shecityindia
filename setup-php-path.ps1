# Script to find and use PHP from WAMP
Write-Host "Finding PHP in WAMP..." -ForegroundColor Cyan

$phpPaths = @(
    "D:\wampp\bin\php\php8.0.30\php.exe",
    "C:\wamp64\bin\php\php8.3.0\php.exe",
    "C:\wamp64\bin\php\php8.2.0\php.exe",
    "C:\wamp64\bin\php\php8.1.0\php.exe",
    "C:\wamp64\bin\php\php8.0.0\php.exe",
    "C:\wampp\bin\php\php8.3.0\php.exe",
    "C:\wampp\bin\php\php8.2.0\php.exe",
    "C:\wampp\bin\php\php8.1.0\php.exe",
    "C:\xampp\php\php.exe"
)

$phpFound = $null
foreach ($path in $phpPaths) {
    if (Test-Path $path) {
        $phpFound = $path
        Write-Host "✓ Found PHP at: $path" -ForegroundColor Green
        break
    }
}

if ($phpFound) {
    # Add to PATH for this session
    $phpDir = Split-Path -Parent $phpFound
    $env:Path = "$phpDir;$env:Path"
    Write-Host ""
    Write-Host "PHP added to PATH for this session" -ForegroundColor Green
    Write-Host "You can now use 'php' command" -ForegroundColor Green
    
    # Test PHP
    Write-Host ""
    Write-Host "Testing PHP..." -ForegroundColor Yellow
    & $phpFound -v
    
    Write-Host ""
    Write-Host "========================================" -ForegroundColor Cyan
    Write-Host "Next Steps:" -ForegroundColor Cyan
    Write-Host "========================================" -ForegroundColor Cyan
    Write-Host "1. Install Composer dependencies:" -ForegroundColor White
    Write-Host "   composer install" -ForegroundColor Gray
    Write-Host ""
    Write-Host "2. Generate application key:" -ForegroundColor White
    Write-Host "   php artisan key:generate" -ForegroundColor Gray
    Write-Host ""
    Write-Host "3. Start the server:" -ForegroundColor White
    Write-Host "   php artisan serve" -ForegroundColor Gray
    Write-Host ""
    
    # Save PHP path to a file for future use
    $phpFound | Out-File -FilePath ".php-path.txt" -Encoding utf8
    Write-Host "PHP path saved to .php-path.txt" -ForegroundColor Gray
} else {
    Write-Host "PHP not found in common WAMP/XAMPP locations" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please:" -ForegroundColor Yellow
    Write-Host "1. Make sure WAMP is installed" -ForegroundColor White
    Write-Host "2. Or manually find your PHP path and add it to PATH" -ForegroundColor White
    Write-Host ""
    Write-Host "To add PHP to PATH permanently:" -ForegroundColor Cyan
    Write-Host "1. Find your PHP.exe location (usually in WAMP bin folder)" -ForegroundColor White
    Write-Host "2. Add it to System Environment Variables PATH" -ForegroundColor White
}

