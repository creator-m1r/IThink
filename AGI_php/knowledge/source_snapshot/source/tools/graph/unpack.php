<?php
declare(strict_types=1);
/**
 * Распаковка базы модели в SQL и перенос логики в PHP.
 *
 *   php Rita/tools/graph/unpack.php --db=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/graph.sqlite \
 *       [--out=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked] [--cipher=.../cipher.json]
 *
 * Что получается:
 *   model.sql      — переносимый дамп: устройство, кодек слов, граф, слова и значения вывода;
 *   model.sqlite   — тот же дамп, загруженный в SQLite (чтобы читать без sqlite3 CLI);
 *   schema.sql     — только таблицы;
 *   run.php        — логика на PHP: читает SQL, переводит номера в слова, показывает значения и сверяет с qwRun;
 *   README.md      — как этим пользоваться.
 *
 * Матриц в дампе нет. Каждое значение хранится словом и числом: строка словаря — слово, его байты,
 * сумма и длина; выход — слово, его logit и место среди лучших; слой — названные числа (длины, сходства).
 * Сами веса остаются в BF16-хранилище порта; ux_tensor хранит только манифест (имя, форма, байты, происхождение).
 */
$root = dirname(__DIR__, 3);
chdir($root);
ini_set('memory_limit', '12G');
require_once 'Rita/var/code/deepseek/rita_runtime.php';
require_once 'Rita/var/code/deepseek/ds_text.php';

function upFail(string $s): never
{
    fwrite(STDERR, $s . "\n");
    exit(1);
}

function upArgs(array $args): array
{
    $o = [];
    foreach ($args as $a) {
        if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $a, $m)) {
            $o[$m[1]] = $m[2] ?? '1';
        }
    }
    return $o;
}

function upHome(string $p): string
{
    return str_starts_with($p, '~/') ? ((string)getenv('HOME')) . substr($p, 1) : $p;
}

function upQ(?string $s): string
{
    return $s === null ? 'NULL' : "'" . str_replace("'", "''", $s) . "'";
}

function upB(string $s): string
{
    return "X'" . bin2hex($s) . "'";
}

function upVal(mixed $v): string
{
    if ($v === null) {
        return 'NULL';
    }
    if (is_bool($v)) {
        return $v ? '1' : '0';
    }
    if (is_int($v)) {
        return (string)$v;
    }
    if (is_float($v)) {
        return sprintf('%.17g', $v);
    }
    if (is_resource($v)) {
        return upB((string)stream_get_contents($v));
    }
    return upQ((string)$v);
}

/** Пачка строк INSERT: меньше служебного текста и быстрее загрузка. Каждая строка — список значений. */
function upInsert(string $table, array $cols, array $rows): string
{
    if (!$rows) {
        return '';
    }
    $lines = [];
    foreach ($rows as $row) {
        $lines[] = '(' . implode(',', $row) . ')';
    }
    return 'INSERT INTO ' . $table . ' (' . implode(',', $cols) . ") VALUES\n" . implode(",\n", $lines) . ";\n";
}

/** Строка BF16 → числа (тот же разбор, что qwMv/qwLoad). */
function upRow(string $row): array
{
    return array_values(unpack('g*', pack('V*', ...array_map(fn($u) => $u << 16, array_values(unpack('v*', $row))))));
}

$opt = upArgs(array_slice($argv, 1));
$dbPath = (string)($opt['db'] ?? '');
if ($dbPath === '' || !is_file($dbPath)) {
    upFail('нужно --db=<база графа>');
}
$g = dbOpen($dbPath);
$m = dbQuery($g, 'SELECT * FROM mg_model LIMIT 1', []);
if (!$m) {
    upFail('в базе нет mg_model');
}
$m = $m[0];
$source = rtrim((string)$m['source'], '/');
$out = $source . '/out';
if (!is_file($out . '/ds.sqlite')) {
    upFail('нет данных порта: ' . $out . '/ds.sqlite');
}
$dir = rtrim(upHome((string)($opt['out'] ?? (dirname($dbPath) . '/unpacked'))), '/');
if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
    upFail('не создать папку: ' . $dir);
}

$tt = txTables($out);
$port = dbOpen($out . '/ds.sqlite');

$schema = <<<'SQL'
PRAGMA foreign_keys = OFF;

