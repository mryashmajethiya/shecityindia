<?php

try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=shecityindia;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✓ Database connection successful!\n";

    // Try to create a test table
    $sql = "CREATE TABLE IF NOT EXISTS test_table (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $pdo->exec($sql);
    echo "✓ Test table created successfully!\n";

    // Drop the test table
    $pdo->exec("DROP TABLE IF EXISTS test_table");
    echo "✓ Test table dropped successfully!\n";

    echo "\nDatabase is working correctly!\n";

} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
