<?php
require '../includes/db.php';
require '../includes/header.php';

// Только админ!
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /login.php');
    exit;
}

// Все заявки
$requests = $pdo->query("
    SELECT r.*, u.login, c.name AS category_name 
    FROM requests r 
    JOIN users u ON r.user_id = u.id 
    JOIN categories c ON r.category_id = c.id 
    ORDER BY r.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Категории
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Админ-панель</h2>

<h3>Управление заявками</h3>
<table class="requests-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Пользователь</th>
            <th>Название</th>
            <th>Категория</th>
            <th>Статус</th>
            <th>Действие</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($requests as $r): ?>
            <tr>
                <td><?php echo $r['id']; ?></td>
                <td><?php echo htmlspecialchars($r['login']); ?></td>
                <td><?php echo htmlspecialchars($r['title']); ?></td>
                <td><?php echo htmlspecialchars($r['category_name']); ?></td>
                <td><?php echo $r['status']; ?></td>
                <td>
                    <?php if ($r['status'] === 'new'): ?>
                        <a href="/admin/change-status.php?id=<?php echo $r['id']; ?>&status=resolved">
                            Решена
                        </a> |
                        <a href="/admin/change-status.php?id=<?php echo $r['id']; ?>&status=rejected">
                            Отклонить
                        </a>
                    <?php else: ?>
                        —
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3>Управление категориями</h3>
<form method="POST" action="/admin/add-category.php">
    <div class="form-group">
        <label>Новая категория</label>
        <input type="text" name="name" required>
    </div>
    <button type="submit">Добавить</button>
</form>

<ul>
    <?php foreach ($categories as $cat): ?>
        <li>
            <?php echo htmlspecialchars($cat['name']); ?>
            <a href="/admin/delete-category.php?id=<?php echo $cat['id']; ?>"
               onclick="return confirm('Удалить категорию?');">Удалить</a>
        </li>
    <?php endforeach; ?>
</ul>

<?php require '../includes/footer.php'; ?>