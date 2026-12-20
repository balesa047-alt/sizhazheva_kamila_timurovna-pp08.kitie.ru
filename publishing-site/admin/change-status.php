<?php
require '../includes/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /login.php');
    exit;
}

$id = (int)$_GET['id'];
$newStatus = $_GET['status'];

// Проверяем: только из 'new' можно менять
$stmt = $pdo->prepare("SELECT status FROM requests WHERE id = ?");
$stmt->execute([$id]);
$current = $stmt->fetchColumn();

if ($current !== 'new') {
    header('Location: /admin/');
    exit;
}

if ($newStatus === 'rejected') {
    // При отклонении обязательно указать причину
    // Показываем форму для ввода причины
    ?>
    <!DOCTYPE html>
    <html>
    <head><link rel="stylesheet" href="/css/style.css"></head>
    <body>
    <div class="content">
        <h2>Причина отклонения</h2>
        <form method="POST" action="/admin/save-rejection.php">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="form-group">
                <label>Причина</label>
                <textarea name="reason" rows="4" required></textarea>
            </div>
            <button type="submit">Подтвердить</button>
        </form>
    </div>
    </body>
    </html>
    <?php
    exit;
}

// Если 'resolved' — просто меняем
$pdo->prepare("UPDATE requests SET status = ? WHERE id = ?")
    ->execute([$newStatus, $id]);

header('Location: /admin/');
exit;
?>