<?php
/**
 * Смысловой код текста через все слои языка (спецификация Rita/ai-engineer/42, D-631m) и приёмка слоёв.
 *
 *   php Rita/tools/ling-code.php "Кошка ловит мышь. Она голодна."   — программа ассемблера, коды, ошибки сборки
 *   php Rita/tools/ling-code.php --accept [--lane=p|n|o|q|r] [--show] — эталонные тексты Rita/tools/ling-accept.json
 *   --set=<файл> — другой набор эталонов того же вида (скрытый набор руководителя лежит вне репозитория).
 *   --db=<база>  — своя развёрнутая база; по умолчанию Rita/var/ling-accept.sqlite (разворачивается заново, если
 *                  какой-то файл Rita/kb новее неё).
 *
 * Общие проверки каждого текста: сборка без ошибок, код не пустой, у каждого слова WRD есть строки PHN, GRM, LEX,
 * у каждого предложения — PRD и SPA, транскрипция только кириллицей и знаками. Частные — поля must / never эталона.
 */
putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off');
$root = dirname(__DIR__, 2);
chdir($root);
$opt = ['db' => '', 'accept' => false, 'lane' => '', 'show' => false, 'set' => '']; $text = '';
foreach (array_slice($argv, 1) as $a) {
    if (preg_match('/^--(db|lane|set)=(.*)$/', $a, $m)) $opt[$m[1]] = $m[2];
    elseif ($a === '--accept') $opt['accept'] = true;
    elseif ($a === '--show') $opt['show'] = true;
    else $text = $a;
}
$db = $opt['db'] ?: "$root/Rita/var/ling-accept.sqlite";
if (!$opt['db']) {
    $fresh = is_file($db) ? filemtime($db) : 0; $newest = 0;
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$root/Rita/kb", FilesystemIterator::SKIP_DOTS)) as $f)
        if (str_ends_with((string)$f, '.sql')) $newest = max($newest, $f->getMTime());
    if ($newest > $fresh) {
        $tmp = "$db.new";
        exec('php ' . escapeshellarg("$root/Rita/tools/kb.php") . ' deploy ' . escapeshellarg($tmp) . ' 2>&1', $o, $rc);
        if ($rc !== 0) { fwrite(STDERR, "развёртывание базы: " . implode("\n", array_slice($o, -5)) . "\n"); exit(2); }
        rename($tmp, $db);
    }
}
// «A имя» копирует тело функции другого шифра в собранный файл: изменился один шифр — пересобираются все, иначе в
// проходе работает старая копия функции (D-635m: морфология из ling-o-code затеняла исправленную в ling-o-morph).
$ciphers = array_merge(glob("$root/Rita/learn/mind/ling-*.cipher"), ["$root/Rita/learn/mind/98-asm.cipher"]);
$newest = max(array_map('filemtime', $ciphers));
foreach ($ciphers as $c) {
    $php = "$root/Rita/var/code/cipher/mind_" . str_replace('-', '_', preg_replace('/^\d+-/', '', basename($c, '.cipher'))) . '.php';
    if (!is_file($php) || filemtime($php) < $newest) exec('php ' . escapeshellarg("$root/Rita/tools/mind-build.php") . ' ' . escapeshellarg($c) . ' 2>&1');
}
foreach (glob("$root/Rita/var/code/cipher/mind_ling_*.php") as $f) require_once $f;
require_once "$root/Rita/var/code/cipher/mind_asm.php";
if (!function_exists('lqTextCode')) { fwrite(STDERR, "нет lq_text_code (дорожка q)\n"); exit(2); }
$d = dbOpen($db);

