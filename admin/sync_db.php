<?php
require_once '../config.php';

// Secure Admin Check
if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

try {
    $schema_path = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'schema.sql';
    $sql = file_get_contents($schema_path);
    if ($sql === false) {
        die("Error: schema.sql not found at: " . $schema_path);
    }
    
    // Split SQL into individual statements by semicolon
    // First, remove comments to avoid issues with semicolons in comments
    $sql = preg_replace('/--.*$/m', '', $sql);
    $queries = explode(';', $sql);
    
    $count = 0;
    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            $pdo->exec($query);
            $count++;
        }
    }
    
    echo "Successfully executed $count SQL statements. Database has been synchronized.";
} catch (PDOException $e) {
    echo "Error syncing database: " . $e->getMessage();
}
?>
