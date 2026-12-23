<?php
declare(strict_types=1);

/**
 * Аналогия архитектур (Rita/docs/27-BRAIN-ENTITIES.md, раздел 5): у сущности — архитектура: какими связями она
 * связана и какого рода значения (части, материал, состав, назначение, место). Рита ищет в картине мира сущности с
 * похожей архитектурой — лучше из других областей — и переносит то, чего у сущности нет, как гипотезу строения:
 * «у X, как у A, вероятно есть часть рода G». Это основа синтеза новых систем из опыта, а не выдумки.
 *
 *   php Rita/tools/analogy.php <имя понятия> [--top=5] [--db=…] [--json]
 *
 * Сходство — взвешенное совпадение признаков (связь, род значения на 0–2 уровня вверх: ближе — тяжелее), кроме
 * самых общих родов (предмет, изделие, понятие, действие — совпадают у всех).
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '1024M');

$opt = []; $args = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/', $a, $mm)) $opt[$mm[1]] = $mm[2] ?? true; else $args[] = $a;
$m = RitaMemory::open($opt['db'] ?? null);
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: null);
$t = new RitaTrace(); $w = new RitaWorld($m, $t); $word = new RitaWord($m);
$b = new RitaBranch($m, $t); $b->setIsa(fn($x, $y) => $w->isa($x, $y));
$speak = new RitaSpeak($word, $w, $b, $m, $t);
$name = function (string $id) use ($w, $speak): string { try { return $speak->phrase($id, 'nom'); } catch (Throwable) { return (string)($w->concept($id)['head'] ?? $id); } };

const RELS = ['has_part', 'made_of', 'made_from', 'used_for', 'part_of', 'lives_in', 'can', 'eats', 'uses_tool', 'works_in', 'measured_in', 'has_quality'];
const TOO_GENERAL = ['obj:thing', 'obj:artifact', 'obj:notion', 'act:action', 'obj:matter', 'obj:living', 'obj:object', 'obj:world', 'obj:substance', 'obj:concept'];

// Связи всех понятий одной выборкой (собственные, без наследования: архитектура самой сущности).
$rels = [];
foreach ($m->rows("SELECT subj, rel, obj FROM rita_relation WHERE rel IN ('" . implode("','", RELS) . "') AND status IN ('kb', 'confirmed', 'self')") as $r) $rels[$r['subj']][] = [$r['rel'], $r['obj']];
$genusCache = [];
$up = function (string $id) use ($w, &$genusCache): array {
    if (isset($genusCache[$id])) return $genusCache[$id];
    $out = [$id]; $x = $id;
    for ($i = 0; $i < 2 && ($g = $w->genus($x)) !== null; $i++, $x = $g) $out[] = $g;
    return $genusCache[$id] = $out;
};
/** Признаки архитектуры: (связь, значение) — 3, (связь, род) — 2, (связь, род рода) — 1. */
$features = function (string $id) use ($rels, $up): array {
    $f = [];
    foreach ($rels[$id] ?? [] as [$rel, $obj]) foreach ($up((string)$obj) as $k => $g) {
        if (in_array($g, TOO_GENERAL, true)) continue;
        $key = "{$rel}|{$g}";
        $f[$key] = max($f[$key] ?? 0, 3 - $k);
    }
    return $f;
};
$domOf = function (string $id) use ($m): array { return array_map(fn($d) => explode('.', $d)[0] . '.' . (explode('.', $d)[1] ?? ''), array_column($m->rows('SELECT domain FROM rita_domain_member WHERE concept = ?', [$id]), 'domain')); };

