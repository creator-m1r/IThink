-- Связи и причины пищевой технологии: состав, обработка, хранение и безопасность.
-- Метка строк — source = 'world:food/250'.
-- Источники: FAO, Codex Alimentarius и учебные руководства по пищевой технологии.

DELETE FROM rita_relation WHERE source = 'world:food/250';
DELETE FROM rita_event WHERE source = 'world:food/250';
DELETE FROM rita_causal WHERE source = 'world:food/250';
DELETE FROM rita_essence WHERE source = 'world:food/250';
DELETE FROM rita_domain_member WHERE source = 'world:food/250';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_recipe', 'has_part', 'obj:food_ingredient', NULL, 2, 'kb', 'world:food/250', 'kb'),
  ('obj:food_ingredient', 'made_of', 'obj:substance', NULL, 2, 'kb', 'world:food/250', 'kb'),
  ('obj:food_ingredient', 'used_for', 'act:process', NULL, 3, 'kb', 'world:food/250', 'kb'),
  ('obj:food_formulation', 'has_part', 'obj:food_ingredient', NULL, 1, 'kb', 'world:food/250', 'kb'),
  ('obj:food_formulation', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/250', 'kb'),
  ('obj:food_enzyme', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/250', 'kb'),
  ('obj:food_culture', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/250', 'kb'),
  ('obj:food_preservative', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/250', 'kb'),
  ('obj:food_thermal_process', 'has_quality', 'obj:temperature', NULL, 2, 'kb', 'world:food/250', 'kb'),
  ('obj:food_refrigeration', 'has_quality', 'obj:temperature', NULL, 2, 'kb', 'world:food/250', 'kb'),
  ('obj:food_dryer', 'used_for', 'act:process', NULL, 3, 'kb', 'world:food/250', 'kb'),
  ('obj:food_packaging_material', 'used_for', 'act:process', NULL, 4, 'kb', 'world:food/250', 'kb'),
  ('obj:food_packaging_material', 'made_of', 'obj:material', NULL, 2, 'kb', 'world:food/250', 'kb'),
  ('obj:food_water_activity', 'has_quality', 'obj:temperature', NULL, 3, 'kb', 'world:food/250', 'kb'),
  ('obj:food_water_activity', 'measured_in', 'obj:percent', NULL, 3, 'kb', 'world:food/250', 'kb'),
  ('obj:food_protein', 'part_of', 'obj:food_ingredient', NULL, 2, 'kb', 'world:food/250', 'kb'),
  ('obj:food_carbohydrate', 'part_of', 'obj:food_ingredient', NULL, 2, 'kb', 'world:food/250', 'kb'),
  ('obj:food_fat', 'part_of', 'obj:food_ingredient', NULL, 2, 'kb', 'world:food/250', 'kb'),
  ('obj:food_preservative', 'part_of', 'obj:food_ingredient', NULL, 3, 'kb', 'world:food/250', 'kb'),
  ('obj:food_control_point', 'part_of', 'obj:food_process', NULL, 25, 'kb', 'world:food/250', 'kb'),
  ('obj:food_supply_chain', 'has_part', 'obj:food_packaging_material', NULL, 3, 'kb', 'world:food/250', 'kb'),
  ('obj:food_supply_chain', 'has_part', 'obj:food_refrigeration', NULL, 4, 'kb', 'world:food/250', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:food250_recipe_sets_composition', 'obj:food_recipe', 'sg', 'определять/определить', 'состав:acc_sg', 0, NULL, 'world:food/250'),
  ('ev:food250_ingredient_added', 'obj:food_ingredient', 'sg', 'вводить/ввести', 'продукт:acc_sg', 0, NULL, 'world:food/250'),
  ('ev:food250_product_heated', 'obj:food_thermal_process', 'sg', 'нагревать/нагреть', 'продукт:acc_sg', 0, NULL, 'world:food/250'),
  ('ev:food250_product_cooled', 'obj:food_refrigeration', 'sg', 'охлаждать/охладить', 'продукт:acc_sg', 0, NULL, 'world:food/250'),
  ('ev:food250_moisture_removed', 'obj:food_dryer', 'sg', 'удалять/удалить', 'влага:gen_sg', 0, NULL, 'world:food/250'),
  ('ev:food250_product_frozen', 'obj:food_freezer', 'sg', 'замораживать/заморозить', 'продукт:acc_sg', 0, NULL, 'world:food/250'),
  ('ev:food250_fermentation_started', 'obj:food_culture', 'sg', 'вызывать/вызвать', 'брожение:acc_sg', 0, NULL, 'world:food/250'),
  ('ev:food250_transformation_accelerated', 'obj:food_enzyme', 'sg', 'ускорять/ускорить', 'превращение:acc_sg', 0, NULL, 'world:food/250'),
  ('ev:food250_spoilage_slowed', 'obj:food_preservative', 'sg', 'замедлять/замедлить', 'порча:gen_sg', 0, NULL, 'world:food/250'),
  ('ev:food250_product_protected', 'obj:food_packaging_material', 'sg', 'защищать/защитить', 'продукт:acc_sg', 0, NULL, 'world:food/250'),
  ('ev:food250_growth_limited', 'obj:food_water_activity', 'sg', 'ограничивать/ограничить', 'рост:acc_sg', 0, NULL, 'world:food/250'),
  ('ev:food250_hazard_found', 'obj:food_control_point', 'sg', 'выявлять/выявить', 'опасность:acc_sg', 0, NULL, 'world:food/250');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:food250_recipe_sets_composition', 'ev:food250_ingredient_added', 1, 'world:food/250'),
  ('ev:food250_ingredient_added', 'ev:food250_product_heated', 1, 'world:food/250'),
  ('ev:food250_product_heated', 'ev:food250_spoilage_slowed', 2, 'world:food/250'),
  ('ev:food250_product_cooled', 'ev:food250_spoilage_slowed', 1, 'world:food/250'),
  ('ev:food250_moisture_removed', 'ev:food250_growth_limited', 1, 'world:food/250'),
  ('ev:food250_product_frozen', 'ev:food250_growth_limited', 2, 'world:food/250'),
  ('ev:food250_fermentation_started', 'ev:food250_transformation_accelerated', 1, 'world:food/250'),
  ('ev:food250_transformation_accelerated', 'ev:food250_spoilage_slowed', 3, 'world:food/250'),
  ('ev:food250_spoilage_slowed', 'ev:food250_product_protected', 1, 'world:food/250'),
  ('ev:food250_product_protected', 'ev:food250_hazard_found', 1, 'world:food/250'),
  ('ev:food250_growth_limited', 'ev:food250_hazard_found', 2, 'world:food/250');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_recipe', 5, 'fact', 'fact', '', 'Пищевая рецептура определяет состав продукта и порядок внесения ингредиентов.', 'world:food/250'),
  ('obj:food_ingredient', 5, 'fact', 'fact', '', 'Пищевой ингредиент вводят в продукт на установленном этапе обработки.', 'world:food/250'),
  ('obj:food_thermal_process', 5, 'fact', 'fact', '', 'Тепловой пищевой процесс изменяет температуру продукта и свойства его компонентов.', 'world:food/250'),
  ('obj:food_refrigeration', 5, 'fact', 'fact', '', 'Охлаждение пищевого продукта обычно замедляет размножение многих микроорганизмов.', 'world:food/250'),
  ('obj:food_dryer', 5, 'fact', 'fact', '', 'Пищевая сушилка удаляет влагу и уменьшает доступность воды в продукте.', 'world:food/250'),
  ('obj:food_culture', 5, 'fact', 'fact', '', 'Заквасочная культура запускает управляемое брожение пищевого сырья.', 'world:food/250'),
  ('obj:food_enzyme', 5, 'fact', 'fact', '', 'Пищевой фермент ускоряет определённое превращение компонентов сырья.', 'world:food/250'),
  ('obj:food_preservative', 5, 'fact', 'fact', '', 'Пищевой консервант замедляет порчу продукта микроорганизмами.', 'world:food/250'),
  ('obj:food_packaging_material', 5, 'fact', 'fact', '', 'Упаковочный пищевой материал отделяет продукт от внешней среды.', 'world:food/250'),
  ('obj:food_water_activity', 5, 'fact', 'fact', '', 'Активность воды влияет на рост микроорганизмов и скорость химических реакций в продукте.', 'world:food/250');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food_recipe', 'world:food/250'),
  ('dom:technology.food', 'obj:food_ingredient', 'world:food/250'),
  ('dom:technology.food', 'obj:food_formulation', 'world:food/250'),
  ('dom:technology.food', 'obj:food_enzyme', 'world:food/250'),
  ('dom:technology.food', 'obj:food_culture', 'world:food/250'),
  ('dom:technology.food', 'obj:food_preservative', 'world:food/250'),
  ('dom:technology.food', 'obj:food_thermal_process', 'world:food/250'),
  ('dom:technology.food', 'obj:food_refrigeration', 'world:food/250'),
  ('dom:technology.food', 'obj:food_freezer', 'world:food/250'),
  ('dom:technology.food', 'obj:food_dryer', 'world:food/250'),
  ('dom:technology.food', 'obj:food_packaging_material', 'world:food/250'),
  ('dom:technology.food', 'obj:food_water_activity', 'world:food/250'),
  ('dom:technology.food', 'obj:food_acidity', 'world:food/250'),
  ('dom:technology.food', 'obj:food_protein', 'world:food/250'),
  ('dom:technology.food', 'obj:food_carbohydrate', 'world:food/250'),
  ('dom:technology.food', 'obj:food_fat', 'world:food/250'),
  ('dom:technology.food', 'obj:food_control_point', 'world:food/250'),
  ('dom:technology.food', 'obj:food_process', 'world:food/250'),
  ('dom:technology.food', 'obj:food_supply_chain', 'world:food/250'),
  ('dom:technology.food', 'obj:food', 'world:food/250');
