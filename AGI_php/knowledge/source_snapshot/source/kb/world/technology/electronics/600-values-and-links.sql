-- Электроника: значения и связи для дополнительных типов приборов и схем.
-- Метка строк — source = 'world:electronics/600'.

DELETE FROM rita_relation WHERE source = 'world:electronics/600';
DELETE FROM rita_essence WHERE source = 'world:electronics/600';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:superheterodyne_receiver', 'has_part', 'obj:antenna', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:superheterodyne_receiver', 'has_part', 'obj:radio_transmitter', NULL, 2, 'kb', 'world:electronics/600', 'kb'),
  ('obj:envelope_detector', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:transient_voltage_suppressor', 'has_prop', 'prop:property', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:transient_voltage_suppressor', 'has_quality', 'obj:voltage', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:vector_network_analyzer', 'has_part', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:vector_network_analyzer', 'has_quality', 'obj:frequency', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:ball_grid_array', 'made_of', 'obj:metal', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:ball_grid_array', 'has_prop', 'prop:property', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:microstrip', 'made_of', 'obj:copper', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:microstrip', 'has_quality', 'obj:impedance', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:current_mode_controller', 'has_part', 'obj:resistor', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:current_mode_controller', 'used_for', 'act:control', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:electrostatic_discharge_protector', 'made_of', 'obj:semiconductor', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:electrostatic_discharge_protector', 'used_for', 'act:control', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:gas_discharge_tube', 'has_quality', 'obj:voltage', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:gas_discharge_tube', 'used_for', 'act:control', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:memristor', 'has_quality', 'obj:resistance', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:power_meter', 'has_quality', 'obj:electrical_power', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:power_meter', 'can', 'act:measure', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:impulse_transformer', 'has_part', 'obj:inductor', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:impulse_transformer', 'has_quality', 'obj:voltage', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:isolation_transformer', 'has_part', 'obj:inductor', 2, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:isolation_transformer', 'used_for', 'act:control', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:optical_fiber_transceiver', 'has_part', 'obj:photodiode', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:optical_fiber_transceiver', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:monostable_multivibrator', 'has_quality', 'obj:time_constant', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:monostable_multivibrator', 'used_for', 'act:control', NULL, 1, 'kb', 'world:electronics/600', 'kb'),
  ('obj:electronic_component', 'disjoint', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/600', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:superheterodyne_receiver', 3, 'fact', 'fact', '', 'Супергетеродинный приёмник преобразует входной радиосигнал в промежуточную частоту.', 'world:electronics/600'),
  ('obj:envelope_detector', 3, 'fact', 'fact', '', 'Детектор огибающей выделяет медленно меняющуюся огибающую модулированного сигнала.', 'world:electronics/600'),
  ('obj:transient_voltage_suppressor', 3, 'fact', 'fact', '', 'Импульсный ограничитель напряжения уменьшает кратковременный выброс напряжения.', 'world:electronics/600'),
  ('obj:vector_network_analyzer', 3, 'fact', 'fact', '', 'Векторный сетевой анализатор измеряет амплитуду и фазу сигналов в электрической сети.', 'world:electronics/600'),
  ('obj:ball_grid_array', 3, 'fact', 'fact', '', 'Матричный шариковый корпус соединяют с платой множеством припойных шариков.', 'world:electronics/600'),
  ('obj:microstrip', 3, 'fact', 'fact', '', 'Микрополосковая линия проводит высокочастотный сигнал между проводником и плоскостью земли.', 'world:electronics/600'),
  ('obj:current_mode_controller', 3, 'fact', 'fact', '', 'Токовый контроллер использует ток как основной сигнал обратной связи.', 'world:electronics/600'),
  ('obj:electrostatic_discharge_protector', 3, 'fact', 'fact', '', 'Защитник от электростатического разряда отводит импульс разряда от защищаемой цепи.', 'world:electronics/600'),
  ('obj:gas_discharge_tube', 3, 'fact', 'fact', '', 'Газовый разрядник становится проводящим после достижения напряжением напряжения пробоя.', 'world:electronics/600'),
  ('obj:memristor', 3, 'fact', 'fact', '', 'Мемристор сохраняет состояние сопротивления после снятия питания.', 'world:electronics/600'),
  ('obj:power_meter', 3, 'fact', 'fact', '', 'Измеритель мощности определяет мощность электрического сигнала или цепи.', 'world:electronics/600'),
  ('obj:impulse_transformer', 3, 'fact', 'fact', '', 'Импульсный трансформатор передаёт короткие электрические импульсы без постоянной составляющей.', 'world:electronics/600'),
  ('obj:isolation_transformer', 3, 'fact', 'fact', '', 'Разделительный трансформатор электрически отделяет первичную цепь от вторичной.', 'world:electronics/600'),
  ('obj:optical_fiber_transceiver', 3, 'fact', 'fact', '', 'Волоконно-оптический приёмопередатчик преобразует электрический сигнал в световой и обратно.', 'world:electronics/600'),
  ('obj:monostable_multivibrator', 3, 'fact', 'fact', '', 'Ждущий мультивибратор создаёт импульс после запуска и возвращается в устойчивое состояние.', 'world:electronics/600');
