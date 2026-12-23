<?php
declare(strict_types=1);
/**
 * Структурная декомпиляция открытой модели в два слоя: данные (SQL) и программа (PHP).
 *
 *   php Rita/tools/graph/graph.php build  --model=~/mir-models/qwen--qwen2.5-0.5b-instruct [--force]
 *   php Rita/tools/graph/graph.php emit   --db=Rita/var/graph/<имя>/graph.sqlite
 *   php Rita/tools/graph/graph.php report --db=Rita/var/graph/<имя>/graph.sqlite
 *   php Rita/tools/graph/graph.php verify --db=Rita/var/graph/<имя>/graph.sqlite [--ids=151643] [--steps=0]
 *   php Rita/tools/graph/graph.php all    --model=...          build + emit + report
 *
 * Что делает build:
 *  1. читает config.json и заголовки safetensors (или уже разложенную базу порта out/ds.sqlite);
 *  2. строит граф вычислений: узлы (EMBED, RMS, MV, MVB, ROPE, KV, ATTN, ADD, GATE, PICK) и рёбра;
 *  3. сворачивает 24 одинаковых слоя в один блок программы, как qwFold;
 *  4. сравнивает устройство модели с тем, что умеет qw_model.php, и пишет пробелы в mg_gap.
 *
 * Что делает emit: собирает PHP-программу из mg_plan и шаблонов templates.php, без правки qw_model.php.
 * verify: гоняет эталон qwRun и сгенерированную программу на одних числах, сверяет слова и весь листинг.
 *
 * Ничего вне Rita/var/graph не пишется; база порта и файлы Риты не меняются.
 */
$root = dirname(__DIR__, 3);
chdir($root);
ini_set('memory_limit', '12G');
require_once 'Rita/var/code/deepseek/rita_runtime.php';

const MG_CONTROL = ['LOOP', 'CACHE', 'MASK', 'GUARD', 'STOP'];

function mgFail(string $s): never
{
    fwrite(STDERR, $s . "\n");
    exit(1);
}

function mgArgs(array $args): array
{
    $o = ['_cmd' => 'help'];
    $pos = [];
    foreach ($args as $a) {
        if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $a, $m)) {
            $o[$m[1]] = $m[2] ?? '1';
        } else {
            $pos[] = $a;
        }
    }
    if ($pos) {
        $o['_cmd'] = (string)array_shift($pos);
    }
    if ($pos) {
        $o['_rest'] = $pos;
    }
    return $o;
}

function mgHome(string $p): string
{
    if (str_starts_with($p, '~/')) {
        return ((string)getenv('HOME')) . substr($p, 1);
    }
    return $p;
}

function mgSlug(string $s): string
{
    $s = strtolower($s);
    $s = str_replace(['/', '\\'], '--', $s);
    $s = preg_replace('/[^a-z0-9._-]+/', '-', $s) ?? $s;
    return trim($s, '-.') ?: 'model';
}

function mgModel(array $opt): array
{
    $dir = rtrim(mgHome((string)($opt['model'] ?? '')), '/');
    if ($dir === '' || !is_dir($dir)) {
        mgFail('нет папки модели: --model=<папка>');
    }
    $port = [];
    if (is_file($dir . '/port.json')) {
        $j = json_decode((string)file_get_contents($dir . '/port.json'), true);
        if (is_array($j)) {
            $port = $j;
        }
    }
    $slug = (string)($opt['name'] ?? ($port['repo'] ?? basename($dir)));
    return [$dir, $port, mgSlug($slug)];
}

function mgSchema(PDO $db): void
{
    $db->exec((string)file_get_contents(__DIR__ . '/schema.sql'));
}

function mgTemplates(): array
{
    $t = require __DIR__ . '/templates.php';
    if (!is_array($t) || !isset($t['__head'], $t['__tail'])) {
        mgFail('templates.php: нет __head/__tail');
    }
    return $t;
}

function mgContract(): array
{
    $c = require __DIR__ . '/contract.php';
    if (!is_array($c) || !isset($c['arch'], $c['impl'])) {
        mgFail('contract.php: нет arch/impl');
    }
    return $c;
}

function mgSeed(PDO $db, array $templates, array $contract): void
{
    $db->beginTransaction();
    foreach ($templates as $op => $php) {
        dbExec($db, 'REPLACE INTO mg_template (op, php, note) VALUES (?, ?, ?)', [(string)$op, (string)$php, '']);
    }
    foreach ($contract['arch'] as $arch => $ops) {
        foreach ($ops as $row) {
            dbExec($db, 'REPLACE INTO mg_arch (arch, op, supported, note) VALUES (?, ?, ?, ?)', [(string)$arch, (string)$row[0], (int)$row[1], (string)$row[2]]);
        }
    }
    foreach ($contract['impl'] as $row) {
        dbExec($db, 'REPLACE INTO mg_impl (op, k, v, source, note) VALUES (?, ?, ?, ?, ?)', [(string)$row[0], (string)$row[1], (string)$row[2], (string)$row[3], (string)$row[4]]);
    }
    $db->commit();
}

function mgDtypeBytes(string $dtype): int
{
    return match (strtoupper($dtype)) {
        'F64', 'I64', 'U64' => 8,
        'F32', 'I32', 'U32' => 4,
        'F16', 'BF16', 'I16', 'U16' => 2,
        'I8', 'U8', 'BOOL', 'F8_E4M3', 'F8_E5M2', 'FP8' => 1,
        default => 1,
    };
}

function mgLayerOf(string $name): int
{
    return preg_match('/\.layers\.(\d+)\./', $name, $m) ? (int)$m[1] : -1;
}

function mgTensorRole(string $name): string
{
    $base = preg_replace('/\.(weight|bias)$/', '', $name) ?? $name;
    $p = explode('.', $base);
    return (string)end($p);
}

function mgTensorKind(string $name): string
{
    if (str_ends_with($name, '.bias')) {
        return 'bias';
    }
    if (str_contains($name, 'norm')) {
        return 'norm';
    }
    return 'weight';
}

function mgTensorPart(string $name, string $role): string
{
    $linear = ['q_proj', 'k_proj', 'v_proj', 'o_proj', 'gate_proj', 'up_proj', 'down_proj', 'lm_head', 'embed_tokens'];
    if (str_ends_with($name, '.weight') && in_array($role, $linear, true)) {
        return substr($name, 0, -7);
    }
    return $name;
}

function mgScanSafe(string $file): array
{
    $out = [];
    $f = @fopen($file, 'rb');
    if (!$f) {
        return $out;
    }
    $b = fread($f, 8);
    if (strlen((string)$b) !== 8) {
        fclose($f);
        return $out;
    }
    $n = (int)(unpack('P', (string)$b)[1] ?? 0);
    if ($n <= 0 || $n > 200000000) {
        fclose($f);
        return $out;
    }
    $json = fread($f, $n);
    fclose($f);
    $h = json_decode((string)$json, true);
    if (!is_array($h)) {
        return $out;
    }
    foreach ($h as $name => $t) {
        if ($name === '__metadata__' || !is_array($t)) {
            continue;
        }
        $shape = is_array($t['shape'] ?? null) ? $t['shape'] : [];
        $dtype = (string)($t['dtype'] ?? '');
        $rows = 0;
        $cols = 0;
        if (count($shape) >= 2) {
            $rows = (int)$shape[0];
            $cols = (int)$shape[1];
        } elseif (count($shape) === 1) {
            $cols = (int)$shape[0];
        }
        $count = 1;
        foreach ($shape as $s) {
            $count *= (int)$s;
        }
        $role = mgTensorRole((string)$name);
        $out[(string)$name] = [
            'name' => (string)$name,
            'part' => mgTensorPart((string)$name, $role),
            'layer' => mgLayerOf((string)$name),
            'role' => $role,
            'kind' => mgTensorKind((string)$name),
            'dtype' => $dtype,
            'rows' => $rows,
            'cols' => $cols,
            'bytes' => $count * mgDtypeBytes($dtype),
            'db' => null,
            'origin' => 'safetensors:' . basename($file),
        ];
    }
    return $out;
}

function mgScanPort(string $dsPath): array
{
    $out = [];
    $d = dbOpen($dsPath);
    $links = [];
    foreach (dbQuery($d, 'SELECT parent, role, child FROM ds_link', []) as $r) {
        $links[(string)$r['child']] = $r;
    }
    foreach (dbQuery($d, 'SELECT name, layer, kind, dtype, neurons, inputs, bytes, db FROM ds_part', []) as $r) {
        $raw = (string)$r['name'];
        $kind = (string)$r['kind'];
        $name = $raw;
        if ($kind === 'weight' && !str_ends_with($name, '.weight')) {
            $name .= '.weight';
        }
        $role = isset($links[$raw]) ? (string)$links[$raw]['role'] : mgTensorRole($name);
        $out[$name] = [
            'name' => $name,
            'part' => $raw,
            'layer' => (int)$r['layer'],
            'role' => $role,
            'kind' => $kind,
            'dtype' => (string)$r['dtype'],
            'rows' => (int)$r['neurons'],
            'cols' => (int)$r['inputs'],
            'bytes' => (int)$r['bytes'],
            'db' => (string)$r['db'],
            'origin' => 'ds_part',
        ];
    }
    return $out;
}

function mgTensors(string $dir, string $raw): array
{
    $all = [];
    foreach (glob($raw . '/*.safetensors') ?: [] as $f) {
        $all += mgScanSafe($f);
    }
    if ($all) {
        return $all;
    }
    $ds = $dir . '/out/ds.sqlite';
    if (is_file($ds)) {
        return mgScanPort($ds);
    }
    return [];
}

