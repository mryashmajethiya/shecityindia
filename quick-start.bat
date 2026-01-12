@echo off
echo ========================================
echo SheCity India - Quick Start
echo ========================================
echo.

REM Check if PHP path is saved
if exist .php-path.txt (
    for /f "delims=" %%i in (.php-path.txt) do set PHP_PATH=%%i
    echo Using PHP from: %PHP_PATH%
) else (
    echo Finding PHP...
    powershell -ExecutionPolicy Bypass -File setup-php-path.ps1
    if exist .php-path.txt (
        for /f "delims=" %%i in (.php-path.txt) do set PHP_PATH=%%i
    ) else (
        echo ERROR: Could not find PHP
        echo Please run: setup-php-path.ps1
        pause
        exit /b 1
    )
)

echo.
echo ========================================
echo Installing Dependencies
echo ========================================
echo.

REM Check if vendor exists
if not exist vendor (
    echo Installing Composer dependencies...
    echo This may take a few minutes...
    composer install
    if errorlevel 1 (
        echo ERROR: Composer install failed
        pause
        exit /b 1
    )
) else (
    echo Composer dependencies already installed
)

echo.
echo ========================================
echo Generating Application Key
echo ========================================
echo.

"%PHP_PATH%" artisan key:generate --force
if errorlevel 1 (
    echo ERROR: Failed to generate key
    pause
    exit /b 1
)

echo.
echo ========================================
echo Starting Server
echo ========================================
echo.
echo Server will be available at: http://localhost:8000
echo Press Ctrl+C to stop the server
echo.

"%PHP_PATH%" artisan serve

