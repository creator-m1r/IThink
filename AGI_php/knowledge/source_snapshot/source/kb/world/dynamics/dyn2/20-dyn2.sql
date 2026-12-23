-- Динамика механики: сжатие стойки, потеря устойчивости по Эйлеру,
-- местное смятие и раздавливание (D-295r).
-- Численные свойства конкретной стойки и материала не записываются без источника.
-- Метка всех строк с источником: world:dynamics/dyn2/20.

DELETE FROM rita_process WHERE source = 'world:dynamics/dyn2/20';
DELETE FROM rita_process_role WHERE process IN ('proc:compression', 'proc:buckling', 'proc:crushing');
DELETE FROM rita_process_rule WHERE process IN ('proc:compression', 'proc:buckling', 'proc:crushing');
DELETE FROM rita_process_trigger WHERE process IN ('proc:compression', 'proc:buckling', 'proc:crushing');
DELETE FROM rita_param_sym WHERE (sym, param) IN
  (('F', 'compression_force'), ('F_cr', 'critical_buckling_force'), ('E', 'young_modulus'),
   ('I', 'area_moment_of_inertia'), ('K', 'effective_length_factor'), ('L', 'column_length'),
   ('pi2', 'pi_squared'), ('k', 'compression_stiffness'), ('delta', 'compression_shortening'),
   ('A', 'cross_section_area'), ('p', 'compression_stress'), ('p_cr', 'crushing_stress_limit'));
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dyn2/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dyn2/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dyn2/20';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dyn2/20';
DELETE FROM rita_law WHERE source = 'world:dynamics/dyn2/20';

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:hooke_compression', 'закон Гука при сжатии', 'F = k*delta',
   'при упругом сжатии сила равна жёсткости стойки, умноженной на укорочение; источник: учебник сопротивления материалов, раздел упругой деформации',
   'world:dynamics/dyn2/20'),
  ('law:euler_buckling', 'формула Эйлера для критической силы', 'F_cr = pi^2*E*I/(K*L)^2',
   'критическая сила потери устойчивости шарнирно закреплённого или иным образом закреплённого сжатого стержня; источник: Euler, 1757, формула критической силы сжатого стержня',
   'world:dynamics/dyn2/20'),
  ('law:compression_stress', 'механическое напряжение при сжатии', 'p = F/A',
   'среднее нормальное напряжение равно сжимающей силе, делённой на площадь поперечного сечения; источник: определение механического напряжения, сопротивление материалов',
   'world:dynamics/dyn2/20');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:hooke_compression', 1, 'obj:force', 'F', 'Н', 'world:dynamics/dyn2/20'),
  ('law:hooke_compression', 2, 'obj:force', 'k', 'Н/м', 'world:dynamics/dyn2/20'),
  ('law:hooke_compression', 3, 'obj:deformation', 'delta', 'м', 'world:dynamics/dyn2/20'),
  ('law:euler_buckling', 1, 'obj:force', 'F_cr', 'Н', 'world:dynamics/dyn2/20'),
  ('law:euler_buckling', 2, 'obj:physical_quantity', 'E', 'Па', 'world:dynamics/dyn2/20'),
  ('law:euler_buckling', 3, 'obj:physical_quantity', 'I', 'м^4', 'world:dynamics/dyn2/20'),
  ('law:euler_buckling', 4, 'obj:physical_quantity', 'K', '1', 'world:dynamics/dyn2/20'),
  ('law:euler_buckling', 5, 'obj:path_length', 'L', 'м', 'world:dynamics/dyn2/20'),
  ('law:compression_stress', 1, 'obj:stress_mech', 'p', 'Па', 'world:dynamics/dyn2/20'),
  ('law:compression_stress', 2, 'obj:force', 'F', 'Н', 'world:dynamics/dyn2/20'),
  ('law:compression_stress', 3, 'obj:area', 'A', 'м^2', 'world:dynamics/dyn2/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:compression', 'сжатие стойки', 'load',
   'сжимающая сила укорачивает стойку; ход прекращается переходом к потере устойчивости или к смятию при достижении соответствующего предела',
   'world:dynamics/dyn2/20'),
  ('proc:buckling', 'потеря устойчивости стойки', 'failure',
   'сжатая стойка теряет устойчивость, когда сила превышает критическую силу Эйлера; результатом становится изгиб и потеря прямолинейной формы',
   'world:dynamics/dyn2/20'),
  ('proc:crushing', 'смятие и раздавливание', 'failure',
   'местное сжатие превышает предел напряжения: материал стойки сминается или раздавливается в нагруженной области',
   'world:dynamics/dyn2/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:compression', 'agent', 'obj:force', 'сжимающая сила'),
  ('proc:compression', 'object', 'obj:column', 'стойка'),
  ('proc:buckling', 'agent', 'obj:force', 'сжимающая сила'),
  ('proc:buckling', 'object', 'obj:column', 'стойка'),
  ('proc:crushing', 'agent', 'obj:force', 'сжимающая сила'),
  ('proc:crushing', 'object', 'obj:column', 'стойка');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:compression', 1, 'agent.F', 'min(agent.F_max, agent.k_load * t)', 'Н',
   'испытательная сжимающая сила растёт до заданного максимума; закон нагружения сцены, не численное свойство стойки'),
  ('proc:compression', 2, 'object.F', 'agent.F', 'Н',
   'сжимающая сила передаётся стойке'),
  ('proc:compression', 3, 'object.F_cr', 'object.pi2 * object.E * object.I / (object.K * object.L)^2', 'Н',
   'критическая сила по формуле Эйлера F_cr = pi² E I/(K L)²; источник: law:euler_buckling'),
  ('proc:compression', 4, 'object.delta', 'object.F / object.k', 'м',
   'упругое укорочение по закону Гука F = k*delta; источник: law:hooke_compression'),
  ('proc:compression', 5, 'object.p', 'object.F / object.A', 'Па',
   'среднее напряжение при сжатии p = F/A; источник: law:compression_stress'),
  ('proc:buckling', 1, 'object.F_cr', 'object.pi2 * object.E * object.I / (object.K * object.L)^2', 'Н',
   'критическая сила по формуле Эйлера F_cr = pi² E I/(K L)²; источник: law:euler_buckling'),
  ('proc:buckling', 2, 'object.F', 'agent.F', 'Н',
   'сила действует на сжатую стойку'),
  ('proc:crushing', 1, 'object.F', 'agent.F', 'Н',
   'сжимающая сила действует на область смятия'),
  ('proc:crushing', 2, 'object.p', 'object.F / object.A', 'Па',
   'среднее напряжение в нагруженной площади p = F/A; источник: law:compression_stress');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:compression', 1, 'object.F >= object.F_cr', 'object', 'потеряла устойчивость', 'proc:buckling', 0,
   'стойка теряет устойчивость: сила {object.F} Н достигла критической силы Эйлера {object.F_cr} Н'),
  ('proc:compression', 2, 'object.p > object.p_cr', 'object', 'смята', 'proc:crushing', 0,
   'стойка смялась: напряжение {object.p} Па больше предела {object.p_cr} Па'),
  ('proc:buckling', 1, 'object.F > object.F_cr', 'object', 'потеряла устойчивость', '', 1,
   'стойка потеряла устойчивость: сила {object.F} Н больше критической силы Эйлера {object.F_cr} Н'),
  ('proc:crushing', 1, 'object.p > object.p_cr', 'object', 'раздавлена', '', 1,
   'стойка раздавлена: напряжение {object.p} Па больше предела смятия {object.p_cr} Па');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('F', 'compression_force', 'сжимающая сила', 'Н', 1),
  ('F_cr', 'critical_buckling_force', 'критическая сила потери устойчивости', 'Н', 1),
  ('E', 'young_modulus', 'модуль упругости', 'Па', 1),
  ('I', 'area_moment_of_inertia', 'момент инерции площади', 'м^4', 1),
  ('K', 'effective_length_factor', 'коэффициент расчётной длины', '1', 1),
  ('L', 'column_length', 'длина стойки', 'м', 1),
  ('pi2', 'pi_squared', 'квадрат числа пи', '1', 1),
  ('k', 'compression_stiffness', 'жёсткость при сжатии', 'Н/м', 1),
  ('delta', 'compression_shortening', 'укорочение при сжатии', 'м', 1),
  ('A', 'cross_section_area', 'площадь сечения', 'м^2', 1),
  ('p', 'compression_stress', 'напряжение при сжатии', 'Па', 1),
  ('p_cr', 'crushing_stress_limit', 'предел напряжения при смятии', 'Па', 1);

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:compression', 'is_a', 'proc:a_threshold', 'сила нарастает до критического порога', 'world:dynamics/dyn2/20'),
  ('proc:compression', 'concept', 'obj:compression', 'сжатие в дереве понятий', 'world:dynamics/dyn2/20'),
  ('proc:compression', 'law', 'law:hooke_compression', 'упругое укорочение подчиняется закону Гука', 'world:dynamics/dyn2/20'),
  ('proc:compression', 'causes', 'proc:buckling', 'сила достигает критической силы', 'world:dynamics/dyn2/20'),
  ('proc:compression', 'causes', 'proc:crushing', 'напряжение превышает предел смятия', 'world:dynamics/dyn2/20'),
  ('proc:buckling', 'is_a', 'proc:a_failure', 'потеря несущей устойчивости — разрушение формы', 'world:dynamics/dyn2/20'),
  ('proc:buckling', 'concept', 'obj:stability', 'устойчивость — понятие свойства, которое утрачивается', 'world:dynamics/dyn2/20'),
  ('proc:buckling', 'law', 'law:euler_buckling', 'критическая сила вычисляется по формуле Эйлера', 'world:dynamics/dyn2/20'),
  ('proc:crushing', 'is_a', 'proc:a_failure', 'смятие и раздавливание — разрушение при превышении предела', 'world:dynamics/dyn2/20'),
  ('proc:crushing', 'concept', 'obj:compression_limit', 'прочность при сжатии — ближайшее понятие предела материала', 'world:dynamics/dyn2/20'),
  ('proc:crushing', 'law', 'law:compression_stress', 'порог сравнивается со средним напряжением', 'world:dynamics/dyn2/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:compression', 'proc:a_threshold', 'object.q', 'object.F', 'world:dynamics/dyn2/20'),
  ('proc:compression', 'proc:a_threshold', 'object.q_limit', 'object.F_cr', 'world:dynamics/dyn2/20'),
  ('proc:buckling', 'proc:a_failure', 'object.q', 'object.F', 'world:dynamics/dyn2/20'),
  ('proc:buckling', 'proc:a_failure', 'object.q_limit', 'object.F_cr', 'world:dynamics/dyn2/20'),
  ('proc:crushing', 'proc:a_failure', 'object.q', 'object.p', 'world:dynamics/dyn2/20'),
  ('proc:crushing', 'proc:a_failure', 'object.q_limit', 'object.p_cr', 'world:dynamics/dyn2/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:column', 'целая', 'потеряла устойчивость', 'proc:buckling', 'сжимающая сила больше критической силы Эйлера', 'self.F > self.F_cr', 0, 'world:dynamics/dyn2/20'),
  ('obj:column', 'целая', 'смята', 'proc:crushing', 'напряжение больше предела смятия', 'self.p > self.p_cr', 0, 'world:dynamics/dyn2/20'),
  ('obj:column', 'смята', 'раздавлена', 'proc:crushing', 'напряжение продолжает превышать предел смятия', 'self.p > self.p_cr', 0, 'world:dynamics/dyn2/20');

