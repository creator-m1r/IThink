<?php
declare(strict_types=1);
/**
 * Модули мышления Риты (D-518m) — учёт супервизора: php Rita/tools/mind-hook.php list | add <id> <стадия> <файл> <функция> [описание] | on <id> | off <id>
 *   | gate <id> <регулярное выражение> — ворота маршрутизатора (пусто — модуль работает всегда, D-576m)
 *   | export — выгрузить модули и маршруты в Rita/kb/99-mind-hooks.sql (чтобы пересборка памяти их не потеряла)
 * Код модуля пишет Рита по шифру (Rita/learn/mind/*.cipher → Rita/var/code/cipher), включает его супервизор.
 */
putenv('RITA_AUTOSYNC=off');
require __DIR__ . '/../brain/core/think/RitaThink.php';
$m = RitaMemory::open(getenv('RITA_DB') ?: null);
$m->exec((string)file_get_contents(__DIR__ . '/../kb/99-mind-hooks.sql'));
[$cmd, $a] = [$argv[1] ?? 'list', array_slice($argv, 2)];
if ($cmd === 'add' && count($a) >= 4) $m->exec("REPLACE INTO rita_mind_hook (id, stage, file, fn, status, note) VALUES (?, ?, ?, ?, 'on', ?)", [$a[0], $a[1], $a[2], $a[3], $a[4] ?? '']);
elseif (($cmd === 'on' || $cmd === 'off') && isset($a[0])) $m->exec('UPDATE rita_mind_hook SET status = ?, errs = 0 WHERE id = ?', [$cmd, $a[0]]);
elseif ($cmd === 'gate' && isset($a[0])) {
    $m->exec('CREATE TABLE IF NOT EXISTS rita_mind_gate (id TEXT PRIMARY KEY, gate TEXT NOT NULL)');
    $g = (string)($a[1] ?? '');
    if ($g !== '' && @preg_match('~' . str_replace('~', '\\~', $g) . '~iu', '') === false) { fwrite(STDERR, "плохое регулярное выражение\n"); exit(2); }
    if ($g === '') $m->exec('DELETE FROM rita_mind_gate WHERE id = ?', [$a[0]]); else $m->exec('REPLACE INTO rita_mind_gate (id, gate) VALUES (?, ?)', [$a[0], $g]);
}
elseif ($cmd === 'export') {
    $f = __DIR__ . '/../kb/99-mind-hooks.sql'; $s = (string)file_get_contents($f);
    $mark = '-- Зарегистрированные модули (D-546m)';
    $q = fn($v) => "'" . str_replace("'", "''", (string)$v) . "'";
    $hooks = array_map(fn($r) => '  (' . implode(', ', [$q($r['id']), $q($r['stage']), $q($r['file']), $q($r['fn']), "'on'", $q($r['note'])]) . ')', $m->rows('SELECT * FROM rita_mind_hook ORDER BY id'));
    $m->exec('CREATE TABLE IF NOT EXISTS rita_mind_gate (id TEXT PRIMARY KEY, gate TEXT NOT NULL)');
    $gates = array_map(fn($r) => '  (' . $q($r['id']) . ', ' . $q($r['gate']) . ')', $m->rows('SELECT id, gate FROM rita_mind_gate ORDER BY id'));
    $out = substr($s, 0, (int)strpos($s, $mark)) . $mark . ": при пересборке памяти включаются снова; код — сборкой шифров Rita/learn/mind.\n"
        . "INSERT OR IGNORE INTO rita_mind_hook (id, stage, file, fn, status, note) VALUES\n" . implode(",\n", $hooks) . ";\n\n"
        . "-- Маршруты (D-576m): ворота модулей — признаки реплики, при которых модуль нужен (регулярное выражение, без учёта регистра);\n"
        . "-- модуля нет здесь — он работает всегда. Кто на что отвечает — одной таблицей; исправлять маршрут — только здесь.\n"
        . "CREATE TABLE IF NOT EXISTS rita_mind_gate (id TEXT PRIMARY KEY, gate TEXT NOT NULL);\n"
        . ($gates !== [] ? "REPLACE INTO rita_mind_gate (id, gate) VALUES\n" . implode(",\n", $gates) . ";\n" : '');
    file_put_contents($f, $out);
    echo 'выгружено: модулей ', count($hooks), ', маршрутов ', count($gates), "\n"; exit(0);
}
$gt = [];
try { foreach ($m->rows('SELECT id, gate FROM rita_mind_gate') as $g) $gt[$g['id']] = $g['gate']; } catch (Throwable) { }
foreach ($m->rows('SELECT * FROM rita_mind_hook ORDER BY id') as $r) printf("%-14s %-6s %-4s n=%d wp=%d wn=%d good=%d bad=%d  %s:%s  %s%s\n", $r['id'], $r['stage'], $r['status'], $r['n'], $r['wp'], $r['wn'], (int)($r['good'] ?? 0), (int)($r['bad'] ?? 0), $r['file'], $r['fn'], (string)$r['note'], isset($gt[$r['id']]) ? '  [ворота: ' . $gt[$r['id']] . ']' : '');
