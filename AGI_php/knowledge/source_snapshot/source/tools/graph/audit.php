<?php
declare(strict_types=1);
/**
 * Сверка распакованной базы с исходным образцом.
 *
 *   php Rita/tools/graph/audit.php --db=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/graph.sqlite \
 *       [--unpacked=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked] [--no-behave]
 *
 * Что сверяет:
 *  1. файлы распаковки и совпадение logic.php с program.php;
 *  2. model.sql ↔ model.sqlite: дамп загружается заново и таблицы совпадают;
 *  3. кодек слов: ux_token ↔ ds_vocab (номер, кусок, байты, текст), ux_merge ↔ ds_merge,
 *     ux_special ↔ ds_special, азбука;
 *  4. настройки ux_config ↔ ds_config;
 *  5. граф: mg_* ↔ ux_* (узлы, рёбра, связи, программа, шаблоны, проверки, пробелы);
 *  6. манифест тензоров;
 *  7. значения опыта: ux_cipher_* / ux_value / ux_word / ux_word_near ↔ cipher.json и весам порта;
 *  8. ссылочную целостность;
 *  9. поведение: qwRun (эталон порта) ↔ mgForward (программа графа) на нескольких текстах.
 *
 * Пишет check.json и check.md рядом с распакованной базой. Ничего не меняет.
 */
$root = dirname(__DIR__, 3);
chdir($root);
ini_set('memory_limit', '12G');
require_once 'Rita/var/code/deepseek/rita_runtime.php';
require_once 'Rita/var/code/deepseek/ds_text.php';

function auArgs(array $args): array
{
    $o = [];
    foreach ($args as $a) {
        if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $a, $m)) {
            $o[$m[1]] = $m[2] ?? '1';
        }
    }
    return $o;
}

function auFail(string $s): never
{
    fwrite(STDERR, $s . "\n");
    exit(1);
}

function auHome(string $p): string
{
    return str_starts_with($p, '~/') ? ((string)getenv('HOME')) . substr($p, 1) : $p;
}

/** Строка BF16 → числа (тот же разбор, что qwMv/qwLoad). */
function auRow(string $row): array
{
    return array_values(unpack('g*', pack('V*', ...array_map(fn($u) => $u << 16, array_values(unpack('v*', $row))))));
}

function auSame(mixed $a, mixed $b): bool
{
    if ($a === null || $b === null) {
        return $a === $b;
    }
    if (is_bool($a)) {
        $a = $a ? '1' : '0';
    }
    if (is_bool($b)) {
        $b = $b ? '1' : '0';
    }
    if (is_numeric($a) && is_numeric($b)) {
        $x = (float)$a;
        $y = (float)$b;
        return abs($x - $y) <= 1e-12 * max(1.0, abs($x), abs($y));
    }
    return (string)$a === (string)$b;
}

function auShort(mixed $v): string
{
    if ($v === null) {
        return 'NULL';
    }
    $s = (string)$v;
    return mb_strlen($s) > 60 ? mb_substr($s, 0, 57) . '…' : $s;
}

/** Сверка таблицы по ключу: строки исходника должны совпасть со строками распаковки. */
function auTable(PDO $src, string $st, PDO $dst, string $dt, array $cols, array $pk): array
{
    $load = static function (PDO $db, string $table, array $cols, array $pk): array {
        $rows = [];
        foreach ($db->query('SELECT ' . implode(',', $cols) . ' FROM ' . $table) as $r) {
            $key = [];
            foreach ($pk as $k) {
                $key[] = (string)($r[$k] ?? '');
            }
            $rows[implode("\x1f", $key)] = $r;
        }
        return $rows;
    };
    $a = $load($src, $st, $cols, $pk);
    $b = $load($dst, $dt, $cols, $pk);
    $bad = [];
    foreach ($a as $k => $r) {
        $name = str_replace("\x1f", '/', (string)$k);
        if (!isset($b[$k])) {
            $bad[] = 'нет строки ' . $name;
        } else {
            foreach ($cols as $c) {
                if (!auSame($r[$c] ?? null, $b[$k][$c] ?? null)) {
                    $bad[] = $name . ': ' . $c . ' ' . auShort($r[$c] ?? null) . ' ≠ ' . auShort($b[$k][$c] ?? null);
                    break;
                }
            }
        }
        if (count($bad) >= 10) {
            break;
        }
    }
    if (count($bad) < 10) {
        foreach ($b as $k => $r) {
            if (!isset($a[$k])) {
                $bad[] = 'лишняя строка ' . str_replace("\x1f", '/', (string)$k);
                if (count($bad) >= 10) {
                    break;
                }
            }
        }
    }
    return ['ok' => !$bad, 'n' => count($a), 'bad' => $bad];
}

