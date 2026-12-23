-- Пищевое производство: справочные числа и новые этапы развития области.
-- Метка строк — source = 'world:food/210'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Codex Alimentarius; FAO и WHO; ISO; ГОСТ 26574-2017 и ГОСТ 31450-2013.

DELETE FROM rita_measure WHERE source LIKE 'world:food/210%';
DELETE FROM rita_history WHERE source LIKE 'world:food/210%';
DELETE FROM rita_domain_member WHERE source = 'world:food/210';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:food_water_activity', 'pathogen_limit', 'порог активности воды для ограничения роста многих патогенов', 85, 100, '1', 'значение активности воды 0,85 используют как ориентир при оценке устойчивости продукта', 'kb', 'world:food/210 — FDA, Bad Bug Book; Codex Alimentarius, General Principles of Food Hygiene'),
  ('obj:food_acidity', 'low_acid_limit', 'верхний предел кислотности малокислотного пищевого продукта', 46, 10, 'pH', 'значение pH 4,6 используют как границу между кислотными и малокислотными продуктами при консервировании', 'kb', 'world:food/210 — FDA, 21 CFR 114.3'),
  ('obj:food_freezing', 'storage_temp', 'температура хранения замороженного пищевого продукта', -18, 1, '°C', 'международно распространённый ориентир для хранения замороженной продукции', 'kb', 'world:food/210 — Codex Alimentarius, CXC 8-1976'),
  ('obj:food_canning', 'retort_temp', 'температура стерилизации консервов в автоклаве', 121, 1, '°C', 'типичный режим тепловой обработки низкокислотных консервов под давлением', 'kb', 'world:food/210 — FDA, 21 CFR 113; учебник «Технология консервирования пищевых продуктов»'),
  ('obj:milk', 'protein_content', 'массовая доля белка в коровьем молоке', 33, 10, '%', 'типичное содержание белка в молоке, зависящее от породы и кормления', 'kb', 'world:food/210 — FAO, Milk composition; ГОСТ 31450-2013'),
  ('obj:milk', 'lactose_content', 'массовая доля лактозы в коровьем молоке', 48, 10, '%', 'типичное содержание молочного сахара в коровьем молоке', 'kb', 'world:food/210 — FAO, Milk composition'),
  ('obj:cream', 'fat_content_medium', 'массовая доля жира в сливках средней жирности', 20, 1, '%', 'распространённое значение жирности питьевых сливок', 'kb', 'world:food/210 — ГОСТ 31451-2013'),
  ('obj:butter', 'moisture_max', 'предельная массовая доля влаги в сливочном масле', 16, 1, '%', 'влага остаётся дисперсной водной фазой в сливочном масле', 'kb', 'world:food/210 — ГОСТ 32261-2013'),
  ('obj:yogurt', 'fermentation_time', 'время сквашивания йогурта', 240, 1, 'мин', 'типичная продолжительность сквашивания при температуре около сорока двух градусов Цельсия', 'kb', 'world:food/210 — учебник «Технология молока и молочных продуктов»'),
  ('obj:bread', 'core_temp', 'температура в центре буханки при окончании выпечки', 96, 1, '°C', 'ориентир готовности пшеничного хлеба по температуре мякиша', 'kb', 'world:food/210 — учебник «Технология хлебопекарного производства»'),
  ('obj:proofing', 'relative_humidity', 'относительная влажность воздуха при расстойке теста', 75, 1, '%', 'влажная среда уменьшает подсыхание поверхности тестовой заготовки', 'kb', 'world:food/210 — учебник «Технология хлебопекарного производства»'),
  ('obj:flour', 'ash_max', 'предельная массовая доля золы в пшеничной хлебопекарной муке', 55, 100, '%', 'показатель минерального остатка муки после сжигания образца', 'kb', 'world:food/210 — ГОСТ 26574-2017'),
  ('obj:wheat', 'storage_moisture', 'предельная влажность зерна пшеницы при хранении', 14, 1, '%', 'ориентир влажности зерна для предотвращения самосогревания при хранении', 'kb', 'world:food/210 — ГОСТ 9353-2016'),
  ('obj:homogenization', 'second_stage_pressure', 'давление второй ступени гомогенизации молока', 3, 1, 'МПа', 'типичное давление второй ступени при двухступенчатой гомогенизации', 'kb', 'world:food/210 — учебник «Технология молока и молочных продуктов»');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.food', 29, 2025, '2025', 'В 2025 году Комиссия «Кодекс Алиментариус» продолжила пересмотр международных стандартов пищевой безопасности и гигиены на основе анализа риска.', 'obj:food_control_point', 'world:food/210 — FAO и WHO, Codex Alimentarius Commission, Programme and standards work, 2025'),
  ('dom:technology.food', 30, 2025, '2025', 'В 2025 году международные рекомендации по пищевой цепи продолжили связывать безопасность продукта с контролем опасностей, прослеживаемостью и гигиеной.', 'obj:food_supply_chain', 'world:food/210 — FAO и WHO, Codex Alimentarius, General Principles of Food Hygiene, действующая редакция'),
  ('dom:technology.food', 31, 2025, '2025', 'В 2025 году FAO продолжила публиковать оценки преобразования агропродовольственных систем с учётом ресурсов, окружающей среды и питания.', 'obj:food_industry', 'world:food/210 — FAO, The State of Food and Agriculture, публикации 2025 года'),
  ('dom:technology.food', 32, 2025, '2025', 'В 2025 году предприятия пищевой отрасли продолжили применять ISO 22000 как основу систем менеджмента безопасности пищевых продуктов.', 'obj:food_process', 'world:food/210 — ISO, ISO 22000:2018, Food safety management systems, действующая редакция'),
  ('dom:technology.food', 33, 2026, '2026', 'В 2026 году международная работа по пищевой безопасности продолжила учитывать микробиологические и химические опасности на всех этапах цепи поставок.', 'obj:food_hazard', 'world:food/210 — FAO и WHO, Joint FAO/WHO Expert Meetings on Microbiological Risk Assessment и JECFA, материалы 2026 года'),
  ('dom:technology.food', 34, 2026, '2026', 'В 2026 году прослеживаемость сохранялась международным инструментом установления движения пищевого продукта, сырья и операций по цепи поставок.', 'obj:food_traceability', 'world:food/210 — FAO и WHO, Codex Alimentarius, CAC/GL 60-2006, действующая практика 2026 года');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food_water_activity', 'world:food/210'),
  ('dom:technology.food', 'obj:food_acidity', 'world:food/210'),
  ('dom:technology.food', 'obj:food_freezing', 'world:food/210'),
  ('dom:technology.food', 'obj:food_canning', 'world:food/210'),
  ('dom:technology.food', 'obj:milk', 'world:food/210'),
  ('dom:technology.food', 'obj:cream', 'world:food/210'),
  ('dom:technology.food', 'obj:butter', 'world:food/210'),
  ('dom:technology.food', 'obj:yogurt', 'world:food/210'),
  ('dom:technology.food', 'obj:bread', 'world:food/210'),
  ('dom:technology.food', 'obj:proofing', 'world:food/210'),
  ('dom:technology.food', 'obj:flour', 'world:food/210'),
  ('dom:technology.food', 'obj:wheat', 'world:food/210'),
  ('dom:technology.food', 'obj:homogenization', 'world:food/210'),
  ('dom:technology.food', 'obj:food_supply_chain', 'world:food/210'),
  ('dom:technology.food', 'obj:food_industry', 'world:food/210'),
  ('dom:technology.food', 'obj:food_process', 'world:food/210'),
  ('dom:technology.food', 'obj:food_hazard', 'world:food/210'),
  ('dom:technology.food', 'obj:food_traceability', 'world:food/210'),
  ('dom:technology.food', 'obj:food_control_point', 'world:food/210');
