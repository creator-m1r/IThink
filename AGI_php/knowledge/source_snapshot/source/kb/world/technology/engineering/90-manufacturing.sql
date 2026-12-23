-- Инженерия: обработка и соединения — технология изготовления (технология, операция, переход, маршрут,
-- документация, приспособление, контроль качества, брак, чертёж детали, режим резания, припуск, отделка
-- поверхности, измерительный инструмент, штангенциркуль, микрометр), её события и причины, история области
-- после 1995 года. Понятия обработки, станков, инструмента и соединений созданы в файлах 60-machining.sql,
-- 70-connections.sql и 80-machining-causes.sql и здесь только дополняются связями и фактами.
-- Метка строк — source = 'world:engineering/90'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: ГОСТ 3.1109-82 (термины технологических процессов), ГОСТ 14.004-83 (подготовка производства),
-- ГОСТ 2.001-2013 (Единая система конструкторской документации), ГОСТ 2789-73 (шероховатость поверхности),
-- справочник технолога-машиностроителя, учебник «Технология машиностроения», Большая российская энциклопедия,
-- статьи «Технологический процесс», «Обработка металлов резанием», «Метрология»;
-- Encyclopaedia Britannica, статьи «3D printing», «Industry 4.0»; ISO 9001:2015; ASTM F2792-12a.

