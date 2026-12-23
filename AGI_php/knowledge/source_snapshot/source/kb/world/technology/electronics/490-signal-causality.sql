-- Электроника: связи компонентов, сигналов и причинные цепочки в электрической схеме.
-- Источники: учебник физики, раздел «Электрический ток»; Большая российская энциклопедия,
-- статьи «Электроника», «Резистор», «Конденсатор», «Диод», «Транзистор».

DELETE FROM rita_relation WHERE source = 'world:electronics/490';
DELETE FROM rita_essence WHERE source = 'world:electronics/490';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/490';
DELETE FROM rita_event WHERE source = 'world:electronics/490';
DELETE FROM rita_causal WHERE source = 'world:electronics/490';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electrical_circuit', 'has_part', 'obj:power_supply_unit', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:printed_circuit_board', NULL, 2, 'kb', 'world:electronics/490', 'kb'),
  ('obj:printed_circuit_board', 'has_part', 'obj:electronic_component', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:power_supply_unit', 'has_part', 'obj:voltage_regulator', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:resistor', 'part_of', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:capacitor', 'part_of', 'obj:electrical_circuit', NULL, 2, 'kb', 'world:electronics/490', 'kb'),
  ('obj:diode', 'part_of', 'obj:electrical_circuit', NULL, 3, 'kb', 'world:electronics/490', 'kb'),
  ('obj:transistor', 'part_of', 'obj:electrical_circuit', NULL, 4, 'kb', 'world:electronics/490', 'kb'),
  ('obj:resistor', 'has_quality', 'obj:resistance', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:capacitor', 'has_quality', 'obj:capacitance', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:inductor', 'has_quality', 'obj:inductance', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:voltage_regulator', 'has_quality', 'obj:voltage', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:low_pass_filter', 'has_quality', 'obj:frequency', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:resistor', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:capacitor', 'used_for', 'act:store', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:diode', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:transistor', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:voltage_regulator', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:low_pass_filter', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:oscilloscope', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:multimeter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:sensor', 'can', 'act:measure', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:semiconductor', 'has_part', 'obj:diode', NULL, 1, 'kb', 'world:electronics/490', 'kb'),
  ('obj:semiconductor', 'has_part', 'obj:transistor', NULL, 2, 'kb', 'world:electronics/490', 'kb'),
  ('obj:radio_transmitter', 'has_part', 'obj:antenna', NULL, 1, 'kb', 'world:electronics/490', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:resistor', 490, 'fact', 'fact', '', 'Резистор преобразует часть электрической энергии в тепло.', 'world:electronics/490'),
  ('obj:capacitor', 490, 'fact', 'fact', '', 'Конденсатор накапливает электрический заряд и может отдавать его цепи.', 'world:electronics/490'),
  ('obj:diode', 490, 'fact', 'fact', '', 'Диод проводит ток преимущественно в одном направлении.', 'world:electronics/490'),
  ('obj:transistor', 490, 'fact', 'fact', '', 'Транзистор управляет током и может усиливать электрический сигнал.', 'world:electronics/490'),
  ('obj:voltage_regulator', 490, 'fact', 'fact', '', 'Стабилизатор напряжения поддерживает напряжение в заданном диапазоне.', 'world:electronics/490'),
  ('obj:low_pass_filter', 490, 'fact', 'fact', '', 'Фильтр нижних частот пропускает низкие частоты и ослабляет высокие.', 'world:electronics/490'),
  ('obj:semiconductor', 490, 'fact', 'fact', '', 'Полупроводник проводит ток сильнее при изменении температуры или концентрации примесей.', 'world:electronics/490'),
  ('obj:radio_transmitter', 490, 'fact', 'fact', '', 'Радиопередатчик формирует электрический сигнал для передачи радиоволн.', 'world:electronics/490');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:electronics_490_voltage_applied', 'obj:power_supply_unit', 'sg', 'подавать', 'напряжение:acc_sg', 0, NULL, 'world:electronics/490'),
  ('ev:electronics_490_current_flows', 'obj:electric_current', 'sg', 'течь', 'по цепь:dat_sg', 0, NULL, 'world:electronics/490'),
  ('ev:electronics_490_resistor_heats', 'obj:resistor', 'sg', 'нагреваться', '', 0, 'горячий', 'world:electronics/490'),
  ('ev:electronics_490_capacitor_charges', 'obj:capacitor', 'sg', 'заряжаться', '', 0, NULL, 'world:electronics/490'),
  ('ev:electronics_490_capacitor_discharges', 'obj:capacitor', 'sg', 'разряжаться', '', 0, NULL, 'world:electronics/490'),
  ('ev:electronics_490_diode_conducts', 'obj:diode', 'sg', 'пропускать', 'ток:acc_sg', 0, NULL, 'world:electronics/490'),
  ('ev:electronics_490_transistor_amplifies', 'obj:transistor', 'sg', 'усиливать', 'сигнал:acc_sg', 0, NULL, 'world:electronics/490'),
  ('ev:electronics_490_voltage_stabilized', 'obj:voltage_regulator', 'sg', 'стабилизировать', 'напряжение:acc_sg', 0, NULL, 'world:electronics/490'),
  ('ev:electronics_490_signal_filtered', 'obj:low_pass_filter', 'sg', 'пропускать', 'низкий:acc_pl частота:acc_pl', 0, NULL, 'world:electronics/490'),
  ('ev:electronics_490_component_fails', 'obj:electronic_component', 'sg', 'отказывать', '', 0, NULL, 'world:electronics/490');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:electronics_490_voltage_applied', 'ev:electronics_490_current_flows', 1, 'world:electronics/490'),
  ('ev:electronics_490_current_flows', 'ev:electronics_490_resistor_heats', 1, 'world:electronics/490'),
  ('ev:electronics_490_current_flows', 'ev:electronics_490_capacitor_charges', 2, 'world:electronics/490'),
  ('ev:electronics_490_capacitor_charges', 'ev:electronics_490_capacitor_discharges', 1, 'world:electronics/490'),
  ('ev:electronics_490_current_flows', 'ev:electronics_490_diode_conducts', 3, 'world:electronics/490'),
  ('ev:electronics_490_voltage_stabilized', 'ev:electronics_490_transistor_amplifies', 1, 'world:electronics/490'),
  ('ev:electronics_490_transistor_amplifies', 'ev:electronics_490_signal_filtered', 1, 'world:electronics/490'),
  ('ev:electronics_490_resistor_heats', 'ev:electronics_490_component_fails', 1, 'world:electronics/490'),
  ('ev:electronics_490_capacitor_discharges', 'ev:electronics_490_component_fails', 2, 'world:electronics/490'),
  ('ev:electronics_490_diode_conducts', 'ev:electronics_490_voltage_stabilized', 2, 'world:electronics/490');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:electrical_circuit', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:power_supply_unit', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:printed_circuit_board', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:electronic_component', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:resistor', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:capacitor', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:diode', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:transistor', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:resistance', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:capacitance', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:inductance', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:voltage', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:frequency', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:voltage_regulator', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:low_pass_filter', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:semiconductor', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:oscilloscope', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:multimeter', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:sensor', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:radio_transmitter', 'world:electronics/490'),
  ('dom:technology.electronics', 'obj:antenna', 'world:electronics/490');
