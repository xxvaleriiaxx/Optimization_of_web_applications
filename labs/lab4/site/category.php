<?php
header('Content-Type: text/html; charset=utf-8');
$db = new PDO('sqlite:' . __DIR__ . '/data/shop.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$slug = $_GET['slug'] ?? '';
$stmt = $db->prepare("SELECT * FROM categories WHERE slug = ?");
$stmt->execute([$slug]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$category) {
    http_response_code(404);
    exit('Категория не найдена');
}
$stmt = $db->prepare("SELECT * FROM products WHERE category_id = ? ORDER BY id");
$stmt->execute([$category['id']]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($category['name']) ?> - Каталог магазина</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="wrap">
    <p class="muted"><a href="/">Каталог магазина</a> / <?= htmlspecialchars($category['name']) ?></p>
    <h1><?= htmlspecialchars($category['name']) ?></h1>
    <ul>
    <?php foreach ($products as $p): ?>
        <li>
            <a href="/catalog/<?= htmlspecialchars($slug) ?>/<?= htmlspecialchars($p['slug']) ?>">
                <?= htmlspecialchars($p['name']) ?>
            </a>
            - <span class="price"><?= number_format($p['price'], 0, '', ' ') ?> ₽</span>
        </li>
    <?php endforeach; ?>
    </ul>
    <p class="back"><a href="/">Назад к категориям</a></p>
</div>
</body>
</html>
