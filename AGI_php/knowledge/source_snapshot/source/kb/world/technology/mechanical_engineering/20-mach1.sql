-- Машиностроение: детали машин и соединения — конструктивные элементы и расчётные
-- понятия, дополняющие базовые детали, передачи и соединения из world:machines и world:engineering.
-- Метка строк — source = 'world:mach1/20'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Иванов «Детали машин», Анурьев «Справочник конструктора-машиностроителя»,
-- ГОСТ 16530-83, ГОСТ 23360-78, Большая российская энциклопедия.

DELETE FROM rita_concept WHERE source = 'world:mach1/20';
DELETE FROM rita_relation WHERE source = 'world:mach1/20';
DELETE FROM rita_essence WHERE source = 'world:mach1/20';
DELETE FROM rita_domain_member WHERE source = 'world:mach1/20';
DELETE FROM rita_measure WHERE source LIKE 'world:mach1/20%';
DELETE FROM rita_law_term WHERE source = 'world:mach1/20';
DELETE FROM rita_law WHERE source = 'world:mach1/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:shaft_shoulder', 'object', 'ступень', '', 'вал:gen_sg', 'f', 'kb', 'world:mach1/20', 'kb', NULL),
  ('obj:coupling_half', 'object', 'полумуфта', '', '', 'f', 'kb', 'world:mach1/20', 'kb', NULL),
  ('obj:flexible_coupling', 'object', 'муфта', 'упругий', '', 'f', 'kb', 'world:mach1/20', 'kb', NULL),
  ('obj:rigid_coupling', 'object', 'муфта', 'жёсткий', '', 'f', 'kb', 'world:mach1/20', 'kb', NULL),
  ('obj:gear_module', 'object', 'модуль', 'зубчатый', '', 'm', 'kb', 'world:mach1/20', 'kb', NULL),
  ('obj:gear_pitch', 'object', 'шаг', 'окружной', '', 'm', 'kb', 'world:mach1/20', 'kb', NULL),
  ('obj:gear_contact_ratio', 'object', 'коэффициент', 'торцевой', 'перекрытие:gen_sg', 'm', 'kb', 'world:mach1/20', 'kb', NULL),
  ('obj:belt_tension', 'object', 'натяжение', '', 'ремень:gen_sg', 'n', 'kb', 'world:mach1/20', 'kb', NULL),
  ('obj:chain_tension', 'object', 'натяжение', '', 'цепь:gen_sg', 'n', 'kb', 'world:mach1/20', 'kb', NULL),
  ('obj:shaft_diameter', 'object', 'диаметр', '', 'вал:gen_sg', 'm', 'kb', 'world:mach1/20', 'kb', NULL),
  ('obj:bearing_clearance', 'object', 'зазор', '', 'подшипник:gen_sg', 'm', 'kb', 'world:mach1/20', 'kb', NULL),
  ('obj:joint_preload', 'object', 'натяжение', 'предварительный', '', 'n', 'kb', 'world:mach1/20', 'kb', NULL),
  ('obj:safety_factor', 'object', 'коэффициент', '', 'запас:gen_sg', 'm', 'kb', 'world:mach1/20', 'kb', NULL),
  ('obj:contact_stress', 'object', 'напряжение', 'контактный', '', 'n', 'kb', 'world:mach1/20', 'kb', NULL),
  ('obj:fatigue_limit', 'object', 'предел', '', 'выносливость:gen_sg', 'm', 'kb', 'world:mach1/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:shaft_shoulder', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:mach1/20', 'kb'),
  ('obj:shaft_shoulder', 'part_of', 'obj:shaft', NULL, 2, 'kb', 'world:mach1/20', 'kb'),
  ('obj:shaft_shoulder', 'used_for', 'act:fasten', NULL, 3, 'kb', 'world:mach1/20', 'kb'),
  ('obj:coupling_half', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:mach1/20', 'kb'),
  ('obj:coupling_half', 'part_of', 'obj:coupling', NULL, 2, 'kb', 'world:mach1/20', 'kb'),
  ('obj:coupling_half', 'made_of', 'obj:steel', NULL, 3, 'kb', 'world:mach1/20', 'kb'),
  ('obj:flexible_coupling', 'is_a', 'obj:coupling', NULL, 1, 'kb', 'world:mach1/20', 'kb'),
  ('obj:flexible_coupling', 'has_part', 'obj:coupling_half', 2, 2, 'kb', 'world:mach1/20', 'kb'),
  ('obj:flexible_coupling', 'used_for', 'act:move', NULL, 3, 'kb', 'world:mach1/20', 'kb'),
  ('obj:flexible_coupling', 'has_quality', 'obj:torque', NULL, 4, 'kb', 'world:mach1/20', 'kb'),
  ('obj:rigid_coupling', 'is_a', 'obj:coupling', NULL, 1, 'kb', 'world:mach1/20', 'kb'),
  ('obj:rigid_coupling', 'has_part', 'obj:coupling_half', 2, 2, 'kb', 'world:mach1/20', 'kb'),
  ('obj:gear_module', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/20', 'kb'),
  ('obj:gear_module', 'used_for', 'act:design', NULL, 2, 'kb', 'world:mach1/20', 'kb'),
  ('obj:gear_pitch', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/20', 'kb'),
  ('obj:gear_pitch', 'measured_in', 'obj:length', NULL, 2, 'kb', 'world:mach1/20', 'kb'),
  ('obj:gear_pitch', 'used_for', 'act:design', NULL, 3, 'kb', 'world:mach1/20', 'kb'),
  ('obj:gear_contact_ratio', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/20', 'kb'),
  ('obj:gear_contact_ratio', 'used_for', 'act:design', NULL, 2, 'kb', 'world:mach1/20', 'kb'),
  ('obj:belt_tension', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/20', 'kb'),
  ('obj:belt_tension', 'measured_in', 'obj:force', NULL, 2, 'kb', 'world:mach1/20', 'kb'),
  ('obj:belt_tension', 'used_for', 'act:design', NULL, 3, 'kb', 'world:mach1/20', 'kb'),
  ('obj:chain_tension', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/20', 'kb'),
  ('obj:chain_tension', 'measured_in', 'obj:force', NULL, 2, 'kb', 'world:mach1/20', 'kb'),
  ('obj:chain_tension', 'used_for', 'act:design', NULL, 3, 'kb', 'world:mach1/20', 'kb'),
  ('obj:shaft_diameter', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/20', 'kb'),
  ('obj:shaft_diameter', 'measured_in', 'obj:length', NULL, 2, 'kb', 'world:mach1/20', 'kb'),
  ('obj:shaft_diameter', 'has_quality', 'obj:shaft', NULL, 3, 'kb', 'world:mach1/20', 'kb'),
  ('obj:bearing_clearance', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/20', 'kb'),
  ('obj:bearing_clearance', 'measured_in', 'obj:length', NULL, 2, 'kb', 'world:mach1/20', 'kb'),
  ('obj:bearing_clearance', 'has_quality', 'obj:bearing', NULL, 3, 'kb', 'world:mach1/20', 'kb'),
  ('obj:joint_preload', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/20', 'kb'),
  ('obj:joint_preload', 'measured_in', 'obj:force', NULL, 2, 'kb', 'world:mach1/20', 'kb'),
  ('obj:joint_preload', 'has_quality', 'obj:joint', NULL, 3, 'kb', 'world:mach1/20', 'kb'),
  ('obj:safety_factor', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/20', 'kb'),
  ('obj:safety_factor', 'used_for', 'act:design', NULL, 2, 'kb', 'world:mach1/20', 'kb'),
  ('obj:contact_stress', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/20', 'kb'),
  ('obj:contact_stress', 'measured_in', 'obj:force', NULL, 2, 'kb', 'world:mach1/20', 'kb'),
  ('obj:contact_stress', 'has_quality', 'obj:gear', NULL, 3, 'kb', 'world:mach1/20', 'kb'),
  ('obj:fatigue_limit', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/20', 'kb'),
  ('obj:fatigue_limit', 'measured_in', 'obj:force', NULL, 2, 'kb', 'world:mach1/20', 'kb'),
  ('obj:fatigue_limit', 'has_quality', 'obj:shaft', NULL, 3, 'kb', 'world:mach1/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:shaft_shoulder', 1, 'essential', 'is_a', 'obj:part', 'ступень вала — участок вала между соседними изменениями диаметра, образующий опорную или присоединительную поверхность', 'world:mach1/20 — Иванов «Детали машин», раздел о валах'),
  ('obj:coupling_half', 1, 'essential', 'is_a', 'obj:part', 'полумуфта — часть муфты, закрепляемая на одном из соединяемых валов и передающая ему крутящий момент', 'world:mach1/20 — Иванов «Детали машин», раздел о муфтах'),
  ('obj:flexible_coupling', 1, 'essential', 'is_a', 'obj:coupling', 'упругая муфта — муфта с упругим элементом, которая передаёт момент и смягчает толчки между валами', 'world:mach1/20 — Анурьев, справочник конструктора-машиностроителя'),
  ('obj:rigid_coupling', 1, 'essential', 'is_a', 'obj:coupling', 'жёсткая муфта — муфта, соединяющая валы без упругого элемента и не допускающая заметной несоосности', 'world:mach1/20 — Иванов «Детали машин», раздел о муфтах'),
  ('obj:gear_module', 1, 'essential', 'is_a', 'obj:physical_quantity', 'зубчатый модуль — отношение делительного диаметра зубчатого колеса к числу его зубьев', 'world:mach1/20 — ГОСТ 16530-83 «Передачи зубчатые. Термины и определения»'),
  ('obj:gear_pitch', 1, 'essential', 'is_a', 'obj:physical_quantity', 'окружной шаг — длина дуги делительной окружности между одноимёнными точками соседних зубьев', 'world:mach1/20 — ГОСТ 16530-83 «Передачи зубчатые. Термины и определения»'),
  ('obj:gear_contact_ratio', 1, 'essential', 'is_a', 'obj:physical_quantity', 'торцевой коэффициент перекрытия — среднее число пар зубьев, одновременно находящихся в зацеплении', 'world:mach1/20 — Иванов «Детали машин», раздел о зубчатых передачах'),
  ('obj:belt_tension', 1, 'essential', 'is_a', 'obj:physical_quantity', 'натяжение ремня — сила, действующая вдоль ветви ремня и создающая его прижатие к шкиву', 'world:mach1/20 — Иванов «Детали машин», раздел о ремённых передачах'),
  ('obj:chain_tension', 1, 'essential', 'is_a', 'obj:physical_quantity', 'натяжение цепи — сила в ветви цепи, возникающая при передаче тягового усилия', 'world:mach1/20 — Иванов «Детали машин», раздел о цепных передачах'),
  ('obj:shaft_diameter', 1, 'essential', 'is_a', 'obj:physical_quantity', 'диаметр вала — размер поперечного сечения вала, используемый при его расчёте и выборе посадки', 'world:mach1/20 — Иванов «Детали машин», раздел о расчёте валов'),
  ('obj:bearing_clearance', 1, 'essential', 'is_a', 'obj:physical_quantity', 'зазор подшипника — разность размеров, допускающая относительное перемещение сопряжённых поверхностей подшипника', 'world:mach1/20 — ГОСТ 24810-2013 «Подшипники качения. Внутренние зазоры»'),
  ('obj:joint_preload', 1, 'essential', 'is_a', 'obj:physical_quantity', 'предварительное натяжение — начальная сила стяжки соединения до приложения рабочей нагрузки', 'world:mach1/20 — Иванов «Детали машин», раздел о резьбовых соединениях'),
  ('obj:safety_factor', 1, 'essential', 'is_a', 'obj:physical_quantity', 'коэффициент запаса — отношение предельного значения несущей способности к расчётному значению нагрузки или напряжения', 'world:mach1/20 — Анурьев, справочник конструктора-машиностроителя'),
  ('obj:contact_stress', 1, 'essential', 'is_a', 'obj:physical_quantity', 'контактное напряжение — напряжение, возникающее в зоне соприкосновения нагруженных поверхностей деталей', 'world:mach1/20 — Иванов «Детали машин», раздел о зубчатых передачах'),
  ('obj:fatigue_limit', 1, 'essential', 'is_a', 'obj:physical_quantity', 'предел выносливости — наибольшее напряжение, которое материал выдерживает при заданном числе циклов без усталостного разрушения', 'world:mach1/20 — Анурьев, справочник конструктора-машиностроителя');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:gear_module', 'standard_example', 'пример стандартного модуля зубчатого колеса', 2, 1, 'мм', 'Учебный пример для цилиндрической передачи; действительный модуль выбирают расчётом и стандартным рядом.', 'kb', 'world:mach1/20 — ГОСТ 9563-60 «Передачи зубчатые. Модули»'),
  ('obj:gear_pitch', 'example_pitch', 'окружной шаг при модуле 2 мм', 6283185, 1000000, 'мм', 'Получено по формуле p = пи*m для модуля 2 мм; значение округлено в записи до 6 знаков.', 'kb', 'world:mach1/20 — ГОСТ 16530-83; учебник «Детали машин»'),
  ('obj:bearing_clearance', 'example_clearance', 'пример радиального зазора', 20, 1000, 'мм', 'Ориентировочный учебный пример для подшипника малого типоразмера; фактический зазор задаётся стандартом и типоразмером.', 'kb', 'world:mach1/20 — ГОСТ 24810-2013'),
  ('obj:safety_factor', 'example_value', 'пример коэффициента запаса', 2, 1, '1', 'Учебное значение для предварительной оценки; окончательное значение выбирают по виду нагрузки, материалу и нормам расчёта.', 'kb', 'world:mach1/20 — Иванов «Детали машин»');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:gear_ratio_teeth', 'передаточное отношение зубчатой пары', 'i = z2/z1', 'передаточное отношение равно отношению числа зубьев ведомого колеса к числу зубьев ведущего колеса', 'world:mach1/20 — ГОСТ 16530-83; Иванов «Детали машин»'),
  ('law:torque_force_arm', 'крутящий момент', 'T = F*r', 'крутящий момент равен произведению окружной силы на радиус её действия', 'world:mach1/20 — учебник «Детали машин», раздел о расчёте передач');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:gear_ratio_teeth', 1, 'obj:gear_ratio', 'i', '1', 'world:mach1/20'),
  ('law:gear_ratio_teeth', 2, 'obj:gear', 'z2', '1', 'world:mach1/20'),
  ('law:gear_ratio_teeth', 3, 'obj:gear', 'z1', '1', 'world:mach1/20'),
  ('law:torque_force_arm', 1, 'obj:torque', 'T', 'Н·м', 'world:mach1/20'),
  ('law:torque_force_arm', 2, 'obj:force', 'F', 'Н', 'world:mach1/20'),
  ('law:torque_force_arm', 3, 'obj:radius', 'r', 'м', 'world:mach1/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.mechanical_engineering', 'obj:shaft_shoulder', 'world:mach1/20'),
  ('dom:technology.mechanical_engineering', 'obj:coupling_half', 'world:mach1/20'),
  ('dom:technology.mechanical_engineering', 'obj:flexible_coupling', 'world:mach1/20'),
  ('dom:technology.mechanical_engineering', 'obj:rigid_coupling', 'world:mach1/20'),
  ('dom:technology.mechanical_engineering', 'obj:gear_module', 'world:mach1/20'),
  ('dom:technology.mechanical_engineering', 'obj:gear_pitch', 'world:mach1/20'),
  ('dom:technology.mechanical_engineering', 'obj:gear_contact_ratio', 'world:mach1/20'),
  ('dom:technology.mechanical_engineering', 'obj:belt_tension', 'world:mach1/20'),
  ('dom:technology.mechanical_engineering', 'obj:chain_tension', 'world:mach1/20'),
  ('dom:technology.mechanical_engineering', 'obj:shaft_diameter', 'world:mach1/20'),
  ('dom:technology.mechanical_engineering', 'obj:bearing_clearance', 'world:mach1/20'),
  ('dom:technology.mechanical_engineering', 'obj:joint_preload', 'world:mach1/20'),
  ('dom:technology.mechanical_engineering', 'obj:safety_factor', 'world:mach1/20'),
  ('dom:technology.mechanical_engineering', 'obj:contact_stress', 'world:mach1/20'),
  ('dom:technology.mechanical_engineering', 'obj:fatigue_limit', 'world:mach1/20');
