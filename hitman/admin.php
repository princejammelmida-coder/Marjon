<?php require 'config.php';
if (!is_admin()) redirect('login.php');

// === HITMAN DELETE ===
if (isset($_GET['delete_hitman'])) {
    $id = $_GET['delete_hitman'];
    $stmt = $pdo->prepare("SELECT image FROM hitmen WHERE id = ?");
    $stmt->execute([$id]);
    $img = $stmt->fetchColumn();
    if ($img && file_exists(UPLOAD_DIR . '/' . $img)) unlink(UPLOAD_DIR . '/' . $img);
    $pdo->prepare("DELETE FROM hitmen WHERE id = ?")->execute([$id]);
}

// === HIRE ACTIONS ===
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $pdo->prepare("UPDATE hires SET status = 'approved' WHERE id = ?")->execute([$id]);
}
if (isset($_GET['cancel'])) {
    $id = $_GET['cancel'];
    $pdo->prepare("UPDATE hires SET status = 'cancelled' WHERE id = ?")->execute([$id]);
}
if (isset($_GET['success'])) {
    $id = $_GET['success'];
    $note = $_POST['note'] ?? 'Task completed successfully.';
    $pdo->prepare("UPDATE hires SET status = 'success', result_note = ?, completed_at = NOW() WHERE id = ?")
         ->execute([$note, $id]);
}
if (isset($_GET['failed'])) {
    $id = $_GET['failed'];
    $note = $_POST['note'] ?? 'Task failed.';
    $pdo->prepare("UPDATE hires SET status = 'failed', result_note = ?, completed_at = NOW() WHERE id = ?")
         ->execute([$note, $id]);
}

// Fetch data
$hitmen = $pdo->query("SELECT * FROM hitmen ORDER BY created_at DESC")->fetchAll();
$hires = $pdo->query("
    SELECT h.*, hm.name AS hitman_name, u.username, h.target_name, h.result_note, h.completed_at 
    FROM hires h 
    JOIN hitmen hm ON h.hitman_id = hm.id 
    JOIN users u ON h.user_id = u.id 
    ORDER BY h.hired_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html><head><title>Admin Panel</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:Arial; }
body { background:#111; color:#eee; padding:20px; }
.container { max-width:1200px; margin:auto; }
table { width:100%; border-collapse:collapse; margin:20px 0; background:#222; }
th, td { padding:12px; text-align:left; border-bottom:1px solid #444; }
th { background:#333; }
a { color:#c00; text-decoration:none; margin:0 5px; }
a:hover { text-decoration:underline; }
button { background:#c00; color:white; padding:6px 10px; border:none; border-radius:5px; cursor:pointer; font-size:12px; }
button:hover { background:#e00; }
.green { background:#0a0 !important; }
.red { background:#a00 !important; }
</style>
</head><body>
<div class="container">
    <h1>Admin Panel</h1>
    <a href="logout.php">Logout</a> | <a href="add_hitman.php">Add Hitman</a>

    <h2>All Hitmen</h2>
    <table>
        <tr><th>ID</th><th>Image</th><th>Name</th><th>Price</th><th>Actions</th></tr>
        <?php foreach($hitmen as $hm): ?>
        <tr>
            <td><?=$hm['id']?></td>
            <td><img src="/hitman/uploads/<?=$hm['image']?>" width="60"></td>
            <td><?=htmlspecialchars($hm['name'])?></td>
            <td>$<?=number_format($hm['price'],2)?></td>
            <td>
                <a href="edit_hitman.php?id=<?=$hm['id']?>">Edit</a> |
                <a href="?delete_hitman=<?=$hm['id']?>" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>All Hire Requests</h2>
    <table>
        <tr><th>ID</th><th>User</th><th>Hitman</th><th>Target</th><th>Status</th><th>Actions</th></tr>
        <?php foreach($hires as $h): ?>
        <tr>
            <td><?=$h['id']?></td>
            <td><?=htmlspecialchars($h['username'])?></td>
            <td><?=htmlspecialchars($h['hitman_name'])?></td>
            <td><?=htmlspecialchars($h['target_name'])?></td>
            <td>
                <?php
                $status = $h['status'];
                $color = '';
                if ($status == 'success') $color = 'green';
                elseif ($status == 'failed') $color = 'red';
                elseif ($status == 'approved') $color = 'blue';
                echo "<span style='color:$color; font-weight:bold;'>".ucfirst($status)."</span>";
                ?>
            </td>
            <td>
                <?php if($h['status']=='pending'): ?>
                <a href="?approve=<?=$h['id']?>"><button>Approve</button></a>
                <a href="?cancel=<?=$h['id']?>"><button>Cancel</button></a>
                <?php elseif($h['status']=='approved'): ?>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="note" value="Task completed successfully.">
                    <button type="submit" name="success" formaction="?success=<?=$h['id']?>" class="green">Success</button>
                </form>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="note" value="Task failed.">
                    <button type="submit" name="failed" formaction="?failed=<?=$h['id']?>" class="red">Failed</button>
                </form>
                <?php else: ?>
                <i>
                    <?= $h['status']=='success' || $h['status']=='failed' ? 
                        ($h['completed_at'] ? date('M j, Y', strtotime($h['completed_at'])) : '—') : 
                        ucfirst($h['status']) ?>
                </i>
                <?php if($h['result_note']): ?><br><small><?=htmlspecialchars($h['result_note'])?></small><?php endif; ?>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body></html>