<?php
declare(strict_types=1);
/**
 * Профиль мышления по запросам к памяти (D-292r): мышление должно работать одинаково быстро при любом объёме данных.
 * Прогоняет реплики (эталон понимания, вопросы проб, чтение лекции) и печатает запросы по общему времени; для каждого —
 * план SQLite: «SCAN» — запрос проходит таблицу целиком, его время растёт с объёмом картины мира (нужен индекс или кэш).
 *   php Rita/tools/sql-profile.php [--top=25] [--probes=200] [--json]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '2048M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
@mkdir(sys_get_temp_dir() . '/rita-sql-profile-mem', 0777, true);
$m = RitaMemory::open(sys_get_temp_dir() . '/rita-sql-profile.sqlite');
$m->deploy(null, sys_get_temp_dir() . '/rita-sql-profile-mem');
$t = new RitaThink($m, null);
$qs = array_column(json_decode((string)file_get_contents($root . '/tests/fixtures/comprehend-bench.json'), true)['items'], 'text');
// Вопросы проб — равномерно по всей картине мира.
$probes = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/kb/world'));
foreach ($it as $f) if (preg_match('/probes-[^\/]*\.json$/', (string)$f)) foreach ((array)json_decode((string)file_get_contents((string)$f), true) as $p) if (is_string($p['q'] ?? null)) $probes[] = $p['q'];
sort($probes);
$n = (int)($opt['probes'] ?? 200);
if ($probes !== [] && $n > 0) { $k = max(1, intdiv(count($probes), $n)); for ($i = 0; $i < count($probes) && count($qs) < 68 + $n; $i += $k) $qs[] = $probes[$i]; }
// Прогрев (индексы словаря, вектор), затем замер.
$t->think('warm', 'Что такое стол?', ['now' => '12:00']);
RitaMemory::$profile = [];
$t0 = microtime(true); $slow = [];
foreach ($qs as $i => $q) { $a = microtime(true); $t->think('p' . $i, $q, ['now' => '12:00']); $slow[$q] = microtime(true) - $a; }
$total = microtime(true) - $t0;
$te = new RitaTextEntities($m);
$a = microtime(true); $te->read(implode(' ', array_slice(RitaTextEntities::sentences((string)file_get_contents(dirname($root) . '/data/academy/math/06-evklid.txt')), 0, 60)));
$readT = microtime(true) - $a;
$prof = RitaMemory::$profile; RitaMemory::$profile = null;
uasort($prof, fn($x, $y) => $y[1] <=> $x[1]);
$sqlT = array_sum(array_column($prof, 1));
arsort($slow);
printf("реплик %d: %.0f мс в среднем, запросы к памяти — %.0f %% времени; чтение 60 предложений лекции — %.0f мс\n", count($qs), 1000 * $total / count($qs), 100 * $sqlT / max(1e-9, $total + $readT), 1000 * $readT);
echo "медленные реплики: " . implode('; ', array_map(fn($q, $s) => mb_substr($q, 0, 50) . ' — ' . round(1000 * $s) . ' мс', array_keys(array_slice($slow, 0, 5, true)), array_slice($slow, 0, 5, true))) . "\n\n";
$out = [];
foreach (array_slice($prof, 0, (int)($opt['top'] ?? 25), true) as $sql => [$cnt, $sec]) {
    $plan = '';
    try { $plan = implode(' | ', array_map(fn($r) => (string)end($r), $m->rows('EXPLAIN QUERY PLAN ' . preg_replace('/\?/', "'x'", $sql)))); } catch (Throwable) {}
    $scan = (bool)preg_match('/\bSCAN\b(?! CONSTANT)/', $plan);
    $out[] = compact('sql', 'cnt', 'sec', 'plan', 'scan');
    printf("%s %7.1f мс %6d раз  %s\n        %s\n", $scan ? 'SCAN' : '    ', 1000 * $sec, $cnt, mb_substr($sql, 0, 150), mb_substr($plan, 0, 150));
}
if (isset($opt['json'])) file_put_contents((string)$opt['json'], json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
