<?php
declare(strict_types=1);
/**
 * Измеряет только SQL replay/rule path. Не измеряет и не имитирует генерацию.
 */
require_once __DIR__ . '/morph-luna-interpreter.php';

function mlmRun(string $dbPath, string $heldout, string $out): array
{
    if (!is_file($heldout)) {
        $report = ['schema' => 'morph-luna/measure/1', 'status' => 'blocked', 'reason' => 'heldout_unavailable'];
        file_put_contents($out, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $report;
    }
    $items = [];
    foreach (file($heldout, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $item = json_decode($line, true);
        if (is_array($item) && is_array($item['input_ids'] ?? null) && is_array($item['identity'] ?? null)) $items[] = $item;
    }
    if ($items === []) return ['schema' => 'morph-luna/measure/1', 'status' => 'blocked', 'reason' => 'heldout_empty'];
    $coldStart = hrtime(true);
    $cold = 0;
    foreach ($items as $item) {
        $db = mliOpen($dbPath);
        mliReplay($db, $item['input_ids'], $item['identity']);
        $cold++;
        unset($db);
    }
    $coldNs = hrtime(true) - $coldStart;
    $db = mliOpen($dbPath);
    $warmStart = hrtime(true);
    $hits = 0;
    foreach ($items as $item) $hits += mliReplay($db, $item['input_ids'], $item['identity'])['hit'] ? 1 : 0;
    $warmNs = hrtime(true) - $warmStart;
    $report = [
        'schema' => 'morph-luna/measure/1', 'status' => 'measured',
        'cold' => ['operations' => $cold, 'ns' => $coldNs, 'ops_per_second' => $coldNs > 0 ? $cold * 1e9 / $coldNs : null],
        'warm' => ['operations' => count($items), 'hits' => $hits, 'ns' => $warmNs, 'ops_per_second' => $warmNs > 0 ? count($items) * 1e9 / $warmNs : null],
        'database_bytes' => is_file($dbPath) ? filesize($dbPath) : null,
        'peak_memory_bytes' => memory_get_peak_usage(true),
        'coverage' => count($items) > 0 ? $hits / count($items) : null,
        'unit' => 'SQL replay operations, not output tokens',
        'output_tokens_per_second' => 'not_measured',
    ];
    file_put_contents($out, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return $report;
}

if (PHP_SAPI === 'cli' && realpath($argv[0] ?? '') === __FILE__) {
    try {
        $o = [];
        foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([\w-]+)=(.*)$/s', $a, $m)) $o[$m[1]] = $m[2];
        if (empty($o['db']) || empty($o['heldout']) || empty($o['out'])) throw new RuntimeException('нужно --db --heldout --out');
        echo json_encode(mlmRun($o['db'], $o['heldout'], $o['out']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), "\n";
    } catch (Throwable $e) { fwrite(STDERR, $e->getMessage() . "\n"); exit(1); }
}
