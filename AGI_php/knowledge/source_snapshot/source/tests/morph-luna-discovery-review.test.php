<?php
declare(strict_types=1);

require_once __DIR__ . '/../tools/graph/morph-luna-discovery.php';

$dir = sys_get_temp_dir() . '/graph-review-discovery-' . getmypid() . '-' . bin2hex(random_bytes(4));
if (!mkdir($dir, 0775, true)) throw new RuntimeException('fixture directory');
$discovery = $dir . '/discovery.txt';
$heldout = $dir . '/heldout.txt';
$out = $dir . '/discovery.sqlite';
try {
    file_put_contents($discovery, "walking talking walked talked cat car\n");
    file_put_contents($heldout, "ending notending chalk carpool\n");
    $report = mldRun($discovery, $heldout, $out);
    if (($report['evidence'] ?? '') !== 'candidate_only' || ($report['discovery_words'] ?? 0) !== 6
        || ($report['heldout_words'] ?? 0) !== 4) {
        throw new RuntimeException('discovery fixture counts/status mismatch');
    }
    $db = new PDO('sqlite:' . $out);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $rows = $db->query('SELECT method,pattern,discovery_metric,heldout_support,source_split,status FROM ml_discovered_rule')->fetchAll();
    if ($rows === []) throw new RuntimeException('discovery produced no synthetic rules');
    foreach ($rows as $row) {
        if ($row['source_split'] !== 'discovery' || $row['status'] !== 'candidate') {
            throw new RuntimeException('discovery promoted a synthetic rule');
        }
    }
    $suffix = array_values(array_filter($rows, static fn(array $r): bool =>
        $r['method'] === 'paradigm_suffix' && $r['pattern'] === 'ing'));
    if ($suffix === [] || (float)$suffix[0]['discovery_metric'] < 2 || (int)$suffix[0]['heldout_support'] !== 2) {
        throw new RuntimeException('suffix support boundary mismatch');
    }
    $entropy = array_values(array_filter($rows, static fn(array $r): bool =>
        $r['method'] === 'continuation_entropy' && $r['pattern'] === 'ca'));
    if ($entropy === [] || (float)$entropy[0]['discovery_metric'] <= 0 || (int)$entropy[0]['heldout_support'] !== 1) {
        throw new RuntimeException('entropy-prefix support boundary mismatch');
    }
    $ngram = array_values(array_filter($rows, static fn(array $r): bool =>
        $r['method'] === 'frequency_ngram' && $r['pattern'] === 'alk'));
    if ($ngram === [] || (int)$ngram[0]['heldout_support'] !== 1) {
        throw new RuntimeException('ngram contains support boundary mismatch');
    }
    echo "morph-luna discovery review: ok (", count($rows), " candidate rules)\n";
} finally {
    if (is_dir($dir)) {
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($it as $entry) $entry->isDir() ? rmdir($entry->getPathname()) : unlink($entry->getPathname());
        rmdir($dir);
    }
}
