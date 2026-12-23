<?php
declare(strict_types=1);

/**
 * Единый стенд обучения Риты (D-591n): задачи → один прогон → один отчёт.
 *
 *   php Rita/tools/bench.php                        — все задачи на копии текущей памяти
 *   php Rita/tools/bench.php --split=held,hidden    — только отложенные и скрытые
 *   php Rita/tools/bench.php --kind=law --limit=10  — по виду, с ограничением
 *   php Rita/tools/bench.php --db=<база.sqlite>     — на снимке (кривая обучения, tools/curve.php)
 *   php Rita/tools/bench.php --extra=Rita/bench/synth.json
 *   php Rita/tools/bench.php --json --save          — машинный отчёт и строка в Rita/var/bench/runs.jsonl
 *
 * Стенд ничего не правит в памяти: работает на копии во временном каталоге, сеть выключена (RITA_NET=off),
 * выгрузка выученного выключена (RITA_AUTOSYNC=off). Задачи — данные (rita_bench_task, 99-bench.sql), не код.
 */

putenv('RITA_AUTOSYNC=off');
putenv('RITA_NET=off');
$root = dirname(__DIR__, 2);
chdir($root);
putenv('RITA_ROOT=' . $root);
require 'Rita/brain/core/think/RitaThink.php';

$opt = [
    'db' => null, 'split' => 'own,held,hidden,canary', 'kind' => null, 'limit' => 0,
    'json' => false, 'save' => false, 'quiet' => false, 'verbose' => false, 'extra' => [],
];
$textArgs = [];
foreach (array_slice($argv, 1) as $a) {
    if ($a === '--json') $opt['json'] = true;
    elseif ($a === '--save') $opt['save'] = true;
    elseif ($a === '--quiet') $opt['quiet'] = true;
    elseif ($a === '--verbose') $opt['verbose'] = true;
    elseif (str_starts_with($a, '--db=')) $opt['db'] = substr($a, 5);
    elseif (str_starts_with($a, '--split=')) $opt['split'] = substr($a, 8);
    elseif (str_starts_with($a, '--kind=')) $opt['kind'] = substr($a, 7);
    elseif (str_starts_with($a, '--limit=')) $opt['limit'] = (int)substr($a, 8);
    elseif (str_starts_with($a, '--extra=')) $opt['extra'][] = substr($a, 8);
    elseif (str_starts_with($a, '--run=')) $runId = substr($a, 6);
    else $textArgs[] = $a;
}

/** Отпечаток данных обучения: имя, размер и время правки SQL базы. Дёшево и достаточно для «на чём считали». */
function benchKbHash(): string
{
    $parts = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('Rita/kb', FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        if (!$f->isFile() || $f->getExtension() !== 'sql') continue;
        $parts[] = str_replace('Rita/kb/', '', $f->getPathname()) . ':' . $f->getSize() . ':' . $f->getMTime();
    }
    sort($parts);
    return substr(sha1(implode("\n", $parts)), 0, 12);
}

/** Число из ответа Риты с допуском: задачи из формул (круг, скорость) округляются по-разному — сверяем значение. */
function benchNumberClose(string $reply, float $want, float $tol): bool
{
    $norm = str_replace([' ', "\u{00A0}"], '', str_replace('−', '-', $reply));
    if (!preg_match_all('~-?\d+(?:[.,]\d+)?~u', $norm, $m)) return false;
    $limit = $tol * max(1.0, abs($want));
    foreach ($m[0] as $s) if (abs((float)str_replace(',', '.', $s) - $want) <= $limit) return true;
    return false;
}

// Память: копия (по умолчанию текущей), чтобы прогон не оставлял следов в рабочей базе.
$source = $opt['db'] ?? 'Rita/var/brain.sqlite';
if (!is_file($source)) { fwrite(STDERR, "нет базы: {$source}\n"); exit(2); }
$tmp = sys_get_temp_dir() . '/rita-bench-' . getmypid() . '-' . bin2hex(random_bytes(3)) . '.sqlite';
if (!copy($source, $tmp)) { fwrite(STDERR, "не скопировала базу\n"); exit(2); }
$mem = RitaMemory::open($tmp);
$mem->pdo->exec((string)file_get_contents('Rita/kb/99-bench.sql'));   // несколько операторов: exec, не prepare
$think = new RitaThink($mem);

$splits = array_values(array_filter(array_map('trim', explode(',', (string)$opt['split'])), static fn($s) => $s !== ''));
$where = 'split IN (' . implode(',', array_fill(0, count($splits), '?')) . ')';
$args = $splits;
$sql = "SELECT id, kind, split, turns, expect, note FROM rita_bench_task WHERE {$where}";
if ($opt['kind'] !== null) { $sql .= ' AND kind = ?'; $args[] = $opt['kind']; }
$sql .= ' ORDER BY split, kind, id';
$tasks = $mem->rows($sql, $args);

