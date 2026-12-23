<?php
declare(strict_types=1);
/**
 * Области-двойники (П-147, E-67): одно изделие, записанное двумя исполнителями (одинаковое название области), решается
 * обеими методиками на примерах обеих; общие величины сравниваются. Расхождение больше --tol (10 %) — место, где одна из
 * методик ошибается или упрощает; разбирает человек (сомнение), данные не правятся.
 *   php Rita/tools/twins.php [--db=<база>] [--tol=0.1] [--all]
 */
require __DIR__ . '/../brain/infra/RitaMemory.php';
require __DIR__ . '/../brain/competences/engineering/RitaDesigner.php';
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-zA-Z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$db = (string)($opt['db'] ?? '');
if ($db === '') { $db = tempnam(sys_get_temp_dir(), 'twins'); $mem = RitaMemory::open($db); $mem->deploy(); } else $mem = RitaMemory::open($db);
$tol = (float)($opt['tol'] ?? 0.1);
$des = new RitaDesigner($mem);
$pairs = $mem->rows('SELECT a.domain AS a, b.domain AS b FROM rita_design_domain a JOIN rita_design_domain b ON a.title = b.title AND a.domain < b.domain ORDER BY a.domain');
$cmp = 0; $diff = 0;
foreach ($pairs as ['a' => $a, 'b' => $b]) {
    $seen = [];
    foreach ([$a, $b] as $src) foreach ($mem->rows('SELECT n, given FROM rita_design_probe WHERE domain = ? ORDER BY n', [$src]) as $p) {
        $g = json_decode((string)$p['given'], true) ?: [];
        $ra = $des->solve($a, $g); $rb = $des->solve($b, $g);
        foreach (array_intersect_key($ra['values'], $rb['values']) as $k => $va) {
            $vb = $rb['values'][$k];
            if (array_key_exists($k, $g) || !is_numeric($va) || !is_numeric($vb)) continue;
            $cmp++;
            $r = abs((float)$va - (float)$vb) / max(1e-9, abs((float)$va), abs((float)$vb));
            if ($r <= $tol) continue;
            $diff++;
            if (!isset($seen[$k]) || isset($opt['all'])) printf("  %s ≠ %s: %s = %s / %s (%d %%, пример %s #%s)\n", $a, $b, $k, round((float)$va, 4), round((float)$vb, 4), round(100 * $r), $src, $p['n']);
            $seen[$k] = true;
        }
    }
}
printf("Двойники: пар %d, сравнений %d, расхождений больше %d %% — %d\n", count($pairs), $cmp, round(100 * $tol), $diff);
