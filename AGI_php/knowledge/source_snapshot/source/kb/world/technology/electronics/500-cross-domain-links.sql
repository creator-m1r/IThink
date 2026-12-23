-- Электроника: перекрёстные связи с материалами, изделиями, местами и действиями.
-- Источник: общие сведения по электротехнике и устройству электронных систем.

DELETE FROM rita_relation WHERE source = 'world:electronics/500';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/500';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electronic_component', 'made_of', 'obj:material', NULL, 2, 'kb', 'world:electronics/500', 'kb'),
  ('obj:printed_circuit_board', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:electronics/500', 'kb'),
  ('obj:semiconductor', 'is_a', 'obj:material', NULL, 2, 'kb', 'world:electronics/500', 'kb'),
  ('obj:antenna', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:electronics/500', 'kb'),
  ('obj:electronic_component', 'part_of', 'obj:artifact', NULL, 2, 'kb', 'world:electronics/500', 'kb'),
  ('obj:power_supply_unit', 'part_of', 'obj:machine', NULL, 2, 'kb', 'world:electronics/500', 'kb'),
  ('obj:soldering_station', 'part_of', 'obj:machine', NULL, 2, 'kb', 'world:electronics/500', 'kb'),
  ('obj:radio_transmitter', 'part_of', 'obj:vehicle', NULL, 1, 'kb', 'world:electronics/500', 'kb'),
  ('obj:radio_transmitter', 'part_of', 'obj:building', NULL, 3, 'kb', 'world:electronics/500', 'kb'),
  ('obj:antenna', 'part_of', 'obj:vehicle', NULL, 3, 'kb', 'world:electronics/500', 'kb'),
  ('obj:microprocessor', 'part_of', 'obj:computer', NULL, 4, 'kb', 'world:electronics/500', 'kb'),
  ('obj:memory_chip', 'part_of', 'obj:computer', NULL, 5, 'kb', 'world:electronics/500', 'kb'),
  ('obj:display_module', 'part_of', 'obj:computer', NULL, 6, 'kb', 'world:electronics/500', 'kb'),
  ('obj:sensor', 'part_of', 'obj:vehicle', NULL, 4, 'kb', 'world:electronics/500', 'kb'),
  ('obj:thermal_sensor', 'part_of', 'obj:building', NULL, 6, 'kb', 'world:electronics/500', 'kb'),
  ('obj:electronic_thermostat', 'part_of', 'obj:building', NULL, 7, 'kb', 'world:electronics/500', 'kb'),
  ('obj:oscilloscope', 'used_for', 'act:measure', NULL, 6, 'kb', 'world:electronics/500', 'kb'),
  ('obj:multimeter', 'used_for', 'act:measure', NULL, 7, 'kb', 'world:electronics/500', 'kb'),
  ('obj:photoelectric_sensor', 'used_for', 'act:observe', NULL, 4, 'kb', 'world:electronics/500', 'kb'),
  ('obj:thermal_camera', 'used_for', 'act:observe', NULL, 5, 'kb', 'world:electronics/500', 'kb'),
  ('obj:logic_probe', 'used_for', 'act:test', NULL, 2, 'kb', 'world:electronics/500', 'kb'),
  ('obj:soldering_station', 'used_for', 'act:process', NULL, 3, 'kb', 'world:electronics/500', 'kb'),
  ('obj:microprocessor', 'used_for', 'act:count', NULL, 3, 'kb', 'world:electronics/500', 'kb'),
  ('obj:electrical_circuit', 'used_for', 'act:control', NULL, 1, 'kb', 'world:electronics/500', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:material', 'world:electronics/500'),
  ('dom:technology.electronics', 'obj:metal', 'world:electronics/500'),
  ('dom:technology.electronics', 'obj:artifact', 'world:electronics/500'),
  ('dom:technology.electronics', 'obj:machine', 'world:electronics/500'),
  ('dom:technology.electronics', 'obj:vehicle', 'world:electronics/500'),
  ('dom:technology.electronics', 'obj:building', 'world:electronics/500'),
  ('dom:technology.electronics', 'obj:computer', 'world:electronics/500'),
  ('dom:technology.electronics', 'act:measure', 'world:electronics/500'),
  ('dom:technology.electronics', 'act:observe', 'world:electronics/500'),
  ('dom:technology.electronics', 'act:test', 'world:electronics/500'),
  ('dom:technology.electronics', 'act:process', 'world:electronics/500'),
  ('dom:technology.electronics', 'act:count', 'world:electronics/500'),
  ('dom:technology.electronics', 'act:control', 'world:electronics/500');
