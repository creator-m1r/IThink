<?php
declare(strict_types=1);
/**
 * Переносимая SQL-поставка доступных данных morph-luna.
 *
 * Импортирует только представленные источником таблицы: токены, merges,
 * special/byte rules, морфологические строки и доказательства replay.
 * Это не перенос весов и не восстановление генерации.
 */

const MLP_SCHEMA = 'morph-luna/product/2';
require_once __DIR__ . '/validation.php';

function mlpArgs(array $args): array
{
    $o = [];
    foreach ($args as $a) if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $a, $m)) $o[$m[1]] = $m[2] ?? '1';
    return $o;
}
function mlpJson(mixed $v): string
{
    return json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
}
function mlpHash(string $value): string { return hash('sha256', $value); }
function mlpTableChecksum(PDO $db, string $table): array
{
    $hash = hash_init('sha256');
    $count = 0;
    $rows = $db->query('SELECT * FROM ' . $table . ' ORDER BY 1');
    while ($row = $rows->fetch(PDO::FETCH_ASSOC)) {
        hash_update($hash, mlpJson($row));
        $count++;
    }
    return [$count, hash_final($hash)];
}
function mlpTables(PDO $db, array $names): array
{
    $out = [];
    foreach ($names as $name) {
        try { $out[$name] = $db->query('SELECT * FROM ' . $name)->fetchAll(PDO::FETCH_ASSOC); }
        catch (Throwable) { $out[$name] = []; }
    }
    return $out;
}
function mlpSchema(PDO $db): void
{
    $db->exec('PRAGMA foreign_keys=ON');
    $db->exec('PRAGMA journal_mode=WAL');
    $db->exec('CREATE TABLE IF NOT EXISTS mlp_meta (name TEXT PRIMARY KEY,value TEXT NOT NULL)');
    $existing = $db->query("SELECT value FROM mlp_meta WHERE name='schema'")->fetchColumn();
    if ($existing !== false && $existing !== MLP_SCHEMA) {
        throw new RuntimeException('incompatible_product_schema:' . $existing);
    }
    $db->exec('CREATE TABLE IF NOT EXISTS mlp_source (
        source TEXT PRIMARY KEY, sha256 TEXT NOT NULL, size_bytes INTEGER NOT NULL, imported TEXT NOT NULL
    )');
    $db->exec('CREATE TABLE IF NOT EXISTS mlp_capability (
        name TEXT PRIMARY KEY, status TEXT NOT NULL, source TEXT NOT NULL, detail TEXT NOT NULL
    )');
    $db->exec('CREATE TABLE IF NOT EXISTS mlp_token (
        id INTEGER PRIMARY KEY, piece TEXT NOT NULL, bytes_hex TEXT, text TEXT, is_special INTEGER NOT NULL DEFAULT 0,
        source TEXT NOT NULL
    )');
    $db->exec('CREATE TABLE IF NOT EXISTS mlp_merge (
        rank INTEGER PRIMARY KEY, pair TEXT NOT NULL, source TEXT NOT NULL
    )');
    $db->exec('CREATE TABLE IF NOT EXISTS mlp_rule (
        id INTEGER PRIMARY KEY, kind TEXT NOT NULL, scope TEXT NOT NULL,
        prerequisite_json TEXT NOT NULL, result_json TEXT NOT NULL,
        status TEXT NOT NULL, evidence_id TEXT REFERENCES mlp_evidence(id), source TEXT NOT NULL
    )');
    $db->exec('CREATE TABLE IF NOT EXISTS mlp_morphology (
        id INTEGER PRIMARY KEY, surface TEXT NOT NULL, lemma TEXT, root TEXT, stem TEXT, ending TEXT,
        readings_json TEXT NOT NULL, status TEXT NOT NULL, source TEXT NOT NULL,
        UNIQUE(surface,source)
    )');
    $db->exec('CREATE INDEX IF NOT EXISTS mlp_morph_surface ON mlp_morphology(surface)');
    $db->exec('CREATE TABLE IF NOT EXISTS mlp_evidence (
        id TEXT PRIMARY KEY, kind TEXT NOT NULL, source TEXT NOT NULL,
        identity_json TEXT NOT NULL, input_ids_json TEXT, output_ids_json TEXT,
        detail_json TEXT NOT NULL
    )');
    $db->exec('CREATE INDEX IF NOT EXISTS mlp_replay_key ON mlp_evidence(kind,identity_json,input_ids_json)');
    $db->exec('CREATE TABLE IF NOT EXISTS mlp_structure (
        id INTEGER PRIMARY KEY, kind TEXT NOT NULL, sequence_json TEXT NOT NULL,
        count INTEGER NOT NULL, source TEXT NOT NULL, status TEXT NOT NULL
    )');
    $db->exec('CREATE TABLE IF NOT EXISTS mlp_checksum (
        table_name TEXT PRIMARY KEY, row_count INTEGER NOT NULL, sha256 TEXT NOT NULL, checked TEXT NOT NULL
    )');
    $db->exec('CREATE INDEX IF NOT EXISTS mlp_token_source ON mlp_token(source)');
    $db->exec('CREATE INDEX IF NOT EXISTS mlp_merge_source ON mlp_merge(source)');
    $db->exec('CREATE INDEX IF NOT EXISTS mlp_rule_scope ON mlp_rule(scope,status)');
    $db->exec("INSERT OR REPLACE INTO mlp_meta(name,value) VALUES('schema'," . $db->quote(MLP_SCHEMA) . ")");
}
/** Сохранять исполнимые таблицы кодека, не только их счётчики и имена. */
function mlpCopyTables(PDO $from, PDO $to, array $names): void
{
    foreach ($names as $name) {
        if (!preg_match('/^(?:ux|rl|mc)_[a-z_]+$/D', $name)) throw new RuntimeException('invalid_table');
        $query = $from->prepare("SELECT sql FROM sqlite_master WHERE type='table' AND name=?");
        $query->execute([$name]);
        $ddl = $query->fetchColumn();
        if (!$ddl) throw new RuntimeException('required_table_missing:' . $name);
        $exists = $to->prepare("SELECT count(*) FROM sqlite_master WHERE type='table' AND name=?");
        $exists->execute([$name]);
        if (!(int)$exists->fetchColumn()) $to->exec($ddl);
        $to->exec('DELETE FROM "' . $name . '"');
        $columns = array_column($from->query('PRAGMA table_info("' . $name . '")')->fetchAll(PDO::FETCH_ASSOC), 'name');
        $quoted = array_map(static fn(string $column): string => '"' . str_replace('"', '""', $column) . '"', $columns);
        $put = $to->prepare('INSERT INTO "' . $name . '" (' . implode(',', $quoted) . ') VALUES(' . implode(',', array_fill(0, count($columns), '?')) . ')');
        $rows = $from->query('SELECT * FROM "' . $name . '"');
        while ($row = $rows->fetch(PDO::FETCH_ASSOC)) $put->execute(array_values($row));
    }
}

