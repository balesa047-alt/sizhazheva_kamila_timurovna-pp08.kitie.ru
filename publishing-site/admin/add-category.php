<?php
// add-category.php
require '../includes/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /login.php');
    exit;
}

$name = trim($_POST['name']);
if ($name !== '') {
    $pdo->prepare("INSERT INTO categories (name) VALUES (?)")->execute([$name]);
}

header('Location: /admin/');
exit;
?>