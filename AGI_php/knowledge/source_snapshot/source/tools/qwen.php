<?php
declare(strict_types=1);
/**
 * Разбор Qwen2.5-0.5B-Instruct (Apache 2.0) тем же алгоритмом, что stories15M (D-597m-9): данные — база знаний <out>/ds.sqlite
 * + <out>/db (нейроны), логика — PHP из шифра Rita/learn/deepseek/7-qwen.cipher; листинг → программа → PHP; сверка.
 *   php Rita/tools/qwen.php --convert --raw=<папка исходников> --out=<папка>
 *   php Rita/tools/qwen.php --ask="Сколько будет 12 * 7?" --steps=40 --out=<папка>     ответ + листинг первого слова ответа
 *   php Rita/tools/qwen.php --decompile --out=<папка>                                     листинг → программа → qw_compiled.php
 *   php Rita/tools/qwen.php --compare="…" --steps=20 --out=<папка>                         исходный проход и декомпилированный PHP
 */
$root = dirname(__DIR__, 2);
chdir($root);
ini_set('memory_limit', '12G');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? '1';
$code = 'Rita/var/code/deepseek';
foreach (['ds_convert', 'ds_text', 'qw_model'] as $f) require_once "$code/$f.php";
$out = rtrim($opt['out'] ?? '', '/');
if ($out === '') { fwrite(STDERR, "--out=<папка> обязателен\n"); exit(1); }
$steps = (int)($opt['steps'] ?? 40);
$chat = fn(string $q) => "<|im_start|>system\nYou are Qwen, created by Alibaba Cloud. You are a helpful assistant.<|im_end|>\n<|im_start|>user\n" . $q . "<|im_end|>\n<|im_start|>assistant\n";

if (isset($opt['convert'])) {
    $raw = rtrim($opt['raw'], '/');
    echo 'config: ', dsConfig($raw . '/config.json', $out), "; vocab: ", dsVocab($raw . '/tokenizer.json', $out), "\n";
    $t = microtime(true);
    echo dsConvert($raw . '/model.safetensors', $out);
    printf(" (%.1f с)\n", microtime(true) - $t);
}
if (isset($opt['ask']) || isset($opt['compare'])) {
    $c = qwCfg($out);
    $t = microtime(true); $w = qwLoad($out); $tt = txTables($out); printf("знания загружены: %.1f с\n", microtime(true) - $t);
}
if (isset($opt['ask'])) {
    $prompt = txEncode($chat($opt['ask']), $tt);
    $t = microtime(true);
    $ids = qwRun($w, $c, $prompt, $steps, $out . '/qw.sqlite');
    $dt = microtime(true) - $t;
    echo "вопрос: {$opt['ask']}\nответ: ", txDecode($ids, $tt), "\n";
    printf("токенов вопроса %d, ответа %d, %.1f с (%.2f ток/с ответа)\n", count($prompt), count($ids), $dt, count($ids) / max($dt, 0.001));
}
if (isset($opt['decompile'])) {
    $d = new PDO('sqlite:' . $out . '/qw.sqlite');
    $d->exec((string)file_get_contents('Rita/learn/deepseek/qw-templates.sql'));
    echo qwFold($out . '/qw.sqlite'), "\n";
    echo 'строк PHP: ', qwCodegen($out . '/qw.sqlite', $out . '/qw.sqlite', $code . '/qw_compiled.php'), " → $code/qw_compiled.php\n";
}
if (isset($opt['compare'])) {
    require_once $code . '/qw_compiled.php';
    $prompt = txEncode($chat($opt['compare']), $tt);
    $t = microtime(true); $a = qwRun($w, $c, $prompt, $steps, ''); $ta = microtime(true) - $t;
    $t = microtime(true); $b = qwCompiled($w, $c, $prompt, $steps); $tb = microtime(true) - $t;
    echo 'исходный проход: ', txDecode($a, $tt), "\nдекомпилированный PHP: ", txDecode($b, $tt), "\n";
    printf("совпадение: %s (%d и %d токенов); %.0f с и %.0f с\n", $a === $b ? 'ПОЛНОЕ' : 'НЕТ', count($a), count($b), $ta, $tb);
}
