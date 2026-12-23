-- Город, задача 180: дополнительные значения и связи для городских сооружений и приборов.
-- Источник: СП 42.13330.2016; справочные материалы по городской инфраструктуре.

DELETE FROM rita_relation WHERE source = 'world:city/180';
DELETE FROM rita_essence WHERE source = 'world:city/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:city_wall', 'has_part', 'obj:city_gate', NULL, 1, 'kb', 'world:city/180', 'kb'),
  ('obj:city_gate', 'used_for', 'act:move', NULL, 2, 'kb', 'world:city/180', 'kb'),
  ('obj:overpass', 'used_for', 'act:move', NULL, 2, 'kb', 'world:city/180', 'kb'),
  ('obj:bus_shelter', 'used_for', 'act:rest', NULL, 2, 'kb', 'world:city/180', 'kb'),
  ('obj:solar_canopy', 'used_for', 'act:rest', NULL, 2, 'kb', 'world:city/180', 'kb'),
  ('obj:district_cooling', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:city/180', 'kb'),
  ('obj:noise_monitor', 'can', 'act:measure', NULL, 2, 'kb', 'world:city/180', 'kb'),
  ('obj:air_quality_sensor', 'can', 'act:measure', NULL, 2, 'kb', 'world:city/180', 'kb'),
  ('obj:traffic_detector', 'can', 'act:measure', NULL, 2, 'kb', 'world:city/180', 'kb'),
  ('obj:roof_garden', 'has_part', 'obj:plant', NULL, 1, 'kb', 'world:city/180', 'kb'),
  ('obj:device', 'disjoint', 'obj:place', NULL, 1, 'kb', 'world:city/180', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:city_gate', 2, 'fact', 'fact', '', 'Городские ворота соединяют городское пространство с внешним входом.', 'world:city/180'),
  ('obj:city_wall', 2, 'fact', 'fact', '', 'Городская стена ограничивает доступ через отдельные проходы.', 'world:city/180'),
  ('obj:pedestrian_bridge', 2, 'fact', 'fact', '', 'Пешеходный мост отделяет движение пешеходов от пересекаемого препятствия.', 'world:city/180'),
  ('obj:underpass', 2, 'fact', 'fact', '', 'Подземный переход проходит под улицей или другой дорогой.', 'world:city/180'),
  ('obj:overpass', 2, 'fact', 'fact', '', 'Путепровод проводит дорогу или путь над другой дорогой.', 'world:city/180'),
  ('obj:bike_parking', 2, 'fact', 'fact', '', 'Велосипедная стоянка удерживает велосипеды в организованном месте.', 'world:city/180'),
  ('obj:parklet', 2, 'fact', 'fact', '', 'Уличная площадка занимает часть пространства городской улицы.', 'world:city/180'),
  ('obj:bus_shelter', 2, 'fact', 'fact', '', 'Остановочный павильон укрывает ожидающих пассажиров от осадков.', 'world:city/180'),
  ('obj:public_market', 2, 'fact', 'fact', '', 'Городской рынок объединяет места торговли товарами и услугами.', 'world:city/180'),
  ('obj:urban_wetland', 2, 'fact', 'fact', '', 'Водно-болотное городское угодье задерживает часть поверхностной воды.', 'world:city/180'),
  ('obj:noise_monitor', 2, 'fact', 'fact', '', 'Шумовой измеритель регистрирует уровень звука в выбранном месте.', 'world:city/180'),
  ('obj:air_quality_sensor', 2, 'fact', 'fact', '', 'Датчик качества воздуха регистрирует содержание отдельных загрязняющих веществ.', 'world:city/180'),
  ('obj:traffic_detector', 2, 'fact', 'fact', '', 'Транспортный детектор фиксирует присутствие или поток транспортных средств.', 'world:city/180'),
  ('obj:solar_canopy', 2, 'fact', 'fact', '', 'Солнечный навес одновременно создаёт укрытие и использует солнечный свет для выработки электричества.', 'world:city/180'),
  ('obj:district_cooling', 2, 'fact', 'fact', '', 'Районное охлаждение подаёт охлаждённый теплоноситель нескольким зданиям.', 'world:city/180'),
  ('obj:roof_garden', 2, 'fact', 'fact', '', 'Крышный сад размещает растения на конструктивно подготовленной крыше.', 'world:city/180');
