-- Динамика: трение и скольжение (D-295r, задание 4 из 6).
-- Численные коэффициенты в процессах не зашиты: их берёт сцена или картина мира.

DELETE FROM rita_process_link WHERE source = 'world:dynamics/dyn2/40';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dyn2/40';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dyn2/40';
DELETE FROM rita_process WHERE source = 'world:dynamics/dyn2/40';
DELETE FROM rita_process_role WHERE process IN ('proc:static_start','proc:sliding_friction','proc:rolling_motion','proc:friction_braking','proc:vehicle_skid');
DELETE FROM rita_process_rule WHERE process IN ('proc:static_start','proc:sliding_friction','proc:rolling_motion','proc:friction_braking','proc:vehicle_skid');
DELETE FROM rita_process_trigger WHERE process IN ('proc:static_start','proc:sliding_friction','proc:rolling_motion','proc:friction_braking','proc:vehicle_skid');
DELETE FROM rita_param_sym WHERE sym IN ('F_drive','F_static','F_kinetic','F_roll','F_brake','F_lateral','F_grip','a_lateral','mu_s','mu_k','c_roll','v');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:static_start', 'трогание с места', 'motion', 'покой сохраняется, пока сила тяги не превысит предельную силу трения покоя; после превышения тело начинает двигаться', 'world:dynamics/dyn2/40'),
  ('proc:sliding_friction', 'скольжение', 'motion', 'движущееся тело скользит по поверхности; сила трения скольжения направлена против движения и уменьшает скорость', 'world:dynamics/dyn2/40'),
  ('proc:rolling_motion', 'качение', 'motion', 'колёсное тело движется качением; сопротивление качению уменьшает скорость', 'world:dynamics/dyn2/40'),
  ('proc:friction_braking', 'торможение до остановки', 'motion', 'тормозная сила и трение направлены против движения; скорость уменьшается до нуля', 'world:dynamics/dyn2/40'),
  ('proc:vehicle_skid', 'занос', 'failure', 'боковая сила превысила предел сцепления шин с опорой; движение перестаёт следовать заданному направлению', 'world:dynamics/dyn2/40');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:static_start', 'agent', 'obj:vehicle', 'тяговая сила'), ('proc:static_start', 'object', 'obj:vehicle', 'стоящая машина'), ('proc:static_start', 'medium', 'obj:surface', 'опорная поверхность'),
  ('proc:sliding_friction', 'object', 'obj:vehicle', 'скользящее тело'), ('proc:sliding_friction', 'medium', 'obj:surface', 'опорная поверхность'),
  ('proc:rolling_motion', 'object', 'obj:vehicle', 'катящееся тело'), ('proc:rolling_motion', 'medium', 'obj:surface', 'опорная поверхность'),
  ('proc:friction_braking', 'agent', 'obj:brake_mech', 'тормоз'), ('proc:friction_braking', 'object', 'obj:vehicle', 'тормозящая машина'), ('proc:friction_braking', 'medium', 'obj:surface', 'опорная поверхность'),
  ('proc:vehicle_skid', 'agent', 'obj:vehicle', 'боковая нагрузка'), ('proc:vehicle_skid', 'object', 'obj:vehicle', 'машина'), ('proc:vehicle_skid', 'medium', 'obj:surface', 'опорная поверхность');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:static_start', 1, 'object.F_static', 'object.mu_s * object.m * exec.g', 'Н', 'предельная сила трения покоя на горизонтальной опоре: коэффициент трения умножить на нормальную силу; закон трения Амонтона — Кулона, rita_phys_law.friction'),
  ('proc:static_start', 2, 'object.a', 'max(0, (agent.F_drive - object.F_static) / object.m)', 'м/с²', 'второй закон Ньютона: ускорение равно избытку тяговой силы над трением, делённому на массу; rita_law law:newton2');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:static_start', 1, 'agent.F_drive > object.F_static', 'object', 'движется', 'proc:sliding_friction', 1, 'машина трогается: сила тяги {agent.F_drive} Н больше трения покоя {object.F_static} Н');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:sliding_friction', 1, 'object.F_kinetic', 'object.mu_k * object.m * exec.g', 'Н', 'сила трения скольжения равна коэффициенту трения, умноженному на нормальную силу; rita_phys_law.friction'),
  ('proc:sliding_friction', 2, 'object.a', '-object.F_kinetic / object.m', 'м/с²', 'трение направлено против движения; второй закон Ньютона, rita_law law:newton2'),
  ('proc:sliding_friction', 3, 'object.v', 'max(0, object.v + object.a * dt)', 'м/с', 'скорость меняется на ускорение за шаг времени; определение ускорения, rita_phys_law.accel'),
  ('proc:sliding_friction', 4, 'object.x', 'object.x + object.v * dt', 'м', 'путь за шаг равен скорости, умноженной на время; rita_law law:speed');
REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:sliding_friction', 1, 'object.v <= 0', 'object', 'покой', '', 1, 'скольжение прекращается: скорость стала равна нулю');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:rolling_motion', 1, 'object.F_roll', 'object.c_roll * object.m * exec.g', 'Н', 'сопротивление качению пропорционально нагрузке; параметр коэффициента сопротивления качению задан источником сущности'),
  ('proc:rolling_motion', 2, 'object.a', '-object.F_roll / object.m', 'м/с²', 'сопротивление качению уменьшает скорость; второй закон Ньютона, rita_law law:newton2'),
  ('proc:rolling_motion', 3, 'object.v', 'max(0, object.v + object.a * dt)', 'м/с', 'скорость меняется на ускорение за шаг времени; rita_phys_law.accel'),
  ('proc:rolling_motion', 4, 'object.x', 'object.x + object.v * dt', 'м', 'путь за шаг равен скорости, умноженной на время; rita_law law:speed');
REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:rolling_motion', 1, 'object.v <= 0', 'object', 'покой', '', 1, 'качение прекращается: скорость стала равна нулю');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:friction_braking', 1, 'object.F_kinetic', 'object.mu_k * object.m * exec.g', 'Н', 'сила трения торможения на горизонтальной опоре; rita_phys_law.friction'),
  ('proc:friction_braking', 2, 'object.F_brake', 'min(agent.F_brake, object.F_kinetic)', 'Н', 'тормозная сила не может превысить доступное трение контакта; закон трения Амонтона — Кулона'),
  ('proc:friction_braking', 3, 'object.a', '-object.F_brake / object.m', 'м/с²', 'торможение направлено против скорости; второй закон Ньютона, rita_law law:newton2'),
  ('proc:friction_braking', 4, 'object.v', 'max(0, object.v + object.a * dt)', 'м/с', 'скорость уменьшается на ускорение за шаг времени; rita_phys_law.accel'),
  ('proc:friction_braking', 5, 'object.x', 'object.x + object.v * dt', 'м', 'путь за шаг равен скорости, умноженной на время; rita_law law:speed');
REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:friction_braking', 1, 'object.v <= 0', 'object', 'остановилась', '', 1, 'машина остановилась после торможения');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:vehicle_skid', 1, 'object.F_grip', 'object.mu_grip * object.m * exec.g', 'Н', 'предел сцепления шин с горизонтальной опорой: коэффициент сцепления умножить на нормальную силу; закон трения Амонтона — Кулона'),
  ('proc:vehicle_skid', 2, 'object.a_lateral', 'max(0, (agent.F_lateral - object.F_grip) / object.m)', 'м/с²', 'избыток боковой силы над пределом сцепления даёт боковое ускорение; второй закон Ньютона, rita_law law:newton2');
REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:vehicle_skid', 1, 'agent.F_lateral > object.F_grip', 'object', 'занос', '', 1, 'машина уходит в занос: боковая сила {agent.F_lateral} Н больше предела сцепления {object.F_grip} Н');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('F_drive', 'traction_force', 'тяговая сила', 'Н', 1), ('F_static', 'friction_coefficient', 'трение покоя', 'Н', 1),
  ('F_kinetic', 'friction_coefficient', 'трение скольжения', 'Н', 1), ('F_roll', 'rolling_resistance_coefficient', 'сопротивление качению', 'Н', 1),
  ('F_brake', 'traction_force', 'тормозная сила', 'Н', 1), ('F_lateral', 'traction_force', 'боковая сила', 'Н', 1),
  ('F_grip', 'tire_grip_coefficient', 'предел сцепления', 'Н', 1), ('a_lateral', 'acceleration', 'боковое ускорение', 'м/с²', 1),
  ('mu_s', 'friction_coefficient', 'коэффициент трения покоя', '', 1), ('mu_k', 'friction_coefficient', 'коэффициент трения скольжения', '', 1),
  ('c_roll', 'rolling_resistance_coefficient', 'коэффициент сопротивления качению', '', 1), ('v', 'speed', 'скорость', 'м/с', 1);

