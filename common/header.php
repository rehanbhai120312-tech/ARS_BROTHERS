<?php
// common/header.php
require_once __DIR__ . '/config.php';
$wallet_balance = 0;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT wallet_balance FROM users WHERE id = ?"); $stmt->bind_param("i", $user_id); $stmt->execute();
    $result = $stmt->get_result(); if ($result->num_rows > 0) { $wallet_balance = $result->fetch_assoc()['wallet_balance']; } $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en" class="bg-slate-900 text-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ARS BROTHERS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Tailwind Config for new colors -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-dark': '#111827',
                        'brand-surface': '#1F2937',
                        'brand-primary': '#FBBF24', // amber-400
                        'brand-secondary': '#3B82F6', // blue-500
                    }
                }
            }
        }
    </script>
    <style> body { -webkit-user-select: none; user-select: none; overflow-x: hidden; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; } </style>
</head>
<body class="bg-brand-dark text-gray-200 antialiased">
    <div class="container mx-auto max-w-lg min-h-screen bg-brand-dark flex flex-col pb-24">
        <!-- UPDATED HEADER: Enhanced frosted glass effect -->
        <header class="sticky top-0 bg-brand-dark/70 backdrop-blur-lg z-50 p-4 flex justify-between items-center border-b border-gray-700/50">
            <h1 class="text-xl font-bold tracking-wider text-brand-primary">ARS BROTHERS</h1>
            <?php if (isset($_SESSION['user_id'])): ?>
            <a href="wallet.php" class="bg-brand-surface text-brand-primary font-semibold px-4 py-2 rounded-full shadow-md text-sm hover:bg-gray-700 transition-colors">
                <i class="fa-solid fa-wallet mr-1"></i> <?php echo format_currency($wallet_balance); ?>
            </a>
            <?php endif; ?>
        </header>
        <main class="flex-grow p-4">
          <?php /* ... your existing PHP code ... */ ?>
<!DOCTYPE html>
<html lang="en" class="bg-slate-900 text-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>ARS BROTHERS</title>

    <!-- ============================================= -->
    <!-- START: ADD THESE NEW LINES FOR THE APP        -->
    <!-- ============================================= -->
    <meta name="theme-color" content="#FBBF24">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="ARS BROTHERS">
    <link rel="apple-touch-icon" href="/images/icons/icon-192x192.png">
    <link rel="manifest" href="/manifest.json">
    <!-- ============================================= -->
    <!-- END: ADD THESE NEW LINES FOR THE APP          -->
    <!-- ============================================= -->

    <script src="https://cdn.tailwindcss.com"></script>
    <!-- ... (rest of the file remains the same) ... -->