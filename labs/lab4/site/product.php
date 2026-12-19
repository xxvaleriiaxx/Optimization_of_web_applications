<?php
header('Content-Type: text/html; charset=utf-8');
$db = new PDO('sqlite:' . __DIR__ . '/data/shop.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$catSlug = $_GET['category_slug'] ?? '';
$prodSlug = $_GET['product_slug'] ?? '';
$stmt = $db->prepare("
    SELECT p.*, c.name AS category_name, c.slug AS category_slug
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE c.slug = ? AND p.slug = ?
");
$stmt->execute([$catSlug, $prodSlug]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) {
    http_response_code(404);
    exit('Товар не найден');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($product['name']) ?> - Каталог магазина</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="wrap">
    <p class="muted">
        <a href="/">Каталог магазина</a> /
        <a href="/catalog/<?= htmlspecialchars($product['category_slug']) ?>"><?= htmlspecialchars($product['category_name']) ?></a> /
        <?= htmlspecialchars($product['name']) ?>
    </p>
    <h1><?= htmlspecialchars($product['name']) ?></h1>
    <div class="card">
        <p><strong>Категория:</strong> <?= htmlspecialchars($product['category_name']) ?></p>
        <p><strong>Цена:</strong> <span class="price"><?= number_format($product['price'], 0, '', ' ') ?> ₽</span></p>
        <p><?= htmlspecialchars($product['description']) ?></p>
    </div>
    <p class="back">
        <a href="/catalog/<?= htmlspecialchars($product['category_slug']) ?>">Назад в категорию</a> |
        <a href="/">На главную</a>
    </p>
</div>
</body>
</html>
