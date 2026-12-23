<?php
declare(strict_types=1);
/**
 * Испытание гипотез вывода связей (RitaPredict, Rita/docs/52-HYPOTHESES.md): каждая гипотеза отдельно, сборки, без одной
 * (вклад), правила путей, обучение весов сборки.
 *   php Rita/tools/hypotheses.php [--limit=400] [--rels=has_part,used_for,made_of,can] [--learn=4] [--axis=aspect:0]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '3072M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$db = (string)($opt['db'] ?? $root . '/var/evidence/brain.sqlite');
@mkdir(dirname($db), 0777, true);
$mem = RitaMemory::open($db);
$mem->deploy($root . '/kb', sys_get_temp_dir() . '/rita-hyp-empty', $root . '/lex');
$w = new RitaWorld($mem, new RitaTrace());
$rels = explode(',', (string)($opt['rels'] ?? 'has_part,used_for,made_of,can'));
$limit = (int)($opt['limit'] ?? 400);
$vec = new RitaVector($mem, $w);
// --axis=aspect:0,layer:1 — веса осей вектора на этот прогон (вклад оси без правки данных).
$axisW = [];
foreach (array_filter(explode(',', (string)($opt['axis'] ?? ''))) as $kv) { [$k, $x] = array_pad(explode(':', $kv), 2, '1'); $axisW[$k] = (float)$x; }
$vec->setWeights($axisW);
$p = new RitaPredict($mem, $w, $vec);
$p->load($rels);
$line = fn(string $name, array $r) => printf("  %-28s hit@1 %5.1f %%  hit@3 %5.1f %%  MRR %.3f  покрытие %5.1f %%  | %s\n", $name, 100 * $r['hit1'], 100 * $r['hit3'], $r['mrr'], 100 * $r['cover'],
    implode(', ', array_map(fn($k, $v) => "{$k} {$v['hit3']}", array_keys($r['byRel']), $r['byRel'])));
echo "Каждая гипотеза отдельно (отложенные строки):\n";
foreach (RitaPredict::HYPS as $h) $line($h, $p->evaluate($rels, [$h], 'sum', $limit));
echo "Сборки всех гипотез:\n";
foreach (['max', 'noisyor', 'sum'] as $how) $line("все, {$how}", $p->evaluate($rels, RitaPredict::HYPS, $how, $limit));
echo "Без одной гипотезы (sum) — её вклад:\n";
foreach (RitaPredict::HYPS as $h) $line("без {$h}", $p->evaluate($rels, array_values(array_diff(RitaPredict::HYPS, [$h])), 'sum', $limit));
echo "Правила путей (лучшие по достоверности):\n";
foreach ($rels as $r) foreach (array_slice($p->rules($r), 0, 4) as $x) printf("  %s(x,y) ⇐ %s%s(x,%s)%s — достоверность %.2f, опора %d\n", $r, $x['dir'] === 'inv' ? '¬' : '', $x['body'], $x['len'] === 1 ? 'y' : 'z', $x['len'] === 1 ? '' : " ∧ {$r}(z,y)", $x['conf'], $x['support']);
if (isset($opt['perrel'])) {
    // Веса гипотез по типу связи («связь:гипотеза»): шаг ×2 / ×0,5 / ×0 по учебным строкам этой связи, принятие — по отложенным.
    $score = fn(array $r) => $r['hit3'] * 1000 + $r['hit1'];
    foreach ($rels as $rel) for ($i = 0; $i < (int)$opt['perrel']; $i++) {
        $bt = $p->evaluate([$rel], RitaPredict::HYPS, 'sum', $limit, 'train'); $bh = $p->evaluate([$rel], RitaPredict::HYPS, 'sum', $limit);
        $best = null; $ws = $p->weights();
        foreach (RitaPredict::HYPS as $h) { $cur = (float)($ws["{$rel}:{$h}"] ?? $ws[$h] ?? 1.0); foreach ([2.0, 0.5, 0.0] as $f) {
            $p->setWeights(["{$rel}:{$h}" => $cur * $f]); $r = $p->evaluate([$rel], RitaPredict::HYPS, 'sum', $limit, 'train'); $p->setWeights(["{$rel}:{$h}" => $cur]);
            if ($score($r) > $score($bt) && ($best === null || $score($r) > $score($best[2]))) $best = ["{$rel}:{$h}", $cur * $f, $r];
        } }
        if ($best === null) { echo "{$rel}: шаг {$i} — улучшения нет\n"; break; }
        $old = $p->weights()[$best[0]] ?? null; $p->setWeights([$best[0] => $best[1]]); $rh = $p->evaluate([$rel], RitaPredict::HYPS, 'sum', $limit);
        $ok = $score($rh) > $score($bh);
        printf("%s: %s = %.2f; учебные hit@3 %.3f → %.3f, отложенные %.3f → %.3f — %s\n", $rel, $best[0], $best[1], $bt['hit3'], $best[2]['hit3'], $bh['hit3'], $rh['hit3'], $ok ? 'принят' : 'не обобщается, откат');
        if (!$ok) { if ($old === null) { $w2 = $p->weights(); unset($w2[$best[0]]); } $p->setWeights([$best[0] => $old ?? (float)($p->weights()[explode(':', $best[0])[1]] ?? 1.0)]); break; }
    }
    echo 'Веса: ' . json_encode($p->weights()) . "\n";
    $line('сборка с весами по связям', $p->evaluate($rels, RitaPredict::HYPS, 'sum', $limit));
}
if (isset($opt['learn'])) {
    // Веса гипотез в сборке sum — шагом: ×2 / ×0,5 по учебным строкам, принятие — по отложенным.
    $score = fn(array $r) => $r['hit3'] * 1000 + $r['hit1'];
    for ($i = 0; $i < (int)$opt['learn']; $i++) {
        $base = $p->weights(); $bt = $p->evaluate($rels, RitaPredict::HYPS, 'sum', $limit, 'train'); $bh = $p->evaluate($rels, RitaPredict::HYPS, 'sum', $limit);
        $best = null;
        foreach ($base as $h => $wv) foreach ([2.0, 0.5, 0.0] as $f) {
            $p->setWeights([$h => $wv * $f]); $r = $p->evaluate($rels, RitaPredict::HYPS, 'sum', $limit, 'train'); $p->setWeights([$h => $wv]);
            if ($score($r) > $score($bt) && ($best === null || $score($r) > $score($best[2]))) $best = [$h, $wv * $f, $r];
        }
        if ($best === null) { echo "шаг весов {$i}: улучшения нет\n"; break; }
        $p->setWeights([$best[0] => $best[1]]); $rh = $p->evaluate($rels, RitaPredict::HYPS, 'sum', $limit);
        $ok = $score($rh) > $score($bh);
        printf("шаг весов %d: %s = %.2f; учебные hit@3 %.3f → %.3f, отложенные %.3f → %.3f — %s\n", $i + 1, $best[0], $best[1], $bt['hit3'], $best[2]['hit3'], $bh['hit3'], $rh['hit3'], $ok ? 'принят' : 'не обобщается, откат');
        if (!$ok) { $p->setWeights($base); break; }
    }
    echo 'Веса сборки: ' . json_encode($p->weights()) . "\n";
    $line('сборка с весами', $p->evaluate($rels, RitaPredict::HYPS, 'sum', $limit));
}
