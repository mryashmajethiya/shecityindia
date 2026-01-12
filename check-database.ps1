Write-Host "==================================================" -ForegroundColor Cyan
Write-Host "  Database Connection Test" -ForegroundColor Cyan
Write-Host "==================================================" -ForegroundColor Cyan
Write-Host ""

# Test MySQL connection
Write-Host "Testing MySQL connection..." -ForegroundColor Yellow
Write-Host ""

# Try to connect to MySQL and create database if it doesn't exist
$mysqlPath = "d:\wampp\bin\mysql\mysql8.4.3\bin\mysql.exe"

if (Test-Path $mysqlPath) {
    Write-Host "MySQL found at: $mysqlPath" -ForegroundColor Green
    
    # Create the database
    Write-Host ""
    Write-Host "Creating database 'shecityindia' if it doesn't exist..." -ForegroundColor Yellow
    
    $createDbCommand = "CREATE DATABASE IF NOT EXISTS shecityindia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    
    & $mysqlPath -u root -e $createDbCommand
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "[SUCCESS] Database 'shecityindia' is ready!" -ForegroundColor Green
    } else {
        Write-Host "[ERROR] Failed to create database. Please check MySQL is running." -ForegroundColor Red
        exit 1
    }
} else {
    Write-Host "[WARNING] MySQL executable not found at expected location." -ForegroundColor Yellow
    Write-Host "Please ensure WAMPP MySQL is running and the database 'shecityindia' exists." -ForegroundColor Yellow
}

Write-Host ""
Write-Host "==================================================" -ForegroundColor Cyan