/** Отпечаток таблицы: число строк и sha256 по значениям. */
function auHash(PDO $db, string $sql): array
{
    $ctx = hash_init('sha256');
    $n = 0;
    foreach ($db->query($sql) as $r) {
        $n++;
        hash_update($ctx, json_encode(array_values($r), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) . "\n");
    }
    return [$n, hash_final($ctx)];
}

$opt = auArgs(array_slice($argv, 1));
$dbPath = (string)($opt['db'] ?? '');
if ($dbPath === '' || !is_file($dbPath)) {
    auFail('нужно --db=<база графа>');
}
$g = dbOpen($dbPath);
$m = dbQuery($g, 'SELECT * FROM mg_model LIMIT 1', []);
if (!$m) {
    auFail('в базе нет mg_model');
}
$m = $m[0];
$source = rtrim((string)$m['source'], '/');
$portPath = $source . '/out';
if (!is_file($portPath . '/ds.sqlite')) {
    auFail('нет данных порта: ' . $portPath . '/ds.sqlite');
}
$dir = rtrim(auHome((string)($opt['unpacked'] ?? (dirname($dbPath) . '/unpacked'))), '/');
if (!is_file($dir . '/model.sqlite')) {
    auFail('нет распакованной базы: ' . $dir . '/model.sqlite');
}
$dst = dbOpen($dir . '/model.sqlite');
$port = dbOpen($portPath . '/ds.sqlite');
$tt = txTables($portPath);
$behave = !isset($opt['no-behave']);

$sections = [];
$add = function (string $name, bool $ok, string $detail, array $bad = []) use (&$sections): void {
    $sections[] = ['name' => $name, 'ok' => $ok, 'detail' => $detail, 'bad' => array_slice($bad, 0, 10)];
    printf("%-38s %-3s %s\n", $name, $ok ? 'да' : 'НЕТ', $detail);
    foreach (array_slice($bad, 0, 5) as $b) {
        echo '    ', $b, "\n";
    }
};

echo 'модель: ', $m['name'], "\n";
echo 'образец: ', $portPath, "\n";
echo 'распаковка: ', $dir, "\n\n";

// --- 1. файлы ---------------------------------------------------------------
$files = ['model.sql', 'model.sqlite', 'schema.sql', 'run.php', 'logic.php', 'tokenize.php', 'README.md'];
$miss = [];
foreach ($files as $f) {
    if (!is_file($dir . '/' . $f)) {
        $miss[] = 'нет ' . $f;
    }
}
$prog = dirname($dbPath) . '/program.php';
$logicSame = null;
if (is_file($prog) && is_file($dir . '/logic.php')) {
    $logicSame = hash_file('sha256', $prog) === hash_file('sha256', $dir . '/logic.php');
    if (!$logicSame) {
        $miss[] = 'logic.php не совпадает с program.php';
    }
}
$tokSame = null;
if (is_file(__DIR__ . '/tokenizer.php') && is_file($dir . '/tokenize.php')) {
    $tokSame = hash_file('sha256', __DIR__ . '/tokenizer.php') === hash_file('sha256', $dir . '/tokenize.php');
    if (!$tokSame) {
        $miss[] = 'tokenize.php не совпадает с tools/graph/tokenizer.php';
    }
}
$add('Файлы распаковки', !$miss, count($files) . ' файлов; logic.php ' . ($logicSame === null ? 'нет исходника' : ($logicSame ? 'совпадает с program.php' : 'ОТЛИЧАЕТСЯ'))
    . '; tokenize.php ' . ($tokSame === null ? 'нет исходника' : ($tokSame ? 'совпадает с tokenizer.php' : 'ОТЛИЧАЕТСЯ')), $miss);

