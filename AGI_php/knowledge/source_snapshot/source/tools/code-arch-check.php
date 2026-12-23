<?php
declare(strict_types=1);
/**
 * Проверка архитектур компетенции «Программирование» (D-295r): для архитектур, заведённых в файлах, — каждый пробный
 * запрос (rc_code_arch_probe) собирается в проект на каждом языке (`code.php make`): выбрана эта архитектура, ошибок нет,
 * синтаксис верен, тесты прошли (больше нуля). Код выхода 1 — есть ошибки.
 *   php Rita/tools/code-arch-check.php Rita/brain/competences/code/kb/75-arch-ds1-1.sql [ещё файлы]
 */
$files = array_slice($argv, 1);
$ids = [];
foreach ($files as $f) {
    $t = (string)@file_get_contents($f);
    if (preg_match_all('/INTO rc_code_arch \([^)]*\) VALUES(.*?\))\s*;\s*(?:\n|$)/s', $t, $mm)) foreach ($mm[1] as $body) { preg_match_all("/\\(\\s*'([a-z0-9_]+)'/", $body, $ii); foreach ($ii[1] as $id) $ids[$id] = true; }
}
if ($ids === []) { echo "ОШИБКА: в файлах нет строк rc_code_arch\n"; exit(1); }
$db = sys_get_temp_dir() . '/rita-arch-check-' . getmypid() . '.sqlite';
$root = dirname(__DIR__, 2);
$err = 0;
// Пробы — из файлов (строки rc_code_arch_probe).
$probes = [];
foreach ($files as $f) {
    $t = (string)@file_get_contents($f);
    if (preg_match_all('/INTO rc_code_arch_probe \([^)]*\) VALUES(.*?\))\s*;\s*(?:\n|$)/s', $t, $mm)) foreach ($mm[1] as $body)
        if (preg_match_all("/\\(\\s*'([a-z0-9_]+)'\\s*,\\s*(\\d+)\\s*,\\s*'((?:[^']|'')*)'\\s*(?:,\\s*'([a-z,]+)')?\\s*\\)/u", $body, $pp, PREG_SET_ORDER))
            foreach ($pp as $p) $probes[] = ['arch' => $p[1], 'request' => str_replace("''", "'", $p[3]), 'langs' => $p[4] ?: 'python,javascript,php'];
}
foreach (array_keys($ids) as $id) if (!array_filter($probes, fn($p) => $p['arch'] === $id)) { echo "ОШИБКА {$id}: нет пробных запросов (rc_code_arch_probe)\n"; $err++; }
foreach ($probes as $p) foreach (explode(',', $p['langs']) as $lang) {
    $out = sys_get_temp_dir() . '/rita-arch-check-out-' . getmypid() . "-{$lang}";
    $cmd = sprintf('RITA_AUTOSYNC=off php %s make %s --lang=%s --out=%s --json --db=%s 2>&1', escapeshellarg("{$root}/Rita/tools/code.php"), escapeshellarg($p['request']), escapeshellarg($lang), escapeshellarg($out), escapeshellarg($db));
    $raw = (string)shell_exec($cmd);
    $j = json_decode(substr($raw, (int)strpos($raw, '{')), true);
    $bad = [];
    if (!is_array($j)) $bad[] = 'сборка не ответила: ' . mb_substr(trim($raw), -300);
    else {
        if (!in_array($p['arch'], (array)($j['plan']['arch'] ?? []), true)) $bad[] = 'выбрана архитектура ' . json_encode($j['plan']['arch'] ?? [], JSON_UNESCAPED_UNICODE) . ' (вопросы: ' . implode(' ', (array)($j['questions'] ?? [])) . ')';
        foreach ((array)($j['projects'] ?? []) as $pr) {
            $c = (array)($pr['check'] ?? []);
            if ((int)($pr['errors'] ?? 0) > 0) $bad[] = "ошибок сборки {$pr['errors']}";
            if (empty($c['syntax_ok'])) $bad[] = 'синтаксис: ' . mb_substr(json_encode($c['syntax'] ?? '', JSON_UNESCAPED_UNICODE), 0, 600);
            if (empty($c['tests_ok']) || (int)($c['passed'] ?? 0) === 0) $bad[] = 'тесты: прошло ' . (int)($c['passed'] ?? 0) . ', упало ' . (int)($c['failed'] ?? 0) . ' — ' . mb_substr((string)($c['out'] ?? ''), -600);
        }
        if (($j['projects'] ?? []) === []) $bad[] = 'проект не собран';
    }
    printf("%s %s [%s] «%s»%s\n", $bad === [] ? 'ок    ' : 'ОШИБКА', $p['arch'], $lang, $p['request'], $bad === [] ? '' : "\n  → " . implode("\n  → ", $bad));
    if ($bad !== []) $err++;
    shell_exec('rm -rf ' . escapeshellarg($out));
}
foreach (['', '-wal', '-shm'] as $sfx) @unlink($db . $sfx);
echo $err === 0 ? 'Итог: ошибок нет (архитектур ' . count($ids) . ', проб ' . count($probes) . ")\n" : "Итог: ошибок {$err}\n";
exit($err === 0 ? 0 : 1);
