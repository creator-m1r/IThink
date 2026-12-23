-- Гидравлика, задача 130: связи узлов контура и причинные цепочки контроля и работы.
-- Новых понятий нет: используются сущности предыдущих задач ветви.
-- Метка строк — source = 'world:hydraulics/130'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Гидропривод», «Гидравлика»;
-- учебник «Гидравлика и гидропривод», разделы о гидролиниях, фильтрации, измерении и регулировании.

DELETE FROM rita_relation WHERE source = 'world:hydraulics/130';
DELETE FROM rita_event WHERE source = 'world:hydraulics/130';
DELETE FROM rita_causal WHERE source = 'world:hydraulics/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_station', 'has_part', 'obj:hydraulic_pump', 1, 1, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:hydraulic_tank', 1, 2, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:hydraulic_pressure_sensor', 1, 3, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:hydraulic_temperature_sensor', 1, 4, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:hydraulic_level_sensor', 1, 5, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:hydraulic_suction_filter', 1, 6, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:hydraulic_return_filter', 1, 7, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:hydraulic_breather', 1, 8, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_distributor', 1, 1, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_flow_divider', 1, 2, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_pressure_sensor', 1, 3, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_temperature_sensor', 1, 4, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_quick_coupling', 2, 5, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_pipe_clamp', 2, 6, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_test_point', 1, 7, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_orifice', 1, 8, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_actuator', 1, 9, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_pump', 'part_of', 'obj:hydraulic_station', NULL, 1, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_tank', 'part_of', 'obj:hydraulic_station', NULL, 2, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_pressure_sensor', 'part_of', 'obj:hydraulic_circuit', NULL, 1, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_temperature_sensor', 'part_of', 'obj:hydraulic_circuit', NULL, 2, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_flow_divider', 'used_for', 'act:process', NULL, 2, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_orifice', 'used_for', 'act:process', NULL, 3, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_test_point', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:hydraulics/130', 'kb'),
  ('obj:hydraulic_quick_coupling', 'part_of', 'obj:hydraulic_line', NULL, 2, 'kb', 'world:hydraulics/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:hyd130_station_feeds_circuit', 'obj:hydraulic_station', 'sg', 'перекачивать/перекачать', 'жидкость:acc_sg в контур:acc_sg', 0, NULL, 'world:hydraulics/130'),
  ('ev:hyd130_pressure_sensor_measures', 'obj:hydraulic_pressure_sensor', 'sg', 'измерять/измерить', 'давление:acc_sg', 0, NULL, 'world:hydraulics/130'),
  ('ev:hyd130_temperature_sensor_measures', 'obj:hydraulic_temperature_sensor', 'sg', 'измерять/измерить', 'температура:acc_sg', 0, NULL, 'world:hydraulics/130'),
  ('ev:hyd130_level_sensor_checks', 'obj:hydraulic_level_sensor', 'sg', 'определять/определить', 'уровень:acc_sg', 0, NULL, 'world:hydraulics/130'),
  ('ev:hyd130_suction_filter_cleans', 'obj:hydraulic_suction_filter', 'sg', 'очищать/очистить', 'жидкость:acc_sg', 0, NULL, 'world:hydraulics/130'),
  ('ev:hyd130_pump_pressurizes', 'obj:hydraulic_pump', 'sg', 'создавать/создать', 'давление:acc_sg', 0, NULL, 'world:hydraulics/130'),
  ('ev:hyd130_distributor_routes', 'obj:hydraulic_distributor', 'sg', 'направлять/направить', 'поток:acc_sg', 0, NULL, 'world:hydraulics/130'),
  ('ev:hyd130_divider_splits', 'obj:hydraulic_flow_divider', 'sg', 'разделять/разделить', 'поток:acc_sg', 0, NULL, 'world:hydraulics/130'),
  ('ev:hyd130_orifice_restricts', 'obj:hydraulic_orifice', 'sg', 'ограничивать/ограничить', 'поток:acc_sg', 0, NULL, 'world:hydraulics/130'),
  ('ev:hyd130_actuator_moves', 'obj:hydraulic_actuator', 'sg', 'приводить/привести', 'механизм:acc_sg в движение:acc_sg', 0, NULL, 'world:hydraulics/130'),
  ('ev:hyd130_return_filter_cleans', 'obj:hydraulic_return_filter', 'sg', 'задерживать', 'загрязнение:acc_sg', 0, NULL, 'world:hydraulics/130'),
  ('ev:hyd130_cooler_removes_heat', 'obj:hydraulic_cooler', 'sg', 'отводить', 'температура:acc_sg', 0, NULL, 'world:hydraulics/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:hyd130_suction_filter_cleans', 'ev:hyd130_pump_pressurizes', 1, 'world:hydraulics/130'),
  ('ev:hyd130_station_feeds_circuit', 'ev:hyd130_pump_pressurizes', 2, 'world:hydraulics/130'),
  ('ev:hyd130_pump_pressurizes', 'ev:hyd130_pressure_sensor_measures', 3, 'world:hydraulics/130'),
  ('ev:hyd130_pump_pressurizes', 'ev:hyd130_distributor_routes', 4, 'world:hydraulics/130'),
  ('ev:hyd130_distributor_routes', 'ev:hyd130_divider_splits', 5, 'world:hydraulics/130'),
  ('ev:hyd130_divider_splits', 'ev:hyd130_orifice_restricts', 6, 'world:hydraulics/130'),
  ('ev:hyd130_orifice_restricts', 'ev:hyd130_actuator_moves', 7, 'world:hydraulics/130'),
  ('ev:hyd130_station_feeds_circuit', 'ev:hyd130_level_sensor_checks', 8, 'world:hydraulics/130'),
  ('ev:hyd130_actuator_moves', 'ev:hyd130_return_filter_cleans', 9, 'world:hydraulics/130'),
  ('ev:hyd130_pump_pressurizes', 'ev:hyd130_temperature_sensor_measures', 10, 'world:hydraulics/130'),
  ('ev:hyd130_temperature_sensor_measures', 'ev:hyd130_cooler_removes_heat', 11, 'world:hydraulics/130'),
  ('ev:hyd130_return_filter_cleans', 'ev:hyd130_station_feeds_circuit', 12, 'world:hydraulics/130');
