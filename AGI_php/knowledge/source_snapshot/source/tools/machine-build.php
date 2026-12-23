<?php
declare(strict_types=1);

/**
 * Сборка программ минимальной машины в память (Rita/docs/03-MACHINE.md, раздел 3): текст Rita/machine/programs/*.rmp →
 * проверка загрузчиком и собственными примерами (test/expect) → Rita/kb/99-brain-machine.sql — схема таблиц
 * rita_mprog, rita_mstep, rita_mtest и строки программ. Файл разворачивает память мозга (RitaMemory::deploy).
 *
 *   php Rita/tools/machine-build.php           — собрать
 *   php Rita/tools/machine-build.php --check   — файл совпадает с текстами программ, примеры проходят
 *
 * Строки файла помечены source = 'kb:99-brain-machine': перед загрузкой файл удаляет свои прежние строки, поэтому
 * убранная из папки программа исчезает и из памяти, а выученные версии (другой source) остаются.
 */
require_once dirname(__DIR__) . '/brain/knowledge/rules/RitaMachine.php';

const SOURCE = 'kb:99-brain-machine';
$root = dirname(__DIR__, 2);
$out = $root . '/Rita/kb/99-brain-machine.sql';
$programs = [];
foreach (glob($root . '/Rita/machine/programs/*.rmp') ?: [] as $file) {
    try { $programs[] = RitaMachineText::parse((string)file_get_contents($file)); }
    catch (InvalidArgumentException $e) { fwrite(STDERR, basename($file) . ': ' . $e->getMessage() . "\n"); exit(1); }
}
usort($programs, static fn($a, $b) => [$a['id'], $a['version']] <=> [$b['id'], $b['version']]);

// Собственные примеры каждой программы — на машине без памяти: программы с чтением памяти проверяет набор Rita/machine/tests.
$machine = new RitaMachine($programs);
$bad = 0;
foreach ($programs as $p) {
    foreach ($p['tests'] as $t) {
        $r = $machine->run($p['id'] . '@' . $p['version'], json_decode($t['input'], true));
        $want = json_decode($t['expect'], true);
        $got = json_decode(json_encode($r['outputs'], JSON_UNESCAPED_UNICODE), true);
        if ($r['status'] !== 'ok' || array_intersect_key($got, $want) != $want) {
            fwrite(STDERR, "{$p['id']}@{$p['version']} {$t['id']}: {$r['status']} " . json_encode($r['outputs'], JSON_UNESCAPED_UNICODE) . "\n");
            $bad++;
        }
    }
}
if ($bad) exit(1);

$q = static function (mixed $v): string {
    if (is_int($v)) return (string)$v;
    $s = (string)$v;
    // MySQL и SQLite по-разному читают обратную косую черту в строке SQL: в данных машины её быть не должно.
    if (str_contains($s, '\\')) { fwrite(STDERR, "обратная косая черта в данных: {$s}\n"); exit(1); }
    return "'" . str_replace("'", "''", $s) . "'";
};
$insert = static function (string $table, array $row) use ($q): string {
    return "REPLACE INTO {$table} (" . implode(', ', array_keys($row)) . ') VALUES (' . implode(', ', array_map($q, $row)) . ');';
};

$sql = <<<'SQL'
-- Рита: минимальная машина — программы-данные, их шаги и примеры (Rita/docs/03-MACHINE.md, раздел 3; D-235q).
-- Файл собирает php Rita/tools/machine-build.php из Rita/machine/programs/*.rmp — правьте тексты программ, а не этот файл.
-- Машина исполняет только команды закрытого набора в бюджете шагов и ячеек (Rita/brain/knowledge/rules/RitaMachine.php);
-- PHP из базы не исполняется. Включение новой версии — через реестр: кандидат → проверка → подтверждение → активация.

-- M1. Программа (заголовок). mem_reads / mem_writes — таблицы, которые программа читает и пишет.
CREATE TABLE IF NOT EXISTS rita_mprog (
  id            VARCHAR(80) NOT NULL,
  version       INTEGER NOT NULL,
  kind          VARCHAR(16) NOT NULL,
  title_ru      VARCHAR(200) NOT NULL,
  inputs        TEXT NOT NULL,
  outputs       TEXT NOT NULL,
  mem_reads     TEXT NOT NULL,
  mem_writes    TEXT NOT NULL,
  budget_steps  INTEGER NOT NULL,
  budget_cells  INTEGER NOT NULL,
  status        VARCHAR(16) NOT NULL,
  origin        VARCHAR(16) NOT NULL,
  source        VARCHAR(80) NOT NULL DEFAULT 'kb',
  rev           VARCHAR(40) NOT NULL,
  hash          VARCHAR(64) NOT NULL,
  PRIMARY KEY (id, version)
);

-- M2. Шаги программы: метка, команда, операнды в канонической записи, примечание.
CREATE TABLE IF NOT EXISTS rita_mstep (
  prog     VARCHAR(80) NOT NULL,
  version  INTEGER NOT NULL,
  n        INTEGER NOT NULL,
  label    VARCHAR(40) NOT NULL DEFAULT '',
  op       VARCHAR(12) NOT NULL,
  args     TEXT NOT NULL,
  note_ru  TEXT,
  PRIMARY KEY (prog, version, n)
);

-- M3. Проверочные примеры программы: вход и ожидаемые выходы (JSON).
CREATE TABLE IF NOT EXISTS rita_mtest (
  prog     VARCHAR(80) NOT NULL,
  version  INTEGER NOT NULL,
  id       VARCHAR(40) NOT NULL,
  input    TEXT NOT NULL,
  expect   TEXT NOT NULL,
  note_ru  TEXT,
  PRIMARY KEY (prog, version, id)
);

SQL;
$label = $q(SOURCE);
$sql .= "\n-- Прежние строки этого файла.\n";
$sql .= "DELETE FROM rita_mtest WHERE EXISTS (SELECT 1 FROM rita_mprog p WHERE p.id = rita_mtest.prog AND p.version = rita_mtest.version AND p.source = {$label});\n";
$sql .= "DELETE FROM rita_mstep WHERE EXISTS (SELECT 1 FROM rita_mprog p WHERE p.id = rita_mstep.prog AND p.version = rita_mstep.version AND p.source = {$label});\n";
$sql .= "DELETE FROM rita_mprog WHERE source = {$label};\n";
foreach ($programs as $p) {
    $rows = RitaMachineText::rows($p, 'active', 'human', SOURCE, 'kb');
    $sql .= "\n-- {$p['id']}@{$p['version']} — {$p['title']}\n";
    $sql .= $insert('rita_mprog', $rows['prog']) . "\n";
    foreach ($rows['steps'] as $s) $sql .= $insert('rita_mstep', $s) . "\n";
    foreach ($rows['tests'] as $t) $sql .= $insert('rita_mtest', $t) . "\n";
}

if (in_array('--check', $argv, true)) {
    if (!is_file($out) || file_get_contents($out) !== $sql) { fwrite(STDERR, "Rita/kb/99-brain-machine.sql устарел: php Rita/tools/machine-build.php\n"); exit(1); }
    echo 'Машина: ' . count($programs) . " программ, файл совпадает с текстами.\n";
    exit(0);
}
file_put_contents($out, $sql);
echo 'Машина: ' . count($programs) . ' программ → Rita/kb/99-brain-machine.sql (' . round(strlen($sql) / 1024) . " КБ).\n";
