<?php
declare(strict_types=1);
/**
 * Разбор «шифра» базы модели: как номер токена превращается в слово и число.
 *
 *   php Rita/tools/graph/cipher.php --db=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/graph.sqlite \
 *       --text="Hello" [--steps=0] [--top=8] [--check]
 *
 * Что делает:
 *  1. читает кодек: ds_vocab (номер ↔ байты), ds_merge (правила BPE), ds_special;
 *  2. читает веса: ds_part → ds_neuron (строки BF16) / ds_value (нормы и сдвиги);
 *  3. проходит слои тем же порядком, что qwRun/mgForward, и записывает значения узлов;
 *  4. на выходе показывает лучшие слова с числами (logits), выбранное слово и его соседей по вложению;
 *  5. пишет cipher.json и cipher.md рядом с графом.
 *
 * Ничего вне Rita/var/graph не пишет; база порта только читается.
 */
$root = dirname(__DIR__, 3);
chdir($root);
ini_set('memory_limit', '12G');
require_once 'Rita/var/code/deepseek/rita_runtime.php';
require_once 'Rita/var/code/deepseek/ds_text.php';
require_once 'Rita/var/code/deepseek/qw_model.php';

function cpFail(string $s): never
{
    fwrite(STDERR, $s . "\n");
    exit(1);
}

function cpArgs(array $args): array
{
    $o = [];
    foreach ($args as $a) {
        if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $a, $m)) {
            $o[$m[1]] = $m[2] ?? '1';
        }
    }
    return $o;
}

function cpHome(string $p): string
{
    return str_starts_with($p, '~/') ? ((string)getenv('HOME')) . substr($p, 1) : $p;
}

/** Строка BF16 (как в ds_neuron) → числа. Тот же разбор, что qwMv/qwLoad: 16 бит сдвигаются в старшие. */
function cpRow(string $row): array
{
    return array_values(unpack('g*', pack('V*', ...array_map(fn($u) => $u << 16, array_values(unpack('v*', $row))))));
}

function cpNorm(array $v): float
{
    $s = 0.0;
    foreach ($v as $x) {
        $s += $x * $x;
    }
    return sqrt($s);
}

function cpDot(array $a, array $b): float
{
    $s = 0.0;
    $n = min(count($a), count($b));
    for ($i = 0; $i < $n; $i++) {
        $s += $a[$i] * $b[$i];
    }
    return $s;
}

function cpCos(array $a, array $b): float
{
    $na = cpNorm($a);
    $nb = cpNorm($b);
    return $na > 0.0 && $nb > 0.0 ? cpDot($a, $b) / ($na * $nb) : 0.0;
}

/** Лучшие k значений с сохранением номеров (номера — это номера токенов/строк). */
function cpTop(array $v, int $k): array
{
    arsort($v, SORT_NUMERIC);
    return array_slice($v, 0, $k, true);
}

/** Слово токена: байты через byte-level кодек, особые — как есть. */
function cpWord(int $id, array $tt): string
{
    return txDecode([$id], $tt);
}

function cpHex(string $bytes, int $n = 8): string
{
    return bin2hex(substr($bytes, 0, $n));
}

/**
 * Куда смотрит внимание на последнем месте: для каждой головы — место с наибольшим весом,
 * сам вес и энтропия распределения. q — после поворота; kc — ключи после поворота.
 */
function cpHeads(array $q, array $kc, int $nh, int $nkv, int $hd): array
{
    $out = [];
    $n = count($kc);
    for ($h = 0; $h < $nh; $h++) {
        $kh = intdiv($h, intdiv($nh, $nkv));
        $scores = [];
        for ($p = 0; $p < $n; $p++) {
            $s = 0.0;
            for ($i = 0; $i < $hd; $i++) {
                $s += $q[$h * $hd + $i] * $kc[$p][$kh * $hd + $i];
            }
            $scores[] = $s / sqrt((float)$hd);
        }
        $mx = max($scores);
        $ex = [];
        $sum = 0.0;
        foreach ($scores as $s) {
            $e = exp($s - $mx);
            $ex[] = $e;
            $sum += $e;
        }
        $best = 0;
        $bw = 0.0;
        $ent = 0.0;
        for ($p = 0; $p < $n; $p++) {
            $w = $ex[$p] / $sum;
            if ($w > $bw) {
                $bw = $w;
                $best = $p;
            }
            if ($w > 0.0) {
                $ent -= $w * log($w);
            }
        }
        $out[] = ['head' => $h, 'pos' => $best, 'weight' => $bw, 'entropy' => $ent];
    }
    return $out;
}

