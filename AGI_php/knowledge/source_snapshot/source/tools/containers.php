<?php
declare(strict_types=1);
/**
 * Испытание гипотез укрупнённых контейнеров (Rita/docs/55-CONTAINERS.md, D-277r): «городская библиотека», «сельская
 * библиотека», «онлайн-библиотека» — в каком контейнере, какой их род. Мерило — скрытый род составных понятий (с
 * модификаторами): гипотеза видит всё, кроме связей is_a самого понятия.
 *   G1 head    — правило главного слова (эндоцентричность; Gupta et al. 2017): род — понятие с тем же главным словом и
 *                подмножеством модификаторов; омонимы главного слова — по сходству вектора;
 *   G2 facet   — фасет модификатора (Ранганатан PMEST, CARIN): прилагательное → понятие-основа → вид фасета (место,
 *                материал, область, способ); G1 принимается, только если фасет не «область» другого слоя (там главное
 *                слово — часто другой смысл);
 *   G3 vector  — род у похожих по вектору (аналог эмбеддинга);
 *   G4 attrs   — решётка признаков (FCA; Cimiano et al. 2005): род — понятие, чьи признаки (части, назначение, материал,
 *                умение) больше всего входят в признаки понятия;
 *   G5 ensemble — G2, иначе G3;
 *   G6 agree   — G2, если его род согласован с соседями по вектору (тот же контейнер), иначе G3.
 *   php Rita/tools/containers.php [--limit=0] [--doubts=30]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '3072M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$db = (string)($opt['db'] ?? $root . '/var/containers/brain.sqlite');
@mkdir(dirname($db), 0777, true);
$mem = RitaMemory::open($db);
$mem->deploy($root . '/kb', sys_get_temp_dir() . '/rita-containers-empty', $root . '/lex');
$w = new RitaWorld($mem, new RitaTrace());
$vec = new RitaVector($mem, $w);
$cross = new RitaCross($mem, $w);
$C = [];
foreach ($mem->rows("SELECT id, head, mods, tail FROM rita_concept WHERE id LIKE 'obj:%'") as $r) $C[$r['id']] = $r;
$isa = [];
foreach ($mem->rows("SELECT subj, obj FROM rita_relation WHERE rel = 'is_a' AND status IN ('kb', 'confirmed')") as $r) $isa[$r['subj']][] = $r['obj'];
$byHead = [];
foreach ($C as $id => $c) $byHead[$c['head'] . '|' . $c['tail']][] = $id;
$attrs = [];
foreach ($mem->rows("SELECT subj, rel, obj FROM rita_relation WHERE rel IN ('has_part', 'used_for', 'made_of', 'can') AND status IN ('kb', 'confirmed')") as $r) $attrs[$r['subj']]["{$r['rel']}:{$r['obj']}"] = true;
$mods = fn(string $id) => array_values(array_filter(preg_split('/\s+/u', (string)$C[$id]['mods'])));
// Род по цепочке без собственных связей понятия: isa через родителей (скрытый род не подсматривается).
$isaVia = function (string $a, string $b) use (&$isa): bool {
    $seen = []; $q = [$a];
    while ($q) { $x = array_shift($q); if ($x === $b) return true; if (isset($seen[$x])) continue; $seen[$x] = 1; foreach ($isa[$x] ?? [] as $y) $q[] = $y; }
    return false;
};
// Фасет модификатора: прилагательное → понятие-основа (по началу слова) → вид.
$stems = [];
foreach ($C as $id => $c) if ($c['mods'] === '' && $c['tail'] === '' && mb_strlen($c['head']) >= 3) $stems[mb_substr($c['head'], 0, max(3, mb_strlen($c['head']) - 1))][] = $id;
$facetOf = function (string $adj) use (&$stems, $w, $cross): array {
    for ($n = mb_strlen($adj) - 3; $n >= 3; $n--) {
        foreach ($stems[mb_substr($adj, 0, $n)] ?? [] as $base) {
            $kind = $w->isa($base, 'obj:science') || $w->isa($base, 'obj:activity') ? 'область'
                : ($w->isa($base, 'obj:place') || $w->isa($base, 'obj:settlement') ? 'место'
                : ($w->isa($base, 'obj:material') || $w->isa($base, 'obj:substance') ? 'материал' : 'признак'));
            return [$kind, $base];
        }
    }
    return ['признак', null];
};

$hyp = [];
$hyp['head'] = function (string $c) use (&$C, &$byHead, $mods, $vec): array {
    $my = $mods($c); $best = []; $bestN = -1;
    foreach ($byHead[$C[$c]['head'] . '|' . $C[$c]['tail']] ?? [] as $h) {
        if ($h === $c) continue;
        $hm = $mods($h);
        if (array_diff($hm, $my) !== [] || count($hm) >= count($my)) continue;   // модификаторы родителя — подмножество
        if (count($hm) > $bestN) { $best = [$h]; $bestN = count($hm); } elseif (count($hm) === $bestN) $best[] = $h;
    }
    if (count($best) > 1) {   // омонимы главного слова — по сходству
        $sim = array_column($vec->similar($c, 40, ['genus', 'class1', 'class2']), 'sim', 'concept');
        usort($best, fn($a, $b) => ($sim[$b] ?? 0) <=> ($sim[$a] ?? 0));
    }
    return $best;
};
$hyp['facet'] = function (string $c) use (&$hyp, $mods, $facetOf, $cross): array {
    $g = $hyp['head']($c);
    if ($g === []) return [];
    foreach ($mods($c) as $m) { [$kind] = $facetOf($m); if ($kind === 'область' && $cross->layer($g[0]) !== $cross->layer($c) && count($g) > 1) return array_slice($g, 1); }
    return $g;
};
$hyp['vector'] = function (string $c) use ($vec, &$isa): array {
    $vote = [];
    foreach ($vec->similar($c, 8, ['genus']) as $n) foreach ($isa[$n['concept']] ?? [] as $g) $vote[$g] = ($vote[$g] ?? 0) + $n['sim'];
    arsort($vote); return array_keys($vote);
};
$hyp['attrs'] = function (string $c) use (&$attrs, &$C): array {
    $mine = $attrs[$c] ?? []; if (count($mine) < 2) return [];
    $score = [];
    foreach ($attrs as $x => $a) { if ($x === $c || count($a) < 2 || !isset($C[$x])) continue; $in = count(array_intersect_key($a, $mine)); if ($in >= 2) $score[$x] = $in / count($a) + 0.01 * $in; }
    arsort($score); return array_slice(array_keys($score), 0, 5);
};
$hyp['ensemble'] = function (string $c) use (&$hyp): array { $g = $hyp['facet']($c); return $g !== [] ? $g : $hyp['vector']($c); };
// G6: главное слово, если его кандидат согласован с соседями по вектору (тот же контейнер), иначе — вектор.
$hyp['agree'] = function (string $c) use (&$hyp, $isaVia): array {
    $v = $hyp['vector']($c); $g = $hyp['facet']($c);
    foreach ($g as $h) foreach (array_slice($v, 0, 5) as $x) if ($h === $x || $isaVia($x, $h) || $isaVia($h, $x)) return [$h];
    return $v;
};

$tasks = array_values(array_filter(array_keys($C), fn($c) => $C[$c]['mods'] !== '' && isset($isa[$c])));
sort($tasks);
if ((int)($opt['limit'] ?? 0) > 0) $tasks = array_slice($tasks, 0, (int)$opt['limit']);
echo 'Составных понятий с родом: ' . count($tasks) . "\n";
$res = []; $disagree = [];
foreach ($hyp as $name => $f) {
    $h1 = $cons = $cover = 0;
    foreach ($tasks as $c) {
        $gold = $isa[$c]; $saved = $isa[$c]; unset($isa[$c]);
        $p = $f($c);
        $isa[$c] = $saved;
        if ($p === []) continue;
        $cover++;
        if (in_array($p[0], $gold, true)) $h1++;
        // Согласовано: записанный род — вид предсказанного или наоборот (контейнер тот же, разная глубина).
        $ok = in_array($p[0], $gold, true) || array_filter($gold, fn($g) => $isaVia($g, $p[0]) || $isaVia($p[0], $g)) !== [];
        if ($ok) $cons++;
        elseif ($name === 'facet') $disagree[] = [$c, $p[0], $gold];
    }
    $n = max(1, count($tasks));
    $res[$name] = ['hit1' => round($h1 / $n, 3), 'consistent' => round($cons / $n, 3), 'cover' => round($cover / $n, 3)];
    printf("  %-9s род совпал %5.1f %%  согласован (тот же контейнер) %5.1f %%  покрытие %5.1f %%\n", $name, 100 * $h1 / $n, 100 * $cons / $n, 100 * $cover / $n);
}
// Фасеты модификаторов: какие виды и сколько.
$fc = [];
foreach ($tasks as $c) foreach ($mods($c) as $m) $fc[$facetOf($m)[0]] = ($fc[$facetOf($m)[0]] ?? 0) + 1;
arsort($fc);
echo 'Фасеты модификаторов: ' . implode(', ', array_map(fn($k, $v) => "{$k} {$v}", array_keys($fc), $fc)) . "\n";
$k = (int)($opt['doubts'] ?? 30);
echo "Расхождения правила главного слова с записанным родом (кандидаты в базу сомнений), первые {$k} из " . count($disagree) . ":\n";
$name = fn($id) => trim(($C[$id]['mods'] ?? '') . ' ' . ($C[$id]['head'] ?? $id) . ' ' . preg_replace('/:[a-z_]+/', '', (string)($C[$id]['tail'] ?? '')));
foreach (array_slice($disagree, 0, $k) as [$c, $p, $gold]) echo "  {$name($c)} ({$c}): правило — {$name($p)}; записано — " . implode(', ', array_map($name, $gold)) . "\n";
