<?php
declare(strict_types=1);

/**
 * Интерфейс песочницы учителя (RitaStage, Rita/docs/45-TEACHER-STAGE.md): вход и выход — JSON, удобно модели.
 *
 *   php Rita/tools/stage.php context "двоичный поиск"     — что картина мира знает о слове (понятия, роды, соседи, области)
 *   php Rita/tools/stage.php domains                     — дерево областей с примерами
 *   php Rita/tools/stage.php put-concept '{"name":"двоичный поиск","genus":"алгоритм","domain":"dom:tech.programming",
 *        "definition":"Двоичный поиск — алгоритм …","relations":[{"rel":"used_for","obj":"поиск"}]}'
 *   php Rita/tools/stage.php put-rule '{"kind":"algorithm","domain":"dom:tech.programming","title":"…","body":"…","example":"…"}'
 *   php Rita/tools/stage.php regenus '{"id":12,"genus":"язык"}'   — исправить род по замечанию самопроверки
 *   php Rita/tools/stage.php reject '{"ids":[12,"r3"],"why":"неверный род"}'   — отклонить после просмотра
 *   php Rita/tools/stage.php review | summary | transfer [номера через запятую]
 *   --db=путь.sqlite (по умолчанию — память лаборатории Rita/var/lab/brain.sqlite); JSON можно подать через stdin («-»)
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
require_once __DIR__ . '/../brain/learning/RitaStage.php';

$args = []; $db = null;
foreach (array_slice($argv, 1) as $a) { if (str_starts_with($a, '--db=')) $db = substr($a, 5); else $args[] = $a; }
$cmd = $args[0] ?? 'summary';
$arg = $args[1] ?? null;
if ($arg === '-') $arg = stream_get_contents(STDIN);
$db ??= dirname(__DIR__) . '/var/lab/brain.sqlite';
@mkdir(dirname($db), 0777, true);
$m = RitaMemory::open($db);
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: null);
$s = new RitaStage($m);
$json = fn(?string $x) => is_array($v = json_decode((string)$x, true)) ? $v : throw new InvalidArgumentException('нужен JSON');
try {
    $out = match ($cmd) {
        'context' => $s->context((string)$arg),
        'domains' => $s->domains(),
        'put-concept' => $s->putConcept($json($arg)),
        'put-rule' => $s->putRule($json($arg)),
        'regenus' => $s->regenus((int)($json($arg)['id'] ?? 0), (string)($json($arg)['genus'] ?? '')),
        'reject' => $s->reject((array)($json($arg)['ids'] ?? []), (string)($json($arg)['why'] ?? '')),
        'review' => $s->review(),
        'transfer' => $s->transfer($arg !== null && trim($arg) !== '' ? array_map('intval', explode(',', $arg)) : []),
        default => $s->summary(),
    };
    echo json_encode(['ok' => true, 'result' => $out], JSON_UNESCAPED_UNICODE), "\n";
} catch (Throwable $e) {
    echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE), "\n";
    exit(1);
}
