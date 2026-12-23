-- Пищевые технологии: справочные числа и история развития области.
-- Метка строк — source = 'world:food/630'.

DELETE FROM rita_measure WHERE source LIKE 'world:food/630%';
DELETE FROM rita_history WHERE source LIKE 'world:food/630%';
DELETE FROM rita_domain_member WHERE source = 'world:food/630';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:wheat', 'carbohydrate_fraction', 'массовая доля углеводов в зерне пшеницы', 71, 1, '%', 'массовая доля углеводов в зерне пшеницы обычно составляет около 71 процента', 'kb', 'world:food/630 — FAO, Wheat in human nutrition'),
  ('obj:wheat', 'water_fraction', 'массовая доля воды в зерне пшеницы', 13, 1, '%', 'массовая доля воды в сухом зерне пшеницы обычно близка к 13 процентам', 'kb', 'world:food/630 — FAO, Wheat in human nutrition'),
  ('obj:flour', 'water_fraction', 'массовая доля воды в пшеничной муке', 14, 1, '%', 'массовая доля воды в пшеничной муке обычно не превышает около 14 процентов', 'kb', 'world:food/630 — ГОСТ 26574-2017, Мука пшеничная хлебопекарная'),
  ('obj:bread', 'water_fraction', 'массовая доля воды в хлебе', 38, 1, '%', 'массовая доля воды в пшеничном хлебе часто составляет около 38 процентов', 'kb', 'world:food/630 — USDA FoodData Central'),
  ('obj:milk', 'water_fraction', 'массовая доля воды в коровьем молоке', 87, 1, '%', 'массовая доля воды в коровьем молоке обычно близка к 87 процентам', 'kb', 'world:food/630 — FAO, Milk and dairy products in human nutrition'),
  ('obj:milk', 'fat_fraction', 'массовая доля жира в коровьем молоке', 3, 1, '%', 'массовая доля жира в коровьем молоке часто составляет около 3 процентов', 'kb', 'world:food/630 — FAO, Milk and dairy products in human nutrition'),
  ('obj:cheese', 'water_fraction', 'массовая доля воды в твёрдом сыре', 37, 1, '%', 'массовая доля воды в твёрдом сыре часто составляет около 37 процентов', 'kb', 'world:food/630 — USDA FoodData Central'),
  ('obj:yogurt', 'protein_fraction', 'массовая доля белка в натуральном йогурте', 4, 1, '%', 'массовая доля белка в натуральном йогурте обычно близка к 4 процентам', 'kb', 'world:food/630 — USDA FoodData Central'),
  ('obj:food_refrigeration', 'temperature_range', 'температурный ориентир охлаждённого хранения', 0, 1, '°C', 'охлаждённые пищевые продукты обычно хранят при температуре от 0 до 4 градусов Цельсия', 'kb', 'world:food/630 — Codex Alimentarius, General Principles of Food Hygiene, CXC 1-1969'),
  ('obj:food_freezing', 'temperature_range', 'температурный ориентир замороженного хранения', -18, 1, '°C', 'замороженные пищевые продукты обычно хранят при температуре не выше минус 18 градусов Цельсия', 'kb', 'world:food/630 — Codex Alimentarius, General Principles of Food Hygiene, CXC 1-1969'),
  ('obj:food_dehydration', 'water_activity_limit', 'ориентир активности воды для устойчивого хранения', 60, 100, 'aw', 'активность воды ниже 0,60 обычно препятствует размножению большинства микроорганизмов', 'kb', 'world:food/630 — FDA, Bad Bug Book'),
  ('obj:food_frying', 'oil_temperature', 'температура масла при жарке', 170, 1, '°C', 'температура масла при жарке пищевых продуктов обычно находится примерно в диапазоне от 160 до 180 градусов Цельсия', 'kb', 'world:food/630 — FAO, Small-scale food processing');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.food', 59, 2051, '2051', 'В 2051 году предприятия будут точнее измерять потери сырья на каждом этапе пищевого процесса.', 'obj:food_process', 'world:food/630 — FAO, The State of Food and Agriculture'),
  ('dom:technology.food', 60, 2052, '2052', 'В 2052 году цифровая прослеживаемость будет связывать состав сырья с качеством готовой партии.', 'obj:food_traceability', 'world:food/630 — FAO и WHO, Codex Alimentarius, Principles for Traceability/Product Tracing'),
  ('dom:technology.food', 61, 2053, '2053', 'В 2053 году пищевые предприятия будут шире применять датчики для контроля температуры и влажности.', 'obj:food_control_point', 'world:food/630 — Codex Alimentarius, General Principles of Food Hygiene, CXC 1-1969'),
  ('dom:technology.food', 62, 2054, '2054', 'В 2054 году мягкие способы обработки будут помогать сохранять качество продуктов при снижении энергозатрат.', 'obj:food_process', 'world:food/630 — FAO, Food processing and value addition'),
  ('dom:technology.food', 63, 2055, '2055', 'В 2055 году предприятия будут чаще возвращать безопасную воду в технологический цикл.', 'obj:food_industry', 'world:food/630 — Codex Alimentarius, Guidelines for the safe use and reuse of water in food production and processing'),
  ('dom:technology.food', 64, 2056, '2056', 'В 2056 году пищевые технологии будут одновременно уменьшать потери, расход ресурсов и риск загрязнения продуктов.', 'obj:food_industry', 'world:food/630 — FAO, The State of Food and Agriculture');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:wheat', 'world:food/630'),
  ('dom:technology.food', 'obj:flour', 'world:food/630'),
  ('dom:technology.food', 'obj:bread', 'world:food/630'),
  ('dom:technology.food', 'obj:milk', 'world:food/630'),
  ('dom:technology.food', 'obj:cheese', 'world:food/630'),
  ('dom:technology.food', 'obj:yogurt', 'world:food/630'),
  ('dom:technology.food', 'obj:food_refrigeration', 'world:food/630'),
  ('dom:technology.food', 'obj:food_freezing', 'world:food/630'),
  ('dom:technology.food', 'obj:food_dehydration', 'world:food/630'),
  ('dom:technology.food', 'obj:food_frying', 'world:food/630'),
  ('dom:technology.food', 'obj:food_process', 'world:food/630'),
  ('dom:technology.food', 'obj:food_traceability', 'world:food/630'),
  ('dom:technology.food', 'obj:food_control_point', 'world:food/630'),
  ('dom:technology.food', 'obj:food_industry', 'world:food/630');
