-- Гидравлика, задача 490: связи и причинные цепочки работы гидросистемы.
-- Метка строк — source = 'world:hydraulics/490'.
-- Сведения: учебник «Гидравлика и гидропривод», разделы о насосах, клапанах,
-- рабочей жидкости и неисправностях гидросистем.

DELETE FROM rita_relation WHERE source = 'world:hydraulics/490';
DELETE FROM rita_event WHERE source = 'world:hydraulics/490';
DELETE FROM rita_causal WHERE source = 'world:hydraulics/490';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/490';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_pump', 1, 1, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_line', 1, 2, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_distributor', 1, 3, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_actuator', 1, 4, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_accumulator', 1, 5, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_filter', 1, 6, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_pressure_reducer', 1, 7, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_proportional_valve', 1, 8, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_pump', 'used_for', 'act:flow', NULL, 9, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_distributor', 'used_for', 'act:control', NULL, 10, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_actuator', 'used_for', 'act:move', NULL, 11, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_cylinder', 'used_for', 'act:move', NULL, 12, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_motor', 'used_for', 'act:move', NULL, 13, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_filter', 'used_for', 'act:clean', NULL, 14, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:relief_valve', 'used_for', 'act:control', NULL, 15, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:pressure_regulator', 'used_for', 'act:control', NULL, 16, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_accumulator', 'used_for', 'act:work', NULL, 17, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_pressure_sensor', 'measured_in', 'obj:pressure', NULL, 18, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_temperature_sensor', 'measured_in', 'obj:temperature', NULL, 19, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:flow_meter', 'measured_in', 'obj:liquid_flow', NULL, 20, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_contamination', 'disjoint', 'obj:hydraulic_cleanliness', NULL, 21, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_pressure_drop', 'disjoint', 'obj:hydraulic_pressure_ripple', NULL, 22, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_filter_clogging', 'disjoint', 'obj:hydraulic_valve_sticking', NULL, 23, 'kb', 'world:hydraulics/490', 'kb'),
  ('obj:hydraulic_system_overload', 'has_quality', 'obj:force', NULL, 24, 'kb', 'world:hydraulics/490', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:hyd490_pump_supplies', 'obj:hydraulic_pump', 'sg', 'перекачивать/перекачать', 'жидкость:acc_sg', 0, NULL, 'world:hydraulics/490'),
  ('ev:hyd490_pressure_rises', 'obj:pressure', 'sg', 'расти/вырасти', 'в гидросистема:prep_sg', 0, 'высокий', 'world:hydraulics/490'),
  ('ev:hyd490_relief_opens', 'obj:relief_valve', 'sg', 'открываться/открыться', '', 0, NULL, 'world:hydraulics/490'),
  ('ev:hyd490_reducer_limits', 'obj:hydraulic_pressure_reducer', 'sg', 'ограничивать/ограничить', 'давление:acc_sg', 0, NULL, 'world:hydraulics/490'),
  ('ev:hyd490_flow_adjusts', 'obj:hydraulic_proportional_valve', 'sg', 'регулировать/отрегулировать', 'расход:acc_sg', 0, NULL, 'world:hydraulics/490'),
  ('ev:hyd490_actuator_moves', 'obj:hydraulic_actuator', 'sg', 'перемещать/переместить', 'механизм:acc_sg', 0, NULL, 'world:hydraulics/490'),
  ('ev:hyd490_fluid_heats', 'obj:hydraulic_fluid_temperature', 'sg', 'нагревать/нагреть', 'жидкость:acc_sg', 0, NULL, 'world:hydraulics/490'),
  ('ev:hyd490_contamination_wears', 'obj:hydraulic_contamination', 'sg', 'ускорять/ускорить', 'износ:acc_sg', 0, NULL, 'world:hydraulics/490'),
  ('ev:hyd490_filter_clogs', 'obj:hydraulic_filter', 'sg', 'засоряться/засориться', '', 0, 'засорённый', 'world:hydraulics/490'),
  ('ev:hyd490_flow_drops', 'obj:liquid_flow', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:hydraulics/490'),
  ('ev:hyd490_cavitation_appears', 'obj:cavitation', 'sg', 'возникать/возникнуть', 'в насос:prep_sg', 0, NULL, 'world:hydraulics/490'),
  ('ev:hyd490_pump_damages', 'obj:hydraulic_pump', 'sg', 'повреждаться/повредиться', '', 0, 'повреждённый', 'world:hydraulics/490');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:hyd490_pump_supplies', 'ev:hyd490_pressure_rises', 1, 'world:hydraulics/490'),
  ('ev:hyd490_pressure_rises', 'ev:hyd490_relief_opens', 2, 'world:hydraulics/490'),
  ('ev:hyd490_pressure_rises', 'ev:hyd490_reducer_limits', 3, 'world:hydraulics/490'),
  ('ev:hyd490_reducer_limits', 'ev:hyd490_flow_adjusts', 4, 'world:hydraulics/490'),
  ('ev:hyd490_flow_adjusts', 'ev:hyd490_actuator_moves', 5, 'world:hydraulics/490'),
  ('ev:hyd490_actuator_moves', 'ev:hyd490_fluid_heats', 6, 'world:hydraulics/490'),
  ('ev:hyd490_contamination_wears', 'ev:hyd490_filter_clogs', 7, 'world:hydraulics/490'),
  ('ev:hyd490_filter_clogs', 'ev:hyd490_flow_drops', 8, 'world:hydraulics/490'),
  ('ev:hyd490_flow_drops', 'ev:hyd490_cavitation_appears', 9, 'world:hydraulics/490'),
  ('ev:hyd490_cavitation_appears', 'ev:hyd490_pump_damages', 10, 'world:hydraulics/490'),
  ('ev:hyd490_contamination_wears', 'ev:hyd490_pressure_rises', 11, 'world:hydraulics/490');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_system', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_line', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_distributor', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_actuator', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_accumulator', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filter', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_reducer', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_proportional_valve', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_motor', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:relief_valve', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:pressure_regulator', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_sensor', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_temperature_sensor', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:flow_meter', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_contamination', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cleanliness', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_drop', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pressure_ripple', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filter_clogging', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_valve_sticking', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:hydraulic_system_overload', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:pressure', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:temperature', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:liquid_flow', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:force', 'world:hydraulics/490'),
  ('dom:technology.hydraulics', 'obj:cavitation', 'world:hydraulics/490');
