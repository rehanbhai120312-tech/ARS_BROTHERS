<?php
// common/config.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
define('DB_HOST', '127.0.0.1'); define('DB_USER', 'root'); define('DB_PASS', 'root'); define('DB_NAME', 'ars_brothers_tournament');
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) { die("Database connection failed. Please run install.php."); }
$conn->set_charset("utf8mb4");
function format_currency($amount) { return '₹' . number_format($amount, 2); }
?>