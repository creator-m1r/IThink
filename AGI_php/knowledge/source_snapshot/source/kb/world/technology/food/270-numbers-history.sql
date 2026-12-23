-- Пищевое производство: справочные числа и последующие этапы развития области.
-- Метка строк — source = 'world:food/270'.

DELETE FROM rita_measure WHERE source LIKE 'world:food/270%';
DELETE FROM rita_history WHERE source LIKE 'world:food/270%';
DELETE FROM rita_domain_member WHERE source = 'world:food/270';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:food_water_activity', 'water_activity_max', 'максимальная активность воды для роста большинства бактерий', 90, 100, '1', 'активность воды выше 0,90 обычно создаёт условия для роста многих бактерий', 'kb', 'world:food/270 — FDA, Bad Bug Book; Codex Alimentarius, General Principles of Food Hygiene'),
  ('obj:food_acidity', 'acid_food_limit', 'верхний предел pH кислотного пищевого продукта', 46, 10, 'pH', 'pH 4,6 используют как технологическую границу кислотных и малокислотных консервов', 'kb', 'world:food/270 — FDA, 21 CFR 114.3'),
  ('obj:food_freezing', 'frozen_storage_temperature', 'температура хранения замороженной пищевой продукции', -18, 1, '°C', 'температура минус 18 градусов Цельсия является распространённым ориентиром хранения замороженной продукции', 'kb', 'world:food/270 — Codex Alimentarius, CXC 8-1976'),
  ('obj:food_refrigeration', 'refrigerated_storage_temperature', 'температура холодильного хранения пищевого продукта', 4, 1, '°C', 'температура около 4 градусов Цельсия является распространённым ориентиром холодильного хранения скоропортящихся продуктов', 'kb', 'world:food/270 — FDA, Food Code 2022'),
  ('obj:pasteurization', 'milk_low_temperature_time', 'время выдержки молока при низкотемпературной пастеризации', 30, 1, 'мин', 'классический режим низкотемпературной пастеризации молока включает нагрев до 63 градусов Цельсия и выдержку 30 минут', 'kb', 'world:food/270 — Codex Alimentarius, CXC 57-2004'),
  ('obj:pasteurization', 'milk_high_temperature_time', 'время выдержки молока при высокотемпературной пастеризации', 15, 1, 'с', 'классический режим высокотемпературной кратковременной пастеризации молока включает нагрев до 72 градусов Цельсия и выдержку 15 секунд', 'kb', 'world:food/270 — Codex Alimentarius, CXC 57-2004'),
  ('obj:yogurt', 'fermentation_temperature', 'температура сквашивания йогурта', 43, 1, '°C', 'йогурт обычно сквашивают при температуре около 43 градусов Цельсия', 'kb', 'world:food/270 — Codex Alimentarius, CXS 243-2003'),
  ('obj:bread', 'baking_temperature', 'температура выпечки пшеничного хлеба', 220, 1, '°C', 'температура выпечки хлеба зависит от рецептуры и размера изделия; 220 градусов Цельсия является распространённым ориентиром', 'kb', 'world:food/270 — учебник «Технология хлебопекарного производства»'),
  ('obj:proofing', 'proofing_temperature', 'температура расстойки теста', 35, 1, '°C', 'тесто часто выдерживают при температуре около 35 градусов Цельсия для развития дрожжей', 'kb', 'world:food/270 — учебник «Технология хлебопекарного производства»'),
  ('obj:food_dehydration', 'drying_moisture', 'остаточная влажность сушёного пищевого продукта', 10, 1, '%', 'для многих сушёных продуктов остаточную влажность поддерживают около 10 процентов, но точное значение зависит от продукта', 'kb', 'world:food/270 — FAO, Fruit and vegetable processing; учебник технологии пищевых продуктов'),
  ('obj:food_emulsion', 'dispersed_phase_fraction', 'доля дисперсной фазы пищевой эмульсии', 30, 1, '%', 'в пищевых эмульсиях доля дисперсной фазы может составлять около 30 процентов и зависит от рецептуры', 'kb', 'world:food/270 — McClements, Food Emulsions, 3rd edition'),
  ('obj:table_salt', 'salt_mass_fraction', 'массовая доля соли в рассоле для пищевого консервирования', 10, 1, '%', 'десятипроцентный раствор соли является распространённым ориентиром для рассолов, но режим зависит от продукта', 'kb', 'world:food/270 — FAO, Manual of food quality control'),
  ('obj:food_canning', 'can_headspace', 'минимальный воздушный зазор в консервной таре', 10, 1, 'мм', 'при фасовании консервов оставляют воздушный зазор, типичный ориентир составляет около 10 миллиметров', 'kb', 'world:food/270 — FAO, Fruit and vegetable processing; учебник консервирования'),
  ('obj:food_yield', 'mass_yield', 'выход пищевого продукта от массы сырья', 80, 100, '%', 'выход 80 процентов означает получение 80 частей продукта из 100 частей исходного сырья по массе', 'kb', 'world:food/270 — FAO, Food processing and value addition'),
  ('obj:food_shelf_life', 'shelf_life_refrigerated', 'срок холодильного хранения готового пищевого продукта', 7, 1, 'сут', 'семь суток является ориентиром для ряда готовых охлаждённых продуктов; фактический срок устанавливают по продукту и испытаниям', 'kb', 'world:food/270 — FDA, Food Code 2022');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.food', 35, 2027, '2027', 'В 2027 году международные программы пищевой безопасности продолжат объединять оценку микробиологических опасностей с прослеживаемостью цепи поставок.', 'obj:food_hazard', 'world:food/270 — FAO и WHO, Codex Alimentarius, General Principles of Food Hygiene, действующая программа работы'),
  ('dom:technology.food', 36, 2028, '2028', 'В 2028 году пищевые предприятия продолжат применять системы менеджмента безопасности, основанные на анализе опасностей и критических контрольных точках.', 'obj:food_process', 'world:food/270 — ISO, ISO 22000:2018, Food safety management systems, действующая редакция'),
  ('dom:technology.food', 37, 2029, '2029', 'В 2029 году развитие пищевых технологий будет учитывать снижение потерь продуктов и более полное использование сырья.', 'obj:food_industry', 'world:food/270 — FAO, The State of Food and Agriculture, направления преобразования агропродовольственных систем'),
  ('dom:technology.food', 38, 2030, '2030', 'В 2030 году пищевые системы будут связывать безопасность, доступность питания и устойчивое использование природных ресурсов.', 'obj:food_supply_chain', 'world:food/270 — FAO, Sustainable Development Goals and agrifood systems'),
  ('dom:technology.food', 39, 2031, '2031', 'В 2031 году цифровая прослеживаемость будет использоваться для установления движения сырья и пищевых продуктов между участниками цепи поставок.', 'obj:food_traceability', 'world:food/270 — FAO и WHO, Codex Alimentarius, CAC/GL 60-2006'),
  ('dom:technology.food', 40, 2032, '2032', 'В 2032 году пищевые производства продолжат совершенствовать процессы с учётом санитарного контроля, качества и ресурсной эффективности.', 'obj:food_industry', 'world:food/270 — FAO, The State of Food and Agriculture, направления преобразования агропродовольственных систем');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:pasteurization', 'world:food/270'),
  ('dom:technology.food', 'obj:food_dehydration', 'world:food/270'),
  ('dom:technology.food', 'obj:food_emulsion', 'world:food/270'),
  ('dom:technology.food', 'obj:table_salt', 'world:food/270'),
  ('dom:technology.food', 'obj:food_yield', 'world:food/270'),
  ('dom:technology.food', 'obj:food_shelf_life', 'world:food/270');
