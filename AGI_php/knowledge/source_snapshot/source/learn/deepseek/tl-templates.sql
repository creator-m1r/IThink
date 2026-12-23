-- Шаблоны декомпиляции (D-597m-8): команда листинга модели → строка PHP. {dst} {src} {src2} — ячейки, {part} — часть
-- (в слое — layers.$l.*). Вспомогательные функции — tl_model.php (собраны Ритой из шифра 6-tiny).
CREATE TABLE IF NOT EXISTS tl_template (op TEXT PRIMARY KEY, php TEXT);
DELETE FROM tl_template;
INSERT INTO tl_template (op, php) VALUES
  ('__head', '<?php
// Код, полученный декомпиляцией листинга исполнения модели (tl_program → tl_template). Не править руками.
require_once __DIR__ . ''/tl_model.php'';
function tlCompiled(array $W, array $c, array $prompt, int $steps): array
{
    $L = (int)$c[''n_layers'']; $hs = (int)$c[''head_size'']; $eps = (float)$c[''norm_eps''];
    $kc = array_fill(0, $L, []); $vc = array_fill(0, $L, []); $out = []; $tok = (int)$prompt[0];
    for ($pos = 0; $pos < $steps; $pos++) {'),
  ('__layer_open', '        for ($l = 0; $l < $L; $l++) {'),
  ('__layer_close', '        }'),
  ('__tail', '        if ($pos < count($prompt) - 1) { $tok = (int)$prompt[$pos + 1]; } else { $out[] = $tok; if ($tok === 1) break; }
    }
    return $out;
}'),
  ('EMBED', '$x = $W["tok_embeddings"][$tok];'),
  ('RMS', '${dst} = tlRms(${src}, $W["{part}"], $eps);'),
  ('MV', '${dst} = tlMv($W["{part}"], ${src});'),
  ('ROPE', '${dst} = tlRope(${src}, $pos, $hs);'),
  ('KV', '$kc[$l][] = ${src}; $vc[$l][] = ${src2};'),
  ('ATTN', '${dst} = tlAttn(${src}, $kc[$l], $vc[$l], $c);'),
  ('ADD', '${dst} = tlAdd(${src}, ${src2});'),
  ('GATE', '${dst} = tlSiluMul(${src}, ${src2});'),
  ('PICK', '${dst} = tlArgmax(${src});');
