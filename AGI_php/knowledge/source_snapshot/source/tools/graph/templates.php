<?php
declare(strict_types=1);
/**
 * Шаблоны программы (Rita/tools/graph): вид узла → строка PHP.
 * Строки попадают в базу графа (mg_template) и оттуда в сгенерированную программу.
 * Места подстановки: {dst} {src} {src2} {part} {layer} {when}.
 * {part} для слоя содержит {L}; при выпуске он заменяется на $l.
 * {when} — условие записи в листинг: первый знак или последний знак вопроса.
 */

return [
    '__head' => <<<'PHP'
<?php
declare(strict_types=1);
// Сгенерировано Rita/tools/graph/graph.php из графа {name}. Не править руками:
// правьте граф в SQL и шаблоны в Rita/tools/graph/templates.php, затем повторите emit.
if (!function_exists('qwMv')) require_once {code_path};

if (!function_exists('mgForward')) {
function mgForward(array $W, array $c, array $prompt, int $steps, string $trace = '', float $pen = {pen}): array
{
    $nl = (int)$c['num_hidden_layers'];
    $nh = (int)$c['num_attention_heads'];
    $nkv = (int)($c['num_key_value_heads'] ?? $nh);
    $hd = (int)($c['head_dim'] ?? intdiv((int)$c['hidden_size'], $nh));
    $eps = (float)$c['rms_norm_eps'];
    $theta = (float)$c['rope_theta'];
    $maxPos = (int)($c['max_position_embeddings'] ?? 0);
    $eos = $c['eos_token_id'] ?? [];
    if (!is_array($eos)) $eos = [$eos];
    $eos = array_map('intval', $eos);
    $kc = array_fill(0, $nl, []);
    $vc = array_fill(0, $nl, []);
    $seen = [];
    foreach ($prompt as $t) $seen[(string)$t] = 1;
    $out = [];
    $lst = [];
    $tok = (int)$prompt[0];
    for ($pos = 0; $pos < count($prompt) + $steps; $pos++) {
        if ($maxPos > 0 && $pos >= $maxPos) break;
PHP,

    '__layer_open' => <<<'PHP'
        for ($l = 0; $l < $nl; $l++) {
            $p = 'model.layers.' . $l . '.';
PHP,

    '__layer_close' => <<<'PHP'
        }
PHP,

    '__post_open' => <<<'PHP'
        if ($pos >= count($prompt) - 1) {
PHP,

    '__tail' => <<<'PHP'
            $out[] = $tok;
            $seen[(string)$tok] = 1;
            if (in_array($tok, $eos, true)) break;
        } else {
            $tok = (int)$prompt[$pos + 1];
        }
    }
    if ($trace !== '') {
        $tdb = dbOpen($trace);
        dbExec($tdb, 'CREATE TABLE IF NOT EXISTS qw_trace (step INTEGER PRIMARY KEY, layer INTEGER, op TEXT, dst TEXT, src TEXT, src2 TEXT, part TEXT, sum REAL)', []);
        dbExec($tdb, 'BEGIN', []);
        dbExec($tdb, 'DELETE FROM qw_trace', []);
        for ($i = 0; $i < count($lst); $i++) {
            dbExec($tdb, 'INSERT INTO qw_trace (step, layer, op, dst, src, src2, part, sum) VALUES (?, ?, ?, ?, ?, ?, ?, ?)', [$i + 1, $lst[$i][1], $lst[$i][0], $lst[$i][2], $lst[$i][3], $lst[$i][4], $lst[$i][5], $lst[$i][6]]);
        }
        dbExec($tdb, 'COMMIT', []);
    }
    return $out;
}
}
PHP,

    'EMBED' => '$x = array_values(unpack(\'g*\', pack(\'V*\', ...array_map(fn($u) => $u << 16, array_values(unpack(\'v*\', $W["{part}"][$tok]))))));',

    'RMS' => '${dst} = qwRms(${src}, $W["{part}"], $eps);',

    'MVB' => '${dst} = qwAddb(qwMv($W["{part}"], ${src}), $W["{part}.bias"]);',

    'MV' => '${dst} = qwMv($W["{part}"], ${src});',

    'ROPE' => '${dst} = qwRope(${src}, $pos, $hd, $theta);',

    'KV' => '$kc[$l][] = ${src}; $vc[$l][] = ${src2};',

    'ATTN' => '${dst} = qwAttn(${src}, $kc[$l], $vc[$l], $nh, $nkv, $hd);',

    'ADD' => '${dst} = qwAdd(${src}, ${src2});',

    'GATE' => '${dst} = qwGate(${src}, ${src2});',

    'PICK' => '$tok = qwPick(${src}, $seen, $pen);',
];
