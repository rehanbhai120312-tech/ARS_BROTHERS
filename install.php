<?php
// install.php - SQLite Installation Script
require_once 'common/config.php';

$admin_user = 'admin'; 
$admin_pass = 'admin123';

error_reporting(0); 
ini_set('display_errors', 0); 
header('Content-Type: text/plain; charset=utf-8');

$upload_dir = __DIR__ . '/uploads'; 
if (!is_dir($upload_dir)) { mkdir($upload_dir, 0755, true); }
$htaccess_content = "Options -Indexes\n<FilesMatch \"\.(php|phtml|pl|py|cgi)$\">\n    ForceType text/plain\n</FilesMatch>";
file_put_contents($upload_dir . '/.htaccess', $htaccess_content);

try {
    // Drop existing tables
    $conn->exec("DROP TABLE IF EXISTS transactions");
    $conn->exec("DROP TABLE IF EXISTS participants");
    $conn->exec("DROP TABLE IF EXISTS deposits");
    $conn->exec("DROP TABLE IF EXISTS withdrawals");
    $conn->exec("DROP TABLE IF EXISTS tournaments");
    $conn->exec("DROP TABLE IF EXISTS admin");
    $conn->exec("DROP TABLE IF EXISTS users");
    $conn->exec("DROP TABLE IF EXISTS settings");

    // Create users table
    $conn->exec("
        CREATE TABLE users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            wallet_balance REAL DEFAULT 0.00,
            is_blocked INTEGER NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Create admin table
    $conn->exec("
        CREATE TABLE admin (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL
        )
    ");

    // Create tournaments table
    $conn->exec("
        CREATE TABLE tournaments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title VARCHAR(100) NOT NULL,
            game_name VARCHAR(50) NOT NULL,
            entry_fee REAL NOT NULL,
            prize_pool REAL NOT NULL,
            match_time DATETIME NOT NULL,
            room_id VARCHAR(100) DEFAULT NULL,
            room_password VARCHAR(100) DEFAULT NULL,
            status VARCHAR(20) DEFAULT 'Upcoming' CHECK(status IN ('Upcoming', 'Live', 'Completed')),
            commission_percentage INTEGER DEFAULT 20,
            winner_id INTEGER DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Create participants table
    $conn->exec("
        CREATE TABLE participants (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            tournament_id INTEGER NOT NULL,
            joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (tournament_id) REFERENCES tournaments(id) ON DELETE CASCADE,
            UNIQUE(user_id, tournament_id)
        )
    ");

    // Create transactions table
    $conn->exec("
        CREATE TABLE transactions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            amount REAL NOT NULL,
            type VARCHAR(10) NOT NULL CHECK(type IN ('credit', 'debit')),
            description VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");

    // Create settings table
    $conn->exec("
        CREATE TABLE settings (
            setting_key VARCHAR(50) PRIMARY KEY,
            setting_value TEXT
        )
    ");

    // Create deposits table
    $conn->exec("
        CREATE TABLE deposits (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            amount REAL NOT NULL,
            transaction_id VARCHAR(255) NOT NULL UNIQUE,
            screenshot_url VARCHAR(255) NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'pending' CHECK(status IN ('pending', 'approved', 'rejected')),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            reviewed_at TIMESTAMP NULL DEFAULT NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");

    // Create withdrawals table
    $conn->exec("
        CREATE TABLE withdrawals (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            amount REAL NOT NULL,
            upi_id VARCHAR(255) NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'pending' CHECK(status IN ('pending', 'completed', 'rejected')),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            processed_at TIMESTAMP NULL DEFAULT NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");

    echo "✓ All tables (including withdrawals) created successfully.\n";

    // Insert default admin user
    $hashed_password = password_hash($admin_pass, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
    $stmt->execute([$admin_user, $hashed_password]);

    // Insert default settings
    $conn->exec("INSERT INTO settings (setting_key, setting_value) VALUES ('upi_id', 'your-upi-id@okhdfcbank')");
    $conn->exec("INSERT INTO settings (setting_key, setting_value) VALUES ('upi_qr_code_url', 'https://i.ibb.co/G9pXW95/sample-qr.png')");
    
    echo "✓ Default admin and settings inserted.\n";
    echo "\n🎉 INSTALLATION COMPLETE! Redirecting...\n";
    
    header("Refresh: 2; url=login.php");
    exit();
    
} catch (PDOException $e) {
    die("✗ Installation failed: " . $e->getMessage());
}
?>
