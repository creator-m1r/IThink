-- Инженерия: обработка и соединения — события и причины отказов при обработке и сборке. Износ и перегрев
-- инструмента, шероховатость и брак, непровар и слабый сварной шов, ослабление паяного, клеевого, резьбового,
-- шпоночного и заклёпочного соединений. Понятия обработки и соединений созданы в файлах 60-machining.sql и
-- 70-connections.sql; события прочности техники — в Rita/kb/world/technology/40-strength.sql.
-- Метка строк — source = 'world:engineering/80'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: справочник технолога-машиностроителя, учебники «Технология машиностроения» и «Детали машин»,
-- Большая российская энциклопедия, статьи «Обработка металлов резанием», «Сварка», «Пайка», «Резьба»,
-- «Шпоночное соединение»; ГОСТ 25761-83, ГОСТ 2601-84, ГОСТ 9150-2002, ГОСТ 23360-78.

DELETE FROM rita_event WHERE source = 'world:engineering/80';
DELETE FROM rita_causal WHERE source = 'world:engineering/80';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:no_cooling', 'word:охлаждение', 'sg', 'отсутствовать', '', 0, NULL, 'world:engineering/80'),
  ('ev:cutting_speed_high', 'word:скорость', 'sg', 'возрастать/возрасти', '', 0, NULL, 'world:engineering/80'),
  ('ev:feed_high', 'word:подача', 'sg', 'увеличиваться/увеличиться', '', 0, NULL, 'world:engineering/80'),
  ('ev:clamping_force_high', 'word:усилие', 'sg', 'возрастать/возрасти', 'зажим:gen_sg', 0, NULL, 'world:engineering/80'),
  ('ev:cutter_overheats', 'obj:cutter', 'sg', 'перегреваться/перегреться', '', 0, 'горячий', 'world:engineering/80'),
  ('ev:drill_bit_overheats', 'obj:drill_bit', 'sg', 'перегреваться/перегреться', '', 0, 'горячий', 'world:engineering/80'),
  ('ev:cutter_blunts', 'obj:cutter', 'sg', 'тупиться/затупиться', '', 0, 'тупой', 'world:engineering/80'),
  ('ev:fraise_wears', 'obj:fraise', 'sg', 'изнашиваться/износиться', '', 0, 'изношенный', 'world:engineering/80'),
  ('ev:tool_breakage', 'obj:cutter', 'sg', 'ломаться/сломаться', '', 0, 'сломанный', 'world:engineering/80'),
  ('ev:roughness_grows', 'obj:roughness', 'sg', 'возрастать/возрасти', '', 0, NULL, 'world:engineering/80'),
  ('ev:part_defect', 'word:брак', 'sg', 'появляться/появиться', '', 0, NULL, 'world:engineering/80'),
  ('ev:workpiece_heats', 'obj:workpiece', 'sg', 'нагреваться/нагреться', '', 0, 'горячий', 'world:engineering/80'),
  ('ev:edge_preparation_missing', 'word:подготовка', 'sg', 'отсутствовать', 'кромка:gen_pl', 0, NULL, 'world:engineering/80'),
  ('ev:lack_of_fusion', 'word:непровар', 'sg', 'появляться/появиться', '', 0, NULL, 'world:engineering/80'),
  ('ev:weld_seam_weakens', 'obj:weld_seam', 'sg', 'ослабевать/ослабеть', '', 0, 'слабый', 'world:engineering/80'),
  ('ev:flux_missing', 'word:флюс', 'sg', 'отсутствовать', '', 0, NULL, 'world:engineering/80'),
  ('ev:solder_joint_weakens', 'obj:soldered_joint', 'sg', 'ослабевать/ослабеть', '', 0, 'слабый', 'world:engineering/80'),
  ('ev:glue_surface_dirty', 'word:поверхность', 'sg', 'загрязняться/загрязниться', '', 0, 'грязный', 'world:engineering/80'),
  ('ev:glued_joint_weakens', 'obj:glued_joint', 'sg', 'ослабевать/ослабеть', '', 0, 'слабый', 'world:engineering/80'),
  ('ev:thread_strips', 'obj:thread', 'sg', 'срываться/сорваться', '', 0, NULL, 'world:engineering/80'),
  ('ev:threaded_joint_fails', 'obj:threaded_joint', 'sg', 'отказывать/отказать', '', 0, NULL, 'world:engineering/80'),
  ('ev:key_shears', 'obj:key_mech', 'sg', 'срезаться', '', 0, NULL, 'world:engineering/80'),
  ('ev:rivet_weakens', 'obj:rivet', 'sg', 'ослабевать/ослабеть', '', 0, 'слабый', 'world:engineering/80'),
  ('ev:tooling_loosens', 'obj:tooling', 'sg', 'ослабевать/ослабеть', '', 0, 'слабый', 'world:engineering/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:no_cooling', 'ev:cutter_overheats', 1, 'world:engineering/80'),
  ('ev:no_cooling', 'ev:drill_bit_overheats', 2, 'world:engineering/80'),
  ('ev:cutting_speed_high', 'ev:cutter_overheats', 1, 'world:engineering/80'),
  ('ev:cutting_speed_high', 'ev:fraise_wears', 2, 'world:engineering/80'),
  ('ev:cutting_speed_high', 'ev:workpiece_heats', 3, 'world:engineering/80'),
  ('ev:clamping_force_high', 'ev:workpiece_deforms', 1, 'world:engineering/80'),
  ('ev:feed_high', 'ev:vibration_starts', 1, 'world:engineering/80'),
  ('ev:cutter_overheats', 'ev:cutter_blunts', 1, 'world:engineering/80'),
  ('ev:cutter_overheats', 'ev:tool_breakage', 2, 'world:engineering/80'),
  ('ev:cutter_overheats', 'ev:knife_blunts', 3, 'world:engineering/80'),
  ('ev:cutter_blunts', 'ev:roughness_grows', 1, 'world:engineering/80'),
  ('ev:vibration_starts', 'ev:part_defect', 1, 'world:engineering/80'),
  ('ev:feed_high', 'ev:part_defect', 2, 'world:engineering/80'),
  ('ev:tool_breakage', 'ev:part_defect', 3, 'world:engineering/80'),
  ('ev:workpiece_heats', 'ev:workpiece_deforms', 3, 'world:engineering/80'),
  ('ev:workpiece_deforms', 'ev:part_defect', 4, 'world:engineering/80'),
  ('ev:tooling_loosens', 'ev:part_defect', 5, 'world:engineering/80'),
  ('ev:fraise_wears', 'ev:part_defect', 6, 'world:engineering/80'),
  ('ev:edge_preparation_missing', 'ev:lack_of_fusion', 1, 'world:engineering/80'),
  ('ev:lack_of_fusion', 'ev:weld_seam_weakens', 1, 'world:engineering/80'),
  ('ev:weld_seam_weakens', 'ev:part_weakens', 3, 'world:engineering/80'),
  ('ev:weld_seam_weakens', 'ev:crack_appears', 3, 'world:engineering/80'),
  ('ev:flux_missing', 'ev:solder_joint_weakens', 1, 'world:engineering/80'),
  ('ev:glue_surface_dirty', 'ev:glued_joint_weakens', 1, 'world:engineering/80'),
  ('ev:load_exceeds_strength', 'ev:thread_strips', 1, 'world:engineering/80'),
  ('ev:load_exceeds_strength', 'ev:key_shears', 1, 'world:engineering/80'),
  ('ev:thread_strips', 'ev:threaded_joint_fails', 2, 'world:engineering/80'),
  ('ev:threaded_joint_fails', 'ev:joint_breaks', 3, 'world:engineering/80'),
  ('ev:key_shears', 'ev:joint_breaks', 4, 'world:engineering/80'),
  ('ev:solder_joint_weakens', 'ev:joint_breaks', 5, 'world:engineering/80'),
  ('ev:glued_joint_weakens', 'ev:joint_breaks', 6, 'world:engineering/80'),
  ('ev:vibration_starts', 'ev:rivet_weakens', 2, 'world:engineering/80'),
  ('ev:rivet_weakens', 'ev:joint_breaks', 7, 'world:engineering/80'),
  ('ev:vibration_starts', 'ev:tooling_loosens', 3, 'world:engineering/80');
