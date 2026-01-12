# Setup Guide - SheCity India Laravel Project

## Quick Start

### Step 1: Install Composer Dependencies
```bash
composer install
```

If composer is not installed, download it from: https://getcomposer.org/download/

### Step 2: Generate Application Key
```bash
php artisan key:generate
```

If PHP is not in your PATH (common with WAMP), use the full path:
```bash
C:\wamp64\bin\php\php8.1.0\php.exe artisan key:generate
```
(Adjust the PHP version number as needed)

### Step 3: Install Node Dependencies (if not done)
```bash
npm install
```

### Step 4: Build Assets
```bash
npm run build
```

Or for development with hot reload:
```bash
npm run dev
```

### Step 5: Start the Server

**Option A: Using Laravel's built-in server**
```bash
php artisan serve
```

**Option B: Using WAMP**
- Make sure WAMP is running
- Point your virtual host to: `d:\wampp\www\shecity\public`
- Access via: `http://localhost/shecity` or your configured domain

### Step 6: Access the Application
- Laravel server: http://localhost:8000
- WAMP: http://localhost/shecity (or your configured domain)

## Common Issues & Solutions

### Issue 1: "Class not found" or "Vendor directory missing"
**Solution:** Run `composer install`

### Issue 2: "No application encryption key has been specified"
**Solution:** Run `php artisan key:generate`

### Issue 3: "Storage directory not writable"
**Solution:** Make sure these directories exist and are writable:
- `storage/framework/cache`
- `storage/framework/sessions`
- `storage/framework/views`
- `storage/logs`
- `bootstrap/cache`

### Issue 4: "View not found"
**Solution:** Check that all Blade files are in `resources/views/`

### Issue 5: PHP not found
**Solution:** 
- Add PHP to your system PATH, OR
- Use the full path to PHP: `C:\wamp64\bin\php\php8.1.0\php.exe`

## Database Configuration

Your `.env` file is already configured with:
- Database: `shecityindia`
- Host: `127.0.0.1`
- Username: `root`
- Password: (empty - adjust if needed)

Make sure:
1. WAMP MySQL is running
2. Database `shecityindia` exists
3. MySQL credentials match your `.env` file

## File Permissions (Linux/Mac)

If you're on Linux/Mac, make sure storage directories are writable:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

## Troubleshooting

### Check for errors:
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

### View Laravel logs:
Check `storage/logs/laravel.log` for detailed error messages.

## Need Help?

If you encounter errors:
1. Check `storage/logs/laravel.log` for detailed error messages
2. Make sure all dependencies are installed
3. Verify database connection
4. Check that all required directories exist

