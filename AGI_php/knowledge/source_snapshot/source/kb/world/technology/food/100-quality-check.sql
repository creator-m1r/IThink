-- Пищевое производство: измерения и проверка партии перед выпуском продукции.
-- Метка строк — source = 'world:food/100'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Codex Alimentarius, General Principles of Food Hygiene (CXC 1-1969);
-- ГОСТ 31450-2013; ГОСТ 26574-2017; учебники «Технология пищевых производств»
-- и «Технология молока и молочных продуктов».

DELETE FROM rita_concept WHERE source = 'world:food/100';
DELETE FROM rita_relation WHERE source = 'world:food/100';
DELETE FROM rita_essence WHERE source = 'world:food/100';
DELETE FROM rita_event WHERE source = 'world:food/100';
DELETE FROM rita_causal WHERE source = 'world:food/100';
DELETE FROM rita_domain_member WHERE source = 'world:food/100';
DELETE FROM rita_measure WHERE source LIKE 'world:food/100%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:food_quality', 'object', 'качество', 'пищевой', '', 'n', 'kb', 'world:food/100', 'kb', NULL),
  ('obj:food_sample', 'object', 'образец', 'пищевой', '', 'm', 'kb', 'world:food/100', 'kb', NULL),
  ('obj:food_lab', 'object', 'лаборатория', 'пищевой', '', 'f', 'kb', 'world:food/100', 'kb', NULL),
  ('obj:food_test', 'object', 'испытание', 'пищевой', '', 'n', 'kb', 'world:food/100', 'kb', NULL),
  ('obj:food_thermometer', 'object', 'термометр', 'пищевой', '', 'm', 'kb', 'world:food/100', 'kb', NULL),
  ('obj:food_scale', 'object', 'весы', 'пищевой', '', NULL, 'kb', 'world:food/100', 'kb', NULL),
  ('obj:food_package', 'object', 'упаковка', 'пищевой', '', 'f', 'kb', 'world:food/100', 'kb', NULL),
  ('obj:food_nonconformity', 'object', 'несоответствие', 'пищевой', '', 'n', 'kb', 'world:food/100', 'kb', NULL),
  ('obj:food_record', 'object', 'запись', 'производственный', '', 'f', 'kb', 'world:food/100', 'kb', NULL),
  ('obj:food_calibration', 'object', 'калибровка', 'пищевой', '', 'f', 'kb', 'world:food/100', 'kb', NULL),
  ('obj:food_measurement', 'object', 'измерение', 'пищевой', '', 'n', 'kb', 'world:food/100', 'kb', NULL),
  ('obj:food_release', 'object', 'выпуск', 'пищевой', '', 'm', 'kb', 'world:food/100', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_quality', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_sample', 'is_a', 'obj:food', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_lab', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_test', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_thermometer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_scale', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_package', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_nonconformity', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_record', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_calibration', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_measurement', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_release', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_quality', 'has_part', 'obj:food_measurement', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_quality', 'has_part', 'obj:food_test', NULL, 2, 'kb', 'world:food/100', 'kb'),
  ('obj:food_lab', 'has_part', 'obj:food_thermometer', 1, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_lab', 'has_part', 'obj:food_scale', 1, 2, 'kb', 'world:food/100', 'kb'),
  ('obj:food_test', 'has_part', 'obj:food_sample', 1, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_test', 'has_part', 'obj:food_record', 1, 2, 'kb', 'world:food/100', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_calibration', NULL, 13, 'kb', 'world:food/100', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_release', NULL, 14, 'kb', 'world:food/100', 'kb'),
  ('obj:food_sample', 'used_for', 'act:process', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_lab', 'used_for', 'act:process', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_test', 'used_for', 'act:process', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_thermometer', 'used_for', 'act:process', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_scale', 'used_for', 'act:process', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_package', 'used_for', 'act:process', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_record', 'used_for', 'act:process', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_calibration', 'used_for', 'act:process', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_measurement', 'used_for', 'act:process', NULL, 1, 'kb', 'world:food/100', 'kb'),
  ('obj:food_release', 'used_for', 'act:process', NULL, 1, 'kb', 'world:food/100', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:food_quality', 1, 'essential', 'is_a', 'obj:notion', 'пищевое качество — совокупность свойств продукта, по которым оценивают его соответствие требованиям и назначению', 'world:food/100'),
  ('obj:food_quality', 2, 'fact', 'fact', '', 'Пищевое качество оценивают по измерениям, испытаниям и проверке производственных записей.', 'world:food/100'),
  ('obj:food_sample', 1, 'essential', 'is_a', 'obj:food', 'пищевой образец — часть партии, взятая для проверки свойств продукта', 'world:food/100'),
  ('obj:food_sample', 2, 'fact', 'fact', '', 'Образец должен представлять партию, из которой его взяли.', 'world:food/100'),
  ('obj:food_lab', 1, 'essential', 'is_a', 'obj:place', 'пищевая лаборатория — место, где образцы продуктов исследуют измерениями и испытаниями', 'world:food/100'),
  ('obj:food_lab', 2, 'fact', 'fact', '', 'В пищевой лаборатории результаты проверки записывают и сравнивают с установленными требованиями.', 'world:food/100'),
  ('obj:food_test', 1, 'essential', 'is_a', 'obj:activity', 'пищевое испытание — проверка образца, которая устанавливает измеряемое свойство или соответствие продукта требованию', 'world:food/100'),
  ('obj:food_test', 2, 'fact', 'fact', '', 'Пищевое испытание проводят по установленной методике и с подходящим оборудованием.', 'world:food/100'),
  ('obj:food_thermometer', 1, 'essential', 'is_a', 'obj:device', 'пищевой термометр — прибор для измерения температуры сырья, продукта или оборудования', 'world:food/100'),
  ('obj:food_thermometer', 2, 'fact', 'fact', '', 'Показание термометра проверяют калибровкой перед ответственными измерениями.', 'world:food/100'),
  ('obj:food_scale', 1, 'essential', 'is_a', 'obj:device', 'пищевые весы — прибор для измерения массы сырья, продукта или упаковки', 'world:food/100'),
  ('obj:food_scale', 2, 'fact', 'fact', '', 'Весы устанавливают устойчиво и проверяют перед дозированием продукта.', 'world:food/100'),
  ('obj:food_package', 1, 'essential', 'is_a', 'obj:artifact', 'пищевая упаковка — тара и материал, которые содержат продукт и защищают его при хранении и перевозке', 'world:food/100'),
  ('obj:food_package', 2, 'fact', 'fact', '', 'Упаковка не должна загрязнять продукт и должна сохранять его свойства в установленный срок.', 'world:food/100'),
  ('obj:food_nonconformity', 1, 'essential', 'is_a', 'obj:notion', 'пищевое несоответствие — невыполнение продуктом, процессом или записью установленного требования', 'world:food/100'),
  ('obj:food_nonconformity', 2, 'fact', 'fact', '', 'При несоответствии партию отделяют до решения по результатам проверки.', 'world:food/100'),
  ('obj:food_record', 1, 'essential', 'is_a', 'obj:notion', 'производственная запись — документированное свидетельство о сырье, операции, измерении или результате проверки', 'world:food/100'),
  ('obj:food_record', 2, 'fact', 'fact', '', 'Производственные записи помогают проследить путь партии и подтвердить выполнение контроля.', 'world:food/100'),
  ('obj:food_calibration', 1, 'essential', 'is_a', 'obj:activity', 'пищевая калибровка — сравнение показания прибора с известным значением и установление поправки', 'world:food/100'),
  ('obj:food_calibration', 2, 'fact', 'fact', '', 'Калибровку проводят по установленной процедуре и фиксируют её результат.', 'world:food/100'),
  ('obj:food_measurement', 1, 'essential', 'is_a', 'obj:activity', 'пищевое измерение — получение числового значения свойства сырья, продукта или процесса прибором и методикой', 'world:food/100'),
  ('obj:food_measurement', 2, 'fact', 'fact', '', 'Результат измерения записывают вместе с единицей и условиями получения.', 'world:food/100'),
  ('obj:food_release', 1, 'essential', 'is_a', 'obj:activity', 'пищевой выпуск — разрешение партии к передаче после выполнения требований контроля', 'world:food/100'),
  ('obj:food_release', 2, 'fact', 'fact', '', 'Пищевой выпуск выполняют после проверки результатов и производственных записей.', 'world:food/100');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:food100_sample_taken', 'obj:food_sample', 'sg', 'брать/взять', 'из партия:gen_sg', 0, NULL, 'world:food/100'),
  ('ev:food100_sample_tested', 'obj:food_test', 'sg', 'проверять/проверить', 'образец:acc_sg', 0, NULL, 'world:food/100'),
  ('ev:food100_batch_released', 'obj:food_release', 'sg', 'разрешать/разрешить', 'партия:acc_sg', 0, NULL, 'world:food/100');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:food100_sample_taken', 'ev:food100_sample_tested', 1, 'world:food/100'),
  ('ev:food100_sample_tested', 'ev:food100_batch_released', 1, 'world:food/100');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:pasteurization', 'alternative_temp', 'температура кратковременной пастеризации молока', 72, 1, '°C', 'типичный режим с выдержкой около пятнадцати секунд', 'kb', 'world:food/100 — учебник «Технология молока и молочных продуктов», раздел «Пастеризация молока»'),
  ('obj:pasteurization', 'alternative_hold', 'время выдержки при кратковременной пастеризации', 15, 1, 'с', 'при температуре около семидесяти двух градусов Цельсия', 'kb', 'world:food/100 — учебник «Технология молока и молочных продуктов», раздел «Пастеризация молока»'),
  ('obj:sterilization', 'commercial_temp', 'температура стерилизации пищевого продукта', 121, 1, '°C', 'типичный режим промышленной стерилизации', 'kb', 'world:food/100 — учебник «Технология пищевых производств», раздел «Стерилизация»'),
  ('obj:sterilization', 'commercial_hold', 'время выдержки при стерилизации пищевого продукта', 3, 1, 'мин', 'типичная выдержка при температуре около ста двадцати одного градуса Цельсия', 'kb', 'world:food/100 — учебник «Технология пищевых производств», раздел «Стерилизация»'),
  ('obj:food_freezing', 'storage_temp', 'температура хранения замороженного пищевого продукта', -18, 1, '°C', 'типичная температура хранения замороженной продукции', 'kb', 'world:food/100 — Codex Alimentarius, General Principles of Food Hygiene, CXC 1-1969'),
  ('obj:food_dehydration', 'target_moisture', 'влажность сушёного пищевого продукта', 14, 1, '%', 'типичное целевое значение для сухого продукта', 'kb', 'world:food/100 — учебник «Технология пищевых производств», раздел «Сушка пищевых продуктов»'),
  ('obj:food_canning', 'headspace', 'высота свободного пространства в консервной таре', 10, 1, 'мм', 'типичный технологический зазор под крышкой банки', 'kb', 'world:food/100 — учебник «Технология консервирования пищевых продуктов»'),
  ('obj:food_inspection', 'sample_count', 'число единиц в выборке пищевой партии', 5, 1, 'шт', 'минимальная учебная выборка для проверки однородной партии', 'kb', 'world:food/100 — учебник «Технология пищевых производств», раздел «Контроль качества»'),
  ('obj:food_dosing', 'mass_tolerance', 'допуск массы дозируемой порции', 2, 100, '%', 'типичный технологический допуск при дозировании продукта', 'kb', 'world:food/100 — учебник «Технология пищевых производств», раздел «Дозирование»'),
  ('obj:food_labeling', 'minimum_height', 'минимальная высота цифр маркировки', 12, 10, 'мм', 'типичное значение для читаемой производственной маркировки', 'kb', 'world:food/100 — Технический регламент Таможенного союза ТР ТС 022/2011'),
  ('obj:food_raw_material', 'milk_acidity', 'кислотность сырого коровьего молока', 16, 1, '°Т', 'типичное значение свежего молока при приёмке', 'kb', 'world:food/100 — ГОСТ 31449-2013, молоко коровье сырое. Технические условия'),
  ('obj:food_process', 'record_retention', 'срок хранения производственной записи', 1, 1, 'год', 'минимальный учебный срок хранения записи о партии', 'kb', 'world:food/100 — Codex Alimentarius, General Principles of Food Hygiene, CXC 1-1969');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.food', 'obj:food_quality', 'world:food/100'),
  ('dom:technology.food', 'obj:food_sample', 'world:food/100'),
  ('dom:technology.food', 'obj:food_lab', 'world:food/100'),
  ('dom:technology.food', 'obj:food_test', 'world:food/100'),
  ('dom:technology.food', 'obj:food_thermometer', 'world:food/100'),
  ('dom:technology.food', 'obj:food_scale', 'world:food/100'),
  ('dom:technology.food', 'obj:food_package', 'world:food/100'),
  ('dom:technology.food', 'obj:food_nonconformity', 'world:food/100'),
  ('dom:technology.food', 'obj:food_record', 'world:food/100'),
  ('dom:technology.food', 'obj:food_calibration', 'world:food/100'),
  ('dom:technology.food', 'obj:food_measurement', 'world:food/100'),
  ('dom:technology.food', 'obj:food_release', 'world:food/100');
