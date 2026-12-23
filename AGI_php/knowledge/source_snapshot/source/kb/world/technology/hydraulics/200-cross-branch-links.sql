-- Гидравлика, задача 200: перекрёстные связи с общей картиной мира.
-- Метка строк — source = 'world:hydraulics/200'.

DELETE FROM rita_relation WHERE source = 'world:hydraulics/200';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/200';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_power_unit', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_pump', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_cylinder', 'is_a', 'obj:device', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_actuator', 'is_a', 'obj:device', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_pressure_sensor', 'is_a', 'obj:sensor', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_flow_sensor', 'is_a', 'obj:sensor', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_manometer', 'is_a', 'obj:device', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_reservoir', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_tank', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_pipe', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_hose', 'made_of', 'obj:material', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_seal', 'made_of', 'obj:material', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_oil', 'is_a', 'obj:liquid', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:working_fluid', 'is_a', 'obj:liquid', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_power_unit', 'used_for', 'act:work', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_pump', 'used_for', 'act:flow', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_cylinder', 'used_for', 'act:move', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_actuator', 'used_for', 'act:move', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_pressure_sensor', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_flow_sensor', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_manometer', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_press', 'used_for', 'act:work', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_drive', 'used_for', 'act:work', NULL, 2, 'kb', 'world:hydraulics/200', 'kb'),
  ('obj:hydraulic_fluid_temperature', 'measured_in', 'obj:temperature', NULL, 2, 'kb', 'world:hydraulics/200', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:machine', 'world:hydraulics/200'),
  ('dom:technology.hydraulics', 'obj:device', 'world:hydraulics/200'),
  ('dom:technology.hydraulics', 'obj:sensor', 'world:hydraulics/200'),
  ('dom:technology.hydraulics', 'obj:metal', 'world:hydraulics/200'),
  ('dom:technology.hydraulics', 'obj:material', 'world:hydraulics/200'),
  ('dom:technology.hydraulics', 'obj:liquid', 'world:hydraulics/200'),
  ('dom:technology.hydraulics', 'obj:temperature', 'world:hydraulics/200');
