<?php
/**
 * Database Migration Script
 * Run this script once to apply the database changes
 */

// Include configuration
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

try {
    // Read the migration file
    $migrationFile = __DIR__ . '/migrations/20240906_add_remember_token_fields.sql';
    $sql = file_get_contents($migrationFile);
    
    if ($sql === false) {
        throw new Exception("Failed to read migration file");
    }
    
    // Execute the migration
    $pdo->exec($sql);
    
    echo "Migration completed successfully!\n";
    
} catch (Exception $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
    if (isset($pdo)) {
        echo "Error info: " . print_r($pdo->errorInfo(), true) . "\n";
    }
    exit(1);
}
