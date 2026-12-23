<?php
declare(strict_types=1);
/**
 * Обратный слой кодека: номера токенов → куски → байты → текст.
 *
 * Это точное восстановление наблюдаемой последовательности, а не заявление,
 * что скрытый обучающий корпус можно получить из одного словаря. Корпус
 * восстанавливается только из переданных токенов или внешних файлов.
 *
 *   php recover.php --db=model.sqlite --ids=53645,26991,8178,11,137144,0
 *   php recover.php --db=model.sqlite --file=ids.json --json
 *   php recover.php --db=model.sqlite --token-stream=documents.jsonl
 *   php recover.php --db=model.sqlite --text="Привет, мир!" --json
 *   php recover.php --db=model.sqlite --ids=... --rules=rules.sqlite --proof
 *   php recover.php --db=model.sqlite --ids=... --corpus=file.txt --json
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) ini_set('memory_limit', '512M');

$lib = __DIR__ . '/tokenizer.php';
if (!is_file($lib)) {
    $lib = __DIR__ . '/tokenize.php';
}
require_once $lib;

function rcArgs(array $args): array
{
    $out = [];
    foreach ($args as $arg) {
        if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $arg, $m)) {
            $out[$m[1]] = $m[2] ?? '1';
        }
    }
    return $out;
}

function rcFail(string $message): never
{
    fwrite(STDERR, $message . "\n");
    exit(1);
}

function rcIds(string $value): array
{
    $value = trim($value);
    if ($value === '') {
        return [];
    }
    $json = json_decode($value, true);
    if (is_array($json)) {
        if (!array_is_list($json) || str_starts_with($value, '{')) rcFail('ID must be a JSON list');
        $value = $json;
    } else {
        if (str_starts_with($value, '[') || str_starts_with($value, '{')) rcFail('invalid ID JSON');
        $value = preg_split('/[\s,;]+/', $value, -1, PREG_SPLIT_NO_EMPTY);
    }
    $ids = [];
    foreach ($value as $id) {
        $valid = is_int($id) && $id >= 0;
        if (is_string($id)) {
            $valid = preg_match('/^(?:0|[1-9]\d*)$/', $id) === 1;
        }
        if (!$valid) {
            rcFail('последовательность содержит недопустимый целый ID: ' . json_encode($id, JSON_UNESCAPED_UNICODE));
        }
        $number = (int)$id;
        if ((string)$number !== (string)$id && !(is_int($id) && $number === $id)) {
            rcFail('ID вне диапазона PHP integer: ' . json_encode($id, JSON_UNESCAPED_UNICODE));
        }
        $ids[] = $number;
    }
    return $ids;
}

function rcHexText(string $hex): string
{
    if ($hex === '' || preg_match('/^(?:[0-9a-f]{2})*$/i', $hex) !== 1) {
        throw new RuntimeException('повреждённая hex-последовательность токена');
    }
    $bytes = hex2bin($hex);
    if ($bytes === false) {
        throw new RuntimeException('не декодировать bytes_hex токена');
    }
    return $bytes;
}

/**
 * Обратный проход с отдельным доказательством каждого токена.
 * Для special bytes_hex не является байтовым содержимым: это маркер.
 */
function rcRecover(array $ids, array $r): array
{
    $text = '';
    $bytesHex = '';
    $rows = [];
    $offset = 0;
    foreach ($ids as $seq => $id) {
        if (!isset($r['back'][$id])) {
            throw new RuntimeException('нет токена с номером ' . $id);
        }
        $piece = (string)$r['back'][$id];
        $special = isset($r['is_special'][$id]);
        $hex = (string)($r['hex'][$id] ?? '');
        if ($special) {
            $part = $piece;
            $bytesPart = null;
            $source = 'special';
        } else {
            $bytesPart = rcHexText($hex);
            if ($bytesPart === '' && $piece !== '') {
                foreach (mb_str_split($piece) as $symbol) {
                    if (!isset($r['unbytes'][$symbol])) {
                        throw new RuntimeException('для токена ' . $id . ' нет байта знака');
                    }
                    $bytesPart .= chr((int)$r['unbytes'][$symbol]);
                }
            }
            $part = $bytesPart;
            $source = 'alphabet';
        }
        $text .= $part;
        if ($bytesPart !== null) {
            $bytesHex .= bin2hex($bytesPart);
        }
        $rows[] = [
            'seq' => $seq,
            'id' => $id,
            'piece' => $piece,
            'text' => $special ? $piece : (mb_check_encoding($part, 'UTF-8') ? $part : null),
            'special' => $special,
            'source' => $source,
            'bytes_hex' => $bytesPart === null ? null : bin2hex($bytesPart),
            'byte_start' => $offset,
            'byte_end' => $bytesPart === null ? $offset : $offset + strlen($bytesPart),
        ];
        if ($bytesPart !== null) {
            $offset += strlen($bytesPart);
        }
    }
    return [
        'ids' => $ids,
        'tokens' => $rows,
        'bytes_hex' => bin2hex($text),
        'ordinary_bytes_hex' => $bytesHex,
        'decoded' => $text,
        'normal_form' => mb_check_encoding($text, 'UTF-8') ? tkNormalize($text, $r) : null,
        'special_count' => count(array_filter($rows, static fn(array $row): bool => $row['special'])),
    ];
}

