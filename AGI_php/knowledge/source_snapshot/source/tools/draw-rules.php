<?php
declare(strict_types=1);

/**
 * Спросить систему правил инженерной графики (D-322r). Положение дел — --ctx=format=A3,scale=1:2,orient=landscape.
 *   php Rita/tools/draw-rules.php pick dimension.first_line_offset --ctx=…
 *   php Rita/tools/draw-rules.php rules dimension --ctx=…
 *   php Rita/tools/draw-rules.php plan auto_part_drawing --ctx=…
 *   php Rita/tools/draw-rules.php route auto_part_drawing --ctx=…       путь действий: значения шагов, чего не хватает
 *   php Rita/tools/draw-rules.php check dimension.first_line_offset 10 --ctx=…   верно ли значение по стандарту
 *   php Rita/tools/draw-rules.php procedures
 *   php Rita/tools/draw-rules.php conflicts      один код, одно условие — разные числа у разных строк (П-35)
 *   --system=ESKD|ISO --db=<файл.sqlite>
 */
require __DIR__ . '/../brain/infra/RitaMemory.php';
require __DIR__ . '/../brain/knowledge/rules/RitaDrawRules.php';

$cmd = $argv[1] ?? 'procedures'; $args = []; $o = [];
foreach (array_slice($argv, 2) as $a) { if (str_starts_with($a, '--')) { [$k, $v] = array_pad(explode('=', substr($a, 2), 2), 2, ''); $o[$k] = $v; } else $args[] = $a; }
$what = $args[0] ?? '';
$ctx = [];
foreach (array_filter(explode(',', (string)($o['ctx'] ?? ''))) as $pair) { [$k, $v] = array_pad(explode('=', $pair, 2), 2, ''); $ctx[$k] = $v; }
$mem = RitaMemory::open((string)($o['db'] ?? sys_get_temp_dir() . '/rita-draw-rules.sqlite')); $mem->deploy();
$r = new RitaDrawRules($mem, (string)($o['system'] ?? 'ESKD'));
$out = match ($cmd) { 'pick' => $r->pick($what, $ctx), 'rules' => $r->rules($what, $ctx), 'plan' => $r->plan($what, $ctx), 'route' => $r->route($what, $ctx), 'check' => $r->check($what, (string)($args[1] ?? ''), $ctx), 'conflicts' => $r->conflicts(), default => $r->procedures() };
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
