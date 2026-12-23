-- Город, задача 190: дополнительные связи и причинные цепочки городской среды.
-- Источники: СП 42.13330.2016; Большая российская энциклопедия; справочные материалы по городской инфраструктуре.

DELETE FROM rita_relation WHERE source = 'world:city/190';
DELETE FROM rita_event WHERE source = 'world:city/190';
DELETE FROM rita_causal WHERE source = 'world:city/190';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:city', 'has_part', 'obj:public_space', NULL, 115, 'kb', 'world:city/190', 'kb'),
  ('obj:city', 'has_part', 'obj:district_cooling', NULL, 116, 'kb', 'world:city/190', 'kb'),
  ('obj:street_network', 'has_part', 'obj:pedestrian_bridge', NULL, 5, 'kb', 'world:city/190', 'kb'),
  ('obj:street_network', 'has_part', 'obj:underpass', NULL, 6, 'kb', 'world:city/190', 'kb'),
  ('obj:street_network', 'has_part', 'obj:overpass', NULL, 7, 'kb', 'world:city/190', 'kb'),
  ('obj:public_market', 'part_of', 'obj:public_space', NULL, 1, 'kb', 'world:city/190', 'kb'),
  ('obj:bus_shelter', 'part_of', 'obj:bus_stop', NULL, 1, 'kb', 'world:city/190', 'kb'),
  ('obj:roof_garden', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:city/190', 'kb'),
  ('obj:solar_canopy', 'has_part', 'obj:solar_panel', NULL, 1, 'kb', 'world:city/190', 'kb'),
  ('obj:district_cooling', 'has_part', 'obj:pipe', NULL, 1, 'kb', 'world:city/190', 'kb'),
  ('obj:urban_wetland', 'has_part', 'obj:water', NULL, 1, 'kb', 'world:city/190', 'kb'),
  ('obj:roof_garden', 'has_part', 'obj:plant', NULL, 2, 'kb', 'world:city/190', 'kb'),
  ('obj:noise_monitor', 'can', 'act:measure', NULL, 3, 'kb', 'world:city/190', 'kb'),
  ('obj:air_quality_sensor', 'can', 'act:measure', NULL, 4, 'kb', 'world:city/190', 'kb'),
  ('obj:traffic_detector', 'can', 'act:measure', NULL, 5, 'kb', 'world:city/190', 'kb'),
  ('obj:public_market', 'used_for', 'act:work', NULL, 2, 'kb', 'world:city/190', 'kb'),
  ('obj:bus_shelter', 'used_for', 'act:rest', NULL, 2, 'kb', 'world:city/190', 'kb'),
  ('obj:pedestrian_bridge', 'used_for', 'act:move', NULL, 2, 'kb', 'world:city/190', 'kb'),
  ('obj:underpass', 'used_for', 'act:move', NULL, 3, 'kb', 'world:city/190', 'kb'),
  ('obj:overpass', 'used_for', 'act:move', NULL, 3, 'kb', 'world:city/190', 'kb'),
  ('obj:urban_wetland', 'used_for', 'act:help_people', NULL, 2, 'kb', 'world:city/190', 'kb'),
  ('obj:roof_garden', 'used_for', 'act:rest', NULL, 3, 'kb', 'world:city/190', 'kb'),
  ('obj:solar_canopy', 'used_for', 'act:work', NULL, 2, 'kb', 'world:city/190', 'kb'),
  ('obj:district_cooling', 'used_for', 'act:keep_warm', NULL, 2, 'kb', 'world:city/190', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:city190_market_opens', 'obj:public_market', 'sg', 'открываться/открыться', '', 0, NULL, 'world:city/190'),
  ('ev:city190_market_trades', 'obj:public_market', 'sg', 'торговать', 'товар:ins_pl', 0, NULL, 'world:city/190'),
  ('ev:city190_passengers_wait', 'obj:human', 'pl', 'ждать', 'автобус:acc_sg', 0, NULL, 'world:city/190'),
  ('ev:city190_wetland_retains_water', 'obj:urban_wetland', 'sg', 'удерживать/удержать', 'вода:acc_sg', 0, NULL, 'world:city/190'),
  ('ev:city190_roof_garden_retains_rain', 'obj:roof_garden', 'sg', 'удерживать/удержать', 'вода:acc_sg', 0, NULL, 'world:city/190'),
  ('ev:city190_canopy_generates_power', 'obj:solar_canopy', 'sg', 'вырабатывать/выработать', 'электричество:acc_sg', 0, NULL, 'world:city/190'),
  ('ev:city190_cooling_supplies_buildings', 'obj:district_cooling', 'sg', 'охлаждать/охладить', 'здание:acc_pl', 0, NULL, 'world:city/190'),
  ('ev:city190_detector_measures_flow', 'obj:traffic_detector', 'sg', 'измерять/измерить', 'поток:acc_sg', 0, NULL, 'world:city/190'),
  ('ev:city190_noise_monitor_measures', 'obj:noise_monitor', 'sg', 'измерять/измерить', 'звук:acc_sg', 0, NULL, 'world:city/190'),
  ('ev:city190_air_sensor_detects', 'obj:air_quality_sensor', 'sg', 'обнаруживать/обнаружить', 'загрязнение:acc_sg', 0, NULL, 'world:city/190'),
  ('ev:city190_flood_risk_decreases', 'obj:flood', 'sg', 'снижаться/снизиться', '', 0, NULL, 'world:city/190'),
  ('ev:city190_market_closes', 'obj:public_market', 'sg', 'закрываться/закрыться', '', 0, NULL, 'world:city/190');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:city190_market_opens', 'ev:city190_market_trades', 1, 'world:city/190'),
  ('ev:city190_passengers_wait', 'ev:city30_bus_arrives', 2, 'world:city/190'),
  ('ev:city190_wetland_retains_water', 'ev:city190_flood_risk_decreases', 4, 'world:city/190'),
  ('ev:city190_roof_garden_retains_rain', 'ev:city190_flood_risk_decreases', 5, 'world:city/190'),
  ('ev:city190_canopy_generates_power', 'ev:city190_cooling_supplies_buildings', 6, 'world:city/190'),
  ('ev:city190_cooling_supplies_buildings', 'ev:city80_trees_reduce_heat', 7, 'world:city/190'),
  ('ev:city190_detector_measures_flow', 'ev:city130_intersection_loads', 8, 'world:city/190'),
  ('ev:city190_detector_measures_flow', 'ev:city190_noise_monitor_measures', 9, 'world:city/190'),
  ('ev:city190_air_sensor_detects', 'ev:city80_air_becomes_dirty', 10, 'world:city/190'),
  ('ev:city190_flood_risk_decreases', 'ev:city130_people_rest', 11, 'world:city/190'),
  ('ev:city190_market_trades', 'ev:city190_market_closes', 12, 'world:city/190');
