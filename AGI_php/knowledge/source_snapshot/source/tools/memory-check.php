<?php
declare(strict_types=1);

/**
 * Проверка выученного разных машин (Rita/memory/README.md): у каждой машины своя папка Rita/memory/<машина>/, и одна
 * и та же строка памяти (тот же первичный ключ) не должна иметь у двух машин разных значений — иначе знание зависит
 * от того, чья папка развернулась последней.
 *
 *   php Rita/tools/memory-check.php           — сводка по машинам и расхождения; код выхода 1, если расхождения есть
 *   php Rita/tools/memory-check.php --json    — то же JSON
 *
 * Ключи таблиц берутся из схем SQL-ветки (CREATE TABLE в Rita/kb, Rita/lex, журнал правок RitaCell). Таблица без
 * известного ключа сравнивается целыми строками и в расхождения не попадает — она перечисляется отдельно.
 */
require_once dirname(__DIR__) . '/brain/core/RitaCell.php';

function rita_memory_check(string $root, ?string $memoryRoot = null): array
{
    $memoryRoot ??= RitaMemory::memoryRoot();
    $pk = rita_memory_keys($root);
    $seen = [];          // ключ → машина → значение
    $machines = [];
    $unknown = [];
    foreach (glob($memoryRoot . '/*', GLOB_ONLYDIR) ?: [] as $dir) {
        $m = basename($dir);
        if (!preg_match('/^[a-z0-9][a-z0-9-]{0,39}$/', $m)) continue;
        $machines[$m] = ['files' => 0, 'rows' => 0, 'updates' => 0];
        foreach (glob($dir . '/*.sql') ?: [] as $file) {
            $machines[$m]['files']++;
            foreach (file($file, FILE_IGNORE_NEW_LINES) ?: [] as $line) {
                if (preg_match('/^REPLACE INTO ([a-z0-9_]+) \(([^)]*)\) VALUES \((.*)\);$/u', $line, $x)) {
                    $machines[$m]['rows']++;
                    $cols = array_map('trim', explode(',', $x[2]));
                    $vals = rita_sql_values($x[3]);
                    if (count($cols) !== count($vals)) continue;
                    $row = array_combine($cols, $vals);
                    $keys = $pk[$x[1]] ?? null;
                    if ($keys === null || array_diff($keys, $cols) !== []) { $unknown[$x[1]] = true; continue; }
                    $key = $x[1] . ':' . implode('|', array_map(static fn($c) => (string)$row[$c], $keys));
                    $seen[$key][$m] = json_encode($row, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                } elseif (preg_match('/^UPDATE ([a-z0-9_]+) SET ([a-z0-9_]+) = (.*?) WHERE (.*?);(\s+--.*)?$/u', $line, $x)) {
                    $machines[$m]['updates']++;
                    $seen["{$x[1]}:{$x[4]} → {$x[2]}"][$m] = $x[3];
                }
            }
        }
    }
    $conflicts = [];
    foreach ($seen as $key => $byMachine) {
        if (count(array_unique($byMachine)) > 1) $conflicts[] = ['key' => $key, 'values' => $byMachine];
    }
    ksort($machines);
    $unknown = array_keys($unknown);
    sort($unknown);
    return ['format' => 'rita-memory-check/1', 'machines' => $machines, 'conflicts' => $conflicts, 'unknown_keys' => $unknown];
}

/** Первичные ключи таблиц из CREATE TABLE схем SQL-ветки. */
function rita_memory_keys(string $root): array
{
    $sql = RitaCell::DDL . ";\n";
    foreach ([$root . '/Rita/kb', $root . '/Rita/lex'] as $dir) {
        if (!is_dir($dir)) continue;
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)) as $f) {
            if ($f->getExtension() !== 'sql') continue;
            $text = (string)file_get_contents($f->getPathname());
            if (str_contains($text, 'CREATE TABLE')) $sql .= $text . "\n";
        }
    }
    $keys = [];
    preg_match_all('/CREATE TABLE IF NOT EXISTS ([a-z0-9_]+)\s*\((.*?)\n\s*\)\s*;/su', $sql, $all, PREG_SET_ORDER);
    foreach ($all as [, $table, $body]) {
        $body = (string)preg_replace('/--[^\n]*/', '', $body);
        if (preg_match('/PRIMARY KEY\s*\(([^)]*)\)/i', $body, $p)) $keys[$table] = array_map('trim', explode(',', $p[1]));
        elseif (preg_match('/^\s*([a-z0-9_]+)\s+[A-Z]+[^,\n]*PRIMARY KEY/mi', $body, $p)) $keys[$table] = [$p[1]];
    }
    return $keys;
}

/** Значения VALUES (…): NULL, числа, строки в одинарных кавычках с удвоением. */
function rita_sql_values(string $s): array
{
    $out = [];
    $n = strlen($s);
    for ($i = 0; $i < $n;) {
        while ($i < $n && ($s[$i] === ' ' || $s[$i] === ',')) $i++;
        if ($i >= $n) break;
        if ($s[$i] === "'") {
            $v = '';
            for ($i++; $i < $n; $i++) {
                if ($s[$i] === "'") { if (($s[$i + 1] ?? '') === "'") { $v .= "'"; $i++; continue; } $i++; break; }
                $v .= $s[$i];
            }
            $out[] = $v;
            continue;
        }
        $j = $i;
        while ($j < $n && $s[$j] !== ',') $j++;
        $tok = trim(substr($s, $i, $j - $i));
        $out[] = strtoupper($tok) === 'NULL' ? null : (preg_match('/^-?\d+$/', $tok) ? (int)$tok : $tok);
        $i = $j;
    }
    return $out;
}

if (realpath($argv[0] ?? '') === realpath(__FILE__)) {
    $r = rita_memory_check(dirname(__DIR__, 2));
    if (in_array('--json', $argv, true)) {
        echo json_encode($r, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), "\n";
    } else {
        if ($r['machines'] === []) echo "Папок машин в Rita/memory нет: выученное ещё не публиковали.\n";
        foreach ($r['machines'] as $m => $c) echo "{$m}: файлов {$c['files']}, строк {$c['rows']}, правок {$c['updates']}\n";
        foreach ($r['conflicts'] as $c) {
            echo "Расхождение {$c['key']}:\n";
            foreach ($c['values'] as $m => $v) echo "  {$m}: {$v}\n";
        }
        if ($r['unknown_keys']) echo 'Без известного ключа (сравниваются целыми строками): ' . implode(', ', $r['unknown_keys']) . "\n";
        echo $r['conflicts'] === [] ? "Расхождений нет.\n" : 'Расхождений: ' . count($r['conflicts']) . ". Решает человек: поправить в базе одной из машин и выгрузить снова.\n";
    }
    exit($r['conflicts'] === [] ? 0 : 1);
}