// --- 2. дамп → SQLite ------------------------------------------------------
$dumpTables = [
    'ux_token', 'ux_merge', 'ux_special', 'ux_pretok', 'ux_chat', 'ux_normalizer', 'ux_word', 'ux_word_near', 'ux_value',
    'ux_cipher_run', 'ux_cipher_output', 'ux_cipher_top', 'ux_graph_node', 'ux_graph_edge',
    'ux_binding', 'ux_plan', 'ux_trace_plan', 'ux_template', 'ux_impl', 'ux_arch',
    'ux_check', 'ux_gap', 'ux_run', 'ux_tensor', 'ux_config', 'ux_alphabet', 'ux_model',
];
$bad = [];
$mem = new PDO('sqlite::memory:');
$mem->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$mem->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
try {
    $mem->exec((string)file_get_contents($dir . '/model.sql'));
} catch (Throwable $e) {
    $bad[] = 'дамп не загрузился: ' . $e->getMessage();
}
foreach ($dumpTables as $t) {
    if ($bad) {
        break;
    }
    [$n1, $h1] = auHash($mem, 'SELECT * FROM ' . $t);
    [$n2, $h2] = auHash($dst, 'SELECT * FROM ' . $t);
    if ($n1 !== $n2 || $h1 !== $h2) {
        $bad[] = $t . ': строк ' . $n1 . ' ≠ ' . $n2 . ($h1 !== $h2 ? ', отпечаток разный' : '');
    }
}
$add('Дамп model.sql → SQLite', !$bad, count($dumpTables) . ' таблиц загружены заново', $bad);

// --- 3. кодек слов ----------------------------------------------------------
$srcTok = [];
foreach (dbQuery($port, 'SELECT id, token FROM ds_vocab ORDER BY id', []) as $r) {
    $id = (int)$r['id'];
    $piece = (string)$r['token'];
    $bytes = '';
    foreach (mb_str_split($piece) as $ch) {
        $bytes .= chr($tt['unbytes'][$ch] ?? 0);
    }
    $text = (mb_check_encoding($bytes, 'UTF-8') && !str_contains($bytes, "\0")) ? $bytes : null;
    $srcTok[$id] = [$piece, bin2hex($bytes), $text, isset($tt['special'][$piece]) ? 1 : 0, strlen($bytes)];
}
$bad = [];
$n = 0;
foreach ($dst->query('SELECT id, piece, bytes_hex, text, is_special, len FROM ux_token ORDER BY id') as $r) {
    $n++;
    $id = (int)$r['id'];
    if (!isset($srcTok[$id])) {
        $bad[] = 'лишний токен ' . $id;
    } else {
        $e = $srcTok[$id];
        foreach (['piece' => 0, 'bytes_hex' => 1, 'text' => 2, 'is_special' => 3, 'len' => 4] as $c => $i) {
            $okCol = ($c === 'bytes_hex')
                ? (string)($r[$c] ?? '') === (string)$e[$i]
                : auSame($e[$i], $r[$c] ?? null);
            if (!$okCol) {
                $bad[] = 'токен ' . $id . ': ' . $c . ' ' . auShort($e[$i]) . ' ≠ ' . auShort($r[$c] ?? null);
                break;
            }
        }
    }
    if (count($bad) >= 10) {
        break;
    }
}
$add('Кодек слов ux_token', !$bad && $n === count($srcTok), $n . ' токенов ↔ ds_vocab', $bad);

$bad = [];
$n = 0;
foreach ($dst->query('SELECT id, content, bytes_hex FROM ux_special ORDER BY id') as $r) {
    $n++;
    $id = (int)$r['id'];
    $src = dbQuery($port, 'SELECT content FROM ds_special WHERE id = ?', [$id]);
    if (!$src) {
        $bad[] = 'лишний особый ' . $id;
    } else {
        if ((string)$src[0]['content'] !== (string)$r['content']) {
            $bad[] = 'особый ' . $id . ': текст ' . auShort($src[0]['content']) . ' ≠ ' . auShort($r['content']);
        } elseif (bin2hex((string)$src[0]['content']) !== (string)$r['bytes_hex']) {
            $bad[] = 'особый ' . $id . ': байты ' . bin2hex((string)$src[0]['content']) . ' ≠ ' . auShort($r['bytes_hex']);
        }
    }
}
$add('Особые токены ux_special', !$bad, $n . ' особых ↔ ds_special', $bad);

$bad = [];
$n = 0;
foreach ($dst->query('SELECT char, byte FROM ux_alphabet') as $r) {
    $n++;
    $ch = (string)$r['char'];
    if (!array_key_exists($ch, $tt['unbytes']) || (int)$tt['unbytes'][$ch] !== (int)$r['byte']) {
        $bad[] = 'символ ' . json_encode($ch, JSON_UNESCAPED_UNICODE) . ': ' . auShort($r['byte']);
    }
}
$add('Азбука ux_alphabet', !$bad && $n === count($tt['unbytes']), $n . ' символов ↔ byte-level', $bad);

