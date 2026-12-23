<?php
declare(strict_types=1);

/**
 * Минимальная машина Риты в терминале (Rita/docs/03-MACHINE.md): программы из памяти мозга, слова и знания — из её таблиц.
 *
 *   php Rita/tools/rita-machine.php                                   — список активных программ
 *   php Rita/tools/rita-machine.php speak.count_noun '{"n":5,"lemma":"стол"}'
 *   php Rita/tools/rita-machine.php --trace math.gcd '{"a":12,"b":8}'  — с каждым шагом и прочитанными ячейками
 *   php Rita/tools/rita-machine.php --show speak.count_form           — канонический текст программы
 *   --db=<путь к SQLite> (по умолчанию память мозга Rita/var/brain.sqlite или RITA_DB_DSN); --max-steps=N
 */
require_once dirname(__DIR__) . '/brain/knowledge/rules/RitaMachineDb.php';

$opt = ['trace' => false, 'show' => false, 'db' => null, 'max' => null];
$rest = [];
foreach (array_slice($argv, 1) as $a) {
    if ($a === '--trace') $opt['trace'] = true;
    elseif ($a === '--show') $opt['show'] = true;
    elseif (str_starts_with($a, '--db=')) $opt['db'] = substr($a, 5);
    elseif (str_starts_with($a, '--max-steps=')) $opt['max'] = (int)substr($a, 12);
    else $rest[] = $a;
}
$mem = RitaMemory::open($opt['db']);
$mem->deploy();
$programs = RitaMachine::programsFrom($mem);

if ($rest === []) {
    foreach ($programs as $p) {
        $decl = static fn($l) => implode(' ', array_map(static fn($d) => "{$d['name']}:{$d['type']}", $l)) ?: '-';
        printf("%-24s %-9s %-28s → %-20s %s\n", "{$p['id']}@{$p['version']}", $p['kind'], $decl($p['inputs']), $decl($p['outputs']), $p['title']);
    }
    exit(0);
}
$name = $rest[0];
if ($opt['show']) {
    foreach ($programs as $p) if ($name === $p['id'] || $name === "{$p['id']}@{$p['version']}") { echo RitaMachineText::format($p); exit(0); }
    fwrite(STDERR, "нет программы «{$name}»\n");
    exit(1);
}
$input = json_decode($rest[1] ?? '{}', true);
if (!is_array($input)) { fwrite(STDERR, "вход — объект JSON\n"); exit(1); }
$trace = new RitaTrace();
$r = (new RitaMachine($programs, new RitaMachineDb($mem, $trace)))->run($name, $input, array_filter(['trace' => $opt['trace'], 'maxSteps' => $opt['max']]));
$trace->step('machine', $name, $r['status']);
$r['reads'] = $trace->steps()[0]['reads'];
echo json_encode($r, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), "\n";
exit($r['status'] === 'ok' ? 0 : 2);
