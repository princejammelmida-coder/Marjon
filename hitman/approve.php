<?php
require 'config.php';
if (!is_admin()) exit;
$id = $_GET['id'];
$pdo->prepare("UPDATE targets SET status = 'approved' WHERE id = ?")->execute([$id]);
$pdo->prepare("UPDATE hires SET status = 'approved' WHERE target_id = ? AND status = 'pending'")->execute([$id]);
redirect('admin.php');
?>