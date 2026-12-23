-- Пищевые технологии: справочные числа и дальнейшая история области.
-- Метка строк — source = 'world:food/570'.

DELETE FROM rita_measure WHERE source = 'world:food/570';
DELETE FROM rita_history WHERE source LIKE 'world:food/570%';
DELETE FROM rita_domain_member WHERE source = 'world:food/570';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:food_protein', 'energy_value', 'энергетическая ценность пищевого белка', 4, 1, 'ккал/г', 'энергетическая ценность пищевого белка составляет около 4 килокалорий на грамм', 'kb', 'world:food/570 — FAO, Food energy: methods of analysis and conversion factors'),
  ('obj:food_carbohydrate', 'energy_value', 'энергетическая ценность пищевого углевода', 4, 1, 'ккал/г', 'энергетическая ценность усвояемого пищевого углевода составляет около 4 килокалорий на грамм', 'kb', 'world:food/570 — FAO, Food energy: methods of analysis and conversion factors'),
  ('obj:food_fat', 'energy_value', 'энергетическая ценность пищевого жира', 9, 1, 'ккал/г', 'энергетическая ценность пищевого жира составляет около 9 килокалорий на грамм', 'kb', 'world:food/570 — FAO, Food energy: methods of analysis and conversion factors'),
  ('obj:food_water_activity', 'reference_value', 'ориентировочная активность воды для ограничения многих патогенов', 85, 100, '1', 'активность воды 0,85 используют как ориентир при оценке устойчивости продукта к росту многих патогенов', 'kb', 'world:food/570 — FDA, Bad Bug Book'),
  ('obj:milk', 'calcium_content', 'содержание кальция в коровьем молоке', 120, 1, 'мг/100 г', 'в коровьем молоке содержится около 120 миллиграммов кальция на 100 граммов', 'kb', 'world:food/570 — USDA FoodData Central'),
  ('obj:yogurt', 'lactic_acid_bacteria', 'число основных групп молочнокислых бактерий в йогурте', 2, 1, 'шт', 'традиционный йогурт получают с участием двух основных видов молочнокислых бактерий', 'kb', 'world:food/570 — Codex Alimentarius, CXS 243-2003'),
  ('obj:bread', 'energy_value', 'энергетическая ценность пшеничного хлеба', 265, 1, 'ккал/100 г', 'энергетическая ценность пшеничного хлеба составляет около 265 килокалорий на 100 граммов', 'kb', 'world:food/570 — USDA FoodData Central'),
  ('obj:food_refrigeration', 'storage_temperature', 'температура охлаждённого хранения скоропортящегося продукта', 4, 1, '°C', 'температура около 4 градусов Цельсия является распространённым ориентиром охлаждённого хранения скоропортящихся продуктов', 'kb', 'world:food/570 — Codex Alimentarius, General Principles of Food Hygiene, CXC 1-1969'),
  ('obj:food_freezing', 'storage_temperature', 'температура хранения замороженного продукта', -18, 1, '°C', 'температура минус 18 градусов Цельсия является распространённым ориентиром хранения замороженных продуктов', 'kb', 'world:food/570 — Codex Alimentarius, General Principles of Food Hygiene, CXC 1-1969'),
  ('obj:food_dehydration', 'residual_moisture', 'остаточная влажность сушёного продукта', 10, 1, '%', 'для многих сушёных пищевых продуктов остаточная влажность составляет около 10 процентов', 'kb', 'world:food/570 — FAO, Fruit and vegetable processing'),
  ('obj:food_frying', 'oil_temperature', 'температура жира при жарке продукта', 180, 1, '°C', 'температура жира при жарке многих пищевых продуктов находится около 180 градусов Цельсия', 'kb', 'world:food/570 — FAO, Small-scale food processing'),
  ('obj:food_control_point', 'haccp_principles', 'число принципов системы анализа опасностей и критических контрольных точек', 7, 1, 'шт', 'система анализа опасностей и критических контрольных точек основана на семи принципах', 'kb', 'world:food/570 — Codex Alimentarius, General Principles of Food Hygiene, CXC 1-1969');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.food', 59, 2051, '2051', 'В 2051 году цифровая прослеживаемость будет связывать состав сырья, режим обработки и условия хранения партии.', 'obj:food_traceability', 'world:food/570 — FAO и WHO, Codex Alimentarius, Principles for Traceability/Product Tracing'),
  ('dom:technology.food', 60, 2052, '2052', 'В 2052 году пищевые предприятия будут шире применять измерение активности воды для управления устойчивостью продуктов.', 'obj:food_water_activity', 'world:food/570 — FDA, Bad Bug Book; Codex Alimentarius, General Principles of Food Hygiene'),
  ('dom:technology.food', 61, 2053, '2053', 'В 2053 году мягкие режимы переработки будут сочетать сохранение питательных веществ с контролем пищевой безопасности.', 'obj:food_process', 'world:food/570 — FAO, Food processing and value addition'),
  ('dom:technology.food', 62, 2054, '2054', 'В 2054 году повторное использование воды в пищевом производстве будет опираться на санитарный контроль и оценку риска.', 'obj:food_industry', 'world:food/570 — Codex Alimentarius, Guidelines for the safe use and reuse of water in food production and processing'),
  ('dom:technology.food', 63, 2055, '2055', 'В 2055 году предприятия будут точнее оценивать потери сырья и использовать побочные продукты в новых пищевых процессах.', 'obj:food_byproduct', 'world:food/570 — FAO, The State of Food and Agriculture'),
  ('dom:technology.food', 64, 2056, '2056', 'В 2056 году пищевые технологии будут одновременно снижать потери, расход ресурсов и риск загрязнения продуктов.', 'obj:food_industry', 'world:food/570 — FAO, The State of Food and Agriculture');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food_protein', 'world:food/570'),
  ('dom:technology.food', 'obj:food_carbohydrate', 'world:food/570'),
  ('dom:technology.food', 'obj:food_fat', 'world:food/570'),
  ('dom:technology.food', 'obj:food_water_activity', 'world:food/570'),
  ('dom:technology.food', 'obj:milk', 'world:food/570'),
  ('dom:technology.food', 'obj:yogurt', 'world:food/570'),
  ('dom:technology.food', 'obj:bread', 'world:food/570'),
  ('dom:technology.food', 'obj:food_refrigeration', 'world:food/570'),
  ('dom:technology.food', 'obj:food_freezing', 'world:food/570'),
  ('dom:technology.food', 'obj:food_dehydration', 'world:food/570'),
  ('dom:technology.food', 'obj:food_frying', 'world:food/570'),
  ('dom:technology.food', 'obj:food_control_point', 'world:food/570'),
  ('dom:technology.food', 'obj:food_traceability', 'world:food/570'),
  ('dom:technology.food', 'obj:food_process', 'world:food/570'),
  ('dom:technology.food', 'obj:food_industry', 'world:food/570'),
  ('dom:technology.food', 'obj:food_byproduct', 'world:food/570');
