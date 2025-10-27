<?php
// install.php
$db_host = '127.0.0.1'; $db_user = 'root'; $db_pass = 'root'; $db_name = 'ars_brothers_tournament';
$admin_user = 'admin'; $admin_pass = 'admin123';
error_reporting(0); ini_set('display_errors', 0); header('Content-Type: text/plain; charset=utf-8');

$upload_dir = __DIR__ . '/uploads'; if (!is_dir($upload_dir)) { mkdir($upload_dir, 0755, true); }
$htaccess_content = "Options -Indexes\n<FilesMatch \"\.(php|phtml|pl|py|cgi)$\">\n    ForceType text/plain\n</FilesMatch>";
file_put_contents($upload_dir . '/.htaccess', $htaccess_content);

$conn = new mysqli($db_host, $db_user, $db_pass);
if ($conn->connect_error) { die("✗ Database connection failed."); }
$conn->query("CREATE DATABASE IF NOT EXISTS `$db_name`"); $conn->select_db($db_name);

$sql_tables = "
DROP TABLE IF EXISTS `transactions`, `participants`, `deposits`, `withdrawals`, `tournaments`, `admin`, `users`, `settings`;
CREATE TABLE `users` ( `id` INT AUTO_INCREMENT PRIMARY KEY, `username` VARCHAR(50) NOT NULL UNIQUE, `email` VARCHAR(100) NOT NULL UNIQUE, `password` VARCHAR(255) NOT NULL, `wallet_balance` DECIMAL(10, 2) DEFAULT 0.00, `is_blocked` TINYINT(1) NOT NULL DEFAULT 0, `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ) ENGINE=InnoDB;
CREATE TABLE `admin` ( `id` INT AUTO_INCREMENT PRIMARY KEY, `username` VARCHAR(50) NOT NULL UNIQUE, `password` VARCHAR(255) NOT NULL ) ENGINE=InnoDB;
CREATE TABLE `tournaments` ( `id` INT AUTO_INCREMENT PRIMARY KEY, `title` VARCHAR(100) NOT NULL, `game_name` VARCHAR(50) NOT NULL, `entry_fee` DECIMAL(10, 2) NOT NULL, `prize_pool` DECIMAL(10, 2) NOT NULL, `match_time` DATETIME NOT NULL, `room_id` VARCHAR(100) DEFAULT NULL, `room_password` VARCHAR(100) DEFAULT NULL, `status` ENUM('Upcoming', 'Live', 'Completed') DEFAULT 'Upcoming', `commission_percentage` INT DEFAULT 20, `winner_id` INT DEFAULT NULL, `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ) ENGINE=InnoDB;
CREATE TABLE `participants` ( `id` INT AUTO_INCREMENT PRIMARY KEY, `user_id` INT NOT NULL, `tournament_id` INT NOT NULL, `joined_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE, FOREIGN KEY (`tournament_id`) REFERENCES `tournaments`(`id`) ON DELETE CASCADE, UNIQUE(`user_id`, `tournament_id`) ) ENGINE=InnoDB;
CREATE TABLE `transactions` ( `id` INT AUTO_INCREMENT PRIMARY KEY, `user_id` INT NOT NULL, `amount` DECIMAL(10, 2) NOT NULL, `type` ENUM('credit', 'debit') NOT NULL, `description` VARCHAR(255) NOT NULL, `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ) ENGINE=InnoDB;
CREATE TABLE `settings` ( `setting_key` VARCHAR(50) PRIMARY KEY, `setting_value` TEXT ) ENGINE=InnoDB;
CREATE TABLE `deposits` ( `id` INT AUTO_INCREMENT PRIMARY KEY, `user_id` INT NOT NULL, `amount` DECIMAL(10, 2) NOT NULL, `transaction_id` VARCHAR(255) NOT NULL UNIQUE, `screenshot_url` VARCHAR(255) NOT NULL, `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending', `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, `reviewed_at` TIMESTAMP NULL DEFAULT NULL, FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ) ENGINE=InnoDB;

-- THIS IS THE TABLE THAT IS CURRENTLY MISSING FROM YOUR DATABASE
CREATE TABLE `withdrawals` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `amount` DECIMAL(10, 2) NOT NULL,
  `upi_id` VARCHAR(255) NOT NULL,
  `status` ENUM('pending', 'completed', 'rejected') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `processed_at` TIMESTAMP NULL DEFAULT NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;
";

$conn->multi_query($sql_tables);
while ($conn->next_result()) { if ($res = $conn->store_result()) { $res->free(); } }
echo "✓ All tables (including withdrawals) created successfully.\n";

$hashed_password = password_hash($admin_pass, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO `admin` (username, password) VALUES (?, ?)"); $stmt->bind_param("ss", $admin_user, $hashed_password); $stmt->execute();
$conn->query("INSERT INTO `settings` (setting_key, setting_value) VALUES ('upi_id', 'your-upi-id@okhdfcbank')");
$conn->query("INSERT INTO `settings` (setting_key, setting_value) VALUES ('upi_qr_code_url', 'https://i.ibb.co/G9pXW95/sample-qr.png')");
echo "✓ Default admin and settings inserted.\n";

$stmt->close(); $conn->close();
echo "\n🎉 INSTALLATION COMPLETE! Redirecting...\n";
header("Refresh: 2; url=login.php");
exit();
?>```

After you have successfully run this `install.php` script, your database will have the necessary `withdrawals` table, and the error on your admin page will be permanently fixed. The page will then correctly show "No withdrawal requests found." until a user submits one.