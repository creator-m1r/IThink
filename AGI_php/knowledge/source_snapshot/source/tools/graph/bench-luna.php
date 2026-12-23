<?php
declare(strict_types=1);

/**
 * Независимый короткий стенд слоёв Qwen/Rita.
 *
 * Не загружает веса без явного --model-out. Детерминированный слой запускается
 * отдельным PHP-процессом: cold = процесс на один вопрос, hot = один batch.
 * Скорость токенизации/кэша никогда не называется скоростью генерации.
 */

$root = dirname(__DIR__, 3);
require_once __DIR__ . '/process.php';
$opt = [
    'db' => 'Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/model.sqlite',
    'rules' => 'Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/rules.sqlite',
    'morph' => 'Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/morph.sqlite',
    'limit' => 0, 'repeat' => 3, 'model-out' => '', 'model-steps' => 0, 'json' => false,
];
foreach (array_slice($argv, 1) as $arg) {
    if ($arg === '--json') $opt['json'] = true;
    elseif (preg_match('/^--([\w-]+)=(.*)$/s', $arg, $m)) $opt[$m[1]] = $m[2];
}

$cases = [
    ['id' => 'fact', 'class' => 'fact', 'text' => 'Что такое вода?'],
    ['id' => 'math', 'class' => 'math', 'text' => 'Сколько будет 12 * 7?'],
    ['id' => 'definition', 'class' => 'definition', 'text' => 'Что означает слово «мост»?'],
    ['id' => 'unknown', 'class' => 'unknown', 'text' => 'Объясни редкое слово ксантогенат.'],
    ['id' => 'multi', 'class' => 'multi', 'text' => 'Сравни воду и лёд по состоянию вещества.'],
];
if ((int)$opt['limit'] > 0) $cases = array_slice($cases, 0, (int)$opt['limit']);

function blRun(array $command, string $input = ''): array
{
    return gpRun($command, $input, 60, 4194304);
}

function blTime(array $command, string $input = ''): array
{
    $start = hrtime(true);
    [$code, $out, $err] = blRun($command, $input);
    return [$code, $out, $err, (hrtime(true) - $start) / 1e9, null];
}

function blRows(string $out): array
{
    $rows = [];
    foreach (preg_split('/\R/', trim($out)) ?: [] as $line) {
        $row = json_decode($line, true);
        if (is_array($row)) $rows[] = $row;
    }
    return $rows;
}

function blPercentile(array $values, float $percent): ?float
{
    if ($values === []) return null;
    sort($values, SORT_NUMERIC);
    $index = (int)ceil((count($values) * $percent) / 100) - 1;
    return round((float)$values[max(0, min($index, count($values) - 1))], 6);
}

function blCommand(array $opt, bool $morph): array
{
    $cmd = [PHP_BINARY, __DIR__ . '/deterministic.php', '--db=' . $opt['db'], '--rules=' . $opt['rules'], '--batch'];
    if ($morph && is_file((string)$opt['morph'])) $cmd[] = '--morph=' . $opt['morph'];
    return $cmd;
}

if (!is_file((string)$opt['db']) || !is_file((string)$opt['rules'])) {
    fwrite(STDERR, "нет --db или --rules; укажите распакованный порт\n");
    exit(2);
}

