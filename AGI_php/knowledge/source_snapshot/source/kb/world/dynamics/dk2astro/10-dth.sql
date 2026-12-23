-- Динамика космоса: орбиты, вращение, фазы и затмения.
-- Числовые начальные условия не задаются в базе: их передаёт сцена через --set.

DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk2astro/10';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk2astro/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2astro/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2astro/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2astro/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2astro/10';
DELETE FROM rita_process_role WHERE process IN ('proc:planetary_orbit', 'proc:moon_revolution', 'proc:earth_rotation', 'proc:lunar_phase_cycle', 'proc:solar_eclipse', 'proc:lunar_eclipse');
DELETE FROM rita_process_rule WHERE process IN ('proc:planetary_orbit', 'proc:moon_revolution', 'proc:earth_rotation', 'proc:lunar_phase_cycle', 'proc:solar_eclipse', 'proc:lunar_eclipse');
DELETE FROM rita_process_trigger WHERE process IN ('proc:planetary_orbit', 'proc:moon_revolution', 'proc:earth_rotation', 'proc:lunar_phase_cycle', 'proc:solar_eclipse', 'proc:lunar_eclipse');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:universal_gravitation', 'закон всемирного тяготения', 'F = G*m1*m2/r^2', 'сила взаимного притяжения двух тел пропорциональна произведению их масс и обратно пропорциональна квадрату расстояния между ними; источник: И. Ньютон, «Математические начала натуральной философии», книга 1', 'world:dynamics/dk2astro/10'),
  ('law:kepler_first', 'первый закон Кеплера', 'orbit = ellipse', 'каждое тело Солнечной системы движется по эллипсу, в одном из фокусов которого находится Солнце; источник: И. Кеплер, «Новая астрономия», 1609', 'world:dynamics/dk2astro/10'),
  ('law:kepler_second', 'второй закон Кеплера', 'dA_dt = const', 'радиус-вектор тела за равные времена заметает равные площади; источник: И. Кеплер, «Новая астрономия», 1609', 'world:dynamics/dk2astro/10'),
  ('law:kepler_third', 'третий закон Кеплера', 'T^2/a^3 = const', 'квадраты периодов обращения тел относятся как кубы больших полуосей их орбит; источник: И. Кеплер, «Гармония мира», 1619', 'world:dynamics/dk2astro/10');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:universal_gravitation', 1, 'obj:force', 'F', 'Н', 'world:dynamics/dk2astro/10'),
  ('law:universal_gravitation', 2, 'obj:mass', 'm1', 'кг', 'world:dynamics/dk2astro/10'),
  ('law:universal_gravitation', 3, 'obj:mass', 'm2', 'кг', 'world:dynamics/dk2astro/10'),
  ('law:universal_gravitation', 4, 'obj:distance', 'r', 'м', 'world:dynamics/dk2astro/10'),
  ('law:kepler_first', 1, 'obj:orbit', 'orbit', '', 'world:dynamics/dk2astro/10'),
  ('law:kepler_second', 1, 'obj:area', 'A', 'м²', 'world:dynamics/dk2astro/10'),
  ('law:kepler_third', 1, 'obj:time', 'T', 'с', 'world:dynamics/dk2astro/10'),
  ('law:kepler_third', 2, 'obj:distance', 'a', 'м', 'world:dynamics/dk2astro/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:planetary_orbit', 'обращение планеты по орбите', 'motion', 'планета движется вокруг звезды под действием тяготения; орбитальное движение повторяется', 'world:dynamics/dk2astro/10'),
  ('proc:moon_revolution', 'обращение Луны', 'motion', 'Луна движется по орбите вокруг Земли под действием тяготения', 'world:dynamics/dk2astro/10'),
  ('proc:earth_rotation', 'вращение Земли', 'motion', 'Земля вращается вокруг собственной оси; повторение положения образует суточный цикл', 'world:dynamics/dk2astro/10'),
  ('proc:lunar_phase_cycle', 'смена фаз Луны', 'phase', 'видимая освещённая часть Луны меняется по мере её обращения вокруг Земли', 'world:dynamics/dk2astro/10'),
  ('proc:solar_eclipse', 'солнечное затмение', 'motion', 'Луна проходит между Солнцем и наблюдателем на Земле и закрывает Солнце', 'world:dynamics/dk2astro/10'),
  ('proc:lunar_eclipse', 'лунное затмение', 'motion', 'Луна проходит через тень Земли', 'world:dynamics/dk2astro/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:planetary_orbit', 'agent', 'obj:star', 'звезда'), ('proc:planetary_orbit', 'object', 'obj:planet', 'планета'),
  ('proc:moon_revolution', 'agent', 'obj:planet', 'Земля'), ('proc:moon_revolution', 'object', 'obj:satellite', 'Луна'),
  ('proc:earth_rotation', 'object', 'obj:planet', 'Земля'),
  ('proc:lunar_phase_cycle', 'agent', 'obj:sun', 'Солнце'), ('proc:lunar_phase_cycle', 'object', 'obj:moon', 'Луна'), ('proc:lunar_phase_cycle', 'medium', 'obj:earth', 'Земля'),
  ('proc:solar_eclipse', 'agent', 'obj:sun', 'Солнце'), ('proc:solar_eclipse', 'object', 'obj:moon', 'Луна'), ('proc:solar_eclipse', 'medium', 'obj:earth', 'наблюдатель на Земле'),
  ('proc:lunar_eclipse', 'agent', 'obj:sun', 'Солнце'), ('proc:lunar_eclipse', 'object', 'obj:moon', 'Луна'), ('proc:lunar_eclipse', 'medium', 'obj:earth', 'Земля');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:planetary_orbit', 1, 'object.theta', 'object.theta + object.omega * dt', 'рад', 'угловое положение меняется на угловую скорость за время; кинематическое определение'),
  ('proc:planetary_orbit', 2, 'object.gravity', 'exec.g', 'м/с²', 'в сцене доступно ускорение среды; сила притяжения описывается законом всемирного тяготения'),
  ('proc:moon_revolution', 1, 'object.theta', 'object.theta + object.omega * dt', 'рад', 'угловое положение Луны меняется на угловую скорость за время'),
  ('proc:moon_revolution', 2, 'object.gravity', 'exec.g', 'м/с²', 'в сцене доступно ускорение среды; движение определяется тяготением Земли'),
  ('proc:earth_rotation', 1, 'object.theta', 'object.theta + object.omega * dt', 'рад', 'угол вращения Земли меняется на угловую скорость за время'),
  ('proc:lunar_phase_cycle', 1, 'object.phase', 'object.phase + object.rate * dt', 'рад', 'фаза меняется по мере обращения Луны; величина скорости задаётся сценой'),
  ('proc:solar_eclipse', 1, 'object.alignment', 'object.alignment + object.rate * dt', '—', 'взаимное положение тел изменяется во времени'),
  ('proc:lunar_eclipse', 1, 'object.alignment', 'object.alignment + object.rate * dt', '—', 'взаимное положение тел изменяется во времени');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:planetary_orbit', 1, 'object.theta >= object.turn_limit', 'object', 'завершило оборот', '', 1, 'планета завершила заданный оборот: угол {object.theta} рад'),
  ('proc:moon_revolution', 1, 'object.theta >= object.turn_limit', 'object', 'завершила обращение', '', 1, 'Луна завершила заданное обращение: угол {object.theta} рад'),
  ('proc:earth_rotation', 1, 'object.theta >= object.turn_limit', 'object', 'завершила вращение', '', 1, 'Земля завершила заданное вращение: угол {object.theta} рад'),
  ('proc:lunar_phase_cycle', 1, 'object.phase >= object.phase_limit', 'object', 'прошла цикл фаз', '', 1, 'Луна прошла заданный цикл фаз: {object.phase} рад'),
  ('proc:solar_eclipse', 1, 'object.alignment >= object.alignment_limit', 'object', 'закрывает Солнце', '', 1, 'наступило условие солнечного затмения'),
  ('proc:lunar_eclipse', 1, 'object.alignment >= object.alignment_limit', 'object', 'в тени Земли', '', 1, 'наступило условие лунного затмения');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:planetary_orbit', 'is_a', 'proc:a_motion', 'положение планеты меняется во времени', 'world:dynamics/dk2astro/10'),
  ('proc:planetary_orbit', 'is_a', 'proc:a_cycle', 'орбитальное движение повторяется', 'world:dynamics/dk2astro/10'),
  ('proc:planetary_orbit', 'is_a', 'proc:a_threshold', 'завершение оборота определяется заданным углом', 'world:dynamics/dk2astro/10'),
  ('proc:planetary_orbit', 'concept', 'obj:orbit', 'орбита называет движение тела вокруг другого тела', 'world:dynamics/dk2astro/10'),
  ('proc:planetary_orbit', 'law', 'law:universal_gravitation', 'тяготение удерживает планету на орбите', 'world:dynamics/dk2astro/10'),
  ('proc:planetary_orbit', 'law', 'law:kepler_first', 'форма орбиты описывается первым законом Кеплера', 'world:dynamics/dk2astro/10'),
  ('proc:planetary_orbit', 'law', 'law:kepler_second', 'скорость движения по орбите связана с площадями по второму закону Кеплера', 'world:dynamics/dk2astro/10'),
  ('proc:planetary_orbit', 'law', 'law:kepler_third', 'период и большая полуось связаны третьим законом Кеплера', 'world:dynamics/dk2astro/10'),
  ('proc:moon_revolution', 'is_a', 'proc:planetary_orbit', 'Луна обращается вокруг планеты; завершение обращения определяется заданным углом', 'world:dynamics/dk2astro/10'),
  ('proc:moon_revolution', 'concept', 'obj:orbit', 'орбита называет обращение Луны', 'world:dynamics/dk2astro/10'),
  ('proc:moon_revolution', 'law', 'law:universal_gravitation', 'обращение Луны определяется тяготением', 'world:dynamics/dk2astro/10'),
  ('proc:moon_revolution', 'causes', 'proc:lunar_phase_cycle', 'обращение Луны меняет её освещённую видимую часть', 'world:dynamics/dk2astro/10'),
  ('proc:earth_rotation', 'is_a', 'proc:a_oscillation', 'угол вращения периодически возвращается к исходному положению', 'world:dynamics/dk2astro/10'),
  ('proc:earth_rotation', 'is_a', 'proc:a_cycle', 'вращение образует повторяющийся цикл', 'world:dynamics/dk2astro/10'),
  ('proc:earth_rotation', 'is_a', 'proc:a_threshold', 'завершение вращения определяется заданным углом', 'world:dynamics/dk2astro/10'),
  ('proc:earth_rotation', 'concept', 'obj:earth', 'Земля является вращающимся телом', 'world:dynamics/dk2astro/10'),
  ('proc:lunar_phase_cycle', 'is_a', 'proc:a_cycle', 'последовательность фаз возвращается к начальной', 'world:dynamics/dk2astro/10'),
  ('proc:lunar_phase_cycle', 'is_a', 'proc:a_oscillation', 'освещённая часть Луны периодически меняется', 'world:dynamics/dk2astro/10'),
  ('proc:lunar_phase_cycle', 'is_a', 'proc:a_threshold', 'завершение цикла определяется заданной фазой', 'world:dynamics/dk2astro/10'),
  ('proc:lunar_phase_cycle', 'concept', 'obj:moon', 'Луна является телом, проходящим фазы', 'world:dynamics/dk2astro/10'),
  ('proc:solar_eclipse', 'is_a', 'proc:a_interaction', 'затмение возникает из взаимного положения трёх тел', 'world:dynamics/dk2astro/10'),
  ('proc:solar_eclipse', 'is_a', 'proc:a_threshold', 'затмение начинается при достижении условия выравнивания', 'world:dynamics/dk2astro/10'),
  ('proc:solar_eclipse', 'is_a', 'proc:a_accumulation', 'величина выравнивания накапливается во времени', 'world:dynamics/dk2astro/10'),
  ('proc:solar_eclipse', 'concept', 'obj:solar_eclipse', 'понятие солнечного затмения называет процесс', 'world:dynamics/dk2astro/10'),
  ('proc:solar_eclipse', 'part_of', 'proc:lunar_phase_cycle', 'солнечное затмение возможно в ходе обращения Луны', 'world:dynamics/dk2astro/10'),
  ('proc:solar_eclipse', 'enables', 'proc:lunar_eclipse', 'смена положения тел делает возможны разные виды затмений', 'world:dynamics/dk2astro/10'),
  ('proc:lunar_eclipse', 'is_a', 'proc:a_interaction', 'затмение возникает из взаимного положения трёх тел', 'world:dynamics/dk2astro/10'),
  ('proc:lunar_eclipse', 'is_a', 'proc:a_threshold', 'затмение начинается при достижении условия выравнивания', 'world:dynamics/dk2astro/10'),
  ('proc:lunar_eclipse', 'is_a', 'proc:a_accumulation', 'величина выравнивания накапливается во времени', 'world:dynamics/dk2astro/10'),
  ('proc:lunar_eclipse', 'concept', 'obj:lunar_eclipse', 'понятие лунного затмения называет процесс', 'world:dynamics/dk2astro/10'),
  ('proc:lunar_eclipse', 'part_of', 'proc:lunar_phase_cycle', 'лунное затмение возможно в ходе обращения Луны', 'world:dynamics/dk2astro/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:planetary_orbit', 'proc:a_motion', 'object.x', 'object.theta', 'world:dynamics/dk2astro/10'),
  ('proc:planetary_orbit', 'proc:a_motion', 'object.v', 'object.omega', 'world:dynamics/dk2astro/10'),
  ('proc:moon_revolution', 'proc:a_motion', 'object.x', 'object.theta', 'world:dynamics/dk2astro/10'),
  ('proc:earth_rotation', 'proc:a_oscillation', 'object.q', 'object.theta', 'world:dynamics/dk2astro/10'),
  ('proc:lunar_phase_cycle', 'proc:a_cycle', 'object.q', 'object.phase', 'world:dynamics/dk2astro/10'),
  ('proc:solar_eclipse', 'proc:a_interaction', 'object.q', 'object.alignment', 'world:dynamics/dk2astro/10'),
  ('proc:lunar_eclipse', 'proc:a_interaction', 'object.q', 'object.alignment', 'world:dynamics/dk2astro/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:planet', 'покой', 'обращается', 'proc:planetary_orbit', 'планета находится в орбитальном движении', 'self.omega > 0 and exec.g >= 0', 0, 'world:dynamics/dk2astro/10'),
  ('obj:satellite', 'покой', 'обращается', 'proc:moon_revolution', 'спутник движется вокруг планеты под действием тяготения', 'self.omega > 0 and exec.g >= 0', 0, 'world:dynamics/dk2astro/10'),
  ('obj:earth', 'покой', 'вращается', 'proc:earth_rotation', 'Земля вращается вокруг собственной оси', 'self.omega > 0', 0, 'world:dynamics/dk2astro/10'),
  ('obj:moon', 'новолуние', 'следующая фаза', 'proc:lunar_phase_cycle', 'положение Луны относительно Солнца и Земли изменилось', 'self.rate > 0', 1, 'world:dynamics/dk2astro/10');
