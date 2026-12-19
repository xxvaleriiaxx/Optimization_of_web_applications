<?php
header('Content-Type: text/html; charset=utf-8');
$db = new PDO('sqlite:' . __DIR__ . '/data/shop.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$categories = $db->query("SELECT * FROM categories ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Каталог магазина</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="wrap">
    <h1>Каталог магазина</h1>
    <p class="muted">Учебный динамический каталог на Apache, PHP и SQLite.</p>
    <h2>Категории</h2>
    <ul>
    <?php foreach ($categories as $cat): ?>
        <li>
            <a href="/catalog/<?= htmlspecialchars($cat['slug']) ?>">
                <?= htmlspecialchars($cat['name']) ?>
            </a>
        </li>
    <?php endforeach; ?>
    </ul>
    <p><a href="/admin/add-product">+ Добавить товар</a></p>
</div>
</body>
</html>