$bad = [];
$n = 0;
foreach ($dst->query('SELECT rank, pair FROM ux_merge ORDER BY rank') as $r) {
    $n++;
    $src = dbQuery($port, 'SELECT pair FROM ds_merge WHERE rank = ?', [(int)$r['rank']]);
    if (!$src || (string)$src[0]['pair'] !== (string)$r['pair']) {
        $bad[] = 'слияние ' . $r['rank'] . ': ' . auShort($r['pair']) . ' ≠ ' . auShort($src[0]['pair'] ?? null);
    }
    if (count($bad) >= 10) {
        break;
    }
}
$add('Слияния ux_merge', !$bad && $n === count($tt['rank']), $n . ' слияний ↔ ds_merge', $bad);

$bad = [];
$n = 0;
foreach ($dst->query('SELECT step, pattern FROM ux_pretok ORDER BY step') as $r) {
    $n++;
    $src = dbQuery($port, 'SELECT pattern FROM ds_pretok WHERE step = ?', [(int)$r['step']]);
    if (!$src || (string)$src[0]['pattern'] !== (string)$r['pattern']) {
        $bad[] = 'шаг ' . $r['step'] . ': образец отличается';
    }
}
$srcN = (int)dbQuery($port, 'SELECT COUNT(*) AS n FROM ds_pretok', [])[0]['n'];
$add('Границы ux_pretok', !$bad && $n === $srcN, $n . ' образцов ↔ ds_pretok', $bad);

$bad = [];
$n = 0;
$chatRules = [];
foreach ($dst->query('SELECT name, value, source FROM ux_chat ORDER BY id') as $r) {
    $n++;
    $chatRules[(string)$r['name']] = (string)$r['value'];
}
$tcPath = $source . '/raw/tokenizer_config.json';
$tc = is_file($tcPath) ? json_decode((string)file_get_contents($tcPath), true) : null;
$tpl = is_array($tc) ? (string)($tc['chat_template'] ?? '') : '';
$need = ['turn_start' => '<|im_start|>', 'role_sep' => "\n", 'turn_end' => "<|im_end|>\n", 'role_user' => 'user', 'role_assistant' => 'assistant'];
foreach ($need as $k => $v) {
    if (($chatRules[$k] ?? null) !== $v) {
        $bad[] = 'правило ' . $k . ' не совпало';
    }
}
if ($tpl === '') {
    $bad[] = 'нет tokenizer_config.json#chat_template';
} elseif (!str_contains($tpl, '<|im_start|>') || !str_contains($tpl, '<|im_end|>')) {
    $bad[] = 'шаблон не ChatML';
}
$add('Разговор ux_chat', !$bad && $n >= 7, $n . ' правил ChatML ↔ tokenizer_config.json', $bad);

$bad = [];
$n = 0;
$normRows = [];
foreach ($dst->query('SELECT name, source FROM ux_normalizer ORDER BY id') as $r) {
    $n++;
    $normRows[] = (string)$r['name'];
}
$srcNorm = '';
$tjPath = $source . '/raw/tokenizer.json';
if (is_file($tjPath)) {
    $tj = json_decode((string)file_get_contents($tjPath), true);
    $srcNorm = is_array($tj) ? (string)($tj['normalizer']['type'] ?? '') : '';
}
if ($srcNorm !== '') {
    if ($normRows !== [$srcNorm]) {
        $bad[] = 'нормализация: ' . ($normRows ? implode(',', $normRows) : 'нет') . ' ≠ ' . $srcNorm;
    }
} elseif ($normRows) {
    $bad[] = 'лишняя нормализация ' . implode(',', $normRows);
}
$add('Нормализация ux_normalizer', !$bad, ($normRows ? implode(',', $normRows) : 'нет') . ' ↔ tokenizer.json', $bad);

// --- 4. настройки -----------------------------------------------------------
$srcCfg = [];
foreach (dbQuery($port, 'SELECT k, v FROM ds_config ORDER BY k', []) as $r) {
    $srcCfg[(string)$r['k']] = (string)$r['v'];
}
$bad = [];
$n = 0;
foreach ($dst->query('SELECT k, v FROM ux_config ORDER BY k') as $r) {
    $n++;
    $k = (string)$r['k'];
    if (!isset($srcCfg[$k]) || $srcCfg[$k] !== (string)$r['v']) {
        $bad[] = 'настройка ' . $k . ': ' . auShort($r['v']) . ' ≠ ' . auShort($srcCfg[$k] ?? null);
    }
}
$add('Настройки ux_config', !$bad && $n === count($srcCfg), $n . ' настроек ↔ ds_config', $bad);

