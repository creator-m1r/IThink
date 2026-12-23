-- Электроника: измерение, монтаж и элементы прототипирования.
-- Метка строк — source = 'world:electronics/230'.

DELETE FROM rita_concept WHERE source = 'world:electronics/230';
DELETE FROM rita_relation WHERE source = 'world:electronics/230';
DELETE FROM rita_essence WHERE source = 'world:electronics/230';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/230';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:jumper_wire', 'object', 'проводник', 'перемычечный', 'проводника:gen_sg', 'm', 'kb', 'world:electronics/230', 'kb', NULL),
  ('obj:shielding_can', 'object', 'экран', 'защитный', 'экрана:gen_sg', 'm', 'kb', 'world:electronics/230', 'kb', NULL),
  ('obj:load_bank', 'object', 'нагрузка', 'электронная', 'нагрузки:gen_sg', 'f', 'kb', 'world:electronics/230', 'kb', NULL),
  ('obj:voltage_probe', 'object', 'пробник', 'напряжения', 'пробника:gen_sg', 'm', 'kb', 'world:electronics/230', 'kb', NULL),
  ('obj:socket_adapter', 'object', 'адаптер', 'контактный', 'адаптера:gen_sg', 'm', 'kb', 'world:electronics/230', 'kb', NULL),
  ('obj:potentiometer', 'object', 'потенциометр', '', 'потенциометра:gen_sg', 'm', 'kb', 'world:electronics/230', 'kb', NULL),
  ('obj:bus_bar_electronics', 'object', 'шина', 'силовая', 'шины:gen_sg', 'f', 'kb', 'world:electronics/230', 'kb', NULL),
  ('obj:power_supply', 'object', 'источник', 'питания', 'источника:gen_sg', 'm', 'kb', 'world:electronics/230', 'kb', NULL),
  ('obj:soldering_iron', 'object', 'паяльник', '', 'паяльника:gen_sg', 'm', 'kb', 'world:electronics/230', 'kb', NULL),
  ('obj:pcb_trace', 'object', 'дорожка', 'печатная', 'дорожки:gen_sg', 'f', 'kb', 'world:electronics/230', 'kb', NULL),
  ('obj:ground_plane', 'object', 'плоскость', 'земляная', 'плоскости:gen_sg', 'f', 'kb', 'world:electronics/230', 'kb', NULL),
  ('obj:test_point', 'object', 'точка', 'контрольная', 'точки:gen_sg', 'f', 'kb', 'world:electronics/230', 'kb', NULL),
  ('obj:current_shunt', 'object', 'шунт', 'токовый', 'шунта:gen_sg', 'm', 'kb', 'world:electronics/230', 'kb', NULL),
  ('obj:rf_attenuator', 'object', 'аттенюатор', 'радиочастотный', 'аттенюатора:gen_sg', 'm', 'kb', 'world:electronics/230', 'kb', NULL),
  ('obj:thermal_paste_electronics', 'object', 'паста', 'теплопроводная', 'пасты:gen_sg', 'f', 'kb', 'world:electronics/230', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:jumper_wire', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:shielding_can', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:load_bank', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:voltage_probe', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:socket_adapter', 'is_a', 'obj:connector', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:potentiometer', 'is_a', 'obj:resistor', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:bus_bar_electronics', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:power_supply', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:soldering_iron', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:pcb_trace', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:ground_plane', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:test_point', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:current_shunt', 'is_a', 'obj:resistor', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:rf_attenuator', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:thermal_paste_electronics', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:power_supply', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:soldering_iron', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:pcb_trace', 'part_of', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:ground_plane', 'part_of', 'obj:printed_circuit_board', NULL, 1, 'kb', 'world:electronics/230', 'kb'),
  ('obj:test_point', 'part_of', 'obj:printed_circuit_board', NULL, 1, 'kb', 'world:electronics/230', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:jumper_wire', 1, 'essential', 'is_a', 'obj:part', 'перемычечный проводник — деталь для временного соединения электрических узлов', 'world:electronics/230'),
  ('obj:shielding_can', 1, 'essential', 'is_a', 'obj:part', 'защитный экран — деталь, уменьшающая электромагнитное влияние на компонент', 'world:electronics/230'),
  ('obj:load_bank', 1, 'essential', 'is_a', 'obj:device', 'электронная нагрузка — устройство, потребляющее заданный ток или мощность при испытании источника', 'world:electronics/230'),
  ('obj:voltage_probe', 1, 'essential', 'is_a', 'obj:part', 'пробник напряжения — деталь для подключения измерительного прибора к точке цепи', 'world:electronics/230'),
  ('obj:socket_adapter', 1, 'essential', 'is_a', 'obj:connector', 'контактный адаптер — соединитель для согласования несовместимых электрических разъёмов', 'world:electronics/230'),
  ('obj:potentiometer', 1, 'essential', 'is_a', 'obj:resistor', 'потенциометр — резистор с регулируемым отводом для изменения отношения напряжений', 'world:electronics/230'),
  ('obj:bus_bar_electronics', 1, 'essential', 'is_a', 'obj:part', 'силовая шина — проводящая деталь для распределения тока между электрическими узлами', 'world:electronics/230'),
  ('obj:power_supply', 1, 'essential', 'is_a', 'obj:device', 'источник питания — устройство, снабжающее электрическую цепь энергией заданного вида и параметров', 'world:electronics/230'),
  ('obj:soldering_iron', 1, 'essential', 'is_a', 'obj:device', 'паяльник — устройство с нагреваемым жалом для соединения деталей припоем', 'world:electronics/230'),
  ('obj:pcb_trace', 1, 'essential', 'is_a', 'obj:part', 'печатная дорожка — проводящий участок на плате для соединения электрических узлов', 'world:electronics/230'),
  ('obj:ground_plane', 1, 'essential', 'is_a', 'obj:part', 'земляная плоскость — проводящий участок платы с общим потенциалом цепи', 'world:electronics/230'),
  ('obj:test_point', 1, 'essential', 'is_a', 'obj:part', 'контрольная точка — место в электрической цепи для подключения измерительного пробника', 'world:electronics/230'),
  ('obj:current_shunt', 1, 'essential', 'is_a', 'obj:resistor', 'токовый шунт — резистор малого сопротивления для измерения тока по падению напряжения', 'world:electronics/230'),
  ('obj:rf_attenuator', 1, 'essential', 'is_a', 'obj:device', 'радиочастотный аттенюатор — устройство, уменьшающее мощность радиочастотного сигнала на заданную величину', 'world:electronics/230'),
  ('obj:thermal_paste_electronics', 1, 'essential', 'is_a', 'obj:part', 'теплопроводная паста — детальный материал для уменьшения теплового сопротивления между компонентом и радиатором', 'world:electronics/230'),
  ('obj:jumper_wire', 2, 'fact', 'fact', '', 'Перемычечный проводник соединяет узлы без постоянной пайки.', 'world:electronics/230'),
  ('obj:shielding_can', 2, 'fact', 'fact', '', 'Защитный экран соединяют с проводящей частью схемы.', 'world:electronics/230'),
  ('obj:load_bank', 2, 'fact', 'fact', '', 'Электронную нагрузку используют для испытания источника питания.', 'world:electronics/230'),
  ('obj:voltage_probe', 2, 'fact', 'fact', '', 'Пробник напряжения подключают параллельно измеряемому участку цепи.', 'world:electronics/230'),
  ('obj:socket_adapter', 2, 'fact', 'fact', '', 'Контактный адаптер изменяет тип соединения без изменения передаваемого сигнала.', 'world:electronics/230'),
  ('obj:potentiometer', 2, 'fact', 'fact', '', 'Потенциометр применяют для ручной регулировки напряжения или сопротивления.', 'world:electronics/230'),
  ('obj:bus_bar_electronics', 2, 'fact', 'fact', '', 'Силовая шина имеет малое сопротивление по сравнению с нагрузкой.', 'world:electronics/230'),
  ('obj:power_supply', 2, 'fact', 'fact', '', 'Источник питания подключают к входу или шине питания электронной схемы.', 'world:electronics/230'),
  ('obj:soldering_iron', 2, 'fact', 'fact', '', 'Паяльник нагревает припой в месте соединения деталей.', 'world:electronics/230'),
  ('obj:thermal_paste_electronics', 2, 'fact', 'fact', '', 'Теплопроводная паста заполняет неровности соприкасающихся поверхностей.', 'world:electronics/230');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:jumper_wire', 'world:electronics/230'),
  ('dom:technology.electronics', 'obj:shielding_can', 'world:electronics/230'),
  ('dom:technology.electronics', 'obj:load_bank', 'world:electronics/230'),
  ('dom:technology.electronics', 'obj:voltage_probe', 'world:electronics/230'),
  ('dom:technology.electronics', 'obj:socket_adapter', 'world:electronics/230'),
  ('dom:technology.electronics', 'obj:potentiometer', 'world:electronics/230'),
  ('dom:technology.electronics', 'obj:bus_bar_electronics', 'world:electronics/230'),
  ('dom:technology.electronics', 'obj:power_supply', 'world:electronics/230'),
  ('dom:technology.electronics', 'obj:soldering_iron', 'world:electronics/230'),
  ('dom:technology.electronics', 'obj:pcb_trace', 'world:electronics/230'),
  ('dom:technology.electronics', 'obj:ground_plane', 'world:electronics/230'),
  ('dom:technology.electronics', 'obj:test_point', 'world:electronics/230'),
  ('dom:technology.electronics', 'obj:current_shunt', 'world:electronics/230'),
  ('dom:technology.electronics', 'obj:rf_attenuator', 'world:electronics/230'),
  ('dom:technology.electronics', 'obj:thermal_paste_electronics', 'world:electronics/230');
