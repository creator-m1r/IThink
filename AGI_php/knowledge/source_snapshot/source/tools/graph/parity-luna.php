<?php
declare(strict_types=1);

/**
 * Независимая parity-проверка Qwen2.5 для дорожки parity-luna.
 *
 * Локальный слой сравнивает только общий примитив токенизации с SQL-дампом.
 * Строгий режим (--weights-out + --oracle-model) сравнивает несколько вопросов:
 * prompt ids, output ids, penalty/steps, конфигурацию и полный trace
 * qwRun (эталон) ↔ mgForward (граф). Этот файл ничего не меняет в общих
 * журналах; существующие PHP-примитивы читаются, но не изменяются.
 */
require_once __DIR__ . '/validation.php';

function plFail(string $message, int $code = 2): never
{
    fwrite(STDERR, $message . "\n");
    exit($code);
}

function plArgs(array $argv): array
{
    $out = [];
    foreach (array_slice($argv, 1) as $arg) {
        if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $arg, $m)) {
            $out[$m[1]] = $m[2] ?? '1';
        }
    }
    return $out;
}

function plHome(string $path): string
{
    return str_starts_with($path, '~/')
        ? (string)getenv('HOME') . substr($path, 1)
        : $path;
}

function plJson(mixed $value): string
{
    return gvJson($value);
}

function plStage(string $stage, array $extra = []): void
{
    $GLOBALS['PL_DIAG'] = array_merge($GLOBALS['PL_DIAG'] ?? [], [
        'stage' => $stage,
        'stage_at_ms' => (int)round((microtime(true) - (float)($GLOBALS['PL_STARTED'] ?? microtime(true))) * 1000),
    ], $extra);
    $path = $GLOBALS['PL_DIAG_PATH'] ?? '';
    if ($path !== '' && is_dir(dirname($path))) file_put_contents($path, plJson($GLOBALS['PL_DIAG']) . "\n");
}

function plArmDeadline(int $milliseconds, string $path): void
{
    $GLOBALS['PL_DIAG_PATH'] = $path;
    $GLOBALS['PL_STARTED'] = microtime(true);
    $GLOBALS['PL_DIAG'] = [
        'status' => 'running',
        'deadline_ms' => $milliseconds > 0 ? $milliseconds : null,
        'stage' => 'start',
    ];
    register_shutdown_function(static function (): void {
        $diag = $GLOBALS['PL_DIAG'] ?? ['status' => 'unknown'];
        if (($diag['status'] ?? '') === 'running') $diag['status'] = 'terminated';
        $diag['elapsed_ms'] = (int)round((microtime(true) - (float)($GLOBALS['PL_STARTED'] ?? microtime(true))) * 1000);
        $path = (string)($GLOBALS['PL_DIAG_PATH'] ?? '');
        if ($path !== '') @file_put_contents($path, plJson($diag) . "\n");
    });
    if ($milliseconds > 0 && function_exists('pcntl_async_signals') && function_exists('pcntl_setitimer')) {
        pcntl_async_signals(true);
        pcntl_signal(SIGALRM, static function () use ($milliseconds): never {
            $GLOBALS['PL_DIAG']['status'] = 'timeout';
            $GLOBALS['PL_DIAG']['timeout_signal'] = 'SIGALRM';
            $GLOBALS['PL_DIAG']['deadline_ms'] = $milliseconds;
            exit(124);
        });
        pcntl_setitimer(ITIMER_REAL, $milliseconds / 1000.0);
    } elseif ($milliseconds > 0 && function_exists('pcntl_alarm')) {
        pcntl_async_signals(true);
        pcntl_signal(SIGALRM, static function () use ($milliseconds): never {
            $GLOBALS['PL_DIAG']['status'] = 'timeout';
            $GLOBALS['PL_DIAG']['timeout_signal'] = 'SIGALRM';
            $GLOBALS['PL_DIAG']['deadline_ms'] = $milliseconds;
            exit(124);
        });
        pcntl_alarm((int)ceil($milliseconds / 1000));
    } elseif ($milliseconds > 0) {
        throw new RuntimeException('deadline_unavailable: use process.php isolated worker');
    }
}