$jsonLines = '';
foreach ($cases as $case) $jsonLines .= json_encode(['text' => $case['text']], JSON_UNESCAPED_UNICODE) . "\n";
$one = json_encode(['text' => $cases[0]['text']], JSON_UNESCAPED_UNICODE) . "\n";
$measure = [];
foreach (['tokenization' => false, 'cache' => true] as $name => $withMorph) {
    $coldTimes = $hotTimes = []; $coldRsses = $hotRsses = []; $rows = [];
    $code = $hotCode = 0; $err = $hotErr = '';
    $repeat = max(1, (int)$opt['repeat']);
    if ($repeat > 20) throw new InvalidArgumentException('repeat_limit');
    for ($run = 0; $run < $repeat; $run++) {
        [$code, $out, $err, $coldSeconds, $coldRss] = blTime(blCommand($opt, $withMorph), $one);
        [$hotCode, $hotOut, $hotErr, $hotSeconds, $hotRss] = blTime(blCommand($opt, $withMorph), $jsonLines);
        if ($code !== 0 || $hotCode !== 0) throw new RuntimeException('benchmark_child_failed: ' . $err . $hotErr);
        $coldTimes[] = $coldSeconds; $hotTimes[] = $hotSeconds;
        if ($coldRss !== null) $coldRsses[] = $coldRss;
        if ($hotRss !== null) $hotRsses[] = $hotRss;
        if ($run === $repeat - 1) $rows = blRows($hotOut);
    }
    if (count($rows) !== count($cases)) throw new RuntimeException('benchmark_missing_rows');
    $correct = 0; $roundtrip = 0; $modelCalls = 0; $cacheHits = 0; $unknown = 0; $tokens = 0;
    foreach ($rows as $row) {
        if (isset($row['error']) || ($row['codec_verified'] ?? false) !== true) throw new RuntimeException('benchmark_unverified_codec');
        $roundtrip += !empty($row['roundtrip']) ? 1 : 0;
        $correct += !empty($row['deterministic']) ? 1 : 0;
        $modelCalls += !empty($row['model_call_required']) ? 1 : 0;
        $cacheHits += (int)($row['morph_cache_hits'] ?? 0);
        $unknown += count((array)($row['unknown_words'] ?? []));
        $tokens += (int)($row['token_count'] ?? 0);
    }
    $measure[$name] = [
        'repeats' => $repeat,
        'cold_seconds' => round($coldTimes[count($coldTimes) - 1], 6),
        'hot_batch_seconds' => round($hotTimes[count($hotTimes) - 1], 6),
        'cold_p50_seconds' => blPercentile($coldTimes, 50),
        'cold_p95_seconds' => blPercentile($coldTimes, 95),
        'hot_p50_seconds' => blPercentile($hotTimes, 50),
        'hot_p95_seconds' => blPercentile($hotTimes, 95),
        'cold_max_rss_bytes' => $coldRsses === [] ? null : max($coldRsses),
        'hot_max_rss_bytes' => $hotRsses === [] ? null : max($hotRsses),
        'hot_questions' => count($rows), 'tokens' => $tokens,
        'roundtrip_ok' => $roundtrip, 'deterministic_ok' => $correct,
        'model_call_required' => $modelCalls, 'cache_hits' => $cacheHits,
        'unknown_words' => $unknown, 'exit_codes' => [$code, $hotCode],
        'stderr' => trim($err . $hotErr),
        'replay' => 'unavailable', 'prefill' => 'not_run', 'decode' => 'not_run',
    ];
}

$generation = [
    'status' => 'not-run',
    'reason' => '--model-out не указан; скорость токенизации и шаблона не является скоростью генерации',
];
if ((string)$opt['model-out'] !== '') {
    $out = rtrim((string)$opt['model-out'], '/');
    $steps = max(1, (int)$opt['model-steps']);
    $qwen = [PHP_BINARY, dirname(__DIR__) . '/qwen.php', '--out=' . $out, '--steps=' . $steps, '--ask=' . $cases[0]['text']];
    [$code, $stdout, $stderr, $seconds, $rss] = blTime($qwen);
    $generation = [
        'status' => $code === 0 ? 'measured' : 'failed',
        'steps_requested' => $steps, 'wall_seconds' => round($seconds, 6),
        'max_rss_bytes' => $rss,
        'exit_code' => $code, 'stdout_tail' => mb_substr(trim($stdout), -1000),
        'stderr_tail' => mb_substr(trim($stderr), -1000),
    ];
}

$report = [
    'bench' => 'bench-luna', 'php' => PHP_VERSION, 'at' => gmdate('c'),
    'cases' => $cases, 'metrics' => $measure, 'generation' => $generation,
    'limits' => [
        'memory' => 'child RSS не измеряется этим режимом; peak PHP процесса стенда не равен RSS модели',
        'quality' => 'правильность здесь только roundtrip/deterministic и наличие пробела для модели; ответы модели не оцениваются без --model-out',
        'morphology' => 'известная морфема/кэш не доказывает известный ответ',
        'generation' => 'tokens/sec генерации не вычисляется из токенизации, шаблона или числа steps',
    ],
];
if ($opt['json']) {
    echo json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
} else {
    printf("bench-luna: %d классов\n", count($cases));
    foreach ($measure as $name => $m) printf(
        "%-14s cold %.4fs hot %.4fs tokens %d roundtrip %d/%d cache %d unknown %d\n",
        $name, $m['cold_seconds'], $m['hot_batch_seconds'], $m['tokens'],
        $m['roundtrip_ok'], $m['hot_questions'], $m['cache_hits'], $m['unknown_words']
    );
    echo "generation: ", $generation['status'], "\n";
}
