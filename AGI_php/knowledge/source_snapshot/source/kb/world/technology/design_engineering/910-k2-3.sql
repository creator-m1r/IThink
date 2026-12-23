-- Размерная база, отсчёт размера и базируемая поверхность.
-- Метка строк: source = 'world:technology/design_engineering/910'.
-- Источник: Анурьев, «Справочник конструктора-машиностроителя», раздел о базах и размерах.

DELETE FROM rita_concept WHERE source = 'world:technology/design_engineering/910';
DELETE FROM rita_relation WHERE source = 'world:technology/design_engineering/910';
DELETE FROM rita_essence WHERE source = 'world:technology/design_engineering/910';
DELETE FROM rita_domain_member WHERE source = 'world:technology/design_engineering/910';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:dimensional_base', 'object', 'база', 'размерный', '', 'f', 'kb', 'world:technology/design_engineering/910', 'kb', NULL),
  ('obj:dimension_reference', 'object', 'отсчёт', '', 'размер:gen_sg', 'm', 'kb', 'world:technology/design_engineering/910', 'kb', NULL),
  ('obj:datum_surface', 'object', 'поверхность', 'базируемый', '', 'f', 'kb', 'world:technology/design_engineering/910', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:dimensional_base', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:technology/design_engineering/910', 'kb'),
  ('obj:dimension_reference', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:technology/design_engineering/910', 'kb'),
  ('obj:datum_surface', 'is_a', 'obj:surface', NULL, 1, 'kb', 'world:technology/design_engineering/910', 'kb'),
  ('obj:dimensional_base', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:technology/design_engineering/910', 'kb'),
  ('obj:dimension_reference', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:technology/design_engineering/910', 'kb'),
  ('obj:datum_surface', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:technology/design_engineering/910', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:dimensional_base', 1, 'essential', 'is_a', 'obj:notion', 'размерная база — база, от которой задают или отсчитывают размеры положения элементов детали', 'world:technology/design_engineering/910 — Анурьев, «Справочник конструктора-машиностроителя», раздел о базах и размерах'),
  ('obj:dimension_reference', 1, 'essential', 'is_a', 'obj:notion', 'отсчёт размера — определение положения элемента по размеру относительно принятой размерной базы', 'world:technology/design_engineering/910 — Анурьев, «Справочник конструктора-машиностроителя», раздел о базах и размерах'),
  ('obj:datum_surface', 1, 'essential', 'is_a', 'obj:surface', 'базируемая поверхность — поверхность детали, положение которой задают относительно размерной базы', 'world:technology/design_engineering/910 — Анурьев, «Справочник конструктора-машиностроителя», раздел о базах и размерах');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.design_engineering', 'obj:dimensional_base', 'world:technology/design_engineering/910'),
  ('dom:technology.design_engineering', 'obj:dimension_reference', 'world:technology/design_engineering/910'),
  ('dom:technology.design_engineering', 'obj:datum_surface', 'world:technology/design_engineering/910');
