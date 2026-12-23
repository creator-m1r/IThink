<?php
declare(strict_types=1);

/**
 * Рита сама выставляет веса восстановления (RitaRestoreDrill, правила W1–W6; Rita/docs/46-RESTORE.md): портит свои
 * предложения из источников упражнений и связи картины мира (чётные), восстанавливает их корпусом без этих источников,
 * подбирает веса по ситуациям места и записывает выдержавшие подтверждение в память (источник self:restore).
 *
 *   php Rita/tools/restore-learn.php [--n=40] [--seed=11] [--dry] [--json]
 *   --forget — убрать веса уровня «Рита» (останутся веса автора и агента)
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
require_once __DIR__ . '/../brain/language/understanding/RitaRestoreDrill.php';
ini_set('memory_limit', '2048M');

$arg = function (string $k, ?string $d = null) use ($argv): ?string { foreach ($argv as $a) if (str_starts_with($a, "--{$k}=")) return substr($a, strlen($k) + 3); return in_array("--{$k}", $argv, true) ? '1' : $d; };
$root = dirname(__DIR__);
$m = RitaMemory::open($root . '/var/lab/brain.sqlite');
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: null);
if ($arg('forget')) { $m->exec("DELETE FROM rita_restore_weights WHERE tier = 'rita'"); $m->touch(); echo "выученные веса убраны\n"; exit(0); }
$word = new RitaWord($m); $w = new RitaWorld($m, new RitaTrace());
$pc = $root . '/var/restore/corpus-practice.sqlite';
if (!is_file($pc)) RitaRestoreCorpus::build(dirname($root), $m, $pc, true);
$R = new RitaRestore($m, $word, $w, null, $pc);
// Учиться от весов автора («*»): прежде выученное Ритой не берётся за начало.
$R->sw = array_map(fn($names) => array_map(fn($t) => array_diff_key($t, ['rita' => 1]), $names), $R->sw);
$D = new RitaRestoreDrill($m, $word, dirname($root));
$t = microtime(true);
$cases = $D->cases(['held' => $D->sentences(fn($p) => RitaRestoreCorpus::practice($p)), 'world' => $D->worldSentences(0)], RitaRestoreDrill::MODES, (int)$arg('n', '40'), (int)$arg('seed', '11'));
$cases = $D->solve($R, $cases);
$base = []; foreach (RitaRestore::FEATURES as $k) $base[$k] = $R->sw['*'][$k]['author'] ?? $R->wt[$k];   // начало — веса автора
$learned = $D->learn($cases, $base);
$saved = $arg('dry') ? 0 : $D->save($learned);
if ($arg('json')) { echo json_encode(['learned' => $learned, 'saved' => $saved], JSON_UNESCAPED_UNICODE), "\n"; exit(0); }
printf("заданий %d за %.0f с; ситуаций с весами %d, записано весов %d%s\n", count($cases), microtime(true) - $t, count(array_filter($learned, fn($l) => $l['kept'])), $saved, $arg('dry') ? ' (без записи)' : '');
printf("%-18s %5s %6s %13s %13s  %s\n", 'ситуация', 'n', 'найдено', 'первым до→после', 'в тройке', 'веса (выученные)');
foreach ($learned as $s => $l) printf("%-18s %5d %6.0f%% %6.0f%%→%3.0f%% %6.0f%%→%3.0f%%  %s\n", $s, $l['cases'], 100 * $l['recall'], 100 * $l['before']['top1'], 100 * $l['after']['top1'], 100 * $l['before']['top3'], 100 * $l['after']['top3'],
    $l['kept'] ? implode(' ', array_map(fn($k) => "{$k}=" . round($l['weights'][$k], 2), RitaRestore::FEATURES)) : 'прежние');