function mgConfig(array $raw, array $port): array
{
    $h = (int)($raw['hidden_size'] ?? 0);
    $nl = (int)($raw['num_hidden_layers'] ?? 0);
    $nh = (int)($raw['num_attention_heads'] ?? 0);
    $nkv = (int)($raw['num_key_value_heads'] ?? $nh);
    $inter = (int)($raw['intermediate_size'] ?? 0);
    $vocab = (int)($raw['vocab_size'] ?? 0);
    $hd = (int)($raw['head_dim'] ?? ($nh > 0 ? intdiv($h, $nh) : 0));
    if ($h <= 0 || $nl <= 0 || $nh <= 0 || $inter <= 0) {
        mgFail('config.json: нет hidden_size / num_hidden_layers / num_attention_heads / intermediate_size');
    }
    return [
        'arch' => (string)($raw['model_type'] ?? 'unknown'),
        'hidden' => $h,
        'layers' => $nl,
        'heads' => $nh,
        'kv_heads' => $nkv,
        'intermediate' => $inter,
        'vocab' => $vocab,
        'head_dim' => $hd,
        'eps' => (float)($raw['rms_norm_eps'] ?? 1e-6),
        'theta' => (float)($raw['rope_theta'] ?? 10000.0),
        'max_pos' => (int)($raw['max_position_embeddings'] ?? 0),
        'tie' => (bool)($raw['tie_word_embeddings'] ?? false),
        'act' => (string)($raw['hidden_act'] ?? 'silu'),
        'sliding' => (int)($raw['sliding_window'] ?? 0),
        'use_sliding' => (bool)($raw['use_sliding_window'] ?? false),
        'dtype' => (string)($raw['torch_dtype'] ?? ''),
        'rope_scaling' => $raw['rope_scaling'] ?? null,
        'eos' => $raw['eos_token_id'] ?? [],
        'bos' => $raw['bos_token_id'] ?? null,
        'penalty' => (float)($port['penalty'] ?? 1.1),
    ];
}

function mgRowsCols(array $tensors, string $name): ?array
{
    if (!isset($tensors[$name])) {
        return null;
    }
    return [(int)$tensors[$name]['rows'], (int)$tensors[$name]['cols']];
}

