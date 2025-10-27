<?php
// common/config.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// SQLite Database Configuration
define('DB_PATH', __DIR__ . '/../database/ars_brothers.db');

// Create database directory if it doesn't exist
$db_dir = dirname(DB_PATH);
if (!is_dir($db_dir)) {
    mkdir($db_dir, 0755, true);
}

try {
    $conn = new PDO('sqlite:' . DB_PATH);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec("PRAGMA foreign_keys = ON");
} catch (PDOException $e) {
    die("Database connection failed. Please run install.php. Error: " . $e->getMessage());
}

function format_currency($amount) { 
    return '₹' . number_format($amount, 2); 
}
?>
