-- Значения и связи для пищевого оборудования следующего уровня.
-- Метка строк — source = 'world:food/600'.

DELETE FROM rita_concept WHERE source = 'world:food/600';
DELETE FROM rita_relation WHERE source = 'world:food/600';
DELETE FROM rita_essence WHERE source = 'world:food/600';
DELETE FROM rita_domain_member WHERE source = 'world:food/600';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('prop:working', 'property', 'рабочий', '', '', 'm', 'kb', 'world:food/600', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_vacuum_cooker', 'has_part', 'obj:food_vacuum_valve', 1, 1, 'kb', 'world:food/600', 'kb'),
  ('obj:food_piston_filler', 'has_part', 'obj:food_dosing_nozzle', 1, 2, 'kb', 'world:food/600', 'kb'),
  ('obj:food_ribbon_mixer', 'has_part', 'obj:food_mixer', 1, 3, 'kb', 'world:food/600', 'kb'),
  ('obj:food_hammer_mill', 'has_part', 'obj:food_grinder', 1, 4, 'kb', 'world:food/600', 'kb'),
  ('obj:food_disc_mill', 'has_part', 'obj:food_grinder', 1, 5, 'kb', 'world:food/600', 'kb'),
  ('obj:food_air_separator', 'has_part', 'obj:food_sensor', 1, 6, 'kb', 'world:food/600', 'kb'),
  ('obj:food_vacuum_cooker', 'used_for', 'act:process', NULL, 7, 'kb', 'world:food/600', 'kb'),
  ('obj:food_piston_filler', 'used_for', 'act:process', NULL, 8, 'kb', 'world:food/600', 'kb'),
  ('obj:food_ribbon_mixer', 'used_for', 'act:process', NULL, 9, 'kb', 'world:food/600', 'kb'),
  ('obj:food_hammer_mill', 'used_for', 'act:process', NULL, 10, 'kb', 'world:food/600', 'kb'),
  ('obj:food_disc_mill', 'used_for', 'act:process', NULL, 11, 'kb', 'world:food/600', 'kb'),
  ('obj:food_air_separator', 'used_for', 'act:process', NULL, 12, 'kb', 'world:food/600', 'kb'),
  ('obj:food_vacuum_cooker', 'can', 'act:process', NULL, 13, 'kb', 'world:food/600', 'kb'),
  ('obj:food_piston_filler', 'can', 'act:process', NULL, 14, 'kb', 'world:food/600', 'kb'),
  ('obj:food_ribbon_mixer', 'can', 'act:process', NULL, 15, 'kb', 'world:food/600', 'kb'),
  ('obj:food_hammer_mill', 'can', 'act:process', NULL, 16, 'kb', 'world:food/600', 'kb'),
  ('obj:food_disc_mill', 'can', 'act:process', NULL, 17, 'kb', 'world:food/600', 'kb'),
  ('obj:food_air_separator', 'can', 'act:process', NULL, 18, 'kb', 'world:food/600', 'kb'),
  ('obj:food_vacuum_cooker', 'made_of', 'obj:material', NULL, 19, 'kb', 'world:food/600', 'kb'),
  ('obj:food_piston_filler', 'made_of', 'obj:material', NULL, 20, 'kb', 'world:food/600', 'kb'),
  ('obj:food_ribbon_mixer', 'made_of', 'obj:material', NULL, 21, 'kb', 'world:food/600', 'kb'),
  ('obj:food_hammer_mill', 'made_of', 'obj:material', NULL, 22, 'kb', 'world:food/600', 'kb'),
  ('obj:food_disc_mill', 'made_of', 'obj:material', NULL, 23, 'kb', 'world:food/600', 'kb'),
  ('obj:food_air_separator', 'made_of', 'obj:material', NULL, 24, 'kb', 'world:food/600', 'kb'),
  ('obj:food_vacuum_cooker', 'has_quality', 'obj:pressure', NULL, 25, 'kb', 'world:food/600', 'kb'),
  ('obj:food_piston_filler', 'has_quality', 'obj:volume', NULL, 26, 'kb', 'world:food/600', 'kb'),
  ('obj:food_ribbon_mixer', 'has_quality', 'obj:mass', NULL, 27, 'kb', 'world:food/600', 'kb'),
  ('obj:food_hammer_mill', 'has_quality', 'obj:mass', NULL, 28, 'kb', 'world:food/600', 'kb'),
  ('obj:food_disc_mill', 'has_quality', 'obj:mass', NULL, 29, 'kb', 'world:food/600', 'kb'),
  ('obj:food_air_separator', 'has_quality', 'obj:mass', NULL, 30, 'kb', 'world:food/600', 'kb'),
  ('obj:food_vacuum_cooker', 'has_prop', 'prop:working', NULL, 31, 'kb', 'world:food/600', 'kb'),
  ('obj:food_piston_filler', 'has_prop', 'prop:working', NULL, 32, 'kb', 'world:food/600', 'kb'),
  ('obj:food_ribbon_mixer', 'has_prop', 'prop:working', NULL, 33, 'kb', 'world:food/600', 'kb'),
  ('obj:food_hammer_mill', 'has_prop', 'prop:working', NULL, 34, 'kb', 'world:food/600', 'kb'),
  ('obj:food_disc_mill', 'has_prop', 'prop:working', NULL, 35, 'kb', 'world:food/600', 'kb'),
  ('obj:food_air_separator', 'has_prop', 'prop:working', NULL, 36, 'kb', 'world:food/600', 'kb'),
  ('obj:machine', 'disjoint', 'obj:food', NULL, 37, 'kb', 'world:food/600', 'kb'),
  ('prop:working', 'is_a', 'prop:property', NULL, 38, 'kb', 'world:food/600', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_vacuum_cooker', 2, 'fact', 'fact', '', 'Варочный вакуумный пищевой аппарат нагревает продукт при пониженном давлении.', 'world:food/600'),
  ('obj:food_piston_filler', 2, 'fact', 'fact', '', 'Поршневой пищевой наполнитель выдаёт порции продукта через дозирующее сопло.', 'world:food/600'),
  ('obj:food_ribbon_mixer', 2, 'fact', 'fact', '', 'Ленточный пищевой смеситель перемешивает продукт ленточными лопастями.', 'world:food/600'),
  ('obj:food_hammer_mill', 2, 'fact', 'fact', '', 'Молотковый пищевой измельчитель уменьшает размер частиц ударами молотков.', 'world:food/600'),
  ('obj:food_disc_mill', 2, 'fact', 'fact', '', 'Дисковый пищевой измельчитель уменьшает размер частиц между дисками.', 'world:food/600'),
  ('obj:food_air_separator', 2, 'fact', 'fact', '', 'Воздушный пищевой сепаратор разделяет частицы потоком воздуха.', 'world:food/600'),
  ('prop:working', 1, 'essential', 'is_a', 'prop:property', 'рабочий — свойство машины, которая выполняет предназначенную операцию.', 'world:food/600');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'prop:working', 'world:food/600');