-- Отчёт сцен. Входы -- параметры испытаний, а не утверждения о конкретной стойке.
-- Сжатие, приводящее к потере устойчивости:
-- php Rita/tools/dynamics.php --process=proc:compression --env=exec:earth_surface --roles=agent:obj:force,object:obj:column --set=agent.F_max:2000,agent.k_load:500,object.k:10000,object.A:0.01,object.pi2:9.869604401,object.E:200000000000,object.I:0.000000001,object.K:1,object.L:2,object.p_cr:5000000
-- Земля: t=1 с, сила 500 Н достигает F_cr=493,48 Н; состояние «потеряла устойчивость», затем buckling подтверждает превышение.
-- Среда не изменила результат: правила этой сцены не используют exec.g.
-- Сжатие, приводящее к смятию вместо потери устойчивости:
-- php Rita/tools/dynamics.php --process=proc:compression --env=exec:moon_surface --roles=agent:obj:force,object:obj:column --set=agent.F_max:2000,agent.k_load:500,object.k:10000,object.A:0.01,object.pi2:9.869604401,object.E:200000000000,object.I:0.0000001,object.K:1,object.L:2,object.p_cr:50000
-- t=1,5 с: p=75000 Па больше p_cr=50000 Па; состояние «смята», затем процесс crushing сообщает «раздавлена».
-- Отдельный buckling:
-- php Rita/tools/dynamics.php --process=proc:buckling --env=exec:earth_surface --roles=agent:obj:force,object:obj:column --set=agent.F:1000,object.pi2:9.869604401,object.E:200000000000,object.I:0.000000001,object.K:1,object.L:2
-- Земля и Луна: t=0,5 с, F=1000 Н больше F_cr=493,48 Н; потеря устойчивости.
-- Отдельное crushing:
-- php Rita/tools/dynamics.php --process=proc:crushing --env=exec:moon_surface --roles=agent:obj:force,object:obj:column --set=agent.F:1000,object.A:0.01,object.p_cr:50000
-- Земля и Луна: t=0,5 с, p=100000 Па больше p_cr=50000 Па; раздавливание.
-- Не хватило: источников численных E, I, K, L, жёсткости k, площади A и предела p_cr/F_cr
-- для конкретной стойки; поэтому эти числа не записаны в rita_measure. Также в картине мира нет
-- отдельного понятия «потеря устойчивости», поэтому для него связана существующая сущность obj:stability,
-- а для смятия — ближайшее понятие obj:compression_limit.
