<?php
declare(strict_types=1);

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/app/';
    if (!str_starts_with($class, $prefix)) return;
    $file = $baseDir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (file_exists($file)) require $file;
});

use App\Core\Router;
use App\Controllers\ArticleController;

$router = new Router();
$router->get('/', [ArticleController::class, 'index']);
$router->get('/about', fn() => print '<h1>О проекте</h1><p>Учебный MVC-блог на PHP: роутер, контроллер, представление и модель с базой данных MySQL.</p>');
$router->get('/article/{id}', [ArticleController::class, 'show']);
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