DELETE FROM rita_concept WHERE source = 'world:engineering/90';
DELETE FROM rita_relation WHERE source = 'world:engineering/90';
DELETE FROM rita_essence WHERE source = 'world:engineering/90';
DELETE FROM rita_domain_member WHERE source = 'world:engineering/90';
DELETE FROM rita_event WHERE source = 'world:engineering/90';
DELETE FROM rita_causal WHERE source = 'world:engineering/90';
DELETE FROM rita_history WHERE source = 'world:engineering/90';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:manufacturing_technology', 'object', 'технология', '', 'изготовление:gen_sg', 'f', 'kb', 'world:engineering/90', 'kb', NULL),
  ('obj:technological_operation', 'object', 'операция', 'технологический', '', 'f', 'kb', 'world:engineering/90', 'kb', NULL),
  ('obj:technological_transition', 'object', 'переход', 'технологический', '', 'm', 'kb', 'world:engineering/90', 'kb', NULL),
  ('obj:technological_route', 'object', 'маршрут', 'технологический', '', 'm', 'kb', 'world:engineering/90', 'kb', NULL),
  ('obj:fixture', 'object', 'приспособление', '', '', 'n', 'kb', 'world:engineering/90', 'kb', NULL),
  ('obj:quality_control', 'object', 'контроль', '', 'качество:gen_sg', 'm', 'kb', 'world:engineering/90', 'kb', NULL),
  ('obj:defect', 'object', 'брак', '', '', 'm', 'kb', 'world:engineering/90', 'kb', NULL),
  ('obj:part_drawing', 'object', 'чертёж', '', 'деталь:gen_sg', 'm', 'kb', 'world:engineering/90', 'kb', NULL),
  ('obj:cutting_mode', 'object', 'режим', '', 'резание:gen_sg', 'm', 'kb', 'world:engineering/90', 'kb', NULL),
  ('obj:allowance', 'object', 'припуск', '', '', 'm', 'kb', 'world:engineering/90', 'kb', NULL),
  ('obj:surface_finishing', 'object', 'отделка', '', 'поверхность:gen_sg', 'f', 'kb', 'world:engineering/90', 'kb', NULL),
  ('obj:measuring_tool', 'object', 'инструмент', 'измерительный', '', 'm', 'kb', 'world:engineering/90', 'kb', NULL),
  ('obj:micrometer', 'object', 'микрометр', '', '', 'm', 'kb', 'world:engineering/90', 'kb', NULL),
  ('obj:technological_documentation', 'object', 'документация', 'технологический', '', 'f', 'kb', 'world:engineering/90', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:manufacturing_technology', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:engineering/90', 'kb'),
  ('obj:manufacturing_technology', 'has_part', 'obj:technological_operation', 1, 2, 'kb', 'world:engineering/90', 'kb'),
  ('obj:manufacturing_technology', 'used_for', 'act:make_things', NULL, 3, 'kb', 'world:engineering/90', 'kb'),
  ('obj:technological_operation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:engineering/90', 'kb'),
  ('obj:technological_operation', 'part_of', 'obj:manufacturing_technology', NULL, 2, 'kb', 'world:engineering/90', 'kb'),
  ('obj:technological_operation', 'has_part', 'obj:technological_transition', 1, 3, 'kb', 'world:engineering/90', 'kb'),
  ('obj:technological_operation', 'used_for', 'act:process', NULL, 4, 'kb', 'world:engineering/90', 'kb'),
  ('obj:technological_transition', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:engineering/90', 'kb'),
  ('obj:technological_transition', 'part_of', 'obj:technological_operation', NULL, 2, 'kb', 'world:engineering/90', 'kb'),
  ('obj:technological_transition', 'used_for', 'act:process', NULL, 3, 'kb', 'world:engineering/90', 'kb'),
  ('obj:technological_route', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:engineering/90', 'kb'),
  ('obj:technological_route', 'has_part', 'obj:technological_operation', 1, 2, 'kb', 'world:engineering/90', 'kb'),
  ('obj:technological_route', 'used_for', 'act:make_things', NULL, 3, 'kb', 'world:engineering/90', 'kb'),
  ('obj:fixture', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:engineering/90', 'kb'),
  ('obj:fixture', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:engineering/90', 'kb'),
  ('obj:fixture', 'part_of', 'obj:tooling', NULL, 3, 'kb', 'world:engineering/90', 'kb'),
  ('obj:fixture', 'used_for', 'act:process', NULL, 4, 'kb', 'world:engineering/90', 'kb'),
  ('obj:quality_control', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:engineering/90', 'kb'),
  ('obj:quality_control', 'has_part', 'obj:measuring_tool', 1, 2, 'kb', 'world:engineering/90', 'kb'),
  ('obj:quality_control', 'part_of', 'obj:manufacturing_technology', NULL, 3, 'kb', 'world:engineering/90', 'kb'),
  ('obj:quality_control', 'used_for', 'act:measure', NULL, 4, 'kb', 'world:engineering/90', 'kb'),
  ('obj:defect', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:engineering/90', 'kb'),
  ('obj:part_drawing', 'is_a', 'obj:drawing', NULL, 1, 'kb', 'world:engineering/90', 'kb'),
  ('obj:part_drawing', 'part_of', 'obj:technological_documentation', NULL, 2, 'kb', 'world:engineering/90', 'kb'),
  ('obj:part_drawing', 'used_for', 'act:make_things', NULL, 3, 'kb', 'world:engineering/90', 'kb'),
  ('obj:cutting_mode', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:engineering/90', 'kb'),
  ('obj:cutting_mode', 'used_for', 'act:cut', NULL, 2, 'kb', 'world:engineering/90', 'kb'),
  ('obj:allowance', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:engineering/90', 'kb'),
  ('obj:allowance', 'used_for', 'act:process', NULL, 2, 'kb', 'world:engineering/90', 'kb'),
  ('obj:surface_finishing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:engineering/90', 'kb'),
  ('obj:surface_finishing', 'part_of', 'obj:manufacturing_technology', NULL, 2, 'kb', 'world:engineering/90', 'kb'),
  ('obj:surface_finishing', 'used_for', 'act:process', NULL, 3, 'kb', 'world:engineering/90', 'kb'),
  ('obj:measuring_tool', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:engineering/90', 'kb'),
  ('obj:measuring_tool', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:engineering/90', 'kb'),
  ('obj:measuring_tool', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:engineering/90', 'kb'),
  ('obj:caliper', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:engineering/90', 'kb'),
  ('obj:caliper', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:engineering/90', 'kb'),
  ('obj:micrometer', 'is_a', 'obj:measuring_tool', NULL, 1, 'kb', 'world:engineering/90', 'kb'),
  ('obj:micrometer', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:engineering/90', 'kb'),
  ('obj:micrometer', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:engineering/90', 'kb'),
  ('obj:technological_documentation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:engineering/90', 'kb'),
  ('obj:technological_documentation', 'has_part', 'obj:part_drawing', 1, 2, 'kb', 'world:engineering/90', 'kb'),
  ('obj:technological_documentation', 'part_of', 'obj:manufacturing_technology', NULL, 3, 'kb', 'world:engineering/90', 'kb'),
  ('obj:technological_documentation', 'used_for', 'act:make_things', NULL, 4, 'kb', 'world:engineering/90', 'kb'),
  ('obj:technological_process', 'has_part', 'obj:technological_operation', 1, 3, 'kb', 'world:engineering/90', 'kb'),
  ('obj:tooling', 'has_part', 'obj:fixture', 1, 3, 'kb', 'world:engineering/90', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:manufacturing_technology', 1, 'essential', 'is_a', 'obj:activity', 'технология изготовления — последовательность способов и приёмов, по которым из заготовки получают готовое изделие', 'world:engineering/90'),
  ('obj:manufacturing_technology', 2, 'fact', 'fact', '', 'Технологию изготовления записывают в технологических картах, где указывают операции, переходы и режимы.', 'world:engineering/90'),
  ('obj:technological_operation', 1, 'essential', 'is_a', 'obj:activity', 'технологическая операция — законченная часть технологического процесса, которую выполняют на одном рабочем месте', 'world:engineering/90'),
  ('obj:technological_operation', 2, 'fact', 'fact', '', 'Технологическую операцию делят на переходы, а её название дают по применяемому методу обработки.', 'world:engineering/90'),
  ('obj:technological_transition', 1, 'essential', 'is_a', 'obj:activity', 'технологический переход — законченная часть операции, которую выполняют одним инструментом над одной или несколькими поверхностями при неизменном режиме', 'world:engineering/90'),
  ('obj:technological_transition', 2, 'fact', 'fact', '', 'Технологический переход может состоять из нескольких рабочих ходов, если слой материала снимают за несколько проходов.', 'world:engineering/90'),
  ('obj:technological_route', 1, 'essential', 'is_a', 'obj:order', 'технологический маршрут — порядок выполнения операций изготовления детали', 'world:engineering/90'),
  ('obj:technological_route', 2, 'fact', 'fact', '', 'Технологический маршрут составляют до начала обработки, чтобы задать последовательность операций и выбрать оборудование.', 'world:engineering/90'),
  ('obj:fixture', 1, 'essential', 'is_a', 'obj:tool', 'приспособление — устройство, которое устанавливает и закрепляет заготовку на станке', 'world:engineering/90'),
  ('obj:fixture', 2, 'fact', 'fact', '', 'Приспособление сокращает время установки заготовки и повышает точность обработки.', 'world:engineering/90'),
  ('obj:quality_control', 1, 'essential', 'is_a', 'obj:activity', 'контроль качества — проверка соответствия изделия чертежу и техническим требованиям', 'world:engineering/90'),
  ('obj:quality_control', 2, 'fact', 'fact', '', 'При контроле качества измеряют размеры, проверяют форму, шероховатость и отсутствие дефектов.', 'world:engineering/90'),
  ('obj:defect', 1, 'essential', 'is_a', 'obj:artifact', 'брак — изделие с недопустимым отклонением от установленных требований', 'world:engineering/90'),
  ('obj:defect', 2, 'fact', 'fact', '', 'Брак отделяют от годных деталей и учитывают, чтобы найти причину отклонения.', 'world:engineering/90'),
  ('obj:part_drawing', 1, 'essential', 'is_a', 'obj:drawing', 'чертёж детали — чертёж одной детали с указанием её размеров, допусков, шероховатости и материала', 'world:engineering/90'),
  ('obj:part_drawing', 2, 'fact', 'fact', '', 'Чертёж детали выполняют по правилам Единой системы конструкторской документации.', 'world:engineering/90'),
  ('obj:cutting_mode', 1, 'essential', 'is_a', 'obj:notion', 'режим резания — сочетание скорости резания, подачи и глубины резания', 'world:engineering/90'),
  ('obj:cutting_mode', 2, 'fact', 'fact', '', 'Режим резания выбирают по материалу заготовки, материалу инструмента и требуемой шероховатости.', 'world:engineering/90'),
  ('obj:allowance', 1, 'essential', 'is_a', 'obj:physical_quantity', 'припуск — слой материала, который снимают с заготовки обработкой, чтобы получить размер по чертежу', 'world:engineering/90'),
  ('obj:allowance', 2, 'fact', 'fact', '', 'Припуск оставляют на заготовке заранее, а после обработки его удаляют за один или несколько проходов.', 'world:engineering/90'),
  ('obj:surface_finishing', 1, 'essential', 'is_a', 'obj:activity', 'отделка поверхности — обработка, которая придаёт поверхности заданные свойства и внешний вид', 'world:engineering/90'),
  ('obj:surface_finishing', 2, 'fact', 'fact', '', 'Отделку поверхности выполняют после основной обработки, чтобы получить заданную шероховатость.', 'world:engineering/90'),
  ('obj:measuring_tool', 1, 'essential', 'is_a', 'obj:tool', 'измерительный инструмент — инструмент для определения размеров и отклонений детали', 'world:engineering/90'),
  ('obj:measuring_tool', 2, 'fact', 'fact', '', 'Измерительный инструмент выбирают по требуемой точности и размеру измеряемой детали.', 'world:engineering/90'),
  ('obj:micrometer', 1, 'essential', 'is_a', 'obj:measuring_tool', 'микрометр — измерительный инструмент с винтовой парой для точного измерения наружных размеров', 'world:engineering/90'),
  ('obj:micrometer', 2, 'fact', 'fact', '', 'Микрометр применяют для точного измерения наружных размеров деталей; его цену деления выбирают по типу прибора.', 'world:engineering/90'),
  ('obj:technological_documentation', 1, 'essential', 'is_a', 'obj:notion', 'технологическая документация — комплект документов, по которым выполняют технологический процесс', 'world:engineering/90'),
  ('obj:technological_documentation', 2, 'fact', 'fact', '', 'Технологическая документация содержит карты, эскизы и указания, по которым изготовляют изделие.', 'world:engineering/90'),
  ('obj:lathe', 2, 'fact', 'fact', '', 'В 1797 году Генри Модсли построил токарный станок с механическим суппортом, который позволил нарезать резьбу с высокой точностью.', 'world:engineering/90'),
  ('obj:thread', 3, 'fact', 'fact', '', 'В 1841 году Джозеф Уитворт предложил единый стандарт дюймовой резьбы, который получил его имя.', 'world:engineering/90'),
  ('obj:cnc_machine', 3, 'fact', 'fact', '', 'В 1952 году в Массачусетском технологическом институте показали первый фрезерный станок с числовым программным управлением.', 'world:engineering/90');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.engineering', 'obj:manufacturing_technology', 'world:engineering/90'),
  ('dom:technology.engineering', 'obj:technological_operation', 'world:engineering/90'),
  ('dom:technology.engineering', 'obj:technological_transition', 'world:engineering/90'),
  ('dom:technology.engineering', 'obj:technological_route', 'world:engineering/90'),
  ('dom:technology.engineering', 'obj:fixture', 'world:engineering/90'),
  ('dom:technology.engineering', 'obj:quality_control', 'world:engineering/90'),
  ('dom:technology.engineering', 'obj:defect', 'world:engineering/90'),
  ('dom:technology.engineering', 'obj:part_drawing', 'world:engineering/90'),
  ('dom:technology.engineering', 'obj:cutting_mode', 'world:engineering/90'),
  ('dom:technology.engineering', 'obj:allowance', 'world:engineering/90'),
  ('dom:technology.engineering', 'obj:surface_finishing', 'world:engineering/90'),
  ('dom:technology.engineering', 'obj:measuring_tool', 'world:engineering/90'),
  ('dom:technology.engineering', 'obj:caliper', 'world:engineering/90'),
  ('dom:technology.engineering', 'obj:micrometer', 'world:engineering/90'),
  ('dom:technology.engineering', 'obj:technological_documentation', 'world:engineering/90');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:route_composed', 'obj:engineer', 'sg', 'составлять/составить', 'маршрут:acc_sg', 0, NULL, 'world:engineering/90'),
  ('ev:documentation_issued', 'obj:technological_documentation', 'sg', 'оформляться/оформиться', '', 0, NULL, 'world:engineering/90'),
  ('ev:cutting_mode_set', 'obj:cutting_mode', 'sg', 'задаваться/задаться', '', 0, NULL, 'world:engineering/90'),
  ('ev:operation_starts', 'obj:technological_operation', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:engineering/90'),
  ('ev:fixture_clamps', 'obj:fixture', 'sg', 'закреплять/закрепить', 'заготовка:acc_sg', 0, NULL, 'world:engineering/90'),
  ('ev:allowance_removed', 'obj:allowance', 'sg', 'сниматься/сняться', '', 0, NULL, 'world:engineering/90'),
  ('ev:transition_ends', 'obj:technological_transition', 'sg', 'заканчиваться/закончиться', '', 0, NULL, 'world:engineering/90'),
  ('ev:surface_finishing_done', 'obj:surface_finishing', 'sg', 'выполняться/выполниться', '', 0, NULL, 'world:engineering/90'),
  ('ev:operation_completed', 'obj:technological_operation', 'sg', 'заканчиваться/закончиться', '', 0, NULL, 'world:engineering/90'),
  ('ev:quality_control_done', 'obj:quality_control', 'sg', 'выполняться/выполниться', '', 0, NULL, 'world:engineering/90'),
  ('ev:dimension_measured', 'obj:caliper', 'sg', 'измерять/измерить', 'размер:acc_sg', 0, NULL, 'world:engineering/90'),
  ('ev:defect_appears', 'obj:defect', 'sg', 'появляться/появиться', '', 0, NULL, 'world:engineering/90'),
  ('ev:defect_found', 'obj:defect', 'sg', 'обнаруживаться/обнаружиться', '', 0, NULL, 'world:engineering/90'),
  ('ev:accuracy_decreases', 'word:точность', 'sg', 'снижаться/снизиться', '', 0, NULL, 'world:engineering/90');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:route_composed', 'ev:documentation_issued', 1, 'world:engineering/90'),
  ('ev:documentation_issued', 'ev:operation_starts', 1, 'world:engineering/90'),
  ('ev:operation_starts', 'ev:cutting_mode_set', 1, 'world:engineering/90'),
  ('ev:operation_starts', 'ev:fixture_clamps', 2, 'world:engineering/90'),
  ('ev:cutting_mode_set', 'ev:allowance_removed', 1, 'world:engineering/90'),
  ('ev:fixture_clamps', 'ev:allowance_removed', 2, 'world:engineering/90'),
  ('ev:allowance_removed', 'ev:transition_ends', 1, 'world:engineering/90'),
  ('ev:allowance_removed', 'ev:surface_finishing_done', 2, 'world:engineering/90'),
  ('ev:transition_ends', 'ev:operation_completed', 1, 'world:engineering/90'),
  ('ev:surface_finishing_done', 'ev:operation_completed', 2, 'world:engineering/90'),
  ('ev:operation_completed', 'ev:quality_control_done', 1, 'world:engineering/90'),
  ('ev:quality_control_done', 'ev:dimension_measured', 1, 'world:engineering/90'),
  ('ev:dimension_measured', 'ev:defect_found', 1, 'world:engineering/90'),
  ('ev:defect_appears', 'ev:defect_found', 2, 'world:engineering/90'),
  ('ev:fraise_wears', 'ev:accuracy_decreases', 1, 'world:engineering/90'),
  ('ev:accuracy_decreases', 'ev:defect_appears', 1, 'world:engineering/90'),
  ('ev:vibration_starts', 'ev:defect_appears', 2, 'world:engineering/90');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.engineering', 14, 2005, '2005', 'В 2005 году Эдриан Боуэр начал проект RepRap — открытую разработку трёхмерного принтера, который может воспроизводить собственные детали.', 'obj:manufacturing_technology', 'world:engineering/90 — Encyclopaedia Britannica, статья «3D printing»'),
  ('dom:technology.engineering', 15, 2009, '2009', 'В 2009 году в ASTM International образовали комитет F42, который начал разрабатывать стандарты для аддитивного производства.', 'obj:manufacturing_technology', 'world:engineering/90 — ASTM International, комитет F42 по аддитивным технологиям'),
  ('dom:technology.engineering', 16, 2011, '2011', 'В 2011 году на Ганноверской выставке представили понятие «Индустрия 4.0» — объединение производства с цифровыми сетями и вычислительными системами.', 'obj:manufacturing_technology', 'world:engineering/90 — Encyclopaedia Britannica, статья «Industry 4.0»'),
  ('dom:technology.engineering', 17, 2012, '2012', 'В 2012 году ASTM International выпустила стандарт ASTM F2792, который ввёл единые термины для аддитивного производства.', 'obj:technological_documentation', 'world:engineering/90 — ASTM International, стандарт ASTM F2792-12a'),
  ('dom:technology.engineering', 18, 2014, '2014', 'В 2014 году на выставке в Чикаго напечатали и показали автомобиль Strati, кузов которого изготовили послойным нанесением материала.', 'obj:manufacturing_technology', 'world:engineering/90 — Encyclopaedia Britannica, статья «3D printing»'),
  ('dom:technology.engineering', 19, 2015, '2015', 'В 2015 году Международная организация по стандартизации выпустила новую редакцию стандарта ISO 9001 о системе менеджмента качества.', 'obj:quality_control', 'world:engineering/90 — ISO, стандарт ISO 9001:2015'),
  ('dom:technology.engineering', 20, 2016, '2016', 'В 2016 году в испанском городе Алькобендас открыли первый пешеходный мост, напечатанный послойно из бетонной смеси.', 'obj:manufacturing_technology', 'world:engineering/90 — Encyclopaedia Britannica, статья «3D printing»'),
  ('dom:technology.engineering', 21, 2021, '2021', 'В 2021 году в Амстердаме открыли стальной пешеходный мост, напечатанный послойно из металла.', 'obj:manufacturing_technology', 'world:engineering/90 — MX3D, сообщение об открытии напечатанного моста в Амстердаме');
