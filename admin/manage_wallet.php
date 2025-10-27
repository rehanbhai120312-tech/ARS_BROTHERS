<?php
// admin/manage_wallet.php
require_once __DIR__ . '/common/header.php';
$message = ''; $message_type = '';

// Get user ID from URL and validate it
if (!isset($_GET['user_id']) || !filter_var($_GET['user_id'], FILTER_VALIDATE_INT)) {
    header("Location: user.php"); exit();
}
$user_id = (int)$_GET['user_id'];

// Fetch user details to ensure they exist and to show current balance
$stmt_user = $conn->prepare("SELECT id, username, wallet_balance FROM users WHERE id = ?");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user_result = $stmt_user->get_result();
if ($user_result->num_rows === 0) {
    // If user doesn't exist, go back to the user list
    header("Location: user.php"); exit();
}
$user = $user_result->fetch_assoc();

// Handle the form submission to adjust the user's balance
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['adjust_balance'])) {
    $amount = filter_var($_POST['amount'], FILTER_VALIDATE_FLOAT);
    $type = $_POST['type']; // 'credit' or 'debit'
    $description = trim($_POST['description']);
    
    // Server-side validation
    if (empty($amount) || $amount <= 0 || !in_array($type, ['credit', 'debit']) || empty($description)) {
        $message = "Please fill all required fields correctly."; $message_type = 'error';
    } elseif ($type === 'debit' && $amount > $user['wallet_balance']) {
        $message = "Cannot deduct more funds than the user's current balance."; $message_type = 'error';
    } else {
        // Use a transaction for safety
        $conn->begin_transaction();
        try {
            // 1. Update the user's wallet balance
            $new_balance_sql = ($type === 'credit') ? "wallet_balance + ?" : "wallet_balance - ?";
            $stmt_wallet = $conn->prepare("UPDATE users SET wallet_balance = $new_balance_sql WHERE id = ?");
            $stmt_wallet->bind_param("di", $amount, $user_id);
            $stmt_wallet->execute();

            // 2. Create a corresponding transaction record for the user's history
            $final_description = "Admin " . ucfirst($type) . ": " . $description;
            $stmt_trans = $conn->prepare("INSERT INTO transactions (user_id, amount, type, description) VALUES (?, ?, ?, ?)");
            $stmt_trans->bind_param("idss", $user_id, $amount, $type, $final_description);
            $stmt_trans->execute();

            $conn->commit();
            $message = "User wallet updated successfully!"; $message_type = 'success';
            // Refresh user data on the page after the update
            $user['wallet_balance'] = ($type === 'credit') ? $user['wallet_balance'] + $amount : $user['wallet_balance'] - $amount;
        } catch (Exception $e) {
            $conn->rollback();
            $message = "A database error occurred. Operation failed."; $message_type = 'error';
        }
    }
}
?>

<a href="user.php" class="text-yellow-400 hover:text-yellow-300 mb-4 inline-block"><i class="fas fa-arrow-left mr-2"></i>Back to User List</a>
<h2 class="text-3xl font-bold text-yellow-400 mb-6">Manage Wallet</h2>

<?php if ($message): ?>
<div class="mb-6 p-4 rounded-lg <?php echo $message_type === 'success' ? 'bg-green-500/20 text-green-300' : 'bg-red-500/20 text-red-300'; ?>">
    <?php echo htmlspecialchars($message); ?>
</div>
<?php endif; ?>

<div class="bg-gray-800 p-6 rounded-lg shadow-lg max-w-lg mx-auto">
    <div class="text-center mb-6 border-b border-gray-700 pb-4">
        <p class="text-gray-400">User: <span class="font-bold text-white"><?php echo htmlspecialchars($user['username']); ?></span></p>
        <p class="text-gray-400">Current Balance: <span class="font-bold text-2xl text-green-400"><?php echo format_currency($user['wallet_balance']); ?></span></p>
    </div>

    <h3 class="text-xl font-semibold mb-4">Adjust Balance</h3>
    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">

        <div>
            <label class="block text-gray-300 mb-2">Action Type</label>
            <div class="flex space-x-4">
                <label class="flex items-center"><input type="radio" name="type" value="credit" checked class="h-4 w-4 text-green-500 bg-gray-600 border-gray-500 focus:ring-green-500"> <span class="ml-2">Credit (Add Money)</span></label>
                <label class="flex items-center"><input type="radio" name="type" value="debit" class="h-4 w-4 text-red-500 bg-gray-600 border-gray-500 focus:ring-red-500"> <span class="ml-2">Debit (Deduct Money)</span></label>
            </div>
        </div>

        <div>
            <label for="amount" class="block text-gray-300">Amount (₹)</label>
            <input type="number" step="0.01" name="amount" id="amount" required class="w-full bg-gray-700 p-3 rounded mt-1">
        </div>

        <div>
            <label for="description" class="block text-gray-300">Reason / Description</label>
            <input type="text" name="description" id="description" placeholder="e.g., Refund for match #123" required class="w-full bg-gray-700 p-3 rounded mt-1">
        </div>
        
        <div>
            <button type="submit" name="adjust_balance" class="w-full bg-yellow-400 text-gray-900 font-bold py-3 rounded-lg hover:bg-yellow-500 mt-2">Update User Wallet</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/common/bottom.php'; ?>