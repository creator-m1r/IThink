-- Динамика лёгкой атлетики: фазы бега, прыжки и баллистическое метание.
-- Численные величины спортсмена и снаряда задаются сценой: постоянные нормы
-- скорости, ускорения, массы и угла для картины мира не выдумываются.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3sport/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3sport/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3sport/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3sport/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3sport/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3sport/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3sport/20';

DELETE FROM rita_process_role WHERE process IN (
  'proc:athletics_short_run', 'proc:athletics_long_run',
  'proc:athletics_acceleration', 'proc:athletics_maintenance',
  'proc:athletics_finish', 'proc:athletics_long_jump',
  'proc:athletics_high_jump', 'proc:athletics_throw_ballistic'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:athletics_acceleration', 'proc:athletics_maintenance',
  'proc:athletics_finish', 'proc:athletics_long_jump',
  'proc:athletics_high_jump', 'proc:athletics_throw_ballistic'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:athletics_acceleration', 'proc:athletics_maintenance',
  'proc:athletics_finish', 'proc:athletics_long_jump',
  'proc:athletics_high_jump', 'proc:athletics_throw_ballistic'
);
DELETE FROM rita_param_sym WHERE sym IN ('a', 'v_target', 'decel', 'vx');

-- Прыжки уже принадлежат таксономии спорта (world:culture/sport/320-specialized-concepts.sql).
-- Новое понятие метания здесь не вводится: снаряд остаётся существующим obj:thing.

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('a', 'acceleration', 'ускорение', 'м/с²', 1),
  ('v_target', 'target_speed', 'целевая скорость', 'м/с', 1),
  ('decel', 'deceleration', 'замедление на финише', 'м/с²', 1),
  ('vx', 'horizontal_speed', 'горизонтальная скорость', 'м/с', 1);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:athletics_short_run', 'бег на короткую дистанцию', 'motion', 'короткий бег проходит через разгон, поддержание скорости и финиш на заданной дистанции', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_long_run', 'бег на длинную дистанцию', 'motion', 'длинный бег проходит через разгон, длительное поддержание скорости и финиш на заданной дистанции', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_acceleration', 'разгон бегуна', 'motion', 'бегун наращивает скорость до целевой скорости; это начальная стадия короткого и длинного бега', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_maintenance', 'поддержание скорости бегуна', 'motion', 'бегун сохраняет скорость и накапливает пройденную дистанцию до начала финиша', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_finish', 'финиш бегуна', 'motion', 'бегун проходит финишную отметку и прекращает бег с заданным замедлением', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_long_jump', 'прыжок в длину', 'motion', 'после отталкивания тело движется по баллистической траектории до возвращения к поверхности', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_high_jump', 'прыжок в высоту', 'motion', 'после отталкивания тело поднимается и возвращается к поверхности под действием тяжести', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_throw_ballistic', 'баллистический полёт брошенного тела', 'motion', 'после броска тело сохраняет горизонтальную скорость и меняет вертикальную скорость под действием тяжести среды', 'world:dynamics/dk3sport/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:athletics_short_run', 'agent', 'obj:athlete', 'спортсмен'), ('proc:athletics_short_run', 'object', 'obj:body', 'тело спортсмена'), ('proc:athletics_short_run', 'medium', 'obj:surface', 'дорожка'),
  ('proc:athletics_long_run', 'agent', 'obj:athlete', 'спортсмен'), ('proc:athletics_long_run', 'object', 'obj:body', 'тело спортсмена'), ('proc:athletics_long_run', 'medium', 'obj:surface', 'дорожка'),
  ('proc:athletics_acceleration', 'agent', 'obj:athlete', 'спортсмен'), ('proc:athletics_acceleration', 'object', 'obj:body', 'тело спортсмена'), ('proc:athletics_acceleration', 'medium', 'obj:surface', 'дорожка'),
  ('proc:athletics_maintenance', 'agent', 'obj:athlete', 'спортсмен'), ('proc:athletics_maintenance', 'object', 'obj:body', 'тело спортсмена'), ('proc:athletics_maintenance', 'medium', 'obj:surface', 'дорожка'),
  ('proc:athletics_finish', 'agent', 'obj:athlete', 'спортсмен'), ('proc:athletics_finish', 'object', 'obj:body', 'тело спортсмена'), ('proc:athletics_finish', 'medium', 'obj:surface', 'дорожка'),
  ('proc:athletics_long_jump', 'agent', 'obj:athlete', 'спортсмен'), ('proc:athletics_long_jump', 'object', 'obj:body', 'тело спортсмена'), ('proc:athletics_long_jump', 'medium', 'obj:surface', 'поверхность приземления'),
  ('proc:athletics_high_jump', 'agent', 'obj:athlete', 'спортсмен'), ('proc:athletics_high_jump', 'object', 'obj:body', 'тело спортсмена'), ('proc:athletics_high_jump', 'medium', 'obj:surface', 'поверхность приземления'),
  ('proc:athletics_throw_ballistic', 'agent', 'obj:athlete', 'спортсмен'), ('proc:athletics_throw_ballistic', 'object', 'obj:thing', 'брошенное тело'), ('proc:athletics_throw_ballistic', 'medium', 'obj:surface', 'поверхность падения');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:athletics_acceleration', 1, 'object.v', 'object.v + object.a * dt', 'м/с', 'скорость изменяется на ускорение за время; второй закон Ньютона в кинематической форме, учебник механики'),
  ('proc:athletics_acceleration', 2, 'object.x', 'object.x + object.v * dt', 'м', 'положение изменяется на скорость за время; law:speed, источник: определение скорости'),
  ('proc:athletics_maintenance', 1, 'object.v', 'object.v', 'м/с', 'скорость поддерживается постоянной по условию стадии; модель равномерного движения'),
  ('proc:athletics_maintenance', 2, 'object.x', 'object.x + object.v * dt', 'м', 'положение изменяется на скорость за время; law:speed, источник: определение скорости'),
  ('proc:athletics_finish', 1, 'object.v', 'max(0, object.v - object.decel * dt)', 'м/с', 'скорость уменьшается на заданное замедление; кинематическая модель торможения'),
  ('proc:athletics_finish', 2, 'object.x', 'object.x + object.v * dt', 'м', 'положение изменяется на скорость за время; law:speed, источник: определение скорости'),
  ('proc:athletics_long_jump', 1, 'object.x', 'object.x + object.vx * dt', 'м', 'горизонтальное положение изменяется на горизонтальную скорость; law:speed, источник: определение скорости'),
  ('proc:athletics_long_jump', 2, 'object.vz', 'object.vz - exec.g * dt', 'м/с', 'вертикальная скорость изменяется ускорением свободного падения; law:gravity, источник: закон тяготения'),
  ('proc:athletics_long_jump', 3, 'object.z', 'object.z + object.vz * dt', 'м', 'высота изменяется на вертикальную скорость за время; law:speed, источник: определение скорости'),
  ('proc:athletics_high_jump', 1, 'object.vz', 'object.vz - exec.g * dt', 'м/с', 'вертикальная скорость изменяется ускорением свободного падения; law:gravity, источник: закон тяготения'),
  ('proc:athletics_high_jump', 2, 'object.z', 'object.z + object.vz * dt', 'м', 'высота изменяется на вертикальную скорость за время; law:speed, источник: определение скорости'),
  ('proc:athletics_throw_ballistic', 1, 'object.x', 'object.x + object.vx * dt', 'м', 'горизонтальная скорость сохраняется без сопротивления среды в идеализированной баллистической модели; law:speed, источник: механика'),
  ('proc:athletics_throw_ballistic', 2, 'object.vz', 'object.vz - exec.g * dt', 'м/с', 'вертикальная скорость изменяется ускорением свободного падения; law:gravity, источник: закон тяготения'),
  ('proc:athletics_throw_ballistic', 3, 'object.z', 'object.z + object.vz * dt', 'м', 'высота изменяется на вертикальную скорость за время; law:speed, источник: определение скорости');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:athletics_acceleration', 1, 'object.v >= object.v_target', 'object', 'скорость достигнута', 'proc:athletics_maintenance', 0, 'разгон завершён: скорость {object.v} м/с достигла целевой {object.v_target} м/с'),
  ('proc:athletics_maintenance', 1, 'object.x >= object.x_limit', 'object', 'финишная дистанция достигнута', 'proc:athletics_finish', 0, 'поддержание завершено: пройдено {object.x} м'),
  ('proc:athletics_finish', 1, 'object.v <= 0', 'object', 'финиширован', '', 1, 'финиш завершён: пройдено {object.x} м'),
  ('proc:athletics_long_jump', 1, 'object.z <= 0', 'object', 'приземлился', '', 1, 'прыжок в длину завершён: дальность {object.x} м'),
  ('proc:athletics_high_jump', 1, 'object.z <= 0', 'object', 'приземлился', '', 1, 'прыжок в высоту завершён: тело вернулось к поверхности'),
  ('proc:athletics_throw_ballistic', 1, 'object.z <= 0', 'object', 'упало', '', 1, 'брошенное тело упало: дальность {object.x} м, скорость по вертикали {object.vz} м/с');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:athletics_short_run', 'is_a', 'proc:a_motion', 'бег изменяет положение тела', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_short_run', 'part_of', 'proc:athletics_acceleration', 'короткий бег начинается разгоном', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_short_run', 'concept', 'obj:running', NULL, 'world:dynamics/dk3sport/20'),
  ('proc:athletics_short_run', 'causes', 'proc:athletics_finish', 'достижение дистанции приводит к финишу', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_long_run', 'is_a', 'proc:a_motion', 'бег изменяет положение тела', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_long_run', 'part_of', 'proc:athletics_maintenance', 'длинный бег включает длительное поддержание скорости', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_long_run', 'concept', 'obj:running', NULL, 'world:dynamics/dk3sport/20'),
  ('proc:athletics_long_run', 'causes', 'proc:athletics_finish', 'достижение дистанции приводит к финишу', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_acceleration', 'is_a', 'proc:a_motion', 'разгон изменяет скорость и положение', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_acceleration', 'is_a', 'proc:a_growth', 'скорость растёт до целевого уровня', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_acceleration', 'is_a', 'proc:a_threshold', 'разгон завершается при достижении целевой скорости', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_acceleration', 'causes', 'proc:athletics_maintenance', 'достигнутая скорость позволяет поддержание', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_maintenance', 'is_a', 'proc:a_motion', 'равномерный бег изменяет положение', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_maintenance', 'is_a', 'proc:a_threshold', 'поддержание завершается при достижении дистанции', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_maintenance', 'causes', 'proc:athletics_finish', 'пройденная дистанция вызывает финиш', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_finish', 'is_a', 'proc:a_motion', 'финиш продолжается движением до остановки', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_finish', 'is_a', 'proc:a_depletion', 'скорость убывает до нуля', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_long_jump', 'is_a', 'proc:a_motion', 'тело перемещается по траектории', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_long_jump', 'is_a', 'proc:a_threshold', 'приземление происходит при достижении поверхности', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_long_jump', 'is_a', 'proc:a_depletion', 'высота полёта убывает до поверхности', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_long_jump', 'concept', 'obj:long_jump', NULL, 'world:dynamics/dk3sport/20'),
  ('proc:athletics_high_jump', 'is_a', 'proc:a_motion', 'тело перемещается вертикально', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_high_jump', 'is_a', 'proc:a_threshold', 'прыжок завершается при возвращении к поверхности', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_high_jump', 'is_a', 'proc:a_depletion', 'высота полёта убывает до поверхности', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_high_jump', 'concept', 'obj:high_jump', NULL, 'world:dynamics/dk3sport/20'),
  ('proc:athletics_throw_ballistic', 'is_a', 'proc:a_motion', 'брошенное тело перемещается по траектории', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_throw_ballistic', 'is_a', 'proc:a_threshold', 'полёт завершается при достижении поверхности', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_throw_ballistic', 'is_a', 'proc:a_depletion', 'высота полёта убывает до поверхности', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_throw_ballistic', 'law', 'law:gravity', 'вертикальное движение определяется тяжестью среды', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_long_jump', 'law', 'law:gravity', 'вертикальное движение определяется тяжестью среды', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_high_jump', 'law', 'law:gravity', 'вертикальное движение определяется тяжестью среды', 'world:dynamics/dk3sport/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:athletics_acceleration', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_maintenance', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_finish', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_long_jump', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_long_jump', 'proc:a_motion', 'object.v', 'object.vz', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_high_jump', 'proc:a_motion', 'object.x', 'object.z', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_throw_ballistic', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk3sport/20'),
  ('proc:athletics_throw_ballistic', 'proc:a_motion', 'object.v', 'object.vz', 'world:dynamics/dk3sport/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:athlete', 'покоящийся', 'разгоняющийся', 'proc:athletics_acceleration', 'спортсмен начал бег и наращивает скорость', '', 1, 'world:dynamics/dk3sport/20'),
  ('obj:athlete', 'разгоняющийся', 'бегущий', 'proc:athletics_maintenance', 'спортсмен достиг целевой скорости', 'self.v >= self.v_target', 1, 'world:dynamics/dk3sport/20'),
  ('obj:athlete', 'бегущий', 'финиширующий', 'proc:athletics_finish', 'спортсмен достиг заданной дистанции', 'self.x >= self.x_limit', 1, 'world:dynamics/dk3sport/20'),
  ('obj:body', 'на опоре', 'в полёте', 'proc:athletics_long_jump', 'тело оттолкнулось и получило вертикальную скорость', 'self.vz > 0', 1, 'world:dynamics/dk3sport/20'),
  ('obj:body', 'на опоре', 'в полёте', 'proc:athletics_high_jump', 'тело оттолкнулось и получило вертикальную скорость', 'self.vz > 0', 1, 'world:dynamics/dk3sport/20'),
  ('obj:thing', 'в руке', 'в полёте', 'proc:athletics_throw_ballistic', 'тело покинуло руку с начальной скоростью', 'self.vz > 0', 1, 'world:dynamics/dk3sport/20'),
  ('obj:body', 'в полёте', 'на опоре', 'proc:athletics_long_jump', 'высота тела стала не больше нуля', 'self.z <= 0', 1, 'world:dynamics/dk3sport/20'),
  ('obj:body', 'в полёте', 'на опоре', 'proc:athletics_high_jump', 'высота тела стала не больше нуля', 'self.z <= 0', 1, 'world:dynamics/dk3sport/20'),
  ('obj:thing', 'в полёте', 'на поверхности', 'proc:athletics_throw_ballistic', 'высота брошенного тела стала не больше нуля', 'self.z <= 0', 1, 'world:dynamics/dk3sport/20');

-- Испытания (числа принадлежат только сцене):
-- php Rita/tools/dynamics.php --process=proc:athletics_throw_ballistic --env=exec:earth_surface --roles=agent:obj:athlete,object:obj:thing,medium:obj:surface --set=object.x:0,object.z:1,object.vx:10,object.vz:10
-- php Rita/tools/dynamics.php --process=proc:athletics_throw_ballistic --env=exec:moon_surface --roles=agent:obj:athlete,object:obj:thing,medium:obj:surface --set=object.x:0,object.z:1,object.vx:10,object.vz:10