CREATE TABLE IF NOT EXISTS ux_model (
    id INTEGER PRIMARY KEY, name TEXT, slug TEXT, arch TEXT, license TEXT, authors TEXT,
    source TEXT, config TEXT, penalty REAL, created TEXT
);
CREATE TABLE IF NOT EXISTS ux_config (k TEXT PRIMARY KEY, v TEXT);
CREATE TABLE IF NOT EXISTS ux_alphabet (char TEXT PRIMARY KEY, byte INTEGER NOT NULL);
CREATE TABLE IF NOT EXISTS ux_token (
    id INTEGER PRIMARY KEY, piece TEXT, bytes_hex TEXT, text TEXT, is_special INTEGER, len INTEGER
);
CREATE TABLE IF NOT EXISTS ux_merge (rank INTEGER PRIMARY KEY, pair TEXT);
CREATE TABLE IF NOT EXISTS ux_special (id INTEGER PRIMARY KEY, content TEXT, bytes_hex TEXT);
CREATE TABLE IF NOT EXISTS ux_pretok (step INTEGER PRIMARY KEY, pattern TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS ux_chat (
    id INTEGER PRIMARY KEY, name TEXT NOT NULL UNIQUE, value TEXT NOT NULL, source TEXT
);
CREATE TABLE IF NOT EXISTS ux_normalizer (id INTEGER PRIMARY KEY, name TEXT NOT NULL, source TEXT);
CREATE TABLE IF NOT EXISTS ux_tensor (
    name TEXT PRIMARY KEY, part TEXT, layer INTEGER, role TEXT, kind TEXT, dtype TEXT,
    rows INTEGER, cols INTEGER, bytes INTEGER, db TEXT, origin TEXT
);
CREATE TABLE IF NOT EXISTS ux_graph_node (
    id TEXT PRIMARY KEY, seq INTEGER, scope TEXT, layer INTEGER, op TEXT, dst TEXT, src TEXT, src2 TEXT,
    part TEXT, plan_part TEXT, shape TEXT, tensor TEXT, required INTEGER, implemented INTEGER, note TEXT
);
CREATE TABLE IF NOT EXISTS ux_graph_edge (
    id INTEGER PRIMARY KEY, from_node TEXT, to_node TEXT, slot INTEGER, kind TEXT
);
CREATE TABLE IF NOT EXISTS ux_binding (node TEXT, tensor TEXT, role TEXT, PRIMARY KEY (node, tensor, role));
CREATE TABLE IF NOT EXISTS ux_plan (
    seq INTEGER PRIMARY KEY, scope TEXT, op TEXT, dst TEXT, src TEXT, src2 TEXT, part TEXT, shape TEXT, trace_when TEXT
);
CREATE TABLE IF NOT EXISTS ux_trace_plan (
    seq INTEGER PRIMARY KEY, scope TEXT, op TEXT, layer_expr TEXT, dst TEXT, src TEXT, src2 TEXT,
    part TEXT, value_expr TEXT, when_expr TEXT
);
CREATE TABLE IF NOT EXISTS ux_template (op TEXT PRIMARY KEY, php TEXT, note TEXT);
CREATE TABLE IF NOT EXISTS ux_impl (op TEXT, k TEXT, v TEXT, source TEXT, note TEXT, PRIMARY KEY (op, k));
CREATE TABLE IF NOT EXISTS ux_arch (arch TEXT, op TEXT, supported INTEGER, note TEXT, PRIMARY KEY (arch, op));
CREATE TABLE IF NOT EXISTS ux_check (id INTEGER PRIMARY KEY, name TEXT, expected TEXT, actual TEXT, ok INTEGER, note TEXT);
CREATE TABLE IF NOT EXISTS ux_gap (
    id INTEGER PRIMARY KEY, kind TEXT, severity TEXT, node TEXT, tensor TEXT, detail TEXT, suggestion TEXT, resolved INTEGER
);
CREATE TABLE IF NOT EXISTS ux_run (
    id INTEGER PRIMARY KEY, created TEXT, model TEXT, nodes INTEGER, edges INTEGER, plan INTEGER, gaps INTEGER,
    program TEXT, sha256 TEXT, verified INTEGER, reference TEXT, generated TEXT, note TEXT
);
CREATE TABLE IF NOT EXISTS ux_cipher_run (
    id INTEGER PRIMARY KEY, created TEXT, model TEXT, prompt_ids TEXT, prompt_text TEXT,
    output_ids TEXT, output_text TEXT, steps INTEGER, penalty REAL, seconds_load REAL, seconds_run REAL
);
CREATE TABLE IF NOT EXISTS ux_cipher_output (
    step INTEGER PRIMARY KEY, pos INTEGER, picked INTEGER, word TEXT, logit REAL, pen REAL
);
CREATE TABLE IF NOT EXISTS ux_cipher_top (
    step INTEGER, rank INTEGER, token INTEGER, word TEXT, logit REAL, pen REAL, PRIMARY KEY (step, rank)
);
CREATE TABLE IF NOT EXISTS ux_word (
    token INTEGER NOT NULL, role TEXT NOT NULL, step INTEGER NOT NULL, rank INTEGER NOT NULL,
    word TEXT, logit REAL, pen REAL, sum REAL, norm REAL,
    PRIMARY KEY (token, role, step, rank)
);
CREATE TABLE IF NOT EXISTS ux_word_near (
    token INTEGER NOT NULL, rank INTEGER NOT NULL, near_token INTEGER NOT NULL,
    near_word TEXT, dot REAL, PRIMARY KEY (token, rank)
);
CREATE TABLE IF NOT EXISTS ux_value (
    id INTEGER PRIMARY KEY, scope TEXT NOT NULL, step INTEGER, layer INTEGER,
    name TEXT NOT NULL, value REAL, token INTEGER, word TEXT, note TEXT
);
SQL;

file_put_contents($dir . '/schema.sql', $schema);
$fh = fopen($dir . '/model.sql', 'wb');
if (!$fh) {
    upFail('не открыть model.sql');
}
fwrite($fh, $schema . "\nBEGIN;\n");

// --- паспорт и настройки ---------------------------------------------------
fwrite($fh, upInsert('ux_model', ['id', 'name', 'slug', 'arch', 'license', 'authors', 'source', 'config', 'penalty', 'created'], [[
    '1', upQ((string)$m['name']), upQ((string)$m['slug']), upQ((string)$m['arch']),
    upQ((string)$m['license']), upQ((string)$m['authors']), upQ($source),
    upQ((string)$m['config']), upVal((float)$m['penalty']), upQ((string)$m['created']),
]]));
$cfgRows = [];
foreach (dbQuery($port, 'SELECT k, v FROM ds_config ORDER BY k', []) as $r) {
    $cfgRows[] = [upQ((string)$r['k']), upQ((string)$r['v'])];
    if (count($cfgRows) >= 200) {
        fwrite($fh, upInsert('ux_config', ['k', 'v'], $cfgRows));
        $cfgRows = [];
    }
}
fwrite($fh, upInsert('ux_config', ['k', 'v'], $cfgRows));

// --- азбука byte-level: символ ↔ байт -------------------------------------
$alpha = [];
foreach ($tt['unbytes'] as $ch => $b) {
    $alpha[] = [upQ((string)$ch), (string)(int)$b];
}
fwrite($fh, upInsert('ux_alphabet', ['char', 'byte'], $alpha));

// --- кодек слов: номер → кусок → байты → текст ----------------------------
$rows = [];
$nTokens = 0;
foreach (dbQuery($port, 'SELECT id, token FROM ds_vocab ORDER BY id', []) as $r) {
    $id = (int)$r['id'];
    $piece = (string)$r['token'];
    $bytes = '';
    foreach (mb_str_split($piece) as $ch) {
        $bytes .= chr($tt['unbytes'][$ch] ?? 0);
    }
    $text = (mb_check_encoding($bytes, 'UTF-8') && !str_contains($bytes, "\0")) ? $bytes : null;
    $special = isset($tt['special'][$piece]) ? 1 : 0;
    $rows[] = [(string)$id, upQ($piece), upQ(bin2hex($bytes)), upQ($text), (string)$special, (string)strlen($bytes)];
    $nTokens++;
    if (count($rows) >= 400) {
        fwrite($fh, upInsert('ux_token', ['id', 'piece', 'bytes_hex', 'text', 'is_special', 'len'], $rows));
        $rows = [];
    }
}
fwrite($fh, upInsert('ux_token', ['id', 'piece', 'bytes_hex', 'text', 'is_special', 'len'], $rows));

$rows = [];
foreach (dbQuery($port, 'SELECT rank, pair FROM ds_merge ORDER BY rank', []) as $r) {
    $rows[] = [(string)(int)$r['rank'], upQ((string)$r['pair'])];
    if (count($rows) >= 400) {
        fwrite($fh, upInsert('ux_merge', ['rank', 'pair'], $rows));
        $rows = [];
    }
}
fwrite($fh, upInsert('ux_merge', ['rank', 'pair'], $rows));

$rows = [];
foreach (dbQuery($port, 'SELECT id, content FROM ds_special ORDER BY id', []) as $r) {
    $rows[] = [(string)(int)$r['id'], upQ((string)$r['content']), upQ(bin2hex((string)$r['content']))];
}
fwrite($fh, upInsert('ux_special', ['id', 'content', 'bytes_hex'], $rows));

// --- правила разбиения текста ---------------------------------------------
$rows = [];
foreach (dbQuery($port, 'SELECT step, pattern FROM ds_pretok ORDER BY step', []) as $r) {
    $rows[] = [(string)(int)$r['step'], upQ((string)$r['pattern'])];
}
fwrite($fh, upInsert('ux_pretok', ['step', 'pattern'], $rows));

// --- правила разговора Qwen2.5 (ChatML) из tokenizer_config.json ----------
$chatRows = [];
$tcPath = $source . '/raw/tokenizer_config.json';
if (is_file($tcPath)) {
    $tc = json_decode((string)file_get_contents($tcPath), true);
    $tpl = is_array($tc) ? (string)($tc['chat_template'] ?? '') : '';
    if (str_contains($tpl, '<|im_start|>') && str_contains($tpl, '<|im_end|>')) {
        $note = 'tokenizer_config.json#chat_template';
        $chatRows = [
            ['1', upQ('turn_start'), upQ('<|im_start|>'), upQ($note)],
            ['2', upQ('role_sep'), upQ("\n"), upQ($note)],
            ['3', upQ('turn_end'), upQ("<|im_end|>\n"), upQ($note)],
            ['4', upQ('role_system'), upQ('system'), upQ($note)],
            ['5', upQ('role_user'), upQ('user'), upQ($note)],
            ['6', upQ('role_assistant'), upQ('assistant'), upQ($note)],
            ['7', upQ('system_default'), upQ('You are Qwen, created by Alibaba Cloud. You are a helpful assistant.'), upQ($note)],
        ];
    }
}
fwrite($fh, upInsert('ux_chat', ['id', 'name', 'value', 'source'], $chatRows));

// --- нормализация текста из tokenizer.json --------------------------------
$normRows = [];
$tjPath = $source . '/raw/tokenizer.json';
if (is_file($tjPath)) {
    $tj = json_decode((string)file_get_contents($tjPath), true);
    $nt = is_array($tj) ? (string)($tj['normalizer']['type'] ?? '') : '';
    if ($nt !== '') {
        $normRows[] = ['1', upQ($nt), upQ('tokenizer.json#normalizer')];
    }
}
fwrite($fh, upInsert('ux_normalizer', ['id', 'name', 'source'], $normRows));

// --- манифест тензоров -----------------------------------------------------
$rows = [];
foreach (dbQuery($g, 'SELECT name, part, layer, role, kind, dtype, rows, cols, bytes, db, origin FROM mg_tensor ORDER BY name', []) as $r) {
    $rows[] = [
        upQ((string)$r['name']), upQ((string)$r['part']), (string)(int)$r['layer'], upQ((string)$r['role']),
        upQ((string)$r['kind']), upQ((string)$r['dtype']), (string)(int)$r['rows'], (string)(int)$r['cols'],
        (string)(int)$r['bytes'], upQ($r['db'] === null ? null : (string)$r['db']), upQ((string)$r['origin']),
    ];
}
fwrite($fh, upInsert('ux_tensor', ['name', 'part', 'layer', 'role', 'kind', 'dtype', 'rows', 'cols', 'bytes', 'db', 'origin'], $rows));

// --- граф: узлы, рёбра, связи, программа, проверки --------------------------
$graphTables = [
    'ux_graph_node' => ['mg_node', ['id', 'seq', 'scope', 'layer', 'op', 'dst', 'src', 'src2', 'part', 'plan_part', 'shape', 'tensor', 'required', 'implemented', 'note']],
    'ux_graph_edge' => ['mg_edge', ['id', 'from_node', 'to_node', 'slot', 'kind']],
    'ux_binding' => ['mg_binding', ['node', 'tensor', 'role']],
    'ux_plan' => ['mg_plan', ['seq', 'scope', 'op', 'dst', 'src', 'src2', 'part', 'shape', 'trace_when']],
    'ux_trace_plan' => ['mg_trace_plan', ['seq', 'scope', 'op', 'layer_expr', 'dst', 'src', 'src2', 'part', 'value_expr', 'when_expr']],
    'ux_template' => ['mg_template', ['op', 'php', 'note']],
    'ux_impl' => ['mg_impl', ['op', 'k', 'v', 'source', 'note']],
    'ux_arch' => ['mg_arch', ['arch', 'op', 'supported', 'note']],
    'ux_check' => ['mg_check', ['id', 'name', 'expected', 'actual', 'ok', 'note']],
    'ux_gap' => ['mg_gap', ['id', 'kind', 'severity', 'node', 'tensor', 'detail', 'suggestion', 'resolved']],
    'ux_run' => ['mg_run', ['id', 'created', 'model', 'nodes', 'edges', 'plan', 'gaps', 'program', 'sha256', 'verified', 'reference', 'generated', 'note']],
];
foreach ($graphTables as $target => [$table, $cols]) {
    $rows = [];
    foreach (dbQuery($g, 'SELECT ' . implode(',', $cols) . ' FROM ' . $table, []) as $r) {
        $vals = [];
        foreach ($cols as $c) {
            $vals[] = upVal($r[$c]);
        }
        $rows[] = $vals;
        if (count($rows) >= 300) {
            fwrite($fh, upInsert($target, $cols, $rows));
            $rows = [];
        }
    }
    fwrite($fh, upInsert($target, $cols, $rows));
}

// --- значения вывода из cipher.json ---------------------------------------
$cipherPath = (string)($opt['cipher'] ?? (dirname($dbPath) . '/cipher.json'));
$cipher = null;
if (is_file($cipherPath)) {
    $cipher = json_decode((string)file_get_contents($cipherPath), true);
}
if (is_array($cipher)) {
    $run = [[
        '1', upQ((string)($cipher['created'] ?? '')), upQ((string)($cipher['model'] ?? $m['name'])),
        upQ(json_encode($cipher['prompt_ids'] ?? [], JSON_UNESCAPED_UNICODE)),
        upQ((string)($cipher['prompt_text'] ?? '')),
        upQ(json_encode($cipher['output_ids'] ?? [], JSON_UNESCAPED_UNICODE)),
        upQ((string)($cipher['output_text'] ?? '')),
        (string)(int)($cipher['steps'] ?? 0), upVal((float)($cipher['penalty'] ?? 1.1)),
        upVal((float)($cipher['seconds']['load'] ?? 0)), upVal((float)($cipher['seconds']['run'] ?? 0)),
    ]];
    fwrite($fh, upInsert('ux_cipher_run', ['id', 'created', 'model', 'prompt_ids', 'prompt_text', 'output_ids', 'output_text', 'steps', 'penalty', 'seconds_load', 'seconds_run'], $run));
    $outRows = [];
    $topRows = [];
    foreach (($cipher['steps_detail'] ?? []) as $n => $s) {
        $outRows[] = [
            (string)($n + 1), (string)(int)($s['pos'] ?? 0), (string)(int)$s['picked'],
            upQ((string)($s['picked_word'] ?? '')), upVal((float)($s['picked_logit'] ?? 0)), upVal((float)($s['picked_pen'] ?? 0)),
        ];
        $rank = 0;
        foreach (($s['raw_top'] ?? []) as $id => $val) {
            $rank++;
            $topRows[] = [
                (string)($n + 1), (string)$rank, (string)(int)$id,
                upQ(txDecode([(int)$id], $tt)), upVal((float)$val), upVal((float)($s['pen_top'][$id] ?? $val)),
            ];
        }
    }
    fwrite($fh, upInsert('ux_cipher_output', ['step', 'pos', 'picked', 'word', 'logit', 'pen'], $outRows));
    fwrite($fh, upInsert('ux_cipher_top', ['step', 'rank', 'token', 'word', 'logit', 'pen'], $topRows));

    // Каждое значение — слово и число: имя, слово, к которому относится, и пояснение.
    $promptIds = $cipher['prompt_ids'] ?? [];
    $lastId = $promptIds ? (int)$promptIds[count($promptIds) - 1] : 0;
    $lastWord = $lastId > 0 ? txDecode([$lastId], $tt) : null;
    $valRows = [];
    foreach (($cipher['steps_detail'] ?? []) as $n => $s) {
        $id = (int)$s['picked'];
        $w = (string)($s['picked_word'] ?? '');
        $valRows[] = [
            'NULL', upQ('шаг'), (string)($n + 1), 'NULL',
            upQ('сумма итогового вектора'), upVal((float)($s['sum_xf'] ?? 0)),
            (string)$id, upQ($w), upQ('вектор, из которого выбирается слово'),
        ];
        $valRows[] = [
            'NULL', upQ('шаг'), (string)($n + 1), 'NULL',
            upQ('сумма чисел словаря'), upVal((float)($s['sum_logits'] ?? 0)),
            (string)$id, upQ($w), upQ('сложение всех logit — общий вес ответа'),
        ];
    }
    foreach (($cipher['layers'] ?? []) as $r) {
        $l = (string)(int)$r['layer'];
        $add = function (string $name, float $value, string $note) use (&$valRows, $l, $lastId, $lastWord): void {
            $valRows[] = [
                'NULL', upQ('слой'), 'NULL', $l, upQ($name), upVal($value),
                (string)$lastId, upQ($lastWord), upQ($note),
            ];
        };
        $add('длина входа слоя', (float)$r['norm_x_in'], 'насколько велик вектор до слоя');
        $add('длина выхода внимания', (float)$r['norm_ao'], 'сколько слой добавил вниманием');
        $add('сходство внимания со входом', (float)$r['cos_ao'], 'похож ли добавок на сам вектор');
        $add('длина выхода питания', (float)$r['norm_fo'], 'сколько слой добавил питанием');
        $add('сходство питания с остатком', (float)$r['cos_fo'], 'похож ли добавок на остаток');
        $add('голова', (float)$r['head'], 'голова с наибольшим весом');
        $add('место головы', (float)$r['head_pos'], 'на какое место смотрит эта голова');
        $add('вес головы', (float)$r['head_weight'], 'доля внимания на этом месте');
        $add('энтропия головы', (float)$r['head_entropy'], 'разброс внимания по местам');
    }
    fwrite($fh, upInsert('ux_value', ['id', 'scope', 'step', 'layer', 'name', 'value', 'token', 'word', 'note'], $valRows));

    // Слова опыта: слово, его байты, сумма и длина — без самих векторов.
    $need = [];
    foreach (($cipher['prompt_ids'] ?? []) as $x) {
        $need[(int)$x] = 1;
    }
    foreach (($cipher['output_ids'] ?? []) as $x) {
        $need[(int)$x] = 1;
    }
    foreach (($cipher['steps_detail'] ?? []) as $s) {
        $need[(int)($s['picked'] ?? 0)] = 1;
        foreach (array_keys($s['raw_top'] ?? []) as $x) {
            $need[(int)$x] = 1;
        }
    }
    $pk = (int)($cipher['picked_embedding']['id'] ?? 0);
    if ($pk > 0) {
        $need[$pk] = 1;
    }
    $info = [];
    $emb = dbOpen($out . '/db/model.sqlite');
    foreach (array_keys($need) as $id) {
        if ($id <= 0) {
            continue;
        }
        $w = txDecode([$id], $tt);
        $sum = null;
        $norm = null;
        $r = dbQuery($emb, 'SELECT w FROM ds_neuron WHERE part = ? AND idx = ?', ['model.embed_tokens', $id]);
        if ($r) {
            $vec = upRow((string)$r[0]['w']);
            $s1 = 0.0;
            $s2 = 0.0;
            foreach ($vec as $v) {
                $s1 += $v;
                $s2 += $v * $v;
            }
            $sum = $s1;
            $norm = sqrt($s2);
        }
        $info[$id] = [$w, $sum, $norm];
    }
    $wordRows = [];
    foreach (($cipher['prompt_ids'] ?? []) as $i => $x) {
        $id = (int)$x;
        $wordRows[] = [
            (string)$id, upQ('вход'), '0', (string)$i,
            upQ($info[$id][0]), 'NULL', 'NULL',
            upVal($info[$id][1]), upVal($info[$id][2]),
        ];
    }
    foreach (($cipher['steps_detail'] ?? []) as $n => $s) {
        $id = (int)$s['picked'];
        $wordRows[] = [
            (string)$id, upQ('выход'), (string)($n + 1), '0',
            upQ($info[$id][0]),
            upVal((float)($s['picked_logit'] ?? 0)), upVal((float)($s['picked_pen'] ?? 0)),
            upVal($info[$id][1]), upVal($info[$id][2]),
        ];
        $rank = 0;
        foreach (($s['raw_top'] ?? []) as $tid => $val) {
            $rank++;
            $tid = (int)$tid;
            $wordRows[] = [
                (string)$tid, upQ('лучший'), (string)($n + 1), (string)$rank,
                upQ($info[$tid][0]),
                upVal((float)$val), upVal((float)($s['pen_top'][$tid] ?? $val)),
                upVal($info[$tid][1]), upVal($info[$tid][2]),
            ];
        }
    }
    fwrite($fh, upInsert('ux_word', ['token', 'role', 'step', 'rank', 'word', 'logit', 'pen', 'sum', 'norm'], $wordRows));

    // Соседи выбранного слова: слово и число близости, без вектора.
    $nearRows = [];
    foreach (($cipher['picked_embedding']['nearest'] ?? []) as $tid => $dot) {
        $tid = (int)$tid;
        $nearRows[] = [
            (string)$pk, (string)(count($nearRows) + 1), (string)$tid,
            upQ(txDecode([$tid], $tt)), upVal((float)$dot),
        ];
    }
    fwrite($fh, upInsert('ux_word_near', ['token', 'rank', 'near_token', 'near_word', 'dot'], $nearRows));
}
fwrite($fh, "COMMIT;\n");
fclose($fh);

// Готовим model.sqlite тем же дампом: run.php читает его без sqlite3 CLI.
$sqlitePath = $dir . '/model.sqlite';
@unlink($sqlitePath);
$mem = new PDO('sqlite:' . $sqlitePath);
$mem->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$mem->exec((string)file_get_contents($dir . '/model.sql'));
$mem = null;

$runPhp = <<<'PHP'
<?php
declare(strict_types=1);
/**
 * Логика на PHP: читает SQL-дамп модели и переводит номера в слова и значения.
 *   php run.php                 — вход, выход, лучшие слова с числами, значения слоёв
 *   php run.php --text="..."    — текст → номера токенов (слой правил tokenize.php)
 *   php run.php --chat="..."    — вопрос в ChatML Qwen и его токены
 *   php run.php --token=19      — слово, байты, сумма и длина, где встречается
 *   php run.php --word=4        — то же по самому слову
 *   php run.php --check         — сверка записанного выхода с живым qwRun
 */
$dir = __DIR__;
ini_set('memory_limit', '12G');
$db = new PDO('sqlite:' . $dir . '/model.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$opt = [];
foreach (array_slice($argv, 1) as $a) {
    if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $a, $m)) {
        $opt[$m[1]] = $m[2] ?? '1';
    }
}
$model = $db->query('SELECT * FROM ux_model LIMIT 1')->fetch();
$run = $db->query('SELECT * FROM ux_cipher_run LIMIT 1')->fetch();
if (!$model || !$run) {
    fwrite(STDERR, "в дампе нет ux_model/ux_cipher_run\n");
    exit(1);
}
function showToken(PDO $db, int $id): void
{
    $st = $db->prepare('SELECT * FROM ux_token WHERE id = ?');
    $st->execute([$id]);
    $r = $st->fetch();
    if (!$r) {
        fwrite(STDERR, "нет токена $id\n");
        return;
    }
    echo 'токен ', $id, "\n";
    echo '  кусок: ', json_encode($r['piece'], JSON_UNESCAPED_UNICODE), "\n";
    echo '  слово: ', $r['text'] === null ? '(не текст)' : json_encode($r['text'], JSON_UNESCAPED_UNICODE), "\n";
    echo '  байты: ', $r['bytes_hex'], "\n";
    $st = $db->prepare('SELECT * FROM ux_word WHERE token = ? ORDER BY step, role, rank');
    $st->execute([$id]);
    foreach ($st->fetchAll() as $x) {
        echo '  ', $x['role'], ' шаг ', $x['step'], ' место ', $x['rank'],
            ': logit ', sprintf('%.6f', (float)$x['logit']), ', со штрафом ', sprintf('%.6f', (float)$x['pen']),
            ', сумма ', sprintf('%.6f', (float)$x['sum']), ', длина ', sprintf('%.6f', (float)$x['norm']), "\n";
    }
    $st = $db->prepare('SELECT * FROM ux_word_near WHERE token = ? ORDER BY rank');
    $st->execute([$id]);
    foreach ($st->fetchAll() as $n) {
        echo '  сосед ', $n['rank'], ': ', $n['near_token'], ' ', json_encode($n['near_word'], JSON_UNESCAPED_UNICODE),
            ' близость ', sprintf('%.6f', (float)$n['dot']), "\n";
    }
}
if (isset($opt['token'])) {
    showToken($db, (int)$opt['token']);
    exit(0);
}
if (isset($opt['word'])) {
    $st = $db->prepare('SELECT id FROM ux_token WHERE text = ? ORDER BY id LIMIT 1');
    $st->execute([(string)$opt['word']]);
    $r = $st->fetch();
    if (!$r) {
        fwrite(STDERR, 'нет слова ' . json_encode((string)$opt['word'], JSON_UNESCAPED_UNICODE) . "\n");
        exit(1);
    }
    showToken($db, (int)$r['id']);
    exit(0);
}
if (isset($opt['text']) || isset($opt['chat'])) {
    require_once __DIR__ . '/tokenize.php';
    $tr = tkLoad($db);
    $text = isset($opt['chat'])
        ? tkChat((string)($opt['system'] ?? ''), (string)$opt['chat'], $tr)
        : (string)$opt['text'];
    $ids = tkEncode($text, $tr);
    echo 'текст: ', json_encode($text, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE), "\n";
    echo 'номера (', count($ids), '): ', implode(',', $ids), "\n";
    foreach (tkTokens($ids, $tr) as $t) {
        $word = $t['text'] === null ? '<' . $t['bytes_hex'] . '>' : json_encode($t['text'], JSON_UNESCAPED_UNICODE);
        printf("  %6d  %-14s  байты %s  текст %s\n", $t['id'], json_encode($t['piece'], JSON_UNESCAPED_UNICODE), $t['bytes_hex'], $word);
    }
    echo 'обратно: ', json_encode(tkDecode($ids, $tr), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE), "\n";
    exit(0);
}
echo 'модель: ', $model['name'], ' (', $model['arch'], ', ', $model['license'], ")\n";
echo 'вход: ', $run['prompt_ids'], ' → ', json_encode($run['prompt_text'], JSON_UNESCAPED_UNICODE), "\n";
echo 'выход: ', $run['output_ids'], ' → ', json_encode($run['output_text'], JSON_UNESCAPED_UNICODE), "\n\n";
foreach ($db->query('SELECT * FROM ux_cipher_output ORDER BY step') as $o) {
    echo 'шаг ', $o['step'], ': выбрано ', $o['picked'], ' ', json_encode($o['word'], JSON_UNESCAPED_UNICODE),
        ' (logit ', sprintf('%.6f', (float)$o['logit']), ', со штрафом ', sprintf('%.6f', (float)$o['pen']), ")\n";
    $st = $db->prepare('SELECT * FROM ux_cipher_top WHERE step = ? ORDER BY rank');
    $st->execute([$o['step']]);
    foreach ($st->fetchAll() as $t) {
        echo '  ', $t['rank'], '. ', $t['token'], ' ', str_pad(json_encode($t['word'], JSON_UNESCAPED_UNICODE), 12),
            ' logit ', sprintf('%.6f', (float)$t['logit']), ' / ', sprintf('%.6f', (float)$t['pen']), "\n";
    }
    echo "\n";
}
echo "значения шага:\n";
foreach ($db->query("SELECT * FROM ux_value WHERE scope = 'шаг' ORDER BY step, id") as $v) {
    echo '  шаг ', $v['step'], ': ', $v['name'], ' = ', sprintf('%.6f', (float)$v['value']),
        ' (', $v['note'], ")\n";
}
echo "значения слоёв:\n";
$cur = null;
foreach ($db->query("SELECT * FROM ux_value WHERE scope = 'слой' ORDER BY layer, id") as $v) {
    if ($cur !== $v['layer']) {
        $cur = $v['layer'];
        echo '  слой ', $cur, "\n";
    }
    echo '    ', $v['name'], ' = ', sprintf('%.6f', (float)$v['value']), ' (', $v['note'], ")\n";
}
if (isset($opt['check'])) {
    $code = dirname(__DIR__, 4) . '/var/code/deepseek';
    require_once $code . '/qw_model.php';
    $out = rtrim((string)$model['source'], '/') . '/out';
    $c = qwCfg($out);
    $W = qwLoad($out);
    $ids = json_decode((string)$run['prompt_ids'], true);
    $ref = qwRun($W, $c, $ids, (int)$run['steps'], '');
    $recorded = json_decode((string)$run['output_ids'], true);
    echo "\nсверка с qwRun: ", $ref === $recorded ? 'совпало' : 'РАСХОЖДЕНИЕ', ' [', implode(',', $ref), "]\n";
    if (is_file($dir . '/logic.php')) {
        require_once $dir . '/logic.php';
        $gen = mgForward($W, $c, $ids, (int)$run['steps'], '', (float)$run['penalty']);
        echo 'сверка с программой графа: ', $gen === $recorded ? 'совпало' : 'РАСХОЖДЕНИЕ', ' [', implode(',', $gen), "]\n";
    }
}
PHP;
file_put_contents($dir . '/run.php', $runPhp);