$q = implode(' ', $args);
$p = new RitaSentence($word, $m, $t, fn(string $l): bool => $word->senses($l) !== [] || $w->findByName($l, []) !== null || $w->hasHead($l));
$np = null;
foreach ($p->understand((new RitaPerceive())->units($q))['nps'] as $n) if (in_array($n['kind'], ['word', 'unknown'], true)) { $np = $n; break; }
$id = $np ? $w->findByName((string)$np['head'], array_values(array_filter(array_map(fn($x) => $x['lemma'] ?? null, $np['mods'])))) : null;
if ($id === null) { fwrite(STDERR, "Понятия «{$q}» нет в картине мира\n"); exit(1); }
$fx = $features($id);
if (count($fx) < 2) { fwrite(STDERR, "У «{$q}» почти нет связей — архитектуру не с чем сравнить\n"); exit(1); }
$myDom = $domOf($id);

$scores = [];
foreach (array_keys($rels) as $cand) {
    if ($cand === $id || $w->isa($cand, $id) || $w->isa($id, $cand) || $w->concept($cand) === null) continue;
    $fc = $features($cand);
    if (count($fc) < 2) continue;
    $common = 0; $all = 0;
    foreach (array_unique(array_merge(array_keys($fx), array_keys($fc))) as $k) { $common += min($fx[$k] ?? 0, $fc[$k] ?? 0); $all += max($fx[$k] ?? 0, $fc[$k] ?? 0); }
    if ($common < 4) continue;
    $sim = $common / $all;
    $cross = array_intersect($myDom, $domOf($cand)) === [];   // другая область — ценнее: перенос опыта между мирами
    $scores[$cand] = ['sim' => round($sim, 3), 'cross' => $cross, 'rank' => $sim * ($cross ? 1.3 : 1)];
}
uasort($scores, fn($a, $b) => $b['rank'] <=> $a['rank']);
$top = array_slice($scores, 0, (int)($opt['top'] ?? 5), true);

$relRu = ['has_part' => 'часть', 'made_of' => 'материал', 'made_from' => 'состав', 'used_for' => 'назначение', 'part_of' => 'входит в', 'lives_in' => 'место',
    'can' => 'умение', 'eats' => 'питание', 'uses_tool' => 'орудие', 'works_in' => 'место работы', 'measured_in' => 'единица', 'has_quality' => 'величина'];
$out = [];
foreach ($top as $cand => $s) {
    $fc = $features($cand);
    $shared = [];
    foreach ($fc as $k => $v) if (isset($fx[$k]) && $v >= 2 && $fx[$k] >= 2) { [$r, $g] = explode('|', $k, 2); $shared[] = $relRu[$r] . ': ' . $name($g); }
    // Гипотезы: связи аналога, которых у сущности нет совсем, — родом значения (не самим значением: перенос строения, а не вещей).
    $mine = array_unique(array_map(fn($x) => $x[0], $rels[$id] ?? []));
    $hyp = [];
    foreach ($rels[$cand] ?? [] as [$r, $o]) {
        if (in_array($r, $mine, true)) continue;
        $g = $w->genus((string)$o);
        $hyp[$r . '|' . ($g ?? $o)] = $relRu[$r] . ' — что-то рода «' . $name($g && !in_array($g, TOO_GENERAL, true) ? $g : (string)$o) . '» (у аналога: ' . $name((string)$o) . ')';
    }
    $out[] = ['analog' => $name($cand), 'id' => $cand, 'similarity' => $s['sim'], 'other_domain' => $s['cross'], 'shared' => array_values(array_unique($shared)), 'hypotheses' => array_values($hyp)];
}
if (isset($opt['json'])) { echo json_encode(['id' => $id, 'analogs' => $out], JSON_UNESCAPED_UNICODE), "\n"; exit(0); }
echo "Архитектура «{$name($id)}»: " . count($fx) . " признаков. Похожие системы:\n";
foreach ($out as $a) {
    echo sprintf("\n— %s (сходство %.2f%s)\n", $a['analog'], $a['similarity'], $a['other_domain'] ? ', другая область' : '');
    echo '   общее строение: ' . implode('; ', array_slice($a['shared'], 0, 6)) . "\n";
    if ($a['hypotheses']) echo '   гипотезы для «' . $name($id) . '»: ' . implode('; ', array_slice($a['hypotheses'], 0, 4)) . "\n";
}
