<?php
declare(strict_types=1);
/**
 * Рита как локальная модель для OpenCode и любых клиентов OpenAI-совместимого API (D-588m).
 * Запуск:  php -S 127.0.0.1:8787 Rita/tools/rita-openai.php      (или Rita/tools/rita-opencode.sh)
 *   GET  /v1/models            — одна модель «rita»
 *   POST /v1/chat/completions  — ответ Риты на последнюю реплику человека; поток (stream) и обычный ответ
 * Разговор OpenCode — один сеанс Риты (по первой реплике разговора): она помнит контекст, учится как в обычном
 * разговоре (выученное — уровень 0 слоя достоверности). Внешних моделей Рита не вызывает (D-521m); инструменты
 * OpenCode не выполняет — отвечает текстом.
 */
$root = dirname(__DIR__, 2);
chdir($root);
putenv('RITA_ROOT=' . $root);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

function json_out(array $a, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($a, JSON_UNESCAPED_UNICODE);
}

/** Текст сообщения: строка или части [{type: text, text}]; служебные вставки клиента в угловых тегах убираются. */
function msg_text(mixed $c): string
{
    if (is_array($c)) {
        $t = [];
        foreach ($c as $p) if (is_array($p) && ($p['type'] ?? '') === 'text') $t[] = (string)($p['text'] ?? '');
        $c = implode("\n", $t);
    }
    $s = (string)preg_replace('~<(system-reminder|system|context|env)[^>]*>.*?</\1>~su', '', (string)$c);
    return trim($s);
}

if ($method === 'GET' && preg_match('~^/(v1/)?models/?$~', $path)) {
    json_out(['object' => 'list', 'data' => [['id' => 'rita', 'object' => 'model', 'created' => 1763337600, 'owned_by' => 'mir']]]);
    return true;
}
if ($method === 'GET' && ($path === '/' || $path === '/health')) {
    json_out(['ok' => true, 'model' => 'rita']);
    return true;
}
if ($method !== 'POST' || !preg_match('~^/(v1/)?chat/completions/?$~', $path)) {
    json_out(['error' => ['message' => "нет такого пути: {$method} {$path}", 'type' => 'invalid_request_error']], 404);
    return true;
}

$req = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($req) || !is_array($req['messages'] ?? null)) {
    json_out(['error' => ['message' => 'нужен JSON с messages', 'type' => 'invalid_request_error']], 400);
    return true;
}
$first = '';
$last = '';
foreach ($req['messages'] as $m) {
    if (($m['role'] ?? '') !== 'user') continue;
    $t = msg_text($m['content'] ?? '');
    if ($t === '') continue;
    if ($first === '') $first = $t;
    $last = $t;
}
$session = 'opencode-' . substr(sha1($first), 0, 12);
$reply = '';
$t0 = microtime(true);
try {
    require_once 'Rita/brain/core/think/RitaThink.php';
    $mem = RitaMemory::open('Rita/var/brain.sqlite');
    $think = new RitaThink($mem);
    $r = $last === '' ? ['reply' => 'Напиши мне что-нибудь — я отвечу.'] : $think->think($session, $last);
    $reply = trim((string)($r['reply'] ?? ''));
    if (method_exists($mem, 'flushLearned')) $mem->flushLearned(true);
} catch (Throwable $e) {
    $reply = 'Ошибка в моём мышлении: ' . $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')';
}
if ($reply === '') $reply = 'Не знаю, что ответить.';
error_log(sprintf('rita-openai: %s «%s» → %d знаков за %.2f с', $session, mb_substr($last, 0, 60), mb_strlen($reply), microtime(true) - $t0));

$id = 'chatcmpl-rita-' . bin2hex(random_bytes(6));
$now = time();
$usage = ['prompt_tokens' => mb_strlen($last), 'completion_tokens' => mb_strlen($reply), 'total_tokens' => mb_strlen($last) + mb_strlen($reply)];
if (!empty($req['stream'])) {
    header('Content-Type: text/event-stream; charset=utf-8');
    header('Cache-Control: no-cache');
    $chunk = static function (array $delta, ?string $finish, ?array $u = null) use ($id, $now) {
        $c = ['id' => $id, 'object' => 'chat.completion.chunk', 'created' => $now, 'model' => 'rita', 'choices' => [['index' => 0, 'delta' => (object)$delta, 'finish_reason' => $finish]]];
        if ($u !== null) $c['usage'] = $u;
        echo 'data: ', json_encode($c, JSON_UNESCAPED_UNICODE), "\n\n";
        @ob_flush(); flush();
    };
    $chunk(['role' => 'assistant', 'content' => ''], null);
    // Ответ готов целиком — частями по строкам, чтобы клиент показывал его сразу.
    foreach (preg_split('/(?<=\n)/u', $reply) as $part) if ($part !== '') $chunk(['content' => $part], null);
    $chunk([], 'stop', $usage);
    echo "data: [DONE]\n\n";
    return true;
}
json_out(['id' => $id, 'object' => 'chat.completion', 'created' => $now, 'model' => 'rita',
    'choices' => [['index' => 0, 'message' => ['role' => 'assistant', 'content' => $reply], 'finish_reason' => 'stop']], 'usage' => $usage]);
return true;
