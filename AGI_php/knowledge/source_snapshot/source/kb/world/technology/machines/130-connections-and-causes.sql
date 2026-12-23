-- Детали машин и механика, раунд 19, задача 3: связи узлов и причины рабочих процессов.
-- Новых понятий нет: используются понятия предыдущих задач и общей картины мира.
-- Метка строк — source = 'world:machines/130'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник «Детали машин»; учебник «Теория механизмов и машин»;
-- Большая российская энциклопедия, статьи «Передача», «Муфта», «Тормоз», «Подшипник».

DELETE FROM rita_relation WHERE source = 'world:machines/130';
DELETE FROM rita_event WHERE source = 'world:machines/130';
DELETE FROM rita_causal WHERE source = 'world:machines/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:worm_transmission', 'has_part', 'obj:worm_wheel', 1, 1, 'kb', 'world:machines/130', 'kb'),
  ('obj:worm_transmission', 'has_part', 'obj:shaft', 2, 2, 'kb', 'world:machines/130', 'kb'),
  ('obj:gear_pair', 'has_part', 'obj:gear_wheel', 2, 4, 'kb', 'world:machines/130', 'kb'),
  ('obj:gear_pair', 'used_for', 'act:move', NULL, 4, 'kb', 'world:machines/130', 'kb'),
  ('obj:disc_clutch', 'has_part', 'obj:shaft', 2, 1, 'kb', 'world:machines/130', 'kb'),
  ('obj:safety_clutch', 'part_of', 'obj:machine', NULL, 3, 'kb', 'world:machines/130', 'kb'),
  ('obj:centrifugal_clutch', 'part_of', 'obj:machine', NULL, 4, 'kb', 'world:machines/130', 'kb'),
  ('obj:brake_disc', 'part_of', 'obj:brake_mech', NULL, 2, 'kb', 'world:machines/130', 'kb'),
  ('obj:brake_drum', 'part_of', 'obj:brake_mech', NULL, 3, 'kb', 'world:machines/130', 'kb'),
  ('obj:band_brake', 'has_part', 'obj:brake_drum', 1, 3, 'kb', 'world:machines/130', 'kb'),
  ('obj:shoe_brake', 'has_part', 'obj:brake_drum', 1, 3, 'kb', 'world:machines/130', 'kb'),
  ('obj:torsion_spring', 'part_of', 'obj:machine', NULL, 5, 'kb', 'world:machines/130', 'kb'),
  ('obj:compression_spring', 'part_of', 'obj:machine', NULL, 6, 'kb', 'world:machines/130', 'kb'),
  ('obj:extension_spring', 'part_of', 'obj:machine', NULL, 7, 'kb', 'world:machines/130', 'kb'),
  ('obj:linear_bearing', 'has_part', 'obj:sliding_surface', 1, 1, 'kb', 'world:machines/130', 'kb'),
  ('obj:linear_bearing', 'part_of', 'obj:machine', NULL, 2, 'kb', 'world:machines/130', 'kb'),
  ('obj:oil_seal', 'part_of', 'obj:machine', NULL, 8, 'kb', 'world:machines/130', 'kb'),
  ('obj:mechanical_seal', 'part_of', 'obj:machine', NULL, 9, 'kb', 'world:machines/130', 'kb'),
  ('obj:thrust_washer', 'part_of', 'obj:shaft', NULL, 3, 'kb', 'world:machines/130', 'kb'),
  ('obj:machine_frame', 'has_part', 'obj:linear_bearing', NULL, 3, 'kb', 'world:machines/130', 'kb'),
  ('obj:machine_frame', 'has_part', 'obj:brake_mech', NULL, 4, 'kb', 'world:machines/130', 'kb'),
  ('obj:flywheel', 'part_of', 'obj:machine', NULL, 10, 'kb', 'world:machines/130', 'kb'),
  ('obj:flywheel', 'used_for', 'act:work', NULL, 4, 'kb', 'world:machines/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:mach130_gear_transmits', 'obj:gear_pair', 'sg', 'передавать', '', 0, NULL, 'world:machines/130'),
  ('ev:mach130_worm_rotates', 'obj:worm_wheel', 'sg', 'вращаться', '', 0, NULL, 'world:machines/130'),
  ('ev:mach130_clutch_connects', 'obj:disc_clutch', 'sg', 'соединять', '', 0, NULL, 'world:machines/130'),
  ('ev:mach130_safety_slips', 'obj:safety_clutch', 'sg', 'проскальзывать', '', 0, NULL, 'world:machines/130'),
  ('ev:mach130_disc_heats', 'obj:brake_disc', 'sg', 'нагреваться', '', 0, NULL, 'world:machines/130'),
  ('ev:mach130_brake_slows', 'obj:brake_mech', 'sg', 'замедлять', '', 0, NULL, 'world:machines/130'),
  ('ev:mach130_spring_compresses', 'obj:compression_spring', 'sg', 'сжиматься', '', 0, NULL, 'world:machines/130'),
  ('ev:mach130_spring_returns', 'obj:torsion_spring', 'sg', 'возвращаться', '', 0, NULL, 'world:machines/130'),
  ('ev:mach130_bearing_supports', 'obj:linear_bearing', 'sg', 'поддерживать', '', 0, NULL, 'world:machines/130'),
  ('ev:mach130_seal_retains', 'obj:oil_seal', 'sg', 'удерживать', '', 0, NULL, 'world:machines/130'),
  ('ev:mach130_washer_receives', 'obj:thrust_washer', 'sg', 'воспринимать', '', 0, NULL, 'world:machines/130'),
  ('ev:mach130_flywheel_smooths', 'obj:flywheel', 'sg', 'сглаживать', '', 0, NULL, 'world:machines/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:mach130_gear_transmits', 'ev:mach130_worm_rotates', 1, 'world:machines/130'),
  ('ev:mach130_clutch_connects', 'ev:mach130_gear_transmits', 2, 'world:machines/130'),
  ('ev:mach130_safety_slips', 'ev:mach130_brake_slows', 3, 'world:machines/130'),
  ('ev:mach130_brake_slows', 'ev:mach130_disc_heats', 1, 'world:machines/130'),
  ('ev:mach130_spring_compresses', 'ev:mach130_spring_returns', 1, 'world:machines/130'),
  ('ev:mach130_bearing_supports', 'ev:mach130_gear_transmits', 3, 'world:machines/130'),
  ('ev:mach130_seal_retains', 'ev:mach130_flywheel_smooths', 2, 'world:machines/130'),
  ('ev:mach130_washer_receives', 'ev:mach130_bearing_supports', 2, 'world:machines/130'),
  ('ev:mach130_flywheel_smooths', 'ev:mach130_gear_transmits', 4, 'world:machines/130'),
  ('ev:mach130_gear_transmits', 'ev:mach130_brake_slows', 5, 'world:machines/130'),
  ('ev:mach130_worm_rotates', 'ev:mach130_clutch_connects', 1, 'world:machines/130'),
  ('ev:mach130_bearing_supports', 'ev:mach130_washer_receives', 1, 'world:machines/130');
