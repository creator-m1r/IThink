-- Гидравлика, задача 670: связи и причинные цепочки работы гидросистемы.
-- Источник: ISO 4413, Hydraulic fluid power; учебные сведения о гидроприводах.

DELETE FROM rita_relation WHERE source = 'world:hydraulics/670';
DELETE FROM rita_event WHERE source = 'world:hydraulics/670';
DELETE FROM rita_causal WHERE source = 'world:hydraulics/670';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/670';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_pump', 1, 1, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_reservoir', 1, 2, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_filter', 1, 3, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_pressure_sensor', 1, 4, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:relief_valve', 1, 5, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_pump', 'used_for', 'act:flow', NULL, 6, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_reservoir', 'used_for', 'act:store', NULL, 7, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_filter', 'used_for', 'act:clean', NULL, 8, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:relief_valve', 'used_for', 'act:control', NULL, 9, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_pressure_sensor', 'used_for', 'act:measure', NULL, 10, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_cylinder', 'used_for', 'act:move', NULL, 11, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_motor', 'used_for', 'act:move', NULL, 12, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_accumulator', 'used_for', 'act:store', NULL, 13, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_pump', 'made_of', 'obj:material', NULL, 14, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_filter', 'part_of', 'obj:hydraulic_system', NULL, 15, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_reservoir', 'part_of', 'obj:hydraulic_system', NULL, 16, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_pressure_sensor', 'part_of', 'obj:hydraulic_system', NULL, 17, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_pressure_sensor', 'measured_in', 'obj:pressure', NULL, 18, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_temperature_sensor', 'measured_in', 'obj:temperature', NULL, 19, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:flow_meter', 'measured_in', 'obj:liquid_flow', NULL, 20, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_system', 'has_quality', 'obj:pressure', NULL, 21, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_fluid_temperature', 'has_quality', 'obj:temperature', NULL, 22, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_contamination', 'disjoint', 'obj:hydraulic_cleanliness', NULL, 23, 'kb', 'world:hydraulics/670', 'kb'),
  ('obj:hydraulic_pressure_drop', 'disjoint', 'obj:hydraulic_pressure_ripple', NULL, 24, 'kb', 'world:hydraulics/670', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:hyd670_pump_supplies', 'obj:hydraulic_pump', 'sg', 'перекачивать/перекачать', 'жидкость:acc_sg', 0, NULL, 'world:hydraulics/670'),
  ('ev:hyd670_pressure_rises', 'obj:pressure', 'sg', 'расти/вырасти', 'в гидросистема:prep_sg', 0, 'высокий', 'world:hydraulics/670'),
  ('ev:hyd670_relief_opens', 'obj:relief_valve', 'sg', 'открываться/открыться', '', 0, NULL, 'world:hydraulics/670'),
  ('ev:hyd670_fluid_returns', 'obj:hydraulic_reservoir', 'sg', 'принимать/принять', 'жидкость:acc_sg', 0, NULL, 'world:hydraulics/670'),
  ('ev:hyd670_filter_traps', 'obj:hydraulic_filter', 'sg', 'задерживать/задержать', 'частица:acc_pl', 0, NULL, 'world:hydraulics/670'),
  ('ev:hyd670_filter_clogs', 'obj:hydraulic_filter', 'sg', 'засоряться/засориться', '', 0, 'засорённый', 'world:hydraulics/670'),
  ('ev:hyd670_flow_drops', 'obj:liquid_flow', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:hydraulics/670'),
  ('ev:hyd670_cavitation_appears', 'obj:cavitation', 'sg', 'возникать/возникнуть', 'в насос:prep_sg', 0, NULL, 'world:hydraulics/670'),
  ('ev:hyd670_pump_wears', 'obj:hydraulic_pump', 'sg', 'изнашиваться/износиться', '', 0, 'изношенный', 'world:hydraulics/670'),
  ('ev:hyd670_cylinder_moves', 'obj:hydraulic_cylinder', 'sg', 'перемещать/переместить', 'нагрузка:acc_sg', 0, NULL, 'world:hydraulics/670');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:hyd670_pump_supplies', 'ev:hyd670_pressure_rises', 1, 'world:hydraulics/670'),
  ('ev:hyd670_pressure_rises', 'ev:hyd670_relief_opens', 2, 'world:hydraulics/670'),
  ('ev:hyd670_relief_opens', 'ev:hyd670_fluid_returns', 3, 'world:hydraulics/670'),
  ('ev:hyd670_filter_traps', 'ev:hyd670_filter_clogs', 4, 'world:hydraulics/670'),
  ('ev:hyd670_filter_clogs', 'ev:hyd670_flow_drops', 5, 'world:hydraulics/670'),
  ('ev:hyd670_flow_drops', 'ev:hyd670_cavitation_appears', 6, 'world:hydraulics/670'),
  ('ev:hyd670_cavitation_appears', 'ev:hyd670_pump_wears', 7, 'world:hydraulics/670'),
  ('ev:hyd670_pressure_rises', 'ev:hyd670_cylinder_moves', 8, 'world:hydraulics/670'),
  ('ev:hyd670_pump_supplies', 'ev:hyd670_cylinder_moves', 9, 'world:hydraulics/670'),
  ('ev:hyd670_filter_clogs', 'ev:hyd670_pump_wears', 10, 'world:hydraulics/670');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_system', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:hydraulic_reservoir', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filter', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_sensor', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:relief_valve', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:hydraulic_motor', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:hydraulic_accumulator', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:hydraulic_temperature_sensor', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:flow_meter', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:hydraulic_fluid_temperature', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:hydraulic_contamination', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cleanliness', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_drop', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_ripple', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:liquid_flow', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:cavitation', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:pressure', 'world:hydraulics/670'),
  ('dom:technology.hydraulics', 'obj:temperature', 'world:hydraulics/670');
