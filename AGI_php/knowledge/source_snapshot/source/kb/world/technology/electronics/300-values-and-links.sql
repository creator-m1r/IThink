-- Электроника: значения и связи для понятий без прикладных свойств.
-- Метка строк — source = 'world:electronics/300'.

DELETE FROM rita_relation WHERE source = 'world:electronics/300';
DELETE FROM rita_essence WHERE source = 'world:electronics/300';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:flash_memory', 'has_part', 'obj:memory_chip', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:clock_generator', 'has_part', 'obj:oscillator', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:frequency_converter', 'has_part', 'obj:oscillator', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:band_pass_filter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:digital_filter', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:magnetic_sensor', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:electronic_fuse', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:current_limiter', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:clock_generator', 'can', 'act:process', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:signal_integrity', 'can', 'act:measure', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:voltage_reference', 'has_quality', 'obj:voltage', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:power_amplifier', 'has_quality', 'obj:electrical_power', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:phase_noise', 'has_quality', 'obj:frequency', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:mosfet', 'made_of', 'obj:silicon', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:gallium_nitride', 'made_of', 'obj:semiconductor', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:silicon_carbide', 'made_of', 'obj:semiconductor', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:electronic_fuse', 'has_prop', 'prop:property', NULL, 1, 'kb', 'world:electronics/300', 'kb'),
  ('obj:electronic_component', 'disjoint', 'obj:physical_quantity', NULL, 1, 'kb', 'world:electronics/300', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:band_pass_filter', 2, 'fact', 'fact', '', 'Полосовой фильтр пропускает сигналы в заданной полосе частот.', 'world:electronics/300'),
  ('obj:band_stop_filter', 2, 'fact', 'fact', '', 'Полосно-заграждающий фильтр ослабляет сигналы в заданной полосе частот.', 'world:electronics/300'),
  ('obj:frequency_synthesizer', 2, 'fact', 'fact', '', 'Синтезатор частоты формирует сигнал с заданной частотой из опорного сигнала.', 'world:electronics/300'),
  ('obj:flip_flop', 2, 'fact', 'fact', '', 'Триггер хранит одно из двух устойчивых логических состояний.', 'world:electronics/300'),
  ('obj:resettable_fuse', 2, 'fact', 'fact', '', 'Самовосстанавливающийся предохранитель ограничивает ток и возвращается в проводящее состояние после устранения перегрузки.', 'world:electronics/300'),
  ('obj:electronic_voltmeter', 2, 'fact', 'fact', '', 'Электронный вольтметр измеряет электрическое напряжение между двумя точками цепи.', 'world:electronics/300'),
  ('obj:electronic_ammeter', 2, 'fact', 'fact', '', 'Электронный амперметр измеряет силу электрического тока в цепи.', 'world:electronics/300'),
  ('obj:ohmmeter', 2, 'fact', 'fact', '', 'Омметр измеряет электрическое сопротивление участка цепи.', 'world:electronics/300'),
  ('obj:digital_oscilloscope', 2, 'fact', 'fact', '', 'Цифровой осциллограф преобразует сигнал в цифровые отсчёты и показывает их изменение во времени.', 'world:electronics/300'),
  ('obj:frequency_band', 2, 'fact', 'fact', '', 'Полоса частот задаёт диапазон частот, в котором рассматривают или пропускают сигнал.', 'world:electronics/300'),
  ('obj:voltage_divider', 2, 'fact', 'fact', '', 'Делитель напряжения распределяет напряжение между соединёнными участками цепи.', 'world:electronics/300'),
  ('obj:phase_shift', 2, 'fact', 'fact', '', 'Фазовый сдвиг показывает разность фаз двух периодических сигналов.', 'world:electronics/300'),
  ('obj:feedback_loop', 2, 'fact', 'fact', '', 'Контур обратной связи передаёт часть выходного сигнала обратно на вход системы.', 'world:electronics/300'),
  ('obj:electronic_component', 2, 'fact', 'fact', '', 'Электронный компонент выполняет определённую функцию в электрической схеме.', 'world:electronics/300'),
  ('obj:measurement_safety', 2, 'fact', 'fact', '', 'Безопасность измерений требует выбора прибора и режима, соответствующих измеряемой цепи.', 'world:electronics/300'),
  ('obj:sample_hold', 2, 'fact', 'fact', '', 'Схема выборки и хранения сохраняет значение аналогового сигнала на время преобразования.', 'world:electronics/300');
