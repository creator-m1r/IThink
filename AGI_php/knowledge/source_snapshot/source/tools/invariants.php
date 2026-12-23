<?php
declare(strict_types=1);
/**
 * Свойства-инварианты решателя областей проектирования (П-37, E-60): больше нагрузка — не меньше размер. Для каждого примера
 * rita_design_probe каждая входная величина-нагрузка (размерность мощности, момента, силы, массы, массового или объёмного
 * расхода — по данным dim.unit) умножается на --k (1.5), и все величины-длины (размерность L) сравниваются: уменьшение —
 * нарушение. Нарушение — не обязательно ошибка (шпонка короче при большем диаметре вала): разбирает человек по цепочке.
 *   php Rita/tools/invariants.php [--db=<база>] [--domain=<область>[,<область>…]] [--k=1.5] [--show]
 * Нарушения дают код выхода 1: design-check.mjs проверяет инвариант у каждой области (порог П-37 — инварианты обязательны).
 */
require __DIR__ . '/../brain/infra/RitaMemory.php';
require __DIR__ . '/../brain/competences/engineering/RitaDesigner.php';
require_once __DIR__ . '/../brain/knowledge/rules/RitaDims.php';

$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-zA-Z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$db = (string)($opt['db'] ?? '');
if ($db === '') { $db = tempnam(sys_get_temp_dir(), 'inv'); $mem = RitaMemory::open($db); $mem->deploy(); } else $mem = RitaMemory::open($db);
$k = (float)($opt['k'] ?? 1.5);
$dims = RitaDims::fromRows($mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'dim.unit' AND version = 1"));
$load = array_map(fn($s) => RitaDims::parseDim($s), ['M1 L2 T-3', 'M1 L2 T-2', 'M1 L1 T-2', 'M1', 'M1 T-1', 'L3 T-1', 'L3']);
$len = RitaDims::parseDim('L1');
$des = new RitaDesigner($mem);
$doms = isset($opt['domain']) ? array_filter(explode(',', (string)$opt['domain'])) : array_column($mem->rows('SELECT domain FROM rita_design_domain ORDER BY domain'), 'domain');
$st = ['probes' => 0, 'tries' => 0, 'compared' => 0, 'broken' => 0, 'stuck' => 0]; $out = [];
// Единицы всех величин области вместе с дочерними (префикс_величина).
$unitsOf = function (string $d, string $pre = '', int $depth = 0) use (&$unitsOf, $mem): array {
    if ($depth > 4) return [];
    $u = [];
    foreach ($mem->rows('SELECT var, unit FROM rita_design_var WHERE domain = ?', [$d]) as $v) $u[$pre . $v['var']] = (string)$v['unit'];
    foreach ($mem->rows('SELECT child, prefix FROM rita_design_child WHERE domain = ?', [$d]) as $c) $u += $unitsOf((string)$c['child'], $pre . $c['prefix'] . '_', $depth + 1);
    return $u;
};
foreach ($doms as $d) {
    $units = $unitsOf($d);
    $lengths = array_keys(array_filter($units, fn($u) => $dims->ofUnit($u) === $len));
    foreach ($mem->rows('SELECT n, given FROM rita_design_probe WHERE domain = ? ORDER BY n', [$d]) as $p) {
        $given = json_decode((string)$p['given'], true) ?: [];
        $base = $des->solve($d, $given); $st['probes']++;
        if (!in_array($base['state'], ['done', 'violated'], true)) continue;
        foreach ($given as $var => $val) {
            if (!is_numeric($val) || (float)$val == 0.0 || !in_array($dims->ofUnit($units[$var] ?? ''), $load, true)) continue;
            $more = $des->solve($d, [$var => (float)$val * $k] + $given); $st['tries']++;
            // Рост нагрузки не должен останавливать решатель (П-146): обрезанный ряд размеров — «нет значения в ряду».
            if (!in_array($more['state'], ['done', 'violated'], true)) { $st['stuck']++; $out[] = "предупреждение: $d #{$p['n']}: $var ×$k → решатель {$more['state']}: " . implode(', ', array_slice($more['missing'], 0, 3)); continue; }
            foreach ($lengths as $l) {
                $a = $base['values'][$l] ?? null; $b = $more['values'][$l] ?? null;
                if (!is_numeric($a) || !is_numeric($b) || $l === $var) continue;
                $st['compared']++;
                if ((float)$b < (float)$a - 1e-6 * max(1.0, abs((float)$a))) { $st['broken']++; $out[] = "$d #{$p['n']}: $var ×$k → $l " . round((float)$a, 3) . ' → ' . round((float)$b, 3); }
            }
        }
    }
}
if (isset($opt['show'])) foreach ($out as $o) echo $o, "\n";
echo "Инварианты «больше нагрузка — не меньше размер»: примеров {$st['probes']}, изменений нагрузки {$st['tries']}, сравнений длин {$st['compared']}, нарушений {$st['broken']}, остановок решателя {$st['stuck']}\n";
// Остановка — предупреждение (край каталога — честный ответ «нет значения в ряду»), нарушение монотонности — ошибка.
exit($st['broken'] ? 1 : 0);
