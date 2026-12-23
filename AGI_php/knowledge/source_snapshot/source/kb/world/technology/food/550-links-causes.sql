-- Значения, связи и причины для пищевой технологии.
-- Метка строк — source = 'world:food/550'.

DELETE FROM rita_relation WHERE source = 'world:food/550';
DELETE FROM rita_essence WHERE source = 'world:food/550';
DELETE FROM rita_domain_member WHERE source = 'world:food/550';
DELETE FROM rita_event WHERE source = 'world:food/550';
DELETE FROM rita_causal WHERE source = 'world:food/550';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_recipe', 'has_part', 'obj:food_ingredient', NULL, 1, 'kb', 'world:food/550', 'kb'),
  ('obj:food_formulation', 'has_part', 'obj:food_ingredient', NULL, 2, 'kb', 'world:food/550', 'kb'),
  ('obj:food_ingredient', 'made_of', 'obj:substance', NULL, 3, 'kb', 'world:food/550', 'kb'),
  ('obj:food_protein', 'part_of', 'obj:food_ingredient', NULL, 4, 'kb', 'world:food/550', 'kb'),
  ('obj:food_carbohydrate', 'part_of', 'obj:food_ingredient', NULL, 5, 'kb', 'world:food/550', 'kb'),
  ('obj:food_fat', 'part_of', 'obj:food_ingredient', NULL, 6, 'kb', 'world:food/550', 'kb'),
  ('obj:food_preservative', 'part_of', 'obj:food_ingredient', NULL, 7, 'kb', 'world:food/550', 'kb'),
  ('obj:food_thermal_process', 'is_a', 'obj:food_process', NULL, 8, 'kb', 'world:food/550', 'kb'),
  ('obj:food_refrigeration', 'is_a', 'obj:food_process', NULL, 9, 'kb', 'world:food/550', 'kb'),
  ('obj:food_thermal_process', 'has_quality', 'obj:temperature', NULL, 10, 'kb', 'world:food/550', 'kb'),
  ('obj:food_refrigeration', 'has_quality', 'obj:temperature', NULL, 11, 'kb', 'world:food/550', 'kb'),
  ('obj:food_water_activity', 'measured_in', 'obj:percent', NULL, 12, 'kb', 'world:food/550', 'kb'),
  ('obj:food_dryer', 'used_for', 'act:process', NULL, 13, 'kb', 'world:food/550', 'kb'),
  ('obj:food_packaging_material', 'used_for', 'act:process', NULL, 14, 'kb', 'world:food/550', 'kb'),
  ('obj:food_control_point', 'part_of', 'obj:food_process', NULL, 15, 'kb', 'world:food/550', 'kb'),
  ('obj:food_supply_chain', 'has_part', 'obj:food_packaging_material', NULL, 16, 'kb', 'world:food/550', 'kb'),
  ('obj:food_supply_chain', 'has_part', 'obj:food_refrigeration', NULL, 17, 'kb', 'world:food/550', 'kb'),
  ('obj:food_culture', 'used_for', 'act:process', NULL, 18, 'kb', 'world:food/550', 'kb'),
  ('obj:food_enzyme', 'used_for', 'act:process', NULL, 19, 'kb', 'world:food/550', 'kb'),
  ('obj:food_preservative', 'used_for', 'act:process', NULL, 20, 'kb', 'world:food/550', 'kb'),
  ('obj:food_water_activity', 'has_quality', 'obj:temperature', NULL, 21, 'kb', 'world:food/550', 'kb'),
  ('obj:food_packaging_material', 'made_of', 'obj:material', NULL, 22, 'kb', 'world:food/550', 'kb'),
  ('obj:food_pathogen', 'is_a', 'obj:bacteria', NULL, 23, 'kb', 'world:food/550', 'kb'),
  ('obj:food_batch', 'is_a', 'obj:food', NULL, 24, 'kb', 'world:food/550', 'kb'),
  ('obj:food_thermal_process', 'used_for', 'act:process', NULL, 25, 'kb', 'world:food/550', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:food550_recipe_composes', 'obj:food_recipe', 'sg', 'определять/определить', 'состав:acc_sg', 0, NULL, 'world:food/550'),
  ('ev:food550_ingredient_added', 'obj:food_ingredient', 'sg', 'вводить/ввести', 'продукт:acc_sg', 0, NULL, 'world:food/550'),
  ('ev:food550_product_heated', 'obj:food_thermal_process', 'sg', 'нагревать/нагреть', 'продукт:acc_sg', 0, NULL, 'world:food/550'),
  ('ev:food550_microbes_die', 'obj:bacteria', 'pl', 'гибнуть/погибнуть', '', 0, NULL, 'world:food/550'),
  ('ev:food550_product_cooled', 'obj:food_refrigeration', 'sg', 'охлаждать/охладить', 'продукт:acc_sg', 0, NULL, 'world:food/550'),
  ('ev:food550_microbes_slow', 'obj:bacteria', 'pl', 'замедляться/замедлиться', '', 0, NULL, 'world:food/550'),
  ('ev:food550_moisture_removed', 'obj:food_dryer', 'sg', 'удалять/удалить', 'влага:gen_sg', 0, NULL, 'world:food/550'),
  ('ev:food550_water_activity_lowered', 'obj:food_water_activity', 'sg', 'снижать/снизить', 'доступность:acc_sg', 0, NULL, 'world:food/550'),
  ('ev:food550_preservative_added', 'obj:food_preservative', 'sg', 'вводить/ввести', 'продукт:acc_sg', 0, NULL, 'world:food/550'),
  ('ev:food550_spoilage_slowed', 'obj:food_product', 'sg', 'портиться', 'медленнее', 0, NULL, 'world:food/550'),
  ('ev:food550_product_packaged', 'obj:food_packaging_material', 'sg', 'защищать/защитить', 'продукт:acc_sg', 0, NULL, 'world:food/550');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:food550_recipe_composes', 'ev:food550_ingredient_added', 1, 'world:food/550'),
  ('ev:food550_ingredient_added', 'ev:food550_product_heated', 2, 'world:food/550'),
  ('ev:food550_product_heated', 'ev:food550_microbes_die', 3, 'world:food/550'),
  ('ev:food550_product_cooled', 'ev:food550_microbes_slow', 4, 'world:food/550'),
  ('ev:food550_moisture_removed', 'ev:food550_water_activity_lowered', 5, 'world:food/550'),
  ('ev:food550_water_activity_lowered', 'ev:food550_microbes_slow', 6, 'world:food/550'),
  ('ev:food550_preservative_added', 'ev:food550_spoilage_slowed', 7, 'world:food/550'),
  ('ev:food550_product_packaged', 'ev:food550_spoilage_slowed', 8, 'world:food/550'),
  ('ev:food550_product_heated', 'ev:food550_spoilage_slowed', 9, 'world:food/550'),
  ('ev:food550_product_cooled', 'ev:food550_spoilage_slowed', 10, 'world:food/550');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food_recipe', 'world:food/550'),
  ('dom:technology.food', 'obj:food_formulation', 'world:food/550'),
  ('dom:technology.food', 'obj:food_ingredient', 'world:food/550'),
  ('dom:technology.food', 'obj:food_protein', 'world:food/550'),
  ('dom:technology.food', 'obj:food_carbohydrate', 'world:food/550'),
  ('dom:technology.food', 'obj:food_fat', 'world:food/550'),
  ('dom:technology.food', 'obj:food_preservative', 'world:food/550'),
  ('dom:technology.food', 'obj:food_thermal_process', 'world:food/550'),
  ('dom:technology.food', 'obj:food_refrigeration', 'world:food/550'),
  ('dom:technology.food', 'obj:food_process', 'world:food/550'),
  ('dom:technology.food', 'obj:food_water_activity', 'world:food/550'),
  ('dom:technology.food', 'obj:food_dryer', 'world:food/550'),
  ('dom:technology.food', 'obj:food_packaging_material', 'world:food/550'),
  ('dom:technology.food', 'obj:food_control_point', 'world:food/550'),
  ('dom:technology.food', 'obj:food_supply_chain', 'world:food/550'),
  ('dom:technology.food', 'obj:food_culture', 'world:food/550'),
  ('dom:technology.food', 'obj:food_enzyme', 'world:food/550'),
  ('dom:technology.food', 'obj:food_pathogen', 'world:food/550'),
  ('dom:technology.food', 'obj:bacteria', 'world:food/550'),
  ('dom:technology.food', 'obj:food_batch', 'world:food/550'),
  ('dom:technology.food', 'obj:food', 'world:food/550'),
  ('dom:technology.food', 'obj:food_product', 'world:food/550');