function mgGraph(array $c, array $tensors, array $port, array $templates, array $contract): array
{
    $nodes = [];
    $edges = [];
    $bindings = [];
    $checks = [];
    $gaps = [];
    $plan = [];
    $trace = [];
    $seq = 0;

    $node = function (string $id, string $scope, int $layer, string $op, string $dst, string $src, string $src2, string $part, array $shape, string $note = '') use (&$nodes, &$seq): void {
        $nodes[] = [
            'id' => $id, 'seq' => ++$seq, 'scope' => $scope, 'layer' => $layer, 'op' => $op,
            'dst' => $dst, 'src' => $src, 'src2' => $src2, 'part' => $part,
            'shape' => json_encode($shape, JSON_UNESCAPED_UNICODE), 'note' => $note,
        ];
    };
    $bind = function (string $nodeId, string $tensor, string $role) use (&$bindings): void {
        $bindings[] = ['node' => $nodeId, 'tensor' => $tensor, 'role' => $role];
    };
    $edge = function (string $from, string $to, int $slot = 0, string $kind = 'data') use (&$edges): void {
        $edges[] = ['from' => $from, 'to' => $to, 'slot' => $slot, 'kind' => $kind];
    };
    $check = function (string $name, string $expected, string $actual, bool $ok, string $note = '', string $severity = 'warning', string $suggestion = '') use (&$checks, &$gaps): void {
        $checks[] = ['name' => $name, 'expected' => $expected, 'actual' => $actual, 'ok' => $ok ? 1 : 0, 'note' => $note];
        if (!$ok) {
            $gaps[] = [
                'kind' => $name, 'severity' => $severity, 'node' => null, 'tensor' => null,
                'detail' => 'ожидалось: ' . $expected . '; есть: ' . $actual . ($note !== '' ? ' (' . $note . ')' : ''),
                'suggestion' => $suggestion,
            ];
        }
    };
    $gap = function (string $kind, string $severity, ?string $node, ?string $tensor, string $detail, string $suggestion = '') use (&$gaps): void {
        $gaps[] = ['kind' => $kind, 'severity' => $severity, 'node' => $node, 'tensor' => $tensor, 'detail' => $detail, 'suggestion' => $suggestion];
    };

    $h = $c['hidden'];
    $nh = $c['heads'];
    $nkv = $c['kv_heads'];
    $hd = $c['head_dim'];
    $inter = $c['intermediate'];
    $vocab = $c['vocab'];
    $nl = $c['layers'];

    // --- до слоёв: вложение -------------------------------------------------
    $node('pre.embed', 'pre', -1, 'EMBED', 'x', 'tok', '', 'model.embed_tokens', [$h], 'вложение токена');
    $bind('pre.embed', 'model.embed_tokens.weight', 'weight');

    $layerNodes = [];
    for ($l = 0; $l < $nl; $l++) {
        $p = 'model.layers.' . $l . '.';
        $prev = $l === 0 ? 'pre.embed' : 'L' . ($l - 1) . '.add2';
        $before = count($nodes);

        $node("L$l.norm1", 'layer', $l, 'RMS', 'h', 'x', '', $p . 'input_layernorm.weight', [$h], 'нормировка входа слоя');
        $bind("L$l.norm1", $p . 'input_layernorm.weight', 'norm');
        $edge($prev, "L$l.norm1", 0, 'data');

        $qPart = $p . 'self_attn.q_proj';
        $qOp = isset($tensors[$qPart . '.bias']) ? 'MVB' : 'MV';
        $node("L$l.q", 'layer', $l, $qOp, 'q', 'h', '', $qPart, [$nh * $hd], 'запрос');
        $bind("L$l.q", $qPart . '.weight', 'weight');
        if ($qOp === 'MVB') {
            $bind("L$l.q", $qPart . '.bias', 'bias');
        }
        $edge("L$l.norm1", "L$l.q", 0, 'data');

        $kPart = $p . 'self_attn.k_proj';
        $kOp = isset($tensors[$kPart . '.bias']) ? 'MVB' : 'MV';
        $node("L$l.k", 'layer', $l, $kOp, 'k', 'h', '', $kPart, [$nkv * $hd], 'ключ');
        $bind("L$l.k", $kPart . '.weight', 'weight');
        if ($kOp === 'MVB') {
            $bind("L$l.k", $kPart . '.bias', 'bias');
        }
        $edge("L$l.norm1", "L$l.k", 0, 'data');

        $vPart = $p . 'self_attn.v_proj';
        $vOp = isset($tensors[$vPart . '.bias']) ? 'MVB' : 'MV';
        $node("L$l.v", 'layer', $l, $vOp, 'v', 'h', '', $vPart, [$nkv * $hd], 'значение');
        $bind("L$l.v", $vPart . '.weight', 'weight');
        if ($vOp === 'MVB') {
            $bind("L$l.v", $vPart . '.bias', 'bias');
        }
        $edge("L$l.norm1", "L$l.v", 0, 'data');

        $node("L$l.rope_q", 'layer', $l, 'ROPE', 'q', 'q', '', '', [$nh * $hd], 'поворот запроса');
        $edge("L$l.q", "L$l.rope_q", 0, 'data');
        $node("L$l.rope_k", 'layer', $l, 'ROPE', 'k', 'k', '', '', [$nkv * $hd], 'поворот ключа');
        $edge("L$l.k", "L$l.rope_k", 0, 'data');

        $node("L$l.kv", 'layer', $l, 'KV', 'cache', 'k', 'v', '', [2, $nkv * $hd], 'память ключей и значений');
        $edge("L$l.rope_k", "L$l.kv", 0, 'data');
        $edge("L$l.v", "L$l.kv", 1, 'data');

        $node("L$l.attn", 'layer', $l, 'ATTN', 'att', 'q', 'cache', '', [$nh * $hd], 'внимание GQA');
        $edge("L$l.rope_q", "L$l.attn", 0, 'data');
        $edge("L$l.kv", "L$l.attn", 1, 'state');
        $edge('ctl.cache', "L$l.attn", 2, 'control');
        $edge('ctl.mask', "L$l.attn", 3, 'control');

        $oPart = $p . 'self_attn.o_proj';
        $node("L$l.o", 'layer', $l, 'MV', 'ao', 'att', '', $oPart, [$h], 'выход внимания');
        $bind("L$l.o", $oPart . '.weight', 'weight');
        $edge("L$l.attn", "L$l.o", 0, 'data');

        $node("L$l.add1", 'layer', $l, 'ADD', 'x', 'x', 'ao', '', [$h], 'остаточная связь внимания');
        $edge($prev, "L$l.add1", 0, 'data');
        $edge("L$l.o", "L$l.add1", 1, 'data');

        $node("L$l.norm2", 'layer', $l, 'RMS', 'h2', 'x', '', $p . 'post_attention_layernorm.weight', [$h], 'нормировка перед нейронами');
        $bind("L$l.norm2", $p . 'post_attention_layernorm.weight', 'norm');
        $edge("L$l.add1", "L$l.norm2", 0, 'data');

        $gPart = $p . 'mlp.gate_proj';
        $node("L$l.gate", 'layer', $l, 'MV', 'g', 'h2', '', $gPart, [$inter], 'ворота');
        $bind("L$l.gate", $gPart . '.weight', 'weight');
        $edge("L$l.norm2", "L$l.gate", 0, 'data');

        $uPart = $p . 'mlp.up_proj';
        $node("L$l.up", 'layer', $l, 'MV', 'u', 'h2', '', $uPart, [$inter], 'подъём');
        $bind("L$l.up", $uPart . '.weight', 'weight');
        $edge("L$l.norm2", "L$l.up", 0, 'data');

        $node("L$l.act", 'layer', $l, 'GATE', 'hm', 'g', 'u', '', [$inter], 'SiLU(g) · u');
        $edge("L$l.gate", "L$l.act", 0, 'data');
        $edge("L$l.up", "L$l.act", 1, 'data');

        $dPart = $p . 'mlp.down_proj';
        $node("L$l.down", 'layer', $l, 'MV', 'fo', 'hm', '', $dPart, [$h], 'спуск');
        $bind("L$l.down", $dPart . '.weight', 'weight');
        $edge("L$l.act", "L$l.down", 0, 'data');

        $node("L$l.add2", 'layer', $l, 'ADD', 'x', 'x', 'fo', '', [$h], 'остаточная связь нейронов');
        $edge("L$l.add1", "L$l.add2", 0, 'data');
        $edge("L$l.down", "L$l.add2", 1, 'data');
        $edge('ctl.loop', "L$l.norm1", 0, 'repeat');

        $layerNodes[$l] = array_slice($nodes, $before);
    }

    // --- после слоёв: norm, голова словаря, выбор --------------------------
    $last = 'L' . ($nl - 1) . '.add2';
    $node('post.norm', 'post', -1, 'RMS', 'xf', 'x', '', 'model.norm.weight', [$h], 'итоговая нормировка');
    $bind('post.norm', 'model.norm.weight', 'norm');
    $edge($last, 'post.norm', 0, 'data');

    $headExists = isset($tensors['lm_head.weight']);
    $headBias = isset($tensors['lm_head.bias']);
    $headOp = $headBias ? 'MVB' : 'MV';
    $node('post.head', 'post', -1, $headOp, 'logits', 'xf', '', 'lm_head', [$vocab], 'голова словаря');
    if ($headExists) {
        $bind('post.head', 'lm_head.weight', 'weight');
        if ($headBias) {
            $bind('post.head', 'lm_head.bias', 'bias');
        }
    } else {
        $bind('post.head', 'model.embed_tokens.weight', 'tied');
    }
    $edge('post.norm', 'post.head', 0, 'data');

    $node('post.pick', 'post', -1, 'PICK', 'tok', 'logits', '', '', [], 'выбор слова');
    $edge('post.head', 'post.pick', 0, 'data');

    // --- управление -------------------------------------------------------
    $node('ctl.loop', 'control', -2, 'LOOP', 'pos', '', '', '', [], 'проход по местам');
    $node('ctl.cache', 'control', -2, 'CACHE', 'kc', '', '', '', [], 'память ключей и значений по слоям');
    $node('ctl.mask', 'control', -2, 'MASK', 'mask', '', '', '', [], 'причинная маска');
    $node('ctl.guard', 'control', -2, 'GUARD', 'max', '', '', '', [], 'предел длины контекста');
    $node('ctl.stop', 'control', -2, 'STOP', 'eos', '', '', '', [], 'остановка по словам конца');
    $edge('ctl.loop', 'pre.embed', 0, 'repeat');
    $edge('ctl.guard', 'ctl.loop', 0, 'control');
    $edge('post.pick', 'ctl.stop', 0, 'control');
    $edge('ctl.stop', 'ctl.loop', 0, 'control');

    // --- свёртка слоёв -----------------------------------------------------
    $signatures = [];
    for ($l = 0; $l < $nl; $l++) {
        $parts = [];
        foreach ($layerNodes[$l] as $n) {
            $part = str_replace('model.layers.' . $l . '.', 'model.layers.{L}.', $n['part']);
            $parts[] = $n['op'] . '|' . $n['dst'] . '|' . $n['src'] . '|' . $n['src2'] . '|' . $part . '|' . $n['shape'];
        }
        $signatures[$l] = implode("\n", $parts);
    }
    $uniq = array_values(array_unique($signatures));
    $foldOk = $nl > 0 && count($uniq) === 1;
    $diffLayers = [];
    if (!$foldOk && $nl > 1) {
        for ($l = 1; $l < $nl; $l++) {
            if ($signatures[$l] !== $signatures[0]) {
                $diffLayers[] = $l;
            }
        }
    }
    $check('fold.layers', 'все слои одинаковы', 'вариантов: ' . count($uniq) . '; отличных: ' . count($diffLayers), $foldOk, '', 'blocker', 'слои различаются: ' . implode(',', array_slice($diffLayers, 0, 8)));

    // --- план: pre, один блок слоя, post -----------------------------------
    $planSeq = 0;
    $push = function (string $scope, array $n, string $when, bool $folded) use (&$plan, &$planSeq): void {
        $part = $folded ? str_replace('model.layers.0.', 'model.layers.{L}.', (string)$n['part']) : (string)$n['part'];
        $plan[] = [
            'seq' => ++$planSeq, 'scope' => $scope, 'op' => (string)$n['op'],
            'dst' => (string)$n['dst'], 'src' => (string)$n['src'], 'src2' => (string)$n['src2'],
            'part' => $part, 'shape' => (string)$n['shape'], 'trace_when' => $when,
        ];
    };
    foreach ($nodes as $n) {
        if ($n['scope'] === 'pre') {
            $push('pre', $n, '$pos === 0', false);
        }
    }
    if ($nl > 0) {
        foreach ($layerNodes[0] as $n) {
            $push('layer', $n, '$pos === 0', true);
        }
    }
    foreach ($nodes as $n) {
        if ($n['scope'] === 'post') {
            $push('post', $n, '$pos === count($prompt) - 1', false);
        }
    }

    // --- листинг: те же числа, что qwRun, в том же порядке ----------------
    $traceSeq = 0;
    $pushTrace = function (string $scope, string $op, string $layerExpr, string $dst, string $src, string $src2, string $part, string $value, string $when) use (&$trace, &$traceSeq): void {
        $trace[] = [
            'seq' => ++$traceSeq, 'scope' => $scope, 'op' => $op, 'layer_expr' => $layerExpr,
            'dst' => $dst, 'src' => $src, 'src2' => $src2, 'part' => $part,
            'value_expr' => $value, 'when_expr' => $when,
        ];
    };
    $pushTrace('pre', 'EMBED', '-1', 'x', 'tok', '', 'model.embed_tokens', 'qwSum($x)', '$pos === 0');
    if ($nl > 0) {
        $lp = 'model.layers.{L}.';
        $qn = $layerNodes[0][1];
        $kn = $layerNodes[0][2];
        $vn = $layerNodes[0][3];
        $pushTrace('layer', 'RMS', '$l', 'h', 'x', '', $lp . 'input_layernorm.weight', 'qwSum($h)', '$pos === 0');
        $pushTrace('layer', (string)$qn['op'], '$l', 'q', 'h', '', $lp . 'self_attn.q_proj', 'qwSum($q)', '$pos === 0');
        $pushTrace('layer', (string)$kn['op'], '$l', 'k', 'h', '', $lp . 'self_attn.k_proj', 'qwSum($k)', '$pos === 0');
        $pushTrace('layer', (string)$vn['op'], '$l', 'v', 'h', '', $lp . 'self_attn.v_proj', 'qwSum($v)', '$pos === 0');
        $pushTrace('layer', 'ROPE', '$l', 'q', 'q', '', '', 'qwSum($q)', '$pos === 0');
        $pushTrace('layer', 'ROPE', '$l', 'k', 'k', '', '', 'qwSum($k)', '$pos === 0');
        $pushTrace('layer', 'KV', '$l', 'cache', 'k', 'v', '', '0.0', '$pos === 0');
        $pushTrace('layer', 'ATTN', '$l', 'att', 'q', 'cache', '', 'qwSum($att)', '$pos === 0');
        $pushTrace('layer', 'MV', '$l', 'ao', 'att', '', $lp . 'self_attn.o_proj', 'qwSum($ao)', '$pos === 0');
        $pushTrace('layer', 'ADD', '$l', 'x', 'x', 'ao', '', '0.0', '$pos === 0');
        $pushTrace('layer', 'RMS', '$l', 'h2', 'x', '', $lp . 'post_attention_layernorm.weight', 'qwSum($h2)', '$pos === 0');
        $pushTrace('layer', 'MV', '$l', 'g', 'h2', '', $lp . 'mlp.gate_proj', 'qwSum($g)', '$pos === 0');
        $pushTrace('layer', 'MV', '$l', 'u', 'h2', '', $lp . 'mlp.up_proj', 'qwSum($u)', '$pos === 0');
        $pushTrace('layer', 'GATE', '$l', 'hm', 'g', 'u', '', 'qwSum($hm)', '$pos === 0');
        $pushTrace('layer', 'MV', '$l', 'fo', 'hm', '', $lp . 'mlp.down_proj', 'qwSum($fo)', '$pos === 0');
        $pushTrace('layer', 'ADD', '$l', 'x', 'x', 'fo', '', 'qwSum($x)', '$pos === 0');
    }
    $pushTrace('post', 'RMS', '-1', 'xf', 'x', '', 'model.norm.weight', 'qwSum($xf)', '$pos === count($prompt) - 1');
    $pushTrace('post', 'MV', '-1', 'logits', 'xf', '', 'lm_head', 'qwSum($logits)', '$pos === count($prompt) - 1');
    $pushTrace('post', 'PICK', '-1', 'tok', 'logits', '', '', '0.0', '$pos === count($prompt) - 1');

    // --- проверки ---------------------------------------------------------
    $check('config.heads', 'hidden_size делится на num_attention_heads', $h . ' % ' . $nh . ' = ' . ($h % $nh), $nh > 0 && $h % $nh === 0, '', 'blocker');
    $check('config.kv', 'num_attention_heads делится на num_key_value_heads', $nh . ' % ' . $nkv . ' = ' . ($nkv > 0 ? $nh % $nkv : -1), $nkv > 0 && $nh % $nkv === 0, '', 'blocker');
    $derived = $nh > 0 ? intdiv($h, $nh) : 0;
    $explicitHd = (int)($c['head_dim'] ?? 0);
    $check('impl.head_dim', 'head_dim = hidden_size / heads', 'head_dim=' . $hd . ', hidden/heads=' . $derived, $hd === $derived, $explicitHd > 0 && $explicitHd !== $derived ? 'явный head_dim в настройках' : '', 'warning', 'сгенерированная программа читает head_dim, qwRun — только hidden/heads');
    $check('config.layers', 'номера слоёв 0..N-1', 'слоёв: ' . $nl, $nl > 0, '', 'blocker');

    $shapeCheck = function (string $label, array $items, int $er, int $ec, string $severity = 'blocker') use (&$check, $tensors): void {
        $bad = [];
        $seen = 0;
        foreach ($items as $name) {
            $rc = mgRowsCols($tensors, $name);
            if ($rc === null) {
                $bad[] = $name . ' (нет)';
                continue;
            }
            $seen++;
            if (($er >= 0 && $rc[0] !== $er) || ($ec >= 0 && $rc[1] !== $ec)) {
                $bad[] = $name . ' ' . $rc[0] . '×' . $rc[1];
            }
        }
        $actual = 'проверено ' . $seen . ', ошибок ' . count($bad) . (count($bad) ? ': ' . implode('; ', array_slice($bad, 0, 4)) : '');
        $check($label, ($er < 0 ? 'любая' : (string)$er) . '×' . $ec, $actual, count($bad) === 0, '', $severity, 'проверить форму тензора в исходном файле');
    };

    $qNames = [];
    $kNames = [];
    $vNames = [];
    $oNames = [];
    $gateNames = [];
    $upNames = [];
    $downNames = [];
    $normNames = [];
    for ($l = 0; $l < $nl; $l++) {
        $p = 'model.layers.' . $l . '.';
        $qNames[] = $p . 'self_attn.q_proj.weight';
        $kNames[] = $p . 'self_attn.k_proj.weight';
        $vNames[] = $p . 'self_attn.v_proj.weight';
        $oNames[] = $p . 'self_attn.o_proj.weight';
        $gateNames[] = $p . 'mlp.gate_proj.weight';
        $upNames[] = $p . 'mlp.up_proj.weight';
        $downNames[] = $p . 'mlp.down_proj.weight';
        $normNames[] = $p . 'input_layernorm.weight';
        $normNames[] = $p . 'post_attention_layernorm.weight';
    }
    $normNames[] = 'model.norm.weight';
    $shapeCheck('tensor.q', $qNames, $nh * $hd, $h);
    $shapeCheck('tensor.k', $kNames, $nkv * $hd, $h);
    $shapeCheck('tensor.v', $vNames, $nkv * $hd, $h);
    $shapeCheck('tensor.o', $oNames, $h, $nh * $hd);
    $shapeCheck('tensor.gate', $gateNames, $inter, $h);
    $shapeCheck('tensor.up', $upNames, $inter, $h);
    $shapeCheck('tensor.down', $downNames, $h, $inter);
    $shapeCheck('tensor.norm', $normNames, -1, $h);
    $shapeCheck('tensor.embed', ['model.embed_tokens.weight'], $vocab, $h);
    if ($headExists) {
        $shapeCheck('tensor.head', ['lm_head.weight'], $vocab, $h);
    } else {
        $check('tensor.head', 'lm_head или общая голова', $c['tie'] ? 'tie_word_embeddings=true, голова = embed_tokens' : 'lm_head отсутствует и tie=false', $c['tie'], '', $c['tie'] ? 'warning' : 'blocker', 'добавить lm_head или включить tie_word_embeddings');
    }

    $claimed = [];
    foreach ($bindings as $b) {
        $claimed[$b['tensor']] = ($claimed[$b['tensor']] ?? 0) + 1;
    }
    $missing = [];
    foreach (array_keys($claimed) as $name) {
        if (!isset($tensors[$name])) {
            $missing[] = $name;
        }
    }
    $unused = [];
    foreach (array_keys($tensors) as $name) {
        if (!isset($claimed[$name])) {
            $unused[] = $name;
        }
    }
    $check('tensor.coverage', 'каждый тензор связан с узлом', 'связано ' . count($claimed) . ', без узла ' . count($unused) . ', нет в данных ' . count($missing), !$unused && !$missing, '', $missing ? 'blocker' : 'warning', 'связать или убрать лишние тензоры');
    if ($unused) {
        $gap('unused_tensor', 'warning', null, null, 'без узла: ' . implode(', ', array_slice($unused, 0, 12)) . (count($unused) > 12 ? ' … (всего ' . count($unused) . ')' : ''), 'добавить узел или убрать тензор');
    }
    if ($missing) {
        $gap('missing_tensor', 'blocker', null, null, 'нет в данных: ' . implode(', ', array_slice($missing, 0, 12)) . (count($missing) > 12 ? ' … (всего ' . count($missing) . ')' : ''), 'проверить имена и формы тензоров');
    }
    $multi = [];
    foreach ($claimed as $name => $n) {
        if ($n > 1 && $name !== 'model.embed_tokens.weight') {
            $multi[] = $name . '×' . $n;
        }
    }
    $check('tensor.duplicates', 'один тензор — один узел (кроме общей головы)', $multi ? implode('; ', $multi) : 'нет', !$multi, '', 'warning');

    // --- устройство против исполнителя -----------------------------------
    $archOps = $contract['arch'][$c['arch']] ?? [];
    if (!$archOps) {
        $gap('arch_unknown', 'blocker', null, null, 'устройство ' . $c['arch'] . ' не описано в contract.php', 'добавить виды слоёв и шаблоны');
    }
    if (!in_array($c['arch'], ['qwen2', 'llama', 'mistral'], true)) {
        $gap('arch_skeleton', 'blocker', null, null, 'для ' . $c['arch'] . ' построен только плотный скелет; MLA/MoE/FP8 ещё не разобраны', 'дописать узлы и шаблоны в contract.php и templates.php');
    }
    $missingTpl = [];
    foreach ($archOps as $row) {
        [$op, $supported, $note] = [(string)$row[0], (int)$row[1], (string)$row[2]];
        if ($op === 'GUARD') {
            // Сторож длины есть в head-шаблоне; отдельный пробел не нужен — его показывает impl.max_pos.
            continue;
        }
        if (in_array($op, MG_CONTROL, true)) {
            continue;
        }
        if (!isset($templates[$op])) {
            $missingTpl[] = $op;
        }
        if ($supported === 0) {
            $need = ($op === 'SWA' && $c['use_sliding'] && $c['sliding'] > 0);
            $gap('arch_op', $need ? 'blocker' : 'info', null, null, 'вид слоя ' . $op . ': ' . $note, $need ? 'дописать шаблон и узел, иначе сборка запрещена' : 'объявлен как недостающий; для этой модели не требуется');
        }
    }
    $check('arch.templates', 'на каждый вид слоя есть шаблон', $missingTpl ? 'нет: ' . implode(',', $missingTpl) : 'все есть', !$missingTpl, '', 'blocker', 'добавить шаблон в templates.php');

    $eos = $c['eos'];
    $eosList = is_array($eos) ? array_map('intval', $eos) : [(int)$eos];
    sort($eosList);
    $check('impl.eos', 'слова конца из config.json', 'config: ' . implode(',', $eosList) . '; qwRun: 151643,151645', $eosList === [151643, 151645], '', 'warning', 'программа графа читает eos_token_id; qwRun — нет');
    $check('impl.penalty', 'штраф повтора из паспорта модели', 'паспорт: ' . $c['penalty'] . '; qwRun: 1.1', abs($c['penalty'] - 1.1) < 1e-9, '', 'warning', 'программа графа принимает штраф параметром');
    $check('impl.max_pos', 'проверка max_position_embeddings', 'config: ' . $c['max_pos'] . '; qwRun: без проверки', false, '', 'warning', 'в программе графа сторож есть');
    $slidingOn = $c['use_sliding'] && $c['sliding'] > 0;
    $check('impl.sliding', 'скользящее окно, если включено', 'use_sliding_window=' . ($c['use_sliding'] ? 'true' : 'false') . ', sliding_window=' . $c['sliding'] . '; qwRun: нет', !$slidingOn, '', $slidingOn ? 'blocker' : 'warning', 'дописать SWA-шаблон');
    $check('impl.mask', 'причинная маска и маска дополнения', 'qwRun: причинная неявно, дополнения нет', false, '', 'warning', 'для одиночного текста достаточно; для партии нужна маска');
    $check('impl.rope_scaling', 'растяжение поворота', $c['rope_scaling'] === null ? 'в настройках нет' : json_encode($c['rope_scaling'], JSON_UNESCAPED_UNICODE), $c['rope_scaling'] === null, '', $c['rope_scaling'] === null ? 'warning' : 'blocker', 'дописать YARN/linear в шаблон ROPE');
    $check('impl.act', 'SiLU', (string)$c['act'], in_array(strtolower((string)$c['act']), ['silu', 'swish'], true), '', 'blocker', 'GELU не поддержан шаблоном GATE');
    $check('impl.dtype', 'BF16 или F32', (string)$c['dtype'], in_array(strtolower((string)$c['dtype']), ['bfloat16', 'float32', ''], true), '', 'blocker', 'FP16/FP8 требуют отдельного разбора');

    // --- программа --------------------------------------------------------
    $program = dirname((string)($GLOBALS['MG_DB'] ?? 'Rita/var/graph/x')) . '/program.php';
    if (!is_file($program)) {
        $gap('program_missing', 'work', 'program', null, 'PHP-программа ещё не выпущена', 'php Rita/tools/graph/graph.php emit --db=...');
    } else {
        $gap('program_stale', 'work', 'program', null, 'PHP-программа есть, но собрана из прежнего графа', 'повторить emit, чтобы она совпала с новыми данными');
    }

    $implemented = [];
    foreach ($nodes as $n) {
        $op = (string)$n['op'];
        $ok = in_array($op, MG_CONTROL, true) || isset($templates[$op]);
        foreach ($bindings as $b) {
            if ($b['node'] === $n['id'] && !isset($tensors[$b['tensor']])) {
                $ok = false;
            }
        }
        $implemented[$n['id']] = $ok ? 1 : 0;
    }
    foreach ($nodes as &$n) {
        $n['implemented'] = $implemented[$n['id']] ?? 0;
        $n['plan_part'] = $n['scope'] === 'layer' ? str_replace('model.layers.' . $n['layer'] . '.', 'model.layers.{L}.', (string)$n['part']) : (string)$n['part'];
    }
    unset($n);

    return ['nodes' => $nodes, 'edges' => $edges, 'bindings' => $bindings, 'plan' => $plan, 'trace' => $trace, 'checks' => $checks, 'gaps' => $gaps, 'fold' => ['ok' => $foldOk, 'variants' => count($uniq), 'diff' => $diffLayers]];
}

