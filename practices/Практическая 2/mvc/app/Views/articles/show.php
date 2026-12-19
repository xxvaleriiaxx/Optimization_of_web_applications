<a href="/">← Назад</a>
<h2><?= htmlspecialchars($article['title']) ?></h2>
<p class="muted">Опубликовано: <?= htmlspecialchars($article['created_at']) ?></p>
<p><?= nl2br(htmlspecialchars($article['content'])) ?></p>
