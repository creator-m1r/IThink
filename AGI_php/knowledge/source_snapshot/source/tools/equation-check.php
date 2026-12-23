<?php
declare(strict_types=1);

/**
 * Приёмка таблицы алгоритмов уравнений (D-233l): каждая строка rita_eq_algo решает свои тесты; ответ сверяется с
 * ожидаемым (корни — точно или до 1e-6, «нет», «любое»). Строка с несошедшимся тестом не принимается. Предупреждения:
 * тест решён другим алгоритмом (строка не проверена своим тестом), алгоритм дал посторонний корень (его убрала проверка).
 * Отказ — и когда итог верен, но набор корней многочлена пришлось исправить сверкой (строка потеряла или придумала корень).
 *
 *   php Rita/tools/equation-check.php [--db=путь] [--id=quadratic] [--json]
 * Код выхода 0 — все тесты верны.
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
// С параметром — ответ записью (куски или промежутки). Серии корней (тригонометрия) в тестах — записью: «sin(x) = 0 => πn», «cos(x) = 1/2 => −π/3 + 2πn, π/3 + 2πn».

$db = null; $only = null; $json = in_array('--json', $argv, true);
foreach ($argv as $a) { if (str_starts_with($a, '--db=')) $db = substr($a, 5); if (str_starts_with($a, '--id=')) $only = substr($a, 5); }
// Без --db — каждый раз новая база: строки отменённой правки не остаются от прошлого запуска.
$tmp = $db === null ? sys_get_temp_dir() . '/rita-equation-check-' . getmypid() : null;
if ($tmp) register_shutdown_function(function () use ($tmp) { foreach (glob($tmp . '*') ?: [] as $f) is_dir($f) ? exec('rm -rf ' . escapeshellarg($f)) : @unlink($f); });
$m = RitaMemory::open($db ?? $tmp . '.sqlite');
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: ($tmp ?? sys_get_temp_dir() . '/rita-equation-check') . '-memory');

$rows = $m->rows('SELECT id, title, tests, status FROM rita_eq_algo ORDER BY n, id');
$fail = 0; $total = 0; $warn = 0; $maxMs = 0.0; $report = [];
foreach ($rows as $row) {
    if ($only !== null && $row['id'] !== $only) continue;
    // Тесты — через «;»; «;» внутри ответа (куски, промежутки) не делит: новый тест начинается там, где дальше есть «=>».
    foreach (array_filter(array_map('trim', preg_split('/;\s*(?=[^;]*=>)/u', (string)$row['tests']) ?: [])) as $t) {
        if (!str_contains($t, '=>')) { $report[] = ['id' => $row['id'], 'test' => $t, 'ok' => false, 'why' => 'тест без «=>»']; $fail++; continue; }
        [$eq, $want] = array_map('trim', explode('=>', $t, 2));
        $total++;
        $E = new RitaEquation($m);
        // Неравенство и система (D-238l) — свои решатели; ответ — записью.
        if (preg_match('/[<>≤≥]/u', $eq) || substr_count($eq, '=') >= 2) {
            $r = preg_match('/[<>≤≥]/u', $eq) ? $E->inequality($eq) : $E->system($eq);
            $norm = fn(string $x) => str_replace([' ', '-'], ['', '−'], $x);
            $ok = $r !== null && $r['ok'] && $norm($r['answer']) === $norm($want);
            $maxMs = max($maxMs, (float)($r['ms'] ?? 0));
            if (!$ok) $fail++;
            $report[] = ['id' => $row['id'], 'test' => $eq, 'want' => $want, 'got' => $r['answer'] ?? 'не разобрано', 'ok' => $ok, 'warn' => [], 'ms' => $r['ms'] ?? null];
            continue;
        }
        $r = $E->solve($eq);
        $maxMs = max($maxMs, (float)($r['ms'] ?? 0));
        $got = $r === null ? 'не уравнение' : (!$r['ok'] ? 'не решено: ' . ($r['error'] ?? '') : (isset($r['param']) ? $E->answer($r) : ($r['any'] ? 'любое' : ($r['none'] || !$r['roots'] ? 'нет' : implode(', ', array_map(fn($x) => $x['text'], $r['roots']))))));
        $ok = false;
        if ($r !== null && $r['ok']) {
            // Серии тригонометрического: сверка записи («π/6 + 2πn, 5π/6 + 2πn»), пробелы и вид минуса не важны.
            $norm = fn(string $x) => str_replace([' ', '-'], ['', '−'], $x);
            // С параметром — запись ответа кусками («при a ≠ 0: x = 2/a; при a = 0: …») или промежутками («a ∈ (−∞; 1)»).
            if (isset($r['param'])) $ok = $norm($E->answer($r)) === $norm($want);
            elseif (str_contains($want, 'π') || preg_match('/\dn\b|πn/u', $want)) $ok = !$r['any'] && $norm(implode(',', array_map(fn($x) => $x['text'], $r['roots']))) === $norm($want);
            elseif ($want === 'любое') $ok = $r['any'];
            elseif ($want === 'нет') $ok = !$r['any'] && ($r['none'] || !$r['roots']);
            else {
                $exp = array_map(fn($x) => (float)str_replace(',', '.', trim($x)), explode(',', str_replace(', ', ',', $want)));
                $vals = array_map(fn($x) => $x['approx'], $r['roots']);
                sort($exp); sort($vals);
                $ok = count($exp) === count($vals) && !array_filter(array_map(null, $exp, $vals), fn($p) => abs($p[0] - $p[1]) > 1e-6 * max(1, abs($p[0])));
            }
        }
        $w = [];
        if ($r !== null && $r['ok'] && $r['algo'] !== $row['id']) $w[] = "решено алгоритмом {$r['algo']}";
        foreach ($E->warnings as $x) $w[] = $x;
        if ($w) $warn++;
        // Строка, чей ответ пришлось заменить сверкой (потеряла или придумала корень), не принимается, даже если итог верен.
        if ($ok && array_filter($E->warnings, fn($x) => str_starts_with($x, 'неполный ответ'))) $ok = false;
        if (!$ok) $fail++;
        $report[] = ['id' => $row['id'], 'test' => $eq, 'want' => $want, 'got' => $got, 'ok' => $ok, 'warn' => $w, 'ms' => $r['ms'] ?? null];
    }
}
if ($json) { echo json_encode(['total' => $total, 'fail' => $fail, 'warn' => $warn, 'max_ms' => $maxMs, 'rows' => count($rows), 'report' => $report], JSON_UNESCAPED_UNICODE), "\n"; exit($fail ? 1 : 0); }
foreach ($report as $x) if (!$x['ok'] || $x['warn']) printf("  %s %-20s %s → %s%s%s\n", $x['ok'] ? '·' : '✗', $x['id'], $x['test'], $x['got'] ?? '', isset($x['want']) && !$x['ok'] ? " (ждали {$x['want']})" : '', $x['warn'] ? '  [' . implode('; ', $x['warn']) . ']' : '');
printf("Алгоритмов %d, тестов %d: неверно %d, с предупреждением %d; самое долгое решение %.2f мс\n", count($rows), $total, $fail, $warn, $maxMs);
exit($fail ? 1 : 0);
