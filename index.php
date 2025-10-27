<?php 
require_once 'common/config.php'; 

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
} 

$user_id=$_SESSION['user_id']; 
$message='';
$message_type=''; 

if($_SERVER['REQUEST_METHOD']=='POST'&&isset($_POST['join_tournament'])){
    $tournament_id=$_POST['tournament_id'];
    $conn->beginTransaction();
    
    try{
        $stmt_tourn=$conn->prepare("SELECT entry_fee FROM tournaments WHERE id = ?");
        $stmt_tourn->execute([$tournament_id]);
        $tournament=$stmt_tourn->fetch(PDO::FETCH_ASSOC);
        
        $stmt_user=$conn->prepare("SELECT wallet_balance FROM users WHERE id = ?");
        $stmt_user->execute([$user_id]);
        $user=$stmt_user->fetch(PDO::FETCH_ASSOC);
        
        $stmt_check=$conn->prepare("SELECT id FROM participants WHERE user_id = ? AND tournament_id = ?");
        $stmt_check->execute([$user_id,$tournament_id]);
        
        if($stmt_check->fetch()){
            throw new Exception("You have already joined this tournament.");
        }
        
        if($user['wallet_balance']<$tournament['entry_fee']){
            throw new Exception("Insufficient wallet balance.");
        }
        
        $new_balance=$user['wallet_balance']-$tournament['entry_fee'];
        $stmt_update=$conn->prepare("UPDATE users SET wallet_balance = ? WHERE id = ?");
        $stmt_update->execute([$new_balance,$user_id]);
        
        $stmt_insert=$conn->prepare("INSERT INTO participants (user_id, tournament_id) VALUES (?, ?)");
        $stmt_insert->execute([$user_id,$tournament_id]);
        
        $desc="Entry fee for tournament #".$tournament_id;
        $stmt_trans=$conn->prepare("INSERT INTO transactions (user_id, amount, type, description) VALUES (?, ?, 'debit', ?)");
        $stmt_trans->execute([$user_id,$tournament['entry_fee'],$desc]);
        
        $conn->commit();
        $message="Successfully joined tournament!";
        $message_type='success';
    }catch(Exception $e){
        $conn->rollBack();
        $message=$e->getMessage();
        $message_type='error';
    }
} 

$tournaments_result = $conn->query("SELECT * FROM tournaments WHERE status = 'Upcoming' ORDER BY match_time ASC"); 
require_once 'common/header.php'; 
?>
<?php if ($message): ?><div class="mb-4 p-4 rounded-lg <?php echo $message_type === 'success' ? 'bg-green-500/10 text-green-300' : 'bg-red-500/10 text-red-300'; ?>"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
<div class="space-y-6">
    <h2 class="text-2xl font-bold text-white">Upcoming Tournaments</h2>
    <?php if ($tournaments_result && $tournaments_result->rowCount() > 0): while($t = $tournaments_result->fetch(PDO::FETCH_ASSOC)): ?>
    <!-- NEW CARD DESIGN -->
    <div class="bg-brand-surface rounded-xl shadow-lg border border-gray-700/50 overflow-hidden transform hover:scale-105 hover:border-brand-primary transition-all duration-300">
        <div class="p-5">
            <div class="flex justify-between items-start">
                <div><p class="text-xs font-semibold uppercase tracking-wider text-brand-primary"><?php echo htmlspecialchars($t['game_name']); ?></p><h3 class="text-xl font-bold text-white"><?php echo htmlspecialchars($t['title']); ?></h3></div>
                <div class="text-right flex-shrink-0 ml-4"><p class="text-sm text-gray-400">Prize Pool</p><p class="text-2xl font-bold text-green-400"><?php echo format_currency($t['prize_pool']); ?></p></div>
            </div>
            <div class="mt-4 flex flex-col sm:flex-row justify-between items-start sm:items-center">
                <div class="text-sm text-gray-300 space-y-2 mb-4 sm:mb-0">
                    <p class="flex items-center"><i class="fa-solid fa-calendar-alt text-gray-400 w-5 text-center mr-2"></i><?php echo date('d M Y, h:i A', strtotime($t['match_time'])); ?></p>
                    <p class="flex items-center"><i class="fa-solid fa-money-bill-wave text-gray-400 w-5 text-center mr-2"></i>Entry Fee: <span class="font-semibold text-white ml-1"><?php echo format_currency($t['entry_fee']); ?></span></p>
                </div>
                <form method="POST" class="w-full sm:w-auto">
                    <input type="hidden" name="tournament_id" value="<?php echo $t['id']; ?>">
                    <button type="submit" name="join_tournament" class="w-full bg-brand-primary text-gray-900 font-bold py-3 px-6 rounded-lg hover:bg-amber-300 transition-colors shadow-lg shadow-amber-500/10">Join Now</button>
                </form>
            </div>
        </div>
    </div>
    <?php endwhile; else: ?><div class="text-center text-gray-500 pt-12"><i class="fas fa-ghost text-4xl mb-3"></i><p>No upcoming tournaments right now.</p><p class="text-sm">Check back soon!</p></div><?php endif; ?>
</div>
<?php require_once 'common/bottom.php'; ?>