// --- 5. граф ----------------------------------------------------------------
$pairs = [
    ['mg_node', 'ux_graph_node', ['id', 'seq', 'scope', 'layer', 'op', 'dst', 'src', 'src2', 'part', 'plan_part', 'shape', 'tensor', 'required', 'implemented', 'note'], ['id']],
    ['mg_edge', 'ux_graph_edge', ['id', 'from_node', 'to_node', 'slot', 'kind'], ['id']],
    ['mg_binding', 'ux_binding', ['node', 'tensor', 'role'], ['node', 'tensor', 'role']],
    ['mg_plan', 'ux_plan', ['seq', 'scope', 'op', 'dst', 'src', 'src2', 'part', 'shape', 'trace_when'], ['seq']],
    ['mg_trace_plan', 'ux_trace_plan', ['seq', 'scope', 'op', 'layer_expr', 'dst', 'src', 'src2', 'part', 'value_expr', 'when_expr'], ['seq']],
    ['mg_template', 'ux_template', ['op', 'php', 'note'], ['op']],
    ['mg_impl', 'ux_impl', ['op', 'k', 'v', 'source', 'note'], ['op', 'k']],
    ['mg_arch', 'ux_arch', ['arch', 'op', 'supported', 'note'], ['arch', 'op']],
    ['mg_check', 'ux_check', ['id', 'name', 'expected', 'actual', 'ok', 'note'], ['id']],
    ['mg_gap', 'ux_gap', ['id', 'kind', 'severity', 'node', 'tensor', 'detail', 'suggestion', 'resolved'], ['id']],
    ['mg_run', 'ux_run', ['id', 'created', 'model', 'nodes', 'edges', 'plan', 'gaps', 'program', 'sha256', 'verified', 'reference', 'generated', 'note'], ['id']],
    ['mg_tensor', 'ux_tensor', ['name', 'part', 'layer', 'role', 'kind', 'dtype', 'rows', 'cols', 'bytes', 'db', 'origin'], ['name']],
];
foreach ($pairs as [$st, $dt, $cols, $pk]) {
    $r = auTable($g, $st, $dst, $dt, $cols, $pk);
    $add('Граф ' . $dt, $r['ok'], $r['n'] . ' строк ↔ ' . $st, $r['bad']);
}

// --- 6. значения опыта ------------------------------------------------------
$cipherPath = dirname($dbPath) . '/cipher.json';
$cipher = is_file($cipherPath) ? json_decode((string)file_get_contents($cipherPath), true) : null;
$bad = [];
if (!is_array($cipher)) {
    $bad[] = 'нет cipher.json';
} else {
    $run = dbQuery($dst, 'SELECT * FROM ux_cipher_run LIMIT 1', []);
    if (!$run) {
        $bad[] = 'нет ux_cipher_run';
    } else {
        $run = $run[0];
        foreach (['prompt_text' => 'prompt_text', 'output_text' => 'output_text'] as $c => $k) {
            if ((string)$run[$c] !== (string)($cipher[$k] ?? '')) {
                $bad[] = $c . ' не совпал';
            }
        }
        foreach (['prompt_ids', 'output_ids'] as $c) {
            if (($run[$c] ?? '') !== json_encode($cipher[$c] ?? [], JSON_UNESCAPED_UNICODE)) {
                $bad[] = $c . ' не совпал: ' . auShort($run[$c]) . ' ≠ ' . auShort(json_encode($cipher[$c] ?? []));
            }
        }
        if ((int)$run['steps'] !== (int)($cipher['steps'] ?? 0)) {
            $bad[] = 'steps не совпал';
        }
        if (!auSame($run['penalty'], $cipher['penalty'] ?? null)) {
            $bad[] = 'penalty не совпал';
        }
    }
}
$add('Опыт ux_cipher_run', !$bad, 'вход, выход, шаги, штраф ↔ cipher.json', $bad);

$bad = [];
$n = 0;
if (is_array($cipher)) {
    foreach (($cipher['steps_detail'] ?? []) as $i => $s) {
        $row = dbQuery($dst, 'SELECT * FROM ux_cipher_output WHERE step = ?', [$i + 1]);
        $n++;
        if (!$row) {
            $bad[] = 'нет шага ' . ($i + 1);
            continue;
        }
        $row = $row[0];
        foreach (['picked' => 'picked', 'word' => 'picked_word'] as $c => $k) {
            if (!auSame($row[$c], $s[$k] ?? null)) {
                $bad[] = 'шаг ' . ($i + 1) . ': ' . $c . ' ' . auShort($row[$c]) . ' ≠ ' . auShort($s[$k] ?? null);
            }
        }
        if (!auSame($row['logit'], $s['picked_logit'] ?? null) || !auSame($row['pen'], $s['picked_pen'] ?? null)) {
            $bad[] = 'шаг ' . ($i + 1) . ': числа не совпали';
        }
    }
}
$add('Выход ux_cipher_output', !$bad, $n . ' шагов ↔ cipher.json', $bad);

