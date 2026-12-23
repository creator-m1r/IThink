<?php
declare(strict_types=1);

/**
 * Сервер разработки студии Риты в МИР Код: статика рабочей копии + маршрут /api/v1/rita/code/* (без базы платформы).
 *
 *   php -S 127.0.0.1:8799 -t . Rita/tools/code-studio-serve.php     → http://127.0.0.1:8799/web/cad.html?mode=code
 *
 * В рабочем сайте тот же маршрут подключён в общий диспетчер API (server/http/api-dispatch.php).
 */
require_once __DIR__ . '/../brain/api/RitaCodeRouter.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (!RitaCodeRouter::canHandle($path)) return false;   // статика — встроенный сервер PHP

$body = null;
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $raw = (string)file_get_contents('php://input');
    if (strlen($raw) > 4 * 1024 * 1024) { http_response_code(413); exit; }
    $body = json_decode($raw, true);
}
parse_str((string)(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY) ?? ''), $query);
$r = (new RitaCodeRouter())->dispatch(strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'), $path, $query, is_array($body) ? $body : null);
http_response_code($r['status']);
header('Content-Type: application/json; charset=utf-8');
foreach ($r['headers'] ?? [] as $k => $v) header("{$k}: {$v}");
echo json_encode($r['body'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
