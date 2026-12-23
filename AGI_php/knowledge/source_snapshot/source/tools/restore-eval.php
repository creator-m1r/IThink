<?php
declare(strict_types=1);

/**
 * Замер восстановления предложений (RitaRestore, Rita/docs/46-RESTORE.md). Наборы — вне корпуса и вне упражнений:
 *   held  — предложения отложенных книг и лекций (RitaRestoreCorpus::held): обычный язык; виды повреждения — mid1, mid2,
 *           mid3 (пропуск в середине), start, end (нет начала или конца), typo (одна-две правки), abra (абракадабра);
 *   world — предложения из связей картины мира по образцам (нечётные — упражнения Риты берут чётные): wend (нет
 *           последнего слова), typo.
 * Мера: лучший вариант совпал (точно), в тройке, совпала начальная форма. Веса — по трём уровням (автор → агент → Рита);
 * --kb — только веса автора (сравнить).
 *
 *   php Rita/tools/restore-eval.php [--n=40] [--set=held,world] [--modes=mid1,end,typo] [--kb] [--noworld] [--seed=7] [--show=3] [--json]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
require_once __DIR__ . '/../brain/language/understanding/RitaRestoreDrill.php';
ini_set('memory_limit', '2048M');

$arg = function (string $k, ?string $d = null) use ($argv): ?string { foreach ($argv as $a) if (str_starts_with($a, "--{$k}=")) return substr($a, strlen($k) + 3); return in_array("--{$k}", $argv, true) ? '1' : $d; };
$N = (int)$arg('n', '40'); $show = (int)$arg('show', '0');
$sets = explode(',', (string)$arg('set', 'held,world'));
$root = dirname(__DIR__);
$m = RitaMemory::open($root . '/var/lab/brain.sqlite');
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: null);
$word = new RitaWord($m);
$R = new RitaRestore($m, $word, $arg('noworld') ? null : new RitaWorld($m, new RitaTrace()), null);
if ($arg('kb')) $R->sw = array_map(fn($names) => array_map(fn($t) => array_intersect_key($t, ['author' => 1]), $names), $R->sw);
$D = new RitaRestoreDrill($m, $word, dirname($root));
$pool = [];
if (in_array('held', $sets, true)) $pool['held'] = $D->sentences(fn($p) => RitaRestoreCorpus::held($p));
if (in_array('world', $sets, true)) $pool['world'] = $D->worldSentences(1);
$cases = $D->cases($pool, explode(',', (string)$arg('modes', implode(',', RitaRestoreDrill::MODES))), $N, (int)$arg('seed', '7'));

$res = []; $ex = [];
$lm = fn(array $x) => array_map(fn($y) => (string)($word->analyze($y)[0]['lemma'] ?? $y), $x);
foreach ($cases as $c) {
    $t = microtime(true);
    $r = $R->restore($c['in'], ['max' => 3]);
    $k = "{$c['set']}/{$c['mode']}";
    $res[$k] ??= ['n' => 0, 'top1' => 0, 'top3' => 0, 'lemma' => 0, 'ms' => 0.0];
    $cands = array_map(fn($x) => RitaRestoreCorpus::words($x['text']), $r['slots'][0]['candidates'] ?? []);
    $hit = ($cands[0] ?? null) === $c['gold'];
    $res[$k]['n']++; $res[$k]['top1'] += $hit ? 1 : 0; $res[$k]['top3'] += in_array($c['gold'], $cands, true) ? 1 : 0;
    $res[$k]['lemma'] += isset($cands[0]) && $lm($cands[0]) === $lm($c['gold']) ? 1 : 0;
    $res[$k]['ms'] += (microtime(true) - $t) * 1000;
    if (count($ex[$k] ?? []) < $show) $ex[$k][] = ($hit ? '+ ' : '- ') . $c['in'] . ' → ' . implode(' ', $cands[0] ?? ['?']) . ' (надо: ' . implode(' ', $c['gold']) . ')';
}
$tot = ['n' => 0, 'top1' => 0, 'top3' => 0, 'lemma' => 0];
foreach ($res as $k => &$r) { foreach (['top1', 'top3', 'lemma'] as $f) $tot[$f] += $r[$f]; $tot['n'] += $r['n']; foreach (['top1', 'top3', 'lemma'] as $f) $r[$f] = round($r[$f] / $r['n'], 3); $r['ms'] = (int)($r['ms'] / $r['n']); }
unset($r);
foreach (['top1', 'top3', 'lemma'] as $f) $tot[$f] = $tot['n'] ? round($tot[$f] / $tot['n'], 3) : 0;
if ($arg('json')) { echo json_encode(['by' => $res, 'all' => $tot], JSON_UNESCAPED_UNICODE), "\n"; exit(0); }
printf("%-14s %4s %6s %6s %6s %5s\n", 'набор/вид', 'n', 'точно', 'тройка', 'форма', 'мс');
foreach ($res as $k => $r) printf("%-14s %4d %5.0f%% %5.0f%% %5.0f%% %5d\n", $k, $r['n'], 100 * $r['top1'], 100 * $r['top3'], 100 * $r['lemma'], $r['ms']);
printf("%-14s %4d %5.0f%% %5.0f%% %5.0f%%\n", 'всего', $tot['n'], 100 * $tot['top1'], 100 * $tot['top3'], 100 * $tot['lemma']);
foreach ($ex as $k => $e) { echo "\n{$k}:\n"; foreach ($e as $x) echo '  ', $x, "\n"; }