foreach ($opt['extra'] as $file) {
    foreach ((array)json_decode((string)@file_get_contents($file), true) as $t) {
        if (!is_array($t) || !isset($t['id'], $t['turns'], $t['expect'])) continue;
        $split = (string)($t['split'] ?? 'hidden');
        if (!in_array($split, $splits, true)) continue;
        if ($opt['kind'] !== null && (string)($t['kind'] ?? '') !== $opt['kind']) continue;
        $tasks[] = [
            'id' => (string)$t['id'], 'kind' => (string)($t['kind'] ?? 'general'), 'split' => $split,
            'turns' => is_string($t['turns']) ? $t['turns'] : json_encode($t['turns'], JSON_UNESCAPED_UNICODE),
            'expect' => (string)$t['expect'], 'note' => (string)($t['note'] ?? ''),
            'source' => (string)($t['source'] ?? 'file'),
            'value' => isset($t['value']) ? (float)$t['value'] : null, 'tol' => (float)($t['tol'] ?? 0.01),
        ];
    }
}
if ($opt['limit'] > 0) $tasks = array_slice($tasks, 0, $opt['limit']);

$runId = $runId ?? 'bench-' . gmdate('Ymd-His') . '-' . getmypid();
$kb = benchKbHash();
$t0 = hrtime(true);
$res = ['own' => [0, 0], 'held' => [0, 0], 'hidden' => [0, 0], 'canary' => [0, 0]];
$kinds = [];
$fails = [];
foreach ($tasks as $i => $t) {
    $session = $runId . '-' . ($i + 1);
    $reply = '';
    $err = null;
    try {
        foreach ((array)json_decode((string)$t['turns'], true) as $line) {
            $r = $think->think($session, (string)$line);
            $reply = (string)($r['reply'] ?? '');
        }
    } catch (Throwable $e) {
        $err = $e->getMessage();
    }
    $ok = $err === null && ($t['value'] ?? null) !== null
        ? benchNumberClose((string)$reply, (float)$t['value'], (float)($t['tol'] ?? 0.01))
        : ($err === null && @preg_match('~' . str_replace('~', '\~', (string)$t['expect']) . '~iu', $reply) === 1);
    $split = (string)$t['split'];
    $kind = (string)$t['kind'];
    $res[$split] = $res[$split] ?? [0, 0];
    $kinds[$kind] = $kinds[$kind] ?? [0, 0];
    $res[$split][1]++;
    if ($ok) $res[$split][0]++;
    $kinds[$kind][1]++;
    if ($ok) $kinds[$kind][0]++;
    if (!$ok) $fails[] = ['id' => $t['id'], 'split' => $split, 'kind' => $kind, 'reply' => mb_substr($reply, 0, 200), 'err' => $err];
}
$seconds = round((hrtime(true) - $t0) / 1e9, 2);

$pct = static fn(int $ok, int $all): ?float => $all > 0 ? round(100 * $ok / $all, 1) : null;
$report = [
    'run' => $runId, 'at' => gmdate('c'), 'kb' => $kb, 'db' => basename($source), 'seconds' => $seconds,
    'splits' => [], 'kinds' => [], 'failures' => $fails,
];
foreach ($res as $s => [$ok, $all]) $report['splits'][$s] = ['ok' => $ok, 'total' => $all, 'pct' => $pct($ok, $all)];
foreach ($kinds as $k => [$ok, $all]) $report['kinds'][$k] = ['ok' => $ok, 'total' => $all, 'pct' => $pct($ok, $all)];

if ($opt['json']) {
    echo json_encode($report, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
} else {
    printf("прогон %s · база %s · данные %s · задач %d · %.2f с\n", $runId, basename($source), $kb, count($tasks), $seconds);
    $names = ['own' => 'свои', 'held' => 'отложенные', 'hidden' => 'скрытые', 'canary' => 'ловушки'];
    $tot = [0, 0];
    foreach ($res as $s => [$ok, $all]) {
        $tot[0] += $ok; $tot[1] += $all;
        printf("  %-12s %3d/%-3d %s\n", $names[$s], $ok, $all, $all ? $pct($ok, $all) . ' %' : '—');
    }
    printf("  %-12s %3d/%-3d %s\n", 'итого', $tot[0], $tot[1], $tot[1] ? $pct($tot[0], $tot[1]) . ' %' : '—');
    if ($opt['verbose']) {
        foreach ($kinds as $k => [$ok, $all]) printf("    %-14s %3d/%-3d %s\n", $k, $ok, $all, $pct($ok, $all) . ' %');
    }
    if ($fails) {
        echo "провалы:\n";
        foreach ($fails as $f) printf("  ✗ %s [%s] %s\n", $f['id'], $f['kind'], '«' . str_replace("\n", ' ', (string)($f['reply'] ?: ($f['err'] ?? ''))) . '»');
    }
}

if ($opt['save']) {
    $dir = 'Rita/var/bench';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    file_put_contents($dir . '/runs.jsonl', json_encode($report, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND);
}
@unlink($tmp);
