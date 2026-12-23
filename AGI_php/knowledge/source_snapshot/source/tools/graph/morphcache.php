<?php
declare(strict_types=1);
/**
 * Морфемный кэш поверх точного токенизатора.
 *
 * Токены остаются техническим слоем. Повторяющиеся формы слова один раз
 * получают структуру prefix → root_candidate → suffix и token_signature,
 * после чего повторный текст читает её из SQLite без посимвольного разбора.
 * Это эвристический слой: root_candidate не объявляется леммой без словарного
 * подтверждения.
 *
 *   php morphcache.php --build --db=model.sqlite --rules=rules.sqlite \
 *       --corpus=file.txt,file2.md --out=morph.sqlite
 *   php morphcache.php --lookup --db=model.sqlite --rules=rules.sqlite \
 *       --morph=morph.sqlite --word=переписывание
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) ini_set('memory_limit', '512M');

$lib = __DIR__ . '/textlayers.php';
if (!is_file($lib)) {
    throw new RuntimeException('нет textlayers.php');
}
require_once $lib;

function mcArgs(array $args): array
{
    $out = [];
    foreach ($args as $arg) {
        if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $arg, $m)) {
            $out[$m[1]] = $m[2] ?? '1';
        }
    }
    return $out;
}

function mcFail(string $message): never
{
    fwrite(STDERR, $message . "\n");
    exit(1);
}

function mcLang(string $word): string
{
    if (preg_match('/^\p{Cyrillic}+$/u', $word) === 1) {
        return 'ru';
    }
    if (preg_match('/^\p{Latin}+$/u', $word) === 1) {
        return 'en';
    }
    return '';
}

function mcSchema(PDO $db): void
{
    $db->exec('PRAGMA journal_mode=WAL');
    $db->exec('CREATE TABLE IF NOT EXISTS mc_source (
        id INTEGER PRIMARY KEY, path TEXT NOT NULL, sha256 TEXT NOT NULL,
        fragment_count INTEGER NOT NULL, created TEXT NOT NULL,
        UNIQUE(path, sha256)
    )');
    $db->exec('CREATE TABLE IF NOT EXISTS mc_morpheme (
        id INTEGER PRIMARY KEY, lang TEXT NOT NULL, kind TEXT NOT NULL,
        form TEXT NOT NULL, canonical TEXT NOT NULL, source TEXT NOT NULL,
        confidence REAL NOT NULL, UNIQUE(lang, kind, form)
    )');
    $db->exec('CREATE TABLE IF NOT EXISTS mc_pattern (
        id INTEGER PRIMARY KEY, lang TEXT NOT NULL, token_signature TEXT NOT NULL,
        structure TEXT NOT NULL, root_candidate TEXT NOT NULL,
        source TEXT NOT NULL, confidence REAL NOT NULL,
        UNIQUE(lang, token_signature, structure)
    )');
    $db->exec('CREATE TABLE IF NOT EXISTS mc_word (
        id INTEGER PRIMARY KEY, source_id INTEGER NOT NULL, form TEXT NOT NULL,
        normalized TEXT NOT NULL, lang TEXT NOT NULL, token_ids TEXT NOT NULL,
        pattern_id INTEGER NOT NULL, start_byte INTEGER NOT NULL, end_byte INTEGER NOT NULL,
        UNIQUE(source_id, start_byte, end_byte)
    )');
    $db->exec('CREATE TABLE IF NOT EXISTS mc_stat (
        name TEXT PRIMARY KEY, value REAL NOT NULL, detail TEXT NOT NULL
    )');
    $db->exec('CREATE INDEX IF NOT EXISTS mc_word_normalized ON mc_word(normalized)');
}

function mcStructure(string $word, string $lang, array $affixes): array
{
    $lower = mb_strtolower($word, 'UTF-8');
    $prefixes = [];
    $suffixes = [];
    foreach ($affixes[$lang] ?? [] as $affix) {
        $form = (string)$affix['form'];
        if ($form === '' || $form === $lower) {
            continue;
        }
        $kind = (string)$affix['kind'];
        $length = mb_strlen($form, 'UTF-8');
        if ($kind === 'prefix' && str_starts_with($lower, $form)) {
            $prefixes[] = ['form' => $form, 'length' => $length, 'kind' => 'prefix'];
        }
        if ($kind === 'suffix' && str_ends_with($lower, $form)) {
            $suffixes[] = ['form' => $form, 'length' => $length, 'kind' => 'suffix'];
        }
    }
    usort($prefixes, static fn(array $a, array $b): int => $b['length'] <=> $a['length']);
    usort($suffixes, static fn(array $a, array $b): int => $b['length'] <=> $a['length']);
    $prefix = $prefixes[0]['form'] ?? '';
    $suffix = $suffixes[0]['form'] ?? '';
    $wordLength = mb_strlen($lower, 'UTF-8');
    $prefixLength = mb_strlen($prefix, 'UTF-8');
    $suffixLength = mb_strlen($suffix, 'UTF-8');
    if ($prefixLength + $suffixLength >= $wordLength) {
        $prefix = '';
        $suffix = '';
        $prefixLength = 0;
        $suffixLength = 0;
    }
    $root = mb_substr($lower, $prefixLength, $wordLength - $prefixLength - $suffixLength, 'UTF-8');
    $parts = [];
    if ($prefix !== '') {
        $parts[] = ['kind' => 'prefix', 'form' => $prefix];
    }
    $parts[] = ['kind' => 'root_candidate', 'form' => $root];
    if ($suffix !== '') {
        $parts[] = ['kind' => 'suffix', 'form' => $suffix];
    }
    return [
        'parts' => $parts,
        'root_candidate' => $root,
        'matched_affixes' => count($parts) - 1,
        'status' => 'candidate',
    ];
}

function mcParagraphs(string $path): array
{
    $text = file_get_contents($path);
    if ($text === false) {
        mcFail('не прочитать корпус: ' . $path);
    }
    $parts = preg_split('/\n{2,}/u', $text, -1, PREG_SPLIT_OFFSET_CAPTURE) ?: [];
    $out = [];
    foreach ($parts as [$part, $offset]) {
        $part = (string)$part;
        $trimmed = trim($part);
        if ($trimmed !== '' && !str_starts_with($trimmed, '```')) {
            $leading = strlen($part) - strlen(ltrim($part));
            $start = (int)$offset + $leading;
            $out[] = [
                'text' => $trimmed,
                'start_byte' => $start,
                'end_byte' => $start + strlen($trimmed),
            ];
        }
    }
    return [$text, $out];
}

function mcBuild(array $opt, array $r, array $rules): array
{
    $path = (string)($opt['out'] ?? 'morph.sqlite');
    $db = new PDO('sqlite:' . $path);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    mcSchema($db);
    $db->beginTransaction();
    try {
    $affixInsert = $db->prepare(
        'INSERT OR IGNORE INTO mc_morpheme(lang,kind,form,canonical,source,confidence) VALUES(?,?,?,?,?,?)'
    );
    foreach ($rules['affixes'] as $lang => $items) {
        foreach ($items as $item) {
            $form = (string)$item['form'];
            $affixInsert->execute([$lang, $item['kind'], $form, $form, 'rules.sqlite:rl_affix', 0.8]);
        }
    }
    $sourceInsert = $db->prepare(
        'INSERT OR IGNORE INTO mc_source(path,sha256,fragment_count,created) VALUES(?,?,?,?)'
    );
    $sourceId = $db->prepare('SELECT id FROM mc_source WHERE path=? AND sha256=?');
    $patternInsert = $db->prepare(
        'INSERT OR IGNORE INTO mc_pattern(lang,token_signature,structure,root_candidate,source,confidence) VALUES(?,?,?,?,?,?)'
    );
    $patternId = $db->prepare(
        'SELECT id FROM mc_pattern WHERE lang=? AND token_signature=? AND structure=?'
    );
    $wordInsert = $db->prepare(
        'INSERT OR IGNORE INTO mc_word(source_id,form,normalized,lang,token_ids,pattern_id,start_byte,end_byte) VALUES(?,?,?,?,?,?,?,?)'
    );
    $stats = ['fragments' => 0, 'words' => 0, 'patterns' => 0, 'candidates' => 0];
    foreach (array_filter(array_map('trim', explode(',', (string)($opt['corpus'] ?? '')))) as $pathIn) {
        [$raw, $paragraphs] = mcParagraphs($pathIn);
        $sha = hash('sha256', $raw);
        $sourceInsert->execute([$pathIn, $sha, count($paragraphs), date('c')]);
        $sourceId->execute([$pathIn, $sha]);
        $sid = (int)$sourceId->fetchColumn();
        // Исправленная сборка не оставляет слова со старой системой смещений.
        $db->prepare('DELETE FROM mc_word WHERE source_id=?')->execute([$sid]);
        foreach ($paragraphs as $fragment) {
            $paragraph = (string)$fragment['text'];
            $analysis = tlAnalyze($paragraph, $r, $rules);
            // tlAnalyze выдаёт NFC-смещения; переводить их в байты исходника
            // один раз по границам графем, а не прибавлять к сырому offset.
            $boundaryMap = null;
            if ($analysis['normalized'] !== $paragraph) {
                preg_match_all('/\X/u', $paragraph, $clusters, PREG_OFFSET_CAPTURE);
                $boundaryMap = [0 => 0];
                $normOffset = 0;
                $joined = '';
                foreach ($clusters[0] as [$cluster, $rawOffset]) {
                    $part = tkNormalize($cluster, $r);
                    $boundaryMap[$normOffset] = $rawOffset;
                    $normOffset += strlen($part);
                    $boundaryMap[$normOffset] = $rawOffset + strlen($cluster);
                    $joined .= $part;
                }
                if ($joined !== $analysis['normalized']) throw new RuntimeException('normalization_offset_map_failed');
            }
            $stats['fragments']++;
            foreach ($analysis['words'] as $word) {
                if (($word['kind'] ?? '') !== 'word') {
                    continue;
                }
                $form = (string)$word['text'];
                $lang = mcLang($form);
                if ($lang === '') {
                    continue;
                }
                $start = (int)$word['start'];
                $end = (int)$word['end'];
                if ($boundaryMap !== null) {
                    if (!isset($boundaryMap[$start], $boundaryMap[$end])) throw new RuntimeException('word_splits_normalization_cluster');
                    $start = $boundaryMap[$start];
                    $end = $boundaryMap[$end];
                }
                $ids = [];
                foreach ($analysis['tokens'] as $token) {
                    if (in_array($word['id'], $token['words'], true)) {
                        $ids[] = (int)$token['id'];
                    }
                }
                $structure = mcStructure($form, $lang, $rules['affixes']);
                $json = json_encode($structure, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $signature = implode('.', $ids);
                $patternInsert->execute([$lang, $signature, $json, $structure['root_candidate'], 'rules.sqlite:rl_affix', 0.5]);
                $patternId->execute([$lang, $signature, $json]);
                $pid = (int)$patternId->fetchColumn();
                $wordInsert->execute([
                    $sid, $form, mb_strtolower($form, 'UTF-8'), $lang, json_encode($ids),
                    $pid, (int)$fragment['start_byte'] + $start,
                    (int)$fragment['start_byte'] + $end,
                ]);
                $stats['words']++;
                $stats['candidates']++;
            }
        }
    }
    $stats['patterns'] = (int)$db->query('SELECT count(*) FROM mc_pattern')->fetchColumn();
    foreach ($stats as $name => $value) {
        $st = $db->prepare('INSERT OR REPLACE INTO mc_stat(name,value,detail) VALUES(?,?,?)');
        $st->execute([$name, $value, 'morphcache build']);
    }
    $db->commit();
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        throw $e;
    }
    return ['db' => $path, 'stats' => $stats];
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') !== __FILE__) return;
$opt = mcArgs(array_slice($argv, 1));
$dbPath = (string)($opt['db'] ?? '');
$rulesPath = (string)($opt['rules'] ?? '');
if ($dbPath === '' || $rulesPath === '' || !is_file($dbPath) || !is_file($rulesPath)) {
    mcFail('нужно --db=model.sqlite --rules=rules.sqlite');
}
$modelDb = new PDO('sqlite:' . $dbPath);
$modelDb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$r = tkLoad($modelDb, $opt);
$rulesDb = new PDO('sqlite:' . $rulesPath);
$rulesDb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$rules = tlLoadRules($rulesPath);

if (isset($opt['build'])) {
    if (!isset($opt['corpus'])) {
        mcFail('для --build нужен --corpus=file[,file]');
    }
    echo json_encode(mcBuild($opt, $r, $rules), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), "\n";
    exit(0);
}
if (isset($opt['lookup'])) {
    $word = (string)($opt['word'] ?? '');
    $path = (string)($opt['morph'] ?? 'morph.sqlite');
    if ($word === '' || !is_file($path)) {
        mcFail('для --lookup нужны --morph=morph.sqlite --word=…');
    }
    $db = new PDO('sqlite:' . $path);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $st = $db->prepare('SELECT * FROM mc_word WHERE normalized=? ORDER BY id DESC LIMIT 20');
    $st->execute([mb_strtolower($word, 'UTF-8')]);
    echo json_encode(['word' => $word, 'matches' => $st->fetchAll()], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), "\n";
    exit(0);
}
mcFail('нужно --build или --lookup');
