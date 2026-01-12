# Quick script to use PHP from saved path or find it
if (Test-Path ".php-path.txt") {
    $phpPath = Get-Content ".php-path.txt" -Raw
    $phpPath = $phpPath.Trim()
    $env:Path = "$($phpPath | Split-Path -Parent);$env:Path"
    Write-Host "Using PHP from: $phpPath" -ForegroundColor Green
    & $phpPath $args
} else {
    Write-Host "Running setup to find PHP..." -ForegroundColor Yellow
    .\setup-php-path.ps1
}

