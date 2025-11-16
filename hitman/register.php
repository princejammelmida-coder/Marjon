<?php require 'config.php';
if ($_POST) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $password]);
        redirect('login.php');
    } catch(Exception $e) {
        $error = "Username already taken";
    }
}
?>
<!DOCTYPE html>
<html><head><title>Register</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:Arial; }
body { background:#111; color:#eee; padding:20px; text-align:center; }
form { width:320px; margin:80px auto; background:#222; padding:30px; border-radius:10px; }
input, button { width:100%; padding:12px; margin:10px 0; border:none; border-radius:5px; }
button { background:#c00; color:white; cursor:pointer; font-weight:bold; }
button:hover { background:#e00; }
a { color:#c00; text-decoration:none; }
a:hover { text-decoration:underline; }
.back-btn { background:#333; margin-top:15px; }
.back-btn:hover { background:#444; }
</style>
</head><body>
<h2>Create Account</h2>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Register</button>
</form>

<!-- Back to Login Button -->
<form action="login.php" style="margin-top:15px;">
    <button type="submit" class="back-btn">Already have an account? Login</button>
</form>
</body></html>