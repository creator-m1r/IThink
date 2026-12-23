-- Машиностроение: заготовки и обработка — элементы получения заготовок, режимы
-- резания и базирование. Метка строк — source = 'world:mach1/30'.
-- Источники: Анурьев «Справочник конструктора-машиностроителя», Иванов «Детали машин»,
-- ГОСТ 3.1109-82, ГОСТ 25761-83, ГОСТ 2789-73, справочник технолога-машиностроителя.

DELETE FROM rita_concept WHERE source = 'world:mach1/30';
DELETE FROM rita_relation WHERE source = 'world:mach1/30';
DELETE FROM rita_essence WHERE source = 'world:mach1/30';
DELETE FROM rita_domain_member WHERE source = 'world:mach1/30';
DELETE FROM rita_measure WHERE source LIKE 'world:mach1/30%';
DELETE FROM rita_law_term WHERE source = 'world:mach1/30';
DELETE FROM rita_law WHERE source = 'world:mach1/30';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:casting_mold', 'object', 'форма', 'литейный', '', 'f', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:foundry_pattern', 'object', 'модель', 'литейный', '', 'f', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:casting_core', 'object', 'стержень', 'литейный', '', 'm', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:forged_blank', 'object', 'поковка', '', '', 'f', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:stamping_die', 'object', 'штамп', '', '', 'm', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:rolling_mill', 'object', 'стан', 'прокатный', '', 'm', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:roll', 'object', 'валок', '', '', 'm', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:cutting_zone', 'object', 'зона', '', 'резание:gen_sg', 'f', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:cutting_speed', 'object', 'скорость', '', 'резание:gen_sg', 'f', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:feed_rate', 'object', 'подача', '', '', 'f', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:cutting_depth', 'object', 'глубина', '', 'резание:gen_sg', 'f', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:chip', 'object', 'стружка', '', '', 'f', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:workholding_fixture', 'object', 'приспособление', '', '', 'n', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:locating', 'object', 'базирование', '', '', 'n', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:technological_datum', 'object', 'база', 'технологический', '', 'f', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:measuring_datum', 'object', 'база', 'измерительный', '', 'f', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:cutting_coolant', 'object', 'жидкость', 'смазочно-охлаждающий', '', 'f', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:surface_layer', 'object', 'слой', 'поверхностный', '', 'm', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:rotational_speed', 'object', 'частота', '', 'вращение:gen_sg', 'f', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:feed_per_revolution', 'object', 'подача', '', 'оборот:gen_sg', 'f', 'kb', 'world:mach1/30', 'kb', NULL),
  ('obj:material_removal_rate', 'object', 'производительность', '', 'съём:gen_sg', 'f', 'kb', 'world:mach1/30', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:casting_mold', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:casting_mold', 'has_part', 'obj:casting_core', NULL, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:casting_mold', 'used_for', 'act:make_things', NULL, 3, 'kb', 'world:mach1/30', 'kb'),
  ('obj:foundry_pattern', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:foundry_pattern', 'used_for', 'act:make_things', NULL, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:casting_core', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:casting_core', 'made_of', 'obj:material', NULL, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:forged_blank', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:forged_blank', 'made_of', 'obj:metal', NULL, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:stamping_die', 'is_a', 'obj:tool', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:stamping_die', 'used_for', 'act:process', NULL, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:rolling_mill', 'is_a', 'obj:machine_tool', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:rolling_mill', 'has_part', 'obj:roll', 2, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:roll', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:roll', 'made_of', 'obj:steel', NULL, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:cutting_zone', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:cutting_zone', 'has_part', 'obj:chip', NULL, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:cutting_speed', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:cutting_speed', 'measured_in', 'obj:speed', NULL, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:feed_rate', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:feed_rate', 'measured_in', 'obj:length', NULL, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:cutting_depth', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:cutting_depth', 'measured_in', 'obj:length', NULL, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:chip', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:workholding_fixture', 'is_a', 'obj:tooling', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:workholding_fixture', 'used_for', 'act:fasten', NULL, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:locating', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:locating', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:technological_datum', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:measuring_datum', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:cutting_coolant', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:cutting_coolant', 'used_for', 'act:process', NULL, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:surface_layer', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:rotational_speed', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:rotational_speed', 'measured_in', 'obj:frequency', NULL, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:feed_per_revolution', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:feed_per_revolution', 'measured_in', 'obj:length', NULL, 2, 'kb', 'world:mach1/30', 'kb'),
  ('obj:material_removal_rate', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/30', 'kb'),
  ('obj:material_removal_rate', 'measured_in', 'obj:volume', NULL, 2, 'kb', 'world:mach1/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:casting_mold', 1, 'essential', 'is_a', 'obj:tool', 'литейная форма — устройство с полостью, в которую заливают расплав для получения отливки', 'world:mach1/30 — Анурьев, раздел о литейных заготовках'),
  ('obj:foundry_pattern', 1, 'essential', 'is_a', 'obj:tool', 'литейная модель — приспособление, по которому получают полость литейной формы, соответствующую наружной поверхности отливки', 'world:mach1/30 — Анурьев, раздел о модельной оснастке'),
  ('obj:casting_core', 1, 'essential', 'is_a', 'obj:part', 'литейный стержень — элемент литейной формы, образующий внутреннюю полость или отверстие отливки', 'world:mach1/30 — Анурьев, раздел о стержнях'),
  ('obj:forged_blank', 1, 'essential', 'is_a', 'obj:part', 'поковка — заготовка, полученная ковкой или объёмной штамповкой из исходного металла', 'world:mach1/30 — Анурьев, раздел о поковках'),
  ('obj:stamping_die', 1, 'essential', 'is_a', 'obj:tool', 'штамп — инструмент с рабочими поверхностями, между которыми металлу давлением придают заданную форму', 'world:mach1/30 — БРЭ, статья «Штамповка»'),
  ('obj:rolling_mill', 1, 'essential', 'is_a', 'obj:machine_tool', 'прокатный стан — машина, в которой металл деформируют между вращающимися валками', 'world:mach1/30 — БРЭ, статья «Прокатное производство»'),
  ('obj:roll', 1, 'essential', 'is_a', 'obj:part', 'валок — вращающийся рабочий элемент прокатного стана, передающий металлу давление и движение', 'world:mach1/30 — Анурьев, раздел о прокатном оборудовании'),
  ('obj:cutting_zone', 1, 'essential', 'is_a', 'obj:place', 'зона резания — область контакта режущего инструмента, заготовки и образующейся стружки', 'world:mach1/30 — справочник технолога-машиностроителя'),
  ('obj:cutting_speed', 1, 'essential', 'is_a', 'obj:physical_quantity', 'скорость резания — путь, который проходит точка режущей кромки относительно обрабатываемой поверхности за единицу времени', 'world:mach1/30 — ГОСТ 25761-83'),
  ('obj:feed_rate', 1, 'essential', 'is_a', 'obj:physical_quantity', 'подача — перемещение режущего инструмента или заготовки за один оборот, зуб или единицу времени', 'world:mach1/30 — ГОСТ 25761-83'),
  ('obj:cutting_depth', 1, 'essential', 'is_a', 'obj:physical_quantity', 'глубина резания — размер снимаемого слоя материала, измеренный перпендикулярно обработанной поверхности', 'world:mach1/30 — ГОСТ 25761-83'),
  ('obj:chip', 1, 'essential', 'is_a', 'obj:material', 'стружка — отделившийся при резании деформированный слой материала заготовки', 'world:mach1/30 — ГОСТ 25761-83'),
  ('obj:workholding_fixture', 1, 'essential', 'is_a', 'obj:tooling', 'приспособление — технологическая оснастка для установки, закрепления и направления заготовки или инструмента', 'world:mach1/30 — ГОСТ 3.1109-82'),
  ('obj:locating', 1, 'essential', 'is_a', 'obj:activity', 'базирование — придание заготовке требуемого положения относительно выбранных баз', 'world:mach1/30 — ГОСТ 21495-76'),
  ('obj:technological_datum', 1, 'essential', 'is_a', 'obj:feature', 'технологическая база — поверхность, линия или точка заготовки, используемая для определения её положения при изготовлении', 'world:mach1/30 — ГОСТ 21495-76'),
  ('obj:measuring_datum', 1, 'essential', 'is_a', 'obj:feature', 'измерительная база — поверхность, линия или точка, от которой отсчитывают размер при измерении детали', 'world:mach1/30 — ГОСТ 21495-76'),
  ('obj:cutting_coolant', 1, 'essential', 'is_a', 'obj:material', 'смазочно-охлаждающая жидкость — технологическая жидкость, подаваемая в зону резания для отвода теплоты и уменьшения трения', 'world:mach1/30 — справочник технолога-машиностроителя'),
  ('obj:surface_layer', 1, 'essential', 'is_a', 'obj:part', 'поверхностный слой — часть материала детали, прилегающая к её поверхности и изменённая обработкой или воздействием среды', 'world:mach1/30 — ГОСТ 2789-73'),
  ('obj:rotational_speed', 1, 'essential', 'is_a', 'obj:physical_quantity', 'частота вращения — число полных оборотов тела вокруг оси за единицу времени', 'world:mach1/30 — справочник технолога-машиностроителя'),
  ('obj:feed_per_revolution', 1, 'essential', 'is_a', 'obj:physical_quantity', 'подача оборота — перемещение инструмента относительно заготовки за один оборот шпинделя', 'world:mach1/30 — ГОСТ 25761-83'),
  ('obj:material_removal_rate', 1, 'essential', 'is_a', 'obj:physical_quantity', 'производительность съёма — объём материала, удаляемый обработкой за единицу времени', 'world:mach1/30 — справочник технолога-машиностроителя');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:cutting_speed', 'turning_steel_carbide', 'скорость резания при точении стали твердосплавным резцом', 120, 1, 'м/мин', 'Типичный учебный режим; зависит от марки стали, инструмента, подачи и глубины резания.', 'kb', 'world:mach1/30 — справочник технолога-машиностроителя'),
  ('obj:feed_per_revolution', 'drilling_steel_example', 'подача на оборот при сверлении стали', 1, 5, 'мм/об', 'Ориентировочный пример для спирального сверла; действительный режим зависит от диаметра и точности.', 'kb', 'world:mach1/30 — справочник технолога-машиностроителя'),
  ('obj:cutting_depth', 'rough_turning_example', 'глубина резания при черновом точении', 3, 1, 'мм', 'Учебный пример одного прохода по конструкционной стали.', 'kb', 'world:mach1/30 — справочник технолога-машиностроителя'),
  ('obj:rotational_speed', 'lathe_example', 'частота вращения шпинделя', 10, 1, 'с⁻¹', 'Учебный пример, соответствующий 600 оборотам в минуту.', 'kb', 'world:mach1/30 — Анурьев, справочные режимы обработки');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:machining_cutting_speed', 'скорость резания при вращении', 'v = pi*D*n', 'скорость резания равна произведению числа пи, диаметра вращения и частоты вращения', 'world:mach1/30 — ГОСТ 25761-83; справочник технолога-машиностроителя'),
  ('law:machining_feed', 'минутная подача', 'F = n*f', 'минутная подача равна произведению частоты вращения на подачу за один оборот', 'world:mach1/30 — ГОСТ 25761-83; справочник технолога-машиностроителя');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:machining_cutting_speed', 1, 'obj:cutting_speed', 'v', 'м/с', 'world:mach1/30'),
  ('law:machining_cutting_speed', 2, 'obj:length', 'D', 'м', 'world:mach1/30'),
  ('law:machining_cutting_speed', 3, 'obj:rotational_speed', 'n', 'с⁻¹', 'world:mach1/30'),
  ('law:machining_feed', 1, 'obj:feed_rate', 'F', 'м/с', 'world:mach1/30'),
  ('law:machining_feed', 2, 'obj:rotational_speed', 'n', 'с⁻¹', 'world:mach1/30'),
  ('law:machining_feed', 3, 'obj:feed_per_revolution', 'f', 'м', 'world:mach1/30');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.mechanical_engineering', 'obj:casting_mold', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:foundry_pattern', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:casting_core', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:forged_blank', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:stamping_die', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:rolling_mill', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:roll', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:cutting_zone', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:cutting_speed', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:feed_rate', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:cutting_depth', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:chip', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:workholding_fixture', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:locating', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:technological_datum', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:measuring_datum', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:cutting_coolant', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:surface_layer', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:rotational_speed', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:feed_per_revolution', 'world:mach1/30'),
  ('dom:technology.mechanical_engineering', 'obj:material_removal_rate', 'world:mach1/30');
