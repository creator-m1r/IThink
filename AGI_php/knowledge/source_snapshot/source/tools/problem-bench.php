<?php
declare(strict_types=1);

/**
 * Мерило исследовательского конвейера (Rita/docs/36-RESEARCH.md, раздел 10): задачи Rita/bench/problems.json проходят
 * весь путь — ядро ставит задачу, сердце бьётся до ответа — на оперативной памяти. Отчёт: сколько верно.
 *   php Rita/tools/problem-bench.php [--json|--quality-run] [--only=id] [--set=held-out]
 * --set=held-out — отложенный набор Rita/bench/problems-held-out.json: задачи, на которых конвейер не настраивали.
 * Верно: ответ содержит ожидаемое значение с единицей, число звеньев пути совпадает (если задано), неполное условие
 * даёт вопрос о недостающем, противоречивое — статус hypothesis.
 */
require_once dirname(__DIR__) . '/brain/core/RitaConsciousness.php';

$qualityRun = in_array('--quality-run', $argv, true);
$json = $qualityRun || in_array('--json', $argv, true);
$only = null; $set = '';
foreach ($argv as $a) { if (str_starts_with($a, '--only=')) $only = substr($a, 7); if (str_starts_with($a, '--set=')) $set = '-' . preg_replace('/[^a-z-]/', '', substr($a, 6)); }
$suiteFile = dirname(__DIR__) . "/bench/problems{$set}.json";
$tasks = json_decode((string)file_get_contents($suiteFile), true, 512, JSON_THROW_ON_ERROR);
$mem = RitaMemory::open(':memory:'); $mem->deploy();
$now = 1000;
$c = new RitaConsciousness($mem, function () use (&$now) { return $now; });
$problems = $c->core->problems();
// Отпечаток исполняемого PHP и загруженной SQL-ветки. Это описание версии, не подпись доверенного источника.
function qualityArtifact(RitaMemory $mem): string {
    $root = dirname(__DIR__) . '/brain/'; $files = [];
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $f) {
        if ($f->isFile() && $f->getExtension() === 'php') $files[] = substr($f->getPathname(), strlen($root));
    }
    sort($files, SORT_STRING); $h = hash_init('sha256');
    foreach ($files as $file) hash_update($h, $file . "\0" . hash_file('sha256', $root . $file) . "\n");
    hash_update($h, 'brain_kb_hash:' . (string)$mem->value("SELECT v FROM rita_meta WHERE k = 'brain_kb_hash'"));
    return hash_final($h);
}
$artifact = $qualityRun ? qualityArtifact($mem) : '';
// Равны величины, а не строки: 7,8 г/см³ — то же, что 7800 кг/м³.
function same(?array $a, ?array $b): bool { return $a !== null && $b !== null && $a[1] === $b[1] && abs($a[0] - $b[0]) <= 1e-6 * max(1.0, abs($a[0])); }
$rows = []; $ok = 0;
foreach ($tasks as $k => $t) {
    if ($only !== null && $t['id'] !== $only) continue;
    $session = 'b' . $k; $c->start($session, 'user:bench');
    $row = ['id' => $t['id'], 'ok' => false, 'answer' => null, 'why' => ''];
    try {
        $goal = $c->addGoal($session, 'user:bench', $t['text'])['goal'];
        for ($i = 0; $i < 200; $i++) { $x = $c->tick($session, 'user:bench'); if ($x === null || $x['kind'] !== 'advance_goal') break; }
        $g = $c->status($session, 'user:bench')['goals'][0];
        $res = array_column(array_map(static fn($s) => ['op' => $s['op'], 'r' => $s['result']], $g['steps']), 'r', 'op');
        $answer = (string)($res['answer']['short'] ?? $g['answer'] ?? '');
        $steps = count(array_filter($g['steps'], static fn($s) => $s['op'] === 'law'));
        $row['answer'] = $answer; $row['steps'] = $steps; $row['state'] = $g['state']; $row['status'] = $res['verify']['status'] ?? null;
        $e = $t['expect'];
        if (isset($e['missing'])) $row['why'] = 'ждали вопрос о недостающем, а задача решена';
        elseif ($g['state'] !== 'done') $row['why'] = 'задача не решена: ' . $g['answer'];
        // Величина ответа — любая из названных («270 километров он проедет за 3 часа»), E-103.
        elseif (!str_contains($answer, $e['answer']) && array_filter($problems->measureAll($answer), fn($q) => same($problems->measure($e['answer']), $q)) === []) $row['why'] = "ждали «{$e['answer']}»";
        elseif (isset($e['steps']) && $steps !== $e['steps']) $row['why'] = "звеньев {$steps}, ждали {$e['steps']}";
        elseif (isset($e['status']) && $row['status'] !== $e['status']) $row['why'] = "статус {$row['status']}, ждали {$e['status']}";
        else $row['ok'] = true;
    } catch (InvalidArgumentException $ex) {
        $row['answer'] = $ex->getMessage();
        if (isset($t['expect']['missing'])) $row['ok'] = str_contains($ex->getMessage(), 'не хватает');
        else $row['why'] = 'задача не принята';
    }
    if ($row['ok']) $ok++;
    $rows[] = $row;
    // Отложенные случаи не должны помогать следующим через автоматически подтверждаемые рецепты.
    if ($qualityRun) $mem->exec('DELETE FROM rita_conscious_recipe');
}
$total = count($rows);
if ($qualityRun) {
    $out = ['format' => 'rita-quality-run/1',
        'suite' => ['id' => $set === '' ? 'problem:main' : 'problem:' . substr($set, 1), 'hash' => hash_file('sha256', $suiteFile),
            'evaluator_hash' => hash_file('sha256', __FILE__), 'total' => count($tasks)],
        'environment' => ['runtime' => PHP_VERSION, 'platform' => PHP_OS_FAMILY . '/' . php_uname('m') . '/' . PHP_INT_SIZE,
            'storage' => 'sqlite-memory', 'budget' => 200],
        'artifact_hash' => $artifact, 'complete' => $only === null && $total === count($tasks) && $artifact === qualityArtifact($mem),
        'cases' => array_map(static fn($r) => ['id' => $r['id'], 'status' => $r['ok'] ? 'pass' : 'fail'], $rows)];
    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), "\n"; exit;
}
if ($json) { echo json_encode(['ok' => $ok, 'total' => $total, 'rows' => $rows], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
foreach ($rows as $r) echo ($r['ok'] ? '✓ ' : '✗ ') . $r['id'] . ' — ' . $r['answer'] . ($r['ok'] ? '' : '  [' . $r['why'] . ']') . "\n";
echo "\nВерно: {$ok} из {$total} (" . ($total ? round(100 * $ok / $total) : 0) . " %)\n";
