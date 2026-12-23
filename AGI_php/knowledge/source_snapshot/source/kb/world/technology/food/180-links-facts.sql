-- Дополнение связей и фактов о базовых понятиях пищевой технологии.
-- Метка строк — source = 'world:food/180'.
-- Источники: FAO и WHO, Codex Alimentarius; учебные руководства по пищевой технологии.

DELETE FROM rita_relation WHERE source = 'world:food/180';
DELETE FROM rita_essence WHERE source = 'world:food/180';
DELETE FROM rita_domain_member WHERE source = 'world:food/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_ingredient', 'part_of', 'obj:food_recipe', NULL, 1, 'kb', 'world:food/180', 'kb'),
  ('obj:food_ingredient', 'used_for', 'act:process', NULL, 1, 'kb', 'world:food/180', 'kb'),
  ('obj:food_microbiology', 'has_part', 'obj:food_pathogen', NULL, 1, 'kb', 'world:food/180', 'kb'),
  ('obj:food_microbiology', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/180', 'kb'),
  ('obj:food_packaging_material', 'used_for', 'act:process', NULL, 3, 'kb', 'world:food/180', 'kb'),
  ('obj:food_supply_chain', 'has_part', 'obj:food_process', NULL, 1, 'kb', 'world:food/180', 'kb'),
  ('obj:food_supply_chain', 'has_part', 'obj:food_packaging_material', NULL, 2, 'kb', 'world:food/180', 'kb'),
  ('obj:food_thermal_process', 'used_for', 'act:process', NULL, 4, 'kb', 'world:food/180', 'kb'),
  ('obj:food_refrigeration', 'used_for', 'act:process', NULL, 5, 'kb', 'world:food/180', 'kb'),
  ('obj:food_thermal_process', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:food/180', 'kb'),
  ('obj:food_refrigeration', 'has_quality', 'obj:temperature', NULL, 2, 'kb', 'world:food/180', 'kb'),
  ('obj:food_water_activity', 'measured_in', 'obj:percent', NULL, 1, 'kb', 'world:food/180', 'kb'),
  ('obj:food_moisture', 'measured_in', 'obj:percent', NULL, 2, 'kb', 'world:food/180', 'kb'),
  ('obj:food_protein', 'disjoint', 'obj:food_packaging_material', NULL, 1, 'kb', 'world:food/180', 'kb'),
  ('obj:food_carbohydrate', 'disjoint', 'obj:food_packaging_material', NULL, 2, 'kb', 'world:food/180', 'kb'),
  ('obj:food_fat', 'disjoint', 'obj:food_packaging_material', NULL, 3, 'kb', 'world:food/180', 'kb'),
  ('obj:food_thermal_process', 'disjoint', 'obj:food_nutrient', NULL, 1, 'kb', 'world:food/180', 'kb'),
  ('obj:food_refrigeration', 'disjoint', 'obj:food_nutrient', NULL, 2, 'kb', 'world:food/180', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_ingredient', 2, 'fact', 'fact', '', 'Пищевой ингредиент выбирают по рецептуре и вводят в продукт на установленном этапе.', 'world:food/180'),
  ('obj:food_ingredient', 3, 'fact', 'fact', '', 'Ингредиент может быть сырьём, пищевой добавкой или частью готовой смеси.', 'world:food/180'),
  ('obj:food_microbiology', 3, 'fact', 'fact', '', 'Пищевую микробиологию применяют при оценке сырья, технологических процессов и готовых продуктов.', 'world:food/180'),
  ('obj:food_packaging_material', 3, 'fact', 'fact', '', 'Свойства упаковочного материала учитывают при выборе способа наполнения, закрывания и хранения продукта.', 'world:food/180'),
  ('obj:food_thermal_process', 3, 'fact', 'fact', '', 'Режим теплового процесса выбирают с учётом состава продукта и требуемого изменения его свойств.', 'world:food/180'),
  ('obj:food_water_activity', 3, 'fact', 'fact', '', 'Снижение активности воды обычно ограничивает рост части микроорганизмов в продукте.', 'world:food/180'),
  ('obj:food_refrigeration', 3, 'fact', 'fact', '', 'Эффект охлаждения зависит от температуры, длительности хранения и свойств продукта.', 'world:food/180');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food_ingredient', 'world:food/180'),
  ('dom:technology.food', 'obj:food_recipe', 'world:food/180'),
  ('dom:technology.food', 'obj:food_microbiology', 'world:food/180'),
  ('dom:technology.food', 'obj:food_pathogen', 'world:food/180'),
  ('dom:technology.food', 'obj:food_packaging_material', 'world:food/180'),
  ('dom:technology.food', 'obj:food_thermal_process', 'world:food/180'),
  ('dom:technology.food', 'obj:food_refrigeration', 'world:food/180'),
  ('dom:technology.food', 'obj:food_process', 'world:food/180'),
  ('dom:technology.food', 'obj:food_supply_chain', 'world:food/180'),
  ('dom:technology.food', 'obj:food_water_activity', 'world:food/180'),
  ('dom:technology.food', 'obj:food_moisture', 'world:food/180'),
  ('dom:technology.food', 'obj:food_protein', 'world:food/180'),
  ('dom:technology.food', 'obj:food_carbohydrate', 'world:food/180'),
  ('dom:technology.food', 'obj:food_fat', 'world:food/180'),
  ('dom:technology.food', 'obj:food_nutrient', 'world:food/180'),
  ('dom:technology.food', 'obj:food_acidity', 'world:food/180');
