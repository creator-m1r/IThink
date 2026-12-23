-- Электроника: новые понятия области — материалы, приборы и узлы электронных схем.
-- Метка строк — source = 'world:electronics/60'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Проводник», «Полупроводники», «Электронная лампа», «Тиристор»;
-- учебник физики для основной школы, разделы «Электрический ток» и «Электрические цепи»; справочник по электронике.

DELETE FROM rita_concept WHERE source = 'world:electronics/60';
DELETE FROM rita_relation WHERE source = 'world:electronics/60';
DELETE FROM rita_essence WHERE source = 'world:electronics/60';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:electrical_conductor', 'object', 'проводник', 'электрический', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:electrical_insulator', 'object', 'изолятор', 'электрический', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:semiconductor', 'object', 'полупроводник', '', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:antenna', 'object', 'антенна', '', '', 'f', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:vacuum_tube', 'object', 'лампа', 'электронный', '', 'f', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:photodiode', 'object', 'диод', 'фоточувствительный', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:thermistor', 'object', 'резистор', 'термочувствительный', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:thyristor', 'object', 'тиристор', '', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:logic_gate', 'object', 'элемент', 'логический', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:microcontroller', 'object', 'микроконтроллер', '', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:signal_generator', 'object', 'генератор', 'сигнальный', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:connector', 'object', 'соединитель', '', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:electronic_switch', 'object', 'переключатель', 'электронный', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:filter_circuit', 'object', 'фильтр', 'электрический', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:rectifier', 'object', 'выпрямитель', '', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:inverter', 'object', 'инвертор', '', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:oscillator', 'object', 'генератор', 'автоколебательный', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL),
  ('obj:optocoupler', 'object', 'оптрон', '', '', 'm', 'kb', 'world:electronics/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electrical_conductor', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:electrical_insulator', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:semiconductor', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:antenna', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:vacuum_tube', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:photodiode', 'is_a', 'obj:diode', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:thermistor', 'is_a', 'obj:resistor', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:thyristor', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:logic_gate', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:microcontroller', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:signal_generator', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:connector', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:electronic_switch', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:filter_circuit', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:rectifier', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:inverter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:oscillator', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/60', 'kb'),
  ('obj:optocoupler', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:electrical_conductor', 1, 'essential', 'is_a', 'obj:material', 'электрический проводник — материал, который хорошо проводит электрический ток', 'world:electronics/60'),
  ('obj:electrical_conductor', 2, 'fact', 'fact', '', 'К электрическим проводникам относятся металлы, растворы и некоторые расплавы.', 'world:electronics/60'),
  ('obj:electrical_insulator', 1, 'essential', 'is_a', 'obj:material', 'электрический изолятор — материал, который сильно препятствует прохождению электрического тока', 'world:electronics/60'),
  ('obj:electrical_insulator', 2, 'fact', 'fact', '', 'К электрическим изоляторам относятся стекло, фарфор и многие пластмассы.', 'world:electronics/60'),
  ('obj:semiconductor', 1, 'essential', 'is_a', 'obj:material', 'полупроводник — материал, проводимость которого занимает промежуточное положение между проводником и изолятором', 'world:electronics/60'),
  ('obj:semiconductor', 2, 'fact', 'fact', '', 'Проводимость полупроводника зависит от температуры, освещения и примесей.', 'world:electronics/60'),
  ('obj:antenna', 1, 'essential', 'is_a', 'obj:device', 'антенна — устройство для излучения или приёма электромагнитных волн', 'world:electronics/60'),
  ('obj:antenna', 2, 'fact', 'fact', '', 'Антенна преобразует электрический сигнал в электромагнитную волну или волну в электрический сигнал.', 'world:electronics/60'),
  ('obj:vacuum_tube', 1, 'essential', 'is_a', 'obj:device', 'электронная лампа — прибор, в котором ток проходит в вакууме между электродами', 'world:electronics/60'),
  ('obj:vacuum_tube', 2, 'fact', 'fact', '', 'Электронные лампы были основными активными приборами радиоаппаратуры до широкого распространения транзисторов.', 'world:electronics/60'),
  ('obj:photodiode', 1, 'essential', 'is_a', 'obj:diode', 'фоточувствительный диод — диод, в котором свет изменяет электрический ток', 'world:electronics/60'),
  ('obj:photodiode', 2, 'fact', 'fact', '', 'Фоточувствительный диод применяют для обнаружения света.', 'world:electronics/60'),
  ('obj:thermistor', 1, 'essential', 'is_a', 'obj:resistor', 'термочувствительный резистор — резистор, сопротивление которого заметно меняется с температурой', 'world:electronics/60'),
  ('obj:thermistor', 2, 'fact', 'fact', '', 'Термочувствительный резистор используют для измерения и ограничения температуры.', 'world:electronics/60'),
  ('obj:thyristor', 1, 'essential', 'is_a', 'obj:device', 'тиристор — полупроводниковый прибор, который переключается управляющим сигналом и сохраняет открытое состояние до уменьшения тока', 'world:electronics/60'),
  ('obj:thyristor', 2, 'fact', 'fact', '', 'Тиристоры применяют для управления мощностью и выпрямления переменного тока.', 'world:electronics/60'),
  ('obj:logic_gate', 1, 'essential', 'is_a', 'obj:device', 'логический элемент — электронное устройство, выполняющее логическую операцию над входными сигналами', 'world:electronics/60'),
  ('obj:logic_gate', 2, 'fact', 'fact', '', 'Из логических элементов строят цифровые схемы обработки данных.', 'world:electronics/60'),
  ('obj:microcontroller', 1, 'essential', 'is_a', 'obj:device', 'микроконтроллер — микросхема с процессором, памятью и устройствами ввода-вывода для управления системой', 'world:electronics/60'),
  ('obj:microcontroller', 2, 'fact', 'fact', '', 'Микроконтроллер выполняет программу и управляет подключёнными электронными устройствами.', 'world:electronics/60'),
  ('obj:signal_generator', 1, 'essential', 'is_a', 'obj:device', 'сигнальный генератор — устройство, создающее электрические сигналы заданной формы и частоты', 'world:electronics/60'),
  ('obj:signal_generator', 2, 'fact', 'fact', '', 'Сигнальный генератор используют для проверки и настройки электронных схем.', 'world:electronics/60'),
  ('obj:connector', 1, 'essential', 'is_a', 'obj:part', 'соединитель — деталь для разъёмного электрического соединения проводов или электронных узлов', 'world:electronics/60'),
  ('obj:connector', 2, 'fact', 'fact', '', 'Соединитель позволяет разъединять и снова соединять электрическую цепь без пайки.', 'world:electronics/60'),
  ('obj:electronic_switch', 1, 'essential', 'is_a', 'obj:device', 'электронный переключатель — устройство, которое управляет прохождением тока без механического перемещения контактов', 'world:electronics/60'),
  ('obj:electronic_switch', 2, 'fact', 'fact', '', 'Транзистор и тиристор могут работать как электронные переключатели.', 'world:electronics/60'),
  ('obj:filter_circuit', 1, 'essential', 'is_a', 'obj:device', 'электрический фильтр — устройство, которое пропускает одни частоты сигнала и ослабляет другие', 'world:electronics/60'),
  ('obj:filter_circuit', 2, 'fact', 'fact', '', 'Фильтр в источнике питания уменьшает переменную составляющую напряжения.', 'world:electronics/60'),
  ('obj:rectifier', 1, 'essential', 'is_a', 'obj:device', 'выпрямитель — устройство, преобразующее переменный ток в ток одного направления', 'world:electronics/60'),
  ('obj:rectifier', 2, 'fact', 'fact', '', 'В простом выпрямителе часто используют один или несколько диодов.', 'world:electronics/60'),
  ('obj:inverter', 1, 'essential', 'is_a', 'obj:device', 'инвертор — устройство, преобразующее постоянный ток в переменный', 'world:electronics/60'),
  ('obj:inverter', 2, 'fact', 'fact', '', 'Инвертор применяют в источниках бесперебойного питания и автономных энергосистемах.', 'world:electronics/60'),
  ('obj:oscillator', 1, 'essential', 'is_a', 'obj:device', 'автоколебательный генератор — устройство, создающее периодический электрический сигнал без внешнего периодического воздействия', 'world:electronics/60'),
  ('obj:oscillator', 2, 'fact', 'fact', '', 'Автоколебательный генератор поддерживает колебания за счёт источника энергии и обратной связи.', 'world:electronics/60'),
  ('obj:optocoupler', 1, 'essential', 'is_a', 'obj:device', 'оптрон — прибор, передающий сигнал светом между электрически изолированными цепями', 'world:electronics/60'),
  ('obj:optocoupler', 2, 'fact', 'fact', '', 'Оптрон передаёт информацию без прямого электрического соединения между входом и выходом.', 'world:electronics/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:electrical_conductor', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:electrical_insulator', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:semiconductor', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:antenna', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:vacuum_tube', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:photodiode', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:thermistor', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:thyristor', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:logic_gate', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:microcontroller', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:signal_generator', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:connector', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:electronic_switch', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:filter_circuit', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:rectifier', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:inverter', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:oscillator', 'world:electronics/60'),
  ('dom:technology.electronics', 'obj:optocoupler', 'world:electronics/60');