-- Мост из количественных процессов в систему процессов (D-295r).
REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:static_start', 'is_a', 'proc:a_threshold', 'трогание начинается после перехода порога трения покоя', 'world:dynamics/dyn2/40'),
  ('proc:static_start', 'concept', 'obj:motion', 'в дереве есть общее понятие движения; отдельного понятия трогания с места нет', 'world:dynamics/dyn2/40'),
  ('proc:static_start', 'law', 'friction', 'предел трения покоя относится к закону трения', 'world:dynamics/dyn2/40'),
  ('proc:static_start', 'law', 'law:newton2', 'ускорение после трогания следует второму закону Ньютона', 'world:dynamics/dyn2/40'),
  ('proc:static_start', 'causes', 'proc:sliding_friction', 'после трогания возможен переход к скольжению', 'world:dynamics/dyn2/40'),
  ('proc:sliding_friction', 'is_a', 'proc:a_motion', 'скорость и положение меняются во времени', 'world:dynamics/dyn2/40'),
  ('proc:sliding_friction', 'concept', 'obj:friction', 'трение скольжения — вид существующего понятия трения', 'world:dynamics/dyn2/40'),
  ('proc:sliding_friction', 'law', 'friction', 'сила трения скольжения', 'world:dynamics/dyn2/40'),
  ('proc:sliding_friction', 'law', 'law:newton2', 'замедление по равнодействующей силе', 'world:dynamics/dyn2/40'),
  ('proc:rolling_motion', 'is_a', 'proc:a_motion', 'положение и скорость катящегося тела меняются', 'world:dynamics/dyn2/40'),
  ('proc:rolling_motion', 'concept', 'obj:motion', 'отдельного понятия качения в дереве не найдено; используется ближайшее движение', 'world:dynamics/dyn2/40'),
  ('proc:rolling_motion', 'law', 'law:newton2', 'замедление от сопротивления качению', 'world:dynamics/dyn2/40'),
  ('proc:friction_braking', 'is_a', 'proc:a_motion', 'торможение изменяет скорость до нуля', 'world:dynamics/dyn2/40'),
  ('proc:friction_braking', 'concept', 'obj:braking_distance', 'тормозной путь — понятие результата торможения', 'world:dynamics/dyn2/40'),
  ('proc:friction_braking', 'law', 'friction', 'доступная тормозная сила ограничена трением', 'world:dynamics/dyn2/40'),
  ('proc:friction_braking', 'law', 'law:newton2', 'замедление по тормозной силе', 'world:dynamics/dyn2/40'),
  ('proc:vehicle_skid', 'is_a', 'proc:a_threshold', 'занос начинается после превышения предела сцепления', 'world:dynamics/dyn2/40'),
  ('proc:vehicle_skid', 'concept', 'obj:friction', 'занос вызван потерей сцепления и трением контакта', 'world:dynamics/dyn2/40'),
  ('proc:vehicle_skid', 'law', 'friction', 'предел боковой силы задаёт трение контакта', 'world:dynamics/dyn2/40'),
  ('proc:vehicle_skid', 'law', 'law:newton2', 'боковое ускорение от избытка силы', 'world:dynamics/dyn2/40'),
  ('proc:vehicle_skid', 'prevents', 'proc:rolling_motion', 'при заносе чистое качение без бокового скольжения нарушается', 'world:dynamics/dyn2/40');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:static_start', 'proc:a_threshold', 'object.q', 'object.F_static', 'world:dynamics/dyn2/40'),
  ('proc:static_start', 'proc:a_threshold', 'object.q_limit', 'agent.F_drive', 'world:dynamics/dyn2/40'),
  ('proc:sliding_friction', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dyn2/40'),
  ('proc:sliding_friction', 'proc:a_motion', 'object.v', 'object.v', 'world:dynamics/dyn2/40'),
  ('proc:rolling_motion', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dyn2/40'),
  ('proc:rolling_motion', 'proc:a_motion', 'object.v', 'object.v', 'world:dynamics/dyn2/40'),
  ('proc:friction_braking', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dyn2/40'),
  ('proc:friction_braking', 'proc:a_motion', 'object.v', 'object.v', 'world:dynamics/dyn2/40'),
  ('proc:vehicle_skid', 'proc:a_threshold', 'object.q', 'agent.F_lateral', 'world:dynamics/dyn2/40'),
  ('proc:vehicle_skid', 'proc:a_threshold', 'object.q_limit', 'object.F_grip', 'world:dynamics/dyn2/40');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:vehicle', 'покой', 'движется', 'proc:static_start', 'тяговая сила больше силы трения покоя', 'self.F_drive > self.F_static', 1, 'world:dynamics/dyn2/40'),
  ('obj:vehicle', 'движется', 'покой', 'proc:sliding_friction', 'скорость стала равна нулю', 'self.v <= 0', 1, 'world:dynamics/dyn2/40'),
  ('obj:vehicle', 'движется', 'покой', 'proc:rolling_motion', 'скорость стала равна нулю', 'self.v <= 0', 1, 'world:dynamics/dyn2/40'),
  ('obj:vehicle', 'движется', 'остановилась', 'proc:friction_braking', 'скорость стала равна нулю при торможении', 'self.v <= 0', 1, 'world:dynamics/dyn2/40'),
  ('obj:vehicle', 'движется', 'занос', 'proc:vehicle_skid', 'боковая сила больше предела сцепления', 'self.F_lateral > self.F_grip', 0, 'world:dynamics/dyn2/40');

-- Отчет о сценах (dt = 0,5 с; значения --set являются входом испытания, не новыми параметрами мира).
-- Запускать каждый процесс на обеих средах:
-- php Rita/tools/dynamics.php --process=proc:static_start --env=exec:earth_surface --roles=agent:obj:vehicle,object:obj:vehicle,medium:obj:surface --set=agent.F_drive:7000,object.m:1000,object.mu_s:0.5
-- php Rita/tools/dynamics.php --process=proc:static_start --env=exec:moon_surface --roles=agent:obj:vehicle,object:obj:vehicle,medium:obj:surface --set=agent.F_drive:7000,object.m:1000,object.mu_s:0.5
-- php Rita/tools/dynamics.php --process=proc:sliding_friction --env=exec:earth_surface --roles=object:obj:vehicle,medium:obj:surface --set=object.v:10,object.m:1000,object.mu_k:0.3
-- php Rita/tools/dynamics.php --process=proc:sliding_friction --env=exec:moon_surface --roles=object:obj:vehicle,medium:obj:surface --set=object.v:10,object.m:1000,object.mu_k:0.3
-- php Rita/tools/dynamics.php --process=proc:rolling_motion --env=exec:earth_surface --roles=object:obj:vehicle,medium:obj:surface --set=object.v:10,object.m:1000,object.c_roll:0.015
-- php Rita/tools/dynamics.php --process=proc:rolling_motion --env=exec:moon_surface --roles=object:obj:vehicle,medium:obj:surface --set=object.v:10,object.m:1000,object.c_roll:0.015
-- php Rita/tools/dynamics.php --process=proc:friction_braking --env=exec:earth_surface --roles=agent:obj:brake_mech,object:obj:vehicle,medium:obj:surface --set=agent.F_brake:3000,object.v:10,object.m:1000,object.mu_k:0.3
-- php Rita/tools/dynamics.php --process=proc:friction_braking --env=exec:moon_surface --roles=agent:obj:brake_mech,object:obj:vehicle,medium:obj:surface --set=agent.F_brake:3000,object.v:10,object.m:1000,object.mu_k:0.3
-- php Rita/tools/dynamics.php --process=proc:vehicle_skid --env=exec:earth_surface --roles=agent:obj:vehicle,object:obj:vehicle,medium:obj:surface --set=agent.F_lateral:7000,object.m:1000,object.mu_grip:0.7
-- php Rita/tools/dynamics.php --process=proc:vehicle_skid --env=exec:moon_surface --roles=agent:obj:vehicle,object:obj:vehicle,medium:obj:surface --set=agent.F_lateral:7000,object.m:1000,object.mu_grip:0.7

-- Ход сцен (dt по умолчанию 0,5 с; входы --set выше, на Земле и Луне меняется только exec.g):
-- Трогание: Earth — t = 0,5 с, тяга 7000 Н > трение покоя 4905 Н; Moon — t = 0,5 с, 7000 Н > 810 Н.
-- После перехода движок сообщает следующий процесс «скольжение», но из-за stop = 1 отдельный прогон скольжения выполняется явно ниже.
-- Скольжение: Earth — t = 3,5 с, скорость стала нулевой; Moon — t = 21 с, скорость стала нулевой.
-- Качение: Earth и Moon — за время сцены 30 с условие остановки не наступило; скорость убывала, на Луне медленнее.
-- Торможение: Earth — t = 3,5 с, машина остановилась; Moon — t = 21 с, машина остановилась.
-- Занос: Earth — t = 0,5 с, боковая сила 7000 Н > предел сцепления 6867 Н; Moon — 7000 Н > 1134 Н.
-- Недостает в картине мира для сцен без --set: масса автомобиля, коэффициенты трения покоя и скольжения,
-- коэффициент сопротивления качению и численная тормозная/боковая сила. Тестовые числа выше не записываются как знания.

-- Понятие «поверхность» — опора процессов трения (руководитель, при слиянии D-295r: роль ссылалась на несуществующее понятие).
DELETE FROM rita_concept WHERE id = 'obj:surface' AND source = 'world:dynamics/dyn2/40';
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:surface', 'object', 'поверхность', '', '', 'f', 'kb', 'world:dynamics/dyn2/40', 'kb', 'поверхность — граница тела, на которую опираются и по которой скользят или катятся другие тела');
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:surface', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:dynamics/dyn2/40', 'kb');
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:surface', 1, 'essential', 'is_a', 'obj:thing', 'поверхность — граница тела, на которую опираются и по которой скользят или катятся другие тела', 'world:dynamics/dyn2/40');
