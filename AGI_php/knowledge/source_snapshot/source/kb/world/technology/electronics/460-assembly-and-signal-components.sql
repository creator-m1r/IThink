-- Электроника: монтажные детали, силовые компоненты и измерительные узлы.
-- Метка строк — source = 'world:electronics/460'.

DELETE FROM rita_concept WHERE source = 'world:electronics/460';
DELETE FROM rita_relation WHERE source = 'world:electronics/460';
DELETE FROM rita_essence WHERE source = 'world:electronics/460';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/460';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:reflow_oven', 'object', 'печь', 'конвекционная', '', 'f', 'kb', 'world:electronics/460', 'kb', NULL),
  ('obj:via', 'object', 'отверстие', 'переходное', '', 'n', 'kb', 'world:electronics/460', 'kb', NULL),
  ('obj:solder_mask', 'object', 'маска', 'паяльный', '', 'f', 'kb', 'world:electronics/460', 'kb', NULL),
  ('obj:pcb_substrate', 'object', 'основание', 'печатный', 'платы:gen_sg', 'n', 'kb', 'world:electronics/460', 'kb', NULL),
  ('obj:pin_header', 'object', 'разъём', 'штыревой', '', 'm', 'kb', 'world:electronics/460', 'kb', NULL),
  ('obj:ribbon_cable', 'object', 'кабель', 'ленточный', '', 'm', 'kb', 'world:electronics/460', 'kb', NULL),
  ('obj:shielded_cable', 'object', 'кабель', 'экранированный', '', 'm', 'kb', 'world:electronics/460', 'kb', NULL),
  ('obj:load_resistor', 'object', 'резистор', 'нагрузочный', '', 'm', 'kb', 'world:electronics/460', 'kb', NULL),
  ('obj:tantalum_capacitor', 'object', 'конденсатор', 'танталовый', '', 'm', 'kb', 'world:electronics/460', 'kb', NULL),
  ('obj:film_capacitor', 'object', 'конденсатор', 'плёночный', '', 'm', 'kb', 'world:electronics/460', 'kb', NULL),
  ('obj:jfet', 'object', 'транзистор', 'полевой', 'затвором:ins_sg', 'm', 'kb', 'world:electronics/460', 'kb', NULL),
  ('obj:igbt', 'object', 'транзистор', 'биполярный изолированный', 'затвором:ins_sg', 'm', 'kb', 'world:electronics/460', 'kb', NULL),
  ('obj:darlington_transistor', 'object', 'транзистор', 'составной', '', 'm', 'kb', 'world:electronics/460', 'kb', NULL),
  ('obj:solid_state_relay', 'object', 'реле', 'твердотельный', '', 'n', 'kb', 'world:electronics/460', 'kb', NULL),
  ('obj:digital_isolator', 'object', 'изолятор', 'цифровой', '', 'm', 'kb', 'world:electronics/460', 'kb', NULL),
  ('obj:instrumentation_amplifier', 'object', 'усилитель', 'измерительный', '', 'm', 'kb', 'world:electronics/460', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:reflow_oven', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:via', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:solder_mask', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:pcb_substrate', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:pin_header', 'is_a', 'obj:connector', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:ribbon_cable', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:shielded_cable', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:load_resistor', 'is_a', 'obj:resistor', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:tantalum_capacitor', 'is_a', 'obj:capacitor', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:film_capacitor', 'is_a', 'obj:capacitor', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:jfet', 'is_a', 'obj:transistor', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:igbt', 'is_a', 'obj:transistor', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:darlington_transistor', 'is_a', 'obj:transistor', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:solid_state_relay', 'is_a', 'obj:relay', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:digital_isolator', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:instrumentation_amplifier', 'is_a', 'obj:amplifier', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:reflow_oven', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:pin_header', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:load_resistor', 'used_for', 'act:test', NULL, 1, 'kb', 'world:electronics/460', 'kb'),
  ('obj:instrumentation_amplifier', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/460', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:reflow_oven', 1, 'essential', 'is_a', 'obj:device', 'конвекционная печь — устройство, нагревающее собранную плату для оплавления припоя.', 'world:electronics/460'),
  ('obj:via', 1, 'essential', 'is_a', 'obj:part', 'переходное отверстие — отверстие в печатной плате с проводящим покрытием для соединения слоёв.', 'world:electronics/460'),
  ('obj:solder_mask', 1, 'essential', 'is_a', 'obj:part', 'паяльная маска — защитный слой печатной платы, закрывающий участки от припоя.', 'world:electronics/460'),
  ('obj:pcb_substrate', 1, 'essential', 'is_a', 'obj:part', 'основание печатной платы — изолирующая плита, на которой размещают проводящие слои и детали.', 'world:electronics/460'),
  ('obj:pin_header', 1, 'essential', 'is_a', 'obj:connector', 'штыревой разъём — соединитель с рядом металлических штырей для электрического контакта.', 'world:electronics/460'),
  ('obj:ribbon_cable', 1, 'essential', 'is_a', 'obj:part', 'ленточный кабель — кабель с параллельно уложенными изолированными проводниками.', 'world:electronics/460'),
  ('obj:shielded_cable', 1, 'essential', 'is_a', 'obj:part', 'экранированный кабель — кабель с проводящим экраном, уменьшающим внешние помехи.', 'world:electronics/460'),
  ('obj:load_resistor', 1, 'essential', 'is_a', 'obj:resistor', 'нагрузочный резистор — резистор, имитирующий электрическую нагрузку или рассеивающий заданную мощность.', 'world:electronics/460'),
  ('obj:tantalum_capacitor', 1, 'essential', 'is_a', 'obj:capacitor', 'танталовый конденсатор — конденсатор с танталовым электродом и диэлектриком оксида.', 'world:electronics/460'),
  ('obj:film_capacitor', 1, 'essential', 'is_a', 'obj:capacitor', 'плёночный конденсатор — конденсатор с полимерной диэлектрической плёнкой.', 'world:electronics/460'),
  ('obj:jfet', 1, 'essential', 'is_a', 'obj:transistor', 'полевой транзистор с управляющим переходом — транзистор, у которого ток канала управляется обратным смещением перехода.', 'world:electronics/460'),
  ('obj:igbt', 1, 'essential', 'is_a', 'obj:transistor', 'биполярный транзистор с изолированным затвором — силовой транзистор, объединяющий управление полевого транзистора и проводимость биполярного.', 'world:electronics/460'),
  ('obj:darlington_transistor', 1, 'essential', 'is_a', 'obj:transistor', 'составной транзистор — пара соединённых транзисторов, работающая как один прибор с большим усилением тока.', 'world:electronics/460'),
  ('obj:solid_state_relay', 1, 'essential', 'is_a', 'obj:relay', 'твердотельное реле — реле, переключающее электрическую цепь полупроводниковыми приборами без механических контактов.', 'world:electronics/460'),
  ('obj:digital_isolator', 1, 'essential', 'is_a', 'obj:device', 'цифровой изолятор — устройство, передающее цифровой сигнал между электрически разделёнными цепями.', 'world:electronics/460'),
  ('obj:instrumentation_amplifier', 1, 'essential', 'is_a', 'obj:amplifier', 'измерительный усилитель — усилитель для точного усиления разности входных напряжений при подавлении синфазного сигнала.', 'world:electronics/460'),
  ('obj:reflow_oven', 2, 'fact', 'fact', '', 'Конвекционная печь нагревает плату по заданному температурному профилю.', 'world:electronics/460'),
  ('obj:via', 2, 'fact', 'fact', '', 'Переходное отверстие может соединять проводники на разных слоях платы.', 'world:electronics/460'),
  ('obj:solder_mask', 2, 'fact', 'fact', '', 'Паяльная маска оставляет открытыми контактные площадки.', 'world:electronics/460'),
  ('obj:pcb_substrate', 2, 'fact', 'fact', '', 'Основание печатной платы отделяет проводящие слои электрически.', 'world:electronics/460'),
  ('obj:pin_header', 2, 'fact', 'fact', '', 'Штыревой разъём соединяется с ответной частью через пружинящие или гнездовые контакты.', 'world:electronics/460'),
  ('obj:ribbon_cable', 2, 'fact', 'fact', '', 'Ленточный кабель упрощает одновременное соединение нескольких линий.', 'world:electronics/460'),
  ('obj:shielded_cable', 2, 'fact', 'fact', '', 'Экран кабеля обычно соединяют с общим проводом для отвода помех.', 'world:electronics/460'),
  ('obj:load_resistor', 2, 'fact', 'fact', '', 'Нагрузочный резистор преобразует электрическую энергию в тепло.', 'world:electronics/460'),
  ('obj:tantalum_capacitor', 2, 'fact', 'fact', '', 'Танталовый конденсатор обычно требует соблюдения полярности подключения.', 'world:electronics/460'),
  ('obj:film_capacitor', 2, 'fact', 'fact', '', 'Плёночный конденсатор применяют в цепях фильтрации и связи.', 'world:electronics/460'),
  ('obj:jfet', 2, 'fact', 'fact', '', 'Полевой транзистор с управляющим переходом имеет затвор, канал и два вывода канала.', 'world:electronics/460'),
  ('obj:igbt', 2, 'fact', 'fact', '', 'Биполярный транзистор с изолированным затвором применяют для переключения больших токов и напряжений.', 'world:electronics/460'),
  ('obj:darlington_transistor', 2, 'fact', 'fact', '', 'Составной транзистор имеет коэффициент усиления тока, близкий к произведению коэффициентов двух транзисторов.', 'world:electronics/460'),
  ('obj:solid_state_relay', 2, 'fact', 'fact', '', 'Твердотельное реле не имеет изнашивающихся механических контактов.', 'world:electronics/460'),
  ('obj:digital_isolator', 2, 'fact', 'fact', '', 'Цифровой изолятор передаёт данные через ёмкостную, магнитную или оптическую связь.', 'world:electronics/460'),
  ('obj:instrumentation_amplifier', 2, 'fact', 'fact', '', 'Измерительный усилитель используют для обработки слабого сигнала датчика.', 'world:electronics/460');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:reflow_oven', 'world:electronics/460'),
  ('dom:technology.electronics', 'obj:via', 'world:electronics/460'),
  ('dom:technology.electronics', 'obj:solder_mask', 'world:electronics/460'),
  ('dom:technology.electronics', 'obj:pcb_substrate', 'world:electronics/460'),
  ('dom:technology.electronics', 'obj:pin_header', 'world:electronics/460'),
  ('dom:technology.electronics', 'obj:ribbon_cable', 'world:electronics/460'),
  ('dom:technology.electronics', 'obj:shielded_cable', 'world:electronics/460'),
  ('dom:technology.electronics', 'obj:load_resistor', 'world:electronics/460'),
  ('dom:technology.electronics', 'obj:tantalum_capacitor', 'world:electronics/460'),
  ('dom:technology.electronics', 'obj:film_capacitor', 'world:electronics/460'),
  ('dom:technology.electronics', 'obj:jfet', 'world:electronics/460'),
  ('dom:technology.electronics', 'obj:igbt', 'world:electronics/460'),
  ('dom:technology.electronics', 'obj:darlington_transistor', 'world:electronics/460'),
  ('dom:technology.electronics', 'obj:solid_state_relay', 'world:electronics/460'),
  ('dom:technology.electronics', 'obj:digital_isolator', 'world:electronics/460'),
  ('dom:technology.electronics', 'obj:instrumentation_amplifier', 'world:electronics/460');
