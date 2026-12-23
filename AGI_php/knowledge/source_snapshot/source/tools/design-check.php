<?php
declare(strict_types=1);

/**
 * Проверка области по контракту (D-327r, docs/product/DESIGN_CONTRACT.md): всё названо, связано, с источником, и главное — пример с
 * ответом сходится на настоящем решателе. Выдача RCL — в конце, строкой RCL: для проверки разбора.
 *   php Rita/tools/design-check.php <область> [<область>…]
 */
require __DIR__ . '/../brain/infra/RitaMemory.php';
require __DIR__ . '/../brain/competences/engineering/RitaDesigner.php';

$domains = array_slice($argv, 1);
if (!$domains) { echo "нужна область\n"; exit(2); }
$db = tempnam(sys_get_temp_dir(), 'design-check');
try { $mem = RitaMemory::open($db); $mem->deploy(); }
catch (Throwable $e) { echo 'база не собралась: ', $e->getMessage(), "\n"; @unlink($db); exit(1); }
$designer = new RitaDesigner($mem);
$err = []; $rcl = []; $warn = [];
foreach ($domains as $d) {
    $row = $mem->row('SELECT * FROM rita_design_domain WHERE domain = ?', [$d]);
    if (!$row) { $err[] = "$d: нет области"; continue; }
    if (!in_array($row['kind'], ['line', 'process', 'machine', 'node', 'joint'], true)) $err[] = "$d: вид только line, process, machine, node, joint";
    $vars = array_column($mem->rows('SELECT var FROM rita_design_var WHERE domain = ?', [$d]), 'var');
    $calcs = $mem->rows('SELECT * FROM rita_design_calc WHERE domain = ?', [$d]);
    $made = [...$vars, ...array_column($calcs, 'var')];
    $prefixes = array_column($mem->rows('SELECT prefix FROM rita_design_child WHERE domain = ?', [$d]), 'prefix');
    $seen = function (string $n) use ($made, $prefixes) { if (in_array($n, $made, true)) return true; foreach ($prefixes as $p) if (str_starts_with($n, $p . '_')) return true; return false; };
    foreach ($calcs as $c) {
        $tag = "$d/{$c['id']} {$c['var']}";
        if (($c['expr'] === '') === ($c['code'] === '')) $err[] = "$tag: нужна либо формула, либо код правила";
        if (trim((string)$c['why']) === '' || trim((string)$c['source']) === '') $err[] = "$tag: нужны закон и источник";
        if ((int)$c['verified'] !== 0 && !str_starts_with((string)$c['id'], 'g') && !str_starts_with((string)$c['id'], 'j')) $err[] = "$tag: verified ставит человек";
        if (RitaDrawRules::parse((string)$c['cond']) === null) $err[] = "$tag: условие не машинное";
        if ($c['expr'] !== '') try { foreach (RitaExpression::names((string)$c['expr']) as $n) if (!$seen($n)) $err[] = "$tag: неизвестная величина $n"; } catch (Throwable $e) { $err[] = "$tag: формула: " . $e->getMessage(); }
        foreach (['code', 'snap'] as $f) if ($c[$f] !== '' && !$mem->value('SELECT 1 FROM rita_draw_rule WHERE code = ?', [$c[$f]])) $err[] = "$tag: нет правила {$c[$f]}";
    }
    foreach (array_filter(explode(' ', (string)$row['goals'])) as $g) if (!$seen($g)) $err[] = "$d: цель $g никто не считает";
    if (in_array($row['kind'], ['machine', 'line'], true) && !$mem->value('SELECT 1 FROM rita_design_norm WHERE domain = ?', [$d])) $err[] = "$d: машине нужен перечень норм rita_design_norm";
    $probes = $mem->rows('SELECT * FROM rita_design_probe WHERE domain = ?', [$d]);
    if (!$probes) $err[] = "$d: нет примера с ответом";
    foreach ($probes as $p) {
        $given = json_decode((string)$p['given'], true); $want = json_decode((string)$p['expect'], true);
        if (!is_array($given) || !is_array($want) || trim((string)$p['why']) === '') { $err[] = "$d: пример {$p['n']}: неверный JSON или нет источника ответа"; continue; }
        $r = $designer->solve($d, $given);
        if ($r['state'] !== 'done') { $err[] = "$d: пример {$p['n']}: решатель: {$r['state']} " . json_encode(['ask' => array_column($r['ask'], 'var'), 'missing' => $r['missing'], 'limits' => array_column($r['limits'], 'why')], JSON_UNESCAPED_UNICODE); continue; }
        foreach ($want as $k => $v) {
            $have = $r['values'][$k] ?? null;
            if ($have === null || (is_numeric($v) ? abs((float)$have - (float)$v) > abs((float)$v) * (float)$p['tol'] + 1e-9 : $have !== $v)) $err[] = "$d: пример {$p['n']}: $k = " . var_export($have, true) . ", ждали $v";
        }
        $rcl[] = ['domain' => $d, 'rcl' => $r['rcl'], 'given' => $given, 'values' => $r['values']];
        // Расчётный узел без своих строк выпуска, входящий в целое (ступень передачи, вал редуктора), — тело выпускает целое (E-94).
        $calcNode = !$mem->value('SELECT 1 FROM rita_design_emit WHERE domain = ?', [$d]) && $mem->value('SELECT 1 FROM rita_design_child WHERE child = ?', [$d]);
        if (!$r['rcl'] && !$calcNode) $err[] = "$d: пример {$p['n']}: нет выпуска RCL";
        // Два разных тела под одним именем на одном уровне (П-141, E-61): строки выпуска разных исполнителей спорят — сомнение.
        $byName = [];
        foreach ($r['rcl'] as $l) if (preg_match('/(?:^|\s)name=(\S+)/', $l, $m)) $byName[$m[1]][] = $l;
        foreach ($byName as $n => $ls) if (count($ls) > 1) $warn[] = "$d: пример {$p['n']}: тело «{$n}» выпущено " . count($ls) . ' раза с разными размерами';
    }
}
@unlink($db);
foreach (array_unique($warn) as $w) echo 'предупреждение: ', $w, "\n";
if ($err) { echo implode("\n", array_slice(array_unique($err), 0, 40)), "\nИтог: ошибок ", count($err), "\n"; exit(1); }
echo 'RCL:', json_encode($rcl, JSON_UNESCAPED_UNICODE), "\nИтог: ошибок нет. Областей ", count($domains), "\n";
