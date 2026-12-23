-- Инженерное проектирование: связи понятий области — устройство конструкции и её документация (проект, чертёж,
-- допуск, посадка), испытание нагрузкой, работа элементов под нагрузкой (напряжение, деформации, запас прочности),
-- косынка как деталь узла фермы. Понятия уже заведены в 10-engineering.sql; здесь — их связи и одна новая деталь.
-- Метка строк — source = 'world:engineering/20'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: ГОСТ 2.102-2013 (виды конструкторских документов), ГОСТ 25346-2013 (допуски и посадки),
-- учебники «Сопротивление материалов» и «Детали машин», Большая российская энциклопедия, статьи «Ферма»,
-- «Косынка», «Сопротивление материалов».

DELETE FROM rita_concept WHERE source = 'world:engineering/20';
DELETE FROM rita_relation WHERE source = 'world:engineering/20';
DELETE FROM rita_essence WHERE source = 'world:engineering/20';
DELETE FROM rita_domain_member WHERE source = 'world:engineering/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:gusset', 'object', 'косынка', '', '', 'f', 'kb', 'world:engineering/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:engineering', 'has_part', 'obj:project', NULL, 1, 'kb', 'world:engineering/20', 'kb'),
  ('obj:engineering', 'has_part', 'obj:calculation', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:engineering', 'has_part', 'obj:test', NULL, 3, 'kb', 'world:engineering/20', 'kb'),
  ('obj:construction', 'has_quality', 'obj:strength', NULL, 3, 'kb', 'world:engineering/20', 'kb'),
  ('obj:project', 'has_part', 'obj:model_3d', NULL, 4, 'kb', 'world:engineering/20', 'kb'),
  ('obj:project', 'used_for', 'act:make_things', NULL, 5, 'kb', 'world:engineering/20', 'kb'),
  ('obj:drawing', 'has_part', 'obj:tolerance', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:drawing', 'used_for', 'act:make_things', NULL, 3, 'kb', 'world:engineering/20', 'kb'),
  ('obj:sketch', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:cad', 'has_part', 'obj:model_3d', NULL, 3, 'kb', 'world:engineering/20', 'kb'),
  ('obj:cad', 'used_for', 'act:make_things', NULL, 4, 'kb', 'world:engineering/20', 'kb'),
  ('obj:model_3d', 'used_for', 'act:make_things', NULL, 3, 'kb', 'world:engineering/20', 'kb'),
  ('obj:tolerance', 'part_of', 'obj:drawing', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:fit', 'has_quality', 'obj:clearance', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:fit', 'used_for', 'act:fasten', NULL, 3, 'kb', 'world:engineering/20', 'kb'),
  ('obj:calculation', 'has_part', 'obj:safety_margin', NULL, 3, 'kb', 'world:engineering/20', 'kb'),
  ('obj:test', 'has_part', 'obj:load', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:test', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:engineering/20', 'kb'),
  ('obj:load', 'has_quality', 'obj:stress_mech', NULL, 1, 'kb', 'world:engineering/20', 'kb'),
  ('obj:load', 'used_for', 'act:design', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:stress_mech', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:engineering/20', 'kb'),
  ('obj:stress_mech', 'used_for', 'act:design', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:deformation', 'has_quality', 'obj:stress_mech', NULL, 1, 'kb', 'world:engineering/20', 'kb'),
  ('obj:deformation', 'used_for', 'act:design', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:bending', 'has_quality', 'obj:stress_mech', NULL, 1, 'kb', 'world:engineering/20', 'kb'),
  ('obj:bending', 'used_for', 'act:design', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:tension', 'has_quality', 'obj:stress_mech', NULL, 1, 'kb', 'world:engineering/20', 'kb'),
  ('obj:tension', 'used_for', 'act:design', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:compression', 'has_quality', 'obj:stress_mech', NULL, 1, 'kb', 'world:engineering/20', 'kb'),
  ('obj:compression', 'used_for', 'act:design', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:torsion', 'has_quality', 'obj:stress_mech', NULL, 1, 'kb', 'world:engineering/20', 'kb'),
  ('obj:torsion', 'used_for', 'act:design', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:stress_concentration', 'used_for', 'act:design', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:safety_margin', 'used_for', 'act:design', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:beam', 'has_quality', 'obj:strength', NULL, 5, 'kb', 'world:engineering/20', 'kb'),
  ('obj:beam', 'used_for', 'act:build_houses', NULL, 6, 'kb', 'world:engineering/20', 'kb'),
  ('obj:beam', 'has_part', 'obj:stiffener', NULL, 7, 'kb', 'world:engineering/20', 'kb'),
  ('obj:truss', 'has_part', 'obj:gusset', NULL, 4, 'kb', 'world:engineering/20', 'kb'),
  ('obj:truss', 'has_quality', 'obj:strength', NULL, 5, 'kb', 'world:engineering/20', 'kb'),
  ('obj:assembly', 'has_quality', 'obj:strength', NULL, 3, 'kb', 'world:engineering/20', 'kb'),
  ('obj:assembly', 'has_part', 'obj:hinge', NULL, 4, 'kb', 'world:engineering/20', 'kb'),
  ('obj:hinge', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:hinge', 'has_quality', 'obj:strength', NULL, 3, 'kb', 'world:engineering/20', 'kb'),
  ('obj:hinge', 'used_for', 'act:fasten', NULL, 4, 'kb', 'world:engineering/20', 'kb'),
  ('obj:stiffener', 'has_quality', 'obj:strength', NULL, 4, 'kb', 'world:engineering/20', 'kb'),
  ('obj:fillet', 'part_of', 'obj:beam', NULL, 3, 'kb', 'world:engineering/20', 'kb'),
  ('obj:fillet', 'has_quality', 'obj:stress_mech', NULL, 4, 'kb', 'world:engineering/20', 'kb'),
  ('obj:gusset', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:engineering/20', 'kb'),
  ('obj:gusset', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:engineering/20', 'kb'),
  ('obj:gusset', 'has_quality', 'obj:strength', NULL, 3, 'kb', 'world:engineering/20', 'kb'),
  ('obj:gusset', 'used_for', 'act:fasten', NULL, 4, 'kb', 'world:engineering/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:gusset', 1, 'essential', 'is_a', 'obj:part', 'косынка — плоская деталь треугольной формы, которой соединяют стержни в узле фермы или усиливают угол конструкции', 'world:engineering/20'),
  ('obj:gusset', 2, 'fact', 'fact', '', 'Косынка передаёт усилие от одного стержня фермы к другому и не даёт узлу сложиться.', 'world:engineering/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.engineering', 'obj:gusset', 'world:engineering/20');
