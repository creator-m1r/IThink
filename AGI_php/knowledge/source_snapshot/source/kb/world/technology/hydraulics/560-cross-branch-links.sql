-- Гидравлика, задача 560: перекрёстные связи с существующими понятиями других областей.
-- Новых понятий нет; используются существующие сущности гидравлики, техники, материалов и физики.
-- Метка строк — source = 'world:hydraulics/560'.
-- Сведения: ISO 4413, «Hydraulic fluid power — General rules and safety requirements»;
-- ISO 1219-1, «Fluid power systems and components»; учебник «Гидравлика и гидропривод».

DELETE FROM rita_relation WHERE source = 'world:hydraulics/560';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/560';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_system', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_power_unit', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_power_unit', 'is_a', 'obj:device', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_pump', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_cylinder', 'is_a', 'obj:device', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_pressure_sensor', 'is_a', 'obj:device', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_flow_sensor', 'is_a', 'obj:device', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_manometer', 'is_a', 'obj:device', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_cylinder', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_press', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_pipe', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_hose', 'made_of', 'obj:material', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_seal', 'made_of', 'obj:material', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_reservoir', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_tank', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_oil', 'is_a', 'obj:liquid', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:working_fluid', 'is_a', 'obj:liquid', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_cylinder', 'has_quality', 'obj:force', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_press', 'has_quality', 'obj:force', NULL, 2, 'kb', 'world:hydraulics/560', 'kb'),
  ('obj:hydraulic_fluid_temperature', 'measured_in', 'obj:temperature', NULL, 2, 'kb', 'world:hydraulics/560', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:machine', 'world:hydraulics/560'),
  ('dom:technology.hydraulics', 'obj:device', 'world:hydraulics/560'),
  ('dom:technology.hydraulics', 'obj:steel', 'world:hydraulics/560'),
  ('dom:technology.hydraulics', 'obj:metal', 'world:hydraulics/560'),
  ('dom:technology.hydraulics', 'obj:material', 'world:hydraulics/560'),
  ('dom:technology.hydraulics', 'obj:liquid', 'world:hydraulics/560'),
  ('dom:technology.hydraulics', 'obj:force', 'world:hydraulics/560'),
  ('dom:technology.hydraulics', 'obj:temperature', 'world:hydraulics/560');