$bad = [];
$n = 0;
if (is_array($cipher)) {
    foreach (($cipher['steps_detail'] ?? []) as $i => $s) {
        $rank = 0;
        foreach (($s['raw_top'] ?? []) as $id => $val) {
            $rank++;
            $n++;
            $row = dbQuery($dst, 'SELECT * FROM ux_cipher_top WHERE step = ? AND rank = ?', [$i + 1, $rank]);
            if (!$row) {
                $bad[] = 'нет шага ' . ($i + 1) . ' места ' . $rank;
                continue;
            }
            $row = $row[0];
            if ((int)$row['token'] !== (int)$id || !auSame($row['logit'], $val)
                || !auSame($row['pen'], $s['pen_top'][$id] ?? $val)
                || (string)$row['word'] !== txDecode([(int)$id], $tt)) {
                $bad[] = 'шаг ' . ($i + 1) . ' место ' . $rank . ' не совпало';
            }
        }
    }
}
$add('Лучшие слова ux_cipher_top', !$bad, $n . ' строк ↔ cipher.json', $bad);

$bad = [];
$n = 0;
if (is_array($cipher)) {
    $names = [
        'длина входа слоя' => 'norm_x_in', 'длина выхода внимания' => 'norm_ao',
        'сходство внимания со входом' => 'cos_ao', 'длина выхода питания' => 'norm_fo',
        'сходство питания с остатком' => 'cos_fo', 'голова' => 'head', 'место головы' => 'head_pos',
        'вес головы' => 'head_weight', 'энтропия головы' => 'head_entropy',
    ];
    foreach (($cipher['layers'] ?? []) as $l) {
        foreach ($names as $name => $key) {
            $n++;
            $row = dbQuery($dst, "SELECT value FROM ux_value WHERE scope = 'слой' AND layer = ? AND name = ?", [(int)$l['layer'], $name]);
            if (!$row || !auSame($row[0]['value'], $l[$key] ?? null)) {
                $bad[] = 'слой ' . $l['layer'] . ' «' . $name . '» не совпал';
            }
        }
    }
    foreach (($cipher['steps_detail'] ?? []) as $i => $s) {
        foreach (['сумма итогового вектора' => 'sum_xf', 'сумма чисел словаря' => 'sum_logits'] as $name => $key) {
            $n++;
            $row = dbQuery($dst, "SELECT value FROM ux_value WHERE scope = 'шаг' AND step = ? AND name = ?", [$i + 1, $name]);
            if (!$row || !auSame($row[0]['value'], $s[$key] ?? null)) {
                $bad[] = 'шаг ' . ($i + 1) . ' «' . $name . '» не совпал';
            }
        }
    }
}
$add('Значения ux_value', !$bad, $n . ' значений ↔ cipher.json', $bad);

// --- 7. числа слов и соседи -------------------------------------------------
$embPart = dbQuery($port, "SELECT db FROM ds_part WHERE name = 'model.embed_tokens'", []);
$emb = $embPart ? dbOpen($portPath . '/' . (string)$embPart[0]['db']) : null;
$info = [];
$bad = [];
$n = 0;
foreach ($dst->query('SELECT token, role, step, rank, sum, norm FROM ux_word ORDER BY token') as $r) {
    $n++;
    $id = (int)$r['token'];
    if (!isset($info[$id])) {
        $w = $emb ? dbQuery($emb, 'SELECT w FROM ds_neuron WHERE part = ? AND idx = ?', ['model.embed_tokens', $id]) : [];
        if (!$w) {
            $info[$id] = null;
        } else {
            $vec = auRow((string)$w[0]['w']);
            $s1 = 0.0;
            $s2 = 0.0;
            foreach ($vec as $v) {
                $s1 += $v;
                $s2 += $v * $v;
            }
            $info[$id] = [$s1, sqrt($s2)];
        }
    }
    if ($info[$id] === null) {
        $bad[] = 'токен ' . $id . ': нет строки вложения';
    } elseif (!auSame($r['sum'], $info[$id][0]) || !auSame($r['norm'], $info[$id][1])) {
        $bad[] = 'токен ' . $id . ': сумма/длина ' . auShort($r['sum']) . '/' . auShort($r['norm'])
            . ' ≠ ' . sprintf('%.6f/%.6f', $info[$id][0], $info[$id][1]);
    }
}
$add('Суммы слов ux_word', !$bad, $n . ' строк пересчитаны по весам', $bad);