function plCanonical(mixed $value): mixed
{
    if (!is_array($value)) return $value;
    if (array_is_list($value)) return array_map('plCanonical', $value);
    ksort($value);
    foreach ($value as $key => $item) $value[$key] = plCanonical($item);
    return $value;
}

function plFingerprint(array $passport): string
{
    return hash('sha256', plJson(plCanonical($passport)));
}

function plPassport(PDO $db, string $modelRoot, string $weightsOut, int $steps, float $penalty): array
{
    if ($steps < 0 || $steps > 63 || !is_finite($penalty) || $penalty <= 0) throw new InvalidArgumentException('invalid_generation_settings');
    $config = [];
    foreach ($db->query('SELECT k,v FROM ux_config ORDER BY k')->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $config[(string)$row['k']] = json_decode((string)$row['v'], true);
    }
    $model = $db->query('SELECT name,arch,license,source FROM ux_model LIMIT 1')->fetch(PDO::FETCH_ASSOC) ?: [];
    $tokenizer = dirname((string)$db->query('PRAGMA database_list')->fetch()['file']) . '/tokenizer.json';
    $rawTokenizer = $modelRoot !== '' ? rtrim($modelRoot, '/') . '/raw/tokenizer.json' : '';
    $port = $modelRoot !== '' ? rtrim($modelRoot, '/') . '/port.json' : '';
    $passport = [
        'schema' => 'rita-qwen-passport/1',
        'model' => $model,
        'config' => $config,
        'tokenizer' => [
            'sql_db' => realpath((string)$db->query('PRAGMA database_list')->fetch()['file']) ?: 'unavailable',
            'sql_sha256' => is_file((string)$db->query('PRAGMA database_list')->fetch()['file'])
                ? hash_file('sha256', (string)$db->query('PRAGMA database_list')->fetch()['file']) : 'unavailable',
            'source_json' => is_file($rawTokenizer) ? realpath($rawTokenizer) : 'unavailable',
            'sha256' => is_file($rawTokenizer) ? hash_file('sha256', $rawTokenizer) : 'unavailable',
        ],
        'weights' => [
            'out' => $weightsOut !== '' && is_dir($weightsOut) ? realpath($weightsOut) : 'unavailable',
            'ds_sha256' => is_file($weightsOut . '/ds.sqlite') ? hash_file('sha256', $weightsOut . '/ds.sqlite') : 'unavailable',
        ],
        'executor' => [
            'reference' => 'qwRun',
            'generated' => 'mgForward',
            'qw_model' => is_file(dirname(__DIR__, 2) . '/var/code/deepseek/qw_model.php')
                ? realpath(dirname(__DIR__, 2) . '/var/code/deepseek/qw_model.php') : 'unavailable',
            'qw_sha256' => is_file(dirname(__DIR__, 2) . '/var/code/deepseek/qw_model.php')
                ? hash_file('sha256', dirname(__DIR__, 2) . '/var/code/deepseek/qw_model.php') : 'unavailable',
            'logic_sha256' => is_file(dirname((string)$db->query('PRAGMA database_list')->fetch()['file']) . '/logic.php')
                ? hash_file('sha256', dirname((string)$db->query('PRAGMA database_list')->fetch()['file']) . '/logic.php') : 'unavailable',
        ],
        'generation' => [
            'mode' => 'greedy_with_repeat_penalty',
            'steps' => $steps,
            'penalty' => $penalty,
            'stop_eos' => $config['eos_token_id'] ?? 'unavailable',
            'stop_reference' => [151645, 151643],
        ],
        'port_json' => is_file($port) ? json_decode((string)file_get_contents($port), true) : 'unavailable',
    ];
    if ($weightsOut !== '' && is_file($weightsOut . '/ds.sqlite')) {
        $dbPath = (string)$db->query('PRAGMA database_list')->fetch()['file'];
        $logic = dirname($dbPath) . '/logic.php';
        if (is_file($logic)) {
            require_once __DIR__ . '/parity-luna-backend.php';
            $passport['weights']['backend_fingerprint'] = parityLunaBackendFingerprint($weightsOut, $logic);
        }
    }
    $passport['fingerprint'] = plFingerprint($passport);
    return $passport;
}

