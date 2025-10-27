<?php 
require_once 'common/config.php'; 

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
} 

$user_id=$_SESSION['user_id']; 

$upcoming_sql="SELECT t.* FROM tournaments t JOIN participants p ON t.id = p.tournament_id WHERE p.user_id = ? AND t.status IN ('Upcoming', 'Live') ORDER BY t.match_time ASC"; 
$stmt_upcoming=$conn->prepare($upcoming_sql);
$stmt_upcoming->execute([$user_id]);

$completed_sql="SELECT t.*, CASE WHEN t.winner_id = ? THEN 'Winner' ELSE 'Participated' END as result FROM tournaments t JOIN participants p ON t.id = p.tournament_id WHERE p.user_id = ? AND t.status = 'Completed' ORDER BY t.match_time DESC"; 
$stmt_completed=$conn->prepare($completed_sql);
$stmt_completed->execute([$user_id,$user_id]);

require_once 'common/header.php'; 
?>
<div x-data="{ tab: 'upcoming' }">
    <div class="flex border-b border-gray-700/50 mb-6"><button @click="tab = 'upcoming'" :class="{ 'border-brand-primary text-brand-primary': tab === 'upcoming' }" class="flex-1 py-3 text-center font-semibold border-b-2 text-gray-400 transition-colors">Upcoming & Live</button><button @click="tab = 'completed'" :class="{ 'border-brand-primary text-brand-primary': tab === 'completed' }" class="flex-1 py-3 text-center font-semibold border-b-2 text-gray-400 transition-colors">Completed</button></div>
    <div x-show="tab === 'upcoming'" class="space-y-4">
        <?php if ($stmt_upcoming->rowCount() > 0): while($t = $stmt_upcoming->fetch(PDO::FETCH_ASSOC)): ?>
        <div class="bg-brand-surface rounded-lg p-4 border border-gray-700/50">
            <div class="flex justify-between items-start"><div><h3 class="text-lg font-bold text-white"><?php echo htmlspecialchars($t['title']); ?></h3><p class="text-sm text-gray-400"><?php echo htmlspecialchars($t['game_name']); ?></p></div><span class="px-2 py-1 text-xs font-semibold rounded-full <?php echo $t['status'] == 'Live' ? 'bg-red-500 text-white animate-pulse' : 'bg-blue-500 text-white'; ?>"><?php echo htmlspecialchars($t['status']); ?></span></div>
            <div class="mt-3 border-t border-gray-700 pt-3 text-sm"><p class="text-gray-300"><i class="fas fa-clock text-gray-400 w-5 text-center mr-1"></i><?php echo date('d M Y, h:i A', strtotime($t['match_time'])); ?></p>
            <?php if($t['status'] == 'Live' && !empty($t['room_id'])): ?><div class="mt-4 bg-gray-900/50 p-3 rounded-lg border-2 border-amber-500/50 shadow-lg shadow-amber-500/10"><p class="font-semibold">Room ID: <span class="text-brand-primary tracking-wider ml-2"><?php echo htmlspecialchars($t['room_id']); ?></span></p><p class="font-semibold">Password: <span class="text-brand-primary tracking-wider ml-2"><?php echo htmlspecialchars($t['room_password']); ?></span></p></div><?php endif; ?></div>
        </div>
        <?php endwhile; else: ?><p class="text-center text-gray-500 pt-12">You haven't joined any upcoming matches.</p><?php endif; ?>
    </div>
    <div x-show="tab === 'completed'" class="space-y-4" style="display: none;">
        <?php if ($stmt_completed->rowCount() > 0): while($t = $stmt_completed->fetch(PDO::FETCH_ASSOC)): ?>
        <div class="bg-brand-surface rounded-lg p-4 flex justify-between items-center border border-gray-700/50"><div><h3 class="text-lg font-bold"><?php echo htmlspecialchars($t['title']); ?></h3><p class="text-sm text-gray-400"><?php echo date('d M Y', strtotime($t['match_time'])); ?></p></div><span class="px-3 py-1 text-sm font-bold rounded-full <?php echo $t['result'] == 'Winner' ? 'bg-green-500/20 text-green-300 border border-green-500/30' : 'bg-gray-600/50 text-gray-300 border border-gray-600/50'; ?>"><?php echo htmlspecialchars($t['result']); ?></span></div>
        <?php endwhile; else: ?><p class="text-center text-gray-500 pt-12">No completed matches yet.</p><?php endif; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<?php require_once 'common/bottom.php'; ?>
