<?php
declare(strict_types=1);
/**
 * Запас решения по нагрузке (П-216, робастность): размеры, которые решатель области выбрал для примера rita_design_probe
 * (рассчитанные величины размерности длины), закрепляются, а каждая входная нагрузка (мощность, момент, сила, масса,
 * расход — как в invariants.php) растёт на 2, 5, 10, 20, 50 %. Первый рост, при котором закреплённая конструкция нарушает
 * ограничение области (rita_design_limit), — её запас. Закрепляется и всё выбранное из ряда (snap: двигатель, типоразмер). Запас меньше --min (5 %) — «хрупкое» решение: работает только
 * в номинале. Размеры дочерних областей закрепляются заданным «префикс_величина» (RitaDesigner::solve).
 *   php Rita/tools/robust.php [--db=<база>] [--domain=<область>[,<область>…]] [--min=5] [--show]
 * Код выхода 0 всегда: хрупкость — сведения для разбора человеком (норма может требовать именно минимальный размер).
 */
require __DIR__ . '/../brain/infra/RitaMemory.php';
require __DIR__ . '/../brain/competences/engineering/RitaDesigner.php';
require_once __DIR__ . '/../brain/knowledge/rules/RitaDims.php';

$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-zA-Z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$db = (string)($opt['db'] ?? '');
if ($db === '') { $db = tempnam(sys_get_temp_dir(), 'rob'); $mem = RitaMemory::open($db); $mem->deploy(); } else $mem = RitaMemory::open($db);
$min = (float)($opt['min'] ?? 5);
$steps = [2, 5, 10, 20, 50];
$dims = RitaDims::fromRows($mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'dim.unit' AND version = 1"));
$load = array_map(fn($s) => RitaDims::parseDim($s), ['M1 L2 T-3', 'M1 L2 T-2', 'M1 L1 T-2', 'M1', 'M1 T-1', 'L3 T-1', 'L3']);
$len = RitaDims::parseDim('L1');
$des = new RitaDesigner($mem);
$doms = isset($opt['domain']) ? array_filter(explode(',', (string)$opt['domain'])) : array_column($mem->rows('SELECT domain FROM rita_design_domain ORDER BY domain'), 'domain');
$st = ['probes' => 0, 'tries' => 0, 'fragile' => 0, 'held' => 0]; $out = []; $hist = array_fill_keys(array_map('strval', [...$steps, '>50']), 0);
foreach ($doms as $d) {
    // Величины области вместе с дочерними (префикс_величина), как в invariants.php: решение конструкции — размеры
    // и всё, что выбрано из ряда (snap: двигатель, типоразмер); иначе рост нагрузки на 2 % переводит двигатель на
    // следующую ступень, и закреплённый вал проверяется по моменту нового двигателя (E-94).
    $sizes = []; $units = [];
    $walk = function (string $dm, string $pre, int $depth) use (&$walk, &$sizes, &$units, $mem, $dims, $len): void {
        if ($depth > 4) return;
        // Большинство рассчитанных величин без строки rita_design_var (единица неизвестна): решение — выбор из ряда (snap)
        // и целое число штук (ceil, floor, round).
        $snapped = array_column($mem->rows("SELECT DISTINCT var FROM rita_design_calc WHERE domain = ? AND ((snap IS NOT NULL AND snap <> '') OR expr LIKE 'ceil(%' OR expr LIKE 'floor(%' OR expr LIKE 'round(%')", [$dm]), 'var');
        foreach ($snapped as $sv) $sizes[] = $pre . $sv;
        foreach ($mem->rows('SELECT var, unit, kind FROM rita_design_var WHERE domain = ?', [$dm]) as $v) {
            $units[$pre . $v['var']] = (string)$v['unit'];
            if ($v['kind'] === 'calc' && $dims->ofUnit((string)$v['unit']) === $len) $sizes[] = $pre . $v['var'];
        }
        foreach ($mem->rows('SELECT child, prefix FROM rita_design_child WHERE domain = ?', [$dm]) as $c) $walk((string)$c['child'], $pre . $c['prefix'] . '_', $depth + 1);
    };
    $walk($d, '', 0);
    $sizes = array_values(array_unique($sizes));
    if ($sizes === []) continue;
    foreach ($mem->rows('SELECT n, given FROM rita_design_probe WHERE domain = ? ORDER BY n', [$d]) as $p) {
        $given = json_decode((string)$p['given'], true) ?: [];
        $base = $des->solve($d, $given);
        if ($base['state'] !== 'done') continue;
        $st['probes']++;
        $fixed = [];
        foreach ($sizes as $s) if (is_numeric($base['values'][$s] ?? null)) $fixed[$s] = (float)$base['values'][$s];
        if ($fixed === []) continue;
        foreach ($given as $var => $val) {
            if (!is_numeric($val) || (float)$val <= 0.0 || !in_array($dims->ofUnit((string)($units[$var] ?? '')), $load, true)) continue;
            $st['tries']++;
            $broke = null;
            foreach ($steps as $pct) {
                $r = $des->solve($d, [$var => (float)$val * (1 + $pct / 100)] + $fixed + $given);
                if ($r['state'] === 'violated') { $broke = [$pct, $r['limits'][0]['rule'] ?? '?']; break; }
            }
            $hist[$broke === null ? '>50' : (string)$broke[0]]++;
            if ($broke === null) { $st['held']++; continue; }
            if ($broke[0] < $min) { $st['fragile']++; $out[] = "$d #{$p['n']}: $var +{$broke[0]} % → нарушено {$broke[1]} (размеры " . implode(', ', array_keys($fixed)) . ' закреплены)'; }
        }
    }
}
if (isset($opt['show'])) foreach ($out as $o) echo $o, "\n";
echo "Запас по нагрузке (П-216): примеров {$st['probes']}, нагрузок {$st['tries']}, хрупких (запас < {$min} %) {$st['fragile']}, держат +50 % {$st['held']}; распределение запаса: "
    . implode(', ', array_map(fn($k, $v) => ($k === '>50' ? '>50' : "≤$k") . " % — $v", array_keys($hist), $hist)) . "\n";
exit(0);
