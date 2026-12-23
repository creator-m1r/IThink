-- Город, задача 440: перекрёстные связи с материалами, приборами и транспортом.
DELETE FROM rita_relation WHERE source = 'world:city/440';
DELETE FROM rita_essence WHERE source = 'world:city/440';
DELETE FROM rita_domain_member WHERE source = 'world:city/440';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:city_hall', 'has_part', 'obj:computer', NULL, 1, 'kb', 'world:city/440', 'kb'),
  ('obj:city_hall', 'made_of', 'obj:brick', NULL, 2, 'kb', 'world:city/440', 'kb'),
  ('obj:fire_station', 'has_part', 'obj:computer', NULL, 1, 'kb', 'world:city/440', 'kb'),
  ('obj:fire_station', 'made_of', 'obj:brick', NULL, 2, 'kb', 'world:city/440', 'kb'),
  ('obj:metro_station', 'has_part', 'obj:computer', NULL, 1, 'kb', 'world:city/440', 'kb'),
  ('obj:metro_station', 'made_of', 'obj:glass', NULL, 2, 'kb', 'world:city/440', 'kb'),
  ('obj:tram_stop', 'has_part', 'obj:sensor', NULL, 1, 'kb', 'world:city/440', 'kb'),
  ('obj:tram_stop', 'made_of', 'obj:concrete', NULL, 2, 'kb', 'world:city/440', 'kb'),
  ('obj:street_lamp', 'has_part', 'obj:glass', NULL, 2, 'kb', 'world:city/440', 'kb'),
  ('obj:waste_container', 'made_of', 'obj:glass', NULL, 2, 'kb', 'world:city/440', 'kb'),
  ('obj:water_treatment_plant', 'has_part', 'obj:computer', NULL, 2, 'kb', 'world:city/440', 'kb'),
  ('obj:water_treatment_plant', 'has_part', 'obj:sensor', NULL, 3, 'kb', 'world:city/440', 'kb'),
  ('obj:sewage_treatment_plant', 'has_part', 'obj:computer', NULL, 2, 'kb', 'world:city/440', 'kb'),
  ('obj:sewage_treatment_plant', 'has_part', 'obj:sensor', NULL, 3, 'kb', 'world:city/440', 'kb'),
  ('obj:apartment_building', 'made_of', 'obj:brick', NULL, 2, 'kb', 'world:city/440', 'kb'),
  ('obj:pedestrian_bridge', 'made_of', 'obj:concrete', NULL, 2, 'kb', 'world:city/440', 'kb'),
  ('obj:bridge', 'made_of', 'obj:concrete', NULL, 2, 'kb', 'world:city/440', 'kb'),
  ('obj:traffic_detector', 'has_part', 'obj:computer', NULL, 2, 'kb', 'world:city/440', 'kb'),
  ('obj:air_quality_sensor', 'has_part', 'obj:computer', NULL, 2, 'kb', 'world:city/440', 'kb'),
  ('obj:noise_monitor', 'has_part', 'obj:computer', NULL, 2, 'kb', 'world:city/440', 'kb'),
  ('obj:street_network', 'has_part', 'obj:sensor', NULL, 2, 'kb', 'world:city/440', 'kb'),
  ('obj:airport_district', 'has_part', 'obj:vehicle', NULL, 3, 'kb', 'world:city/440', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:city_hall', 4, 'fact', 'fact', '', 'Мэрия использует компьютерные системы для работы городских служб.', 'world:city/440'),
  ('obj:metro_station', 4, 'fact', 'fact', '', 'На станции метро компьютерные системы помогают управлять движением и обслуживать пассажиров.', 'world:city/440'),
  ('obj:traffic_detector', 7, 'fact', 'fact', '', 'Транспортный детектор передаёт компьютеру данные о движении на дороге.', 'world:city/440');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society.city', 'obj:computer', 'world:city/440'),
  ('dom:society.city', 'obj:brick', 'world:city/440'),
  ('dom:society.city', 'obj:glass', 'world:city/440'),
  ('dom:society.city', 'obj:sensor', 'world:city/440'),
  ('dom:society.city', 'obj:concrete', 'world:city/440'),
  ('dom:society.city', 'obj:plant', 'world:city/440'),
  ('dom:society.city', 'obj:vehicle', 'world:city/440');