// Логика прохода — сгенерированная программа графа, если она уже выпущена рядом с базой.
$logicSrc = dirname($dbPath) . '/program.php';
if (is_file($logicSrc)) {
    copy($logicSrc, $dir . '/logic.php');
}

// Слой правил токенизации: тот же файл, что и инструмент; рядом с дампом он читает model.sqlite.
$tokSrc = __DIR__ . '/tokenizer.php';
if (is_file($tokSrc)) {
    copy($tokSrc, $dir . '/tokenize.php');
}

$readme = "# Распакованная база модели\n\n";
$readme .= "Данные — в SQL, логика — в PHP. Получено из `" . $dbPath . "`.\n\n";
$readme .= "| Файл | Что |\n| --- | --- |\n";
$readme .= "| `model.sql` | дамп: паспорт, кодек слов, азбука, слияния, манифест тензоров, граф, слова и значения вывода |\n";
$readme .= "| `model.sqlite` | тот же дамп, загруженный в SQLite |\n";
$readme .= "| `schema.sql` | только таблицы |\n";
$readme .= "| `run.php` | логика: SQL → слова и числа, `--text`, `--chat`, `--token=19`, `--word=4`, `--check` |\n";
$readme .= "| `logic.php` | программа прохода `mgForward`, собранная из графа (копия `program.php`) |\n";
$readme .= "| `tokenize.php` | слой правил: любой текст → те же номера токенов; `--text`, `--file`, `--chat`, `--batch`, `--tree`, `--rules`, `--check` |\n\n";
$readme .= "```bash\nphp run.php\nphp run.php --text=\"2 + 2 =\"\nphp run.php --chat=\"2+2=?\"\nphp run.php --token=19\nphp run.php --word=4\nphp run.php --check\nphp tokenize.php --text=\"2 + 2 =\"\nphp tokenize.php --chat=\"2+2=?\"\nphp tokenize.php --tree=Hello\nphp tokenize.php --rules\nphp tokenize.php --check\n```\n\n";
$readme .= "Матриц в дампе нет. Слово хранится как номер, кусок, байты и текст (`ux_token`); значение слова —\n";
$readme .= "как сумма и длина (`ux_word`); выход — слово, logit и место среди лучших (`ux_cipher_output`,\n";
$readme .= "`ux_cipher_top`); слой — названные числа с пояснением (`ux_value`). В дампе " . $nTokens . " токенов\n";
$readme .= "и " . count($tt['rank']) . " слияний. Полные веса остаются в BF16-хранилище порта: `ux_tensor` хранит\n";
$readme .= "манифест (имя, форма, байты, происхождение), а `run.php --check` поднимает их через `qw_model.php`\n";
$readme .= "и сверяет записанный выход с `qwRun` и с программой графа `logic.php`.\n\n";
$readme .= "Правила токенизации лежат в SQL: `ux_normalizer` (NFC), `ux_alphabet` (256 байт ↔ знаков), `ux_pretok` (границы),\n";
$readme .= "`ux_merge` (слияния с рангами), `ux_token` (кусок ↔ номер), `ux_special`, `ux_chat` (ChatML).\n";
$readme .= "`tokenize.php` читает их и превращает любой текст в те же номера, что у модели; `--rules` выводит\n";
$readme .= "доказательства (замыкание словаря, ранги, азбуку), `--check` сверяет с `tokenizer.json` и `txEncode`,\n";
$readme .= "`--batch` разбирает много текстов за одно чтение базы. NFC требует расширение PHP `intl`: без него слой\n";
$readme .= "отказывается работать, а не пропускает нормализацию молча. Независимая проверка — оракул на Node\n";
$readme .= "`Rita/tools/graph/tokenizer-oracle.mjs`, он читает только `tokenizer.json`.\n";
file_put_contents($dir . '/README.md', $readme);

printf("распаковано: %s\n", $dir);
printf("токенов: %d; слияний: %d; тензоров: %d\n", $nTokens, count($tt['rank']), (int)dbQuery($g, 'SELECT COUNT(*) AS n FROM mg_tensor', [])[0]['n']);
printf("model.sql: %.1f МБ; model.sqlite: %.1f МБ\n", filesize($dir . '/model.sql') / 1048576, filesize($dir . '/model.sqlite') / 1048576);
