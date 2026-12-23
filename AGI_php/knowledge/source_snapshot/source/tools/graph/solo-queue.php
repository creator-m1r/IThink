<?php
declare(strict_types=1);
/**
 * Solo-конвейер детерминированного текстового слоя.
 *
 * Очередь выполняется строго последовательно и останавливается на blocker.
 * Нейросеть не вызывается: это приёмка SQL + PHP слоя перед подключением
 * тяжёлых исполнителей оркестра.
 *
 *   php solo-queue.php --run
 *   php solo-queue.php --status
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) ini_set('memory_limit', '512M');
require_once __DIR__ . '/process.php';

function sqArgs(array $args): array
{
    $out = [];
    foreach ($args as $arg) {
        if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $arg, $m)) {
            $out[$m[1]] = $m[2] ?? '1';
        }
    }
    return $out;
}

function sqFail(string $message): never
{
    fwrite(STDERR, $message . "\n");
    exit(1);
}

function sqWriteState(string $path, array $state): void
{
    $tmp = $path . '.tmp.' . getmypid();
    $json = json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    if (file_put_contents($tmp, $json . "\n", LOCK_EX) === false || !rename($tmp, $path)) {
        @unlink($tmp);
        throw new RuntimeException('не удалось атомарно сохранить состояние');
    }
}

function sqRoot(): string
{
    return dirname(__DIR__, 3);
}

function sqPaths(): array
{
    $root = sqRoot();
    $dir = $root . '/Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked';
    return [
        'root' => $root,
        'db' => $dir . '/model.sqlite',
        'rules' => $dir . '/rules.sqlite',
        'graph' => $root . '/Rita/var/graph/qwen--qwen2.5-0.5b-instruct/graph.sqlite',
        'out' => $dir,
        'state' => $dir . '/solo-queue.json',
    ];
}

function sqTasks(array $p): array
{
    $db = '--db=' . $p['db'];
    $rules = '--rules=' . $p['rules'];
    $php = PHP_BINARY;
    $tool = static fn(string $name): string => $p['root'] . '/Rita/tools/graph/' . $name;
    $syntaxFiles = glob($p['root'] . '/Rita/tools/graph/*.php') ?: [];
    $corpus = '--corpus=' . $p['root'] . '/Rita/docs/04-WORD.md,' . $p['root'] . '/Rita/docs/05-SENTENCE.md';
    return [
        [
            'id' => 'syntax',
            'title' => 'Синтаксис PHP всех инструментов',
            'files' => $syntaxFiles,
            'expect' => 'syntax',
        ],
        [
            'id' => 'tokenizer',
            'title' => 'Кодек: словарь, NFC, слияния и независимая сверка',
            'command' => [$php, $tool('tokenizer.php'), $db, '--check', '--out=' . $p['out']],
            'expect' => 'tokenizer',
        ],
        [
            'id' => 'roundtrip',
            'title' => 'Обратный ход: текст → номера → текст',
            'command' => [$php, $tool('recover.php'), $db, '--text=Привет, мир!', '--proof', $rules, '--json'],
            'expect' => 'roundtrip',
        ],
        [
            'id' => 'layers',
            'title' => 'Слои: предложение → слово → токен → часть → байт',
            'command' => [$php, $tool('textlayers.php'), $db, $rules, '--check'],
            'expect' => 'layers',
        ],
        [
            'id' => 'corpus',
            'title' => 'Корпусный прогон со структурной статистикой',
            'command' => [$php, $tool('textlayers.php'), $db, $rules, $corpus, '--json'],
            'expect' => 'corpus',
        ],
        [
            'id' => 'morph-cache',
            'title' => 'Морфемный кэш повторяющихся форм',
            'command' => [$php, $tool('morphcache.php'), '--build', $db, $rules, $corpus, '--out=' . $p['out'] . '/morph.sqlite'],
            'expect' => 'morph',
        ],
        [
            'id' => 'pipeline',
            'title' => 'Единый детерминированный вход оркестра',
            'command' => [$php, $tool('deterministic.php'), $db, $rules, '--morph=' . $p['out'] . '/morph.sqlite', '--text=Привет, мир!', '--json'],
            'expect' => 'pipeline',
        ],
        [
            'id' => 'corpus-sql',
            'title' => 'Запись исходных фрагментов и токенов в corpus.sqlite',
            'command' => [$php, $tool('corpus.php'), '--build', $db, $rules, $corpus, '--out=' . $p['out'] . '/corpus.sqlite'],
            'expect' => 'corpus-sql',
        ],
        [
            'id' => 'sql-audit',
            'title' => 'Аудит графа, SQL-дампа и ссылочной целостности',
            'command' => [$php, $tool('audit.php'), '--db=' . $p['graph'], '--unpacked=' . $p['out'], '--no-behave'],
            'expect' => 'audit',
        ],
        [
            'id' => 'acceptance',
            'title' => 'Итоговая приёмка результатов',
            'command' => [$php, $tool('corpus.php'), '--check', $db, '--corpus=' . $p['out'] . '/corpus.sqlite'],
            'expect' => 'acceptance',
        ],
    ];
}

function sqRun(array $task, int $timeout = 300, int $maxLog = 65536): array
{
    $started = hrtime(true);
    if ($task['expect'] === 'syntax') {
        if (empty($task['files'])) return ['ok' => false, 'exit' => 1, 'output' => 'no PHP files', 'seconds' => 0, 'reason' => 'syntax'];
        foreach ($task['files'] as $file) {
            [$exit, $stdout, $stderr] = gpRun([PHP_BINARY, '-l', $file], '', $timeout, $maxLog);
            if ($exit !== 0) break;
        }
    } else {
        [$exit, $stdout, $stderr] = gpRun($task['command'], '', $timeout, 4194304);
    }
    $output = substr(trim((string)$stdout . ($stderr !== '' ? "\n" . $stderr : '')), 0, $maxLog);
    $decoded = json_decode(trim($stdout), true);
    $ok = $exit === 0;
    if ($task['expect'] === 'roundtrip') $ok = $ok && (($decoded['roundtrip'] ?? false) === true);
    if ($task['expect'] === 'pipeline') $ok = $ok && (($decoded['codec_verified'] ?? false) === true)
        && (($decoded['route'] ?? '') === 'needs_inference');
    if ($task['expect'] === 'corpus') $ok = $ok && is_array($decoded['stats'] ?? null)
        && (int)($decoded['stats']['texts'] ?? 0) > 0
        && ($decoded['stats']['alignment']['orphan'] ?? -1) === 0
        && ($decoded['stats']['ok'] ?? -1) === ($decoded['stats']['texts'] ?? -2);
    if ($task['expect'] === 'corpus-sql') $ok = $ok && ($decoded['stats']['failed'] ?? -1) === 0 && ($decoded['stats']['documents'] ?? 0) > 0;
    if ($task['expect'] === 'acceptance') $ok = $ok && ($decoded['ok'] ?? false) === true && ($decoded['redecoded'] ?? false) === true;
    if ($task['expect'] === 'syntax') $ok = $ok && str_contains($output, 'No syntax errors detected');
    if ($task['expect'] === 'tokenizer') $ok = $ok && str_contains($stdout, 'итог: слой совпадает с источниками') && !str_contains($stdout, 'итог: есть расхождения');
    if ($task['expect'] === 'layers') $ok = $ok && str_contains($output, 'итог: слои сходятся');
    if ($task['expect'] === 'morph') $ok = $ok && ($decoded['stats']['patterns'] ?? 0) > 0 && ($decoded['stats']['words'] ?? 0) > 0;
    if ($task['expect'] === 'audit') $ok = $ok && str_contains($stdout, 'итог: совпадает с исходным образцом') && !str_contains($stdout, 'итог: есть расхождения');
    return [
        'ok' => $ok,
        'exit' => $exit,
        'output' => $output,
        'seconds' => round((hrtime(true) - $started) / 1e9, 3),
        'reason' => $ok ? null : ($exit === 124 ? 'timeout' : 'structured_gate'),
    ];
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') !== __FILE__) return;
$opt = sqArgs(array_slice($argv, 1));
$paths = sqPaths();
$tasks = sqTasks($paths);
if (isset($opt['status'])) {
    if (!is_file($paths['state'])) {
        echo "очередь ещё не запускалась\n";
        exit(0);
    }
    echo file_get_contents($paths['state']);
    exit(0);
}
if (!isset($opt['run'])) {
    sqFail('нужно --run или --status');
}
if (!is_file($paths['db']) || !is_file($paths['rules'])) {
    sqFail('нет model.sqlite или rules.sqlite; сначала выполните decipher/unpack');
}

$lockPath = $paths['state'] . '.lock';
$lock = fopen($lockPath, 'c');
if (!is_resource($lock) || !flock($lock, LOCK_EX | LOCK_NB)) {
    sqFail('очередь уже выполняется другим процессом');
}
$state = [
    'queue' => 'rita-deterministic-text-layer',
    'mode' => 'solo',
    'started' => date('c'),
    'finished' => null,
    'status' => 'running',
    'tasks' => [],
    'pid' => getmypid(), 'timeout_seconds' => 300,
];
sqWriteState($paths['state'], $state);
foreach ($tasks as $task) {
    echo "\n[", $task['id'], "] ", $task['title'], "\n";
    $result = sqRun($task, 300, 65536);
    $state['tasks'][] = ['id' => $task['id'], 'title' => $task['title']] + $result;
    sqWriteState($paths['state'], $state);
    echo $result['ok'] ? "  да (" . $result['seconds'] . " с)\n" : "  BLOCKER (" . $result['seconds'] . " с)\n";
    if (!$result['ok']) {
        $state['status'] = $result['reason'] === 'timeout' ? 'interrupted' : 'blocked';
        $state['finished'] = date('c');
        sqWriteState($paths['state'], $state);
        fwrite(STDERR, $result['output'] . "\n");
        exit(1);
    }
}
$state['status'] = 'accepted';
$state['finished'] = date('c');
sqWriteState($paths['state'], $state);
echo "\nsolo-конвейер принят: ", $paths['state'], "\n";