$opt = cpArgs(array_slice($argv, 1));
$dbPath = (string)($opt['db'] ?? '');
if ($dbPath === '' || !is_file($dbPath)) {
    cpFail('нужно --db=<база графа>');
}
$db = dbOpen($dbPath);
$m = dbQuery($db, 'SELECT * FROM mg_model LIMIT 1', []);
if (!$m) {
    cpFail('в базе нет mg_model');
}
$m = $m[0];
$dir = rtrim((string)$m['source'], '/');
$out = $dir . '/out';
if (!is_file($out . '/ds.sqlite')) {
    cpFail('нет данных порта: ' . $out . '/ds.sqlite');
}
$c = qwCfg($out);
$tt = txTables($out);

$ids = [];
if (isset($opt['ids'])) {
    foreach (explode(',', (string)$opt['ids']) as $x) {
        if (trim($x) !== '') {
            $ids[] = (int)trim($x);
        }
    }
} elseif (isset($opt['text'])) {
    $ids = txEncode((string)$opt['text'], $tt);
}
if (!$ids) {
    cpFail('нужно --ids=... или --text=...');
}
$steps = (int)($opt['steps'] ?? 0);
$top = max(1, (int)($opt['top'] ?? 8));
$pen = (float)($opt['penalty'] ?? $m['penalty']);

$t0 = microtime(true);
$W = qwLoad($out);
$loadSec = microtime(true) - $t0;

$nl = (int)$c['num_hidden_layers'];
$nh = (int)$c['num_attention_heads'];
$nkv = (int)($c['num_key_value_heads'] ?? $nh);
$hd = (int)($c['head_dim'] ?? intdiv((int)$c['hidden_size'], $nh));
$eps = (float)$c['rms_norm_eps'];
$theta = (float)$c['rope_theta'];
$eos = $c['eos_token_id'] ?? [];
if (!is_array($eos)) {
    $eos = [$eos];
}
$eos = array_map('intval', $eos);

