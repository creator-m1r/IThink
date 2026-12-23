-- Электроника: дополнительные связи и причинная цепочка работы схем.
-- Источники: Большая российская энциклопедия, статьи «Электроника», «Резистор», «Конденсатор», «Диод», «Транзистор»;
-- учебник физики, раздел «Электрический ток».

DELETE FROM rita_relation WHERE source = 'world:electronics/310';
DELETE FROM rita_essence WHERE source = 'world:electronics/310';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/310';
DELETE FROM rita_event WHERE source = 'world:electronics/310';
DELETE FROM rita_causal WHERE source = 'world:electronics/310';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:power_supply_unit', 'has_part', 'obj:printed_circuit_board', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:printed_circuit_board', 'has_part', 'obj:electronic_component', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:power_supply_unit', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:voltage_regulator', NULL, 2, 'kb', 'world:electronics/310', 'kb'),
  ('obj:voltage_regulator', 'has_part', 'obj:semiconductor', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:transistor', 'part_of', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:diode', 'part_of', 'obj:electrical_circuit', NULL, 2, 'kb', 'world:electronics/310', 'kb'),
  ('obj:resistor', 'part_of', 'obj:electrical_circuit', NULL, 3, 'kb', 'world:electronics/310', 'kb'),
  ('obj:capacitor', 'part_of', 'obj:electrical_circuit', NULL, 4, 'kb', 'world:electronics/310', 'kb'),
  ('obj:inductor', 'part_of', 'obj:electrical_circuit', NULL, 5, 'kb', 'world:electronics/310', 'kb'),
  ('obj:resistor', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:capacitor', 'used_for', 'act:store', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:inductor', 'used_for', 'act:store', NULL, 2, 'kb', 'world:electronics/310', 'kb'),
  ('obj:diode', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:transistor', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:voltage_regulator', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:low_pass_filter', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:oscilloscope', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:multimeter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:sensor', 'can', 'act:measure', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:resistor', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:capacitor', 'has_quality', 'obj:voltage', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:inductor', 'has_quality', 'obj:current_strength', NULL, 1, 'kb', 'world:electronics/310', 'kb'),
  ('obj:radio_transmitter', 'has_part', 'obj:amplifier', NULL, 1, 'kb', 'world:electronics/310', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:resistor', 31, 'fact', 'fact', '', 'Резистор нагревается, когда электрический ток проходит через его сопротивление.', 'world:electronics/310'),
  ('obj:capacitor', 31, 'fact', 'fact', '', 'Конденсатор заряжается, когда ток переносит заряд на его обкладки.', 'world:electronics/310'),
  ('obj:diode', 31, 'fact', 'fact', '', 'Диод выпрямляет ток, пропуская его преимущественно в одном направлении.', 'world:electronics/310'),
  ('obj:transistor', 31, 'fact', 'fact', '', 'Транзистор усиливает сигнал, управляя большим током малым управляющим сигналом.', 'world:electronics/310'),
  ('obj:voltage_regulator', 31, 'fact', 'fact', '', 'Стабилизатор напряжения уменьшает влияние изменения входного напряжения на выходное.', 'world:electronics/310'),
  ('obj:low_pass_filter', 31, 'fact', 'fact', '', 'Фильтр нижних частот ослабляет быстрые изменения сигнала.', 'world:electronics/310');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:electronics_310_voltage_applied', 'obj:power_supply_unit', 'sg', 'подавать', 'напряжение:acc_sg', 0, NULL, 'world:electronics/310'),
  ('ev:electronics_310_current_flows', 'obj:electric_current', 'sg', 'течь', 'по цепь:dat_sg', 0, NULL, 'world:electronics/310'),
  ('ev:electronics_310_resistor_heats', 'obj:resistor', 'sg', 'нагреваться', '', 0, 'горячий', 'world:electronics/310'),
  ('ev:electronics_310_capacitor_charges', 'obj:capacitor', 'sg', 'заряжаться', '', 0, NULL, 'world:electronics/310'),
  ('ev:electronics_310_inductor_stores', 'obj:inductor', 'sg', 'накапливать', 'энергия:acc_sg', 0, NULL, 'world:electronics/310'),
  ('ev:electronics_310_diode_rectifies', 'obj:diode', 'sg', 'выпрямлять', 'ток:acc_sg', 0, NULL, 'world:electronics/310'),
  ('ev:electronics_310_transistor_amplifies', 'obj:transistor', 'sg', 'усиливать', 'сигнал:acc_sg', 0, NULL, 'world:electronics/310'),
  ('ev:electronics_310_voltage_stabilizes', 'obj:voltage_regulator', 'sg', 'стабилизировать', 'напряжение:acc_sg', 0, NULL, 'world:electronics/310'),
  ('ev:electronics_310_signal_filtered', 'obj:low_pass_filter', 'sg', 'пропускать', 'низкий:acc_pl частота:acc_pl', 0, NULL, 'world:electronics/310'),
  ('ev:electronics_310_component_fails', 'obj:electronic_component', 'sg', 'отказывать', '', 0, NULL, 'world:electronics/310');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:electronics_310_voltage_applied', 'ev:electronics_310_current_flows', 1, 'world:electronics/310'),
  ('ev:electronics_310_current_flows', 'ev:electronics_310_resistor_heats', 1, 'world:electronics/310'),
  ('ev:electronics_310_current_flows', 'ev:electronics_310_capacitor_charges', 2, 'world:electronics/310'),
  ('ev:electronics_310_current_flows', 'ev:electronics_310_inductor_stores', 3, 'world:electronics/310'),
  ('ev:electronics_310_current_flows', 'ev:electronics_310_diode_rectifies', 4, 'world:electronics/310'),
  ('ev:electronics_310_diode_rectifies', 'ev:electronics_310_voltage_stabilizes', 1, 'world:electronics/310'),
  ('ev:electronics_310_voltage_stabilizes', 'ev:electronics_310_transistor_amplifies', 1, 'world:electronics/310'),
  ('ev:electronics_310_transistor_amplifies', 'ev:electronics_310_signal_filtered', 1, 'world:electronics/310'),
  ('ev:electronics_310_resistor_heats', 'ev:electronics_310_component_fails', 1, 'world:electronics/310'),
  ('ev:electronics_310_capacitor_charges', 'ev:electronics_310_component_fails', 2, 'world:electronics/310');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:power_supply_unit', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:printed_circuit_board', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:electronic_component', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:electrical_circuit', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:voltage_regulator', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:semiconductor', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:transistor', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:diode', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:resistor', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:capacitor', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:inductor', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:low_pass_filter', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:oscilloscope', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:multimeter', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:sensor', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:radio_transmitter', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:amplifier', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:electric_current', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:temperature', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:voltage', 'world:electronics/310'),
  ('dom:technology.electronics', 'obj:current_strength', 'world:electronics/310');
