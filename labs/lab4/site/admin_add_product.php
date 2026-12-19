<?php
header('Content-Type: text/html; charset=utf-8');
$db = new PDO('sqlite:' . __DIR__ . '/data/shop.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$errors = [];
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $name       = trim($_POST['name'] ?? '');
    $slug       = trim($_POST['slug'] ?? '');
    $price      = (float)($_POST['price'] ?? 0);
    $desc       = trim($_POST['description'] ?? '');
    if ($categoryId <= 0) {
        $errors[] = 'Выберите категорию.';
    }
    if ($name === '') {
        $errors[] = 'Название товара обязательно.';
    }
    if ($slug === '') {
        $errors[] = 'Слаг (URL) обязателен.';
    } elseif (!preg_match('/^[a-z0-9-]+$/', $slug)) {
        $errors[] = 'Слаг может содержать только строчные латинские буквы, цифры и дефис.';
    }
    if ($price <= 0) {
        $errors[] = 'Цена должна быть больше нуля.';
    }
    if (!$errors) {
        $stmt = $db->prepare("SELECT COUNT(*) FROM products WHERE category_id = ? AND slug = ?");
        $stmt->execute([$categoryId, $slug]);
        if ($stmt->fetchColumn() > 0) {
            $errors[] = 'Товар с таким слагом уже есть в этой категории.';
        }
    }
    if (!$errors) {
        try {
            $stmt = $db->prepare("
                INSERT INTO products (category_id, slug, name, price, description)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$categoryId, $slug, $name, $price, $desc]);
            $stmt = $db->prepare("SELECT slug FROM categories WHERE id = ?");
            $stmt->execute([$categoryId]);
            $catSlug = $stmt->fetchColumn();
            header("Location: /catalog/{$catSlug}/{$slug}");
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Ошибка БД: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Добавить товар</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="wrap">
    <h1>Добавить товар в каталог</h1>
    <?php if ($errors): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form method="post" action="/admin/add-product">
        <p>
            <label>Категория:<br>
                <select name="category_id">
                    <option value="0">- выберите -</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"
                            <?= (($_POST['category_id'] ?? 0) == $cat['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <p>
            <label>Название:<br>
                <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
            </label>
        </p>
        <p>
            <label>Слаг (URL):<br>
                <input type="text" name="slug" value="<?= htmlspecialchars($_POST['slug'] ?? '') ?>"
                       pattern="[a-z0-9-]+" title="Только строчные латинские буквы, цифры и дефис" required>
            </label>
        </p>
        <p>
            <label>Цена (₽):<br>
                <input type="number" step="0.01" min="0.01" name="price"
                       value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" required>
            </label>
        </p>
        <p>
            <label>Описание:<br>
                <textarea name="description" rows="4"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
            </label>
        </p>
        <p>
            <button type="submit">Сохранить товар</button>
            <a href="/">Отмена</a>
        </p>
    </form>
</div>
</body>
</html>
