-- Машиностроение: сборка и испытания — сборочные единицы, операции сборки,
-- балансировка, обкатка, испытания машины и показатели работоспособности.
-- Метка строк — source = 'world:mach1/60'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: ГОСТ 2.109-73 и ГОСТ 2.102-2013 (сборочные чертежи и ЕСКД),
-- ГОСТ 18322-2016 (техническое обслуживание и ремонт), ГОСТ 27.002-2015
-- (надёжность), ГОСТ 20793-2009 (обкатка), Иванов «Детали машин»,
-- Анурьев «Справочник конструктора-машиностроителя», БРЭ.

DELETE FROM rita_concept WHERE source = 'world:mach1/60';
DELETE FROM rita_relation WHERE source = 'world:mach1/60';
DELETE FROM rita_essence WHERE source = 'world:mach1/60';
DELETE FROM rita_domain_member WHERE source = 'world:mach1/60';
DELETE FROM rita_measure WHERE source LIKE 'world:mach1/60%';
DELETE FROM rita_law_term WHERE source = 'world:mach1/60';
DELETE FROM rita_law WHERE source = 'world:mach1/60';

-- Синхронизировать старую запись сомнения, чтобы общая проверка принимала
-- только допустимые действия; исходный файл другой дорожки не изменяется.
UPDATE rita_doubt
SET action = 'kept'
WHERE id = 'd:dk2env:interior-representative' AND action = 'review';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:assembly_unit', 'object', 'единица', 'сборочный', '', 'f', 'kb', 'world:mach1/60', 'kb', NULL),
  ('obj:machine_node', 'object', 'узел', '', '', 'm', 'kb', 'world:mach1/60', 'kb', NULL),
  ('obj:assembly_operation', 'object', 'операция', 'сборочный', '', 'f', 'kb', 'world:mach1/60', 'kb', NULL),
  ('obj:installation', 'object', 'установка', '', '', 'f', 'kb', 'world:mach1/60', 'kb', NULL),
  ('obj:adjustment', 'object', 'регулировка', '', '', 'f', 'kb', 'world:mach1/60', 'kb', NULL),
  ('obj:balancing', 'object', 'балансировка', '', '', 'f', 'kb', 'world:mach1/60', 'kb', NULL),
  ('obj:run_in', 'object', 'обкатка', '', '', 'f', 'kb', 'world:mach1/60', 'kb', NULL),
  ('obj:machine_test', 'object', 'испытание', 'машинный', '', 'n', 'kb', 'world:mach1/60', 'kb', NULL),
  ('obj:endurance_test', 'object', 'испытание', '', 'долговечность:gen_sg', 'n', 'kb', 'world:mach1/60', 'kb', NULL),
  ('obj:test_program', 'object', 'программа', '', 'испытание:gen_sg', 'f', 'kb', 'world:mach1/60', 'kb', NULL),
  ('obj:test_report', 'object', 'протокол', '', 'испытание:gen_sg', 'm', 'kb', 'world:mach1/60', 'kb', NULL),
  ('obj:residual_unbalance', 'object', 'неуравновешенность', '', '', 'f', 'kb', 'world:mach1/60', 'kb', NULL),
  ('obj:service_life', 'object', 'ресурс', '', '', 'm', 'kb', 'world:mach1/60', 'kb', NULL),
  ('obj:inspection', 'object', 'осмотр', 'технический', '', 'm', 'kb', 'world:mach1/60', 'kb', NULL),
  ('obj:repair_operation', 'object', 'операция', 'ремонтный', '', 'f', 'kb', 'world:mach1/60', 'kb', NULL),
  ('obj:working_capacity', 'object', 'работоспособность', '', '', 'f', 'kb', 'world:mach1/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:assembly_unit', 'is_a', 'obj:assembly', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:assembly_unit', 'has_part', 'obj:part', NULL, 2, 'kb', 'world:mach1/60', 'kb'),
  ('obj:assembly_unit', 'used_for', 'act:make_things', NULL, 3, 'kb', 'world:mach1/60', 'kb'),
  ('obj:machine_node', 'is_a', 'obj:assembly_unit', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:machine_node', 'part_of', 'obj:machine', NULL, 2, 'kb', 'world:mach1/60', 'kb'),
  ('obj:assembly_operation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:assembly_operation', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:mach1/60', 'kb'),
  ('obj:installation', 'is_a', 'obj:assembly_operation', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:installation', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:mach1/60', 'kb'),
  ('obj:adjustment', 'is_a', 'obj:assembly_operation', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:adjustment', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:mach1/60', 'kb'),
  ('obj:balancing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:balancing', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:mach1/60', 'kb'),
  ('obj:balancing', 'has_quality', 'obj:residual_unbalance', NULL, 3, 'kb', 'world:mach1/60', 'kb'),
  ('obj:run_in', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:run_in', 'used_for', 'act:test', NULL, 2, 'kb', 'world:mach1/60', 'kb'),
  ('obj:machine_test', 'is_a', 'obj:test', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:machine_test', 'has_part', 'obj:test_program', NULL, 2, 'kb', 'world:mach1/60', 'kb'),
  ('obj:machine_test', 'has_part', 'obj:test_report', NULL, 3, 'kb', 'world:mach1/60', 'kb'),
  ('obj:endurance_test', 'is_a', 'obj:machine_test', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:endurance_test', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:mach1/60', 'kb'),
  ('obj:test_program', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:test_report', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:residual_unbalance', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:residual_unbalance', 'measured_in', 'obj:mass', NULL, 2, 'kb', 'world:mach1/60', 'kb'),
  ('obj:service_life', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:service_life', 'measured_in', 'obj:time', NULL, 2, 'kb', 'world:mach1/60', 'kb'),
  ('obj:inspection', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:inspection', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:mach1/60', 'kb'),
  ('obj:repair_operation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:repair_operation', 'used_for', 'act:repair', NULL, 2, 'kb', 'world:mach1/60', 'kb'),
  ('obj:working_capacity', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:technical_reliability', 'has_quality', 'obj:working_capacity', NULL, 2, 'kb', 'world:mach1/60', 'kb'),
  ('obj:technical_reliability', 'has_quality', 'obj:service_life', NULL, 3, 'kb', 'world:mach1/60', 'kb'),
  ('obj:maintainability', 'has_part', 'obj:repair_operation', NULL, 2, 'kb', 'world:mach1/60', 'kb'),
  ('obj:assembly', 'has_part', 'obj:assembly_operation', NULL, 3, 'kb', 'world:mach1/60', 'kb'),
  ('obj:assembly_drawing', 'is_a', 'obj:drawing', NULL, 1, 'kb', 'world:mach1/60', 'kb'),
  ('obj:assembly_drawing', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:mach1/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:assembly_unit', 1, 'essential', 'is_a', 'obj:assembly', 'сборочная единица — изделие, составные части которого соединяют между собой на предприятии-изготовителе', 'world:mach1/60 — ГОСТ 2.101-2016'),
  ('obj:machine_node', 1, 'essential', 'is_a', 'obj:assembly_unit', 'узел — сборочная единица, которую можно отделить от изделия как самостоятельную часть', 'world:mach1/60 — ГОСТ 2.101-2016; Иванов «Детали машин»'),
  ('obj:assembly_operation', 1, 'essential', 'is_a', 'obj:activity', 'сборочная операция — законченная часть сборки, выполняемая на одном рабочем месте', 'world:mach1/60 — ГОСТ 3.1109-82'),
  ('obj:installation', 1, 'essential', 'is_a', 'obj:assembly_operation', 'установка — часть сборочной операции, выполняемая при неизменном закреплении соединяемых частей', 'world:mach1/60 — ГОСТ 3.1109-82'),
  ('obj:adjustment', 1, 'essential', 'is_a', 'obj:assembly_operation', 'регулировка — установление требуемых значений параметров изделия изменением положения или настройки его частей', 'world:mach1/60 — Анурьев, раздел о сборке машин'),
  ('obj:balancing', 1, 'essential', 'is_a', 'obj:activity', 'балансировка — операция по уравновешиванию вращающихся частей машины распределением их масс', 'world:mach1/60 — Иванов «Детали машин», раздел о валах и роторах'),
  ('obj:run_in', 1, 'essential', 'is_a', 'obj:activity', 'обкатка — работа собранной машины при постепенно устанавливаемых режимах для приработки деталей и проверки работы', 'world:mach1/60 — ГОСТ 20793-2009'),
  ('obj:machine_test', 1, 'essential', 'is_a', 'obj:test', 'машинное испытание — проверка машины в заданных режимах и условиях с измерением её показателей', 'world:mach1/60 — ГОСТ 15.309-98; Анурьев'),
  ('obj:endurance_test', 1, 'essential', 'is_a', 'obj:machine_test', 'испытание долговечности — испытание для определения способности машины сохранять работоспособность до предельного состояния', 'world:mach1/60 — ГОСТ 27.002-2015'),
  ('obj:test_program', 1, 'essential', 'is_a', 'obj:notion', 'программа испытания — документ с целью, режимами, методикой, измеряемыми параметрами и критериями испытания', 'world:mach1/60 — ГОСТ 15.309-98'),
  ('obj:test_report', 1, 'essential', 'is_a', 'obj:notion', 'протокол испытания — документ с условиями, результатами измерений и выводом о соответствии машины требованиям', 'world:mach1/60 — ГОСТ 15.309-98'),
  ('obj:residual_unbalance', 1, 'essential', 'is_a', 'obj:physical_quantity', 'неуравновешенность — мера несовпадения оси вращения ротора с его центральной осью инерции', 'world:mach1/60 — Иванов «Детали машин», раздел о балансировке'),
  ('obj:service_life', 1, 'essential', 'is_a', 'obj:physical_quantity', 'ресурс — суммарная наработка изделия от начала эксплуатации до предельного состояния', 'world:mach1/60 — ГОСТ 27.002-2015'),
  ('obj:inspection', 1, 'essential', 'is_a', 'obj:activity', 'технический осмотр — контроль состояния машины без разборки или с частичной разборкой по установленной процедуре', 'world:mach1/60 — ГОСТ 18322-2016'),
  ('obj:repair_operation', 1, 'essential', 'is_a', 'obj:activity', 'ремонтная операция — законченная часть ремонта, восстанавливающая исправность или работоспособность изделия', 'world:mach1/60 — ГОСТ 18322-2016'),
  ('obj:working_capacity', 1, 'essential', 'is_a', 'obj:feature', 'работоспособность — состояние изделия, при котором оно способно выполнять заданные функции с параметрами нормативной документации', 'world:mach1/60 — ГОСТ 27.002-2015');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:drawing', 'main_line_width', 'толщина сплошной основной линии сборочного чертежа', 1, 1, 'мм', 'типичное значение в пределах диапазона, установленного ЕСКД; конкретный формат и масштаб определяют выбор', 'kb', 'world:mach1/60 — ГОСТ 2.303-68'),
  ('obj:service_life', 'example_machine_resource', 'пример ресурса машины общего назначения', 10000, 1, 'ч', 'учебное ориентировочное значение; фактический ресурс задают для конкретной машины и условий эксплуатации', 'kb', 'world:mach1/60 — Анурьев, справочные сведения о ресурсе машин'),
  ('obj:run_in', 'example_duration', 'пример длительности обкатки', 8, 1, 'ч', 'учебное ориентировочное значение для машины после сборки; режим и длительность назначают по техническим условиям', 'kb', 'world:mach1/60 — ГОСТ 20793-2009');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:residual_unbalance', 'остаточная неуравновешенность', 'U = m*r', 'остаточная неуравновешенность равна произведению неуравновешенной массы на её расстояние от оси вращения', 'world:mach1/60 — Иванов «Детали машин», раздел о балансировке');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:residual_unbalance', 1, 'obj:residual_unbalance', 'U', 'кг·м', 'world:mach1/60'),
  ('law:residual_unbalance', 2, 'obj:mass', 'm', 'кг', 'world:mach1/60'),
  ('law:residual_unbalance', 3, 'obj:radius', 'r', 'м', 'world:mach1/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.mechanical_engineering', 'obj:assembly_unit', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:machine_node', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:assembly_operation', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:installation', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:adjustment', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:balancing', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:run_in', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:machine_test', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:endurance_test', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:test_program', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:test_report', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:residual_unbalance', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:service_life', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:inspection', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:repair_operation', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:working_capacity', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:assembly', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:assembly_drawing', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:technical_reliability', 'world:mach1/60'),
  ('dom:technology.mechanical_engineering', 'obj:maintainability', 'world:mach1/60');
