<?php
declare(strict_types=1);

/**
 * Вывод и открытие правил Риты (D-227l): находит закономерности в картине мира (discover), выводит следствия по
 * правилам человека и выученным (run), печатает итог и примеры с доказательством.
 *
 *   php Rita/tools/rita-infer.php [--db=Rita/var/lab/brain.sqlite] [--discover] [--examples=10]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';

$db = null; $ex = 10;
foreach ($argv as $a) { if (str_starts_with($a, '--db=')) $db = substr($a, 5); if (str_starts_with($a, '--examples=')) $ex = (int)substr($a, 11); }
$root = dirname(__DIR__);
$m = RitaMemory::open($db ?? $root . '/var/lab/brain.sqlite');
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: dirname($db ?? $root . '/var/lab/brain.sqlite') . '/memory');
$t = new RitaTrace(); $w = new RitaWorld($m, $t); $word = new RitaWord($m); $b = new RitaBranch($m, $t);
$sp = new RitaSpeak($word, $w, $b, $m, $t);
$name = function (string $id) use ($w, $sp) { if ($w->concept($id) === null) return $id; try { return $sp->phrase($id, 'nom'); } catch (Throwable) { return $id; } };
$I = new RitaInfer($m, $w);
if (in_array('--discover', $argv, true)) {
    $d = $I->discover();
    printf("Найдено закономерностей: %d (выучено %d, кандидатов %d)\n", count($d), count(array_filter($d, fn($x) => $x['status'] === 'learned')), count(array_filter($d, fn($x) => $x['status'] === 'candidate')));
    foreach (array_slice($d, 0, 15) as $x) printf("  %-9s %3d/%-4d %s\n", $x['status'], $x['support'], $x['total'], $x['rule']);
}
$r = $I->run();
printf("Вывод: правил %d, выведено %d (по правилам человека), предположений %d (по найденным Ритой)\n", $r['rules'], $r['derived'], $r['hypothesis']);
foreach ($r['by_rule'] as $id => $n) printf("  %-22s %d\n", $id, $n);
foreach ($m->rows('SELECT subj, rel, obj, status, rule FROM rita_derived ORDER BY RANDOM() LIMIT ' . (int)$ex) as $x)
    printf("  [%s] %s %s %s  (правило %s)\n", $x['status'], $name((string)$x['subj']), $x['rel'], $name((string)$x['obj']), $x['rule']);
