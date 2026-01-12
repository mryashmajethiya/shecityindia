@echo off
echo ========================================
echo SheCity India - Laravel Project
echo ========================================
echo.

set PHP_PATH=D:\wampp\bin\php\php8.0.30\php.exe

if not exist "%PHP_PATH%" (
    echo ERROR: PHP not found at %PHP_PATH%
    echo Please update PHP_PATH in this file
    pause
    exit /b 1
)

echo Using PHP: %PHP_PATH%
echo.

REM Check if vendor exists
if not exist vendor (
    echo [1/3] Installing Composer dependencies...
    echo This may take a few minutes...
    composer install
    if errorlevel 1 (
        echo ERROR: Composer install failed
        echo Make sure Composer is installed: https://getcomposer.org/download/
        pause
        exit /b 1
    )
    echo.
) else (
    echo [1/3] Composer dependencies already installed
    echo.
)

REM Generate app key
echo [2/3] Generating application key...
"%PHP_PATH%" artisan key:generate --force
if errorlevel 1 (
    echo WARNING: Key generation failed, but continuing...
)
echo.

REM Start server
echo [3/3] Starting Laravel development server...
echo.
echo ========================================
echo Server will be available at:
echo http://localhost:8000
echo ========================================
echo.
echo Press Ctrl+C to stop the server
echo.

"%PHP_PATH%" artisan serve

