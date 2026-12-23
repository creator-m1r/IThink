-- Электроника: связи и причины работы базовой электрической цепи.
-- Метка строк — source = 'world:electronics/670'.

DELETE FROM rita_relation WHERE source = 'world:electronics/670';
DELETE FROM rita_essence WHERE source = 'world:electronics/670';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/670';
DELETE FROM rita_event WHERE source = 'world:electronics/670';
DELETE FROM rita_causal WHERE source = 'world:electronics/670';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electrical_circuit', 'has_part', 'obj:power_supply_unit', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:wire', NULL, 2, 'kb', 'world:electronics/670', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:resistor', NULL, 3, 'kb', 'world:electronics/670', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:capacitor', NULL, 4, 'kb', 'world:electronics/670', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:diode', NULL, 5, 'kb', 'world:electronics/670', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:transistor', NULL, 6, 'kb', 'world:electronics/670', 'kb'),
  ('obj:power_supply_unit', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:wire', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:resistor', 'has_quality', 'obj:resistance', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:capacitor', 'has_quality', 'obj:capacitance', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:diode', 'made_of', 'obj:semiconductor', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:transistor', 'made_of', 'obj:semiconductor', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:resistor', 'used_for', 'act:control', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:capacitor', 'used_for', 'act:store', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:diode', 'used_for', 'act:control', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:transistor', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:voltage', 'measured_in', 'obj:volt', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:electric_current', 'measured_in', 'obj:ampere', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:resistance', 'measured_in', 'obj:ohm', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:capacitance', 'measured_in', 'obj:farad', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:resistor', 'disjoint', 'obj:capacitor', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:diode', 'disjoint', 'obj:resistor', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:electrical_circuit', 'used_for', 'act:control', NULL, 1, 'kb', 'world:electronics/670', 'kb'),
  ('obj:electrical_circuit', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/670', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:electrical_circuit', 6701, 'fact', 'fact', '', 'Электрическая цепь соединяет источник, проводники и элементы для движения электрического тока.', 'world:electronics/670'),
  ('obj:power_supply_unit', 6701, 'fact', 'fact', '', 'Источник питания создаёт разность потенциалов для цепи.', 'world:electronics/670'),
  ('obj:wire', 6701, 'fact', 'fact', '', 'Провод соединяет элементы цепи и проводит электрический ток.', 'world:electronics/670'),
  ('obj:resistor', 6701, 'fact', 'fact', '', 'Резистор преобразует часть электрической энергии в тепло.', 'world:electronics/670'),
  ('obj:capacitor', 6701, 'fact', 'fact', '', 'Конденсатор накапливает электрический заряд и может отдавать его цепи.', 'world:electronics/670'),
  ('obj:diode', 6701, 'fact', 'fact', '', 'Диод проводит ток преимущественно в одном направлении.', 'world:electronics/670'),
  ('obj:transistor', 6701, 'fact', 'fact', '', 'Транзистор управляет током электрического сигнала.', 'world:electronics/670'),
  ('obj:semiconductor', 6701, 'fact', 'fact', '', 'Полупроводник имеет проводимость между проводником и изолятором.', 'world:electronics/670'),
  ('obj:voltage', 6701, 'fact', 'fact', '', 'Напряжение является разностью электрических потенциалов.', 'world:electronics/670'),
  ('obj:electric_current', 6701, 'fact', 'fact', '', 'Электрический ток представляет направленное движение электрических зарядов.', 'world:electronics/670');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:electronics_670_supply_connected', 'obj:power_supply_unit', 'sg', 'подключать/подключить', 'к цепь:dat_sg', 0, NULL, 'world:electronics/670'),
  ('ev:electronics_670_voltage_appears', 'obj:voltage', 'sg', 'возникать/возникнуть', 'в цепь:prep_sg', 0, NULL, 'world:electronics/670'),
  ('ev:electronics_670_current_flows', 'obj:electric_current', 'sg', 'протекать/протечь', 'через провод:acc_sg', 0, NULL, 'world:electronics/670'),
  ('ev:electronics_670_resistor_heats', 'obj:resistor', 'sg', 'нагреваться/нагреться', '', 0, NULL, 'world:electronics/670'),
  ('ev:electronics_670_capacitor_charges', 'obj:capacitor', 'sg', 'заряжаться/зарядиться', '', 0, NULL, 'world:electronics/670'),
  ('ev:electronics_670_capacitor_discharges', 'obj:capacitor', 'sg', 'разряжаться/разрядиться', 'в цепь:prep_sg', 0, NULL, 'world:electronics/670'),
  ('ev:electronics_670_diode_conducts', 'obj:diode', 'sg', 'проводить/провести', 'ток:acc_sg', 0, NULL, 'world:electronics/670'),
  ('ev:electronics_670_transistor_amplifies', 'obj:transistor', 'sg', 'усиливать/усилить', 'сигнал:acc_sg', 0, NULL, 'world:electronics/670'),
  ('ev:electronics_670_resistor_limits', 'obj:resistor', 'sg', 'ограничивать/ограничить', 'ток:acc_sg', 0, NULL, 'world:electronics/670'),
  ('ev:electronics_670_circuit_protects', 'obj:diode', 'sg', 'защищать/защитить', 'цепь:acc_sg', 0, NULL, 'world:electronics/670');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:electronics_670_supply_connected', 'ev:electronics_670_voltage_appears', 1, 'world:electronics/670'),
  ('ev:electronics_670_voltage_appears', 'ev:electronics_670_current_flows', 1, 'world:electronics/670'),
  ('ev:electronics_670_current_flows', 'ev:electronics_670_resistor_heats', 1, 'world:electronics/670'),
  ('ev:electronics_670_current_flows', 'ev:electronics_670_capacitor_charges', 2, 'world:electronics/670'),
  ('ev:electronics_670_capacitor_charges', 'ev:electronics_670_capacitor_discharges', 1, 'world:electronics/670'),
  ('ev:electronics_670_current_flows', 'ev:electronics_670_diode_conducts', 3, 'world:electronics/670'),
  ('ev:electronics_670_diode_conducts', 'ev:electronics_670_circuit_protects', 1, 'world:electronics/670'),
  ('ev:electronics_670_current_flows', 'ev:electronics_670_transistor_amplifies', 4, 'world:electronics/670'),
  ('ev:electronics_670_resistor_limits', 'ev:electronics_670_resistor_heats', 2, 'world:electronics/670'),
  ('ev:electronics_670_capacitor_discharges', 'ev:electronics_670_transistor_amplifies', 2, 'world:electronics/670');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:electrical_circuit', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:power_supply_unit', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:wire', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:resistor', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:capacitor', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:diode', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:transistor', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:semiconductor', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:voltage', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:electric_current', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:resistance', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:capacitance', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:volt', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:ampere', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:ohm', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:farad', 'world:electronics/670'),
  ('dom:technology.electronics', 'obj:material', 'world:electronics/670');
