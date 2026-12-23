-- Перекрёстные связи пищевой технологии с биологией, физикой, материалами и сельским хозяйством.
-- Метка строк — source = 'world:food/260'.

DELETE FROM rita_relation WHERE source = 'world:food/260';
DELETE FROM rita_essence WHERE source = 'world:food/260';
DELETE FROM rita_domain_member WHERE source = 'world:food/260';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_protein', 'made_of', 'obj:molecule', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_carbohydrate', 'made_of', 'obj:molecule', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_fat', 'made_of', 'obj:molecule', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_nutrient', 'used_for', 'act:eat', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_ingredient', 'made_of', 'obj:substance', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_packaging_material', 'made_of', 'obj:thermoplastic', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_packaging_material', 'made_of', 'obj:glass_material', NULL, 3, 'kb', 'world:food/260', 'kb'),
  ('obj:food_thermal_process', 'has_quality', 'obj:temperature', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_thermal_process', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_refrigeration', 'has_quality', 'obj:temperature', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_refrigeration', 'used_for', 'act:store', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_water_activity', 'measured_in', 'obj:percent', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_acidity', 'measured_in', 'obj:percent', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_supply_chain', 'used_for', 'act:move', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_pathogen', 'is_a', 'obj:bacteria', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_nutrient', 'part_of', 'obj:food', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_ingredient', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/260', 'kb'),
  ('obj:food_refrigeration', 'used_for', 'act:process', NULL, 3, 'kb', 'world:food/260', 'kb'),
  ('obj:food_packaging_material', 'made_of', 'obj:plastic', NULL, 4, 'kb', 'world:food/260', 'kb'),
  ('obj:food_thermal_process', 'used_for', 'act:cook_food', NULL, 2, 'kb', 'world:food/260', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_protein', 3, 'fact', 'fact', '', 'Пищевой белок состоит из цепей аминокислот и входит в состав питательных веществ пищи.', 'world:food/260'),
  ('obj:food_nutrient', 3, 'fact', 'fact', '', 'Питательные вещества поступают в организм человека с пищей.', 'world:food/260'),
  ('obj:food_packaging_material', 3, 'fact', 'fact', '', 'Пищевой упаковочный материал может быть пластмассой, стеклом или другим материалом, пригодным для контакта с пищей.', 'world:food/260'),
  ('obj:food_thermal_process', 3, 'fact', 'fact', '', 'Тепловой пищевой процесс изменяет температуру продукта и может снижать количество жизнеспособных микроорганизмов.', 'world:food/260');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:molecule', 'world:food/260'),
  ('dom:technology.food', 'obj:substance', 'world:food/260'),
  ('dom:technology.food', 'obj:thermoplastic', 'world:food/260'),
  ('dom:technology.food', 'obj:glass_material', 'world:food/260'),
  ('dom:technology.food', 'obj:material', 'world:food/260'),
  ('dom:technology.food', 'obj:temperature', 'world:food/260'),
  ('dom:technology.food', 'obj:percent', 'world:food/260'),
  ('dom:technology.food', 'obj:bacteria', 'world:food/260'),
  ('dom:technology.food', 'obj:food', 'world:food/260'),
  ('dom:technology.food', 'obj:human', 'world:food/260'),
  ('dom:technology.food', 'act:eat', 'world:food/260'),
  ('dom:technology.food', 'act:process', 'world:food/260'),
  ('dom:technology.food', 'act:store', 'world:food/260'),
  ('dom:technology.food', 'act:move', 'world:food/260'),
  ('dom:technology.food', 'act:cook_food', 'world:food/260');
