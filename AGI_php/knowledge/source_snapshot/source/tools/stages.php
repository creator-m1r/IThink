<?php
declare(strict_types=1);

/**
 * Ступени учебного плана (D-591n): следующий шаг обучения начинается только тогда, когда предыдущий измерен.
 *
 *   php Rita/tools/stages.php            — по последнему прогону стенда и проверке загрязнения
 *   php Rita/tools/stages.php --bench    — сначала прогнать стенд (сохранить прогон), потом решить
 *   php Rita/tools/stages.php --json
 *
 * Пороги — данные (99-bench.sql, rita_bench_stage), а не подгонка под текущий ответ. Три условия ступени:
 * свои, отложенные, скрытые; отдельно — загрязнение ловушек (утечка делает измерение недействительным).
 * Итог пишется в Rita/var/bench/stages.json. Ненулевой выход — следующая ступень не разрешена.
 */

putenv('RITA_AUTOSYNC=off');
putenv('RITA_NET=off');
$root = dirname(__DIR__, 2);
chdir($root);
require 'Rita/brain/infra/RitaMemory.php';

$json = in_array('--json', array_slice($argv, 1), true);
$withBench = in_array('--bench', array_slice($argv, 1), true);

if ($withBench) shell_exec('php Rita/tools/bench.php --save > /dev/null 2>&1');

// Последний прогон: строка runs.jsonl.
$run = null;
$file = 'Rita/var/bench/runs.jsonl';
if (is_file($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    $run = json_decode((string)end($lines), true) ?: null;
}

// Загрязнение — отдельной проверкой, чтобы ступень опиралась на два независимых свидетельства.
$cont = json_decode((string)shell_exec('php Rita/tools/contamination.php --json 2>/dev/null'), true) ?: ['verdict' => 3, 'contaminated' => []];
$leak = (int)($cont['verdict'] ?? 3);

$mem = RitaMemory::open(':memory:');
$mem->pdo->exec((string)file_get_contents('Rita/kb/99-bench.sql'));
$stages = $mem->rows('SELECT * FROM rita_bench_stage ORDER BY n');

$pct = static fn($split): ?float => $run['splits'][$split]['pct'] ?? null;
$rows = [];
$allowed = null;
foreach ($stages as $s) {
    $own = $pct('own'); $held = $pct('held'); $hidden = $pct('hidden');
    $checks = [
        'own' => $own !== null && $own >= 100 * (float)$s['need_own'],
        'held' => $held !== null && $held >= 100 * (float)$s['need_held'],
        'hidden' => $hidden !== null && $hidden >= 100 * (float)$s['need_hidden'],
    ];
    $ready = !in_array(false, $checks, true) && $leak === 0;
    $rows[] = ['n' => (int)$s['n'], 'id' => $s['id'], 'title' => $s['title'], 'ready' => $ready, 'checks' => $checks,
        'have' => ['own' => $own, 'held' => $held, 'hidden' => $hidden]];
    if ($ready && $allowed === null) $allowed = (int)$s['n'] + 1;
}

$verdict = [
    'at' => gmdate('c'), 'run' => $run['run'] ?? null, 'kb' => $run['kb'] ?? null,
    'leak' => $leak, 'leak_findings' => $cont['contaminated'] ?? [],
    'stages' => $rows, 'next_allowed' => $allowed,
    'reason' => $run === null ? 'нет прогона стенда'
        : ($leak !== 0 ? 'загрязнение стенда'
        : (($run['splits']['held']['total'] ?? 0) === 0 ? 'нет отложенных задач: измерение переноса не начато'
        : (($run['splits']['hidden']['total'] ?? 0) === 0 ? 'нет скрытых задач: истинная мера не начата'
        : ($allowed === null ? 'ни одна ступень не подтверждена' : null)))),
];
if (!is_dir('Rita/var/bench')) mkdir('Rita/var/bench', 0775, true);
file_put_contents('Rita/var/bench/stages.json', json_encode($verdict, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n");

if ($json) {
    echo json_encode($verdict, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
} else {
    printf("прогон: %s · данные: %s · загрязнение: %s\n", $run['run'] ?? '—', $run['kb'] ?? '—', $leak === 0 ? 'нет' : 'ЕСТЬ');
    foreach ($rows as $r) {
        $mark = static fn(bool $b) => $b ? '✓' : '✗';
        printf("  %d %-10s %s  свои %s, отложенные %s, скрытые %s\n", $r['n'], $r['title'],
            $r['ready'] ? 'готово' : 'не готово',
            trim(($r['have']['own'] ?? '—') . ' ' . $mark($r['checks']['own'])),
            trim(($r['have']['held'] ?? '—') . ' ' . $mark($r['checks']['held'])),
            trim(($r['have']['hidden'] ?? '—') . ' ' . $mark($r['checks']['hidden'])));
    }
    echo $allowed === null
        ? "следующая ступень: не разрешена — " . ($verdict['reason'] ?? 'условия не выполнены') . "\n"
        : "следующая ступень разрешена: {$allowed}\n";
}
exit($allowed === null ? 1 : 0);
