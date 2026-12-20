<?php
require '../includes/db.php';
header('Content-Type: application/json');

$stmt = $pdo->query("SELECT count FROM visitors WHERE id = 1");
$count = $stmt->fetchColumn();

echo json_encode(['count' => (int)$count]);