<?php
declare(strict_types=1);

/**
 * Связность правил восприятия (RitaSyntax): доля несвязанных слов на корпусе эталонов понимания и частые окружения
 * несвязанного — каких строк rita_syntax_rule не хватает.
 *
 *   php Rita/tools/syntax-coverage.php [путь.sqlite]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
$m = RitaMemory::open($argv[1] ?? sys_get_temp_dir() . '/rita-syntax-coverage.sqlite'); $m->deploy(null, getenv('RITA_MEMORY_DIR') ?: sys_get_temp_dir() . '/rita-syntax-coverage-memory');
$w = new RitaWord($m); $W = new RitaWorld($m, new RitaTrace());
$p = new RitaSentence($w, $m, new RitaTrace(), fn($l) => $w->senses($l) !== [] || $W->findByName($l, []) !== null || $W->hasHead($l));
$texts = [];
foreach (['understand-eval', 'understand-holdout'] as $f) foreach (json_decode(file_get_contents(dirname(__DIR__) . "/tests/fixtures/$f.json"), true)['items'] as $it) foreach (preg_split('/(?<=[.!?])\s+/u', $it['text']) as $s) $texts[] = $s;
foreach (json_decode(file_get_contents(dirname(__DIR__) . '/tests/fixtures/comprehend-bench.json'), true)['items'] as $it) foreach (preg_split('/(?<=[.!?])\s+/u', $it['text']) as $s) $texts[] = $s;
$all = 0; $loose = 0; $pat = [];
foreach ($texts as $s) {
  $t = $p->understand((new RitaPerceive())->units($s))['tree'];
  foreach ($t['words'] as $x) { if ($x['pos'] === 'PUNCT') continue; $all++; }
  foreach ($t['loose'] as $i) { $loose++; $x = $t['words'][$i]; $prev = $t['words'][$i-1]['pos'] ?? '^'; $next = $t['words'][$i+1]['pos'] ?? '$'; $k = "{$prev} [{$x['pos']}] {$next}"; $pat[$k][] = $x['word'] . ' ← ' . mb_substr($s, 0, 60); }
}
printf("предложений %d, слов %d, несвязанных %d (%.1f%%)\n", count($texts), $all, $loose, 100*$loose/$all);
uasort($pat, fn($a,$b)=>count($b)<=>count($a));
foreach (array_slice($pat, 0, 12, true) as $k => $v) printf("%3d  %s   напр. %s\n", count($v), $k, $v[0]);
