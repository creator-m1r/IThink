-- Город, задача 260: связи городской среды с материалами, природой и приборами.

DELETE FROM rita_relation WHERE source = 'world:city/260';
DELETE FROM rita_domain_member WHERE source = 'world:city/260';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:city_hall', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:fire_station', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:metro_station', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:tram_stop', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:crosswalk', 'part_of', 'obj:road', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:street_lamp', 'has_part', 'obj:electricity', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:waste_container', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:water_treatment_plant', 'has_part', 'obj:water', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:sewage_treatment_plant', 'has_part', 'obj:water', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:urban_forest', 'has_part', 'obj:tree', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:urban_forest', 'has_part', 'obj:plant', NULL, 2, 'kb', 'world:city/260', 'kb'),
  ('obj:green_corridor', 'has_part', 'obj:plant', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:green_corridor', 'has_part', 'obj:tree', NULL, 2, 'kb', 'world:city/260', 'kb'),
  ('obj:noise_barrier', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:traffic_detector', 'is_a', 'obj:sensor', NULL, 2, 'kb', 'world:city/260', 'kb'),
  ('obj:air_quality_sensor', 'is_a', 'obj:sensor', NULL, 2, 'kb', 'world:city/260', 'kb'),
  ('obj:noise_monitor', 'is_a', 'obj:sensor', NULL, 2, 'kb', 'world:city/260', 'kb'),
  ('obj:street_network', 'has_part', 'obj:road', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:city_square', 'made_of', 'obj:stone', NULL, 2, 'kb', 'world:city/260', 'kb'),
  ('obj:apartment_building', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:pedestrian_bridge', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:bridge', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:rain_garden', 'has_part', 'obj:soil', NULL, 1, 'kb', 'world:city/260', 'kb'),
  ('obj:rain_garden', 'has_part', 'obj:water', NULL, 2, 'kb', 'world:city/260', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society.city', 'obj:concrete', 'world:city/260'),
  ('dom:society.city', 'obj:steel', 'world:city/260'),
  ('dom:society.city', 'obj:road', 'world:city/260'),
  ('dom:society.city', 'obj:electricity', 'world:city/260'),
  ('dom:society.city', 'obj:water', 'world:city/260'),
  ('dom:society.city', 'obj:tree', 'world:city/260'),
  ('dom:society.city', 'obj:plant', 'world:city/260'),
  ('dom:society.city', 'obj:sensor', 'world:city/260'),
  ('dom:society.city', 'obj:stone', 'world:city/260'),
  ('dom:society.city', 'obj:soil', 'world:city/260');
