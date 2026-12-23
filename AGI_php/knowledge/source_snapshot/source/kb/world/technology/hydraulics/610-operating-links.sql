-- Гидравлика, задача 610: рабочие связи и причины неисправностей гидросистемы.
-- Метка строк — source = 'world:hydraulics/610'.
-- Сведения: ISO 4413, ISO 1219-1; учебник «Гидравлика и гидропривод».

DELETE FROM rita_relation WHERE source = 'world:hydraulics/610';
DELETE FROM rita_event WHERE source = 'world:hydraulics/610';
DELETE FROM rita_causal WHERE source = 'world:hydraulics/610';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/610';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_reservoir', 1, 1, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_pump', 1, 2, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_filter', 1, 3, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_distributor', 1, 4, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_actuator', 1, 5, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_pressure_sensor', 1, 6, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_pump', 'used_for', 'act:flow', NULL, 7, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_pump', 'used_for', 'act:flow', NULL, 8, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_distributor', 'used_for', 'act:control', NULL, 9, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_actuator', 'used_for', 'act:move', NULL, 10, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_filter', 'used_for', 'act:clean', NULL, 11, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_pressure_sensor', 'measured_in', 'obj:pressure', NULL, 12, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_temperature_sensor', 'measured_in', 'obj:temperature', NULL, 13, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:flow_meter', 'measured_in', 'obj:liquid_flow', NULL, 14, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_cylinder', 'part_of', 'obj:hydraulic_actuator', NULL, 15, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_motor', 'part_of', 'obj:hydraulic_actuator', NULL, 16, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_oil', 'used_for', 'act:work', NULL, 17, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_accumulator', 'used_for', 'act:store', NULL, 18, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:relief_valve', 'used_for', 'act:control', NULL, 19, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_pressure_reducer', 'used_for', 'act:control', NULL, 20, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_system', 'has_quality', 'obj:pressure', NULL, 21, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_system', 'has_quality', 'obj:temperature', NULL, 22, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_contamination', 'disjoint', 'obj:hydraulic_cleanliness', NULL, 23, 'kb', 'world:hydraulics/610', 'kb'),
  ('obj:hydraulic_pressure_drop', 'disjoint', 'obj:hydraulic_pressure_ripple', NULL, 24, 'kb', 'world:hydraulics/610', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:hyd610_pump_pressurizes', 'obj:hydraulic_pump', 'sg', 'создавать/создать', 'давление:acc_sg', 0, NULL, 'world:hydraulics/610'),
  ('ev:hyd610_flow_enters_line', 'obj:liquid_flow', 'sg', 'поступать/поступить', 'в гидравлический контур:acc_sg', 0, NULL, 'world:hydraulics/610'),
  ('ev:hyd610_distributor_routes', 'obj:hydraulic_distributor', 'sg', 'направлять/направить', 'поток:acc_sg', 0, NULL, 'world:hydraulics/610'),
  ('ev:hyd610_actuator_moves', 'obj:hydraulic_actuator', 'sg', 'перемещать/переместить', 'механизм:acc_sg', 0, NULL, 'world:hydraulics/610'),
  ('ev:hyd610_contamination_enters', 'obj:hydraulic_contamination', 'sg', 'попадать/попасть', 'в жидкость:acc_sg', 0, NULL, 'world:hydraulics/610'),
  ('ev:hyd610_filter_clogs', 'obj:hydraulic_filter', 'sg', 'засоряться/засориться', '', 0, 'засорённый', 'world:hydraulics/610'),
  ('ev:hyd610_flow_drops', 'obj:liquid_flow', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:hydraulics/610'),
  ('ev:hyd610_resistance_heats', 'obj:hydraulic_resistance', 'sg', 'нагревать/нагреть', 'жидкость:acc_sg', 0, NULL, 'world:hydraulics/610'),
  ('ev:hyd610_temperature_rises', 'obj:temperature', 'sg', 'расти/вырасти', 'в жидкость:prep_sg', 0, 'высокий', 'world:hydraulics/610'),
  ('ev:hyd610_relief_opens', 'obj:relief_valve', 'sg', 'открываться/открыться', '', 0, NULL, 'world:hydraulics/610');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:hyd610_pump_pressurizes', 'ev:hyd610_flow_enters_line', 1, 'world:hydraulics/610'),
  ('ev:hyd610_flow_enters_line', 'ev:hyd610_distributor_routes', 2, 'world:hydraulics/610'),
  ('ev:hyd610_distributor_routes', 'ev:hyd610_actuator_moves', 3, 'world:hydraulics/610'),
  ('ev:hyd610_contamination_enters', 'ev:hyd610_filter_clogs', 4, 'world:hydraulics/610'),
  ('ev:hyd610_filter_clogs', 'ev:hyd610_flow_drops', 5, 'world:hydraulics/610'),
  ('ev:hyd610_flow_drops', 'ev:hyd610_actuator_moves', 6, 'world:hydraulics/610'),
  ('ev:hyd610_flow_enters_line', 'ev:hyd610_resistance_heats', 7, 'world:hydraulics/610'),
  ('ev:hyd610_resistance_heats', 'ev:hyd610_temperature_rises', 8, 'world:hydraulics/610'),
  ('ev:hyd610_pump_pressurizes', 'ev:hyd610_relief_opens', 9, 'world:hydraulics/610'),
  ('ev:hyd610_temperature_rises', 'ev:hyd610_relief_opens', 10, 'world:hydraulics/610');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_system', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_reservoir', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filter', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_distributor', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_actuator', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_sensor', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_temperature_sensor', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:flow_meter', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_motor', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_oil', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_accumulator', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:relief_valve', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_reducer', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_contamination', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cleanliness', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_drop', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_ripple', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:hydraulic_resistance', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:pressure', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:temperature', 'world:hydraulics/610'),
  ('dom:technology.hydraulics', 'obj:liquid_flow', 'world:hydraulics/610');
