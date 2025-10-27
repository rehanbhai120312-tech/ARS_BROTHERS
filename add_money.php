<?php
// add_money.php

// The require_once statement must be at the very top to establish the database connection.
require_once 'common/config.php';

// This block must come after config.php is loaded.
if (!isset($_SESSION['user_id']) || !filter_var($_SESSION['user_id'], FILTER_VALIDATE_INT) || $_SESSION['user_id'] <= 0) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Fetch UPI settings from the database for the user to see
$settings_result = $conn->query("SELECT * FROM settings WHERE setting_key IN ('upi_id', 'upi_qr_code_url')");
if ($settings_result === false) {
    die("Database query failed: " . $conn->error);
}
$settings = [];
while ($row = $settings_result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
$upi_id = $settings['upi_id'] ?? 'Admin has not set UPI ID';
$upi_qr_code_url = $settings['upi_qr_code_url'] ?? '';

// Handle the form submission for the deposit request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_deposit'])) {
    $amount = filter_var(trim($_POST['amount']), FILTER_VALIDATE_FLOAT);
    $transaction_id = trim($_POST['transaction_id']);
    
    $screenshot_path = '';
    $upload_ok = false;
    if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] == 0) {
        $upload_dir = 'uploads/';
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
        $file_type = mime_content_type($_FILES['screenshot']['tmp_name']);
        $file_size = $_FILES['screenshot']['size'];
        
        if (!in_array($file_type, $allowed_types)) {
            $message = "Error: Only JPG, JPEG, & PNG files are allowed.";
            $message_type = 'error';
        } elseif ($file_size > 2097152) { // 2MB limit
            $message = "Error: File is too large. Maximum size is 2MB.";
            $message_type = 'error';
        } else {
            // THIS IS THE CORRECTED LINE
            $file_extension = strtolower(pathinfo($_FILES['screenshot']['name'], PATHINFO_EXTENSION));
            $unique_filename = "ss_" . $user_id . "_" . bin2hex(random_bytes(8)) . "." . $file_extension;
            $target_file = $upload_dir . $unique_filename;
            
            if (move_uploaded_file($_FILES['screenshot']['tmp_name'], $target_file)) {
                $screenshot_path = $target_file;
                $upload_ok = true;
            } else {
                $message = "Error: There was a problem uploading your file.";
                $message_type = 'error';
            }
        }
    } else {
        $message = "Error: A payment screenshot is required.";
        $message_type = 'error';
    }

    if ($upload_ok) {
        if (empty($amount) || empty($transaction_id) || $amount <= 0) {
            $message = "Please enter a valid amount and transaction ID.";
            $message_type = 'error';
        } else {
            $stmt_check = $conn->prepare("SELECT id FROM deposits WHERE transaction_id = ?");
            $stmt_check->bind_param("s", $transaction_id);
            $stmt_check->execute();
            $stmt_check->store_result();
            if ($stmt_check->num_rows > 0) {
                $message = "This Transaction ID has already been submitted.";
                $message_type = 'error';
                if (file_exists($screenshot_path)) { unlink($screenshot_path); }
            } else {
                $stmt_insert = $conn->prepare("INSERT INTO deposits (user_id, amount, transaction_id, screenshot_url, status) VALUES (?, ?, ?, ?, 'pending')");
                if ($stmt_insert === false) {
                    $message = "Database Prepare Error: " . $conn->error;
                    $message_type = 'error';
                } else {
                    $stmt_insert->bind_param("idss", $user_id, $amount, $transaction_id, $screenshot_path);
                    if ($stmt_insert->execute()) {
                        $message = "Deposit request submitted! Please wait for approval.";
                        $message_type = 'success';
                    } else {
                        $message = "Database Execute Error: " . $stmt_insert->error;
                        $message_type = 'error';
                        if (file_exists($screenshot_path)) { unlink($screenshot_path); }
                    }
                }
            }
        }
    }
}

// Now, include the header file
require_once 'common/header.php';
?>

<!-- All HTML content comes after the PHP logic and header include -->
<a href="wallet.php" class="text-yellow-400 hover:text-yellow-300 mb-4 inline-block"><i class="fas fa-arrow-left mr-2"></i>Back to Wallet</a>
<h2 class="text-2xl font-bold text-yellow-400 mb-4">Add Money via UPI</h2>

<!-- Section 1: Payment Instructions -->
<div class="bg-gray-800 p-6 rounded-lg shadow-lg mb-6">
    <h3 class="text-lg font-semibold mb-4 text-center">Step 1: Pay using the details below</h3>
    <div class="flex justify-center mb-4">
        <?php if (!empty($upi_qr_code_url)): ?>
            <img src="<?php echo htmlspecialchars($upi_qr_code_url); ?>" alt="UPI QR Code" class="w-48 h-48 rounded-lg bg-white p-1">
        <?php else: ?>
            <div class="w-48 h-48 rounded-lg bg-gray-700 flex items-center justify-center text-gray-400 text-center p-4">Admin has not set a QR Code image.</div>
        <?php endif; ?>
    </div>
    <p class="text-center text-gray-300">Or copy the UPI ID:</p>
    <p class="text-center text-lg font-bold text-yellow-400 tracking-wider bg-gray-700 p-2 rounded-md mt-1"><?php echo htmlspecialchars($upi_id); ?></p>
</div>

<!-- Section 2: Deposit Request Form -->
<div class="bg-gray-800 p-6 rounded-lg shadow-lg">
    <h3 class="text-lg font-semibold mb-4 border-b border-gray-700 pb-2">Step 2: Submit your payment details</h3>
    
    <?php if ($message): ?>
    <div class="mb-4 p-4 rounded-lg text-center <?php echo $message_type === 'success' ? 'bg-green-500/20 text-green-300 border border-green-700' : 'bg-red-500/20 text-red-300 border border-red-700'; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="space-y-4">
        <div>
            <label for="amount" class="block text-sm font-medium text-gray-300">Amount Sent (₹)</label>
            <input type="number" step="0.01" name="amount" id="amount" placeholder="e.g., 100" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm p-3">
        </div>
        <div>
            <label for="transaction_id" class="block text-sm font-medium text-gray-300">UPI Transaction ID (or UTR)</label>
            <input type="text" name="transaction_id" id="transaction_id" placeholder="e.g., 2354xxxxxxxx" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm p-3">
        </div>
        <div>
            <label for="screenshot" class="block text-sm font-medium text-gray-300">Payment Screenshot</label>
            <input type="file" name="screenshot" id="screenshot" required accept="image/png, image/jpeg, image/jpg" class="mt-1 block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-100 file:text-yellow-700 hover:file:bg-yellow-200">
        </div>
        <div>
            <button type="submit" name="submit_deposit" class="w-full bg-yellow-400 text-gray-900 font-bold py-3 px-4 rounded-lg hover:bg-yellow-500 transition-colors mt-2">Submit Deposit Request</button>
        </div>
    </form>
</div>

<?php require_once 'common/bottom.php'; ?>