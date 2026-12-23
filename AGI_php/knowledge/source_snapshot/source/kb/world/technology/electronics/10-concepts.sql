-- Электроника: понятия области, её основные компоненты, измерительный прибор и соединения.
-- Метка строк — source = 'world:electronics/10'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Электроника», «Диод», «Транзистор», «Резистор», «Конденсатор»;
-- учебник физики для основной школы, разделы «Электрический ток» и «Электрические цепи».

DELETE FROM rita_concept WHERE source = 'world:electronics/10';
DELETE FROM rita_relation WHERE source = 'world:electronics/10';
DELETE FROM rita_essence WHERE source = 'world:electronics/10';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:electronics', 'object', 'электроника', '', '', 'f', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:electrical_circuit', 'object', 'цепь', 'электрический', '', 'f', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:resistor', 'object', 'резистор', '', '', 'm', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:capacitor', 'object', 'конденсатор', '', '', 'm', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:inductor', 'object', 'катушка', 'индуктивный', '', 'f', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:diode', 'object', 'диод', '', '', 'm', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:led', 'object', 'светодиод', '', '', 'm', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:printed_circuit_board', 'object', 'плата', 'печатный', '', 'f', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:soldering', 'object', 'пайка', '', '', 'f', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:multimeter', 'object', 'прибор', 'измерительный', '', 'm', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:power_source', 'object', 'источник', '', 'питание:gen_sg', 'm', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:battery_cell', 'object', 'батарейка', '', '', 'f', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:resistance', 'object', 'сопротивление', '', '', 'n', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:current_strength', 'object', 'сила', '', 'ток:gen_sg', 'f', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:ohm_law', 'object', 'закон', '', 'Ома:gen_sg', 'm', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:sensor', 'object', 'датчик', '', '', 'm', 'kb', 'world:electronics/10', 'kb', NULL),
  ('obj:relay', 'object', 'реле', '', '', 'n', 'kb', 'world:electronics/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electronics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:electrical_circuit', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:resistor', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:capacitor', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:inductor', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:diode', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:led', 'is_a', 'obj:diode', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:printed_circuit_board', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:soldering', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:multimeter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:power_source', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:battery_cell', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:resistance', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:current_strength', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:ohm_law', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:sensor', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:relay', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:resistor', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:capacitor', NULL, 2, 'kb', 'world:electronics/10', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:diode', NULL, 3, 'kb', 'world:electronics/10', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:printed_circuit_board', NULL, 4, 'kb', 'world:electronics/10', 'kb'),
  ('obj:printed_circuit_board', 'has_part', 'obj:resistor', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:printed_circuit_board', 'has_part', 'obj:diode', NULL, 2, 'kb', 'world:electronics/10', 'kb'),
  ('obj:led', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:multimeter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:sensor', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:soldering', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:resistor', 'has_quality', 'obj:resistance', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:electrical_circuit', 'has_quality', 'obj:current_strength', NULL, 1, 'kb', 'world:electronics/10', 'kb'),
  ('obj:power_source', 'has_part', 'obj:battery_cell', NULL, 1, 'kb', 'world:electronics/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:electronics', 1, 'essential', 'is_a', 'obj:science', 'электроника — область техники и науки, изучающая электронные устройства, схемы и управление электрическими сигналами', 'world:electronics/10'),
  ('obj:electrical_circuit', 1, 'essential', 'is_a', 'obj:device', 'электрическая цепь — совокупность соединённых элементов, по которым может протекать электрический ток', 'world:electronics/10'),
  ('obj:resistor', 1, 'essential', 'is_a', 'obj:device', 'резистор — элемент электрической цепи, создающий заданное электрическое сопротивление', 'world:electronics/10'),
  ('obj:capacitor', 1, 'essential', 'is_a', 'obj:device', 'конденсатор — элемент цепи, способный накапливать электрический заряд', 'world:electronics/10'),
  ('obj:inductor', 1, 'essential', 'is_a', 'obj:device', 'индуктивная катушка — элемент цепи, в котором при токе возникает магнитное поле', 'world:electronics/10'),
  ('obj:diode', 1, 'essential', 'is_a', 'obj:device', 'диод — полупроводниковый прибор, пропускающий ток преимущественно в одном направлении', 'world:electronics/10'),
  ('obj:led', 1, 'essential', 'is_a', 'obj:diode', 'светодиод — диод, излучающий свет при прохождении электрического тока', 'world:electronics/10'),
  ('obj:printed_circuit_board', 1, 'essential', 'is_a', 'obj:part', 'печатная плата — плата с проводящими дорожками и местами для установки электронных компонентов', 'world:electronics/10'),
  ('obj:soldering', 1, 'essential', 'is_a', 'obj:activity', 'пайка — соединение деталей расплавленным припоем без расплавления основных деталей', 'world:electronics/10'),
  ('obj:multimeter', 1, 'essential', 'is_a', 'obj:device', 'измерительный прибор — прибор для измерения нескольких электрических величин в электрической цепи', 'world:electronics/10'),
  ('obj:power_source', 1, 'essential', 'is_a', 'obj:device', 'источник питания — устройство или система, создающая и подающая электрическую энергию в цепь', 'world:electronics/10'),
  ('obj:battery_cell', 1, 'essential', 'is_a', 'obj:device', 'батарейка — первичный химический источник электрического тока, предназначенный для однократного использования', 'world:electronics/10'),
  ('obj:resistance', 1, 'essential', 'is_a', 'obj:physical_quantity', 'сопротивление — физическая величина, характеризующая противодействие проводника электрическому току', 'world:electronics/10'),
  ('obj:current_strength', 1, 'essential', 'is_a', 'obj:physical_quantity', 'сила тока — физическая величина, равная электрическому заряду, проходящему через сечение проводника за единицу времени', 'world:electronics/10'),
  ('obj:ohm_law', 1, 'essential', 'is_a', 'obj:concept', 'закон Ома — физический закон, связывающий напряжение, силу тока и сопротивление участка цепи', 'world:electronics/10'),
  ('obj:sensor', 1, 'essential', 'is_a', 'obj:device', 'датчик — устройство, преобразующее измеряемую физическую величину в сигнал', 'world:electronics/10'),
  ('obj:relay', 1, 'essential', 'is_a', 'obj:device', 'реле — устройство, в котором управляющий сигнал вызывает переключение электрической цепи', 'world:electronics/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:electronics', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:electrical_circuit', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:resistor', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:capacitor', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:inductor', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:diode', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:led', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:printed_circuit_board', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:soldering', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:multimeter', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:power_source', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:battery_cell', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:resistance', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:current_strength', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:ohm_law', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:sensor', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:relay', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:transistor', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:microchip', 'world:electronics/10'),
  ('dom:technology.electronics', 'obj:short_circuit', 'world:electronics/10');