/** Общий проход и общие проверки; итог — [программа, список нарушений]. */
function lingRun($d, string $text): array
{
    $r = lqTextCode($d, $text);
    $asm = (string)($r['asm'] ?? '');
    $bad = [];
    $build = $r['build'] ?? null;
    if (is_array($build) && empty($build['ok'])) $bad[] = 'сборка: ' . implode('; ', array_slice((array)($build['errors'] ?? []), 0, 4));
    if ((string)($r['code'] ?? '') === '') $bad[] = 'код текста пустой';
    elseif (strlen((string)$r['code']) > 64 || str_contains((string)$r['code'], "\n")) $bad[] = 'код текста — не короткая контрольная сумма (до 64 знаков), а выгрузка строк';
    if (strlen((string)($r['sense_code'] ?? '')) > 64) $bad[] = 'смысловой код — не короткая контрольная сумма';
    if ((string)($r['sense_code'] ?? '') === '') $bad[] = 'смысловой код пустой';
    $lines = preg_split('/\R/u', $asm);
    $words = []; $sents = [];
    foreach ($lines as $l) {
        if (preg_match('/^(w\d+):\s*WRD\b/u', $l, $m)) $words[] = $m[1];
        if (preg_match('/^(s\d+):\s*SNT\b/u', $l, $m)) $sents[] = $m[1];
    }
    foreach ($words as $w) foreach (['PHN', 'GRM', 'LEX'] as $op)
        if (!preg_match('/^\s*' . $op . '\s+' . $w . '\b/mu', $asm)) $bad[] = "$w: нет строки $op";
    foreach ($sents as $s) foreach (['PRD', 'SPA'] as $op)
        if (!preg_match('/^\s*' . $op . '\s+' . $s . '\b/mu', $asm)) $bad[] = "$s: нет строки $op";
    if (preg_match_all('/^\s*PHN\s+w\d+,\s*\[([^\]]*)\]/mu', $asm, $mm))
        foreach ($mm[1] as $t) {
            if (preg_match('/[a-zA-Z?\s,.!]/u', $t)) $bad[] = "транскрипция не кириллицей или с лишними знаками: [$t]";
            // Многосложное слово без знака ударения: ударение не найдено — редукция гласных невозможна (D-633m).
            elseif (preg_match_all('/[аоуыэиъьʌ]/u', $t) >= 2 && !str_contains($t, "\u{0301}")) $bad[] = "транскрипция без ударения: [$t]";
        }
    return [$r, $bad];
}

if (!$opt['accept']) {
    [$r, $bad] = lingRun($d, $text !== '' ? $text : 'Кошка ловит мышь. Она голодна.');
    echo ($r['asm'] ?? ''), "\n---\nкод: ", ($r['code'] ?? ''), "\nсмысловой код: ", ($r['sense_code'] ?? ''), "\n";
    echo $bad ? "нарушения:\n- " . implode("\n- ", $bad) . "\n" : "нарушений нет\n";
    exit($bad ? 1 : 0);
}
$cases = json_decode(file_get_contents($opt['set'] ?: "$root/Rita/tools/ling-accept.json"), true);
$pass = 0; $all = 0;
foreach ($cases as $c) {
    if ($opt['lane'] !== '' && !in_array($opt['lane'], (array)($c['lanes'] ?? []), true)) continue;
    $all++;
    [$r, $bad] = lingRun($d, $c['text']);
    $asm = (string)($r['asm'] ?? '');
    foreach ((array)($c['must'] ?? []) as $re) if (!preg_match('/' . $re . '/mu', $asm)) $bad[] = "нет: /$re/ ({$c['why'][$re]})";
    foreach ((array)($c['never'] ?? []) as $re) if (preg_match('/' . $re . '/mu', $asm)) $bad[] = "лишнее: /$re/ ({$c['why'][$re]})";
    if (!$bad) $pass++;
    echo ($bad ? '✗ ' : '✓ '), $c['text'], "\n";
    foreach ($bad as $b) echo "    - $b\n";
    if ($opt['show']) echo preg_replace('/^/mu', '    | ', $asm), "\n";
}
echo "итог: $pass из $all\n";
exit($pass === $all ? 0 : 1);
