-- Машиностроение: станки и оснастка — узлы станка, инструментальная система,
-- обрабатывающий центр, точность и параметры станочной обработки.
-- Метка строк — source = 'world:mach1/40'.
-- Источники: Анурьев «Справочник конструктора-машиностроителя»,
-- Иванов «Детали машин», ГОСТ 25761-83, ГОСТ 2789-73, БРЭ.

DELETE FROM rita_concept WHERE source = 'world:mach1/40';
DELETE FROM rita_relation WHERE source = 'world:mach1/40';
DELETE FROM rita_essence WHERE source = 'world:mach1/40';
DELETE FROM rita_domain_member WHERE source = 'world:mach1/40';
DELETE FROM rita_measure WHERE source LIKE 'world:mach1/40%';
DELETE FROM rita_law_term WHERE source = 'world:mach1/40';
DELETE FROM rita_law WHERE source = 'world:mach1/40';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:machining_center', 'object', 'центр', 'обрабатывающий', '', 'm', 'kb', 'world:mach1/40', 'kb', NULL),
  ('obj:machine_bed', 'object', 'станина', '', 'станок:gen_sg', 'f', 'kb', 'world:mach1/40', 'kb', NULL),
  ('obj:machine_spindle', 'object', 'шпиндель', '', 'станок:gen_sg', 'm', 'kb', 'world:mach1/40', 'kb', NULL),
  ('obj:machine_carriage', 'object', 'суппорт', '', 'станок:gen_sg', 'm', 'kb', 'world:mach1/40', 'kb', NULL),
  ('obj:machine_chuck', 'object', 'патрон', '', 'станок:gen_sg', 'm', 'kb', 'world:mach1/40', 'kb', NULL),
  ('obj:machine_table', 'object', 'стол', '', 'станок:gen_sg', 'm', 'kb', 'world:mach1/40', 'kb', NULL),
  ('obj:tool_holder', 'object', 'державка', 'инструментальный', '', 'f', 'kb', 'world:mach1/40', 'kb', NULL),
  ('obj:cutting_edge', 'object', 'кромка', 'режущий', '', 'f', 'kb', 'world:mach1/40', 'kb', NULL),
  ('obj:grinding_wheel', 'object', 'круг', 'шлифовальный', '', 'm', 'kb', 'world:mach1/40', 'kb', NULL),
  ('obj:tool_mandrel', 'object', 'оправка', 'инструментальный', '', 'f', 'kb', 'world:mach1/40', 'kb', NULL),
  ('obj:workpiece_clamping', 'object', 'закрепление', '', 'заготовка:gen_sg', 'n', 'kb', 'world:mach1/40', 'kb', NULL),
  ('obj:machine_setup', 'object', 'наладка', 'станочный', '', 'f', 'kb', 'world:mach1/40', 'kb', NULL),
  ('obj:machining_accuracy', 'object', 'точность', '', 'обработка:gen_sg', 'f', 'kb', 'world:mach1/40', 'kb', NULL),
  ('obj:machine_coordinate', 'object', 'координата', 'станочный', '', 'f', 'kb', 'world:mach1/40', 'kb', NULL),
  ('obj:control_program', 'object', 'программа', 'управляющий', '', 'f', 'kb', 'world:mach1/40', 'kb', NULL),
  ('obj:tool_life', 'object', 'стойкость', '', 'инструмент:gen_sg', 'f', 'kb', 'world:mach1/40', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:machining_center', 'is_a', 'obj:machine_tool', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machining_center', 'has_part', 'obj:machine_spindle', NULL, 2, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machining_center', 'has_part', 'obj:machine_table', NULL, 3, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machining_center', 'used_for', 'act:process', NULL, 4, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_bed', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_bed', 'part_of', 'obj:machine_tool', NULL, 2, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_bed', 'made_of', 'obj:metal', NULL, 3, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_spindle', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_spindle', 'part_of', 'obj:machine_tool', NULL, 2, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_spindle', 'used_for', 'act:move', NULL, 3, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_carriage', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_carriage', 'part_of', 'obj:machine_tool', NULL, 2, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_carriage', 'used_for', 'act:move', NULL, 3, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_chuck', 'is_a', 'obj:tooling', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_chuck', 'used_for', 'act:fasten', NULL, 2, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_table', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_table', 'part_of', 'obj:machine_tool', NULL, 2, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_table', 'used_for', 'act:fasten', NULL, 3, 'kb', 'world:mach1/40', 'kb'),
  ('obj:tool_holder', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:tool_holder', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:mach1/40', 'kb'),
  ('obj:tool_holder', 'used_for', 'act:fasten', NULL, 3, 'kb', 'world:mach1/40', 'kb'),
  ('obj:cutting_edge', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:cutting_edge', 'part_of', 'obj:cutter', NULL, 2, 'kb', 'world:mach1/40', 'kb'),
  ('obj:cutting_edge', 'used_for', 'act:cut', NULL, 3, 'kb', 'world:mach1/40', 'kb'),
  ('obj:grinding_wheel', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:grinding_wheel', 'made_of', 'obj:material', NULL, 2, 'kb', 'world:mach1/40', 'kb'),
  ('obj:grinding_wheel', 'used_for', 'act:process', NULL, 3, 'kb', 'world:mach1/40', 'kb'),
  ('obj:tool_mandrel', 'is_a', 'obj:tooling', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:tool_mandrel', 'used_for', 'act:fasten', NULL, 2, 'kb', 'world:mach1/40', 'kb'),
  ('obj:workpiece_clamping', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:workpiece_clamping', 'used_for', 'act:fasten', NULL, 2, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_setup', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_setup', 'used_for', 'act:process', NULL, 2, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machining_accuracy', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machining_accuracy', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_coordinate', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:machine_coordinate', 'measured_in', 'obj:length', NULL, 2, 'kb', 'world:mach1/40', 'kb'),
  ('obj:control_program', 'is_a', 'obj:program', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:control_program', 'used_for', 'act:process', NULL, 2, 'kb', 'world:mach1/40', 'kb'),
  ('obj:tool_life', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/40', 'kb'),
  ('obj:tool_life', 'measured_in', 'obj:time', NULL, 2, 'kb', 'world:mach1/40', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:machining_center', 1, 'essential', 'is_a', 'obj:machine_tool', 'обрабатывающий центр — многооперационный станок с автоматической сменой инструмента для последовательного выполнения нескольких операций', 'world:mach1/40 — БРЭ, статья «Обрабатывающий центр»'),
  ('obj:machine_bed', 1, 'essential', 'is_a', 'obj:part', 'станина станка — неподвижная базовая часть станка, на которой размещают его узлы и направляющие', 'world:mach1/40 — Анурьев, раздел о станках'),
  ('obj:machine_spindle', 1, 'essential', 'is_a', 'obj:part', 'шпиндель станка — вращающийся вал станка, который несёт инструмент или заготовку и передаёт крутящий момент', 'world:mach1/40 — Анурьев, раздел о шпиндельных узлах'),
  ('obj:machine_carriage', 1, 'essential', 'is_a', 'obj:part', 'суппорт станка — узел станка, который перемещает режущий инструмент относительно заготовки', 'world:mach1/40 — БРЭ, статья «Станок металлорежущий»'),
  ('obj:machine_chuck', 1, 'essential', 'is_a', 'obj:tooling', 'патрон станка — зажимное приспособление для центрирования и закрепления заготовки или инструмента', 'world:mach1/40 — Анурьев, раздел о станочной оснастке'),
  ('obj:machine_table', 1, 'essential', 'is_a', 'obj:part', 'стол станка — опорная часть станка, на которой устанавливают и закрепляют заготовку или приспособление', 'world:mach1/40 — Анурьев, раздел о станках'),
  ('obj:tool_holder', 1, 'essential', 'is_a', 'obj:tool', 'инструментальная державка — часть инструментальной системы, которая удерживает режущий инструмент и передаёт ему положение', 'world:mach1/40 — Анурьев, раздел о режущем инструменте'),
  ('obj:cutting_edge', 1, 'essential', 'is_a', 'obj:part', 'режущая кромка — линия пересечения передней и задней поверхностей инструмента, снимающая слой материала', 'world:mach1/40 — ГОСТ 25761-83'),
  ('obj:grinding_wheel', 1, 'essential', 'is_a', 'obj:tool', 'шлифовальный круг — абразивный инструмент в форме тела вращения для обработки поверхности', 'world:mach1/40 — БРЭ, статья «Шлифование»'),
  ('obj:tool_mandrel', 1, 'essential', 'is_a', 'obj:tooling', 'инструментальная оправка — приспособление для установки и закрепления режущего инструмента в шпинделе', 'world:mach1/40 — Анурьев, раздел о станочной оснастке'),
  ('obj:workpiece_clamping', 1, 'essential', 'is_a', 'obj:activity', 'закрепление заготовки — фиксация заготовки в приспособлении или патроне для сохранения положения при обработке', 'world:mach1/40 — ГОСТ 3.1109-82'),
  ('obj:machine_setup', 1, 'essential', 'is_a', 'obj:activity', 'станочная наладка — подготовка станка, инструмента и приспособления к выполнению заданной обработки', 'world:mach1/40 — Анурьев, раздел о наладке станков'),
  ('obj:machining_accuracy', 1, 'essential', 'is_a', 'obj:physical_quantity', 'точность обработки — степень соответствия действительных размеров, формы и положения поверхности заданным', 'world:mach1/40 — ГОСТ 2789-73; учебник «Технология машиностроения»'),
  ('obj:machine_coordinate', 1, 'essential', 'is_a', 'obj:physical_quantity', 'станочная координата — числовое положение точки или узла станка относительно принятой системы координат', 'world:mach1/40 — ГОСТ ЕСКД, раздел о системах координат'),
  ('obj:control_program', 1, 'essential', 'is_a', 'obj:program', 'управляющая программа — совокупность команд для автоматического управления движениями и режимами станка', 'world:mach1/40 — ГОСТ ЕСКД, документация для станков с ЧПУ'),
  ('obj:tool_life', 1, 'essential', 'is_a', 'obj:physical_quantity', 'стойкость инструмента — продолжительность работы инструмента до установленного критерия затупления', 'world:mach1/40 — Анурьев, раздел о стойкости инструмента');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:machine_coordinate', 'example_travel', 'пример перемещения по координате станка', 250, 1, 'мм', 'Учебный пример рабочего перемещения по одной координате станка; фактический ход зависит от модели.', 'kb', 'world:mach1/40 — Анурьев, справочные характеристики станков'),
  ('obj:machining_accuracy', 'example_tolerance', 'пример допуска обработки', 10, 1, 'мкм', 'Учебный пример допуска для точной обработки; конкретный допуск задают чертежом и квалитетом.', 'kb', 'world:mach1/40 — ГОСТ 25346-89; учебник «Технология машиностроения»'),
  ('obj:tool_life', 'turning_example', 'пример стойкости резца', 60, 1, 'мин', 'Ориентировочный учебный пример; стойкость зависит от материала инструмента, заготовки и режима резания.', 'kb', 'world:mach1/40 — Анурьев, таблицы стойкости режущего инструмента'),
  ('obj:grinding_wheel', 'peripheral_speed_example', 'окружная скорость шлифовального круга', 30, 1, 'м/с', 'Типичный учебный режим для абразивного круга на керамической связке; допустимую скорость задаёт маркировка круга.', 'kb', 'world:mach1/40 — справочник технолога-машиностроителя');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:machining_power', 'мощность резания', 'P = F_c*v', 'мощность резания равна произведению силы резания на скорость резания', 'world:mach1/40 — Иванов «Детали машин»; справочник технолога-машиностроителя'),
  ('law:spindle_speed_from_cutting_speed', 'частота вращения шпинделя', 'n = 1000*v/(pi*D)', 'частота вращения шпинделя равна скорости резания, умноженной на тысячу и делённой на произведение числа пи и диаметра обработки', 'world:mach1/40 — ГОСТ 25761-83'),
  ('law:tool_life_cutting_speed', 'стойкость инструмента и скорость резания', 'v*T^m = C', 'при принятой модели резания произведение скорости резания в степени показателя стойкости на стойкость инструмента равно постоянной резания', 'world:mach1/40 — справочник технолога-машиностроителя');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:machining_power', 1, 'obj:power', 'P', 'Вт', 'world:mach1/40'),
  ('law:machining_power', 2, 'obj:force', 'F_c', 'Н', 'world:mach1/40'),
  ('law:machining_power', 3, 'obj:cutting_speed', 'v', 'м/с', 'world:mach1/40'),
  ('law:spindle_speed_from_cutting_speed', 1, 'obj:rotational_speed', 'n', 'с⁻¹', 'world:mach1/40'),
  ('law:spindle_speed_from_cutting_speed', 2, 'obj:cutting_speed', 'v', 'м/мин', 'world:mach1/40'),
  ('law:spindle_speed_from_cutting_speed', 3, 'obj:length', 'D', 'мм', 'world:mach1/40'),
  ('law:tool_life_cutting_speed', 1, 'obj:cutting_speed', 'v', 'м/мин', 'world:mach1/40'),
  ('law:tool_life_cutting_speed', 2, 'obj:tool_life', 'T', 'мин', 'world:mach1/40');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.mechanical_engineering', 'obj:machining_center', 'world:mach1/40'),
  ('dom:technology.mechanical_engineering', 'obj:machine_bed', 'world:mach1/40'),
  ('dom:technology.mechanical_engineering', 'obj:machine_spindle', 'world:mach1/40'),
  ('dom:technology.mechanical_engineering', 'obj:machine_carriage', 'world:mach1/40'),
  ('dom:technology.mechanical_engineering', 'obj:machine_chuck', 'world:mach1/40'),
  ('dom:technology.mechanical_engineering', 'obj:machine_table', 'world:mach1/40'),
  ('dom:technology.mechanical_engineering', 'obj:tool_holder', 'world:mach1/40'),
  ('dom:technology.mechanical_engineering', 'obj:cutting_edge', 'world:mach1/40'),
  ('dom:technology.mechanical_engineering', 'obj:grinding_wheel', 'world:mach1/40'),
  ('dom:technology.mechanical_engineering', 'obj:tool_mandrel', 'world:mach1/40'),
  ('dom:technology.mechanical_engineering', 'obj:workpiece_clamping', 'world:mach1/40'),
  ('dom:technology.mechanical_engineering', 'obj:machine_setup', 'world:mach1/40'),
  ('dom:technology.mechanical_engineering', 'obj:machining_accuracy', 'world:mach1/40'),
  ('dom:technology.mechanical_engineering', 'obj:machine_coordinate', 'world:mach1/40'),
  ('dom:technology.mechanical_engineering', 'obj:control_program', 'world:mach1/40'),
  ('dom:technology.mechanical_engineering', 'obj:tool_life', 'world:mach1/40');
