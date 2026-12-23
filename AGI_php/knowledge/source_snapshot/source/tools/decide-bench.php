<?php
declare(strict_types=1);
/**
 * Мерило гипотезы П-m-508 (D-640m): удовлетворительный выбор Саймона (dr_run — первый подходящий со сторожем) против
 * полного разбора (все варианты, лучший допустимый по взвешенной сумме). Эталон — Rita/tests/fixtures/decide-bench.json:
 * задачи с явными порогами и номерами допустимых вариантов. Считает: разбор задачи совпал с эталоном, выбор допустим,
 * сколько вариантов просмотрено, потеря качества (доля взвешенной суммы лучшего допустимого).
 *
 *   php Rita/tools/decide-bench.php [--show] [--holdout]  — --holdout: отложенный набор (seed 509), один прогон после выбора порогов
 * Работает на копии памяти; притязания не переносятся между задачами (свой сеанс на задачу).
 */
$root = dirname(__DIR__, 2);
chdir($root);
putenv('RITA_AUTOSYNC=off');
$show = in_array('--show', $argv, true);
$copy = sys_get_temp_dir() . '/rita-decide-bench-' . getmypid() . '.sqlite';
copy('Rita/var/brain.sqlite', $copy);
require_once 'Rita/var/code/cipher/mind_decide.php';
$d = dbOpen($copy);
$set = in_array('--holdout', $argv, true) ? 'decide-bench-holdout' : 'decide-bench';
$fix = json_decode((string)file_get_contents("Rita/tests/fixtures/$set.json"), true);

// Взвешенная сумма как в dc_utility: доля от размаха по всем вариантам, цена — вес 2, время — 1, меньше — лучше.
$util = static function (array $alts): array {
    $out = [];
    foreach ([0 => 2.0, 1 => 1.0] as $c => $w) {
        $xs = array_column($alts, $c); $lo = min($xs); $hi = max($xs);
        foreach ($alts as $i => $a) $out[$i] = ($out[$i] ?? 0.0) + ($hi > $lo ? $w * (1 - ($a[$c] - $lo) / ($hi - $lo)) : 0.0);
    }
    return $out;
};

$n = 0; $parsed = 0; $withF = 0; $hitOk = 0; $hitBad = 0; $miss = 0; $lowerOk = 0; $seen = 0; $all = 0; $regret = [];
foreach ($fix['items'] as $k => $it) {
    $n++;
    $task = dcParse($d, $it['text']);
    $alts = $it['alts'];
    $okParse = ($task['ok'] ?? false) && count($task['alts']) === count($alts);
    if ($okParse) {
        foreach ($alts as $i => [$p, $t]) {
            if (abs(($task['vals']["$i|price"] ?? -1) - $p * 1000) > 0.5 || abs(($task['vals']["$i|time"] ?? -1) - $t) > 0.5) $okParse = false;
        }
    }
    if (!$okParse) { if ($show) echo "✗ разбор #$k\n"; continue; }
    $parsed++;
    $r = drRun($d, $task, ['SEQ' => true], 'bench-' . $k . '-' . getmypid());
    $feas = $it['feasible'];
    $all += count($alts);
    $u = $util($alts);
    $steps = (int)($r['steps'] ?? 0);
    $seen += $steps;
    if ($feas !== []) {
        $withF++;
        $best = max(array_map(fn($i) => $u[$i], $feas));
        if ($r['pick'] >= 0 && in_array($r['pick'], $feas, true)) { $hitOk++; $regret[] = $best > 0 ? ($best - $u[$r['pick']]) / $best : 0.0; }
        elseif ($r['pick'] >= 0) $hitBad++;
        else $miss++;
        if ($show) printf("#%d n=%d допустимых %d → %s, смотрела %d, потеря %.0f %%\n", $k, count($alts), count($feas), $r['pick'] >= 0 ? $task['alts'][$r['pick']] : 'нет', $steps, $r['pick'] >= 0 ? 100 * end($regret) : 100);
    } else {
        if ($r['pick'] < 0 && $r['kind'] === 'lower') $lowerOk++;
        if ($show) printf("#%d n=%d допустимых нет → %s\n", $k, count($alts), $r['kind']);
    }
}
$avg = $regret === [] ? 0 : array_sum($regret) / count($regret);
sort($regret);
printf("задач: %d, разобрано верно: %d\n", $n, $parsed);
printf("с допустимыми: %d — выбор допустим %d, недопустим %d, не нашла (сторож) %d\n", $withF, $hitOk, $hitBad, $miss);
printf("без допустимых: %d — предложила снизить требование %d\n", $parsed - $withF, $lowerOk);
printf("просмотрено вариантов: %d из %d (%.0f %%); полный разбор смотрит все\n", $seen, $all, $all ? 100 * $seen / $all : 0);
printf("потеря качества против лучшего допустимого: средняя %.1f %%, медиана %.1f %%, худшая %.1f %%\n",
    100 * $avg, $regret ? 100 * $regret[intdiv(count($regret), 2)] : 0, $regret ? 100 * end($regret) : 0);
@unlink($copy);
