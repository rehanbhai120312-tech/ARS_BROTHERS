<?php
// admin/common/header.php
require_once __DIR__ . '/../../common/config.php';
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html><html lang="en" class="bg-gray-900 text-white"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Panel</title><script src="https://cdn.tailwindcss.com"></script><script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"><style>body{-webkit-user-select:none;user-select:none;}</style></head><body class="bg-gray-900 text-gray-100"><div x-data="{ menuOpen: false }" class="flex min-h-screen">
<aside @click.away="menuOpen = false" :class="{'translate-x-0': menuOpen, '-translate-x-full': !menuOpen}" class="w-64 bg-gray-800 p-4 flex flex-col fixed inset-y-0 left-0 transform md:relative md:translate-x-0 transition-transform z-50">
    <h1 class="text-2xl font-bold text-yellow-400 mb-8 text-center">Admin Panel</h1>
    <nav class="space-y-2 flex-grow">
        <a href="index.php" class="flex items-center p-3 rounded-lg font-semibold <?php echo $current_page=='index.php'?'bg-yellow-400 text-gray-900':'hover:bg-gray-700';?>"><i class="fas fa-tachometer-alt w-6 mr-3"></i><span>Dashboard</span></a>
        <a href="deposits.php" class="flex items-center p-3 rounded-lg font-semibold <?php echo $current_page=='deposits.php'?'bg-yellow-400 text-gray-900':'hover:bg-gray-700';?>"><i class="fas fa-arrow-down w-6 mr-3"></i><span>Deposits</span></a>
        <!-- NEW WITHDRAWALS LINK -->
        <a href="withdrawals.php" class="flex items-center p-3 rounded-lg font-semibold <?php echo $current_page=='withdrawals.php'?'bg-yellow-400 text-gray-900':'hover:bg-gray-700';?>"><i class="fas fa-arrow-up w-6 mr-3"></i><span>Withdrawals</span></a>
        <a href="tournament.php" class="flex items-center p-3 rounded-lg font-semibold <?php echo in_array($current_page,['tournament.php','manage_tournament.php'])?'bg-yellow-400 text-gray-900':'hover:bg-gray-700';?>"><i class="fas fa-trophy w-6 mr-3"></i><span>Tournaments</span></a>
        <a href="user.php" class="flex items-center p-3 rounded-lg font-semibold <?php echo $current_page=='user.php'?'bg-yellow-400 text-gray-900':'hover:bg-gray-700';?>"><i class="fas fa-users w-6 mr-3"></i><span>Users</span></a>
        <a href="setting.php" class="flex items-center p-3 rounded-lg font-semibold <?php echo $current_page=='setting.php'?'bg-yellow-400 text-gray-900':'hover:bg-gray-700';?>"><i class="fas fa-cog w-6 mr-3"></i><span>Settings</span></a>
    </nav>
    <div><a href="logout.php" class="flex items-center p-3 rounded-lg font-semibold hover:bg-red-500/50 text-red-300"><i class="fas fa-sign-out-alt w-6 mr-3"></i><span>Logout</span></a></div>
</aside>
<div class="flex-1 flex flex-col"><header class="bg-gray-800 p-4 flex justify-between items-center md:hidden sticky top-0 z-40"><h1 class="text-xl font-bold text-yellow-400">Admin Menu</h1><button @click="menuOpen = !menuOpen" class="text-white"><i class="fas fa-bars"></i></button></header><main class="p-4 md:p-8 flex-grow">