function mgBuild(array $opt): int
{
    [$dir, $port, $slug] = mgModel($opt);
    $raw = is_file($dir . '/raw/config.json') ? $dir . '/raw' : $dir;
    $configPath = $raw . '/config.json';
    if (!is_file($configPath)) {
        mgFail('нет config.json: ' . $configPath);
    }
    $rawConfig = json_decode((string)file_get_contents($configPath), true);
    if (!is_array($rawConfig)) {
        mgFail('config.json не читается');
    }
    $c = mgConfig($rawConfig, $port);
    $tensors = mgTensors($dir, $raw);
    $dbPath = (string)($opt['db'] ?? ('Rita/var/graph/' . $slug . '/graph.sqlite'));
    if (is_file($dbPath) && !isset($opt['force'])) {
        mgFail('база уже есть: ' . $dbPath . ' (--force, чтобы пересобрать)');
    }
    if (!is_dir(dirname($dbPath)) && !mkdir(dirname($dbPath), 0777, true) && !is_dir(dirname($dbPath))) {
        mgFail('не создать папку: ' . dirname($dbPath));
    }
    if (is_file($dbPath)) {
        @unlink($dbPath);
    }
    $templates = mgTemplates();
    $contract = mgContract();
    $db = dbOpen($dbPath);
    mgSchema($db);
    mgSeed($db, $templates, $contract);
    $GLOBALS['MG_DB'] = $dbPath;
    $g = mgGraph($c, $tensors, $port, $templates, $contract);

    $db->beginTransaction();
    dbExec($db, 'REPLACE INTO mg_model (id, name, slug, arch, license, authors, source, config, penalty, created) VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
        (string)($port['repo'] ?? basename($dir)), $slug, $c['arch'],
        (string)($port['license'] ?? ''), (string)($port['authors'] ?? ''),
        $dir, (string)file_get_contents($configPath), $c['penalty'], date('c'),
    ]);
    foreach ($rawConfig as $k => $v) {
        dbExec($db, 'REPLACE INTO mg_config (k, v) VALUES (?, ?)', [(string)$k, json_encode($v, JSON_UNESCAPED_UNICODE)]);
    }
    foreach ($tensors as $t) {
        dbExec($db, 'REPLACE INTO mg_tensor (name, part, layer, role, kind, dtype, rows, cols, bytes, db, origin) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            (string)$t['name'], (string)$t['part'], (int)$t['layer'], (string)$t['role'], (string)$t['kind'],
            (string)$t['dtype'], (int)$t['rows'], (int)$t['cols'], (int)$t['bytes'],
            $t['db'] === null ? null : (string)$t['db'], (string)$t['origin'],
        ]);
    }
    foreach ($g['nodes'] as $n) {
        dbExec($db, 'REPLACE INTO mg_node (id, seq, scope, layer, op, dst, src, src2, part, plan_part, shape, tensor, required, implemented, note) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NULL, 1, ?, ?)', [
            (string)$n['id'], (int)$n['seq'], (string)$n['scope'], (int)$n['layer'], (string)$n['op'],
            (string)$n['dst'], (string)$n['src'], (string)$n['src2'], (string)$n['part'], (string)$n['plan_part'],
            (string)$n['shape'], (int)$n['implemented'], (string)$n['note'],
        ]);
    }
    foreach ($g['bindings'] as $b) {
        dbExec($db, 'REPLACE INTO mg_binding (node, tensor, role) VALUES (?, ?, ?)', [(string)$b['node'], (string)$b['tensor'], (string)$b['role']]);
    }
    foreach ($g['edges'] as $e) {
        dbExec($db, 'INSERT INTO mg_edge (from_node, to_node, slot, kind) VALUES (?, ?, ?, ?)', [(string)$e['from'], (string)$e['to'], (int)$e['slot'], (string)$e['kind']]);
    }
    foreach ($g['plan'] as $p) {
        dbExec($db, 'REPLACE INTO mg_plan (seq, scope, op, dst, src, src2, part, shape, trace_when) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            (int)$p['seq'], (string)$p['scope'], (string)$p['op'], (string)$p['dst'], (string)$p['src'],
            (string)$p['src2'], (string)$p['part'], (string)$p['shape'], (string)$p['trace_when'],
        ]);
    }
    foreach ($g['trace'] as $t) {
        dbExec($db, 'REPLACE INTO mg_trace_plan (seq, scope, op, layer_expr, dst, src, src2, part, value_expr, when_expr) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            (int)$t['seq'], (string)$t['scope'], (string)$t['op'], (string)$t['layer_expr'], (string)$t['dst'],
            (string)$t['src'], (string)$t['src2'], (string)$t['part'], (string)$t['value_expr'], (string)$t['when_expr'],
        ]);
    }
    foreach ($g['checks'] as $ch) {
        dbExec($db, 'INSERT INTO mg_check (name, expected, actual, ok, note) VALUES (?, ?, ?, ?, ?)', [
            (string)$ch['name'], (string)$ch['expected'], (string)$ch['actual'], (int)$ch['ok'], (string)$ch['note'],
        ]);
    }
    foreach ($g['gaps'] as $gp) {
        dbExec($db, 'INSERT INTO mg_gap (kind, severity, node, tensor, detail, suggestion, resolved) VALUES (?, ?, ?, ?, ?, ?, 0)', [
            (string)$gp['kind'], (string)$gp['severity'], $gp['node'], $gp['tensor'], (string)$gp['detail'], (string)$gp['suggestion'],
        ]);
    }
    $db->commit();

    $counts = ['nodes' => count($g['nodes']), 'edges' => count($g['edges']), 'plan' => count($g['plan']), 'gaps' => count($g['gaps'])];
    printf("модель: %s (%s)\n", $port['repo'] ?? basename($dir), $c['arch']);
    printf("тензоров: %d; узлов: %d; рёбер: %d; строк программы: %d; листинг: %d\n", count($tensors), $counts['nodes'], $counts['edges'], $counts['plan'], count($g['trace']));
    printf("слои: одинаковых %d, вариантов %d\n", $g['fold']['ok'] ? $c['layers'] : 0, $g['fold']['variants']);
    $sev = [];
    foreach ($g['gaps'] as $gp) {
        $sev[$gp['severity']] = ($sev[$gp['severity']] ?? 0) + 1;
    }
    printf("пробелы: blocker %d, warning %d, info %d, work %d\n", $sev['blocker'] ?? 0, $sev['warning'] ?? 0, $sev['info'] ?? 0, $sev['work'] ?? 0);
    echo 'база: ', $dbPath, "\n";
    return 0;
}

