<?php
declare(strict_types=1);
/**
 * Динамическая сцена (Rita/docs/59-DYNAMICS.md): совмещение сущностей, среды исполнения и процесса — ход во времени.
 *   php Rita/tools/dynamics.php --process=proc:towing --env=exec:moon_surface --roles=agent:obj:tow_truck,object:obj:car,tool:obj:thing
 *        --set=agent.F_max:60000,agent.k:4000,object.mu:4,tool.F_break:50000 [--t=30] [--dt=0.5] [--json]
 *   php Rita/tools/dynamics.php --list   — среды, процессы, роли
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z_]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$m = RitaMemory::open((string)($opt['db'] ?? sys_get_temp_dir() . '/rita-dynamics.sqlite'));
$m->deploy(null, sys_get_temp_dir() . '/rita-dynamics-memory');
$d = new RitaDynamics($m, new RitaWorld($m, new RitaTrace()));
if (isset($opt['list'])) {
    foreach ($m->rows('SELECT id, name_ru, parent FROM rita_exec_env ORDER BY id') as $e) echo "{$e['id']}  {$e['name_ru']}  " . json_encode($d->envParams((string)$e['id']), JSON_UNESCAPED_UNICODE) . "\n";
    foreach ($m->rows('SELECT id, name_ru, kind FROM rita_process ORDER BY id') as $p) echo "{$p['id']}  {$p['name_ru']} ({$p['kind']})  роли: " . implode(', ', array_map(fn($r) => "{$r['role']} — {$r['title_ru']}", $m->rows('SELECT role, title_ru FROM rita_process_role WHERE process = ?', [$p['id']]))) . "\n";
    exit;
}
$kv = function (string $s): array { $o = []; foreach (array_filter(explode(',', $s)) as $x) { $p = strpos($x, ':'); if ($p !== false) $o[substr($x, 0, $p)] = substr($x, $p + 1); } return $o; };
$r = $d->run(['process' => (string)($opt['process'] ?? 'proc:towing'), 'env' => (string)($opt['env'] ?? 'exec:earth_surface'), 'roles' => $kv((string)($opt['roles'] ?? '')),
    'set' => array_map('floatval', $kv((string)($opt['set'] ?? ''))), 't_end' => (float)($opt['t'] ?? 30), 'dt' => (float)($opt['dt'] ?? 0.5)]);
echo isset($opt['json']) ? json_encode($r, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n" : RitaDynamics::narrate($r) . "\n";
