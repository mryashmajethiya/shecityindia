<?php
/**
 * Quick error checker for Laravel setup
 */

echo "Checking Laravel Setup...\n\n";

// Check .env file
if (!file_exists('.env')) {
    echo "❌ .env file not found!\n";
    echo "   Creating from template...\n";
    if (file_exists('env-template.txt')) {
        copy('env-template.txt', '.env');
        echo "   ✓ .env file created\n\n";
    } else {
        echo "   ✗ env-template.txt not found\n\n";
    }
} else {
    echo "✓ .env file exists\n\n";
}

// Check vendor directory
if (!is_dir('vendor')) {
    echo "❌ vendor directory not found!\n";
    echo "   Run: composer install\n\n";
} else {
    echo "✓ vendor directory exists\n\n";
}

// Check storage directories
$storageDirs = [
    'storage/framework/cache',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs',
];

foreach ($storageDirs as $dir) {
    if (!is_dir($dir)) {
        echo "⚠ Creating directory: $dir\n";
        mkdir($dir, 0755, true);
    } else {
        echo "✓ $dir exists\n";
    }
}

// Check bootstrap/cache
if (!is_dir('bootstrap/cache')) {
    echo "⚠ Creating directory: bootstrap/cache\n";
    mkdir('bootstrap/cache', 0755, true);
} else {
    echo "✓ bootstrap/cache exists\n";
}

echo "\n";
echo "Checking .env configuration...\n";

if (file_exists('.env')) {
    $env = file_get_contents('.env');
    
    if (strpos($env, 'APP_KEY=') !== false && strpos($env, 'APP_KEY=') === strpos($env, 'APP_KEY=')) {
        $keyLine = explode("\n", $env);
        $hasKey = false;
        foreach ($keyLine as $line) {
            if (preg_match('/^APP_KEY=(.+)$/', $line, $matches)) {
                if (!empty(trim($matches[1]))) {
                    $hasKey = true;
                    break;
                }
            }
        }
        if (!$hasKey) {
            echo "⚠ APP_KEY is not set\n";
            echo "   Run: php artisan key:generate\n\n";
        } else {
            echo "✓ APP_KEY is set\n\n";
        }
    }
    
    if (strpos($env, 'DB_DATABASE=shecityindia') !== false) {
        echo "✓ Database name is set to 'shecityindia'\n";
    } else {
        echo "⚠ Database name may not be set correctly\n";
    }
}

echo "\n";
echo "Setup check complete!\n";
echo "\n";
echo "Next steps:\n";
echo "1. Make sure WAMP/XAMPP is running\n";
echo "2. Run: composer install (if vendor doesn't exist)\n";
echo "3. Run: php artisan key:generate (if APP_KEY is not set)\n";
echo "4. Run: php artisan serve\n";
echo "\n";

