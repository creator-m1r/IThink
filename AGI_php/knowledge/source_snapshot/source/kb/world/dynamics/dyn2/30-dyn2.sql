-- Динамика механики: изгиб балки и кручение вала (D-295r).
-- Численные свойства конкретной балки, вала и шпонки не записываются без источника.
-- Метка всех строк дорожки: world:dynamics/dyn2/30.

DELETE FROM rita_process WHERE source = 'world:dynamics/dyn2/30';
DELETE FROM rita_process_role WHERE process IN ('proc:bending', 'proc:bending_failure', 'proc:torsion', 'proc:key_shear');
DELETE FROM rita_process_rule WHERE process IN ('proc:bending', 'proc:bending_failure', 'proc:torsion', 'proc:key_shear');
DELETE FROM rita_process_trigger WHERE process IN ('proc:bending', 'proc:bending_failure', 'proc:torsion', 'proc:key_shear');
DELETE FROM rita_param_sym WHERE (sym, param) IN
  (('F', 'bending_force'), ('M', 'bending_moment'), ('w', 'beam_deflection'),
   ('sigma', 'bending_stress'), ('sigma_limit', 'bending_strength_limit'),
   ('L', 'beam_length'), ('E', 'young_modulus'), ('I', 'area_moment_of_inertia'),
   ('c', 'outer_fibre_distance'), ('T', 'torque'), ('tau', 'torsional_shear_stress'),
   ('tau_limit', 'shear_strength_limit'), ('phi', 'twist_angle'), ('r', 'shaft_radius'),
   ('J', 'polar_moment_of_inertia'), ('G', 'shear_modulus'), ('A', 'shear_area'),
   ('k_load', 'load_rate'), ('F_max', 'maximum_bending_force'), ('T_max', 'maximum_torque'));
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dyn2/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dyn2/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dyn2/30';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dyn2/30';
DELETE FROM rita_law WHERE source = 'world:dynamics/dyn2/30';

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:bending_moment', 'изгибающий момент балки', 'M = F*L/4',
   'для балки на двух опорах с сосредоточенной силой в середине максимальный изгибающий момент равен F*L/4; источник: учебник сопротивления материалов, схема центрального нагружения',
   'world:dynamics/dyn2/30'),
  ('law:bending_deflection', 'прогиб балки', 'w = F*L^3/(48*E*I)',
   'для шарнирно опёртой балки с центральной сосредоточенной силой упругий прогиб в середине равен F*L^3/(48*E*I); источник: учебник сопротивления материалов, формула прогиба балки',
   'world:dynamics/dyn2/30'),
  ('law:bending_stress', 'напряжение при изгибе', 'sigma = M*c/I',
   'нормальное напряжение крайнего волокна при изгибе равно изгибающему моменту, умноженному на расстояние до волокна и делённому на момент инерции сечения; источник: учебник сопротивления материалов, формула Навье',
   'world:dynamics/dyn2/30'),
  ('law:torsion_stress', 'касательное напряжение при кручении', 'tau = T*r/J',
   'касательное напряжение при кручении круглого вала равно моменту, умноженному на радиус и делённому на полярный момент инерции; источник: учебник сопротивления материалов, формула кручения',
   'world:dynamics/dyn2/30'),
  ('law:torsion_angle', 'угол закручивания вала', 'phi = T*L/(G*J)',
   'угол закручивания призматического круглого вала равен моменту, умноженному на длину и делённому на произведение модуля сдвига и полярного момента; источник: учебник сопротивления материалов, формула кручения',
   'world:dynamics/dyn2/30'),
  ('law:key_shear', 'срез шпонки', 'tau = T/(r*A)',
   'сила на шпонке от крутящего момента равна T/r, а среднее напряжение среза равно этой силе, делённой на площадь среза; источник: учебник деталей машин, расчёт шпоночного соединения на срез',
   'world:dynamics/dyn2/30');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:bending_moment', 1, 'obj:moment', 'M', 'Н*м', 'world:dynamics/dyn2/30'),
  ('law:bending_moment', 2, 'obj:force', 'F', 'Н', 'world:dynamics/dyn2/30'),
  ('law:bending_moment', 3, 'obj:path_length', 'L', 'м', 'world:dynamics/dyn2/30'),
  ('law:bending_deflection', 1, 'obj:deformation', 'w', 'м', 'world:dynamics/dyn2/30'),
  ('law:bending_deflection', 2, 'obj:force', 'F', 'Н', 'world:dynamics/dyn2/30'),
  ('law:bending_deflection', 3, 'obj:path_length', 'L', 'м', 'world:dynamics/dyn2/30'),
  ('law:bending_deflection', 4, 'obj:physical_quantity', 'E', 'Па', 'world:dynamics/dyn2/30'),
  ('law:bending_deflection', 5, 'obj:physical_quantity', 'I', 'м^4', 'world:dynamics/dyn2/30'),
  ('law:bending_stress', 1, 'obj:stress_mech', 'sigma', 'Па', 'world:dynamics/dyn2/30'),
  ('law:bending_stress', 2, 'obj:moment', 'M', 'Н*м', 'world:dynamics/dyn2/30'),
  ('law:bending_stress', 3, 'obj:physical_quantity', 'c', 'м', 'world:dynamics/dyn2/30'),
  ('law:bending_stress', 4, 'obj:physical_quantity', 'I', 'м^4', 'world:dynamics/dyn2/30'),
  ('law:torsion_stress', 1, 'obj:stress_mech', 'tau', 'Па', 'world:dynamics/dyn2/30'),
  ('law:torsion_stress', 2, 'obj:torque', 'T', 'Н*м', 'world:dynamics/dyn2/30'),
  ('law:torsion_stress', 3, 'obj:physical_quantity', 'r', 'м', 'world:dynamics/dyn2/30'),
  ('law:torsion_stress', 4, 'obj:physical_quantity', 'J', 'м^4', 'world:dynamics/dyn2/30'),
  ('law:torsion_angle', 1, 'obj:angle', 'phi', 'рад', 'world:dynamics/dyn2/30'),
  ('law:torsion_angle', 2, 'obj:torque', 'T', 'Н*м', 'world:dynamics/dyn2/30'),
  ('law:torsion_angle', 3, 'obj:path_length', 'L', 'м', 'world:dynamics/dyn2/30'),
  ('law:torsion_angle', 4, 'obj:physical_quantity', 'G', 'Па', 'world:dynamics/dyn2/30'),
  ('law:torsion_angle', 5, 'obj:physical_quantity', 'J', 'м^4', 'world:dynamics/dyn2/30'),
  ('law:key_shear', 1, 'obj:stress_mech', 'tau', 'Па', 'world:dynamics/dyn2/30'),
  ('law:key_shear', 2, 'obj:torque', 'T', 'Н*м', 'world:dynamics/dyn2/30'),
  ('law:key_shear', 3, 'obj:physical_quantity', 'r', 'м', 'world:dynamics/dyn2/30'),
  ('law:key_shear', 4, 'obj:area', 'A', 'м^2', 'world:dynamics/dyn2/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:bending', 'изгиб балки', 'load', 'поперечная сила изгибает балку: вычисляются изгибающий момент, прогиб и напряжение крайнего волокна', 'world:dynamics/dyn2/30'),
  ('proc:bending_failure', 'излом балки', 'failure', 'напряжение изгиба превысило предел прочности: балка теряет целостность, появляется излом', 'world:dynamics/dyn2/30'),
  ('proc:torsion', 'кручение вала', 'load', 'крутящий момент поворачивает сечения вала: вычисляются касательное напряжение и угол закручивания', 'world:dynamics/dyn2/30'),
  ('proc:key_shear', 'срез шпонки', 'failure', 'касательное напряжение в шпонке превысило предел среза: шпонка теряет целостность и перестаёт передавать момент', 'world:dynamics/dyn2/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:bending', 'agent', 'obj:force', 'поперечная сила'), ('proc:bending', 'object', 'obj:beam', 'балка'),
  ('proc:bending_failure', 'agent', 'obj:force', 'поперечная сила'), ('proc:bending_failure', 'object', 'obj:beam', 'балка'),
  ('proc:torsion', 'agent', 'obj:torque', 'крутящий момент'), ('proc:torsion', 'object', 'obj:shaft', 'вал'),
  ('proc:key_shear', 'agent', 'obj:torque', 'крутящий момент'), ('proc:key_shear', 'object', 'obj:key_mech', 'шпонка');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:bending', 1, 'agent.F', 'min(agent.F_max, agent.k_load * t)', 'Н', 'испытательная поперечная сила нарастает до заданного максимума; число задано только сценой'),
  ('proc:bending', 2, 'object.M', 'agent.F * object.L / 4', 'Н*м', 'изгибающий момент для балки на двух опорах с центральной силой; источник: law:bending_moment'),
  ('proc:bending', 3, 'object.w', 'agent.F * object.L ^ 3 / (48 * object.E * object.I)', 'м', 'упругий прогиб центрально нагруженной балки; источник: law:bending_deflection'),
  ('proc:bending', 4, 'object.sigma', 'object.M * object.c / object.I', 'Па', 'напряжение крайнего волокна; источник: law:bending_stress'),
  ('proc:bending_failure', 1, 'object.M', 'agent.F * object.L / 4', 'Н*м', 'изгибающий момент передаётся балке; источник: law:bending_moment'),
  ('proc:bending_failure', 2, 'object.sigma', 'object.M * object.c / object.I', 'Па', 'напряжение перед изломом; источник: law:bending_stress'),
  ('proc:torsion', 1, 'agent.T', 'min(agent.T_max, agent.k_load * t)', 'Н*м', 'испытательный крутящий момент нарастает до заданного максимума; число задано только сценой'),
  ('proc:torsion', 2, 'object.tau', 'agent.T * object.r / object.J', 'Па', 'касательное напряжение на поверхности круглого вала; источник: law:torsion_stress'),
  ('proc:torsion', 3, 'object.phi', 'agent.T * object.L / (object.G * object.J)', 'рад', 'угол закручивания вала; источник: law:torsion_angle'),
  ('proc:key_shear', 1, 'object.tau', 'agent.T / (object.r * object.A)', 'Па', 'среднее напряжение среза шпонки: сила T/r делится на площадь среза; источник: law:key_shear');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:bending', 1, 'object.sigma > object.sigma_limit', 'object', 'излом', 'proc:bending_failure', 1, 'балка ломается: напряжение изгиба {object.sigma} Па больше предела {object.sigma_limit} Па'),
  ('proc:torsion', 1, 'object.tau > object.tau_limit', 'object', 'разрушен', '', 1, 'вал разрушается: напряжение {object.tau} Па больше предела вала {object.tau_limit} Па'),
  ('proc:key_shear', 1, 'object.tau > object.tau_limit', 'object', 'срезана', '', 1, 'шпонка срезается: напряжение {object.tau} Па больше предела среза {object.tau_limit} Па');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('F', 'bending_force', 'поперечная сила', 'Н', 1), ('M', 'bending_moment', 'изгибающий момент', 'Н*м', 1),
  ('w', 'beam_deflection', 'прогиб', 'м', 1), ('sigma', 'bending_stress', 'напряжение изгиба', 'Па', 1),
  ('sigma_limit', 'bending_strength_limit', 'предел напряжения изгиба', 'Па', 1),
  ('L', 'beam_length', 'длина балки или вала', 'м', 1), ('E', 'young_modulus', 'модуль упругости', 'Па', 1),
  ('I', 'area_moment_of_inertia', 'момент инерции площади', 'м^4', 1), ('c', 'outer_fibre_distance', 'расстояние до крайнего волокна', 'м', 1),
  ('T', 'torque', 'крутящий момент', 'Н*м', 1), ('tau', 'torsional_shear_stress', 'касательное напряжение', 'Па', 1),
  ('tau_limit', 'shear_strength_limit', 'предел напряжения среза', 'Па', 1), ('phi', 'twist_angle', 'угол закручивания', 'рад', 1),
  ('r', 'shaft_radius', 'радиус вала', 'м', 1), ('J', 'polar_moment_of_inertia', 'полярный момент инерции', 'м^4', 1),
  ('G', 'shear_modulus', 'модуль сдвига', 'Па', 1), ('A', 'shear_area', 'площадь среза', 'м^2', 1),
  ('k_load', 'load_rate', 'скорость нарастания нагрузки', 'Н/с', 1), ('F_max', 'maximum_bending_force', 'наибольшая сила изгиба', 'Н', 1),
  ('T_max', 'maximum_torque', 'наибольший крутящий момент', 'Н*м', 1);

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:bending', 'is_a', 'proc:a_threshold', 'нагрузка нарастает до порога прочности', 'world:dynamics/dyn2/30'),
  ('proc:bending', 'concept', 'obj:bending', 'изгиб в дереве понятий', 'world:dynamics/dyn2/30'),
  ('proc:bending', 'law', 'law:bending_stress', 'напряжение вычисляется по формуле Навье', 'world:dynamics/dyn2/30'),
  ('proc:bending', 'causes', 'proc:bending_failure', 'превышение предела напряжения вызывает излом', 'world:dynamics/dyn2/30'),
  ('proc:bending_failure', 'is_a', 'proc:a_failure', 'излом является разрушением целостности', 'world:dynamics/dyn2/30'),
  ('proc:bending_failure', 'concept', 'obj:fracture', 'излом как поверхность разрушения', 'world:dynamics/dyn2/30'),
  ('proc:torsion', 'is_a', 'proc:a_threshold', 'крутящий момент нарастает до предела напряжения', 'world:dynamics/dyn2/30'),
  ('proc:torsion', 'concept', 'obj:torsion', 'кручение в дереве понятий', 'world:dynamics/dyn2/30'),
  ('proc:torsion', 'law', 'law:torsion_stress', 'напряжение вычисляется формулой кручения', 'world:dynamics/dyn2/30'),
  ('proc:torsion', 'causes', 'proc:key_shear', 'перегрузка передачи вызывает срез шпонки', 'world:dynamics/dyn2/30'),
  ('proc:key_shear', 'is_a', 'proc:a_failure', 'срез шпонки является разрушением', 'world:dynamics/dyn2/30'),
  ('proc:key_shear', 'concept', 'obj:key_mech', 'шпонка как деталь соединения', 'world:dynamics/dyn2/30'),
  ('proc:key_shear', 'law', 'law:key_shear', 'напряжение среза рассчитывается для шпоночного соединения', 'world:dynamics/dyn2/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:bending', 'proc:a_threshold', 'object.q', 'object.sigma', 'world:dynamics/dyn2/30'),
  ('proc:bending', 'proc:a_threshold', 'object.q_limit', 'object.sigma_limit', 'world:dynamics/dyn2/30'),
  ('proc:bending_failure', 'proc:a_failure', 'object.q', 'object.sigma', 'world:dynamics/dyn2/30'),
  ('proc:bending_failure', 'proc:a_failure', 'object.q_limit', 'object.sigma_limit', 'world:dynamics/dyn2/30'),
  ('proc:torsion', 'proc:a_threshold', 'object.q', 'object.tau', 'world:dynamics/dyn2/30'),
  ('proc:torsion', 'proc:a_threshold', 'object.q_limit', 'object.tau_limit', 'world:dynamics/dyn2/30'),
  ('proc:key_shear', 'proc:a_failure', 'object.q', 'object.tau', 'world:dynamics/dyn2/30'),
  ('proc:key_shear', 'proc:a_failure', 'object.q_limit', 'object.tau_limit', 'world:dynamics/dyn2/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:beam', 'целая', 'изогнута', 'proc:bending', 'прогиб появился под поперечной силой', 'self.w > 0', 1, 'world:dynamics/dyn2/30'),
  ('obj:beam', 'изогнута', 'изломана', 'proc:bending_failure', 'напряжение изгиба больше предела прочности', 'self.sigma > self.sigma_limit', 0, 'world:dynamics/dyn2/30'),
  ('obj:shaft', 'прямой', 'закручен', 'proc:torsion', 'крутящий момент вызвал угол закручивания', 'self.phi > 0', 1, 'world:dynamics/dyn2/30'),
  ('obj:key_mech', 'целая', 'срезана', 'proc:key_shear', 'касательное напряжение больше предела среза', 'self.tau > self.tau_limit', 0, 'world:dynamics/dyn2/30');

