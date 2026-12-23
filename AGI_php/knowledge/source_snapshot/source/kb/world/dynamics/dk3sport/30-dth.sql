-- Динамика спорта: игры и движение тела в воде, на снегу и на льду.
-- Общие удар и отскок уже принадлежат world:dynamics/dyn2/50; здесь
-- добавляется состояние мяча и используются существующие proc:impact/rebound.
-- Численные массы, силы и коэффициенты задаются сценой: типовых значений
-- для всех спортсменов, снарядов и покрытий без уточнения условия нет.

DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3sport/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3sport/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3sport/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk3sport/30';

DELETE FROM rita_process_role WHERE process IN (
  'proc:swimming', 'proc:skiing_glide', 'proc:skating_glide'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:swimming', 'proc:skiing_glide', 'proc:skating_glide'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:swimming', 'proc:skiing_glide', 'proc:skating_glide'
);
DELETE FROM rita_param_sym WHERE sym IN (
  'F_prop', 'F_drag_water', 'c_drag_water', 'mu_snow', 'mu_ice'
);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:swimming', 'плавание', 'motion', 'спортсмен движется в воде под действием движущей силы; сопротивление воды растёт с плотностью среды и квадратом скорости', 'world:dynamics/dk3sport/30'),
  ('proc:skiing_glide', 'скольжение лыж по снегу', 'motion', 'спортсмен движется на лыжах; сопротивление скольжению направлено против движения и определяется контактом лыж со снегом', 'world:dynamics/dk3sport/30'),
  ('proc:skating_glide', 'скольжение коньков по льду', 'motion', 'спортсмен движется на коньках; сопротивление скольжению направлено против движения и определяется контактом коньков со льдом', 'world:dynamics/dk3sport/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:swimming', 'agent', 'obj:athlete', 'пловец'),
  ('proc:swimming', 'object', 'obj:body', 'тело пловца'),
  ('proc:swimming', 'medium', 'obj:water', 'вода'),
  ('proc:skiing_glide', 'agent', 'obj:athlete', 'лыжник'),
  ('proc:skiing_glide', 'object', 'obj:body', 'тело лыжника'),
  ('proc:skiing_glide', 'medium', 'obj:snow', 'снег'),
  ('proc:skating_glide', 'agent', 'obj:athlete', 'конькобежец'),
  ('proc:skating_glide', 'object', 'obj:body', 'тело конькобежца'),
  ('proc:skating_glide', 'medium', 'obj:ice', 'лёд');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:swimming', 1, 'object.F_drag_water', 'object.c_drag_water * exec.rho * object.v ^ 2', 'Н', 'сопротивление жидкости зависит от плотности, площади и квадрата скорости; коэффициент формы и площади объединены в c_drag_water; закон сопротивления среды, учебник механики'),
  ('proc:swimming', 2, 'object.a', '(agent.F_prop - object.F_drag_water) / object.m', 'м/с²', 'второй закон Ньютона: ускорение равно равнодействующей силе, делённой на массу; law:newton2'),
  ('proc:swimming', 3, 'object.v', 'max(0, object.v + object.a * dt)', 'м/с', 'скорость изменяется на ускорение за время; определение ускорения'),
  ('proc:swimming', 4, 'object.x', 'object.x + object.v * dt', 'м', 'положение изменяется на скорость за время; law:speed'),
  ('proc:skiing_glide', 1, 'object.F_friction', 'object.mu_snow * object.m * exec.g', 'Н', 'сила трения скольжения на горизонтальной опоре равна коэффициенту трения, умноженному на нормальную силу; закон трения Амонтона — Кулона'),
  ('proc:skiing_glide', 2, 'object.a', '(agent.F_prop - object.F_friction) / object.m', 'м/с²', 'второй закон Ньютона для движения лыжника'),
  ('proc:skiing_glide', 3, 'object.v', 'max(0, object.v + object.a * dt)', 'м/с', 'скорость изменяется на ускорение за время'),
  ('proc:skiing_glide', 4, 'object.x', 'object.x + object.v * dt', 'м', 'положение изменяется на скорость за время'),
  ('proc:skating_glide', 1, 'object.F_friction', 'object.mu_ice * object.m * exec.g', 'Н', 'сила трения скольжения на горизонтальной опоре равна коэффициенту трения, умноженному на нормальную силу; закон трения Амонтона — Кулона'),
  ('proc:skating_glide', 2, 'object.a', '(agent.F_prop - object.F_friction) / object.m', 'м/с²', 'второй закон Ньютона для движения конькобежца'),
  ('proc:skating_glide', 3, 'object.v', 'max(0, object.v + object.a * dt)', 'м/с', 'скорость изменяется на ускорение за время'),
  ('proc:skating_glide', 4, 'object.x', 'object.x + object.v * dt', 'м', 'положение изменяется на скорость за время');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:swimming', 1, 'object.v <= 0', 'object', 'остановился', '', 1, 'плавание прекращается: скорость стала равна нулю'),
  ('proc:skiing_glide', 1, 'object.v <= 0', 'object', 'остановился', '', 1, 'скольжение лыж прекращается: скорость стала равна нулю'),
  ('proc:skating_glide', 1, 'object.v <= 0', 'object', 'остановился', '', 1, 'скольжение коньков прекращается: скорость стала равна нулю');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('F_prop', 'propulsion_force', 'движущая сила', 'Н', 1),
  ('F_drag_water', 'water_drag_force', 'сопротивление воды', 'Н', 1),
  ('c_drag_water', 'water_drag_coefficient', 'коэффициент сопротивления воды с учётом формы и площади', 'м²', 1),
  ('mu_snow', 'snow_friction_coefficient', 'коэффициент трения лыж по снегу', '', 1),
  ('mu_ice', 'ice_friction_coefficient', 'коэффициент трения коньков по льду', '', 1);

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:swimming', 'is_a', 'proc:a_motion', 'плавание изменяет скорость и положение тела', 'world:dynamics/dk3sport/30'),
  ('proc:swimming', 'is_a', 'proc:a_interaction', 'спортсмен взаимодействует с водой движущей силой и сопротивлением', 'world:dynamics/dk3sport/30'),
  ('proc:swimming', 'concept', 'obj:motion', 'отдельного понятия динамического плавания не найдено; используется существующее движение', 'world:dynamics/dk3sport/30'),
  ('proc:swimming', 'law', 'law:newton2', 'ускорение определяется равнодействующей силой', 'world:dynamics/dk3sport/30'),
  ('proc:swimming', 'causes', 'proc:rebound', 'в игровой сцене движение пловца может смениться взаимодействием с преградой и отскоком', 'world:dynamics/dk3sport/30'),
  ('proc:skiing_glide', 'is_a', 'proc:a_motion', 'скольжение лыж изменяет скорость и положение тела', 'world:dynamics/dk3sport/30'),
  ('proc:skiing_glide', 'is_a', 'proc:a_interaction', 'лыжи и снег взаимодействуют через трение', 'world:dynamics/dk3sport/30'),
  ('proc:skiing_glide', 'concept', 'obj:skiing', 'понятие лыжного спорта уже есть в картине мира', 'world:dynamics/dk3sport/30'),
  ('proc:skiing_glide', 'law', 'law:newton2', 'трение входит в равнодействующую движения', 'world:dynamics/dk3sport/30'),
  ('proc:skating_glide', 'is_a', 'proc:a_motion', 'скольжение коньков изменяет скорость и положение тела', 'world:dynamics/dk3sport/30'),
  ('proc:skating_glide', 'is_a', 'proc:a_interaction', 'коньки и лёд взаимодействуют через трение', 'world:dynamics/dk3sport/30'),
  ('proc:skating_glide', 'concept', 'obj:motion', 'отдельного понятия динамического катания не найдено; используется существующее движение', 'world:dynamics/dk3sport/30'),
  ('proc:skating_glide', 'law', 'law:newton2', 'трение входит в равнодействующую движения', 'world:dynamics/dk3sport/30'),
  ('proc:impact', 'enables', 'proc:rebound', 'удар мяча о поверхность при ненулевом коэффициенте восстановления запускает существующий процесс отскока', 'world:dynamics/dk3sport/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:swimming', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk3sport/30'),
  ('proc:swimming', 'proc:a_motion', 'object.v', 'object.v', 'world:dynamics/dk3sport/30'),
  ('proc:skiing_glide', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk3sport/30'),
  ('proc:skiing_glide', 'proc:a_motion', 'object.v', 'object.v', 'world:dynamics/dk3sport/30'),
  ('proc:skating_glide', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk3sport/30'),
  ('proc:skating_glide', 'proc:a_motion', 'object.v', 'object.v', 'world:dynamics/dk3sport/30'),
  ('proc:rebound', 'proc:a_motion', 'object.v', 'object.v', 'world:dynamics/dk3sport/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:body', 'покой', 'плывёт', 'proc:swimming', 'на тело действует движущая сила пловца', 'self.F_prop > self.F_drag_water', 1, 'world:dynamics/dk3sport/30'),
  ('obj:body', 'покой', 'скользит по снегу', 'proc:skiing_glide', 'движущая сила лыжника превышает трение лыж о снег', 'self.F_prop > self.F_friction', 1, 'world:dynamics/dk3sport/30'),
  ('obj:body', 'покой', 'скользит по льду', 'proc:skating_glide', 'движущая сила конькобежца превышает трение коньков о лёд', 'self.F_prop > self.F_friction', 1, 'world:dynamics/dk3sport/30'),
  ('obj:ball', 'летит', 'ударился', 'proc:impact', 'мяч достиг поверхности', 'self.h <= 0', 1, 'world:dynamics/dk3sport/30'),
  ('obj:ball', 'ударился', 'отскочил', 'proc:rebound', 'коэффициент восстановления больше нуля', 'self.restitution > 0', 1, 'world:dynamics/dk3sport/30');

-- Сцены на двух средах, числа являются только входом испытания:
-- php Rita/tools/dynamics.php --process=proc:swimming --env=exec:earth_surface --roles=agent:obj:athlete,object:obj:body,medium:obj:water --set=agent.F_prop:500,object.m:70,object.c_drag_water:0.5,object.v:2,object.x:0
-- php Rita/tools/dynamics.php --process=proc:swimming --env=exec:moon_surface --roles=agent:obj:athlete,object:obj:body,medium:obj:water --set=agent.F_prop:500,object.m:70,object.c_drag_water:0.5,object.v:2,object.x:0
-- php Rita/tools/dynamics.php --process=proc:skiing_glide --env=exec:earth_surface --roles=agent:obj:athlete,object:obj:body,medium:obj:snow --set=agent.F_prop:200,object.m:70,object.mu_snow:0.05,object.v:5,object.x:0
-- php Rita/tools/dynamics.php --process=proc:skiing_glide --env=exec:moon_surface --roles=agent:obj:athlete,object:obj:body,medium:obj:snow --set=agent.F_prop:200,object.m:70,object.mu_snow:0.05,object.v:5,object.x:0
-- php Rita/tools/dynamics.php --process=proc:skating_glide --env=exec:earth_surface --roles=agent:obj:athlete,object:obj:body,medium:obj:ice --set=agent.F_prop:200,object.m:70,object.mu_ice:0.01,object.v:5,object.x:0
-- php Rita/tools/dynamics.php --process=proc:skating_glide --env=exec:moon_surface --roles=agent:obj:athlete,object:obj:body,medium:obj:ice --set=agent.F_prop:200,object.m:70,object.mu_ice:0.01,object.v:5,object.x:0
-- Мяч использует proc:impact и proc:rebound; коэффициент восстановления и скорость
-- передаются сценой, потому что источник универсального значения для любого мяча не найден.
