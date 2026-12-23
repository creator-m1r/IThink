-- Город, задача 80: связи городской структуры и причинные цепочки роста, поездок,
-- транспорта, коммунального обслуживания и городской среды. Новых понятий нет.
-- Метка строк — source = 'world:city/80'.
-- Источники: Большая российская энциклопедия (статьи «Город», «Городская агломерация»,
-- «Городской транспорт», «Городское хозяйство», «Городской климат»); СП 42.13330.2016.

DELETE FROM rita_relation WHERE source = 'world:city/80';
DELETE FROM rita_event WHERE source = 'world:city/80';
DELETE FROM rita_causal WHERE source = 'world:city/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:city_center', 'part_of', 'obj:city', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:business_district', 'part_of', 'obj:city', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:residential_area', 'part_of', 'obj:district', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:industrial_zone', 'part_of', 'obj:city', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:city_center', 'has_part', 'obj:metro_station', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:residential_area', 'has_part', 'obj:apartment_building', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:residential_area', 'has_part', 'obj:playground', NULL, 2, 'kb', 'world:city/80', 'kb'),
  ('obj:business_district', 'has_part', 'obj:parking_lot', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:avenue', 'has_part', 'obj:bus_stop', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:boulevard', 'has_part', 'obj:street_lamp', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:pedestrian_zone', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:bike_lane', 'used_for', 'act:move', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:public_space', 'used_for', 'act:rest', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:urban_agglomeration', 'has_part', 'obj:city', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:urban_agglomeration', 'has_part', 'obj:suburb', NULL, 2, 'kb', 'world:city/80', 'kb'),
  ('obj:water_treatment_plant', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:sewage_treatment_plant', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:urban_forest', 'used_for', 'act:rest', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:green_corridor', 'part_of', 'obj:city', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:traffic_jam', 'disjoint', 'obj:public_transport', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:industrial_zone', 'disjoint', 'obj:residential_area', NULL, 1, 'kb', 'world:city/80', 'kb'),
  ('obj:city_service', 'part_of', 'obj:city', NULL, 1, 'kb', 'world:city/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:city80_residential_area_grows', 'obj:residential_area', 'sg', 'расти', '', 0, NULL, 'world:city/80'),
  ('ev:city80_people_move_to_suburb', 'obj:human', 'pl', 'переселяться', 'в пригород:acc_sg', 0, NULL, 'world:city/80'),
  ('ev:city80_commuters_enter_city', 'obj:human', 'pl', 'приезжать/приехать', 'в город:acc_sg', 0, NULL, 'world:city/80'),
  ('ev:city80_transport_load_increases', 'obj:public_transport', 'sg', 'увеличиваться', '', 0, NULL, 'world:city/80'),
  ('ev:city80_traffic_jam_appears', 'obj:traffic_jam', 'sg', 'появляться/появиться', 'на проспект:prep_sg', 0, NULL, 'world:city/80'),
  ('ev:city80_air_becomes_dirty', 'obj:air', 'sg', 'становиться/стать', 'грязный:ins_sg_m', 0, 'грязный', 'world:city/80'),
  ('ev:city80_trees_reduce_heat', 'obj:tree', 'pl', 'снижать/снизить', '', 0, NULL, 'world:city/80'),
  ('ev:city80_green_corridor_connects', 'obj:green_corridor', 'sg', 'соединять/соединить', 'парк:acc_pl', 0, NULL, 'world:city/80'),
  ('ev:city80_waste_collected', 'obj:waste_container', 'sg', 'наполняться/наполниться', 'отход:ins_pl', 0, NULL, 'world:city/80'),
  ('ev:city80_waste_removed', 'obj:waste_removal', 'sg', 'вывозить/вывезти', 'отход:acc_pl', 0, NULL, 'world:city/80'),
  ('ev:city80_water_cleaned', 'obj:water_treatment_plant', 'sg', 'очищать/очистить', 'вода:acc_sg', 0, NULL, 'world:city/80'),
  ('ev:city80_sewage_cleaned', 'obj:sewage_treatment_plant', 'sg', 'очищать/очистить', 'сток:acc_pl', 0, NULL, 'world:city/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:soc30_population_grows', 'ev:city80_residential_area_grows', 1, 'world:city/80'),
  ('ev:city80_people_move_to_suburb', 'ev:soc30_population_grows', 2, 'world:city/80'),
  ('ev:city80_people_move_to_suburb', 'ev:city80_commuters_enter_city', 3, 'world:city/80'),
  ('ev:city80_commuters_enter_city', 'ev:city80_transport_load_increases', 4, 'world:city/80'),
  ('ev:city80_transport_load_increases', 'ev:city80_traffic_jam_appears', 5, 'world:city/80'),
  ('ev:city80_traffic_jam_appears', 'ev:city80_air_becomes_dirty', 6, 'world:city/80'),
  ('ev:city80_trees_reduce_heat', 'ev:city80_air_becomes_dirty', 7, 'world:city/80'),
  ('ev:city80_waste_collected', 'ev:city80_waste_removed', 8, 'world:city/80'),
  ('ev:city80_water_cleaned', 'ev:city80_sewage_cleaned', 9, 'world:city/80'),
  ('ev:city80_green_corridor_connects', 'ev:city30_people_rest_in_park', 10, 'world:city/80'),
  ('ev:city80_sewage_cleaned', 'ev:city80_water_cleaned', 11, 'world:city/80');
