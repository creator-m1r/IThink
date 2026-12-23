-- Электроника: дополнительные значения и связи для узлов электроники.
-- Метка строк — source = 'world:electronics/480'.

DELETE FROM rita_relation WHERE source = 'world:electronics/480';
DELETE FROM rita_essence WHERE source = 'world:electronics/480';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:oled_display', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/480', 'kb'),
  ('obj:microled_display', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/480', 'kb'),
  ('obj:e_ink_display', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/480', 'kb'),
  ('obj:current_sensor', 'has_quality', 'obj:electric_current', NULL, 1, 'kb', 'world:electronics/480', 'kb'),
  ('obj:voltage_sensor', 'has_quality', 'obj:voltage', NULL, 1, 'kb', 'world:electronics/480', 'kb'),
  ('obj:gate_driver', 'can', 'act:control', NULL, 2, 'kb', 'world:electronics/480', 'kb'),
  ('obj:motor_driver', 'can', 'act:control', NULL, 2, 'kb', 'world:electronics/480', 'kb'),
  ('obj:battery_charger', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/480', 'kb'),
  ('obj:pulse_transformer', 'can', 'act:process', NULL, 1, 'kb', 'world:electronics/480', 'kb'),
  ('obj:rf_detector', 'can', 'act:measure', NULL, 2, 'kb', 'world:electronics/480', 'kb'),
  ('obj:power_module', 'has_part', 'obj:transistor', NULL, 1, 'kb', 'world:electronics/480', 'kb'),
  ('obj:machine_electronic_circuit', 'can', 'act:control', NULL, 1, 'kb', 'world:electronics/480', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:oled_display', 3, 'fact', 'fact', '', 'Органический светодиодный дисплей формирует изображение свечением собственных пикселей.', 'world:electronics/480'),
  ('obj:microled_display', 3, 'fact', 'fact', '', 'Микросветодиодный дисплей состоит из множества микросветодиодов.', 'world:electronics/480'),
  ('obj:e_ink_display', 3, 'fact', 'fact', '', 'Электроннобумажный дисплей отражает внешний свет для отображения изображения.', 'world:electronics/480'),
  ('obj:ccd_sensor', 3, 'fact', 'fact', '', 'ПЗС-датчик считывает накопленный заряд последовательным переносом.', 'world:electronics/480'),
  ('obj:current_sensor', 3, 'fact', 'fact', '', 'Токовый датчик выдаёт сигнал, связанный с силой тока.', 'world:electronics/480'),
  ('obj:voltage_sensor', 3, 'fact', 'fact', '', 'Датчик напряжения выдаёт сигнал, связанный с электрическим напряжением.', 'world:electronics/480'),
  ('obj:gate_driver', 3, 'fact', 'fact', '', 'Затворный драйвер согласует управляющий сигнал с ёмкостью затвора.', 'world:electronics/480'),
  ('obj:motor_driver', 3, 'fact', 'fact', '', 'Двигательный драйвер может изменять направление вращения двигателя.', 'world:electronics/480'),
  ('obj:battery_charger', 3, 'fact', 'fact', '', 'Зарядное устройство прекращает или изменяет заряд при достижении заданного условия.', 'world:electronics/480'),
  ('obj:pulse_transformer', 3, 'fact', 'fact', '', 'Импульсный трансформатор передаёт энергию магнитным полем сердечника.', 'world:electronics/480'),
  ('obj:rf_detector', 3, 'fact', 'fact', '', 'Радиочастотный детектор реагирует на сигнал заданного диапазона частот.', 'world:electronics/480'),
  ('obj:time_to_digital_converter', 3, 'fact', 'fact', '', 'Временной цифровой преобразователь кодирует измеренный интервал числом.', 'world:electronics/480'),
  ('obj:frequency_to_voltage_converter', 3, 'fact', 'fact', '', 'Частотно-напряженческий преобразователь увеличивает выходное напряжение при увеличении частоты входного сигнала.', 'world:electronics/480'),
  ('obj:power_module', 3, 'fact', 'fact', '', 'Силовой модуль содержит компоненты, рассчитанные на передачу электрической мощности.', 'world:electronics/480'),
  ('obj:inertial_measurement_unit', 3, 'fact', 'fact', '', 'Инерциальный измерительный модуль объединяет измерения ускорения и угловой скорости.', 'world:electronics/480'),
  ('obj:machine_electronic_circuit', 3, 'fact', 'fact', '', 'Электронная схема машины передаёт сигналы между источником питания, компонентами и исполнительными устройствами.', 'world:electronics/480');
