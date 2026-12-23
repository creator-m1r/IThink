-- Электроника: связи с веществами, вычислительной техникой, транспортом и действиями.
-- Метка строк — source = 'world:electronics/200'.

DELETE FROM rita_relation WHERE source = 'world:electronics/200';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/200';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:printed_circuit_board', 'made_of', 'obj:copper', NULL, 1, 'kb', 'world:electronics/200', 'kb'),
  ('obj:printed_circuit_board', 'made_of', 'obj:material', NULL, 2, 'kb', 'world:electronics/200', 'kb'),
  ('obj:resistor', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:electronics/200', 'kb'),
  ('obj:capacitor', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:electronics/200', 'kb'),
  ('obj:inductor', 'made_of', 'obj:copper', NULL, 1, 'kb', 'world:electronics/200', 'kb'),
  ('obj:diode', 'made_of', 'obj:silicon', NULL, 1, 'kb', 'world:electronics/200', 'kb'),
  ('obj:led', 'made_of', 'obj:silicon', NULL, 1, 'kb', 'world:electronics/200', 'kb'),
  ('obj:transistor', 'made_of', 'obj:silicon', NULL, 1, 'kb', 'world:electronics/200', 'kb'),
  ('obj:microchip', 'made_of', 'obj:silicon', NULL, 1, 'kb', 'world:electronics/200', 'kb'),
  ('obj:printed_circuit_board', 'part_of', 'obj:computer', NULL, 1, 'kb', 'world:electronics/200', 'kb'),
  ('obj:microchip', 'part_of', 'obj:computer', NULL, 1, 'kb', 'world:electronics/200', 'kb'),
  ('obj:transistor', 'part_of', 'obj:computer', NULL, 2, 'kb', 'world:electronics/200', 'kb'),
  ('obj:sensor', 'part_of', 'obj:vehicle', NULL, 1, 'kb', 'world:electronics/200', 'kb'),
  ('obj:sensor', 'part_of', 'obj:building', NULL, 2, 'kb', 'world:electronics/200', 'kb'),
  ('obj:relay', 'part_of', 'obj:machine', NULL, 1, 'kb', 'world:electronics/200', 'kb'),
  ('obj:power_source', 'part_of', 'obj:machine', NULL, 2, 'kb', 'world:electronics/200', 'kb'),
  ('obj:printed_circuit_board', 'part_of', 'obj:machine', NULL, 3, 'kb', 'world:electronics/200', 'kb'),
  ('obj:multimeter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/200', 'kb'),
  ('obj:sensor', 'used_for', 'act:observe', NULL, 1, 'kb', 'world:electronics/200', 'kb'),
  ('obj:computer', 'has_part', 'obj:microchip', NULL, 1, 'kb', 'world:electronics/200', 'kb'),
  ('obj:computer', 'has_part', 'obj:printed_circuit_board', NULL, 2, 'kb', 'world:electronics/200', 'kb'),
  ('obj:electronics', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/200', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:copper', 'world:electronics/200'),
  ('dom:technology.electronics', 'obj:material', 'world:electronics/200'),
  ('dom:technology.electronics', 'obj:metal', 'world:electronics/200'),
  ('dom:technology.electronics', 'obj:silicon', 'world:electronics/200'),
  ('dom:technology.electronics', 'obj:computer', 'world:electronics/200'),
  ('dom:technology.electronics', 'obj:vehicle', 'world:electronics/200'),
  ('dom:technology.electronics', 'obj:building', 'world:electronics/200'),
  ('dom:technology.electronics', 'obj:machine', 'world:electronics/200'),
  ('dom:technology.electronics', 'act:measure', 'world:electronics/200'),
  ('dom:technology.electronics', 'act:observe', 'world:electronics/200'),
  ('dom:technology.electronics', 'act:work', 'world:electronics/200');
