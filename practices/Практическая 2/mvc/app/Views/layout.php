<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>MVC Demo Blog</title>
<style>
body { font-family: "Segoe UI", Arial, sans-serif; max-width: 820px; margin: 40px auto; padding: 0 20px; color: #1f2933; background: #f6f8fb; }
header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e4e7ec; padding-bottom: 10px; margin-bottom: 24px; }
header h1 { margin: 0; font-size: 26px; }
header h1 a { color: #0f2a4a; text-decoration: none; }
nav a { color: #0b63ce; text-decoration: none; margin-left: 16px; }
.article { border-bottom: 1px solid #e4e7ec; padding: 16px 0; }
.article h3 { margin: 0 0 6px; }
a { color: #0b63ce; text-decoration: none; }
a:hover { text-decoration: underline; }
.card { background: #fff; border-radius: 12px; padding: 24px 28px; box-shadow: 0 4px 16px rgba(15,23,42,.06); }
.muted { color: #667085; font-size: 14px; }
</style>
</head>
<body>
<header>
    <h1><a href="/">MVC Blog</a></h1>
    <nav><a href="/">Все статьи</a><a href="/about">О проекте</a></nav>
</header>
<main class="card"><?= $content ?></main>
</body>
</html>
