<?php
declare(strict_types=1);
/**
 * Обучение внимания на сущностях (Rita/docs/57-ENTITY-TRANSFORMER.md, Т1–Т3, D-286r, D-287r): ключи видов связей, веса голов,
 * температура, вес содержания и вес второго слоя l2 — покоординатно (×2, ÷2, 0) на учебной части мерила «скрытая роль»; принимается только то,
 * что на отложенной части не хуже прежнего. Токены собираются один раз, подсчёт — в памяти.
 *   php Rita/tools/attn-train.php [--rels=has_part,used_for,made_of,can] [--limit=300] [--rounds=3] [--write] [--fresh]
 * --write — выученное в Rita/kb/99-brain-attnw.sql (данные с мерой до и после).
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '4096M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$mem = RitaMemory::open((string)($opt['db'] ?? $root . '/var/attn/brain.sqlite'));
@mkdir($root . '/var/attn', 0777, true);
$mem->deploy($root . '/kb', sys_get_temp_dir() . '/rita-attn-empty', $root . '/lex');
// --fresh — обучать с начальной точки (правила путей), без прежних выученных весов.
if (isset($opt['fresh'])) $mem->exec("DELETE FROM rita_attn WHERE source = 'learn:attn'");
$w = new RitaWorld($mem, new RitaTrace());
$rels = explode(',', (string)($opt['rels'] ?? 'has_part,used_for,made_of,can'));
$limit = (int)($opt['limit'] ?? 300); $rounds = (int)($opt['rounds'] ?? 3); $gain = 0.005;
$p = new RitaPredict($mem, $w, new RitaVector($mem, $w));
$p->setValid(true);   // три части мерила: учебная, проверочная, отложенная (L-48)
$p->load($rels);
$pct = fn($x) => sprintf('%.1f %%', 100 * $x);
$learned = []; $report = [];
foreach ($rels as $rel) {
    $T = [];
    // Второй слой собирается всегда (при обучении λ может стать > 0): соседи без rel и их токены.
    $p->forceLayer2(true);
    foreach (['train', 'valid', 'holdout'] as $part) foreach ($p->tasks([$rel], $limit, $part) as $t) $T[$part][] = [(string)$t['obj'], $p->attendTokens((string)$t['subj'], $rel), $p->attendLayer2((string)$t['subj'], $rel)];
    $hit = function (string $part) use (&$T, $p, $rel): float {
        $h = 0;
        foreach ($T[$part] as [$gold, $tok, $l2]) { $sc = $p->attendScore2($tok, $l2, $rel); uasort($sc, fn($a, $b) => $b[0] <=> $a[0]); if (in_array($gold, array_slice(array_map('strval', array_keys($sc)), 0, 3), true)) $h++; }
        return count($T[$part]) ? $h / count($T[$part]) : 0.0;
    };
    // Параметры: ключи и головы, встреченные в токенах, температура и вес содержания.
    $keys = []; $heads = [];
    foreach ($T['train'] as [, $tok, $l2]) { foreach ($tok as $t) { $keys[$t[1]] = true; $heads[$t[4]] = true; } foreach ($l2 as $x) $keys[$x[0]] = true; }
    $cur = fn(string $kind, string $k) => $kind === 'key' ? $p->attnKey($rel, $k) : ($kind === 'head' ? ($p->attn()[$rel]['head'][$k] ?? 1.0) : ($p->attn()[$rel]['param'][$k] ?? ($k === 'tau' ? 0.3 : (in_array($k, ['l2', 'relu'], true) ? 0.0 : 1.0))));
    $params = array_merge(array_map(fn($k) => ['key', $k], array_keys($keys)), array_map(fn($h) => ['head', $h], array_keys($heads)), [['param', 'tau'], ['param', 'beta'], ['param', 'l2'], ['param', 'relu']]);
    // --only=relu,tau — обучать только эти параметры (чистый вклад одного механизма).
    if (isset($opt['only'])) { $keep = explode(',', (string)$opt['only']); $params = array_values(array_filter($params, fn($x) => in_array($x[1], $keep, true) || in_array($x[0], $keep, true))); }
    $start = $p->attn()[$rel] ?? [];
    $tr0 = $hit('train'); $ho0 = $hit('holdout'); $tr = $tr0; $va0 = $hit('valid'); $va = $va0;
    $changed = [];
    for ($r = 0; $r < $rounds; $r++) {
        $moved = false;
        foreach ($params as [$kind, $k]) {
            $v0 = $cur($kind, $k);
            $tries = $kind === 'param' && $k === 'tau' ? [$v0 * 2, $v0 / 2] : ($k === 'relu' ? [0.0, 0.01, 0.02, 0.05, 0.1, 0.2] : [$v0 * 2, $v0 / 2, 0.0, $v0 == 0.0 ? 0.2 : null]);
            foreach (array_filter($tries, fn($x) => $x !== null && abs($x - $v0) > 1e-9) as $v) {
                $p->setAttn($rel, $kind, $k, (float)$v);
                $x = $hit('train');
                $y = $x >= $tr + $gain ? $hit('valid') : -1.0;   // проверочная — только для кандидата, прошедшего учебную
                if ($x >= $tr + $gain && $y >= $va) { $tr = $x; $va = $y; $v0 = (float)$v; $changed["{$kind}:{$k}"] = [$kind, $k, (float)$v]; $moved = true; }
                else $p->setAttn($rel, $kind, $k, $v0);
            }
        }
        if (!$moved) break;
    }
    $ho = $hit('holdout');
    $ok = $va >= $va0;   // решение — по проверочной; отложенная — экзамен для отчёта
    if (!$ok) foreach ($changed as [$kind, $k]) { if (isset($start[$kind][$k])) $p->setAttn($rel, $kind, $k, $start[$kind][$k]); }   // откат: не подтвердилось
    $report[$rel] = compact('tr0', 'ho0', 'tr', 'ho', 'ok', 'va0', 'va') + ['n' => count($changed), 'tokens' => array_sum(array_map(fn($x) => count($x[1]), $T['train'])) / max(1, count($T['train']))];
    if ($ok) foreach ($changed as [$kind, $k, $v]) $learned[] = [$rel, $kind, $k, $v];
    printf("%-9s внимание отдельно: учебная %s → %s, проверочная %s → %s, отложенная (экзамен) %s → %s; изменено параметров %d; %s; токенов на задачу %.1f\n", $rel, $pct($tr0), $pct($tr), $pct($va0), $pct($va), $pct($ho0), $pct($ho), count($changed), $ok ? 'ПРИНЯТО' : 'отклонено', $report[$rel]['tokens']);
    foreach ($changed as [$kind, $k, $v]) echo "    {$kind} {$k} → " . round($v, 4) . "\n";
}
if (isset($opt['write'])) {
    // Выученное — прежние строки learn:attn плюс изменения принятых прогонов (не только изменения этого прогона).
    $all = [];
    foreach ($mem->rows("SELECT rel, kind, k, w FROM rita_attn WHERE source = 'learn:attn'") as $r) $all["{$r['rel']}|{$r['kind']}|{$r['k']}"] = [$r['rel'], $r['kind'], $r['k'], (float)$r['w']];
    foreach ($learned as $l) $all["{$l[0]}|{$l[1]}|{$l[2]}"] = $l;
    ksort($all);
    $learned = array_values($all);
    $q = fn($s) => "'" . str_replace("'", "''", (string)$s) . "'";
    $sql = "-- Выученные веса внимания (php Rita/tools/attn-train.php --write, " . date('Y-m-d') . "; руками не править — переобучить).\n";
    foreach ($report as $rel => $r) $sql .= "--   {$rel}: учебная " . $pct($r['tr0']) . ' → ' . $pct($r['tr']) . ', проверочная ' . $pct($r['va0']) . ' → ' . $pct($r['va']) . ', экзамен ' . $pct($r['ho0']) . ' → ' . $pct($r['ho']) . ($r['ok'] ? '' : ' (не принято)') . "\n";
    $sql .= "DELETE FROM rita_attn WHERE source = 'learn:attn';\n";
    if ($learned) $sql .= "REPLACE INTO rita_attn (rel, kind, k, w, source) VALUES\n" . implode(",\n", array_map(fn($l) => "  ({$q($l[0])}, {$q($l[1])}, {$q($l[2])}, " . round($l[3], 4) . ", 'learn:attn')", $learned)) . ";\n";
    file_put_contents($root . '/kb/99-brain-attnw.sql', $sql);
    echo 'записано: ' . count($learned) . " весов в Rita/kb/99-brain-attnw.sql\n";
}
