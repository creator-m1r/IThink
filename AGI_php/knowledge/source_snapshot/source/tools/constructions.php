<?php
/**
 * Память конструкций Риты (D-639m): чтение книг шифром второго поколения — каждое слово на своём месте, граммема
 * хранится, только если её не выводят правила (падеж по роли, предлогу и управлению, согласование, лицо и число).
 * Логика — шифр Rita/learn/mind/ling-m-memory.cipher, данные — Rita/kb/99-ling-m-memory.sql.
 *
 *   php Rita/tools/constructions.php --read=Rita/var/books/tolstoy [--limit=500]  — прочитать книги в память
 *   php Rita/tools/constructions.php --top=15                                     — частые конструкции с примерами
 *   php Rita/tools/constructions.php --eval=Rita/var/books/tolstoy-test [--limit=200] — дословность и доля правил
 *   --db=<база> — память (по умолчанию Rita/var/learn/constructions.sqlite, временная память Риты, П-246:
 *                 создаётся копией развёрнутой базы Rita/var/ling-accept.sqlite).
 */
putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off');
$root = dirname(__DIR__, 2);
chdir($root);
$o = ['db' => "$root/Rita/var/learn/constructions.sqlite", 'read' => '', 'eval' => '', 'top' => 0, 'limit' => 0];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--(db|read|eval|top|limit)=(.*)$/', $a, $m)) $o[$m[1]] = $m[2];
if (!is_file($o['db'])) {
    $base = "$root/Rita/var/ling-accept.sqlite";
    if (!is_file($base)) passthru('php -d memory_limit=2G ' . escapeshellarg("$root/Rita/tools/ling-code.php") . ' "Проба." > /dev/null');
    @mkdir(dirname($o['db']), 0777, true);
    copy($base, $o['db']);
}
$c = "$root/Rita/learn/mind/ling-m-memory.cipher"; $php = "$root/Rita/var/code/cipher/mind_ling_m_memory.php";
if (!is_file($php) || filemtime($php) < filemtime($c)) exec('php ' . escapeshellarg("$root/Rita/tools/mind-build.php") . ' ' . escapeshellarg($c));
foreach (glob("$root/Rita/var/code/cipher/mind_ling_*.php") as $f) require_once $f;
$d = dbOpen($o['db']);
$d->exec(file_get_contents("$root/Rita/kb/99-ling-m-memory.sql"));

if ($o['read'] !== '') {
    $t = microtime(true);
    $r = lm2ReadBook($d, $o['read'], 'book', (int)$o['limit']);
    printf("прочитано предложений %d за %.0f с; конструкций в памяти %d; граммем выведено правилами %d из %d (%.1f%%)\n",
        $r['sentences'], microtime(true) - $t, $r['constructions'], $r['derived'], $r['derived'] + $r['explicit'],
        100 * $r['derived'] / max(1, $r['derived'] + $r['explicit']));
    $o['top'] = $o['top'] ?: 10;
}
if ((int)$o['top'] > 0) {
    foreach ($d->query('SELECT ckey, seen, example FROM rita_ling_m_construction ORDER BY seen DESC LIMIT ' . (int)$o['top']) as $row) {
        echo "\n{$row['seen']}× {$row['ckey']}\n   ", lm2Decode($d, $row['example']), "\n";
    }
}
if ($o['eval'] !== '') {
    $sent = [];
    foreach (glob(rtrim($o['eval'], '/') . '/*.txt') as $f) foreach (lm2Sentences(file_get_contents($f)) as $s) $sent[] = $s;
    if ((int)$o['limit'] > 0) $sent = array_slice($sent, 0, (int)$o['limit']);
    $norm = fn($x) => preg_replace('/\s+/u', ' ', trim(str_replace(['ё', 'Ё'], ['е', 'Е'], $x)));
    $ok = 0; $der = 0; $exp = 0;
    foreach ($sent as $s) { $e = lm2Encode($d, $s); $der += $e['derived']; $exp += $e['explicit']; if ($norm(lm2Decode($d, $e['cipher'])) === $norm($s)) $ok++; }
    $n = max(1, count($sent));
    printf("предложений %d: дословно %d (%.1f%%); граммем правилами %.1f%%\n", count($sent), $ok, 100 * $ok / $n, 100 * $der / max(1, $der + $exp));
}
