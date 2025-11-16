<?php
session_start();
define('BASE_PATH', $_SERVER['DOCUMENT_ROOT'] . '/hitman');
define('UPLOAD_DIR', BASE_PATH . '/uploads');

$host = 'localhost';
$db   = 'hitman_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("DB Error: " . $e->getMessage());
}

function is_admin() { return isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; }
function is_logged_in() { return isset($_SESSION['user_id']); }
function redirect($url) { header("Location: $url"); exit; }

// Create uploads folder if missing
if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
?>