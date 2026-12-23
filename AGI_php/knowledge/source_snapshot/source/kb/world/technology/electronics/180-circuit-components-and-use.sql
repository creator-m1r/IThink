-- Электроника: дополнительные значения и связи базовых компонентов.
-- Метка строк — source = 'world:electronics/180'.

DELETE FROM rita_relation WHERE source = 'world:electronics/180';
DELETE FROM rita_essence WHERE source = 'world:electronics/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:accelerometer', 'has_part', 'obj:semiconductor', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:gyroscope', 'has_part', 'obj:semiconductor', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:hall_sensor', 'has_part', 'obj:semiconductor', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:infrared_receiver', 'has_part', 'obj:photodiode', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:buck_converter', 'has_part', 'obj:inductor', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:buck_converter', 'has_part', 'obj:capacitor', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:boost_converter', 'has_part', 'obj:inductor', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:boost_converter', 'has_part', 'obj:capacitor', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:emi_filter', 'has_part', 'obj:capacitor', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:spectrum_analyzer', 'has_part', 'obj:display_module', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:pcb_test_fixture', 'has_part', 'obj:connector', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:reed_switch', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:surge_protector', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:crystal_filter', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:battery_management_system', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:electrical_conductor', 'disjoint', 'obj:electrical_insulator', NULL, 1, 'kb', 'world:electronics/180', 'kb'),
  ('obj:electrical_insulator', 'disjoint', 'obj:electrical_conductor', NULL, 1, 'kb', 'world:electronics/180', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:electronics', 2, 'fact', 'fact', '', 'Электроника использует движение и управление электрическими сигналами в устройствах.', 'world:electronics/180'),
  ('obj:electrical_circuit', 2, 'fact', 'fact', '', 'Электрическая цепь образует путь для движения электрического тока.', 'world:electronics/180'),
  ('obj:resistor', 2, 'fact', 'fact', '', 'Резистор ограничивает ток и создаёт падение напряжения в цепи.', 'world:electronics/180'),
  ('obj:capacitor', 2, 'fact', 'fact', '', 'Конденсатор накапливает электрический заряд между обкладками.', 'world:electronics/180'),
  ('obj:inductor', 2, 'fact', 'fact', '', 'Катушка индуктивности накапливает энергию магнитного поля.', 'world:electronics/180'),
  ('obj:diode', 2, 'fact', 'fact', '', 'Диод проводит ток преимущественно в одном направлении.', 'world:electronics/180'),
  ('obj:led', 2, 'fact', 'fact', '', 'Светодиод излучает свет при прохождении прямого тока.', 'world:electronics/180'),
  ('obj:printed_circuit_board', 2, 'fact', 'fact', '', 'Печатная плата соединяет электронные компоненты проводящими дорожками.', 'world:electronics/180'),
  ('obj:soldering', 2, 'fact', 'fact', '', 'Пайка соединяет металлические выводы расплавленным припоем.', 'world:electronics/180'),
  ('obj:multimeter', 2, 'fact', 'fact', '', 'Мультиметр может измерять напряжение, ток и сопротивление.', 'world:electronics/180'),
  ('obj:power_source', 2, 'fact', 'fact', '', 'Источник питания передаёт электрическую энергию подключённой цепи.', 'world:electronics/180'),
  ('obj:battery_cell', 2, 'fact', 'fact', '', 'Аккумуляторная ячейка преобразует химическую энергию в электрическую при разряде.', 'world:electronics/180'),
  ('obj:sensor', 2, 'fact', 'fact', '', 'Датчик преобразует измеряемую величину в сигнал для обработки.', 'world:electronics/180'),
  ('obj:relay', 2, 'fact', 'fact', '', 'Реле управляет электрической цепью посредством электромагнитного или электронного воздействия.', 'world:electronics/180');
