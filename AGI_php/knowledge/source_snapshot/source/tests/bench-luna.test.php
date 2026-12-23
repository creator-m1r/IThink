<?php
declare(strict_types=1);

$root = dirname(__DIR__, 2);
$script = $root . '/Rita/tools/graph/bench-luna.php';
$fixtureBuilder = __DIR__ . '/graph-review-fixture.php';
if (!is_file($script)) {
    fwrite(STDERR, "bench-luna отсутствует\n");
    exit(1);
}
require_once $fixtureBuilder;
$dir = sys_get_temp_dir() . '/graph-review-bench-' . getmypid() . '-' . bin2hex(random_bytes(4));
mkdir($dir, 0775, true);
try {
    $fixture = graphReviewFixture($dir);
    $pipes = [];
    $process = proc_open([PHP_BINARY, $script, '--db=' . $fixture['model'], '--rules=' . $fixture['rules'],
        '--limit=2', '--repeat=1', '--json'], [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']], $pipes, $root);
    if (!is_resource($process)) throw new RuntimeException('bench fixture process failed');
    fclose($pipes[0]);
    $out = stream_get_contents($pipes[1]);
    $err = stream_get_contents($pipes[2]);
    fclose($pipes[1]); fclose($pipes[2]);
    $status = proc_close($process);
    $data = json_decode((string)$out, true);
    if ($status !== 0 || !is_array($data) || ($data['bench'] ?? '') !== 'bench-luna') {
        throw new RuntimeException("bench-luna не вернул JSON-отчёт: {$err}");
    }
    foreach (['tokenization', 'cache'] as $name) {
        if (!isset($data['metrics'][$name]['cold_seconds'])) {
            throw new RuntimeException("нет метрики {$name}");
        }
    }
    echo "ok\n";
} finally {
    if (is_dir($dir)) {
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($it as $entry) $entry->isDir() ? rmdir($entry->getPathname()) : unlink($entry->getPathname());
        rmdir($dir);
    }
}
