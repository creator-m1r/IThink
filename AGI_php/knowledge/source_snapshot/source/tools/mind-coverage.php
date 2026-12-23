<?php
declare(strict_types=1);

/**
 * Карта покрытия мышления (Rita/docs/25-MIND.md, раздел 7): для каждого понятия картины мира — что о нём может сказать
 * Рита своими модулями: суть, место в мире, строение до неделимого, происхождение, слабые места, линии размышления.
 * Так видно, где она «в ступоре», и куда добавлять знание в первую очередь.
 *
 *   php Rita/tools/mind-coverage.php                 — сводка по сферам и самые бедные понятия
 *   php Rita/tools/mind-coverage.php --json          — всё построчно
 *   php Rita/tools/mind-coverage.php --gaps=decomp   — понятия без строения (decomp, origin, weak, essence, lines)
 *   --db=<путь SQLite>; RITA_MEMORY_DIR — папка выученного
 */

require_once dirname(__DIR__) . '/brain/core/think/RitaThink.php';

$opt = ['json' => false, 'gaps' => null, 'db' => null, 'limit' => 25];
foreach (array_slice($argv, 1) as $a) {
    if ($a === '--json') $opt['json'] = true;
    elseif (str_starts_with($a, '--gaps=')) $opt['gaps'] = substr($a, 7);
    elseif (str_starts_with($a, '--db=')) $opt['db'] = substr($a, 5);
    elseif (str_starts_with($a, '--limit=')) $opt['limit'] = (int)substr($a, 8);
}
$mem = RitaMemory::open($opt['db']);
$mem->deploy(null, getenv('RITA_MEMORY_DIR') ?: null);
$trace = new RitaTrace();
$world = new RitaWorld($mem, $trace);
$rings = new RitaRings($mem, $trace);
$dec = new RitaDecompose($mem, $world, $trace);
$lin = new RitaLineage($mem, $world, $trace);
$weak = new RitaWeakness($mem, $world, $trace);
$reflect = new RitaReflect($mem, $world, $rings, $trace);

$rows = [];
foreach ($mem->rows("SELECT id FROM rita_concept WHERE class = 'object' AND status IN ('kb', 'confirmed') ORDER BY id") as $r) {
    $c = (string)$r['id'];
    $pl = $world->place($c);
    $d = $dec->run($c, 40);
    $l = $lin->run($c, 1000);
    $lines = array_filter($reflect->run($c, [], 20, 2, 0), fn($x) => isset($x['values']['line']));
    $ess = array_filter($world->essence($c), fn($e) => $e['kind'] === 'essential' && $e['concept'] === $c) !== [];
    $row = [
        'concept' => $c, 'sphere' => $pl['spheres'][0] ?? '—',
        'essence' => $ess,
        'decomp' => $d['steps'] === [] ? 0 : ($d['indivisible'] !== [] ? 2 : 1),   // 2 — до неделимого
        'origin' => count($l['chain']),
        'weak' => count($weak->run($c)),
        'lines' => count($lines),
    ];
    // Балл — сколько модулей могут ответить: по одному за суть, строение, происхождение, слабость, ≥ 3 линии мысли.
    $row['score'] = (int)$row['essence'] + ($row['decomp'] > 0 ? 1 : 0) + ($row['origin'] > 1 ? 1 : 0) + ($row['weak'] > 0 ? 1 : 0) + ($row['lines'] >= 3 ? 1 : 0);
    $rows[] = $row;
}

if ($opt['json']) { echo json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
if ($opt['gaps'] !== null) {
    $k = $opt['gaps'];
    foreach ($rows as $row) if (empty($row[$k]) || ($k === 'origin' && $row[$k] <= 1) || ($k === 'lines' && $row[$k] < 3)) echo $row['concept'], "\t", $row['sphere'], "\n";
    exit(0);
}

$n = count($rows);
$pct = fn(int $x) => $n === 0 ? '0' : (string)intdiv($x * 100, $n);
$cnt = fn(callable $f) => count(array_filter($rows, $f));
echo "Покрытие мышления: понятий {$n}\n";
echo '  суть            ', $pct($cnt(fn($r) => $r['essence'])), " %\n";
echo '  строение        ', $pct($cnt(fn($r) => $r['decomp'] > 0)), ' % (до неделимого — ', $pct($cnt(fn($r) => $r['decomp'] === 2)), " %)\n";
echo '  происхождение   ', $pct($cnt(fn($r) => $r['origin'] > 1)), " %\n";
echo '  слабые места    ', $pct($cnt(fn($r) => $r['weak'] > 0)), " %\n";
echo '  ≥ 3 линий мысли ', $pct($cnt(fn($r) => $r['lines'] >= 3)), " %\n";
$by = [];
foreach ($rows as $r) { $by[$r['sphere']][] = $r['score']; }
echo "По сферам (средний балл из 5):\n";
foreach ($by as $s => $v) printf("  %-22s %3d понятий  %.1f\n", $s, count($v), array_sum($v) / count($v));
usort($rows, fn($a, $b) => [$a['score'], $a['concept']] <=> [$b['score'], $b['concept']]);
echo "Самые бедные:\n";
foreach (array_slice($rows, 0, $opt['limit']) as $r) echo "  {$r['concept']} — балл {$r['score']}\n";
