<?php
// admin/withdrawals.php
require_once __DIR__ . '/common/header.php';
$message = ''; $message_type = '';

// This block handles the "Approve" or "Reject" action from the form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $withdrawal_id = (int)$_POST['withdrawal_id'];
    $user_id = (int)$_POST['user_id'];
    $amount = (float)$_POST['amount'];
    $action = $_POST['action'];

    // --- APPROVE LOGIC ---
    if ($action === 'approve') {
        // Use a database transaction for safety. If any step fails, the whole process is cancelled.
        $conn->begin_transaction();
        try {
            // 1. Update the withdrawal request to 'completed'
            $stmt1 = $conn->prepare("UPDATE withdrawals SET status = 'completed', processed_at = NOW() WHERE id = ? AND status = 'pending'");
            $stmt1->bind_param("i", $withdrawal_id);
            $stmt1->execute();

            // Check if the update was successful before deducting money
            if ($stmt1->affected_rows > 0) {
                // 2. Deduct the amount from the user's wallet
                $stmt2 = $conn->prepare("UPDATE users SET wallet_balance = wallet_balance - ? WHERE id = ?");
                $stmt2->bind_param("di", $amount, $user_id);
                $stmt2->execute();

                // 3. Create a debit transaction record for the user's history
                $desc = "Withdrawal Processed";
                $stmt3 = $conn->prepare("INSERT INTO transactions (user_id, amount, type, description) VALUES (?, ?, 'debit', ?)");
                $stmt3->bind_param("ids", $user_id, $amount, $desc);
                $stmt3->execute();

                $conn->commit();
                $message = "Withdrawal approved and amount has been debited from user's wallet.";
                $message_type = 'success';
            } else {
                $conn->rollback();
                $message = "This request may have already been processed or an error occurred.";
                $message_type = 'error';
            }
        } catch (Exception $e) {
            $conn->rollback();
            $message = "A database error occurred: " . $e->getMessage();
            $message_type = 'error';
        }
    // --- REJECT LOGIC ---
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("UPDATE withdrawals SET status = 'rejected', processed_at = NOW() WHERE id = ? AND status = 'pending'");
        $stmt->bind_param("i", $withdrawal_id);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $message = "Withdrawal request has been successfully rejected.";
            $message_type = 'success';
        } else {
            $message = "Failed to reject the request or it was already processed.";
            $message_type = 'error';
        }
    }
}

// Fetch all withdrawal requests, showing pending ones first
$withdrawals_result = $conn->query("SELECT w.*, u.username FROM withdrawals w JOIN users u ON w.user_id = u.id ORDER BY FIELD(w.status, 'pending', 'completed', 'rejected'), w.created_at DESC");
?>
<h2 class="text-3xl font-bold text-yellow-400 mb-6">Withdrawal Requests</h2>
<?php if ($message): ?><div class="mb-4 p-4 rounded-lg <?php echo $message_type === 'success' ? 'bg-green-500/20 text-green-300' : 'bg-red-500/20 text-red-300'; ?>"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
<div class="bg-gray-800 p-6 rounded-lg shadow-lg">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-gray-700">
                    <th class="p-3">User</th>
                    <th class="p-3">Amount</th>
                    <th class="p-3">Payment UPI ID</th>
                    <th class="p-3">Status</th>
                    <th class="p-3 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($withdrawals_result === false) {
                    echo '<tr><td colspan="5" class="p-4 text-center text-red-400"><strong>Database Error:</strong> ' . $conn->error . '<br><small>Please ensure the `withdrawals` table exists by running the latest install.php.</small></td></tr>';
                } elseif ($withdrawals_result->num_rows === 0) {
                    echo '<tr><td colspan="5" class="p-4 text-center text-gray-400">No withdrawal requests found.</td></tr>';
                } else {
                    while($w = $withdrawals_result->fetch_assoc()):
                ?>
                <tr class="border-b border-gray-700 hover:bg-gray-700/50">
                    <td class="p-3 font-semibold"><?php echo htmlspecialchars($w['username']); ?><br><small class="font-normal text-gray-400"><?php echo date('d M Y, h:i A', strtotime($w['created_at'])); ?></small></td>
                    <td class="p-3 font-bold text-red-400"><?php echo format_currency($w['amount']); ?></td>
                    <td class="p-3 text-gray-300 font-mono break-all"><?php echo htmlspecialchars($w['upi_id']); ?></td>
                    <td class="p-3">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full <?php if($w['status'] == 'pending') echo 'bg-yellow-500 text-yellow-900'; elseif($w['status'] == 'completed') echo 'bg-green-500 text-white'; else echo 'bg-red-500 text-white'; ?>">
                            <?php echo ucfirst($w['status']); ?>
                        </span>
                    </td>
                    <td class="p-3 text-center">
                        <?php if ($w['status'] === 'pending'): ?>
                        <form method="POST" onsubmit="return confirm('Are you sure you want to proceed with this action?')" class="inline-flex space-x-2">
                            <input type="hidden" name="withdrawal_id" value="<?php echo $w['id']; ?>">
                            <input type="hidden" name="user_id" value="<?php echo $w['user_id']; ?>">
                            <input type="hidden" name="amount" value="<?php echo $w['amount']; ?>">
                            <button type="submit" name="action" value="approve" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-3 rounded-lg text-sm">Approve</button>
                            <button type="submit" name="action" value="reject" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-3 rounded-lg text-sm">Reject</button>
                        </form>
                        <?php else: ?>
                            <span class="text-gray-500 italic">Processed</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; } ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/common/bottom.php'; ?>