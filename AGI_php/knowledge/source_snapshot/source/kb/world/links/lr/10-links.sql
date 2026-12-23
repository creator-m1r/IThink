-- Связи руководителя (исполнитель r): очевидные пробелы, найденные мерилами (E-85). «Есть ли у кошки хвост?» — у кошки
-- в картине мира были только лапа и шерсть, а понятие «хвост» было лишь в памяти одной машины (L-86).
DELETE FROM rita_concept WHERE source = 'world:lr/10';
DELETE FROM rita_relation WHERE source = 'world:lr/10';
DELETE FROM rita_essence WHERE source = 'world:lr/10';
DELETE FROM rita_domain_member WHERE source = 'world:lr/10';
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:tail', 'object', 'хвост', '', '', 'm', 'kb', 'world:lr/10', 'kb', NULL),
  ('obj:pleasure', 'object', 'удовольствие', '', '', 'n', 'kb', 'world:lr/10', 'kb', 'было только в памяти машины; на него ссылается эпикуреизм (lk6/120)'),
  ('obj:research', 'object', 'исследование', '', '', 'n', 'kb', 'world:lr/10', 'kb', 'было только в памяти машины; на него ссылаются lk6/140, xc2/110'),
  ('obj:surface_relief', 'object', 'рельеф', '', '', 'm', 'kb', 'world:lr/10', 'kb', 'неровность поверхности; obj:relief в памяти машины — «облегчение», импасто ссылалось на него ошибочно');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:tail', 'is_a', 'obj:body_part', NULL, 1, 'kb', 'world:lr/10', 'kb'),
  ('obj:pleasure', 'is_a', 'obj:feeling', NULL, 1, 'kb', 'world:lr/10', 'kb'),
  ('obj:research', 'is_a', 'obj:cognitive_activity', NULL, 1, 'kb', 'world:lr/10', 'kb'),
  ('obj:surface_relief', 'is_a', 'obj:property', NULL, 1, 'kb', 'world:lr/10', 'kb'),
  ('obj:cat', 'has_part', 'obj:tail', 1, 5, 'kb', 'world:lr/10', 'kb'),
  ('obj:dog', 'has_part', 'obj:tail', 1, 5, 'kb', 'world:lr/10', 'kb'),
  ('obj:horse', 'has_part', 'obj:tail', 1, 5, 'kb', 'world:lr/10', 'kb'),
  ('obj:fox', 'has_part', 'obj:tail', 1, 5, 'kb', 'world:lr/10', 'kb');
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:tail', 1, 'essential', 'is_a', 'obj:body_part', 'хвост — задняя подвижная часть тела многих животных, продолжение позвоночника', 'world:lr/10'),
  ('obj:pleasure', 1, 'essential', 'is_a', 'obj:feeling', 'удовольствие — приятное чувство от исполнения желания или потребности', 'world:lr/10'),
  ('obj:research', 1, 'essential', 'is_a', 'obj:cognitive_activity', 'исследование — работа, в которой изучают явление или предмет, чтобы получить новое знание', 'world:lr/10'),
  ('obj:surface_relief', 1, 'essential', 'is_a', 'obj:property', 'рельеф — неровность поверхности: выступы и углубления', 'world:lr/10');
REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology', 'obj:tail', 'world:lr/10'),
  ('dom:science.psychology', 'obj:pleasure', 'world:lr/10'),
  ('dom:ideas', 'obj:research', 'world:lr/10'),
  ('dom:culture.painting', 'obj:surface_relief', 'world:lr/10');
