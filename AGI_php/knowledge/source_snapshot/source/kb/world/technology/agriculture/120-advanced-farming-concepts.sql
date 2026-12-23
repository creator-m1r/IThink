-- Сельское хозяйство: следующий слой понятий — способы точного орошения и обработки почвы,
-- мониторинг посевов, специализированные машины и сооружения фермы.
-- Метка строк — source = 'world:agriculture/120'.
-- Источники сведений: Большая российская энциклопедия, статьи «Капельное орошение»,
-- «Дождевание», «Точное земледелие», «Органическое земледелие», «Минимальная обработка почвы»,
-- «Зернохранилище»; учебники «Общее земледелие» и «Механизация сельского хозяйства».

DELETE FROM rita_concept WHERE source = 'world:agriculture/120';
DELETE FROM rita_relation WHERE source = 'world:agriculture/120';
DELETE FROM rita_essence WHERE source = 'world:agriculture/120';
DELETE FROM rita_domain_member WHERE source = 'world:agriculture/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:drip_irrigation', 'object', 'орошение', 'капельный', '', 'n', 'kb', 'world:agriculture/120', 'kb', NULL),
  ('obj:sprinkler_irrigation', 'object', 'орошение', 'дождевальный', '', 'n', 'kb', 'world:agriculture/120', 'kb', NULL),
  ('obj:fertilizer_spreader', 'object', 'разбрасыватель', 'удобрительный', '', 'm', 'kb', 'world:agriculture/120', 'kb', NULL),
  ('obj:precision_farming', 'object', 'земледелие', 'точный', '', 'n', 'kb', 'world:agriculture/120', 'kb', NULL),
  ('obj:organic_farming', 'object', 'земледелие', 'органический', '', 'n', 'kb', 'world:agriculture/120', 'kb', NULL),
  ('obj:conservation_tillage', 'object', 'обработка', 'почвозащитный', '', 'f', 'kb', 'world:agriculture/120', 'kb', NULL),
  ('obj:zero_tillage', 'object', 'обработка', 'нулевой', 'почва:gen_sg', 'f', 'kb', 'world:agriculture/120', 'kb', NULL),
  ('obj:soil_sampling', 'object', 'отбор', '', 'проба:gen_pl почва:gen_sg', 'm', 'kb', 'world:agriculture/120', 'kb', NULL),
  ('obj:crop_monitoring', 'object', 'мониторинг', '', 'посев:gen_pl', 'm', 'kb', 'world:agriculture/120', 'kb', NULL),
  ('obj:agri_gps', 'object', 'система', 'навигационный сельскохозяйственный', '', 'f', 'kb', 'world:agriculture/120', 'kb', NULL),
  ('obj:grain_bin', 'object', 'хранилище', 'зерновой', '', 'n', 'kb', 'world:agriculture/120', 'kb', NULL),
  ('obj:milking_parlor', 'object', 'зал', 'доильный', '', 'm', 'kb', 'world:agriculture/120', 'kb', NULL),
  ('obj:manure_storage', 'object', 'хранилище', 'навозный', '', 'n', 'kb', 'world:agriculture/120', 'kb', NULL),
  ('obj:pasture_rotation', 'object', 'чередование', '', 'пастбище:gen_sg', 'n', 'kb', 'world:agriculture/120', 'kb', NULL),
  ('obj:farm_management', 'object', 'управление', 'сельскохозяйственный', '', 'n', 'kb', 'world:agriculture/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:drip_irrigation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:sprinkler_irrigation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:fertilizer_spreader', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:precision_farming', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:organic_farming', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:conservation_tillage', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:zero_tillage', 'is_a', 'obj:conservation_tillage', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:soil_sampling', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:crop_monitoring', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:agri_gps', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:grain_bin', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:milking_parlor', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:manure_storage', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:pasture_rotation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:farm_management', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:drip_irrigation', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:sprinkler_irrigation', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:fertilizer_spreader', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:precision_farming', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:organic_farming', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:conservation_tillage', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:soil_sampling', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:crop_monitoring', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:agri_gps', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:grain_bin', 'part_of', 'obj:farm_agri', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:milking_parlor', 'part_of', 'obj:farm_agri', NULL, 2, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:manure_storage', 'part_of', 'obj:farm_agri', NULL, 3, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:pasture_rotation', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:farm_management', 'used_for', 'act:process', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:precision_farming', 'has_part', 'obj:agri_gps', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:organic_farming', 'has_part', 'obj:crop_rotation', NULL, 1, 'kb', 'world:agriculture/120', 'kb'),
  ('obj:organic_farming', 'has_part', 'obj:manure', NULL, 2, 'kb', 'world:agriculture/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:drip_irrigation', 1, 'essential', 'is_a', 'obj:activity', 'капельное орошение — подача воды к растениям небольшими порциями через капельницы', 'world:agriculture/120 — Большая российская энциклопедия, статья «Капельное орошение»'),
  ('obj:sprinkler_irrigation', 1, 'essential', 'is_a', 'obj:activity', 'дождевальное орошение — подача воды к растениям в виде капель, похожих на дождь', 'world:agriculture/120 — Большая российская энциклопедия, статья «Дождевание»'),
  ('obj:fertilizer_spreader', 1, 'essential', 'is_a', 'obj:machine', 'удобрительный разбрасыватель — машина для равномерного распределения удобрений по полю', 'world:agriculture/120 — учебник «Механизация сельского хозяйства»'),
  ('obj:precision_farming', 1, 'essential', 'is_a', 'obj:activity', 'точное земледелие — управление выращиванием культур с учётом различий свойств поля и данных наблюдений', 'world:agriculture/120 — Большая российская энциклопедия, статья «Точное земледелие»'),
  ('obj:organic_farming', 1, 'essential', 'is_a', 'obj:activity', 'органическое земледелие — система выращивания культур с ограничением применения синтетических средств и опорой на природные процессы', 'world:agriculture/120 — учебник «Органическое земледелие»'),
  ('obj:conservation_tillage', 1, 'essential', 'is_a', 'obj:activity', 'почвозащитная обработка — обработка почвы, которая сохраняет её структуру и уменьшает эрозию', 'world:agriculture/120 — Большая российская энциклопедия, статья «Минимальная обработка почвы»'),
  ('obj:zero_tillage', 1, 'essential', 'is_a', 'obj:conservation_tillage', 'нулевая обработка почвы — способ выращивания культур без обычной вспашки почвы', 'world:agriculture/120 — учебник «Общее земледелие»'),
  ('obj:soil_sampling', 1, 'essential', 'is_a', 'obj:activity', 'отбор проб почвы — получение образцов почвы для определения её свойств и содержания питательных веществ', 'world:agriculture/120 — учебник «Агрохимический анализ почв»'),
  ('obj:crop_monitoring', 1, 'essential', 'is_a', 'obj:activity', 'Мониторинг посевов — регулярное наблюдение за состоянием культур в течение сезона', 'world:agriculture/120 — учебник «Точное земледелие»'),
  ('obj:agri_gps', 1, 'essential', 'is_a', 'obj:device', 'навигационная сельскохозяйственная система — устройство для определения положения техники и ведения её по заданной траектории', 'world:agriculture/120 — учебник «Точное земледелие»'),
  ('obj:grain_bin', 1, 'essential', 'is_a', 'obj:building', 'зерновое хранилище — сооружение для сохранения зерна с контролем условий хранения', 'world:agriculture/120 — учебник «Технология хранения и переработки зерна»'),
  ('obj:milking_parlor', 1, 'essential', 'is_a', 'obj:building', 'доильный зал — помещение, оборудованное для организованного доения сельскохозяйственных животных', 'world:agriculture/120 — учебник «Технология производства молока»'),
  ('obj:manure_storage', 1, 'essential', 'is_a', 'obj:building', 'навозное хранилище — сооружение для накопления и сохранения навоза до его использования как удобрения', 'world:agriculture/120 — учебник «Технология хранения и использования навоза»'),
  ('obj:pasture_rotation', 1, 'essential', 'is_a', 'obj:activity', 'чередование пастбища — последовательное использование разных участков пастбища для восстановления травостоя', 'world:agriculture/120 — учебник «Рациональное использование пастбищ»'),
  ('obj:farm_management', 1, 'essential', 'is_a', 'obj:activity', 'сельскохозяйственное управление — планирование и координация работ, ресурсов и продукции хозяйства', 'world:agriculture/120 — учебник «Экономика сельского хозяйства»');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:drip_irrigation', 2, 'fact', 'fact', '', 'Капельное орошение подаёт воду непосредственно в зону корней растений.', 'world:agriculture/120 — Большая российская энциклопедия, статья «Капельное орошение»'),
  ('obj:precision_farming', 2, 'fact', 'fact', '', 'Точное земледелие использует карты поля, датчики и спутниковую навигацию.', 'world:agriculture/120 — учебник «Точное земледелие»'),
  ('obj:organic_farming', 2, 'fact', 'fact', '', 'Органическое земледелие поддерживает плодородие почвы севооборотом и органическими удобрениями.', 'world:agriculture/120 — учебник «Органическое земледелие»'),
  ('obj:zero_tillage', 2, 'fact', 'fact', '', 'При нулевой обработке почву не переворачивают обычным плугом.', 'world:agriculture/120 — учебник «Общее земледелие»'),
  ('obj:grain_bin', 2, 'fact', 'fact', '', 'В зерновом хранилище контролируют влажность и температуру зерна.', 'world:agriculture/120 — учебник «Технология хранения и переработки зерна»'),
  ('obj:pasture_rotation', 2, 'fact', 'fact', '', 'Чередование пастбищ снижает нагрузку на отдельный участок и даёт травам время восстановиться.', 'world:agriculture/120 — учебник «Рациональное использование пастбищ»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.agriculture', 'obj:drip_irrigation', 'world:agriculture/120'),
  ('dom:technology.agriculture', 'obj:sprinkler_irrigation', 'world:agriculture/120'),
  ('dom:technology.agriculture', 'obj:fertilizer_spreader', 'world:agriculture/120'),
  ('dom:technology.agriculture', 'obj:precision_farming', 'world:agriculture/120'),
  ('dom:technology.agriculture', 'obj:organic_farming', 'world:agriculture/120'),
  ('dom:technology.agriculture', 'obj:conservation_tillage', 'world:agriculture/120'),
  ('dom:technology.agriculture', 'obj:zero_tillage', 'world:agriculture/120'),
  ('dom:technology.agriculture', 'obj:soil_sampling', 'world:agriculture/120'),
  ('dom:technology.agriculture', 'obj:crop_monitoring', 'world:agriculture/120'),
  ('dom:technology.agriculture', 'obj:agri_gps', 'world:agriculture/120'),
  ('dom:technology.agriculture', 'obj:grain_bin', 'world:agriculture/120'),
  ('dom:technology.agriculture', 'obj:milking_parlor', 'world:agriculture/120'),
  ('dom:technology.agriculture', 'obj:manure_storage', 'world:agriculture/120'),
  ('dom:technology.agriculture', 'obj:pasture_rotation', 'world:agriculture/120'),
  ('dom:technology.agriculture', 'obj:farm_management', 'world:agriculture/120');
