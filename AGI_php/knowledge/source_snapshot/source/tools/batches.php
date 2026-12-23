<?php
declare(strict_types=1);

/**
 * Паспорт партий данных (D-591n): что загружено, откуда, под какой лицензией, сколько строк и что отброшено.
 *
 *   php Rita/tools/batches.php --register          — описать все SQL-файлы Rita/kb (с подпапками) в Rita/var/bench/batches.json
 *   php Rita/tools/batches.php --report            — состав картины мира по источникам и лицензиям
 *   php Rita/tools/batches.php --report --json
 *
 * Лицензии — данные (99-bench.sql, rita_batch_license): префикс источника → разрешение. 'forbidden' и CC-BY-SA
 * помечаются: по правилу владельца производные таких источников в постоянную память не переносятся.
 */

putenv('RITA_AUTOSYNC=off');
putenv('RITA_NET=off');
$root = dirname(__DIR__, 2);
chdir($root);
require 'Rita/brain/infra/RitaMemory.php';

$json = in_array('--json', array_slice($argv, 1), true);
$doRegister = in_array('--register', array_slice($argv, 1), true);
$doReport = in_array('--report', array_slice($argv, 1), true) || !$doRegister;

$mem = RitaMemory::open(':memory:');
$mem->pdo->exec((string)file_get_contents('Rita/kb/99-bench.sql'));
$rules = $mem->rows('SELECT prefix, license, note FROM rita_batch_license ORDER BY length(prefix) DESC');

$license = static function (string $source) use ($rules): array {
    foreach ($rules as $r) if ($r['prefix'] !== '' && str_starts_with($source, (string)$r['prefix'])) return [$r['license'], (string)$r['prefix']];
    return ['unknown', ''];
};

if ($doRegister) {
    $files = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('Rita/kb', FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        if (!$f->isFile() || $f->getExtension() !== 'sql') continue;
        $files[] = str_replace('\\', '/', $f->getPathname());
    }
    sort($files);
    $batches = [];
    foreach ($files as $path) {
        $text = (string)file_get_contents($path);
        preg_match_all("~source\\s*=\\s*'([^']+)'~u", $text, $m);
        $sources = array_values(array_unique($m[1] ?? []));
        $lic = [];
        foreach ($sources as $s) { [$l, $p] = $license($s); $lic[$l] = ($lic[$l] ?? 0) + 1; }
        $batches[] = [
            'file' => $path,
            'sha1' => sha1($text),
            'bytes' => strlen($text),
            'rows' => preg_match_all('~\)\\s*,\\s*\\(~u', $text) + (preg_match_all('~\\b(?:INSERT|REPLACE)\\b~iu', $text) ? 1 : 0),
            'sources' => array_slice($sources, 0, 8),
            'licenses' => $lic,
            'forbidden' => array_key_exists('forbidden', $lic) || array_key_exists('CC-BY-SA', $lic),
        ];
    }
    if (!is_dir('Rita/var/bench')) mkdir('Rita/var/bench', 0775, true);
    $out = ['at' => gmdate('c'), 'files' => count($batches), 'bytes' => array_sum(array_column($batches, 'bytes')),
        'batches' => $batches];
    file_put_contents('Rita/var/bench/batches.json', json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n");
    if ($json) { echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; }
    else {
        printf("партий: %d, байт: %d → Rita/var/bench/batches.json\n", $out['files'], $out['bytes']);
        foreach ($batches as $b) if ($b['forbidden']) printf("  ⚠ %s — лицензия с обязательством делиться\n", $b['file']);
    }
}

if ($doReport) {
    // Состав — по факту загруженного, а не по паспорту: что действительно в памяти.
    $db = is_file('Rita/var/brain.sqlite') ? 'Rita/var/brain.sqlite' : null;
    if ($db === null) { fwrite(STDERR, "нет Rita/var/brain.sqlite\n"); exit(2); }
    $tmp = sys_get_temp_dir() . '/rita-batches-' . getmypid() . '.sqlite';
    copy($db, $tmp);
    $m = RitaMemory::open($tmp);
    $byPrefix = [];
    foreach ($m->rows("SELECT source, COUNT(*) c FROM rita_concept GROUP BY source") as $r) {
        $s = (string)$r['source'];
        $p = str_contains($s, '/') ? substr($s, 0, strpos($s, '/') + 1) : $s;
        $byPrefix[$p] = ($byPrefix[$p] ?? 0) + (int)$r['c'];
    }
    arsort($byPrefix);
    $total = array_sum($byPrefix);
    $report = ['at' => gmdate('c'), 'concepts' => $total, 'by_source' => $byPrefix, 'licenses' => []];
    $bad = [];
    foreach ($byPrefix as $p => $c) {
        [$l] = $license($p);
        $report['licenses'][$l] = ($report['licenses'][$l] ?? 0) + $c;
        if ($l === 'forbidden' || $l === 'CC-BY-SA') $bad[] = sprintf('%s (%d понятий)', $p, $c);
    }
    @unlink($tmp);
    if ($json) echo json_encode($report, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
    else {
        printf("понятий: %d, источников: %d\n", $total, count($byPrefix));
        $i = 0;
        foreach ($byPrefix as $p => $c) { if ($i++ >= 15) break; printf("  %-28s %6d %5.1f %%\n", mb_substr($p, 0, 28), $c, 100 * $c / max(1, $total)); }
        foreach ($report['licenses'] as $l => $c) printf("  лицензия %-10s %6d\n", $l, $c);
        foreach ($bad as $b) printf("  ⚠ %s — источник с обязательством делиться: в постоянную память не переносить\n", $b);
    }
}
