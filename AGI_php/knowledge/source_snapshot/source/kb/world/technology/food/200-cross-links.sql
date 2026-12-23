-- Перекрёстные связи пищевой технологии с веществами, приборами и процессами.
-- Метка строк — source = 'world:food/200'.

DELETE FROM rita_relation WHERE source = 'world:food/200';
DELETE FROM rita_essence WHERE source = 'world:food/200';
DELETE FROM rita_domain_member WHERE source = 'world:food/200';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_ingredient', 'made_of', 'obj:substance', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_nutrient', 'part_of', 'obj:food', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_packaging_material', 'is_a', 'obj:material', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_packaging_material', 'made_of', 'obj:plastic', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_packaging_material', 'made_of', 'obj:glass', NULL, 3, 'kb', 'world:food/200', 'kb'),
  ('obj:food_pathogen', 'is_a', 'obj:bacteria', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_heat_exchanger', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_conveyor', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_process', 'is_a', 'obj:process', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_thermal_process', 'is_a', 'obj:process', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_refrigeration', 'is_a', 'obj:process', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_batch', 'is_a', 'obj:food', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_ingredient', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_heat_exchanger', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_conveyor', 'used_for', 'act:move', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_inspection', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_dosing', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_washing', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_thermal_process', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_refrigeration', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_water_activity', 'measured_in', 'obj:percent', NULL, 2, 'kb', 'world:food/200', 'kb'),
  ('obj:food_dosing', 'has_quality', 'obj:mass', NULL, 3, 'kb', 'world:food/200', 'kb'),
  ('obj:food_dosing', 'has_quality', 'obj:volume', NULL, 4, 'kb', 'world:food/200', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_packaging_material', 2, 'fact', 'fact', '', 'Пищевой упаковочный материал может быть пластмассой или стеклом и отделяет продукт от внешней среды.', 'world:food/200'),
  ('obj:food_heat_exchanger', 2, 'fact', 'fact', '', 'Пищевой теплообменник передаёт тепло между продуктом и теплоносителем через разделяющую стенку.', 'world:food/200'),
  ('obj:food_water_activity', 2, 'fact', 'fact', '', 'Активность воды в продукте влияет на скорость размножения микроорганизмов.', 'world:food/200');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:substance', 'world:food/200'),
  ('dom:technology.food', 'obj:food', 'world:food/200'),
  ('dom:technology.food', 'obj:material', 'world:food/200'),
  ('dom:technology.food', 'obj:plastic', 'world:food/200'),
  ('dom:technology.food', 'obj:glass', 'world:food/200'),
  ('dom:technology.food', 'obj:bacteria', 'world:food/200'),
  ('dom:technology.food', 'obj:machine', 'world:food/200'),
  ('dom:technology.food', 'obj:process', 'world:food/200'),
  ('dom:technology.food', 'obj:percent', 'world:food/200'),
  ('dom:technology.food', 'obj:mass', 'world:food/200'),
  ('dom:technology.food', 'obj:volume', 'world:food/200');
