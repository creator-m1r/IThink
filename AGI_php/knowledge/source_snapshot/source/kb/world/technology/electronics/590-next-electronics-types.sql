-- Электроника: дополнительные виды приборов, компонентов и схем.
-- Метка строк — source = 'world:electronics/590'.

DELETE FROM rita_concept WHERE source = 'world:electronics/590';
DELETE FROM rita_relation WHERE source = 'world:electronics/590';
DELETE FROM rita_essence WHERE source = 'world:electronics/590';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/590';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:electronics/590';
DELETE FROM rita_lemma_cand WHERE source = 'world:electronics/590';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:superheterodyne_receiver', 'object', 'приёмник', 'супергетеродинный', '', 'm', 'kb', 'world:electronics/590', 'kb', NULL),
  ('obj:envelope_detector', 'object', 'детектор', 'огибающей', '', 'm', 'kb', 'world:electronics/590', 'kb', NULL),
  ('obj:transient_voltage_suppressor', 'object', 'ограничитель', 'импульсный напряжения', '', 'm', 'kb', 'world:electronics/590', 'kb', NULL),
  ('obj:vector_network_analyzer', 'object', 'анализатор', 'векторный сетевой', '', 'm', 'kb', 'world:electronics/590', 'kb', NULL),
  ('obj:ball_grid_array', 'object', 'корпус', 'матричный шариковый', '', 'm', 'kb', 'world:electronics/590', 'kb', NULL),
  ('obj:microstrip', 'object', 'линия', 'печатный', '', 'f', 'kb', 'world:electronics/590', 'kb', NULL),
  ('obj:current_mode_controller', 'object', 'контроллер', 'токовый', '', 'm', 'kb', 'world:electronics/590', 'kb', NULL),
  ('obj:electrostatic_discharge_protector', 'object', 'защитник', 'электростатический', '', 'm', 'kb', 'world:electronics/590', 'kb', NULL),
  ('obj:gas_discharge_tube', 'object', 'разрядник', 'газовый', '', 'm', 'kb', 'world:electronics/590', 'kb', NULL),
  ('obj:memristor', 'object', 'мемристор', '', '', 'm', 'kb', 'world:electronics/590', 'kb', NULL),
  ('obj:power_meter', 'object', 'измеритель', 'мощности', '', 'm', 'kb', 'world:electronics/590', 'kb', NULL),
  ('obj:impulse_transformer', 'object', 'трансформатор', 'импульсный', '', 'm', 'kb', 'world:electronics/590', 'kb', NULL),
  ('obj:isolation_transformer', 'object', 'трансформатор', 'разделительный', '', 'm', 'kb', 'world:electronics/590', 'kb', NULL),
  ('obj:optical_fiber_transceiver', 'object', 'приёмопередатчик', 'волоконно-оптический', '', 'm', 'kb', 'world:electronics/590', 'kb', NULL),
  ('obj:monostable_multivibrator', 'object', 'мультивибратор', 'ждущий', '', 'm', 'kb', 'world:electronics/590', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:superheterodyne_receiver', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:envelope_detector', 'is_a', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:transient_voltage_suppressor', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:vector_network_analyzer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:ball_grid_array', 'is_a', 'obj:electronic_component', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:microstrip', 'is_a', 'obj:electronic_component', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:current_mode_controller', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:electrostatic_discharge_protector', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:gas_discharge_tube', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:memristor', 'is_a', 'obj:electronic_component', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:power_meter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:impulse_transformer', 'is_a', 'obj:transformer', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:isolation_transformer', 'is_a', 'obj:transformer', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:optical_fiber_transceiver', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:monostable_multivibrator', 'is_a', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:superheterodyne_receiver', 'used_for', 'act:observe', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:envelope_detector', 'can', 'act:process', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:vector_network_analyzer', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:current_mode_controller', 'used_for', 'act:control', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:power_meter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:optical_fiber_transceiver', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:monostable_multivibrator', 'can', 'act:process', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:ball_grid_array', 'part_of', 'obj:printed_circuit_board', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:microstrip', 'part_of', 'obj:printed_circuit_board', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:memristor', 'made_of', 'obj:semiconductor', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:impulse_transformer', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:electronics/590', 'kb'),
  ('obj:isolation_transformer', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/590', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:superheterodyne_receiver', 1, 'essential', 'is_a', 'obj:device', 'супергетеродинный приёмник — устройство, преобразующее входной радиосигнал в промежуточную частоту для обработки.', 'world:electronics/590'),
  ('obj:envelope_detector', 1, 'essential', 'is_a', 'obj:electrical_circuit', 'детектор огибающей — электрическая цепь, выделяющая медленно меняющуюся огибающую модулированного сигнала.', 'world:electronics/590'),
  ('obj:transient_voltage_suppressor', 1, 'essential', 'is_a', 'obj:device', 'импульсный ограничитель напряжения — устройство, уменьшающее кратковременный выброс напряжения.', 'world:electronics/590'),
  ('obj:vector_network_analyzer', 1, 'essential', 'is_a', 'obj:device', 'векторный сетевой анализатор — прибор, измеряющий амплитуду и фазу сигналов в электрической сети.', 'world:electronics/590'),
  ('obj:ball_grid_array', 1, 'essential', 'is_a', 'obj:electronic_component', 'матричный шариковый корпус — корпус компонента с контактами в виде массива припойных шариков.', 'world:electronics/590'),
  ('obj:microstrip', 1, 'essential', 'is_a', 'obj:electronic_component', 'микрополосковая линия — проводящая линия над плоскостью земли на изолирующем основании.', 'world:electronics/590'),
  ('obj:current_mode_controller', 1, 'essential', 'is_a', 'obj:device', 'токовый контроллер — устройство управления, использующее ток как основной сигнал обратной связи.', 'world:electronics/590'),
  ('obj:electrostatic_discharge_protector', 1, 'essential', 'is_a', 'obj:device', 'защитник от электростатического разряда — устройство, отводящее опасный импульс разряда от защищаемой цепи.', 'world:electronics/590'),
  ('obj:gas_discharge_tube', 1, 'essential', 'is_a', 'obj:device', 'газовый разрядник — устройство, отводящее перенапряжение через электрический разряд в газе.', 'world:electronics/590'),
  ('obj:memristor', 1, 'essential', 'is_a', 'obj:electronic_component', 'мемристор — электронный компонент, сопротивление которого зависит от предшествовавшего электрического воздействия.', 'world:electronics/590'),
  ('obj:power_meter', 1, 'essential', 'is_a', 'obj:device', 'измеритель мощности — прибор, определяющий мощность электрического сигнала или цепи.', 'world:electronics/590'),
  ('obj:impulse_transformer', 1, 'essential', 'is_a', 'obj:transformer', 'импульсный трансформатор — трансформатор, передающий короткие электрические импульсы с изменением напряжения и гальваническим разделением.', 'world:electronics/590'),
  ('obj:isolation_transformer', 1, 'essential', 'is_a', 'obj:transformer', 'разделительный трансформатор — трансформатор, электрически отделяющий первичную цепь от вторичной.', 'world:electronics/590'),
  ('obj:optical_fiber_transceiver', 1, 'essential', 'is_a', 'obj:device', 'волоконно-оптический приёмопередатчик — устройство, преобразующее электрические сигналы в световые и обратно для передачи по волокну.', 'world:electronics/590'),
  ('obj:monostable_multivibrator', 1, 'essential', 'is_a', 'obj:electrical_circuit', 'ждущий мультивибратор — электрическая цепь с одним устойчивым состоянием, создающая импульс после запуска.', 'world:electronics/590');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:superheterodyne_receiver', 2, 'fact', 'fact', '', 'Супергетеродинный приёмник смешивает входной сигнал с сигналом гетеродина.', 'world:electronics/590'),
  ('obj:envelope_detector', 2, 'fact', 'fact', '', 'Детектор огибающей применяют для демодуляции амплитудно-модулированного сигнала.', 'world:electronics/590'),
  ('obj:transient_voltage_suppressor', 2, 'fact', 'fact', '', 'Импульсный ограничитель напряжения срабатывает при превышении заданного порога.', 'world:electronics/590'),
  ('obj:vector_network_analyzer', 2, 'fact', 'fact', '', 'Векторный сетевой анализатор определяет параметры рассеяния на разных частотах.', 'world:electronics/590'),
  ('obj:ball_grid_array', 2, 'fact', 'fact', '', 'Матричный шариковый корпус соединяют с платой множеством припойных шариков.', 'world:electronics/590'),
  ('obj:microstrip', 2, 'fact', 'fact', '', 'Микрополосковая линия проводит высокочастотный сигнал по поверхности платы.', 'world:electronics/590'),
  ('obj:current_mode_controller', 2, 'fact', 'fact', '', 'Токовый контроллер ограничивает ток силового элемента по сигналу обратной связи.', 'world:electronics/590'),
  ('obj:electrostatic_discharge_protector', 2, 'fact', 'fact', '', 'Защитник от электростатического разряда уменьшает напряжение импульса на входе схемы.', 'world:electronics/590'),
  ('obj:gas_discharge_tube', 2, 'fact', 'fact', '', 'Газовый разрядник становится проводящим после достижения напряжением напряжения пробоя.', 'world:electronics/590'),
  ('obj:memristor', 2, 'fact', 'fact', '', 'Мемристор может сохранять состояние сопротивления после снятия питания.', 'world:electronics/590'),
  ('obj:power_meter', 2, 'fact', 'fact', '', 'Измеритель мощности показывает мощность, передаваемую электрической цепью.', 'world:electronics/590'),
  ('obj:impulse_transformer', 2, 'fact', 'fact', '', 'Импульсный трансформатор передаёт импульс без постоянной составляющей.', 'world:electronics/590'),
  ('obj:isolation_transformer', 2, 'fact', 'fact', '', 'Разделительный трансформатор не соединяет проводником первичную и вторичную обмотки.', 'world:electronics/590'),
  ('obj:optical_fiber_transceiver', 2, 'fact', 'fact', '', 'Волоконно-оптический приёмопередатчик содержит источник света и фотоприёмник.', 'world:electronics/590'),
  ('obj:monostable_multivibrator', 2, 'fact', 'fact', '', 'Ждущий мультивибратор возвращается в устойчивое состояние после заданной длительности импульса.', 'world:electronics/590');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:superheterodyne_receiver', 'world:electronics/590'),
  ('dom:technology.electronics', 'obj:envelope_detector', 'world:electronics/590'),
  ('dom:technology.electronics', 'obj:transient_voltage_suppressor', 'world:electronics/590'),
  ('dom:technology.electronics', 'obj:vector_network_analyzer', 'world:electronics/590'),
  ('dom:technology.electronics', 'obj:ball_grid_array', 'world:electronics/590'),
  ('dom:technology.electronics', 'obj:microstrip', 'world:electronics/590'),
  ('dom:technology.electronics', 'obj:current_mode_controller', 'world:electronics/590'),
  ('dom:technology.electronics', 'obj:electrostatic_discharge_protector', 'world:electronics/590'),
  ('dom:technology.electronics', 'obj:gas_discharge_tube', 'world:electronics/590'),
  ('dom:technology.electronics', 'obj:memristor', 'world:electronics/590'),
  ('dom:technology.electronics', 'obj:power_meter', 'world:electronics/590'),
  ('dom:technology.electronics', 'obj:impulse_transformer', 'world:electronics/590'),
  ('dom:technology.electronics', 'obj:isolation_transformer', 'world:electronics/590'),
  ('dom:technology.electronics', 'obj:optical_fiber_transceiver', 'world:electronics/590'),
  ('dom:technology.electronics', 'obj:monostable_multivibrator', 'world:electronics/590');

REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('мемристор', 'NOUN', 'noun_m', 'm', 0, 'confirmed', 'world:electronics/590', 'kb');
