<?php
declare(strict_types=1);
/**
 * Перенос DeepSeek-R1 в PHP + SQL (D-597m): логика — PHP, который Рита собирает из шифров Rita/learn/deepseek/*.cipher;
 * данные — база знаний SQL: каждый нейрон — строка со своими значениями (<out>/db/<файл>.sqlite), части сети, связи,
 * настройки и словарь — <out>/ds.sqlite.
 *   php Rita/tools/deepseek.php --build                              Рита пишет код из шифров (Rita/var/code/deepseek)
 *   php Rita/tools/deepseek.php --meta --raw=<папка> --out=<папка>   config.json и tokenizer.json → SQL
 *   php Rita/tools/deepseek.php --shard=<файл.safetensors> --out=<папка> [--drop]   один файл весов → SQL; --drop — удалить исходник
 *   php Rita/tools/deepseek.php --from-blocks=<прежняя папка> --out=<папка>   записанное ранее блоками → нейроны
 *   php Rita/tools/deepseek.php --sense=<слово,слово> [--k=8] --out=<папка>   смысловые соседи слов по таблице вложений → ds_sense
 *   php Rita/tools/deepseek.php --routes=<шпаргалки.txt> --layers=N --out=<папка>   книга маршрутов: проход шпаргалок, маршруты экспертов,
 *                                   связи «эксперт — тема» (--lift=1.5)
 *   php Rita/tools/deepseek.php --run=<номера токенов через запятую> --layers=N --out=<папка>   проход по слоям 0..N-1, время
 */
$root = dirname(__DIR__, 2);
chdir($root);
if (getenv('RITA_AUTOSYNC') === false) putenv('RITA_AUTOSYNC=off');
putenv('RITA_NET=off');
ini_set('memory_limit', '8G');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([\w-]+)(?:=(.*))?$/', $a, $m)) $opt[$m[1]] = $m[2] ?? '1';
$code = $opt['code'] ?? 'Rita/var/code/deepseek';

if (isset($opt['build'])) {
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/competences/code/src/RitaCodeCipher.php';
    $cipher = new RitaCodeCipher(new RitaCode(RitaMemory::open($opt['base'] ?? 'Rita/var/brain.sqlite')));
    $files = glob('Rita/learn/deepseek/*.cipher') ?: [];
    sort($files);
    foreach ($files as $f) {
        $r = $cipher->run((string)file_get_contents($f), $code);
        echo basename($f), ': ', $r['ok'] ? 'ok ' . ($r['path'] ?? '') : 'fail ' . json_encode($r['errors'] ?? [], JSON_UNESCAPED_UNICODE), "\n";
        if (!$r['ok']) exit(2);
    }
    // Функции модулей одной папки глобальны: одинаковое имя молча берёт первое определение (L-321m) — запрет.
    $all = [];
    foreach (glob($code . '/ds_*.php') ?: [] as $f) { preg_match_all('/^function (\w+)/m', (string)file_get_contents($f), $m); foreach ($m[1] as $n) $all[$n][] = basename($f); }
    $dup = array_filter($all, fn($fs) => count($fs) > 1);
    foreach ($dup as $n => $fs) echo "дубль имени $n: ", implode(', ', $fs), "\n";
    exit($dup ? 4 : 0);
}
$out = rtrim($opt['out'] ?? '', '/');
if ($out === '') { fwrite(STDERR, "--out=<папка> обязателен\n"); exit(1); }
require $code . '/ds_convert.php';
if (isset($opt['meta'])) {
    $raw = rtrim($opt['raw'], '/');
    echo 'config: ', dsConfig($raw . '/config.json', $out), " keys\n";
    echo 'vocab: ', dsVocab($raw . '/tokenizer.json', $out), " tokens\n";
}
if (isset($opt['shard'])) {
    $t = microtime(true);
    $r = dsConvert($opt['shard'], $out);
    printf("%s (%.1f s)\n", $r, microtime(true) - $t);
    if (str_starts_with($r, 'fail')) exit(3);
    if (isset($opt['drop'])) { unlink($opt['shard']); echo "исходник удалён\n"; }
}
if (isset($opt['from-blocks'])) echo dsFromBlocks($opt['from-blocks'], $out, $out . '/tmp-part.bin'), "\n";
if (isset($opt['run'])) {
    require $code . '/ds_model.php';
    $ids = array_map('intval', explode(',', $opt['run']));
    $t = microtime(true);
    $xs = dsForward($out, $ids, (int)($opt['layers'] ?? 1), '');
    $last = $xs[count($xs) - 1];
    printf("токенов %d, слоёв %d: %.1f с; последний вектор: %s …\n", count($ids), (int)($opt['layers'] ?? 1), microtime(true) - $t, implode(', ', array_map(fn($v) => sprintf('%.5f', $v), array_slice($last, 0, 4))));
}
if (isset($opt['sense'])) {
    require $code . '/ds_sense.php';
    $t = microtime(true);
    echo dsSense($out, explode(',', $opt['sense']), (int)($opt['k'] ?? 8));
    printf("(%.1f с)\n", microtime(true) - $t);
}
if (isset($opt['routes'])) {
    require_once $code . '/ds_model.php';
    require_once $code . '/ds_text.php';
    require_once $code . '/ds_routes.php';
    $layers = (int)($opt['layers'] ?? 4);
    $have = (new PDO('sqlite:' . $out . '/ds.sqlite'))->query("SELECT count(*) FROM ds_part WHERE layer = " . ($layers - 1) . " AND expert >= 0")->fetchColumn();
    if ($layers > 3 && (int)$have < 256 * 3) { echo "слой ", $layers - 1, " перенесён не целиком: частей экспертов $have из 768\n"; exit(5); }
    $t = txTables($out);
    $n = 0;
    foreach (file($opt['routes'], FILE_IGNORE_NEW_LINES) ?: [] as $line) {
        if ($line === '' || $line[0] === '#') continue;
        [$topic, $text] = array_map('trim', explode('|', $line, 2));
        $text = str_replace('\\n', "\n", $text);
        $sess = sprintf('%s-%02d', $topic, ++$n);
        $ids = txEncode(txChat('', $text), $t);
        rbCrib($out, $sess, $topic, $text, $ids);
        $t0 = microtime(true);
        dsForward($out, $ids, $layers, $sess);
        printf("%s: %d токенов, %.0f с\n", $sess, count($ids), microtime(true) - $t0);
    }
    echo 'связей «эксперт — тема»: ', rbTopics($out, (float)($opt['lift'] ?? 1.5)), "\n", rbReport($out, 5);
}
