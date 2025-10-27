<?php
// admin/deposits.php
require_once __DIR__ . '/common/header.php';
$message = ''; $message_type = '';

// =================================================================
// CRITICAL FIX: The logic now checks for the 'action' from the button
// =================================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $deposit_id = (int)$_POST['deposit_id'];
    $user_id = (int)$_POST['user_id'];
    $amount = (float)$_POST['amount'];
    $action = $_POST['action']; // This will be 'approve' or 'reject'

    if ($action === 'approve') {
        $conn->begin_transaction();
        try {
            $stmt1 = $conn->prepare("UPDATE deposits SET status = 'approved', reviewed_at = NOW() WHERE id = ? AND status = 'pending'");
            $stmt1->bind_param("i", $deposit_id);
            $stmt1->execute();
            // Check if the update was successful before proceeding
            if($stmt1->affected_rows > 0) {
                $stmt2 = $conn->prepare("UPDATE users SET wallet_balance = wallet_balance + ? WHERE id = ?");
                $stmt2->bind_param("di", $amount, $user_id);
                $stmt2->execute();
                $desc = "UPI Deposit Approved (TXN ID: " . substr($_POST['txn_id'], -4) . ")";
                $stmt3 = $conn->prepare("INSERT INTO transactions (user_id, amount, type, description) VALUES (?, ?, 'credit', ?)");
                $stmt3->bind_param("ids", $user_id, $amount, $desc);
                $stmt3->execute();
                $conn->commit();
                $message = "Deposit approved and amount credited successfully.";
                $message_type = 'success';
            } else {
                // This request was already processed by another admin or an error occurred
                $conn->rollback();
                $message = "This request may have already been processed.";
                $message_type = 'error';
            }
        } catch (Exception $e) {
            $conn->rollback();
            $message = "An error occurred: " . $e->getMessage();
            $message_type = 'error';
        }
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("UPDATE deposits SET status = 'rejected', reviewed_at = NOW() WHERE id = ? AND status = 'pending'");
        $stmt->bind_param("i", $deposit_id);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $message = "Deposit request has been rejected.";
            $message_type = 'success';
        } else {
            $message = "Failed to reject the request or it was already processed.";
            $message_type = 'error';
        }
    }
}

// Fetch Admin's UPI Details for reference
$settings_result = $conn->query("SELECT * FROM settings WHERE setting_key IN ('upi_id', 'upi_qr_code_url')");
$settings = [];
while ($row = $settings_result->fetch_assoc()) { $settings[$row['setting_key']] = $row['setting_value']; }
$admin_upi_id = $settings['upi_id'] ?? 'Not Set';
$admin_upi_qr_url = $settings['upi_qr_code_url'] ?? '';

// Fetch deposit requests
$deposits_result = $conn->query("SELECT d.id, d.user_id, d.amount, d.transaction_id, d.screenshot_url, d.status, d.created_at, u.username FROM deposits d JOIN users u ON d.user_id = u.id ORDER BY FIELD(d.status, 'pending', 'approved', 'rejected'), d.created_at DESC");
?>
<h2 class="text-3xl font-bold text-yellow-400 mb-6">Deposit Requests</h2>
<?php if ($message): ?><div class="mb-4 p-4 rounded-lg <?php echo $message_type === 'success' ? 'bg-green-500/20 text-green-300' : 'bg-red-500/20 text-red-300'; ?>"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

<!-- Admin's UPI/QR Details Displayed for Verification -->
<div class="bg-gray-800 p-6 rounded-lg shadow-lg mb-8">
    <h3 class="text-xl font-semibold mb-4 text-yellow-400">Your Payment Details (For Verification)</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
        <div class="md:col-span-1 flex justify-center md:justify-start">
            <?php if (!empty($admin_upi_qr_url)): ?><img src="<?php echo htmlspecialchars($admin_upi_qr_url); ?>" alt="Your UPI QR Code" class="w-36 h-36 rounded-lg bg-white p-1"><?php else: ?><div class="w-36 h-36 rounded-lg bg-gray-700 flex items-center justify-center text-center text-gray-400 p-2">No QR Code URL Set</div><?php endif; ?>
        </div>
        <div class="md:col-span-2"><p class="text-gray-400 text-sm">Verify payments sent to this UPI ID:</p><p class="text-lg font-mono font-bold text-white bg-gray-700 p-3 rounded-md mt-2 break-all"><?php echo htmlspecialchars($admin_upi_id); ?></p></div>
    </div>
</div>

<!-- List of Deposit Requests -->
<div class="bg-gray-800 p-6 rounded-lg shadow-lg">
    <h3 class="text-xl font-semibold mb-4 border-b border-gray-700 pb-2">User Requests</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead><tr class="border-b border-gray-700"><th class="p-3">User</th><th class="p-3">Amount</th><th class="p-3">TXN ID</th><th class="p-3">Proof</th><th class="p-3">Status</th><th class="p-3 text-center">Action</th></tr></thead>
            <tbody>
                <?php if ($deposits_result && $deposits_result->num_rows > 0): while($d = $deposits_result->fetch_assoc()): ?>
                <tr class="border-b border-gray-700 hover:bg-gray-700/50">
                    <td class="p-3 font-semibold"><?php echo htmlspecialchars($d['username']); ?><br><small class="font-normal text-gray-400"><?php echo date('d M Y, h:i A', strtotime($d['created_at'])); ?></small></td>
                    <td class="p-3 font-bold text-green-400"><?php echo format_currency($d['amount']); ?></td>
                    <td class="p-3 text-gray-300 tracking-wider break-all"><?php echo htmlspecialchars($d['transaction_id']); ?></td>
                    <td class="p-3"><a href="../<?php echo htmlspecialchars($d['screenshot_url']); ?>" target="_blank" class="text-blue-400 hover:underline">View <i class="fas fa-external-link-alt fa-xs"></i></a></td>
                    <td class="p-3"><span class="px-2 py-1 text-xs font-semibold rounded-full <?php if($d['status'] == 'pending') echo 'bg-yellow-500 text-yellow-900'; elseif($d['status'] == 'approved') echo 'bg-green-500 text-white'; else echo 'bg-red-500 text-white'; ?>"><?php echo ucfirst($d['status']); ?></span></td>
                    <td class="p-3 text-center">
                        <?php if ($d['status'] === 'pending'): ?>
                        <!-- CRITICAL FIX: Each button now has a 'name' and a specific 'value' -->
                        <form method="POST" onsubmit="return confirm('Are you sure you want to proceed?')" class="inline-flex space-x-2">
                            <input type="hidden" name="deposit_id" value="<?php echo $d['id']; ?>">
                            <input type="hidden" name="user_id" value="<?php echo $d['user_id']; ?>">
                            <input type="hidden" name="amount" value="<?php echo $d['amount']; ?>">
                            <input type="hidden" name="txn_id" value="<?php echo $d['transaction_id']; ?>">
                            <button type="submit" name="action" value="approve" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-3 rounded-lg text-sm">Approve</button>
                            <button type="submit" name="action" value="reject" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-3 rounded-lg text-sm">Reject</button>
                        </form>
                        <?php else: ?><span class="text-gray-500 italic">Reviewed</span><?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; else: ?><tr><td colspan="6" class="p-4 text-center text-gray-400">No deposit requests found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/common/bottom.php'; ?>