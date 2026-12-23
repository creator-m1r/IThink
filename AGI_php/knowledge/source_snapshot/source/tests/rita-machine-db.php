<?php
declare(strict_types=1);
// Минимальная машина на настоящей памяти мозга: развёртывание SQL-ветки в SQLite, программы из rita_mprog, слова — из
// rita_lemma и rita_ending через RitaMachineDb. Печатает JSON результатов для Rita/tests/rita-machine.test.mjs.
require_once __DIR__ . '/../brain/knowledge/rules/RitaMachineDb.php';
require_once __DIR__ . '/../brain/knowledge/rules/RitaBranch.php';

$mem = RitaMemory::open($argv[1]);
$mem->deploy();
$programs = RitaMachine::programsFrom($mem);
$out = ['programs' => array_map(static fn($p) => $p['id'] . '@' . $p['version'], $programs), 'runs' => []];
$trace = new RitaTrace();
$machine = new RitaMachine($programs, new RitaMachineDb($mem, $trace));
foreach ([['n' => 5, 'lemma' => 'стол'], ['n' => 21, 'lemma' => 'стол'], ['n' => 3, 'lemma' => 'стол'], ['n' => 2, 'lemma' => 'нет-такого-слова']] as $in) {
    $r = $machine->run('speak.count_noun', $in);
    $trace->step('machine', 'speak.count_noun@1', $r['status']);
    $out['runs'][] = ['input' => $in, 'status' => $r['status'], 'outputs' => $r['outputs'], 'steps' => $r['steps'], 'error' => $r['error']['code'] ?? null];
}
$split = $machine->run('word.split_ending', ['form' => 'столов', 'paradigm' => 'noun_m']);
$trace->step('machine', 'word.split_ending@1', $split['status']);
$out['runs'][] = ['input' => ['form' => 'столов'], 'status' => $split['status'], 'outputs' => $split['outputs'], 'steps' => $split['steps'], 'error' => $split['error']['code'] ?? null];
// Личная таблица (разговоры, рабочая память) программам машины не видна, даже если программа её объявила.
$spy = RitaMachineText::parse("prog t.spy 1\nkind test\nin -\nout r:any\nreads rita_wm\nwrites -\nbudget 10 10\n        find  r rita_wm \"x\"\n");
$denied = (new RitaMachine([$spy], new RitaMachineDb($mem)))->run('t.spy', []);
$out['private'] = ['status' => $denied['status'], 'error' => $denied['error']['code'] ?? null];
// Равносильность (03-MACHINE, раздел 8): живая таблица ветвлений мозга speak.count_form и эталонная программа машины.
$branch = new RitaBranch($mem);
$numbers = array_merge(range(0, 2000), [9999, 10011, 10021, 123456789, 1000000011, 9007199254740991]);
$diff = [];
foreach ($numbers as $n) {
    $t = $branch->decide('speak.count_form', ['n10' => $n % 10, 'n100' => $n % 100])['value'];
    $m = RitaMachineDb::call($mem, null, 'speak.count_form', ['n' => $n]);
    if (($m['outputs']['gram'] ?? null) !== $t) $diff[] = ['n' => $n, 'table' => $t, 'machine' => $m['outputs']['gram'] ?? $m['status']];
}
$out['equivalence'] = ['checked' => count($numbers), 'diff' => array_slice($diff, 0, 10)];
$out['call_missing'] = RitaMachineDb::call($mem, null, 'no.such', []);

// Исход machine:<программа> в таблице ветвлений: входы — из признаков, при неудаче — следующая строка.
$rows = [
    ['t.machine_count', 1, 1, 'has(n)', 'machine:speak.count_form', null],
    ['t.machine_count', 1, 2, '*', 'out:gen_pl', null],
    ['t.machine_split', 1, 1, 'has(form)', 'machine:word.split_ending', 'gram'],
    ['t.machine_split', 1, 2, '*', 'out:none', null],
    ['t.machine_missing', 1, 1, 'has(n)', 'machine:no.such', null],
    ['t.machine_missing', 1, 2, '*', 'out:fallback', null],
    ['t.machine_star', 1, 1, '*', 'machine:speak.count_form', null],
];
foreach ($rows as [$tbl, $v, $n, $cond, $next, $pass]) {
    $mem->exec("REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES (?, ?, ?, ?, ?, ?, '', 'test', NULL)", [$tbl, $v, $n, $cond, $next, $pass]);
}
$bt = new RitaTrace();
$b = new RitaBranch($mem, $bt);
$pickOut = static fn(array $d) => ['kind' => $d['kind'], 'value' => $d['value'], 'n' => $d['n'], 'machine' => $d['machine'] ?? null];
$out['branch'] = [
    'count_21' => $pickOut($b->decide('t.machine_count', ['n' => 21, 'other' => true])),
    'count_none' => $pickOut($b->decide('t.machine_count', ['k' => 1])),
    'count_bad' => $pickOut($b->decide('t.machine_count', ['n' => 'двадцать'])),
    'split' => $pickOut($b->decide('t.machine_split', ['form' => 'столов', 'paradigm' => 'noun_m'])),
    'split_fail' => $pickOut($b->decide('t.machine_split', ['form' => 'xyz', 'paradigm' => 'no_such_paradigm'])),
    'missing' => $pickOut($b->decide('t.machine_missing', ['n' => 5])),
];
$bt->step('branch', 't.machine_count@1', 'ok');
$out['branch_reads'] = $bt->steps()[0]['reads'];
try { $b->table('t.machine_star'); $out['branch_star'] = 'accepted'; }
catch (RuntimeException $e) { $out['branch_star'] = 'rejected'; }
$out['trace'] = $trace->steps();
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), "\n";