function rcRules(string $path): array
{
    if (!is_file($path)) {
        return ['available' => false, 'path' => $path, 'rules' => []];
    }
    $db = new PDO('sqlite:' . $path);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $rows = $db->query('SELECT code, layer, kind, rule, source, confidence FROM rl_rule ORDER BY layer, ord')
        ->fetchAll();
    return ['available' => true, 'path' => $path, 'rules' => $rows];
}

function rcCorpusMatches(string $path, string $text): array
{
    if (!is_file($path)) {
        return [];
    }
    $raw = file_get_contents($path);
    if ($raw === false || $text === '') {
        return [];
    }
    $matches = [];
    $offset = 0;
    while (($at = strpos($raw, $text, $offset)) !== false && count($matches) < 20) {
        $line = substr_count(substr($raw, 0, $at), "\n") + 1;
        $matches[] = ['file' => $path, 'byte' => $at, 'line' => $line];
        $offset = $at + max(1, strlen($text));
    }
    return $matches;
}

/** Один документ на строку; декодируем байты без нормализации и без догадок. */
function rcStreamRecord(string $line, int $number, array $codec): array
{
    $row = json_decode($line, false, 32, JSON_THROW_ON_ERROR);
    if (!$row instanceof stdClass || !is_string($row->id ?? null) || trim($row->id) === ''
        || !is_array($row->ids ?? null)) {
        throw new InvalidArgumentException('expected_document_id_and_token_list');
    }
    $expected = $row->source_sha256 ?? null;
    if (property_exists($row, 'source_sha256')
        && (!is_string($expected) || !preg_match('/\A[0-9a-f]{64}\z/D', $expected))) {
        throw new InvalidArgumentException('invalid_source_sha256');
    }
    $bytes = tkDecode($row->ids, $codec);
    $digest = hash('sha256', $bytes);
    $matches = $expected === null ? null : hash_equals($expected, $digest);
    $validUtf8 = mb_check_encoding($bytes, 'UTF-8');
    return [
        'line' => $number, 'id' => $row->id, 'status' => $matches === false ? 'source_mismatch' : 'decoded',
        'token_count' => count($row->ids), 'byte_count' => strlen($bytes), 'decoded_sha256' => $digest,
        'source_sha256' => $expected, 'source_bytes_match' => $matches,
        'utf8' => $validUtf8, 'text' => $validUtf8 ? $bytes : null, 'bytes_hex' => bin2hex($bytes),
        'training_membership_verified' => false,
    ];
}

function rcStream($input, array $codec): int
{
    $number = 0;
    $failed = false;
    $limit = 8 * 1024 * 1024;
    while (($line = fgets($input, $limit + 2)) !== false) {
        $number++;
        if (strlen($line) > $limit) rcFail('token_stream_line_too_large:' . $number);
        try {
            $result = rcStreamRecord($line, $number, $codec);
        } catch (JsonException | InvalidArgumentException | RuntimeException $e) {
            $result = ['line' => $number, 'status' => 'invalid_record', 'error' => $e->getMessage()];
        }
        $failed = $failed || $result['status'] !== 'decoded';
        $json = json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
        if (fwrite(STDOUT, $json) !== strlen($json)) rcFail('token_stream_write_failed:' . $number);
    }
    if (!feof($input)) rcFail('token_stream_read_failed');
    if ($number === 0) rcFail('empty_token_stream');
    return $failed ? 2 : 0;
}

