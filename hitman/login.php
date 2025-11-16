<?php require 'config.php'; 
if (is_logged_in()) redirect('index.php');

if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        redirect($user['role'] === 'admin' ? 'admin.php' : 'index.php');
    } else {
        $error = "Invalid login";
    }
}
?>
<!DOCTYPE html>
<html><head><title>Login</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:Arial; }
body { background:#111; color:#eee; padding:20px; }
.login-box { width:320px; margin:100px auto; background:#222; padding:30px; border-radius:10px; text-align:center; }
input, button { width:100%; padding:12px; margin:10px 0; border:none; border-radius:5px; }
button { background:#c00; color:white; cursor:pointer; font-weight:bold; }
button:hover { background:#e00; }
a { color:#c00; }
</style>
</head><body>
<div class="login-box">
    <h2>Hitman Login</h2>
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
    <p><a href="register.php">Register</a></p>
</div>
</body></html>