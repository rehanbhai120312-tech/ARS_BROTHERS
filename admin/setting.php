<?php
// admin/setting.php
require_once __DIR__ . '/common/header.php';
$message = ''; $message_type = '';
$admin_id = $_SESSION['admin_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_upi_settings'])) {
        $upi_id = trim($_POST['upi_id']);
        $current_qr_code_path = $_POST['current_qr_code_url'];
        $new_qr_code_path = $current_qr_code_path;

        // --- Handle QR Code File Upload ---
        if (isset($_FILES['upi_qr_code_image']) && $_FILES['upi_qr_code_image']['error'] == 0) {
            $upload_dir = '../uploads/'; // The path is relative to the admin folder
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
            
            if ($_FILES['upi_qr_code_image']['size'] > 1000000) { // 1MB limit
                $message = "Error: QR Code image is too large (Max 1MB)."; $message_type = 'error';
            } elseif (!in_array($_FILES['upi_qr_code_image']['type'], $allowed_types)) {
                $message = "Error: Only JPG, JPEG, & PNG files are allowed for the QR code."; $message_type = 'error';
            } else {
                // Standardize the filename for easy replacement
                $file_ext = strtolower(pathinfo($_FILES['upi_qr_code_image']['name'], PATHINFO_EXTENSION));
                $target_filename = "qr_code." . $file_ext;
                $target_file_path = $upload_dir . $target_filename;

                if (move_uploaded_file($_FILES['upi_qr_code_image']['tmp_name'], $target_file_path)) {
                    $new_qr_code_path = 'uploads/' . $target_filename; // Path to save in DB
                } else {
                    $message = "Error uploading the QR Code image."; $message_type = 'error';
                }
            }
        }
        
        // --- Update Database (only if no upload error occurred) ---
        if ($message_type !== 'error') {
            $stmt1 = $conn->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'upi_id'");
            $stmt1->bind_param("s", $upi_id);
            $stmt1->execute();
            
            $stmt2 = $conn->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'upi_qr_code_url'");
            $stmt2->bind_param("s", $new_qr_code_path);
            $stmt2->execute();
            
            $message = "UPI settings updated successfully!";
            $message_type = 'success';
        }
    }
}
// Fetch current settings to display in the form
$settings_result = $conn->query("SELECT * FROM settings WHERE setting_key IN ('upi_id', 'upi_qr_code_url')");
$settings = [];
while ($row = $settings_result->fetch_assoc()) { $settings[$row['setting_key']] = $row['setting_value']; }
$upi_id_value = $settings['upi_id'] ?? '';
$upi_qr_url_value = $settings['upi_qr_code_url'] ?? '';
?>
<h2 class="text-3xl font-bold text-yellow-400 mb-6">Settings</h2>
<?php if ($message): ?><div class="mb-4 p-4 rounded-lg <?php echo $message_type === 'success' ? 'bg-green-500/20 text-green-300' : 'bg-red-500/20 text-red-300'; ?>"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

<div class="bg-gray-800 p-6 rounded-lg shadow-lg max-w-lg mx-auto mb-8">
    <h3 class="text-xl font-semibold mb-4 border-b border-gray-700 pb-2">UPI Payment Settings</h3>
    
    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <div>
            <label class="block text-gray-300">UPI ID</label>
            <input type="text" name="upi_id" value="<?php echo htmlspecialchars($upi_id_value); ?>" required class="w-full bg-gray-700 p-3 rounded mt-1">
        </div>
        
        <div>
            <label class="block text-gray-300">Current QR Code</label>
            <div class="mt-2 p-2 bg-gray-700 rounded-lg inline-block">
                <?php if (!empty($upi_qr_url_value) && file_exists('../' . $upi_qr_url_value)): ?>
                    <img src="../<?php echo htmlspecialchars($upi_qr_url_value); ?>?t=<?php echo time(); // Cache buster ?>" alt="Current UPI QR Code" class="w-32 h-32 rounded-md bg-white p-1">
                <?php else: ?>
                    <p class="text-gray-400 text-sm p-4">No QR Code uploaded.</p>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <label for="upi_qr_code_image" class="block text-gray-300">Upload New QR Code Image (Optional)</label>
            <p class="text-xs text-gray-400">Upload a new image to replace the current one.</p>
            <input type="file" name="upi_qr_code_image" id="upi_qr_code_image" accept="image/png, image/jpeg, image/jpg" class="mt-1 block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gray-600 file:text-white hover:file:bg-gray-500">
            <input type="hidden" name="current_qr_code_url" value="<?php echo htmlspecialchars($upi_qr_url_value); ?>">
        </div>

        <div>
            <button type="submit" name="update_upi_settings" class="w-full bg-yellow-400 text-gray-900 font-bold py-3 rounded-lg">Save UPI Settings</button>
        </div>
    </form>
</div>
<?php require_once __DIR__ . '/common/bottom.php'; ?>