$bad = [];
$n = 0;
$picked = (int)($cipher['picked_embedding']['id'] ?? 0);
foreach ($dst->query('SELECT token, rank, near_token, dot FROM ux_word_near ORDER BY token, rank') as $r) {
    $n++;
    $a = $info[(int)$r['token']] ?? null;
    $b = $info[(int)$r['near_token']] ?? null;
    if ($a === null || $b === null) {
        $bad[] = 'нет строки вложения у ' . $r['token'] . ' или ' . $r['near_token'];
        continue;
    }
    $ra = dbQuery($emb, 'SELECT w FROM ds_neuron WHERE part = ? AND idx = ?', ['model.embed_tokens', (int)$r['token']]);
    $rb = dbQuery($emb, 'SELECT w FROM ds_neuron WHERE part = ? AND idx = ?', ['model.embed_tokens', (int)$r['near_token']]);
    $va = auRow((string)$ra[0]['w']);
    $vb = auRow((string)$rb[0]['w']);
    $dot = 0.0;
    $k = min(count($va), count($vb));
    for ($i = 0; $i < $k; $i++) {
        $dot += $va[$i] * $vb[$i];
    }
    if (!auSame($r['dot'], $dot)) {
        $bad[] = 'сосед ' . $r['near_token'] . ': ' . auShort($r['dot']) . ' ≠ ' . sprintf('%.6f', $dot);
    }
}
$add('Соседи ux_word_near', !$bad, $n . ' близостей пересчитаны' . ($picked ? ' (выбран ' . $picked . ')' : ''), $bad);

// --- 8. ссылки --------------------------------------------------------------
$checks = [
    'рёбра → узлы' => 'SELECT COUNT(*) AS n FROM ux_graph_edge e LEFT JOIN ux_graph_node a ON e.from_node = a.id LEFT JOIN ux_graph_node b ON e.to_node = b.id WHERE a.id IS NULL OR b.id IS NULL',
    'связи → узлы' => 'SELECT COUNT(*) AS n FROM ux_binding x LEFT JOIN ux_graph_node n ON x.node = n.id WHERE n.id IS NULL',
    'связи → тензоры' => 'SELECT COUNT(*) AS n FROM ux_binding x LEFT JOIN ux_tensor t ON x.tensor = t.name WHERE t.name IS NULL',
    'узлы → тензоры' => 'SELECT COUNT(*) AS n FROM ux_graph_node n LEFT JOIN ux_tensor t ON n.tensor = t.name WHERE n.tensor IS NOT NULL AND t.name IS NULL',
    'выход → слова' => 'SELECT COUNT(*) AS n FROM ux_cipher_output o LEFT JOIN ux_token t ON o.picked = t.id WHERE t.id IS NULL',
    'лучшие → слова' => 'SELECT COUNT(*) AS n FROM ux_cipher_top o LEFT JOIN ux_token t ON o.token = t.id WHERE t.id IS NULL',
    'слова → кодек' => 'SELECT COUNT(*) AS n FROM ux_word w LEFT JOIN ux_token t ON w.token = t.id WHERE t.id IS NULL',
    'соседи → кодек' => 'SELECT COUNT(*) AS n FROM ux_word_near w LEFT JOIN ux_token a ON w.token = a.id LEFT JOIN ux_token b ON w.near_token = b.id WHERE a.id IS NULL OR b.id IS NULL',
];
$bad = [];
$parts = [];
foreach ($checks as $name => $sql) {
    $n = (int)dbQuery($dst, $sql, [])[0]['n'];
    $parts[] = $name . ': ' . $n;
    if ($n !== 0) {
        $bad[] = $name . ' — ' . $n . ' висячих';
    }
}
$add('Ссылочная целостность', !$bad, implode('; ', $parts), $bad);

