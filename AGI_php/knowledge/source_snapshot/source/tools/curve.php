<?php
declare(strict_types=1);

/**
 * Кривая обучения (D-591n): серия снимков памяти + один и тот же стенд на каждом → видно, какой пакет что дал.
 *
 *   php Rita/tools/curve.php --make=step-1        — снять снимок текущей памяти в Rita/var/bench/snapshots/step-1.sqlite
 *   php Rita/tools/curve.php                      — прогнать стенд по всем снимкам по порядку имён
 *   php Rita/tools/curve.php --extra=Rita/bench/synth.json --json
 *
 * Снимок — обычная копия brain.sqlite: снимается до пакета правок. Строка кривой пишется в Rita/var/bench/curve.jsonl.
 * Прогон идёт на копиях (bench.php), рабочая память не меняется; сеть выключена.
 */

putenv('RITA_AUTOSYNC=off');
putenv('RITA_NET=off');
$root = dirname(__DIR__, 2);
chdir($root);

$opt = ['dir' => 'Rita/var/bench/snapshots', 'json' => false, 'extra' => [], 'make' => null];
foreach (array_slice($argv, 1) as $a) {
    if ($a === '--json') $opt['json'] = true;
    elseif (str_starts_with($a, '--dir=')) $opt['dir'] = substr($a, 6);
    elseif (str_starts_with($a, '--extra=')) $opt['extra'][] = substr($a, 8);
    elseif (str_starts_with($a, '--make=')) $opt['make'] = substr($a, 7);
}

if ($opt['make'] !== null) {
    if (!is_dir($opt['dir'])) mkdir($opt['dir'], 0775, true);
    $name = preg_replace('~[^a-zA-Z0-9_.-]+~', '-', (string)$opt['make']);
    $dst = rtrim($opt['dir'], '/') . '/' . $name . '.sqlite';
    if (!copy('Rita/var/brain.sqlite', $dst)) { fwrite(STDERR, "не сняла снимок\n"); exit(2); }
    echo "снимок: {$dst}\n";
    exit(0);
}

$files = glob(rtrim($opt['dir'], '/') . '/*.sqlite') ?: [];
sort($files, SORT_STRING);
if (!$files) {
    fwrite(STDERR, "нет снимков в {$opt['dir']}: снимите php Rita/tools/curve.php --make=<имя>\n");
    exit(2);
}

$extra = '';
foreach ($opt['extra'] as $e) $extra .= ' --extra=' . escapeshellarg($e);
$rows = [];
$prev = null;
foreach ($files as $f) {
    $cmd = 'php Rita/tools/bench.php --db=' . escapeshellarg($f) . ' --json' . $extra;
    $out = shell_exec($cmd . ' 2>/dev/null');
    $r = json_decode((string)$out, true);
    if (!is_array($r)) { $rows[] = ['point' => basename($f, '.sqlite'), 'error' => 'стенд не ответил']; continue; }
    $row = ['point' => basename($f, '.sqlite'), 'kb' => $r['kb'] ?? '', 'seconds' => $r['seconds'] ?? null];
    foreach (['own', 'held', 'hidden', 'canary'] as $s) $row[$s] = $r['splits'][$s]['pct'] ?? null;
    $total = [0, 0];
    foreach (['own', 'held', 'hidden', 'canary'] as $s) { $total[0] += $r['splits'][$s]['ok'] ?? 0; $total[1] += $r['splits'][$s]['total'] ?? 0; }
    $row['total'] = $total[1] ? round(100 * $total[0] / $total[1], 1) : null;
    $row['delta'] = ($prev !== null && $row['total'] !== null && $prev['total'] !== null) ? round($row['total'] - $prev['total'], 1) : null;
    $rows[] = $row;
    $prev = $row;
}

if ($opt['json']) {
    echo json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
} else {
    printf("%-18s %8s %8s %8s %8s %8s %7s\n", 'снимок', 'свои', 'отлож', 'скрыт', 'ловушки', 'итого', 'Δ');
    foreach ($rows as $r) {
        if (isset($r['error'])) { printf("%-18s %s\n", $r['point'], $r['error']); continue; }
        $f = static fn($v) => $v === null ? '—' : $v . '%';
        printf("%-18s %8s %8s %8s %8s %8s %7s\n", mb_substr($r['point'], 0, 18), $f($r['own']), $f($r['held']), $f($r['hidden']), $f($r['canary']), $f($r['total']), $r['delta'] === null ? '—' : ($r['delta'] > 0 ? '+' : '') . $r['delta']);
    }
}
if (!is_dir('Rita/var/bench')) mkdir('Rita/var/bench', 0775, true);
file_put_contents('Rita/var/bench/curve.jsonl', json_encode(['at' => gmdate('c'), 'rows' => $rows], JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND);
