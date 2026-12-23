-- Электроника: связи компонентов и причины изменений в электрической цепи.
-- Метка строк — source = 'world:electronics/610'.

DELETE FROM rita_relation WHERE source = 'world:electronics/610';
DELETE FROM rita_essence WHERE source = 'world:electronics/610';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/610';
DELETE FROM rita_event WHERE source = 'world:electronics/610';
DELETE FROM rita_causal WHERE source = 'world:electronics/610';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electrical_circuit', 'has_part', 'obj:resistor', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:capacitor', NULL, 2, 'kb', 'world:electronics/610', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:diode', NULL, 3, 'kb', 'world:electronics/610', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:transistor', NULL, 4, 'kb', 'world:electronics/610', 'kb'),
  ('obj:resistor', 'has_quality', 'obj:resistance', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:capacitor', 'has_quality', 'obj:capacitance', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:inductor', 'has_quality', 'obj:inductance', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:transistor', 'made_of', 'obj:semiconductor', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:diode', 'made_of', 'obj:semiconductor', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:resistor', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:capacitor', 'used_for', 'act:store', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:diode', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:transistor', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:voltage', 'has_quality', 'obj:electric_current', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:resistance', 'measured_in', 'obj:ohm', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:capacitance', 'measured_in', 'obj:farad', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:inductance', 'measured_in', 'obj:henry', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:voltage', 'measured_in', 'obj:volt', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:electric_current', 'measured_in', 'obj:ampere', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:resistor', 'disjoint', 'obj:capacitor', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:diode', 'disjoint', 'obj:resistor', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:transistor', 'part_of', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:capacitor', 'part_of', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/610', 'kb'),
  ('obj:inductor', 'part_of', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/610', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:resistor', 610, 'fact', 'fact', '', 'Сопротивление ограничивает силу тока в цепи.', 'world:electronics/610'),
  ('obj:capacitor', 610, 'fact', 'fact', '', 'Конденсатор накапливает электрический заряд.', 'world:electronics/610'),
  ('obj:diode', 610, 'fact', 'fact', '', 'Диод проводит ток преимущественно в одном направлении.', 'world:electronics/610'),
  ('obj:transistor', 610, 'fact', 'fact', '', 'Транзистор управляет током электрического сигнала.', 'world:electronics/610'),
  ('obj:inductor', 610, 'fact', 'fact', '', 'Катушка индуктивности запасает энергию магнитного поля.', 'world:electronics/610'),
  ('obj:semiconductor', 610, 'fact', 'fact', '', 'Полупроводник имеет проводимость между проводником и изолятором.', 'world:electronics/610');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:electronics_610_voltage_applied', 'obj:voltage', 'sg', 'прикладывать', 'к цепь:dat_sg', 0, NULL, 'world:electronics/610'),
  ('ev:electronics_610_current_increases', 'obj:electric_current', 'sg', 'увеличиваться', '', 0, NULL, 'world:electronics/610'),
  ('ev:electronics_610_current_decreases', 'obj:electric_current', 'sg', 'уменьшаться', '', 0, NULL, 'world:electronics/610'),
  ('ev:electronics_610_resistor_heats', 'obj:resistor', 'sg', 'нагреваться', '', 0, 'горячий', 'world:electronics/610'),
  ('ev:electronics_610_capacitor_charges', 'obj:capacitor', 'sg', 'заряжаться', '', 0, NULL, 'world:electronics/610'),
  ('ev:electronics_610_capacitor_discharges', 'obj:capacitor', 'sg', 'разряжаться', '', 0, NULL, 'world:electronics/610'),
  ('ev:electronics_610_diode_conducts', 'obj:diode', 'sg', 'проводить', 'ток:acc_sg', 0, NULL, 'world:electronics/610'),
  ('ev:electronics_610_transistor_amplifies', 'obj:transistor', 'sg', 'усиливать', 'сигнал:acc_sg', 0, NULL, 'world:electronics/610'),
  ('ev:electronics_610_inductor_stores', 'obj:inductor', 'sg', 'накапливать', 'энергия:acc_sg', 0, NULL, 'world:electronics/610'),
  ('ev:electronics_610_component_fails', 'obj:electronic_component', 'sg', 'отказывать', '', 0, NULL, 'world:electronics/610');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:electronics_610_voltage_applied', 'ev:electronics_610_current_increases', 1, 'world:electronics/610'),
  ('ev:electronics_610_current_increases', 'ev:electronics_610_resistor_heats', 1, 'world:electronics/610'),
  ('ev:electronics_610_current_increases', 'ev:electronics_610_capacitor_charges', 2, 'world:electronics/610'),
  ('ev:electronics_610_capacitor_charges', 'ev:electronics_610_capacitor_discharges', 1, 'world:electronics/610'),
  ('ev:electronics_610_capacitor_discharges', 'ev:electronics_610_component_fails', 1, 'world:electronics/610'),
  ('ev:electronics_610_resistor_heats', 'ev:electronics_610_component_fails', 2, 'world:electronics/610'),
  ('ev:electronics_610_current_decreases', 'ev:electronics_610_diode_conducts', 1, 'world:electronics/610'),
  ('ev:electronics_610_diode_conducts', 'ev:electronics_610_transistor_amplifies', 1, 'world:electronics/610'),
  ('ev:electronics_610_transistor_amplifies', 'ev:electronics_610_inductor_stores', 1, 'world:electronics/610'),
  ('ev:electronics_610_inductor_stores', 'ev:electronics_610_component_fails', 3, 'world:electronics/610');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:electrical_circuit', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:resistor', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:capacitor', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:diode', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:transistor', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:inductor', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:semiconductor', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:resistance', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:capacitance', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:inductance', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:voltage', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:electric_current', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:electronic_component', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:ohm', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:farad', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:henry', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:volt', 'world:electronics/610'),
  ('dom:technology.electronics', 'obj:ampere', 'world:electronics/610');
