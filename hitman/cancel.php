<?php
require 'config.php';
if (!is_admin()) exit;
$id = $_GET['id'];
$pdo->prepare("UPDATE targets SET status = 'cancelled' WHERE id = ?")->execute([$id]);
$pdo->prepare("UPDATE hires SET status = 'cancelled' WHERE target_id = ?")->execute([$id]);
redirect('admin.php');
?>