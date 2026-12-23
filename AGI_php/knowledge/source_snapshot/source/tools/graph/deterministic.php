<?php
declare(strict_types=1);
/**
 * Единый детерминированный конвейер для локального оркестра.
 *
 * text → NFC → token ids → exact decode → text layers → morph cache.
 * Нейросеть сюда не входит: fallback получает весь prompt, а не только gaps.
 *
 *   php deterministic.php --db=model.sqlite --rules=rules.sqlite \
 *       --morph=morph.sqlite --text="Привет, мир!" --json
 *   printf '%s\n' '{"text":"Hello"}' | php deterministic.php ... --batch
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) ini_set('memory_limit', '512M');

$textLayer = __DIR__ . '/textlayers.php';
if (!is_file($textLayer)) {
    throw new RuntimeException('нет textlayers.php');
}
require_once $textLayer;
require_once __DIR__ . '/validation.php';

function dpArgs(array $args): array
{
    $out = [];
    foreach ($args as $arg) {
        if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $arg, $m)) {
            $out[$m[1]] = $m[2] ?? '1';
        }
    }
    return $out;
}

function dpFail(string $message): never
{
    fwrite(STDERR, $message . "\n");
    exit(1);
}

function dpMorph(PDO $db, array $words): array
{
    $query = $db->prepare(
        'SELECT DISTINCT w.lang, p.structure, p.source FROM mc_word w
         JOIN mc_pattern p ON p.id=w.pattern_id WHERE w.normalized=? ORDER BY p.structure'
    );
    $seen = [];
    $rows = [];
    foreach ($words as $word) {
        if (($word['kind'] ?? '') !== 'word') {
            continue;
        }
        $form = (string)$word['text'];
        $normalized = mb_strtolower($form, 'UTF-8');
        if (isset($seen[$normalized])) {
            continue;
        }
        $seen[$normalized] = true;
        $query->execute([$normalized]);
        $readings = $query->fetchAll(PDO::FETCH_ASSOC);
        if ($readings === []) {
            $rows[] = [
                'form' => $form,
                'normalized' => $normalized,
                'status' => 'unknown',
                'reason' => 'нет подтверждённой структуры в mc_word',
            ];
            continue;
        }
        $rows[] = [
            'form' => $form,
            'normalized' => $normalized,
            'status' => 'candidate',
            'cache' => 'hit',
            'readings' => $readings,
        ];
    }
    return $rows;
}

/**
 * Загружает только записи с полной идентичностью входа. Наличие записи без
 * отпечатка не даёт право назвать её exact replay.
 */
function dpReplayLoad(?string $path, string $identity): array
{
    if ($path === null || $path === '' || !is_file($path)) {
        return ['status' => 'unavailable', 'records' => []];
    }
    gvIdentity($identity);
    $data = json_decode((string)file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($data) || (isset($data['schema']) && $data['schema'] !== 'rita-deterministic/2')) {
        return ['status' => 'invalid', 'records' => []];
    }
    $records = $data['records'] ?? $data;
    if (!is_array($records)) return ['status' => 'invalid', 'records' => []];
    $out = [];
    foreach ($records as $record) {
        if (!is_array($record)) throw new InvalidArgumentException('invalid_replay_record');
        $saved = gvIdentity($record['identity'] ?? null);
        gvIds($record['input_ids'] ?? null);
        gvIds($record['output_ids'] ?? null);
        gvEvidence($record['evidence'] ?? null);
        if ($saved !== gvIdentity($identity)) continue;
        $key = hash('sha256', gvJson($record['input_ids']));
        if (isset($out[$key]) && $out[$key]['output_ids'] !== $record['output_ids']) {
            throw new RuntimeException('conflicting_replay');
        }
        $record['identity'] = $saved;
        $out[$key] = $record;
    }
    return ['status' => 'ready', 'records' => $out];
}