$kc = array_fill(0, $nl, []);
$vc = array_fill(0, $nl, []);
$seen = [];
foreach ($ids as $t) {
    $seen[(string)$t] = 1;
}
$gen = [];
$stepsOut = [];
$layers = [];
$tok = (int)$ids[0];
$t0 = microtime(true);
for ($pos = 0; $pos < count($ids) + $steps; $pos++) {
    $x = cpRow((string)$W['model.embed_tokens'][$tok]);
    $collect = $pos === count($ids) - 1;
    for ($l = 0; $l < $nl; $l++) {
        $p = 'model.layers.' . $l . '.';
        $x0 = $x;
        $h = qwRms($x, $W[$p . 'input_layernorm.weight'], $eps);
        $q = qwRope(qwAddb(qwMv($W[$p . 'self_attn.q_proj'], $h), $W[$p . 'self_attn.q_proj.bias']), $pos, $hd, $theta);
        $k = qwRope(qwAddb(qwMv($W[$p . 'self_attn.k_proj'], $h), $W[$p . 'self_attn.k_proj.bias']), $pos, $hd, $theta);
        $v = qwAddb(qwMv($W[$p . 'self_attn.v_proj'], $h), $W[$p . 'self_attn.v_proj.bias']);
        $kc[$l][] = $k;
        $vc[$l][] = $v;
        $att = qwAttn($q, $kc[$l], $vc[$l], $nh, $nkv, $hd);
        $ao = qwMv($W[$p . 'self_attn.o_proj'], $att);
        $x = qwAdd($x, $ao);
        $x1 = $x;
        $h2 = qwRms($x, $W[$p . 'post_attention_layernorm.weight'], $eps);
        $g = qwMv($W[$p . 'mlp.gate_proj'], $h2);
        $u = qwMv($W[$p . 'mlp.up_proj'], $h2);
        $hm = qwGate($g, $u);
        $fo = qwMv($W[$p . 'mlp.down_proj'], $hm);
        $x = qwAdd($x, $fo);
        if ($collect) {
            $heads = cpHeads($q, $kc[$l], $nh, $nkv, $hd);
            $bh = $heads[0];
            foreach ($heads as $hh) {
                if ($hh['weight'] > $bh['weight']) {
                    $bh = $hh;
                }
            }
            $layers[] = [
                'layer' => $l,
                'sum_x_in' => qwSum($x0),
                'sum_h' => qwSum($h),
                'sum_q' => qwSum($q),
                'sum_k' => qwSum($k),
                'sum_v' => qwSum($v),
                'sum_att' => qwSum($att),
                'sum_ao' => qwSum($ao),
                'sum_x_att' => qwSum($x1),
                'sum_h2' => qwSum($h2),
                'sum_g' => qwSum($g),
                'sum_u' => qwSum($u),
                'sum_hm' => qwSum($hm),
                'sum_fo' => qwSum($fo),
                'sum_x_mlp' => qwSum($x),
                'norm_x_in' => cpNorm($x0),
                'norm_ao' => cpNorm($ao),
                'norm_fo' => cpNorm($fo),
                'cos_ao' => cpCos($ao, $x0),
                'cos_fo' => cpCos($fo, $x1),
                'head' => $bh['head'],
                'head_pos' => $bh['pos'],
                'head_weight' => $bh['weight'],
                'head_entropy' => round($bh['entropy'], 5),
            ];
        }
    }
    if ($pos >= count($ids) - 1) {
        $xf = qwRms($x, $W['model.norm.weight'], $eps);
        $lg = qwMv($W['lm_head'], $xf);
        $rawTop = cpTop($lg, $top);
        $penLg = $lg;
        foreach ($seen as $sid => $_) {
            $i = (int)$sid;
            if (isset($penLg[$i])) {
                $penLg[$i] = $penLg[$i] > 0.0 ? $penLg[$i] / $pen : $penLg[$i] * $pen;
            }
        }
        $penTop = cpTop($penLg, $top);
        $tok = qwPick($lg, $seen, $pen);
        $stepsOut[] = [
            'pos' => $pos,
            'sum_xf' => qwSum($xf),
            'sum_logits' => qwSum($lg),
            'raw_top' => $rawTop,
            'pen_top' => $penTop,
            'picked' => $tok,
            'picked_word' => cpWord($tok, $tt),
            'picked_logit' => $lg[$tok] ?? null,
            'picked_pen' => $penLg[$tok] ?? null,
        ];
        $gen[] = $tok;
        $seen[(string)$tok] = 1;
        if (in_array($tok, $eos, true)) {
            break;
        }
    } else {
        $tok = (int)$ids[$pos + 1];
    }
}
$runSec = microtime(true) - $t0;

$check = null;
if (isset($opt['check'])) {
    $t0 = microtime(true);
    $ref = qwRun($W, $c, $ids, $steps, '');
    $check = ['reference' => $ref, 'same' => $ref === $gen, 'seconds' => round(microtime(true) - $t0, 2)];
    $gen = $check['same'] ? $gen : $gen;
}

// Соседи последнего выбранного слова по вложению: та же таблица, что голова словаря (tie), поэтому
// близость вложения — это близость слов в пространстве, из которого выбирается ответ.
$picked = $gen ? (int)$gen[count($gen) - 1] : (int)$ids[0];
$embRow = cpRow((string)$W['model.embed_tokens'][$picked]);
$near = cpTop(qwMv($W['model.embed_tokens'], $embRow), $top + 1);
$nearOut = [];
foreach ($near as $id => $val) {
    if ((int)$id === $picked) {
        continue;
    }
    $nearOut[(int)$id] = $val;
    if (count($nearOut) >= $top) {
        break;
    }
}
$pickedVec = $embRow;

