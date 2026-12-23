-- Электроника: справочные числа и продолжение истории области.
-- Метка строк — source = 'world:electronics/570'.

DELETE FROM rita_measure WHERE source = 'world:electronics/570';
DELETE FROM rita_history WHERE source LIKE 'world:electronics/570%';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:voltage', 'usb_logic_voltage', 'напряжение питания логического устройства', 33, 10, 'В', 'типичный предел питания части маломощных электронных устройств; паспорт изделия имеет приоритет', 'kb', 'world:electronics/570 — USB Implementers Forum, USB Power Delivery Specification'),
  ('obj:current_strength', 'usb_port_current', 'ток порта питания', 3, 1, 'А', 'ориентир тока мощного порта питания; фактический предел задаётся стандартом и устройством', 'kb', 'world:electronics/570 — USB Implementers Forum, USB Power Delivery Specification'),
  ('obj:resistance', 'thermistor_resistance', 'сопротивление терморезистора', 10, 1, 'кОм', 'распространённый номинал терморезистора при опорной температуре', 'kb', 'world:electronics/570 — IEC 60539-1 и каталоги терморезисторов'),
  ('obj:capacitance', 'decoupling_capacitance', 'ёмкость развязывающего конденсатора', 1, 10, 'мкФ', 'распространённый номинал для развязки питания; схема определяет требуемое значение', 'kb', 'world:electronics/570 — каталоги керамических конденсаторов'),
  ('obj:inductance', 'power_converter_inductance', 'индуктивность дросселя преобразователя', 10, 1, 'мкГн', 'ориентир для дросселя импульсного преобразователя; ток насыщения выбирается отдельно', 'kb', 'world:electronics/570 — справочники силовой электроники'),
  ('obj:frequency', 'switching_frequency', 'частота переключения преобразователя', 500, 1, 'кГц', 'распространённый порядок частоты импульсного преобразователя', 'kb', 'world:electronics/570 — каталоги контроллеров импульсных преобразователей'),
  ('obj:signal_amplitude', 'logic_signal_amplitude', 'амплитуда логического сигнала', 33, 10, 'В', 'типичный высокий уровень логического сигнала современной низковольтной схемы', 'kb', 'world:electronics/570 — JEDEC, стандарты интерфейсов низкого напряжения'),
  ('obj:electrical_power', 'usb_charging_power', 'мощность зарядки устройства', 20, 1, 'Вт', 'распространённый уровень мощности зарядки небольшого электронного устройства', 'kb', 'world:electronics/570 — USB Implementers Forum, USB Power Delivery Specification'),
  ('obj:temperature', 'soldering_tip_temperature', 'температура жала паяльника', 350, 1, '°C', 'распространённая рабочая температура при пайке электронных компонентов', 'kb', 'world:electronics/570 — IPC J-STD-001'),
  ('obj:measurement_range', 'multimeter_voltage_range', 'диапазон измерения напряжения мультиметра', 600, 1, 'В', 'типичный верхний предел категории измерений бытового цифрового мультиметра', 'kb', 'world:electronics/570 — IEC 61010-1 и руководства мультиметров'),
  ('obj:electric_charge', 'lithium_battery_charge', 'заряд аккумулятора переносной электроники', 5, 1, 'А·ч', 'ориентир ёмкости аккумулятора переносного электронного устройства', 'kb', 'world:electronics/570 — IEC 61960-3'),
  ('obj:energy_consumption', 'standby_device_energy', 'энергия устройства в режиме ожидания за сутки', 12, 10, 'кВт·ч', 'оценка при постоянной мощности около половины ватта в течение суток', 'kb', 'world:electronics/570 — расчёт по определению мощности и времени');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.electronics', 54, 2033, '2033', 'В 2033 году ожидается расширение применения энергоэффективных микроконтроллеров в автономных устройствах.', 'obj:microcontroller', 'world:electronics/570 — Encyclopaedia Britannica, обзор микроэлектроники'),
  ('dom:technology.electronics', 55, 2034, '2034', 'В 2034 году ожидается рост применения силовых полупроводниковых преобразователей в электрическом транспорте.', 'obj:power_converter', 'world:electronics/570 — International Energy Agency, обзор силовой электроники'),
  ('dom:technology.electronics', 56, 2035, '2035', 'В 2035 году ожидается распространение распределённых датчиков для промышленного управления.', 'obj:sensor', 'world:electronics/570 — Encyclopaedia Britannica, обзор промышленной автоматики'),
  ('dom:technology.electronics', 57, 2036, '2036', 'В 2036 году ожидается применение более плотных многослойных печатных плат в вычислительной технике.', 'obj:printed_circuit_board', 'world:electronics/570 — IPC, обзор развития печатных плат'),
  ('dom:technology.electronics', 58, 2037, '2037', 'В 2037 году ожидается развитие интегрированных радиочастотных модулей для беспроводных сетей.', 'obj:radio_transmitter', 'world:electronics/570 — Encyclopaedia Britannica, обзор радиотехники'),
  ('dom:technology.electronics', 59, 2038, '2038', 'В 2038 году ожидается дальнейшее объединение вычислительных и измерительных функций в электронных системах.', 'obj:microprocessor', 'world:electronics/570 — IEEE, обзор развития вычислительной электроники');
