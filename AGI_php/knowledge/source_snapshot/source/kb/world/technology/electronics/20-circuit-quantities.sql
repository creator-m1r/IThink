-- Электроника: дополнительные величины цепи, соединения и связи с уже созданными понятиями.
-- Метка строк — source = 'world:electronics/20'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник физики для основной школы, разделы «Электрический ток» и «Электрические цепи»;
-- Большая российская энциклопедия, статьи «Электрическая мощность», «Ёмкость электрическая», «Индуктивность».

DELETE FROM rita_concept WHERE source = 'world:electronics/20';
DELETE FROM rita_relation WHERE source = 'world:electronics/20';
DELETE FROM rita_essence WHERE source = 'world:electronics/20';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:electrical_power', 'object', 'мощность', 'электрический', '', 'f', 'kb', 'world:electronics/20', 'kb', NULL),
  ('obj:capacitance', 'object', 'ёмкость', 'электрический', '', 'f', 'kb', 'world:electronics/20', 'kb', NULL),
  ('obj:inductance', 'object', 'индуктивность', '', '', 'f', 'kb', 'world:electronics/20', 'kb', NULL),
  ('obj:impedance', 'object', 'сопротивление', 'полный', '', 'n', 'kb', 'world:electronics/20', 'kb', NULL),
  ('obj:conductance', 'object', 'проводимость', 'электрический', '', 'f', 'kb', 'world:electronics/20', 'kb', NULL),
  ('obj:voltage_drop', 'object', 'падение', '', 'напряжение:gen_sg', 'n', 'kb', 'world:electronics/20', 'kb', NULL),
  ('obj:electric_field_strength', 'object', 'напряжённость', 'электрический', 'поле:gen_sg', 'f', 'kb', 'world:electronics/20', 'kb', NULL),
  ('obj:magnetic_flux', 'object', 'поток', 'магнитный', '', 'm', 'kb', 'world:electronics/20', 'kb', NULL),
  ('obj:energy_consumption', 'object', 'энергопотребление', '', '', 'n', 'kb', 'world:electronics/20', 'kb', NULL),
  ('obj:phase_shift', 'object', 'сдвиг', 'фазовый', '', 'm', 'kb', 'world:electronics/20', 'kb', NULL),
  ('obj:series_connection', 'object', 'соединение', 'последовательный', '', 'n', 'kb', 'world:electronics/20', 'kb', NULL),
  ('obj:parallel_connection', 'object', 'соединение', 'параллельный', '', 'n', 'kb', 'world:electronics/20', 'kb', NULL),
  ('obj:signal_amplitude', 'object', 'амплитуда', '', 'сигнал:gen_sg', 'f', 'kb', 'world:electronics/20', 'kb', NULL),
  ('obj:time_constant', 'object', 'характеристика', 'временной', 'процесс:gen_sg', 'f', 'kb', 'world:electronics/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electrical_power', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:capacitance', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:inductance', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:impedance', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:conductance', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:voltage_drop', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:electric_field_strength', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:magnetic_flux', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:energy_consumption', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:phase_shift', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:signal_amplitude', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:time_constant', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:series_connection', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:parallel_connection', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:electrical_circuit', 'has_quality', 'obj:resistance', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:electrical_circuit', 'has_quality', 'obj:current_strength', NULL, 2, 'kb', 'world:electronics/20', 'kb'),
  ('obj:electrical_circuit', 'has_quality', 'obj:voltage', NULL, 3, 'kb', 'world:electronics/20', 'kb'),
  ('obj:electrical_circuit', 'has_quality', 'obj:electric_current', NULL, 4, 'kb', 'world:electronics/20', 'kb'),
  ('obj:electrical_circuit', 'has_quality', 'obj:electrical_power', NULL, 5, 'kb', 'world:electronics/20', 'kb'),
  ('obj:electrical_circuit', 'has_quality', 'obj:capacitance', NULL, 6, 'kb', 'world:electronics/20', 'kb'),
  ('obj:electrical_circuit', 'has_quality', 'obj:inductance', NULL, 7, 'kb', 'world:electronics/20', 'kb'),
  ('obj:electrical_circuit', 'has_quality', 'obj:impedance', NULL, 8, 'kb', 'world:electronics/20', 'kb'),
  ('obj:electrical_circuit', 'has_quality', 'obj:conductance', NULL, 9, 'kb', 'world:electronics/20', 'kb'),
  ('obj:electrical_circuit', 'has_quality', 'obj:voltage_drop', NULL, 10, 'kb', 'world:electronics/20', 'kb'),
  ('obj:electrical_circuit', 'has_quality', 'obj:signal_amplitude', NULL, 11, 'kb', 'world:electronics/20', 'kb'),
  ('obj:electrical_circuit', 'has_quality', 'obj:time_constant', NULL, 12, 'kb', 'world:electronics/20', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:series_connection', NULL, 1, 'kb', 'world:electronics/20', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:parallel_connection', NULL, 2, 'kb', 'world:electronics/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:electrical_power', 1, 'essential', 'is_a', 'obj:physical_quantity', 'электрическая мощность — физическая величина, равная скорости передачи или преобразования электрической энергии', 'world:electronics/20'),
  ('obj:capacitance', 1, 'essential', 'is_a', 'obj:physical_quantity', 'электрическая ёмкость — физическая величина, характеризующая способность проводника или системы проводников накапливать электрический заряд', 'world:electronics/20'),
  ('obj:inductance', 1, 'essential', 'is_a', 'obj:physical_quantity', 'индуктивность — физическая величина, характеризующая способность электрической цепи создавать магнитный поток при прохождении тока', 'world:electronics/20'),
  ('obj:impedance', 1, 'essential', 'is_a', 'obj:physical_quantity', 'полное сопротивление — физическая величина, характеризующая сопротивление цепи переменному току', 'world:electronics/20'),
  ('obj:conductance', 1, 'essential', 'is_a', 'obj:physical_quantity', 'электрическая проводимость — физическая величина, обратная электрическому сопротивлению', 'world:electronics/20'),
  ('obj:voltage_drop', 1, 'essential', 'is_a', 'obj:physical_quantity', 'падение напряжения — разность потенциалов между двумя точками участка электрической цепи', 'world:electronics/20'),
  ('obj:electric_field_strength', 1, 'essential', 'is_a', 'obj:physical_quantity', 'электрическая напряжённость поля — физическая величина, равная отношению силы поля к заряду пробного тела', 'world:electronics/20'),
  ('obj:magnetic_flux', 1, 'essential', 'is_a', 'obj:physical_quantity', 'магнитный поток — физическая величина, характеризующая поток магнитного поля через заданную поверхность', 'world:electronics/20'),
  ('obj:energy_consumption', 1, 'essential', 'is_a', 'obj:physical_quantity', 'энергопотребление — количество электрической энергии, израсходованной устройством за заданный промежуток времени', 'world:electronics/20'),
  ('obj:phase_shift', 1, 'essential', 'is_a', 'obj:physical_quantity', 'фазовый сдвиг — разность фаз периодических сигналов или величин', 'world:electronics/20'),
  ('obj:signal_amplitude', 1, 'essential', 'is_a', 'obj:physical_quantity', 'амплитуда сигнала — наибольшее по модулю отклонение значения сигнала от его среднего уровня', 'world:electronics/20'),
  ('obj:time_constant', 1, 'essential', 'is_a', 'obj:physical_quantity', 'временная характеристика процесса — характеристика скорости переходного процесса в электрической цепи', 'world:electronics/20'),
  ('obj:series_connection', 1, 'essential', 'is_a', 'obj:notion', 'последовательное соединение — соединение элементов цепи, при котором через них проходит один и тот же ток', 'world:electronics/20'),
  ('obj:parallel_connection', 1, 'essential', 'is_a', 'obj:notion', 'параллельное соединение — соединение элементов цепи, при котором к ним приложено одно и то же напряжение', 'world:electronics/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:electrical_power', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:capacitance', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:inductance', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:impedance', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:conductance', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:voltage_drop', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:electric_field_strength', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:magnetic_flux', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:energy_consumption', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:phase_shift', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:signal_amplitude', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:time_constant', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:series_connection', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:parallel_connection', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:voltage', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:electric_current', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:electric_charge', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:frequency', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:transistor', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:microchip', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:short_circuit', 'world:electronics/20'),
  ('dom:technology.electronics', 'obj:battery', 'world:electronics/20');
