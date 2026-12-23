-- Аналитическая механика: связи и обобщённые координаты.
-- Источники: Тарг, «Краткий курс теоретической механики»; Бутенин, «Теоретическая механика»;
-- Лурье, «Аналитическая механика»; БРЭ, статьи «Механика» и «Принцип Даламбера».
-- Метка строк — source = 'world:amech1/10'.

DELETE FROM rita_concept WHERE source = 'world:amech1/10';
DELETE FROM rita_relation WHERE source = 'world:amech1/10';
DELETE FROM rita_essence WHERE source = 'world:amech1/10';
DELETE FROM rita_domain_member WHERE source = 'world:amech1/10';
DELETE FROM rita_law_term WHERE source = 'world:amech1/10';
DELETE FROM rita_law WHERE source = 'world:amech1/10';
DELETE FROM rita_measure WHERE source = 'world:amech1/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:analytical_mechanics', 'object', 'механика', 'аналитический', '', 'f', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:holonomic_constraint', 'object', 'связь', 'голономный', '', 'f', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:nonholonomic_constraint', 'object', 'связь', 'неголономный', '', 'f', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:ideal_constraint', 'object', 'связь', 'идеальный', '', 'f', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:constraint_equation', 'object', 'уравнение', '', 'связь:gen_sg', 'n', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:degree_of_freedom', 'object', 'степень', '', 'свобода:gen_sg', 'f', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:configuration', 'object', 'конфигурация', '', '', 'f', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:configuration_space', 'object', 'пространство', 'конфигурационный', '', 'n', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:generalized_coordinate', 'object', 'координата', 'обобщённый', '', 'f', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:independent_coordinate', 'object', 'координата', 'независимый', '', 'f', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:generalized_velocity', 'object', 'скорость', 'обобщённый', '', 'f', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:generalized_force', 'object', 'сила', 'обобщённый', '', 'f', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:possible_displacement', 'object', 'перемещение', 'возможный', '', 'n', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:virtual_displacement', 'object', 'перемещение', 'виртуальный', '', 'n', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:admissible_velocity', 'object', 'скорость', 'допустимый', '', 'f', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:virtual_work', 'object', 'работа', 'виртуальный', '', 'f', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:principle_possible_displacements', 'object', 'принцип', '', 'возможный:gen_pl перемещение:gen_pl', 'm', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:dalembert_lagrange_principle', 'object', 'принцип', '', 'Даламбер:gen_sg Лагранж:gen_sg', 'm', 'kb', 'world:amech1/10', 'kb', NULL),
  ('obj:lagrange_equation', 'object', 'уравнение', '', 'Лагранж:gen_sg', 'n', 'kb', 'world:amech1/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:analytical_mechanics', 'is_a', 'obj:mechanics', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:holonomic_constraint', 'is_a', 'obj:constraint', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:nonholonomic_constraint', 'is_a', 'obj:constraint', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:ideal_constraint', 'is_a', 'obj:constraint', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:constraint_equation', 'is_a', 'obj:equation', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:degree_of_freedom', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:configuration', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:configuration_space', 'is_a', 'obj:space', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:generalized_coordinate', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:independent_coordinate', 'is_a', 'obj:generalized_coordinate', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:generalized_velocity', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:generalized_force', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:possible_displacement', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:virtual_displacement', 'is_a', 'obj:possible_displacement', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:admissible_velocity', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:virtual_work', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:principle_possible_displacements', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:dalembert_lagrange_principle', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:lagrange_equation', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:analytical_mechanics', 'has_part', 'obj:constraint', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:analytical_mechanics', 'has_part', 'obj:generalized_coordinate', NULL, 2, 'kb', 'world:amech1/10', 'kb'),
  ('obj:analytical_mechanics', 'has_part', 'obj:virtual_work', NULL, 3, 'kb', 'world:amech1/10', 'kb'),
  ('obj:holonomic_constraint', 'has_part', 'obj:constraint_equation', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:configuration', 'has_part', 'obj:generalized_coordinate', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:configuration_space', 'has_part', 'obj:configuration', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:generalized_coordinate', 'has_quality', 'obj:generalized_velocity', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:generalized_force', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:virtual_displacement', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:generalized_velocity', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:virtual_work', 'measured_in', 'obj:joule', NULL, 1, 'kb', 'world:amech1/10', 'kb'),
  ('obj:generalized_force', 'measured_in', 'obj:newton', NULL, 1, 'kb', 'world:amech1/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:analytical_mechanics', 1, 'essential', 'is_a', 'obj:mechanics', 'аналитическая механика — раздел механики, формулирующий движение систем через связи, обобщённые координаты и вариационные принципы', 'world:amech1/10'),
  ('obj:holonomic_constraint', 1, 'essential', 'is_a', 'obj:constraint', 'голономная связь — связь, задаваемая уравнением между координатами и временем без производных координат', 'world:amech1/10'),
  ('obj:nonholonomic_constraint', 1, 'essential', 'is_a', 'obj:constraint', 'неголономная связь — связь, которую нельзя выразить только уравнением между координатами и временем и которая обычно содержит дифференциальные ограничения', 'world:amech1/10'),
  ('obj:ideal_constraint', 1, 'essential', 'is_a', 'obj:constraint', 'идеальная связь — связь, для которой сумма работ реакций на любых возможных перемещениях равна нулю', 'world:amech1/10'),
  ('obj:constraint_equation', 1, 'essential', 'is_a', 'obj:equation', 'уравнение связи — уравнение, ограничивающее координаты или скорости механической системы', 'world:amech1/10'),
  ('obj:degree_of_freedom', 1, 'essential', 'is_a', 'obj:physical_quantity', 'степень свободы — независимое число, задающее положение механической системы', 'world:amech1/10'),
  ('obj:configuration', 1, 'essential', 'is_a', 'obj:notion', 'конфигурация — совокупность положений всех частей системы в данный момент', 'world:amech1/10'),
  ('obj:configuration_space', 1, 'essential', 'is_a', 'obj:space', 'конфигурационное пространство — пространство, точками которого являются возможные конфигурации системы', 'world:amech1/10'),
  ('obj:generalized_coordinate', 1, 'essential', 'is_a', 'obj:physical_quantity', 'обобщённая координата — независимый параметр, однозначно задающий конфигурацию механической системы вместе с другими такими параметрами', 'world:amech1/10'),
  ('obj:independent_coordinate', 1, 'essential', 'is_a', 'obj:generalized_coordinate', 'независимая координата — обобщённая координата, не выражаемая через остальные координаты уравнениями связей', 'world:amech1/10'),
  ('obj:generalized_velocity', 1, 'essential', 'is_a', 'obj:physical_quantity', 'обобщённая скорость — производная обобщённой координаты по времени', 'world:amech1/10'),
  ('obj:generalized_force', 1, 'essential', 'is_a', 'obj:physical_quantity', 'обобщённая сила — коэффициент при вариации обобщённой координаты в элементарной работе активных сил', 'world:amech1/10'),
  ('obj:possible_displacement', 1, 'essential', 'is_a', 'obj:physical_quantity', 'возможное перемещение — бесконечно малое перемещение, совместимое в данный момент с наложенными связями', 'world:amech1/10'),
  ('obj:virtual_displacement', 1, 'essential', 'is_a', 'obj:possible_displacement', 'виртуальное перемещение — возможное перемещение, рассматриваемое при фиксированном времени', 'world:amech1/10'),
  ('obj:admissible_velocity', 1, 'essential', 'is_a', 'obj:physical_quantity', 'допустимая скорость — скорость, совместимая с дифференциальными уравнениями неголономных связей', 'world:amech1/10'),
  ('obj:virtual_work', 1, 'essential', 'is_a', 'obj:physical_quantity', 'виртуальная работа — сумма элементарных работ сил на виртуальном перемещении системы', 'world:amech1/10'),
  ('obj:principle_possible_displacements', 1, 'essential', 'is_a', 'obj:law', 'принцип возможных перемещений — для равновесия системы с идеальными связями сумма виртуальных работ активных сил на любом возможном перемещении равна нулю', 'world:amech1/10'),
  ('obj:dalembert_lagrange_principle', 1, 'essential', 'is_a', 'obj:law', 'принцип Даламбер Лагранж — принцип Даламбера — Лагранжа, согласно которому в каждый момент сумма виртуальных работ активных сил и сил инерции на любом возможном перемещении равна нулю', 'world:amech1/10'),
  ('obj:lagrange_equation', 1, 'essential', 'is_a', 'obj:law', 'уравнение Лагранжа — дифференциальное уравнение движения системы в обобщённых координатах', 'world:amech1/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics.analytical_mechanics', 'obj:analytical_mechanics', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:holonomic_constraint', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:nonholonomic_constraint', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:ideal_constraint', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:constraint_equation', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:degree_of_freedom', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:configuration', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:configuration_space', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:generalized_coordinate', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:independent_coordinate', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:generalized_velocity', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:generalized_force', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:possible_displacement', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:virtual_displacement', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:admissible_velocity', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:virtual_work', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:principle_possible_displacements', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:dalembert_lagrange_principle', 'world:amech1/10'),
  ('dom:science.physics.analytical_mechanics', 'obj:lagrange_equation', 'world:amech1/10');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:amech1_constraint', 'уравнение голономной связи', 'f(q_1,...,q_n,t) = 0', 'голономная связь ограничивает обобщённые координаты и время уравнением равенства нулю', 'world:amech1/10'),
  ('law:amech1_virtual_work', 'принцип возможных перемещений', 'delta(A) = sum(Q_i*delta(q_i)) = 0', 'при равновесии системы с идеальными связями сумма виртуальных работ активных сил равна нулю', 'world:amech1/10'),
  ('law:amech1_dalembert_lagrange', 'принцип Даламбера — Лагранжа', 'sum((F_i - m_i*a_i)*delta(r_i)) = 0', 'сумма виртуальных работ активных сил и сил инерции равна нулю', 'world:amech1/10'),
  ('law:amech1_lagrange', 'уравнение Лагранжа второго рода', 'd/dt(partial(L)/partial(qdot_i)) - partial(L)/partial(q_i) = Q_i', 'уравнение движения в обобщённых координатах связывает лагранжиан и обобщённую силу', 'world:amech1/10');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:amech1_constraint', 1, 'obj:constraint_equation', 'f', '1', 'world:amech1/10'),
  ('law:amech1_constraint', 2, 'obj:generalized_coordinate', 'q_i', 'м', 'world:amech1/10'),
  ('law:amech1_virtual_work', 1, 'obj:virtual_work', 'delta(A)', 'Дж', 'world:amech1/10'),
  ('law:amech1_virtual_work', 2, 'obj:generalized_force', 'Q_i', 'Н', 'world:amech1/10'),
  ('law:amech1_virtual_work', 3, 'obj:virtual_displacement', 'delta(q_i)', 'м', 'world:amech1/10'),
  ('law:amech1_dalembert_lagrange', 1, 'obj:force', 'F_i', 'Н', 'world:amech1/10'),
  ('law:amech1_dalembert_lagrange', 2, 'obj:mass', 'm_i', 'кг', 'world:amech1/10'),
  ('law:amech1_dalembert_lagrange', 3, 'obj:acceleration', 'a_i', 'м/с²', 'world:amech1/10'),
  ('law:amech1_dalembert_lagrange', 4, 'obj:virtual_displacement', 'delta(r_i)', 'м', 'world:amech1/10'),
  ('law:amech1_lagrange', 1, 'obj:generalized_force', 'Q_i', 'Н', 'world:amech1/10'),
  ('law:amech1_lagrange', 2, 'obj:generalized_coordinate', 'q_i', 'м', 'world:amech1/10'),
  ('law:amech1_lagrange', 3, 'obj:generalized_velocity', 'qdot_i', 'м/с', 'world:amech1/10');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:degree_of_freedom', 'planar_point_example', 'число степеней свободы материальной точки на плоскости', 2, 1, '1', 'точка может независимо менять две декартовы координаты при отсутствии связей', 'kb', 'world:amech1/10 — Тарг, «Краткий курс теоретической механики», раздел о связях'),
  ('obj:degree_of_freedom', 'rigid_body_plane_example', 'число степеней свободы твёрдого тела на плоскости', 3, 1, '1', 'два поступательных перемещения и один угол поворота при плоском движении', 'kb', 'world:amech1/10 — Бутенин, «Теоретическая механика», раздел о движении твёрдого тела');
