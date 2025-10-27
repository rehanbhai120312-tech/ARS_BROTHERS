<?php
// admin/index.php (Dashboard)

// CRITICAL FIX: Use __DIR__ to create a reliable path to the header file.
require_once __DIR__ . '/common/header.php';

// This code will now work because the include chain is fixed and $conn is available.
$total_users = $conn->query("SELECT COUNT(id) as count FROM users")->fetch_assoc()['count'];
$total_tournaments = $conn->query("SELECT COUNT(id) as count FROM tournaments")->fetch_assoc()['count'];

$prize_query = "SELECT COALESCE(SUM(prize_pool), 0) as total FROM tournaments WHERE status = 'Completed'";
$total_prize_distributed = $conn->query($prize_query)->fetch_assoc()['total'];

$revenue_query = "SELECT COALESCE(SUM(prize_pool * (commission_percentage / 100)), 0) as total FROM tournaments WHERE status = 'Completed'";
$total_revenue = $conn->query($revenue_query)->fetch_assoc()['total'];
?>

<h2 class="text-3xl font-bold text-yellow-400 mb-6">Dashboard</h2>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-gray-800 p-6 rounded-lg flex items-center space-x-4">
        <div class="bg-blue-500/20 p-4 rounded-full"><i class="fas fa-users text-3xl text-blue-400"></i></div>
        <div>
            <p class="text-sm text-gray-400">Total Users</p>
            <p class="text-2xl font-bold"><?php echo $total_users; ?></p>
        </div>
    </div>
    <div class="bg-gray-800 p-6 rounded-lg flex items-center space-x-4">
        <div class="bg-yellow-500/20 p-4 rounded-full"><i class="fas fa-trophy text-3xl text-yellow-400"></i></div>
        <div>
            <p class="text-sm text-gray-400">Tournaments</p>
            <p class="text-2xl font-bold"><?php echo $total_tournaments; ?></p>
        </div>
    </div>
    <div class="bg-gray-800 p-6 rounded-lg flex items-center space-x-4">
        <div class="bg-green-500/20 p-4 rounded-full"><i class="fas fa-money-bill-wave text-3xl text-green-400"></i></div>
        <div>
            <p class="text-sm text-gray-400">Prize Paid</p>
            <p class="text-2xl font-bold"><?php echo format_currency($total_prize_distributed); ?></p>
        </div>
    </div>
    <div class="bg-gray-800 p-6 rounded-lg flex items-center space-x-4">
        <div class="bg-purple-500/20 p-4 rounded-full"><i class="fas fa-chart-line text-3xl text-purple-400"></i></div>
        <div>
            <p class="text-sm text-gray-400">Revenue</p>
            <p class="text-2xl font-bold"><?php echo format_currency($total_revenue); ?></p>
        </div>
    </div>
</div>

<div class="mt-10">
    <a href="tournament.php" class="bg-yellow-400 text-gray-900 font-bold py-3 px-6 rounded-lg inline-flex items-center text-lg hover:bg-yellow-500 transition-colors">
        <i class="fas fa-plus-circle mr-2"></i> Create New Tournament
    </a>
</div>

<?php require_once __DIR__ . '/common/bottom.php'; ?>