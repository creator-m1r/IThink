-- Пищевое производство: справочные числа и дальнейшая история области.
-- Метка строк — source = 'world:food/450'.

DELETE FROM rita_measure WHERE source = 'world:food/450';
DELETE FROM rita_history WHERE source = 'world:food/450 — FAO и Codex Alimentarius';
DELETE FROM rita_domain_member WHERE source = 'world:food/450';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:milk', 'fat_fraction', 'массовая доля жира в коровьем молоке', 38, 10, '%', 'типичное содержание жира в коровьем молоке составляет около 3,8 процента', 'kb', 'world:food/450 — FAO, Milk and dairy products in human nutrition'),
  ('obj:milk', 'water_fraction', 'массовая доля воды в коровьем молоке', 873, 10, '%', 'типичное содержание воды в коровьем молоке составляет около 87,3 процента', 'kb', 'world:food/450 — FAO, Milk composition'),
  ('obj:yogurt', 'protein_fraction', 'массовая доля белка в натуральном йогурте', 35, 10, '%', 'типичное содержание белка в натуральном йогурте составляет около 3,5 процента', 'kb', 'world:food/450 — USDA FoodData Central'),
  ('obj:yogurt', 'final_acidity', 'кислотность готового йогурта', 45, 10, 'pH', 'кислотность готового йогурта обычно находится около значения pH 4,5', 'kb', 'world:food/450 — Codex Alimentarius, CXS 243-2003'),
  ('obj:bread', 'moisture_fraction', 'массовая доля влаги в пшеничном хлебе', 40, 100, '%', 'массовая доля влаги в пшеничном хлебе часто составляет около 40 процентов', 'kb', 'world:food/450 — USDA FoodData Central'),
  ('obj:bread', 'salt_fraction', 'массовая доля соли в пшеничном хлебе', 15, 10, '%', 'массовая доля соли в рецептуре пшеничного хлеба часто составляет около 1,5 процента', 'kb', 'world:food/450 — Codex Alimentarius, CXC 1-1969'),
  ('obj:food_dehydration', 'water_removal_fraction', 'доля удаляемой воды при сушке пищевого продукта', 80, 100, '%', 'при сушке многих пищевых продуктов удаляют около 80 процентов исходной воды', 'kb', 'world:food/450 — FAO, Fruit and vegetable processing'),
  ('obj:food_emulsion', 'continuous_phase_fraction', 'доля непрерывной фазы пищевой эмульсии', 70, 100, '%', 'в типичной пищевой эмульсии непрерывная фаза может занимать около 70 процентов объёма', 'kb', 'world:food/450 — McClements, Food Emulsions'),
  ('obj:table_salt', 'sodium_fraction', 'массовая доля натрия в хлориде натрия', 393, 1000, '%', 'натрий составляет около 39,3 процента массы хлорида натрия', 'kb', 'world:food/450 — National Academies, Dietary Reference Intakes'),
  ('obj:food_yield', 'byproduct_fraction', 'доля побочных продуктов при переработке сырья', 20, 100, '%', 'при некоторых видах переработки около 20 процентов массы сырья образует побочные продукты', 'kb', 'world:food/450 — FAO, Food processing and value addition'),
  ('obj:food_shelf_life', 'frozen_shelf_life', 'ориентировочный срок хранения замороженного пищевого продукта', 365, 1, 'сут', 'для ряда замороженных продуктов ориентировочный срок хранения составляет около 365 суток', 'kb', 'world:food/450 — USDA, Cold Food Storage Chart'),
  ('obj:food_refrigeration', 'cold_chain_limit', 'верхний ориентир температуры холодильной цепи', 5, 1, '°C', 'температура около 5 градусов Цельсия используется как ориентир холодовой цепи для скоропортящихся продуктов', 'kb', 'world:food/450 — Codex Alimentarius, CXC 1-1969');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.food', 47, 2039, '2039', 'В 2039 году пищевые предприятия будут точнее связывать состав продукта с условиями его хранения.', 'obj:food_process', 'world:food/450 — FAO, The State of Food and Agriculture'),
  ('dom:technology.food', 48, 2040, '2040', 'В 2040 году цифровой контроль пищевой цепи будет объединять данные о сырье, переработке и транспортировке.', 'obj:food_supply_chain', 'world:food/450 — FAO и WHO, Codex Alimentarius'),
  ('dom:technology.food', 49, 2041, '2041', 'В 2041 году предприятия будут сокращать расход воды за счёт более точного управления мойкой и переработкой сырья.', 'obj:food_industry', 'world:food/450 — FAO, The State of Food and Agriculture'),
  ('dom:technology.food', 50, 2042, '2042', 'В 2042 году пищевые технологии будут шире использовать побочные продукты как сырьё для новых продуктов.', 'obj:food_byproduct', 'world:food/450 — FAO, Food processing and value addition'),
  ('dom:technology.food', 51, 2043, '2043', 'В 2043 году системы прослеживаемости будут подтверждать происхождение и режимы обработки отдельных партий.', 'obj:food_traceability', 'world:food/450 — FAO и WHO, Codex Alimentarius'),
  ('dom:technology.food', 52, 2044, '2044', 'В 2044 году развитие пищевого производства будет сочетать безопасность, сохранение качества и снижение потерь.', 'obj:food_industry', 'world:food/450 — FAO, The State of Food and Agriculture');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:milk', 'world:food/450'),
  ('dom:technology.food', 'obj:yogurt', 'world:food/450'),
  ('dom:technology.food', 'obj:bread', 'world:food/450'),
  ('dom:technology.food', 'obj:food_dehydration', 'world:food/450'),
  ('dom:technology.food', 'obj:food_emulsion', 'world:food/450'),
  ('dom:technology.food', 'obj:table_salt', 'world:food/450'),
  ('dom:technology.food', 'obj:food_yield', 'world:food/450'),
  ('dom:technology.food', 'obj:food_shelf_life', 'world:food/450'),
  ('dom:technology.food', 'obj:food_refrigeration', 'world:food/450'),
  ('dom:technology.food', 'obj:food_process', 'world:food/450'),
  ('dom:technology.food', 'obj:food_supply_chain', 'world:food/450'),
  ('dom:technology.food', 'obj:food_byproduct', 'world:food/450'),
  ('dom:technology.food', 'obj:food_traceability', 'world:food/450'),
  ('dom:technology.food', 'obj:food_industry', 'world:food/450');
