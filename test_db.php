<?php
require_once __DIR__ . '/bootstrap.php';

try {
    $pdo = db();
    echo "Database connection successful!\n";

    // Test if tables exist
    $tables = $pdo->query("SHOW TABLES LIKE 'users'")->fetchAll();
    if ($tables) {
        echo "Users table exists.\n";

        // Check if sample data exists
        $users = $pdo->query("SELECT COUNT(*) as count FROM users")->fetch();
        echo "Users in database: " . $users['count'] . "\n";

        $products = $pdo->query("SELECT COUNT(*) as count FROM products")->fetch();
        echo "Products in database: " . $products['count'] . "\n";
    } else {
        echo "Tables not found - they should be created automatically.\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>