<?php
declare(strict_types=1);

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) ini_set('memory_limit', '512M');

/**
 * Единый локальный вход продукта bench-luna.
 *
 *   php bench-luna-cli.php check
 *   php bench-luna-cli.php prepare --out=Rita/var/graph/luna-bench/product.sqlite \
 *       --model-db=.../model.sqlite --rules=.../rules.sqlite --morph=.../morph.sqlite
 *   php bench-luna-cli.php ask --db=.../product.sqlite --text="Что такое вода?"
 *   php bench-luna-cli.php logic --db=.../product.sqlite --text="Что такое вода?"
 *   php bench-luna-cli.php logic-trace --db=.../product.sqlite --run=1
 *   php bench-luna-cli.php logic-check --db=.../product.sqlite
 *   php bench-luna-cli.php bench --db=.../product.sqlite
 *
 * Исполнение использует только PHP, SQLite и уже подготовленные данные.
 * Отсутствующий точный backend является явным blocker, а не SQL-ответом.
 */

require_once __DIR__ . '/morph-luna-bench-adapter.php';
require_once __DIR__ . '/deterministic.php';
require_once __DIR__ . '/parity-luna-backend.php';
require_once __DIR__ . '/process.php';
require_once __DIR__ . '/logic-luna.php';
require_once __DIR__ . '/logic-answer.php';

function blcArgs(array $argv): array
{
    $out = ['_' => $argv[0] ?? ''];
    foreach (array_slice($argv, 1) as $arg) {
        if (preg_match('/^--([\w-]+)=(.*)$/s', $arg, $m)) $out[$m[1]] = $m[2];
        elseif (str_starts_with($arg, '--')) $out[substr($arg, 2)] = '1';
        elseif (!isset($out['command'])) $out['command'] = $arg;
    }
    return $out;
}

function blcFail(string $message, int $code = 2): never
{
    throw new RuntimeException($message, $code);
}

function blcPath(string $path): string
{
    if ($path === '') return '';
    if ($path[0] === '/') return $path;
    return getcwd() . '/' . $path;
}

function blcDigest(string $path): string
{
    if (!is_file($path)) return 'unavailable';
    $hash = hash_file('sha256', $path);
    return $hash === false ? 'unavailable' : $hash;
}

function blcManifest(PDO $db): array
{
    $rows = $db->query('SELECT name, value FROM bl_manifest ORDER BY name')->fetchAll(PDO::FETCH_KEY_PAIR);
    return is_array($rows) ? $rows : [];
}

function blcCheckManifest(array $manifest): array
{
    $problems = [];
    if (($manifest['schema'] ?? '') !== 'bench-luna-product/2') $problems[] = 'schema:incompatible';
    foreach (['steps', 'penalty', 'identity', 'backend', 'runtime_fingerprint'] as $key) {
        if (!isset($manifest[$key])) $problems[] = $key . ':missing';
    }
    if (($manifest['runtime_fingerprint'] ?? '') !== blcRuntimeFingerprint()) $problems[] = 'runtime:changed';
    if (($manifest['backend'] ?? '') === 'parity-qwRun-mgForward') {
        try {
            if (parityLunaBackendFingerprint($manifest['weights_out'], $manifest['logic']) !== ($manifest['backend_fingerprint'] ?? '')) {
                $problems[] = 'backend:changed';
            }
        } catch (Throwable $e) { $problems[] = 'backend:' . $e->getMessage(); }
    }
    return $problems;
}

function blcRuntimeFingerprint(): string
{
    $files = ['bench-luna-cli.php', 'bench-luna-backend.php', 'parity-luna-backend.php',
        'validation.php', 'deterministic.php', 'tokenizer.php', 'textlayers.php',
        'morph-luna-interpreter.php', 'morph-luna-product.php',
        'logic-luna.php', 'logic-answer.php', 'logic-answer.sql'];
    $hash = [];
    foreach ($files as $file) $hash[$file] = blcDigest(__DIR__ . '/' . $file);
    return hash('sha256', gvJson($hash));
}

function blcOpen(string $path): PDO
{
    if (!is_file($path)) blcFail('нет product.sqlite: ' . $path);
    mliOpen($path);
    $db = new PDO('sqlite:' . $path);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys=ON');
    return $db;
}