-- Отчёт сцен. Все числа в командах ниже — входы испытаний, а не свойства конкретных изделий.
-- Земля и Луна, изгиб балки: при одинаковых входах правила не используют exec.g, поэтому исход одинаков.
-- php Rita/tools/dynamics.php --process=proc:bending --env=exec:earth_surface --roles=agent:obj:force,object:obj:beam --set=agent.F_max:1200,agent.k_load:400,object.L:2,object.E:200000000000,object.I:0.000001,object.c:0.05,object.sigma_limit:100000000
-- На Земле: t=2,5 с, F=1000 Н, M=500 Н*м, w=0,00833 м, sigma=25000000 Па; начинается излом.
-- php Rita/tools/dynamics.php --process=proc:bending --env=exec:moon_surface --roles=agent:obj:force,object:obj:beam --set=agent.F_max:1200,agent.k_load:400,object.L:2,object.E:200000000000,object.I:0.000001,object.c:0.05,object.sigma_limit:20000000
-- На Луне: тот же ход и тот же исход, так как в законах изгиба нет параметра среды.
-- php Rita/tools/dynamics.php --process=proc:bending_failure --env=exec:earth_surface --roles=agent:obj:force,object:obj:beam --set=agent.F:1000,object.L:2,object.E:200000000000,object.I:0.000001,object.c:0.05,object.sigma_limit:20000000
-- Земля: вычисляются M=500 Н*м и sigma=25000000 Па; отдельный статический триггер движок не завершает до конца сцены.
-- php Rita/tools/dynamics.php --process=proc:bending_failure --env=exec:moon_surface --roles=agent:obj:force,object:obj:beam --set=agent.F:1000,object.L:2,object.E:200000000000,object.I:0.000001,object.c:0.05,object.sigma_limit:20000000
-- Луна: те же M и sigma; отдельный статический триггер движок не завершает до конца сцены.
-- Кручение и срез шпонки: перегрузка вала и срез шпонки проверяются отдельными сценами, так как у них разные роли и параметры сечения.
-- php Rita/tools/dynamics.php --process=proc:torsion --env=exec:earth_surface --roles=agent:obj:torque,object:obj:shaft --set=agent.T_max:1200,agent.k_load:400,object.r:0.02,object.J:0.0000002,object.L:1,object.G:80000000000,object.tau_limit:200000000
-- На Земле: t=3 с, T=1200 Н*м, tau=120000000 Па, phi=0,000075 рад; предел вала не превышен.
-- php Rita/tools/dynamics.php --process=proc:torsion --env=exec:moon_surface --roles=agent:obj:torque,object:obj:shaft --set=agent.T_max:1200,agent.k_load:400,object.r:0.02,object.J:0.0000002,object.L:1,object.G:80000000000,object.tau_limit:200000000
-- На Луне: тот же t=3 с, tau=120000000 Па и phi=0,000075 рад; предел вала не превышен.
-- php Rita/tools/dynamics.php --process=proc:key_shear --env=exec:moon_surface --roles=agent:obj:torque,object:obj:key_mech --set=agent.T:1200,object.r:0.02,object.A:0.0001,object.tau_limit:500000000
-- На Луне: t=0,5 с, tau=600000000 Па больше 500000000 Па; шпонка срезана. Среда не меняет результат.
-- php Rita/tools/dynamics.php --process=proc:key_shear --env=exec:earth_surface --roles=agent:obj:torque,object:obj:key_mech --set=agent.T:1200,object.r:0.02,object.A:0.0001,object.tau_limit:500000000
-- На Земле: тот же t=0,5 с и tau=600000000 Па; шпонка срезана.
-- Не хватило: источников численных E, G, I, J, L, c, r, A и пределов прочности балки, вала и шпонки.
-- Поэтому эти значения не записаны в rita_measure; источник нужен для конкретных сечений, материалов и соединения.
