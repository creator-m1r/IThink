-- Динамика подъёма и переноса груза: кран, лебёдка, блок, полиспаст и рычаг.
-- Численные свойства конкретных машин, грузов и опор не выдумываются: сцены
-- получают их через --set. Метка строк: source = 'world:dynamics/dk2mach/20'.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk2mach/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2mach/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2mach/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2mach/20';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk2mach/20';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk2mach/20';
DELETE FROM rita_process_role WHERE process IN (
  'proc:crane_lifting', 'proc:winch_lifting', 'proc:pulley_lifting',
  'proc:polyspast_lifting', 'proc:lever_lifting', 'proc:crane_overturning'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:crane_lifting', 'proc:winch_lifting', 'proc:pulley_lifting',
  'proc:polyspast_lifting', 'proc:lever_lifting', 'proc:crane_overturning'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:crane_lifting', 'proc:winch_lifting', 'proc:pulley_lifting',
  'proc:polyspast_lifting', 'proc:lever_lifting', 'proc:crane_overturning'
);
DELETE FROM rita_param_sym WHERE sym IN
  ('F_lift', 'F_hand', 'F_load', 'F_weight', 'n_supports', 'l_hand',
   'l_load', 'M_load', 'M_stability', 'arm');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:lever_moments', 'закон рычага', 'F_hand*l_hand = F_load*l_load',
   'рычаг находится в равновесии, когда моменты сил равны; источник: учебник физики, раздел «Простые механизмы»',
   'world:dynamics/dk2mach/20'),
  ('law:load_moment', 'момент силы тяжести груза', 'M = m*g*arm',
   'опрокидывающий момент груза равен произведению его веса на плечо; источник: учебник теоретической механики, раздел «Момент силы»',
   'world:dynamics/dk2mach/20');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:lever_moments', 1, 'obj:force', 'F_hand', 'Н', 'world:dynamics/dk2mach/20'),
  ('law:lever_moments', 2, 'obj:distance', 'l_hand', 'м', 'world:dynamics/dk2mach/20'),
  ('law:lever_moments', 3, 'obj:force', 'F_load', 'Н', 'world:dynamics/dk2mach/20'),
  ('law:lever_moments', 4, 'obj:distance', 'l_load', 'м', 'world:dynamics/dk2mach/20'),
  ('law:load_moment', 1, 'obj:force', 'M_load', 'Н·м', 'world:dynamics/dk2mach/20'),
  ('law:load_moment', 2, 'obj:mass', 'm', 'кг', 'world:dynamics/dk2mach/20'),
  ('law:load_moment', 3, 'obj:gravity', 'g', 'м/с²', 'world:dynamics/dk2mach/20'),
  ('law:load_moment', 4, 'obj:distance', 'arm', 'м', 'world:dynamics/dk2mach/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:crane_lifting', 'подъём груза краном', 'motion', 'кран сообщает грузу подъёмную силу; груз поднимается, если сила больше веса', 'world:dynamics/dk2mach/20'),
  ('proc:winch_lifting', 'подъём груза лебёдкой', 'motion', 'лебёдка передаёт грузу силу через канат; груз поднимается, если сила больше веса', 'world:dynamics/dk2mach/20'),
  ('proc:pulley_lifting', 'подъём груза блоком', 'motion', 'блок меняет направление силы; в подвижном блоке груз поддерживается несколькими ветвями каната', 'world:dynamics/dk2mach/20'),
  ('proc:polyspast_lifting', 'подъём груза полиспастом', 'motion', 'полиспаст распределяет груз между ветвями каната и даёт выигрыш в силе за счёт проигрыша в пути', 'world:dynamics/dk2mach/20'),
  ('proc:lever_lifting', 'подъём груза рычагом', 'motion', 'рычаг преобразует силу по отношению плеч; выигрыш в силе сопровождается проигрышем в перемещении', 'world:dynamics/dk2mach/20'),
  ('proc:crane_overturning', 'опрокидывание крана', 'failure', 'момент груза вокруг опоры превышает момент устойчивости крана; кран теряет устойчивость', 'world:dynamics/dk2mach/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:crane_lifting', 'agent', 'obj:crane_lifting', 'кран'),
  ('proc:crane_lifting', 'object', 'obj:load', 'груз'),
  ('proc:winch_lifting', 'agent', 'obj:winch', 'лебёдка'),
  ('proc:winch_lifting', 'object', 'obj:load', 'груз'),
  ('proc:pulley_lifting', 'agent', 'obj:pulley', 'блок'),
  ('proc:pulley_lifting', 'object', 'obj:load', 'груз'),
  ('proc:polyspast_lifting', 'agent', 'obj:hoist', 'полиспастная таль'),
  ('proc:polyspast_lifting', 'object', 'obj:load', 'груз'),
  ('proc:lever_lifting', 'agent', 'obj:lever', 'рычаг'),
  ('proc:lever_lifting', 'object', 'obj:load', 'груз'),
  ('proc:crane_overturning', 'agent', 'obj:load', 'груз'),
  ('proc:crane_overturning', 'object', 'obj:crane_lifting', 'кран');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:crane_lifting', 1, 'object.F_weight', 'object.m * exec.g', 'Н', 'вес груза равен массе, умноженной на ускорение свободного падения; закон тяготения и второй закон Ньютона'),
  ('proc:crane_lifting', 2, 'object.a', 'max(0, (agent.F_lift - object.F_weight) / object.m)', 'м/с²', 'второй закон Ньютона: ускорение равно избытку подъёмной силы над весом, делённому на массу'),
  ('proc:crane_lifting', 3, 'object.v', 'object.v + object.a * dt', 'м/с', 'скорость изменяется на ускорение за время'),
  ('proc:crane_lifting', 4, 'object.h', 'object.h + object.v * dt', 'м', 'высота растёт на путь за время'),
  ('proc:winch_lifting', 1, 'object.F_weight', 'object.m * exec.g', 'Н', 'вес груза равен массе, умноженной на ускорение свободного падения; второй закон Ньютона'),
  ('proc:winch_lifting', 2, 'object.a', 'max(0, (agent.F_lift - object.F_weight) / object.m)', 'м/с²', 'второй закон Ньютона для груза на канате'),
  ('proc:winch_lifting', 3, 'object.v', 'object.v + object.a * dt', 'м/с', 'скорость изменяется на ускорение за время'),
  ('proc:winch_lifting', 4, 'object.h', 'object.h + object.v * dt', 'м', 'высота растёт на путь за время'),
  ('proc:pulley_lifting', 1, 'object.F_weight', 'object.m * exec.g', 'Н', 'вес груза равен массе, умноженной на ускорение свободного падения; второй закон Ньютона'),
  ('proc:pulley_lifting', 2, 'object.F_load', 'agent.F_lift * agent.n_supports', 'Н', 'сила на грузе равна силе в ветви, умноженной на число поддерживающих ветвей; идеализированное равновесие блока'),
  ('proc:pulley_lifting', 3, 'object.a', 'max(0, (object.F_load - object.F_weight) / object.m)', 'м/с²', 'второй закон Ньютона для груза'),
  ('proc:pulley_lifting', 4, 'object.v', 'object.v + object.a * dt', 'м/с', 'скорость изменяется на ускорение за время'),
  ('proc:pulley_lifting', 5, 'object.h', 'object.h + object.v * dt', 'м', 'высота растёт на путь за время'),
  ('proc:polyspast_lifting', 1, 'object.F_weight', 'object.m * exec.g', 'Н', 'вес груза равен массе, умноженной на ускорение свободного падения; второй закон Ньютона'),
  ('proc:polyspast_lifting', 2, 'object.F_load', 'agent.F_lift * agent.n_supports', 'Н', 'полиспаст передаёт грузу сумму сил поддерживающих ветвей; идеализированное равновесие'),
  ('proc:polyspast_lifting', 3, 'object.a', 'max(0, (object.F_load - object.F_weight) / object.m)', 'м/с²', 'второй закон Ньютона для груза'),
  ('proc:polyspast_lifting', 4, 'object.v', 'object.v + object.a * dt', 'м/с', 'скорость изменяется на ускорение за время'),
  ('proc:polyspast_lifting', 5, 'object.h', 'object.h + object.v * dt', 'м', 'высота растёт на путь за время'),
  ('proc:lever_lifting', 1, 'object.F_weight', 'object.m * exec.g', 'Н', 'вес груза равен массе, умноженной на ускорение свободного падения; второй закон Ньютона'),
  ('proc:lever_lifting', 2, 'object.F_load', 'agent.F_hand * agent.l_hand / agent.l_load', 'Н', 'закон рычага: F_hand*l_hand = F_load*l_load'),
  ('proc:lever_lifting', 3, 'object.a', 'max(0, (object.F_load - object.F_weight) / object.m)', 'м/с²', 'второй закон Ньютона для груза'),
  ('proc:lever_lifting', 4, 'object.v', 'object.v + object.a * dt', 'м/с', 'скорость изменяется на ускорение за время'),
  ('proc:lever_lifting', 5, 'object.h', 'object.h + object.v * dt', 'м', 'высота растёт на путь за время'),
  ('proc:crane_overturning', 1, 'agent.F_weight', 'agent.m * exec.g', 'Н', 'вес груза равен массе, умноженной на ускорение свободного падения; второй закон Ньютона'),
  ('proc:crane_overturning', 2, 'agent.M_load', 'agent.F_weight * agent.arm', 'Н·м', 'момент силы тяжести груза равен весу, умноженному на плечо; закон момента силы');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:crane_lifting', 1, 'object.h >= object.h_target', 'object', 'поднят', '', 1, 'груз поднят на высоту {object.h} м'),
  ('proc:winch_lifting', 1, 'object.h >= object.h_target', 'object', 'поднят', '', 1, 'груз поднят лебёдкой на высоту {object.h} м'),
  ('proc:pulley_lifting', 1, 'object.h >= object.h_target', 'object', 'поднят', '', 1, 'груз поднят блоком на высоту {object.h} м'),
  ('proc:polyspast_lifting', 1, 'object.h >= object.h_target', 'object', 'поднят', '', 1, 'груз поднят полиспастом на высоту {object.h} м'),
  ('proc:lever_lifting', 1, 'object.h >= object.h_target', 'object', 'поднят', '', 1, 'груз поднят рычагом на высоту {object.h} м'),
  ('proc:crane_overturning', 1, 'agent.M_load > object.M_stability', 'object', 'опрокинулся', '', 1, 'кран опрокидывается: момент груза {agent.M_load} Н·м больше момента устойчивости {object.M_stability} Н·м');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('F_lift', 'lifting_force', 'подъёмная сила', 'Н', 1),
  ('F_hand', 'hand_force', 'сила на рукояти', 'Н', 1),
  ('F_load', 'load_force', 'сила на грузе', 'Н', 1),
  ('F_weight', 'weight_force', 'вес груза', 'Н', 1),
  ('n_supports', 'supporting_strands', 'число поддерживающих ветвей', '1', 1),
  ('l_hand', 'effort_arm', 'плечо приложенной силы', 'м', 1),
  ('l_load', 'load_arm', 'плечо силы груза', 'м', 1),
  ('M_load', 'load_moment', 'момент груза', 'Н·м', 1),
  ('M_stability', 'stability_moment', 'момент устойчивости', 'Н·м', 1),
  ('arm', 'load_arm', 'плечо груза', 'м', 1),
  ('h_target', 'target_height', 'целевая высота', 'м', 1),
  ('h', 'height', 'высота груза', 'м', 1),
  ('v', 'speed', 'скорость груза', 'м/с', 1),
  ('a', 'acceleration', 'ускорение груза', 'м/с²', 1),
  ('m', 'mass', 'масса', 'кг', 1);

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:crane_lifting', 'is_a', 'proc:a_motion', 'кран изменяет высоту и скорость груза', 'world:dynamics/dk2mach/20'),
  ('proc:crane_lifting', 'is_a', 'proc:a_transfer', 'кран передаёт грузу силу', 'world:dynamics/dk2mach/20'),
  ('proc:crane_lifting', 'is_a', 'proc:a_threshold', 'подъём заканчивается на заданной высоте', 'world:dynamics/dk2mach/20'),
  ('proc:crane_lifting', 'concept', 'obj:crane_lifting', 'подъёмный кран называет процесс подъёма', 'world:dynamics/dk2mach/20'),
  ('proc:crane_lifting', 'law', 'law:newton2', 'ускорение груза определяется результирующей силой и массой', 'world:dynamics/dk2mach/20'),
  ('proc:winch_lifting', 'is_a', 'proc:crane_lifting', 'лебёдочный подъём — частный способ подъёма груза', 'world:dynamics/dk2mach/20'),
  ('proc:winch_lifting', 'concept', 'obj:winch', 'лебёдка называет способ подъёма', 'world:dynamics/dk2mach/20'),
  ('proc:pulley_lifting', 'is_a', 'proc:crane_lifting', 'подъём блоком — частный способ подъёма груза', 'world:dynamics/dk2mach/20'),
  ('proc:pulley_lifting', 'concept', 'obj:pulley', 'блок называет способ подъёма', 'world:dynamics/dk2mach/20'),
  ('proc:polyspast_lifting', 'is_a', 'proc:pulley_lifting', 'полиспаст — система блоков с несколькими поддерживающими ветвями', 'world:dynamics/dk2mach/20'),
  ('proc:polyspast_lifting', 'concept', 'obj:hoist', 'таль называет подъём полиспастом', 'world:dynamics/dk2mach/20'),
  ('proc:lever_lifting', 'is_a', 'proc:a_motion', 'рычаг изменяет высоту и скорость груза', 'world:dynamics/dk2mach/20'),
  ('proc:lever_lifting', 'is_a', 'proc:a_transfer', 'рычаг передаёт грузу силу', 'world:dynamics/dk2mach/20'),
  ('proc:lever_lifting', 'is_a', 'proc:a_threshold', 'подъём заканчивается на заданной высоте', 'world:dynamics/dk2mach/20'),
  ('proc:lever_lifting', 'concept', 'obj:lever', 'рычаг называет способ подъёма', 'world:dynamics/dk2mach/20'),
  ('proc:lever_lifting', 'law', 'law:lever_moments', 'выигрыш в силе следует закону рычага', 'world:dynamics/dk2mach/20'),
  ('proc:crane_overturning', 'is_a', 'proc:a_failure', 'кран теряет устойчивость после перехода порога момента', 'world:dynamics/dk2mach/20'),
  ('proc:crane_overturning', 'concept', 'obj:stability', 'устойчивость — свойство, которое утрачивается', 'world:dynamics/dk2mach/20'),
  ('proc:crane_overturning', 'law', 'law:load_moment', 'опрокидывающий момент вычисляется по весу и плечу', 'world:dynamics/dk2mach/20'),
  ('proc:crane_lifting', 'causes', 'proc:crane_overturning', 'перегрузка крана создаёт момент выше порога устойчивости', 'world:dynamics/dk2mach/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:crane_lifting', 'proc:a_motion', 'object.x', 'object.h', 'world:dynamics/dk2mach/20'),
  ('proc:crane_lifting', 'proc:a_threshold', 'object.q', 'object.h', 'world:dynamics/dk2mach/20'),
  ('proc:crane_lifting', 'proc:a_threshold', 'object.q_limit', 'object.h_target', 'world:dynamics/dk2mach/20'),
  ('proc:winch_lifting', 'proc:a_motion', 'object.x', 'object.h', 'world:dynamics/dk2mach/20'),
  ('proc:winch_lifting', 'proc:a_threshold', 'object.q', 'object.h', 'world:dynamics/dk2mach/20'),
  ('proc:winch_lifting', 'proc:a_threshold', 'object.q_limit', 'object.h_target', 'world:dynamics/dk2mach/20'),
  ('proc:pulley_lifting', 'proc:a_motion', 'object.x', 'object.h', 'world:dynamics/dk2mach/20'),
  ('proc:pulley_lifting', 'proc:a_threshold', 'object.q', 'object.h', 'world:dynamics/dk2mach/20'),
  ('proc:pulley_lifting', 'proc:a_threshold', 'object.q_limit', 'object.h_target', 'world:dynamics/dk2mach/20'),
  ('proc:polyspast_lifting', 'proc:a_motion', 'object.x', 'object.h', 'world:dynamics/dk2mach/20'),
  ('proc:polyspast_lifting', 'proc:a_threshold', 'object.q', 'object.h', 'world:dynamics/dk2mach/20'),
  ('proc:polyspast_lifting', 'proc:a_threshold', 'object.q_limit', 'object.h_target', 'world:dynamics/dk2mach/20'),
  ('proc:lever_lifting', 'proc:a_motion', 'object.x', 'object.h', 'world:dynamics/dk2mach/20'),
  ('proc:lever_lifting', 'proc:a_threshold', 'object.q', 'object.h', 'world:dynamics/dk2mach/20'),
  ('proc:lever_lifting', 'proc:a_threshold', 'object.q_limit', 'object.h_target', 'world:dynamics/dk2mach/20'),
  ('proc:crane_overturning', 'proc:a_failure', 'object.q', 'agent.M_load', 'world:dynamics/dk2mach/20'),
  ('proc:crane_overturning', 'proc:a_failure', 'object.q_limit', 'object.M_stability', 'world:dynamics/dk2mach/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:load', 'покой', 'поднят', 'proc:crane_lifting', 'высота достигла заданной при подъёме', 'self.h >= self.h_target', 1, 'world:dynamics/dk2mach/20'),
  ('obj:crane_lifting', 'устойчив', 'опрокинулся', 'proc:crane_overturning', 'момент груза больше момента устойчивости', 'self.M_load > self.M_stability', 0, 'world:dynamics/dk2mach/20');

-- Проверочные сцены используют только условные входы, а не паспортные утверждения.
-- Земля и Луна дают разные веса одного груза; для рычага и опрокидывания меняется результат порога.
