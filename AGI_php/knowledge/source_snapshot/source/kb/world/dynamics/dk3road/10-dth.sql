-- Динамика дорожного движения: пробка, светофорный цикл, обгон и проезд перекрёстка.
-- Числа для дорожных испытаний задаются сценой; постоянные значения без источника не записываются.
-- Метка строк: source = 'world:dynamics/dk3road/10'.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3road/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3road/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3road/10';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk3road/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3road/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3road/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3road/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3road/10';
DELETE FROM rita_param_sym WHERE sym IN ('phase', 'phase_rate', 'phase_limit', 'position', 'speed', 'exit_position');
DELETE FROM rita_process_role WHERE process IN ('proc:traffic_light_cycle', 'proc:overtaking', 'proc:intersection_crossing');
DELETE FROM rita_process_rule WHERE process IN ('proc:traffic_light_cycle', 'proc:overtaking', 'proc:intersection_crossing');
DELETE FROM rita_process_trigger WHERE process IN ('proc:traffic_light_cycle', 'proc:overtaking', 'proc:intersection_crossing');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:traffic_light_cycle', 'object', 'цикл', 'светофорный', '', 'm', 'kb', 'world:dynamics/dk3road/10', 'kb', 'повторяющаяся последовательность сигналов светофора'),
  ('obj:overtaking', 'object', 'обгон', '', '', 'm', 'kb', 'world:dynamics/dk3road/10', 'kb', 'опережение движущегося транспортного средства с возвращением в полосу'),
  ('obj:intersection_crossing', 'object', 'проезд', '', 'перекрёсток:gen_sg', 'm', 'kb', 'world:dynamics/dk3road/10', 'kb', 'движение транспортного средства через перекрёсток по разрешённому направлению');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:traffic_light_cycle', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3road/10', 'kb'),
  ('obj:overtaking', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3road/10', 'kb'),
  ('obj:intersection_crossing', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk3road/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:traffic_light_cycle', 1, 'essential', 'is_a', 'obj:process', 'светофорный цикл — повторяющаяся смена сигналов, разделяющая движение направлений во времени', 'world:dynamics/dk3road/10'),
  ('obj:overtaking', 1, 'essential', 'is_a', 'obj:process', 'обгон — процесс, в котором автомобиль опережает другой автомобиль и оказывается впереди', 'world:dynamics/dk3road/10'),
  ('obj:intersection_crossing', 1, 'essential', 'is_a', 'obj:process', 'проезд перекрёстка — движение автомобиля через место пересечения дорог', 'world:dynamics/dk3road/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:traffic_light_cycle', 'светофорный цикл', 'motion', 'сигналы светофора последовательно сменяются и возвращаются к начальной фазе; длительности фаз задаются сценой', 'world:dynamics/dk3road/10'),
  ('proc:overtaking', 'обгон', 'motion', 'один автомобиль движется быстрее другого, проходит его по соседней полосе и оказывается впереди', 'world:dynamics/dk3road/10'),
  ('proc:intersection_crossing', 'проезд перекрёстка', 'motion', 'автомобиль движется через перекрёсток до заданной границы выхода; разрешение проезда задаётся сценой', 'world:dynamics/dk3road/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:traffic_light_cycle', 'object', 'obj:traffic_light', 'светофор'),
  ('proc:traffic_light_cycle', 'medium', 'obj:intersection', 'перекрёсток'),
  ('proc:overtaking', 'agent', 'obj:car', 'обгоняющий автомобиль'),
  ('proc:overtaking', 'object', 'obj:car', 'опережаемый автомобиль'),
  ('proc:overtaking', 'medium', 'obj:road', 'дорога'),
  ('proc:intersection_crossing', 'object', 'obj:car', 'автомобиль'),
  ('proc:intersection_crossing', 'medium', 'obj:intersection', 'перекрёсток');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:traffic_light_cycle', 1, 'object.phase', 'object.phase + object.rate * dt', 'с', 'фаза цикла изменяется со временем; определение скорости изменения фазы, входы сцены'),
  ('proc:overtaking', 1, 'agent.x', 'agent.x + agent.v * dt', 'м', 'положение изменяется на скорость за время; определение скорости, источник — Rita/kb/world/94-quantities-time.sql'),
  ('proc:overtaking', 2, 'object.x', 'object.x + object.v * dt', 'м', 'положение опережаемого автомобиля изменяется на скорость за время; определение скорости, источник — Rita/kb/world/94-quantities-time.sql'),
  ('proc:intersection_crossing', 1, 'object.x', 'object.x + object.v * dt', 'м', 'положение автомобиля изменяется на скорость за время; определение скорости, источник — Rita/kb/world/94-quantities-time.sql');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:traffic_light_cycle', 1, 'object.phase >= object.period', 'object', 'начальная фаза повторилась', '', 1, 'светофорный цикл завершён: фаза {object.phase} достигла периода {object.period} с'),
  ('proc:overtaking', 1, 'agent.x > object.x', 'agent', 'впереди', '', 1, 'обгон завершён: обгоняющий автомобиль впереди, {agent.x} м против {object.x} м'),
  ('proc:intersection_crossing', 1, 'object.x >= medium.exit_x', 'object', 'перекрёсток пройден', '', 1, 'автомобиль прошёл перекрёсток: положение {object.x} м достигло выхода {medium.exit_x} м');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('phase', 'cycle_phase', 'фаза цикла', 'с', 1),
  ('phase_rate', 'cycle_phase_rate', 'скорость изменения фазы', '1', 1),
  ('phase_limit', 'cycle_period', 'период цикла', 'с', 1),
  ('position', 'position', 'положение', 'м', 1),
  ('speed', 'speed', 'скорость', 'м/с', 1),
  ('exit_position', 'intersection_exit_position', 'положение выхода с перекрёстка', 'м', 1);

-- Владелец proc:traffic_jam — dabs/30-dabs.sql. Здесь только связи дорожной темы:
-- плотность потока выше порога уменьшает скорость; численная модель и переходы остаются у владельца.
REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:traffic_jam', 'is_a', 'proc:a_threshold', 'плотность потока выше порога переводит поток в состояние пробки; количественная модель у владельца процесса', 'world:dynamics/dk3road/10'),
  ('proc:traffic_jam', 'concept', 'obj:traffic_jam', 'понятие дорожной пробки', 'world:dynamics/dk3road/10'),
  ('proc:traffic_jam', 'prevents', 'proc:intersection_crossing', 'пробка препятствует свободному проезду перекрёстка', 'world:dynamics/dk3road/10'),
  ('proc:traffic_light_cycle', 'is_a', 'proc:a_cycle', 'последовательность сигналов возвращается к начальной фазе', 'world:dynamics/dk3road/10'),
  ('proc:traffic_light_cycle', 'is_a', 'proc:a_accumulation', 'фаза накапливается до границы периода', 'world:dynamics/dk3road/10'),
  ('proc:traffic_light_cycle', 'is_a', 'proc:a_threshold', 'завершение цикла фиксируется переходом через период', 'world:dynamics/dk3road/10'),
  ('proc:traffic_light_cycle', 'concept', 'obj:traffic_light_cycle', 'понятие светофорного цикла', 'world:dynamics/dk3road/10'),
  ('proc:traffic_light_cycle', 'enables', 'proc:intersection_crossing', 'разрешающая фаза светофора создаёт условие для проезда', 'world:dynamics/dk3road/10'),
  ('proc:overtaking', 'is_a', 'proc:a_motion', 'положение двух автомобилей меняется до прохождения одного автомобиля вперёд', 'world:dynamics/dk3road/10'),
  ('proc:overtaking', 'is_a', 'proc:a_interaction', 'два автомобиля взаимодействуют в общем дорожном потоке', 'world:dynamics/dk3road/10'),
  ('proc:overtaking', 'concept', 'obj:overtaking', 'понятие обгона', 'world:dynamics/dk3road/10'),
  ('proc:overtaking', 'law', 'law:newton2', 'изменение движения описывается законами механики; источник — Rita/kb/world/94-quantities-time.sql', 'world:dynamics/dk3road/10'),
  ('proc:intersection_crossing', 'is_a', 'proc:a_motion', 'автомобиль перемещается через границы перекрёстка', 'world:dynamics/dk3road/10'),
  ('proc:intersection_crossing', 'is_a', 'proc:a_threshold', 'проезд завершается при достижении границы выхода', 'world:dynamics/dk3road/10'),
  ('proc:intersection_crossing', 'is_a', 'proc:a_interaction', 'автомобиль движется во взаимодействии с перекрёстком и потоком', 'world:dynamics/dk3road/10'),
  ('proc:intersection_crossing', 'concept', 'obj:intersection_crossing', 'понятие проезда перекрёстка', 'world:dynamics/dk3road/10'),
  ('proc:intersection_crossing', 'law', 'law:newton2', 'движение автомобиля является механическим движением; источник — Rita/kb/world/94-quantities-time.sql', 'world:dynamics/dk3road/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:traffic_light_cycle', 'proc:a_cycle', 'object.flow', 'object.phase', 'world:dynamics/dk3road/10'),
  ('proc:traffic_light_cycle', 'proc:a_threshold', 'object.q', 'object.phase', 'world:dynamics/dk3road/10'),
  ('proc:traffic_light_cycle', 'proc:a_threshold', 'object.q_limit', 'object.period', 'world:dynamics/dk3road/10'),
  ('proc:overtaking', 'proc:a_motion', 'object.x', 'agent.x', 'world:dynamics/dk3road/10'),
  ('proc:intersection_crossing', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk3road/10'),
  ('proc:intersection_crossing', 'proc:a_threshold', 'object.q', 'object.x', 'world:dynamics/dk3road/10'),
  ('proc:intersection_crossing', 'proc:a_threshold', 'object.q_limit', 'medium.exit_x', 'world:dynamics/dk3road/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:traffic_light', 'начальная фаза', 'следующая фаза', 'proc:traffic_light_cycle', 'фаза достигла периода цикла', 'self.phase >= self.period', 1, 'world:dynamics/dk3road/10'),
  ('obj:car', 'позади', 'впереди', 'proc:overtaking', 'положение обгоняющего автомобиля стало больше положения другого автомобиля', 'self.x > self.x_ahead', 0, 'world:dynamics/dk3road/10'),
  ('obj:car', 'перед перекрёстком', 'перекрёсток пройден', 'proc:intersection_crossing', 'положение автомобиля достигло выхода с перекрёстка', 'self.x >= self.exit_x', 1, 'world:dynamics/dk3road/10');

-- Испытания:
-- php Rita/tools/dynamics.php --process=proc:traffic_light_cycle --env=exec:earth_surface --roles=object:obj:traffic_light,medium:obj:intersection --set=object.phase:0,object.rate:1,object.period:3
-- php Rita/tools/dynamics.php --process=proc:traffic_light_cycle --env=exec:moon_surface --roles=object:obj:traffic_light,medium:obj:intersection --set=object.phase:0,object.rate:1,object.period:3
-- php Rita/tools/dynamics.php --process=proc:overtaking --env=exec:earth_surface --roles=agent:obj:car,object:obj:car,medium:obj:road --set=agent.x:0,agent.v:12,object.x:10,object.v:8
-- php Rita/tools/dynamics.php --process=proc:overtaking --env=exec:moon_surface --roles=agent:obj:car,object:obj:car,medium:obj:road --set=agent.x:0,agent.v:12,object.x:10,object.v:8
-- php Rita/tools/dynamics.php --process=proc:intersection_crossing --env=exec:earth_surface --roles=object:obj:car,medium:obj:intersection --set=object.x:0,object.v:10,medium.exit_x:20
-- php Rita/tools/dynamics.php --process=proc:intersection_crossing --env=exec:moon_surface --roles=object:obj:car,medium:obj:intersection --set=object.x:0,object.v:10,medium.exit_x:20

-- Не хватило: опубликованной универсальной формулы связи плотности дорожного потока
-- со скоростью для конкретной дороги, а также расписания фаз конкретного светофора;
-- поэтому эти величины не внесены в картину мира и задаются только испытанием.