function dpProcess(
    string $text,
    array &$r,
    array $rules,
    ?PDO $morph,
    array $route = []
): array
{
    $started = hrtime(true);
    $normalizeStart = hrtime(true);
    $normalized = tkNormalize($text, $r);
    $normalizeNs = hrtime(true) - $normalizeStart;
    $encodeStart = hrtime(true);
    $ids = tkEncode($text, $r);
    $encodeNs = hrtime(true) - $encodeStart;
    $decodeStart = hrtime(true);
    $decoded = tkDecode($ids, $r);
    $decodeNs = hrtime(true) - $decodeStart;
    $analysis = tlAnalyze($text, $r, $rules);
    $checks = array_values(array_filter(
        $analysis['checks'],
        static fn(array $check): bool => !$check['ok']
    ));
    $morphStart = hrtime(true);
    $morphRows = $morph === null ? [] : dpMorph($morph, $analysis['words']);
    $morphNs = hrtime(true) - $morphStart;
    $unknown = array_values(array_filter(
        $morphRows,
        static fn(array $row): bool => ($row['status'] ?? '') === 'unknown'
    ));
    $roundtrip = tkEncode($decoded, $r) === $ids;
    $codecVerified = $checks === [] && $decoded === $normalized && $roundtrip;
    $replayStart = hrtime(true);
    $replay = $route['replay'] ?? ['status' => 'unavailable', 'records' => []];
    $key = hash('sha256', json_encode($ids));
    $record = $replay['records'][$key] ?? null;
    $identity = (string)($route['identity'] ?? '');
    $answer = null;
    $outputIds = null;
    $answerVerified = false;
    $selectedRoute = 'needs_inference';
    $evidence = [];
    if ($codecVerified && is_array($record) && $identity !== '') {
        if (gvIdentity($record['identity'] ?? null) !== gvIdentity($identity)
            || gvIds($record['input_ids'] ?? null) !== $ids) {
            throw new RuntimeException('replay_request_mismatch');
        }
        gvEvidence($record['evidence'] ?? null);
        $outputIds = gvIds($record['output_ids'] ?? null);
        foreach ($outputIds as $id) if (!isset($r['back'][$id])) throw new RuntimeException('unknown_output_id');
        $answer = tkDecode($outputIds, $r);
        $answerVerified = true;
        $selectedRoute = 'exact_replay';
        $evidence[] = ['kind' => 'replay', 'identity' => $identity];
    }
    $limits = [];
    if (!$codecVerified) $limits[] = 'codec_unverified';
    if ($morph === null) $limits[] = 'morphology_unavailable';
    if ($selectedRoute === 'needs_inference') $limits[] = 'no_verified_answer';
    return [
        'schema' => 'rita-deterministic/2',
        'input_text' => $text,
        'normalized_text' => $normalized,
        'token_ids' => $ids,
        'input_ids' => $ids,
        'model_prompt_text' => $text,
        'model_prompt_ids' => $ids,
        'token_count' => count($ids),
        'decoded_text' => $decoded,
        'decoded_input' => $decoded,
        'roundtrip' => $roundtrip,
        'normalization_loss_possible' => $text !== $normalized,
        'text_stats' => $analysis['stats'],
        'morph' => $morphRows,
        'morph_cache_hits' => count($morphRows) - count($unknown),
        'unknown_words' => $unknown,
        'gaps_for_model' => $unknown,
        'checks_failed' => $checks,
        'deterministic' => $codecVerified,
        'codec_verified' => $codecVerified,
        'output_ids' => $outputIds,
        'answer_text' => $answer,
        'answer_verified' => $answerVerified,
        'route' => $selectedRoute,
        'model_call_required' => $codecVerified && $selectedRoute === 'needs_inference',
        'model_call_performed' => false,
        'cache' => [
            'hit' => $selectedRoute === 'exact_replay',
            'kind' => $selectedRoute === 'exact_replay' ? 'exact_replay' : 'none',
        ],
        'morphology' => ['available' => $morph !== null, 'candidates' => $morphRows],
        'evidence' => $evidence,
        'limits' => $limits,
        'metrics' => [
            'monotonic_ns' => hrtime(true) - $started,
            'normalize_ns' => $normalizeNs, 'encode_ns' => $encodeNs,
            'decode_ns' => $decodeNs, 'morphology_ns' => $morphNs,
            'replay_ns' => hrtime(true) - $replayStart,
            'prefill_ns' => null, 'decode_model_ns' => null,
        ],
    ];
}