function rcMarkdown(array $result, ?array $proof, array $matches): string
{
    $md = "# Обратное восстановление текста\n\n";
    $md .= 'Токенов: ' . count($result['ids']) . '; особых: ' . $result['special_count'] . ".\n\n";
    $md .= "## Текст\n\n```\n" . $result['decoded'] . "\n```\n\n";
    $md .= "Нормализованная форма:\n\n```\n" . $result['normal_form'] . "\n```\n\n";
    $md .= "## След\n\n| № | Токен | Кусок азбуки | Источник | Байты |\n| --- | ---: | --- | --- | --- |\n";
    foreach ($result['tokens'] as $row) {
        $md .= '| ' . $row['seq'] . ' | ' . $row['id'] . ' | `' . str_replace('`', '\`', $row['piece'])
            . '` | ' . $row['source'] . ' | `' . (string)($row['bytes_hex'] ?? 'special') . "` |\n";
    }
    if ($proof !== null) {
        $md .= "\n## Правила преобразования\n\n";
        foreach ($proof['rules'] as $rule) {
            $md .= '- `' . $rule['code'] . '` — ' . $rule['rule'] . ' (`' . $rule['kind']
                . '`, уверенность ' . $rule['confidence'] . ", источник: " . $rule['source'] . ")\n";
        }
    }
    $md .= "\n## Поиск во внешнем корпусе\n\n";
    if ($matches) {
        foreach ($matches as $match) {
            $md .= '- найдено: `' . $match['file'] . '`, строка ' . $match['line'] . ', байт ' . $match['byte'] . "\n";
        }
    } else {
        $md .= "Совпадений нет. Это не доказывает отсутствия текста в обучающем корпусе: корпус модели не входит в tokenizer.json, SQL-дамп или веса.\n";
    }
    return $md;
}

