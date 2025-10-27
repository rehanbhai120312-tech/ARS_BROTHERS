<?php
// withdraw.php
require_once 'common/config.php';
// Redirect user if not logged in
if (!isset($_SESSION['user_id']) || !filter_var($_SESSION['user_id'], FILTER_VALIDATE_INT) || $_SESSION['user_id'] <= 0) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$message = ''; $message_type = '';

// Get current wallet balance for validation and display
$stmt_wallet = $conn->prepare("SELECT wallet_balance FROM users WHERE id = ?");
$stmt_wallet->bind_param("i", $user_id);
$stmt_wallet->execute();
$current_balance = $stmt_wallet->get_result()->fetch_assoc()['wallet_balance'];

// Handle withdrawal request form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_withdrawal'])) {
    $amount = filter_var($_POST['amount'], FILTER_VALIDATE_FLOAT);
    $upi_id = trim($_POST['upi_id']);

    // Server-side validation
    if (empty($amount) || $amount <= 0) {
        $message = "Please enter a valid amount to withdraw."; $message_type = 'error';
    } elseif ($amount > $current_balance) {
        $message = "Withdrawal amount cannot be greater than your current balance."; $message_type = 'error';
    } elseif (empty($upi_id)) {
        $message = "Please enter your UPI ID to receive the payment."; $message_type = 'error';
    } else {
        // Insert the request into the database as 'pending'
        $stmt_insert = $conn->prepare("INSERT INTO withdrawals (user_id, amount, upi_id, status) VALUES (?, ?, ?, 'pending')");
        if($stmt_insert === false) {
             $message = "Database Error: " . $conn->error; $message_type = 'error';
        } else {
            $stmt_insert->bind_param("ids", $user_id, $amount, $upi_id);
            if ($stmt_insert->execute()) {
                $message = "Your withdrawal request has been submitted successfully! Please wait for the admin to process it.";
                $message_type = 'success';
            } else {
                $message = "Database Error: Could not submit your request.";
                $message_type = 'error';
            }
        }
    }
}
require_once 'common/header.php';
?>
<a href="wallet.php" class="text-yellow-400 hover:text-yellow-300 mb-4 inline-block"><i class="fas fa-arrow-left mr-2"></i>Back to Wallet</a>
<h2 class="text-2xl font-bold text-yellow-400 mb-4">Withdraw Money</h2>

<div class="bg-gray-800 p-6 rounded-lg shadow-lg">
    <div class="text-center mb-6 border-b border-gray-700 pb-4">
        <p class="text-gray-400">Available to Withdraw</p>
        <p class="font-bold text-2xl text-green-400"><?php echo format_currency($current_balance); ?></p>
    </div>
    
    <h3 class="text-lg font-semibold mb-4">Request Withdrawal</h3>
    <p class="text-sm text-gray-400 mb-4">Your request will be processed manually by the admin within 24 hours.</p>

    <?php if ($message): ?>
    <div class="mb-4 p-4 rounded-lg text-center <?php echo $message_type === 'success' ? 'bg-green-500/20 text-green-300' : 'bg-red-500/20 text-red-300'; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <div>
            <label for="amount" class="block text-sm">Amount to Withdraw (₹)</label>
            <input type="number" step="0.01" name="amount" id="amount" placeholder="e.g., 500" required class="mt-1 block w-full bg-gray-700 rounded-md p-3">
        </div>
        <div>
            <label for="upi_id" class="block text-sm">Your UPI ID (for receiving payment)</label>
            <input type="text" name="upi_id" id="upi_id" placeholder="e.g., yourname@ybl" required class="mt-1 block w-full bg-gray-700 rounded-md p-3">
        </div>
        <div>
            <button type="submit" name="submit_withdrawal" class="w-full bg-blue-500 text-white font-bold py-3 rounded-lg mt-2 hover:bg-blue-600 transition-colors">Submit Withdrawal Request</button>
        </div>
    </form>
</div>

<?php require_once 'common/bottom.php'; ?>```