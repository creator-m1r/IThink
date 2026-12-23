-- Столицы, которых не хватило на слепом экзамене (E-53): Австралия как страна и её столица.
DELETE FROM rita_concept WHERE source = 'world:geography/215';
DELETE FROM rita_relation WHERE source = 'world:geography/215';
DELETE FROM rita_essence WHERE source LIKE 'world:geography/215%';
DELETE FROM rita_domain_member WHERE source = 'world:geography/215';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:australia_country', 'object', 'австралия', '', '', 'f', 'kb', 'world:geography/215', 'kb', NULL),
  ('obj:canberra', 'object', 'канберра', '', '', 'f', 'kb', 'world:geography/215', 'kb', NULL);
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:australia_country', 'is_a', 'obj:country', NULL, 1, 'kb', 'world:geography/215', 'kb'),
  ('obj:canberra', 'is_a', 'obj:capital', NULL, 1, 'kb', 'world:geography/215', 'kb'),
  ('obj:canberra', 'is_a', 'obj:city', NULL, 2, 'kb', 'world:geography/215', 'kb'),
  ('obj:canberra', 'part_of', 'obj:australia_country', NULL, 1, 'kb', 'world:geography/215', 'kb');
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:australia_country', 1, 'essential', 'is_a', 'obj:country', 'Австралия — страна, занимающая материк Австралию и близкие острова', 'world:geography/215 — Большая российская энциклопедия, статья «Австралия»'),
  ('obj:canberra', 1, 'essential', 'is_a', 'obj:capital', 'Канберра — столица Австралии, город на юго-востоке страны', 'world:geography/215 — Большая российская энциклопедия, статья «Канберра»');
REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geography', 'obj:australia_country', 'world:geography/215'),
  ('dom:science.geography', 'obj:canberra', 'world:geography/215');
