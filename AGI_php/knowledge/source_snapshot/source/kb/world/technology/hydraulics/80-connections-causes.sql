-- Гидравлика, задача 80: эксплуатационные связи и причинные цепочки.
-- Новых понятий нет: используются сущности задач 10, 20, 30, 60 и 70.
-- Метка строк — source = 'world:hydraulics/80'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Гидропривод», «Гидравлический удар», «Кавитация»;
-- учебник «Гидравлика и гидропривод», разделы о гидросистемах, клапанах, насосах и техническом обслуживании.

DELETE FROM rita_relation WHERE source = 'world:hydraulics/80';
DELETE FROM rita_event WHERE source = 'world:hydraulics/80';
DELETE FROM rita_causal WHERE source = 'world:hydraulics/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hydraulic_station', 'has_part', 'obj:hydraulic_accumulator', 1, 4, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:filter', 1, 5, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:manometer', 1, 6, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:flow_meter', 1, 7, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_station', 'has_part', 'obj:pressure_regulator', 1, 8, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_pump', 1, 3, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_cylinder', 1, 4, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_motor', 1, 5, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_tank', 1, 6, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_circuit', 'has_part', 'obj:hydraulic_accumulator', 1, 7, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_accumulator', 'has_part', 'obj:hydraulic_tank', 1, 2, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_accumulator_gas', 'has_part', 'obj:hydraulic_tank', 1, 2, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_distributor', 'has_part', 'obj:spool', 1, 1, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_distributor', 'has_part', 'obj:relief_valve', 1, 2, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_drive', 'has_part', 'obj:hydraulic_cylinder', 1, 6, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_drive', 'has_part', 'obj:hydraulic_accumulator', 1, 7, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_drive', 'has_part', 'obj:pressure_regulator', 1, 8, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_motor', 'has_part', 'obj:hydraulic_damper', 1, 2, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_motor', 'has_part', 'obj:hydraulic_filter', 1, 3, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_brake', 'has_part', 'obj:pressure_regulator', 1, 2, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_brake', 'has_part', 'obj:hydraulic_line', 1, 3, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_lift', 'has_part', 'obj:hydraulic_distributor', 1, 2, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_lift', 'has_part', 'obj:hydraulic_lock', 1, 3, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_lift', 'used_for', 'act:move', NULL, 2, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_brake', 'used_for', 'act:process', NULL, 2, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_damper', 'used_for', 'act:process', NULL, 2, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_cooler', 'used_for', 'act:process', NULL, 2, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:flow_meter', 'has_quality', 'obj:liquid_flow', NULL, 1, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_accumulator', 'has_quality', 'obj:pressure', NULL, 1, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_damper', 'has_quality', 'obj:force', NULL, 1, 'kb', 'world:hydraulics/80', 'kb'),
  ('obj:hydraulic_cooler', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:hydraulics/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:hyd_station_starts', 'obj:hydraulic_station', 'sg', 'включать/включить', '', 0, NULL, 'world:hydraulics/80'),
  ('ev:hyd_tank_stores_fluid', 'obj:hydraulic_tank', 'sg', 'хранить', 'рабочий жидкость:acc_sg', 0, NULL, 'world:hydraulics/80'),
  ('ev:hyd_pump_draws_fluid', 'obj:hydraulic_pump', 'sg', 'перекачивать/перекачать', 'рабочий жидкость:acc_sg', 0, NULL, 'world:hydraulics/80'),
  ('ev:hyd_distributor_directs_flow', 'obj:hydraulic_distributor', 'sg', 'направлять/направить', 'поток:acc_sg', 0, NULL, 'world:hydraulics/80'),
  ('ev:hyd_motor_turns_shaft', 'obj:hydraulic_motor', 'sg', 'вращать/повернуть', 'вал:acc_sg', 0, NULL, 'world:hydraulics/80'),
  ('ev:hyd_relief_valve_opens', 'obj:relief_valve', 'sg', 'открываться/открыться', '', 0, NULL, 'world:hydraulics/80'),
  ('ev:hyd_accumulator_releases_fluid', 'obj:hydraulic_accumulator', 'sg', 'отдавать', 'жидкость:acc_sg', 0, NULL, 'world:hydraulics/80'),
  ('ev:hyd_flow_meter_measures', 'obj:flow_meter', 'sg', 'измерять/измерить', 'расход:acc_sg', 0, NULL, 'world:hydraulics/80'),
  ('ev:hyd_cooler_removes_heat', 'obj:hydraulic_cooler', 'sg', 'отводить', 'тепло', 0, NULL, 'world:hydraulics/80'),
  ('ev:hyd_damper_reduces_oscillation', 'obj:hydraulic_damper', 'sg', 'уменьшать/уменьшить', 'колебание:acc_pl', 0, NULL, 'world:hydraulics/80'),
  ('ev:hyd_lock_holds_cylinder', 'obj:hydraulic_lock', 'sg', 'удерживать', 'гидроцилиндр:acc_sg', 0, NULL, 'world:hydraulics/80'),
  ('ev:hyd_filter_removes_particles', 'obj:hydraulic_filter', 'sg', 'задерживать', 'частица:acc_pl', 0, NULL, 'world:hydraulics/80'),
  ('ev:hyd_brake_slows_wheel', 'obj:hydraulic_brake', 'sg', 'замедлять/замедлить', 'колесо:acc_sg', 0, NULL, 'world:hydraulics/80'),
  ('ev:hyd_lift_raises_load', 'obj:hydraulic_lift', 'sg', 'поднимать/поднять', 'груз:acc_sg', 0, NULL, 'world:hydraulics/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:hyd_station_starts', 'ev:hyd_pump_draws_fluid', 1, 'world:hydraulics/80'),
  ('ev:hyd_tank_stores_fluid', 'ev:hyd_pump_draws_fluid', 2, 'world:hydraulics/80'),
  ('ev:hyd_pump_draws_fluid', 'ev:hyd_distributor_directs_flow', 3, 'world:hydraulics/80'),
  ('ev:hyd_distributor_directs_flow', 'ev:hyd_motor_turns_shaft', 4, 'world:hydraulics/80'),
  ('ev:hyd_pump_pumps_oil', 'ev:hyd_relief_valve_opens', 5, 'world:hydraulics/80'),
  ('ev:hyd_pressure_rises', 'ev:hyd_accumulator_releases_fluid', 6, 'world:hydraulics/80'),
  ('ev:hyd_accumulator_releases_fluid', 'ev:hyd_lift_raises_load', 7, 'world:hydraulics/80'),
  ('ev:hyd_pump_pumps_oil', 'ev:hyd_flow_meter_measures', 8, 'world:hydraulics/80'),
  ('ev:hyd_pressure_rises', 'ev:hyd_cooler_removes_heat', 9, 'world:hydraulics/80'),
  ('ev:hyd_pressure_rises', 'ev:hyd_damper_reduces_oscillation', 10, 'world:hydraulics/80'),
  ('ev:hyd_pressure_drops', 'ev:hyd_lock_holds_cylinder', 11, 'world:hydraulics/80'),
  ('ev:hyd_filter_clogs', 'ev:hyd_flow_meter_measures', 12, 'world:hydraulics/80'),
  ('ev:hyd_distributor_directs_flow', 'ev:hyd_brake_slows_wheel', 13, 'world:hydraulics/80'),
  ('ev:hyd_pressure_rises', 'ev:hyd_filter_removes_particles', 14, 'world:hydraulics/80');
