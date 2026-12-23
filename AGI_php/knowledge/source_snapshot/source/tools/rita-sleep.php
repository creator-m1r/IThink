<?php
declare(strict_types=1);
/**
 * Сон Риты (D-580m; по образцу непрерывного обучения моделей и «сна» Generative Agents/DreamCoder): один
 * прослеживаемый цикл самообучения — очередь пробелов из разговоров (kb/6-queue) → ночная учёба по пробелам (kb/4-night)
 * → самопроверка скрытием (kb/5-mask) → почти-повторы фактов (kb/7-dedup) → свёртка своего кода (self/1-fold)
 * → запись выученного сразу в свои таблицы с уровнем 0 (D-587m) → самопроверка связей (kb/8-trust: 0 → 1, противоречия,
 * опровергнутое) → исследование Викиданных → партия непроверенного старшему ИИ (rita-review.php export). Итог — один отчёт.
 *   php Rita/tools/rita-sleep.php [--tasks=40]
 */
putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off');
$root = dirname(__DIR__, 2);
chdir($root);
putenv('RITA_ROOT=' . $root);
require 'Rita/brain/core/think/RitaThink.php';
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([\w-]+)=(.*)$/', $a, $m)) $opt[$m[1]] = $m[2];
$n = (int)($opt['tasks'] ?? 40);
$dir = 'Rita/var/learn/sleep-' . date('Ymd-His');
@mkdir($dir, 0777, true);
$code = 'Rita/var/code/cipher/';
$steps = [];
$run = function (string $name, callable $f) use (&$steps) {
    $t = microtime(true);
    try { $r = (string)$f(); } catch (Throwable $e) { $r = 'ОШИБКА: ' . $e->getMessage(); }
    $steps[] = sprintf("%-28s %6.1f с  %s", $name, microtime(true) - $t, $r);
    echo end($steps), "\n";
};
$db = 'Rita/var/brain.sqlite';
$wd = 'Rita/var/wikidata-ru.sqlite';
foreach (['kb_queue.php', 'kb_night.php', 'kb_mask.php', 'kb_dedup.php', 'self_fold.php'] as $f) if (is_file($code . $f)) require_once $code . $f;
if (function_exists('quCollect')) $run('очередь пробелов', fn() => quCollect($db) . ' реплик; ' . quRun($db, $wd, $n, $dir . '/queue.sql'));
if (function_exists('ntLearn')) $run('ночная учёба', fn() => ntLearn($db, $n, $dir . '/night.sql'));
if (function_exists('mkCheck')) $run('самопроверка скрытием', fn() => mkCheck($db, 20000, $dir . '/mask.txt'));
if (function_exists('ddScan')) $run('почти-повторы', fn() => ddScan($db, 20000, 0.85, $dir . '/dedup.txt'));
// Прямая запись выученного (D-587m): уровень 0 «записала сама», опровергнутое раньше не записывается снова.
$run('запись выученного', function () use ($db, $dir) {
    require_once 'Rita/brain/infra/RitaTrust.php';
    $mem = RitaMemory::open($db);
    $n = 0;
    foreach (['queue.sql', 'night.sql'] as $f) {
        if (!is_file("{$dir}/{$f}")) continue;
        foreach (RitaMemory::statements((string)file_get_contents("{$dir}/{$f}")) as $st) { try { $mem->pdo->exec($st); $n++; } catch (Throwable $e) { error_log('сон: ' . $e->getMessage()); } }
    }
    $k = RitaTrust::mark($mem->pdo, 0, 'self', ['rita_concept', 'rita_relation', 'rita_essence']);
    return "операторов {$n}, помечено «записала сама» {$k}";
});
$review = fn(string $args) => trim((string)shell_exec('php Rita/tools/rita-review.php ' . $args . ' 2>&1'));
$run('самопроверка знаний', fn() => str_replace("\n", '; ', $review('self --limit=5000')));
$run('исследование Викиданных', fn() => $review('wd --limit=2000'));
$run('партия на проверку', fn() => $review('export --limit=300'));
if (function_exists('fdScan')) $run('свёртка своего кода', fn() => fdScan('Rita/learn/mind', 4, $dir . '/fold.txt'));
file_put_contents($dir . '/report.txt', "Сон Риты " . date('Y-m-d H:i') . "\n" . implode("\n", $steps) . "\n\nВыученное записано с уровнем 0 (queue.sql, night.sql — для следа); партия старшему ИИ — Rita/var/review; сомнения: mask.txt, dedup.txt; свёртка: fold.txt.\n");
echo "отчёт: {$dir}/report.txt\n";
