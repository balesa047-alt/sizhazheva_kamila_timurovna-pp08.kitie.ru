<?php
require 'includes/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $categoryId = (int)$_POST['category_id'];

    // Статус 'new' автоматически (по умолчанию в базе)
    $stmt = $pdo->prepare("INSERT INTO requests (user_id, title, description, category_id) 
                           VALUES (?, ?, ?, ?)");
    $stmt->execute([$userId, $title, $description, $categoryId]);
}

header('Location: /dashboard.php');
exit;
?>