-- Детали машин и механика, задача 3: дополнительные связи и причинные цепочки работы механизмов.
-- Новых понятий нет: используются понятия задач 1 и 2 и общая картина мира.
-- Метка строк — source = 'world:machines/80'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник «Детали машин», учебник «Теория механизмов и машин»,
-- Большая российская энциклопедия, статьи «Механизм», «Передача», «Лебёдка».

DELETE FROM rita_relation WHERE source = 'world:machines/80';
DELETE FROM rita_event WHERE source = 'world:machines/80';
DELETE FROM rita_causal WHERE source = 'world:machines/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:mechanism', 'has_part', 'obj:gear_pair', NULL, 3, 'kb', 'world:machines/80', 'kb'),
  ('obj:gear_pair', 'has_part', 'obj:gear_wheel', 2, 3, 'kb', 'world:machines/80', 'kb'),
  ('obj:planetary_transmission', 'has_part', 'obj:gear_pair', NULL, 2, 'kb', 'world:machines/80', 'kb'),
  ('obj:differential_gear', 'has_part', 'obj:gear_pair', NULL, 2, 'kb', 'world:machines/80', 'kb'),
  ('obj:slider_crank_mechanism', 'has_part', 'obj:mechanical_joint', 3, 4, 'kb', 'world:machines/80', 'kb'),
  ('obj:slider_crank_mechanism', 'has_part', 'obj:flywheel', NULL, 5, 'kb', 'world:machines/80', 'kb'),
  ('obj:winch', 'has_part', 'obj:mechanical_actuator', NULL, 2, 'kb', 'world:machines/80', 'kb'),
  ('obj:winch', 'has_part', 'obj:brake_mech', NULL, 3, 'kb', 'world:machines/80', 'kb'),
  ('obj:hoist', 'has_part', 'obj:winch', NULL, 2, 'kb', 'world:machines/80', 'kb'),
  ('obj:hoist', 'has_part', 'obj:brake_mech', NULL, 3, 'kb', 'world:machines/80', 'kb'),
  ('obj:ratchet_mechanism', 'has_part', 'obj:mechanical_stop', NULL, 3, 'kb', 'world:machines/80', 'kb'),
  ('obj:centrifugal_governor', 'part_of', 'obj:machine', NULL, 2, 'kb', 'world:machines/80', 'kb'),
  ('obj:chain_tensioner', 'has_quality', 'obj:strength', NULL, 2, 'kb', 'world:machines/80', 'kb'),
  ('obj:belt_tensioner', 'has_quality', 'obj:strength', NULL, 2, 'kb', 'world:machines/80', 'kb'),
  ('obj:mechanical_actuator', 'part_of', 'obj:machine', NULL, 2, 'kb', 'world:machines/80', 'kb'),
  ('obj:flywheel', 'part_of', 'obj:machine', NULL, 3, 'kb', 'world:machines/80', 'kb'),
  ('obj:brake_mech', 'part_of', 'obj:machine', NULL, 3, 'kb', 'world:machines/80', 'kb'),
  ('obj:machine_frame', 'has_part', 'obj:bearing_housing', NULL, 2, 'kb', 'world:machines/80', 'kb'),
  ('obj:gear_pair', 'used_for', 'act:work', NULL, 3, 'kb', 'world:machines/80', 'kb'),
  ('obj:ratchet_mechanism', 'used_for', 'act:fasten', NULL, 2, 'kb', 'world:machines/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:mach_gear_pair_transmits', 'obj:gear_pair', 'sg', 'передавать', 'движение:acc_sg', 0, NULL, 'world:machines/80'),
  ('ev:mach_flywheel_stores', 'obj:flywheel', 'sg', 'накапливать', 'энергия:acc_sg', 0, NULL, 'world:machines/80'),
  ('ev:mach_crank_turns_rod', 'obj:crank_mechanism', 'sg', 'вращать', 'шатун:acc_sg', 0, NULL, 'world:machines/80'),
  ('ev:mach_rod_moves_slider', 'obj:connecting_rod', 'sg', 'перемещать', 'ползун:acc_sg', 0, NULL, 'world:machines/80'),
  ('ev:mach_winch_lifts', 'obj:winch', 'sg', 'поднимать', 'груз:acc_sg', 0, NULL, 'world:machines/80'),
  ('ev:mach_hoist_raises', 'obj:hoist', 'sg', 'поднимать', 'груз:acc_sg', 0, NULL, 'world:machines/80'),
  ('ev:mach_brake_slows', 'obj:brake_mech', 'sg', 'замедлять', 'машина:acc_sg', 0, NULL, 'world:machines/80'),
  ('ev:mach_pawl_holds', 'obj:pawl', 'sg', 'удерживать', 'колесо:acc_sg', 0, NULL, 'world:machines/80'),
  ('ev:mach_tensioner_tightens_chain', 'obj:chain_tensioner', 'sg', 'натягивать', 'цепь:acc_sg', 0, NULL, 'world:machines/80'),
  ('ev:mach_tensioner_tightens_belt', 'obj:belt_tensioner', 'sg', 'натягивать', 'ремень:acc_sg', 0, NULL, 'world:machines/80'),
  ('ev:mach_governor_changes_speed', 'obj:centrifugal_governor', 'sg', 'изменять', 'частота:acc_sg вращение:gen_sg', 0, NULL, 'world:machines/80'),
  ('ev:mach_stop_limits_motion', 'obj:mechanical_stop', 'sg', 'ограничивать', 'перемещение:acc_sg', 0, NULL, 'world:machines/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:mach_gear_pair_transmits', 'ev:mach_crank_turns_rod', 1, 'world:machines/80'),
  ('ev:mach_crank_turns_rod', 'ev:mach_rod_moves_slider', 1, 'world:machines/80'),
  ('ev:mach_flywheel_stores', 'ev:mach_crank_turns_rod', 2, 'world:machines/80'),
  ('ev:mach_tensioner_tightens_chain', 'ev:mach_winch_lifts', 1, 'world:machines/80'),
  ('ev:mach_tensioner_tightens_belt', 'ev:mach_winch_lifts', 2, 'world:machines/80'),
  ('ev:mach_winch_lifts', 'ev:mach_hoist_raises', 1, 'world:machines/80'),
  ('ev:mach_hoist_raises', 'ev:mach_brake_slows', 1, 'world:machines/80'),
  ('ev:mach_pawl_holds', 'ev:mach_hoist_raises', 2, 'world:machines/80'),
  ('ev:mach_governor_changes_speed', 'ev:mach_brake_slows', 2, 'world:machines/80'),
  ('ev:mach_stop_limits_motion', 'ev:mach_brake_slows', 3, 'world:machines/80'),
  ('ev:mach_tensioner_tightens_chain', 'ev:mach_pawl_holds', 3, 'world:machines/80'),
  ('ev:mach_rod_moves_slider', 'ev:mach_stop_limits_motion', 1, 'world:machines/80');
