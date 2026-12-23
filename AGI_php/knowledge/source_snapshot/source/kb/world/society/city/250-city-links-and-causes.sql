-- Город, задача 250: связи и причины городской среды.

DELETE FROM rita_relation WHERE source = 'world:city/250';
DELETE FROM rita_event WHERE source = 'world:city/250';
DELETE FROM rita_causal WHERE source = 'world:city/250';
DELETE FROM rita_essence WHERE source = 'world:city/250';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:street_network', 'has_part', 'obj:bus_stop', NULL, 8, 'kb', 'world:city/250', 'kb'),
  ('obj:street_network', 'has_part', 'obj:traffic_light', NULL, 9, 'kb', 'world:city/250', 'kb'),
  ('obj:public_transport', 'has_part', 'obj:bus', NULL, 1, 'kb', 'world:city/250', 'kb'),
  ('obj:public_transport', 'has_part', 'obj:metro_station', NULL, 2, 'kb', 'world:city/250', 'kb'),
  ('obj:bus_stop', 'has_part', 'obj:bus_shelter', NULL, 3, 'kb', 'world:city/250', 'kb'),
  ('obj:bus_shelter', 'part_of', 'obj:public_space', NULL, 2, 'kb', 'world:city/250', 'kb'),
  ('obj:public_space', 'has_part', 'obj:public_garden', NULL, 3, 'kb', 'world:city/250', 'kb'),
  ('obj:public_space', 'has_part', 'obj:playground', NULL, 4, 'kb', 'world:city/250', 'kb'),
  ('obj:park', 'used_for', 'act:rest', NULL, 4, 'kb', 'world:city/250', 'kb'),
  ('obj:public_transport', 'used_for', 'act:carry_people', NULL, 3, 'kb', 'world:city/250', 'kb'),
  ('obj:traffic_detector', 'can', 'act:measure', NULL, 6, 'kb', 'world:city/250', 'kb'),
  ('obj:air_quality_sensor', 'can', 'act:measure', NULL, 7, 'kb', 'world:city/250', 'kb'),
  ('obj:noise_monitor', 'can', 'act:measure', NULL, 8, 'kb', 'world:city/250', 'kb'),
  ('obj:urban_wetland', 'used_for', 'act:help_people', NULL, 3, 'kb', 'world:city/250', 'kb'),
  ('obj:pedestrian_bridge', 'used_for', 'act:move', NULL, 4, 'kb', 'world:city/250', 'kb'),
  ('obj:underpass', 'used_for', 'act:move', NULL, 5, 'kb', 'world:city/250', 'kb'),
  ('obj:overpass', 'used_for', 'act:move', NULL, 6, 'kb', 'world:city/250', 'kb'),
  ('obj:traffic_detector', 'part_of', 'obj:street_network', NULL, 1, 'kb', 'world:city/250', 'kb'),
  ('obj:noise_monitor', 'part_of', 'obj:public_space', NULL, 1, 'kb', 'world:city/250', 'kb'),
  ('obj:air_quality_sensor', 'part_of', 'obj:public_space', NULL, 1, 'kb', 'world:city/250', 'kb'),
  ('obj:urban_wetland', 'part_of', 'obj:public_space', NULL, 2, 'kb', 'world:city/250', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:city250_transport_carries', 'obj:public_transport', 'sg', 'перевозить/перевезти', 'пассажир:acc_pl', 0, NULL, 'world:city/250'),
  ('ev:city250_cars_decrease', 'obj:car', 'pl', 'уменьшаться/уменьшиться', 'на улица:prep_sg', 0, NULL, 'world:city/250'),
  ('ev:city250_congestion_decreases', 'obj:traffic_jam', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:city/250'),
  ('ev:city250_green_space_shades', 'obj:park', 'sg', 'затенять/затенить', 'земля:acc_sg', 0, NULL, 'world:city/250'),
  ('ev:city250_ground_cools', 'obj:ground', 'sg', 'охлаждаться/охладиться', '', 0, NULL, 'world:city/250'),
  ('ev:city250_heat_decreases', 'obj:heat', 'sg', 'уменьшаться/уменьшиться', 'в город:prep_sg', 0, NULL, 'world:city/250'),
  ('ev:city250_detector_records_flow', 'obj:traffic_detector', 'sg', 'измерять/измерить', 'поток:acc_sg', 0, NULL, 'world:city/250'),
  ('ev:city250_city_changes_signal', 'obj:city', 'sg', 'изменять/изменить', 'сигнал:acc_sg', 0, NULL, 'world:city/250'),
  ('ev:city250_traffic_moves', 'obj:car', 'pl', 'двигаться/двинуться', 'по улица:dat_sg', 0, NULL, 'world:city/250'),
  ('ev:city250_wetland_retains_runoff', 'obj:urban_wetland', 'sg', 'удерживать/удержать', 'вода:acc_sg', 0, NULL, 'world:city/250'),
  ('ev:city250_flooding_decreases', 'obj:flood', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:city/250'),
  ('ev:city250_people_rest', 'obj:human', 'pl', 'отдыхать/отдохнуть', 'в парк:prep_sg', 0, NULL, 'world:city/250');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:city250_transport_carries', 'ev:city250_cars_decrease', 1, 'world:city/250'),
  ('ev:city250_cars_decrease', 'ev:city250_congestion_decreases', 2, 'world:city/250'),
  ('ev:city250_green_space_shades', 'ev:city250_ground_cools', 3, 'world:city/250'),
  ('ev:city250_ground_cools', 'ev:city250_heat_decreases', 4, 'world:city/250'),
  ('ev:city250_detector_records_flow', 'ev:city250_city_changes_signal', 5, 'world:city/250'),
  ('ev:city250_city_changes_signal', 'ev:city250_traffic_moves', 6, 'world:city/250'),
  ('ev:city250_wetland_retains_runoff', 'ev:city250_flooding_decreases', 7, 'world:city/250'),
  ('ev:city250_people_rest', 'ev:city190_market_closes', 8, 'world:city/250'),
  ('ev:city250_flooding_decreases', 'ev:city250_people_rest', 9, 'world:city/250');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:public_transport', 5, 'fact', 'fact', '', 'Общественный транспорт перевозит многих пассажиров по общим маршрутам.', 'world:city/250'),
  ('obj:park', 5, 'fact', 'fact', '', 'Растительность парка затеняет землю и уменьшает её нагрев.', 'world:city/250'),
  ('obj:traffic_detector', 5, 'fact', 'fact', '', 'Транспортный детектор измеряет поток транспортных средств на улице.', 'world:city/250'),
  ('obj:urban_wetland', 5, 'fact', 'fact', '', 'Городское водно-болотное угодье удерживает часть поверхностного стока.', 'world:city/250'),
  ('obj:public_space', 5, 'fact', 'fact', '', 'Общественное пространство доступно для совместного пребывания людей.', 'world:city/250');
