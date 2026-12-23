-- Электроника: новые базовые понятия о питании, сигналах и качестве передачи.
-- Метка строк — source = 'world:electronics/110'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Электроника», «Радиотехника», «Электрическая цепь»;
-- учебник физики для основной школы, разделы «Электрический ток» и «Электромагнитные колебания»; справочник по электронике.

DELETE FROM rita_concept WHERE source = 'world:electronics/110';
DELETE FROM rita_relation WHERE source = 'world:electronics/110';
DELETE FROM rita_essence WHERE source = 'world:electronics/110';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:voltage_divider', 'object', 'делитель', '', 'напряжение:gen_sg', 'm', 'kb', 'world:electronics/110', 'kb', NULL),
  ('obj:current_source', 'object', 'источник', '', 'ток:gen_sg', 'm', 'kb', 'world:electronics/110', 'kb', NULL),
  ('obj:voltage_source', 'object', 'источник', '', 'напряжение:gen_sg', 'm', 'kb', 'world:electronics/110', 'kb', NULL),
  ('obj:reactive_resistance', 'object', 'сопротивление', 'реактивный', '', 'n', 'kb', 'world:electronics/110', 'kb', NULL),
  ('obj:power_factor', 'object', 'коэффициент', '', 'мощность:gen_sg', 'm', 'kb', 'world:electronics/110', 'kb', NULL),
  ('obj:bandwidth', 'object', 'полоса', '', 'пропускание:gen_sg', 'f', 'kb', 'world:electronics/110', 'kb', NULL),
  ('obj:demodulation', 'object', 'демодуляция', '', '', 'f', 'kb', 'world:electronics/110', 'kb', NULL),
  ('obj:carrier_signal', 'object', 'сигнал', 'несущий', '', 'm', 'kb', 'world:electronics/110', 'kb', NULL),
  ('obj:electronic_noise', 'object', 'шум', 'электронный', '', 'm', 'kb', 'world:electronics/110', 'kb', NULL),
  ('obj:signal_to_noise_ratio', 'object', 'отношение', '', 'сигнал:gen_sg шум:gen_sg', 'n', 'kb', 'world:electronics/110', 'kb', NULL),
  ('obj:feedback_loop', 'object', 'контур', 'обратный', '', 'm', 'kb', 'world:electronics/110', 'kb', NULL),
  ('obj:electromagnetic_compatibility', 'object', 'совместимость', 'электромагнитный', '', 'f', 'kb', 'world:electronics/110', 'kb', NULL),
  ('obj:electronic_component', 'object', 'компонент', 'электронный', '', 'm', 'kb', 'world:electronics/110', 'kb', NULL),
  ('obj:radio_transmitter', 'object', 'передатчик', 'радио', '', 'm', 'kb', 'world:electronics/110', 'kb', NULL),
  ('obj:frequency_band', 'object', 'полоса', '', 'частота:gen_pl', 'f', 'kb', 'world:electronics/110', 'kb', NULL),
  ('obj:electrical_terminal', 'object', 'клемма', 'электрический', '', 'f', 'kb', 'world:electronics/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:voltage_divider', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:current_source', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:voltage_source', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:reactive_resistance', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:power_factor', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:bandwidth', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:demodulation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:carrier_signal', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:electronic_noise', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:signal_to_noise_ratio', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:feedback_loop', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:electromagnetic_compatibility', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:electronic_component', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:radio_transmitter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:frequency_band', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:electrical_terminal', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:voltage_divider', 'has_part', 'obj:resistor', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:radio_transmitter', 'has_part', 'obj:antenna', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:electronic_component', NULL, 11, 'kb', 'world:electronics/110', 'kb'),
  ('obj:electronic_component', 'part_of', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:voltage_source', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:current_source', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/110', 'kb'),
  ('obj:radio_transmitter', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:voltage_divider', 1, 'essential', 'is_a', 'obj:device', 'делитель напряжения — устройство, распределяющее напряжение между соединёнными участками цепи', 'world:electronics/110'),
  ('obj:current_source', 1, 'essential', 'is_a', 'obj:device', 'источник тока — устройство, поддерживающее заданную силу тока в электрической цепи', 'world:electronics/110'),
  ('obj:voltage_source', 1, 'essential', 'is_a', 'obj:device', 'источник напряжения — устройство, создающее разность потенциалов между выводами цепи', 'world:electronics/110'),
  ('obj:reactive_resistance', 1, 'essential', 'is_a', 'obj:physical_quantity', 'реактивное сопротивление — физическая величина, описывающая сопротивление индуктивности или ёмкости переменному току', 'world:electronics/110'),
  ('obj:power_factor', 1, 'essential', 'is_a', 'obj:physical_quantity', 'коэффициент мощности — физическая величина, показывающая долю полезной активной мощности в полной мощности переменного тока', 'world:electronics/110'),
  ('obj:bandwidth', 1, 'essential', 'is_a', 'obj:physical_quantity', 'полоса пропускания — диапазон частот, который устройство или канал передаёт с заданным ослаблением', 'world:electronics/110'),
  ('obj:demodulation', 1, 'essential', 'is_a', 'obj:activity', 'демодуляция — действие по извлечению информационного сигнала из модулированного колебания', 'world:electronics/110'),
  ('obj:carrier_signal', 1, 'essential', 'is_a', 'obj:device', 'несущий сигнал — электрическое колебание, параметр которого изменяют для передачи информации', 'world:electronics/110'),
  ('obj:electronic_noise', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'электронный шум — случайные нежелательные изменения электрического сигнала', 'world:electronics/110'),
  ('obj:signal_to_noise_ratio', 1, 'essential', 'is_a', 'obj:physical_quantity', 'отношение сигнал — шум — физическая величина, сравнивающая уровень полезного сигнала с уровнем шума', 'world:electronics/110'),
  ('obj:feedback_loop', 1, 'essential', 'is_a', 'obj:notion', 'обратный контур — путь передачи части выходного сигнала обратно на вход системы', 'world:electronics/110'),
  ('obj:electromagnetic_compatibility', 1, 'essential', 'is_a', 'obj:notion', 'электромагнитная совместимость — способность устройств работать рядом, не создавая недопустимых помех друг другу', 'world:electronics/110'),
  ('obj:electronic_component', 1, 'essential', 'is_a', 'obj:part', 'электронный компонент — деталь, выполняющая определённую функцию в электронной схеме', 'world:electronics/110'),
  ('obj:radio_transmitter', 1, 'essential', 'is_a', 'obj:device', 'радиопередатчик — устройство, создающее и излучающее радиосигнал для передачи информации', 'world:electronics/110'),
  ('obj:frequency_band', 1, 'essential', 'is_a', 'obj:physical_quantity', 'полоса частот — непрерывный диапазон частот между нижней и верхней границами', 'world:electronics/110'),
  ('obj:electrical_terminal', 1, 'essential', 'is_a', 'obj:part', 'электрическая клемма — деталь для присоединения проводника к электрической цепи', 'world:electronics/110');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:voltage_divider', 'world:electronics/110'),
  ('dom:technology.electronics', 'obj:current_source', 'world:electronics/110'),
  ('dom:technology.electronics', 'obj:voltage_source', 'world:electronics/110'),
  ('dom:technology.electronics', 'obj:reactive_resistance', 'world:electronics/110'),
  ('dom:technology.electronics', 'obj:power_factor', 'world:electronics/110'),
  ('dom:technology.electronics', 'obj:bandwidth', 'world:electronics/110'),
  ('dom:technology.electronics', 'obj:demodulation', 'world:electronics/110'),
  ('dom:technology.electronics', 'obj:carrier_signal', 'world:electronics/110'),
  ('dom:technology.electronics', 'obj:electronic_noise', 'world:electronics/110'),
  ('dom:technology.electronics', 'obj:signal_to_noise_ratio', 'world:electronics/110'),
  ('dom:technology.electronics', 'obj:feedback_loop', 'world:electronics/110'),
  ('dom:technology.electronics', 'obj:electromagnetic_compatibility', 'world:electronics/110'),
  ('dom:technology.electronics', 'obj:electronic_component', 'world:electronics/110'),
  ('dom:technology.electronics', 'obj:radio_transmitter', 'world:electronics/110'),
  ('dom:technology.electronics', 'obj:frequency_band', 'world:electronics/110'),
  ('dom:technology.electronics', 'obj:electrical_terminal', 'world:electronics/110');
