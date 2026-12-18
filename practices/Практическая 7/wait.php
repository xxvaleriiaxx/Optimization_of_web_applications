<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
ignore_user_abort(true);
$known = max(0, (int)($_GET['version'] ?? 0));
$end = time() + 20;
$path = __DIR__ . '/state.json';
do {
    clearstatcache(true, $path);
    $state = json_decode(file_get_contents($path), true);
    if (($state['version'] ?? 0) > $known) break;
    usleep(500000);
} while (time() < $end);
echo json_encode($state, JSON_UNESCAPED_UNICODE);
