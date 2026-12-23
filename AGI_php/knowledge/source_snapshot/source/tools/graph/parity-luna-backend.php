<?php
declare(strict_types=1);
require_once __DIR__ . '/validation.php';

/**
 * Импортируемый PHP backend parity-luna.
 *
 * Runtime-зависимости только PHP/PDO и существующие read-only PHP-примитивы:
 * qw_model.php, ds.sqlite с весами и logic.php с mgForward. Node нужен только
 * внешнему независимому оракулу токенизатора, не этому backend.
 *
 * parityLunaBackendLoad(string $weightsOut, string $logicPath): array
 * parityLunaBackendGenerate(
 *   array $backend, array $promptIds, int $steps, float $penalty = 1.1,
 *   string $tracePath = ''
 * ): array
 */

function parityLunaBackendFail(string $message): never
{
    throw new RuntimeException($message);
}

function parityLunaBackendArmDeadline(int $milliseconds, string $diagnosticPath): void
{
    if ($milliseconds <= 0) return;
    $started = microtime(true);
    $diagnostic = ['status' => 'running', 'deadline_ms' => $milliseconds, 'stage' => 'backend_start'];
    $write = static function () use (&$diagnostic, $diagnosticPath, $started): void {
        $diagnostic['elapsed_ms'] = (int)round((microtime(true) - $started) * 1000);
        @file_put_contents($diagnosticPath, json_encode($diagnostic, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n");
    };
    register_shutdown_function($write);
    if (function_exists('pcntl_async_signals') && function_exists('pcntl_setitimer')) {
        pcntl_async_signals(true);
        pcntl_signal(SIGALRM, static function () use (&$diagnostic, $milliseconds, $write): never {
            $diagnostic['status'] = 'timeout';
            $diagnostic['stage'] = 'backend_generate';
            $write();
            exit(124);
        });
        pcntl_setitimer(ITIMER_REAL, $milliseconds / 1000.0);
    } elseif (function_exists('pcntl_alarm') && function_exists('pcntl_async_signals')) {
        pcntl_async_signals(true);
        pcntl_signal(SIGALRM, static function () use ($write, &$diagnostic): never {
            $diagnostic['status'] = 'timeout';
            $write();
            exit(124);
        });
        pcntl_alarm((int)ceil($milliseconds / 1000));
    } else {
        throw new RuntimeException('deadline_unavailable: use isolated process.php worker');
    }
}

function parityLunaBackendLoad(string $weightsOut, string $logicPath): array
{
    static $cache = [];
    $weightsOut = rtrim($weightsOut, '/');
    if (!is_file($weightsOut . '/ds.sqlite')) {
        parityLunaBackendFail('backend: нет ds.sqlite: ' . $weightsOut);
    }
    if (!is_file($logicPath) || !str_contains((string)file_get_contents($logicPath), 'function mgForward')) {
        parityLunaBackendFail('backend: нет PHP logic.php с mgForward: ' . $logicPath);
    }
    $root = dirname(__DIR__, 2);
    $qw = $root . '/var/code/deepseek/qw_model.php';
    if (!is_file($qw)) {
        parityLunaBackendFail('backend: нет read-only qw_model.php');
    }
    $cacheKey = parityLunaBackendFingerprint($weightsOut, $logicPath);
    if ($cache !== [] && !isset($cache[$cacheKey])) {
        throw new RuntimeException('backend_changed: restart worker to reload PHP functions and weights');
    }
    if (isset($cache[$cacheKey])) {
        return $cache[$cacheKey];
    }
    require_once $qw;
    require_once $logicPath;
    $cache[$cacheKey] = [
        'weights_out' => $weightsOut,
        'logic_path' => realpath($logicPath) ?: $logicPath,
        'config' => qwCfg($weightsOut),
        'weights' => qwLoad($weightsOut),
        'executor' => 'mgForward',
        'reference_executor' => 'qwRun',
        'runtime' => 'php',
    ];
    return $cache[$cacheKey];
}

/** Веса — не только каталог ds.sqlite: каждый shard участвует в идентичности. */
function parityLunaBackendFingerprint(string $weightsOut, string $logicPath): string
{
    $root = realpath($weightsOut);
    if ($root === false) throw new RuntimeException('weights_missing');
    $parts = gvReadDb($root . '/ds.sqlite')->query('SELECT DISTINCT db FROM ds_part ORDER BY db')->fetchAll(PDO::FETCH_COLUMN);
    $files = [$root . '/ds.sqlite', $logicPath,
        dirname(__DIR__, 2) . '/var/code/deepseek/qw_model.php',
        dirname(__DIR__, 2) . '/var/code/deepseek/rita_runtime.php',
        __FILE__, __DIR__ . '/bench-luna-backend.php'];
    foreach ($parts as $part) {
        $path = realpath($root . '/' . $part);
        if ($path === false || !str_starts_with($path, $root . '/')) throw new RuntimeException('weight_shard_missing_or_external');
        $files[] = $path;
    }
    $hashes = [];
    foreach (array_unique($files) as $file) {
        if (!is_file($file)) throw new RuntimeException('backend_dependency_missing:' . $file);
        $hashes[realpath($file)] = hash_file('sha256', $file);
    }
    return hash('sha256', gvJson(gvCanonical($hashes)));
}

function parityLunaBackendGenerate(
    array $backend,
    array $promptIds,
    int $steps,
    float $penalty = 1.1,
    string $tracePath = ''
): array {
    if ($promptIds === []) {
        parityLunaBackendFail('backend: prompt_ids не может быть пустым');
    }
    $promptIds = gvIds($promptIds);
    foreach ($promptIds as $id) {
        if (!is_int($id) || $id < 0) {
            parityLunaBackendFail('backend: prompt_ids должны быть неотрицательными integer');
        }
    }
    if ($steps < 0 || $steps > 63 || !is_finite($penalty) || $penalty <= 0) {
        parityLunaBackendFail('backend: steps < 0');
    }
    if (!isset($backend['weights'], $backend['config'])) {
        parityLunaBackendFail('backend: backend не загружен');
    }
    foreach ($promptIds as $id) {
        if (!isset($backend['weights']['model.embed_tokens'][$id])) parityLunaBackendFail('unknown_prompt_id');
    }
    $maxPosition = (int)($backend['config']['max_position_embeddings'] ?? 0);
    if ($maxPosition > 0 && count($promptIds) + $steps > $maxPosition) parityLunaBackendFail('context_limit');
    return mgForward(
        $backend['weights'],
        $backend['config'],
        $promptIds,
        $steps,
        $tracePath,
        $penalty
    );
}

function parityLunaBackendContract(): array
{
    return [
        'input' => ['prompt_ids' => 'list<int>', 'steps' => 'legacy int 0..63: maximum output count = steps+1', 'penalty' => 'positive finite float', 'trace_path' => 'optional file path'],
        'output' => 'list<int> generated token IDs, in generation order',
        'exactness' => 'exact only against the same passport, weights, executor and settings',
        'runtime' => ['php', 'pdo_sqlite', 'no_python', 'no_node', 'no_cloud'],
        'source' => ['weights' => 'external out/ds.sqlite', 'logic' => 'Rita/var/graph/.../unpacked/logic.php'],
        'limits' => ['does_not_infer_weights' => true, 'does_not_claim_provider_independence' => true],
    ];
}
