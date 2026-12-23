<?php
declare(strict_types=1);
require_once __DIR__ . '/morph-luna-interpreter.php';

function mlpcArgs(array $args): array
{
    $o = [];
    foreach ($args as $a) if (preg_match('/^--([\w-]+)=(.*)$/s', $a, $m)) $o[$m[1]] = $m[2];
    return $o;
}
function mlpcRun(string $dbPath, string $heldout, string $out): array
{
    $db = mliOpen($dbPath);
    $rows = $matches = $misses = 0;
    $details = [];
    foreach (file($heldout, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $item = json_decode($line, true);
        if (!is_array($item) || !is_array($item['input_ids'] ?? null) || !is_array($item['identity'] ?? null)) continue;
        $rows++;
        $got = mliReplay($db, $item['input_ids'], $item['identity']);
        $ok = $got['hit'] && $got['output_ids'] === ($item['expected_output_ids'] ?? null);
        if ($ok) $matches++; else $misses++;
        $details[] = ['id' => $item['id'] ?? $rows, 'matched' => $ok, 'route' => $got['route'], 'trace' => $got['trace'], 'miss' => $got['miss']];
    }
    $report = [
        'schema' => 'morph-luna/product-check/1', 'rows' => $rows, 'matches' => $matches,
        'misses' => $misses, 'coverage' => $rows === 0 ? null : $matches / $rows,
        'evidence' => 'held-out exact IDs only; no semantic equivalence claim', 'details' => $details,
    ];
    file_put_contents($out, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    return $report;
}
if (PHP_SAPI === 'cli' && realpath($argv[0] ?? '') === __FILE__) {
    try {
        $o = mlpcArgs(array_slice($argv, 1));
        if (empty($o['db']) || empty($o['heldout']) || empty($o['out'])) throw new RuntimeException('нужно --db --heldout --out');
        echo json_encode(mlpcRun($o['db'], $o['heldout'], $o['out']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), "\n";
    } catch (Throwable $e) { fwrite(STDERR, $e->getMessage() . "\n"); exit(1); }
}
