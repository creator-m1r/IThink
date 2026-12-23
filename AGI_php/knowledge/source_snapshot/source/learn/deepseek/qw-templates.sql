-- Шаблоны декомпиляции Qwen2 (D-597m-9): команда листинга → строка PHP; помощники — qw_model.php (шифр 7-qwen).
CREATE TABLE IF NOT EXISTS qw_template (op TEXT PRIMARY KEY, php TEXT);
DELETE FROM qw_template;
INSERT INTO qw_template (op, php) VALUES
  ('__head', '<?php
// Код, полученный декомпиляцией листинга исполнения Qwen2 (qw_program → qw_template). Не править руками.
require_once __DIR__ . ''/qw_model.php'';
function qwCompiled(array $W, array $c, array $prompt, int $steps): array
{
    $nl = (int)$c[''num_hidden_layers'']; $nh = (int)$c[''num_attention_heads'']; $nkv = (int)$c[''num_key_value_heads''];
    $hd = intdiv((int)$c[''hidden_size''], $nh); $eps = (float)$c[''rms_norm_eps'']; $theta = (float)$c[''rope_theta''];
    $kc = array_fill(0, $nl, []); $vc = array_fill(0, $nl, []); $seen = []; foreach ($prompt as $t) $seen[(string)$t] = 1;
    $out = []; $tok = (int)$prompt[0];
    for ($pos = 0; $pos < count($prompt) + $steps; $pos++) {'),
  ('__layer_open', '        for ($l = 0; $l < $nl; $l++) {'),
  ('__layer_close', '        }'),
  ('__post_open', '
        if ($pos >= count($prompt) - 1) {'),
  ('__tail', '            $out[] = $tok; $seen[(string)$tok] = 1; if ($tok === 151645 || $tok === 151643) break;
        } else { $tok = (int)$prompt[$pos + 1]; }
    }
    return $out;
}'),
  ('EMBED', '$x = array_values(unpack(''g*'', pack(''V*'', ...array_map(fn($u) => $u << 16, array_values(unpack(''v*'', $W["{part}"][$tok]))))));'),
  ('RMS', '${dst} = qwRms(${src}, $W["{part}"], $eps);'),
  ('MVB', '${dst} = qwAddb(qwMv($W["{part}"], ${src}), $W["{part}.bias"]);'),
  ('MV', '${dst} = qwMv($W["{part}"], ${src});'),
  ('ROPE', '${dst} = qwRope(${src}, $pos, $hd, $theta);'),
  ('KV', '$kc[$l][] = ${src}; $vc[$l][] = ${src2};'),
  ('ATTN', '${dst} = qwAttn(${src}, $kc[$l], $vc[$l], $nh, $nkv, $hd);'),
  ('ADD', '${dst} = qwAdd(${src}, ${src2});'),
  ('GATE', '${dst} = qwGate(${src}, ${src2});'),
  ('PICK', '$tok = qwPick(${src}, $seen, 1.1);');
