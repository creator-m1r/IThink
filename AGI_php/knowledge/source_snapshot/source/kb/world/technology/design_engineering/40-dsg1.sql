-- САПР и параметрическая трёхмерная модель: тела, профили, операции,
-- ограничения, опорная геометрия и дерево построения.
-- Метка строк: source = 'world:dsg1/40'. Источники: ГОСТ ЕСКД,
-- Анурьев «Справочник конструктора-машиностроителя», Иванов «Детали машин».

DELETE FROM rita_concept WHERE source = 'world:dsg1/40';
DELETE FROM rita_relation WHERE source = 'world:dsg1/40';
DELETE FROM rita_essence WHERE source = 'world:dsg1/40';
DELETE FROM rita_domain_member WHERE source = 'world:dsg1/40';
DELETE FROM rita_measure WHERE source = 'world:dsg1/40';
DELETE FROM rita_law_term WHERE source = 'world:dsg1/40';
DELETE FROM rita_law WHERE source = 'world:dsg1/40';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:cad_body', 'object', 'тело', 'модельный', '', 'n', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:solid_model', 'object', 'модель', 'твердотельный', '', 'f', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:surface_model', 'object', 'модель', 'поверхностный', '', 'f', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:profile', 'object', 'профиль', '', '', 'm', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:cad_operation', 'object', 'операция', 'модельный', '', 'f', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:operation_extrusion', 'object', 'операция', '', 'выдавливание:gen_sg', 'f', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:operation_revolution', 'object', 'операция', '', 'вращение:gen_sg', 'f', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:chamfer', 'object', 'фаска', '', '', 'f', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:model_parameter', 'object', 'параметр', '', 'модель:gen_sg', 'm', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:geometric_constraint', 'object', 'ограничение', 'геометрический', '', 'n', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:dimensional_constraint', 'object', 'ограничение', 'размерный', '', 'n', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:assembly_constraint', 'object', 'ограничение', 'сборочный', '', 'n', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:reference_plane', 'object', 'плоскость', 'опорный', '', 'f', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:reference_axis', 'object', 'ось', 'опорный', '', 'f', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:coordinate_system', 'object', 'система', '', 'координата:gen_pl', 'f', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:feature_tree', 'object', 'дерево', '', 'построение:gen_sg', 'n', 'kb', 'world:dsg1/40', 'kb', NULL),
  ('obj:assembly_component', 'object', 'компонент', 'сборочный', '', 'm', 'kb', 'world:dsg1/40', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:cad_body', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:solid_model', 'is_a', 'obj:model_3d', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:surface_model', 'is_a', 'obj:model_3d', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:profile', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:cad_operation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:operation_extrusion', 'is_a', 'obj:cad_operation', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:operation_revolution', 'is_a', 'obj:cad_operation', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:chamfer', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:model_parameter', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:geometric_constraint', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:dimensional_constraint', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:assembly_constraint', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:reference_plane', 'is_a', 'obj:plane', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:reference_axis', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:coordinate_system', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:feature_tree', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:assembly_component', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:cad_body', 'has_part', 'obj:solid_model', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:solid_model', 'has_part', 'obj:profile', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:cad_operation', 'has_part', 'obj:model_parameter', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:operation_extrusion', 'has_part', 'obj:profile', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:operation_revolution', 'has_part', 'obj:profile', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:operation_revolution', 'has_part', 'obj:reference_axis', NULL, 2, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:feature_tree', 'has_part', 'obj:cad_operation', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:assembly', 'has_part', 'obj:assembly_component', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:assembly_component', 'has_part', 'obj:cad_body', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:cad_operation', 'used_for', 'act:design', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:geometric_constraint', 'used_for', 'act:design', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:dimensional_constraint', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:assembly_constraint', 'used_for', 'act:fasten', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:reference_plane', 'used_for', 'act:design', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:model_parameter', 'measured_in', 'obj:length', NULL, 1, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:operation_extrusion', 'has_quality', 'obj:length', NULL, 2, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:operation_revolution', 'has_quality', 'obj:angle', NULL, 2, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:cad_body', 'has_quality', 'obj:volume', NULL, 2, 'kb', 'world:dsg1/40', 'kb'),
  ('obj:assembly_constraint', 'has_quality', 'obj:degree_of_freedom', NULL, 2, 'kb', 'world:dsg1/40', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:cad_body', 1, 'essential', 'is_a', 'obj:artifact', 'модельное тело — независимая часть трёхмерной модели, имеющая геометрическую форму и объём', 'world:dsg1/40 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:solid_model', 1, 'essential', 'is_a', 'obj:model_3d', 'твердотельная модель — трёхмерное представление изделия, описывающее замкнутый объём и его границы', 'world:dsg1/40 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:surface_model', 1, 'essential', 'is_a', 'obj:model_3d', 'поверхностная модель — трёхмерное представление изделия совокупностью поверхностей без обязательного задания объёма', 'world:dsg1/40 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:profile', 1, 'essential', 'is_a', 'obj:notion', 'профиль — плоская геометрическая форма, которую используют как исходный контур операции моделирования', 'world:dsg1/40 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:cad_operation', 1, 'essential', 'is_a', 'obj:activity', 'модельная операция — действие над геометрией, создающее или изменяющее элемент трёхмерной модели', 'world:dsg1/40 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:operation_extrusion', 1, 'essential', 'is_a', 'obj:cad_operation', 'операция выдавливания — построение объёма переносом профиля на заданное расстояние по направлению', 'world:dsg1/40 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:operation_revolution', 1, 'essential', 'is_a', 'obj:cad_operation', 'операция вращения — построение объёма поворотом профиля вокруг заданной оси на заданный угол', 'world:dsg1/40 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:chamfer', 1, 'essential', 'is_a', 'obj:feature', 'фаска — плоский срез острой кромки детали, заданный размером и направлением', 'world:dsg1/40 — Иванов, «Детали машин»'),
  ('obj:model_parameter', 1, 'essential', 'is_a', 'obj:quantity', 'параметр модели — числовая или именованная величина, определяющая форму, положение или свойство элемента модели', 'world:dsg1/40 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:geometric_constraint', 1, 'essential', 'is_a', 'obj:feature', 'геометрическое ограничение — условие взаимного положения геометрических элементов, например совпадения или параллельности', 'world:dsg1/40 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:dimensional_constraint', 1, 'essential', 'is_a', 'obj:feature', 'размерное ограничение — условие, задающее числовое значение длины, угла или другого размера геометрии', 'world:dsg1/40 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:assembly_constraint', 1, 'essential', 'is_a', 'obj:feature', 'сборочное ограничение — условие взаимного положения компонентов сборки', 'world:dsg1/40 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:reference_plane', 1, 'essential', 'is_a', 'obj:plane', 'опорная плоскость — вспомогательная плоскость, относительно которой задают эскиз или положение элемента модели', 'world:dsg1/40 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:reference_axis', 1, 'essential', 'is_a', 'obj:part', 'опорная ось — вспомогательная прямая, задающая направление или ось вращения операции', 'world:dsg1/40 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:coordinate_system', 1, 'essential', 'is_a', 'obj:notion', 'система координат — совокупность начала отсчёта, осей и правил задания положения геометрических объектов', 'world:dsg1/40 — учебник аналитической геометрии'),
  ('obj:feature_tree', 1, 'essential', 'is_a', 'obj:notion', 'дерево построения — упорядоченная структура элементов модели с указанием их последовательности и зависимостей', 'world:dsg1/40 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:assembly_component', 1, 'essential', 'is_a', 'obj:part', 'сборочный компонент — деталь или подсборка, включённая в состав сборочной модели', 'world:dsg1/40 — ГОСТ 2.101-2016');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.design_engineering', 'obj:cad_body', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:solid_model', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:surface_model', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:profile', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:cad_operation', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:operation_extrusion', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:operation_revolution', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:chamfer', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:model_parameter', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:geometric_constraint', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:dimensional_constraint', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:assembly_constraint', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:reference_plane', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:reference_axis', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:coordinate_system', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:feature_tree', 'world:dsg1/40'),
  ('dom:technology.design_engineering', 'obj:assembly_component', 'world:dsg1/40');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:operation_revolution', 'full_turn_angle', 'угол полного оборота', 360, 1, '°', 'полный оборот профиля вокруг оси', 'kb', 'world:dsg1/40 — Анурьев, «Справочник конструктора-машиностроителя»');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:dsg_extrusion_volume', 'объём выдавливания', 'V = A * h', 'объём призматического тела, полученного переносом постоянного профиля, равен площади профиля, умноженной на длину выдавливания; Анурьев, «Справочник конструктора-машиностроителя»', 'world:dsg1/40'),
  ('law:dsg_revolution_full_turn', 'полный оборот операции вращения', 'alpha = 360 deg', 'полный оборот профиля вокруг оси соответствует углу 360 градусов; Анурьев, «Справочник конструктора-машиностроителя»', 'world:dsg1/40');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:dsg_extrusion_volume', 1, 'obj:volume', 'V', 'м³', 'world:dsg1/40'),
  ('law:dsg_extrusion_volume', 2, 'obj:area', 'A', 'м²', 'world:dsg1/40'),
  ('law:dsg_extrusion_volume', 3, 'obj:length', 'h', 'м', 'world:dsg1/40'),
  ('law:dsg_revolution_full_turn', 1, 'obj:angle', 'alpha', '°', 'world:dsg1/40');
