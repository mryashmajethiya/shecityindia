<?php

use Illuminate\Support\Facades\DB;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    echo "Testing database connection...\n";
    echo "Database: " . config('database.default') . "\n";
    echo "Host: " . config('database.connections.mysql.host') . "\n";
    echo "Database Name: " . config('database.connections.mysql.database') . "\n";
    echo "Username: " . config('database.connections.mysql.username') . "\n";
    echo "\n";

    $pdo = DB::connection()->getPdo();
    echo "✓ PDO Connection successful!\n";

    $tables = DB::select('SHOW TABLES');
    echo "✓ Tables found: " . count($tables) . "\n";

    foreach ($tables as $table) {
        $tableName = array_values((array) $table)[0];
        echo "  - $tableName\n";
    }

} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "\nFull error:\n";
    echo $e->getTraceAsString() . "\n";
}
