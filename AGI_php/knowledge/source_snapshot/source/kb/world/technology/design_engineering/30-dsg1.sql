-- Расчёт и обоснование: виды расчёта, предельные состояния и метод конечных элементов.
-- Метка строк: source = 'world:dsg1/30'. Существующие расчёт, нагрузка, расчётная
-- нагрузка, сочетание нагрузок, устойчивость и механическое напряжение используются
-- без дублирования. Источники: Иванов «Детали машин», Анурьев «Справочник
-- конструктора-машиностроителя», учебники по сопротивлению материалов и МКЭ,
-- ГОСТ 27751-2014, Большая российская энциклопедия, статья «Метод конечных элементов».

DELETE FROM rita_concept WHERE source = 'world:dsg1/30';
DELETE FROM rita_relation WHERE source = 'world:dsg1/30';
DELETE FROM rita_essence WHERE source = 'world:dsg1/30';
DELETE FROM rita_domain_member WHERE source = 'world:dsg1/30';
DELETE FROM rita_measure WHERE source = 'world:dsg1/30';
DELETE FROM rita_law_term WHERE source = 'world:dsg1/30';
DELETE FROM rita_law WHERE source = 'world:dsg1/30';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:strength_calculation', 'object', 'расчёт', 'прочностной', '', 'm', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:stiffness_calculation', 'object', 'расчёт', 'жёсткостной', '', 'm', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:stability_calculation', 'object', 'расчёт', 'устойчивостный', '', 'm', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:allowable_stress', 'object', 'напряжение', 'допускаемый', '', 'n', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:verification_calculation', 'object', 'расчёт', 'проверочный', '', 'm', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:sizing_calculation', 'object', 'расчёт', 'проектный', '', 'm', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:calculation_model', 'object', 'модель', 'расчётный', '', 'f', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:finite_element_method', 'object', 'метод', '', 'конечный:gen_pl элемент:gen_pl', 'm', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:finite_element', 'object', 'элемент', 'конечный', '', 'm', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:finite_element_mesh', 'object', 'сетка', 'конечноэлементный', '', 'f', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:finite_element_node', 'object', 'узел', 'конечноэлементный', '', 'm', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:stress_state', 'object', 'состояние', 'напряжённый', '', 'n', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:strain_state', 'object', 'состояние', 'деформированный', '', 'n', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:displacement_field', 'object', 'поле', '', 'перемещение:gen_pl', 'n', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:deflection', 'object', 'прогиб', '', '', 'm', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:critical_load', 'object', 'нагрузка', 'критический', '', 'f', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:limit_state', 'object', 'состояние', 'предельный', '', 'n', 'kb', 'world:dsg1/30', 'kb', NULL),
  ('obj:calculation_result', 'object', 'результат', 'расчётный', '', 'm', 'kb', 'world:dsg1/30', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:strength_calculation', 'is_a', 'obj:calculation', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:stiffness_calculation', 'is_a', 'obj:calculation', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:stability_calculation', 'is_a', 'obj:calculation', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:allowable_stress', 'is_a', 'obj:stress_mech', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:verification_calculation', 'is_a', 'obj:calculation', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:sizing_calculation', 'is_a', 'obj:calculation', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:calculation_model', 'is_a', 'obj:model_3d', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:finite_element_method', 'is_a', 'obj:engineering_method', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:finite_element', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:finite_element_mesh', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:finite_element_node', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:stress_state', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:strain_state', 'is_a', 'obj:deformation', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:displacement_field', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:deflection', 'is_a', 'obj:deformation', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:critical_load', 'is_a', 'obj:load', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:limit_state', 'is_a', 'obj:condition', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:calculation_result', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:strength_calculation', 'has_quality', 'obj:strength', NULL, 2, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:stability_calculation', 'has_quality', 'obj:stability', NULL, 2, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:strength_calculation', 'used_for', 'act:design', NULL, 3, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:verification_calculation', 'used_for', 'act:test', NULL, 2, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:sizing_calculation', 'used_for', 'act:design', NULL, 2, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:calculation_model', 'has_part', 'obj:finite_element_mesh', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:finite_element_mesh', 'has_part', 'obj:finite_element', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:finite_element', 'has_part', 'obj:finite_element_node', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:finite_element_method', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:stress_state', 'measured_in', 'obj:pascal', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:allowable_stress', 'measured_in', 'obj:pascal', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:deflection', 'measured_in', 'obj:length', NULL, 1, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:calculation_model', 'used_for', 'act:design', NULL, 2, 'kb', 'world:dsg1/30', 'kb'),
  ('obj:calculation_result', 'used_for', 'act:design', NULL, 2, 'kb', 'world:dsg1/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:strength_calculation', 1, 'essential', 'is_a', 'obj:calculation', 'прочностной расчёт — расчёт, проверяющий отсутствие разрушения и недопустимых пластических деформаций детали при заданной нагрузке', 'world:dsg1/30 — Иванов, «Детали машин»'),
  ('obj:stiffness_calculation', 1, 'essential', 'is_a', 'obj:calculation', 'жёсткостной расчёт — расчёт, проверяющий, что деформации и перемещения конструкции не превышают установленных пределов', 'world:dsg1/30 — учебник «Сопротивление материалов»'),
  ('obj:stability_calculation', 1, 'essential', 'is_a', 'obj:calculation', 'устойчивостный расчёт — расчёт, проверяющий сохранение конструкцией исходной формы равновесия при нагрузке', 'world:dsg1/30 — ГОСТ 27751-2014'),
  ('obj:allowable_stress', 1, 'essential', 'is_a', 'obj:stress_mech', 'допускаемое напряжение — наибольшее напряжение, разрешённое в детали при заданных условиях работы и принятом запасе', 'world:dsg1/30 — Иванов, «Детали машин»'),
  ('obj:verification_calculation', 1, 'essential', 'is_a', 'obj:calculation', 'проверочный расчёт — расчёт, по которому определяют соответствие уже выбранной конструкции требованиям прочности, жёсткости и устойчивости', 'world:dsg1/30 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:sizing_calculation', 1, 'essential', 'is_a', 'obj:calculation', 'проектный расчёт — расчёт, по которому выбирают размеры и параметры конструкции по заданным нагрузкам и требованиям', 'world:dsg1/30 — Анурьев, «Справочник конструктора-машиностроителя»'),
  ('obj:calculation_model', 1, 'essential', 'is_a', 'obj:model_3d', 'расчётная модель — упрощённое представление конструкции, материала, нагрузок и закреплений для решения расчётной задачи', 'world:dsg1/30 — учебник по численным методам в механике'),
  ('obj:finite_element_method', 1, 'essential', 'is_a', 'obj:engineering_method', 'метод конечных элементов — численный метод решения задач механики сплошной среды разбиением расчётной области на конечные элементы', 'world:dsg1/30 — Большая российская энциклопедия, статья «Метод конечных элементов»'),
  ('obj:finite_element', 1, 'essential', 'is_a', 'obj:part', 'конечный элемент — малая область расчётной модели с заданной формой, узлами и аппроксимирующими функциями', 'world:dsg1/30 — учебник по методу конечных элементов'),
  ('obj:finite_element_mesh', 1, 'essential', 'is_a', 'obj:artifact', 'конечноэлементная сетка — совокупность конечных элементов и узлов, покрывающая расчётную область', 'world:dsg1/30 — учебник по методу конечных элементов'),
  ('obj:finite_element_node', 1, 'essential', 'is_a', 'obj:part', 'конечноэлементный узел — точка сетки, в которой задают неизвестные перемещения или другие расчётные степени свободы', 'world:dsg1/30 — учебник по методу конечных элементов'),
  ('obj:stress_state', 1, 'essential', 'is_a', 'obj:physical_quantity', 'напряжённое состояние — совокупность напряжений, действующих по площадкам, проходящим через точку тела', 'world:dsg1/30 — учебник «Сопротивление материалов»'),
  ('obj:strain_state', 1, 'essential', 'is_a', 'obj:deformation', 'деформированное состояние — совокупность относительных изменений длин и углов в окрестности точки тела', 'world:dsg1/30 — учебник «Сопротивление материалов»'),
  ('obj:displacement_field', 1, 'essential', 'is_a', 'obj:physical_quantity', 'поле перемещений — зависимость вектора перемещения от положения точки расчётной области', 'world:dsg1/30 — учебник по теории упругости'),
  ('obj:deflection', 1, 'essential', 'is_a', 'obj:deformation', 'прогиб — перемещение точки элемента конструкции в направлении, перпендикулярном его исходной оси или поверхности', 'world:dsg1/30 — учебник «Сопротивление материалов»'),
  ('obj:critical_load', 1, 'essential', 'is_a', 'obj:load', 'критическая нагрузка — наименьшая нагрузка, при которой конструкция достигает предельного состояния или теряет устойчивость', 'world:dsg1/30 — ГОСТ 27751-2014'),
  ('obj:limit_state', 1, 'essential', 'is_a', 'obj:condition', 'предельное состояние — состояние конструкции, при котором она перестаёт удовлетворять заданным требованиям эксплуатации или безопасности', 'world:dsg1/30 — ГОСТ 27751-2014'),
  ('obj:calculation_result', 1, 'essential', 'is_a', 'obj:notion', 'расчётный результат — полученное расчётом значение или вывод о состоянии и соответствии конструкции требованиям', 'world:dsg1/30 — Анурьев, «Справочник конструктора-машиностроителя»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.design_engineering', 'obj:strength_calculation', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:stiffness_calculation', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:stability_calculation', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:allowable_stress', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:verification_calculation', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:sizing_calculation', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:calculation_model', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:finite_element_method', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:finite_element', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:finite_element_mesh', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:finite_element_node', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:stress_state', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:strain_state', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:displacement_field', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:deflection', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:critical_load', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:limit_state', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:calculation_result', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:design_load', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:load_combination', 'world:dsg1/30'),
  ('dom:technology.design_engineering', 'obj:stability', 'world:dsg1/30');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:dsg_strength_condition', 'условие прочности', 'sigma <= sigma_allow', 'расчётное механическое напряжение не должно превышать допускаемое напряжение; учебник «Сопротивление материалов»', 'world:dsg1/30'),
  ('law:dsg_safety_margin', 'запас прочности', 'n = sigma_limit / sigma_work', 'запас прочности равен отношению предельного напряжения к рабочему напряжению; Иванов, «Детали машин»', 'world:dsg1/30'),
  ('law:dsg_euler_critical_load', 'критическая сила Эйлера', 'F_cr = pi^2*E*I/(mu*L)^2', 'для прямого упругого стержня критическая сила зависит от модуля упругости, момента инерции, длины и коэффициента приведения длины; учебник «Сопротивление материалов»', 'world:dsg1/30'),
  ('law:dsg_hooke', 'закон Гука', 'sigma = E*epsilon', 'при линейном упругом деформировании нормальное напряжение равно произведению модуля упругости на относительную деформацию; учебник «Сопротивление материалов»', 'world:dsg1/30');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:dsg_strength_condition', 1, 'obj:stress_mech', 'sigma', 'Па', 'world:dsg1/30'),
  ('law:dsg_strength_condition', 2, 'obj:allowable_stress', 'sigma_allow', 'Па', 'world:dsg1/30'),
  ('law:dsg_safety_margin', 1, 'obj:safety_margin', 'n', '—', 'world:dsg1/30'),
  ('law:dsg_safety_margin', 2, 'obj:strength', 'sigma_limit', 'Па', 'world:dsg1/30'),
  ('law:dsg_safety_margin', 3, 'obj:stress_mech', 'sigma_work', 'Па', 'world:dsg1/30'),
  ('law:dsg_euler_critical_load', 1, 'obj:critical_load', 'F_cr', 'Н', 'world:dsg1/30'),
  ('law:dsg_euler_critical_load', 2, 'obj:physical_quantity', 'E', 'Па', 'world:dsg1/30'),
  ('law:dsg_euler_critical_load', 3, 'obj:physical_quantity', 'I', 'м^4', 'world:dsg1/30'),
  ('law:dsg_euler_critical_load', 4, 'obj:path_length', 'L', 'м', 'world:dsg1/30'),
  ('law:dsg_hooke', 1, 'obj:stress_mech', 'sigma', 'Па', 'world:dsg1/30'),
  ('law:dsg_hooke', 2, 'obj:physical_quantity', 'E', 'Па', 'world:dsg1/30'),
  ('law:dsg_hooke', 3, 'obj:physical_quantity', 'epsilon', '—', 'world:dsg1/30');
