-- Вариационные принципы: действие, скобки Пуассона и канонические преобразования.
-- Источники: Тарг, «Краткий курс теоретической механики»; Бутенин, «Теоретическая механика»;
-- Лурье, «Аналитическая механика»; Иванов, «Детали машин»; Анурьев, «Справочник конструктора-машиностроителя»;
-- ГОСТ ЕСКД; Большая российская энциклопедия, статьи «Аналитическая механика» и «Принцип наименьшего действия».
-- Метка строк — source = 'world:amech1/30'.

DELETE FROM rita_concept WHERE source = 'world:amech1/30';
DELETE FROM rita_relation WHERE source = 'world:amech1/30';
DELETE FROM rita_essence WHERE source = 'world:amech1/30';
DELETE FROM rita_domain_member WHERE source = 'world:amech1/30';
DELETE FROM rita_law_term WHERE source = 'world:amech1/30';
DELETE FROM rita_law WHERE source = 'world:amech1/30';
DELETE FROM rita_measure WHERE source = 'world:amech1/30';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:variational_principle', 'object', 'принцип', 'вариационный', '', 'm', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:least_action_principle', 'object', 'принцип', '', 'наименьший:gen_sg действие:gen_sg', 'm', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:hamilton_ostrogradsky_principle', 'object', 'принцип', 'Гамильтон Остроградский', '', 'm', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:stationary_action', 'object', 'действие', 'стационарный', '', 'n', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:mechanical_variation', 'object', 'вариация', 'механический', '', 'f', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:functional', 'object', 'функционал', '', '', 'm', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:varied_trajectory', 'object', 'траектория', 'варьированный', '', 'f', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:admissible_trajectory', 'object', 'траектория', 'допустимый', '', 'f', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:endpoint_condition', 'object', 'условие', 'концевой', '', 'n', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:poisson_bracket', 'object', 'скобка', '', 'Пуассон:gen_sg', 'f', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:canonical_transformation', 'object', 'преобразование', 'канонический', '', 'n', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:generating_function', 'object', 'функция', 'производящий', '', 'f', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:canonical_form', 'object', 'форма', 'канонический', '', 'f', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:canonical_structure', 'object', 'структура', 'канонический', '', 'f', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:phase_flow', 'object', 'поток', 'фазовый', '', 'm', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:canonical_pair', 'object', 'пара', 'канонический', '', 'f', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:infinitesimal_canonical_transformation', 'object', 'преобразование', 'канонический бесконечно малый', '', 'n', 'kb', 'world:amech1/30', 'kb', NULL),
  ('obj:poisson_tensor', 'object', 'тензор', 'пуассонов', '', 'm', 'kb', 'world:amech1/30', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:variational_principle', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:least_action_principle', 'is_a', 'obj:variational_principle', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:hamilton_ostrogradsky_principle', 'is_a', 'obj:variational_principle', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:stationary_action', 'is_a', 'obj:action_integral', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:mechanical_variation', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:functional', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:varied_trajectory', 'is_a', 'obj:trajectory', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:admissible_trajectory', 'is_a', 'obj:trajectory', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:endpoint_condition', 'is_a', 'obj:condition', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:poisson_bracket', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:canonical_transformation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:generating_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:canonical_form', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:canonical_structure', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:phase_flow', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:canonical_pair', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:infinitesimal_canonical_transformation', 'is_a', 'obj:canonical_transformation', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:poisson_tensor', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:variational_principle', 'has_part', 'obj:mechanical_variation', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:least_action_principle', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:amech1/30', 'kb'),
  ('obj:hamilton_ostrogradsky_principle', 'has_part', 'obj:action_integral', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:functional', 'has_part', 'obj:action_integral', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:admissible_trajectory', 'has_quality', 'obj:endpoint_condition', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:phase_flow', 'has_part', 'obj:phase_space', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:canonical_pair', 'has_part', 'obj:canonical_coordinate', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:canonical_pair', 'has_part', 'obj:canonical_momentum', NULL, 2, 'kb', 'world:amech1/30', 'kb'),
  ('obj:canonical_transformation', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:poisson_bracket', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:poisson_bracket', 'made_of', 'obj:poisson_tensor', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:canonical_structure', 'made_of', 'obj:canonical_form', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:canonical_transformation', 'has_quality', 'obj:canonical_form', NULL, 1, 'kb', 'world:amech1/30', 'kb'),
  ('obj:action_integral', 'has_quality', 'obj:energy', NULL, 1, 'kb', 'world:amech1/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:variational_principle', 1, 'essential', 'is_a', 'obj:law', 'вариационный принцип — закон, по которому движение или состояние системы определяется условием стационарности некоторой величины при допустимых изменениях', 'world:amech1/30'),
  ('obj:least_action_principle', 1, 'essential', 'is_a', 'obj:variational_principle', 'принцип наименьший действия — вариационный принцип, согласно которому действительная траектория делает действие стационарным среди близких допустимых траекторий', 'world:amech1/30'),
  ('obj:hamilton_ostrogradsky_principle', 1, 'essential', 'is_a', 'obj:variational_principle', 'Гамильтон Остроградский принцип — принцип, согласно которому движение системы между фиксированными конечными состояниями определяется стационарностью интеграла Лагранжа по времени', 'world:amech1/30'),
  ('obj:stationary_action', 1, 'essential', 'is_a', 'obj:action_integral', 'стационарное действие — действие, первая вариация которого равна нулю на действительной траектории', 'world:amech1/30'),
  ('obj:mechanical_variation', 1, 'essential', 'is_a', 'obj:physical_quantity', 'механическая вариация — бесконечно малое допустимое изменение функции, траектории или другого объекта при фиксированных условиях сравнения', 'world:amech1/30'),
  ('obj:functional', 1, 'essential', 'is_a', 'obj:function', 'функционал — отображение, ставящее числу или величине в соответствие функцию или траекторию', 'world:amech1/30'),
  ('obj:varied_trajectory', 1, 'essential', 'is_a', 'obj:trajectory', 'варьированная траектория — траектория, полученная допустимым изменением исходной траектории при сравнении действий', 'world:amech1/30'),
  ('obj:admissible_trajectory', 1, 'essential', 'is_a', 'obj:trajectory', 'допустимая траектория — траектория, удовлетворяющая связям системы и заданным граничным условиям', 'world:amech1/30'),
  ('obj:endpoint_condition', 1, 'essential', 'is_a', 'obj:condition', 'концевое условие — условие, задающее значения координат или их вариаций в начальной и конечной точках интервала движения', 'world:amech1/30'),
  ('obj:poisson_bracket', 1, 'essential', 'is_a', 'obj:notion', 'скобка Пуассона — дифференциальная операция над двумя функциями канонических переменных, определяющая их взаимное действие в гамильтоновой механике', 'world:amech1/30'),
  ('obj:canonical_transformation', 1, 'essential', 'is_a', 'obj:notion', 'каноническое преобразование — преобразование фазовых переменных, сохраняющее каноническую форму уравнений движения и скобки Пуассона', 'world:amech1/30'),
  ('obj:generating_function', 1, 'essential', 'is_a', 'obj:function', 'производящая функция — функция старых и новых канонических переменных, задающая каноническое преобразование через частные производные', 'world:amech1/30'),
  ('obj:canonical_form', 1, 'essential', 'is_a', 'obj:notion', 'каноническая форма — форма записи механических уравнений через канонические координаты и импульсы', 'world:amech1/30'),
  ('obj:canonical_structure', 1, 'essential', 'is_a', 'obj:notion', 'каноническая структура — структура фазового описания, задаваемая каноническими координатами, импульсами и их скобками Пуассона', 'world:amech1/30'),
  ('obj:phase_flow', 1, 'essential', 'is_a', 'obj:physical_phenomenon', 'фазовый поток — семейство отображений фазового пространства, переводящее состояние системы вдоль гамильтоновых траекторий во времени', 'world:amech1/30'),
  ('obj:canonical_pair', 1, 'essential', 'is_a', 'obj:notion', 'каноническая пара — пара сопряжённых переменных, состоящая из координаты и соответствующего ей импульса', 'world:amech1/30'),
  ('obj:infinitesimal_canonical_transformation', 1, 'essential', 'is_a', 'obj:canonical_transformation', 'каноническое бесконечно малое преобразование — преобразование фазовых переменных на бесконечно малую величину, сохраняющее скобки Пуассона в первом порядке', 'world:amech1/30'),
  ('obj:poisson_tensor', 1, 'essential', 'is_a', 'obj:notion', 'пуассонов тензор — тензорная структура, задающая скобку Пуассона как билинейную операцию над функциями фазовых переменных', 'world:amech1/30');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics.analytical_mechanics', 'obj:variational_principle', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:least_action_principle', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:hamilton_ostrogradsky_principle', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:stationary_action', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:mechanical_variation', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:functional', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:varied_trajectory', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:admissible_trajectory', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:endpoint_condition', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:poisson_bracket', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:canonical_transformation', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:generating_function', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:canonical_form', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:canonical_structure', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:phase_flow', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:canonical_pair', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:infinitesimal_canonical_transformation', 'world:amech1/30'),
  ('dom:science.physics.analytical_mechanics', 'obj:poisson_tensor', 'world:amech1/30');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:amech1_stationary_action', 'принцип стационарного действия', 'delta(S) = 0', 'на действительной траектории первая вариация действия при фиксированных концах равна нулю', 'world:amech1/30'),
  ('law:amech1_poisson_bracket', 'скобка Пуассона', '{f,g} = sum(partial(f)/partial(q_i)*partial(g)/partial(p_i) - partial(f)/partial(p_i)*partial(g)/partial(q_i))', 'скобка Пуассона вычисляется по каноническим координатам и импульсам', 'world:amech1/30'),
  ('law:amech1_canonical_invariant', 'инвариантность канонического преобразования', '{Q_i,P_j} = delta_ij', 'каноническое преобразование сохраняет фундаментальные скобки новых координат и импульсов', 'world:amech1/30'),
  ('law:amech1_hamilton_equation_bracket', 'эволюция по скобке Пуассона', 'df/dt = {f,H} + partial(f)/partial(t)', 'изменение функции состояния выражается её скобкой Пуассона с функцией Гамильтона и явной зависимостью от времени', 'world:amech1/30'),
  ('law:amech1_phase_dimension', 'размерность фазового пространства', 'dim(P) = 2n', 'фазовое пространство системы с n степенями свободы имеет по одной координате и одному сопряжённому импульсу на степень свободы', 'world:amech1/30');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:amech1_stationary_action', 1, 'obj:action_integral', 'S', 'Дж·с', 'world:amech1/30'),
  ('law:amech1_poisson_bracket', 1, 'obj:canonical_coordinate', 'q_i', 'м', 'world:amech1/30'),
  ('law:amech1_poisson_bracket', 2, 'obj:canonical_momentum', 'p_i', 'кг·м/с', 'world:amech1/30'),
  ('law:amech1_poisson_bracket', 3, 'obj:function', 'f,g', '1', 'world:amech1/30'),
  ('law:amech1_canonical_invariant', 1, 'obj:canonical_coordinate', 'Q_i', 'м', 'world:amech1/30'),
  ('law:amech1_canonical_invariant', 2, 'obj:canonical_momentum', 'P_i', 'кг·м/с', 'world:amech1/30'),
  ('law:amech1_hamilton_equation_bracket', 1, 'obj:function', 'f', '1', 'world:amech1/30'),
  ('law:amech1_hamilton_equation_bracket', 2, 'obj:hamiltonian_function', 'H', 'Дж', 'world:amech1/30'),
  ('law:amech1_phase_dimension', 1, 'obj:phase_space', 'P', '1', 'world:amech1/30'),
  ('law:amech1_phase_dimension', 2, 'obj:degree_of_freedom', 'n', '1', 'world:amech1/30');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:action_integral', 'si_unit', 'единица действия', 1, 1, 'Дж·с', 'действие имеет размерность энергии, умноженной на время', 'kb', 'world:amech1/30 — Лурье, «Аналитическая механика», раздел о действии'),
  ('obj:phase_space', 'dimension_per_degree', 'размерность фазового пространства на одну степень свободы', 2, 1, '1', 'каждая степень свободы даёт одну координату и один сопряжённый импульс', 'kb', 'world:amech1/30 — Бутенин, «Теоретическая механика», раздел о фазовом пространстве'),
  ('obj:poisson_bracket', 'canonical_coordinate_count', 'число пар в определении скобки Пуассона', 1, 1, '1', 'для одной степени свободы сумма содержит одну каноническую пару', 'kb', 'world:amech1/30 — Тарг, «Краткий курс теоретической механики», раздел о канонических уравнениях');
