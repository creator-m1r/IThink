-- Динамика транспорта: взлёт и полёт самолёта, плавание судна, шлюзование.
-- Числа конкретного самолёта, судна и шлюза задаются сценой; постоянные
-- численные свойства без источника не записываются.
-- Метка строк: source = 'world:dynamics/dk3road/30'.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3road/30';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3road/30';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3road/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3road/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3road/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3road/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3road/30';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk3road/30';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk3road/30';
DELETE FROM rita_param_sym WHERE (sym, param) IN (
  ('L', 'lift_force'), ('S', 'wing_area'), ('C_L', 'lift_coefficient'),
  ('F_thrust', 'thrust_force'), ('V_displaced', 'displaced_volume'),
  ('F_b', 'buoyant_force'), ('level', 'lock_water_level'),
  ('level_rate', 'lock_level_rate'), ('target_level', 'lock_target_level')
);
DELETE FROM rita_process_role WHERE process IN (
  'proc:aircraft_takeoff', 'proc:takeoff_roll', 'proc:aircraft_rotation',
  'proc:aircraft_climb', 'proc:aircraft_flight', 'proc:vessel_swimming',
  'proc:lockage', 'proc:lock_filling', 'proc:lock_emptying', 'proc:landing_approach',
  'proc:landing_touchdown', 'proc:landing_roll'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:aircraft_takeoff', 'proc:aircraft_flight', 'proc:vessel_swimming', 'proc:lockage'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:aircraft_takeoff', 'proc:aircraft_flight', 'proc:vessel_swimming', 'proc:lockage'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:aircraft_takeoff', 'object', 'взлёт', '', 'самолёт:gen_sg', 'm', 'kb', 'world:dynamics/dk3road/30', 'kb', 'переход самолёта от разбега по взлётной полосе к набору высоты'),
  ('obj:aircraft_flight', 'object', 'полёт', '', 'самолёт:gen_sg', 'm', 'kb', 'world:dynamics/dk3road/30', 'kb', 'движение самолёта в воздухе с поддержанием подъёмной силы'),
  ('obj:vessel_swimming', 'object', 'плавание', '', 'судно:gen_sg', 'n', 'kb', 'world:dynamics/dk3road/30', 'kb', 'удержание и движение судна на поверхности воды'),
  ('obj:lockage', 'object', 'шлюзование', '', '', 'n', 'kb', 'world:dynamics/dk3road/30', 'kb', 'переход судна между уровнями воды через шлюз');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:aircraft_takeoff', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3road/30', 'kb'),
  ('obj:aircraft_flight', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3road/30', 'kb'),
  ('obj:vessel_swimming', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3road/30', 'kb'),
  ('obj:lockage', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3road/30', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:aircraft_takeoff', 1, 'essential', 'is_a', 'obj:process', 'взлёт самолёта — переход от разбега по полосе к набору высоты при достаточной подъёмной силе', 'world:dynamics/dk3road/30'),
  ('obj:aircraft_flight', 1, 'essential', 'is_a', 'obj:process', 'полёт самолёта — движение в воздухе, поддерживаемое подъёмной силой крыла', 'world:dynamics/dk3road/30'),
  ('obj:vessel_swimming', 1, 'essential', 'is_a', 'obj:process', 'плавание судна — удержание судна водой за счёт выталкивающей силы', 'world:dynamics/dk3road/30'),
  ('obj:lockage', 1, 'essential', 'is_a', 'obj:process', 'шлюзование — переход судна между уровнями воды через шлюзовую камеру', 'world:dynamics/dk3road/30');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:archimedes', 'закон Архимеда', 'F_b = rho*g*V', 'выталкивающая сила равна весу вытесненной жидкости; источник: Архимед, «О плавающих телах», формулировка закона Архимеда', 'world:dynamics/dk3road/30'),
  ('law:lift_force', 'формула подъёмной силы', 'L = 0.5*rho*v^2*S*C_L', 'подъёмная сила крыла в установившемся дозвуковом потоке; источник: NASA Glenn Research Center, Beginner''s Guide to Aerodynamics, Lift Equation', 'world:dynamics/dk3road/30');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:archimedes', 1, 'obj:force', 'F_b', 'Н', 'world:dynamics/dk3road/30'),
  ('law:archimedes', 2, 'obj:density', 'rho', 'кг/м³', 'world:dynamics/dk3road/30'),
  ('law:archimedes', 3, 'obj:gravity', 'g', 'м/с²', 'world:dynamics/dk3road/30'),
  ('law:archimedes', 4, 'obj:volume', 'V', 'м³', 'world:dynamics/dk3road/30'),
  ('law:lift_force', 1, 'obj:force', 'L', 'Н', 'world:dynamics/dk3road/30'),
  ('law:lift_force', 2, 'obj:density', 'rho', 'кг/м³', 'world:dynamics/dk3road/30'),
  ('law:lift_force', 3, 'obj:speed', 'v', 'м/с', 'world:dynamics/dk3road/30'),
  ('law:lift_force', 4, 'obj:area', 'S', 'м²', 'world:dynamics/dk3road/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:aircraft_takeoff', 'взлёт самолёта', 'motion', 'самолёт разгоняется по полосе; подъёмная сила достигает веса, после чего самолёт отрывается', 'world:dynamics/dk3road/30'),
  ('proc:takeoff_roll', 'разбег самолёта', 'motion', 'стадия взлёта: самолёт движется по взлётной полосе и набирает скорость', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_rotation', 'отрыв самолёта', 'motion', 'стадия взлёта: самолёт переходит от опоры на шасси к полёту', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_climb', 'набор высоты самолётом', 'motion', 'стадия взлёта после отрыва: самолёт увеличивает высоту', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_flight', 'полёт самолёта', 'motion', 'подъёмная сила крыла уравновешивает вес самолёта, а скорость меняет положение', 'world:dynamics/dk3road/30'),
  ('proc:vessel_swimming', 'плавание судна', 'motion', 'судно вытесняет воду; выталкивающая сила противодействует весу судна', 'world:dynamics/dk3road/30'),
  ('proc:lockage', 'шлюзование', 'motion', 'судно проходит камеру шлюза, а уровень воды изменяется между нижним и верхним уровнями', 'world:dynamics/dk3road/30'),
  ('proc:lock_filling', 'наполнение шлюзовой камеры', 'load', 'вода поступает в камеру шлюза и поднимает судно', 'world:dynamics/dk3road/30'),
  ('proc:lock_emptying', 'опорожнение шлюзовой камеры', 'load', 'вода выходит из камеры шлюза и опускает судно', 'world:dynamics/dk3road/30'),
  ('proc:landing_approach', 'заход на посадку', 'motion', 'стадия посадки: самолёт снижается к посадочной полосе', 'world:dynamics/dk3road/30'),
  ('proc:landing_touchdown', 'касание полосы', 'motion', 'стадия посадки: шасси самолёта касается полосы', 'world:dynamics/dk3road/30'),
  ('proc:landing_roll', 'пробег после посадки', 'motion', 'стадия посадки: самолёт замедляется по полосе', 'world:dynamics/dk3road/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:aircraft_takeoff', 'object', 'obj:airplane', 'самолёт'),
  ('proc:aircraft_takeoff', 'medium', 'obj:air', 'воздух'),
  ('proc:takeoff_roll', 'object', 'obj:airplane', 'самолёт'),
  ('proc:aircraft_rotation', 'object', 'obj:airplane', 'самолёт'),
  ('proc:aircraft_climb', 'object', 'obj:airplane', 'самолёт'),
  ('proc:aircraft_flight', 'object', 'obj:airplane', 'самолёт'),
  ('proc:aircraft_flight', 'medium', 'obj:air', 'воздух'),
  ('proc:vessel_swimming', 'object', 'obj:ship', 'судно'),
  ('proc:vessel_swimming', 'medium', 'obj:water', 'вода'),
  ('proc:lockage', 'object', 'obj:ship', 'судно'),
  ('proc:lockage', 'medium', 'obj:water', 'вода'),
  ('proc:lock_filling', 'object', 'obj:ship', 'судно'),
  ('proc:lock_emptying', 'object', 'obj:ship', 'судно');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:landing_approach', 'object', 'obj:airplane', 'самолёт'),
  ('proc:landing_touchdown', 'object', 'obj:airplane', 'самолёт'),
  ('proc:landing_roll', 'object', 'obj:airplane', 'самолёт');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:aircraft_takeoff', 1, 'object.L', '0.5 * medium.rho * object.v ^ 2 * object.S * object.C_L', 'Н', 'подъёмная сила крыла L = 1/2 ρv²SC_L; источник: law:lift_force'),
  ('proc:aircraft_takeoff', 2, 'object.a', '(object.F_thrust - object.m * exec.g) / object.m', 'м/с²', 'ускорение по второму закону Ньютона, если сопротивление не задано; источник: law:newton2'),
  ('proc:aircraft_takeoff', 3, 'object.v', 'object.v + object.a * dt', 'м/с', 'скорость изменяется на ускорение за время; источник: Rita/kb/world/94-quantities-time.sql'),
  ('proc:aircraft_flight', 1, 'object.L', '0.5 * medium.rho * object.v ^ 2 * object.S * object.C_L', 'Н', 'подъёмная сила крыла; источник: law:lift_force'),
  ('proc:aircraft_flight', 2, 'object.x', 'object.x + object.v * dt', 'м', 'положение изменяется на скорость за время; источник: Rita/kb/world/94-quantities-time.sql'),
  ('proc:vessel_swimming', 1, 'object.F_b', 'medium.rho * exec.g * object.V_displaced', 'Н', 'выталкивающая сила по закону Архимеда; источник: law:archimedes'),
  ('proc:vessel_swimming', 2, 'object.a_z', '(object.F_b - object.m * exec.g) / object.m', 'м/с²', 'вертикальное ускорение по второму закону Ньютона; источник: law:newton2'),
  ('proc:lockage', 1, 'medium.level', 'medium.level + medium.level_rate * dt', 'м', 'уровень воды меняется потоком за время; уравнение баланса, скорость задаётся сценой'),
  ('proc:lockage', 2, 'object.z', 'object.z + medium.level_rate * dt', 'м', 'плавающее судно следует за уровнем воды; условие плавания определяется законом Архимеда');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:aircraft_takeoff', 1, 'object.L >= object.m * exec.g', 'object', 'оторвался', 'proc:aircraft_rotation', 1, 'самолёт оторвался: подъёмная сила {object.L} Н достигла веса {object.m} * {exec.g} Н'),
  ('proc:aircraft_flight', 1, 'object.L >= object.m * exec.g', 'object', 'летит', '', 1, 'самолёт удерживается в воздухе: подъёмная сила {object.L} Н не меньше веса'),
  ('proc:vessel_swimming', 1, 'object.F_b >= object.m * exec.g', 'object', 'плавает', '', 1, 'судно плавает: выталкивающая сила {object.F_b} Н не меньше веса'),
  ('proc:lockage', 1, 'medium.level >= medium.target_level', 'object', 'шлюзование завершено', '', 1, 'судно перешло на уровень {medium.level} м');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('L', 'lift_force', 'подъёмная сила', 'Н', 1), ('S', 'wing_area', 'площадь крыла', 'м²', 1),
  ('C_L', 'lift_coefficient', 'коэффициент подъёмной силы', '', 1), ('F_thrust', 'thrust_force', 'сила тяги', 'Н', 1),
  ('V_displaced', 'displaced_volume', 'объём вытесненной воды', 'м³', 1), ('F_b', 'buoyant_force', 'выталкивающая сила', 'Н', 1),
  ('level', 'lock_water_level', 'уровень воды в камере', 'м', 1), ('level_rate', 'lock_level_rate', 'скорость изменения уровня', 'м/с', 1),
  ('target_level', 'lock_target_level', 'целевой уровень камеры', 'м', 1);

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:aircraft_takeoff', 'is_a', 'proc:a_threshold', 'отрыв начинается при достижении подъёмной силой веса', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_takeoff', 'is_a', 'proc:a_motion', 'самолёт меняет скорость и положение', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_takeoff', 'concept', 'obj:aircraft_takeoff', 'понятие взлёта самолёта', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_takeoff', 'law', 'law:lift_force', 'порог отрыва определяется подъёмной силой крыла', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_takeoff', 'law', 'law:newton2', 'разгон определяется равнодействующей силой', 'world:dynamics/dk3road/30'),
  ('proc:takeoff_roll', 'part_of', 'proc:aircraft_takeoff', 'разбег — первая стадия взлёта', 'world:dynamics/dk3road/30'),
  ('proc:takeoff_roll', 'is_a', 'proc:a_motion', 'самолёт движется по полосе', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_rotation', 'part_of', 'proc:aircraft_takeoff', 'отрыв — стадия перехода к полёту', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_rotation', 'is_a', 'proc:a_threshold', 'подъёмная сила достигает веса', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_climb', 'part_of', 'proc:aircraft_takeoff', 'набор высоты — стадия после отрыва', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_climb', 'is_a', 'proc:a_motion', 'самолёт движется вверх', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_takeoff', 'causes', 'proc:aircraft_flight', 'отрыв создаёт условие для полёта', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_flight', 'is_a', 'proc:a_motion', 'самолёт перемещается в воздухе', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_flight', 'concept', 'obj:aircraft_flight', 'понятие полёта самолёта', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_flight', 'law', 'law:lift_force', 'подъёмная сила описывает поддержание самолёта', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_flight', 'opposite', 'proc:landing', 'посадка возвращает самолёт к опоре; процесс посадки принадлежит dlink/30', 'world:dynamics/dk3road/30'),
  ('proc:vessel_swimming', 'is_a', 'proc:a_interaction', 'судно взаимодействует с водой через выталкивающую силу', 'world:dynamics/dk3road/30'),
  ('proc:vessel_swimming', 'is_a', 'proc:a_equilibrium', 'в плавании выталкивающая сила уравновешивает вес', 'world:dynamics/dk3road/30'),
  ('proc:vessel_swimming', 'concept', 'obj:vessel_swimming', 'понятие плавания судна', 'world:dynamics/dk3road/30'),
  ('proc:vessel_swimming', 'law', 'law:archimedes', 'выталкивающая сила равна весу вытесненной воды', 'world:dynamics/dk3road/30'),
  ('proc:lockage', 'is_a', 'proc:a_motion', 'судно перемещается между уровнями воды', 'world:dynamics/dk3road/30'),
  ('proc:lockage', 'is_a', 'proc:a_transfer', 'вода переносится в камеру или из камеры', 'world:dynamics/dk3road/30'),
  ('proc:lockage', 'is_a', 'proc:a_threshold', 'шлюзование завершается при достижении целевого уровня', 'world:dynamics/dk3road/30'),
  ('proc:lockage', 'concept', 'obj:lockage', 'понятие шлюзования', 'world:dynamics/dk3road/30'),
  ('proc:lockage', 'part_of', 'proc:vessel_swimming', 'шлюзование — частный случай движения судна на воде', 'world:dynamics/dk3road/30'),
  ('proc:lock_filling', 'part_of', 'proc:lockage', 'наполнение — стадия подъёма судна', 'world:dynamics/dk3road/30'),
  ('proc:lock_filling', 'is_a', 'proc:a_transfer', 'вода поступает в камеру', 'world:dynamics/dk3road/30'),
  ('proc:lock_emptying', 'part_of', 'proc:lockage', 'опорожнение — стадия опускания судна', 'world:dynamics/dk3road/30'),
  ('proc:lock_emptying', 'is_a', 'proc:a_transfer', 'вода выходит из камеры', 'world:dynamics/dk3road/30'),
  ('proc:lock_filling', 'opposite', 'proc:lock_emptying', 'наполнение и опорожнение имеют противоположное направление потока', 'world:dynamics/dk3road/30'),
  ('proc:landing_approach', 'is_a', 'proc:a_motion', 'самолёт снижается к полосе', 'world:dynamics/dk3road/30'),
  ('proc:landing_approach', 'part_of', 'proc:landing', 'заход — первая стадия посадки; сам процесс посадки принадлежит dlink/30', 'world:dynamics/dk3road/30'),
  ('proc:landing_touchdown', 'is_a', 'proc:a_threshold', 'самолёт пересекает порог высоты и касается полосы', 'world:dynamics/dk3road/30'),
  ('proc:landing_touchdown', 'part_of', 'proc:landing', 'касание — стадия посадки; сам процесс посадки принадлежит dlink/30', 'world:dynamics/dk3road/30'),
  ('proc:landing_roll', 'is_a', 'proc:a_motion', 'самолёт замедляется по полосе', 'world:dynamics/dk3road/30'),
  ('proc:landing_roll', 'part_of', 'proc:landing', 'пробег — заключительная стадия посадки; сам процесс посадки принадлежит dlink/30', 'world:dynamics/dk3road/30'),
  ('proc:lockage', 'enables', 'proc:vessel_swimming', 'после шлюзования судно продолжает плавание на новом уровне', 'world:dynamics/dk3road/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:aircraft_takeoff', 'proc:a_threshold', 'object.q', 'object.L', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_takeoff', 'proc:a_threshold', 'object.q_limit', 'object.m', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_takeoff', 'proc:a_motion', 'object.x', 'object.v', 'world:dynamics/dk3road/30'),
  ('proc:aircraft_flight', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk3road/30'),
  ('proc:vessel_swimming', 'proc:a_equilibrium', 'object.q', 'object.F_b', 'world:dynamics/dk3road/30'),
  ('proc:vessel_swimming', 'proc:a_equilibrium', 'object.q_eq', 'object.F_b', 'world:dynamics/dk3road/30'),
  ('proc:lockage', 'proc:a_motion', 'object.x', 'object.z', 'world:dynamics/dk3road/30'),
  ('proc:lockage', 'proc:a_transfer', 'object.q', 'medium.level', 'world:dynamics/dk3road/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:airplane', 'на полосе', 'оторвался', 'proc:aircraft_takeoff', 'подъёмная сила достигла веса самолёта', 'self.L >= self.m * exec.g', 1, 'world:dynamics/dk3road/30'),
  ('obj:airplane', 'оторвался', 'летит', 'proc:aircraft_flight', 'подъёмная сила не меньше веса самолёта', 'self.L >= self.m * exec.g', 1, 'world:dynamics/dk3road/30'),
  ('obj:ship', 'тонет', 'плавает', 'proc:vessel_swimming', 'выталкивающая сила не меньше веса судна', 'self.F_b >= self.m * exec.g', 1, 'world:dynamics/dk3road/30'),
  ('obj:ship', 'нижний уровень', 'верхний уровень', 'proc:lockage', 'уровень воды достиг целевого уровня', 'self.level >= self.target_level', 1, 'world:dynamics/dk3road/30');

-- Сцены с одинаковыми входами на двух средах:
-- php Rita/tools/dynamics.php --process=proc:aircraft_takeoff --env=exec:earth_surface --roles=object:obj:airplane,medium:obj:air --set=object.m:10000,object.v:0,object.S:50,object.C_L:1,object.F_thrust:200000,medium.rho:1.225
-- php Rita/tools/dynamics.php --process=proc:aircraft_takeoff --env=exec:moon_surface --roles=object:obj:airplane,medium:obj:air --set=object.m:10000,object.v:0,object.S:50,object.C_L:1,object.F_thrust:200000,medium.rho:1.225
-- php Rita/tools/dynamics.php --process=proc:aircraft_flight --env=exec:earth_surface --roles=object:obj:airplane,medium:obj:air --set=object.m:10000,object.x:0,object.v:80,object.S:50,object.C_L:1,medium.rho:1.225
-- php Rita/tools/dynamics.php --process=proc:aircraft_flight --env=exec:moon_surface --roles=object:obj:airplane,medium:obj:air --set=object.m:10000,object.x:0,object.v:80,object.S:50,object.C_L:1,medium.rho:1.225
-- php Rita/tools/dynamics.php --process=proc:vessel_swimming --env=exec:earth_surface --roles=object:obj:ship,medium:obj:water --set=object.m:1000,object.V_displaced:1.2,medium.rho:1000
-- php Rita/tools/dynamics.php --process=proc:vessel_swimming --env=exec:moon_surface --roles=object:obj:ship,medium:obj:water --set=object.m:1000,object.V_displaced:1.2,medium.rho:1000
-- php Rita/tools/dynamics.php --process=proc:lockage --env=exec:earth_surface --roles=object:obj:ship,medium:obj:water --set=medium.level:0,medium.level_rate:1,medium.target_level:3,object.z:0
-- php Rita/tools/dynamics.php --process=proc:lockage --env=exec:moon_surface --roles=object:obj:ship,medium:obj:water --set=medium.level:0,medium.level_rate:1,medium.target_level:3,object.z:0

-- Не хватило: источников паспортных массы, площади крыла, C_L и тяги конкретного
-- самолёта; массы и вытесненного объёма конкретного судна; расхода шлюза.