function dpLoad(array $opt): array
{
    $dbPath = (string)($opt['db'] ?? '');
    $rulesPath = (string)($opt['rules'] ?? '');
    if ($dbPath === '' || $rulesPath === '' || !is_file($dbPath) || !is_file($rulesPath)) {
        dpFail('нужно --db=model.sqlite --rules=rules.sqlite');
    }
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $r = tkLoad($db, $opt);
    $rules = tlLoadRules($rulesPath);
    $morph = null;
    $morphPath = (string)($opt['morph'] ?? '');
    if ($morphPath !== '' && is_file($morphPath)) {
        $morph = new PDO('sqlite:' . $morphPath);
        $morph->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $morph->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }
    return [$r, $rules, $morph];
}

function dpRequest(string $text, array &$r, array $rules, ?PDO $morph, array $route): array
{
    if ($text === '' || strlen($text) > 1048576 || !mb_check_encoding($text, 'UTF-8')) {
        return [
            'schema' => 'rita-deterministic/2', 'input_ids' => [], 'output_ids' => null,
            'decoded_input' => '', 'answer_text' => null, 'route' => 'needs_inference',
            'codec_verified' => false, 'answer_verified' => false, 'model_call_required' => false,
            'cache' => ['hit' => false, 'kind' => 'none'], 'morphology' => ['available' => $morph !== null, 'candidates' => []],
            'evidence' => [], 'limits' => ['empty_input'], 'error' => 'empty_input',
        ];
    }
    try {
        return dpProcess($text, $r, $rules, $morph, $route);
    } catch (Throwable $e) {
        return [
            'schema' => 'rita-deterministic/2', 'input_ids' => [], 'output_ids' => null,
            'decoded_input' => '', 'answer_text' => null, 'route' => 'needs_inference',
            'codec_verified' => false, 'answer_verified' => false, 'model_call_required' => false,
            'cache' => ['hit' => false, 'kind' => 'none'], 'morphology' => ['available' => $morph !== null, 'candidates' => []],
            'evidence' => [], 'limits' => ['request_error'], 'error' => $e->getMessage(),
        ];
    }
}
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') !== __FILE__) return;
$opt = dpArgs(array_slice($argv, 1));
[$r, $rules, $morph] = dpLoad($opt);
$identity = (string)($opt['identity'] ?? '');
try {
    $route = ['identity' => $identity, 'replay' => dpReplayLoad($opt['replay'] ?? null, $identity)];
} catch (Throwable $e) {
    dpFail($e->getMessage());
}
if (isset($opt['batch'])) {
    while (($line = fgets(STDIN, 1048578)) !== false) {
        if (strlen($line) > 1048576) dpFail('input_limit');
        $line = rtrim($line, "\r\n");
        if ($line === '') {
            echo json_encode(dpRequest('', $r, $rules, $morph, $route), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), "\n";
            continue;
        }
        $item = json_decode($line, true);
        $text = is_array($item) && is_string($item['text'] ?? null) ? $item['text'] : '';
        if (!is_array($item) || json_last_error() !== JSON_ERROR_NONE) {
            $result = dpRequest('', $r, $rules, $morph, $route);
            $result['error'] = 'invalid_json';
        } else {
            $result = dpRequest($text, $r, $rules, $morph, $route);
        }
        echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), "\n";
    }
    exit(0);
}
$text = isset($opt['text']) ? (string)$opt['text'] : (string)stream_get_contents(STDIN);
$result = dpRequest($text, $r, $rules, $morph, $route);
if (isset($opt['json'])) {
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), "\n";
} else {
    if (isset($result['error'])) dpFail($result['error']);
    echo $result['decoded_text'], "\n";
    echo 'tokens=', $result['token_count'], '; cache_hits=', $result['morph_cache_hits'],
        '; unknown=', count($result['unknown_words']), '; model_call_required=',
        $result['model_call_required'] ? 'yes' : 'no', "\n";
}
exit(isset($result['error']) ? 1 : 0);
