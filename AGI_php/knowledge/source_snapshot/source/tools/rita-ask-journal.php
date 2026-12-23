<?php
declare(strict_types=1);

/**
 * Вопросы Рите с журналом хода мысли (E-191m): каждый ответ, путь мышления (след шагов), ответ исследования
 * (происхождение, уверенность, источники) и предложение модели записываются строкой JSONL — потом их разбирает
 * проверяющий (Claude или человек): верно ли, где ошиблась мысль.
 *
 *   RITA_NET=off RITA_MODEL=on OLLAMA_HOST=http://127.0.0.1:11434 \
 *   php Rita/tools/rita-ask-journal.php [--db=Rita/var/lab/ask/brain.sqlite] [--journal=Rita/var/lab/ask/journal.jsonl]
 *       [--file=вопросы.txt] ["вопрос" …]
 *
 * Строка файла — одна сессия; « >> » внутри строки — продолжение того же разговора («Что такое графен? >> Из чего он
 * состоит?»). Википедия выключается RITA_NET=off, локальная модель (строки rita_search_model из research.seek.models)
 * включается RITA_MODEL=on. Картина мира и память не меняются: база журнала своя.
 */

putenv('RITA_AUTOSYNC=off');
require dirname(__DIR__) . '/brain/core/think/RitaThink.php';

$opt = ['db' => 'Rita/var/lab/ask/brain.sqlite', 'journal' => 'Rita/var/lab/ask/journal.jsonl', 'file' => ''];
$lines = [];
foreach (array_slice($argv, 1) as $a) {
    if (preg_match('/^--(db|journal|file)=(.*)$/', $a, $m)) { $opt[$m[1]] = $m[2]; continue; }
    $lines[] = $a;
}
if ($opt['file'] !== '') foreach (file($opt['file'], FILE_IGNORE_NEW_LINES) ?: [] as $l) if (trim($l) !== '' && !str_starts_with(trim($l), '#')) $lines[] = trim($l);
if ($lines === []) { fwrite(STDERR, "нет вопросов\n"); exit(1); }

@mkdir(dirname($opt['db']), 0775, true);
@mkdir(dirname($opt['journal']), 0775, true);
$mem = RitaMemory::open($opt['db']);
$mem->deploy(null, dirname($opt['db']) . '/memory');
$think = new RitaThink($mem);
$run = gmdate('Ymd-His');

foreach ($lines as $k => $line) {
    $session = 'ask-' . $run . '-' . $k;
    foreach (explode(' >> ', $line) as $turn => $q) {
        $t0 = microtime(true);
        $r = $think->think($session, $q);
        $ms = (int)round(1000 * (microtime(true) - $t0));
        $trace = [];
        foreach ((array)($r['trace'] ?? []) as $s) if (is_array($s)) $trace[] = ($s['stage'] ?? '') . ' ' . ($s['algo'] ?? '') . ' — ' . ($s['outcome'] ?? '');
        $seek = is_array($r['seek'] ?? null) ? $r['seek'] : null;
        $ans = is_array($seek['answer'] ?? null) ? $seek['answer'] : null;
        $sources = [];
        foreach ((array)($ans['sources'] ?? []) as $src) if (is_array($src)) $sources[] = trim((string)($src['title'] ?? '') . ' ' . (string)($src['locator'] ?? $src['url'] ?? ''));
        $row = [
            'at' => gmdate('c'), 'run' => $run, 'session' => $session, 'turn' => $turn, 'q' => $q, 'reply' => (string)($r['reply'] ?? ''),
            'ms' => $ms, 'query' => (string)($r['query'] ?? ''), 'move' => is_array($r['move'] ?? null) ? ($r['move']['kind'] ?? '') : (string)($r['move'] ?? ''),
            'claims' => array_map(static fn($c) => is_array($c) ? ($c['kind'] ?? '') . '/' . ($c['status'] ?? '') : '', (array)($r['claims'] ?? [])),
            'seek' => $ans === null ? null : ['provenance' => $ans['provenance'] ?? null, 'confidence' => $ans['confidence'] ?? null, 'sources' => $sources],
            'net' => strtolower((string)getenv('RITA_NET')) === 'on', 'model' => strtolower((string)getenv('RITA_MODEL')) === 'on',
            'trace' => $trace,
        ];
        file_put_contents($opt['journal'], json_encode($row, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND);
        echo ($turn > 0 ? '  ↳ ' : '• '), $q, "\n    ", $row['reply'], "  [", $ms, " мс", $ans !== null ? ', ' . ($ans['provenance'] ?? '') : '', "]\n";
    }
}
echo "журнал: {$opt['journal']}\n";
