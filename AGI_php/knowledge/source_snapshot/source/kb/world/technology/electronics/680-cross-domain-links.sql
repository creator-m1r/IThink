-- Электроника: связи компонентов с материалами, машинами, транспортом и зданиями.
-- Источник: общие сведения по электротехнике и применению электронных компонентов.

DELETE FROM rita_relation WHERE source = 'world:electronics/680';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/680';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electronic_component', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:electronics/680', 'kb'),
  ('obj:electronic_component', 'part_of', 'obj:computer', NULL, 1, 'kb', 'world:electronics/680', 'kb'),
  ('obj:electronic_component', 'part_of', 'obj:machine', NULL, 2, 'kb', 'world:electronics/680', 'kb'),
  ('obj:printed_circuit_board', 'part_of', 'obj:computer', NULL, 1, 'kb', 'world:electronics/680', 'kb'),
  ('obj:printed_circuit_board', 'part_of', 'obj:machine', NULL, 2, 'kb', 'world:electronics/680', 'kb'),
  ('obj:printed_circuit_board', 'part_of', 'obj:car', NULL, 3, 'kb', 'world:electronics/680', 'kb'),
  ('obj:resistor', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:electronics/680', 'kb'),
  ('obj:capacitor', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:electronics/680', 'kb'),
  ('obj:electrical_conductor', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:electronics/680', 'kb'),
  ('obj:electrical_insulator', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:electronics/680', 'kb'),
  ('obj:antenna', 'part_of', 'obj:ship', NULL, 1, 'kb', 'world:electronics/680', 'kb'),
  ('obj:antenna', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:electronics/680', 'kb'),
  ('obj:microcontroller', 'part_of', 'obj:computer', NULL, 1, 'kb', 'world:electronics/680', 'kb'),
  ('obj:microcontroller', 'part_of', 'obj:machine', NULL, 2, 'kb', 'world:electronics/680', 'kb'),
  ('obj:power_source', 'part_of', 'obj:vehicle', NULL, 1, 'kb', 'world:electronics/680', 'kb'),
  ('obj:power_source', 'part_of', 'obj:computer', NULL, 2, 'kb', 'world:electronics/680', 'kb'),
  ('obj:thermistor', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:electronics/680', 'kb'),
  ('obj:thermistor', 'part_of', 'obj:machine', NULL, 2, 'kb', 'world:electronics/680', 'kb'),
  ('obj:sensor', 'part_of', 'obj:machine', NULL, 1, 'kb', 'world:electronics/680', 'kb'),
  ('obj:sensor', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:electronics/680', 'kb'),
  ('obj:microchip', 'part_of', 'obj:computer', NULL, 1, 'kb', 'world:electronics/680', 'kb'),
  ('obj:headlight', 'part_of', 'obj:car', NULL, 1, 'kb', 'world:electronics/680', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:electronic_component', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:printed_circuit_board', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:resistor', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:capacitor', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:electrical_conductor', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:electrical_insulator', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:antenna', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:microcontroller', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:power_source', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:thermistor', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:sensor', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:microchip', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:headlight', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:material', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:metal', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:computer', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:machine', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:car', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:ship', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:building', 'world:electronics/680'),
  ('dom:technology.electronics', 'obj:vehicle', 'world:electronics/680');
