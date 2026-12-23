-- Электроника: связи узлов обработки сигнала и причинные цепочки их работы.
-- Новых понятий и параметров нет: используются понятия предыдущих файлов ветви.
-- Метка строк — source = 'world:electronics/130'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Электроника», «Операционный усилитель», «Фильтр»;
-- учебник цифровой схемотехники и справочник по электронным компонентам.

DELETE FROM rita_relation WHERE source = 'world:electronics/130';
DELETE FROM rita_event WHERE source = 'world:electronics/130';
DELETE FROM rita_causal WHERE source = 'world:electronics/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:power_supply_unit', 'has_part', 'obj:voltage_regulator', NULL, 1, 'kb', 'world:electronics/130', 'kb'),
  ('obj:power_supply_unit', 'has_part', 'obj:bridge_rectifier', NULL, 2, 'kb', 'world:electronics/130', 'kb'),
  ('obj:power_supply_unit', 'has_part', 'obj:electronic_heat_sink', NULL, 3, 'kb', 'world:electronics/130', 'kb'),
  ('obj:voltage_regulator', 'has_part', 'obj:electronic_component', NULL, 1, 'kb', 'world:electronics/130', 'kb'),
  ('obj:analog_to_digital_converter', 'has_part', 'obj:sample_hold', NULL, 1, 'kb', 'world:electronics/130', 'kb'),
  ('obj:analog_to_digital_converter', 'has_part', 'obj:voltage_comparator', NULL, 2, 'kb', 'world:electronics/130', 'kb'),
  ('obj:digital_to_analog_converter', 'has_part', 'obj:operational_amplifier', NULL, 1, 'kb', 'world:electronics/130', 'kb'),
  ('obj:frequency_synthesizer', 'has_part', 'obj:phase_locked_loop', NULL, 1, 'kb', 'world:electronics/130', 'kb'),
  ('obj:phase_locked_loop', 'has_part', 'obj:feedback_loop', NULL, 1, 'kb', 'world:electronics/130', 'kb'),
  ('obj:low_pass_filter', 'has_part', 'obj:resistor', NULL, 1, 'kb', 'world:electronics/130', 'kb'),
  ('obj:low_pass_filter', 'has_part', 'obj:capacitor', NULL, 2, 'kb', 'world:electronics/130', 'kb'),
  ('obj:high_pass_filter', 'has_part', 'obj:capacitor', NULL, 1, 'kb', 'world:electronics/130', 'kb'),
  ('obj:high_pass_filter', 'has_part', 'obj:inductor', NULL, 2, 'kb', 'world:electronics/130', 'kb'),
  ('obj:band_pass_filter', 'part_of', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/130', 'kb'),
  ('obj:band_stop_filter', 'part_of', 'obj:electrical_circuit', NULL, 2, 'kb', 'world:electronics/130', 'kb'),
  ('obj:operational_amplifier', 'has_part', 'obj:electronic_component', NULL, 1, 'kb', 'world:electronics/130', 'kb'),
  ('obj:operational_amplifier', 'has_quality', 'obj:signal_amplitude', NULL, 1, 'kb', 'world:electronics/130', 'kb'),
  ('obj:radio_transmitter', 'has_part', 'obj:carrier_signal', NULL, 2, 'kb', 'world:electronics/130', 'kb'),
  ('obj:radio_transmitter', 'has_quality', 'obj:bandwidth', NULL, 1, 'kb', 'world:electronics/130', 'kb'),
  ('obj:radio_transmitter', 'has_quality', 'obj:signal_to_noise_ratio', NULL, 2, 'kb', 'world:electronics/130', 'kb'),
  ('obj:electronic_component', 'part_of', 'obj:printed_circuit_board', NULL, 1, 'kb', 'world:electronics/130', 'kb'),
  ('obj:electrical_terminal', 'part_of', 'obj:printed_circuit_board', NULL, 2, 'kb', 'world:electronics/130', 'kb'),
  ('obj:memory_chip', 'part_of', 'obj:integrated_circuit', NULL, 1, 'kb', 'world:electronics/130', 'kb'),
  ('obj:display_module', 'part_of', 'obj:printed_circuit_board', NULL, 3, 'kb', 'world:electronics/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:electronics_130_power_applied', 'obj:power_supply_unit', 'sg', 'подавать', 'напряжение:acc_sg в цепь:acc_sg', 0, NULL, 'world:electronics/130'),
  ('ev:electronics_130_voltage_regulated', 'obj:voltage_regulator', 'sg', 'стабилизировать', 'напряжение:acc_sg', 0, NULL, 'world:electronics/130'),
  ('ev:electronics_130_signal_sampled', 'obj:sample_hold', 'sg', 'запоминать', 'значение:acc_sg сигнал:gen_sg', 0, NULL, 'world:electronics/130'),
  ('ev:electronics_130_signal_compared', 'obj:voltage_comparator', 'sg', 'сравнивать', 'напряжение:acc_pl', 0, NULL, 'world:electronics/130'),
  ('ev:electronics_130_signal_converted', 'obj:analog_to_digital_converter', 'sg', 'преобразовывать', 'сигнал:acc_sg', 0, NULL, 'world:electronics/130'),
  ('ev:electronics_130_digital_signal_stored', 'obj:memory_chip', 'sg', 'хранить', 'данные:acc_pl', 0, NULL, 'world:electronics/130'),
  ('ev:electronics_130_signal_amplified', 'obj:operational_amplifier', 'sg', 'усиливать', 'сигнал:acc_sg', 0, NULL, 'world:electronics/130'),
  ('ev:electronics_130_low_frequencies_pass', 'obj:low_pass_filter', 'sg', 'пропускать', 'низкий:acc_pl частота:acc_pl', 0, NULL, 'world:electronics/130'),
  ('ev:electronics_130_noise_reduced', 'obj:electronic_noise', 'sg', 'уменьшаться', '', 0, NULL, 'world:electronics/130'),
  ('ev:electronics_130_carrier_modulated', 'obj:carrier_signal', 'sg', 'изменяться', '', 0, NULL, 'world:electronics/130'),
  ('ev:electronics_130_radio_signal_emitted', 'obj:radio_transmitter', 'sg', 'излучать', 'радиосигнал:acc_sg', 0, NULL, 'world:electronics/130'),
  ('ev:electronics_130_component_overheats', 'obj:electronic_component', 'sg', 'нагреваться', '', 0, 'горячий', 'world:electronics/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:electronics_130_power_applied', 'ev:electronics_130_voltage_regulated', 1, 'world:electronics/130'),
  ('ev:electronics_130_voltage_regulated', 'ev:electronics_current_flows', 2, 'world:electronics/130'),
  ('ev:electronics_current_flows', 'ev:electronics_130_signal_sampled', 3, 'world:electronics/130'),
  ('ev:electronics_130_signal_sampled', 'ev:electronics_130_signal_compared', 1, 'world:electronics/130'),
  ('ev:electronics_130_signal_compared', 'ev:electronics_130_signal_converted', 1, 'world:electronics/130'),
  ('ev:electronics_130_signal_converted', 'ev:electronics_130_digital_signal_stored', 1, 'world:electronics/130'),
  ('ev:electronics_130_signal_amplified', 'ev:electronics_130_low_frequencies_pass', 1, 'world:electronics/130'),
  ('ev:electronics_130_low_frequencies_pass', 'ev:electronics_130_noise_reduced', 1, 'world:electronics/130'),
  ('ev:electronics_130_carrier_modulated', 'ev:electronics_130_radio_signal_emitted', 1, 'world:electronics/130'),
  ('ev:electronics_130_signal_amplified', 'ev:electronics_130_carrier_modulated', 2, 'world:electronics/130'),
  ('ev:electronics_130_voltage_regulated', 'ev:electronics_130_component_overheats', 2, 'world:electronics/130'),
  ('ev:electronics_130_component_overheats', 'ev:electronics_resistor_burns', 1, 'world:electronics/130'),
  ('ev:electronics_130_component_overheats', 'ev:electronics_80_device_stops', 2, 'world:electronics/130'),
  ('ev:electronics_130_radio_signal_emitted', 'ev:electronics_130_noise_reduced', 3, 'world:electronics/130');
