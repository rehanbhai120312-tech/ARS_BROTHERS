<?php 
require_once 'common/config.php'; 
$error='';
$success=''; 

if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
} 

if($_SERVER['REQUEST_METHOD']=='POST'&&isset($_POST['signup'])){
    $username=trim($_POST['username']);
    $email=trim($_POST['email']);
    $password=$_POST['password'];
    
    if(empty($username)||empty($email)||empty($password)){
        $error="All fields are required.";
    }elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $error="Invalid email format.";
    }else{
        $stmt_check=$conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt_check->execute([$username,$email]);
        
        if($stmt_check->fetch()){
            $error="Username or Email already exists.";
        }else{
            $hashed_password=password_hash($password,PASSWORD_DEFAULT);
            $stmt_insert=$conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            if($stmt_insert->execute([$username,$email,$hashed_password])){
                $success="Registration successful! You can now log in.";
            }else{
                $error="Something went wrong.";
            }
        }
    }
}

if($_SERVER['REQUEST_METHOD']=='POST'&&isset($_POST['login'])){
    $username=trim($_POST['username']);
    $password=$_POST['password'];
    
    if(empty($username)||empty($password)){
        $error="All fields are required.";
    }else{
        try{
            $stmt=$conn->prepare("SELECT id, username, password, is_blocked FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user=$stmt->fetch(PDO::FETCH_ASSOC);
            
            if($user){
                if($user['is_blocked']==1){
                    $error="Your account has been blocked.";
                }elseif(password_verify($password,$user['password'])){
                    session_regenerate_id(true);
                    $_SESSION['user_id']=$user['id'];
                    $_SESSION['username']=$user['username'];
                    header("Location: index.php");
                    exit();
                }else{
                    $error = "Invalid username or password.";
                }
            }else{
                $error = "Invalid username or password.";
            }
        }catch(PDOException $e){
            die("Database error. Please run install.php");
        }
    }
} 
?>
<!DOCTYPE html>
<html lang="en" class="bg-brand-dark text-white">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login - ARS BROTHERS</title><script src="https://cdn.tailwindcss.com"></script><style>body{-webkit-user-select:none;user-select:none;}</style></head>
<body class="bg-brand-dark flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md p-8 space-y-8 bg-brand-surface rounded-2xl shadow-2xl shadow-black/30">
        <div class="text-center"><h1 class="text-3xl font-bold text-brand-primary tracking-wider">ARS BROTHERS</h1><p class="mt-2 text-gray-400">Welcome to the Arena</p></div>
        <div x-data="{ tab: 'login' }">
            <div class="flex border-b border-gray-700/50"><button @click="tab = 'login'" :class="{ 'border-brand-primary text-brand-primary': tab === 'login' }" class="w-1/2 py-4 text-center border-b-2 font-medium text-gray-400 transition-colors">Login</button><button @click="tab = 'signup'" :class="{ 'border-brand-primary text-brand-primary': tab === 'signup' }" class="w-1/2 py-4 text-center border-b-2 font-medium text-gray-400 transition-colors">Sign Up</button></div>
            <?php if ($error): ?><div class="mt-6 bg-red-500/10 border border-red-500/30 text-red-300 px-4 py-3 rounded-lg text-center"><?php echo $error; ?></div><?php endif; ?>
            <?php if ($success): ?><div class="mt-6 bg-green-500/10 border border-green-500/30 text-green-300 px-4 py-3 rounded-lg text-center"><?php echo $success; ?></div><?php endif; ?>
            
            <div x-show="tab === 'login'" class="mt-8" style="display:none;"><form method="POST" class="space-y-6"><input name="username" type="text" required placeholder="Username" class="w-full px-4 py-3 bg-gray-800 border-2 border-gray-700 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-brand-primary focus:outline-none transition"><input name="password" type="password" required placeholder="Password" class="w-full px-4 py-3 bg-gray-800 border-2 border-gray-700 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-brand-primary focus:outline-none transition"><button type="submit" name="login" class="w-full py-3 bg-brand-primary text-gray-900 font-bold rounded-lg hover:bg-amber-300 transition-colors shadow-lg shadow-amber-500/10">Login</button></form></div>
            <div x-show="tab === 'signup'" class="mt-8" style="display:none;"><form method="POST" class="space-y-6"><input name="username" type="text" required placeholder="Username" class="w-full px-4 py-3 bg-gray-800 border-2 border-gray-700 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-brand-primary focus:outline-none transition"><input name="email" type="email" required placeholder="Email" class="w-full px-4 py-3 bg-gray-800 border-2 border-gray-700 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-brand-primary focus:outline-none transition"><input name="password" type="password" required placeholder="Password" class="w-full px-4 py-3 bg-gray-800 border-2 border-gray-700 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-brand-primary focus:outline-none transition"><button type="submit" name="signup" class="w-full py-3 bg-brand-primary text-gray-900 font-bold rounded-lg hover:bg-amber-300 transition-colors shadow-lg shadow-amber-500/10">Sign Up</button></form></div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>
