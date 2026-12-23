<?php
declare(strict_types=1);

/** Мерило смыслового разбора: php Rita/tools/sense-eval.php [--part=dev|exam] [--show] (Rita/exam/sense-eval.json). */
require_once dirname(__DIR__) . '/brain/core/think/RitaThink.php';

$part = 'dev'; $show = in_array('--show', $argv, true);
foreach ($argv as $a) if (str_starts_with($a, '--part=')) $part = substr($a, 7);
$tmp = sys_get_temp_dir() . '/rita-sense-' . getmypid() . '.sqlite';
$mem = RitaMemory::open($tmp); putenv('RITA_AUTOSYNC=off'); $mem->deploy();
$trace = new RitaTrace(); $word = new RitaWord($mem, $trace); $world = new RitaWorld($mem, $trace);
$sentence = new RitaSentence($word, $mem, $trace, fn(string $l): bool => $word->senses($l) !== [] || $world->findByName($l, []) !== null);
$sense = new RitaReplySense($mem, $sentence);
$items = array_filter(json_decode((string)file_get_contents(dirname(__DIR__) . '/exam/sense-eval.json'), true)['items'], fn($i) => $i['part'] === $part);
$ok = 0; $marks = 0; $hit = 0;
foreach ($items as $it) {
    $r = $sense->read($it['q']); $a = $r['acts'][$r['main']]; $bad = [];
    foreach (['kind', 'form', 'topic', 'neg', 'cond', 'ref'] as $k) if (array_key_exists($k, $it)) { $marks++; if ($a[$k] === $it[$k]) $hit++; else $bad[] = "{$k}: " . json_encode($a[$k], JSON_UNESCAPED_UNICODE) . ' вместо ' . json_encode($it[$k], JSON_UNESCAPED_UNICODE); }
    if ($bad === []) $ok++; elseif ($show) echo "✗ {$it['q']}\n    " . implode('; ', $bad) . "\n";
}
@unlink($tmp);
printf("Смысловой разбор (%s): реплик верно %d из %d, признаков %d из %d\n", $part, $ok, count($items), $hit, $marks);
