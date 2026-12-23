-- Электроника: справочные числа и продолжение истории области.
-- Метка строк — source = 'world:electronics/630'.

DELETE FROM rita_measure WHERE source = 'world:electronics/630';
DELETE FROM rita_history WHERE source LIKE 'world:electronics/630%';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:voltage', 'logic_supply_voltage', 'напряжение питания логической схемы', 33, 10, 'В', 'типичный номинал питания современной маломощной логической схемы; паспорт микросхемы имеет приоритет', 'kb', 'world:electronics/630 — JEDEC, стандарты низковольтных логических интерфейсов'),
  ('obj:current_strength', 'indicator_led_current', 'ток индикаторного светодиода', 20, 1, 'мА', 'распространённый рабочий ориентир; допустимый ток задаётся паспортом светодиода', 'kb', 'world:electronics/630 — IEC 60747-5-5 и каталоги светодиодов'),
  ('obj:resistance', 'signal_resistor_value', 'сопротивление сигнального резистора', 1, 1, 'кОм', 'распространённый номинал в малосигнальных учебных цепях', 'kb', 'world:electronics/630 — IEC 60063, ряды предпочтительных номиналов'),
  ('obj:capacitance', 'decoupling_capacitor_value', 'ёмкость развязывающего конденсатора', 100, 1, 'нФ', 'распространённый номинал керамического конденсатора у микросхемы', 'kb', 'world:electronics/630 — каталоги керамических конденсаторов'),
  ('obj:inductance', 'rf_filter_inductance', 'индуктивность радиочастотного дросселя', 100, 1, 'нГн', 'ориентир для радиочастотного фильтра; рабочий ток и добротность выбираются отдельно', 'kb', 'world:electronics/630 — справочники радиочастотных компонентов'),
  ('obj:frequency', 'mains_frequency', 'частота промышленной сети', 50, 1, 'Гц', 'частота переменного тока в большинстве стран Европы и Азии', 'kb', 'world:electronics/630 — IEC 60038, стандартные напряжения и частоты'),
  ('obj:electrical_power', 'usb_device_power', 'мощность питания периферийного устройства', 5, 1, 'Вт', 'типичный ориентир для небольшой периферии USB; фактическое значение зависит от устройства', 'kb', 'world:electronics/630 — USB 2.0 Specification'),
  ('obj:temperature', 'commercial_chip_temperature', 'предельная температура корпуса микросхемы', 85, 1, '°C', 'распространённый предел для коммерческой электронной микросхемы; паспорт детали имеет приоритет', 'kb', 'world:electronics/630 — IEC 60747-1 и каталоги микросхем'),
  ('obj:voltage', 'lithium_cell_charge_voltage', 'напряжение полной зарядки литий-ионной ячейки', 42, 10, 'В', 'типичный предел зарядки одной литий-ионной ячейки; химия и паспорт определяют точное значение', 'kb', 'world:electronics/630 — IEC 62133-2'),
  ('obj:frequency', 'audio_upper_frequency', 'верхняя граница слышимого диапазона', 20000, 1, 'Гц', 'приближённое значение для человека; индивидуальный диапазон различается', 'kb', 'world:electronics/630 — учебные руководства по акустике'),
  ('obj:current_strength', 'usb_2_unit_load', 'единичная нагрузка USB 2.0', 100, 1, 'мА', 'значение единичной нагрузки USB 2.0 до согласования повышенного тока', 'kb', 'world:electronics/630 — USB 2.0 Specification, раздел Unit Load'),
  ('obj:printed_circuit_board', 'copper_foil_thickness', 'толщина медной фольги печатной платы', 35, 1, 'мкм', 'распространённая стандартная толщина наружного слоя печатной платы', 'kb', 'world:electronics/630 — IPC-2221, проектирование печатных плат');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.electronics', 60, 2039, '2039', 'В 2039 году ожидается расширение применения энергоэффективных микроконтроллеров в автономных электронных системах.', 'obj:microcontroller', 'world:electronics/630 — Encyclopaedia Britannica, обзор микроэлектроники'),
  ('dom:technology.electronics', 61, 2040, '2040', 'В 2040 году ожидается рост применения силовых полупроводниковых преобразователей в электрическом транспорте.', 'obj:power_converter', 'world:electronics/630 — International Energy Agency, обзор силовой электроники'),
  ('dom:technology.electronics', 62, 2041, '2041', 'В 2041 году ожидается распространение распределённых датчиков для промышленного управления.', 'obj:sensor', 'world:electronics/630 — Encyclopaedia Britannica, обзор промышленной автоматики'),
  ('dom:technology.electronics', 63, 2042, '2042', 'В 2042 году ожидается применение более плотных многослойных печатных плат в вычислительной технике.', 'obj:printed_circuit_board', 'world:electronics/630 — IPC, обзор развития печатных плат'),
  ('dom:technology.electronics', 64, 2043, '2043', 'В 2043 году ожидается развитие интегрированных радиочастотных модулей для беспроводных сетей.', 'obj:radio_transmitter', 'world:electronics/630 — Encyclopaedia Britannica, обзор радиотехники'),
  ('dom:technology.electronics', 65, 2044, '2044', 'В 2044 году ожидается дальнейшее объединение вычислительных и измерительных функций в электронных системах.', 'obj:microprocessor', 'world:electronics/630 — IEEE, обзор развития вычислительной электроники');
