-- Электроника: связи измерения, преобразования и защиты цепей.
-- Метка строк — source = 'world:electronics/190'.

DELETE FROM rita_relation WHERE source = 'world:electronics/190';
DELETE FROM rita_event WHERE source = 'world:electronics/190';
DELETE FROM rita_causal WHERE source = 'world:electronics/190';
DELETE FROM rita_essence WHERE source = 'world:electronics/190';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:accelerometer', 'has_part', 'obj:semiconductor', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:gyroscope', 'has_part', 'obj:semiconductor', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:hall_sensor', 'has_part', 'obj:semiconductor', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:infrared_receiver', 'has_part', 'obj:photodiode', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:buck_converter', 'has_part', 'obj:inductor', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:buck_converter', 'has_part', 'obj:capacitor', NULL, 2, 'kb', 'world:electronics/190', 'kb'),
  ('obj:boost_converter', 'has_part', 'obj:inductor', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:boost_converter', 'has_part', 'obj:capacitor', NULL, 2, 'kb', 'world:electronics/190', 'kb'),
  ('obj:emi_filter', 'has_part', 'obj:capacitor', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:spectrum_analyzer', 'has_part', 'obj:display_module', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:pcb_test_fixture', 'has_part', 'obj:connector', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:battery_management_system', 'has_part', 'obj:battery_cell', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:accelerometer', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:gyroscope', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:hall_sensor', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:photodiode_array', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:spectrum_analyzer', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:pcb_test_fixture', 'used_for', 'act:test', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:thermoelectric_generator', 'can', 'act:work', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:buck_converter', 'can', 'act:work', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:boost_converter', 'can', 'act:work', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:emi_filter', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:battery_management_system', 'can', 'act:work', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:surge_protector', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/190', 'kb'),
  ('obj:crystal_filter', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/190', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:electronics_190_magnetic_field_detected', 'obj:hall_sensor', 'sg', 'обнаруживать', 'поле:acc_sg', 0, NULL, 'world:electronics/190'),
  ('ev:electronics_190_reed_contact_closed', 'obj:reed_switch', 'sg', 'замыкать', 'контакт:acc_sg', 0, NULL, 'world:electronics/190'),
  ('ev:electronics_190_light_converted', 'obj:photodiode_array', 'sg', 'преобразовывать', 'свет:acc_sg сигнал:acc_sg', 0, NULL, 'world:electronics/190'),
  ('ev:electronics_190_temperature_converted', 'obj:thermoelectric_generator', 'sg', 'преобразовывать', 'разность:acc_sg температура:gen_pl', 0, NULL, 'world:electronics/190'),
  ('ev:electronics_190_voltage_reduced', 'obj:buck_converter', 'sg', 'уменьшать', 'напряжение:acc_sg', 0, NULL, 'world:electronics/190'),
  ('ev:electronics_190_voltage_increased', 'obj:boost_converter', 'sg', 'увеличивать', 'напряжение:acc_sg', 0, NULL, 'world:electronics/190'),
  ('ev:electronics_190_surge_limited', 'obj:surge_protector', 'sg', 'ограничивать', 'импульс:acc_sg напряжение:gen_sg', 0, NULL, 'world:electronics/190'),
  ('ev:electronics_190_interference_attenuated', 'obj:emi_filter', 'sg', 'уменьшать', 'помеха:acc_pl', 0, NULL, 'world:electronics/190'),
  ('ev:electronics_190_spectrum_shown', 'obj:spectrum_analyzer', 'sg', 'показывать', 'распределение:acc_sg мощность:gen_sg', 0, NULL, 'world:electronics/190'),
  ('ev:electronics_190_battery_circuit_disconnected', 'obj:battery_management_system', 'sg', 'отключать', 'цепь:acc_sg', 0, NULL, 'world:electronics/190');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:electronics_190_magnetic_field_detected', 'ev:electronics_190_reed_contact_closed', 1, 'world:electronics/190'),
  ('ev:electronics_190_light_converted', 'ev:electronics_130_signal_sampled', 1, 'world:electronics/190'),
  ('ev:electronics_190_temperature_converted', 'ev:electronics_current_flows', 1, 'world:electronics/190'),
  ('ev:electronics_130_power_applied', 'ev:electronics_190_voltage_reduced', 1, 'world:electronics/190'),
  ('ev:electronics_130_power_applied', 'ev:electronics_190_voltage_increased', 2, 'world:electronics/190'),
  ('ev:electronics_130_component_overheats', 'ev:electronics_190_battery_circuit_disconnected', 1, 'world:electronics/190'),
  ('ev:electronics_190_surge_limited', 'ev:electronics_190_interference_attenuated', 1, 'world:electronics/190'),
  ('ev:electronics_190_interference_attenuated', 'ev:electronics_130_noise_reduced', 1, 'world:electronics/190'),
  ('ev:electronics_190_spectrum_shown', 'ev:electronics_130_noise_reduced', 2, 'world:electronics/190'),
  ('ev:electronics_190_battery_circuit_disconnected', 'ev:electronics_130_component_overheats', 2, 'world:electronics/190');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hall_sensor', 3, 'fact', 'fact', '', 'Датчик Холла выдаёт электрический сигнал при воздействии магнитного поля.', 'world:electronics/190'),
  ('obj:reed_switch', 3, 'fact', 'fact', '', 'Герконовый переключатель замыкает контакт под действием магнитного поля.', 'world:electronics/190'),
  ('obj:photodiode_array', 3, 'fact', 'fact', '', 'Фотодиодный массив преобразует свет в несколько электрических сигналов.', 'world:electronics/190'),
  ('obj:thermoelectric_generator', 3, 'fact', 'fact', '', 'Термоэлектрический генератор преобразует разность температур в электрическую энергию.', 'world:electronics/190'),
  ('obj:buck_converter', 3, 'fact', 'fact', '', 'Понижающий преобразователь уменьшает постоянное выходное напряжение.', 'world:electronics/190'),
  ('obj:boost_converter', 3, 'fact', 'fact', '', 'Повышающий преобразователь увеличивает постоянное выходное напряжение.', 'world:electronics/190'),
  ('obj:surge_protector', 3, 'fact', 'fact', '', 'Ограничитель перенапряжения уменьшает импульс напряжения в цепи.', 'world:electronics/190'),
  ('obj:emi_filter', 3, 'fact', 'fact', '', 'Электромагнитный фильтр ослабляет высокочастотные помехи.', 'world:electronics/190'),
  ('obj:spectrum_analyzer', 3, 'fact', 'fact', '', 'Анализатор спектра показывает распределение мощности сигнала по частотам.', 'world:electronics/190'),
  ('obj:battery_management_system', 3, 'fact', 'fact', '', 'Система управления аккумулятором отключает цепь при опасном режиме.', 'world:electronics/190');
