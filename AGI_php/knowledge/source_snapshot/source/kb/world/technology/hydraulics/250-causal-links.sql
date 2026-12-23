-- Гидравлика, задача 250: связи компонентов и причинные цепочки работы гидросистемы.
-- Новых понятий нет: используются сущности предыдущих задач ветви гидравлики.
-- Метка строк — source = 'world:hydraulics/250'.
-- Сведения: Большая российская энциклопедия, статьи «Гидропривод» и «Гидравлика»;
-- учебник «Гидравлика и гидропривод», разделы о клапанах, насосах и рабочей жидкости.

DELETE FROM rita_relation WHERE source = 'world:hydraulics/250';
DELETE FROM rita_event WHERE source = 'world:hydraulics/250';
DELETE FROM rita_causal WHERE source = 'world:hydraulics/250';
DELETE FROM rita_domain_member WHERE source = 'world:hydraulics/250';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_pump', 1, 11, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_line', 1, 12, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_distributor', 1, 13, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_system', 'has_part', 'obj:hydraulic_actuator', 1, 14, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_pump', 'used_for', 'act:move', NULL, 15, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_distributor', 'used_for', 'act:control', NULL, 16, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_cylinder', 'used_for', 'act:move', NULL, 17, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_motor', 'used_for', 'act:move', NULL, 18, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_pump', 'has_quality', 'obj:liquid_flow', NULL, 20, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_cylinder', 'has_quality', 'obj:force', NULL, 21, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_motor', 'has_quality', 'obj:torque', NULL, 22, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_accumulator', 'has_quality', 'obj:pressure', NULL, 23, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_filter', 'used_for', 'act:clean', NULL, 24, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:relief_valve', 'used_for', 'act:control', NULL, 25, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:pressure_regulator', 'used_for', 'act:control', NULL, 26, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_accumulator', 'part_of', 'obj:hydraulic_system', NULL, 27, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_filter', 'part_of', 'obj:hydraulic_system', NULL, 28, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_distributor', 'part_of', 'obj:hydraulic_system', NULL, 29, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_actuator', 'part_of', 'obj:hydraulic_system', NULL, 30, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_pressure_sensor', 'measured_in', 'obj:pressure', NULL, 31, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_temperature_sensor', 'measured_in', 'obj:temperature', NULL, 32, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:flow_meter', 'measured_in', 'obj:liquid_flow', NULL, 33, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_contamination', 'disjoint', 'obj:hydraulic_cleanliness', NULL, 35, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_pressure_reducer', 'part_of', 'obj:hydraulic_system', NULL, 36, 'kb', 'world:hydraulics/250', 'kb'),
  ('obj:hydraulic_proportional_valve', 'part_of', 'obj:hydraulic_system', NULL, 37, 'kb', 'world:hydraulics/250', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:hyd250_pump_pressurizes', 'obj:hydraulic_pump', 'sg', 'нагнетать/нагнать', 'жидкость:acc_sg', 0, NULL, 'world:hydraulics/250'),
  ('ev:hyd250_flow_enters_line', 'obj:working_fluid', 'sg', 'поступать/поступить', 'в поток:acc_sg', 0, NULL, 'world:hydraulics/250'),
  ('ev:hyd250_distributor_switches', 'obj:hydraulic_distributor', 'sg', 'переключать/переключить', 'поток:acc_sg', 0, NULL, 'world:hydraulics/250'),
  ('ev:hyd250_cylinder_moves', 'obj:hydraulic_cylinder', 'sg', 'перемещать/переместить', 'шток:acc_sg', 0, NULL, 'world:hydraulics/250'),
  ('ev:hyd250_motor_rotates', 'obj:hydraulic_motor', 'sg', 'вращать/повернуть', 'вал:acc_sg', 0, NULL, 'world:hydraulics/250'),
  ('ev:hyd250_pressure_increases', 'obj:hydraulic_system', 'sg', 'повышать/повысить', 'давление:acc_sg', 0, NULL, 'world:hydraulics/250'),
  ('ev:hyd250_relief_protects', 'obj:relief_valve', 'sg', 'защищать/защитить', 'система:acc_sg', 0, NULL, 'world:hydraulics/250'),
  ('ev:hyd250_accumulator_stores', 'obj:hydraulic_accumulator', 'sg', 'накапливать/накопить', 'энергия:acc_sg', 0, NULL, 'world:hydraulics/250'),
  ('ev:hyd250_filter_cleans', 'obj:hydraulic_filter', 'sg', 'очищать/очистить', 'жидкость:acc_sg', 0, NULL, 'world:hydraulics/250'),
  ('ev:hyd250_contamination_wears', 'obj:hydraulic_contamination', 'sg', 'ускорять/ускорить', 'износ:acc_sg', 0, NULL, 'world:hydraulics/250'),
  ('ev:hyd250_friction_heats', 'obj:hydraulic_resistance', 'sg', 'нагревать/нагреть', 'жидкость:acc_sg', 0, NULL, 'world:hydraulics/250'),
  ('ev:hyd250_cooler_removes_heat', 'obj:hydraulic_cooler', 'sg', 'отводить', 'тепло', 0, NULL, 'world:hydraulics/250');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:hyd250_pump_pressurizes', 'ev:hyd250_flow_enters_line', 1, 'world:hydraulics/250'),
  ('ev:hyd250_flow_enters_line', 'ev:hyd250_distributor_switches', 2, 'world:hydraulics/250'),
  ('ev:hyd250_distributor_switches', 'ev:hyd250_cylinder_moves', 3, 'world:hydraulics/250'),
  ('ev:hyd250_distributor_switches', 'ev:hyd250_motor_rotates', 4, 'world:hydraulics/250'),
  ('ev:hyd250_pump_pressurizes', 'ev:hyd250_pressure_increases', 5, 'world:hydraulics/250'),
  ('ev:hyd250_pressure_increases', 'ev:hyd250_relief_protects', 6, 'world:hydraulics/250'),
  ('ev:hyd250_pressure_increases', 'ev:hyd250_accumulator_stores', 7, 'world:hydraulics/250'),
  ('ev:hyd250_filter_cleans', 'ev:hyd250_contamination_wears', 8, 'world:hydraulics/250'),
  ('ev:hyd250_contamination_wears', 'ev:hyd250_friction_heats', 9, 'world:hydraulics/250'),
  ('ev:hyd250_pressure_increases', 'ev:hyd250_friction_heats', 10, 'world:hydraulics/250'),
  ('ev:hyd250_friction_heats', 'ev:hyd250_cooler_removes_heat', 11, 'world:hydraulics/250'),
  ('ev:hyd250_pressure_increases', 'ev:hyd250_cylinder_moves', 12, 'world:hydraulics/250');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.hydraulics', 'obj:hydraulic_system', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'obj:hydraulic_pump', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'obj:hydraulic_line', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'obj:hydraulic_distributor', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'obj:hydraulic_actuator', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cylinder', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'obj:hydraulic_motor', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'obj:working_fluid', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'obj:relief_valve', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'obj:hydraulic_accumulator', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'obj:hydraulic_filter', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'obj:hydraulic_contamination', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'obj:hydraulic_resistance', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'obj:hydraulic_cooler', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'act:move', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'act:control', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'act:clean', 'world:hydraulics/250'),
  ('dom:technology.hydraulics', 'act:control', 'world:hydraulics/250');
