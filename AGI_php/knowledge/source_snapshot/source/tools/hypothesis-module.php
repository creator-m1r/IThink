<?php
declare(strict_types=1);
/**
 * Испытание модуля гипотез связей (Rita/docs/68-HYPOTHESIS-MODULE.md, D-348r): версия А (нынешняя Рита — сборка RitaPredict
 * через RitaMask) против версии Б (модуль гипотез в собственной памяти; Б+ — модуль с голосом А) на одних задачах.
 *   php Rita/tools/hypothesis-module.php --db=<база> [--deploy] [--part=valid|exam] [--limit=N] [--strict] [--set=k:v,k:v]
 *        [--cacheA=<файл.json>] [--only=B|B+] [--show=5]
 * Задачи — отложенные строки RitaMask (остаток хеша 0 по holdout_mod) связей mask.method; половина по второму хешу —
 * проверочная (valid: настройка и решения), другая — экзамен (exam: один раз в конце). --strict — скрыть и обратную связь
 * (часть ↔ целое), чтобы ответ нельзя было прочитать из part_of.
 * Мерила: hit@1, hit@3, MRR, ошибочные (первая прошедшая проверки догадка неверна), полезные (верные в первых трёх),
 * отвергнуто проверками верных, время на задачу, И-2 (скрытое значение в первых 20 активированных), И-1 (хеш базы).
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
require_once __DIR__ . '/../brain/reasoning/RitaHypothesis.php';
require_once __DIR__ . '/../brain/reasoning/RitaMeta.php';
require_once __DIR__ . '/../brain/competences/engineering/RitaDesigner.php';
ini_set('memory_limit', '3072M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-zA-Z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$db = (string)($opt['db'] ?? $root . '/var/evidence/brain.sqlite');
$mem = RitaMemory::open($db);
if (isset($opt['deploy'])) $mem->deploy($root . '/kb', sys_get_temp_dir() . '/rita-mask-empty', $root . '/lex');

/** И-1: отпечаток всех таблиц базы (число строк и хеш содержимого). */
function kbHash(RitaMemory $m): array
{
    $h = [];
    foreach ($m->rows("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name") as $t) {
        $n = $t['name']; $x = hash_init('md5'); $c = 0;
        foreach ($m->pdo->query("SELECT * FROM \"$n\"", PDO::FETCH_NUM) as $r) { hash_update($x, json_encode($r)); $c++; }
        $h[$n] = $c . ':' . hash_final($x);
    }
    return $h;
}
$t0 = microtime(true);
$before = kbHash($mem);
$tHash = microtime(true) - $t0;

