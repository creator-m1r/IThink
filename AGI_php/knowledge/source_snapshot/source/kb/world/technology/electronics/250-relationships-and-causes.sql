-- Электроника: связи и причины работы электрических цепей.
-- Источники: Большая российская энциклопедия, статьи «Электроника», «Резистор», «Конденсатор», «Диод», «Транзистор»;
-- учебник физики, раздел «Электрический ток».

DELETE FROM rita_relation WHERE source = 'world:electronics/250';
DELETE FROM rita_essence WHERE source = 'world:electronics/250';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/250';
DELETE FROM rita_event WHERE source = 'world:electronics/250';
DELETE FROM rita_causal WHERE source = 'world:electronics/250';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electrical_circuit', 'has_part', 'obj:resistor', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:capacitor', NULL, 2, 'kb', 'world:electronics/250', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:diode', NULL, 3, 'kb', 'world:electronics/250', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:transistor', NULL, 4, 'kb', 'world:electronics/250', 'kb'),
  ('obj:resistor', 'has_quality', 'obj:resistance', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:capacitor', 'has_quality', 'obj:capacitance', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:inductor', 'has_quality', 'obj:inductance', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:voltage', 'measured_in', 'obj:volt', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:current_strength', 'measured_in', 'obj:ampere', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:resistance', 'measured_in', 'obj:ohm', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:electrical_circuit', 'can', 'act:measure', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:multimeter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:oscilloscope', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:electronics/250', 'kb'),
  ('obj:logic_analyzer', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:electronics/250', 'kb'),
  ('obj:diode', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:transistor', 'used_for', 'act:process', NULL, 2, 'kb', 'world:electronics/250', 'kb'),
  ('obj:semiconductor', 'has_part', 'obj:diode', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:semiconductor', 'has_part', 'obj:transistor', NULL, 2, 'kb', 'world:electronics/250', 'kb'),
  ('obj:printed_circuit_board', 'has_part', 'obj:electronic_component', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:power_supply_unit', 'has_part', 'obj:voltage_regulator', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:voltage_regulator', 'has_quality', 'obj:voltage', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:low_pass_filter', 'has_quality', 'obj:frequency', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:radio_transmitter', 'has_quality', 'obj:bandwidth', NULL, 1, 'kb', 'world:electronics/250', 'kb'),
  ('obj:sensor', 'can', 'act:measure', NULL, 1, 'kb', 'world:electronics/250', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:resistor', 3, 'fact', 'fact', '', 'Резистор преобразует часть электрической энергии в тепло.', 'world:electronics/250'),
  ('obj:capacitor', 3, 'fact', 'fact', '', 'Конденсатор накапливает электрический заряд и может отдавать его цепи.', 'world:electronics/250'),
  ('obj:diode', 3, 'fact', 'fact', '', 'Диод проводит ток преимущественно в одном направлении.', 'world:electronics/250'),
  ('obj:transistor', 3, 'fact', 'fact', '', 'Транзистор управляет током и может усиливать сигнал.', 'world:electronics/250'),
  ('obj:voltage_regulator', 3, 'fact', 'fact', '', 'Стабилизатор напряжения поддерживает напряжение в заданном диапазоне.', 'world:electronics/250'),
  ('obj:low_pass_filter', 3, 'fact', 'fact', '', 'Фильтр нижних частот пропускает низкие частоты и ослабляет высокие.', 'world:electronics/250'),
  ('obj:semiconductor', 3, 'fact', 'fact', '', 'Полупроводник проводит ток сильнее при изменении температуры или концентрации примесей.', 'world:electronics/250'),
  ('obj:multimeter', 3, 'fact', 'fact', '', 'Мультиметр измеряет электрические величины в цепи.', 'world:electronics/250');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:electronics_250_voltage_applied', 'obj:electrical_circuit', 'sg', 'подавать', 'напряжение:acc_sg', 0, NULL, 'world:electronics/250'),
  ('ev:electronics_250_current_flows', 'obj:electric_current', 'sg', 'течь', 'по цепь:dat_sg', 0, NULL, 'world:electronics/250'),
  ('ev:electronics_250_resistor_heats', 'obj:resistor', 'sg', 'нагреваться', '', 0, 'горячий', 'world:electronics/250'),
  ('ev:electronics_250_capacitor_charges', 'obj:capacitor', 'sg', 'заряжаться', '', 0, NULL, 'world:electronics/250'),
  ('ev:electronics_250_capacitor_discharges', 'obj:capacitor', 'sg', 'разряжаться', '', 0, NULL, 'world:electronics/250'),
  ('ev:electronics_250_diode_rectifies', 'obj:diode', 'sg', 'выпрямлять', 'ток:acc_sg', 0, NULL, 'world:electronics/250'),
  ('ev:electronics_250_transistor_amplifies', 'obj:transistor', 'sg', 'усиливать', 'сигнал:acc_sg', 0, NULL, 'world:electronics/250'),
  ('ev:electronics_250_voltage_stabilized', 'obj:voltage_regulator', 'sg', 'стабилизировать', 'напряжение:acc_sg', 0, NULL, 'world:electronics/250'),
  ('ev:electronics_250_signal_filtered', 'obj:low_pass_filter', 'sg', 'пропускать', 'низкий:acc_pl частота:acc_pl', 0, NULL, 'world:electronics/250'),
  ('ev:electronics_250_component_fails', 'obj:electronic_component', 'sg', 'отказывать', '', 0, NULL, 'world:electronics/250');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:electronics_250_voltage_applied', 'ev:electronics_250_current_flows', 1, 'world:electronics/250'),
  ('ev:electronics_250_current_flows', 'ev:electronics_250_resistor_heats', 1, 'world:electronics/250'),
  ('ev:electronics_250_current_flows', 'ev:electronics_250_capacitor_charges', 2, 'world:electronics/250'),
  ('ev:electronics_250_capacitor_charges', 'ev:electronics_250_capacitor_discharges', 1, 'world:electronics/250'),
  ('ev:electronics_250_current_flows', 'ev:electronics_250_diode_rectifies', 3, 'world:electronics/250'),
  ('ev:electronics_250_diode_rectifies', 'ev:electronics_250_voltage_stabilized', 2, 'world:electronics/250'),
  ('ev:electronics_250_voltage_stabilized', 'ev:electronics_250_transistor_amplifies', 2, 'world:electronics/250'),
  ('ev:electronics_250_transistor_amplifies', 'ev:electronics_250_signal_filtered', 1, 'world:electronics/250'),
  ('ev:electronics_250_resistor_heats', 'ev:electronics_250_component_fails', 1, 'world:electronics/250'),
  ('ev:electronics_250_capacitor_discharges', 'ev:electronics_250_component_fails', 2, 'world:electronics/250');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:electrical_circuit', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:resistor', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:capacitor', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:diode', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:transistor', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:inductor', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:voltage', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:current_strength', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:resistance', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:capacitance', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:inductance', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:multimeter', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:oscilloscope', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:logic_analyzer', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:semiconductor', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:printed_circuit_board', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:electronic_component', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:power_supply_unit', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:voltage_regulator', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:low_pass_filter', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:frequency', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:radio_transmitter', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:bandwidth', 'world:electronics/250'),
  ('dom:technology.electronics', 'obj:sensor', 'world:electronics/250');
