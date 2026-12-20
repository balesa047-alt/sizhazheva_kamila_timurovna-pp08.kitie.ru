<?php
require '../includes/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /login.php');
    exit;
}

$id = (int)$_POST['id'];
$reason = trim($_POST['reason']);

$pdo->prepare("UPDATE requests SET status = 'rejected', rejection_reason = ? WHERE id = ?")
    ->execute([$reason, $id]);

header('Location: /admin/');
exit;
?>