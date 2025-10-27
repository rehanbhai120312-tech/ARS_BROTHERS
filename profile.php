<?php
// profile.php
require_once 'common/config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = $_SESSION['user_id'];
$message = ''; $message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $username = trim($_POST['username']); $email = trim($_POST['email']);
    if(empty($username) || empty($email)){ $message = "Username and Email cannot be empty."; $message_type = 'error'; }
    else {
        try {
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?"); 
            if ($stmt->execute([$username, $email, $user_id])) { 
                $_SESSION['username'] = $username; 
                $message = "Profile updated successfully!"; 
                $message_type = 'success'; 
            }
            else { $message = "Error: Username or Email may be taken."; $message_type = 'error'; }
        } catch (PDOException $e) {
            $message = "Error: Username or Email may be taken."; $message_type = 'error';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password']; $new_password = $_POST['new_password'];
    if(empty($current_password) || empty($new_password)){ $message = "Both password fields are required."; $message_type = 'error'; }
    else {
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?"); 
        $stmt->execute([$user_id]); 
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result && password_verify($current_password, $result['password'])) {
            $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt_update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?"); 
            if ($stmt_update->execute([$hashed_new_password, $user_id])) { 
                $message = "Password changed successfully!"; 
                $message_type = 'success'; 
            }
            else { $message = "Error changing password."; $message_type = 'error'; }
        } else { $message = "Incorrect current password."; $message_type = 'error'; }
    }
}

$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?"); 
$stmt->execute([$user_id]); 
$user = $stmt->fetch(PDO::FETCH_ASSOC);

require_once 'common/header.php';
?>
<h2 class="text-2xl font-bold text-yellow-400 mb-6">My Profile</h2>
<?php if ($message): ?><div class="mb-4 p-4 rounded-lg <?php echo $message_type === 'success' ? 'bg-green-500/20 text-green-300' : 'bg-red-500/20 text-red-300'; ?>"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
<form method="POST" class="bg-gray-800 p-6 rounded-lg space-y-4">
    <h3 class="text-lg font-semibold border-b border-gray-700 pb-2">Edit Information</h3>
    <div><label for="username">Username</label><input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" class="mt-1 block w-full bg-gray-700 rounded-md p-3"></div>
    <div><label for="email">Email</label><input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="mt-1 block w-full bg-gray-700 rounded-md p-3"></div>
    <div><button type="submit" name="update_profile" class="w-full bg-yellow-400 text-gray-900 font-bold py-3 rounded-lg">Update Profile</button></div>
</form>
<form method="POST" class="bg-gray-800 p-6 rounded-lg space-y-4 mt-6">
    <h3 class="text-lg font-semibold border-b border-gray-700 pb-2">Change Password</h3>
    <div><label for="current_password">Current Password</label><input type="password" id="current_password" name="current_password" required class="mt-1 block w-full bg-gray-700 rounded-md p-3"></div>
    <div><label for="new_password">New Password</label><input type="password" id="new_password" name="new_password" required class="mt-1 block w-full bg-gray-700 rounded-md p-3"></div>
    <div><button type="submit" name="change_password" class="w-full bg-blue-500 text-white font-bold py-3 rounded-lg">Change Password</button></div>
</form>
<div class="mt-8 text-center"><a href="logout.php" class="bg-red-600 text-white font-bold py-3 px-8 rounded-lg w-full block"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a></div>
<?php require_once 'common/bottom.php'; ?>