/** Полная материализация словаря: никаких потерь на отдельных UTF-8 байтах. */
function rcExportVocabulary(PDO $source, array $codec, string $sourcePath, string $out): array
{
    if ($out === '' || !is_dir(dirname($out))) throw new RuntimeException('output_directory_missing');
    $reserved = @fopen($out, 'x');
    if ($reserved === false) throw new RuntimeException('output_exists_or_unwritable');
    fclose($reserved);
    $target = new PDO('sqlite:' . $out, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $target->beginTransaction();
    try {
        $target->exec('CREATE TABLE decoded_meta (name TEXT PRIMARY KEY, value TEXT NOT NULL)');
        $target->exec('CREATE TABLE decoded_token (
            id INTEGER PRIMARY KEY, piece TEXT NOT NULL, special INTEGER NOT NULL,
            bytes BLOB NOT NULL, bytes_hex TEXT NOT NULL, byte_count INTEGER NOT NULL,
            utf8_valid INTEGER NOT NULL, decoded_text TEXT, sha256 TEXT NOT NULL
        )');
        $target->exec('CREATE TABLE decoded_gap (id INTEGER PRIMARY KEY, error TEXT NOT NULL)');
        $put = $target->prepare('INSERT INTO decoded_token VALUES (?,?,?,?,?,?,?,?,?)');
        $gap = $target->prepare('INSERT INTO decoded_gap VALUES (?,?)');
        $counts = ['total' => 0, 'decoded' => 0, 'special' => 0, 'utf8' => 0, 'binary' => 0, 'failed' => 0];
        $hash = hash_init('sha256');
        foreach ($source->query('SELECT id, piece, bytes_hex, is_special FROM ux_token ORDER BY id') as $row) {
            $counts['total']++;
            $id = (int)$row['id'];
            try {
                $bytes = tkDecode([$id], $codec);
                $special = isset($codec['is_special'][$id]);
                if ($special !== ((int)$row['is_special'] === 1)) throw new RuntimeException('special_flag_mismatch');
                $hex = bin2hex($bytes);
                if (!$special && strtolower((string)$row['bytes_hex']) !== $hex) {
                    throw new RuntimeException('alphabet_vs_stored_bytes_mismatch');
                }
                $utf8 = mb_check_encoding($bytes, 'UTF-8');
                $values = [$id, $row['piece'], (int)$special, $bytes, $hex, strlen($bytes),
                    (int)$utf8, $utf8 ? $bytes : null, hash('sha256', $bytes)];
                foreach ($values as $i => $value) {
                    $put->bindValue($i + 1, $value, $i === 3 ? PDO::PARAM_LOB
                        : ($value === null ? PDO::PARAM_NULL : (is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR)));
                }
                $put->execute();
                hash_update($hash, $id . ':' . (int)$special . ':' . $hex . "\n");
                $counts['decoded']++;
                $counts['special'] += (int)$special;
                $counts[$utf8 ? 'utf8' : 'binary']++;
            } catch (RuntimeException $e) {
                $gap->execute([$id, $e->getMessage()]);
                $counts['failed']++;
            }
        }
        $report = ['schema' => 'rita/decoded-vocabulary/1', 'source' => realpath($sourcePath),
            'source_sha256' => hash_file('sha256', $sourcePath), 'counts' => $counts,
            'decoded_sha256' => hash_final($hash), 'training_corpus_recovered' => false];
        $meta = $target->prepare('INSERT INTO decoded_meta VALUES (?,?)');
        foreach ($report as $key => $value) {
            $meta->execute([$key, json_encode($value, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
        }
        $target->exec('CREATE INDEX decoded_token_text ON decoded_token(decoded_text)');
        $target->commit();
        return $report;
    } catch (Throwable $e) {
        if ($target->inTransaction()) $target->rollBack();
        throw $e;
    }
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') !== __FILE__) return;
$opt = rcArgs(array_slice($argv, 1));
$dbPath = (string)($opt['db'] ?? '');
if ($dbPath === '' || !is_file($dbPath)) {
    rcFail('нужно --db=<model.sqlite>');
}
$db = new PDO('sqlite:' . $dbPath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$r = tkLoad($db, $opt);

if (isset($opt['all'])) {
    foreach (['ids', 'file', 'text', 'stdin', 'token-stream'] as $option) {
        if (isset($opt[$option])) rcFail('all_conflicting_option:' . $option);
    }
    try {
        $report = rcExportVocabulary($db, $r, $dbPath, (string)($opt['out'] ?? ''));
        echo json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), "\n";
        exit($report['counts']['failed'] === 0 ? 0 : 2);
    } catch (Throwable $e) {
        rcFail($e->getMessage());
    }
}

if (isset($opt['token-stream'])) {
    foreach (['ids', 'file', 'text', 'stdin', 'raw', 'json', 'proof', 'corpus'] as $option) {
        if (isset($opt[$option])) rcFail('token_stream_conflicting_option:' . $option);
    }
    $path = $opt['token-stream'];
    $stream = $path === '-' ? STDIN : (is_file($path) ? fopen($path, 'rb') : false);
    if ($stream === false) rcFail('token_stream_missing');
    $status = rcStream($stream, $r);
    if ($stream !== STDIN) fclose($stream);
    exit($status);
}

$ids = [];
$input = 'ids';
if (isset($opt['ids'])) {
    $ids = rcIds((string)$opt['ids']);
} elseif (isset($opt['file'])) {
    $raw = file_get_contents((string)$opt['file']);
    if ($raw === false) {
        rcFail('не прочитать --file');
    }
    $ids = rcIds($raw);
} elseif (isset($opt['text'])) {
    $input = 'text';
    $text = (string)$opt['text'];
    $ids = tkEncode($text, $r);
} elseif (isset($opt['stdin'])) {
    $input = 'text';
    $text = (string)stream_get_contents(STDIN);
    $ids = tkEncode($text, $r);
} else {
    rcFail('нужно --ids=…, --file=…, --text=… или --stdin');
}

try {
    $result = rcRecover($ids, $r);
} catch (Throwable $e) {
    rcFail($e->getMessage());
}
$rulesPath = (string)($opt['rules'] ?? dirname($dbPath) . '/rules.sqlite');
$proof = isset($opt['proof']) ? rcRules($rulesPath) : null;
$matches = [];
if (isset($opt['corpus'])) {
    foreach (array_filter(array_map('trim', explode(',', (string)$opt['corpus']))) as $file) {
        $matches = array_merge($matches, rcCorpusMatches($file, $result['decoded']));
    }
}
    $result['input'] = $input;
    $result['roundtrip'] = $input === 'text' ? tkEncode($result['decoded'], $r) === $ids : null;
    $result['decoded_bytes_hex'] = $result['bytes_hex'];
    $result['decoded_utf8_valid'] = preg_match('//u', $result['decoded']) === 1;
    if ($input === 'text') {
        $result['original_text'] = $text;
        $result['original_normal_form'] = tkNormalize($text, $r);
        $result['normalization_loss_possible'] = $text !== $result['original_normal_form'];
        $result['normalization_loss_observed'] = $text !== $result['decoded'];
    } else {
        $result['normalization_loss_possible'] = null;
        $result['normalization_loss_observed'] = null;
    }
$result['training_corpus_recovered'] = false;
$result['corpus_matches'] = $matches;
if ($proof !== null) {
    $result['proof'] = $proof;
}

if (isset($opt['raw'])) {
    fwrite(STDOUT, $result['decoded']);
} elseif (isset($opt['json'])) {
    if (!$result['decoded_utf8_valid']) $result['decoded'] = null;
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), "\n";
} else {
    echo rcMarkdown($result, $proof, $matches);
}
