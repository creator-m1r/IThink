-- Выученные веса внимания (php Rita/tools/attn-train.php --write, 2026-11-02; руками не править — переобучить).
--   с нуля, решение по проверочной части (L-48): has_part — проверочная 20,3 → 21,0 %, экзамен 22,0 → 21,7 %;
--   used_for — проверочная 64,0 → 69,0 %, экзамен 66,0 → 69,3 %; made_of — 75,4 → 78,7 %, экзамен 68,9 → 70,1 %;
--   can — 48,6 → 55,9 %, экзамен 50,8 → 56,2 %.
DELETE FROM rita_attn WHERE source = 'learn:attn';
REPLACE INTO rita_attn (rel, kind, k, w, source) VALUES
  ('can', 'head', 'genus', 2, 'learn:attn'),
  ('can', 'head', 'structure', 0, 'learn:attn'),
  ('can', 'key', 'is_a.fwd', 0.1491, 'learn:attn'),
  ('can', 'key', 'is_a.inv', 0.577, 'learn:attn'),
  ('can', 'param', 'l2', 0.2, 'learn:attn'),
  ('has_part', 'key', 'is_a.fwd', 0.2712, 'learn:attn'),
  ('has_part', 'param', 'l2', 0.4, 'learn:attn'),
  ('made_of', 'key', 'has_part.inv', 0, 'learn:attn'),
  ('made_of', 'param', 'l2', 0.2, 'learn:attn'),
  ('made_of', 'param', 'tau', 0.15, 'learn:attn'),
  ('used_for', 'head', 'genus', 2, 'learn:attn'),
  ('used_for', 'head', 'purpose', 0, 'learn:attn'),
  ('used_for', 'key', 'has_part.fwd', 0, 'learn:attn'),
  ('used_for', 'key', 'has_part.inv', 1.2048, 'learn:attn'),
  ('used_for', 'key', 'is_a.inv', 0.9082, 'learn:attn'),
  ('used_for', 'param', 'l2', 0.2, 'learn:attn');
