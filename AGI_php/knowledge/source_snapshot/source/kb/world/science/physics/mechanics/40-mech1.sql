-- Теоретическая механика: динамика системы — центр масс, импульсы, моменты и реактивное движение.
-- Источники: Тарг, «Краткий курс теоретической механики»; Бутенин, «Теоретическая механика»;
-- Лурье, «Аналитическая механика»; БРЭ, статьи «Механика» и «Реактивное движение».
-- Метка строк — source = 'world:mech1/40'.

DELETE FROM rita_concept WHERE source = 'world:mech1/40';
DELETE FROM rita_relation WHERE source = 'world:mech1/40';
DELETE FROM rita_essence WHERE source = 'world:mech1/40';
DELETE FROM rita_domain_member WHERE source = 'world:mech1/40';
DELETE FROM rita_law_term WHERE source = 'world:mech1/40';
DELETE FROM rita_law WHERE source = 'world:mech1/40';
DELETE FROM rita_measure WHERE source = 'world:mech1/40';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:mechanical_system', 'object', 'система', 'механический', '', 'f', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:system_of_bodies', 'object', 'система', '', 'тело:gen_pl', 'f', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:closed_mechanical_system', 'object', 'система', 'замкнутый механический', '', 'f', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:open_mechanical_system', 'object', 'система', 'открытый механический', '', 'f', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:total_mass', 'object', 'масса', 'суммарный', '', 'f', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:center_of_mass_velocity', 'object', 'скорость', '', 'центр:gen_sg масса:gen_pl', 'f', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:center_of_mass_acceleration', 'object', 'ускорение', '', 'центр:gen_sg масса:gen_pl', 'n', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:angular_momentum', 'object', 'момент', 'кинетический', '', 'm', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:moment_of_inertia', 'object', 'момент', '', 'инерция:gen_sg', 'm', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:radius_of_gyration', 'object', 'радиус', '', 'инерция:gen_sg', 'm', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:inertia_tensor', 'object', 'тензор', '', 'инерция:gen_sg', 'm', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:force_impulse', 'object', 'импульс', '', 'сила:gen_sg', 'm', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:reactive_motion', 'object', 'движение', 'реактивный', '', 'n', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:reactive_thrust', 'object', 'тяга', 'реактивный', '', 'f', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:exhaust_velocity', 'object', 'скорость', '', 'истечение:gen_sg', 'f', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:center_mass_theorem', 'object', 'теорема', '', 'о движение:prep_sg центр:gen_sg масса:gen_pl', 'f', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:momentum_change_theorem', 'object', 'теорема', '', 'об изменение:prep_sg количество:gen_sg движение:gen_sg', 'f', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:angular_momentum_theorem', 'object', 'теорема', '', 'об изменение:prep_sg кинетический:gen_sg_m момент:gen_sg', 'f', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:parallel_axis_theorem', 'object', 'теорема', '', 'о параллельный:gen_pl ось:prep_pl', 'f', 'kb', 'world:mech1/40', 'kb', NULL),
  ('obj:rocket_equation', 'object', 'уравнение', 'реактивный', '', 'n', 'kb', 'world:mech1/40', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:mechanical_system', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:system_of_bodies', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:closed_mechanical_system', 'is_a', 'obj:mechanical_system', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:open_mechanical_system', 'is_a', 'obj:mechanical_system', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:total_mass', 'is_a', 'obj:mass', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:center_of_mass_velocity', 'is_a', 'obj:speed', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:center_of_mass_acceleration', 'is_a', 'obj:acceleration', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:angular_momentum', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:moment_of_inertia', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:radius_of_gyration', 'is_a', 'obj:length', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:inertia_tensor', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:force_impulse', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:reactive_motion', 'is_a', 'obj:motion', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:reactive_thrust', 'is_a', 'obj:force', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:exhaust_velocity', 'is_a', 'obj:speed', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:center_mass_theorem', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:momentum_change_theorem', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:angular_momentum_theorem', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:parallel_axis_theorem', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:rocket_equation', 'is_a', 'obj:differential_equation', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:mechanical_system', 'has_part', 'obj:system_of_bodies', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:system_of_bodies', 'has_quality', 'obj:total_mass', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:system_of_bodies', 'has_quality', 'obj:center_of_mass', NULL, 2, 'kb', 'world:mech1/40', 'kb'),
  ('obj:system_of_bodies', 'has_quality', 'obj:momentum', NULL, 3, 'kb', 'world:mech1/40', 'kb'),
  ('obj:system_of_bodies', 'has_quality', 'obj:angular_momentum', NULL, 4, 'kb', 'world:mech1/40', 'kb'),
  ('obj:moment_of_inertia', 'has_quality', 'obj:mass', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:moment_of_inertia', 'measured_in', 'obj:kilogram', NULL, 2, 'kb', 'world:mech1/40', 'kb'),
  ('obj:angular_momentum', 'measured_in', 'obj:kilogram', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:force_impulse', 'measured_in', 'obj:measurement_unit', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:reactive_motion', 'used_for', 'act:move', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:reactive_thrust', 'has_quality', 'obj:exhaust_velocity', NULL, 1, 'kb', 'world:mech1/40', 'kb'),
  ('obj:reactive_thrust', 'used_for', 'act:move', NULL, 2, 'kb', 'world:mech1/40', 'kb'),
  ('obj:moment_of_inertia', 'used_for', 'act:solve_tasks', NULL, 3, 'kb', 'world:mech1/40', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:mechanical_system', 1, 'essential', 'is_a', 'obj:concept', 'механическая система — совокупность материальных тел, движение и взаимодействие которых рассматривают совместно', 'world:mech1/40'),
  ('obj:system_of_bodies', 1, 'essential', 'is_a', 'obj:concept', 'система тел — совокупность тел, выделенных для совместного исследования движения и взаимодействия', 'world:mech1/40'),
  ('obj:closed_mechanical_system', 1, 'essential', 'is_a', 'obj:mechanical_system', 'замкнутая механическая система — система, на которую равнодействующая внешних сил равна нулю', 'world:mech1/40'),
  ('obj:open_mechanical_system', 1, 'essential', 'is_a', 'obj:mechanical_system', 'открытая механическая система — система, обменивающаяся массой с окружающей средой', 'world:mech1/40'),
  ('obj:total_mass', 1, 'essential', 'is_a', 'obj:mass', 'суммарная масса — масса, равная сумме масс всех тел системы', 'world:mech1/40'),
  ('obj:center_of_mass_velocity', 1, 'essential', 'is_a', 'obj:speed', 'скорость центра масс — скорость точки, положение которой задаётся центром масс системы', 'world:mech1/40'),
  ('obj:center_of_mass_acceleration', 1, 'essential', 'is_a', 'obj:acceleration', 'ускорение центра масс — ускорение точки, движение которой описывает поступательное движение системы как целого', 'world:mech1/40'),
  ('obj:angular_momentum', 1, 'essential', 'is_a', 'obj:physical_quantity', 'кинетический момент — векторная мера вращательного движения материальной системы относительно точки или оси', 'world:mech1/40'),
  ('obj:moment_of_inertia', 1, 'essential', 'is_a', 'obj:physical_quantity', 'момент инерции — мера инертности тела при вращении относительно оси', 'world:mech1/40'),
  ('obj:radius_of_gyration', 1, 'essential', 'is_a', 'obj:length', 'радиус инерции — расстояние от оси, на котором можно сосредоточить массу тела без изменения его момента инерции', 'world:mech1/40'),
  ('obj:inertia_tensor', 1, 'essential', 'is_a', 'obj:physical_quantity', 'тензор инерции — тензорная характеристика распределения массы тела относительно выбранной точки', 'world:mech1/40'),
  ('obj:force_impulse', 1, 'essential', 'is_a', 'obj:physical_quantity', 'импульс силы — векторная величина, равная интегралу силы по времени её действия', 'world:mech1/40'),
  ('obj:reactive_motion', 1, 'essential', 'is_a', 'obj:motion', 'реактивное движение — движение тела, возникающее при отделении от него части массы с относительной скоростью', 'world:mech1/40'),
  ('obj:reactive_thrust', 1, 'essential', 'is_a', 'obj:force', 'реактивная тяга — сила, возникающая вследствие изменения импульса отделяемого потока массы', 'world:mech1/40'),
  ('obj:exhaust_velocity', 1, 'essential', 'is_a', 'obj:speed', 'скорость истечения — скорость выхода рабочего тела относительно движущегося аппарата', 'world:mech1/40'),
  ('obj:center_mass_theorem', 1, 'essential', 'is_a', 'obj:law', 'теорема о движении центра масс — теорема, согласно которой центр масс движется как материальная точка под действием равнодействующей внешних сил', 'world:mech1/40'),
  ('obj:momentum_change_theorem', 1, 'essential', 'is_a', 'obj:law', 'теорема об изменении количества движения — теорема, согласно которой изменение количества движения системы равно импульсу равнодействующей внешних сил', 'world:mech1/40'),
  ('obj:angular_momentum_theorem', 1, 'essential', 'is_a', 'obj:law', 'теорема об изменении кинетического момента — теорема, согласно которой производная кинетического момента равна главному моменту внешних сил', 'world:mech1/40'),
  ('obj:parallel_axis_theorem', 1, 'essential', 'is_a', 'obj:law', 'теорема о параллельных осях — теорема, связывающая моменты инерции относительно параллельных осей', 'world:mech1/40'),
  ('obj:rocket_equation', 1, 'essential', 'is_a', 'obj:differential_equation', 'реактивное уравнение — уравнение, связывающее изменение скорости ракеты с относительной скоростью истечения и изменением её массы', 'world:mech1/40');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics.mechanics', 'obj:mechanical_system', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:system_of_bodies', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:closed_mechanical_system', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:open_mechanical_system', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:total_mass', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:center_of_mass_velocity', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:center_of_mass_acceleration', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:angular_momentum', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:moment_of_inertia', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:radius_of_gyration', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:inertia_tensor', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:force_impulse', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:reactive_motion', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:reactive_thrust', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:exhaust_velocity', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:center_mass_theorem', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:momentum_change_theorem', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:angular_momentum_theorem', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:parallel_axis_theorem', 'world:mech1/40'),
  ('dom:science.physics.mechanics', 'obj:rocket_equation', 'world:mech1/40');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:mech1_center_mass', 'теорема о движении центра масс', 'M*a_c = sum(F_ext)', 'ускорение центра масс определяется равнодействующей внешних сил', 'world:mech1/40'),
  ('law:mech1_momentum_change', 'теорема об изменении количества движения', 'dp/dt = sum(F_ext)', 'скорость изменения количества движения равна равнодействующей внешних сил', 'world:mech1/40'),
  ('law:mech1_angular_momentum', 'теорема об изменении кинетического момента', 'dL_O/dt = M_O_ext', 'скорость изменения кинетического момента равна моменту внешних сил', 'world:mech1/40'),
  ('law:mech1_parallel_axis', 'теорема о параллельных осях', 'I_O = I_C + M*d^2', 'момент инерции относительно оси равен моменту относительно параллельной оси через центр масс плюс произведение массы на квадрат расстояния', 'world:mech1/40'),
  ('law:mech1_reactive_thrust', 'реактивная тяга', 'F = dm/dt*u', 'реактивная тяга в простейшем приближении равна расходу массы, умноженному на скорость истечения', 'world:mech1/40'),
  ('law:mech1_rocket', 'реактивное уравнение', 'dv = -u*dm/m', 'элементарное приращение скорости ракеты связано с относительной скоростью истечения и относительным изменением массы', 'world:mech1/40');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:mech1_center_mass', 1, 'obj:center_of_mass_acceleration', 'a_c', 'м/с²', 'world:mech1/40'),
  ('law:mech1_center_mass', 2, 'obj:total_mass', 'M', 'кг', 'world:mech1/40'),
  ('law:mech1_center_mass', 3, 'obj:external_force', 'sum(F_ext)', 'Н', 'world:mech1/40'),
  ('law:mech1_momentum_change', 1, 'obj:momentum', 'p', 'кг·м/с', 'world:mech1/40'),
  ('law:mech1_momentum_change', 2, 'obj:external_force', 'sum(F_ext)', 'Н', 'world:mech1/40'),
  ('law:mech1_angular_momentum', 1, 'obj:angular_momentum', 'L_O', 'кг·м²/с', 'world:mech1/40'),
  ('law:mech1_angular_momentum', 2, 'obj:moment_force', 'M_O_ext', 'Н·м', 'world:mech1/40'),
  ('law:mech1_parallel_axis', 1, 'obj:moment_of_inertia', 'I_O', 'кг·м²', 'world:mech1/40'),
  ('law:mech1_parallel_axis', 2, 'obj:moment_of_inertia', 'I_C', 'кг·м²', 'world:mech1/40'),
  ('law:mech1_parallel_axis', 3, 'obj:total_mass', 'M', 'кг', 'world:mech1/40'),
  ('law:mech1_reactive_thrust', 1, 'obj:reactive_thrust', 'F', 'Н', 'world:mech1/40'),
  ('law:mech1_reactive_thrust', 2, 'obj:mass_flow', 'dm/dt', 'кг/с', 'world:mech1/40'),
  ('law:mech1_reactive_thrust', 3, 'obj:exhaust_velocity', 'u', 'м/с', 'world:mech1/40'),
  ('law:mech1_rocket', 1, 'obj:relative_velocity', 'dv', 'м/с', 'world:mech1/40'),
  ('law:mech1_rocket', 2, 'obj:exhaust_velocity', 'u', 'м/с', 'world:mech1/40'),
  ('law:mech1_rocket', 3, 'obj:total_mass', 'm', 'кг', 'world:mech1/40');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:moment_of_inertia', 'disk_example', 'момент инерции однородного диска', 1, 1, 'кг·м²', 'для диска массой 2 кг и радиусом 1 м относительно центральной оси; I = M*R²/2', 'kb', 'world:mech1/40 — Бутенин, «Теоретическая механика», раздел о моментах инерции'),
  ('obj:radius_of_gyration', 'rod_coefficient', 'коэффициент радиуса инерции стержня', 1, 12, '1', 'для однородного тонкого стержня относительно оси через центр масс перпендикулярно стержню: k²/l² = 1/12', 'kb', 'world:mech1/40 — Тарг, «Краткий курс теоретической механики», таблица моментов инерции'),
  ('obj:reactive_motion', 'specific_impulse_example', 'удельный импульс двигателя', 300, 1, 'с', 'примерное значение для жидкостного ракетного двигателя; зависит от конструкции и режима работы', 'kb', 'world:mech1/40 — БРЭ, статья «Реактивное движение»');
