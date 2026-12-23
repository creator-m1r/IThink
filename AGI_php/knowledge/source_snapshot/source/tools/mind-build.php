<?php
declare(strict_types=1);
/**
 * Сборка модулей мышления из шифров: Рита (RitaCodeCipher) пишет код по шифру Claude.
 *   php Rita/tools/mind-build.php Rita/learn/mind/84-dialog.cipher [ещё шифры…] [--out=Rita/var/code/cipher]
 * Итог — Rita/var/code/cipher/<файл из строки «@»>; ошибки шифра — построчно, код возврата 2.
 */
$root = dirname(__DIR__, 2);
chdir($root);
if (getenv('RITA_AUTOSYNC') === false) putenv('RITA_AUTOSYNC=off');
$out = 'Rita/var/code/cipher'; $files = [];
foreach (array_slice($argv, 1) as $a) { if (str_starts_with($a, '--out=')) $out = substr($a, 6); else $files[] = $a; }
require 'Rita/brain/core/think/RitaThink.php';
require_once 'Rita/brain/competences/code/src/RitaCodeCipher.php';
$cipher = new RitaCodeCipher(new RitaCode(RitaMemory::open(getenv('RITA_DB') ?: null)));
$bad = 0;
foreach ($files as $f) {
    $r = $cipher->run((string)file_get_contents($f), $out);
    echo ($r['brief'] ?? basename($f)) . ($r['ok'] ? '' : ' ' . json_encode($r['errors'], JSON_UNESCAPED_UNICODE)) . "\n";
    if (!$r['ok']) $bad++;
}
exit($bad ? 2 : 0);
