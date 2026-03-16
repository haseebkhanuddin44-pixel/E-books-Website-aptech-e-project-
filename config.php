<?php
// Global Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'global_publisher_db');

// Synchronization: Set PHP timezone to UTC
date_default_timezone_set('UTC');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Synchronization: Set MySQL session timezone to UTC
    $pdo->exec("SET time_zone = '+00:00'");
} catch (PDOException $e) {
    error_log("Connection failed: " . $e->getMessage());
    die("A database error occurred. Please try again later.");
}

session_start();

// Security: CSRF Protection
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['membership_level']) && $_SESSION['membership_level'] === 'Admin';
}

// Security: Sanitize Output
function h($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>
