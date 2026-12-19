<h2>Все статьи</h2>
<?php foreach ($articles as $article): ?>
<div class="article">
    <h3><?= htmlspecialchars($article['title']) ?></h3>
    <p class="muted">Опубликовано: <?= htmlspecialchars($article['created_at']) ?></p>
    <a href="/article/<?= $article['id'] ?>">Читать →</a>
</div>
<?php endforeach; ?>
