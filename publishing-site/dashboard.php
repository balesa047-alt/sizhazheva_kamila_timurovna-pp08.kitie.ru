<?php
require 'includes/db.php';
require 'includes/header.php';

// Проверка: только авторизованный
if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Фильтр по статусу (если выбран)
$filter = $_GET['status'] ?? 'all';

$sql = "SELECT r.*, c.name AS category_name 
        FROM requests r 
        JOIN categories c ON r.category_id = c.id 
        WHERE r.user_id = ?";
$params = [$userId];

if ($filter !== 'all') {
    $sql .= " AND r.status = ?";
    $params[] = $filter;
}

$sql .= " ORDER BY r.created_at DESC"; // недавние сверху

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Категории для формы создания
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Личный кабинет</h2>
<p>Добро пожаловать, <?php echo htmlspecialchars($_SESSION['login']); ?>!</p>

<!-- Форма создания заявки -->
<h3>Создать заявку</h3>
<form method="POST" action="/create-request.php">
    <div class="form-group">
        <label>Название</label>
        <input type="text" name="title" required>
    </div>
    <div class="form-group">
        <label>Описание</label>
        <textarea name="description" rows="4" required></textarea>
    </div>
    <div class="form-group">
        <label>Категория</label>
        <select name="category_id" required>
            <option value="">— выберите —</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>">
                    <?php echo htmlspecialchars($cat['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit">Создать</button>
</form>

<!-- Фильтр -->
<h3>Мои заявки</h3>
<div>
    <a href="?status=all">Все</a> |
    <a href="?status=new">Новые</a> |
    <a href="?status=resolved">Решённые</a> |
    <a href="?status=rejected">Отклонённые</a>
</div>

<table class="requests-table">
    <thead>
        <tr>
            <th>Дата</th>
            <th>Название</th>
            <th>Описание</th>
            <th>Категория</th>
            <th>Статус</th>
            <th>Действие</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($requests as $r): ?>
            <tr>
                <td><?php echo $r['created_at']; ?></td>
                <td><?php echo htmlspecialchars($r['title']); ?></td>
                <td><?php echo htmlspecialchars($r['description']); ?></td>
                <td><?php echo htmlspecialchars($r['category_name']); ?></td>
                <td>
                    <?php
                    $statusText = [
                        'new' => 'Новая',
                        'resolved' => 'Решена',
                        'rejected' => 'Отклонена'
                    ];
                    echo $statusText[$r['status']];
                    ?>
                </td>
                <td>
                    <?php if ($r['status'] === 'new'): ?>
                        <a href="/delete-request.php?id=<?php echo $r['id']; ?>" 
                           onclick="return confirm('Вы уверены, что хотите удалить заявку?');">
                           Удалить
                        </a>
                    <?php else: ?>
                        —
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require 'includes/footer.php'; ?>