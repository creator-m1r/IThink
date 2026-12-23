-- Трансформер на сущностях: выученные ключи и головы внимания (Rita/docs/57-ENTITY-TRANSFORMER.md, этапы Т1–Т2, D-286r).
-- rita_attn — веса внимания по типу связи цели (rel):
--   kind = key   — вес ключа: вид связи соседа с направлением (k = «связь.fwd|inv»); нет строки — начальный вес = достоверность
--                  правила пути «rel ⇐ связь ∘ rel» (знание из правил — начальная точка, как в KBANN);
--   kind = head  — вес головы (k = имя головы); нет строки — 1;
--   kind = param — tau (температура softmax головы), beta (вес содержания — сходства соседа); нет строки — attend.method.
-- Выученные строки пишет обучение (`php Rita/tools/attn-train.php`) в Rita/kb/99-brain-attnw.sql — с мерой до и после.
CREATE TABLE IF NOT EXISTS rita_attn (
  rel    VARCHAR(30) NOT NULL,
  kind   VARCHAR(10) NOT NULL,
  k      VARCHAR(60) NOT NULL,
  w      REAL NOT NULL,
  source VARCHAR(80) NOT NULL,
  PRIMARY KEY (rel, kind, k)
);
-- Головы — по группам видов связей соседа (k — вид связи, dir — голова). Не названа — голова other.
DELETE FROM rita_order WHERE tbl = 'attend.head' AND version = 1;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('attend.head', 1, 1, 'is_a', 'genus', 'род и виды: наследование'),
  ('attend.head', 1, 2, 'has_part', 'structure', 'строение'),
  ('attend.head', 1, 3, 'part_of', 'structure', 'строение'),
  ('attend.head', 1, 4, 'made_of', 'structure', 'материал'),
  ('attend.head', 1, 5, 'made_from', 'structure', 'материал'),
  ('attend.head', 1, 6, 'used_for', 'purpose', 'назначение'),
  ('attend.head', 1, 7, 'can', 'purpose', 'умение'),
  ('attend.head', 1, 8, 'needs', 'purpose', 'нужда'),
  ('attend.head', 1, 9, 'gives', 'purpose', 'что даёт'),
  ('attend.head', 1, 10, 'undergoes', 'purpose', 'что с ним делают'),
  ('attend.head', 1, 11, 'lives_in', 'place', 'среда'),
  ('attend.head', 1, 12, 'eats', 'place', 'пищевые связи'),
  ('attend.head', 1, 13, 'has_quality', 'quality', 'свойство и величина');
