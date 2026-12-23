<?php
declare(strict_types=1);

/**
 * Мозг Риты постоянным процессом для приложения МИР 4D Lite (ai-cad-desktop/shell/rita-brain.mjs): память
 * разворачивается один раз, дальше каждая строка JSON на входе — одна реплика, строка JSON на выходе — ответ.
 * Ответ — та же форма, что у POST /api/v1/rita/think (Rita/brain/api/RitaEngineRouter.php), след — всегда: это
 * разговор с владельцем на его компьютере.
 *
 *   php Rita/tools/rita-serve.php --db=<путь к SQLite>     (RITA_MEMORY_DIR — папка SQL-ветки выученного)
 *   вход:  {"id": 1, "session": "…", "text": "…", "now": "ЧЧ:ММ", "depth": "normal", "event": "open|idle|typing"}
 *   выход: {"id": 1, "ok": true, "body": {reply, act, competence, query, move, claims, plan, turn, depth, revision, trace, imagine?, answer?}}
 *          {"id": 1, "ok": false, "status": 422, "detail": "…"}
 */
require_once __DIR__ . '/../brain/core/think/RitaThink.php';
require_once __DIR__ . '/../brain/ports/RitaPorts.php';

$db = null;
foreach (array_slice($argv, 1) as $a) if (str_starts_with($a, '--db=')) $db = substr($a, 5);
$memDir = getenv('RITA_MEMORY_DIR') ?: null;
$mem = RitaMemory::open($db);
$mem->deploy(null, $memDir);
$rita = new RitaThink($mem, new RitaSync($mem, $memDir));
$ports = new RitaPorts($mem);   // богатый ответ rita-answer/1: порт answer для страницы /rita и МИР 4D (f9-4-3)
$out = static function (array $r): void { fwrite(STDOUT, json_encode($r, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) . "\n"); fflush(STDOUT); };
$out(['ready' => true, 'revision' => $mem->revision()]);

while (($line = fgets(STDIN)) !== false) {
    $in = json_decode($line, true);
    if (!is_array($in)) { $out(['id' => null, 'ok' => false, 'status' => 400, 'detail' => 'строка — не JSON']); continue; }
    $id = $in['id'] ?? null;
    $session = is_string($in['session'] ?? null) ? $in['session'] : '';
    $event = $in['event'] ?? null;
    $text = is_string($in['text'] ?? null) ? trim($in['text']) : '';
    $now = is_string($in['now'] ?? null) && preg_match('/^\d{1,2}:\d{2}$/', $in['now']) ? $in['now'] : date('H:i');
    $depth = in_array($in['depth'] ?? null, ['fast', 'normal', 'deep', 'max'], true) ? $in['depth'] : null;
    if (!preg_match('/^[A-Za-z0-9_-]{1,40}$/', $session)) { $out(['id' => $id, 'ok' => false, 'status' => 422, 'detail' => 'session: от 1 до 40 латинских букв, цифр, - и _.']); continue; }
    if ($event !== null && !in_array($event, ['open', 'idle', 'typing'], true)) { $out(['id' => $id, 'ok' => false, 'status' => 422, 'detail' => 'event: open, idle или typing.']); continue; }
    if ($event === null && ($text === '' || mb_strlen($text) > 2000)) { $out(['id' => $id, 'ok' => false, 'status' => 422, 'detail' => 'text: от 1 до 2000 знаков.']); continue; }
    try {
        $r = $rita->think($session, $text, array_filter(['person' => 'person:' . $session, 'now' => $now, 'event' => $event, 'depth' => $depth]));
        $body = ['reply' => $r['reply'], 'act' => $r['act'], 'competence' => $r['competence'] ?? null, 'query' => $r['query'], 'move' => $r['move'],
            'claims' => $r['claims'] ?? null, 'plan' => $r['plan'] ?? null, 'turn' => $r['turn'], 'depth' => $r['depth'] ?? 'normal',
            'revision' => $r['revision'], 'trace' => $r['trace_text'] ?? ''];
        if (($r['imagine'] ?? null) !== null) $body['imagine'] = $r['imagine'];
        if (($r['intuition'] ?? null) !== null) $body['intuition'] = $r['intuition'];
        // Богатый ответ rita-answer/1 (Rita/ai-engineer/36 §4, f9-4-3): блоки для отрисовки в МИР 4D и на странице /rita.
        $body['answer'] = $ports->port('answer')->call(['think' => $r]);
        $out(['id' => $id, 'ok' => true, 'body' => $body]);
    } catch (InvalidArgumentException $e) {
        $out(['id' => $id, 'ok' => false, 'status' => 422, 'detail' => $e->getMessage()]);
    } catch (Throwable $e) {
        $out(['id' => $id, 'ok' => false, 'status' => 500, 'detail' => $e->getMessage()]);
    }
}
