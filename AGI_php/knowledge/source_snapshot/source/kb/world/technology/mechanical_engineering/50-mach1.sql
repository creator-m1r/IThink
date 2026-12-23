-- Машиностроение: точность и качество — размеры, квалитет, шероховатость,
-- отклонения формы и расположения, контроль и брак.
-- Метка строк — source = 'world:mach1/50'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Анурьев «Справочник конструктора-машиностроителя», Иванов «Детали машин»,
-- ГОСТ 25346-2013, ГОСТ 24642-81, ГОСТ 2789-73, ГОСТ ЕСКД, БРЭ.

DELETE FROM rita_concept WHERE source = 'world:mach1/50';
DELETE FROM rita_relation WHERE source = 'world:mach1/50';
DELETE FROM rita_essence WHERE source = 'world:mach1/50';
DELETE FROM rita_domain_member WHERE source = 'world:mach1/50';
DELETE FROM rita_measure WHERE source LIKE 'world:mach1/50%';
DELETE FROM rita_law_term WHERE source = 'world:mach1/50';
DELETE FROM rita_law WHERE source = 'world:mach1/50';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:nominal_size', 'object', 'размер', 'номинальный', '', 'm', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:actual_size', 'object', 'размер', 'действительный', '', 'm', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:limit_size', 'object', 'размер', 'предельный', '', 'm', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:upper_deviation', 'object', 'отклонение', 'верхний', '', 'n', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:lower_deviation', 'object', 'отклонение', 'нижний', '', 'n', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:accuracy_class', 'object', 'класс', '', 'точность:gen_sg', 'm', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:surface_roughness', 'object', 'шероховатость', '', 'поверхность:gen_sg', 'f', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:roughness_parameter', 'object', 'параметр', '', 'шероховатость:gen_sg поверхность:gen_sg', 'm', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:form_deviation', 'object', 'отклонение', '', 'форма:gen_sg', 'n', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:location_deviation', 'object', 'отклонение', '', 'расположение:gen_sg', 'n', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:orientation_deviation', 'object', 'отклонение', '', 'ориентация:gen_sg', 'n', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:roundness_deviation', 'object', 'отклонение', 'круглость', '', 'n', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:flatness_deviation', 'object', 'отклонение', '', 'плоскостность:gen_sg', 'n', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:cylindricity_deviation', 'object', 'отклонение', 'цилиндричность', '', 'n', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:parallelism_deviation', 'object', 'отклонение', '', 'параллельность:gen_sg', 'n', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:perpendicularity_deviation', 'object', 'отклонение', '', 'перпендикулярность:gen_sg', 'n', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:technical_control', 'object', 'контроль', 'технический', '', 'm', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:acceptance_control', 'object', 'контроль', 'приёмочный', '', 'm', 'kb', 'world:mach1/50', 'kb', NULL),
  ('obj:rejection_activity', 'object', 'браковка', '', '', 'f', 'kb', 'world:mach1/50', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:nominal_size', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:actual_size', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:limit_size', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:upper_deviation', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:lower_deviation', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:accuracy_class', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:surface_roughness', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:roughness_parameter', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:form_deviation', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:location_deviation', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:orientation_deviation', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:roundness_deviation', 'is_a', 'obj:form_deviation', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:flatness_deviation', 'is_a', 'obj:form_deviation', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:cylindricity_deviation', 'is_a', 'obj:form_deviation', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:parallelism_deviation', 'is_a', 'obj:orientation_deviation', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:perpendicularity_deviation', 'is_a', 'obj:orientation_deviation', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:technical_control', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:acceptance_control', 'is_a', 'obj:technical_control', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:rejection_activity', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:mach1/50', 'kb'),
  ('obj:nominal_size', 'measured_in', 'obj:meter', NULL, 2, 'kb', 'world:mach1/50', 'kb'),
  ('obj:actual_size', 'measured_in', 'obj:meter', NULL, 2, 'kb', 'world:mach1/50', 'kb'),
  ('obj:limit_size', 'measured_in', 'obj:meter', NULL, 2, 'kb', 'world:mach1/50', 'kb'),
  ('obj:tolerance', 'has_quality', 'obj:limit_size', NULL, 2, 'kb', 'world:mach1/50', 'kb'),
  ('obj:surface_roughness', 'measured_in', 'obj:meter', NULL, 2, 'kb', 'world:mach1/50', 'kb'),
  ('obj:technical_control', 'has_part', 'obj:measuring_tool', NULL, 2, 'kb', 'world:mach1/50', 'kb'),
  ('obj:technical_control', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:mach1/50', 'kb'),
  ('obj:technical_control', 'has_quality', 'obj:tolerance', NULL, 4, 'kb', 'world:mach1/50', 'kb'),
  ('obj:acceptance_control', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:mach1/50', 'kb'),
  ('obj:rejection_activity', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:mach1/50', 'kb'),
  ('obj:quality_control', 'has_part', 'obj:technical_control', NULL, 5, 'kb', 'world:mach1/50', 'kb'),
  ('obj:quality_control', 'has_quality', 'obj:surface_roughness', NULL, 6, 'kb', 'world:mach1/50', 'kb'),
  ('obj:quality_control', 'has_quality', 'obj:form_deviation', NULL, 7, 'kb', 'world:mach1/50', 'kb'),
  ('obj:quality_control', 'has_quality', 'obj:location_deviation', NULL, 8, 'kb', 'world:mach1/50', 'kb'),
  ('obj:quality_control', 'used_for', 'act:measure', NULL, 9, 'kb', 'world:mach1/50', 'kb'),
  ('obj:fit', 'has_quality', 'obj:nominal_size', NULL, 2, 'kb', 'world:mach1/50', 'kb'),
  ('obj:fit', 'has_quality', 'obj:accuracy_class', NULL, 3, 'kb', 'world:mach1/50', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:nominal_size', 1, 'essential', 'is_a', 'obj:physical_quantity', 'номинальный размер — размер, относительно которого задают предельные размеры и отклонения детали', 'world:mach1/50 — ГОСТ 25346-2013'),
  ('obj:actual_size', 1, 'essential', 'is_a', 'obj:physical_quantity', 'действительный размер — размер, полученный измерением изготовленной детали с допустимой погрешностью', 'world:mach1/50 — ГОСТ 25346-2013'),
  ('obj:limit_size', 1, 'essential', 'is_a', 'obj:physical_quantity', 'предельный размер — один из двух размеров, между которыми должен находиться действительный размер детали', 'world:mach1/50 — ГОСТ 25346-2013'),
  ('obj:upper_deviation', 1, 'essential', 'is_a', 'obj:physical_quantity', 'верхнее отклонение — алгебраическая разность между наибольшим предельным и номинальным размерами', 'world:mach1/50 — ГОСТ 25346-2013'),
  ('obj:lower_deviation', 1, 'essential', 'is_a', 'obj:physical_quantity', 'нижнее отклонение — алгебраическая разность между наименьшим предельным и номинальным размерами', 'world:mach1/50 — ГОСТ 25346-2013'),
  ('obj:accuracy_class', 1, 'essential', 'is_a', 'obj:notion', 'класс точности — совокупность допусков, соответствующих одному уровню относительной точности для номинальных размеров; в системе допусков и посадок этот уровень называют квалитетом', 'world:mach1/50 — ГОСТ 25346-2013'),
  ('obj:surface_roughness', 1, 'essential', 'is_a', 'obj:physical_quantity', 'шероховатость поверхности — совокупность неровностей поверхности с относительно малыми шагами, выделяемых на базовой длине', 'world:mach1/50 — ГОСТ 2789-73'),
  ('obj:roughness_parameter', 1, 'essential', 'is_a', 'obj:physical_quantity', 'параметр шероховатости поверхности — числовая характеристика неровностей, используемая для нормирования качества поверхности', 'world:mach1/50 — ГОСТ 2789-73'),
  ('obj:form_deviation', 1, 'essential', 'is_a', 'obj:physical_quantity', 'отклонение формы — отклонение реальной поверхности или профиля от номинальной геометрической формы', 'world:mach1/50 — ГОСТ 24642-81'),
  ('obj:location_deviation', 1, 'essential', 'is_a', 'obj:physical_quantity', 'отклонение расположения — отклонение положения элемента от заданного расположения относительно баз', 'world:mach1/50 — ГОСТ 24642-81'),
  ('obj:orientation_deviation', 1, 'essential', 'is_a', 'obj:physical_quantity', 'отклонение ориентации — отклонение угловой ориентации элемента от заданного направления относительно базы', 'world:mach1/50 — ГОСТ 24642-81'),
  ('obj:roundness_deviation', 1, 'essential', 'is_a', 'obj:form_deviation', 'отклонение круглости — наибольшее расстояние от точек реального профиля до прилегающей окружности в нормальном сечении', 'world:mach1/50 — ГОСТ 24642-81'),
  ('obj:flatness_deviation', 1, 'essential', 'is_a', 'obj:form_deviation', 'отклонение плоскостности — наибольшее расстояние от точек реальной поверхности до прилегающей плоскости', 'world:mach1/50 — ГОСТ 24642-81'),
  ('obj:cylindricity_deviation', 1, 'essential', 'is_a', 'obj:form_deviation', 'отклонение цилиндричности — наибольшее расстояние между двумя соосными цилиндрами, охватывающими реальную поверхность', 'world:mach1/50 — ГОСТ 24642-81'),
  ('obj:parallelism_deviation', 1, 'essential', 'is_a', 'obj:orientation_deviation', 'отклонение параллельности — разность наибольшего и наименьшего расстояний между элементами, заданными параллельными', 'world:mach1/50 — ГОСТ 24642-81'),
  ('obj:perpendicularity_deviation', 1, 'essential', 'is_a', 'obj:orientation_deviation', 'отклонение перпендикулярности — отклонение угла между элементом и базой от прямого угла', 'world:mach1/50 — ГОСТ 24642-81'),
  ('obj:technical_control', 1, 'essential', 'is_a', 'obj:activity', 'технический контроль — проверка соответствия объекта установленным техническим требованиям измерением или испытанием', 'world:mach1/50 — ГОСТ 16504-81'),
  ('obj:acceptance_control', 1, 'essential', 'is_a', 'obj:technical_control', 'приёмочный контроль — контроль, по результатам которого принимают решение о пригодности изделия к поставке или эксплуатации', 'world:mach1/50 — ГОСТ 16504-81'),
  ('obj:rejection_activity', 1, 'essential', 'is_a', 'obj:activity', 'браковка — отделение изделий, не соответствующих установленным требованиям, от годных изделий', 'world:mach1/50 — ГОСТ 15467-79');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:nominal_size', 'example_nominal', 'пример номинального размера', 50, 1, 'мм', 'Учебный пример размера детали.', 'kb', 'world:mach1/50 — ГОСТ 25346-2013'),
  ('obj:tolerance', 'example_tolerance', 'пример допуска размера', 25, 1000, 'мм', 'Учебный пример для номинального размера 50 мм.', 'kb', 'world:mach1/50 — ГОСТ 25346-2013'),
  ('obj:surface_roughness', 'example_ra', 'пример параметра Ra', 8, 5, 'мкм', 'Учебный пример параметра Ra для обработанной поверхности.', 'kb', 'world:mach1/50 — ГОСТ 2789-73'),
  ('obj:measurement_error', 'example_error', 'пример измерительной погрешности', 5, 1000, 'мм', 'Ориентировочная погрешность измерительного средства; фактическое значение зависит от метода и прибора.', 'kb', 'world:mach1/50 — учебник метрологии'),
  ('obj:accuracy_class', 'example_grade', 'пример номера квалитета', 7, 1, '1', 'Учебный пример обозначения квалитета; конкретный допуск зависит от номинального размера.', 'kb', 'world:mach1/50 — ГОСТ 25346-2013');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:dimensional_tolerance', 'допуск размера', 'T = D_max - D_min', 'допуск размера равен разности наибольшего и наименьшего предельных размеров', 'world:mach1/50 — ГОСТ 25346-2013'),
  ('law:actual_deviation', 'действительное отклонение', 'E_a = D_a - D_n', 'действительное отклонение равно разности действительного и номинального размеров', 'world:mach1/50 — ГОСТ 25346-2013');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:dimensional_tolerance', 1, 'obj:tolerance', 'T', 'м', 'world:mach1/50'),
  ('law:dimensional_tolerance', 2, 'obj:limit_size', 'D_max', 'м', 'world:mach1/50'),
  ('law:dimensional_tolerance', 3, 'obj:limit_size', 'D_min', 'м', 'world:mach1/50'),
  ('law:actual_deviation', 1, 'obj:actual_size', 'E_a', 'м', 'world:mach1/50'),
  ('law:actual_deviation', 2, 'obj:actual_size', 'D_a', 'м', 'world:mach1/50'),
  ('law:actual_deviation', 3, 'obj:nominal_size', 'D_n', 'м', 'world:mach1/50');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.mechanical_engineering', 'obj:nominal_size', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:actual_size', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:limit_size', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:upper_deviation', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:lower_deviation', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:accuracy_class', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:surface_roughness', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:roughness_parameter', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:form_deviation', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:location_deviation', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:orientation_deviation', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:roundness_deviation', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:flatness_deviation', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:cylindricity_deviation', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:parallelism_deviation', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:perpendicularity_deviation', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:technical_control', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:acceptance_control', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:measurement_error', 'world:mach1/50'),
  ('dom:technology.mechanical_engineering', 'obj:rejection_activity', 'world:mach1/50');