function plEvidenceSchema(PDO $db): void
{
    $db->exec('PRAGMA foreign_keys=ON');
    $db->exec('CREATE TABLE IF NOT EXISTS pl_evidence (
        id INTEGER PRIMARY KEY,
        passport_fingerprint TEXT NOT NULL,
        passport_json TEXT NOT NULL,
        question_id TEXT NOT NULL,
        request_json TEXT NOT NULL,
        output_ids_json TEXT NOT NULL,
        source TEXT NOT NULL,
        verification TEXT NOT NULL,
        created TEXT NOT NULL,
        UNIQUE(passport_fingerprint, question_id, request_json)
    )');
}

function plEvidenceWrite(PDO $db, array $passport, array $row, string $source, string $verification): void
{
    gvIdentity($passport['fingerprint'] ?? null);
    if (($passport['fingerprint'] ?? '') !== plFingerprint(array_diff_key($passport, ['fingerprint' => true]))) throw new RuntimeException('invalid_passport_fingerprint');
    gvIds($row['prompt_ids'] ?? null);
    gvIds($row['generated_output_ids'] ?? $row['reference_output_ids'] ?? null);
    if ($verification === 'verified' && (($passport['weights']['ds_sha256'] ?? 'unavailable') === 'unavailable' || $source === '')) {
        throw new RuntimeException('incomplete_verified_passport');
    }
    plEvidenceSchema($db);
    $request = ['prompt_ids' => $row['prompt_ids'], 'steps' => $row['steps'], 'penalty' => $row['penalty']];
    $st = $db->prepare('INSERT OR REPLACE INTO pl_evidence
        (passport_fingerprint,passport_json,question_id,request_json,output_ids_json,source,verification,created)
        VALUES(?,?,?,?,?,?,?,?)');
    $st->execute([
        $passport['fingerprint'], plJson($passport), (string)$row['id'], plJson($request),
        plJson($row['generated_output_ids'] ?? $row['reference_output_ids'] ?? []), $source, $verification, date('c'),
    ]);
}

function plEvidenceRead(PDO $db, array $passport, string $questionId, array $request): ?array
{
    plEvidenceSchema($db);
    $st = $db->prepare('SELECT * FROM pl_evidence WHERE passport_fingerprint=? AND question_id=? AND request_json=?');
    $st->execute([$passport['fingerprint'], $questionId, plJson($request)]);
    $row = $st->fetch(PDO::FETCH_ASSOC);
    if (!$row) return null;
    if ($row['verification'] !== 'verified' || trim($row['source']) === '') return null;
    if (!hash_equals($passport['fingerprint'], (string)$row['passport_fingerprint'])) return null;
    $saved = json_decode((string)$row['passport_json'], true);
    if (!is_array($saved) || plFingerprint(array_diff_key($saved, ['fingerprint' => true])) !== plFingerprint(array_diff_key($passport, ['fingerprint' => true]))) return null;
    $row['output_ids'] = gvIds(json_decode((string)$row['output_ids_json'], true, 512, JSON_THROW_ON_ERROR));
    return $row;
}

function plQuestions(): array
{
    return [
        ['id' => 'arith', 'text' => '2 + 2 =', 'system' => ''],
        ['id' => 'ru', 'text' => 'Привет, мир! Объясни кратко, что такое граф.', 'system' => ''],
        ['id' => 'code', 'text' => 'Write a PHP function that returns x + 1.', 'system' => ''],
        ['id' => 'unicode', 'text' => 'Мир 4D: é, π≈3.14159, 🚀', 'system' => ''],
        ['id' => 'question', 'text' => 'What is the capital of France?', 'system' => ''],
    ];
}

function plTraceRows(string $path): array
{
    if (!is_file($path)) {
        return [];
    }
    $db = new PDO('sqlite:' . $path);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $rows = $db->query('SELECT layer, op, dst, src, src2, part, sum FROM qw_trace ORDER BY step')->fetchAll();
    foreach ($rows as &$row) {
        $row['layer'] = (int)$row['layer'];
        $row['sum'] = (float)$row['sum'];
    }
    return $rows;
}

function plTraceEqual(array $a, array $b, float $epsilon = 0.0): array
{
    if (count($a) !== count($b)) {
        return ['ok' => false, 'reason' => 'число строк trace: ' . count($a) . ' ↔ ' . count($b)];
    }
    foreach ($a as $i => $left) {
        foreach (['layer', 'op', 'dst', 'src', 'src2', 'part'] as $key) {
            if (($left[$key] ?? null) !== ($b[$i][$key] ?? null)) {
                return ['ok' => false, 'reason' => "trace[$i].$key"];
            }
        }
        if (abs((float)$left['sum'] - (float)$b[$i]['sum']) > $epsilon) {
            return ['ok' => false, 'reason' => "trace[$i].sum"];
        }
    }
    return ['ok' => true, 'reason' => ''];
}

function plFirstDiff(array $a, array $b): ?int
{
    $n = max(count($a), count($b));
    for ($i = 0; $i < $n; $i++) {
        if (($a[$i] ?? null) !== ($b[$i] ?? null)) return $i;
    }
    return null;
}

if (realpath((string)($_SERVER['SCRIPT_FILENAME'] ?? '')) !== realpath(__FILE__)) {
    return;
}

$opt = plArgs($argv);
$root = dirname(__DIR__, 3);
$diagnosticsPath = plHome((string)($opt['diagnostics'] ?? ($root . '/Rita/var/graph/luna-parity/last-run-diagnostics.json')));
plArmDeadline((int)($opt['deadline-ms'] ?? (isset($opt['weights-out']) ? 60000 : 0)), $diagnosticsPath);
$dbPath = plHome((string)($opt['db'] ?? ($root . '/Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/model.sqlite')));
$tokenizer = __DIR__ . '/tokenizer.php';
if (!is_file($dbPath)) {
    plFail('нужен --db=model.sqlite');
}

$db = new PDO('sqlite:' . $dbPath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
plStage('load_tokenizer');
require_once $tokenizer;
$rules = tkLoad($db);
$questions = plQuestions();
if (isset($opt['question'])) {
    $questions = array_values(array_filter($questions, static fn(array $q): bool => $q['id'] === (string)$opt['question']));
}
if (isset($opt['max-questions'])) {
    $questions = array_slice($questions, 0, max(0, (int)$opt['max-questions']));
}
if ($questions === []) plFail('нет выбранных вопросов');
$penalty = (float)($opt['penalty'] ?? 1.1);
$steps = (int)($opt['steps'] ?? 1);
$local = [];
foreach ($questions as $question) {
    $promptText = tkChat((string)$question['system'], (string)$question['text'], $rules);
    $ids = tkEncode($promptText, $rules);
    $local[] = [
        'id' => $question['id'],
        'text' => $question['text'],
        'prompt_ids' => $ids,
        'prompt_text' => $promptText,
        'steps' => $steps,
        'penalty' => $penalty,
    ];
}
plStage('passport_ready', ['questions' => count($local)]);
$passport = plPassport($db, plHome((string)($opt['oracle-model'] ?? '')), plHome((string)($opt['weights-out'] ?? '')), $steps, $penalty);

$result = [
    'tool' => 'parity-luna',
    'model' => 'Qwen2.5',
    'passport' => $passport,
    'questions' => $local,
    'common_primitive' => [
        'kind' => 'SQL tokenizer layer',
        'ok' => count($local) === count($questions) && count(array_unique(array_map(
            static fn(array $row): string => plJson($row['prompt_ids']),
            $local
        ))) === count($local),
        'note' => 'Это не независимый оракул: все ids получены из локального SQL-дампа и PHP tokenizer.php.',
    ],
    'independent_oracle' => [
        'available' => false,
        'kind' => 'tokenizer.json Node oracle + Qwen weights qwRun',
        'note' => 'не запускался без явно переданных --oracle-model и --weights-out',
    ],
    'generation' => [],
    'status' => 'blocked_missing_oracle',
    'limitations' => [
        'tokenizer_is_not_weights' => true,
        'throughput_50000_tokens_per_second_not_measured' => true,
        'recorded_cipher_is_not_a_multi_question_oracle' => true,
        'rules_scope_is_token_codec_only' => true,
    ],
    'capabilities' => [
        'import_passport' => 'available',
        'exact_php_backend' => 'unavailable_until_weights_and_logic_are_supplied',
        'sql_evidence' => 'available',
        'delayed_output_id_check' => 'available_when_reference_weights_are_supplied',
        'rule_acceleration_scope' => 'codec_only',
    ],
    'bench_contract' => [
        'request' => ['passport_fingerprint', 'prompt_ids', 'steps', 'penalty', 'stop_eos'],
        'response' => ['output_ids', 'source', 'verification', 'first_diff_step'],
        'routes' => ['exact_replay', 'reference_model', 'needs_inference'],
        'missing_backend' => 'blocker',
        'speed_unit' => 'output_tokens_per_second',
    ],
];

$oracleModel = plHome((string)($opt['oracle-model'] ?? ''));
$weightsOut = plHome((string)($opt['weights-out'] ?? ''));
$canOracle = $oracleModel !== '' && is_file($oracleModel . '/raw/tokenizer.json');
$canWeights = $weightsOut !== '' && is_file($weightsOut . '/ds.sqlite');
if ($canOracle) {
    plStage('oracle_start');
    $oracleInput = [];
    foreach ($questions as $question) {
        $oracleInput[] = tkChat((string)$question['system'], (string)$question['text'], $rules);
    }
    $proc = proc_open(
        ['node', $root . '/Rita/tools/graph/tokenizer-oracle.mjs', '--model=' . $oracleModel],
        [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']],
        $pipes,
        $root
    );
    if (is_resource($proc)) {
        fwrite($pipes[0], plJson($oracleInput));
        fclose($pipes[0]);
        $oracleOut = trim((string)stream_get_contents($pipes[1]));
        $oracleErr = trim((string)stream_get_contents($pipes[2]));
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exit = proc_close($proc);
        $oracleIds = $exit === 0 ? json_decode($oracleOut, true) : null;
        $oracleOk = is_array($oracleIds) && count($oracleIds) === count($local);
        if ($oracleOk) {
            foreach ($local as $i => &$row) {
                $row['oracle_prompt_ids'] = $oracleIds[$i];
                $row['oracle_tokens_equal'] = $row['prompt_ids'] === $oracleIds[$i];
                if (!$row['oracle_tokens_equal']) {
                    $oracleOk = false;
                }
            }
            unset($row);
        }
        $result['independent_oracle'] = [
            'available' => true,
            'ok' => $oracleOk,
            'kind' => 'tokenizer.json Node oracle',
            'stderr' => $oracleErr,
        ];
    }
}

if ($canWeights) {
    if ($penalty !== 1.1) plFail('qwRun reference has fixed penalty=1.1');
    plStage('load_weights');
    $logic = dirname($dbPath) . '/logic.php';
    if (!is_file($logic)) {
        $logic = dirname($dbPath) . '/run.php';
    }
    require_once $root . '/Rita/var/code/deepseek/qw_model.php';
    if (!is_file($logic) || !str_contains((string)file_get_contents($logic), 'function mgForward')) {
        $result['generation'] = ['available' => false, 'note' => 'нет logic.php с mgForward'];
    } else {
        require_once $logic;
        $cfg = qwCfg($weightsOut);
        $weights = qwLoad($weightsOut);
        $generationOk = true;
        foreach ($local as $row) {
            plStage('reference_start', ['question' => $row['id']]);
            $refTrace = tempnam(sys_get_temp_dir(), 'parity-luna-ref-');
            $genTrace = tempnam(sys_get_temp_dir(), 'parity-luna-gen-');
            $reference = qwRun($weights, $cfg, $row['prompt_ids'], $steps, $refTrace);
            plStage('generated_start', ['question' => $row['id']]);
            $generated = mgForward($weights, $cfg, $row['prompt_ids'], $steps, $genTrace, $penalty);
            $trace = plTraceEqual(plTraceRows($refTrace), plTraceRows($genTrace));
            @unlink($refTrace);
            @unlink($genTrace);
            gvIds($reference);
            gvIds($generated);
            $same = $generated !== [] && $reference === $generated && $trace['ok'];
            $generationOk = $generationOk && $same;
            $result['generation'][] = [
                'id' => $row['id'],
                'reference_output_ids' => $reference,
                'generated_output_ids' => $generated,
                'actual_generated_token_count' => count($generated),
                'output_tokens_equal' => $reference === $generated,
                'first_diff_step' => plFirstDiff($reference, $generated),
                'stop_equal' => (
                    (in_array((int)end($reference), [151645, 151643], true))
                    === (in_array((int)end($generated), [151645, 151643], true))
                ),
                'trace_equal' => $trace['ok'],
                'trace_note' => $trace['reason'],
                'steps' => $steps,
                'penalty' => $penalty,
            ];
        }
        $result['independent_oracle']['weights_available'] = true;
        $result['independent_oracle']['generation_ok'] = $generationOk;
        $result['status'] = !$generationOk ? 'fail' :
            (($result['independent_oracle']['ok'] ?? false) === true ? 'pass' : 'generation_pass_tokenizer_unchecked');
        if (isset($opt['evidence-db'])) {
            $evdb = new PDO('sqlite:' . plHome((string)$opt['evidence-db']));
            foreach ($result['generation'] as $index => $generation) {
                plEvidenceWrite(
                    $evdb,
                    $passport,
                    $generation + ['prompt_ids' => $local[$index]['prompt_ids']],
                    'qwRun+mgForward',
                    $generation['output_tokens_equal'] && $generation['trace_equal'] ? 'verified' : 'mismatch'
                );
            }
            $result['evidence_db'] = plHome((string)$opt['evidence-db']);
        }
    }
} elseif ($canOracle) {
    $result['status'] = ($result['independent_oracle']['ok'] ?? false)
        ? 'tokenizer_pass_generation_blocked'
        : 'fail';
}

plStage('complete', ['status' => $result['status']]);
$GLOBALS['PL_DIAG']['status'] = 'completed';
$GLOBALS['PL_DIAG']['result_status'] = $result['status'];

if (isset($opt['strict']) && $result['status'] !== 'pass') {
    $result['strict_failure'] = true;
}
if (isset($opt['json'])) {
    echo plJson($result) . "\n";
} else {
    echo 'parity-luna: ', $result['status'], "\n";
    echo 'вопросов: ', count($local), '; шагов: ', $steps, '; penalty: ', $penalty, "\n";
    echo 'общий примитив токенизации: ', $result['common_primitive']['ok'] ? 'да' : 'нет', "\n";
    echo 'независимый оракул: ', $result['independent_oracle']['available'] ? 'доступен' : 'недоступен', "\n";
}
exit(isset($opt['strict']) && $result['status'] !== 'pass' ? 3 : 0);