function blcPrepare(array $opt): void
{
    $out = blcPath((string)($opt['out'] ?? ''));
    $model = blcPath((string)($opt['model-db'] ?? ''));
    $rules = blcPath((string)($opt['rules'] ?? ''));
    $morph = blcPath((string)($opt['morph'] ?? ''));
    $modelRoot = blcPath((string)($opt['model-root'] ?? ''));
    $weightsOut = blcPath((string)($opt['weights-out'] ?? ''));
    $logic = blcPath((string)($opt['logic'] ?? ''));
    if ($out === '' || $model === '' || $rules === '') blcFail('prepare требует --out, --model-db и --rules');
    if (!is_file($model) || !is_file($rules)) blcFail('prepare: model-db/rules не найдены');
    // Не затирать открытую базу, не терять runtime-evidence и её WAL.
    if (file_exists($out)) blcFail('product exists; prepare into a new --out');
    $steps = filter_var($opt['steps'] ?? '0', FILTER_VALIDATE_INT);
    $penalty = filter_var($opt['penalty'] ?? '1.1', FILTER_VALIDATE_FLOAT);
    if ($steps === false || $steps < 0 || $steps > 63 || $penalty !== 1.1) blcFail('supported settings: steps=0..63, penalty=1.1');
    if ($morph !== '' && !is_file($morph)) blcFail('morph:missing');
    $hasBackend = $weightsOut !== '' || $logic !== '';
    if ($hasBackend && ($weightsOut === '' || $logic === '')) blcFail('weights-out and logic required together');
    $backendFingerprint = $hasBackend ? parityLunaBackendFingerprint($weightsOut, $logic) : 'unavailable';
    $dir = dirname($out);
    if (!is_dir($dir) && !mkdir($dir, 0775, true)) blcFail('не создать каталог продукта');
    $tmp = $out . '.tmp.' . getmypid() . '.' . bin2hex(random_bytes(6));
    $built = mlbBuild(['model' => $model, 'rules' => $rules, 'morph' => $morph === '' ? null : $morph,
        'answers' => ($opt['replay'] ?? '') !== '' ? blcPath($opt['replay']) : null, 'out' => $tmp]);
    if (!$built['ok']) blcFail('product build failed');
    $db = blcOpen($tmp);
    $ruleSql = file_get_contents(__DIR__ . '/logic-answer.sql');
    if ($ruleSql === false) blcFail('logic_rules_missing');
    $db->exec($ruleSql);
    $db->exec('CREATE TABLE bl_manifest (name TEXT PRIMARY KEY, value TEXT NOT NULL)');
    $identity = $hasBackend ? hash('sha256', gvJson([
        'model' => blcDigest($model), 'backend' => $backendFingerprint,
        'runtime' => blcRuntimeFingerprint(), 'steps' => $steps, 'penalty' => $penalty,
    ])) : (string)($opt['identity'] ?? 'unavailable');
    if ($identity !== 'unavailable') gvIdentity($identity);
    $manifest = [
        'schema' => 'bench-luna-product/2', 'created' => gmdate('c'),
        'model_db' => $model, 'rules' => $rules, 'morph' => is_file($morph) ? $morph : '',
        'model_root' => $modelRoot, 'weights_out' => $weightsOut, 'logic' => $logic,
        'model_db_sha256' => blcDigest($model), 'rules_sha256' => blcDigest($rules),
        'morph_sha256' => is_file($morph) ? blcDigest($morph) : '',
        'weights_out_sha256' => $weightsOut !== '' && is_file($weightsOut . '/ds.sqlite') ? blcDigest($weightsOut . '/ds.sqlite') : '',
        'steps' => (string)$steps, 'penalty' => (string)$penalty,
        'identity' => $identity,
        'runtime_fingerprint' => blcRuntimeFingerprint(),
        'backend_fingerprint' => $backendFingerprint,
        'executor' => 'Rita/tools/graph/deterministic.php',
        'network' => 'not_used', 'backend' => $hasBackend ? 'parity-qwRun-mgForward' : 'unavailable',
    ];
    $put = $db->prepare('INSERT INTO bl_manifest(name,value) VALUES(?,?)');
    foreach ($manifest as $k => $v) $put->execute([$k, $v]);
    $replayCount = (int)$db->query('SELECT count(*) FROM mlp_evidence')->fetchColumn();
    $db->exec('PRAGMA wal_checkpoint(TRUNCATE)');
    $db->exec('PRAGMA journal_mode=DELETE');
    $db = null;
    // link не перезаписывает цель даже при одновременных prepare.
    if (!link($tmp, $out)) blcFail('не удалось атомарно установить новый product.sqlite');
    unlink($tmp);
    echo json_encode(['status' => 'ready', 'db' => $out, 'schema' => $manifest['schema'],
        'replay_records' => $replayCount, 'identity' => $identity, 'product_schema' => MLP_SCHEMA],
        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
}

function blcChat(string $question, string $history, array $rules): string
{
    if ($history === '') return tkChat('', $question, $rules);
    $messages = json_decode($history, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($messages) || !array_is_list($messages)) blcFail('history must be JSON list of role/content messages');
    // Реализован именно Qwen ChatML; неизвестный шаблон не подменять.
    tkChat('', $question, $rules); // Проверка наличия полей шаблона.
    $c = $rules['chat'];
    $prefix = $c['turn_start'] . ($c['role_system'] ?? 'system') . $c['role_sep']
        . ($c['system_default'] ?? '') . $c['turn_end'];
    foreach ($messages as $i => $message) {
        $role = $i % 2 === 0 ? 'user' : 'assistant';
        if (!is_array($message) || ($message['role'] ?? '') !== $role || !is_string($message['content'] ?? null)) blcFail('invalid_history');
        $prefix .= $c['turn_start'] . ($role === 'user' ? $c['role_user'] : ($c['role_assistant'] ?? 'assistant'))
            . $c['role_sep'] . $message['content'] . $c['turn_end'];
    }
    if (count($messages) % 2 !== 0) blcFail('history must contain completed user/assistant turns');
    return $prefix . $c['turn_start'] . $c['role_user'] . $c['role_sep'] . $question . $c['turn_end']
        . $c['turn_start'] . ($c['role_assistant'] ?? 'assistant') . $c['role_sep'];
}

function blcCapture(array $command, int $timeout = 60, int $maxLog = 65536): array
{
    return gpRun($command, '', $timeout, $maxLog);
}

function blcGenerate(array $manifest, array $result, int $steps, float $penalty, int $timeout = 60): array
{
    if (($manifest['backend'] ?? '') !== 'parity-qwRun-mgForward') {
        return ['status' => 'blocked', 'reason' => 'reference_backend_unavailable'];
    }
    $cmd = [PHP_BINARY, __DIR__ . '/bench-luna-backend.php',
        '--weights-out=' . $manifest['weights_out'], '--logic=' . $manifest['logic'],
        '--input-ids=' . gvJson($result['input_ids']), '--steps=' . $steps, '--penalty=' . $penalty];
    $started = hrtime(true);
    [$code, $stdout, $stderr] = blcCapture($cmd, $timeout, 65536);
    $payload = json_decode(trim($stdout), true);
    if ($code !== 0 || !is_array($payload)) {
        return ['status' => 'blocked', 'reason' => $code === 124 ? 'backend_timeout' : 'backend_failed',
            'exit_code' => $code, 'log' => $stderr];
    }
    $payload['status'] = 'measured';
    $payload['worker_total_seconds'] = (hrtime(true) - $started) / 1e9;
    return $payload;
}

function blcRequest(array $opt, PDO $db, array $manifest, array &$r, array $rules, ?PDO $morph, bool $withLogic = false): array
{
    $started = hrtime(true);
    $requestedSteps = filter_var($opt['steps'] ?? $manifest['steps'] ?? '0', FILTER_VALIDATE_INT);
    $requestedPenalty = filter_var($opt['penalty'] ?? $manifest['penalty'] ?? '1.1', FILTER_VALIDATE_FLOAT);
    if ($requestedSteps === false || $requestedPenalty === false || !is_finite($requestedPenalty)) blcFail('invalid_generation_settings');
    if ($requestedSteps !== (int)($manifest['steps'] ?? $requestedSteps)
        || abs($requestedPenalty - (float)($manifest['penalty'] ?? $requestedPenalty)) > 1e-12) {
        blcFail('несовместимые настройки: требуется новый prepare для steps/penalty', 3);
    }
    $text = (string)($opt['text'] ?? '');
    if ($text === '' || strlen($text) > 65536 || !mb_check_encoding($text, 'UTF-8')) blcFail('invalid_question');
    $history = (string)($opt['history'] ?? '');
    if (strlen($history) > 65536) blcFail('history_limit');
    $identity = $manifest['identity'];
    if (isset($opt['identity']) && $opt['identity'] !== $identity) blcFail('identity_override_forbidden');
    $prompt = blcChat($text, $history, $r);
    $result = dpRequest($prompt, $r, $rules, $morph, []);
    if (!$result['codec_verified']) blcFail('codec_failed');
    $result['question_text'] = $text;
    $result['history_preserved'] = $history;
    $result['inference_allowed'] = !isset($opt['no-inference']);
    $lookupAt = hrtime(true);
    $hit = $identity === 'unavailable' ? ['hit' => false] : mliReplay($db, $result['input_ids'], gvIdentity($identity));
    $result['metrics']['replay_ns'] = hrtime(true) - $lookupAt;
    if ($hit['hit']) {
        $result['output_ids'] = gvIds($hit['output_ids']);
        $result['route'] = 'exact_replay';
        $result['answer_verified'] = true;
        $result['model_call_required'] = false;
        $result['cache'] = ['hit' => true, 'kind' => 'exact_replay'];
        $result['evidence'][] = $hit['evidence'];
    }
    if ($withLogic) {
        $logicAt = hrtime(true);
        $run = dllAnalyze($db, $text, $r);
        $decision = $hit['hit'] ? ['status' => 'skipped', 'code' => 'exact_replay', 'output_ids' => $result['output_ids']]
            : ($run['status'] === 'failed' ? ['status' => 'gap', 'code' => 'question_analysis_failed']
                : dlaEvaluate($db, $text, $history));
        if ($decision['status'] === 'derived') {
            $outputIds = tkEncode($decision['answer_text'], $r);
            if ($outputIds === [] || tkDecode($outputIds, $r) !== $decision['answer_text']) blcFail('logic_answer_codec_failed');
            $decision['output_ids'] = $outputIds;
            $result['output_ids'] = $outputIds;
            $result['route'] = 'sql_rule';
            $result['answer_verified'] = true;
            $result['answer_verification_scope'] = 'integer_rule_only';
            $result['model_call_required'] = false;
        }
        $run['results'][] = ['kind' => 'ask_decision', 'value' => [
            'request_sha256' => hash('sha256', gvJson([$text, $history, $identity, $requestedSteps, $requestedPenalty, $result['input_ids']])),
            'decision' => $decision,
        ]];
        $run['logic_sha256'] = dllHash($run);
        $result['logic'] = ['run' => dllStore($db, $run), 'logic_sha256' => $run['logic_sha256'],
            'analysis_status' => $run['status'], 'decision' => $decision];
        $result['metrics']['logic_ns'] = hrtime(true) - $logicAt;
    }
    if (!$result['answer_verified'] && !isset($opt['no-inference'])) {
        $timeout = filter_var($opt['timeout'] ?? '60', FILTER_VALIDATE_INT);
        if ($timeout === false || $timeout < 1 || $timeout > 300) blcFail('timeout must be 1..300 seconds');
        if (count($result['input_ids']) > 8192) blcFail('backend_prompt_limit');
        // Не выполнять два экземпляра тяжёлого PHP-ядра этого продукта.
        $lock = fopen((string)$opt['db'] . '.inference.lock', 'c');
        if (!is_resource($lock) || !flock($lock, LOCK_EX | LOCK_NB)) blcFail('backend_busy');
        $result['model_call_performed'] = $manifest['backend'] === 'parity-qwRun-mgForward';
        try { $generated = blcGenerate($manifest, $result, $requestedSteps, $requestedPenalty, $timeout); }
        finally { flock($lock, LOCK_UN); fclose($lock); }
        if ($generated['status'] !== 'measured' || ($generated['verified_against_reference'] ?? false) !== true) {
            $result['limits'][] = $generated['reason'] ?? 'unverified_generation';
            $result['backend'] = $generated;
        } else {
            $result['output_ids'] = gvIds($generated['output_ids']);
            if ($result['output_ids'] === [] || count($result['output_ids']) > $requestedSteps + 1) blcFail('invalid_generation_count');
            $result['answer_verified'] = true;
            $result['route'] = 'reference_model';
            $result['model_call_required'] = false;
            $result['generation'] = $generated;
            $result['evidence'][] = ['verification' => 'verified', 'source' => 'qwRun+mgForward',
                'scope' => 'same PHP primitives; not independent provider oracle'];
        }
    }
    if ($result['output_ids'] !== null) {
        foreach ($result['output_ids'] as $id) if (!isset($r['back'][$id])) blcFail('unknown_output_id');
        $answer = tkDecode($result['output_ids'], $r);
        $result['answer_text'] = mb_check_encoding($answer, 'UTF-8') ? $answer : null;
        $result['answer_bytes_hex'] = bin2hex($answer);
        $result['limits'] = array_values(array_diff($result['limits'], ['no_verified_answer']));
        if ($result['route'] === 'reference_model') {
            mlpStoreEvidence($db, ['identity' => gvIdentity($identity), 'input_ids' => $result['input_ids'],
                'output_ids' => $result['output_ids'], 'evidence' => end($result['evidence'])], 'runtime');
        }
    }
    $result['metrics']['request_ns'] = hrtime(true) - $started;
    return $result;
}

function blcAsk(array $opt): void
{
    $started = hrtime(true);
    $db = blcOpen(blcPath((string)($opt['db'] ?? '')));
    $manifest = blcManifest($db);
    if (($bad = blcCheckManifest($manifest)) !== []) blcFail('product blocked: ' . implode(', ', $bad), 3);
    $path = blcPath($opt['db']);
    [$r, $rules, $morph] = dpLoad(['db' => $path, 'rules' => $path,
        'morph' => $manifest['morph'] !== '' ? $path : '']);
    $result = blcRequest($opt, $db, $manifest, $r, $rules, $morph, true);
    $result['metrics']['total_ns'] = hrtime(true) - $started;
    echo gvJson($result) . "\n";
    if (!$result['answer_verified']) exit(3);
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') !== __FILE__) return;
try {
$opt = blcArgs($argv);
$command = $opt['command'] ?? '';
if ($command === 'check') {
    $ready = extension_loaded('pdo_sqlite') && extension_loaded('mbstring') && extension_loaded('intl') && function_exists('proc_open');
    echo json_encode(['status' => $ready ? 'ready' : 'blocked',
        'php' => PHP_VERSION, 'pdo_sqlite' => extension_loaded('pdo_sqlite'),
        'mbstring' => extension_loaded('mbstring'), 'intl' => extension_loaded('intl'), 'proc_open' => function_exists('proc_open'),
        'network' => 'not used'], JSON_PRETTY_PRINT) . "\n";
    exit($ready ? 0 : 2);
}
if ($command === 'prepare') blcPrepare($opt);
elseif ($command === 'ask') blcAsk($opt);
elseif ($command === 'logic') { $opt['command'] = 'run'; dllCommand($opt); }
elseif ($command === 'logic-trace') { $opt['command'] = 'trace'; dllCommand($opt); }
elseif ($command === 'logic-check') { $opt['command'] = 'check'; dllCommand($opt); }
elseif ($command === 'logic-stats') { $opt['command'] = 'stats'; dllCommand($opt); }
elseif ($command === 'logic-catalog') { $opt['command'] = 'catalog'; dllCommand($opt); }
elseif ($command === 'bench') {
    $db = blcOpen(blcPath((string)($opt['db'] ?? '')));
    $m = blcManifest($db);
    if (($bad = blcCheckManifest($m)) !== []) blcFail('продукт заблокирован: ' . implode(', ', $bad), 3);
    $started = hrtime(true);
    $path = blcPath($opt['db']);
    [$r, $rules, $morph] = dpLoad(['db' => $path, 'rules' => $path, 'morph' => $m['morph'] !== '' ? $path : '']);
    $times = []; $routes = []; $outputs = 0;
    $repeat = filter_var($opt['repeat'] ?? '3', FILTER_VALIDATE_INT);
    if ($repeat === false || $repeat < 1 || $repeat > 20) blcFail('repeat must be 1..20');
    for ($i = 0; $i < $repeat; $i++) {
        $item = blcRequest($opt + ['text' => 'Что такое вода?', 'no-inference' => '1'], $db, $m, $r, $rules, $morph);
        $times[] = $item['metrics']['request_ns'];
        $routes[] = $item['route'];
        $outputs += count($item['output_ids'] ?? []);
    }
    sort($times, SORT_NUMERIC);
    echo gvJson(['schema' => 'bench-luna-product/2', 'kind' => 'replay_or_miss',
        'generation' => 'not_run', 'routes' => $routes, 'requests' => $repeat, 'output_tokens' => $outputs,
        'warm_p50_ns' => $times[(int)ceil($repeat * 0.5) - 1], 'warm_p95_ns' => $times[(int)ceil($repeat * 0.95) - 1],
        'total_ns' => hrtime(true) - $started, 'peak_memory_bytes' => memory_get_peak_usage(true),
        'output_tokens_per_second' => $outputs > 0 ? $outputs * 1e9 / array_sum($times) : null]) . "\n";
} else blcFail('команда: check | prepare | ask | bench | logic | logic-trace | logic-check | logic-stats | logic-catalog');
} catch (Throwable $e) {
    fwrite(STDERR, gvJson(['error' => $e->getMessage(), 'status' => 'blocked']) . "\n");
    exit(in_array($e->getCode(), [2, 3, 4], true) ? $e->getCode() : 2);
}
