<?php
declare(strict_types=1);
/**
 * Вектор сущности и сходство (RitaVector, Rita/docs/51-ENTITY-MODEL.md, этапы 4–5).
 *   php Rita/tools/vector.php --vector=obj:erosion          — оси и значения
 *   php Rita/tools/vector.php --similar=obj:erosion [--top=10] — самые похожие с общими значениями по осям
 * База — --db (по умолчанию Rita/var/evidence/brain.sqlite; индекс векторов строится один раз и пересчитывается при смене памяти).
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '3072M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$db = (string)($opt['db'] ?? $root . '/var/evidence/brain.sqlite');
@mkdir(dirname($db), 0777, true);
$mem = RitaMemory::open($db);
$mem->deploy($root . '/kb', sys_get_temp_dir() . '/rita-vector-empty', $root . '/lex');
$v = new RitaVector($mem, new RitaWorld($mem, new RitaTrace()));
if (isset($opt['vector'])) { echo json_encode($v->vector((string)$opt['vector']), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
foreach (array_filter(explode(',', (string)($opt['similar'] ?? ''))) as $c) {
    echo "Похоже на {$c}:\n";
    foreach ($v->similar($c, (int)($opt['top'] ?? 0)) as $s)
        printf("  %.3f %s — %s\n", $s['sim'], $s['concept'], implode('; ', array_map(fn($k, $x) => $k . ': ' . implode(', ', $x), array_keys($s['axes']), $s['axes'])));
}
