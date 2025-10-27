<?php
// admin/tournament.php
require_once 'common/header.php';
$message = ''; $message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_tournament'])) {
    $title = trim($_POST['title']); 
    $game_name = trim($_POST['game_name']); 
    $entry_fee = filter_var($_POST['entry_fee'], FILTER_VALIDATE_FLOAT); 
    $prize_pool = filter_var($_POST['prize_pool'], FILTER_VALIDATE_FLOAT); 
    $match_time = $_POST['match_time']; 
    $commission = filter_var($_POST['commission_percentage'], FILTER_VALIDATE_INT);
    
    if (empty($title) || empty($game_name) || $entry_fee === false || $prize_pool === false || empty($match_time) || $commission === false) { 
        $message = "Invalid data submitted."; $message_type = 'error'; 
    }
    else {
        $stmt = $conn->prepare("INSERT INTO tournaments (title, game_name, entry_fee, prize_pool, match_time, commission_percentage) VALUES (?, ?, ?, ?, ?, ?)"); 
        if ($stmt->execute([$title, $game_name, $entry_fee, $prize_pool, $match_time, $commission])) { 
            $message = "Tournament created successfully!"; $message_type = 'success'; 
        } else { 
            $message = "Error creating tournament."; $message_type = 'error'; 
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_tournament'])) {
    $tournament_id = (int)$_POST['tournament_id'];
    $stmt = $conn->prepare("DELETE FROM tournaments WHERE id = ?"); 
    if($stmt->execute([$tournament_id])){ 
        $message = "Tournament deleted successfully!"; $message_type = 'success'; 
    } else { 
        $message = "Error deleting tournament."; $message_type = 'error'; 
    }
}

$tournaments = $conn->query("SELECT * FROM tournaments ORDER BY created_at DESC");
?>
<h2 class="text-3xl font-bold text-yellow-400 mb-6">Manage Tournaments</h2>
<?php if ($message): ?><div class="mb-6 p-4 rounded-lg <?php echo $message_type === 'success' ? 'bg-green-500/20 text-green-300' : 'bg-red-500/20 text-red-300'; ?>"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
<div class="bg-gray-800 p-6 rounded-lg shadow-lg mb-8"><h3 class="text-xl font-semibold mb-4 border-b border-gray-700 pb-2">Create Tournament</h3><form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6"><div><label>Title</label><input type="text" name="title" required class="w-full bg-gray-700 p-2 rounded mt-1"></div><div><label>Game Name</label><input type="text" name="game_name" required class="w-full bg-gray-700 p-2 rounded mt-1"></div><div><label>Entry Fee (₹)</label><input type="number" step="0.01" name="entry_fee" required class="w-full bg-gray-700 p-2 rounded mt-1"></div><div><label>Prize Pool (₹)</label><input type="number" step="0.01" name="prize_pool" required class="w-full bg-gray-700 p-2 rounded mt-1"></div><div><label>Match Time</label><input type="datetime-local" name="match_time" required class="w-full bg-gray-700 p-2 rounded mt-1" style="color-scheme: dark;"></div><div><label>Commission (%)</label><input type="number" name="commission_percentage" value="20" required class="w-full bg-gray-700 p-2 rounded mt-1"></div><div class="md:col-span-2"><button type="submit" name="add_tournament" class="w-full bg-yellow-400 text-gray-900 font-bold py-3 rounded-lg">Add Tournament</button></div></form></div>
<div class="bg-gray-800 p-6 rounded-lg shadow-lg"><h3 class="text-xl font-semibold mb-4 border-b border-gray-700 pb-2">All Tournaments</h3><div class="overflow-x-auto"><table class="w-full text-left"><thead><tr class="border-b border-gray-700"><th class="p-3">Title</th><th class="p-3">Status</th><th class="p-3 text-center">Actions</th></tr></thead><tbody>
<?php if ($tournaments && $tournaments->rowCount() > 0): while($t = $tournaments->fetch(PDO::FETCH_ASSOC)): ?>
<tr class="border-b border-gray-700 hover:bg-gray-700/50">
    <td class="p-3 font-semibold"><?php echo htmlspecialchars($t['title']); ?><br><small class="font-normal text-gray-400"><?php echo htmlspecialchars($t['game_name']); ?></small></td>
    <td class="p-3"><span class="px-2 py-1 text-xs font-semibold rounded-full <?php echo ($t['status'] == 'Upcoming' ? 'bg-blue-500' : ($t['status'] == 'Live' ? 'bg-red-500' : 'bg-green-500')); ?>"><?php echo $t['status']; ?></span></td>
    <td class="p-3 flex items-center justify-center space-x-2"><a href="manage_tournament.php?id=<?php echo $t['id']; ?>" class="bg-blue-500 text-white p-2 rounded-md text-sm" title="Manage"><i class="fas fa-edit"></i></a><form method="POST" onsubmit="return confirm('DELETE?');"><input type="hidden" name="tournament_id" value="<?php echo $t['id']; ?>"><button type="submit" name="delete_tournament" class="bg-red-500 text-white p-2 rounded-md text-sm" title="Delete"><i class="fas fa-trash"></i></button></form></td>
</tr>
<?php endwhile; else: ?><tr><td colspan="3" class="p-4 text-center text-gray-400">No tournaments created.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require_once 'common/bottom.php'; ?>