function mlpStoreEvidence(PDO $db, array $record, string $source): void
{
    $input = gvIds($record['input_ids'] ?? null);
    $output = gvIds($record['output_ids'] ?? null);
    $identity = gvIdentity($record['identity'] ?? null);
    $evidence = gvEvidence($record['evidence'] ?? null);
    $identityJson = gvJson($identity);
    $inputJson = gvJson($input);
    $existing = $db->prepare("SELECT output_ids_json FROM mlp_evidence WHERE kind='exact_replay' AND identity_json=? AND input_ids_json=?");
    $existing->execute([$identityJson, $inputJson]);
    foreach ($existing->fetchAll(PDO::FETCH_COLUMN) as $saved) {
        if ($saved !== gvJson($output)) throw new RuntimeException('conflicting_replay');
    }
    $check = $db->prepare('SELECT 1 FROM mlp_token WHERE id=?');
    foreach (array_unique(array_merge($input, $output)) as $id) {
        $check->execute([$id]);
        if (!$check->fetchColumn()) throw new RuntimeException('unknown_evidence_token:' . $id);
    }
    $id = hash('sha256', $source . "\0" . $identityJson . "\0" . $inputJson);
    $db->prepare('INSERT INTO mlp_evidence(id,kind,source,identity_json,input_ids_json,output_ids_json,detail_json)
        VALUES(?,?,?,?,?,?,?) ON CONFLICT(id) DO UPDATE SET output_ids_json=excluded.output_ids_json,detail_json=excluded.detail_json')
        ->execute([$id, 'exact_replay', $source, $identityJson, $inputJson, gvJson($output), gvJson($evidence)]);
}

function mlpImport(string $modelPath, ?string $morphPath, ?string $rulesPath, ?string $answersPath, string $out): array
{
    if (!is_file($modelPath)) throw new RuntimeException('model_unavailable');
    foreach ([$modelPath, $morphPath, $rulesPath, $answersPath] as $path) {
        if ($path !== null && $path !== '' && !is_file($path)) throw new RuntimeException('source_unavailable:' . $path);
        if ($path !== null && realpath($path) !== false && realpath($path) === realpath($out)) throw new RuntimeException('source_is_destination');
    }
    $model = gvReadDb($modelPath);
    $db = new PDO('sqlite:' . $out);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    mlpSchema($db);
    $source = realpath($modelPath) ?: $modelPath;
    $db->beginTransaction();
    try {
    // Один продукт принадлежит одной версии модели: не смешивать ID двух словарей.
    $oldSha = $db->query("SELECT value FROM mlp_meta WHERE name='model_sha256'")->fetchColumn();
    $modelSha = hash_file('sha256', $modelPath);
    if ($oldSha !== false && $oldSha !== $modelSha) throw new RuntimeException('model_changed_rebuild_required');
    // Удалять зависимые rules до evidence; LIKE здесь опасен для путей с _ и %.
    foreach (['mlp_rule', 'mlp_structure', 'mlp_morphology'] as $table) {
        $db->exec('DELETE FROM ' . $table);
    }
    $db->exec("DELETE FROM mlp_evidence WHERE source<>'runtime'");
    foreach (['mlp_token', 'mlp_merge', 'mlp_capability', 'mlp_source'] as $table) $db->exec('DELETE FROM ' . $table);
    $db->prepare('DELETE FROM mlp_source WHERE source=?')->execute([$source]);
    $tokenTables = mlpTables($model, ['ux_special', 'ux_alphabet', 'ux_pretok', 'ux_normalizer', 'ux_chat']);
    mlpCopyTables($model, $db, ['ux_model', 'ux_config', 'ux_token', 'ux_merge', 'ux_special', 'ux_alphabet', 'ux_pretok', 'ux_normalizer', 'ux_chat']);
    if ($rulesPath !== null && $rulesPath !== '') {
        mlpCopyTables(gvReadDb($rulesPath), $db, ['rl_rule', 'rl_abbrev', 'rl_script', 'rl_affix']);
    }
    if ($morphPath !== null && $morphPath !== '') {
        $morphSource = gvReadDb($morphPath);
        if ($morphSource->query("SELECT count(*) FROM sqlite_master WHERE type='table' AND name='mc_word'")->fetchColumn()) {
            mlpCopyTables($morphSource, $db, ['mc_source', 'mc_morpheme', 'mc_pattern', 'mc_word', 'mc_stat']);
        }
    }
    $mergeCount = (int)$model->query('SELECT count(*) FROM ux_merge')->fetchColumn();
    $tokenCount = (int)$model->query('SELECT count(*) FROM ux_token')->fetchColumn();
    $tokenIns = $db->prepare('INSERT OR REPLACE INTO mlp_token(id,piece,bytes_hex,text,is_special,source) VALUES(?,?,?,?,?,?)');
    foreach ($model->query('SELECT id,piece,bytes_hex,text,is_special FROM ux_token ORDER BY id') as $r) {
        $tokenIns->execute([(int)$r['id'], (string)$r['piece'], $r['bytes_hex'] ?? null, $r['text'] ?? null, (int)($r['is_special'] ?? 0), $source . ':ux_token']);
    }
    $mergeIns = $db->prepare('INSERT OR REPLACE INTO mlp_merge(rank,pair,source) VALUES(?,?,?)');
    foreach ($model->query('SELECT rank,pair FROM ux_merge ORDER BY rank') as $r) {
        $mergeIns->execute([(int)$r['rank'], (string)$r['pair'], $source . ':ux_merge']);
    }
    $caps = [
        ['tokens', $tokenCount > 0 ? 'available' : 'unavailable', $source, 'token vocabulary'],
        ['merges', $mergeCount > 0 ? 'available' : 'unavailable', $source, 'BPE merge ranks'],
        ['weights', 'unavailable', $source, 'weights are not imported by morph product'],
        ['generation', 'unavailable', $source, 'no PHP weight executor in this package'],
    ];
    $cap = $db->prepare('INSERT OR REPLACE INTO mlp_capability(name,status,source,detail) VALUES(?,?,?,?)');
    foreach ($caps as $c) $cap->execute($c);
    if ($morphPath !== null && is_file($morphPath)) {
        $morph = new PDO('sqlite:' . $morphPath);
        $morph->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        foreach (['ml_entry', 'mc_word'] as $table) {
            try {
                $rows = $morph->query('SELECT * FROM ' . $table)->fetchAll(PDO::FETCH_ASSOC);
            } catch (Throwable) { continue; }
            $ins = $db->prepare('INSERT OR REPLACE INTO mlp_morphology(surface,lemma,root,stem,ending,readings_json,status,source) VALUES(?,?,?,?,?,?,?,?)');
            foreach ($rows as $r) {
                $surface = (string)($r['form'] ?? $r['input_text'] ?? '');
                if ($surface === '') continue;
                $ins->execute([$surface, null, null, null, null, mlpJson($r), 'candidate', $morphPath . ':' . $table]);
            }
        }
        try {
            $entries = $morph->query('SELECT context_json FROM ml_entry')->fetchAll(PDO::FETCH_COLUMN);
            $counts = [];
            foreach ($entries as $json) {
                $ids = json_decode((string)$json, true)['token_ids'] ?? [];
                if (!is_array($ids)) continue;
                for ($n = 2; $n <= 3; $n++) {
                    for ($i = 0; $i + $n <= count($ids); $i++) {
                        $key = mlpJson(array_values(array_slice($ids, $i, $n)));
                        $counts[$key] = ($counts[$key] ?? 0) + 1;
                    }
                }
            }
            $structure = $db->prepare('INSERT INTO mlp_structure(kind,sequence_json,count,source,status) VALUES(?,?,?,?,?)');
            foreach ($counts as $key => $count) $structure->execute(['token_ngram', $key, $count, $morphPath . ':ml_entry', 'candidate']);
        } catch (Throwable) {
            $cap->execute(['structures', 'unavailable', $morphPath, 'ml_entry table is absent']);
        }
    }
    if ($rulesPath !== null && is_file($rulesPath)) {
        $rules = new PDO('sqlite:' . $rulesPath);
        foreach (mlpTables($rules, ['rl_rule'])['rl_rule'] as $r) {
            $db->prepare('INSERT INTO mlp_rule(kind,scope,prerequisite_json,result_json,status,evidence_id,source) VALUES(?,?,?,?,?,?,?)')
                ->execute(['rule', 'rules.sqlite', mlpJson(['code' => $r['code'] ?? null]), mlpJson($r), 'candidate', null, $rulesPath]);
        }
    }
    if ($answersPath !== null && $answersPath !== '') {
        $stream = fopen($answersPath, 'rb');
        if ($stream === false) throw new RuntimeException('evidence_unreadable');
        try {
            while (($line = fgets($stream, 1048578)) !== false) {
                if (strlen($line) > 1048576) throw new RuntimeException('evidence_line_limit');
                if (trim($line) === '') continue;
                $record = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
                if (!is_array($record)) throw new RuntimeException('invalid_evidence_record');
                mlpStoreEvidence($db, $record, $answersPath);
            }
        } finally { fclose($stream); }
    }
    $meta = $db->prepare('INSERT OR REPLACE INTO mlp_meta(name,value) VALUES(?,?)');
    $meta->execute(['model_source', $source]);
    $meta->execute(['model_sha256', $modelSha]);
    $meta->execute(['model_tables_hash', mlpHash(mlpJson($tokenTables) . ':' . $tokenCount . ':' . $mergeCount)]);
    $sourceSha = hash_file('sha256', $modelPath);
    $db->prepare('INSERT OR REPLACE INTO mlp_source(source,sha256,size_bytes,imported) VALUES(?,?,?,?)')
        ->execute([$source, $sourceSha ?: 'unavailable', (int)filesize($modelPath), date('c')]);
    foreach (['mlp_token', 'mlp_merge', 'mlp_rule', 'mlp_morphology', 'mlp_structure', 'mlp_evidence'] as $table) {
        [$rows, $tableHash] = mlpTableChecksum($db, $table);
        $db->prepare('INSERT OR REPLACE INTO mlp_checksum(table_name,row_count,sha256,checked) VALUES(?,?,?,?)')
            ->execute([$table, $rows, $tableHash, date('c')]);
    }
    $db->commit();
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        throw $e;
    }
    return ['schema' => MLP_SCHEMA, 'db' => $out, 'tokens' => $tokenCount, 'merges' => $mergeCount, 'weights' => 'unavailable', 'generation' => 'unavailable'];
}
if (PHP_SAPI === 'cli' && realpath($argv[0] ?? '') === __FILE__) {
    try {
        $o = mlpArgs(array_slice($argv, 1));
        if (empty($o['model']) || empty($o['out'])) throw new RuntimeException('нужно --model=... --out=...');
        echo mlpJson(mlpImport((string)$o['model'], $o['morph'] ?? null, $o['rules'] ?? null, $o['answers'] ?? null, (string)$o['out'])) . "\n";
    } catch (Throwable $e) { fwrite(STDERR, $e->getMessage() . "\n"); exit(1); }
}