// --- 9. поведение -----------------------------------------------------------
$cases = [];
$behavior = [];
if ($behave) {
    require_once 'Rita/var/code/deepseek/qw_model.php';
    require_once $dir . '/logic.php';
    echo "\nзагрузка весов порта…\n";
    $t0 = microtime(true);
    $c = qwCfg($portPath);
    $W = qwLoad($portPath);
    printf("веса загружены за %.1f с\n", microtime(true) - $t0);
    $cases = [
        ['name' => 'Hello', 'ids' => [9707], 'steps' => 0],
        ['name' => '2 + 2 =', 'ids' => [17, 488, 220, 17, 284], 'steps' => 1],
        ['name' => 'endoftext', 'ids' => [151643], 'steps' => 0],
        ['name' => 'The capital of France is', 'ids' => txEncode('The capital of France is', $tt), 'steps' => 3],
        ['name' => 'chat 2+2=?', 'ids' => txEncode(txChat('', '2+2=?'), $tt), 'steps' => 2],
    ];
    foreach ($cases as $case) {
        $ref = qwRun($W, $c, $case['ids'], $case['steps'], '');
        $gen = mgForward($W, $c, $case['ids'], $case['steps'], '', (float)($m['penalty'] ?? 1.1));
        $ok = $ref === $gen;
        $behavior[] = ['name' => $case['name'], 'ids' => $case['ids'], 'steps' => $case['steps'], 'ref' => $ref, 'gen' => $gen, 'ok' => $ok];
        printf("  %-26s шагов %d: qwRun [%s] %s mgForward [%s]  %s\n", $case['name'], $case['steps'], implode(',', $ref), $ok ? '=' : '≠', implode(',', $gen), $ok ? 'совпало' : 'РАСХОЖДЕНИЕ');
    }
    $okAll = !in_array(false, array_column($behavior, 'ok'), true);
    $add('Поведение qwRun ↔ mgForward', $okAll, count($behavior) . ' текстов, слова совпали', $okAll ? [] : ['есть расхождения']);

    $rec = dbQuery($dst, 'SELECT prompt_ids, output_ids, steps FROM ux_cipher_run LIMIT 1', []);
    if ($rec) {
        $recIds = json_decode((string)$rec[0]['prompt_ids'], true);
        $recOut = json_decode((string)$rec[0]['output_ids'], true);
        $ref = qwRun($W, $c, $recIds, (int)$rec[0]['steps'], '');
        $add('Записанный опыт ↔ qwRun', $ref === $recOut, '[' . implode(',', $recOut) . '] ↔ [' . implode(',', $ref) . ']', $ref === $recOut ? [] : ['выход не совпал']);
    }
}

// --- отчёт ------------------------------------------------------------------
$allOk = true;
foreach ($sections as $s) {
    if (!$s['ok']) {
        $allOk = false;
    }
}
$report = [
    'created' => date('c'),
    'model' => (string)$m['name'],
    'source' => $portPath,
    'unpacked' => $dir,
    'ok' => $allOk,
    'sections' => $sections,
    'behavior' => $behavior,
];
file_put_contents($dir . '/check.json', json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

$md = '# Сверка распакованной базы с исходным образцом' . "\n\n";
$md .= 'Модель: **' . $m['name'] . "**; образец: `" . $portPath . "`; распаковка: `" . $dir . "`; дата: " . date('c') . ".\n\n";
$md .= '| Раздел | Итог | Подробности |' . "\n| --- | --- | --- |\n";
foreach ($sections as $s) {
    $md .= '| ' . $s['name'] . ' | ' . ($s['ok'] ? 'да' : '**НЕТ**') . ' | ' . str_replace('|', '\|', (string)$s['detail']) . " |\n";
}
$md .= "\n";
foreach ($sections as $s) {
    if ($s['bad']) {
        $md .= '## ' . $s['name'] . "\n\n";
        foreach ($s['bad'] as $b) {
            $md .= '- ' . $b . "\n";
        }
        $md .= "\n";
    }
}
if ($behavior) {
    $md .= "## Поведение\n\n| Текст | Шагов | qwRun | mgForward | Итог |\n| --- | --- | --- | --- | --- |\n";
    foreach ($behavior as $b) {
        $md .= '| ' . $b['name'] . ' | ' . $b['steps'] . ' | `[' . implode(',', $b['ref']) . ']` | `['
            . implode(',', $b['gen']) . ']` | ' . ($b['ok'] ? 'совпало' : '**расхождение**') . " |\n";
    }
    $md .= "\n";
}
$md .= $allOk ? "**Итог: распаковка совпадает с исходным образцом.**\n" : "**Итог: есть расхождения — см. разделы выше.**\n";
file_put_contents($dir . '/check.md', $md);

echo "\n", $allOk ? 'итог: совпадает с исходным образцом' : 'итог: есть расхождения', "\n";
echo 'отчёт: ', $dir, "/check.md\n";
