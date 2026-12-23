<?php
declare(strict_types=1);
/**
 * Чтение книги в смысловую память (дорожка u-07, D-608m): логика — шифр Rita/learn/mind/86-meaning.cipher (mn_read_book),
 * код пишет Рита. Память книг — временная (кандидаты): предсказание mn_predict заглядывает в неё, когда в разговоре переходов нет.
 *   php Rita/tools/meaning-read.php <папка с .txt> [--db=Rita/var/learn/meaning-books.sqlite] [--limit=0]
 *   php Rita/tools/meaning-read.php <отложенная папка> --eval [--db=…] — мерило u-08 (mn_eval): скрытый следующий шаг
 */
$root = dirname(__DIR__, 2);
chdir($root);
if (getenv('RITA_AUTOSYNC') === false) putenv('RITA_AUTOSYNC=off');
$opt = []; $dir = '';
foreach (array_slice($argv, 1) as $a) { if (preg_match('/^--([\w-]+)(?:=(.*))?$/', $a, $m)) $opt[$m[1]] = $m[2] ?? '1'; else $dir = rtrim($a, '/'); }
if ($dir === '' || !is_dir($dir)) { fwrite(STDERR, "нужна папка с .txt\n"); exit(1); }
@mkdir('Rita/var/learn', 0775, true);
require 'Rita/var/code/cipher/mind_meaning_live.php';
// Данные модулей (род местоимений и др.) — и в памяти книг: связность «она» → деятель женского рода.
$bdb = new PDO('sqlite:' . ($opt['db'] ?? 'Rita/var/learn/meaning-books.sqlite'));
foreach (['Rita/kb/99-mind-dialog.sql', 'Rita/kb/99-mind-circuit.sql'] as $f) $bdb->exec((string)file_get_contents($f));   // схемы (D-613m) — и в памяти книг
// Подбор порогов на отложенной части: MEANING_RULE="object=3,actor=5" — пороги слоёв поверх данных (только для этого прогона).
foreach (array_filter(explode(',', (string)getenv('MEANING_RULE'))) as $kv) { [$k, $v] = array_pad(explode('=', $kv, 2), 2, ''); $bdb->prepare('UPDATE rita_talk_meaning_rule SET min_n = ? WHERE layer = ?')->execute([(int)$v, trim($k)]); }
$t0 = microtime(true);
if (isset($opt['eval'])) {
    $e = mnEval($dir, $opt['db'] ?? 'Rita/var/learn/meaning-books.sqlite');
    $p = fn($k) => $e['n'] ? round(100 * $e[$k] / $e['n'], 1) : 0;
    printf("скрытых шагов %d: верно с первой %s %%, в тройке %s %%, охват %s %%, основа (самое частое действие) %s %%; %.1f с\nслои (верно/ответил): %s\n", $e['n'], $p('hit1'), $p('hit3'), $p('cover'), $p('base'), microtime(true) - $t0, $e['layers'] ?? '');
    exit(0);
}
$r = mnReadBook($dir, $opt['db'] ?? 'Rita/var/learn/meaning-books.sqlite', (int)($opt['limit'] ?? 0));
printf("прочитано предложений %d, понято %d, переходов %d; %.1f с\n", $r['read'], $r['understood'], $r['links'], microtime(true) - $t0);
