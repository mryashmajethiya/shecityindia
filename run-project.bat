@echo off
echo ========================================
echo SheCity India - Laravel Project Setup
echo ========================================
echo.

REM Check if .env exists
if not exist .env (
    echo Creating .env file...
    copy env-template.txt .env
    echo .env file created!
    echo.
)

REM Try to find PHP
set PHP_PATH=
if exist "C:\wamp64\bin\php\php8.1.0\php.exe" set PHP_PATH=C:\wamp64\bin\php\php8.1.0\php.exe
if exist "C:\wamp64\bin\php\php8.2.0\php.exe" set PHP_PATH=C:\wamp64\bin\php\php8.2.0\php.exe
if exist "C:\wamp64\bin\php\php8.3.0\php.exe" set PHP_PATH=C:\wamp64\bin\php\php8.3.0\php.exe
if exist "C:\xampp\php\php.exe" set PHP_PATH=C:\xampp\php\php.exe

if "%PHP_PATH%"=="" (
    echo ERROR: PHP not found!
    echo Please install WAMP/XAMPP or add PHP to your PATH
    echo.
    echo Common WAMP locations:
    echo   C:\wamp64\bin\php\php8.1.0\php.exe
    echo   C:\wamp64\bin\php\php8.2.0\php.exe
    echo   C:\wamp64\bin\php\php8.3.0\php.exe
    echo.
    pause
    exit /b 1
)

echo Found PHP at: %PHP_PATH%
echo.

REM Check if vendor exists
if not exist vendor (
    echo Installing Composer dependencies...
    echo This may take a few minutes...
    %PHP_PATH% -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
    %PHP_PATH% composer-setup.php
    %PHP_PATH% composer.phar install
    del composer-setup.php
    del composer.phar
    echo.
)

REM Generate app key if not set
%PHP_PATH% artisan key:generate --force

echo.
echo ========================================
echo Starting Laravel development server...
echo ========================================
echo.
echo Server will be available at: http://localhost:8000
echo Press Ctrl+C to stop the server
echo.

%PHP_PATH% artisan serve

