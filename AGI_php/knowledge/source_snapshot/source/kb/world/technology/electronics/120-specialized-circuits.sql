-- Электроника: специализированные аналоговые, цифровые и преобразующие схемы.
-- Метка строк — source = 'world:electronics/120'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Операционный усилитель», «Аналого-цифровой преобразователь», «Триггер»;
-- справочник по электронике и учебник цифровой схемотехники.

DELETE FROM rita_concept WHERE source = 'world:electronics/120';
DELETE FROM rita_relation WHERE source = 'world:electronics/120';
DELETE FROM rita_essence WHERE source = 'world:electronics/120';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:voltage_comparator', 'object', 'компаратор', '', 'напряжения:gen_sg', 'm', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:operational_amplifier', 'object', 'усилитель', 'операционный', '', 'm', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:analog_to_digital_converter', 'object', 'преобразователь', 'аналого-цифровой', '', 'm', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:digital_to_analog_converter', 'object', 'преобразователь', 'цифро-аналоговый', '', 'm', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:sample_hold', 'object', 'схема', 'выборки хранения', '', 'f', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:frequency_synthesizer', 'object', 'синтезатор', 'частотный', '', 'm', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:phase_locked_loop', 'object', 'контур', '', 'фазовой автоподстройки частоты', 'm', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:low_pass_filter', 'object', 'фильтр', 'низкочастотный', '', 'm', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:high_pass_filter', 'object', 'фильтр', 'высокочастотный', '', 'm', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:band_pass_filter', 'object', 'фильтр', 'полосовой', '', 'm', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:band_stop_filter', 'object', 'фильтр', 'режекторный', '', 'm', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:schmitt_trigger', 'object', 'триггер', '', 'Шмитта', 'm', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:flip_flop', 'object', 'триггер', '', '', 'm', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:binary_counter', 'object', 'счётчик', 'двоичный', '', 'm', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:shift_register', 'object', 'регистр', '', 'сдвиг:gen_sg', 'm', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:memory_chip', 'object', 'микросхема', '', 'память:gen_sg', 'f', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:display_module', 'object', 'модуль', '', 'индикация:gen_sg', 'm', 'kb', 'world:electronics/120', 'kb', NULL),
  ('obj:electronic_load_switch', 'object', 'переключатель', 'силовой электронный', '', 'm', 'kb', 'world:electronics/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:voltage_comparator', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:operational_amplifier', 'is_a', 'obj:amplifier', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:analog_to_digital_converter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:digital_to_analog_converter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:sample_hold', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:frequency_synthesizer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:phase_locked_loop', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:low_pass_filter', 'is_a', 'obj:filter_circuit', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:high_pass_filter', 'is_a', 'obj:filter_circuit', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:band_pass_filter', 'is_a', 'obj:filter_circuit', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:band_stop_filter', 'is_a', 'obj:filter_circuit', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:schmitt_trigger', 'is_a', 'obj:logic_gate', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:flip_flop', 'is_a', 'obj:logic_gate', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:binary_counter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:shift_register', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:memory_chip', 'is_a', 'obj:microchip', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:display_module', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:electronic_load_switch', 'is_a', 'obj:electronic_switch', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:operational_amplifier', NULL, 12, 'kb', 'world:electronics/120', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:analog_to_digital_converter', NULL, 13, 'kb', 'world:electronics/120', 'kb'),
  ('obj:electrical_circuit', 'has_part', 'obj:flip_flop', NULL, 14, 'kb', 'world:electronics/120', 'kb'),
  ('obj:low_pass_filter', 'part_of', 'obj:electrical_circuit', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:high_pass_filter', 'part_of', 'obj:electrical_circuit', NULL, 2, 'kb', 'world:electronics/120', 'kb'),
  ('obj:band_pass_filter', 'part_of', 'obj:electrical_circuit', NULL, 3, 'kb', 'world:electronics/120', 'kb'),
  ('obj:band_stop_filter', 'part_of', 'obj:electrical_circuit', NULL, 4, 'kb', 'world:electronics/120', 'kb'),
  ('obj:frequency_synthesizer', 'has_part', 'obj:oscillator', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:phase_locked_loop', 'has_part', 'obj:oscillator', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:memory_chip', 'part_of', 'obj:printed_circuit_board', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:display_module', 'has_part', 'obj:led', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:voltage_comparator', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:analog_to_digital_converter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:digital_to_analog_converter', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:display_module', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/120', 'kb'),
  ('obj:electronic_load_switch', 'used_for', 'act:work', NULL, 1, 'kb', 'world:electronics/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:voltage_comparator', 1, 'essential', 'is_a', 'obj:device', 'компаратор напряжения — устройство, сравнивающее два электрических напряжения и формирующее результат сравнения', 'world:electronics/120'),
  ('obj:operational_amplifier', 1, 'essential', 'is_a', 'obj:amplifier', 'операционный усилитель — усилитель постоянного тока с большим коэффициентом усиления и дифференциальным входом', 'world:electronics/120'),
  ('obj:analog_to_digital_converter', 1, 'essential', 'is_a', 'obj:device', 'аналого-цифровой преобразователь — устройство, преобразующее аналоговый сигнал в последовательность цифровых значений', 'world:electronics/120'),
  ('obj:digital_to_analog_converter', 1, 'essential', 'is_a', 'obj:device', 'цифро-аналоговый преобразователь — устройство, преобразующее цифровое значение в аналоговый электрический сигнал', 'world:electronics/120'),
  ('obj:sample_hold', 1, 'essential', 'is_a', 'obj:device', 'схема выборки и хранения — устройство, запоминающее мгновенное значение аналогового сигнала на заданное время', 'world:electronics/120'),
  ('obj:frequency_synthesizer', 1, 'essential', 'is_a', 'obj:device', 'частотный синтезатор — устройство, формирующее сигналы заданных частот из опорного сигнала', 'world:electronics/120'),
  ('obj:phase_locked_loop', 1, 'essential', 'is_a', 'obj:device', 'контур фазовой автоподстройки частоты — устройство, согласующее фазу и частоту управляемого генератора с опорным сигналом', 'world:electronics/120'),
  ('obj:low_pass_filter', 1, 'essential', 'is_a', 'obj:filter_circuit', 'низкочастотный фильтр — фильтр, пропускающий низкие частоты и ослабляющий высокие', 'world:electronics/120'),
  ('obj:high_pass_filter', 1, 'essential', 'is_a', 'obj:filter_circuit', 'высокочастотный фильтр — фильтр, пропускающий высокие частоты и ослабляющий низкие', 'world:electronics/120'),
  ('obj:band_pass_filter', 1, 'essential', 'is_a', 'obj:filter_circuit', 'полосовой фильтр — фильтр, пропускающий заданную полосу частот и ослабляющий частоты за её пределами', 'world:electronics/120'),
  ('obj:band_stop_filter', 1, 'essential', 'is_a', 'obj:filter_circuit', 'режекторный фильтр — фильтр, ослабляющий заданную полосу частот и пропускающий частоты за её пределами', 'world:electronics/120'),
  ('obj:schmitt_trigger', 1, 'essential', 'is_a', 'obj:logic_gate', 'триггер Шмитта — логическое устройство с гистерезисом, преобразующее медленно меняющийся сигнал в устойчивые логические уровни', 'world:electronics/120'),
  ('obj:flip_flop', 1, 'essential', 'is_a', 'obj:logic_gate', 'триггер — цифровое устройство, способное хранить одно из двух устойчивых логических состояний', 'world:electronics/120'),
  ('obj:binary_counter', 1, 'essential', 'is_a', 'obj:device', 'двоичный счётчик — цифровое устройство, изменяющее двоичное состояние при поступлении импульсов', 'world:electronics/120'),
  ('obj:shift_register', 1, 'essential', 'is_a', 'obj:device', 'регистр сдвига — цифровое устройство, хранящее двоичные разряды и сдвигающее их при тактовом импульсе', 'world:electronics/120'),
  ('obj:memory_chip', 1, 'essential', 'is_a', 'obj:microchip', 'микросхема памяти — микросхема, предназначенная для хранения цифровых данных', 'world:electronics/120'),
  ('obj:display_module', 1, 'essential', 'is_a', 'obj:device', 'модуль индикации — устройство, отображающее данные светом или изменением видимого изображения', 'world:electronics/120'),
  ('obj:electronic_load_switch', 1, 'essential', 'is_a', 'obj:electronic_switch', 'силовой электронный переключатель — электронное устройство, управляющее подачей электрической энергии на нагрузку', 'world:electronics/120');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:voltage_comparator', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:operational_amplifier', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:analog_to_digital_converter', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:digital_to_analog_converter', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:sample_hold', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:frequency_synthesizer', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:phase_locked_loop', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:low_pass_filter', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:high_pass_filter', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:band_pass_filter', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:band_stop_filter', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:schmitt_trigger', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:flip_flop', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:binary_counter', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:shift_register', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:memory_chip', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:display_module', 'world:electronics/120'),
  ('dom:technology.electronics', 'obj:electronic_load_switch', 'world:electronics/120');
