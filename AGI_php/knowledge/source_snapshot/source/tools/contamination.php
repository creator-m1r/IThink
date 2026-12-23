<?php
declare(strict_types=1);

/**
 * Деконтаминация стенда (D-591n): проверка, что задачи отложенных и скрытых наборов не попали в обучающие данные.
 *
 *   php Rita/tools/contamination.php                 — все наборы стенда
 *   php Rita/tools/contamination.php --split=held,hidden,canary
 *   php Rita/tools/contamination.php --json          — машинный отчёт (нужен ступеням: tools/stages.php)
 *   php Rita/tools/contamination.php --extra=Rita/bench/synth.json
 *
 * Как считается (детерминированно, без моделей и сети):
 *  1. Текст задачи и все обучающие SQL-файлы приводятся к одному виду: строчные буквы, ё→е, всё кроме букв и цифр — разделитель.
 *  2. Задача режется на цепочки из четырёх слов; цепочка, встретившаяся в обучающих данных, — пересечение.
 *  3. Цепочки, встречающиеся более чем в RITA_BOILER (20) разных файлах, — общий язык («что такое», «сколько будет»): не сигнал.
 *  4. Совпадение текста задачи с задачей другого набора — тоже загрязнение: наборы не должны пересекаться.
 *
 * Выход: 0 — чисто; 1 — загрязнение отложенных/скрытых; 2 — загрязнена ловушка (утечка: измерение сломано).
 */

putenv('RITA_AUTOSYNC=off');
putenv('RITA_NET=off');
$root = dirname(__DIR__, 2);
chdir($root);
require 'Rita/brain/infra/RitaMemory.php';
require 'Rita/tools/_text-grams.php';

$opt = ['split' => 'own,held,hidden,canary', 'json' => false, 'extra' => []];
foreach (array_slice($argv, 1) as $a) {
    if ($a === '--json') $opt['json'] = true;
    elseif (str_starts_with($a, '--split=')) $opt['split'] = substr($a, 8);
    elseif (str_starts_with($a, '--extra=')) $opt['extra'][] = substr($a, 8);
}

// Задачи стенда: SQL + дополнительные JSON-наборы.
$mem = RitaMemory::open(':memory:');
$mem->pdo->exec((string)file_get_contents('Rita/kb/99-bench.sql'));
$tasks = $mem->rows('SELECT id, kind, split, turns, source FROM rita_bench_task ORDER BY split, id');
foreach ($opt['extra'] as $file) {
    foreach ((array)json_decode((string)@file_get_contents($file), true) as $t) {
        if (!is_array($t) || !isset($t['id'], $t['turns'])) continue;
        $tasks[] = ['id' => (string)$t['id'], 'kind' => (string)($t['kind'] ?? ''), 'split' => (string)($t['split'] ?? 'hidden'),
            'turns' => is_string($t['turns']) ? $t['turns'] : json_encode($t['turns'], JSON_UNESCAPED_UNICODE), 'source' => (string)($t['source'] ?? 'file')];
    }
}

$wanted = array_map('trim', explode(',', (string)$opt['split']));

// 1. Что ищем: цепочки слов самих задач (их немного — память не растёт с корпусом).
$taskRows = [];
$taskGrams = [];
foreach ($tasks as $t) {
    if (!in_array($t['split'], $wanted, true)) continue;
    $all = rita_words(implode(' ', array_map('strval', (array)json_decode((string)$t['turns'], true))));
    $grams = rita_shingles($all);
    $taskRows[] = ['id' => (string)$t['id'], 'split' => (string)$t['split'], 'key' => implode(' ', $all), 'grams' => $grams];
    foreach ($grams as $g) $taskGrams[$g] = true;
}

// 2. Один проход по обучающим данным.
$corpusFiles = rita_corpus_files();
$index = rita_gram_index($corpusFiles, $taskGrams);
$gramCount = $index['count'];
$gramWhere = $index['where'];
$boiler = 0;
foreach ($gramCount as $c) if ($c > RITA_BOILER) $boiler++;

// 3. Решение по каждой задаче.
$byText = [];
$bad = [];
foreach ($taskRows as $r) {
    if (isset($byText[$r['key']]) && $byText[$r['key']] !== $r['split']) {
        $bad[] = ['id' => $r['id'], 'split' => $r['split'], 'where' => 'задача другого набора', 'gram' => mb_substr($r['key'], 0, 80)];
    }
    $byText[$r['key']] = $r['split'];
    foreach ($r['grams'] as $g) {
        $c = $gramCount[$g] ?? 0;
        if ($c === 0 || $c > RITA_BOILER) continue;
        $bad[] = ['id' => $r['id'], 'split' => $r['split'], 'where' => (string)$gramWhere[$g], 'gram' => $g];
        break;
    }
}

$counts = ['own' => 0, 'held' => 0, 'hidden' => 0, 'canary' => 0];
foreach ($bad as $b) $counts[$b['split']] = ($counts[$b['split']] ?? 0) + 1;
$code = $counts['canary'] > 0 ? 2 : (($counts['held'] + $counts['hidden']) > 0 ? 1 : 0);

if ($opt['json']) {
    echo json_encode([
        'generated' => gmdate('c'), 'corpus_files' => count($corpusFiles), 'boiler_phrases' => $boiler,
        'tasks' => count($taskRows), 'contaminated' => $counts, 'findings' => $bad, 'verdict' => $code,
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
} else {
    printf("обучающих файлов: %d, общих оборотов отброшено: %d, задач проверено: %d\n", count($corpusFiles), $boiler, count($taskRows));
    if (!$bad) echo "загрязнения нет\n";
    foreach ($bad as $b) printf("  ✗ %s [%s] — %s: «%s»\n", $b['id'], $b['split'], $b['where'], $b['gram']);
    if ($code === 2) echo "ловушка загрязнена: измерение сломано (утечка вымышленного факта в данные)\n";
    elseif ($code === 1) echo "отложенные или скрытые задачи пересекаются с обучением\n";
}
exit($code);
