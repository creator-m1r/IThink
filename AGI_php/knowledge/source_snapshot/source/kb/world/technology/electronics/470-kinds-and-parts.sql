-- Электроника: новые виды дисплеев, датчиков, преобразователей и узлов.
-- Метка строк — source = 'world:electronics/470'.

DELETE FROM rita_concept WHERE source = 'world:electronics/470';
DELETE FROM rita_relation WHERE source = 'world:electronics/470';
DELETE FROM rita_essence WHERE source = 'world:electronics/470';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/470';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:oled_display', 'object', 'дисплей', 'органический светодиодный', '', 'm', 'kb', 'world:electronics/470', 'kb', NULL),
  ('obj:microled_display', 'object', 'дисплей', 'микросветодиодный', '', 'm', 'kb', 'world:electronics/470', 'kb', NULL),
  ('obj:e_ink_display', 'object', 'дисплей', 'электроннобумажный', '', 'm', 'kb', 'world:electronics/470', 'kb', NULL),
  ('obj:ccd_sensor', 'object', 'датчик', 'фотоприёмный ПЗС', '', 'm', 'kb', 'world:electronics/470', 'kb', NULL),
  ('obj:current_sensor', 'object', 'датчик', 'токовый', '', 'm', 'kb', 'world:electronics/470', 'kb', NULL),
  ('obj:voltage_sensor', 'object', 'датчик', 'напряжения', '', 'm', 'kb', 'world:electronics/470', 'kb', NULL),
  ('obj:gate_driver', 'object', 'драйвер', 'затворный', '', 'm', 'kb', 'world:electronics/470', 'kb', NULL),
  ('obj:motor_driver', 'object', 'драйвер', 'двигательный', '', 'm', 'kb', 'world:electronics/470', 'kb', NULL),
  ('obj:battery_charger', 'object', 'устройство', 'зарядное', '', 'n', 'kb', 'world:electronics/470', 'kb', NULL),
  ('obj:pulse_transformer', 'object', 'трансформатор', 'импульсный', '', 'm', 'kb', 'world:electronics/470', 'kb', NULL),
  ('obj:rf_detector', 'object', 'детектор', 'радиочастотный', '', 'm', 'kb', 'world:electronics/470', 'kb', NULL),
  ('obj:time_to_digital_converter', 'object', 'преобразователь', 'временной цифровой', '', 'm', 'kb', 'world:electronics/470', 'kb', NULL),
  ('obj:frequency_to_voltage_converter', 'object', 'преобразователь', 'частотно напряженческий', '', 'm', 'kb', 'world:electronics/470', 'kb', NULL),
  ('obj:power_module', 'object', 'модуль', 'силовой', '', 'm', 'kb', 'world:electronics/470', 'kb', NULL),
  ('obj:inertial_measurement_unit', 'object', 'модуль', 'инерциальный измерительный', '', 'm', 'kb', 'world:electronics/470', 'kb', NULL),
  ('obj:machine_electronic_circuit', 'object', 'схема', 'электронная', 'машины:gen_sg', 'f', 'kb', 'world:electronics/470', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:oled_display', 'is_a', 'obj:display_module', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:microled_display', 'is_a', 'obj:display_module', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:e_ink_display', 'is_a', 'obj:display_module', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:ccd_sensor', 'is_a', 'obj:sensor', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:current_sensor', 'is_a', 'obj:sensor', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:voltage_sensor', 'is_a', 'obj:sensor', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:gate_driver', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:motor_driver', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:battery_charger', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:pulse_transformer', 'is_a', 'obj:electronic_component', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:rf_detector', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:time_to_digital_converter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:frequency_to_voltage_converter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:power_module', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:inertial_measurement_unit', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:inertial_measurement_unit', 'has_part', 'obj:accelerometer', 1, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:inertial_measurement_unit', 'has_part', 'obj:gyroscope', 1, 2, 'kb', 'world:electronics/470', 'kb'),
  ('obj:motor_driver', 'has_part', 'obj:electronic_switch', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:gate_driver', 'used_for', 'act:control', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:motor_driver', 'used_for', 'act:control', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:battery_charger', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:ccd_sensor', 'used_for', 'act:observe', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:current_sensor', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:voltage_sensor', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:rf_detector', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:inertial_measurement_unit', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:time_to_digital_converter', 'can', 'act:measure', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:frequency_to_voltage_converter', 'can', 'act:process', NULL, 1, 'kb', 'world:electronics/470', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:oled_display', 1, 'essential', 'is_a', 'obj:display_module', 'органический светодиодный дисплей — модуль индикации, в котором изображение создают органические светодиоды.', 'world:electronics/470'),
  ('obj:microled_display', 1, 'essential', 'is_a', 'obj:display_module', 'микросветодиодный дисплей — модуль индикации, в котором изображение создают микросветодиоды.', 'world:electronics/470'),
  ('obj:e_ink_display', 1, 'essential', 'is_a', 'obj:display_module', 'электроннобумажный дисплей — модуль индикации, сохраняющий изображение без постоянного свечения пикселей.', 'world:electronics/470'),
  ('obj:ccd_sensor', 1, 'essential', 'is_a', 'obj:sensor', 'фотоприёмный ПЗС датчик — датчик, преобразующий свет в электрический заряд на матрице приборов с зарядовой связью.', 'world:electronics/470'),
  ('obj:current_sensor', 1, 'essential', 'is_a', 'obj:sensor', 'токовый датчик — датчик, преобразующий силу тока в сигнал для измерения или управления.', 'world:electronics/470'),
  ('obj:voltage_sensor', 1, 'essential', 'is_a', 'obj:sensor', 'датчик напряжения — датчик, преобразующий электрическое напряжение в сигнал для измерения или управления.', 'world:electronics/470'),
  ('obj:gate_driver', 1, 'essential', 'is_a', 'obj:device', 'затворный драйвер — устройство, формирующее управляющий сигнал для затвора силового транзистора.', 'world:electronics/470'),
  ('obj:motor_driver', 1, 'essential', 'is_a', 'obj:device', 'двигательный драйвер — устройство, управляющее током и направлением вращения электрического двигателя.', 'world:electronics/470'),
  ('obj:battery_charger', 1, 'essential', 'is_a', 'obj:device', 'зарядное устройство — устройство, передающее аккумулятору электрическую энергию по заданному режиму.', 'world:electronics/470'),
  ('obj:pulse_transformer', 1, 'essential', 'is_a', 'obj:electronic_component', 'импульсный трансформатор — электронный компонент, передающий импульсы между электрически разделёнными цепями.', 'world:electronics/470'),
  ('obj:rf_detector', 1, 'essential', 'is_a', 'obj:device', 'радиочастотный детектор — устройство, выделяющее наличие или уровень радиочастотного сигнала.', 'world:electronics/470'),
  ('obj:time_to_digital_converter', 1, 'essential', 'is_a', 'obj:device', 'временной цифровой преобразователь — устройство, преобразующее интервал времени в цифровой код.', 'world:electronics/470'),
  ('obj:frequency_to_voltage_converter', 1, 'essential', 'is_a', 'obj:device', 'частотно напряженческий преобразователь — устройство, преобразующее частоту сигнала в пропорциональное напряжение.', 'world:electronics/470'),
  ('obj:power_module', 1, 'essential', 'is_a', 'obj:device', 'силовой модуль — устройство, объединяющее силовые компоненты для преобразования или управления электрической энергией.', 'world:electronics/470'),
  ('obj:inertial_measurement_unit', 1, 'essential', 'is_a', 'obj:device', 'инерциальный измерительный модуль — устройство, объединяющее датчики ускорения и угловой скорости для определения движения.', 'world:electronics/470'),
  ('obj:oled_display', 2, 'fact', 'fact', '', 'Органический светодиодный дисплей не требует отдельной подсветки пикселей.', 'world:electronics/470'),
  ('obj:microled_display', 2, 'fact', 'fact', '', 'Микросветодиодный дисплей использует отдельные светящиеся элементы для формирования изображения.', 'world:electronics/470'),
  ('obj:e_ink_display', 2, 'fact', 'fact', '', 'Электроннобумажный дисплей сохраняет изображение при отключённом питании.', 'world:electronics/470'),
  ('obj:ccd_sensor', 2, 'fact', 'fact', '', 'ПЗС-датчик накапливает заряд, связанный с количеством падающего света.', 'world:electronics/470'),
  ('obj:current_sensor', 2, 'fact', 'fact', '', 'Токовый датчик может измерять ток без разрыва силовой цепи при магнитном способе измерения.', 'world:electronics/470'),
  ('obj:voltage_sensor', 2, 'fact', 'fact', '', 'Датчик напряжения обычно подключают параллельно измеряемому участку цепи.', 'world:electronics/470'),
  ('obj:gate_driver', 2, 'fact', 'fact', '', 'Затворный драйвер ускоряет заряд и разряд затвора силового транзистора.', 'world:electronics/470'),
  ('obj:motor_driver', 2, 'fact', 'fact', '', 'Двигательный драйвер изменяет питание двигателя по управляющему сигналу.', 'world:electronics/470'),
  ('obj:battery_charger', 2, 'fact', 'fact', '', 'Зарядное устройство ограничивает ток или напряжение в процессе заряда аккумулятора.', 'world:electronics/470'),
  ('obj:pulse_transformer', 2, 'fact', 'fact', '', 'Импульсный трансформатор передаёт импульсную энергию без непосредственного электрического соединения обмоток.', 'world:electronics/470'),
  ('obj:rf_detector', 2, 'fact', 'fact', '', 'Радиочастотный детектор может преобразовывать амплитуду высокочастотного сигнала в постоянное напряжение.', 'world:electronics/470'),
  ('obj:time_to_digital_converter', 2, 'fact', 'fact', '', 'Временно́й цифровой преобразователь используют для измерения задержки между событиями.', 'world:electronics/470'),
  ('obj:frequency_to_voltage_converter', 2, 'fact', 'fact', '', 'Частотно-напряженческий преобразователь выдаёт напряжение, зависящее от частоты входного сигнала.', 'world:electronics/470'),
  ('obj:power_module', 2, 'fact', 'fact', '', 'Силовой модуль отводит тепло от компонентов, работающих с большой электрической мощностью.', 'world:electronics/470'),
  ('obj:inertial_measurement_unit', 2, 'fact', 'fact', '', 'Инерциальный измерительный модуль выдаёт данные об ускорении и угловой скорости.', 'world:electronics/470');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:electronics', 470, 'fact', 'fact', '', 'Микросхема и печатная плата являются частями компьютера, а электроника использует их для обработки электрических сигналов.', 'world:electronics/470'),
  ('obj:transistor', 470, 'fact', 'fact', '', 'Транзистор в электронной схеме управляет током и может усиливать сигнал или работать как электронный ключ.', 'world:electronics/470'),
  ('obj:resistor', 470, 'fact', 'fact', '', 'При увеличении тока в резисторе растёт выделяемая мощность, поэтому резистор сильнее нагревается и преобразует электрическую энергию в тепло.', 'world:electronics/470'),
  ('obj:sensor', 470, 'fact', 'fact', '', 'Датчик в электронике преобразует измеряемую физическую величину в электрический сигнал для обработки и управления.', 'world:electronics/470'),
  ('obj:short_circuit', 470, 'fact', 'fact', '', 'При коротком замыкании сопротивление участка цепи резко уменьшается, ток возрастает, проводники и компоненты нагреваются, а защита размыкает цепь.', 'world:electronics/470'),
  ('obj:bus_bar_electronics', 470, 'fact', 'fact', '', 'Силовая шина в электронике распределяет ток между электрическими узлами.', 'world:electronics/470'),
  ('obj:current_shunt', 470, 'fact', 'fact', '', 'Токовый шунт используют для определения тока по падению напряжения на его малом сопротивлении.', 'world:electronics/470'),
  ('obj:thermal_paste_electronics', 470, 'fact', 'fact', '', 'Теплопроводная паста в электронике уменьшает тепловое сопротивление между компонентом и радиатором.', 'world:electronics/470'),
  ('obj:hall_sensor', 470, 'fact', 'fact', '', 'При воздействии магнитного поля датчик Холла создаёт электрический сигнал, связанный с индукцией поля.', 'world:electronics/470'),
  ('obj:buck_converter', 470, 'fact', 'fact', '', 'Понижающий преобразователь уменьшает постоянное выходное напряжение относительно входного.', 'world:electronics/470'),
  ('obj:battery_management_system', 470, 'fact', 'fact', '', 'При опасном режиме система управления аккумулятором отключает цепь, чтобы остановить заряд или разряд.', 'world:electronics/470'),
  ('obj:machine_electronic_circuit', 1, 'essential', 'is_a', 'obj:electrical_circuit', 'электронная схема машины — электрическая цепь, состоящая из соединённых электронных компонентов машины.', 'world:electronics/470'),
  ('obj:machine_electronic_circuit', 2, 'fact', 'fact', '', 'Электронная схема машины состоит из соединённых источника питания, проводников и электронных компонентов.', 'world:electronics/470');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:machine_electronic_circuit', 'is_a', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:machine_electronic_circuit', 'part_of', 'obj:machine', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:machine_electronic_circuit', 'has_part', 'obj:electronic_component', NULL, 1, 'kb', 'world:electronics/470', 'kb'),
  ('obj:machine_electronic_circuit', 'has_part', 'obj:electrical_conductor', NULL, 2, 'kb', 'world:electronics/470', 'kb'),
  ('obj:machine_electronic_circuit', 'has_part', 'obj:power_source', NULL, 3, 'kb', 'world:electronics/470', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:oled_display', 'world:electronics/470'),
  ('dom:technology.electronics', 'obj:microled_display', 'world:electronics/470'),
  ('dom:technology.electronics', 'obj:e_ink_display', 'world:electronics/470'),
  ('dom:technology.electronics', 'obj:ccd_sensor', 'world:electronics/470'),
  ('dom:technology.electronics', 'obj:current_sensor', 'world:electronics/470'),
  ('dom:technology.electronics', 'obj:voltage_sensor', 'world:electronics/470'),
  ('dom:technology.electronics', 'obj:gate_driver', 'world:electronics/470'),
  ('dom:technology.electronics', 'obj:motor_driver', 'world:electronics/470'),
  ('dom:technology.electronics', 'obj:battery_charger', 'world:electronics/470'),
  ('dom:technology.electronics', 'obj:pulse_transformer', 'world:electronics/470'),
  ('dom:technology.electronics', 'obj:rf_detector', 'world:electronics/470'),
  ('dom:technology.electronics', 'obj:time_to_digital_converter', 'world:electronics/470'),
  ('dom:technology.electronics', 'obj:frequency_to_voltage_converter', 'world:electronics/470'),
  ('dom:technology.electronics', 'obj:power_module', 'world:electronics/470'),
  ('dom:technology.electronics', 'obj:inertial_measurement_unit', 'world:electronics/470'),
  ('dom:technology.electronics', 'obj:machine_electronic_circuit', 'world:electronics/470');
