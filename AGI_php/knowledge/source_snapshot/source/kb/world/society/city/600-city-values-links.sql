-- Город, задача 600: значения и связи для ранее описанных городских понятий.

DELETE FROM rita_relation WHERE source = 'world:city/600';
DELETE FROM rita_essence WHERE source = 'world:city/600';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:urban_cooling_center', 'has_part', 'obj:room', 1, 1, 'kb', 'world:city/600', 'kb'),
  ('obj:urban_cooling_center', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:city/600', 'kb'),
  ('obj:urban_cooling_center', 'has_prop', 'prop:property', NULL, 1, 'kb', 'world:city/600', 'kb'),
  ('obj:street_tree_pit', 'has_part', 'obj:tree', 1, 1, 'kb', 'world:city/600', 'kb'),
  ('obj:street_tree_pit', 'made_of', 'obj:concrete', NULL, 2, 'kb', 'world:city/600', 'kb'),
  ('obj:waste_transfer_station', 'has_part', 'obj:sensor', 1, 1, 'kb', 'world:city/600', 'kb'),
  ('obj:waste_transfer_station', 'made_of', 'obj:concrete', NULL, 3, 'kb', 'world:city/600', 'kb'),
  ('obj:waste_transfer_station', 'has_prop', 'prop:property', NULL, 2, 'kb', 'world:city/600', 'kb'),
  ('obj:shared_street', 'has_part', 'obj:traffic_sign', 1, 1, 'kb', 'world:city/600', 'kb'),
  ('obj:pedestrian_priority_zone', 'has_part', 'obj:traffic_sign', 1, 2, 'kb', 'world:city/600', 'kb'),
  ('obj:urban_air_monitoring_network', 'has_part', 'obj:sensor', 4, 2, 'kb', 'world:city/600', 'kb'),
  ('obj:urban_air_monitoring_network', 'has_prop', 'prop:property', NULL, 3, 'kb', 'world:city/600', 'kb'),
  ('obj:vacant_lot_garden', 'has_part', 'obj:tree', 1, 2, 'kb', 'world:city/600', 'kb'),
  ('obj:vacant_lot_garden', 'used_for', 'act:grow', NULL, 4, 'kb', 'world:city/600', 'kb'),
  ('obj:heat_action_plan', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:city/600', 'kb'),
  ('obj:heat_action_plan', 'has_prop', 'prop:property', NULL, 4, 'kb', 'world:city/600', 'kb'),
  ('obj:stormwater_cistern', 'has_part', 'obj:pipe', 1, 3, 'kb', 'world:city/600', 'kb'),
  ('obj:stormwater_cistern', 'made_of', 'obj:concrete', NULL, 4, 'kb', 'world:city/600', 'kb'),
  ('obj:public_realm_plan', 'used_for', 'act:work', NULL, 4, 'kb', 'world:city/600', 'kb'),
  ('obj:public_realm_plan', 'has_prop', 'prop:property', NULL, 5, 'kb', 'world:city/600', 'kb'),
  ('obj:urban_ventilation_corridor', 'has_part', 'obj:tree', 1, 3, 'kb', 'world:city/600', 'kb'),
  ('obj:neighborhood_compost_site', 'used_for', 'act:grow', NULL, 5, 'kb', 'world:city/600', 'kb'),
  ('obj:neighborhood_compost_site', 'made_of', 'obj:concrete', NULL, 5, 'kb', 'world:city/600', 'kb'),
  ('obj:district_battery_storage', 'has_part', 'obj:battery', 1, 1, 'kb', 'world:city/600', 'kb'),
  ('obj:district_battery_storage', 'used_for', 'act:store', NULL, 1, 'kb', 'world:city/600', 'kb'),
  ('obj:district_battery_storage', 'made_of', 'obj:steel', NULL, 6, 'kb', 'world:city/600', 'kb'),
  ('obj:urban_biodiversity_roof', 'has_part', 'obj:tree', 1, 4, 'kb', 'world:city/600', 'kb'),
  ('obj:urban_biodiversity_roof', 'used_for', 'act:grow', NULL, 6, 'kb', 'world:city/600', 'kb'),
  ('obj:urban_biodiversity_roof', 'made_of', 'obj:soil', NULL, 1, 'kb', 'world:city/600', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:urban_cooling_center', 3, 'fact', 'fact', '', 'Городской охлаждающий центр имеет помещение для пребывания людей.', 'world:city/600'),
  ('obj:street_tree_pit', 3, 'fact', 'fact', '', 'Уличная посадочная ячейка содержит дерево и ограничивает зону его корней.', 'world:city/600'),
  ('obj:waste_transfer_station', 3, 'fact', 'fact', '', 'Перегрузочная станция отходов использует датчики для контроля операций.', 'world:city/600'),
  ('obj:shared_street', 3, 'fact', 'fact', '', 'Знаки на улице совместного движения сообщают участникам порядок движения.', 'world:city/600'),
  ('obj:pedestrian_priority_zone', 3, 'fact', 'fact', '', 'Знаки в пешеходной приоритетной зоне обозначают ограничения для транспорта.', 'world:city/600'),
  ('obj:urban_air_monitoring_network', 3, 'fact', 'fact', '', 'Городская сеть мониторинга воздуха объединяет несколько датчиков.', 'world:city/600'),
  ('obj:vacant_lot_garden', 3, 'fact', 'fact', '', 'Сад на заброшенном участке используют для выращивания растений.', 'world:city/600'),
  ('obj:heat_action_plan', 3, 'fact', 'fact', '', 'Городской план действий при жаре задаёт меры наблюдения за опасной температурой.', 'world:city/600'),
  ('obj:stormwater_cistern', 3, 'fact', 'fact', '', 'Ливневая накопительная цистерна принимает воду через трубу.', 'world:city/600'),
  ('obj:public_realm_plan', 3, 'fact', 'fact', '', 'План общественных пространств направляет работу по развитию открытых мест города.', 'world:city/600'),
  ('obj:urban_ventilation_corridor', 3, 'fact', 'fact', '', 'Деревья в городском вентиляционном коридоре могут затенять его поверхность.', 'world:city/600'),
  ('obj:neighborhood_compost_site', 3, 'fact', 'fact', '', 'Районная компостная площадка поддерживает образование компоста из органических отходов.', 'world:city/600'),
  ('obj:district_battery_storage', 3, 'fact', 'fact', '', 'Районное аккумуляторное хранилище накапливает электрическую энергию в батареях.', 'world:city/600'),
  ('obj:urban_biodiversity_roof', 3, 'fact', 'fact', '', 'Биоразнообразная городская кровля поддерживает рост растений.', 'world:city/600');
