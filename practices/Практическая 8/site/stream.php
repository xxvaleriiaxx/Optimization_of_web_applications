<?php
header('Content-Type: text/event-stream; charset=utf-8');
header('Cache-Control: no-cache');
header('X-Accel-Buffering: no');
ignore_user_abort(true);
set_time_limit(0);

$lastId = (int)($_SERVER['HTTP_LAST_EVENT_ID'] ?? 0);
$lastId = max(0, min($lastId, 10));

for ($i = $lastId + 1; $i <= 10; $i++) {
    if (connection_aborted()) {
        break;
    }
    $type = ($i % 4 === 0) ? 'warning' : 'notice';
    $text = ($type === 'warning' ? 'Предупреждение ' : 'Событие ') . $i;
    $payload = json_encode(['n' => $i, 'text' => $text], JSON_UNESCAPED_UNICODE);
    echo "id: $i\n";
    echo "event: $type\n";
    echo "retry: 2000\n";
    echo "data: $payload\n\n";
    @ob_flush();
    flush();
    sleep(2);
}
