-- Электроника: перекрёстные связи с материалами, машинами, зданиями и действиями.
-- Метка строк — source = 'world:electronics/320'.

DELETE FROM rita_relation WHERE source = 'world:electronics/320';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/320';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electronic_component', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:electronics/320', 'kb'),
  ('obj:electronic_heat_sink', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:electronics/320', 'kb'),
  ('obj:soldering_station', 'part_of', 'obj:machine', NULL, 1, 'kb', 'world:electronics/320', 'kb'),
  ('obj:power_supply_unit', 'part_of', 'obj:machine', NULL, 1, 'kb', 'world:electronics/320', 'kb'),
  ('obj:radio_transmitter', 'part_of', 'obj:car', NULL, 1, 'kb', 'world:electronics/320', 'kb'),
  ('obj:radio_transmitter', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:electronics/320', 'kb'),
  ('obj:antenna', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:electronics/320', 'kb'),
  ('obj:antenna', 'part_of', 'obj:car', NULL, 2, 'kb', 'world:electronics/320', 'kb'),
  ('obj:microprocessor', 'part_of', 'obj:computer', NULL, 1, 'kb', 'world:electronics/320', 'kb'),
  ('obj:memory_chip', 'part_of', 'obj:computer', NULL, 2, 'kb', 'world:electronics/320', 'kb'),
  ('obj:display_module', 'part_of', 'obj:computer', NULL, 3, 'kb', 'world:electronics/320', 'kb'),
  ('obj:sensor', 'part_of', 'obj:car', NULL, 3, 'kb', 'world:electronics/320', 'kb'),
  ('obj:thermal_sensor', 'part_of', 'obj:building', NULL, 4, 'kb', 'world:electronics/320', 'kb'),
  ('obj:electronic_thermostat', 'part_of', 'obj:building', NULL, 5, 'kb', 'world:electronics/320', 'kb'),
  ('obj:thermal_sensor', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:electronics/320', 'kb'),
  ('obj:photoelectric_sensor', 'used_for', 'act:observe', NULL, 2, 'kb', 'world:electronics/320', 'kb'),
  ('obj:inductive_sensor', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:electronics/320', 'kb'),
  ('obj:thermocouple', 'used_for', 'act:measure', NULL, 4, 'kb', 'world:electronics/320', 'kb'),
  ('obj:frequency_counter', 'used_for', 'act:measure', NULL, 5, 'kb', 'world:electronics/320', 'kb'),
  ('obj:logic_probe', 'used_for', 'act:test', NULL, 1, 'kb', 'world:electronics/320', 'kb'),
  ('obj:thermal_camera', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:electronics/320', 'kb'),
  ('obj:electronic_thermostat', 'used_for', 'act:control', NULL, 2, 'kb', 'world:electronics/320', 'kb'),
  ('obj:soldering_station', 'used_for', 'act:process', NULL, 2, 'kb', 'world:electronics/320', 'kb'),
  ('obj:microprocessor', 'used_for', 'act:count', NULL, 1, 'kb', 'world:electronics/320', 'kb'),
  ('obj:computer', 'used_for', 'act:count', NULL, 2, 'kb', 'world:electronics/320', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:material', 'world:electronics/320'),
  ('dom:technology.electronics', 'obj:metal', 'world:electronics/320'),
  ('dom:technology.electronics', 'obj:machine', 'world:electronics/320'),
  ('dom:technology.electronics', 'obj:car', 'world:electronics/320'),
  ('dom:technology.electronics', 'obj:building', 'world:electronics/320'),
  ('dom:technology.electronics', 'obj:computer', 'world:electronics/320'),
  ('dom:technology.electronics', 'act:measure', 'world:electronics/320'),
  ('dom:technology.electronics', 'act:observe', 'world:electronics/320'),
  ('dom:technology.electronics', 'act:test', 'world:electronics/320'),
  ('dom:technology.electronics', 'act:control', 'world:electronics/320'),
  ('dom:technology.electronics', 'act:process', 'world:electronics/320'),
  ('dom:technology.electronics', 'act:count', 'world:electronics/320');
