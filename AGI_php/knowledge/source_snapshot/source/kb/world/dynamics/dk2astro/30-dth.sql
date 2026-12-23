-- Динамика космоса: вход метеороида в атмосферу, сгорание и сход спутника с орбиты.
-- Числовые начальные условия задаются сценой через --set; источник формул указан в правилах.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk2astro/30';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2astro/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2astro/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2astro/30';
DELETE FROM rita_param_sym WHERE sym IN ('F_drag', 'a_drag', 'heat_flow', 'heat_rate', 'ablation_rate', 'T_burn', 'descent_rate');
DELETE FROM rita_process_role WHERE process IN ('proc:atmospheric_entry', 'proc:meteoroid_burning', 'proc:satellite_deorbit');
DELETE FROM rita_process_rule WHERE process IN ('proc:atmospheric_entry', 'proc:meteoroid_burning', 'proc:satellite_deorbit');
DELETE FROM rita_process_trigger WHERE process IN ('proc:atmospheric_entry', 'proc:meteoroid_burning', 'proc:satellite_deorbit');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:atmospheric_entry', 'вход метеороида в атмосферу', 'motion', 'метеороид входит в атмосферу, сопротивление воздуха уменьшает скорость, а передача энергии нагревает тело; исходом становится сгорание или падение уцелевшего тела', 'world:dynamics/dk2astro/30'),
  ('proc:meteoroid_burning', 'сгорание метеороида', 'thermal', 'нагрев тела продолжается до порога сгорания; после перехода порога метеороид теряет состояние тела, а уцелевшая часть может продолжить падение как метеорит', 'world:dynamics/dk2astro/30'),
  ('proc:satellite_deorbit', 'сход спутника с орбиты', 'motion', 'спутник теряет высоту, скорость снижения растёт под действием тяжести среды, а достижение поверхности запускает падение', 'world:dynamics/dk2astro/30');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:atmospheric_entry', 'object', 'obj:meteoroid', 'входящий метеороид'),
  ('proc:atmospheric_entry', 'medium', 'obj:atmosphere', 'атмосфера'),
  ('proc:meteoroid_burning', 'object', 'obj:meteoroid', 'сгорающий метеороид'),
  ('proc:meteoroid_burning', 'medium', 'obj:atmosphere', 'окисляющая атмосфера'),
  ('proc:satellite_deorbit', 'object', 'obj:satellite', 'сходящий спутник');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:atmospheric_entry', 1, 'object.F_drag', 'medium.k_drag * exec.rho * object.v ^ 2', 'Н', 'сила сопротивления среды пропорциональна плотности, коэффициенту формы и квадрату скорости; второй закон Ньютона, law:newton2'),
  ('proc:atmospheric_entry', 2, 'object.v', 'max(0, object.v - object.F_drag / object.m * dt)', 'м/с', 'скорость уменьшается от сопротивления по второму закону Ньютона, law:newton2'),
  ('proc:atmospheric_entry', 3, 'object.T', 'object.T + medium.heat_flow / (object.m * object.c) * dt', 'К', 'энергия сопротивления передаётся телу и повышает его температуру; закон сохранения энергии, proc:a_transfer'),
  ('proc:meteoroid_burning', 1, 'object.T', 'object.T + object.heat_rate * dt', 'К', 'температура тела растёт с заданной скоростью нагрева; величина задаётся сценой'),
  ('proc:meteoroid_burning', 2, 'object.m', 'max(0, object.m - object.ablation_rate * dt)', 'кг', 'масса тела убывает при абляции; величина задаётся сценой'),
  ('proc:satellite_deorbit', 1, 'object.descent_rate', 'object.descent_rate + exec.g * dt', 'м/с', 'скорость снижения изменяется ускорением свободного падения среды, law:gravity'),
  ('proc:satellite_deorbit', 2, 'object.altitude', 'object.altitude - object.descent_rate * dt', 'м', 'высота спутника уменьшается на путь за время; определение скорости');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:atmospheric_entry', 1, 'object.T >= object.T_burn', 'object', 'нагрето до сгорания', 'proc:meteoroid_burning', 0, 'метеороид нагрелся до порога сгорания: температура {object.T} К'),
  ('proc:atmospheric_entry', 2, 'object.v <= 0', 'object', 'замедлился в атмосфере', '', 1, 'метеороид потерял скорость в атмосфере'),
  ('proc:meteoroid_burning', 1, 'object.T >= object.T_burn', 'object', 'сгорел', '', 1, 'метеороид перешёл порог сгорания: температура {object.T} К'),
  ('proc:meteoroid_burning', 2, 'object.m <= 0', 'object', 'испарился', '', 1, 'метеороид исчерпал массу при абляции'),
  ('proc:satellite_deorbit', 1, 'object.altitude <= 0', 'object', 'достиг поверхности', 'proc:fall', 0, 'спутник достиг поверхности и начинает падение');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('F_drag', 'drag_force', 'сила сопротивления среды', 'Н', 1),
  ('a_drag', 'drag_acceleration', 'ускорение сопротивления среды', 'м/с²', 1),
  ('heat_flow', 'heat_flow', 'поток энергии нагрева', 'Дж/с', 1),
  ('heat_rate', 'heating_rate', 'скорость нагрева', 'К/с', 1),
  ('ablation_rate', 'ablation_rate', 'скорость убыли массы', 'кг/с', 1),
  ('T_burn', 'burning_temperature', 'порог сгорания', 'К', 1),
  ('descent_rate', 'descent_rate', 'скорость снижения', 'м/с', 1);

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:atmospheric_entry', 'is_a', 'proc:a_motion', 'положение и скорость метеороида меняются при входе', 'world:dynamics/dk2astro/30'),
  ('proc:atmospheric_entry', 'is_a', 'proc:a_transfer', 'энергия сопротивления передаётся метеороиду и атмосфере', 'world:dynamics/dk2astro/30'),
  ('proc:atmospheric_entry', 'is_a', 'proc:a_threshold', 'нагрев может перейти порог сгорания', 'world:dynamics/dk2astro/30'),
  ('proc:atmospheric_entry', 'is_a', 'proc:a_depletion', 'скорость тела убывает из-за сопротивления среды', 'world:dynamics/dk2astro/30'),
  ('proc:atmospheric_entry', 'concept', 'obj:meteor', 'метеор — видимое проявление входа и сгорания космического тела', 'world:dynamics/dk2astro/30'),
  ('proc:atmospheric_entry', 'law', 'law:newton2', 'сопротивление изменяет скорость по второму закону Ньютона', 'world:dynamics/dk2astro/30'),
  ('proc:atmospheric_entry', 'causes', 'proc:meteoroid_burning', 'нагрев входящего тела запускает процесс сгорания', 'world:dynamics/dk2astro/30'),
  ('proc:atmospheric_entry', 'causes', 'proc:fall', 'уцелевшее тело продолжает падать как метеорит', 'world:dynamics/dk2astro/30'),
  ('proc:meteoroid_burning', 'is_a', 'proc:a_threshold', 'температура переходит порог сгорания', 'world:dynamics/dk2astro/30'),
  ('proc:meteoroid_burning', 'is_a', 'proc:a_accumulation', 'температура накапливает нагрев во времени', 'world:dynamics/dk2astro/30'),
  ('proc:meteoroid_burning', 'is_a', 'proc:a_depletion', 'масса метеороида убывает при абляции', 'world:dynamics/dk2astro/30'),
  ('proc:meteoroid_burning', 'concept', 'obj:meteor', 'метеор называет свечение от сгорания тела в атмосфере', 'world:dynamics/dk2astro/30'),
  ('proc:meteoroid_burning', 'causes', 'proc:fall', 'уцелевшая часть после сгорания может упасть на поверхность', 'world:dynamics/dk2astro/30'),
  ('proc:satellite_deorbit', 'is_a', 'proc:a_motion', 'высота и скорость спутника меняются во времени', 'world:dynamics/dk2astro/30'),
  ('proc:satellite_deorbit', 'is_a', 'proc:a_threshold', 'достижение нулевой высоты переводит спутник к падению', 'world:dynamics/dk2astro/30'),
  ('proc:satellite_deorbit', 'is_a', 'proc:a_depletion', 'запас высоты спутника убывает до нуля', 'world:dynamics/dk2astro/30'),
  ('proc:satellite_deorbit', 'concept', 'obj:orbit', 'сход означает прекращение удержания спутника на орбите', 'world:dynamics/dk2astro/30'),
  ('proc:satellite_deorbit', 'law', 'law:gravity', 'снижение ускоряется тяготением среды', 'world:dynamics/dk2astro/30'),
  ('proc:satellite_deorbit', 'causes', 'proc:fall', 'достижение поверхности запускает падение', 'world:dynamics/dk2astro/30'),
  ('proc:fall', 'concept', 'obj:meteorite', 'падение тела на поверхность в этой теме — падение метеорита', 'world:dynamics/dk2astro/30');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:atmospheric_entry', 'proc:a_motion', 'object.v', 'object.v', 'world:dynamics/dk2astro/30'),
  ('proc:atmospheric_entry', 'proc:a_transfer', 'object.q', 'medium.heat_flow', 'world:dynamics/dk2astro/30'),
  ('proc:meteoroid_burning', 'proc:a_threshold', 'object.q', 'object.T', 'world:dynamics/dk2astro/30'),
  ('proc:meteoroid_burning', 'proc:a_threshold', 'object.q_limit', 'object.T_burn', 'world:dynamics/dk2astro/30'),
  ('proc:meteoroid_burning', 'proc:a_depletion', 'object.q', 'object.m', 'world:dynamics/dk2astro/30'),
  ('proc:satellite_deorbit', 'proc:a_motion', 'object.x', 'object.altitude', 'world:dynamics/dk2astro/30'),
  ('proc:satellite_deorbit', 'proc:a_threshold', 'object.q', 'object.altitude', 'world:dynamics/dk2astro/30');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:meteoroid', 'в космосе', 'в атмосфере', 'proc:atmospheric_entry', 'метеороид пересёк границу атмосферы', 'self.v > 0 and exec.rho > 0', 0, 'world:dynamics/dk2astro/30'),
  ('obj:meteoroid', 'в атмосфере', 'сгорел', 'proc:meteoroid_burning', 'температура достигла порога сгорания', 'self.T >= self.T_burn', 0, 'world:dynamics/dk2astro/30'),
  ('obj:meteorite', 'в атмосфере', 'на поверхности', 'proc:fall', 'высота тела достигла поверхности', 'self.h <= 0', 0, 'world:dynamics/dk2astro/30'),
  ('obj:satellite', 'на орбите', 'сходит с орбиты', 'proc:satellite_deorbit', 'высота спутника уменьшается до поверхности', 'self.altitude <= 0', 0, 'world:dynamics/dk2astro/30');

