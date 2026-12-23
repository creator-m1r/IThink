-- Теоретическая механика: малые колебания и устойчивость.
-- Источники: Тарг, «Краткий курс теоретической механики»; Бутенин, «Теоретическая механика»;
-- Лурье, «Аналитическая механика»; Иванов, «Детали машин»; Анурьев, «Справочник конструктора-машиностроителя»;
-- БРЭ, статьи «Колебания» и «Устойчивость»; ГОСТ ЕСКД.
-- Метка строк — source = 'world:mech1/60'.

DELETE FROM rita_concept WHERE source = 'world:mech1/60';
DELETE FROM rita_relation WHERE source = 'world:mech1/60';
DELETE FROM rita_essence WHERE source = 'world:mech1/60';
DELETE FROM rita_domain_member WHERE source = 'world:mech1/60';
DELETE FROM rita_law_term WHERE source = 'world:mech1/60';
DELETE FROM rita_law WHERE source = 'world:mech1/60';
DELETE FROM rita_measure WHERE source = 'world:mech1/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:small_oscillation', 'object', 'колебание', 'малый', '', 'n', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:oscillatory_system', 'object', 'система', 'колебательный', '', 'f', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:undamped_oscillation', 'object', 'колебание', 'незатухающий', '', 'n', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:external_excitation', 'object', 'воздействие', 'внешний периодический', '', 'n', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:forcing_frequency', 'object', 'частота', 'вынуждающий', '', 'f', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:logarithmic_decrement', 'object', 'декремент', 'логарифмический', '', 'm', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:critical_damping', 'object', 'затухание', 'критический', '', 'n', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:modal_oscillation', 'object', 'колебание', 'нормальный', '', 'n', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:stability_of_equilibrium', 'object', 'устойчивость', '', 'равновесие:gen_sg', 'f', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:stable_equilibrium', 'object', 'равновесие', 'устойчивый', '', 'n', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:unstable_equilibrium', 'object', 'равновесие', 'неустойчивый', '', 'n', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:neutral_equilibrium', 'object', 'равновесие', 'безразличный', '', 'n', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:buckling', 'object', 'потеря', '', 'устойчивость:gen_sg', 'f', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:critical_force', 'object', 'сила', 'критический', '', 'f', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:slenderness_ratio', 'object', 'отношение', '', 'гибкость:gen_sg', 'n', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:effective_length', 'object', 'длина', 'расчётный', '', 'f', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:flexural_rigidity', 'object', 'жёсткость', 'изгибный', '', 'f', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:euler_buckling_formula', 'object', 'формула', 'Эйлер', '', 'f', 'kb', 'world:mech1/60', 'kb', NULL),
  ('obj:dynamic_amplification', 'object', 'коэффициент', 'динамический', '', 'm', 'kb', 'world:mech1/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:small_oscillation', 'is_a', 'obj:oscillation', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:oscillatory_system', 'is_a', 'obj:mechanical_system', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:undamped_oscillation', 'is_a', 'obj:oscillation', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:external_excitation', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:forcing_frequency', 'is_a', 'obj:frequency', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:logarithmic_decrement', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:critical_damping', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:modal_oscillation', 'is_a', 'obj:oscillation', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:stability_of_equilibrium', 'is_a', 'obj:stability', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:stable_equilibrium', 'is_a', 'obj:equilibrium_mech', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:unstable_equilibrium', 'is_a', 'obj:equilibrium_mech', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:neutral_equilibrium', 'is_a', 'obj:equilibrium_mech', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:buckling', 'is_a', 'obj:physical_phenomenon', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:critical_force', 'is_a', 'obj:force', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:slenderness_ratio', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:effective_length', 'is_a', 'obj:length', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:flexural_rigidity', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:euler_buckling_formula', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:dynamic_amplification', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:oscillatory_system', 'has_part', 'obj:small_oscillation', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:oscillatory_system', 'has_quality', 'obj:natural_frequency', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:oscillatory_system', 'has_quality', 'obj:damping_coefficient', NULL, 2, 'kb', 'world:mech1/60', 'kb'),
  ('obj:external_excitation', 'has_quality', 'obj:forcing_frequency', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:forced_oscillation', 'made_of', 'obj:external_excitation', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:buckling', 'has_quality', 'obj:critical_force', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:critical_force', 'measured_in', 'obj:newton', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:effective_length', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:flexural_rigidity', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:mech1/60', 'kb'),
  ('obj:euler_buckling_formula', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:mech1/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:small_oscillation', 1, 'essential', 'is_a', 'obj:oscillation', 'малое колебание — колебание около положения равновесия, при котором отклонение считают достаточно малым для линеаризации уравнений движения', 'world:mech1/60'),
  ('obj:oscillatory_system', 1, 'essential', 'is_a', 'obj:mechanical_system', 'колебательная система — механическая система, способная совершать колебания около положения равновесия', 'world:mech1/60'),
  ('obj:undamped_oscillation', 1, 'essential', 'is_a', 'obj:oscillation', 'незатухающее колебание — колебание с постоянной амплитудой при отсутствии рассеяния энергии', 'world:mech1/60'),
  ('obj:external_excitation', 1, 'essential', 'is_a', 'obj:physical_phenomenon', 'внешнее периодическое воздействие — воздействие на систему, изменяющееся во времени по заданному периодическому закону', 'world:mech1/60'),
  ('obj:forcing_frequency', 1, 'essential', 'is_a', 'obj:frequency', 'вынуждающая частота — частота периодического внешнего воздействия на колебательную систему', 'world:mech1/60'),
  ('obj:logarithmic_decrement', 1, 'essential', 'is_a', 'obj:physical_quantity', 'логарифмический декремент — натуральный логарифм отношения двух последовательных амплитуд затухающего колебания одного знака', 'world:mech1/60'),
  ('obj:critical_damping', 1, 'essential', 'is_a', 'obj:physical_quantity', 'критическое затухание — значение затухания, при котором система возвращается к равновесию без колебаний за предельно короткое время', 'world:mech1/60'),
  ('obj:modal_oscillation', 1, 'essential', 'is_a', 'obj:oscillation', 'нормальное колебание — независимая форма колебаний линейной системы с одной собственной частотой', 'world:mech1/60'),
  ('obj:stability_of_equilibrium', 1, 'essential', 'is_a', 'obj:stability', 'устойчивость равновесия — свойство механической системы возвращаться к равновесию или оставаться в его окрестности после малого возмущения', 'world:mech1/60'),
  ('obj:stable_equilibrium', 1, 'essential', 'is_a', 'obj:equilibrium_mech', 'устойчивое равновесие — равновесие, при котором малое отклонение вызывает движение, остающееся в заданной окрестности положения равновесия', 'world:mech1/60'),
  ('obj:unstable_equilibrium', 1, 'essential', 'is_a', 'obj:equilibrium_mech', 'неустойчивое равновесие — равновесие, при котором сколь угодно малое отклонение может удалить систему из любой заданной окрестности', 'world:mech1/60'),
  ('obj:neutral_equilibrium', 1, 'essential', 'is_a', 'obj:equilibrium_mech', 'безразличное равновесие — равновесие, при котором после малого смещения система остаётся в новом положении равновесия', 'world:mech1/60'),
  ('obj:buckling', 1, 'essential', 'is_a', 'obj:physical_phenomenon', 'потеря устойчивости — переход конструкции из устойчивого состояния в состояние с резко изменившейся формой равновесия под действием нагрузки', 'world:mech1/60'),
  ('obj:critical_force', 1, 'essential', 'is_a', 'obj:force', 'критическая сила — наименьшая сила, при достижении которой конструкция теряет устойчивость', 'world:mech1/60'),
  ('obj:slenderness_ratio', 1, 'essential', 'is_a', 'obj:physical_quantity', 'отношение гибкости — отношение расчётной длины элемента к радиусу инерции его поперечного сечения', 'world:mech1/60'),
  ('obj:effective_length', 1, 'essential', 'is_a', 'obj:length', 'расчётная длина — длина сжатого элемента, учитывающая условия закрепления при расчёте устойчивости', 'world:mech1/60'),
  ('obj:flexural_rigidity', 1, 'essential', 'is_a', 'obj:physical_quantity', 'изгибная жёсткость — произведение модуля упругости материала на осевой момент инерции сечения', 'world:mech1/60'),
  ('obj:euler_buckling_formula', 1, 'essential', 'is_a', 'obj:law', 'формула Эйлера — зависимость критической силы потери устойчивости прямого сжатого стержня от изгибной жёсткости и расчётной длины', 'world:mech1/60'),
  ('obj:dynamic_amplification', 1, 'essential', 'is_a', 'obj:physical_quantity', 'динамический коэффициент — отношение максимального динамического отклика к соответствующему статическому отклику', 'world:mech1/60');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics.mechanics', 'obj:small_oscillation', 'world:mech1/60'), ('dom:science.physics.mechanics', 'obj:oscillatory_system', 'world:mech1/60'),
  ('dom:science.physics.mechanics', 'obj:undamped_oscillation', 'world:mech1/60'), ('dom:science.physics.mechanics', 'obj:external_excitation', 'world:mech1/60'),
  ('dom:science.physics.mechanics', 'obj:forcing_frequency', 'world:mech1/60'), ('dom:science.physics.mechanics', 'obj:logarithmic_decrement', 'world:mech1/60'),
  ('dom:science.physics.mechanics', 'obj:critical_damping', 'world:mech1/60'), ('dom:science.physics.mechanics', 'obj:modal_oscillation', 'world:mech1/60'),
  ('dom:science.physics.mechanics', 'obj:stability_of_equilibrium', 'world:mech1/60'), ('dom:science.physics.mechanics', 'obj:stable_equilibrium', 'world:mech1/60'),
  ('dom:science.physics.mechanics', 'obj:unstable_equilibrium', 'world:mech1/60'), ('dom:science.physics.mechanics', 'obj:neutral_equilibrium', 'world:mech1/60'),
  ('dom:science.physics.mechanics', 'obj:buckling', 'world:mech1/60'), ('dom:science.physics.mechanics', 'obj:critical_force', 'world:mech1/60'),
  ('dom:science.physics.mechanics', 'obj:slenderness_ratio', 'world:mech1/60'), ('dom:science.physics.mechanics', 'obj:effective_length', 'world:mech1/60'),
  ('dom:science.physics.mechanics', 'obj:flexural_rigidity', 'world:mech1/60'), ('dom:science.physics.mechanics', 'obj:euler_buckling_formula', 'world:mech1/60'),
  ('dom:science.physics.mechanics', 'obj:dynamic_amplification', 'world:mech1/60');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:mech1_small_oscillation', 'малое свободное колебание', 'x = A*cos(omega0*t + phi)', 'в линейном приближении смещение при свободном незатухающем колебании задаётся амплитудой, собственной частотой и начальной фазой', 'world:mech1/60'),
  ('law:mech1_damped_oscillation', 'затухающие колебания', 'x = A0*exp(-beta*t)*cos(omega*t + phi)', 'амплитуда затухающего колебания убывает экспоненциально при линейном сопротивлении', 'world:mech1/60'),
  ('law:mech1_log_decrement', 'логарифмический декремент', 'delta = ln(A_n/A_(n+1))', 'логарифмический декремент равен логарифму отношения соседних амплитуд одного знака', 'world:mech1/60'),
  ('law:mech1_euler', 'формула Эйлера устойчивости', 'F_cr = pi^2*E*I/l_eff^2', 'критическая сила шарнирно закреплённого прямого стержня обратно пропорциональна квадрату расчётной длины', 'world:mech1/60'),
  ('law:mech1_dynamic_amplification', 'динамический коэффициент', 'K_d = X_dynamic/X_static', 'динамический коэффициент равен отношению динамического отклика к статическому', 'world:mech1/60');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:mech1_small_oscillation', 1, 'obj:oscillation_displacement', 'x', 'м', 'world:mech1/60'), ('law:mech1_small_oscillation', 2, 'obj:oscillation_amplitude', 'A', 'м', 'world:mech1/60'), ('law:mech1_small_oscillation', 3, 'obj:natural_frequency', 'omega0', 'рад/с', 'world:mech1/60'),
  ('law:mech1_damped_oscillation', 1, 'obj:oscillation_displacement', 'x', 'м', 'world:mech1/60'), ('law:mech1_damped_oscillation', 2, 'obj:damping_coefficient', 'beta', '1/с', 'world:mech1/60'), ('law:mech1_damped_oscillation', 3, 'obj:time', 't', 'с', 'world:mech1/60'),
  ('law:mech1_log_decrement', 1, 'obj:logarithmic_decrement', 'delta', '1', 'world:mech1/60'), ('law:mech1_log_decrement', 2, 'obj:oscillation_amplitude', 'A_n', 'м', 'world:mech1/60'),
  ('law:mech1_euler', 1, 'obj:critical_force', 'F_cr', 'Н', 'world:mech1/60'), ('law:mech1_euler', 2, 'obj:flexural_rigidity', 'E*I', 'Н·м²', 'world:mech1/60'), ('law:mech1_euler', 3, 'obj:effective_length', 'l_eff', 'м', 'world:mech1/60'),
  ('law:mech1_dynamic_amplification', 1, 'obj:dynamic_amplification', 'K_d', '1', 'world:mech1/60');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:small_oscillation', 'example_amplitude', 'амплитуда в учебном приближении малых колебаний', 1, 100, 'м', 'условный пример; малость отклонения определяется масштабом конкретной системы', 'kb', 'world:mech1/60 — Бутенин, «Теоретическая механика», раздел о малых колебаниях'),
  ('obj:forcing_frequency', 'example_frequency', 'вынуждающая частота учебного примера', 2, 1, 'Гц', 'условное значение для иллюстрации вынужденных колебаний', 'kb', 'world:mech1/60 — Лурье, «Аналитическая механика», раздел о вынужденных колебаниях'),
  ('obj:critical_force', 'steel_column_example', 'критическая сила стального стержня в учебном примере', 98696, 1, 'Н', 'условный стержень с E = 200 ГПа, I = 1e-6 м² и расчётной длиной 1,414 м; формула Эйлера', 'kb', 'world:mech1/60 — Иванов, «Детали машин», раздел об устойчивости сжатых стержней'),
  ('obj:slenderness_ratio', 'example_ratio', 'отношение гибкости учебного стержня', 100, 1, '1', 'условный безразмерный пример; точное значение зависит от сечения и закрепления', 'kb', 'world:mech1/60 — Анурьев, «Справочник конструктора-машиностроителя», раздел об устойчивости'),
  ('obj:dynamic_amplification', 'resonance_example', 'динамический коэффициент в учебном примере', 10, 1, '1', 'условное значение вблизи резонанса; зависит от затухания и отношения частот', 'kb', 'world:mech1/60 — Лурье, «Аналитическая механика», раздел о резонансе');
