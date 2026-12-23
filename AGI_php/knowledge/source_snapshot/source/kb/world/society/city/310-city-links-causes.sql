-- Город, задача 310: связи и причинные процессы городской среды.
DELETE FROM rita_relation WHERE source = 'world:city/310';
DELETE FROM rita_event WHERE source = 'world:city/310';
DELETE FROM rita_causal WHERE source = 'world:city/310';
DELETE FROM rita_essence WHERE source = 'world:city/310';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:city', 'has_part', 'obj:public_transport', NULL, 76, 'kb', 'world:city/310', 'kb'),
  ('obj:city', 'has_part', 'obj:public_space', NULL, 77, 'kb', 'world:city/310', 'kb'),
  ('obj:city', 'has_part', 'obj:street_network', NULL, 78, 'kb', 'world:city/310', 'kb'),
  ('obj:public_transport', 'has_part', 'obj:bus', NULL, 4, 'kb', 'world:city/310', 'kb'),
  ('obj:public_transport', 'has_part', 'obj:metro_station', NULL, 5, 'kb', 'world:city/310', 'kb'),
  ('obj:bus_stop', 'part_of', 'obj:street_network', NULL, 10, 'kb', 'world:city/310', 'kb'),
  ('obj:traffic_light', 'part_of', 'obj:street_network', NULL, 11, 'kb', 'world:city/310', 'kb'),
  ('obj:traffic_detector', 'part_of', 'obj:street_network', NULL, 12, 'kb', 'world:city/310', 'kb'),
  ('obj:air_quality_sensor', 'part_of', 'obj:public_space', NULL, 13, 'kb', 'world:city/310', 'kb'),
  ('obj:noise_monitor', 'part_of', 'obj:public_space', NULL, 14, 'kb', 'world:city/310', 'kb'),
  ('obj:park', 'part_of', 'obj:public_space', NULL, 15, 'kb', 'world:city/310', 'kb'),
  ('obj:playground', 'part_of', 'obj:public_space', NULL, 16, 'kb', 'world:city/310', 'kb'),
  ('obj:public_transport', 'used_for', 'act:move', NULL, 7, 'kb', 'world:city/310', 'kb'),
  ('obj:public_transport', 'used_for', 'act:carry_people', NULL, 8, 'kb', 'world:city/310', 'kb'),
  ('obj:traffic_detector', 'can', 'act:measure', NULL, 9, 'kb', 'world:city/310', 'kb'),
  ('obj:air_quality_sensor', 'can', 'act:measure', NULL, 10, 'kb', 'world:city/310', 'kb'),
  ('obj:noise_monitor', 'can', 'act:measure', NULL, 11, 'kb', 'world:city/310', 'kb'),
  ('obj:park', 'used_for', 'act:rest', NULL, 12, 'kb', 'world:city/310', 'kb'),
  ('obj:pedestrian_bridge', 'used_for', 'act:move', NULL, 13, 'kb', 'world:city/310', 'kb'),
  ('obj:pedestrian_zone', 'disjoint', 'obj:traffic_jam', NULL, 3, 'kb', 'world:city/310', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:city310_planner_places', 'obj:urban_planner', 'sg', 'планировать/спланировать', 'район:acc_sg', 0, NULL, 'world:city/310'),
  ('ev:city310_city_approves_plan', 'obj:city', 'sg', 'утверждать/утвердить', 'план:acc_sg', 0, NULL, 'world:city/310'),
  ('ev:city310_builders_construct_housing', 'obj:builder', 'pl', 'строить/построить', 'жилой дом:acc_pl', 0, NULL, 'world:city/310'),
  ('ev:city310_housing_attracts_people', 'obj:residential_area', 'sg', 'привлекать/привлечь', 'житель:acc_pl', 0, NULL, 'world:city/310'),
  ('ev:city310_people_use_transport', 'obj:human', 'pl', 'пользоваться/воспользоваться', 'общественный транспорт:ins_sg', 0, NULL, 'world:city/310'),
  ('ev:city310_transport_reduces_cars', 'obj:public_transport', 'sg', 'уменьшать/уменьшить', 'автомобиль:acc_pl', 0, NULL, 'world:city/310'),
  ('ev:city310_cars_reduce', 'obj:car', 'pl', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:city/310'),
  ('ev:city310_jam_decreases', 'obj:traffic_jam', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:city/310'),
  ('ev:city310_detector_measures_flow', 'obj:traffic_detector', 'sg', 'измерять/измерить', 'поток:acc_sg', 0, NULL, 'world:city/310'),
  ('ev:city310_city_changes_signal', 'obj:city', 'sg', 'изменять/изменить', 'сигнал:acc_sg', 0, NULL, 'world:city/310');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:city310_planner_places', 'ev:city310_city_approves_plan', 1, 'world:city/310'),
  ('ev:city310_city_approves_plan', 'ev:city310_builders_construct_housing', 2, 'world:city/310'),
  ('ev:city310_builders_construct_housing', 'ev:city310_housing_attracts_people', 3, 'world:city/310'),
  ('ev:city310_housing_attracts_people', 'ev:city310_people_use_transport', 4, 'world:city/310'),
  ('ev:city310_people_use_transport', 'ev:city310_transport_reduces_cars', 5, 'world:city/310'),
  ('ev:city310_transport_reduces_cars', 'ev:city310_cars_reduce', 6, 'world:city/310'),
  ('ev:city310_cars_reduce', 'ev:city310_jam_decreases', 7, 'world:city/310'),
  ('ev:city310_detector_measures_flow', 'ev:city310_city_changes_signal', 8, 'world:city/310'),
  ('ev:city310_jam_decreases', 'ev:city310_detector_measures_flow', 9, 'world:city/310');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:public_transport', 6, 'fact', 'fact', '', 'Общественный транспорт перевозит пассажиров по общим маршрутам.', 'world:city/310'),
  ('obj:street_network', 6, 'fact', 'fact', '', 'Уличная сеть соединяет части города и направляет движение.', 'world:city/310'),
  ('obj:traffic_detector', 6, 'fact', 'fact', '', 'Транспортный детектор измеряет поток транспортных средств.', 'world:city/310'),
  ('obj:park', 6, 'fact', 'fact', '', 'Городской парк предоставляет место для отдыха и озеленения.', 'world:city/310'),
  ('obj:traffic_jam', 6, 'fact', 'fact', '', 'Дорожная пробка замедляет или останавливает движение транспортных средств.', 'world:city/310');
