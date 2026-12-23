<?php
declare(strict_types=1);

/**
 * Рита проектирует (D-327r). Дано — --имя=значение.
 *   php Rita/tools/design.php solve gearbox_cyl --rpm_in=1500 --rpm_out=300 --power=5.5
 *   php Rita/tools/design.php options joint_lap joint --L=200 --W=120 --t=6     весь диапазон вариантов
 *   php Rita/tools/design.php domains
 *   --db=<файл.sqlite>
 */
require __DIR__ . '/../brain/infra/RitaMemory.php';
require __DIR__ . '/../brain/competences/engineering/RitaDesigner.php';

$cmd = $argv[1] ?? 'domains'; $args = []; $given = []; $db = sys_get_temp_dir() . '/rita-design.sqlite';
foreach (array_slice($argv, 2) as $a) {
    if (!str_starts_with($a, '--')) { $args[] = $a; continue; }
    [$k, $v] = array_pad(explode('=', substr($a, 2), 2), 2, '');
    if ($k === 'db') $db = $v; else $given[$k] = is_numeric($v) ? (float)$v : $v;
}
$mem = RitaMemory::open($db); $mem->deploy();
$d = new RitaDesigner($mem);
$out = match ($cmd) { 'solve' => $d->solve($args[0] ?? '', $given), 'options' => $d->options($args[0] ?? '', $args[1] ?? '', $given),
    default => $mem->rows('SELECT domain, kind, title FROM rita_design_domain ORDER BY kind, domain') };
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