-- Испытания: все числа — вход сцены, а не утверждения базы.
-- php Rita/tools/dynamics.php --process=proc:atmospheric_entry --env=exec:earth_surface --roles=object:obj:meteoroid,medium:obj:atmosphere --set=object.v:100,object.m:1,object.T:300,object.c:1000,object.T_burn:1000,medium.k_drag:0.01,medium.heat_flow:10000
-- php Rita/tools/dynamics.php --process=proc:atmospheric_entry --env=exec:moon_surface --roles=object:obj:meteoroid,medium:obj:atmosphere --set=object.v:100,object.m:1,object.T:300,object.c:1000,object.T_burn:1000,medium.k_drag:0.01,medium.heat_flow:10000
-- php Rita/tools/dynamics.php --process=proc:meteoroid_burning --env=exec:earth_surface --roles=object:obj:meteoroid,medium:obj:atmosphere --set=object.T:900,object.T_burn:1000,object.heat_rate:100,object.m:1,object.ablation_rate:0.01
-- php Rita/tools/dynamics.php --process=proc:meteoroid_burning --env=exec:moon_surface --roles=object:obj:meteoroid,medium:obj:atmosphere --set=object.T:900,object.T_burn:1000,object.heat_rate:100,object.m:1,object.ablation_rate:0.01
-- php Rita/tools/dynamics.php --process=proc:satellite_deorbit --env=exec:earth_surface --roles=object:obj:satellite --set=object.altitude:10,object.descent_rate:1
-- php Rita/tools/dynamics.php --process=proc:satellite_deorbit --env=exec:moon_surface --roles=object:obj:satellite --set=object.altitude:10,object.descent_rate:1
