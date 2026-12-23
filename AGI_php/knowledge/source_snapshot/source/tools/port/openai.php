<?php
declare(strict_types=1);
/**
 * Портированные модели (Rita/docs/96) для OpenCode и любых клиентов OpenAI: GET /v1/models, POST /v1/chat/completions
 * (поток и обычный ответ). Модель — папка ~/mir-models/<имя> (port.install); счёт — служба C++ (port.php serve), если
 * запущена, иначе исполнитель C++ на один запрос. Ответ подписан моделью и её лицензией в журнале.
 *   php -S 127.0.0.1:8771 Rita/tools/port/openai.php        (или sh Rita/tools/port/opencode.sh)
 */
$root = dirname(__DIR__, 3);
chdir($root);
ini_set('memory_limit', '2G');
set_time_limit(0);                              // первый шаг агента — минуты: без предела времени
ini_set('default_socket_timeout', '7200');
$base = getenv('HOME') . '/mir-models';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
function out(array $a, int $c = 200): void { http_response_code($c); header('Content-Type: application/json; charset=utf-8'); echo json_encode($a, JSON_UNESCAPED_UNICODE); }
function text(mixed $c): string {
    if (is_array($c)) { $t = []; foreach ($c as $p) if (is_array($p) && ($p['type'] ?? '') === 'text') $t[] = (string)($p['text'] ?? ''); $c = implode("\n", $t); }
    return trim((string)preg_replace('~<(system-reminder|context|env)[^>]*>.*?</\1>~su', '', (string)$c));
}
$models = [];
foreach (glob("$base/*/port.json") ?: [] as $f) { $m = json_decode((string)file_get_contents($f), true); if (($m['arch'] ?? '') !== '' && is_file(dirname($f) . '/bin/mir_run')) $models[basename(dirname($f))] = $m + ['dir' => dirname($f)]; }
if ($method === 'GET' && preg_match('~^/(v1/)?models/?$~', $path)) { out(['object' => 'list', 'data' => array_map(fn($k) => ['id' => $k, 'object' => 'model', 'owned_by' => $models[$k]['authors'] ?? '?'], array_keys($models))]); return true; }
if ($method === 'GET') { out(['ok' => true, 'models' => array_keys($models)]); return true; }
if (!preg_match('~^/(v1/)?chat/completions/?$~', $path)) { out(['error' => ['message' => "нет пути $path"]], 404); return true; }
$req = json_decode((string)file_get_contents('php://input'), true) ?: [];
$name = (string)($req['model'] ?? array_key_first($models));
$name = preg_replace('~^[^/]+/~', '', $name);
$m = $models[$name] ?? null;
if ($m === null) { out(['error' => ['message' => "модель $name не установлена: php Rita/tools/port.php install <репозиторий>"]], 404); return true; }
$harmony = ($m['template'] ?? '') === 'harmony';
/** Схема параметров инструмента (JSON Schema) → тип TypeScript, как его ждёт harmony. */
function ts_type(array $p): string {
    if (isset($p['enum'])) return implode(' | ', array_map(fn($v) => json_encode($v, JSON_UNESCAPED_UNICODE), $p['enum']));
    $t = $p['type'] ?? 'any';
    if (is_array($t)) $t = $t[0];
    if ($t === 'array') return ts_type($p['items'] ?? []) . '[]';
    if ($t === 'integer') return 'number';
    if ($t === 'object') return 'object';
    return in_array($t, ['string', 'number', 'boolean'], true) ? $t : 'any';
}
/** Разговор в формате harmony (gpt-oss): система с каналами, инструкции и инструменты — developer, вызовы — commentary. */
function harmony_prompt(array $req, string $effort): string {
    $tools = $req['tools'] ?? [];
    $s = "<|start|>system<|message|>You are ChatGPT, a large language model trained by OpenAI.\nKnowledge cutoff: 2024-06\nCurrent date: " . date('Y-m-d') . "\n\nReasoning: $effort\n\n# Valid channels: analysis, commentary, final. Channel must be included for every message."
        . ($tools ? "\nCalls to these tools must go to the commentary channel: 'functions'." : '') . "<|end|>";
    $sys = '';
    foreach ($req['messages'] ?? [] as $msg) if (($msg['role'] ?? '') === 'system') $sys .= text($msg['content'] ?? '') . "\n";
    $dev = '# Instructions' . "\n\n" . mb_substr(trim($sys), 0, 32000);   // контекст службы — до 128K мест (хранилище на SSD)
    if ($tools) {
        $dev .= "\n\n# Tools\n\n## functions\n\nnamespace functions {\n\n";
        foreach ($tools as $t) {
            $f = $t['function'] ?? $t; $par = $f['parameters']['properties'] ?? []; $req2 = $f['parameters']['required'] ?? [];
            $dev .= '// ' . str_replace("\n", "\n// ", mb_substr((string)($f['description'] ?? ''), 0, 400)) . "\ntype {$f['name']} = (_: {\n";
            foreach ($par as $k => $pp) $dev .= (isset($pp['description']) ? '// ' . mb_substr(str_replace("\n", ' ', (string)$pp['description']), 0, 200) . "\n" : '') . $k . (in_array($k, $req2, true) ? '' : '?') . ': ' . ts_type($pp) . ",\n";
            $dev .= "}) => any;\n\n";
        }
        $dev .= "} // namespace functions";
    }
    $s .= "<|start|>developer<|message|>$dev<|end|>";
    $names = [];
    foreach ($req['messages'] ?? [] as $msg) {
        $r = $msg['role'] ?? '';
        if ($r === 'user') $s .= '<|start|>user<|message|>' . text($msg['content'] ?? '') . '<|end|>';
        elseif ($r === 'assistant') {
            $c = text($msg['content'] ?? '');
            if ($c !== '') $s .= "<|start|>assistant<|channel|>final<|message|>$c<|end|>";
            foreach ($msg['tool_calls'] ?? [] as $tc) { $names[$tc['id'] ?? ''] = $tc['function']['name']; $s .= "<|start|>assistant<|channel|>commentary to=functions.{$tc['function']['name']} <|constrain|>json<|message|>" . ($tc['function']['arguments'] ?? '{}') . '<|call|>'; }
        } elseif ($r === 'tool') {
            $n = $names[$msg['tool_call_id'] ?? ''] ?? 'tool';
            $s .= "<|start|>functions.$n to=assistant<|channel|>commentary<|message|>" . mb_substr(text($msg['content'] ?? ''), 0, 100000) . '<|end|>';
        }
    }
    return $s . '<|start|>assistant';
}
// Разговор в шаблоне модели (ChatML). Длинную системную подсказку клиента режем: малой модели и CPU она не по силам.
$sys = $m['system'] ?? ''; $turns = '';
foreach ($req['messages'] ?? [] as $msg) {
    $r = $msg['role'] ?? ''; $t = text($msg['content'] ?? '');
    if ($t === '') continue;
    if ($r === 'system') { $sys = mb_substr($t, 0, 1200); continue; }
    if ($r === 'user' || $r === 'assistant') $turns .= "<|im_start|>$r\n" . mb_substr($t, -4000) . "<|im_end|>\n";
}
$turns = mb_substr($turns, -6000);
// Ответ строго по JSON-схеме (response_format, как у учителя Риты askModelJson): схема — в инструкцию, из ответа берётся JSON.
$schema = $req['response_format']['json_schema']['schema'] ?? null;
if ($schema && $harmony) $req['messages'][] = ['role' => 'user', 'content' => "Ответь ТОЛЬКО одним JSON-объектом по этой схеме, без пояснений и без ```:\n" . json_encode($schema, JSON_UNESCAPED_UNICODE)];
$prompt = $harmony ? harmony_prompt($req, (string)($req['reasoning_effort'] ?? 'low')) : ($sys !== '' ? "<|im_start|>system\n$sys<|im_end|>\n" : '') . $turns . "<|im_start|>assistant\n";
require_once 'Rita/var/code/deepseek/ds_text.php';
$tt = txTables($m['dir'] . '/out');
$ids = txEncode($prompt, $tt);
$steps = min(4096, (int)($req['max_tokens'] ?? $req['max_completion_tokens'] ?? 2048));
$stop = implode(',', $m['stop'] ?? []); $pen = $m['penalty'] ?? 1.0;
$t0 = microtime(true);
$port = (int)($m['port'] ?? 0);
// Номера токенов — телом POST: длинная подсказка (до 128K мест, ~7 байт на место) в адрес не помещается.
$r = $port > 0 ? @file_get_contents("http://127.0.0.1:$port/gen", false, stream_context_create(['http' => ['method' => 'POST',
    'header' => "Content-Type: application/x-www-form-urlencoded\r\n", 'content' => 'ids=' . implode(',', $ids) . "&steps=$steps&penalty=$pen&stop=$stop", 'timeout' => 7200]])) : false;
