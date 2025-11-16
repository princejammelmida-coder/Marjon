<?php require 'config.php'; if (!is_admin()) redirect('login.php');
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM targets WHERE id = ?");
$stmt->execute([$id]);
$target = $stmt->fetch();

if ($_POST) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $img = $target['image'];

    if ($_FILES['image']['name']) {
        if ($img && file_exists(UPLOAD_DIR . '/' . $img)) unlink(UPLOAD_DIR . '/' . $img);
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $img = time() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . '/' . $img);
    }

    $stmt = $pdo->prepare("UPDATE targets SET name=?, description=?, price=?, image=? WHERE id=?");
    $stmt->execute([$name, $desc, $price, $img, $id]);
    redirect('admin.php');
}
?>
<!DOCTYPE html><html><head><title>Edit Target</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:Arial; }
body { background:#111; color:#eee; padding:20px; text-align:center; }
form { width:400px; margin:50px auto; background:#222; padding:30px; border-radius:10px; }
input, textarea, button { width:100%; padding:12px; margin:10px 0; border:none; border-radius:5px; }
button { background:#c00; color:white; cursor:pointer; }
</style>
</head><body>
<h2>Edit Target</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" value="<?=htmlspecialchars($target['name'])?>" required><br>
    <textarea name="description"><?=htmlspecialchars($target['description'])?></textarea><br>
    <input type="number" step="0.01" name="price" value="<?=$target['price']?>" required><br>
    <img src="/hitman/uploads/<?=$target['image']?>" width="100"><br>
    <input type="file" name="image" accept="image/*"><br>
    <button type="submit">Update</button>
</form>
</body></html>