function mgLoadDb(string $dbPath): array
{
    if (!is_file($dbPath)) {
        mgFail('нет базы графа: ' . $dbPath);
    }
    return [dbOpen($dbPath), $dbPath];
}

function mgEmit(array $opt): int
{
    $dbPath = (string)($opt['db'] ?? '');
    if ($dbPath === '') {
        mgFail('emit: --db=<база графа>');
    }
    [$db, $dbPath] = mgLoadDb($dbPath);
    $model = dbQuery($db, 'SELECT * FROM mg_model LIMIT 1', []);
    if (!$model) {
        mgFail('в базе нет mg_model');
    }
    $m = $model[0];
    $blockers = dbQuery($db, "SELECT kind, node, tensor, detail, suggestion FROM mg_gap WHERE severity = 'blocker' AND resolved = 0 ORDER BY id", []);
    if ($blockers && !isset($opt['force'])) {
        echo "сборка запрещена: есть blocker-пробелы\n";
        foreach ($blockers as $b) {
            $where = (string)$b['node'] !== '' ? ' [' . $b['node'] . ']' : ((string)$b['tensor'] !== '' ? ' [' . $b['tensor'] . ']' : '');
            echo '  - ', $b['kind'], $where, ': ', $b['detail'], ($b['suggestion'] !== '' ? ' → ' . $b['suggestion'] : ''), "\n";
        }
        echo "исправить данные/шаблоны или повторить с --force (не рекомендуется)\n";
        return 1;
    }
    $tpl = [];
    foreach (dbQuery($db, 'SELECT op, php FROM mg_template', []) as $r) {
        $tpl[(string)$r['op']] = (string)$r['php'];
    }
    $need = ['__head', '__layer_open', '__layer_close', '__post_open', '__tail'];
    foreach (dbQuery($db, 'SELECT DISTINCT op FROM mg_plan', []) as $r) {
        $need[] = (string)$r['op'];
    }
    $missing = array_values(array_filter(array_unique($need), fn($op) => !isset($tpl[$op])));
    if ($missing) {
        mgFail('нет шаблонов: ' . implode(', ', $missing));
    }
    $plan = dbQuery($db, 'SELECT * FROM mg_plan ORDER BY seq', []);
    $trace = dbQuery($db, 'SELECT * FROM mg_trace_plan ORDER BY seq', []);
    $byScope = ['pre' => [], 'layer' => [], 'post' => []];
    foreach ($trace as $t) {
        $byScope[(string)$t['scope']][] = $t;
    }
    $codePath = var_export((string)realpath('Rita/var/code/deepseek/qw_model.php'), true);
    $head = strtr($tpl['__head'], [
        '{name}' => (string)$m['name'],
        '{code_path}' => $codePath,
        '{pen}' => (string)(float)$m['penalty'],
    ]);
    $render = function (array $row) use ($tpl): string {
        $scope = (string)$row['scope'];
        $part = (string)$row['part'];
        if ($scope === 'layer') {
            $part = str_replace('{L}', '$l', $part);
        }
        return strtr($tpl[(string)$row['op']], [
            '{dst}' => (string)$row['dst'], '{src}' => (string)$row['src'], '{src2}' => (string)$row['src2'],
            '{part}' => $part, '{layer}' => $scope === 'layer' ? '$l' : '-1', '{when}' => (string)$row['trace_when'],
        ]);
    };
    $renderTrace = function (array $t) use (&$tpl): string {
        $scope = (string)$t['scope'];
        $part = (string)$t['part'];
        if ($scope === 'layer') {
            $part = str_replace('{L}', '$l', $part);
        }
        $when = (string)$t['when_expr'];
        // Часть — в двойных кавычках: {L} уже заменён на $l и должен подставиться при исполнении.
        return "if ({$when}) \$lst[] = ['{$t['op']}', {$t['layer_expr']}, '{$t['dst']}', '{$t['src']}', '{$t['src2']}', \"{$part}\", {$t['value_expr']}];";
    };
    $ind = fn(string $scope): string => $scope === 'layer' || $scope === 'post' ? '            ' : '        ';
    $code = $head . "\n";
    $scope = 'pre';
    foreach ($plan as $row) {
        $sc = (string)$row['scope'];
        if ($sc !== $scope) {
            if ($scope === 'pre') {
                foreach ($byScope['pre'] as $t) {
                    $code .= $ind('pre') . $renderTrace($t) . "\n";
                }
            }
            if ($sc === 'layer') {
                $code .= $tpl['__layer_open'] . "\n";
            }
            if ($sc === 'post') {
                foreach ($byScope['layer'] as $t) {
                    $code .= $ind('layer') . $renderTrace($t) . "\n";
                }
                $code .= $tpl['__layer_close'] . "\n" . $tpl['__post_open'] . "\n";
            }
            $scope = $sc;
        }
        $code .= $ind($sc) . $render($row) . "\n";
    }
    foreach ($byScope['post'] as $t) {
        $code .= $ind('post') . $renderTrace($t) . "\n";
    }
    $code .= $tpl['__tail'] . "\n";
    $program = (string)($opt['program'] ?? (dirname($dbPath) . '/program.php'));
    if (!is_dir(dirname($program)) && !mkdir(dirname($program), 0777, true) && !is_dir(dirname($program))) {
        mgFail('не создать папку: ' . dirname($program));
    }
    file_put_contents($program, $code);
    exec(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($program) . ' 2>&1', $lint, $rc);
    if ($rc !== 0) {
        echo implode("\n", $lint), "\n";
        mgFail('emit: синтаксис сгенерированной программы неверен');
    }
    dbExec($db, "UPDATE mg_gap SET resolved = 1 WHERE kind IN ('program_missing', 'program_stale')", []);
    dbExec($db, 'INSERT INTO mg_run (created, model, nodes, edges, plan, gaps, program, sha256, verified, note) VALUES (?, ?, (SELECT COUNT(*) FROM mg_node), (SELECT COUNT(*) FROM mg_edge), (SELECT COUNT(*) FROM mg_plan), (SELECT COUNT(*) FROM mg_gap), ?, ?, 0, ?)', [
        date('c'), (string)$m['name'], $program, hash_file('sha256', $program), 'emit',
    ]);
    printf("программа: %s (%d строк, sha256 %s…)\n", $program, count(explode("\n", $code)), substr(hash_file('sha256', $program), 0, 12));
    return 0;
}