$rj = $r !== false ? json_decode($r, true) : null;
if (is_array($rj) && isset($rj['error'])) { out(['error' => ['message' => 'служба модели: ' . $rj['error'], 'type' => 'server_error']], 500); return true; }
if ($r !== false) $res = $rj['ids'] ?? [];
else { $line = trim((string)shell_exec(escapeshellarg($m['dir'] . '/bin/mir_run') . ' ' . escapeshellarg($m['dir'] . '/out') . ' --ids=' . implode(',', $ids) . " --steps=$steps --threads=8 --penalty=$pen --stop=$stop --fast 2>/dev/null")); $res = $line === '' ? [] : array_map('intval', explode(',', $line)); }
$last = end($res);
$res = array_values(array_filter($res, fn($x) => !in_array($x, $m['stop'] ?? [], true)));
$reply = txDecode($res, $tt);
$calls = []; $reasoning = '';
if ($harmony) {
    // Ответ harmony: рассуждение (analysis), вызов инструмента (commentary to=functions.X … <|call|>) или ответ (final).
    if (preg_match('~<\|channel\|>analysis<\|message\|>(.*?)(<\|end\|>|<\|start\|>|$)~s', $reply, $a)) $reasoning = trim($a[1]);
    if ($last === 200012 && preg_match('~to=functions\.([\w\-]+)[^<]*(?:<\|constrain\|>\w*)?<\|message\|>(.*)$~s', $reply, $c)) {
        $args = trim($c[2]); if (json_decode($args) === null) $args = '{}';
        $calls[] = ['id' => 'call_' . bin2hex(random_bytes(5)), 'type' => 'function', 'function' => ['name' => $c[1], 'arguments' => $args]];
        $reply = '';
    } elseif (preg_match('~<\|channel\|>final<\|message\|>(.*)$~s', $reply, $f)) $reply = trim(preg_replace('~<\|[a-z_]+\|>~', '', $f[1]));
    else $reply = trim(preg_replace('~<\|[a-z_]+\|>~', ' ', preg_replace('~^.*<\|message\|>~s', '', $reply)));
}
error_log(sprintf('port-openai: %s (%s) %d+%d токенов за %.1f с', $m['repo'], $m['license'], count($ids), count($res), microtime(true) - $t0));
if ($schema && $reply !== '' && preg_match('~\{.*\}~s', $reply, $jm) && json_decode($jm[0]) !== null) $reply = $jm[0];
$id = 'chatcmpl-port-' . bin2hex(random_bytes(6)); $now = time();
$usage = ['prompt_tokens' => count($ids), 'completion_tokens' => count($res), 'total_tokens' => count($ids) + count($res)];
if (!empty($req['stream'])) {
    header('Content-Type: text/event-stream; charset=utf-8'); header('Cache-Control: no-cache');
    $chunk = function (array $d, ?string $f, ?array $u = null) use ($id, $now, $name) { $c = ['id' => $id, 'object' => 'chat.completion.chunk', 'created' => $now, 'model' => $name, 'choices' => [['index' => 0, 'delta' => (object)$d, 'finish_reason' => $f]]]; if ($u) $c['usage'] = $u; echo 'data: ', json_encode($c, JSON_UNESCAPED_UNICODE), "\n\n"; @ob_flush(); flush(); };
    $chunk(['role' => 'assistant', 'content' => ''], null);
    if ($reasoning !== '') $chunk(['reasoning_content' => $reasoning], null);
    foreach (preg_split('/(?<=\n)/u', $reply) as $part) if ($part !== '') $chunk(['content' => $part], null);
    foreach ($calls as $i => $c) $chunk(['tool_calls' => [['index' => $i] + $c]], null);
    $chunk([], $calls ? 'tool_calls' : 'stop', $usage); echo "data: [DONE]\n\n"; return true;
}
$msgOut = ['role' => 'assistant', 'content' => $reply]; if ($calls) $msgOut['tool_calls'] = $calls; if ($reasoning !== '') $msgOut['reasoning_content'] = $reasoning;
out(['id' => $id, 'object' => 'chat.completion', 'created' => $now, 'model' => $name, 'choices' => [['index' => 0, 'message' => $msgOut, 'finish_reason' => $calls ? 'tool_calls' : 'stop']], 'usage' => $usage]);
return true;
