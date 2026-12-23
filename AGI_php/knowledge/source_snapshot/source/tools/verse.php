<?php
/**
 * Стихи Риты (D-637m): понимание, самообучение ударениям из сильных мест и сочинение. Логика — шифр
 * Rita/learn/mind/ling-v-verse.cipher, данные — Rita/kb/99-ling-v-verse.sql, корпус — Rita/learn/poems.
 *
 *   php Rita/tools/verse.php --read                     — прочитать корпус и сверить размер и рифмовку с Rita/exam/verse-meter.json
 *   php Rita/tools/verse.php "строка\nстрока…"          — разобрать стих (размер, стопы, клаузулы, рифмовка, строфа)
 *   php Rita/tools/verse.php --write=хорей,ABAB[,тема]  — сочинить стих
 *   --db=<база> — по умолчанию Rita/var/ling-accept.sqlite (разворачивает Rita/tools/ling-code.php).
 */
putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off');
$root = dirname(__DIR__, 2);
chdir($root);
$db = "$root/Rita/var/ling-accept.sqlite"; $read = false; $write = ''; $text = '';
foreach (array_slice($argv, 1) as $a) {
    if (str_starts_with($a, '--db=')) $db = substr($a, 5);
    elseif ($a === '--read') $read = true;
    elseif (str_starts_with($a, '--write=')) $write = substr($a, 8);
    else $text = str_replace('\n', "\n", $a);
}
if (!is_file($db)) { passthru('php ' . escapeshellarg("$root/Rita/tools/ling-code.php") . ' "проба" > /dev/null'); }
foreach (["$root/Rita/learn/mind/ling-v-verse.cipher", "$root/Rita/learn/mind/ling-m-memory.cipher"] as $c) {
    $php = "$root/Rita/var/code/cipher/mind_" . str_replace('-', '_', basename($c, '.cipher')) . '.php';
    if (!is_file($php) || filemtime($php) < filemtime($c)) exec('php ' . escapeshellarg("$root/Rita/tools/mind-build.php") . ' ' . escapeshellarg($c));
}
foreach (glob("$root/Rita/var/code/cipher/mind_ling_*.php") as $f) require_once $f;
$d = dbOpen($db);
foreach (['99-ling-m-memory.sql', '99-ling-v-verse.sql', '99-ling-p-stress-core.sql'] as $f) $d->exec(file_get_contents("$root/Rita/kb/$f"));

if ($read) {
    $r = vsReadDir($d, 'Rita/learn/poems');
    $want = json_decode(file_get_contents("$root/Rita/exam/verse-meter.json"), true);
    $m = 0; $s = 0;
    foreach ($r as $p) {
        [$wm, $ws] = $want[substr($p['file'], 0, 2)] ?? ['', ''];
        $m += $p['meter'] === $wm; $s += $p['scheme'] === $ws;
        printf("%s %-11s (%s) %d | %s %s (%s) | %s\n", $p['meter'] === $wm ? '✓' : '✗', $p['meter'], $wm, $p['feet'], $p['scheme'] === $ws ? '✓' : '✗', $p['scheme'], $ws, $p['title']);
    }
    $n = count($r);
    echo "размер $m из $n, рифмовка $s из $n; ударений выучено из стихов: ", $d->query('SELECT count(*) FROM rita_ling_v_stress')->fetchColumn(), "\n";
    exit(0);
}
if ($write !== '') {
    $parts = array_map('trim', explode(',', $write));
    echo implode("\n", vsCompose($d, mb_strtolower($parts[0]), strtoupper($parts[1] ?? 'ABAB'), mb_strtolower($parts[2] ?? ''))), "\n";
    exit(0);
}
$u = vsUnderstand($d, $text);
echo "размер: {$u['meter']}, стоп {$u['feet']}; рифмовка {$u['scheme']} {$u['scheme_name']}; клаузулы: ", implode(', ', $u['clausulas']), "; строфа: {$u['stanza']}\n";
