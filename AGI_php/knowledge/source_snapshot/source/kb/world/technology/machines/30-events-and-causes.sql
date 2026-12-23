-- Детали машин и передачи, задача 3: события и причины — работа передачи (двигатель вращает вал, редуктор понижает
-- частоту вращения и повышает крутящий момент), отказы и слабые места машин (отсутствие смазки, рост трения, нагрев и
-- износ подшипника, растяжение и проскальзывание ремня, износ и поломка зубьев, шум передачи, перекос валов и поломка
-- муфты, износ уплотнения и утечка масла, изгиб и поломка вала от перегрузки, износ звёздочки и соскакивание цепи).
-- Метка строк — source = 'world:machines/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: учебник «Детали машин», раздел о передачах, валах, подшипниках и смазке; Большая российская энциклопедия,
-- статьи «Передача», «Редуктор», «Подшипник», «Смазка»; связь с событиями износа — Rita/kb/world/technology/40-strength.sql.

DELETE FROM rita_event WHERE source = 'world:machines/30';
DELETE FROM rita_causal WHERE source = 'world:machines/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:mach_engine_turns_shaft', 'obj:engine', 'sg', 'вращать', 'вал:acc_sg', 0, NULL, 'world:machines/30'),
  ('ev:mach_shaft_turns_reducer', 'obj:shaft', 'sg', 'вращать', 'редуктор:acc_sg', 0, NULL, 'world:machines/30'),
  ('ev:mach_reducer_reduces_speed', 'obj:reducer', 'sg', 'уменьшать', 'частота:acc_sg вращение:gen_sg', 0, NULL, 'world:machines/30'),
  ('ev:mach_torque_grows', 'obj:torque', 'sg', 'возрастать', '', 0, NULL, 'world:machines/30'),
  ('ev:mach_lubrication_absent', 'obj:lubricant', 'sg', 'отсутствовать', '', 0, NULL, 'world:machines/30'),
  ('ev:mach_friction_grows', 'obj:friction', 'sg', 'возрастать', '', 0, NULL, 'world:machines/30'),
  ('ev:mach_bearing_heats', 'obj:bearing', 'sg', 'нагреваться', '', 0, 'горячий', 'world:machines/30'),
  ('ev:mach_belt_stretches', 'word:ремень', 'sg', 'растягиваться', '', 0, NULL, 'world:machines/30'),
  ('ev:mach_belt_slips', 'obj:belt_drive', 'sg', 'проскальзывать', '', 0, NULL, 'world:machines/30'),
  ('ev:mach_belt_wears', 'word:ремень', 'sg', 'изнашиваться', '', 0, 'изношенный', 'world:machines/30'),
  ('ev:mach_belt_breaks', 'word:ремень', 'sg', 'ломаться', '', 0, NULL, 'world:machines/30'),
  ('ev:mach_gear_teeth_wear', 'obj:gear', 'sg', 'изнашиваться', '', 0, 'изношенный', 'world:machines/30'),
  ('ev:mach_gear_teeth_break', 'obj:gear', 'sg', 'ломаться', '', 0, 'сломанный', 'world:machines/30'),
  ('ev:mach_transmission_noises', 'obj:gear_transmission', 'sg', 'шуметь', '', 0, NULL, 'world:machines/30'),
  ('ev:mach_shaft_misalignment', 'word:перекос', 'sg', 'появляться', '', 1, NULL, 'world:machines/30'),
  ('ev:mach_coupling_breaks', 'obj:coupling', 'sg', 'ломаться', '', 0, 'сломанный', 'world:machines/30'),
  ('ev:mach_seal_wears', 'obj:seal_device', 'sg', 'изнашиваться', '', 0, 'изношенный', 'world:machines/30'),
  ('ev:mach_oil_leaks', 'obj:lubricating_oil', 'sg', 'вытекать', '', 0, NULL, 'world:machines/30'),
  ('ev:mach_shaft_bends', 'obj:shaft', 'sg', 'изгибаться', '', 0, NULL, 'world:machines/30'),
  ('ev:mach_shaft_breaks', 'obj:shaft', 'sg', 'ломаться', '', 0, 'сломанный', 'world:machines/30'),
  ('ev:mach_sprocket_wears', 'obj:sprocket', 'sg', 'изнашиваться', '', 0, 'изношенный', 'world:machines/30'),
  ('ev:mach_chain_jumps_off', 'word:цепь', 'sg', 'соскакивать', 'со звёздочка:gen_sg', 0, NULL, 'world:machines/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:mach_engine_turns_shaft', 'ev:mach_shaft_turns_reducer', 1, 'world:machines/30'),
  ('ev:mach_shaft_turns_reducer', 'ev:mach_reducer_reduces_speed', 1, 'world:machines/30'),
  ('ev:mach_reducer_reduces_speed', 'ev:mach_torque_grows', 1, 'world:machines/30'),
  ('ev:mach_lubrication_absent', 'ev:mach_friction_grows', 1, 'world:machines/30'),
  ('ev:mach_friction_grows', 'ev:mach_bearing_heats', 1, 'world:machines/30'),
  ('ev:mach_bearing_heats', 'ev:part_wears', 1, 'world:machines/30'),
  ('ev:mach_friction_grows', 'ev:friction_wears', 2, 'world:machines/30'),
  ('ev:mach_belt_stretches', 'ev:mach_belt_slips', 1, 'world:machines/30'),
  ('ev:mach_belt_slips', 'ev:mach_belt_wears', 1, 'world:machines/30'),
  ('ev:mach_belt_wears', 'ev:mach_belt_breaks', 1, 'world:machines/30'),
  ('ev:mach_gear_teeth_wear', 'ev:mach_transmission_noises', 1, 'world:machines/30'),
  ('ev:mach_gear_teeth_wear', 'ev:mach_gear_teeth_break', 2, 'world:machines/30'),
  ('ev:mach_shaft_misalignment', 'ev:mach_coupling_breaks', 1, 'world:machines/30'),
  ('ev:mach_shaft_misalignment', 'ev:part_wears', 2, 'world:machines/30'),
  ('ev:mach_coupling_breaks', 'ev:vibration_starts', 1, 'world:machines/30'),
  ('ev:mach_seal_wears', 'ev:mach_oil_leaks', 1, 'world:machines/30'),
  ('ev:mach_oil_leaks', 'ev:mach_lubrication_absent', 1, 'world:machines/30'),
  ('ev:load_exceeds_limit', 'ev:mach_shaft_bends', 1, 'world:machines/30'),
  ('ev:mach_shaft_bends', 'ev:mach_shaft_breaks', 1, 'world:machines/30'),
  ('ev:mach_shaft_bends', 'ev:part_wears', 2, 'world:machines/30'),
  ('ev:mach_shaft_breaks', 'ev:part_breaks', 1, 'world:machines/30'),
  ('ev:mach_sprocket_wears', 'ev:mach_chain_jumps_off', 1, 'world:machines/30');
