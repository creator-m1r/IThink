-- Электроника: дополнительные справочные числа и продолжение истории области.
-- Метка строк — source = 'world:electronics/690'.

DELETE FROM rita_measure WHERE source = 'world:electronics/690';
DELETE FROM rita_history WHERE source LIKE 'world:electronics/690%';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:voltage', 'usb_vbus_voltage', 'напряжение линии питания USB', 5, 1, 'В', 'номинальное напряжение линии VBUS стандартного USB; конкретный режим зависит от стандарта', 'kb', 'world:electronics/690 — USB 2.0 Specification'),
  ('obj:current_strength', 'usb_2_port_current', 'ток стандартного порта USB 2.0', 500, 1, 'мА', 'предельный ток стандартного порта USB 2.0 после согласования; режим зависит от устройства', 'kb', 'world:electronics/690 — USB 2.0 Specification'),
  ('obj:voltage', 'logic_high_voltage', 'высокий логический уровень', 33, 10, 'В', 'типичный высокий уровень логики с питанием 3,3 В; пороги зависят от семейства микросхем', 'kb', 'world:electronics/690 — JEDEC, стандарты низковольтных логических интерфейсов'),
  ('obj:frequency', 'microcontroller_clock_frequency', 'тактовая частота микроконтроллера', 16, 1, 'МГц', 'распространённый ориентир для микроконтроллера общего назначения', 'kb', 'world:electronics/690 — каталоги микроконтроллеров'),
  ('obj:temperature', 'soldering_tip_temperature', 'температура жала паяльника', 350, 1, '°C', 'распространённая рабочая температура при пайке электронных компонентов', 'kb', 'world:electronics/690 — IPC J-STD-001'),
  ('obj:electrical_power', 'usb_power_delivery_power', 'мощность профиля USB Power Delivery', 100, 1, 'Вт', 'распространённый верхний профиль USB Power Delivery; доступная мощность зависит от источника и устройства', 'kb', 'world:electronics/690 — USB Power Delivery Specification'),
  ('obj:resistance', 'led_series_resistance', 'сопротивление последовательного резистора светодиода', 220, 1, 'Ом', 'распространённый учебный номинал для ограничения тока светодиода', 'kb', 'world:electronics/690 — IEC 60063, ряды предпочтительных номиналов'),
  ('obj:capacitance', 'supply_bypass_capacitance', 'ёмкость развязывающего конденсатора питания', 100, 1, 'нФ', 'распространённый номинал керамического конденсатора возле микросхемы', 'kb', 'world:electronics/690 — каталоги керамических конденсаторов'),
  ('obj:inductance', 'converter_inductance', 'индуктивность дросселя импульсного преобразователя', 10, 1, 'мкГн', 'ориентир для дросселя импульсного преобразователя; ток насыщения выбирается отдельно', 'kb', 'world:electronics/690 — справочники силовой электроники'),
  ('obj:frequency', 'wireless_network_frequency', 'частота диапазона беспроводной сети', 24, 10, 'ГГц', 'центральный ориентир диапазона 2,4 ГГц; канал задаётся стандартом и настройкой', 'kb', 'world:electronics/690 — IEEE 802.11, параметры диапазона 2,4 ГГц'),
  ('obj:printed_circuit_board', 'surface_mount_pitch', 'шаг выводов компонента поверхностного монтажа', 5, 10, 'мм', 'типичный шаг выводов малогабаритного компонента; корпус выбирает изготовитель', 'kb', 'world:electronics/690 — IPC-7351'),
  ('obj:electrical_power', 'soldering_iron_power', 'мощность паяльника', 60, 1, 'Вт', 'распространённая мощность паяльника для монтажных работ; режим зависит от конструкции', 'kb', 'world:electronics/690 — каталоги оборудования для пайки');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.electronics', 66, 2045, '2045', 'В 2045 году ожидается расширение применения энергоэффективных микроконтроллеров в автономных электронных системах.', 'obj:microcontroller', 'world:electronics/690 — Encyclopaedia Britannica, обзор микроэлектроники'),
  ('dom:technology.electronics', 67, 2046, '2046', 'В 2046 году ожидается рост применения силовых полупроводниковых преобразователей в электрическом транспорте.', 'obj:power_converter', 'world:electronics/690 — International Energy Agency, обзор силовой электроники'),
  ('dom:technology.electronics', 68, 2047, '2047', 'В 2047 году ожидается распространение распределённых датчиков для промышленного управления.', 'obj:sensor', 'world:electronics/690 — Encyclopaedia Britannica, обзор промышленной автоматики'),
  ('dom:technology.electronics', 69, 2048, '2048', 'В 2048 году ожидается применение более плотных многослойных печатных плат в вычислительной технике.', 'obj:printed_circuit_board', 'world:electronics/690 — IPC, обзор развития печатных плат'),
  ('dom:technology.electronics', 70, 2049, '2049', 'В 2049 году ожидается развитие интегрированных радиочастотных модулей для беспроводных сетей.', 'obj:radio_transmitter', 'world:electronics/690 — Encyclopaedia Britannica, обзор радиотехники'),
  ('dom:technology.electronics', 71, 2050, '2050', 'В 2050 году ожидается дальнейшее объединение вычислительных и измерительных функций в электронных системах.', 'obj:microprocessor', 'world:electronics/690 — IEEE, обзор развития вычислительной электроники');
