-- Перекрёстные связи пищевых понятий с общей картиной мира.
-- Метка строк — source = 'world:food/440'.

DELETE FROM rita_relation WHERE source = 'world:food/440';
DELETE FROM rita_domain_member WHERE source = 'world:food/440';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_ingredient', 'made_of', 'obj:substance', NULL, 1, 'kb', 'world:food/440', 'kb'),
  ('obj:food_ingredient', 'used_for', 'act:cook_food', NULL, 2, 'kb', 'world:food/440', 'kb'),
  ('obj:food_nutrient', 'part_of', 'obj:food', NULL, 3, 'kb', 'world:food/440', 'kb'),
  ('obj:food_packaging_material', 'made_of', 'obj:plastic', NULL, 2, 'kb', 'world:food/440', 'kb'),
  ('obj:food_packaging_material', 'made_of', 'obj:glass', NULL, 2, 'kb', 'world:food/440', 'kb'),
  ('obj:food_packaging_material', 'is_a', 'obj:material', NULL, 2, 'kb', 'world:food/440', 'kb'),
  ('obj:food_pathogen', 'is_a', 'obj:bacteria', NULL, 2, 'kb', 'world:food/440', 'kb'),
  ('obj:food_heat_exchanger', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:food/440', 'kb'),
  ('obj:food_conveyor', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:food/440', 'kb'),
  ('obj:food_batch', 'is_a', 'obj:food', NULL, 2, 'kb', 'world:food/440', 'kb'),
  ('obj:food_dosing', 'has_quality', 'obj:mass', NULL, 11, 'kb', 'world:food/440', 'kb'),
  ('obj:food_dosing', 'has_quality', 'obj:volume', NULL, 12, 'kb', 'world:food/440', 'kb'),
  ('obj:food_water_activity', 'measured_in', 'obj:percent', NULL, 13, 'kb', 'world:food/440', 'kb'),
  ('obj:food_thermal_process', 'has_quality', 'obj:temperature', NULL, 14, 'kb', 'world:food/440', 'kb'),
  ('obj:food_refrigeration', 'has_quality', 'obj:temperature', NULL, 15, 'kb', 'world:food/440', 'kb'),
  ('obj:food_dryer', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:food/440', 'kb'),
  ('obj:food_protein', 'is_a', 'obj:substance', NULL, 2, 'kb', 'world:food/440', 'kb'),
  ('obj:food_carbohydrate', 'is_a', 'obj:substance', NULL, 2, 'kb', 'world:food/440', 'kb'),
  ('obj:food_fat', 'is_a', 'obj:substance', NULL, 2, 'kb', 'world:food/440', 'kb'),
  ('obj:food_enzyme', 'is_a', 'obj:substance', NULL, 2, 'kb', 'world:food/440', 'kb'),
  ('obj:food_culture', 'is_a', 'obj:organism', NULL, 2, 'kb', 'world:food/440', 'kb'),
  ('obj:food_preservative', 'is_a', 'obj:substance', NULL, 2, 'kb', 'world:food/440', 'kb'),
  ('obj:food_marination', 'part_of', 'obj:process', NULL, 23, 'kb', 'world:food/440', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:substance', 'world:food/440'),
  ('dom:technology.food', 'act:cook_food', 'world:food/440'),
  ('dom:technology.food', 'obj:food', 'world:food/440'),
  ('dom:technology.food', 'obj:plastic', 'world:food/440'),
  ('dom:technology.food', 'obj:glass', 'world:food/440'),
  ('dom:technology.food', 'obj:material', 'world:food/440'),
  ('dom:technology.food', 'obj:bacteria', 'world:food/440'),
  ('dom:technology.food', 'obj:machine', 'world:food/440'),
  ('dom:technology.food', 'obj:mass', 'world:food/440'),
  ('dom:technology.food', 'obj:volume', 'world:food/440'),
  ('dom:technology.food', 'obj:percent', 'world:food/440'),
  ('dom:technology.food', 'obj:temperature', 'world:food/440'),
  ('dom:technology.food', 'obj:organism', 'world:food/440'),
  ('dom:technology.food', 'obj:process', 'world:food/440'),
  ('dom:technology.food', 'obj:water', 'world:food/440');

-- Самопроверка законами логики (D-627m): связи «род — вид», противоречащие антисимметричности рода или несовместимости
-- родов, убраны; удаление — и для уже развёрнутой памяти (развёртывание не стирает исчезнувшие строки).
DELETE FROM rita_relation WHERE subj = 'obj:food_packaging_material' AND rel = 'is_a' AND obj = 'obj:plastic' AND source = 'world:food/440';
DELETE FROM rita_relation WHERE subj = 'obj:food_packaging_material' AND rel = 'is_a' AND obj = 'obj:glass' AND source = 'world:food/440';