function mgTraceRows(string $path): array
{
    if (!is_file($path)) {
        return [];
    }
    try {
        $d = dbOpen($path);
        return dbQuery($d, 'SELECT step, layer, op, dst, src, src2, part, sum FROM qw_trace ORDER BY step', []);
    } catch (Throwable) {
        return [];
    }
}

function mgVerify(array $opt): int
{
    $dbPath = (string)($opt['db'] ?? '');
    if ($dbPath === '') {
        mgFail('verify: --db=<база графа>');
    }
    [$db, $dbPath] = mgLoadDb($dbPath);
    $model = dbQuery($db, 'SELECT * FROM mg_model LIMIT 1', []);
    if (!$model) {
        mgFail('в базе нет mg_model');
    }
    $m = $model[0];
    $dir = rtrim((string)$m['source'], '/');
    $out = $dir . '/out';
    if (!is_file($out . '/ds.sqlite')) {
        mgFail('нет данных порта: ' . $out . '/ds.sqlite');
    }
    require_once 'Rita/var/code/deepseek/ds_text.php';
    require_once 'Rita/var/code/deepseek/qw_model.php';
    $program = (string)($opt['program'] ?? (dirname($dbPath) . '/program.php'));
    if (!is_file($program)) {
        mgFail('нет программы: ' . $program . ' (сначала emit)');
    }
    $ids = [];
    if (isset($opt['ids'])) {
        foreach (explode(',', (string)$opt['ids']) as $x) {
            if (trim($x) !== '') {
                $ids[] = (int)trim($x);
            }
        }
    } elseif (isset($opt['text'])) {
        $tt = txTables($out);
        $system = (string)($m['name'] !== '' ? '' : '');
        $ids = txEncode(txChat($system, (string)$opt['text']), $tt);
    }
    if (!$ids) {
        $ids = [151643];
    }
    $steps = (int)($opt['steps'] ?? 0);
    $pen = (float)($opt['penalty'] ?? $m['penalty']);
    $c = qwCfg($out);
    $t0 = microtime(true);
    $W = qwLoad($out);
    $tl = microtime(true) - $t0;
    $runDir = dirname($program);
    $refTrace = $runDir . '/ref-trace.sqlite';
    $genTrace = $runDir . '/gen-trace.sqlite';
    @unlink($refTrace);
    @unlink($genTrace);
    $t0 = microtime(true);
    $a = qwRun($W, $c, $ids, $steps, $refTrace);
    $ta = microtime(true) - $t0;
    require_once $program;
    $t0 = microtime(true);
    $b = mgForward($W, $c, $ids, $steps, $genTrace, $pen);
    $tb = microtime(true) - $t0;
    $ra = mgTraceRows($refTrace);
    $rb = mgTraceRows($genTrace);
    $tokenOk = $a === $b;
    $traceOk = count($ra) === count($rb);
    $maxDiff = 0.0;
    $first = '';
    $n = min(count($ra), count($rb));
    for ($i = 0; $i < $n; $i++) {
        foreach (['step', 'layer', 'op', 'dst', 'src', 'src2', 'part'] as $k) {
            if ((string)$ra[$i][$k] !== (string)$rb[$i][$k]) {
                $traceOk = false;
                if ($first === '') {
                    $first = 'строка ' . ($i + 1) . ': ' . $k . ' ' . $ra[$i][$k] . ' ≠ ' . $rb[$i][$k];
                }
            }
        }
        $d = abs((float)$ra[$i]['sum'] - (float)$rb[$i]['sum']);
        $maxDiff = max($maxDiff, $d);
        if ($d > 1e-9) {
            $traceOk = false;
            if ($first === '') {
                $first = 'строка ' . ($i + 1) . ': сумма ' . $ra[$i]['sum'] . ' ≠ ' . $rb[$i]['sum'];
            }
        }
    }
    $ok = $tokenOk && $traceOk;
    $report = [
        'model' => (string)$m['name'], 'program' => $program, 'ids' => $ids, 'steps' => $steps, 'penalty' => $pen,
        'tokens_equal' => $tokenOk, 'reference_tokens' => $a, 'generated_tokens' => $b,
        'trace_rows_reference' => count($ra), 'trace_rows_generated' => count($rb),
        'trace_equal' => $traceOk, 'max_sum_diff' => $maxDiff, 'first_diff' => $first,
        'seconds_load' => round($tl, 2), 'seconds_reference' => round($ta, 2), 'seconds_generated' => round($tb, 2),
        'ok' => $ok, 'created' => date('c'),
    ];
    file_put_contents($runDir . '/verify.json', json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    dbExec($db, 'INSERT INTO mg_run (created, model, nodes, edges, plan, gaps, program, sha256, verified, reference, generated, note) VALUES (?, ?, (SELECT COUNT(*) FROM mg_node), (SELECT COUNT(*) FROM mg_edge), (SELECT COUNT(*) FROM mg_plan), (SELECT COUNT(*) FROM mg_gap), ?, ?, ?, ?, ?, ?)', [
        date('c'), (string)$m['name'], $program, hash_file('sha256', $program), $ok ? 1 : 0,
        json_encode($a), json_encode($b), 'verify: ' . ($ok ? 'совпало' : 'расхождение'),
    ]);
    printf("модель: %s\nвход: %s, шагов: %d, штраф: %s\n", $m['name'], implode(',', $ids), $steps, $pen);
    printf("эталон qwRun:     [%s]  %.1f с\n", implode(',', $a), $ta);
    printf("программа графа:  [%s]  %.1f с\n", implode(',', $b), $tb);
    printf("слова: %s; листинг: %d и %d строк, %s, max|Δ| = %.3g%s\n",
        $tokenOk ? 'совпали' : 'РАСХОЖДЕНИЕ', count($ra), count($rb), $traceOk ? 'числа совпали' : 'числа расходятся', $maxDiff,
        $first !== '' ? ' (' . $first . ')' : '');
    printf("загрузка знаний: %.1f с; отчёт: %s\n", $tl, $runDir . '/verify.json');
    return $ok ? 0 : 1;
}

function mgNodeLabel(array $n): string
{
    $s = (string)$n['op'];
    if ((string)$n['dst'] !== '') {
        $s .= ' ' . $n['dst'];
    }
    return $s;
}

function mgMermaid(PDO $db, string $file): void
{
    $nodes = [];
    foreach (dbQuery($db, 'SELECT * FROM mg_node', []) as $n) {
        $nodes[(string)$n['id']] = $n;
    }
    $edges = dbQuery($db, 'SELECT * FROM mg_edge ORDER BY id', []);
    $pick = [];
    foreach ($nodes as $id => $n) {
        $scope = (string)$n['scope'];
        $layer = (int)$n['layer'];
        if ($scope !== 'layer' || $layer === 0) {
            $pick[$id] = $n;
        }
    }
    $id = fn(string $s): string => 'n_' . preg_replace('/[^A-Za-z0-9_]/', '_', $s);
    $label = fn(array $n): string => str_replace(['"', "\n"], ['\'', ' '], mgNodeLabel($n));
    $code = "flowchart TD\n";
    $layer = array_filter($pick, fn($n) => (string)$n['scope'] === 'layer');
    if ($layer) {
        $code .= "  subgraph layer[\"Слой, повтор ×N\"]\n    direction TB\n";
        foreach ($layer as $nid => $n) {
            $code .= '    ' . $id((string)$nid) . '["' . $label($n) . "\"]\n";
        }
        $code .= "  end\n";
    }
    foreach ($pick as $nid => $n) {
        if ((string)$n['scope'] === 'layer') {
            continue;
        }
        $code .= '  ' . $id((string)$nid) . '["' . $label($n) . "\"]\n";
    }
    $seen = [];
    foreach ($edges as $e) {
        $from = (string)$e['from_node'];
        $to = (string)$e['to_node'];
        $map = function (string $x) use ($nodes): ?string {
            if (!isset($nodes[$x])) {
                return null;
            }
            $n = $nodes[$x];
            if ((string)$n['scope'] === 'layer' && (int)$n['layer'] !== 0) {
                return preg_replace('/^L\d+\./', 'L0.', $x);
            }
            return $x;
        };
        $f = $map($from);
        $t = $map($to);
        if ($f === null || $t === null || !isset($pick[$f]) || !isset($pick[$t])) {
            continue;
        }
        $key = $f . '>' . $t . '>' . $e['kind'];
        if (isset($seen[$key])) {
            continue;
        }
        $seen[$key] = 1;
        $arrow = (string)$e['kind'] === 'control' || (string)$e['kind'] === 'repeat' || (string)$e['kind'] === 'state' ? ' -.- ' : ' --> ';
        $code .= '  ' . $id($f) . $arrow . $id($t) . "\n";
    }
    file_put_contents($file, $code);
}

function mgReport(array $opt): int
{
    $dbPath = (string)($opt['db'] ?? '');
    if ($dbPath === '') {
        mgFail('report: --db=<база графа>');
    }
    [$db, $dbPath] = mgLoadDb($dbPath);
    $m = dbQuery($db, 'SELECT * FROM mg_model LIMIT 1', []);
    if (!$m) {
        mgFail('в базе нет mg_model');
    }
    $m = $m[0];
    $counts = [
        'tensors' => (int)(dbQuery($db, 'SELECT COUNT(*) AS n FROM mg_tensor', [])[0]['n'] ?? 0),
        'nodes' => (int)(dbQuery($db, 'SELECT COUNT(*) AS n FROM mg_node', [])[0]['n'] ?? 0),
        'edges' => (int)(dbQuery($db, 'SELECT COUNT(*) AS n FROM mg_edge', [])[0]['n'] ?? 0),
        'plan' => (int)(dbQuery($db, 'SELECT COUNT(*) AS n FROM mg_plan', [])[0]['n'] ?? 0),
        'trace' => (int)(dbQuery($db, 'SELECT COUNT(*) AS n FROM mg_trace_plan', [])[0]['n'] ?? 0),
    ];
    $checks = dbQuery($db, 'SELECT * FROM mg_check ORDER BY id', []);
    $gaps = dbQuery($db, 'SELECT * FROM mg_gap WHERE resolved = 0 ORDER BY CASE severity WHEN \'blocker\' THEN 0 WHEN \'work\' THEN 1 WHEN \'warning\' THEN 2 ELSE 3 END, id', []);
    $sev = [];
    foreach ($gaps as $g) {
        $sev[(string)$g['severity']] = ($sev[(string)$g['severity']] ?? 0) + 1;
    }
    $okCount = 0;
    foreach ($checks as $ch) {
        if ((int)$ch['ok'] === 1) {
            $okCount++;
        }
    }
    printf("модель: %s (%s, %s)\n", $m['name'], $m['arch'], $m['license']);
    printf("тензоров: %d; узлов: %d; рёбер: %d; строк программы: %d; листинг: %d\n", $counts['tensors'], $counts['nodes'], $counts['edges'], $counts['plan'], $counts['trace']);
    printf("проверки: %d из %d; пробелы: blocker %d, work %d, warning %d, info %d\n", $okCount, count($checks), $sev['blocker'] ?? 0, $sev['work'] ?? 0, $sev['warning'] ?? 0, $sev['info'] ?? 0);
    echo "проверки:\n";
    foreach ($checks as $ch) {
        printf("  %s %-18s %s%s\n", (int)$ch['ok'] === 1 ? '✓' : '✗', $ch['name'], $ch['actual'], (string)$ch['note'] !== '' ? ' — ' . $ch['note'] : '');
    }
    echo "пробелы:\n";
    foreach ($gaps as $g) {
        printf("  [%s] %s: %s%s\n", $g['severity'], $g['kind'], $g['detail'], (string)$g['suggestion'] !== '' ? ' → ' . $g['suggestion'] : '');
    }
    $mmd = dirname($dbPath) . '/graph.mmd';
    mgMermaid($db, $mmd);
    $md = "# Граф модели " . $m['name'] . "\n\n";
    $md .= "- устройство: " . $m['arch'] . ", лицензия: " . $m['license'] . "\n";
    $md .= "- тензоров: " . $counts['tensors'] . ", узлов: " . $counts['nodes'] . ", рёбер: " . $counts['edges'] . ", строк программы: " . $counts['plan'] . "\n\n";
    $md .= "## Проверки\n\n| Проверка | Ожидалось | Есть | Итог |\n| --- | --- | --- | --- |\n";
    foreach ($checks as $ch) {
        $md .= '| ' . $ch['name'] . ' | ' . str_replace('|', '/', (string)$ch['expected']) . ' | ' . str_replace('|', '/', (string)$ch['actual']) . ' | ' . ((int)$ch['ok'] === 1 ? 'да' : 'нет') . " |\n";
    }
    $md .= "\n## Пробелы\n\n| Важность | Вид | Что | Предложение |\n| --- | --- | --- | --- |\n";
    foreach ($gaps as $g) {
        $md .= '| ' . $g['severity'] . ' | ' . $g['kind'] . ' | ' . str_replace('|', '/', (string)$g['detail']) . ' | ' . str_replace('|', '/', (string)$g['suggestion']) . " |\n";
    }
    $md .= "\n## Программа (свёрнутая)\n\n| Шаг | Область | Вид | Вход | Выход | Часть |\n| --- | --- | --- | --- | --- | --- |\n";
    foreach (dbQuery($db, 'SELECT * FROM mg_plan ORDER BY seq', []) as $p) {
        $md .= '| ' . $p['seq'] . ' | ' . $p['scope'] . ' | ' . $p['op'] . ' | ' . $p['src'] . ($p['src2'] !== '' ? ' + ' . $p['src2'] : '') . ' | ' . $p['dst'] . ' | ' . $p['part'] . " |\n";
    }
    file_put_contents(dirname($dbPath) . '/report.md', $md);
    echo 'схема: ', $mmd, "\nотчёт: ", dirname($dbPath) . '/report.md', "\n";
    return 0;
}

/**
 * Шаги программы в виде, пригодном для сравнения: MVB (нейроны со сдвигом) и MV (без сдвига) — один вид,
 * различие в сдвиге показывается отдельно. Ключ — без сдвига, label — как в графе.
 */
function mgPlanSteps(PDO $db): array
{
    $out = [];
    foreach (dbQuery($db, 'SELECT scope, op, dst, src, src2, part FROM mg_plan ORDER BY seq', []) as $r) {
        $part = (string)$r['part'];
        if ((string)$r['scope'] === 'layer') {
            $part = str_replace('model.layers.{L}.', '', $part);
        }
        $op = (string)$r['op'];
        $bias = $op === 'MVB';
        if ($bias) {
            $op = 'MV';
        }
        $key = $op . ' ' . $r['src'] . ((string)$r['src2'] !== '' ? ' + ' . $r['src2'] : '') . ' → ' . $r['dst'];
        if ($part !== '') {
            $key .= ' @ ' . $part;
        }
        if (!isset($out[$key])) {
            $out[$key] = ['key' => $key, 'label' => $key . ($bias ? ' [сдвиг]' : ''), 'bias' => $bias];
        }
    }
    return $out;
}

function mgArchMap(PDO $db, string $arch): array
{
    $out = [];
    foreach (dbQuery($db, 'SELECT op, supported, note FROM mg_arch WHERE arch = ? ORDER BY op', [$arch]) as $r) {
        $out[(string)$r['op']] = ['supported' => (int)$r['supported'], 'note' => (string)$r['note']];
    }
    return $out;
}

/** Виды слоёв, объявленные устройством, но не построенные в графе (не считая управления). */
function mgMissingOps(PDO $db, string $arch): array
{
    $inPlan = [];
    foreach (dbQuery($db, 'SELECT DISTINCT op FROM mg_plan', []) as $r) {
        $inPlan[(string)$r['op']] = 1;
    }
    if (isset($inPlan['MVB'])) {
        $inPlan['MV'] = 1;
    }
    $out = [];
    foreach (mgArchMap($db, $arch) as $op => $row) {
        if (in_array($op, MG_CONTROL, true) || isset($inPlan[$op])) {
            continue;
        }
        $out[] = $op;
    }
    return $out;
}

function mgCfgMap(PDO $db): array
{
    $keys = ['model_type', 'hidden_size', 'num_hidden_layers', 'num_attention_heads', 'num_key_value_heads',
        'intermediate_size', 'vocab_size', 'tie_word_embeddings', 'hidden_act', 'torch_dtype'];
    $out = [];
    foreach (dbQuery($db, 'SELECT k, v FROM mg_config', []) as $r) {
        $k = (string)$r['k'];
        if (in_array($k, $keys, true)) {
            $out[$k] = json_decode((string)$r['v'], true);
        }
    }
    return $out;
}

function mgCompare(array $opt): int
{
    $aPath = (string)($opt['db'] ?? '');
    $bPath = (string)($opt['db2'] ?? '');
    if ($aPath === '' || $bPath === '') {
        mgFail('compare: --db=<первая база> --db2=<вторая база>');
    }
    [$a, $aPath] = mgLoadDb($aPath);
    [$b] = mgLoadDb($bPath);
    $ma = dbQuery($a, 'SELECT * FROM mg_model LIMIT 1', []);
    $mb = dbQuery($b, 'SELECT * FROM mg_model LIMIT 1', []);
    if (!$ma || !$mb) {
        mgFail('compare: в одной из баз нет mg_model');
    }
    $ma = $ma[0];
    $mb = $mb[0];
    $sa = mgPlanSteps($a);
    $sb = mgPlanSteps($b);
    $onlyA = array_values(array_diff_key($sa, $sb));
    $onlyB = array_values(array_diff_key($sb, $sa));
    $common = array_values(array_intersect_key($sa, $sb));
    $biasDiff = [];
    foreach ($common as $step) {
        $k = $step['key'];
        if ($sa[$k]['bias'] !== $sb[$k]['bias']) {
            $biasDiff[] = $k;
        }
    }
    $aa = mgArchMap($a, (string)$ma['arch']);
    $ab = mgArchMap($b, (string)$mb['arch']);
    $opsOnlyA = array_values(array_diff(array_keys($aa), array_keys($ab)));
    $opsOnlyB = array_values(array_diff(array_keys($ab), array_keys($aa)));
    $missingA = mgMissingOps($a, (string)$ma['arch']);
    $missingB = mgMissingOps($b, (string)$mb['arch']);
    $ca = mgCfgMap($a);
    $cb = mgCfgMap($b);
    $cfgDiff = [];
    foreach (array_unique(array_merge(array_keys($ca), array_keys($cb))) as $k) {
        $va = $ca[$k] ?? null;
        $vb = $cb[$k] ?? null;
        if (json_encode($va) !== json_encode($vb)) {
            $cfgDiff[$k] = ['a' => $va, 'b' => $vb];
        }
    }
    printf("A: %s (%s)\nB: %s (%s)\n", $ma['name'], $ma['arch'], $mb['name'], $mb['arch']);
    printf("шагов программы: A %d, B %d, общих %d, только A %d, только B %d\n", count($sa), count($sb), count($common), count($onlyA), count($onlyB));
    $labels = fn(array $rows): array => array_map(fn(array $r): string => $r['label'], $rows);
    if ($onlyA) {
        echo "только A:\n  ", implode("\n  ", array_slice($labels($onlyA), 0, 20)), "\n";
    }
    if ($onlyB) {
        echo "только B:\n  ", implode("\n  ", array_slice($labels($onlyB), 0, 20)), "\n";
    }
    if ($biasDiff) {
        echo "сдвиг (bias) различается:\n";
        foreach (array_slice($biasDiff, 0, 12) as $k) {
            printf("  %s: A — %s, B — %s\n", $k, $sa[$k]['bias'] ? 'со сдвигом' : 'без сдвига', $sb[$k]['bias'] ? 'со сдвигом' : 'без сдвига');
        }
    }
    if ($opsOnlyA || $opsOnlyB) {
        echo "виды слоёв устройства:\n";
        if ($opsOnlyA) {
            echo '  только A: ', implode(', ', $opsOnlyA), "\n";
        }
        if ($opsOnlyB) {
            echo '  только B: ', implode(', ', $opsOnlyB), "\n";
        }
    }
    if ($missingA || $missingB) {
        echo "недостающие виды слоёв (объявлены устройством, в графе не построены):\n";
        if ($missingA) {
            echo '  A: ', implode(', ', $missingA), "\n";
        }
        if ($missingB) {
            echo '  B: ', implode(', ', $missingB), "\n";
        }
    }
    if ($cfgDiff) {
        echo "настройки различаются:\n";
        foreach ($cfgDiff as $k => $v) {
            printf("  %-24s A=%s B=%s\n", $k, json_encode($v['a'], JSON_UNESCAPED_UNICODE), json_encode($v['b'], JSON_UNESCAPED_UNICODE));
        }
    }
    $report = [
        'a' => ['name' => $ma['name'], 'arch' => $ma['arch'], 'steps' => count($sa)],
        'b' => ['name' => $mb['name'], 'arch' => $mb['arch'], 'steps' => count($sb)],
        'common' => count($common), 'only_a' => $labels($onlyA), 'only_b' => $labels($onlyB),
        'bias_diff' => $biasDiff,
        'ops_only_a' => $opsOnlyA, 'ops_only_b' => $opsOnlyB,
        'missing_a' => $missingA, 'missing_b' => $missingB,
        'config_diff' => $cfgDiff,
    ];
    $out = dirname($aPath) . '/compare.json';
    file_put_contents($out, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    echo 'отчёт: ', $out, "\n";
    return 0;
}

function mgAll(array $opt): int
{
    $rc = mgBuild($opt);
    if ($rc !== 0) {
        return $rc;
    }
    [$dir, $port, $slug] = mgModel($opt);
    $opt['db'] = (string)($opt['db'] ?? ('Rita/var/graph/' . $slug . '/graph.sqlite'));
    $rc = mgEmit($opt);
    if ($rc !== 0) {
        mgReport($opt);
        return $rc;
    }
    return mgReport($opt);
}

$opt = mgArgs(array_slice($argv, 1));
$cmd = (string)($opt['_cmd'] ?? 'help');
try {
    exit(match ($cmd) {
        'build' => mgBuild($opt),
        'emit' => mgEmit($opt),
        'report' => mgReport($opt),
        'verify' => mgVerify($opt),
        'compare' => mgCompare($opt),
        'all' => mgAll($opt),
        default => (static function (): int {
            echo "php Rita/tools/graph/graph.php <build|emit|report|verify|compare|all> [опции]\n";
            echo "  build   --model=<папка модели> [--db=...] [--force]\n";
            echo "  emit    --db=<база графа> [--program=...] [--force]\n";
            echo "  report  --db=<база графа>\n";
            echo "  verify  --db=<база графа> [--ids=151643] [--steps=0] [--penalty=1.1]\n";
            echo "  compare --db=<первая база> --db2=<вторая база>\n";
            echo "  all     --model=<папка модели> [--db=...] [--force]\n";
            return 0;
        })(),
    });
} catch (Throwable $e) {
    fwrite(STDERR, 'ошибка: ' . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n");
    exit(1);
}
