<?php
/**
 * Смысловой слой S (D-643m): смысловой код текста, ответы на вопросы по нему и мерило полноты смысла.
 * Логика — шифр Rita/learn/mind/ling-s-sense.cipher, данные — Rita/kb/99-ling-s-sense.sql.
 *
 *   php Rita/tools/sense.php "текст"                    — смысловой код (ENT CRF PRP FCT DRL MNT)
 *   php Rita/tools/sense.php "текст" --ask="вопрос"      — ответ по смысловому коду
 *   php Rita/tools/sense.php --eval[=файл] [--show]      — мерило (по умолчанию Rita/exam/sense-qa.json): вопросы,
 *                                                          пересказы с тем же смыслом (same), с другим (differ)
 *   --db=<база> — по умолчанию Rita/var/ling-accept.sqlite (разворачивает Rita/tools/ling-code.php).
 *
 * Полнота смысла (три условия): из кода восстанавливается смысл (пересказ), пересказ не меняет кода, по коду без
 * текста отвечают вопросы закрытого списка (кто, что, кому, чем, где, куда, откуда, почему, зачем, да/нет/неизвестно).
 */
putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off');
$root = dirname(__DIR__, 2);
chdir($root);
$db = "$root/Rita/var/ling-accept.sqlite"; $ask = ''; $eval = ''; $show = false; $text = '';
foreach (array_slice($argv, 1) as $a) {
    if (str_starts_with($a, '--db=')) $db = substr($a, 5);
    elseif (str_starts_with($a, '--ask=')) $ask = substr($a, 6);
    elseif ($a === '--eval') $eval = "$root/Rita/exam/sense-qa.json";
    elseif (str_starts_with($a, '--eval=')) $eval = substr($a, 7);
    elseif ($a === '--show') $show = true;
    else $text = $a;
}
if (!is_file($db)) passthru('php -d memory_limit=2G ' . escapeshellarg("$root/Rita/tools/ling-code.php") . ' "Проба." > /dev/null');
$c = "$root/Rita/learn/mind/ling-s-sense.cipher"; $php = "$root/Rita/var/code/cipher/mind_ling_s_sense.php";
if (!is_file($php) || filemtime($php) < filemtime($c)) exec('php ' . escapeshellarg("$root/Rita/tools/mind-build.php") . ' ' . escapeshellarg($c));
foreach (glob("$root/Rita/var/code/cipher/mind_ling_*.php") as $f) require_once $f;
$d = dbOpen($db);
$d->exec(file_get_contents("$root/Rita/kb/99-ling-s-sense.sql"));
$K = lsLoad($d);

if ($eval !== '') {
    $set = json_decode(file_get_contents($eval), true);
    $qa = 0; $qn = 0; $sa = 0; $sn = 0; $da = 0; $dn = 0;
    foreach ($set['texts'] as $t) {
        $m = lsRead($K, $t['text']);
        foreach ($t['qa'] as [$q, $want]) {
            $r = lsAsk($K, $m, $q); $qn++;
            $ok = in_array(mb_strtolower($want), array_map('mb_strtolower', $r['lemmas']), true) || mb_strtolower($r['answer']) === mb_strtolower($want);
            $qa += $ok;
            if ($show || !$ok) printf("%s %s → %s (ждали %s)\n", $ok ? '✓' : '✗', $q, $r['answer'], $want);
        }
    }
    foreach (['same' => true, 'differ' => false] as $k => $eq) {
        foreach ($set[$k] ?? [] as [$a, $b]) {
            $ca = lsCanon(lsRead($K, $a)); $cb = lsCanon(lsRead($K, $b));
            $ok = ($ca === $cb) === $eq;
            if ($eq) { $sn++; $sa += $ok; } else { $dn++; $da += $ok; }
            if ($show || !$ok) printf("%s %s: %s | %s\n   %s\n   %s\n", $ok ? '✓' : '✗', $k, $a, $b, $ca, $cb);
        }
    }
    printf("вопросы %d из %d; пересказы совпали %d из %d; разные смыслы различены %d из %d\n", $qa, $qn, $sa, $sn, $da, $dn);
    exit(0);
}
$m = lsRead($K, $text);
if ($ask !== '') { echo lsAsk($K, $m, $ask)['answer'], "\n"; exit(0); }
echo implode("\n", lsCode($K, $m)), "\n";
