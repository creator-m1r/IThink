-- Электроника: дополнительные значения и связи для датчиков и сигнальных узлов.
-- Метка строк — source = 'world:electronics/660'.

DELETE FROM rita_relation WHERE source = 'world:electronics/660';
DELETE FROM rita_essence WHERE source = 'world:electronics/660';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:electrochemical_sensor', 'has_part', 'obj:electrode', 2, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:optical_isolator', 'has_part', 'obj:photodiode', NULL, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:ring_oscillator', 'has_part', 'obj:logic_inverter', 3, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:differential_pair', 'has_part', 'obj:transistor', 2, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:latch', 'used_for', 'act:store', NULL, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:phase_shifter', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:frequency_mixer', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:logic_inverter', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:power_factor_meter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:impedance_converter', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:bandgap_reference', 'has_quality', 'obj:voltage', NULL, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:ring_oscillator', 'has_quality', 'obj:frequency', NULL, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:pressure_sensor', 'has_quality', 'obj:pressure', NULL, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:transimpedance_amplifier', 'has_quality', 'obj:current_strength', NULL, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:current_mirror', 'has_prop', 'prop:property', NULL, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:photonic_integrated_circuit', 'has_prop', 'prop:property', NULL, 1, 'kb', 'world:electronics/660', 'kb'),
  ('obj:resistor', 'disjoint', 'obj:capacitor', NULL, 1, 'kb', 'world:electronics/660', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:pressure_sensor', 6601, 'fact', 'fact', '', 'Датчик давления устанавливают в напорной линии или в контрольной точке гидросистемы.', 'world:electronics/660'),
  ('obj:electrochemical_sensor', 6601, 'fact', 'fact', '', 'Электрохимический датчик использует электрическую реакцию на электроде для определения вещества.', 'world:electronics/660'),
  ('obj:optical_isolator', 6601, 'fact', 'fact', '', 'Оптический изолятор передаёт сигнал светом между электрически разделёнными цепями.', 'world:electronics/660'),
  ('obj:ring_oscillator', 6601, 'fact', 'fact', '', 'Кольцевой генератор создаёт периодический сигнал в замкнутой цепи инверторов.', 'world:electronics/660'),
  ('obj:current_mirror', 6601, 'fact', 'fact', '', 'Токовое зеркало копирует ток одной ветви аналоговой схемы в другую.', 'world:electronics/660'),
  ('obj:differential_pair', 6601, 'fact', 'fact', '', 'Дифференциальная пара усиливает разность двух входных напряжений.', 'world:electronics/660'),
  ('obj:latch', 6601, 'fact', 'fact', '', 'Защёлка хранит один двоичный разряд до управляющего изменения.', 'world:electronics/660'),
  ('obj:phase_shifter', 6601, 'fact', 'fact', '', 'Фазовращатель изменяет фазу сигнала без обязательного изменения его частоты.', 'world:electronics/660'),
  ('obj:frequency_mixer', 6601, 'fact', 'fact', '', 'Частотный смеситель формирует сумму и разность входных частот.', 'world:electronics/660'),
  ('obj:logic_inverter', 6601, 'fact', 'fact', '', 'Логический инвертор выдаёт противоположное входному логическое состояние.', 'world:electronics/660'),
  ('obj:bandgap_reference', 6601, 'fact', 'fact', '', 'Зонный опорный источник создаёт стабильное опорное напряжение с малой зависимостью от температуры.', 'world:electronics/660'),
  ('obj:transimpedance_amplifier', 6601, 'fact', 'fact', '', 'Трансимпедансный усилитель преобразует входной ток в выходное напряжение.', 'world:electronics/660');
