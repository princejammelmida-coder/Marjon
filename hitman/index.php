<?php require 'config.php';
if (!is_logged_in()) redirect('login.php');
$user_id = $_SESSION['user_id'];

// Hire
if (isset($_POST['hire'])) {
    $hitman_id = $_POST['hitman_id'];
    $target_name = trim($_POST['target_name']);
    if (empty($target_name)) {
        $error = "Target name required!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO hires (user_id, hitman_id, target_name) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $hitman_id, $target_name]);
        $msg = "Hitman hired! Awaiting approval.";
    }
}

// Hitmen
$hitmen = $pdo->query("SELECT * FROM hitmen WHERE status = 'active'")->fetchAll();

// History
$history = $pdo->prepare("
    SELECT h.*, hm.name AS hitman_name, hm.image, h.result_note, h.completed_at 
    FROM hires h 
    JOIN hitmen hm ON h.hitman_id = hm.id 
    WHERE h.user_id = ? 
    ORDER BY h.hired_at DESC
");
$history->execute([$user_id]);
$history = $history->fetchAll();
?>
<!DOCTYPE html>
<html><head><title>User Dashboard</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:Arial; }
body { background:#111; color:#eee; padding:20px; }
.container { max-width:1200px; margin:auto; }
.grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(280px,1fr)); gap:20px; margin:20px 0; }
.card { background:#222; padding:15px; border-radius:10px; text-align:center; }
img { max-width:100%; height:auto; border-radius:8px; }
input, button { width:100%; padding:10px; margin:8px 0; border:none; border-radius:5px; }
button { background:#c00; color:white; cursor:pointer; }
button:hover { background:#e00; }
table { width:100%; border-collapse:collapse; margin-top:20px; background:#222; }
th, td { padding:12px; text-align:left; border-bottom:1px solid #444; }
th { background:#333; }
.status-success { color:#0f0; font-weight:bold; }
.status-failed { color:#f55; font-weight:bold; }
.status-pending { color:#ff0; }
.status-approved { color:#0af; }
.status-cancelled { color:#aaa; }
a { color:#c00; text-decoration:none; margin:0 10px; }
a:hover { text-decoration:underline; }
</style>
</head><body>
<div class="container">
    <h1>Welcome, <?=$_SESSION['username']?></h1>
    <a href="logout.php">Logout</a> 
    <?php if(is_admin()): ?>| <a href="admin.php">Admin Panel</a><?php endif; ?>

    <?php if(isset($msg)) echo "<p style='color:green'>$msg</p>"; ?>
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

    <h2>Available Hitmen</h2>
    <div class="grid">
        <?php foreach($hitmen as $hm): ?>
        <div class="card">
            <img src="/hitman/uploads/<?=htmlspecialchars($hm['image'])?>" onerror="this.src='https://via.placeholder.com/200?text=No+Image'">
            <h3><?=htmlspecialchars($hm['name'])?></h3>
            <p><?=htmlspecialchars($hm['description'])?></p>
            <p><strong>Price: $<?=number_format($hm['price'],2)?></strong></p>
            <form method="POST">
                <input type="hidden" name="hitman_id" value="<?=$hm['id']?>">
                <input type="text" name="target_name" placeholder="Enter Target Name" required>
                <button type="submit" name="hire">Hire This Hitman</button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>

    <h2>Your Hire History</h2>
    <table>
        <tr><th>Hitman</th><th>Target</th><th>Status</th><th>Completed</th><th>Note</th></tr>
        <?php foreach($history as $h): ?>
        <tr>
            <td>
                <img src="/hitman/uploads/<?=htmlspecialchars($h['image'])?>" width="50">
                <?=$h['hitman_name']?>
            </td>
            <td><?=htmlspecialchars($h['target_name'])?></td>
            <td class="status-<?=$h['status']?>"><?=ucfirst($h['status'])?></td>
            <td><?= $h['completed_at'] ? date('M j, Y', strtotime($h['completed_at'])) : '—' ?></td>
            <td><?= $h['result_note'] ? htmlspecialchars($h['result_note']) : '—' ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body></html>