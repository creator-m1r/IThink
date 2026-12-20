-- SOURCE TRANSCRIPTION from creator-m1r/mir_web:Rita/kb/world/91-structure.sql
-- Source blob: f5cdab2f2500f2645492447ee90d8b3538d59664
-- Source-grounded structural world graph data. Requires Rita's 80-brain-schema and is reference-only.

DELETE FROM rita_concept WHERE source = 'world:structure';
DELETE FROM rita_relation WHERE source = 'world:structure';
DELETE FROM rita_essence WHERE source = 'world:structure';
DELETE FROM rita_domain_member WHERE source = 'world:structure';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:elementary_particle', 'object', 'частица', 'элементарный', '', 'f', 'kb', 'world:structure', 'kb', NULL),
  ('obj:quark', 'object', 'кварк', '', '', 'm', 'kb', 'world:structure', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:elementary_particle', 'is_a', 'obj:particle', NULL, 1, 'kb', 'world:structure', 'kb'),
  ('obj:quark', 'is_a', 'obj:elementary_particle', NULL, 1, 'kb', 'world:structure', 'kb'),
  ('obj:electron', 'is_a', 'obj:elementary_particle', NULL, 2, 'kb', 'world:structure', 'kb'),
  ('obj:steel', 'made_from', 'obj:iron', NULL, 1, 'kb', 'world:structure', 'kb'),
  ('obj:steel', 'made_from', 'obj:carbon', NULL, 2, 'kb', 'world:structure', 'kb'),
  ('obj:cast_iron', 'made_from', 'obj:iron', NULL, 1, 'kb', 'world:structure', 'kb'),
  ('obj:cast_iron', 'made_from', 'obj:carbon', NULL, 2, 'kb', 'world:structure', 'kb'),
  ('obj:iron', 'has_part', 'obj:atom', NULL, 1, 'kb', 'world:structure', 'kb'),
  ('obj:carbon', 'has_part', 'obj:atom', NULL, 1, 'kb', 'world:structure', 'kb'),
  ('obj:copper', 'has_part', 'obj:atom', NULL, 1, 'kb', 'world:structure', 'kb'),
  ('obj:aluminium', 'has_part', 'obj:atom', NULL, 1, 'kb', 'world:structure', 'kb'),
  ('obj:gold', 'has_part', 'obj:atom', NULL, 1, 'kb', 'world:structure', 'kb'),
  ('obj:wood', 'has_part', 'obj:cell', NULL, 1, 'kb', 'world:structure', 'kb'),
  ('obj:atom', 'has_part', 'obj:atomic_nucleus', 1, 1, 'kb', 'world:structure', 'kb'),
  ('obj:atom', 'has_part', 'obj:electron', NULL, 2, 'kb', 'world:structure', 'kb'),
  ('obj:atomic_nucleus', 'has_part', 'obj:neutron', NULL, 2, 'kb', 'world:structure', 'kb'),
  ('obj:proton', 'has_part', 'obj:quark', 3, 1, 'kb', 'world:structure', 'kb'),
  ('obj:neutron', 'has_part', 'obj:quark', 3, 1, 'kb', 'world:structure', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:elementary_particle', 1, 'essential', 'is_a', 'obj:particle', 'элементарная частица — частица, у которой по современным представлениям нет составных частей', 'world:structure'),
  ('obj:quark', 1, 'essential', 'is_a', 'obj:elementary_particle', 'кварк — элементарная частица, из трёх кварков состоят протон и нейтрон', 'world:structure'),
  ('obj:quark', 2, 'fact', 'fact', '', 'Кварки не встречаются поодиночке: их всегда удерживает сильное взаимодействие.', 'world:structure');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics', 'obj:elementary_particle', 'world:structure'),
  ('dom:science.physics', 'obj:quark', 'world:structure');
