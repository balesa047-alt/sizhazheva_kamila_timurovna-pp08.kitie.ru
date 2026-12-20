<?php
require 'includes/db.php';
require 'includes/header.php';

// 1. Получить 4 последние новости
$stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 4");
$news = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 2. Увеличить счётчик посетителей (при каждом заходе)
$pdo->query("UPDATE visitors SET count = count + 1 WHERE id = 1");
$stmt = $pdo->query("SELECT count FROM visitors WHERE id = 1");
$visitorCount = $stmt->fetchColumn();
?>

<h2>Последние новости</h2>

<div class="news-grid">
    <?php foreach ($news as $item): ?>
        <div class="news-card">
            <div class="news-image-wrapper">
                <img src="/images/<?php echo htmlspecialchars($item['image']); ?>" 
                     alt="<?php echo htmlspecialchars($item['title']); ?>"
                     class="news-image">
            </div>
            <p class="news-date"><?php echo $item['created_at']; ?></p>
            <p class="news-category"><?php echo htmlspecialchars($item['category']); ?></p>
            <h3><?php echo htmlspecialchars($item['title']); ?></h3>
        </div>
    <?php endforeach; ?>
</div>

<h2>Счётчик посетителей</h2>
<div class="visitor-counter">
    <span id="visitorCount"><?php echo $visitorCount; ?></span>
    <span>посетителей</span>
</div>

<?php require 'includes/footer.php'; ?>