<?php
declare(strict_types=1);
/**
 * Изолированный кэш токенизации и кандидатов морфологии.
 *
 * Ключ включает версию протокола, отпечаток model.sqlite и отпечаток
 * rules.sqlite. В запись попадает полный контекст разбиения: NFC-текст,
 * pre-tokenizer/special context, куски и BPE ids. Кандидаты являются
 * эвристическими и неоднозначными; они никогда не заменяют вызов модели.
 *
 *   php morph-luna-cache.php --db=model.sqlite --rules=rules.sqlite \
 *     --cache=morph-luna.sqlite --text="Привет, мир!" --json
 *   php morph-luna-cache.php --cache=morph-luna.sqlite --check
 */

require_once __DIR__ . '/tokenizer.php';
require_once __DIR__ . '/textlayers.php';

const ML_PROTOCOL = 'morph-luna-cache/1';
const ML_API_SCHEMA = 'morph-luna/api/1';

function mlArgs(array $args): array
{
    $out = [];
    foreach ($args as $arg) {
        if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $arg, $m)) {
            $out[$m[1]] = $m[2] ?? '1';
        }
    }
    return $out;
}

function mlCanonical(mixed $value): string
{
    if (is_array($value)) {
        if (array_is_list($value)) {
            return '[' . implode(',', array_map('mlCanonical', $value)) . ']';
        }
        ksort($value);
        $parts = [];
        foreach ($value as $key => $item) {
            $parts[] = json_encode((string)$key, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                . ':' . mlCanonical($item);
        }
        return '{' . implode(',', $parts) . '}';
    }
    return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
}

function mlHashFile(string $path): string
{
    if (!is_file($path)) {
        throw new RuntimeException('нет файла: ' . $path);
    }
    $hash = hash_file('sha256', $path);
    if ($hash === false) {
        throw new RuntimeException('не вычислен отпечаток: ' . $path);
    }
    return $hash;
}

/** Отпечаток именно правил, влияющих на BPE; порядок SQL стабилизирован. */
function mlModelIdentity(PDO $db, string $path): string
{
    $tables = ['ux_token', 'ux_merge', 'ux_special', 'ux_alphabet', 'ux_pretok', 'ux_normalizer', 'ux_chat'];
    $hash = hash_init('sha256');
    hash_update($hash, mlCanonical(['path' => realpath($path) ?: $path, 'protocol' => ML_PROTOCOL]));
    foreach ($tables as $table) {
        hash_update($hash, "\n" . $table . "\n");
        $rows = $db->query('SELECT * FROM ' . $table . ' ORDER BY 1');
        while ($row = $rows->fetch(PDO::FETCH_ASSOC)) hash_update($hash, mlCanonical($row) . "\n");
    }
    return hash_final($hash);
}

function mlRulesIdentity(string $path): string
{
    return mlHashFile($path);
}

function mlSchema(PDO $db): void
{
    $db->exec('PRAGMA foreign_keys=ON');
    $db->exec('PRAGMA busy_timeout=5000');
    $db->exec('PRAGMA journal_mode=WAL');
    $db->exec('CREATE TABLE IF NOT EXISTS ml_meta (
        name TEXT PRIMARY KEY, value TEXT NOT NULL
    )');
    $protocol = $db->query("SELECT value FROM ml_meta WHERE name='protocol'")->fetchColumn();
    if ($protocol !== false && $protocol !== ML_PROTOCOL) throw new RuntimeException('incompatible_cache_protocol');
    $db->exec('CREATE TABLE IF NOT EXISTS ml_entry (
        id INTEGER PRIMARY KEY,
        protocol TEXT NOT NULL,
        model_id TEXT NOT NULL,
        rules_id TEXT NOT NULL,
        input_hash TEXT NOT NULL,
        input_text TEXT NOT NULL,
        normalized_text TEXT NOT NULL,
        context_json TEXT NOT NULL,
        candidates_json TEXT NOT NULL,
        created TEXT NOT NULL,
        last_hit TEXT NOT NULL,
        hits INTEGER NOT NULL DEFAULT 0,
        UNIQUE(protocol, model_id, rules_id, input_hash)
    )');
    $db->exec('CREATE INDEX IF NOT EXISTS ml_entry_lookup
        ON ml_entry(protocol, model_id, rules_id, input_hash)');
    $meta = $db->prepare('INSERT OR REPLACE INTO ml_meta(name,value) VALUES(?,?)');
    $meta->execute(['protocol', ML_PROTOCOL]);
}

/** Importable handle: opening the cache does not load tokenizer tables. */
function mlOpen(string $cachePath, ?string $modelId = null, ?string $rulesId = null): array
{
    if ($cachePath === '') {
        throw new InvalidArgumentException('cache_path_empty');
    }
    $db = new PDO('sqlite:' . $cachePath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    mlSchema($db);
    return [
        'schema' => ML_API_SCHEMA,
        'cache' => $db,
        'model_id' => $modelId ?? 'unavailable',
        'rules_id' => $rulesId ?? 'unavailable',
        'tokenizer_loaded' => false,
        'errors' => [],
    ];
}

/** Read-only exact cache lookup: не загружает таблицы кодека и не пишет счётчики. */
function mlLookup(PDO $cache, string $modelId, string $rulesId, string $input): array
{
    if ($modelId === '' || $rulesId === '' || $modelId === 'unavailable' || $rulesId === 'unavailable') {
        return [
            'schema' => ML_API_SCHEMA, 'hit' => false, 'kind' => 'none',
            'error' => ['code' => 'identity_unavailable', 'message' => 'model and rules identity are required'],
            'model_call_required' => true,
        ];
    }
    $st = $cache->prepare('SELECT * FROM ml_entry WHERE protocol=? AND model_id=? AND rules_id=? AND input_hash=?');
    $st->execute([ML_PROTOCOL, $modelId, $rulesId, hash('sha256', $input)]);
    $row = $st->fetch(PDO::FETCH_ASSOC);
    if ($row === false) {
        return [
            'schema' => ML_API_SCHEMA, 'hit' => false, 'kind' => 'none',
            'model_id' => $modelId, 'rules_id' => $rulesId,
            'error' => ['code' => 'cache_miss', 'message' => 'no exact cached input'],
            'model_call_required' => true,
        ];
    }
    if ($row['input_text'] !== $input) throw new RuntimeException('cache_input_mismatch');
    $context = json_decode((string)$row['context_json'], true, 512, JSON_THROW_ON_ERROR);
    $candidates = json_decode((string)$row['candidates_json'], true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($context) || !is_array($candidates)) throw new RuntimeException('invalid_cache_payload');
    return [
        'schema' => ML_API_SCHEMA, 'hit' => true, 'kind' => 'morph-luna',
        'model_id' => $modelId, 'rules_id' => $rulesId,
        'input_text' => $row['input_text'], 'normalized_text' => $row['normalized_text'],
        'context' => $context,
        'candidates' => $candidates,
        'morphology' => ['available' => true, 'candidates' => $candidates],
        'model_call_required' => true,
        'error' => null,
    ];
}

/** Cache-first entry point for bench; callback is invoked only after an exact miss. */
function mlCachedEncode(PDO $cache, string $modelId, string $rulesId, string $input, callable $onMiss): array
{
    $hit = mlLookup($cache, $modelId, $rulesId, $input);
    if ($hit['hit']) return $hit;
    if (($hit['error']['code'] ?? '') === 'identity_unavailable') return $hit;
    $value = $onMiss($input);
    if (!is_array($value) || !isset($value['normalized_text'], $value['context'], $value['candidates'])) {
        return [
            'schema' => ML_API_SCHEMA, 'hit' => false, 'kind' => 'error',
            'error' => ['code' => 'invalid_miss_result', 'message' => 'miss callback returned incomplete result'],
            'model_call_required' => true,
        ];
    }
    mlGetOrCompute($cache, $modelId, $rulesId, $input, static function () use ($value): array {
        return $value;
    });
    return [
        'schema' => ML_API_SCHEMA, 'hit' => false, 'kind' => 'morph-luna',
        'model_id' => $modelId, 'rules_id' => $rulesId,
        'input_text' => $input, 'normalized_text' => $value['normalized_text'],
        'context' => $value['context'], 'candidates' => $value['candidates'],
        'morphology' => ['available' => true, 'candidates' => $value['candidates']],
        'model_call_required' => true, 'error' => null,
    ];
}

/** Read-only adapter over Rita's actual tables; no affix heuristic is used here. */
function mlMorphLookup(PDO $db, string $word): array
{
    $normalized = mb_strtolower(trim($word), 'UTF-8');
    if ($normalized === '') {
        return ['schema' => ML_API_SCHEMA, 'status' => 'unknown', 'readings' => [], 'source' => 'rita-db'];
    }
    $tables = [];
    foreach ($db->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN) as $name) {
        $tables[(string)$name] = true;
    }
    if (!isset($tables['rita_lemma']) && !isset($tables['rita_lemma_cand'])) {
        return ['schema' => ML_API_SCHEMA, 'status' => 'unavailable', 'readings' => [], 'source' => 'rita-db'];
    }
    $readings = [];
    foreach (['rita_lemma', 'rita_lemma_cand'] as $table) {
        if (!isset($tables[$table])) continue;
        $st = $db->prepare('SELECT * FROM ' . $table . ' WHERE lower(lemma)=?');
        $st->execute([$normalized]);
        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $readings[] = [
                'lemma' => (string)$row['lemma'],
                'pos' => $row['pos'] ?? null,
                'paradigm' => $row['paradigm'] ?? null,
                'gram' => null,
                'grammemes' => [],
                'status' => $table === 'rita_lemma' ? 'confirmed' : 'candidate',
                'source' => $row['source'] ?? $table,
            ];
        }
    }
    return [
        'schema' => ML_API_SCHEMA,
        'status' => $readings === [] ? 'unknown' :
            (in_array('confirmed', array_column($readings, 'status'), true) ? 'confirmed' : 'candidate'),
        'readings' => $readings,
        'source' => 'rita-db',
        'model_call_required' => true,
    ];
}

function mlLang(string $word): string
{
    if (preg_match('/^\p{Cyrillic}+$/u', $word) === 1) return 'ru';
    if (preg_match('/^\p{Latin}+$/u', $word) === 1) return 'en';
    return '';
}

/** Все совпавшие аффиксы, а не один «лучший»; это список кандидатов, не леммы. */
function mlCandidates(string $word, array $affixes): array
{
    $lower = mb_strtolower($word, 'UTF-8');
    $lang = mlLang($lower);
    if ($lang === '') {
        return [];
    }
    $out = [];
    foreach ($affixes[$lang] ?? [] as $affix) {
        $form = mb_strtolower((string)($affix['form'] ?? ''), 'UTF-8');
        $kind = (string)($affix['kind'] ?? '');
        if ($form === '' || ($kind !== 'prefix' && $kind !== 'suffix')) continue;
        $base = null;
        if ($kind === 'prefix' && str_starts_with($lower, $form)) {
            $base = mb_substr($lower, mb_strlen($form), null, 'UTF-8');
        } elseif ($kind === 'suffix' && str_ends_with($lower, $form)) {
            $base = mb_substr($lower, 0, mb_strlen($lower) - mb_strlen($form), 'UTF-8');
        }
        if ($base === null || $base === '') continue;
        $out[] = [
            'base_candidate' => $base,
            'affix' => $form,
            'kind' => $kind,
            'source' => 'rules.sqlite:rl_affix',
            'confidence' => 0.5,
        ];
    }
    $unique = [];
    foreach ($out as $candidate) {
        $unique[mlCanonical($candidate)] = $candidate;
    }
    return array_values($unique);
}

function mlBpeContext(string $normalized, array &$r): array
{
    $pieces = [];
    foreach (tkSplit($normalized, $r) as $part) {
        if ($part['special']) {
            $pieces[] = [
                'special' => true, 'piece' => $part['piece'],
                'ids' => [(int)$r['special'][$part['piece']]],
            ];
            continue;
        }
        $symbols = tkBytesToSymbols($part['piece'], $r);
        $pieces[] = [
            'special' => false, 'piece' => $part['piece'], 'symbols' => $symbols,
            'ids' => tkBpeSymbols($symbols, $r),
        ];
    }
    return [
        'normalizer' => (string)($r['normalizer'] ?? ''),
        'pretok' => array_values($r['pretok']),
        'specials' => array_keys($r['special']),
        'pieces' => $pieces,
        'token_ids' => tkEncode($normalized, $r),
    ];
}

function mlCandidatesForWords(array $words, array $rules): array
{
    $out = [];
    foreach ($words as $word) {
        if (($word['kind'] ?? '') !== 'word') continue;
        $form = (string)$word['text'];
        $candidates = mlCandidates($form, $rules['affixes']);
        $out[] = [
            'word_id' => (int)($word['id'] ?? 0),
            'form' => $form,
            'normalized' => mb_strtolower($form, 'UTF-8'),
            'status' => $candidates === [] ? 'unknown' : 'candidate',
            'ambiguous' => count($candidates) > 1,
            'candidates' => $candidates,
            'model_call_required' => true,
            'reason' => 'эвристические аффиксные кандидаты не подтверждают лемму',
        ];
    }
    return $out;
}

function mlGetOrCompute(PDO $cache, string $modelId, string $rulesId, string $input, callable $compute): array
{
    if ($modelId === '' || $rulesId === '' || $modelId === 'unavailable' || $rulesId === 'unavailable') {
        throw new InvalidArgumentException('identity_unavailable');
    }
    mlSchema($cache);
    $key = hash('sha256', $input);
    $get = $cache->prepare('SELECT * FROM ml_entry WHERE protocol=? AND model_id=? AND rules_id=? AND input_hash=?');
    $get->execute([ML_PROTOCOL, $modelId, $rulesId, $key]);
    $row = $get->fetch(PDO::FETCH_ASSOC);
    if ($row !== false) {
        $cache->prepare('UPDATE ml_entry SET last_hit=?, hits=hits+1 WHERE id=?')->execute([date('c'), $row['id']]);
        $row['cache'] = 'hot';
        if ($row['input_text'] !== $input) throw new RuntimeException('cache_input_mismatch');
        $row['context'] = json_decode((string)$row['context_json'], true, 512, JSON_THROW_ON_ERROR);
        $row['candidates'] = json_decode((string)$row['candidates_json'], true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($row['context']) || !is_array($row['candidates'])) throw new RuntimeException('invalid_cache_payload');
        $row['model_call_required'] = true;
        return $row;
    }
    $value = $compute();
    if (!is_array($value) || !isset($value['normalized_text'], $value['context'], $value['candidates'])) {
        throw new RuntimeException('вычислитель кэша вернул неполную запись');
    }
    $ins = $cache->prepare('INSERT INTO ml_entry
        (protocol,model_id,rules_id,input_hash,input_text,normalized_text,context_json,candidates_json,created,last_hit,hits)
        VALUES(?,?,?,?,?,?,?,?,?,?,?)');
    $now = date('c');
    $ins->execute([
        ML_PROTOCOL, $modelId, $rulesId, $key, $input, $value['normalized_text'],
        mlCanonical($value['context']), mlCanonical($value['candidates']), $now, $now, 0,
    ]);
    $value['cache'] = 'cold';
    $value['model_id'] = $modelId;
    $value['rules_id'] = $rulesId;
    return $value;
}

function mlProcess(PDO $model, string $modelPath, string $rulesPath, PDO $cache, string $text): array
{
    $r = tkLoad($model);
    $rules = tlLoadRules($rulesPath);
    $modelId = mlModelIdentity($model, $modelPath);
    $rulesId = mlRulesIdentity($rulesPath);
    $value = mlGetOrCompute($cache, $modelId, $rulesId, $text, static function () use ($text, &$r, $rules): array {
        $normalized = tkNormalize($text, $r);
        $analysis = tlAnalyze($normalized, $r, $rules);
        return [
            'input_text' => $text,
            'normalized_text' => $normalized,
            'context' => mlBpeContext($normalized, $r),
            'candidates' => mlCandidatesForWords($analysis['words'], $rules),
            'model_call_required' => true,
        ];
    });
    return $value;
}

function mlMain(array $argv): void
{
    $opt = mlArgs(array_slice($argv, 1));
    $cachePath = (string)($opt['cache'] ?? 'morph-luna.sqlite');
    $cache = new PDO('sqlite:' . $cachePath);
    $cache->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $cache->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    mlSchema($cache);
    if (isset($opt['check'])) {
        echo json_encode(['ok' => true, 'protocol' => ML_PROTOCOL, 'entries' => (int)$cache->query('SELECT count(*) FROM ml_entry')->fetchColumn()], JSON_UNESCAPED_UNICODE), "\n";
        return;
    }
    $dbPath = (string)($opt['db'] ?? '');
    $rulesPath = (string)($opt['rules'] ?? '');
    $text = (string)($opt['text'] ?? '');
    if ($dbPath === '' || $rulesPath === '' || !is_file($dbPath) || !is_file($rulesPath) || $text === '') {
        throw new RuntimeException('нужно --db=model.sqlite --rules=rules.sqlite --cache=... --text=...');
    }
    $model = new PDO('sqlite:' . $dbPath);
    $model->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $model->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $result = mlProcess($model, $dbPath, $rulesPath, $cache, $text);
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), "\n";
}

if (PHP_SAPI === 'cli' && isset($argv[0]) && realpath($argv[0]) === __FILE__) {
    try {
        mlMain($argv);
    } catch (Throwable $e) {
        fwrite(STDERR, $e->getMessage() . "\n");
        exit(1);
    }
}
