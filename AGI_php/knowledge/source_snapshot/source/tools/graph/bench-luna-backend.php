<?php
declare(strict_types=1);

ini_set('memory_limit', '12G');
$o = [];
foreach (array_slice($argv, 1) as $a) {
    if (preg_match('/^--([\w-]+)=(.*)$/s', $a, $m)) $o[$m[1]] = $m[2];
}
try {
    $weightsOut = (string)($o['weights-out'] ?? '');
    $logic = (string)($o['logic'] ?? '');
    $input = json_decode((string)($o['input-ids'] ?? ''), true, 512, JSON_THROW_ON_ERROR);
    $steps = (int)($o['steps'] ?? 0);
    $penalty = (float)($o['penalty'] ?? 1.1);
    if (!is_dir($weightsOut) || !is_file($weightsOut . '/ds.sqlite') || !is_file($logic) || !is_array($input)) {
        throw new RuntimeException('backend_unavailable');
    }
    if ($penalty !== 1.1) throw new RuntimeException('reference_penalty_unsupported');
    require_once __DIR__ . '/parity-luna-backend.php';
    $input = gvIds($input);
    $started = hrtime(true);
    $backend = parityLunaBackendLoad($weightsOut, $logic);
    $loaded = hrtime(true);
    $generated = parityLunaBackendGenerate($backend, $input, $steps, $penalty);
    $generatedAt = hrtime(true);
    $reference = qwRun($backend['weights'], $backend['config'], $input, $steps, '');
    if ($generated === [] || $reference !== $generated) throw new RuntimeException('generation_parity_mismatch');
    $seconds = (hrtime(true) - $started) / 1e9;
    echo json_encode([
        'output_ids' => gvIds($generated),
        'verified_against_reference' => $reference === $generated,
        'load_and_generation_seconds' => round($seconds, 6),
        'output_token_count' => count($reference),
        'output_tokens_per_second_total' => $seconds > 0 ? count($reference) / $seconds : null,
        'load_ns' => $loaded - $started,
        'generation_ns' => $generatedAt - $loaded,
        'reference_verification_ns' => hrtime(true) - $generatedAt,
        'ttft_seconds' => null,
        'decode_throughput' => null,
        'peak_memory_bytes' => memory_get_peak_usage(true),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
