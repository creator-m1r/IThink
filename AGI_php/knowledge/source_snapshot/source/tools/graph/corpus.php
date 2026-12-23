<?php
declare(strict_types=1);
/**
 * PHP-корпус для детерминированного конвейера.
 *
 * Исходные документы → фрагменты → NFC → token ids → exact decode.
 * Текст и токены хранятся отдельно от логики в corpus.sqlite.
 *
 *   php corpus.php --build --db=model.sqlite --rules=rules.sqlite \
 *       --corpus=book.txt,notes.md --out=corpus.sqlite
 *   php corpus.php --text="Привет, мир!" --out=corpus.sqlite ...
 *   php corpus.php --check --corpus=corpus.sqlite
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) ini_set('memory_limit', '512M');

require_once __DIR__ . '/textlayers.php';
require_once __DIR__ . '/validation.php';

function cpArgs(array $args): array
{
    $out = [];
    foreach ($args as $arg) {
        if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $arg, $m)) {
            $out[$m[1]] = $m[2] ?? '1';
        }
    }
    return $out;
}

function cpFail(string $message): never
{
    fwrite(STDERR, $message . "\n");
    exit(1);
}

function cpSchema(PDO $db): void
{
    $db->exec('PRAGMA journal_mode=WAL');
    $db->exec('PRAGMA foreign_keys=ON');
    $db->exec("CREATE TABLE IF NOT EXISTS cp_document (
        id INTEGER PRIMARY KEY, path TEXT NOT NULL, sha256 TEXT NOT NULL,
        bytes INTEGER NOT NULL, content BLOB NOT NULL DEFAULT X'',
        model_db TEXT NOT NULL DEFAULT '', tokenizer_sha256 TEXT NOT NULL DEFAULT '',
        source_kind TEXT NOT NULL DEFAULT 'file', created TEXT NOT NULL, UNIQUE(path, sha256)
    )");
    $db->exec('CREATE TABLE IF NOT EXISTS cp_fragment (
        id INTEGER PRIMARY KEY, document_id INTEGER NOT NULL, ordinal INTEGER NOT NULL,
        source_text TEXT NOT NULL, normalized_text TEXT NOT NULL, decoded_text TEXT NOT NULL,
        text_sha256 TEXT NOT NULL, token_count INTEGER NOT NULL, byte_count INTEGER NOT NULL,
        roundtrip INTEGER NOT NULL, checks_json TEXT NOT NULL,
        FOREIGN KEY(document_id) REFERENCES cp_document(id) ON DELETE CASCADE,
        UNIQUE(document_id, ordinal)
    )');
    $db->exec('CREATE TABLE IF NOT EXISTS cp_token (
        fragment_id INTEGER NOT NULL, seq INTEGER NOT NULL, token_id INTEGER NOT NULL,
        piece TEXT NOT NULL, bytes_hex TEXT NOT NULL, special INTEGER NOT NULL,
        FOREIGN KEY(fragment_id) REFERENCES cp_fragment(id) ON DELETE CASCADE,
        PRIMARY KEY(fragment_id, seq)
    )');
    $db->exec('CREATE TABLE IF NOT EXISTS cp_stat (
        name TEXT PRIMARY KEY, value REAL NOT NULL, detail TEXT NOT NULL
    )');
    $columns = array_column($db->query('PRAGMA table_info(cp_document)')->fetchAll(), 'name');
    foreach ([
        'content' => "BLOB NOT NULL DEFAULT X''",
        'model_db' => "TEXT NOT NULL DEFAULT ''",
        'tokenizer_sha256' => "TEXT NOT NULL DEFAULT ''",
        'source_kind' => "TEXT NOT NULL DEFAULT 'file'",
    ] as $name => $definition) {
        if (!in_array($name, $columns, true)) {
            $db->exec('ALTER TABLE cp_document ADD COLUMN ' . $name . ' ' . $definition);
        }
    }
}

function cpFragments(string $text): array
{
    // Один фрагмент на документ сохраняет CRLF, пустые строки, код и крайние пробелы.
    return [$text];
}

function cpBuild(array $opt, array &$r, array $rules): array
{
    $outPath = (string)($opt['out'] ?? 'corpus.sqlite');
    $modelDbPath = (string)($opt['db'] ?? '');
    $db = new PDO('sqlite:' . $outPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    cpSchema($db);
    $document = $db->prepare(
        'INSERT INTO cp_document(path,sha256,bytes,content,model_db,tokenizer_sha256,source_kind,created)
         VALUES(?,?,?,?,?,?,?,?)'
    );
    $documentId = $db->prepare('SELECT id FROM cp_document WHERE path=? AND sha256=?');
    $fragment = $db->prepare(
        'INSERT OR REPLACE INTO cp_fragment
        (document_id,ordinal,source_text,normalized_text,decoded_text,text_sha256,token_count,byte_count,roundtrip,checks_json)
        VALUES(?,?,?,?,?,?,?,?,?,?)'
    );
    $fragmentId = $db->prepare('SELECT id FROM cp_fragment WHERE document_id=? AND ordinal=?');
    $token = $db->prepare(
        'INSERT OR REPLACE INTO cp_token(fragment_id,seq,token_id,piece,bytes_hex,special) VALUES(?,?,?,?,?,?)'
    );
    $stats = ['documents' => 0, 'fragments' => 0, 'tokens' => 0, 'failed' => 0];
    $sources = [];
    foreach (array_filter(array_map('trim', explode(',', (string)($opt['corpus'] ?? '')))) as $path) {
        $text = file_get_contents($path);
        if ($text === false) {
            cpFail('не прочитать корпус: ' . $path);
        }
        $sources[] = [$path, $text];
    }
    if (isset($opt['text'])) {
        $sources[] = ['<text>', (string)$opt['text']];
    }
    if (isset($opt['stdin'])) {
        $sources[] = ['<stdin>', (string)stream_get_contents(STDIN)];
    }
    if (!$sources) {
        cpFail('нужно --corpus=file[,file], --text=… или --stdin');
    }
    $db->beginTransaction();
    try {
      foreach ($sources as [$path, $text]) {
        $sha = hash('sha256', $text);
        $documentId->execute([$path, $sha]);
        $oldId = $documentId->fetchColumn();
        if ($oldId !== false) {
            $did = (int)$oldId;
            // Старые базы могли быть созданы без внешних ключей.
            $db->prepare('DELETE FROM cp_token WHERE fragment_id IN (SELECT id FROM cp_fragment WHERE document_id=?)')->execute([$did]);
            $db->prepare('DELETE FROM cp_fragment WHERE document_id=?')->execute([$did]);
            $db->prepare('DELETE FROM cp_document WHERE id=?')->execute([$did]);
        }
        $document->execute([
            $path, $sha, strlen($text), $text, realpath($modelDbPath) ?: $modelDbPath,
            hash_file('sha256', $modelDbPath) ?: '',
            $path === '<text>' || $path === '<stdin>' ? 'inline' : 'file', date('c'),
        ]);
        $documentId->execute([$path, $sha]);
        $did = (int)$documentId->fetchColumn();
        $stats['documents']++;
        foreach (cpFragments($text) as $ordinal => $sourceText) {
            $normalized = tkNormalize($sourceText, $r);
            $ids = tkEncode($sourceText, $r);
            $decoded = tkDecode($ids, $r);
            $analysis = tlAnalyze($sourceText, $r, $rules);
            $failed = array_values(array_filter(
                $analysis['checks'],
                static fn(array $check): bool => !$check['ok']
            ));
            $roundtrip = $decoded === $normalized && $ids === tkEncode($decoded, $r);
            $fragment->execute([
                $did, $ordinal, $sourceText, $normalized, $decoded, hash('sha256', $decoded),
                count($ids), strlen($decoded), $roundtrip && $failed === [] ? 1 : 0,
                json_encode($failed, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ]);
            $fragmentId->execute([$did, $ordinal]);
            $fid = (int)$fragmentId->fetchColumn();
            foreach (tkTokens($ids, $r) as $seq => $row) {
                $token->execute([
                    $fid, $seq, $row['id'], $row['piece'], $row['bytes_hex'], $row['special'] ? 1 : 0,
                ]);
            }
            $stats['fragments']++;
            $stats['tokens'] += count($ids);
            if (!$roundtrip || $failed !== []) {
                $stats['failed']++;
            }
        }
      }
      $db->commit();
    } catch (Throwable $e) {
      $db->rollBack();
      throw $e;
    }
    foreach ($stats as $name => $value) {
        $st = $db->prepare('INSERT OR REPLACE INTO cp_stat(name,value,detail) VALUES(?,?,?)');
        $st->execute([$name, $value, 'corpus.php']);
    }
    return ['db' => $outPath, 'stats' => $stats];
}

function cpCheck(string $path, string $modelPath): array
{
    $db = gvReadDb($path);
    $model = gvReadDb($modelPath);
    $r = tkLoad($model);
    $total = (int)$db->query('SELECT count(*) FROM cp_fragment')->fetchColumn();
    $docs = (int)$db->query('SELECT count(*) FROM cp_document')->fetchColumn();
    $tokens = (int)$db->query('SELECT count(*) FROM cp_token')->fetchColumn();
    $errors = [];
    if ($db->query('PRAGMA integrity_check')->fetchColumn() !== 'ok') $errors[] = 'integrity_check';
    if ($db->query('PRAGMA foreign_key_check')->fetchAll() !== []) $errors[] = 'foreign_key_check';
    if ((int)$db->query('SELECT count(*) FROM cp_token t LEFT JOIN cp_fragment f ON f.id=t.fragment_id WHERE f.id IS NULL')->fetchColumn()
        || (int)$db->query('SELECT count(*) FROM cp_fragment f LEFT JOIN cp_document d ON d.id=f.document_id WHERE d.id IS NULL')->fetchColumn()) {
        $errors[] = 'orphan_rows';
    }
    if ($docs === 0 || $total === 0) $errors[] = 'пустой корпус';
    $fragments = $db->query('SELECT * FROM cp_fragment ORDER BY document_id, ordinal')->fetchAll();
    foreach ($fragments as $fragment) {
        $fid = (int)$fragment['id'];
        $rows = $db->prepare('SELECT * FROM cp_token WHERE fragment_id=? ORDER BY seq');
        $rows->execute([$fid]);
        $tokenRows = $rows->fetchAll();
        $ids = [];
        foreach ($tokenRows as $seq => $row) {
            if ((int)$row['seq'] !== $seq || !preg_match('/^(?:0|[1-9]\d*)$/', (string)$row['token_id'])) {
                $errors[] = "fragment $fid: повреждён порядок или ID";
                continue;
            }
            $ids[] = (int)$row['token_id'];
            try {
                $expected = tkTokens([$ids[count($ids) - 1]], $r)[0] ?? null;
                if (!$expected || (string)$expected['piece'] !== (string)$row['piece']
                    || (string)$expected['bytes_hex'] !== (string)$row['bytes_hex']
                    || (int)$expected['special'] !== (int)$row['special']) {
                    $errors[] = "fragment $fid token $seq: сохранённый токен не совпал с моделью";
                }
            } catch (Throwable $e) {
                $errors[] = "fragment $fid token $seq: " . $e->getMessage();
            }
        }
        try {
            $decoded = tkDecode($ids, $r);
            if ($decoded !== (string)$fragment['decoded_text']) $errors[] = "fragment $fid: decoded_text не совпал";
            if (hash('sha256', $decoded) !== (string)$fragment['text_sha256']) $errors[] = "fragment $fid: hash не совпал";
            if (strlen($decoded) !== (int)$fragment['byte_count']) $errors[] = "fragment $fid: byte_count не совпал";
            if (count($ids) !== (int)$fragment['token_count']) $errors[] = "fragment $fid: token_count не совпал";
            $normalized = tkNormalize((string)$fragment['source_text'], $r);
            if ($normalized !== $fragment['normalized_text'] || $normalized !== $decoded
                || tkEncode((string)$fragment['source_text'], $r) !== $ids) $errors[] = "fragment $fid: source/normalized/token relation";
        } catch (Throwable $e) {
            $errors[] = "fragment $fid: повторное декодирование: " . $e->getMessage();
        }
    }
    foreach ($db->query('SELECT * FROM cp_document')->fetchAll() as $doc) {
        if (($doc['tokenizer_sha256'] ?? '') !== hash_file('sha256', $modelPath)) $errors[] = "document {$doc['id']}: model fingerprint mismatch; rebuild legacy corpus";
        $content = (string)$doc['content'];
        if (strlen($content) !== (int)$doc['bytes'] || hash('sha256', $content) !== (string)$doc['sha256']) {
            $errors[] = "document {$doc['id']}: исходный документ повреждён";
        }
        $st = $db->prepare('SELECT ordinal,source_text FROM cp_fragment WHERE document_id=? ORDER BY ordinal');
        $st->execute([(int)$doc['id']]);
        $joined = '';
        foreach ($st->fetchAll() as $ordinal => $part) {
            if ((int)$part['ordinal'] !== $ordinal) $errors[] = "document {$doc['id']}: ordinal";
            $joined .= (string)$part['source_text'];
        }
        if ($joined !== $content) $errors[] = "document {$doc['id']}: сборка не равна исходному байтовому документу";
    }
    return [
        'documents' => $docs, 'fragments' => $total, 'tokens' => $tokens,
        'failed' => count($errors), 'errors' => array_slice($errors, 0, 100),
        'redecoded' => true, 'ok' => $docs > 0 && $total > 0 && $errors === [],
    ];
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') !== __FILE__) return;
$opt = cpArgs(array_slice($argv, 1));
if (isset($opt['check'])) {
    $path = (string)($opt['corpus'] ?? '');
    if ($path === '' || !is_file($path)) {
        cpFail('для --check нужен --corpus=corpus.sqlite');
    }
    $modelPath = (string)($opt['db'] ?? '');
    if ($modelPath === '' || !is_file($modelPath)) {
        cpFail('для --check нужен --db=model.sqlite для повторного декодирования');
    }
    $result = cpCheck($path, $modelPath);
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), "\n";
    exit($result['ok'] ? 0 : 1);
}
$dbPath = (string)($opt['db'] ?? '');
$rulesPath = (string)($opt['rules'] ?? '');
if ($dbPath === '' || $rulesPath === '' || !is_file($dbPath) || !is_file($rulesPath)) {
    cpFail('нужно --db=model.sqlite --rules=rules.sqlite');
}
$model = new PDO('sqlite:' . $dbPath);
$model->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$r = tkLoad($model, $opt);
$rules = tlLoadRules($rulesPath);
if (!isset($opt['build'])) {
    cpFail('нужно --build или --check');
}
echo json_encode(cpBuild($opt, $r, $rules), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), "\n";
