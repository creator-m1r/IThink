-- Электроника: связи узлов схемы и причинные цепочки её работы и отказов.
-- Новых понятий нет: используются понятия предыдущих файлов ветви.
-- Метка строк — source = 'world:electronics/80'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник физики для основной школы, разделы «Электрический ток» и «Электрические цепи»;
-- Большая российская энциклопедия, статьи «Электроника», «Транзистор», «Конденсатор», «Реле»;
-- ГОСТ 2.701-2008, схемы электрические.

DELETE FROM rita_relation WHERE source = 'world:electronics/80';
DELETE FROM rita_event WHERE source = 'world:electronics/80';
DELETE FROM rita_causal WHERE source = 'world:electronics/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electronics', 'has_part', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/80', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:inductor', NULL, 5, 'kb', 'world:electronics/80', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:sensor', NULL, 6, 'kb', 'world:electronics/80', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:relay', NULL, 7, 'kb', 'world:electronics/80', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:connector', NULL, 8, 'kb', 'world:electronics/80', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:transistor', NULL, 9, 'kb', 'world:electronics/80', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:microchip', NULL, 10, 'kb', 'world:electronics/80', 'kb'),
  ('obj:inductor', 'has_quality', 'obj:resistance', NULL, 1, 'kb', 'world:electronics/80', 'kb'),
  ('obj:capacitor', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/80', 'kb'),
  ('obj:inductor', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/80', 'kb'),
  ('obj:diode', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/80', 'kb'),
  ('obj:transistor', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/80', 'kb'),
  ('obj:relay', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/80', 'kb'),
  ('obj:connector', 'part_of', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/80', 'kb'),
  ('obj:microchip', 'part_of', 'obj:printed_circuit_board', NULL, 1, 'kb', 'world:electronics/80', 'kb'),
  ('obj:transistor', 'part_of', 'obj:printed_circuit_board', NULL, 2, 'kb', 'world:electronics/80', 'kb'),
  ('obj:resistor', 'part_of', 'obj:printed_circuit_board', NULL, 3, 'kb', 'world:electronics/80', 'kb'),
  ('obj:capacitor', 'part_of', 'obj:printed_circuit_board', NULL, 4, 'kb', 'world:electronics/80', 'kb'),
  ('obj:sensor', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/80', 'kb'),
  ('obj:multimeter', 'used_for', 'act:test', NULL, 1, 'kb', 'world:electronics/80', 'kb'),
  ('obj:power_source', 'used_for', 'act:work', NULL, 2, 'kb', 'world:electronics/80', 'kb'),
  ('obj:electrical_circuit', 'has_quality', 'obj:resistance', NULL, 2, 'kb', 'world:electronics/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:electronics_80_source_connected', 'obj:power_source', 'sg', 'соединяться', '', 0, NULL, 'world:electronics/80'),
  ('ev:electronics_80_transistor_switches', 'obj:transistor', 'sg', 'переключать', 'ток:acc_sg', 0, NULL, 'world:electronics/80'),
  ('ev:electronics_80_relay_switches', 'obj:relay', 'sg', 'переключать', 'цепь:acc_sg', 0, NULL, 'world:electronics/80'),
  ('ev:electronics_80_capacitor_stores', 'obj:capacitor', 'sg', 'накапливать', 'заряд:acc_sg', 0, NULL, 'world:electronics/80'),
  ('ev:electronics_80_capacitor_releases', 'obj:capacitor', 'sg', 'разряжаться', '', 0, NULL, 'world:electronics/80'),
  ('ev:electronics_80_diode_conducts', 'obj:diode', 'sg', 'пропускать', 'ток:acc_sg', 0, NULL, 'world:electronics/80'),
  ('ev:electronics_80_sensor_measures', 'obj:sensor', 'sg', 'измерять', 'величина:acc_sg', 0, NULL, 'world:electronics/80'),
  ('ev:electronics_80_signal_amplifies', 'obj:signal_amplifier', 'sg', 'усиливать', 'сигнал:acc_sg', 0, NULL, 'world:electronics/80'),
  ('ev:electronics_80_component_heats', 'obj:resistor', 'sg', 'нагреваться', '', 0, 'горячий', 'world:electronics/80'),
  ('ev:electronics_80_short_circuit_heats', 'obj:electrical_circuit', 'sg', 'нагреваться', '', 0, 'горячий', 'world:electronics/80'),
  ('ev:electronics_80_fuse_breaks', 'obj:electrical_circuit', 'sg', 'разрываться', '', 0, NULL, 'world:electronics/80'),
  ('ev:electronics_80_device_stops', 'obj:electrical_circuit', 'sg', 'останавливаться', '', 0, NULL, 'world:electronics/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:electronics_80_source_connected', 'ev:electronics_current_flows', 1, 'world:electronics/80'),
  ('ev:electronics_current_flows', 'ev:electronics_80_transistor_switches', 1, 'world:electronics/80'),
  ('ev:electronics_80_transistor_switches', 'ev:electronics_80_relay_switches', 2, 'world:electronics/80'),
  ('ev:electronics_current_flows', 'ev:electronics_80_capacitor_stores', 2, 'world:electronics/80'),
  ('ev:electronics_80_capacitor_stores', 'ev:electronics_80_capacitor_releases', 1, 'world:electronics/80'),
  ('ev:electronics_current_flows', 'ev:electronics_80_diode_conducts', 3, 'world:electronics/80'),
  ('ev:electronics_80_sensor_measures', 'ev:electronics_80_relay_switches', 1, 'world:electronics/80'),
  ('ev:electronics_current_increases', 'ev:electronics_80_component_heats', 1, 'world:electronics/80'),
  ('ev:electronics_short_circuit_occurs', 'ev:electronics_80_short_circuit_heats', 1, 'world:electronics/80'),
  ('ev:electronics_80_short_circuit_heats', 'ev:electronics_80_fuse_breaks', 1, 'world:electronics/80'),
  ('ev:electronics_80_fuse_breaks', 'ev:electronics_80_device_stops', 1, 'world:electronics/80'),
  ('ev:electronics_80_signal_amplifies', 'ev:electronics_80_device_stops', 2, 'world:electronics/80');
