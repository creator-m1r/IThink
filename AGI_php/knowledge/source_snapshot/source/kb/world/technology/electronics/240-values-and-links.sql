-- Электроника: значения и связи для измерения, монтажа и прототипирования.
-- Метка строк — source = 'world:electronics/240'.

DELETE FROM rita_relation WHERE source = 'world:electronics/240';
DELETE FROM rita_essence WHERE source = 'world:electronics/240';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/240';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:jumper_wire', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:shielding_can', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:load_bank', 'has_part', 'obj:resistor', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:load_bank', 'used_for', 'act:test', NULL, 2, 'kb', 'world:electronics/240', 'kb'),
  ('obj:voltage_probe', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:socket_adapter', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:potentiometer', 'has_quality', 'obj:resistance', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:bus_bar_electronics', 'made_of', 'obj:copper', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:power_supply', 'has_part', 'obj:electrical_terminal', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:pcb_trace', 'made_of', 'obj:copper', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:ground_plane', 'made_of', 'obj:copper', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:test_point', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:current_shunt', 'has_quality', 'obj:resistance', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:rf_attenuator', 'used_for', 'act:test', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:thermal_paste_electronics', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:device', 'disjoint', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:part', 'disjoint', 'obj:activity', NULL, 1, 'kb', 'world:electronics/240', 'kb'),
  ('obj:resistor', 'disjoint', 'obj:connector', NULL, 1, 'kb', 'world:electronics/240', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:jumper_wire', 2, 'fact', 'fact', '', 'Перемычечный проводник позволяет временно соединить электрические узлы.', 'world:electronics/240'),
  ('obj:shielding_can', 2, 'fact', 'fact', '', 'Защитный экран уменьшает влияние внешнего электромагнитного поля на компонент.', 'world:electronics/240'),
  ('obj:load_bank', 2, 'fact', 'fact', '', 'Электронная нагрузка потребляет заданный ток при испытании источника питания.', 'world:electronics/240'),
  ('obj:voltage_probe', 2, 'fact', 'fact', '', 'Пробник напряжения передаёт измеряемый сигнал от точки цепи к прибору.', 'world:electronics/240'),
  ('obj:socket_adapter', 2, 'fact', 'fact', '', 'Контактный адаптер соединяет разъёмы с различающимся типом контактов.', 'world:electronics/240'),
  ('obj:potentiometer', 2, 'fact', 'fact', '', 'Потенциометр изменяет сопротивление между выводами перемещением отвода.', 'world:electronics/240'),
  ('obj:bus_bar_electronics', 2, 'fact', 'fact', '', 'Силовая шина распределяет ток между несколькими электрическими узлами.', 'world:electronics/240'),
  ('obj:power_supply', 2, 'fact', 'fact', '', 'Источник питания передаёт электрическую энергию подключённой схеме.', 'world:electronics/240'),
  ('obj:soldering_iron', 2, 'fact', 'fact', '', 'Паяльник нагревает припой для соединения выводов электронных деталей.', 'world:electronics/240'),
  ('obj:pcb_trace', 2, 'fact', 'fact', '', 'Печатная дорожка проводит ток между площадками печатной платы.', 'world:electronics/240'),
  ('obj:ground_plane', 2, 'fact', 'fact', '', 'Земляная плоскость образует общий проводящий участок печатной платы.', 'world:electronics/240'),
  ('obj:test_point', 2, 'fact', 'fact', '', 'Контрольная точка предоставляет место для подключения измерительного пробника.', 'world:electronics/240'),
  ('obj:current_shunt', 2, 'fact', 'fact', '', 'Токовый шунт создаёт падение напряжения, по которому определяют ток.', 'world:electronics/240'),
  ('obj:rf_attenuator', 2, 'fact', 'fact', '', 'Радиочастотный аттенюатор уменьшает мощность радиочастотного сигнала.', 'world:electronics/240'),
  ('obj:thermal_paste_electronics', 2, 'fact', 'fact', '', 'Теплопроводная паста уменьшает тепловое сопротивление между компонентом и радиатором.', 'world:electronics/240');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:jumper_wire', 'world:electronics/240'),
  ('dom:technology.electronics', 'obj:shielding_can', 'world:electronics/240'),
  ('dom:technology.electronics', 'obj:load_bank', 'world:electronics/240'),
  ('dom:technology.electronics', 'obj:voltage_probe', 'world:electronics/240'),
  ('dom:technology.electronics', 'obj:socket_adapter', 'world:electronics/240'),
  ('dom:technology.electronics', 'obj:potentiometer', 'world:electronics/240'),
  ('dom:technology.electronics', 'obj:bus_bar_electronics', 'world:electronics/240'),
  ('dom:technology.electronics', 'obj:power_supply', 'world:electronics/240'),
  ('dom:technology.electronics', 'obj:soldering_iron', 'world:electronics/240'),
  ('dom:technology.electronics', 'obj:pcb_trace', 'world:electronics/240'),
  ('dom:technology.electronics', 'obj:ground_plane', 'world:electronics/240'),
  ('dom:technology.electronics', 'obj:test_point', 'world:electronics/240'),
  ('dom:technology.electronics', 'obj:current_shunt', 'world:electronics/240'),
  ('dom:technology.electronics', 'obj:rf_attenuator', 'world:electronics/240'),
  ('dom:technology.electronics', 'obj:thermal_paste_electronics', 'world:electronics/240');