$method = array_column($mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'mask.method' AND version = 1"), 'dir', 'key_name');
$rels = array_values(array_filter(explode(',', (string)($method['rels'] ?? 'has_part,used_for'))));
$mod = max(2, (int)($method['holdout_mod'] ?? 5));
$isHold = fn(string $s, string $r, string $o): bool => in_array($r, $rels, true) && crc32("$s|$r|$o") % $mod === 0;
$part = (string)($opt['part'] ?? 'valid');
$in = implode(',', array_fill(0, count($rels), '?'));
$rows = $mem->rows("SELECT subj, rel, obj FROM rita_relation WHERE rel IN ({$in}) AND subj LIKE 'obj:%' AND status IN ('kb', 'confirmed') ORDER BY subj, rel, obj", $rels);
$tasks = array_values(array_filter($rows, fn($r) => $isHold($r['subj'], $r['rel'], $r['obj']) && (crc32('x' . "{$r['subj']}|{$r['rel']}|{$r['obj']}") % 2 === ($part === 'exam' ? 1 : 0))));
if (isset($opt['limit'])) $tasks = array_slice($tasks, 0, (int)$opt['limit']);
$groups = [];
foreach ($tasks as $t) $groups["{$t['subj']}|{$t['rel']}"][] = (string)$t['obj'];
$strict = isset($opt['strict']);
$inv = ['has_part' => 'part_of', 'part_of' => 'has_part'];

// Версия А — нынешняя сборка (как mask.php), догадки по группе (s, rel) — с кэшем, чтобы настройка Б не пересчитывала А.
$cacheA = $opt['cacheA'] ?? null;
$A = ($cacheA && is_file($cacheA)) ? json_decode((string)file_get_contents($cacheA), true) : [];
$w = new RitaWorld($mem, new RitaTrace());
$pred = null;
$needA = array_diff_key($groups, $A);
if ($needA !== [] && !isset($opt['repair']) && !isset($opt['chains']) && !isset($opt['configs']) && !isset($opt['checks'])) {
    $pred = new RitaPredict($mem, $w, new RitaVector($mem, $w));
    $pred->setStrict($strict);
    $pred->load(array_filter(explode(',', (string)($method['rels'] ?? ''))));
    $ta = microtime(true);
    foreach ($needA as $k => $_) { [$s, $r] = explode('|', $k); $A[$k] = array_map(fn($g) => [$g['value'], $g['score']], array_slice($pred->predict($s, $r), 0, 30)); }
    $A['_time'] = ($A['_time'] ?? 0) + microtime(true) - $ta;
    if ($cacheA) file_put_contents($cacheA, json_encode($A));
}

$read = new RitaHypRead($mem, $db);
if (isset($opt['repair'])) {
    // Правила — фильтр с возвратом на доработку (слово владельца): вариант, нарушивший предел, не отбрасывается — модуль
    // гипотез предлагает изменение свободного параметра (вход без подсказки из речи — не требование заказчика — или выбор),
    // решатель (точный контур) проверяет; так до прохождения всех пределов или до исчерпания бюджета решателя.
    //   Б — ходы только по параметрам, у которых есть цепочка величин к стороне нарушенного предела, по убыванию модуля
    //       упругости (жадно: лучший по сумме относительных зазоров ход принимается);
    //   А — перебор вслепую: случайный свободный параметр и случайный ход, тот же бюджет вызовов решателя (зерно 1).
    // Нарушенные варианты: требования пробы ×0,3 / ×0,5 / ×2 / ×3 / ×5 (по одному). Нет параметра с цепочкой — no-algorithm.
    $h = new RitaHypothesis($read, ':memory:', ['hops' => 1]);
    $sid = $h->open('repair', ['obj:thing'], []);
    $des = new RitaDesigner($mem);
    $budget = (int)($opt['budget'] ?? 40);
    $gap = function (array $r): float { $s = 0.0; foreach ($r['limits'] as $l) { $a = (float)$l['have']; $b = (float)$l['want']; $s += min(5, abs($a - $b) / max(1e-6, abs($b), abs($a))) + 0.01; } return $s; };
    $ok = fn(array $r) => $r['state'] === 'done';
    $res = ['A' => ['variants' => 0, 'fixed' => 0, 'calls' => 0], 'B' => ['variants' => 0, 'fixed' => 0, 'calls' => 0, 'no_algorithm' => 0]];
    mt_srand(1);
    $doms = $opt['repair'] === true ? array_column($read->rows('SELECT DISTINCT domain FROM rita_design_probe ORDER BY domain'), 'domain') : [(string)$opt['repair']];
    $shown = 0;
    foreach ($doms as $dom) {
        $given = json_decode((string)$read->value('SELECT given FROM rita_design_probe WHERE domain = ? ORDER BY n LIMIT 1', [$dom]), true) ?: [];
        $vars = []; foreach ($read->rows('SELECT var, kind, cue, options, dflt FROM rita_design_var WHERE domain = ?', [$dom]) as $v) $vars[$v['var']] = $v;
        // Требования заказчика — входы с подсказкой из речи (длина, масса, производительность); выбор исполнения (опоры, сталь,
        // привод) и входы без подсказки — свободные параметры конструктора.
        $req = array_values(array_filter(array_keys($given), fn($k) => ($vars[$k]['kind'] ?? '') === 'input' && ($vars[$k]['cue'] ?? '') !== '' && is_numeric($given[$k]) && (float)$given[$k] != 0.0));
        $free = [];
        foreach ($vars as $k => $v) {
            if ($v['kind'] === 'choice') { $o = array_values(array_filter(explode('|', (string)$v['options']))); if (count($o) > 1) $free[$k] = ['choice', $o]; }
            elseif ($v['kind'] === 'input' && ($v['cue'] ?? '') === '' && !in_array($k, $req, true) && is_numeric($given[$k] ?? $v['dflt'])) $free[$k] = ['num', (float)($given[$k] ?? $v['dflt'])];
        }
        if ($free === []) { $res['B']['no_free_domains'][] = $dom; continue; }
        $g = $h->quantityGraph($dom);
        foreach ($req as $rv) foreach ([0.3, 0.5, 2, 3, 5] as $f) {
            $v0 = $given; $v0[$rv] = (float)$given[$rv] * $f;
            $r0 = $des->solve($dom, $v0);
            if ($r0['state'] !== 'violated') continue;
            // Б: параметры с цепочкой к сторонам нарушенных пределов
            $sides = [];
            foreach ($r0['limits'] as $l) foreach ($read->rows('SELECT lhs, rhs FROM rita_design_limit WHERE id = ?', [$l['rule']]) as $lr)
                foreach ([$lr['lhs'], $lr['rhs']] as $e) { preg_match_all('/\b[a-z_][a-z0-9_]*\b/i', (string)$e, $m); foreach ($m[0] as $x) $sides[$x] = true; }
            $cand = [];
            foreach ($free as $k => $_) foreach (array_keys($sides) as $sd) if ($k === $sd || $h->quantityChain($g, $k, $sd, 8) !== null) { $cand[$k] = true; break; }
            foreach (['A', 'B'] as $ver) {
                $res[$ver]['variants']++;
                if ($ver === 'B' && $cand === [] && isset($opt['why'])) printf("  нет хода: %s %s×%s нарушено %s; стороны %s; свободные %s\n", $dom, $rv, $f, implode(',', array_map(fn($l) => $l['rule'] . ' ' . $l['have'] . $l['op'] . $l['want'], $r0['limits'])), implode(',', array_keys($sides)), implode(',', array_keys($free)));
                if ($ver === 'B' && $cand === []) {
                    // Нарушенную сторону двигают только требования — противоречие требований норме (вернуть человеку);
                    // не двигает ничто из известного — нет параметра исполнения в данных (no-data).
                    $byReq = false;
                    foreach ($req as $q) foreach (array_keys($sides) as $sd) if ($q === $sd || $h->quantityChain($g, $q, $sd, 8) !== null) { $byReq = true; break 2; }
                    $cat = $byReq ? 'contradiction' : 'no-data';
                    $res['B'][$cat] = ($res['B'][$cat] ?? 0) + 1;
                    $h->journal($sid, "$dom:$rv*$f", 'repair', ['value' => implode(',', array_column($r0['limits'], 'rule')), 'score' => 0, 'state' => 'HYPOTHESIS', 'category' => $cat, 'gen' => 'repair', 'evidence' => array_keys($sides)]);
                    continue;
                }
                $cur = $v0; $cr = $r0; $calls = 0; $steps = [];
                while (!$ok($cr) && $calls < $budget) {
                    $moves = [];
                    if ($ver === 'A') {
                        $k = array_rand($free); $fr = $free[$k];
                        $moves[] = [$k, $fr[0] === 'choice' ? $fr[1][array_rand($fr[1])] : (float)($cur[$k] ?? $fr[1]) * [0.5, 0.8, 1.25, 2][mt_rand(0, 3)]];
                    } else foreach (array_keys($cand) as $k) {
                        $fr = $free[$k];
                        if ($fr[0] === 'choice') foreach ($fr[1] as $o) { if (($cur[$k] ?? null) !== $o) $moves[] = [$k, $o]; }
                        else foreach ([0.25, 0.5, 0.8, 1.25, 2, 4] as $mm) $moves[] = [$k, (float)($cur[$k] ?? $fr[1]) * $mm];
                    }
                    $best = null; $bg = $gap($cr);
                    foreach ($moves as [$k, $val]) {
                        if ($calls >= $budget) break;
                        $try = $cur; $try[$k] = $val; $rr = $des->solve($dom, $try); $calls++;
                        if (!in_array($rr['state'], ['done', 'violated'], true)) continue;
                        $gg = $ok($rr) ? -1.0 : $gap($rr);
                        if ($ver === 'A' || $gg < $bg) { if ($ver === 'A' && $gg >= $bg) continue; $best = [$k, $val, $rr]; $bg = $gg; }
                        if ($ok($rr)) break;
                    }
                    // П-69: одиночный ход не уменьшает зазор — пары ходов по двум разным параметрам (--pairs), в том же бюджете.
                    if ($best === null && $ver === 'B' && isset($opt['pairs'])) {
                        foreach ($moves as $i => [$k1, $v1]) foreach (array_slice($moves, $i + 1) as [$k2, $v2]) {
                            if ($k1 === $k2 || $calls >= $budget) continue;
                            $try = $cur; $try[$k1] = $v1; $try[$k2] = $v2; $rr = $des->solve($dom, $try); $calls++;
                            if (!in_array($rr['state'], ['done', 'violated'], true)) continue;
                            $gg = $ok($rr) ? -1.0 : $gap($rr);
                            if ($gg < $bg) { $best = [[$k1, $v1], [$k2, $v2], $rr]; $bg = $gg; }
                            if ($ok($rr)) break 2;
                        }
                        if ($best !== null) { [[$k1, $v1], [$k2, $v2], $cr] = $best; $cur[$k1] = $v1; $cur[$k2] = $v2; $steps[] = "$k1+$k2"; continue; }
                    }
                    if ($best === null) { if ($ver === 'B') break; else continue; }
                    [$k, $val, $cr] = $best; $cur[$k] = $val; $steps[] = "$k=" . (is_float($val) ? round($val, 3) : $val);
                }
                $res[$ver]['calls'] += $calls;
                if ($ok($cr)) $res[$ver]['fixed']++;
                foreach ($req as $q) if (($cur[$q] ?? null) !== ($v0[$q] ?? null)) $res[$ver]['req_changed'] = ($res[$ver]['req_changed'] ?? 0) + 1;
                if ($ver === 'B') {
                    $h->journal($sid, "$dom:$rv*$f", 'repair', ['value' => implode(';', $steps), 'score' => $calls, 'state' => $ok($cr) ? 'INFERRED' : 'HYPOTHESIS', 'category' => $ok($cr) ? 'accepted' : 'no-data', 'gen' => 'repair', 'evidence' => array_column($r0['limits'], 'rule')], $ok($cr) ? '' : 'options_exhausted');
                    if (!$ok($cr)) $res['B']['exhausted'] = ($res['B']['exhausted'] ?? 0) + 1;
                    if ($shown < (int)($opt['show'] ?? 0)) { $shown++; printf("  %s: %s ×%s — нарушено %s → %s за %d вызовов: %s\n", $dom, $rv, $f, implode(',', array_column($r0['limits'], 'rule')), $ok($cr) ? 'исправлено' : 'не исправлено', $calls, implode(', ', $steps)); }
                }
            }
        }
    }
    foreach ($res as $v => $x) printf("  %s: вариантов %d, исправлено %d (%.1f %%), вызовов решателя %.1f на вариант%s%s\n", $v, $x['variants'], $x['fixed'], 100 * $x['fixed'] / max(1, $x['variants']), $x['calls'] / max(1, $x['variants']),
        $v === 'B' ? sprintf(', противоречие требований норме %d, нет параметра исполнения в данных %d, варианты исполнения исчерпаны %d', $x['contradiction'] ?? 0, $x['no-data'] ?? 0, $x['exhausted'] ?? 0) : '', isset($x['req_changed']) ? ", ТРЕБОВАНИЯ ИЗМЕНЕНЫ {$x['req_changed']}" : '');
    echo '  Областей без свободных параметров (все входы — требования, выборов нет): ', implode(', ', $res['B']['no_free_domains'] ?? []) ?: '—', "\n";
    echo '  Журнал: ', json_encode($h->journalSummary()), "\n";
    exit(0);
}
if (isset($opt['chains'])) {
    // И-6: цепочки величин «вход → цель» по расчётам областей и число от решателя (точный контур RitaDesigner):
    // упругость E = (Δцель/цель)/(Δвход/вход) при входе ×1,1. Вопрос словами (--ask="влажность теста|производительность")
    // — величины по названиям; нет величины — категория no-data, решатель не дал числа — no-algorithm.
    $h = new RitaHypothesis($read, ':memory:', ['hops' => 1]);
    $sid = $h->open('chains', ['obj:thing'], []);
    $des = new RitaDesigner($mem);
    $num = function ($v) { return is_numeric($v) ? (float)$v : null; };
    $agg = ['domains' => 0, 'pairs' => 0, 'chain' => 0, 'number' => 0, 'le6' => 0, 'zero' => 0, 'no_algorithm' => 0, 'len' => []];
    $doms = $opt['chains'] === true ? array_column($read->rows('SELECT DISTINCT domain FROM rita_design_probe ORDER BY domain'), 'domain') : [(string)$opt['chains']];
    foreach ($doms as $dom) {
        $given = json_decode((string)$read->value('SELECT given FROM rita_design_probe WHERE domain = ? ORDER BY n LIMIT 1', [$dom]), true) ?: [];
        $base = $des->solve($dom, $given);
        if (!in_array($base['state'], ['done', 'violated'], true)) continue;
        $agg['domains']++;
        $g = $h->quantityGraph($dom);
        $goals = array_filter(explode(' ', (string)$read->value('SELECT goals FROM rita_design_domain WHERE domain = ?', [$dom])));
        $pairs = [];
        if (isset($opt['ask'])) {
            [$wa, $wb] = array_map('trim', explode('|', (string)$opt['ask']));
            // Источник — вход (что меняем), цель — сначала цели области, потом расчётные величины (что получаем).
            $find = function (string $w, bool $target) use ($g, $goals) {
                if (isset($g['edges'][$w]) || isset($g['unit'][$w]) || in_array($w, $goals, true)) return $w;   // имя величины прямо
                $hit = array_keys(array_filter($g['title'], fn($ti) => mb_stripos($ti, $w) !== false));
                usort($hit, fn($a, $b) => ($target ? [!in_array($a, $goals, true), ($g['kind'][$a] ?? '') !== 'calc', strlen($a)] : [($g['kind'][$a] ?? '') !== 'input', strlen($a)])
                    <=> ($target ? [!in_array($b, $goals, true), ($g['kind'][$b] ?? '') !== 'calc', strlen($b)] : [($g['kind'][$b] ?? '') !== 'input', strlen($b)]));
                return $hit[0] ?? null;
            };
            $va = $find($wa, false); $vb = $find($wb, true);
            printf("  вопрос: «%s» → %s; «%s» → %s\n", $wa, $va ?? 'нет величины', $wb, $vb ?? 'нет величины');
            if ($va === null || $vb === null) { $h->journal($sid, $wa, 'affects', ['value' => $wb, 'score' => 0, 'state' => 'HYPOTHESIS', 'category' => 'no-data', 'gen' => 'quantity_chain', 'evidence' => [$va ? '' : "missing:$wa", $vb ? '' : "missing:$wb"]]); echo '  итог: no-data — ', json_encode($h->journalSummary()), "\n"; exit(0); }
            $pairs = [[$va, $vb]];
        } else foreach ($given as $in => $v) if ($num($v) !== null && (float)$v != 0.0) foreach ($goals as $go) $pairs[] = [$in, $go];
        foreach ($pairs as [$in, $go]) {
            $agg['pairs']++;
            $ch = $h->quantityChain($g, $in, $go);
            if ($ch === null) continue;
            $agg['chain']++; $L = count($ch) - 1; $agg['len'][$L] = ($agg['len'][$L] ?? 0) + 1; if ($L <= 6) $agg['le6']++;
            $y0 = $num($base['values'][$go] ?? null);
            $g2 = $given; $g2[$in] = (float)$given[$in] * 1.1;
            $r2 = $des->solve($dom, $g2); $y1 = $num($r2['values'][$go] ?? null);
            if ($y0 === null || $y1 === null || $y0 == 0.0) { $agg['no_algorithm']++; continue; }
            $agg['number']++;
            $E = (($y1 - $y0) / $y0) / 0.1;
            // Нулевая упругость при ×1,1 часто — округление по ряду размеров, а не отсутствие влияния (П-65, E-74): упругость
            // по дуге ×2; вход не управляет целью, только если цель не меняется и там.
            if (abs($E) < 1e-6) {
                $r3 = $des->solve($dom, [$in => (float)$given[$in] * 2] + $given); $y2 = $num($r3['values'][$go] ?? null);
                if ($y2 !== null && abs($y2 - $y0) > 1e-9) { $E = ($y2 - $y0) / $y0; $agg['step'] = ($agg['step'] ?? 0) + 1; }
                else $agg['zero']++;
            }
            if (isset($opt['ask']) || ($dom === ($opt['show'] ?? '') && abs($E) > 1e-6)) {
                printf("  %s → %s: %d звеньев, упругость %+.2f (%s %s → %s %s)\n", $in, $go, $L, $E, round((float)$given[$in], 3), $g['unit'][$in] ?? '', round($y0, 3), $g['unit'][$go] ?? '');
                foreach ($ch as [$v, $e]) printf("      %s%s [%s]\n", $v, $e ? " = $e" : '', $g['unit'][$v] ?? '?');
            }
        }
    }
    ksort($agg['len']);
    echo json_encode($agg), "\n"; exit(0);
}
if (isset($opt['configs'])) {
    // И-7 (образ Бира): конфигурации управления по состояниям для всех классов с переходами.
    $h = new RitaHypothesis($read, ':memory:', ['hops' => 1]);
    $sid = $h->open('configs', ['obj:thing'], []);
    $agg = ['classes' => 0, 'multi' => 0, 'changes' => 0, 'same' => 0, 'with_core' => 0, 'no_control' => 0];
    foreach (array_column($read->rows('SELECT DISTINCT class FROM rita_state_trans ORDER BY class'), 'class') as $c) {
        $r = $h->configurations($sid, (string)$c); $agg['classes']++;
        if ($r['with_control'] === 0) { $agg['no_control']++; continue; }
        if ($r['with_control'] > 1) { $agg['multi']++; $agg['changes'] += (int)$r['structure_changes']; $agg['same'] += (int)$r['same_structure']; $agg['with_core'] += (int)($r['core'] !== []); }
        if ((string)$c === ($opt['configs'] === true ? 'obj:airplane' : $opt['configs'])) {
            foreach ($r['states'] as $s => $x) printf("  %s: управляют %s\n", $s, $x['control'] ? implode(', ', $x['control']) : '—');
            printf("  стержень: %s; местные: %s\n", implode(', ', $r['core']) ?: '—', implode(', ', $r['local']));
        }
    }
    echo json_encode($agg), "\n"; exit(0);
}
if (isset($opt['checks'])) {
    // И-5: заведомо неверные гипотезы (вид — часть рода, значение не того вида, противоречие сомнению, обратная часть)
    // и верные (отложенные строки) — через одни проверки. → пропущено неверных, отвергнуто верных
    $h = new RitaHypothesis($read, ':memory:', ['hops' => 1]);
    $bad = []; $good = [];
    foreach ($rows as $r0) {
        $s = (string)$r0['subj'];
        $g = $mem->value("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'is_a' LIMIT 1", [$s]);
        if ($g && count($bad) < 25) $bad[] = [$s, 'has_part', (string)$g, 'kind_part'];
        if ($isHold($s, $r0['rel'], $r0['obj']) && count($good) < 100) $good[] = [$s, $r0['rel'], (string)$r0['obj']];
    }
    foreach ($mem->rows("SELECT subj, rel, obj FROM rita_relation WHERE rel = 'can' AND status = 'kb' LIMIT 25") as $r0) $bad[] = [$r0['subj'], 'has_part', $r0['obj'], 'range'];
    foreach ($mem->rows("SELECT subj, obj FROM rita_relation WHERE rel = 'has_part' AND status = 'kb' LIMIT 25") as $r0) $bad[] = [$r0['obj'], 'has_part', $r0['subj'], 'contradiction'];
    foreach (array_slice(array_keys($read->doubtedEdges()), 0, 25) as $d) { [$a1, $a2, $a3] = explode('|', $d); $bad[] = [$a1, $a2, $a3, 'contradiction']; }
    $sid = $h->open('checks', ['obj:thing'], fn($a, $b, $c) => $isHold($a, $b, $c));
    $miss = 0; $rej = 0; $byKind = [];
    foreach ($bad as [$a1, $a2, $a3, $kind]) { [$st] = $h->check($sid, $a1, $a2, $a3, 'activation', 0.5); $byKind[$kind][$st === 'REJECTED' || $st === 'KNOWN' ? 'caught' : 'missed'] = ($byKind[$kind][$st === 'REJECTED' || $st === 'KNOWN' ? 'caught' : 'missed'] ?? 0) + 1; if ($st !== 'REJECTED' && $st !== 'KNOWN') $miss++; }
    foreach ($good as [$a1, $a2, $a3]) { [$st, , $c] = $h->check($sid, $a1, $a2, $a3, 'activation', 0.5); if ($st === 'REJECTED') { $rej++; printf("  верное отвергнуто: %s %s %s — %s\n", $a1, $a2, $a3, implode(',', array_keys(array_filter($c, fn($x) => !$x)))); } }
    printf("И-5: неверных %d — пропущено %d %s; верных %d — отвергнуто %d\n", count($bad), $miss, json_encode($byKind), count($good), $rej);
    exit(0);
}
$set = [];
foreach (array_filter(explode(',', (string)($opt['set'] ?? ''))) as $kv) { [$k, $v] = explode(':', $kv); $set[$k] = (float)$v; }
$hyp = new RitaHypothesis($read, (string)($opt['own'] ?? ':memory:'), $set);
$meta = isset($opt['meta']) ? new RitaMeta($hyp) : null;
// П-60: --phase=learn — задачи первой половины (по третьему хешу) только загружают свои догадки в собственную картину
// мира; --phase=use — мера на второй половине (с own_picture:1 — с картиной, без — без неё).
$phase = $opt['phase'] ?? null;
if ($phase !== null) $groups = array_filter($groups, fn($k) => (crc32('y' . $k) % 2 === 0) === ($phase === 'learn'), ARRAY_FILTER_USE_KEY);

// Скрытое в копии — ровно то же, что скрыто у А (все отложенные строки целевых связей), в --strict — ещё обратные.
$hide = function (string $s, string $r, string $o) use ($isHold, $strict, $inv): bool {
    if ($isHold($s, $r, $o)) return true;
    if ($strict && isset($inv[$r]) && $isHold($o, $inv[$r], $s)) return true;
    return false;
};
$score = function (array $truth, array $ranked): array {
    $res = [];
    foreach ($truth as $o) { $r = array_search($o, $ranked, true); $res[] = $r === false ? null : $r; }
    return $res;
};
$m = ['A' => [], 'B' => [], 'B+' => []];
$add = function (string $v, array $ranks, ?string $top, array $truth) use (&$m) {
    foreach ($ranks as $r) { $m[$v]['n'] = ($m[$v]['n'] ?? 0) + 1; $m[$v]['h1'] = ($m[$v]['h1'] ?? 0) + ($r === 0); $m[$v]['h3'] = ($m[$v]['h3'] ?? 0) + ($r !== null && $r < 3); $m[$v]['mrr'] = ($m[$v]['mrr'] ?? 0) + ($r === null ? 0 : 1 / ($r + 1)); }
    $m[$v]['groups'] = ($m[$v]['groups'] ?? 0) + 1;
    if ($top !== null) { $m[$v]['proposed'] = ($m[$v]['proposed'] ?? 0) + 1; if (!in_array($top, $truth, true)) $m[$v]['wrong'] = ($m[$v]['wrong'] ?? 0) + 1; }
};
$act20 = 0; $actN = 0; $rejTrue = 0; $nTrue = 0; $tB = 0.0; $maxB = 0.0; $nodes = 0; $show = (int)($opt['show'] ?? 0); $shown = 0;
$only = $opt['only'] ?? null;
foreach ($groups as $k => $truth) {
    [$s, $r] = explode('|', $k);
    if (isset($A[$k])) { $ra = array_column($A[$k], 0); $add('A', $score($truth, $ra), $ra[0] ?? null, $truth); }
    foreach (['B' => false, 'B+' => true] as $v => $withBase) {
        if ($only !== null && $only !== $v) continue;
        $hyp->useBase($withBase ? fn($ss, $rr) => array_map(fn($x) => ['value' => $x[0], 'score' => $x[1]], $A["$ss|$rr"] ?? []) : null);
        $tb = microtime(true);
        $sid = $hyp->open("mask:$k", [$s], $hide, "predict $r");
        $nodes = max($nodes, $hyp->slice($sid)['nodes']);
        $p = $hyp->propose($sid, $s, $r, 20);
        if ($v === 'B') {
            $act = array_keys($hyp->activate($sid, [$s]));
            $pre = $r === 'has_part' || $r === 'made_of' ? 'obj:' : 'act:';
            $act = array_slice(array_values(array_filter($act, fn($x) => str_starts_with((string)$x, $pre))), 0, 20);
            foreach ($truth as $o) { $actN++; if (in_array($o, $act, true)) $act20++; }
        }
        $dt = microtime(true) - $tb; $tB += $dt; $maxB = max($maxB, $dt);
        $passed = array_values(array_filter($p, fn($x) => $x['passed']));
        if ($v === ($only ?? 'B')) {
            $nTrue += count($truth);
            foreach ($p as $x) if (in_array($x['value'], $truth, true) && $x['state'] === 'REJECTED') {
                $rejTrue++;
                if (isset($opt['why'])) printf("  отвергнуто верное: %s %s %s — %s\n", $s, $r, $x['value'], implode(',', array_keys(array_filter($x['checks'], fn($c) => !$c))));
            }
        }
        // П-64: доработка — подозрительная первая гипотеза уступает место первому обоснованному варианту из следующих четырёх.
        if (isset($opt['refine']) && $v === 'B+' && isset($passed[0])) {
            $m0 = (new RitaMeta($hyp))->analyze($sid, $s, $r, $passed[0], array_slice($passed, 1));
            if ($m0['verdict'] === 'suspect') foreach (array_slice($passed, 1, (int)$opt['refine'] ?: 4, true) as $i => $alt) {
                $mi = (new RitaMeta($hyp))->analyze($sid, $s, $r, $alt, array_slice($passed, $i + 1));
                if ($mi['verdict'] === 'grounded') { array_splice($passed, $i, 1); array_unshift($passed, $alt); $refined = ($refined ?? 0) + 1; break; }
            }
        }
        $ranked = array_column($passed, 'value');
        $add($v, $score($truth, $ranked), $passed[0]['value'] ?? null, $truth);
        foreach (array_slice($passed, 0, 3) as $x) $hyp->journal($sid, $s, $r, $x, in_array($x['value'], $truth, true) ? 'hit' : '');
        if ($phase === 'learn' && isset($passed[0]) && $meta === null) $hyp->remember($s, $r, $passed[0]['value'], (float)$passed[0]['score'], $v);
        if ($meta !== null && isset($passed[0]) && $v === ($only ?? 'B+')) {
            $an = $meta->analyze($sid, $s, $r, $passed[0], array_slice($passed, 1));
            $meta->journal($s, $r, $passed[0]['value'], $an, in_array($passed[0]['value'], $truth, true) ? 'hit' : 'miss');
            // П-60 с фильтром надсмысла: в собственную картину — только обоснованные.
            if ($phase === 'learn' && $an['verdict'] === 'grounded') $hyp->remember($s, $r, $passed[0]['value'], (float)$passed[0]['score'], 'meta:grounded');
            if ($shown < $show) { $shown++; echo "  РАЗБОР $s $r {$passed[0]['value']} (" . (in_array($passed[0]['value'], $truth, true) ? 'верно' : 'неверно') . '): ' . json_encode(['verdict' => $an['verdict'], 'flaws' => $an['flaws'], 'cause' => $an['cause'], 'consequence' => $an['consequence']], JSON_UNESCAPED_UNICODE) . "\n"; }
        }
        if ($shown < $show && $v === ($only ?? 'B')) { $shown++; printf("  %s ? → %s; Б: %s\n", $k, implode(',', $truth), implode(', ', array_map(fn($x) => $x['value'] . '(' . $x['state'][0] . ')', array_slice($passed, 0, 3)))); }
        $hyp->close($sid);
    }
}
$after = kbHash($mem);
$changed = array_keys(array_filter($after, fn($h, $t) => ($before[$t] ?? null) !== $h, ARRAY_FILTER_USE_BOTH));
printf("Задач %d (групп %d), часть %s%s; доступ к базе: %s\n", count($tasks), count($groups), $part, $strict ? ', строго (скрыта и обратная связь)' : '', $read->mode());
foreach ($m as $v => $x) {
    if (empty($x['n'])) continue;
    printf("  %-3s hit@1 %5.1f %%  hit@3 %5.1f %%  MRR %.3f  полезных(в первых 3) %d  ошибочных первых %d из %d предложенных (%.1f %%)\n", $v,
        100 * $x['h1'] / $x['n'], 100 * $x['h3'] / $x['n'], $x['mrr'] / $x['n'], $x['h3'], $x['wrong'] ?? 0, $x['proposed'] ?? 0, 100 * ($x['wrong'] ?? 0) / max(1, $x['proposed'] ?? 0));
}
printf("  И-2 активация: скрытое значение в первых 20 — %.1f %% (%d из %d)\n", 100 * $act20 / max(1, $actN), $act20, $actN);
printf("  И-5 отвергнуто проверками верных значений: %d из %d (%.1f %%)\n", $rejTrue, $nTrue, 100 * $rejTrue / max(1, $nTrue));
$runs = count($groups) * ($only ? 1 : 2);
printf("  И-10 время Б: в среднем %.0f мс, наибольшее %.0f мс на задачу; наибольший срез %d узлов; А: %.0f мс на задачу (кэш)\n", 1000 * $tB / max(1, $runs), 1000 * $maxB, $nodes, 1000 * ($A['_time'] ?? 0) / max(1, count($A) - 1));
if (isset($opt['refine'])) printf("  Доработка: заменено первых гипотез %d\n", $refined ?? 0);
if ($meta !== null) printf("  Надсмысл (вердикт/изъян: [гипотез, доля верных]): %s\n", json_encode($meta->summary(), JSON_UNESCAPED_UNICODE));
printf("  Журнал: %s\n", json_encode($hyp->journalSummary(), JSON_UNESCAPED_UNICODE));
printf("  И-1 база после прогона: изменено таблиц %d из %d%s (хеш %.1f с)\n", count($changed), count($after), $changed ? ' — ' . implode(', ', $changed) : '', $tHash);
