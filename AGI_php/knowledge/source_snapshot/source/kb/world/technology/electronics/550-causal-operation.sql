-- Электроника: причинные связи работы электрической цепи.
-- Метка строк — source = 'world:electronics/550'.

DELETE FROM rita_relation WHERE source = 'world:electronics/550';
DELETE FROM rita_essence WHERE source = 'world:electronics/550';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/550';
DELETE FROM rita_event WHERE source = 'world:electronics/550';
DELETE FROM rita_causal WHERE source = 'world:electronics/550';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electrical_circuit', 'has_part', 'obj:power_supply_unit', NULL, 1, 'kb', 'world:electronics/550', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:resistor', NULL, 2, 'kb', 'world:electronics/550', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:capacitor', NULL, 3, 'kb', 'world:electronics/550', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:diode', NULL, 4, 'kb', 'world:electronics/550', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:transistor', NULL, 5, 'kb', 'world:electronics/550', 'kb'),
  ('obj:power_supply_unit', 'has_quality', 'obj:voltage', NULL, 1, 'kb', 'world:electronics/550', 'kb'),
  ('obj:resistor', 'has_quality', 'obj:resistance', NULL, 1, 'kb', 'world:electronics/550', 'kb'),
  ('obj:capacitor', 'has_quality', 'obj:capacitance', NULL, 1, 'kb', 'world:electronics/550', 'kb'),
  ('obj:diode', 'part_of', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/550', 'kb'),
  ('obj:transistor', 'part_of', 'obj:electrical_circuit', NULL, 2, 'kb', 'world:electronics/550', 'kb'),
  ('obj:resistor', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/550', 'kb'),
  ('obj:capacitor', 'used_for', 'act:store', NULL, 1, 'kb', 'world:electronics/550', 'kb'),
  ('obj:diode', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/550', 'kb'),
  ('obj:transistor', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/550', 'kb'),
  ('obj:multimeter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/550', 'kb'),
  ('obj:sensor', 'can', 'act:measure', NULL, 1, 'kb', 'world:electronics/550', 'kb'),
  ('obj:low_pass_filter', 'has_part', 'obj:resistor', NULL, 1, 'kb', 'world:electronics/550', 'kb'),
  ('obj:low_pass_filter', 'has_part', 'obj:capacitor', NULL, 2, 'kb', 'world:electronics/550', 'kb'),
  ('obj:printed_circuit_board', 'has_part', 'obj:electronic_component', NULL, 1, 'kb', 'world:electronics/550', 'kb'),
  ('obj:semiconductor', 'has_part', 'obj:diode', NULL, 1, 'kb', 'world:electronics/550', 'kb'),
  ('obj:semiconductor', 'has_part', 'obj:transistor', NULL, 2, 'kb', 'world:electronics/550', 'kb'),
  ('obj:voltage_regulator', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/550', 'kb'),
  ('obj:voltage_regulator', 'has_quality', 'obj:voltage', NULL, 1, 'kb', 'world:electronics/550', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:resistor', 550, 'fact', 'fact', '', 'Резистор преобразует часть электрической энергии в тепло.', 'world:electronics/550'),
  ('obj:capacitor', 550, 'fact', 'fact', '', 'Конденсатор накапливает электрический заряд и отдаёт его цепи.', 'world:electronics/550'),
  ('obj:diode', 550, 'fact', 'fact', '', 'Диод проводит ток преимущественно в одном направлении.', 'world:electronics/550'),
  ('obj:transistor', 550, 'fact', 'fact', '', 'Транзистор управляет током и может усиливать электрический сигнал.', 'world:electronics/550'),
  ('obj:electrical_circuit', 550, 'fact', 'fact', '', 'Электрическая цепь передаёт ток между источником и потребителями.', 'world:electronics/550'),
  ('obj:low_pass_filter', 550, 'fact', 'fact', '', 'Фильтр нижних частот пропускает низкие частоты и ослабляет высокие.', 'world:electronics/550');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:electronics_550_voltage_applied', 'obj:power_supply_unit', 'sg', 'подавать', 'напряжение:acc_sg', 0, NULL, 'world:electronics/550'),
  ('ev:electronics_550_current_flows', 'obj:electric_current', 'sg', 'течь', 'по цепь:dat_sg', 0, NULL, 'world:electronics/550'),
  ('ev:electronics_550_resistor_heats', 'obj:resistor', 'sg', 'нагреваться', '', 0, 'горячий', 'world:electronics/550'),
  ('ev:electronics_550_capacitor_charges', 'obj:capacitor', 'sg', 'заряжаться', '', 0, NULL, 'world:electronics/550'),
  ('ev:electronics_550_diode_conducts', 'obj:diode', 'sg', 'проводить', 'ток:acc_sg', 0, NULL, 'world:electronics/550'),
  ('ev:electronics_550_transistor_controls', 'obj:transistor', 'sg', 'управлять', 'ток:ins_sg', 0, NULL, 'world:electronics/550'),
  ('ev:electronics_550_signal_amplified', 'obj:transistor', 'sg', 'усиливать', 'сигнал:acc_sg', 0, NULL, 'world:electronics/550'),
  ('ev:electronics_550_voltage_regulated', 'obj:voltage_regulator', 'sg', 'стабилизировать', 'напряжение:acc_sg', 0, NULL, 'world:electronics/550'),
  ('ev:electronics_550_signal_filtered', 'obj:low_pass_filter', 'sg', 'пропускать', 'низкий:acc_pl частота:acc_pl', 0, NULL, 'world:electronics/550'),
  ('ev:electronics_550_component_fails', 'obj:electronic_component', 'sg', 'отказывать', '', 0, NULL, 'world:electronics/550');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:electronics_550_voltage_applied', 'ev:electronics_550_current_flows', 1, 'world:electronics/550'),
  ('ev:electronics_550_current_flows', 'ev:electronics_550_resistor_heats', 1, 'world:electronics/550'),
  ('ev:electronics_550_current_flows', 'ev:electronics_550_capacitor_charges', 2, 'world:electronics/550'),
  ('ev:electronics_550_current_flows', 'ev:electronics_550_diode_conducts', 3, 'world:electronics/550'),
  ('ev:electronics_550_diode_conducts', 'ev:electronics_550_transistor_controls', 1, 'world:electronics/550'),
  ('ev:electronics_550_transistor_controls', 'ev:electronics_550_signal_amplified', 1, 'world:electronics/550'),
  ('ev:electronics_550_voltage_regulated', 'ev:electronics_550_signal_amplified', 2, 'world:electronics/550'),
  ('ev:electronics_550_signal_amplified', 'ev:electronics_550_signal_filtered', 1, 'world:electronics/550'),
  ('ev:electronics_550_resistor_heats', 'ev:electronics_550_component_fails', 1, 'world:electronics/550'),
  ('ev:electronics_550_capacitor_charges', 'ev:electronics_550_component_fails', 2, 'world:electronics/550');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:electrical_circuit', 'world:electronics/550'),
  ('dom:technology.electronics', 'obj:power_supply_unit', 'world:electronics/550'),
  ('dom:technology.electronics', 'obj:electric_current', 'world:electronics/550'),
  ('dom:technology.electronics', 'obj:resistor', 'world:electronics/550'),
  ('dom:technology.electronics', 'obj:capacitor', 'world:electronics/550'),
  ('dom:technology.electronics', 'obj:diode', 'world:electronics/550'),
  ('dom:technology.electronics', 'obj:transistor', 'world:electronics/550'),
  ('dom:technology.electronics', 'obj:electronic_component', 'world:electronics/550'),
  ('dom:technology.electronics', 'obj:voltage_regulator', 'world:electronics/550'),
  ('dom:technology.electronics', 'obj:low_pass_filter', 'world:electronics/550'),
  ('dom:technology.electronics', 'obj:resistance', 'world:electronics/550'),
  ('dom:technology.electronics', 'obj:capacitance', 'world:electronics/550'),
  ('dom:technology.electronics', 'obj:voltage', 'world:electronics/550'),
  ('dom:technology.electronics', 'obj:multimeter', 'world:electronics/550');
