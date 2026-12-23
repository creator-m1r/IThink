-- Электроника: связи с материалами, машинами, транспортом, зданиями и компьютерами.
-- Источник: общие сведения по электротехнике и применению электронных устройств.

DELETE FROM rita_relation WHERE source = 'world:electronics/620';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/620';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:resistor', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:electronics/620', 'kb'),
  ('obj:capacitor', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:electronics/620', 'kb'),
  ('obj:electrical_conductor', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:electronics/620', 'kb'),
  ('obj:electrical_insulator', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:electronics/620', 'kb'),
  ('obj:electronic_component', 'part_of', 'obj:artifact', NULL, 1, 'kb', 'world:electronics/620', 'kb'),
  ('obj:printed_circuit_board', 'part_of', 'obj:computer', NULL, 1, 'kb', 'world:electronics/620', 'kb'),
  ('obj:antenna', 'part_of', 'obj:car', NULL, 1, 'kb', 'world:electronics/620', 'kb'),
  ('obj:antenna', 'part_of', 'obj:ship', NULL, 2, 'kb', 'world:electronics/620', 'kb'),
  ('obj:antenna', 'part_of', 'obj:building', NULL, 3, 'kb', 'world:electronics/620', 'kb'),
  ('obj:sensor', 'part_of', 'obj:car', NULL, 1, 'kb', 'world:electronics/620', 'kb'),
  ('obj:sensor', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:electronics/620', 'kb'),
  ('obj:sensor', 'part_of', 'obj:machine', NULL, 3, 'kb', 'world:electronics/620', 'kb'),
  ('obj:power_source', 'part_of', 'obj:car', NULL, 1, 'kb', 'world:electronics/620', 'kb'),
  ('obj:power_source', 'part_of', 'obj:computer', NULL, 2, 'kb', 'world:electronics/620', 'kb'),
  ('obj:power_source', 'part_of', 'obj:machine', NULL, 3, 'kb', 'world:electronics/620', 'kb'),
  ('obj:microcontroller', 'part_of', 'obj:car', NULL, 1, 'kb', 'world:electronics/620', 'kb'),
  ('obj:microcontroller', 'part_of', 'obj:machine', NULL, 2, 'kb', 'world:electronics/620', 'kb'),
  ('obj:thermistor', 'part_of', 'obj:car', NULL, 1, 'kb', 'world:electronics/620', 'kb'),
  ('obj:thermistor', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:electronics/620', 'kb'),
  ('obj:led', 'part_of', 'obj:car', NULL, 1, 'kb', 'world:electronics/620', 'kb'),
  ('obj:led', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:electronics/620', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:resistor', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:capacitor', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:electrical_conductor', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:electrical_insulator', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:electronic_component', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:printed_circuit_board', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:antenna', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:sensor', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:power_source', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:microcontroller', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:thermistor', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:led', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:metal', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:material', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:artifact', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:computer', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:car', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:ship', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:building', 'world:electronics/620'),
  ('dom:technology.electronics', 'obj:machine', 'world:electronics/620');
