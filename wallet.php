<?php
// wallet.php
require_once 'common/config.php';
// Redirect if user is not logged in.
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = $_SESSION['user_id'];

// Fetch latest transaction history
$stmt = $conn->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 20");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$transactions = $stmt->get_result();

// Include the header to display the page
require_once 'common/header.php';
?>

<h2 class="text-2xl font-bold text-yellow-400 mb-4">My Wallet</h2>

<!-- Balance Card -->
<div class="bg-gradient-to-br from-yellow-400 to-yellow-600 text-gray-900 rounded-xl p-8 mb-6 text-center shadow-lg">
    <p class="text-lg opacity-80">Current Balance</p>
    <p class="text-5xl font-bold mt-1"><?php echo format_currency($wallet_balance); ?></p>
</div>

<!-- ================================================================= -->
<!-- THIS IS THE CRITICAL FIX: The "Withdraw" button is now an active <a> link -->
<!-- ================================================================= -->
<div class="grid grid-cols-2 gap-4 mb-8">
    <a href="add_money.php" class="bg-green-500 text-white text-center font-bold py-3 rounded-lg w-full hover:bg-green-600 transition-colors">
        <i class="fas fa-plus-circle mr-2"></i>Add Money
    </a>
    <a href="withdraw.php" class="bg-blue-500 text-white text-center font-bold py-3 rounded-lg w-full hover:bg-blue-600 transition-colors">
        <i class="fas fa-arrow-circle-down mr-2"></i>Withdraw
    </a>
</div>
<!-- ================================================================= -->

<h3 class="text-xl font-semibold mb-3">Transaction History</h3>

<div class="space-y-3">
    <?php if ($transactions && $transactions->num_rows > 0): ?>
        <?php while ($tx = $transactions->fetch_assoc()): ?>
        <div class="bg-gray-800 p-4 rounded-lg flex justify-between items-center">
            <div>
                <p class="font-semibold"><?php echo htmlspecialchars($tx['description']); ?></p>
                <p class="text-xs text-gray-400"><?php echo date('d M Y, H:i', strtotime($tx['created_at'])); ?></p>
            </div>
            <div class="text-lg font-bold <?php echo $tx['type'] == 'credit' ? 'text-green-400' : 'text-red-400'; ?>">
                <?php echo ($tx['type'] == 'credit' ? '+' : '-') . format_currency($tx['amount']); ?>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="text-center text-gray-500 pt-5">No transactions yet.</p>
    <?php endif; ?>
</div>

<?php require_once 'common/bottom.php'; ?>```

After replacing your `wallet.php` with this code, the "Withdraw" button on your wallet page will be fully activated. Clicking it will now correctly take the user to the withdrawal request page.