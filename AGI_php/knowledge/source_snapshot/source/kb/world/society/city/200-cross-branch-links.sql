-- Город, задача 200: перекрёстные связи городской среды с веществами, материалами,
-- природными объектами и приборами из других областей картины мира.
-- Источники: Большая российская энциклопедия; СП 42.13330.2016; справочные материалы
-- по городскому хозяйству, строительным материалам и городской экологии.

DELETE FROM rita_relation WHERE source = 'world:city/200';
DELETE FROM rita_domain_member WHERE source = 'world:city/200';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:city_square', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:city_square', 'made_of', 'obj:stone', NULL, 2, 'kb', 'world:city/200', 'kb'),
  ('obj:apartment_building', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:apartment_building', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:city/200', 'kb'),
  ('obj:pedestrian_bridge', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:bridge', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:street_lamp', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:traffic_sign', 'made_of', 'obj:steel', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:noise_barrier', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:utility_tunnel', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:carriageway', 'made_of', 'obj:concrete', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:rain_garden', 'has_part', 'obj:soil', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:rain_garden', 'has_part', 'obj:water', NULL, 2, 'kb', 'world:city/200', 'kb'),
  ('obj:rain_garden', 'has_part', 'obj:plant', NULL, 3, 'kb', 'world:city/200', 'kb'),
  ('obj:rain_garden', 'has_part', 'obj:rain', NULL, 4, 'kb', 'world:city/200', 'kb'),
  ('obj:urban_forest', 'has_part', 'obj:tree', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:green_corridor', 'has_part', 'obj:plant', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:land_plot', 'has_part', 'obj:soil', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:water_treatment_plant', 'has_part', 'obj:water', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:stormwater_drain', 'has_part', 'obj:water', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:street_lamp', 'has_part', 'obj:electricity', NULL, 2, 'kb', 'world:city/200', 'kb'),
  ('obj:power_grid', 'has_part', 'obj:electricity', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:air_quality_sensor', 'is_a', 'obj:sensor', NULL, 2, 'kb', 'world:city/200', 'kb'),
  ('obj:street_network', 'has_part', 'obj:road', NULL, 1, 'kb', 'world:city/200', 'kb'),
  ('obj:memorial', 'is_a', 'obj:artifact', NULL, 2, 'kb', 'world:city/200', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society.city', 'obj:concrete', 'world:city/200'),
  ('dom:society.city', 'obj:stone', 'world:city/200'),
  ('dom:society.city', 'obj:steel', 'world:city/200'),
  ('dom:society.city', 'obj:soil', 'world:city/200'),
  ('dom:society.city', 'obj:water', 'world:city/200'),
  ('dom:society.city', 'obj:plant', 'world:city/200'),
  ('dom:society.city', 'obj:tree', 'world:city/200'),
  ('dom:society.city', 'obj:rain', 'world:city/200'),
  ('dom:society.city', 'obj:electricity', 'world:city/200'),
  ('dom:society.city', 'obj:sensor', 'world:city/200'),
  ('dom:society.city', 'obj:road', 'world:city/200'),
  ('dom:society.city', 'obj:artifact', 'world:city/200');
