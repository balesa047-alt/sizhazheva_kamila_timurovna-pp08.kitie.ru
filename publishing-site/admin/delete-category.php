<?php
// delete-category.php
require '../includes/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /login.php');
    exit;
}

$id = (int)$_GET['id'];
$pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);

header('Location: /admin/');
exit;
?>