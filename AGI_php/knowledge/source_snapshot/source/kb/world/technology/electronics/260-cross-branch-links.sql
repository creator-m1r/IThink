-- Электроника: дополнительные связи с вычислительной техникой, зданиями, материалами и физическими величинами.
-- Метка строк — source = 'world:electronics/260'.

DELETE FROM rita_relation WHERE source = 'world:electronics/260';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/260';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electrical_circuit', 'part_of', 'obj:computer', NULL, 1, 'kb', 'world:electronics/260', 'kb'),
  ('obj:electrical_circuit', 'part_of', 'obj:vehicle', NULL, 2, 'kb', 'world:electronics/260', 'kb'),
  ('obj:electrical_circuit', 'part_of', 'obj:building', NULL, 3, 'kb', 'world:electronics/260', 'kb'),
  ('obj:electrical_circuit', 'part_of', 'obj:room', NULL, 4, 'kb', 'world:electronics/260', 'kb'),
  ('obj:sensor', 'part_of', 'obj:room', NULL, 1, 'kb', 'world:electronics/260', 'kb'),
  ('obj:relay', 'part_of', 'obj:building', NULL, 1, 'kb', 'world:electronics/260', 'kb'),
  ('obj:power_source', 'part_of', 'obj:vehicle', NULL, 1, 'kb', 'world:electronics/260', 'kb'),
  ('obj:battery_cell', 'part_of', 'obj:vehicle', NULL, 1, 'kb', 'world:electronics/260', 'kb'),
  ('obj:multimeter', 'is_a', 'obj:tool', NULL, 2, 'kb', 'world:electronics/260', 'kb'),
  ('obj:electronic_voltmeter', 'is_a', 'obj:tool', NULL, 2, 'kb', 'world:electronics/260', 'kb'),
  ('obj:electronic_ammeter', 'is_a', 'obj:tool', NULL, 2, 'kb', 'world:electronics/260', 'kb'),
  ('obj:ohmmeter', 'is_a', 'obj:tool', NULL, 2, 'kb', 'world:electronics/260', 'kb'),
  ('obj:digital_oscilloscope', 'is_a', 'obj:tool', NULL, 2, 'kb', 'world:electronics/260', 'kb'),
  ('obj:capacitor', 'made_of', 'obj:glass', NULL, 1, 'kb', 'world:electronics/260', 'kb'),
  ('obj:battery_cell', 'made_of', 'obj:plastic', NULL, 1, 'kb', 'world:electronics/260', 'kb'),
  ('obj:relay', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:electronics/260', 'kb'),
  ('obj:power_source', 'has_quality', 'obj:energy', NULL, 1, 'kb', 'world:electronics/260', 'kb'),
  ('obj:battery_cell', 'has_quality', 'obj:energy', NULL, 1, 'kb', 'world:electronics/260', 'kb'),
  ('obj:resistor', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:electronics/260', 'kb'),
  ('obj:capacitor', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:electronics/260', 'kb'),
  ('obj:inductor', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:electronics/260', 'kb'),
  ('obj:digital_oscilloscope', 'used_for', 'act:observe', NULL, 1, 'kb', 'world:electronics/260', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:computer', 'world:electronics/260'),
  ('dom:technology.electronics', 'obj:vehicle', 'world:electronics/260'),
  ('dom:technology.electronics', 'obj:building', 'world:electronics/260'),
  ('dom:technology.electronics', 'obj:room', 'world:electronics/260'),
  ('dom:technology.electronics', 'obj:tool', 'world:electronics/260'),
  ('dom:technology.electronics', 'obj:glass', 'world:electronics/260'),
  ('dom:technology.electronics', 'obj:plastic', 'world:electronics/260'),
  ('dom:technology.electronics', 'obj:metal', 'world:electronics/260'),
  ('dom:technology.electronics', 'obj:energy', 'world:electronics/260'),
  ('dom:technology.electronics', 'obj:temperature', 'world:electronics/260'),
  ('dom:technology.electronics', 'act:observe', 'world:electronics/260');
