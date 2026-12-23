<?php
declare(strict_types=1);
/**
 * Слой детерминирования логики.
 *
 * Данные — в SQL (продукт `morph-luna/product/2`), исполнение — в PHP.
 * Каждый вывод записывается в те же таблицы `dl_*`: вход, правило, предпосылка,
 * заключение, свидетельство и хеш всего хода. Повторный запуск на том же входе
 * и той же базе обязан дать тот же `logic_sha256`.
 *
 *   php logic-luna.php run   --db=product.sqlite --text="Привет, мир!" [--no-store]
 *   php logic-luna.php trace --db=product.sqlite --run=1
 *   php logic-luna.php check --db=product.sqlite
 *   php logic-luna.php stats --db=product.sqlite
 *
 * Нейросеть не вызывается. Слой не выдаёт кандидата за доказанное знание:
 * неизвестная морфология и отсутствующее правило остаются явными пробелами.
 */

require_once __DIR__ . '/validation.php';
require_once __DIR__ . '/tokenizer.php';
require_once __DIR__ . '/textlayers.php';

const DLL_SCHEMA = 'morph-luna/logic/1';
const DLL_PRODUCT_SCHEMA = 'morph-luna/product/2';

function dllArgs(array $args): array
{
    $out = ['_' => $args[0] ?? ''];
    foreach (array_slice($args, 1) as $arg) {
        if (preg_match('/^--([\w-]+)=(.*)$/s', $arg, $m)) $out[$m[1]] = $m[2];
        elseif (str_starts_with($arg, '--')) $out[substr($arg, 2)] = '1';
        elseif (!isset($out['command'])) $out['command'] = $arg;
    }
    return $out;
}

