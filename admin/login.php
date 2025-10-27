<?php
require_once __DIR__ . '/../common/config.php';
$error = '';
if (isset($_SESSION['admin_id'])) { header("Location: index.php"); exit(); }
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']); $password = $_POST['password'];
    if (empty($username) || empty($password)) { $error = "All fields are required."; }
    else {
        $stmt = $conn->prepare("SELECT id, password FROM admin WHERE username = ?"); 
        $stmt->execute([$username]); 
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin) {
            if (password_verify($password, $admin['password'])) { 
                $_SESSION['admin_id'] = $admin['id']; 
                $_SESSION['admin_username'] = $username; 
                header("Location: index.php"); 
                exit(); 
            }
            else { $error = "Invalid credentials."; }
        } else { $error = "Invalid credentials."; }
    }
}
?><!DOCTYPE html><html lang="en" class="bg-gray-900 text-white"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Login</title><script src="https://cdn.tailwindcss.com"></script></head><body class="bg-gray-900 flex items-center justify-center min-h-screen"><div class="w-full max-w-sm p-8 bg-gray-800 rounded-lg shadow-lg"><h1 class="text-2xl font-bold text-center text-yellow-400">Admin Panel</h1><?php if ($error): ?><p class="bg-red-500/20 text-red-300 p-3 mt-4 rounded-md"><?php echo $error; ?></p><?php endif; ?><form method="POST" class="mt-8 space-y-6"><div><input name="username" type="text" required placeholder="Username" class="w-full p-3 bg-gray-700 rounded-md"></div><div><input name="password" type="password" required placeholder="Password" class="w-full p-3 bg-gray-700 rounded-md"></div><div><button type="submit" class="w-full py-3 bg-yellow-400 text-gray-900 font-bold rounded-md">Login</button></div></form></div></body></html>
