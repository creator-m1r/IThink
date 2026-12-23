-- Электроника: новые компоненты, преобразователи и средства отладки.
-- Метка строк — source = 'world:electronics/160'.

DELETE FROM rita_concept WHERE source = 'world:electronics/160';
DELETE FROM rita_relation WHERE source = 'world:electronics/160';
DELETE FROM rita_essence WHERE source = 'world:electronics/160';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/160';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:electrolytic_capacitor', 'object', 'конденсатор', 'электролитический', '', 'm', 'kb', 'world:electronics/160', 'kb', NULL),
  ('obj:ceramic_capacitor', 'object', 'конденсатор', 'керамический', '', 'm', 'kb', 'world:electronics/160', 'kb', NULL),
  ('obj:mosfet', 'object', 'транзистор', 'МОП', '', 'm', 'kb', 'world:electronics/160', 'kb', NULL),
  ('obj:bipolar_transistor', 'object', 'транзистор', 'биполярный', '', 'm', 'kb', 'world:electronics/160', 'kb', NULL),
  ('obj:schottky_diode', 'object', 'диод', 'Шоттки', '', 'm', 'kb', 'world:electronics/160', 'kb', NULL),
  ('obj:zener_diode', 'object', 'диод', 'стабилитрон', '', 'm', 'kb', 'world:electronics/160', 'kb', NULL),
  ('obj:photovoltaic_cell', 'object', 'элемент', 'фотоэлектрический', '', 'm', 'kb', 'world:electronics/160', 'kb', NULL),
  ('obj:frequency_converter', 'object', 'преобразователь', 'частотный', '', 'm', 'kb', 'world:electronics/160', 'kb', NULL),
  ('obj:power_amplifier', 'object', 'усилитель', 'мощности', '', 'm', 'kb', 'world:electronics/160', 'kb', NULL),
  ('obj:logic_analyzer', 'object', 'анализатор', 'логический', '', 'm', 'kb', 'world:electronics/160', 'kb', NULL),
  ('obj:heat_sink_electronics', 'object', 'радиатор', 'электронный', '', 'm', 'kb', 'world:electronics/160', 'kb', NULL),
  ('obj:electromagnetic_shield', 'object', 'экран', 'электромагнитный', '', 'm', 'kb', 'world:electronics/160', 'kb', NULL),
  ('obj:rfid_reader', 'object', 'считыватель', 'радиочастотный', '', 'm', 'kb', 'world:electronics/160', 'kb', NULL),
  ('obj:wireless_router', 'object', 'маршрутизатор', 'беспроводной', '', 'm', 'kb', 'world:electronics/160', 'kb', NULL),
  ('obj:crystal_oscillator', 'object', 'генератор', 'кварцевый', '', 'm', 'kb', 'world:electronics/160', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electrolytic_capacitor', 'is_a', 'obj:capacitor', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:ceramic_capacitor', 'is_a', 'obj:capacitor', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:mosfet', 'is_a', 'obj:transistor', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:bipolar_transistor', 'is_a', 'obj:transistor', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:schottky_diode', 'is_a', 'obj:diode', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:zener_diode', 'is_a', 'obj:diode', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:photovoltaic_cell', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:frequency_converter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:power_amplifier', 'is_a', 'obj:amplifier', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:logic_analyzer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:heat_sink_electronics', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:electromagnetic_shield', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:rfid_reader', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:wireless_router', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:crystal_oscillator', 'is_a', 'obj:oscillator', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:logic_analyzer', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:rfid_reader', 'used_for', 'act:read', NULL, 1, 'kb', 'world:electronics/160', 'kb'),
  ('obj:wireless_router', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:electrolytic_capacitor', 1, 'essential', 'is_a', 'obj:capacitor', 'Электролитический конденсатор — конденсатор с электролитом между обкладками, имеющий большую ёмкость.', 'world:electronics/160'),
  ('obj:electrolytic_capacitor', 2, 'fact', 'fact', '', 'Электролитический конденсатор обычно имеет полярность подключения.', 'world:electronics/160'),
  ('obj:ceramic_capacitor', 1, 'essential', 'is_a', 'obj:capacitor', 'Керамический конденсатор — конденсатор с керамическим диэлектриком.', 'world:electronics/160'),
  ('obj:ceramic_capacitor', 2, 'fact', 'fact', '', 'Керамический конденсатор применяют для подавления высокочастотных помех.', 'world:electronics/160'),
  ('obj:mosfet', 1, 'essential', 'is_a', 'obj:transistor', 'МОП транзистор — полевой транзистор, у которого ток управляется электрическим полем затвора.', 'world:electronics/160'),
  ('obj:mosfet', 2, 'fact', 'fact', '', 'МОП-транзистор имеет затвор, изолированный от канала тонким слоем диэлектрика.', 'world:electronics/160'),
  ('obj:bipolar_transistor', 1, 'essential', 'is_a', 'obj:transistor', 'Биполярный транзистор — транзистор с двумя взаимодействующими носителями заряда.', 'world:electronics/160'),
  ('obj:bipolar_transistor', 2, 'fact', 'fact', '', 'Биполярный транзистор имеет эмиттер, базу и коллектор.', 'world:electronics/160'),
  ('obj:schottky_diode', 1, 'essential', 'is_a', 'obj:diode', 'Шоттки диод — диод с переходом между металлом и полупроводником.', 'world:electronics/160'),
  ('obj:schottky_diode', 2, 'fact', 'fact', '', 'Диод Шоттки обычно имеет меньшее прямое падение напряжения, чем обычный кремниевый диод.', 'world:electronics/160'),
  ('obj:zener_diode', 1, 'essential', 'is_a', 'obj:diode', 'Стабилитрон диод — диод, предназначенный для работы в режиме обратного пробоя и стабилизации напряжения.', 'world:electronics/160'),
  ('obj:zener_diode', 2, 'fact', 'fact', '', 'Стабилитрон подключают в обратном направлении для ограничения напряжения.', 'world:electronics/160'),
  ('obj:photovoltaic_cell', 1, 'essential', 'is_a', 'obj:device', 'Фотоэлектрический элемент — устройство, преобразующее энергию света в электрическую энергию.', 'world:electronics/160'),
  ('obj:photovoltaic_cell', 2, 'fact', 'fact', '', 'Фотоэлектрический элемент вырабатывает электрический ток при освещении.', 'world:electronics/160'),
  ('obj:frequency_converter', 1, 'essential', 'is_a', 'obj:device', 'Частотный преобразователь — устройство, изменяющее частоту электрического переменного тока.', 'world:electronics/160'),
  ('obj:frequency_converter', 2, 'fact', 'fact', '', 'Частотный преобразователь может изменять скорость вращения электродвигателя.', 'world:electronics/160'),
  ('obj:power_amplifier', 1, 'essential', 'is_a', 'obj:amplifier', 'Мощности усилитель — усилитель, предназначенный для передачи нагрузке значительной электрической мощности.', 'world:electronics/160'),
  ('obj:power_amplifier', 2, 'fact', 'fact', '', 'Усилитель мощности работает между источником сигнала и нагрузкой.', 'world:electronics/160'),
  ('obj:logic_analyzer', 1, 'essential', 'is_a', 'obj:device', 'Логический анализатор — прибор для записи и отображения цифровых сигналов во времени.', 'world:electronics/160'),
  ('obj:logic_analyzer', 2, 'fact', 'fact', '', 'Логический анализатор показывает последовательность логических состояний нескольких линий.', 'world:electronics/160'),
  ('obj:heat_sink_electronics', 1, 'essential', 'is_a', 'obj:part', 'Электронный радиатор — деталь, отводящая тепло от нагревающегося электронного компонента.', 'world:electronics/160'),
  ('obj:heat_sink_electronics', 2, 'fact', 'fact', '', 'Электронный радиатор увеличивает площадь теплообмена с окружающим воздухом.', 'world:electronics/160'),
  ('obj:electromagnetic_shield', 1, 'essential', 'is_a', 'obj:part', 'Электромагнитный экран — деталь, уменьшающая проникновение электромагнитного поля в защищаемую область.', 'world:electronics/160'),
  ('obj:electromagnetic_shield', 2, 'fact', 'fact', '', 'Электромагнитный экран изготавливают из проводящего материала.', 'world:electronics/160'),
  ('obj:rfid_reader', 1, 'essential', 'is_a', 'obj:device', 'Радиочастотный считыватель — устройство, получающее данные от радиочастотной метки.', 'world:electronics/160'),
  ('obj:rfid_reader', 2, 'fact', 'fact', '', 'Радиочастотный считыватель обменивается данными с меткой по радиоканалу.', 'world:electronics/160'),
  ('obj:wireless_router', 1, 'essential', 'is_a', 'obj:device', 'Беспроводной маршрутизатор — устройство, пересылающее пакеты между сетями и беспроводными узлами.', 'world:electronics/160'),
  ('obj:wireless_router', 2, 'fact', 'fact', '', 'Беспроводной маршрутизатор передаёт данные по радиоканалу Wi-Fi.', 'world:electronics/160'),
  ('obj:crystal_oscillator', 1, 'essential', 'is_a', 'obj:oscillator', 'Кварцевый генератор — генератор периодического сигнала, частота которого стабилизируется кварцевым резонатором.', 'world:electronics/160'),
  ('obj:crystal_oscillator', 2, 'fact', 'fact', '', 'Кварцевый генератор используют для задания тактовой частоты электронных устройств.', 'world:electronics/160');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:electrolytic_capacitor', 'world:electronics/160'),
  ('dom:technology.electronics', 'obj:ceramic_capacitor', 'world:electronics/160'),
  ('dom:technology.electronics', 'obj:mosfet', 'world:electronics/160'),
  ('dom:technology.electronics', 'obj:bipolar_transistor', 'world:electronics/160'),
  ('dom:technology.electronics', 'obj:schottky_diode', 'world:electronics/160'),
  ('dom:technology.electronics', 'obj:zener_diode', 'world:electronics/160'),
  ('dom:technology.electronics', 'obj:photovoltaic_cell', 'world:electronics/160'),
  ('dom:technology.electronics', 'obj:frequency_converter', 'world:electronics/160'),
  ('dom:technology.electronics', 'obj:power_amplifier', 'world:electronics/160'),
  ('dom:technology.electronics', 'obj:logic_analyzer', 'world:electronics/160'),
  ('dom:technology.electronics', 'obj:heat_sink_electronics', 'world:electronics/160'),
  ('dom:technology.electronics', 'obj:electromagnetic_shield', 'world:electronics/160'),
  ('dom:technology.electronics', 'obj:rfid_reader', 'world:electronics/160'),
  ('dom:technology.electronics', 'obj:wireless_router', 'world:electronics/160'),
  ('dom:technology.electronics', 'obj:crystal_oscillator', 'world:electronics/160');