function dllOpen(string $path, bool $write = true): PDO
{
    if (!is_file($path)) throw new RuntimeException('database_missing:' . $path);
    $db = new PDO('sqlite:' . $path, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $db->exec('PRAGMA foreign_keys=ON');
    if ($write) $db->exec('PRAGMA journal_mode=WAL');
    $schema = $db->query("SELECT value FROM mlp_meta WHERE name='schema'")->fetchColumn();
    if ($schema !== DLL_PRODUCT_SCHEMA) throw new RuntimeException('incompatible_product_schema:' . (string)$schema);
    return $db;
}

/** Таблицы хода логики. Они дополняют продукт, а не заменяют его данных. */
function dllSchema(PDO $db): void
{
    $db->exec('CREATE TABLE IF NOT EXISTS dl_run (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        schema TEXT NOT NULL,
        input_text TEXT NOT NULL,
        normalized_text TEXT NOT NULL,
        input_sha256 TEXT NOT NULL,
        normalized_sha256 TEXT NOT NULL,
        token_ids_json TEXT NOT NULL,
        status TEXT NOT NULL,
        steps_count INTEGER NOT NULL,
        logic_sha256 TEXT NOT NULL,
        created TEXT NOT NULL
    )');
    $db->exec('CREATE TABLE IF NOT EXISTS dl_step (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        run_id INTEGER NOT NULL REFERENCES dl_run(id) ON DELETE CASCADE,
        ord INTEGER NOT NULL,
        layer TEXT NOT NULL,
        code TEXT NOT NULL,
        operation TEXT NOT NULL,
        premise_json TEXT NOT NULL,
        conclusion_json TEXT NOT NULL,
        evidence TEXT NOT NULL,
        source TEXT NOT NULL,
        confidence REAL NOT NULL,
        status TEXT NOT NULL,
        UNIQUE(run_id, ord)
    )');
    $db->exec('CREATE INDEX IF NOT EXISTS dl_step_code ON dl_step(code,status)');
    $db->exec('CREATE TABLE IF NOT EXISTS dl_result (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        run_id INTEGER NOT NULL REFERENCES dl_run(id) ON DELETE CASCADE,
        kind TEXT NOT NULL,
        value_json TEXT NOT NULL
    )');
    $db->exec('CREATE INDEX IF NOT EXISTS dl_result_kind ON dl_result(run_id,kind)');
    $db->exec('CREATE TABLE IF NOT EXISTS dl_gap (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        run_id INTEGER NOT NULL REFERENCES dl_run(id) ON DELETE CASCADE,
        code TEXT NOT NULL,
        detail_json TEXT NOT NULL
    )');
    $db->exec('CREATE INDEX IF NOT EXISTS dl_gap_code ON dl_gap(code)');
    $db->exec('CREATE TABLE IF NOT EXISTS dl_catalog (
        table_name TEXT PRIMARY KEY,
        category TEXT NOT NULL,
        rows INTEGER NOT NULL,
        checked TEXT NOT NULL
    )');
}

/** Правила из SQL в ту же форму, что читает textlayers.php. */
function dllRules(PDO $db): array
{
    $columns = array_column($db->query('PRAGMA table_info(rl_rule)')->fetchAll(PDO::FETCH_ASSOC), 'name');
    if ($columns === []) throw new RuntimeException('rules_table_missing:rl_rule');
    $order = in_array('ord', $columns, true) ? 'ord, id' : 'id';
    $rules = [];
    foreach ($db->query('SELECT * FROM rl_rule ORDER BY ' . $order) as $row) {
        $data = ($row['data'] ?? null) === null || $row['data'] === '' ? [] : json_decode((string)$row['data'], true);
        $rules[(string)$row['code']] = [
            'layer' => (string)$row['layer'],
            'kind' => (string)$row['kind'],
            'rule' => (string)$row['rule'],
            'source' => (string)$row['source'],
            'evidence' => (string)$row['evidence'],
            'confidence' => (float)$row['confidence'],
            'data' => is_array($data) ? $data : [],
        ];
    }
    if ($rules === []) throw new RuntimeException('rules_table_empty:rl_rule');

    $abbrev = [];
    foreach ($db->query('SELECT lang, form FROM rl_abbrev ORDER BY lang, form') as $row) {
        $abbrev[(string)$row['lang']][] = (string)$row['form'];
    }
    $scripts = [];
    foreach ($db->query('SELECT code, name, word_rule, sentence_rule FROM rl_script ORDER BY code') as $row) {
        $scripts[(string)$row['code']] = [
            'name' => (string)$row['name'],
            'word_rule' => (string)$row['word_rule'],
            'sentence_rule' => (string)$row['sentence_rule'],
        ];
    }
    $affixes = [];
    foreach ($db->query('SELECT lang, form, kind FROM rl_affix ORDER BY lang, kind, form') as $row) {
        $affixes[(string)$row['lang']][] = ['form' => (string)$row['form'], 'kind' => (string)$row['kind']];
    }

    return [
        'db' => $db,
        'rules' => $rules,
        'abbrev' => $abbrev,
        'scripts' => $scripts,
        'affixes' => $affixes,
        'normalizer' => (string)($rules['norm.nfc']['data']['form'] ?? ''),
    ];
}

function dllRequiredRules(array $rules): void
{
    $required = ['word.internal', 'word.number', 'word.punct', 'word.cjk',
        'sentence.terminal', 'sentence.closers'];
    $missing = [];
    foreach ($required as $code) if (!isset($rules['rules'][$code])) $missing[] = $code;
    if ($missing !== []) throw new RuntimeException('rule_missing:' . implode(',', $missing));
}

/** Узлы дерева частей: слияния и листья. */
function dllPartCounts(array $tree, int &$merges, int &$leaves): void
{
    $kind = (string)($tree['kind'] ?? '');
    if ($kind === 'merge') {
        $merges++;
        foreach ((array)($tree['children'] ?? []) as $child) dllPartCounts($child, $merges, $leaves);
    } elseif ($kind === 'byte') {
        $leaves++;
    }
}

function dllMorph(PDO $db, array $words): array
{
    try {
        $db->query('SELECT 1 FROM mc_word LIMIT 1');
    } catch (Throwable) {
        return ['available' => false, 'rows' => []];
    }
    $query = $db->prepare('SELECT DISTINCT w.lang, w.normalized, p.structure, p.root_candidate,
            p.source, p.confidence
        FROM mc_word w JOIN mc_pattern p ON p.id = w.pattern_id
        WHERE w.normalized = ? ORDER BY p.structure');
    $seen = [];
    $rows = [];
    foreach ($words as $word) {
        if (($word['kind'] ?? '') !== 'word') continue;
        $form = (string)$word['text'];
        $normalized = mb_strtolower($form, 'UTF-8');
        if (isset($seen[$normalized])) continue;
        $seen[$normalized] = true;
        $query->execute([$normalized]);
        $readings = $query->fetchAll(PDO::FETCH_ASSOC);
        $rows[] = $readings === []
            ? ['form' => $form, 'normalized' => $normalized, 'status' => 'unknown', 'readings' => []]
            : ['form' => $form, 'normalized' => $normalized, 'status' => 'candidate', 'readings' => $readings];
    }
    return ['available' => true, 'rows' => $rows];
}

function dllHash(array $run): string
{
    return hash('sha256', gvJson([
        'schema' => DLL_SCHEMA,
        'input_sha256' => $run['input_sha256'],
        'normalized_sha256' => $run['normalized_sha256'],
        'steps' => array_map(static fn(array $s): array => [
            'code' => $s['code'], 'operation' => $s['operation'],
            'premise' => gvCanonical($s['premise']), 'conclusion' => gvCanonical($s['conclusion']),
            'status' => $s['status'],
        ], $run['steps']),
        'results' => array_map(static fn(array $r): array => [$r['kind'], gvCanonical($r['value'])], $run['results']),
        'gaps' => array_map(static fn(array $g): array => [$g['code'], gvCanonical($g['detail'])], $run['gaps']),
    ]));
}

/**
 * Полный детерминированный разбор: текст → правила → шаги → результаты → пробелы.
 * Ничего не пишет; запись делает dllStore().
 */
function dllAnalyze(PDO $db, string $text, ?array $codec = null): array
{
    $bundle = dllRules($db);
    dllRequiredRules($bundle);
    $r = $codec ?? tkLoad($db);
    $rules = $bundle['rules'];

    $steps = [];
    $results = [];
    $gaps = [];
    $add = static function (string $code, string $operation, array $premise, array $conclusion, string $status = 'proved') use (&$steps, $rules): void {
        $rule = $rules[$code] ?? null;
        if ($rule === null) $status = 'unproved';
        $steps[] = [
            'layer' => (string)($rule['layer'] ?? 'meta'),
            'code' => $code,
            'operation' => $operation,
            'premise' => $premise,
            'conclusion' => $conclusion,
            'evidence' => (string)($rule['evidence'] ?? ''),
            'source' => (string)($rule['source'] ?? ''),
            'confidence' => (float)($rule['confidence'] ?? 0.0),
            'status' => $status,
        ];
    };
    $addGap = static function (string $code, array $detail) use (&$gaps): void {
        $gaps[] = ['code' => $code, 'detail' => $detail];
    };

    $valid = mb_check_encoding($text, 'UTF-8');
    $add('sign.utf8', 'check', ['bytes' => strlen($text)], ['valid' => $valid], $valid ? 'proved' : 'failed');
    if (!$valid) {
        $addGap('invalid_utf8', ['bytes' => strlen($text)]);
        return [
            'schema' => DLL_SCHEMA, 'input_text' => $text, 'normalized_text' => '',
            'input_sha256' => hash('sha256', $text), 'normalized_sha256' => hash('sha256', ''),
            'token_ids' => [], 'steps' => $steps, 'results' => $results, 'gaps' => $gaps,
            'status' => 'failed', 'checks' => [['name' => 'UTF-8', 'ok' => false, 'detail' => 'вход не UTF-8']],
        ];
    }

    $normalized = tkNormalize($text, $r);
    $add('norm.nfc', 'normalize', ['input_sha256' => hash('sha256', $text)],
        ['normalized_sha256' => hash('sha256', $normalized), 'changed' => $text !== $normalized]);

    $specials = [];
    foreach ($r['special'] as $piece => $id) {
        if (str_contains($normalized, (string)$piece)) $specials[(string)$piece] = (int)$id;
    }
    $add('special.atomic', 'extract', ['special_count' => count($r['special'])],
        ['found' => $specials], 'proved');

    $pieces = tkSplit($normalized, $r);
    $add('boundary.special', 'apply', ['order' => ['special', 'boundary']],
        ['special_pieces' => count($specials)], 'proved');
    $add('boundary.regex', 'split', ['patterns' => count($r['pretok'])],
        ['pieces' => count($pieces)], 'proved');

    $categories = [];
    $pieceRows = [];
    foreach ($pieces as $piece) {
        $category = $piece['special'] ? 'special' : tkCategory((string)$piece['piece'], $r);
        $categories[$category] = ($categories[$category] ?? 0) + 1;
        $pieceRows[] = ['special' => $piece['special'], 'piece' => $piece['piece'], 'category' => $category];
    }
    foreach (['word' => 'boundary.word', 'digit' => 'boundary.digit', 'punct' => 'boundary.punct'] as $category => $code) {
        if (($categories[$category] ?? 0) > 0) {
            $add($code, 'classify', ['category' => $category], ['pieces' => $categories[$category]]);
        }
    }

    $ids = tkEncode($text, $r);
    $decoded = tkDecode($ids, $r);
    $analysis = tlAnalyze($text, $r, $bundle);

    $add('alphabet.byte_level', 'map', ['alphabet_size' => count($r['alphabet'])],
        ['bytes' => count($r['alphabet']), 'symbols' => count($r['unbytes'])], 'proved');

    $merges = 0;
    $leaves = 0;
    foreach ($analysis['tokens'] as $token) dllPartCounts((array)$token['tree'], $merges, $leaves);
    $add('merge.order', 'compose', ['rules' => 7], [
        'merge_nodes' => $merges, 'leaf_bytes' => $leaves,
        'merge_table' => count($r['rank']),
    ], 'proved');
    $add('token.lookup', 'encode', ['pieces' => count($pieces)], [
        'tokens' => count($ids), 'unique' => count(array_unique($ids)),
        'roundtrip' => $decoded === $normalized,
    ], 'proved');
    $specialTokens = 0;
    foreach ($ids as $id) if (isset($r['is_special'][$id])) $specialTokens++;
    $add('token.bytes', 'decode', ['tokens' => count($ids)], [
        'special_tokens' => $specialTokens, 'regular_tokens' => count($ids) - $specialTokens,
    ], 'proved');
    $add('part.tree', 'decompose', ['tokens' => count($ids)],
        ['merge_nodes' => $merges, 'byte_leaves' => $leaves], 'proved');

    $kinds = [];
    $wordRows = [];
    foreach ($analysis['words'] as $word) {
        $kind = (string)$word['kind'];
        $kinds[$kind] = ($kinds[$kind] ?? 0) + 1;
        $wordRows[] = ['id' => $word['id'], 'text' => $word['text'], 'kind' => $kind,
            'start' => $word['start'], 'end' => $word['end'], 'sentence' => $word['sentence'],
            'attach' => $word['attach']];
    }
    $kindCodes = ['word' => 'word.space', 'number' => 'word.number', 'punct' => 'word.punct',
        'cjk' => 'word.cjk', 'other' => 'word.internal'];
    foreach ($kindCodes as $kind => $code) {
        if (($kinds[$kind] ?? 0) > 0) {
            $examples = [];
            foreach ($wordRows as $row) if ($row['kind'] === $kind && count($examples) < 5) $examples[] = $row['text'];
            $add($code, 'segment', ['kind' => $kind], ['count' => $kinds[$kind], 'examples' => $examples]);
        }
    }
    $add('sentence.terminal', 'split', ['words' => count($analysis['words'])],
        ['sentences' => count($analysis['sentences'])], 'proved');

    $linkTypes = [];
    foreach ($analysis['links'] as $link) $linkTypes[(string)$link['type']] = ($linkTypes[(string)$link['type']] ?? 0) + 1;
    $add('connect.contains', 'link', ['sentences' => count($analysis['sentences'])],
        ['contains' => $linkTypes['contains'] ?? 0], 'proved');
    $add('connect.next', 'link', ['tokens' => count($analysis['tokens'])],
        ['next' => $linkTypes['next'] ?? 0], 'proved');

    $morph = dllMorph($db, $analysis['words']);
    $unknownWords = [];
    $morphResults = [];
    foreach ($morph['rows'] as $row) {
        if ($row['status'] === 'unknown') $unknownWords[] = $row['form'];
        $morphResults[] = ['kind' => 'morph', 'value' => $row];
    }
    if (!$morph['available']) $addGap('morphology_unavailable', ['table' => 'mc_word']);
    foreach ($unknownWords as $form) $addGap('unknown_word', ['form' => $form]);

    $add('text.any', 'summarize', ['bytes' => strlen($normalized)], [
        'chars' => mb_strlen($normalized, 'UTF-8'),
        'sentences' => count($analysis['sentences']), 'words' => count($analysis['words']),
        'tokens' => count($ids), 'unknown_words' => count($unknownWords),
    ], 'proved');
    $add('text.gaps', 'report', ['unknown_words' => count($unknownWords)], [
        'gaps' => array_map(static fn(array $g): string => $g['code'], $gaps),
        'lemma' => 'unavailable', 'part_of_speech' => 'unavailable',
    ], $unknownWords === [] && $morph['available'] ? 'proved' : 'partial');

    $results[] = ['kind' => 'tokens', 'value' => ['ids' => $ids]];
    $results[] = ['kind' => 'text', 'value' => ['normalized' => $normalized, 'decoded' => $decoded,
        'roundtrip' => $decoded === $normalized]];
    $results[] = ['kind' => 'pieces', 'value' => $pieceRows];
    $results[] = ['kind' => 'words', 'value' => $wordRows];
    $results[] = ['kind' => 'sentences', 'value' => array_map(static fn(array $s): array => [
        'id' => $s['id'], 'start' => $s['start'], 'end' => $s['end'], 'text' => $s['text'],
    ], $analysis['sentences'])];
    $results[] = ['kind' => 'tokens_spans', 'value' => array_map(static fn(array $t): array => [
        'seq' => $t['seq'], 'id' => $t['id'], 'piece' => $t['piece'], 'start' => $t['start'],
        'end' => $t['end'], 'special' => $t['special'], 'words' => $t['words'],
    ], $analysis['tokens'])];
    $results[] = ['kind' => 'links', 'value' => $analysis['links']];
    $results = array_merge($results, $morphResults);

    $checks = array_values(array_filter($analysis['checks'], static fn(array $c): bool => !$c['ok']));
    $codecVerified = $checks === [] && $decoded === $normalized && tkEncode($decoded, $r) === $ids;
    if (!$codecVerified) $addGap('codec_unverified', ['failed' => $checks]);

    $unproved = array_values(array_filter($steps, static fn(array $s): bool => $s['status'] === 'unproved'));
    if ($unproved !== []) {
        foreach (array_unique(array_map(static fn(array $s): string => $s['code'], $unproved)) as $code) {
            $addGap('rule_missing', ['code' => $code]);
        }
    }

    $status = !$codecVerified ? 'failed'
        : (($gaps === [] && $unproved === []) ? 'proved' : 'partial');
    $run = [
        'schema' => DLL_SCHEMA,
        'input_text' => $text,
        'normalized_text' => $normalized,
        'input_sha256' => hash('sha256', $text),
        'normalized_sha256' => hash('sha256', $normalized),
        'token_ids' => $ids,
        'steps' => $steps,
        'results' => $results,
        'gaps' => $gaps,
        'status' => $status,
        'checks' => $analysis['checks'],
        'metrics' => [
            'steps' => count($steps), 'results' => count($results), 'gaps' => count($gaps),
            'unknown_words' => count($unknownWords),
        ],
    ];
    $run['logic_sha256'] = dllHash($run);
    return $run;
}

function dllStore(PDO $db, array $run): int
{
    dllSchema($db);
    $db->beginTransaction();
    try {
        $insert = $db->prepare('INSERT INTO dl_run
            (schema, input_text, normalized_text, input_sha256, normalized_sha256,
             token_ids_json, status, steps_count, logic_sha256, created)
            VALUES (?,?,?,?,?,?,?,?,?,?)');
        $insert->execute([DLL_SCHEMA, $run['input_text'], $run['normalized_text'],
            $run['input_sha256'], $run['normalized_sha256'], gvJson($run['token_ids']),
            $run['status'], count($run['steps']), $run['logic_sha256'], gmdate('c')]);
        $runId = (int)$db->lastInsertId();
        $step = $db->prepare('INSERT INTO dl_step
            (run_id, ord, layer, code, operation, premise_json, conclusion_json, evidence, source, confidence, status)
            VALUES (?,?,?,?,?,?,?,?,?,?,?)');
        foreach ($run['steps'] as $ord => $s) {
            $step->execute([$runId, $ord + 1, $s['layer'], $s['code'], $s['operation'],
                gvJson($s['premise']), gvJson($s['conclusion']), $s['evidence'], $s['source'],
                $s['confidence'], $s['status']]);
        }
        $result = $db->prepare('INSERT INTO dl_result (run_id, kind, value_json) VALUES (?,?,?)');
        foreach ($run['results'] as $r) $result->execute([$runId, $r['kind'], gvJson($r['value'])]);
        $gap = $db->prepare('INSERT INTO dl_gap (run_id, code, detail_json) VALUES (?,?,?)');
        foreach ($run['gaps'] as $g) $gap->execute([$runId, $g['code'], gvJson($g['detail'])]);
        $db->commit();
        return $runId;
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        throw $e;
    }
}

function dllLoadRun(PDO $db, int $id): array
{
    $st = $db->prepare('SELECT * FROM dl_run WHERE id = ?');
    $st->execute([$id]);
    $run = $st->fetch();
    if (!$run) throw new RuntimeException('run_missing:' . $id);
    $st = $db->prepare('SELECT * FROM dl_step WHERE run_id = ? ORDER BY ord');
    $st->execute([$id]);
    $steps = [];
    foreach ($st->fetchAll() as $row) {
        $steps[] = ['ord' => (int)$row['ord'], 'layer' => $row['layer'], 'code' => $row['code'],
            'operation' => $row['operation'], 'premise' => json_decode($row['premise_json'], true),
            'conclusion' => json_decode($row['conclusion_json'], true), 'evidence' => $row['evidence'],
            'source' => $row['source'], 'confidence' => (float)$row['confidence'], 'status' => $row['status']];
    }
    $st = $db->prepare('SELECT kind, value_json FROM dl_result WHERE run_id = ? ORDER BY id');
    $st->execute([$id]);
    $results = [];
    foreach ($st->fetchAll() as $row) $results[] = ['kind' => $row['kind'], 'value' => json_decode($row['value_json'], true)];
    $st = $db->prepare('SELECT code, detail_json FROM dl_gap WHERE run_id = ? ORDER BY id');
    $st->execute([$id]);
    $gaps = [];
    foreach ($st->fetchAll() as $row) $gaps[] = ['code' => $row['code'], 'detail' => json_decode($row['detail_json'], true)];
    return [
        'id' => (int)$run['id'], 'schema' => $run['schema'], 'input_text' => $run['input_text'],
        'normalized_text' => $run['normalized_text'], 'input_sha256' => $run['input_sha256'],
        'normalized_sha256' => $run['normalized_sha256'],
        'token_ids' => json_decode($run['token_ids_json'], true),
        'status' => $run['status'], 'steps' => $steps, 'results' => $results, 'gaps' => $gaps,
        'logic_sha256' => $run['logic_sha256'], 'created' => $run['created'],
    ];
}

function dllTrace(array $run): string
{
    $lines = [];
    $lines[] = 'ход ' . $run['id'] . ' · ' . $run['status'] . ' · ' . $run['logic_sha256'];
    $lines[] = 'вход: ' . json_encode($run['input_text'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $lines[] = 'токенов: ' . count($run['token_ids']) . ' · шагов: ' . count($run['steps'])
        . ' · пробелов: ' . count($run['gaps']);
    foreach ($run['steps'] as $step) {
        $lines[] = sprintf('%2d. %-11s %-24s %-12s %s', $step['ord'], $step['layer'], $step['code'],
            $step['status'], json_encode($step['conclusion'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
    if ($run['gaps'] !== []) {
        $lines[] = 'пробелы:';
        foreach ($run['gaps'] as $gap) {
            $lines[] = '  - ' . $gap['code'] . ': ' . json_encode($gap['detail'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }
    }
    return implode("\n", $lines);
}

/** Проверка детерминизма: тот же вход и та же база дают тот же хеш хода. */
function dllCheck(PDO $db, array $texts): array
{
    dllSchema($db);
    $defaults = ['Привет, мир!', '2 + 2 =', 'Что такое вода?', 'Hello, world!'];
    if ($texts === []) $texts = $defaults;
    $rows = [];
    $ok = true;
    foreach ($texts as $text) {
        $first = dllAnalyze($db, $text);
        $second = dllAnalyze($db, $text);
        $same = $first['logic_sha256'] === $second['logic_sha256'];
        $ok = $ok && $same && $first['status'] !== 'failed';
        $rows[] = ['text' => $text, 'status' => $first['status'],
            'steps' => count($first['steps']), 'gaps' => count($first['gaps']),
            'logic_sha256' => $first['logic_sha256'], 'same_twice' => $same];
    }
    $stored = 0;
    $storedOk = null;
    try {
        $stored = (int)$db->query('SELECT COUNT(*) FROM dl_run')->fetchColumn();
        $last = $db->query('SELECT MAX(id) FROM dl_run')->fetchColumn();
        if ($last !== false && $last !== null) {
            $run = dllLoadRun($db, (int)$last);
            $recomputed = dllHash($run);
            $storedOk = $recomputed === $run['logic_sha256'];
        }
    } catch (Throwable) {
        $stored = 0;
    }
    $codes = [];
    foreach ($db->query('SELECT code, COUNT(*) AS n FROM dl_step GROUP BY code ORDER BY code') as $row) {
        $codes[(string)$row['code']] = (int)$row['n'];
    }
    return ['schema' => DLL_SCHEMA, 'checked' => count($rows), 'ok' => $ok && $storedOk !== false,
        'texts' => $rows, 'stored_runs' => $stored, 'stored_hash_ok' => $storedOk,
        'step_codes' => $codes];
}

/**
 * Раскладывает всё содержимое продуктовой базы по категориям и записывает
 * счётчики в SQL. Это проверка полноты, а не копия данных: сами строки
 * остаются в своих таблицах.
 */
function dllCatalog(PDO $db): array
{
    dllSchema($db);
    $tables = $db->query("SELECT name FROM sqlite_master
        WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
    $put = $db->prepare('INSERT OR REPLACE INTO dl_catalog (table_name, category, rows, checked)
        VALUES (?,?,?,?)');
    $rows = [];
    foreach ($tables as $table) {
        $name = (string)$table;
        if ($name === 'dl_catalog') continue;
        $category = match (true) {
            str_starts_with($name, 'ux_') => 'codec',
            str_starts_with($name, 'rl_') => 'rules',
            str_starts_with($name, 'mc_') => 'morphology',
            str_starts_with($name, 'mlp_') => 'product',
            str_starts_with($name, 'dl_') => 'logic',
            str_starts_with($name, 'bl_') => 'bench',
            default => 'other',
        };
        $quoted = '"' . str_replace('"', '""', $name) . '"';
        $count = (int)$db->query('SELECT COUNT(*) FROM ' . $quoted)->fetchColumn();
        $rows[] = ['table' => $name, 'category' => $category, 'rows' => $count];
        $put->execute([$name, $category, $count, gmdate('c')]);
    }
    $byCategory = [];
    foreach ($rows as $row) {
        $byCategory[$row['category']]['tables'] = ($byCategory[$row['category']]['tables'] ?? 0) + 1;
        $byCategory[$row['category']]['rows'] = ($byCategory[$row['category']]['rows'] ?? 0) + $row['rows'];
    }
    return ['schema' => DLL_SCHEMA, 'tables' => count($rows), 'categories' => $byCategory, 'tables_detail' => $rows];
}

function dllStats(PDO $db): array
{
    dllSchema($db);
    $runs = (int)$db->query('SELECT COUNT(*) FROM dl_run')->fetchColumn();
    $steps = (int)$db->query('SELECT COUNT(*) FROM dl_step')->fetchColumn();
    $statuses = $db->query('SELECT status, COUNT(*) AS n FROM dl_run GROUP BY status ORDER BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
    $codes = $db->query('SELECT code, COUNT(*) AS n FROM dl_step GROUP BY code ORDER BY code')->fetchAll(PDO::FETCH_KEY_PAIR);
    $gaps = $db->query('SELECT code, COUNT(*) AS n FROM dl_gap GROUP BY code ORDER BY code')->fetchAll(PDO::FETCH_KEY_PAIR);
    return ['schema' => DLL_SCHEMA, 'runs' => $runs, 'steps' => $steps,
        'run_status' => $statuses, 'step_codes' => $codes, 'gap_codes' => $gaps];
}

function dllCommand(array $o): void
{
    $command = (string)($o['command'] ?? '');
    $path = (string)($o['db'] ?? '');
    if ($path === '') throw new RuntimeException('нужно --db=product.sqlite');
    $db = dllOpen($path);
    if ($command === 'run') {
        $text = (string)($o['text'] ?? '');
        if ($text === '' && isset($o['file'])) $text = (string)file_get_contents((string)$o['file']);
        if ($text === '') throw new RuntimeException('нужно --text=... или --file=...');
        $run = dllAnalyze($db, $text);
        $runId = isset($o['no-store']) ? null : dllStore($db, $run);
        $run['run'] = $runId;
        if (isset($o['json'])) {
            echo gvJson($run) . "\n";
        } else {
            echo 'ход ', $runId === null ? '(не записан)' : $runId, ' · ', $run['status'],
                ' · шагов ', count($run['steps']), ' · пробелов ', count($run['gaps']), "\n";
            echo 'logic_sha256 ', $run['logic_sha256'], "\n";
        }
        return;
    }
    if ($command === 'trace') {
        $run = dllLoadRun($db, (int)($o['run'] ?? 0));
        echo isset($o['json']) ? gvJson($run) . "\n" : dllTrace($run) . "\n";
        return;
    }
    if ($command === 'check') {
        $texts = [];
        if (isset($o['text'])) $texts[] = (string)$o['text'];
        $report = dllCheck($db, $texts);
        echo isset($o['json']) ? gvJson($report) . "\n" : dllTraceCheck($report) . "\n";
        if (!$report['ok']) exit(1);
        return;
    }
    if ($command === 'stats') {
        $report = dllStats($db);
        echo isset($o['json']) ? gvJson($report) . "\n" : dllTraceStats($report) . "\n";
        return;
    }
    if ($command === 'catalog') {
        $report = dllCatalog($db);
        if (isset($o['json'])) {
            echo gvJson($report) . "\n";
        } else {
            $lines = ['таблиц: ' . $report['tables']];
            foreach ($report['categories'] as $category => $row) {
                $lines[] = '  ' . $category . ': таблиц ' . $row['tables'] . ' · строк ' . $row['rows'];
            }
            echo implode("\n", $lines) . "\n";
        }
        return;
    }
    throw new RuntimeException('команда: run | trace | check | stats | catalog');
}

function dllTraceCheck(array $report): string
{
    $lines = ['проверка детерминизма: ' . ($report['ok'] ? 'ok' : 'ОШИБКА')
        . ' · текстов ' . $report['checked'] . ' · записей ' . $report['stored_runs']];
    foreach ($report['texts'] as $row) {
        $lines[] = sprintf('  %-18s %-8s шагов %2d · пробелов %d · %s · %s',
            json_encode($row['text'], JSON_UNESCAPED_UNICODE), $row['status'], $row['steps'],
            $row['gaps'], $row['same_twice'] ? 'дважды совпало' : 'РАСХОЖДЕНИЕ', substr($row['logic_sha256'], 0, 16));
    }
    $lines[] = '  записанный хеш: ' . ($report['stored_hash_ok'] === null ? 'записей нет'
        : ($report['stored_hash_ok'] ? 'совпал' : 'расхождение'));
    return implode("\n", $lines);
}

function dllTraceStats(array $report): string
{
    $lines = ['ходов: ' . $report['runs'] . ' · шагов: ' . $report['steps']];
    foreach ($report['run_status'] as $status => $n) $lines[] = '  ' . $status . ': ' . $n;
    if ($report['gap_codes'] !== []) {
        $lines[] = 'пробелы:';
        foreach ($report['gap_codes'] as $code => $n) $lines[] = '  ' . $code . ': ' . $n;
    }
    return implode("\n", $lines);
}

function dllMain(array $argv): void
{
    dllCommand(dllArgs($argv));
}

if (PHP_SAPI === 'cli' && realpath($argv[0] ?? '') === __FILE__) {
    try {
        dllMain($argv);
    } catch (Throwable $e) {
        fwrite(STDERR, $e->getMessage() . "\n");
        exit(1);
    }
}
