<?php
declare(strict_types=1);
/**
 * Размерности расчётов областей проектирования (П-36, И-17, D-355r): каждая строка rita_design_calc проверяется RitaDims —
 * сходится ли размерность выражения с единицей величины.
 *   php Rita/tools/dims.php --db=<база> [--domain=<область>] [--show=N] [--units] [--norule] [--propose=N] [--odd]   (--odd — величины, чьей размерности нет ни у одной единицы: признак ошибки формулы)   (--units — единицы без размерности;
 *   --norule — не брать единицу значения из правила rita_draw_rule)
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
require_once __DIR__ . '/../brain/reasoning/RitaHypothesis.php';
require_once __DIR__ . '/../brain/knowledge/rules/RitaDims.php';
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-zA-Z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$db = (string)($opt['db'] ?? dirname(__DIR__) . '/var/brain.sqlite');
$mem = RitaMemory::open($db);
$read = new RitaHypRead($mem, $db);
$h = new RitaHypothesis($read, ':memory:', ['hops' => 1]);
$dims = RitaDims::fromRows($read->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'dim.unit' AND version = 1"), $read->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'dim.const' AND version = 1"));
$doms = isset($opt['domain']) ? [(string)$opt['domain']] : array_column($read->rows('SELECT domain FROM rita_design_domain ORDER BY domain'), 'domain');
$propose = [];
$st = ['ok' => 0, 'ok_g' => 0, 'mismatch' => 0, 'inner' => 0, 'unknown' => 0, 'no_unit' => 0, 'inferred' => 0]; $bad = []; $noDim = [];
$infer = !isset($opt['noinfer']);
foreach ($doms as $d) {
    $units = $h->quantityGraph($d)['unit'];
    foreach ($units as $v => $u) if ($u !== '' && $dims->ofUnit($u) === null) $noDim[$u] = ($noDim[$u] ?? 0) + 1;
    $calcs = $read->rows("SELECT id, var, expr FROM rita_design_calc WHERE domain = ? AND expr <> '' ORDER BY n, id", [$d]);
    // Значение из правила (строка с кодом): единица — у правила rita_draw_rule (П-87, E-66); объявленная у величины — главнее.
    if (!isset($opt['norule'])) foreach ($read->rows("SELECT c.var, r.unit FROM rita_design_calc c JOIN rita_draw_rule r ON r.code = c.code WHERE c.domain = ? AND c.code <> '' AND r.unit <> '' GROUP BY c.var", [$d]) as $ru)
        if (($units[$ru['var']] ?? '') === '' && $dims->ofUnit((string)$ru['unit']) !== null) $units[$ru['var']] = (string)$ru['unit'];
    // Вывод размерности (гипотеза, в данные не пишется): у величины без единицы — размерность её формулы; до неподвижности.
    if ($infer) for ($pass = 0; $pass < 6; $pass++) {
        $moved = false;
        foreach ($calcs as $c) {
            $v = (string)$c['var'];
            if (($units[$v] ?? '') !== '' ) continue;
            $dims->consts = true; $r = $dims->check((string)$c['expr'], $units, ''); $dims->consts = false;   // 9,81 — g при выводе
            if (is_array($r['got']) && $r['errors'] === []) { $units[$v] = $r['got']; $moved = true; }
        }
        if (!$moved) break;
    }
    $declared = $h->quantityGraph($d)['unit'];
    foreach ($calcs as $c) {
        $v = (string)$c['var'];
        $isInf = ($declared[$v] ?? '') === '' && is_array($units[$v] ?? null);
        if ($isInf) { $st['inferred']++; $propose[] = [$d, $v, $units[$v]]; continue; }   // результат без единицы: размерность выведена, сравнивать не с чем
        $r = $dims->check((string)$c['expr'], $units, (string)($declared[$v] ?? ''));
        if ($r['status'] === 'mismatch' || $r['status'] === 'inner') { $dims->consts = true; $r2 = $dims->check((string)$c['expr'], $units, (string)($declared[$v] ?? '')); $dims->consts = false; if ($r2['status'] === 'ok') $r['status'] = 'ok_g'; }
        $st[$r['status']]++;
        if (in_array($r['status'], ['mismatch', 'inner'], true)) $bad[] = [$d, $c['id'], $v, (string)$c['expr'], $r, $declared[$v] ?? ''];
    }
}
$n = array_sum($st);
printf("Расчётов %d: сошлось %d, сошлось со скрытой постоянной g %d, не сошлось с единицей %d, сумма разного внутри %d, неизвестно (нет единицы у входа) %d, нет единицы у результата %d, размерность результата выведена %d\n",
    $n, $st['ok'], $st['ok_g'], $st['mismatch'], $st['inner'], $st['unknown'], $st['no_unit'], $st['inferred']);
printf("  проверено (есть с чем сравнить) %d — сошлось %.1f %%\n", $c2 = $st['ok'] + $st['ok_g'] + $st['mismatch'] + $st['inner'], 100 * ($st['ok'] + $st['ok_g']) / max(1, $c2));
foreach (array_slice($bad, 0, (int)($opt['show'] ?? 20)) as [$d, $id, $v, $e, $r, $u])
    printf("  %s %s: %s = %s → %s, объявлено %s [%s]%s\n", $d, $id, $v, mb_substr($e, 0, 90), RitaDims::show($r['got']), RitaDims::show($r['want']), $u,
        $r['errors'] ? ' ' . json_encode($r['errors'], JSON_UNESCAPED_UNICODE) : '');
// Предложение единицы величине без неё по выведенной размерности (П-87, E-66): данным — Луне и владельцу, сами данные не правятся.
if (isset($opt['propose'])) {
    $one = 0; $many = 0; $none = 0;
    foreach ($propose as [$d, $v, $dim]) {
        $u = $dims->unitsOf($dim);
        if (count($u) === 1) $one++; elseif ($u) $many++; else $none++;
        if (((int)$opt['propose'] > 0 && $one + $many + $none <= (int)$opt['propose']) || (isset($opt['odd']) && !$u)) printf("  %s.%s: %s → %s\n", $d, $v, RitaDims::show($dim), $u ? implode(' | ', array_slice($u, 0, 4)) : '—');
    }
    printf("Предложения единиц: величин %d, одна единица %d, несколько %d, нет единицы такой размерности %d\n", count($propose), $one, $many, $none);
}
if (isset($opt['units'])) { arsort($noDim); echo 'Единицы без размерности: ', json_encode($noDim, JSON_UNESCAPED_UNICODE), "\n"; }
