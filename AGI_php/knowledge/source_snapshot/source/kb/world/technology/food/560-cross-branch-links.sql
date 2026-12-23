-- Перекрёстные связи пищевой технологии с существующими понятиями картины мира.
-- Метка строк — source = 'world:food/560'.

DELETE FROM rita_relation WHERE source = 'world:food/560';
DELETE FROM rita_domain_member WHERE source = 'world:food/560';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_ingredient', 'made_of', 'obj:substance', NULL, 1, 'kb', 'world:food/560', 'kb'),
  ('obj:food_ingredient', 'used_for', 'act:cook_food', NULL, 2, 'kb', 'world:food/560', 'kb'),
  ('obj:food_packaging_material', 'made_of', 'obj:plastic', NULL, 3, 'kb', 'world:food/560', 'kb'),
  ('obj:food_packaging_material', 'made_of', 'obj:glass', NULL, 4, 'kb', 'world:food/560', 'kb'),
  ('obj:food_heat_exchanger', 'is_a', 'obj:machine', NULL, 5, 'kb', 'world:food/560', 'kb'),
  ('obj:food_heat_exchanger', 'made_of', 'obj:steel', NULL, 6, 'kb', 'world:food/560', 'kb'),
  ('obj:food_heat_exchanger', 'has_quality', 'obj:temperature', NULL, 7, 'kb', 'world:food/560', 'kb'),
  ('obj:food_conveyor', 'is_a', 'obj:machine', NULL, 8, 'kb', 'world:food/560', 'kb'),
  ('obj:food_conveyor', 'used_for', 'act:move', NULL, 9, 'kb', 'world:food/560', 'kb'),
  ('obj:food_thermal_process', 'is_a', 'obj:process', NULL, 10, 'kb', 'world:food/560', 'kb'),
  ('obj:food_thermal_process', 'used_for', 'act:cook_food', NULL, 11, 'kb', 'world:food/560', 'kb'),
  ('obj:food_thermal_process', 'has_quality', 'obj:temperature', NULL, 12, 'kb', 'world:food/560', 'kb'),
  ('obj:food_refrigeration', 'is_a', 'obj:process', NULL, 13, 'kb', 'world:food/560', 'kb'),
  ('obj:food_refrigeration', 'has_quality', 'obj:temperature', NULL, 14, 'kb', 'world:food/560', 'kb'),
  ('obj:food_dosing', 'used_for', 'act:measure', NULL, 15, 'kb', 'world:food/560', 'kb'),
  ('obj:food_dosing', 'has_quality', 'obj:mass', NULL, 16, 'kb', 'world:food/560', 'kb'),
  ('obj:food_dosing', 'has_quality', 'obj:volume', NULL, 17, 'kb', 'world:food/560', 'kb'),
  ('obj:food_washing', 'used_for', 'act:wash', NULL, 18, 'kb', 'world:food/560', 'kb'),
  ('obj:food_retort', 'is_a', 'obj:machine', NULL, 19, 'kb', 'world:food/560', 'kb'),
  ('obj:food_extruder', 'is_a', 'obj:machine', NULL, 20, 'kb', 'world:food/560', 'kb'),
  ('obj:food_steam_generator', 'is_a', 'obj:machine', NULL, 21, 'kb', 'world:food/560', 'kb'),
  ('obj:food_steam_generator', 'made_of', 'obj:steel', NULL, 22, 'kb', 'world:food/560', 'kb'),
  ('obj:food_cutting_knife', 'is_a', 'obj:tool', NULL, 23, 'kb', 'world:food/560', 'kb'),
  ('obj:food_cutting_knife', 'used_for', 'act:cut', NULL, 24, 'kb', 'world:food/560', 'kb'),
  ('obj:food_sensor', 'is_a', 'obj:sensor', NULL, 25, 'kb', 'world:food/560', 'kb'),
  ('obj:food_sensor', 'used_for', 'act:measure', NULL, 26, 'kb', 'world:food/560', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:substance', 'world:food/560'),
  ('dom:technology.food', 'act:cook_food', 'world:food/560'),
  ('dom:technology.food', 'obj:plastic', 'world:food/560'),
  ('dom:technology.food', 'obj:glass', 'world:food/560'),
  ('dom:technology.food', 'obj:machine', 'world:food/560'),
  ('dom:technology.food', 'obj:steel', 'world:food/560'),
  ('dom:technology.food', 'obj:temperature', 'world:food/560'),
  ('dom:technology.food', 'act:move', 'world:food/560'),
  ('dom:technology.food', 'obj:process', 'world:food/560'),
  ('dom:technology.food', 'act:measure', 'world:food/560'),
  ('dom:technology.food', 'obj:mass', 'world:food/560'),
  ('dom:technology.food', 'obj:volume', 'world:food/560'),
  ('dom:technology.food', 'act:wash', 'world:food/560'),
  ('dom:technology.food', 'obj:tool', 'world:food/560'),
  ('dom:technology.food', 'act:cut', 'world:food/560'),
  ('dom:technology.food', 'obj:sensor', 'world:food/560');
