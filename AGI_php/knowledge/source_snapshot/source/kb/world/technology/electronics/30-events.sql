-- Электроника: события работы цепи, компонентов, управления и отказов.
-- Метка строк — source = 'world:electronics/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник физики для основной школы, разделы «Электрический ток» и «Электрические цепи»;
-- Большая российская энциклопедия, статьи «Резистор», «Конденсатор», «Светодиод», «Реле»;
-- IPC J-STD-001, требования к паяным электрическим и электронным сборкам.

DELETE FROM rita_event WHERE source = 'world:electronics/30';
DELETE FROM rita_causal WHERE source = 'world:electronics/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:electronics_circuit_closed', 'obj:electrical_circuit', 'sg', 'соединяться', '', 0, NULL, 'world:electronics/30'),
  ('ev:electronics_current_flows', 'obj:electricity', 'sg', 'течь', 'по провод:dat_pl', 0, NULL, 'world:electronics/30'),
  ('ev:led_emits_light', 'obj:led', 'sg', 'светить', '', 0, NULL, 'world:electronics/30'),
  ('ev:electronics_resistance_increases', 'obj:resistance', 'sg', 'увеличиваться', '', 0, NULL, 'world:electronics/30'),
  ('ev:electronics_current_decreases', 'obj:current_strength', 'sg', 'уменьшаться', '', 0, NULL, 'world:electronics/30'),
  ('ev:electronics_current_increases', 'obj:current_strength', 'sg', 'увеличиваться', '', 0, NULL, 'world:electronics/30'),
  ('ev:electronics_resistor_heats', 'obj:resistor', 'sg', 'нагреваться', '', 0, 'горячий', 'world:electronics/30'),
  ('ev:electronics_resistor_burns', 'obj:resistor', 'sg', 'сгорать', '', 0, NULL, 'world:electronics/30'),
  ('ev:electronics_capacitor_charges', 'obj:capacitor', 'sg', 'заряжаться', '', 0, NULL, 'world:electronics/30'),
  ('ev:electronics_capacitor_discharges', 'obj:capacitor', 'sg', 'разряжаться', '', 0, NULL, 'world:electronics/30'),
  ('ev:electronics_sensor_detects_light', 'obj:sensor', 'sg', 'обнаруживать', 'свет:acc_sg', 0, NULL, 'world:electronics/30'),
  ('ev:electronics_relay_switches_lamp', 'obj:relay', 'sg', 'включать', 'лампа:acc_sg', 0, NULL, 'world:electronics/30'),
  ('ev:electronics_soldering_cools', 'obj:soldering', 'sg', 'остывать', '', 0, NULL, 'world:electronics/30'),
  ('ev:electronics_contact_becomes_bad', 'obj:electrical_circuit', 'sg', 'становиться', 'плохой:ins_sg_f', 0, 'плохой', 'world:electronics/30'),
  ('ev:electronics_device_works_intermittently', 'obj:electrical_circuit', 'sg', 'работать', 'с перебой:ins_pl', 0, 'плохой', 'world:electronics/30'),
  ('ev:electronics_short_circuit_occurs', 'obj:short_circuit', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:electronics/30'),
  ('ev:electronics_wire_heats', 'obj:electrical_circuit', 'sg', 'нагреваться', '', 0, 'горячий', 'world:electronics/30'),
  ('ev:electronics_power_source_feeds_circuit', 'obj:power_source', 'sg', 'подавать', 'ток:acc_sg в цепь:acc_sg', 0, NULL, 'world:electronics/30'),
  ('ev:electronics_battery_discharges', 'obj:battery_cell', 'sg', 'разряжаться', '', 0, NULL, 'world:electronics/30'),
  ('ev:electronics_multimeter_measures_current', 'obj:multimeter', 'sg', 'измерять', 'сила:acc_sg ток:gen_sg', 0, NULL, 'world:electronics/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:electronics_circuit_closed', 'ev:electronics_current_flows', 1, 'world:electronics/30'),
  ('ev:electricity_flows', 'ev:led_emits_light', 1, 'world:electronics/30'),
  ('ev:electronics_current_flows', 'ev:led_emits_light', 1, 'world:electronics/30'),
  ('ev:electronics_resistance_increases', 'ev:electronics_current_decreases', 1, 'world:electronics/30'),
  ('ev:electronics_current_increases', 'ev:electronics_resistor_heats', 1, 'world:electronics/30'),
  ('ev:electronics_resistor_heats', 'ev:electronics_resistor_burns', 1, 'world:electronics/30'),
  ('ev:electronics_capacitor_charges', 'ev:electronics_capacitor_discharges', 1, 'world:electronics/30'),
  ('ev:electronics_sensor_detects_light', 'ev:electronics_relay_switches_lamp', 1, 'world:electronics/30'),
  ('ev:electronics_soldering_cools', 'ev:electronics_contact_becomes_bad', 1, 'world:electronics/30'),
  ('ev:electronics_contact_becomes_bad', 'ev:electronics_device_works_intermittently', 1, 'world:electronics/30'),
  ('ev:short_circuit_happens', 'ev:electronics_short_circuit_occurs', 1, 'world:electronics/30'),
  ('ev:electronics_short_circuit_occurs', 'ev:electronics_current_increases', 1, 'world:electronics/30'),
  ('ev:electronics_current_increases', 'ev:electronics_wire_heats', 2, 'world:electronics/30'),
  ('ev:electronics_power_source_feeds_circuit', 'ev:electronics_current_flows', 2, 'world:electronics/30'),
  ('ev:electronics_battery_discharges', 'ev:electronics_power_source_feeds_circuit', 1, 'world:electronics/30'),
  ('ev:electronics_current_flows', 'ev:electronics_capacitor_charges', 2, 'world:electronics/30'),
  ('ev:electronics_current_flows', 'ev:electronics_multimeter_measures_current', 3, 'world:electronics/30');