$report = [
    'model' => (string)$m['name'],
    'arch' => (string)$m['arch'],
    'prompt_ids' => $ids,
    'prompt_words' => array_map(fn($id) => cpWord((int)$id, $tt), $ids),
    'prompt_text' => txDecode($ids, $tt),
    'steps' => $steps,
    'penalty' => $pen,
    'output_ids' => $gen,
    'output_text' => txDecode($gen, $tt),
    'output_words' => array_map(fn($id) => cpWord((int)$id, $tt), $gen),
    'steps_detail' => $stepsOut,
    'layers' => $layers,
    'picked_embedding' => [
        'id' => $picked,
        'word' => cpWord($picked, $tt),
        'sum' => qwSum($pickedVec),
        'norm' => cpNorm($pickedVec),
        'nearest' => $nearOut,
    ],
    'check' => $check,
    'seconds' => ['load' => round($loadSec, 2), 'run' => round($runSec, 2)],
    'created' => date('c'),
];
file_put_contents(dirname($dbPath) . '/cipher.json', json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

$md = "# Шифр базы: %s\n\n";
$md = sprintf($md, $m['name']);
$md .= "## Вход\n\n";
$md .= "| Номер | Слово | Байты |\n| --- | --- | --- |\n";
foreach ($ids as $id) {
    $w = cpWord((int)$id, $tt);
    $md .= '| ' . $id . ' | ' . json_encode($w, JSON_UNESCAPED_UNICODE) . ' | ' . cpHex($w) . " |\n";
}
$md .= "\nТекст: `" . str_replace('`', '\\`', txDecode($ids, $tt)) . "`\n\n";

$md .= "## Выход\n\n";
$md .= "| Номер | Слово | Байты |\n| --- | --- | --- |\n";
foreach ($gen as $id) {
    $w = cpWord((int)$id, $tt);
    $md .= '| ' . $id . ' | ' . json_encode($w, JSON_UNESCAPED_UNICODE) . ' | ' . cpHex($w) . " |\n";
}
$md .= "\nТекст: `" . str_replace('`', '\\`', txDecode($gen, $tt)) . "`\n\n";

$md .= "## Из чего сложен шифр\n\n";
$md .= "1. **Кодек слов.** `ds_vocab` — номер ↔ кусок текста в byte-level азбуке; `ds_merge` — правила слияния кусков;\n";
$md .= "   `ds_special` — особые токены (начало, конец, границы сообщений). Текст режется на куски, кусок получает номер.\n";
$md .= "2. **Кодек чисел.** `ds_part` → `ds_neuron`: каждая строка матрицы — нейрон, значения хранятся 16-битными\n";
$md .= "   половинами BF16; `ds_value` — нормы и сдвиги. Строка разворачивается в числа сдвигом 16 бит в старшие биты float32.\n";
$md .= "3. **Кодек устройства.** `ds_link` (родитель → роль → ребёнок) и граф `mg_node`/`mg_edge` задают порядок узлов;\n";
$md .= "   `mg_binding` привязывает узел к части весов. Это и есть «программа», зашифровавшая базу.\n";
$md .= "4. **Кодек выхода.** Итоговый вектор `xf` умножается на таблицу вложений (общая голова словаря);\n";
$md .= "   наибольшее число — номер следующего слова; номер снова переводится в байты через `ds_vocab`.\n\n";

$md .= "## Как номер стал числом\n\n";
$md .= "- таблица вложений: `model.embed_tokens`, строк " . count($W['model.embed_tokens']) . ", ширина " . count($pickedVec) . ";\n";
$md .= "- строка токена " . $picked . ' (слово ' . json_encode(cpWord($picked, $tt), JSON_UNESCAPED_UNICODE) . "): байты `" . cpHex((string)$W['model.embed_tokens'][$picked], 16) . "`;\n";
$md .= "- после разбора BF16 (16 бит → старшие биты float32) — " . count($pickedVec) . " чисел; их сумма " . sprintf('%.6f', qwSum($pickedVec)) . ", длина " . sprintf('%.6f', cpNorm($pickedVec)) . ".\n\n";
$md .= "Голова словаря общая с вложениями (`tie_word_embeddings`), поэтому logit слова — это скалярное\n";
$md .= "произведение итогового вектора `xf` и строки вложения этого слова. Выбор — наибольший logit.\n\n";

foreach ($stepsOut as $n => $s) {
    $md .= '## Лучшие слова и значения: выход ' . ($n + 1) . "\n\n";
    $md .= "| Место | Номер | Слово | logit | со штрафом |\n| --- | --- | --- | --- | --- |\n";
    $i = 0;
    foreach ($s['raw_top'] as $id => $val) {
        $i++;
        $pv = $s['pen_top'][$id] ?? null;
        $md .= '| ' . $i . ' | ' . $id . ' | ' . json_encode(cpWord((int)$id, $tt), JSON_UNESCAPED_UNICODE) . ' | ' . sprintf('%.6f', $val) . ' | ' . ($pv === null ? '—' : sprintf('%.6f', $pv)) . " |\n";
    }
    $md .= "\nВыбрано: **" . $s['picked'] . ' — ' . json_encode($s['picked_word'], JSON_UNESCAPED_UNICODE) . "** (logit " . sprintf('%.6f', (float)$s['picked_logit']) . ', со штрафом ' . sprintf('%.6f', (float)$s['picked_pen']) . ").\n\n";
}

$md .= "## Слои: что меняется\n\n";
$md .= "| Слой | \\|x\\| вход | \\|ao\\| | cos(ao, x) | \\|fo\\| | cos(fo, x+ao) | голова | место | вес |\n";
$md .= "| --- | --- | --- | --- | --- | --- | --- | --- | --- |\n";
foreach ($layers as $r) {
    $md .= '| ' . $r['layer'] . ' | ' . sprintf('%.3f', $r['norm_x_in']) . ' | ' . sprintf('%.3f', $r['norm_ao']) . ' | ' . sprintf('%.4f', $r['cos_ao']) . ' | ' . sprintf('%.3f', $r['norm_fo']) . ' | ' . sprintf('%.4f', $r['cos_fo']) . ' | ' . $r['head'] . ' | ' . $r['head_pos'] . ' | ' . sprintf('%.4f', $r['head_weight']) . " |\n";
}
$md .= "\n";

$md .= "## Соседи выбранного слова по вложению\n\n";
$md .= "| Номер | Слово | скалярное произведение |\n| --- | --- | --- |\n";
foreach ($nearOut as $id => $val) {
    $md .= '| ' . $id . ' | ' . json_encode(cpWord((int)$id, $tt), JSON_UNESCAPED_UNICODE) . ' | ' . sprintf('%.4f', $val) . " |\n";
}
$md .= "\n";

if ($check !== null) {
    $md .= "## Сверка\n\n";
    $md .= '- эталон `qwRun`: `[' . implode(',', $check['reference']) . "]`\n";
    $md .= '- разбор: `[' . implode(',', $gen) . "]`\n";
    $md .= '- совпадение: ' . ($check['same'] ? 'да' : 'НЕТ') . "\n";
}
file_put_contents(dirname($dbPath) . '/cipher.md', $md);

echo 'вход: ', implode(',', $ids), ' → ', json_encode(txDecode($ids, $tt), JSON_UNESCAPED_UNICODE), "\n";
echo 'выход: ', implode(',', $gen), ' → ', json_encode(txDecode($gen, $tt), JSON_UNESCAPED_UNICODE), "\n";
if ($check !== null) {
    echo 'сверка с qwRun: ', $check['same'] ? 'совпало' : 'РАСХОЖДЕНИЕ', "\n";
}
echo 'отчёт: ', dirname($dbPath), "/cipher.md\n";
