-- Гидравлика, задача 190: связи регулирования и причинные цепочки работы системы.
-- Метка строк — source = 'world:hydraulics/190'.
-- Сведения: учебник «Гидравлика и гидропривод», разделы о клапанах, насосах и загрязнении;
-- Большая российская энциклопедия, статьи «Гидропривод» и «Гидравлика».

DELETE FROM rita_relation WHERE source = 'world:hydraulics/190';
DELETE FROM rita_event WHERE source = 'world:hydraulics/190';
DELETE FROM rita_causal WHERE source = 'world:hydraulics/190';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_power_unit', 'has_part', 'obj:hydraulic_pressure_sensor', 1, 6, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_power_unit', 'has_part', 'obj:hydraulic_temperature_sensor', 1, 7, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_power_unit', 'has_part', 'obj:hydraulic_suction_filter', 1, 8, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_power_unit', 'has_part', 'obj:hydraulic_breather', 1, 9, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:relief_valve', 1, 10, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_pressure_reducer', 1, 11, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_counterbalance_valve', 1, 12, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_proportional_valve', 1, 13, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_sequence_valve', 'used_for', 'act:control', NULL, 3, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_pressure_reducer', 'used_for', 'act:control', NULL, 3, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_counterbalance_valve', 'used_for', 'act:control', NULL, 3, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_pilot_valve', 'used_for', 'act:control', NULL, 3, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_pump_controller', 'used_for', 'act:control', NULL, 3, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_pressure_compensator', 'used_for', 'act:control', NULL, 3, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_load_sensing', 'used_for', 'act:control', NULL, 3, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_contamination', 'disjoint', 'obj:hydraulic_energy_efficiency', NULL, 1, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_fluid_temperature', 'measured_in', 'obj:temperature', NULL, 2, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_cylinder_cushion', 'part_of', 'obj:hydraulic_cylinder', NULL, 3, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_decompression', 'used_for', 'act:process', NULL, 4, 'kb', 'world:hydraulics/190', 'kb'),
  ('obj:hydraulic_energy_efficiency', 'measured_in', 'obj:percent', NULL, 1, 'kb', 'world:hydraulics/190', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:hyd190_pump_supplies', 'obj:hydraulic_pump', 'sg', 'перекачивать/перекачать', 'жидкость:acc_sg в контур:acc_sg', 0, NULL, 'world:hydraulics/190'),
  ('ev:hyd190_pressure_rises', 'obj:hydraulic_circuit', 'sg', 'повышать/повысить', 'давление:acc_sg', 0, NULL, 'world:hydraulics/190'),
  ('ev:hyd190_relief_opens', 'obj:relief_valve', 'sg', 'открывать/открыть', 'путь:acc_sg', 0, NULL, 'world:hydraulics/190'),
  ('ev:hyd190_reducer_limits', 'obj:hydraulic_pressure_reducer', 'sg', 'ограничивать/ограничить', 'давление:acc_sg', 0, NULL, 'world:hydraulics/190'),
  ('ev:hyd190_proportional_adjusts', 'obj:hydraulic_proportional_valve', 'sg', 'регулировать/отрегулировать', 'расход:acc_sg', 0, NULL, 'world:hydraulics/190'),
  ('ev:hyd190_counterbalance_holds', 'obj:hydraulic_counterbalance_valve', 'sg', 'удерживать/удержать', 'нагрузка:acc_sg', 0, NULL, 'world:hydraulics/190'),
  ('ev:hyd190_actuator_moves', 'obj:hydraulic_actuator', 'sg', 'перемещать/переместить', 'механизм:acc_sg', 0, NULL, 'world:hydraulics/190'),
  ('ev:hyd190_fluid_heats', 'obj:hydraulic_fluid_temperature', 'sg', 'нагревать/нагреть', 'жидкость:acc_sg', 0, NULL, 'world:hydraulics/190'),
  ('ev:hyd190_contamination_wears', 'obj:hydraulic_contamination', 'sg', 'ускорять/ускорить', 'износ:acc_sg', 0, NULL, 'world:hydraulics/190'),
  ('ev:hyd190_decompression_unloads', 'obj:hydraulic_decompression', 'sg', 'разгружать/разгрузить', 'насос:acc_sg', 0, NULL, 'world:hydraulics/190');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:hyd190_pump_supplies', 'ev:hyd190_pressure_rises', 1, 'world:hydraulics/190'),
  ('ev:hyd190_pressure_rises', 'ev:hyd190_relief_opens', 2, 'world:hydraulics/190'),
  ('ev:hyd190_pressure_rises', 'ev:hyd190_reducer_limits', 3, 'world:hydraulics/190'),
  ('ev:hyd190_reducer_limits', 'ev:hyd190_proportional_adjusts', 4, 'world:hydraulics/190'),
  ('ev:hyd190_proportional_adjusts', 'ev:hyd190_actuator_moves', 5, 'world:hydraulics/190'),
  ('ev:hyd190_counterbalance_holds', 'ev:hyd190_actuator_moves', 6, 'world:hydraulics/190'),
  ('ev:hyd190_actuator_moves', 'ev:hyd190_fluid_heats', 7, 'world:hydraulics/190'),
  ('ev:hyd190_contamination_wears', 'ev:hyd190_pressure_rises', 8, 'world:hydraulics/190'),
  ('ev:hyd190_decompression_unloads', 'ev:hyd190_fluid_heats', 9, 'world:hydraulics/190'),
  ('ev:hyd190_pump_supplies', 'ev:hyd190_actuator_moves', 10, 'world:hydraulics/190');
