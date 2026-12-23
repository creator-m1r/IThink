-- Строительство, задача lw-construction-15: значения и связи геотехнических элементов.
-- Источники: СП 22.13330.2016, СП 24.13330.2021 и строительные энциклопедии.

DELETE FROM rita_relation WHERE source = 'world:construction/530';
DELETE FROM rita_essence WHERE source = 'world:construction/530';
DELETE FROM rita_domain_member WHERE source = 'world:construction/530';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:construction_reinforcement_mesh', 'has_part', 'obj:rebar', NULL, 1, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_reinforcement_mesh', 'has_quality', 'obj:strength', NULL, 2, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_vapor_barrier', 'used_for', 'act:build_houses', NULL, 1, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_cantilever', 'has_quality', 'obj:strength', NULL, 1, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_sheet_pile', 'used_for', 'act:build_houses', NULL, 2, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_sheet_pile', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_wellpoint', 'can', 'act:build_houses', NULL, 1, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_soil_anchor', 'can', 'act:build_houses', NULL, 1, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_soil_anchor', 'has_quality', 'obj:strength', NULL, 2, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_rebar_spacer', 'used_for', 'act:build_houses', NULL, 3, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_concrete_admixture', 'used_for', 'act:build_houses', NULL, 4, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_bitumen', 'has_prop', 'prop:property', NULL, 1, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_survey_benchmark', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_shotcrete', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_micropile', 'part_of', 'obj:foundation', NULL, 1, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_micropile', 'has_quality', 'obj:strength', NULL, 3, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_caisson', 'used_for', 'act:build_houses', NULL, 5, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_diaphragm_wall', 'part_of', 'obj:foundation', NULL, 2, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_diaphragm_wall', 'has_quality', 'obj:stability', NULL, 1, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_geogrid', 'used_for', 'act:build_houses', NULL, 6, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_sand_cushion', 'made_of', 'obj:sand', NULL, 1, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_sand_cushion', 'part_of', 'obj:foundation', NULL, 3, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_grouting', 'can', 'act:build_houses', NULL, 2, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_rebar_lap', 'has_part', 'obj:rebar', NULL, 1, 'kb', 'world:construction/530', 'kb'),
  ('obj:construction_rebar_lap', 'has_quality', 'obj:strength', NULL, 4, 'kb', 'world:construction/530', 'kb'),
  ('obj:tool', 'disjoint', 'obj:activity', NULL, 1, 'kb', 'world:construction/530', 'kb'),
  ('obj:material', 'disjoint', 'obj:activity', NULL, 2, 'kb', 'world:construction/530', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:construction_reinforcement_mesh', 3, 'fact', 'fact', '', 'Арматурная сетка связывает стержни в плоскости армирования.', 'world:construction/530'),
  ('obj:construction_vapor_barrier', 3, 'fact', 'fact', '', 'Пароизоляцию размещают со стороны тёплого помещения в ограждающей конструкции.', 'world:construction/530'),
  ('obj:construction_sheet_pile', 3, 'fact', 'fact', '', 'Шпунтовые элементы соединяются продольными замками.', 'world:construction/530'),
  ('obj:construction_wellpoint', 3, 'fact', 'fact', '', 'Иглофильтры объединяют в систему для понижения уровня грунтовых вод.', 'world:construction/530'),
  ('obj:construction_soil_anchor', 3, 'fact', 'fact', '', 'Грунтовый анкер передаёт усилие от закрепляемой конструкции грунту.', 'world:construction/530'),
  ('obj:construction_bitumen', 3, 'fact', 'fact', '', 'Битум применяют как вяжущее и гидроизоляционное вещество.', 'world:construction/530'),
  ('obj:construction_micropile', 3, 'fact', 'fact', '', 'Микросваю устраивают бурением и последующим заполнением скважины.', 'world:construction/530'),
  ('obj:construction_diaphragm_wall', 3, 'fact', 'fact', '', 'Грунтовая диафрагма воспринимает давление грунта и воды.', 'world:construction/530'),
  ('obj:construction_geogrid', 3, 'fact', 'fact', '', 'Геосетка передаёт растягивающие усилия в армированном слое грунта.', 'world:construction/530'),
  ('obj:construction_sand_cushion', 3, 'fact', 'fact', '', 'Песчаную подушку уплотняют перед устройством расположенной выше конструкции.', 'world:construction/530'),
  ('obj:construction_grouting', 3, 'fact', 'fact', '', 'Грунтовую цементацию выполняют нагнетанием раствора под давлением.', 'world:construction/530');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.construction', 'obj:construction_reinforcement_mesh', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_vapor_barrier', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_cantilever', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_sheet_pile', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_wellpoint', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_soil_anchor', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_rebar_spacer', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_concrete_admixture', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_bitumen', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_survey_benchmark', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_shotcrete', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_micropile', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_caisson', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_diaphragm_wall', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_geogrid', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_sand_cushion', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_grouting', 'world:construction/530'),
  ('dom:technology.construction', 'obj:construction_rebar_lap', 'world:construction/530');
