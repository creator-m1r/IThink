-- Разговорные слова семьи (приёмка, руководитель; Rita/docs/LIMITS.md, L-5): «мама», «папа» — виды понятий «мать», «отец».
-- Без них слово знакомо словарю, но не картине мира и правилось как опечатка («мама» → «магма»). Общий механизм синонимов —
-- открыт (L-5).
DELETE FROM rita_concept WHERE source = 'world:society/115';
DELETE FROM rita_relation WHERE source = 'world:society/115';
DELETE FROM rita_essence WHERE source = 'world:society/115';
DELETE FROM rita_domain_member WHERE source = 'world:society/115';
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:mom', 'object', 'мама', '', '', 'f', 'kb', 'world:society/115', 'kb', NULL),
  ('obj:dad', 'object', 'папа', '', '', 'm', 'kb', 'world:society/115', 'kb', NULL);
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:mom', 'is_a', 'obj:mother', NULL, 1, 'kb', 'world:society/115', 'kb'),
  ('obj:dad', 'is_a', 'obj:father', NULL, 1, 'kb', 'world:society/115', 'kb');
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:mom', 1, 'essential', 'is_a', 'obj:mother', 'мама — так ласково называют мать', 'world:society/115'),
  ('obj:dad', 1, 'essential', 'is_a', 'obj:father', 'папа — так ласково называют отца', 'world:society/115');
REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society', 'obj:mom', 'world:society/115'),
  ('dom:society', 'obj:dad', 'world:society/115');
