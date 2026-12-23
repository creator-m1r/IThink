-- Город, задача 610: связи и причины городской адаптации.

DELETE FROM rita_relation WHERE source = 'world:city/610';
DELETE FROM rita_event WHERE source = 'world:city/610';
DELETE FROM rita_causal WHERE source = 'world:city/610';
DELETE FROM rita_essence WHERE source = 'world:city/610';
DELETE FROM rita_domain_member WHERE source = 'world:city/610';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:urban_cooling_center', 'part_of', 'obj:city', NULL, 1, 'kb', 'world:city/610', 'kb'),
  ('obj:urban_cooling_center', 'used_for', 'act:rest', NULL, 1, 'kb', 'world:city/610', 'kb'),
  ('obj:heat_action_plan', 'part_of', 'obj:city', NULL, 2, 'kb', 'world:city/610', 'kb'),
  ('obj:heat_action_plan', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:city/610', 'kb'),
  ('obj:street_tree_pit', 'part_of', 'obj:street', NULL, 1, 'kb', 'world:city/610', 'kb'),
  ('obj:street_tree_pit', 'has_part', 'obj:tree', 1, 1, 'kb', 'world:city/610', 'kb'),
  ('obj:urban_ventilation_corridor', 'part_of', 'obj:city', NULL, 3, 'kb', 'world:city/610', 'kb'),
  ('obj:urban_ventilation_corridor', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/610', 'kb'),
  ('obj:urban_air_monitoring_network', 'part_of', 'obj:city', NULL, 4, 'kb', 'world:city/610', 'kb'),
  ('obj:urban_air_monitoring_network', 'can', 'act:measure', NULL, 1, 'kb', 'world:city/610', 'kb'),
  ('obj:shared_street', 'part_of', 'obj:street_network', NULL, 1, 'kb', 'world:city/610', 'kb'),
  ('obj:shared_street', 'used_for', 'act:move', NULL, 2, 'kb', 'world:city/610', 'kb'),
  ('obj:pedestrian_priority_zone', 'part_of', 'obj:city', NULL, 5, 'kb', 'world:city/610', 'kb'),
  ('obj:pedestrian_priority_zone', 'used_for', 'act:move', NULL, 3, 'kb', 'world:city/610', 'kb'),
  ('obj:stormwater_cistern', 'part_of', 'obj:city_service', NULL, 1, 'kb', 'world:city/610', 'kb'),
  ('obj:stormwater_cistern', 'can', 'act:collect', NULL, 1, 'kb', 'world:city/610', 'kb'),
  ('obj:urban_floodplain', 'part_of', 'obj:city', NULL, 6, 'kb', 'world:city/610', 'kb'),
  ('obj:vacant_lot_garden', 'part_of', 'obj:district', NULL, 1, 'kb', 'world:city/610', 'kb'),
  ('obj:vacant_lot_garden', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:city/610', 'kb'),
  ('obj:neighborhood_compost_site', 'part_of', 'obj:district', NULL, 2, 'kb', 'world:city/610', 'kb'),
  ('obj:neighborhood_compost_site', 'used_for', 'act:work', NULL, 1, 'kb', 'world:city/610', 'kb'),
  ('obj:district_battery_storage', 'part_of', 'obj:city', NULL, 7, 'kb', 'world:city/610', 'kb'),
  ('obj:district_battery_storage', 'used_for', 'act:store', NULL, 1, 'kb', 'world:city/610', 'kb'),
  ('obj:urban_biodiversity_roof', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:city/610', 'kb'),
  ('obj:urban_biodiversity_roof', 'used_for', 'act:grow', NULL, 2, 'kb', 'world:city/610', 'kb'),
  ('obj:waste_transfer_station', 'part_of', 'obj:city', NULL, 8, 'kb', 'world:city/610', 'kb'),
  ('obj:waste_transfer_station', 'can', 'act:measure', NULL, 2, 'kb', 'world:city/610', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:city610_heat_rises', 'obj:temperature', 'sg', 'повышаться/повыситься', '', 0, NULL, 'world:city/610'),
  ('ev:city610_city_activates_plan', 'obj:city', 'sg', 'активировать/активировать', 'план:acc_sg', 0, NULL, 'world:city/610'),
  ('ev:city610_center_opens', 'obj:urban_cooling_center', 'sg', 'открываться/открыться', '', 0, NULL, 'world:city/610'),
  ('ev:city610_people_rest', 'obj:human', 'pl', 'отдыхать/отдохнуть', 'центр:prep_sg', 0, NULL, 'world:city/610'),
  ('ev:city610_overheating_decreases', 'obj:temperature', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:city/610'),
  ('ev:city610_rain_falls', 'obj:rain', 'sg', 'выпадать/выпасть', '', 0, NULL, 'world:city/610'),
  ('ev:city610_cistern_collects', 'obj:stormwater_cistern', 'sg', 'собирать/собрать', 'сток:acc_sg', 0, NULL, 'world:city/610'),
  ('ev:city610_network_measures_air', 'obj:urban_air_monitoring_network', 'sg', 'измерять/измерить', 'воздух:acc_sg', 0, NULL, 'world:city/610'),
  ('ev:city610_city_limits_traffic', 'obj:city', 'sg', 'ограничивать/ограничить', 'движение:acc_sg', 0, NULL, 'world:city/610'),
  ('ev:city610_pedestrians_move_safely', 'obj:human', 'pl', 'перемещаться/переместиться', 'улица:prep_sg', 0, NULL, 'world:city/610');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:city610_heat_rises', 'ev:city610_city_activates_plan', 1, 'world:city/610'),
  ('ev:city610_city_activates_plan', 'ev:city610_center_opens', 2, 'world:city/610'),
  ('ev:city610_center_opens', 'ev:city610_people_rest', 3, 'world:city/610'),
  ('ev:city610_people_rest', 'ev:city610_overheating_decreases', 4, 'world:city/610'),
  ('ev:city610_rain_falls', 'ev:city610_cistern_collects', 5, 'world:city/610'),
  ('ev:city610_city_activates_plan', 'ev:city610_network_measures_air', 6, 'world:city/610'),
  ('ev:city610_city_limits_traffic', 'ev:city610_pedestrians_move_safely', 7, 'world:city/610'),
  ('ev:city610_rain_falls', 'ev:city610_network_measures_air', 8, 'world:city/610');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:urban_cooling_center', 1, 'essential', 'is_a', 'obj:building', 'Городской охлаждающий центр — здание, открытое для временного пребывания людей во время опасной жары.', 'world:city/610'),
  ('obj:heat_action_plan', 1, 'essential', 'is_a', 'obj:document', 'Городской план действий при жаре — документ с мерами защиты жителей во время высокой температуры.', 'world:city/610'),
  ('obj:stormwater_cistern', 1, 'essential', 'is_a', 'obj:artifact', 'Ливневая накопительная цистерна — ёмкость для временного хранения дождевого стока.', 'world:city/610'),
  ('obj:urban_air_monitoring_network', 1, 'essential', 'is_a', 'obj:network', 'Городская сеть мониторинга воздуха — сеть приборов и каналов передачи данных для наблюдения за составом воздуха.', 'world:city/610'),
  ('obj:pedestrian_priority_zone', 1, 'essential', 'is_a', 'obj:place', 'Пешеходная приоритетная зона — городская территория, где условия движения прежде всего защищают пешеходов.', 'world:city/610'),
  ('obj:neighborhood_compost_site', 1, 'essential', 'is_a', 'obj:place', 'Районная компостная площадка — место, где органические отходы превращают в компост.', 'world:city/610'),
  ('obj:urban_cooling_center', 2, 'fact', 'fact', '', 'Городской охлаждающий центр принимает людей во время опасной жары.', 'world:city/610'),
  ('obj:heat_action_plan', 2, 'fact', 'fact', '', 'Городской план действий при жаре задаёт порядок открытия охлаждающих центров.', 'world:city/610'),
  ('obj:stormwater_cistern', 2, 'fact', 'fact', '', 'Ливневая накопительная цистерна собирает дождевой сток и временно его хранит.', 'world:city/610'),
  ('obj:urban_air_monitoring_network', 2, 'fact', 'fact', '', 'Городская сеть мониторинга воздуха измеряет состав воздуха в разных местах.', 'world:city/610'),
  ('obj:pedestrian_priority_zone', 2, 'fact', 'fact', '', 'В пешеходной приоритетной зоне движение транспорта ограничивают.', 'world:city/610'),
  ('obj:neighborhood_compost_site', 2, 'fact', 'fact', '', 'Районная компостная площадка превращает органические отходы в компост.','world:city/610');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society.city', 'obj:urban_cooling_center', 'world:city/610'),
  ('dom:society.city', 'obj:heat_action_plan', 'world:city/610'),
  ('dom:society.city', 'obj:stormwater_cistern', 'world:city/610'),
  ('dom:society.city', 'obj:urban_air_monitoring_network', 'world:city/610'),
  ('dom:society.city', 'obj:pedestrian_priority_zone', 'world:city/610'),
  ('dom:society.city', 'obj:neighborhood_compost_site', 'world:city/610');
