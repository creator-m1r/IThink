-- Город, задача 490: связи и причины процессов городской среды.
DELETE FROM rita_relation WHERE source = 'world:city/490';
DELETE FROM rita_event WHERE source = 'world:city/490';
DELETE FROM rita_causal WHERE source = 'world:city/490';
DELETE FROM rita_essence WHERE source = 'world:city/490';
DELETE FROM rita_domain_member WHERE source = 'world:city/490';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:bus_stop', 'part_of', 'obj:street_network', NULL, 1, 'kb', 'world:city/490', 'kb'),
  ('obj:traffic_light', 'part_of', 'obj:street_network', NULL, 2, 'kb', 'world:city/490', 'kb'),
  ('obj:metro_station', 'part_of', 'obj:public_transport', NULL, 1, 'kb', 'world:city/490', 'kb'),
  ('obj:park', 'part_of', 'obj:public_space', NULL, 1, 'kb', 'world:city/490', 'kb'),
  ('obj:public_transport', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/490', 'kb'),
  ('obj:public_transport', 'used_for', 'act:carry_people', NULL, 2, 'kb', 'world:city/490', 'kb'),
  ('obj:park', 'used_for', 'act:rest', NULL, 1, 'kb', 'world:city/490', 'kb'),
  ('obj:bus_stop', 'used_for', 'act:carry_people', NULL, 1, 'kb', 'world:city/490', 'kb'),
  ('obj:traffic_detector', 'can', 'act:measure', NULL, 1, 'kb', 'world:city/490', 'kb'),
  ('obj:air_quality_sensor', 'can', 'act:measure', NULL, 2, 'kb', 'world:city/490', 'kb'),
  ('obj:city_hall', 'used_for', 'act:govern', NULL, 1, 'kb', 'world:city/490', 'kb'),
  ('obj:urban_planning', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:city/490', 'kb'),
  ('obj:pedestrian_zone', 'disjoint', 'obj:traffic_jam', NULL, 1, 'kb', 'world:city/490', 'kb'),
  ('obj:public_transport', 'has_part', 'obj:bus', NULL, 5, 'kb', 'world:city/490', 'kb'),
  ('obj:city_infrastructure', 'has_part', 'obj:road', NULL, 1, 'kb', 'world:city/490', 'kb'),
  ('obj:city_infrastructure', 'has_part', 'obj:building', NULL, 2, 'kb', 'world:city/490', 'kb'),
  ('obj:city_infrastructure', 'has_part', 'obj:network', NULL, 3, 'kb', 'world:city/490', 'kb'),
  ('obj:city_infrastructure', 'has_part', 'obj:city_service', NULL, 4, 'kb', 'world:city/490', 'kb'),
  ('obj:urban_forest', 'has_part', 'obj:tree', NULL, 3, 'kb', 'world:city/490', 'kb'),
  ('obj:urban_forest', 'has_part', 'obj:plant', NULL, 4, 'kb', 'world:city/490', 'kb'),
  ('obj:apartment_building', 'made_of', 'obj:concrete', NULL, 3, 'kb', 'world:city/490', 'kb'),
  ('obj:stormwater_retention_basin', 'used_for', 'act:collect', NULL, 2, 'kb', 'world:city/490', 'kb'),
  ('obj:accessibility_audit', 'used_for', 'act:check', NULL, 2, 'kb', 'world:city/490', 'kb'),
  ('obj:traffic_signal_controller', 'can', 'act:control', NULL, 2, 'kb', 'world:city/490', 'kb'),
  ('obj:city_infrastructure', 'is_a', 'obj:network', NULL, 1, 'kb', 'world:city/490', 'kb'),
  ('obj:urban_share', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:city/490', 'kb'),
  ('obj:slum_population', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:city/490', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:city490_planner_designs_route', 'obj:urban_planner', 'sg', 'планировать/спланировать', 'маршрут:acc_sg', 0, NULL, 'world:city/490'),
  ('ev:city490_city_approves_route', 'obj:city', 'sg', 'утверждать/утвердить', 'маршрут:acc_sg', 0, NULL, 'world:city/490'),
  ('ev:city490_builders_make_stop', 'obj:builder', 'pl', 'строить/построить', 'остановка:acc_sg', 0, NULL, 'world:city/490'),
  ('ev:city490_bus_arrives', 'obj:bus', 'sg', 'прибывать/прибыть', 'на остановка:acc_sg', 0, NULL, 'world:city/490'),
  ('ev:city490_passengers_board', 'obj:human', 'pl', 'садиться/сесть', 'в автобус:acc_sg', 0, NULL, 'world:city/490'),
  ('ev:city490_people_use_transport', 'obj:human', 'pl', 'пользоваться/воспользоваться', 'общественный транспорт:ins_sg', 0, NULL, 'world:city/490'),
  ('ev:city490_cars_decrease', 'obj:car', 'pl', 'уменьшаться/уменьшиться', 'на улица:prep_sg', 0, NULL, 'world:city/490'),
  ('ev:city490_jam_decreases', 'obj:traffic_jam', 'sg', 'уменьшаться/уменьшиться', '', 0, NULL, 'world:city/490'),
  ('ev:city490_air_improves', 'obj:air', 'sg', 'улучшаться/улучшиться', 'в город:prep_sg', 0, NULL, 'world:city/490'),
  ('ev:city490_sensor_measures_air', 'obj:air_quality_sensor', 'sg', 'измерять/измерить', 'воздух:acc_sg', 0, NULL, 'world:city/490');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:city490_planner_designs_route', 'ev:city490_city_approves_route', 1, 'world:city/490'),
  ('ev:city490_city_approves_route', 'ev:city490_builders_make_stop', 2, 'world:city/490'),
  ('ev:city490_builders_make_stop', 'ev:city490_bus_arrives', 3, 'world:city/490'),
  ('ev:city490_bus_arrives', 'ev:city490_passengers_board', 4, 'world:city/490'),
  ('ev:city490_passengers_board', 'ev:city490_people_use_transport', 5, 'world:city/490'),
  ('ev:city490_people_use_transport', 'ev:city490_cars_decrease', 6, 'world:city/490'),
  ('ev:city490_cars_decrease', 'ev:city490_jam_decreases', 7, 'world:city/490'),
  ('ev:city490_jam_decreases', 'ev:city490_air_improves', 8, 'world:city/490'),
  ('ev:city490_air_improves', 'ev:city490_sensor_measures_air', 9, 'world:city/490');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:city', 7, 'fact', 'fact', '', 'Город объединяет районы, улицы, общественные пространства и службы.', 'world:city/490'),
  ('obj:public_transport', 7, 'fact', 'fact', '', 'Общественный транспорт перевозит пассажиров по общим маршрутам.', 'world:city/490'),
  ('obj:street_network', 7, 'fact', 'fact', '', 'Уличная сеть соединяет части города и направляет движение.', 'world:city/490'),
  ('obj:bus_stop', 7, 'fact', 'fact', '', 'Остановка общественного транспорта предназначена для ожидания и посадки пассажиров.', 'world:city/490'),
  ('obj:park', 7, 'fact', 'fact', '', 'Городской парк является озеленённым общественным пространством для прогулок и отдыха.', 'world:city/490'),
  ('obj:traffic_detector', 7, 'fact', 'fact', '', 'Транспортный детектор измеряет поток транспортных средств.', 'world:city/490'),
  ('obj:air_quality_sensor', 7, 'fact', 'fact', '', 'Датчик качества воздуха измеряет содержание примесей в воздухе.', 'world:city/490'),
  ('obj:traffic_jam', 7, 'fact', 'fact', '', 'Дорожная пробка замедляет или останавливает движение транспортных средств.', 'world:city/490');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:city_infrastructure', 'object', 'инфраструктура', 'городской', '', 'f', 'kb', 'world:city/490', 'kb', NULL),
  ('obj:urban_share', 'object', 'доля', 'городской населения', '', 'f', 'kb', 'world:city/490', 'kb', NULL),
  ('obj:slum_population', 'object', 'население', 'городской трущоб', '', 'n', 'kb', 'world:city/490', 'kb', NULL);

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:urban_share', 1, 'essential', 'is_a', 'obj:feature', 'доля городского населения — отношение числа людей, живущих в городах, к общей численности населения', 'world:city/490'),
  ('obj:slum_population', 1, 'essential', 'is_a', 'obj:group_people', 'население городских трущоб — совокупность людей, живущих в городских трущобах', 'world:city/490'),
  ('obj:city_indicator', 2, 'fact', 'fact', '', 'Показатель плотности населения нужен, чтобы сравнивать число жителей на единицу площади.', 'world:city/490'),
  ('obj:city_infrastructure', 1, 'essential', 'is_a', 'obj:network', 'городская инфраструктура — совокупность дорог, зданий, инженерных сетей и городских служб', 'world:city/490'),
  ('obj:apartment_building', 4, 'fact', 'fact', '', 'Городской дом обычно строят из бетона.', 'world:city/490'),
  ('obj:air_quality_sensor', 1, 'essential', 'is_a', 'obj:device', 'датчик качества воздуха — измерительный прибор, который измеряет загрязнение воздуха', 'world:city/490'),
  ('obj:urban_forest', 3, 'fact', 'fact', '', 'В городском лесу находятся деревья и другие растения.', 'world:city/490'),
  ('obj:stormwater_retention_basin', 1, 'essential', 'is_a', 'obj:place', 'ливневый накопительный бассейн — место для временного сбора дождевой воды при сильных осадках', 'world:city/490'),
  ('obj:accessibility_audit', 1, 'essential', 'is_a', 'obj:activity', 'городская доступность — проверка городской среды на возможность безопасного использования людьми с разными ограничениями', 'world:city/490'),
  ('obj:traffic_signal_controller', 1, 'essential', 'is_a', 'obj:device', 'светофорный контроллер — прибор, который задаёт последовательность и длительность сигналов светофора', 'world:city/490');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society.city', 'obj:city', 'world:city/490'),
  ('dom:society.city', 'obj:district', 'world:city/490'),
  ('dom:society.city', 'obj:public_transport', 'world:city/490'),
  ('dom:society.city', 'obj:street_network', 'world:city/490'),
  ('dom:society.city', 'obj:public_space', 'world:city/490'),
  ('dom:society.city', 'obj:bus_stop', 'world:city/490'),
  ('dom:society.city', 'obj:traffic_light', 'world:city/490'),
  ('dom:society.city', 'obj:metro_station', 'world:city/490'),
  ('dom:society.city', 'obj:park', 'world:city/490'),
  ('dom:society.city', 'obj:traffic_detector', 'world:city/490'),
  ('dom:society.city', 'obj:air_quality_sensor', 'world:city/490'),
  ('dom:society.city', 'obj:traffic_jam', 'world:city/490'),
  ('dom:society.city', 'obj:city_infrastructure', 'world:city/490'),
  ('dom:society.city', 'obj:smart_city', 'world:city/490'),
  ('dom:society.city', 'obj:city_population', 'world:city/490'),
  ('dom:society.city', 'obj:city_density', 'world:city/490'),
  ('dom:society.city', 'obj:city_indicator', 'world:city/490'),
  ('dom:society.city', 'obj:urban_share', 'world:city/490'),
  ('dom:society.city', 'obj:slum_population', 'world:city/490'),
  ('dom:society.city', 'obj:public_transport', 'world:city/490'),
  ('dom:society.city', 'obj:urban_forest', 'world:city/490'),
  ('dom:society.city', 'obj:apartment_building', 'world:city/490'),
  ('dom:society.city', 'obj:stormwater_retention_basin', 'world:city/490'),
  ('dom:society.city', 'obj:accessibility_audit', 'world:city/490'),
  ('dom:society.city', 'obj:traffic_signal_controller', 'world:city/490');
