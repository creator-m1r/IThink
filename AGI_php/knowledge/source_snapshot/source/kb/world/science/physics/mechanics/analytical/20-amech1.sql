-- Уравнения Лагранжа и Гамильтона: функции, канонические переменные и симметрии.
-- Источники: Тарг, «Краткий курс теоретической механики»; Бутенин, «Теоретическая механика»;
-- Лурье, «Аналитическая механика»; БРЭ, статьи «Аналитическая механика» и «Теорема Нётер».
-- Метка строк — source = 'world:amech1/20'.

DELETE FROM rita_concept WHERE source = 'world:amech1/20';
DELETE FROM rita_relation WHERE source = 'world:amech1/20';
DELETE FROM rita_essence WHERE source = 'world:amech1/20';
DELETE FROM rita_domain_member WHERE source = 'world:amech1/20';
DELETE FROM rita_law_term WHERE source = 'world:amech1/20';
DELETE FROM rita_law WHERE source = 'world:amech1/20';
DELETE FROM rita_measure WHERE source = 'world:amech1/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:lagrangian_function', 'object', 'функция', 'лагранжев', '', 'f', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:action_integral', 'object', 'интеграл', 'действие', '', 'm', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:generalized_momentum', 'object', 'импульс', 'обобщённый', '', 'm', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:canonical_coordinate', 'object', 'координата', 'канонический', '', 'f', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:canonical_momentum', 'object', 'импульс', 'канонический', '', 'm', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:cyclic_coordinate', 'object', 'координата', 'циклический', '', 'f', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:hamiltonian_function', 'object', 'функция', 'гамильтонов', '', 'f', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:phase_space', 'object', 'пространство', 'фазовый', '', 'n', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:canonical_equation', 'object', 'уравнение', 'канонический', '', 'n', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:motion_integral', 'object', 'интеграл', '', 'движение:gen_sg', 'm', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:conserved_quantity', 'object', 'величина', 'сохраняемый', '', 'f', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:continuous_symmetry', 'object', 'симметрия', 'непрерывный', '', 'f', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:time_translation_symmetry', 'object', 'симметрия', '', 'сдвиг:gen_sg время:gen_sg', 'f', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:space_translation_symmetry', 'object', 'симметрия', '', 'сдвиг:gen_sg пространство:gen_sg', 'f', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:rotation_symmetry', 'object', 'симметрия', 'вращательный', '', 'f', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:noether_theorem', 'object', 'теорема', 'Нётер', '', 'f', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:hamilton_jacobi_equation', 'object', 'уравнение', '', 'Гамильтон:gen_sg Якоби:gen_sg', 'n', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:energy_integral', 'object', 'интеграл', '', 'энергия:gen_sg', 'm', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:momentum_integral', 'object', 'интеграл', '', 'импульс:gen_sg', 'm', 'kb', 'world:amech1/20', 'kb', NULL),
  ('obj:variational_derivative', 'object', 'производная', 'вариационный', '', 'f', 'kb', 'world:amech1/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lagrangian_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:action_integral', 'is_a', 'obj:integral', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:generalized_momentum', 'is_a', 'obj:momentum', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:canonical_coordinate', 'is_a', 'obj:generalized_coordinate', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:canonical_momentum', 'is_a', 'obj:generalized_momentum', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:cyclic_coordinate', 'is_a', 'obj:generalized_coordinate', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:hamiltonian_function', 'is_a', 'obj:function', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:phase_space', 'is_a', 'obj:space', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:canonical_equation', 'is_a', 'obj:equation', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:motion_integral', 'is_a', 'obj:integral', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:conserved_quantity', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:continuous_symmetry', 'is_a', 'obj:symmetry', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:time_translation_symmetry', 'is_a', 'obj:continuous_symmetry', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:space_translation_symmetry', 'is_a', 'obj:continuous_symmetry', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:rotation_symmetry', 'is_a', 'obj:continuous_symmetry', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:noether_theorem', 'is_a', 'obj:theorem', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:hamilton_jacobi_equation', 'is_a', 'obj:equation', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:energy_integral', 'is_a', 'obj:motion_integral', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:momentum_integral', 'is_a', 'obj:motion_integral', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:variational_derivative', 'is_a', 'obj:derivative', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:lagrangian_function', 'made_of', 'obj:kinetic_energy', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:lagrangian_function', 'made_of', 'obj:potential_energy', NULL, 2, 'kb', 'world:amech1/20', 'kb'),
  ('obj:action_integral', 'made_of', 'obj:lagrangian_function', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:hamiltonian_function', 'has_quality', 'obj:energy', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:lagrangian_function', 'has_quality', 'obj:energy', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:phase_space', 'has_part', 'obj:canonical_coordinate', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:phase_space', 'has_part', 'obj:canonical_momentum', NULL, 2, 'kb', 'world:amech1/20', 'kb'),
  ('obj:hamiltonian_function', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:motion_integral', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:cyclic_coordinate', 'has_quality', 'obj:conserved_quantity', NULL, 1, 'kb', 'world:amech1/20', 'kb'),
  ('obj:noether_theorem', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:amech1/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:lagrangian_function', 1, 'essential', 'is_a', 'obj:function', 'лагранжева функция — функция обобщённых координат, скоростей и времени, равная разности кинетической и потенциальной энергий в консервативной системе', 'world:amech1/20'),
  ('obj:action_integral', 1, 'essential', 'is_a', 'obj:integral', 'действие интеграл — интеграл функции Лагранжа по времени на траектории системы', 'world:amech1/20'),
  ('obj:generalized_momentum', 1, 'essential', 'is_a', 'obj:momentum', 'обобщённый импульс — производная функции Лагранжа по соответствующей обобщённой скорости', 'world:amech1/20'),
  ('obj:canonical_coordinate', 1, 'essential', 'is_a', 'obj:generalized_coordinate', 'каноническая координата — обобщённая координата, образующая с сопряжённым импульсом каноническую пару', 'world:amech1/20'),
  ('obj:canonical_momentum', 1, 'essential', 'is_a', 'obj:generalized_momentum', 'канонический импульс — импульс, сопряжённый канонической координате в гамильтоновой формулировке', 'world:amech1/20'),
  ('obj:cyclic_coordinate', 1, 'essential', 'is_a', 'obj:generalized_coordinate', 'циклическая координата — обобщённая координата, от которой функция Лагранжа явно не зависит', 'world:amech1/20'),
  ('obj:hamiltonian_function', 1, 'essential', 'is_a', 'obj:function', 'гамильтонова функция — функция канонических координат, импульсов и времени, получаемая преобразованием Лежандра функции Лагранжа', 'world:amech1/20'),
  ('obj:phase_space', 1, 'essential', 'is_a', 'obj:space', 'фазовое пространство — пространство состояний механической системы, заданных координатами и сопряжёнными импульсами', 'world:amech1/20'),
  ('obj:canonical_equation', 1, 'essential', 'is_a', 'obj:equation', 'каноническое уравнение — одно из двух дифференциальных уравнений движения в координатах и импульсах Гамильтона', 'world:amech1/20'),
  ('obj:motion_integral', 1, 'essential', 'is_a', 'obj:integral', 'интеграл движения — функция состояния и времени, сохраняющая постоянное значение вдоль движения', 'world:amech1/20'),
  ('obj:conserved_quantity', 1, 'essential', 'is_a', 'obj:physical_quantity', 'сохраняемая величина — физическая величина, значение которой не изменяется во времени для рассматриваемого движения', 'world:amech1/20'),
  ('obj:continuous_symmetry', 1, 'essential', 'is_a', 'obj:symmetry', 'непрерывная симметрия — непрерывное преобразование, оставляющее действие механической системы неизменным', 'world:amech1/20'),
  ('obj:time_translation_symmetry', 1, 'essential', 'is_a', 'obj:continuous_symmetry', 'симметрия сдвига времени — неизменность законов системы при одинаковом сдвиге начала отсчёта времени', 'world:amech1/20'),
  ('obj:space_translation_symmetry', 1, 'essential', 'is_a', 'obj:continuous_symmetry', 'симметрия сдвига пространства — неизменность законов системы при переносе всех координат на один и тот же вектор', 'world:amech1/20'),
  ('obj:rotation_symmetry', 1, 'essential', 'is_a', 'obj:continuous_symmetry', 'вращательная симметрия — неизменность законов системы при непрерывном повороте системы координат', 'world:amech1/20'),
  ('obj:noether_theorem', 1, 'essential', 'is_a', 'obj:theorem', 'Нётер теорема — утверждение о соответствии каждой непрерывной симметрии действия закону сохранения', 'world:amech1/20'),
  ('obj:hamilton_jacobi_equation', 1, 'essential', 'is_a', 'obj:equation', 'уравнение Гамильтон Якоби — уравнение для производящей функции, решение которого задаёт каноническое преобразование и интегралы движения', 'world:amech1/20'),
  ('obj:energy_integral', 1, 'essential', 'is_a', 'obj:motion_integral', 'интеграл энергии — сохраняемая энергия механической системы при отсутствии явной зависимости функции Лагранжа от времени', 'world:amech1/20'),
  ('obj:momentum_integral', 1, 'essential', 'is_a', 'obj:motion_integral', 'интеграл импульса — сохраняемый импульс механической системы при однородности пространства', 'world:amech1/20'),
  ('obj:variational_derivative', 1, 'essential', 'is_a', 'obj:derivative', 'вариационная производная — производная функционала по функции, задающая условие его стационарности', 'world:amech1/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics.analytical_mechanics', 'obj:lagrangian_function', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:action_integral', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:generalized_momentum', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:canonical_coordinate', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:canonical_momentum', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:cyclic_coordinate', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:hamiltonian_function', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:phase_space', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:canonical_equation', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:motion_integral', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:conserved_quantity', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:continuous_symmetry', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:time_translation_symmetry', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:space_translation_symmetry', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:rotation_symmetry', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:noether_theorem', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:hamilton_jacobi_equation', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:energy_integral', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:momentum_integral', 'world:amech1/20'),
  ('dom:science.physics.analytical_mechanics', 'obj:variational_derivative', 'world:amech1/20');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:amech1_lagrangian', 'функция Лагранжа', 'L = T - V', 'для консервативной системы функция Лагранжа равна разности кинетической и потенциальной энергий', 'world:amech1/20'),
  ('law:amech1_generalized_momentum', 'обобщённый импульс', 'p_i = partial(L)/partial(qdot_i)', 'обобщённый импульс является производной функции Лагранжа по обобщённой скорости', 'world:amech1/20'),
  ('law:amech1_canonical', 'канонические уравнения', 'qdot_i = partial(H)/partial(p_i); pdot_i = -partial(H)/partial(q_i)', 'канонические уравнения задают движение через функцию Гамильтона', 'world:amech1/20'),
  ('law:amech1_hamiltonian', 'функция Гамильтона', 'H = sum(p_i*qdot_i) - L', 'функция Гамильтона получается преобразованием Лежандра функции Лагранжа', 'world:amech1/20'),
  ('law:amech1_cyclic', 'интеграл циклической координаты', 'partial(L)/partial(q_i) = 0 => p_i = const', 'если координата циклическая, сопряжённый ей импульс сохраняется', 'world:amech1/20'),
  ('law:amech1_noether', 'теорема Нётер', 'continuous symmetry of S => conserved quantity', 'непрерывной симметрии действия соответствует закон сохранения', 'world:amech1/20');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:amech1_lagrangian', 1, 'obj:lagrangian_function', 'L', 'Дж', 'world:amech1/20'),
  ('law:amech1_lagrangian', 2, 'obj:kinetic_energy', 'T', 'Дж', 'world:amech1/20'),
  ('law:amech1_lagrangian', 3, 'obj:potential_energy', 'V', 'Дж', 'world:amech1/20'),
  ('law:amech1_generalized_momentum', 1, 'obj:generalized_momentum', 'p_i', 'кг·м/с', 'world:amech1/20'),
  ('law:amech1_generalized_momentum', 2, 'obj:lagrangian_function', 'L', 'Дж', 'world:amech1/20'),
  ('law:amech1_generalized_momentum', 3, 'obj:generalized_velocity', 'qdot_i', 'м/с', 'world:amech1/20'),
  ('law:amech1_canonical', 1, 'obj:canonical_coordinate', 'q_i', 'м', 'world:amech1/20'),
  ('law:amech1_canonical', 2, 'obj:canonical_momentum', 'p_i', 'кг·м/с', 'world:amech1/20'),
  ('law:amech1_canonical', 3, 'obj:hamiltonian_function', 'H', 'Дж', 'world:amech1/20'),
  ('law:amech1_hamiltonian', 1, 'obj:hamiltonian_function', 'H', 'Дж', 'world:amech1/20'),
  ('law:amech1_hamiltonian', 2, 'obj:canonical_momentum', 'p_i', 'кг·м/с', 'world:amech1/20'),
  ('law:amech1_hamiltonian', 3, 'obj:lagrangian_function', 'L', 'Дж', 'world:amech1/20'),
  ('law:amech1_cyclic', 1, 'obj:cyclic_coordinate', 'q_i', 'м', 'world:amech1/20'),
  ('law:amech1_cyclic', 2, 'obj:canonical_momentum', 'p_i', 'кг·м/с', 'world:amech1/20'),
  ('law:amech1_noether', 1, 'obj:continuous_symmetry', 'S', 'Дж·с', 'world:amech1/20'),
  ('law:amech1_noether', 2, 'obj:conserved_quantity', 'C', '1', 'world:amech1/20');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:phase_space', 'one_degree_dimension', 'размерность фазового пространства для одной степени свободы', 2, 1, '1', 'для одной степени свободы фазовое состояние задаётся одной координатой и одним сопряжённым импульсом', 'kb', 'world:amech1/20 — Лурье, «Аналитическая механика», раздел о фазовом пространстве'),
  ('obj:phase_space', 'n_degree_dimension', 'размерность фазового пространства для n степеней свободы', 2, 1, '1', 'размерность равна удвоенному числу степеней свободы: 2n; в записи указана единица на одну степень свободы', 'kb', 'world:amech1/20 — Бутенин, «Теоретическая механика», раздел о канонических переменных');
