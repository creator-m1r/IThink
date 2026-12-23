-- Пищевые технологии: справочные числа и дальнейшая история области.
-- Метка строк — source = 'world:food/510'.

DELETE FROM rita_measure WHERE source LIKE 'world:food/510%';
DELETE FROM rita_history WHERE source LIKE 'world:food/510%';
DELETE FROM rita_domain_member WHERE source = 'world:food/510';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:wheat', 'protein_fraction', 'массовая доля белка в зерне пшеницы', 125, 10, '%', 'массовая доля белка в зерне пшеницы часто находится около 12,5 процента', 'kb', 'world:food/510 — FAO, Wheat in human nutrition'),
  ('obj:flour', 'ash_fraction', 'массовая доля золы в пшеничной муке', 55, 100, '%', 'массовая доля золы в пшеничной хлебопекарной муке не превышает около 0,55 процента', 'kb', 'world:food/510 — ГОСТ 26574-2017, Мука пшеничная хлебопекарная'),
  ('obj:milk', 'lactose_fraction', 'массовая доля лактозы в коровьем молоке', 48, 10, '%', 'массовая доля лактозы в коровьем молоке составляет около 4,8 процента', 'kb', 'world:food/510 — FAO, Milk and dairy products in human nutrition'),
  ('obj:cheese', 'protein_fraction', 'массовая доля белка в твёрдом сыре', 25, 1, '%', 'массовая доля белка в твёрдом сыре часто составляет около 25 процентов', 'kb', 'world:food/510 — USDA FoodData Central'),
  ('obj:yogurt', 'water_fraction', 'массовая доля воды в натуральном йогурте', 88, 1, '%', 'массовая доля воды в натуральном йогурте обычно близка к 88 процентам', 'kb', 'world:food/510 — USDA FoodData Central'),
  ('obj:bread', 'energy_value', 'энергетическая ценность пшеничного хлеба', 265, 1, 'ккал/100 г', 'энергетическая ценность пшеничного хлеба составляет около 265 килокалорий на 100 граммов', 'kb', 'world:food/510 — USDA FoodData Central'),
  ('obj:food_refrigeration', 'storage_temperature', 'температура охлаждения скоропортящегося пищевого продукта', 4, 1, '°C', 'температура около 4 градусов Цельсия является распространённым ориентиром охлаждённого хранения скоропортящихся продуктов', 'kb', 'world:food/510 — Codex Alimentarius, General Principles of Food Hygiene, CXC 1-1969'),
  ('obj:food_freezing', 'storage_temperature', 'температура хранения замороженного пищевого продукта', -18, 1, '°C', 'температура минус 18 градусов Цельсия является распространённым ориентиром хранения замороженных продуктов', 'kb', 'world:food/510 — Codex Alimentarius, General Principles of Food Hygiene, CXC 1-1969'),
  ('obj:food_dehydration', 'residual_moisture', 'остаточная влажность сушёного пищевого продукта', 10, 1, '%', 'для многих сушёных пищевых продуктов остаточная влажность составляет около 10 процентов', 'kb', 'world:food/510 — FAO, Fruit and vegetable processing'),
  ('obj:food_frying', 'oil_temperature', 'температура жарки пищевого продукта', 180, 1, '°C', 'температура жира при жарке многих пищевых продуктов находится около 180 градусов Цельсия', 'kb', 'world:food/510 — FAO, Small-scale food processing'),
  ('obj:food_control_point', 'haccp_principles', 'число принципов системы анализа опасностей и критических контрольных точек', 7, 1, 'шт', 'система анализа опасностей и критических контрольных точек основана на семи принципах', 'kb', 'world:food/510 — Codex Alimentarius, General Principles of Food Hygiene, CXC 1-1969'),
  ('obj:food_shelf_life', 'frozen_storage_period', 'ориентировочный срок хранения замороженного пищевого продукта', 12, 1, 'мес', 'для ряда замороженных продуктов ориентировочный срок хранения составляет около 12 месяцев', 'kb', 'world:food/510 — USDA, Cold Food Storage Chart');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.food', 53, 2045, '2045', 'В 2045 году пищевые предприятия будут точнее связывать параметры переработки с составом сырья и качеством готового продукта.', 'obj:food_process', 'world:food/510 — FAO, The State of Food and Agriculture, направления развития агропродовольственных систем'),
  ('dom:technology.food', 54, 2046, '2046', 'В 2046 году цифровые записи будут объединять сведения о составе, обработке и хранении отдельных партий пищевых продуктов.', 'obj:food_traceability', 'world:food/510 — FAO и WHO, Codex Alimentarius, Principles for Traceability/Product Tracing'),
  ('dom:technology.food', 55, 2047, '2047', 'В 2047 году пищевые производства будут снижать расход воды благодаря повторному использованию воды при соблюдении санитарных требований.', 'obj:food_industry', 'world:food/510 — Codex Alimentarius, Guidelines for the safe use and reuse of water in food production and processing'),
  ('dom:technology.food', 56, 2048, '2048', 'В 2048 году предприятия будут шире применять мягкие способы обработки для сохранения питательных веществ и качества продуктов.', 'obj:food_process', 'world:food/510 — FAO, Food processing and value addition'),
  ('dom:technology.food', 57, 2049, '2049', 'В 2049 году прослеживаемость будет связывать происхождение сырья с режимами обработки и условиями хранения партии.', 'obj:food_supply_chain', 'world:food/510 — FAO и WHO, Codex Alimentarius, Principles for Traceability/Product Tracing'),
  ('dom:technology.food', 58, 2050, '2050', 'В 2050 году пищевые технологии будут сочетать безопасность, снижение потерь и более полное использование сырья.', 'obj:food_industry', 'world:food/510 — FAO, The State of Food and Agriculture, направления развития агропродовольственных систем');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:wheat', 'world:food/510'),
  ('dom:technology.food', 'obj:flour', 'world:food/510'),
  ('dom:technology.food', 'obj:milk', 'world:food/510'),
  ('dom:technology.food', 'obj:cheese', 'world:food/510'),
  ('dom:technology.food', 'obj:yogurt', 'world:food/510'),
  ('dom:technology.food', 'obj:bread', 'world:food/510'),
  ('dom:technology.food', 'obj:food_refrigeration', 'world:food/510'),
  ('dom:technology.food', 'obj:food_freezing', 'world:food/510'),
  ('dom:technology.food', 'obj:food_dehydration', 'world:food/510'),
  ('dom:technology.food', 'obj:food_frying', 'world:food/510'),
  ('dom:technology.food', 'obj:food_control_point', 'world:food/510'),
  ('dom:technology.food', 'obj:food_shelf_life', 'world:food/510'),
  ('dom:technology.food', 'obj:food_process', 'world:food/510'),
  ('dom:technology.food', 'obj:food_traceability', 'world:food/510'),
  ('dom:technology.food', 'obj:food_industry', 'world:food/510'),
  ('dom:technology.food', 'obj:food_supply_chain', 'world:food/510');
