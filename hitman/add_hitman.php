<?php require 'config.php'; if (!is_admin()) redirect('login.php');

if ($_POST) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $img = $_FILES['image']['name'];
    $ext = pathinfo($img, PATHINFO_EXTENSION);
    $filename = time() . '.' . $ext;
    $target = UPLOAD_DIR . '/' . $filename;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $stmt = $pdo->prepare("INSERT INTO hitmen (name, description, price, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $desc, $price, $filename]);
        redirect('admin.php');
    } else {
        $error = "Image upload failed";
    }
}
?>
<!DOCTYPE html><html><head><title>Add Hitman</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:Arial; }
body { background:#111; color:#eee; padding:20px; text-align:center; }
form { width:400px; margin:50px auto; background:#222; padding:30px; border-radius:10px; }
input, textarea, button { width:100%; padding:12px; margin:10px 0; border:none; border-radius:5px; }
button { background:#c00; color:white; cursor:pointer; }
</style>
</head><body>
<h2>Add New Hitman</h2>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Hitman Name" required><br>
    <textarea name="description" placeholder="Description"></textarea><br>
    <input type="number" step="0.01" name="price" placeholder="Price" required><br>
    <input type="file" name="image" accept="image/*" required><br>
    <button type="submit">Add Hitman</button>
</form>
</body></html>