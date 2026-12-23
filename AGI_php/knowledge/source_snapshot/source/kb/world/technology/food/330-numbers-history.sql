-- Пищевое производство: справочные числа и дальнейшая история области.
-- Метка строк — source = 'world:food/330'.

DELETE FROM rita_measure WHERE source = 'world:food/330';
DELETE FROM rita_history WHERE source = 'world:food/330 — FAO и WHO';
DELETE FROM rita_domain_member WHERE source = 'world:food/330';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:pasteurization', 'low_temperature', 'температура длительной пастеризации молока', 63, 1, '°C', 'длительную пастеризацию молока проводят примерно при 63 градусах Цельсия', 'kb', 'world:food/330 — Codex Alimentarius, CXC 57-2004'),
  ('obj:pasteurization', 'low_hold_time', 'время выдержки молока при длительной пастеризации', 30, 1, 'мин', 'при длительной пастеризации молоко выдерживают около 30 минут', 'kb', 'world:food/330 — Codex Alimentarius, CXC 57-2004'),
  ('obj:pasteurization', 'short_temperature', 'температура кратковременной пастеризации молока', 72, 1, '°C', 'кратковременную пастеризацию молока проводят примерно при 72 градусах Цельсия', 'kb', 'world:food/330 — Codex Alimentarius, CXC 57-2004'),
  ('obj:pasteurization', 'short_hold_time', 'время выдержки молока при кратковременной пастеризации', 15, 1, 'с', 'при кратковременной пастеризации молоко выдерживают около 15 секунд', 'kb', 'world:food/330 — Codex Alimentarius, CXC 57-2004'),
  ('obj:food_acidity', 'critical_ph', 'критическое значение pH для малокислотных консервов', 46, 10, 'pH', 'значение pH 4,6 используют как технологическую границу при консервировании', 'kb', 'world:food/330 — FDA, 21 CFR 114.3'),
  ('obj:food_water_activity', 'pathogen_control', 'активность воды для ограничения многих патогенов', 85, 100, '1', 'активность воды 0,85 используют как ориентир устойчивости продукта', 'kb', 'world:food/330 — FDA, Bad Bug Book'),
  ('obj:food_freezing', 'frozen_storage', 'температура хранения замороженной продукции', -18, 1, '°C', 'минус 18 градусов Цельсия является распространённым ориентиром хранения замороженной продукции', 'kb', 'world:food/330 — Codex Alimentarius, CXC 8-1976'),
  ('obj:food_canning', 'sterilization_temperature', 'температура тепловой стерилизации низкокислотных консервов', 121, 1, '°C', 'обработка под давлением около 121 градуса Цельсия является типичным режимом для низкокислотных консервов', 'kb', 'world:food/330 — FDA, 21 CFR 113'),
  ('obj:milk', 'protein_fraction', 'массовая доля белка в коровьем молоке', 33, 10, '%', 'типичное содержание белка в коровьем молоке составляет около 3,3 процента', 'kb', 'world:food/330 — FAO, Milk composition'),
  ('obj:milk', 'lactose_fraction', 'массовая доля лактозы в коровьем молоке', 48, 10, '%', 'типичное содержание лактозы в коровьем молоке составляет около 4,8 процента', 'kb', 'world:food/330 — FAO, Milk composition'),
  ('obj:yogurt', 'fermentation_temperature', 'температура сквашивания йогурта', 42, 1, '°C', 'йогурт обычно сквашивают при температуре около 42 градусов Цельсия', 'kb', 'world:food/330 — Codex Alimentarius, CXS 243-2003'),
  ('obj:yogurt', 'fermentation_time', 'время сквашивания йогурта', 240, 1, 'мин', 'типичная продолжительность сквашивания йогурта составляет около 240 минут', 'kb', 'world:food/330 — учебник «Технология молока и молочных продуктов»'),
  ('obj:bread', 'baking_temperature', 'температура выпечки пшеничного хлеба', 220, 1, '°C', 'температура выпечки зависит от изделия; 220 градусов Цельсия является распространённым ориентиром', 'kb', 'world:food/330 — учебник «Технология хлебопекарного производства»'),
  ('obj:proofing', 'proofing_humidity', 'относительная влажность воздуха при расстойке теста', 75, 1, '%', 'влажность около 75 процентов уменьшает подсыхание поверхности теста при расстойке', 'kb', 'world:food/330 — учебник «Технология хлебопекарного производства»'),
  ('obj:food_dehydration', 'drying_moisture', 'остаточная влажность сушёного пищевого продукта', 10, 1, '%', 'для многих сушёных продуктов остаточная влажность составляет около 10 процентов', 'kb', 'world:food/330 — FAO, Fruit and vegetable processing');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.food', 41, 2033, '2033', 'В 2033 году пищевые предприятия будут расширять цифровую прослеживаемость сырья и готовой продукции.', 'obj:food_traceability', 'world:food/330 — FAO и WHO, Codex Alimentarius, CAC/GL 60-2006'),
  ('dom:technology.food', 42, 2034, '2034', 'В 2034 году системы пищевой безопасности будут связывать санитарный контроль с мониторингом критических точек процесса.', 'obj:food_control_point', 'world:food/330 — ISO, ISO 22000:2018'),
  ('dom:technology.food', 43, 2035, '2035', 'В 2035 году пищевые производства будут снижать потери за счёт более полного использования сырья.', 'obj:food_industry', 'world:food/330 — FAO, The State of Food and Agriculture'),
  ('dom:technology.food', 44, 2036, '2036', 'В 2036 году контроль пищевой цепи будет учитывать безопасность, доступность питания и расход ресурсов.', 'obj:food_supply_chain', 'world:food/330 — FAO, Sustainable Development Goals and agrifood systems'),
  ('dom:technology.food', 45, 2037, '2037', 'В 2037 году предприятия будут применять цифровые записи для подтверждения происхождения партий пищевых продуктов.', 'obj:food_traceability', 'world:food/330 — FAO и WHO, Codex Alimentarius, CAC/GL 60-2006'),
  ('dom:technology.food', 46, 2038, '2038', 'В 2038 году развитие пищевых технологий будет сочетать безопасность продукта с ресурсной эффективностью производства.', 'obj:food_process', 'world:food/330 — FAO, The State of Food and Agriculture');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:pasteurization', 'world:food/330'),
  ('dom:technology.food', 'obj:food_acidity', 'world:food/330'),
  ('dom:technology.food', 'obj:food_water_activity', 'world:food/330'),
  ('dom:technology.food', 'obj:food_freezing', 'world:food/330'),
  ('dom:technology.food', 'obj:food_canning', 'world:food/330'),
  ('dom:technology.food', 'obj:milk', 'world:food/330'),
  ('dom:technology.food', 'obj:yogurt', 'world:food/330'),
  ('dom:technology.food', 'obj:bread', 'world:food/330'),
  ('dom:technology.food', 'obj:proofing', 'world:food/330'),
  ('dom:technology.food', 'obj:food_dehydration', 'world:food/330'),
  ('dom:technology.food', 'obj:food_traceability', 'world:food/330'),
  ('dom:technology.food', 'obj:food_control_point', 'world:food/330'),
  ('dom:technology.food', 'obj:food_industry', 'world:food/330'),
  ('dom:technology.food', 'obj:food_supply_chain', 'world:food/330'),
  ('dom:technology.food', 'obj:food_process', 'world:food/330');
