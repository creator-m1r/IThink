-- Мифология: область культуры (D-672m). Понятие «мифология» было только в выученной памяти машины (разбор Алисы, без
-- области) — вопрос «Что такое Меркурий в мифологии?» не видел среды и отвечал про планету. Здесь — понятие, род, суть
-- и членство в области dom:culture.mythology (каркас — Rita/kb/world/00-domains.sql). Метка строк — source = 'world:mythology/10'.
-- Уже есть и здесь только упоминаются: obj:myth, obj:folklore (world:literature/110), obj:god, obj:art.
-- Сведения: Большая российская энциклопедия, статья «Мифология».

DELETE FROM rita_concept WHERE source = 'world:mythology/10';
DELETE FROM rita_relation WHERE source = 'world:mythology/10';
DELETE FROM rita_essence WHERE source = 'world:mythology/10';
DELETE FROM rita_domain_member WHERE source = 'world:mythology/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:mifologiya', 'object', 'мифология', '', '', 'f', 'kb', 'world:mythology/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:mifologiya', 'is_a', 'obj:folklore', NULL, 1, 'kb', 'world:mythology/10', 'kb'),
  ('obj:mifologiya', 'has_part', 'obj:myth', NULL, 1, 'kb', 'world:mythology/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:mifologiya', 1, 'essential', 'is_a', 'obj:folklore', 'мифология — совокупность мифов народа о сотворении мира, богах и героях', 'world:mythology/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.mythology', 'obj:mifologiya', 'world:mythology/10'),
  ('dom:culture.mythology', 'obj:myth', 'world:mythology/10'),
  ('dom:culture.mythology', 'obj:god', 'world:mythology/10');
