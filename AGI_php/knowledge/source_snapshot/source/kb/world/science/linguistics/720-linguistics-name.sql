-- Языкознание, задача 720 (D-672m): «лингвистика» — то же, что языкознание. Понятие было только в выученной памяти
-- машины (рассказ Алисы, без области): «Что такое корень в лингвистике?» не видел среды и отвечал про орган растения.
-- Здесь — понятие, род, суть и членство в области dom:science.linguistics. Метка строк — source = 'world:linguistics/720'.

DELETE FROM rita_concept WHERE source = 'world:linguistics/720';
DELETE FROM rita_relation WHERE source = 'world:linguistics/720';
DELETE FROM rita_essence WHERE source = 'world:linguistics/720';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/720';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:linguistic_science', 'object', 'лингвистика', '', '', 'f', 'kb', 'world:linguistics/720', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:linguistic_science', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:linguistics/720', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:linguistic_science', 1, 'essential', 'is_a', 'obj:science', 'лингвистика — наука о языке, то же, что языкознание', 'world:linguistics/720');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:linguistic_science', 'world:linguistics/720');
