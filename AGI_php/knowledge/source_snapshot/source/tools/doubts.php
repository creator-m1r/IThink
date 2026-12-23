<?php
declare(strict_types=1);
/**
 * База сомнений (Rita/docs/DOUBTS.md): просмотр и проверка.
 *   php Rita/tools/doubts.php [--status=open|decided|all] [--md]   список (--md — таблица для владельца)
 *   php Rita/tools/doubts.php --check                              поля заполнены, значения из словаря
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '2048M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$db = (string)($opt['db'] ?? $root . '/var/doubts/brain.sqlite');
@mkdir(dirname($db), 0777, true);
$mem = RitaMemory::open($db);
$mem->deploy($root . '/kb', sys_get_temp_dir() . '/rita-doubts-empty', $root . '/lex');
$rows = $mem->rows('SELECT * FROM rita_doubt ORDER BY status DESC, found_on, id');

if (isset($opt['check'])) {
    $kinds = ['link', 'concept', 'genus', 'probe', 'rule', 'contradiction', 'data'];
    $acts = ['kept', 'moved', 'quarantined', 'changed', 'asked'];
    $err = 0;
    foreach ($rows as $r) {
        $bad = [];
        if (!str_starts_with((string)$r['id'], 'd:')) $bad[] = 'адрес — d:<исполнитель>:<коротко>';
        if (!in_array($r['kind'], $kinds, true)) $bad[] = 'kind — ' . implode(' | ', $kinds);
        if (!in_array($r['action'], $acts, true)) $bad[] = 'action — ' . implode(' | ', $acts);
        if (!in_array($r['status'], ['open', 'decided'], true)) $bad[] = 'status — open | decided';
        if ($r['status'] === 'decided' && trim((string)$r['decision']) === '') $bad[] = 'решено — нужно decision';
        foreach (['subject', 'why', 'now_at', 'found_by'] as $k) if (trim((string)$r[$k]) === '') $bad[] = "пусто {$k}";
        if (!preg_match('/^\d{4}-\d\d-\d\d$/', (string)$r['found_on'])) $bad[] = 'found_on — ГГГГ-ММ-ДД';
        if ($bad) { $err++; echo "  ОШИБКА  {$r['id']}: ", implode(', ', $bad), "\n"; }
    }
    echo 'Сомнений: ' . count($rows) . ", ошибок {$err}\n";
    exit($err ? 1 : 0);
}
$st = (string)($opt['status'] ?? 'open');
$rows = array_values(array_filter($rows, fn($r) => $st === 'all' || $r['status'] === $st));
if (isset($opt['md'])) {
    echo "| № | Что | Почему сомнительно | Что сделано, где сейчас | Какой это может быть слой | Нашёл | Решение |\n| --- | --- | --- | --- | --- | --- | --- |\n";
    $cell = fn($s) => str_replace(['|', "\n"], ['\\|', ' '], (string)$s);
    foreach ($rows as $r) echo "| `{$r['id']}` | {$cell($r['subject'])} | {$cell($r['why'])} | {$r['action']}: {$cell($r['now_at'])} | {$cell($r['layer'] ?? '')} | {$r['found_by']}, {$r['found_on']} | {$cell($r['decision'] ?? '')} |\n";
    exit(0);
}
foreach ($rows as $r) echo "{$r['id']} [{$r['kind']}, {$r['action']}, {$r['status']}] {$r['subject']}\n    почему: {$r['why']}\n    где: {$r['now_at']}" . ($r['layer'] ? "\n    слой: {$r['layer']}" : '') . ($r['decision'] ? "\n    решение: {$r['decision']}" : '') . "\n";
echo 'Всего: ' . count($rows) . "\n";
