<?php
declare(strict_types=1);
/**
 * Самопроверка картины мира законами логики (D-626m): php Rita/tools/world-logic-check.php [--apply]
 * Логика — шифр Rita/learn/mind/99-worldcheck.cipher. Без --apply — отчёт. С --apply выученные из разговоров нарушения
 * получают статус conflict в основной памяти и в файлах выученного Rita/memory/<машина>/*.sql (не удаляются: сомнительное
 * хранится); нарушения в проверенной базе мира только печатаются.
 */
$root = dirname(__DIR__, 2);
chdir($root);
putenv('RITA_AUTOSYNC=off');
require 'Rita/brain/core/think/RitaThink.php';
require_once 'Rita/var/code/cipher/mind_worldcheck.php';
$mem = RitaMemory::open(getenv('RITA_DB') ?: null);
putenv('RITA_DB=' . $mem->file());
$d = dbOpen($mem->file());
$found = wcAll($d);
foreach ($found as $f) echo wcWords($d, $f), "\n";
echo 'нарушений: ', count($found), "\n";
if (!in_array('--apply', $argv, true)) exit(0);
$n = wcApply($d, $found);
// Те же связи — в файлах выученного: строка REPLACE INTO rita_relation с этой тройкой и источником → статус conflict.
$patched = 0;
foreach (glob('Rita/memory/*/*.sql') ?: [] as $file) {
    $text = (string)file_get_contents($file); $orig = $text;
    foreach ($found as $f) {
        [$s, $o, $src, $why] = array_pad(explode('|', $f), 4, '');
        if (wcTrusted($src) || $why === 'disjoint_report' || str_contains($o, '/')) continue;
        $needle = "('" . $s . "', 'is_a', '" . $o . "',";
        $text = (string)preg_replace_callback('/^(.*' . preg_quote($needle, '/') . '.*)$/mu', function ($m) use ($src, &$patched) {
            if (!str_contains($m[1], "'" . $src . "'")) return $m[1];
            $patched++;
            return preg_replace("/'(confirmed|given|self)'/u", "'conflict'", $m[1], 1);
        }, $text);
    }
    if ($text !== $orig) file_put_contents($file, $text);
}
echo "под сомнение в памяти: {$n}, строк в файлах выученного: {$patched}\n";
