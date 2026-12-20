<?php
require 'includes/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

$id = (int)$_GET['id'];
$userId = $_SESSION['user_id'];

// Проверяем: заявка принадлежит пользователю И статус = 'new'
$stmt = $pdo->prepare("SELECT * FROM requests WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $userId]);
$request = $stmt->fetch(PDO::FETCH_ASSOC);

if ($request && $request['status'] === 'new') {
    $pdo->prepare("DELETE FROM requests WHERE id = ?")->execute([$id]);
}

header('Location: /dashboard.php');
exit;
?>