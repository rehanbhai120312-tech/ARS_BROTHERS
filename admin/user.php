<?php
// admin/user.php

// This line reliably includes the header, which now correctly includes the database connection.
require_once __DIR__ . '/common/header.php';

$message = '';
$message_type = '';

// Handle the block/unblock toggle action
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['toggle_block_status'])) {
    $user_id = (int)$_POST['user_id']; $current_status = (int)$_POST['current_status'];
    $new_status = $current_status == 1 ? 0 : 1;
    $stmt = $conn->prepare("UPDATE users SET is_blocked = ? WHERE id = ?"); $stmt->bind_param("ii", $new_status, $user_id);
    if ($stmt->execute()) { $action = $new_status == 1 ? 'blocked' : 'unblocked'; $message = "User has been successfully {$action}."; $message_type = 'success'; }
    else { $message = "Failed to update user status."; $message_type = 'error'; }
    $stmt->close();
}

// Fetch all users from the database
$users_result = $conn->query("SELECT id, username, email, wallet_balance, created_at, is_blocked FROM users ORDER BY created_at DESC");
?>

<h2 class="text-3xl font-bold text-yellow-400 mb-6">Registered Users</h2>
<?php if ($message): ?><div class="mb-4 p-4 rounded-lg <?php echo $message_type === 'success' ? 'bg-green-500/20 text-green-300' : 'bg-red-500/20 text-red-300'; ?>"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

<div class="bg-gray-800 p-6 rounded-lg shadow-lg">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead><tr class="border-b border-gray-700"><th class="p-3">User</th><th class="p-3 hidden md:table-cell">Wallet Balance</th><th class="p-3">Status</th><th class="p-3 text-center">Actions</th></tr></thead>
            <tbody>
                <?php
                if ($users_result === false) {
                    echo '<tr><td colspan="4" class="p-4 text-center text-red-400"><strong>Database Error:</strong> ' . $conn->error . '</td></tr>';
                } elseif ($users_result->num_rows === 0) {
                    echo '<tr><td colspan="4" class="p-4 text-center text-gray-400">No users have registered yet.</td></tr>';
                } else {
                    while($user = $users_result->fetch_assoc()) {
                ?>
                        <tr class="border-b border-gray-700 hover:bg-gray-700/50">
                            <td class="p-3 font-semibold"><?php echo htmlspecialchars($user['username']); ?><br><small class="font-normal text-gray-400"><?php echo htmlspecialchars($user['email']); ?></small></td>
                            <td class="p-3 hidden md:table-cell font-bold text-green-400"><?php echo format_currency($user['wallet_balance']); ?></td>
                            <td class="p-3"><?php if ($user['is_blocked']) { echo '<span class="px-2 py-1 text-xs font-bold rounded-full bg-red-500">Blocked</span>'; } else { echo '<span class="px-2 py-1 text-xs font-bold rounded-full bg-green-500">Active</span>'; } ?></td>
                            <td class="p-3 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="manage_wallet.php?user_id=<?php echo $user['id']; ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-3 rounded-lg text-sm" title="Manage Wallet"><i class="fas fa-wallet"></i></a>
                                    <form method="POST" onsubmit="return confirm('Are you sure?');" class="m-0">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>"><input type="hidden" name="current_status" value="<?php echo $user['is_blocked']; ?>">
                                        <button type="submit" name="toggle_block_status" class="font-bold py-2 px-3 rounded-lg text-sm <?php echo $user['is_blocked'] ? 'bg-green-600 hover:bg-green-700' : 'bg-red-600 hover:bg-red-700'; ?>" title="<?php echo $user['is_blocked'] ? 'Unblock User' : 'Block User'; ?>"><i class="fas <?php echo $user['is_blocked'] ? 'fa-check-circle' : 'fa-ban'; ?>"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                <?php
                    } // End while
                } // End else
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/common/bottom.php'; ?>