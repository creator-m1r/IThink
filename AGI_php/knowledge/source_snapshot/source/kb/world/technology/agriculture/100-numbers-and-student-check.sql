-- Сельское хозяйство: дополнительные числа и связи для проверки ученика.
-- Новых понятий, событий и шагов истории нет: используются понятия предыдущих файлов ветви.
-- Метка строк — source = 'world:agriculture/100'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебники «Растениеводство», «Общее земледелие», «Механизация растениеводства»,
-- «Агрохимия», «Овощеводство защищённого грунта» и «Технология хранения и переработки зерна»;
-- Большая российская энциклопедия, статьи «Севооборот», «Теплица», «Элеватор» и «Трактор».

DELETE FROM rita_relation WHERE source = 'world:agriculture/100';
DELETE FROM rita_measure WHERE source LIKE 'world:agriculture/100%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:crop_farming', 'used_for', 'act:grow', NULL, 5, 'kb', 'world:agriculture/100', 'kb'),
  ('obj:livestock_farming', 'used_for', 'act:live', NULL, 5, 'kb', 'world:agriculture/100', 'kb'),
  ('obj:orchard', 'used_for', 'act:grow', NULL, 3, 'kb', 'world:agriculture/100', 'kb'),
  ('obj:seedbed', 'used_for', 'act:grow', NULL, 3, 'kb', 'world:agriculture/100', 'kb'),
  ('obj:plant_protection', 'used_for', 'act:grow', NULL, 3, 'kb', 'world:agriculture/100', 'kb'),
  ('obj:potato_planter', 'has_part', 'obj:wheel', NULL, 2, 'kb', 'world:agriculture/100', 'kb'),
  ('obj:potato_harvester', 'has_part', 'obj:wheel', NULL, 2, 'kb', 'world:agriculture/100', 'kb'),
  ('obj:grain_cleaner', 'has_part', 'obj:engine', NULL, 2, 'kb', 'world:agriculture/100', 'kb'),
  ('obj:grain_dryer', 'has_part', 'obj:engine', NULL, 2, 'kb', 'world:agriculture/100', 'kb'),
  ('obj:forage_harvester', 'has_part', 'obj:engine', NULL, 2, 'kb', 'world:agriculture/100', 'kb'),
  ('obj:feed_dispenser', 'has_part', 'obj:wheel', NULL, 2, 'kb', 'world:agriculture/100', 'kb'),
  ('obj:milking_machine', 'has_part', 'obj:engine', NULL, 2, 'kb', 'world:agriculture/100', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:wheat', 'row_spacing', 'междурядье пшеницы', 15, 100, 'м', 'ориентировочно для рядового посева зерновой пшеницы; зависит от сеялки и технологии', 'kb', 'world:agriculture/100 — учебник «Растениеводство», раздел о посеве зерновых культур'),
  ('obj:wheat', 'vegetation_period', 'продолжительность вегетации пшеницы', 120, 1, 'дни', 'ориентировочно для озимой пшеницы; зависит от сорта, срока сева и климата', 'kb', 'world:agriculture/100 — учебник «Растениеводство», раздел о развитии пшеницы'),
  ('obj:field', 'field_area_example', 'площадь учебного поля', 100, 1, 'га', 'условный размер поля для учебных расчётов; реальные поля имеют разную площадь', 'kb', 'world:agriculture/100 — учебник «Общее земледелие», раздел о планировании полевых работ'),
  ('obj:soil', 'soil_moisture_target', 'рабочая влажность почвы', 60, 1, '%', 'ориентировочная доля полной влагоёмкости перед обработкой; зависит от типа почвы и операции', 'kb', 'world:agriculture/100 — учебник «Общее земледелие», раздел о физической спелости почвы'),
  ('obj:tractor', 'fuel_consumption', 'расход топлива трактора', 15, 1, 'л/ч', 'ориентировочно при тяговой работе; зависит от мощности, нагрузки и орудия', 'kb', 'world:agriculture/100 — учебник «Механизация растениеводства», раздел о производительности тракторных агрегатов'),
  ('obj:seeder', 'seed_row_spacing', 'междурядье зерновой сеялки', 15, 100, 'м', 'типичная настройка для рядового посева зерновых; зависит от культуры и модели сеялки', 'kb', 'world:agriculture/100 — учебник «Механизация растениеводства», раздел о зерновых сеялках'),
  ('obj:combine', 'grain_hopper_capacity', 'вместимость бункера комбайна', 8, 1, 'м³', 'типичный ориентир для зерноуборочного комбайна среднего класса; зависит от модели', 'kb', 'world:agriculture/100 — учебник «Механизация растениеводства», раздел о зерноуборочных комбайнах'),
  ('obj:greenhouse', 'cover_light_transmission', 'светопропускание покрытия теплицы', 80, 1, '%', 'ориентировочное значение для чистого светопрозрачного покрытия; зависит от материала и загрязнения', 'kb', 'world:agriculture/100 — учебник «Овощеводство защищённого грунта», раздел о покрытиях теплиц'),
  ('obj:irrigation', 'water_use_efficiency', 'эффективность использования оросительной воды', 75, 1, '%', 'ориентировочная оценка для правильно организованного полива; зависит от способа и почвы', 'kb', 'world:agriculture/100 — учебник «Орошение сельскохозяйственных культур», раздел об эффективности полива'),
  ('obj:elevator', 'grain_storage_temperature', 'температура хранения зерна', 15, 1, '°C', 'ориентировочный режим для сухого продовольственного зерна; зависит от влажности и срока хранения', 'kb', 'world:agriculture/100 — учебник «Технология хранения и переработки зерна», раздел о хранении'),
  ('obj:manure', 'organic_matter_content', 'доля органического вещества в навозе', 20, 1, '%', 'ориентировочное значение для свежего смешанного навоза; зависит от вида животных и подстилки', 'kb', 'world:agriculture/100 — учебник «Агрохимия», раздел об органических удобрениях'),
  ('obj:orchard', 'tree_spacing', 'расстояние между деревьями в саду', 4, 1, 'м', 'ориентир для обычного плодового сада; зависит от породы, подвоя и формы кроны', 'kb', 'world:agriculture/100 — учебник «Плодоводство», раздел о схемах посадки сада');
