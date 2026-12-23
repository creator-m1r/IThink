-- Теоретическая механика: динамика точки — законы Ньютона, силы и колебания.
-- Источники: Тарг, «Краткий курс теоретической механики»; Бутенин, «Теоретическая механика»;
-- Лурье, «Аналитическая механика»; БРЭ, статьи «Динамика» и «Колебания».
-- Метка строк — source = 'world:mech1/30'.

DELETE FROM rita_concept WHERE source = 'world:mech1/30';
DELETE FROM rita_relation WHERE source = 'world:mech1/30';
DELETE FROM rita_essence WHERE source = 'world:mech1/30';
DELETE FROM rita_domain_member WHERE source = 'world:mech1/30';
DELETE FROM rita_law_term WHERE source = 'world:mech1/30';
DELETE FROM rita_law WHERE source = 'world:mech1/30';
DELETE FROM rita_measure WHERE source = 'world:mech1/30';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:newton_first_law', 'object', 'закон', 'первый', 'ньютон:gen_sg', 'm', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:newton_third_law', 'object', 'закон', 'третий', 'ньютон:gen_sg', 'm', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:inertial_reference_frame', 'object', 'система', 'инерциальный', 'отсчёт:gen_sg', 'f', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:motion_equation', 'object', 'уравнение', '', 'движение:gen_sg', 'n', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:free_oscillation', 'object', 'колебание', 'свободный', '', 'n', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:natural_frequency', 'object', 'частота', 'собственный', '', 'f', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:resonant_frequency', 'object', 'частота', 'резонансный', '', 'f', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:damping_coefficient', 'object', 'коэффициент', '', 'затухание:gen_sg', 'm', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:restoring_force', 'object', 'сила', 'возвращающий', '', 'f', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:elastic_force', 'object', 'сила', 'упругий', '', 'f', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:friction_force', 'object', 'сила', '', 'трение:gen_sg', 'f', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:normal_force', 'object', 'сила', 'нормальный', '', 'f', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:tension_force', 'object', 'сила', '', 'натяжение:gen_sg', 'f', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:weight_force', 'object', 'сила', '', 'тяжесть:gen_sg', 'f', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:centripetal_force', 'object', 'сила', 'центростремительный', '', 'f', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:oscillation_displacement', 'object', 'перемещение', 'колебательный', '', 'n', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:oscillation_amplitude', 'object', 'амплитуда', '', 'колебание:gen_sg', 'f', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:equilibrium_position', 'object', 'положение', 'равновесный', '', 'n', 'kb', 'world:mech1/30', 'kb', NULL),
  ('obj:initial_condition', 'object', 'условие', 'начальный', '', 'n', 'kb', 'world:mech1/30', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:newton_first_law', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:newton_third_law', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:inertial_reference_frame', 'is_a', 'obj:reference_frame', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:motion_equation', 'is_a', 'obj:differential_equation', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:free_oscillation', 'is_a', 'obj:oscillation', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:natural_frequency', 'is_a', 'obj:frequency', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:resonant_frequency', 'is_a', 'obj:frequency', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:damping_coefficient', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:restoring_force', 'is_a', 'obj:force', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:elastic_force', 'is_a', 'obj:force', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:friction_force', 'is_a', 'obj:force', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:normal_force', 'is_a', 'obj:force', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:tension_force', 'is_a', 'obj:force', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:weight_force', 'is_a', 'obj:force', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:centripetal_force', 'is_a', 'obj:force', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:oscillation_displacement', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:oscillation_amplitude', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:equilibrium_position', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:initial_condition', 'is_a', 'obj:condition', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:elastic_force', 'has_quality', 'obj:elasticity', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:friction_force', 'has_quality', 'obj:friction', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:free_oscillation', 'has_part', 'obj:oscillation_displacement', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:free_oscillation', 'has_quality', 'obj:oscillation_amplitude', NULL, 2, 'kb', 'world:mech1/30', 'kb'),
  ('obj:free_oscillation', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:mech1/30', 'kb'),
  ('obj:natural_frequency', 'measured_in', 'obj:hertz', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:resonant_frequency', 'measured_in', 'obj:hertz', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:oscillation_amplitude', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:oscillation_displacement', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:mech1/30', 'kb'),
  ('obj:damping_coefficient', 'measured_in', 'obj:time', NULL, 1, 'kb', 'world:mech1/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:newton_first_law', 1, 'essential', 'is_a', 'obj:law', 'первый закон Ньютона — закон, согласно которому тело сохраняет покой или равномерное прямолинейное движение, если равнодействующая сил равна нулю', 'world:mech1/30'),
  ('obj:newton_third_law', 1, 'essential', 'is_a', 'obj:law', 'третий закон Ньютона — закон, согласно которому тела действуют друг на друга силами, равными по модулю и противоположными по направлению', 'world:mech1/30'),
  ('obj:inertial_reference_frame', 1, 'essential', 'is_a', 'obj:reference_frame', 'инерциальная система отсчёта — система отсчёта, в которой свободная материальная точка движется равномерно и прямолинейно', 'world:mech1/30'),
  ('obj:motion_equation', 1, 'essential', 'is_a', 'obj:differential_equation', 'уравнение движения — дифференциальное уравнение, связывающее положение точки, время и действующие силы', 'world:mech1/30'),
  ('obj:free_oscillation', 1, 'essential', 'is_a', 'obj:oscillation', 'свободное колебание — колебание системы около положения равновесия после начального отклонения без периодического внешнего воздействия', 'world:mech1/30'),
  ('obj:natural_frequency', 1, 'essential', 'is_a', 'obj:frequency', 'собственная частота — частота свободных колебаний системы, определяемая её параметрами', 'world:mech1/30'),
  ('obj:resonant_frequency', 1, 'essential', 'is_a', 'obj:frequency', 'резонансная частота — частота внешнего воздействия, при близости к которой амплитуда вынужденных колебаний резко возрастает', 'world:mech1/30'),
  ('obj:damping_coefficient', 1, 'essential', 'is_a', 'obj:physical_quantity', 'коэффициент затухания — физическая величина, характеризующая скорость уменьшения амплитуды колебаний', 'world:mech1/30'),
  ('obj:restoring_force', 1, 'essential', 'is_a', 'obj:force', 'возвращающая сила — сила, направленная к положению устойчивого равновесия', 'world:mech1/30'),
  ('obj:elastic_force', 1, 'essential', 'is_a', 'obj:force', 'сила упругости — сила, возникающая при деформации и стремящаяся восстановить исходную форму тела', 'world:mech1/30'),
  ('obj:friction_force', 1, 'essential', 'is_a', 'obj:force', 'сила трения — сила сопротивления относительному движению соприкасающихся тел', 'world:mech1/30'),
  ('obj:normal_force', 1, 'essential', 'is_a', 'obj:force', 'нормальная сила — составляющая контактной силы, перпендикулярная поверхности соприкосновения', 'world:mech1/30'),
  ('obj:tension_force', 1, 'essential', 'is_a', 'obj:force', 'сила натяжения — сила, с которой натянутая нить или связь действует на присоединённое тело', 'world:mech1/30'),
  ('obj:weight_force', 1, 'essential', 'is_a', 'obj:force', 'сила тяжести — сила притяжения тела Землёй или другим небесным телом', 'world:mech1/30'),
  ('obj:centripetal_force', 1, 'essential', 'is_a', 'obj:force', 'центростремительная сила — равнодействующая, направленная к центру кривизны траектории при криволинейном движении', 'world:mech1/30'),
  ('obj:oscillation_displacement', 1, 'essential', 'is_a', 'obj:physical_quantity', 'колебательное перемещение — отклонение точки от положения равновесия при колебательном движении', 'world:mech1/30'),
  ('obj:oscillation_amplitude', 1, 'essential', 'is_a', 'obj:physical_quantity', 'амплитуда колебания — наибольшее по модулю отклонение точки от положения равновесия', 'world:mech1/30'),
  ('obj:equilibrium_position', 1, 'essential', 'is_a', 'obj:physical_quantity', 'равновесное положение — положение точки, в котором равнодействующая сил равна нулю', 'world:mech1/30'),
  ('obj:initial_condition', 1, 'essential', 'is_a', 'obj:condition', 'начальное условие — заданное значение координаты или скорости в начальный момент движения', 'world:mech1/30');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics.mechanics', 'obj:newton_first_law', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:newton_third_law', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:inertial_reference_frame', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:motion_equation', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:free_oscillation', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:natural_frequency', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:resonant_frequency', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:damping_coefficient', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:restoring_force', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:elastic_force', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:friction_force', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:normal_force', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:tension_force', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:weight_force', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:centripetal_force', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:oscillation_displacement', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:oscillation_amplitude', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:equilibrium_position', 'world:mech1/30'),
  ('dom:science.physics.mechanics', 'obj:initial_condition', 'world:mech1/30');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:mech1_newton_first', 'первый закон Ньютона', 'sum(F) = 0 -> v = const', 'при нулевой равнодействующей тело сохраняет скорость', 'world:mech1/30'),
  ('law:mech1_newton_second', 'уравнение движения точки', 'm*d2r/dt2 = F', 'равнодействующая сил равна произведению массы точки на её ускорение', 'world:mech1/30'),
  ('law:mech1_newton_third', 'третий закон Ньютона', 'F12 = -F21', 'силы взаимодействия двух тел равны по модулю и противоположны по направлению', 'world:mech1/30'),
  ('law:mech1_free_oscillation', 'свободное гармоническое колебание', 'x = A*cos(omega0*t + phi)', 'без затухания смещение при свободном гармоническом колебании задаётся амплитудой, собственной частотой и начальной фазой', 'world:mech1/30'),
  ('law:mech1_resonance', 'резонанс', 'omega = omega0', 'резонанс возникает при совпадении частоты внешнего воздействия с собственной частотой системы', 'world:mech1/30');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:mech1_newton_first', 1, 'obj:force', 'sum(F)', 'Н', 'world:mech1/30'),
  ('law:mech1_newton_first', 2, 'obj:speed', 'v', 'м/с', 'world:mech1/30'),
  ('law:mech1_newton_second', 1, 'obj:force', 'F', 'Н', 'world:mech1/30'),
  ('law:mech1_newton_second', 2, 'obj:mass', 'm', 'кг', 'world:mech1/30'),
  ('law:mech1_newton_second', 3, 'obj:acceleration', 'd2r/dt2', 'м/с²', 'world:mech1/30'),
  ('law:mech1_newton_third', 1, 'obj:force', 'F12', 'Н', 'world:mech1/30'),
  ('law:mech1_newton_third', 2, 'obj:force', 'F21', 'Н', 'world:mech1/30'),
  ('law:mech1_free_oscillation', 1, 'obj:oscillation_displacement', 'x', 'м', 'world:mech1/30'),
  ('law:mech1_free_oscillation', 2, 'obj:oscillation_amplitude', 'A', 'м', 'world:mech1/30'),
  ('law:mech1_free_oscillation', 3, 'obj:natural_frequency', 'omega0', 'рад/с', 'world:mech1/30'),
  ('law:mech1_free_oscillation', 4, 'obj:time', 't', 'с', 'world:mech1/30'),
  ('law:mech1_resonance', 1, 'obj:resonant_frequency', 'omega', 'рад/с', 'world:mech1/30'),
  ('law:mech1_resonance', 2, 'obj:natural_frequency', 'omega0', 'рад/с', 'world:mech1/30');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:natural_frequency', 'si_unit', 'единица собственной частоты', 1, 1, 'Гц', 'частота повторения свободного колебания', 'kb', 'world:mech1/30 — Бутенин, «Теоретическая механика», раздел о колебаниях'),
  ('obj:resonant_frequency', 'si_unit', 'единица резонансной частоты', 1, 1, 'Гц', 'частота внешнего воздействия при резонансе', 'kb', 'world:mech1/30 — Лурье, «Аналитическая механика», раздел о вынужденных колебаниях'),
  ('obj:weight_force', 'standard_acceleration', 'стандартное ускорение свободного падения', 980665, 100000, 'м/с²', 'ускорение свободного падения у поверхности Земли в стандартном приближении', 'kb', 'world:mech1/30 — ГОСТ 8.417 и БРЭ, статья «Ускорение свободного падения»');
