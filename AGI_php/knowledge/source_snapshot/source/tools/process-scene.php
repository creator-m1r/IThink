<?php
declare(strict_types=1);
/**
 * Процесс из слоёв смысла (Rita/docs/59-DYNAMICS.md, раздел 6): текст → системы, сущности, действия, пространство, время,
 * среда, процесс мира и его исход. Память — rita_pscene, rita_pscene_part (фрагменты по слоям).
 *   php Rita/tools/process-scene.php "Тягач тянет застрявшую машину тросом." [--env=exec:moon_surface] [--set=tool.F_break:50000] [--json]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
$opt = []; $args = [];
foreach (array_slice($argv, 1) as $a) { if (preg_match('/^--([a-z_]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true; else $args[] = $a; }
$m = RitaMemory::open((string)($opt['db'] ?? sys_get_temp_dir() . '/rita-process-scene.sqlite'));
$m->deploy(null, sys_get_temp_dir() . '/rita-process-scene-memory');
$set = [];
foreach (array_filter(explode(',', (string)($opt['set'] ?? ''))) as $x) { $p = strrpos($x, ':'); if ($p !== false) $set[substr($x, 0, $p)] = (float)substr($x, $p + 1); }
$ps = new RitaProcessScene($m);
$sc = $ps->build(implode(' ', $args), isset($opt['env']) ? (string)$opt['env'] : null, $set);
echo isset($opt['json']) ? json_encode($sc, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n" : $ps->narrate($sc) . "\n";
