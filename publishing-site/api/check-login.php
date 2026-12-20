<?php
require '../includes/db.php';
header('Content-Type: application/json');

$login = $_GET['login'] ?? '';

$stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
$stmt->execute([$login]);
$exists = $stmt->fetch() !== false;

echo json_encode(['exists' => $exists]);