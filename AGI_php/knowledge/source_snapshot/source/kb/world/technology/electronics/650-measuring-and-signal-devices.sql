-- Электроника: измерительные приборы, испытания и обработка сигналов.
-- Метка строк — source = 'world:electronics/650'.

DELETE FROM rita_concept WHERE source = 'world:electronics/650';
DELETE FROM rita_relation WHERE source = 'world:electronics/650';
DELETE FROM rita_essence WHERE source = 'world:electronics/650';
DELETE FROM rita_domain_member WHERE source = 'world:electronics/650';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:electronics/650';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:clamp_meter', 'object', 'клещи', 'измерительный', '', 'm', 'kb', 'world:electronics/650', 'kb', NULL),
  ('obj:transient_recorder', 'object', 'регистратор', 'переходный', '', 'm', 'kb', 'world:electronics/650', 'kb', NULL),
  ('obj:low_noise_amplifier', 'object', 'усилитель', 'малошумящий', '', 'm', 'kb', 'world:electronics/650', 'kb', NULL),
  ('obj:rf_switch', 'object', 'переключатель', 'радиочастотный', '', 'm', 'kb', 'world:electronics/650', 'kb', NULL),
  ('obj:emc_test_receiver', 'object', 'приёмник', 'испытательный электромагнитной совместимости', '', 'm', 'kb', 'world:electronics/650', 'kb', NULL),
  ('obj:vector_signal_analyzer', 'object', 'анализатор', 'векторный сигнальный', '', 'm', 'kb', 'world:electronics/650', 'kb', NULL),
  ('obj:power_integrity_analyzer', 'object', 'анализатор', 'целостности питания', '', 'm', 'kb', 'world:electronics/650', 'kb', NULL),
  ('obj:thermal_cycler', 'object', 'стенд', 'термоциклический', '', 'm', 'kb', 'world:electronics/650', 'kb', NULL),
  ('obj:jitter_analyzer', 'object', 'анализатор', 'джиттера', '', 'm', 'kb', 'world:electronics/650', 'kb', NULL),
  ('obj:eye_diagram_analyzer', 'object', 'анализатор', 'глазковый', '', 'm', 'kb', 'world:electronics/650', 'kb', NULL),
  ('obj:impedance_bridge', 'object', 'мост', 'измерительный импеданса', '', 'm', 'kb', 'world:electronics/650', 'kb', NULL),
  ('obj:lcr_meter', 'object', 'измеритель', 'лкр', '', 'm', 'kb', 'world:electronics/650', 'kb', NULL),
  ('obj:noise_generator', 'object', 'генератор', 'шумовой', '', 'm', 'kb', 'world:electronics/650', 'kb', NULL),
  ('obj:pulse_generator', 'object', 'генератор', 'импульсный', '', 'm', 'kb', 'world:electronics/650', 'kb', NULL),
  ('obj:signal_conditioner', 'object', 'формирователь', 'сигнальный', '', 'm', 'kb', 'world:electronics/650', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:clamp_meter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:transient_recorder', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:low_noise_amplifier', 'is_a', 'obj:amplifier', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:rf_switch', 'is_a', 'obj:electronic_switch', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:emc_test_receiver', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:vector_signal_analyzer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:power_integrity_analyzer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:thermal_cycler', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:jitter_analyzer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:eye_diagram_analyzer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:impedance_bridge', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:lcr_meter', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:noise_generator', 'is_a', 'obj:signal_generator', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:pulse_generator', 'is_a', 'obj:signal_generator', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:signal_conditioner', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:clamp_meter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:transient_recorder', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:low_noise_amplifier', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:rf_switch', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:emc_test_receiver', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:vector_signal_analyzer', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:power_integrity_analyzer', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:thermal_cycler', 'used_for', 'act:test', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:jitter_analyzer', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:eye_diagram_analyzer', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:impedance_bridge', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:lcr_meter', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:noise_generator', 'used_for', 'act:test', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:pulse_generator', 'used_for', 'act:test', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:signal_conditioner', 'used_for', 'act:process', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:low_noise_amplifier', 'has_part', 'obj:transistor', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:rf_switch', 'has_part', 'obj:transistor', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:noise_generator', 'has_part', 'obj:amplifier', NULL, 1, 'kb', 'world:electronics/650', 'kb'),
  ('obj:pulse_generator', 'has_part', 'obj:oscillator', NULL, 1, 'kb', 'world:electronics/650', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:clamp_meter', 1, 'essential', 'is_a', 'obj:device', 'измерительный клещи — устройство, измеряющее электрический ток без разрыва проводника.', 'world:electronics/650'),
  ('obj:transient_recorder', 1, 'essential', 'is_a', 'obj:device', 'Переходный регистратор — устройство, записывающее быстрые изменения электрического сигнала во времени.', 'world:electronics/650'),
  ('obj:low_noise_amplifier', 1, 'essential', 'is_a', 'obj:amplifier', 'Малошумящий усилитель — усилитель, добавляющий к слабому сигналу малый собственный шум.', 'world:electronics/650'),
  ('obj:rf_switch', 1, 'essential', 'is_a', 'obj:electronic_switch', 'Радиочастотный переключатель — электронный переключатель, направляющий радиочастотный сигнал между цепями.', 'world:electronics/650'),
  ('obj:emc_test_receiver', 1, 'essential', 'is_a', 'obj:device', 'испытательный электромагнитной совместимости приёмник — устройство, измеряющее помехи от электронного оборудования.', 'world:electronics/650'),
  ('obj:vector_signal_analyzer', 1, 'essential', 'is_a', 'obj:device', 'Векторный сигнальный анализатор — устройство, измеряющее амплитуду и фазу сигнала по частоте.', 'world:electronics/650'),
  ('obj:power_integrity_analyzer', 1, 'essential', 'is_a', 'obj:device', 'целостности питания анализатор — устройство, исследующее напряжение и помехи в цепи питания.', 'world:electronics/650'),
  ('obj:thermal_cycler', 1, 'essential', 'is_a', 'obj:device', 'Термоциклический стенд — устройство, многократно изменяющее температуру испытуемого электронного изделия.', 'world:electronics/650'),
  ('obj:jitter_analyzer', 1, 'essential', 'is_a', 'obj:device', 'джиттера анализатор — устройство, измеряющее кратковременные отклонения времени цифрового сигнала от ожидаемых моментов.', 'world:electronics/650'),
  ('obj:eye_diagram_analyzer', 1, 'essential', 'is_a', 'obj:device', 'глазковый анализатор — устройство, оценивающее качество цифрового сигнала по наложенным формам его импульсов.', 'world:electronics/650'),
  ('obj:impedance_bridge', 1, 'essential', 'is_a', 'obj:device', 'измерительный импеданса мост — устройство, определяющее импеданс сравнением с известными элементами.', 'world:electronics/650'),
  ('obj:lcr_meter', 1, 'essential', 'is_a', 'obj:device', 'лкр измеритель — устройство, измеряющее индуктивность, ёмкость и сопротивление электронных компонентов.', 'world:electronics/650'),
  ('obj:noise_generator', 1, 'essential', 'is_a', 'obj:signal_generator', 'Шумовой генератор — генератор, создающий электрический сигнал со случайными изменениями.', 'world:electronics/650'),
  ('obj:pulse_generator', 1, 'essential', 'is_a', 'obj:signal_generator', 'Импульсный генератор — генератор, создающий последовательность электрических импульсов заданной формы.', 'world:electronics/650'),
  ('obj:signal_conditioner', 1, 'essential', 'is_a', 'obj:device', 'Сигнальный формирователь — устройство, изменяющее сигнал для передачи или обработки другим узлом.', 'world:electronics/650'),
  ('obj:clamp_meter', 2, 'fact', 'fact', '', 'Измерительные клещи используют разъёмный магнитопровод или датчик для охвата проводника.', 'world:electronics/650'),
  ('obj:low_noise_amplifier', 2, 'fact', 'fact', '', 'Малошумящий усилитель применяют на входе приёмника слабых сигналов.', 'world:electronics/650'),
  ('obj:jitter_analyzer', 2, 'fact', 'fact', '', 'Анализатор джиттера помогает оценивать устойчивость синхронизации цифровой линии.', 'world:electronics/650'),
  ('obj:lcr_meter', 2, 'fact', 'fact', '', 'Измеритель ЛКР может определять параметры компонента на переменном токе.', 'world:electronics/650'),
  ('obj:pulse_generator', 2, 'fact', 'fact', '', 'Импульсный генератор применяют для испытания цифровых и импульсных цепей.', 'world:electronics/650');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('клещи', 'gen_sg', 'клещей', 'world:electronics/650');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.electronics', 'obj:clamp_meter', 'world:electronics/650'),
  ('dom:technology.electronics', 'obj:transient_recorder', 'world:electronics/650'),
  ('dom:technology.electronics', 'obj:low_noise_amplifier', 'world:electronics/650'),
  ('dom:technology.electronics', 'obj:rf_switch', 'world:electronics/650'),
  ('dom:technology.electronics', 'obj:emc_test_receiver', 'world:electronics/650'),
  ('dom:technology.electronics', 'obj:vector_signal_analyzer', 'world:electronics/650'),
  ('dom:technology.electronics', 'obj:power_integrity_analyzer', 'world:electronics/650'),
  ('dom:technology.electronics', 'obj:thermal_cycler', 'world:electronics/650'),
  ('dom:technology.electronics', 'obj:jitter_analyzer', 'world:electronics/650'),
  ('dom:technology.electronics', 'obj:eye_diagram_analyzer', 'world:electronics/650'),
  ('dom:technology.electronics', 'obj:impedance_bridge', 'world:electronics/650'),
  ('dom:technology.electronics', 'obj:lcr_meter', 'world:electronics/650'),
  ('dom:technology.electronics', 'obj:noise_generator', 'world:electronics/650'),
  ('dom:technology.electronics', 'obj:pulse_generator', 'world:electronics/650'),
  ('dom:technology.electronics', 'obj:signal_conditioner', 'world:electronics/650');
