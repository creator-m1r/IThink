<?php
declare(strict_types=1);
/**
 * Дизассемблирование малой модели llama2.c (stories15M, MIT) — D-597m-8. Логика — PHP из шифра Rita/learn/deepseek/6-tiny.cipher,
 * данные — база знаний <out>/tl.sqlite. Порядок как у дизассемблера: секции данных → листинг исполнения → свёртка повторов
 * в программу → PHP по шаблонам → сверка выходов.
 *   php Rita/tools/tiny.php --convert --bin=<stories15M.bin> --tok=<tokenizer.bin> --out=<папка>
 *   php Rita/tools/tiny.php --run="Once upon a time" --steps=40 --out=<папка>     исполнение + листинг первого места
 *   php Rita/tools/tiny.php --decompile --out=<папка>                              листинг → программа → PHP (tl_compiled.php)
 *   php Rita/tools/tiny.php --compare="Once upon a time" --steps=40 --out=<папка>  исходный проход и сгенерированный код — те же слова?
 */
$root = dirname(__DIR__, 2);
chdir($root);
ini_set('memory_limit', '6G');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? '1';
$code = 'Rita/var/code/deepseek';
require $code . '/tl_model.php';
$out = rtrim($opt['out'] ?? '', '/');
if ($out === '') { fwrite(STDERR, "--out=<папка> обязателен\n"); exit(1); }
$steps = (int)($opt['steps'] ?? 40);

if (isset($opt['convert'])) {
    $t = microtime(true);
    echo tlConvert($opt['bin'], $out), "\n", 'словарь: ', tlVocab($opt['tok'], $out), " токенов\n";
    printf("(%.1f с)\n", microtime(true) - $t);
}
if (isset($opt['run'])) {
    $c = tlCfg($out);
    $t = microtime(true); $w = tlLoad($out); printf("знания загружены: %.1f с\n", microtime(true) - $t);
    $prompt = tlEncode($out, $opt['run']);
    $t = microtime(true);
    $ids = tlRun($w, $c, $prompt, $steps, $out . '/tl.sqlite');
    $dt = microtime(true) - $t;
    echo tlDecode($out, $prompt), tlDecode($out, $ids), "\n";
    printf("мест: %d, %.1f с, %.1f ток/с; листинг: %d команд\n", $steps, $dt, $steps / $dt, (new PDO('sqlite:' . $out . '/tl.sqlite'))->query('SELECT count(*) FROM tl_trace')->fetchColumn());
}
if (isset($opt['decompile'])) {
    $d = new PDO('sqlite:' . $out . '/tl.sqlite');
    $d->exec((string)file_get_contents('Rita/learn/deepseek/tl-templates.sql'));
    echo tlFold($out), "\n";
    echo 'строк PHP: ', tlCodegen($out, $code . '/tl_compiled.php'), " → $code/tl_compiled.php\n";
}
if (isset($opt['compare'])) {
    require $code . '/tl_compiled.php';
    $c = tlCfg($out); $w = tlLoad($out);
    $prompt = tlEncode($out, $opt['compare']);
    $t = microtime(true); $a = tlRun($w, $c, $prompt, $steps, ''); $ta = microtime(true) - $t;
    $t = microtime(true); $b = tlCompiled($w, $c, $prompt, $steps); $tb = microtime(true) - $t;
    echo 'исходный проход: ', tlDecode($out, $prompt), tlDecode($out, $a), "\n";
    echo 'декомпилированный PHP: ', tlDecode($out, $prompt), tlDecode($out, $b), "\n";
    printf("совпадение слов: %s (%d и %d); время %.1f с и %.1f с\n", $a === $b ? 'ПОЛНОЕ' : 'НЕТ', count($a), count($b), $ta, $tb);
}
