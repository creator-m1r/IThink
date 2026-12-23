-- Динамика машин и механизмов: циклы, движение, торможение, насос, перегрев и холодильный перенос.
-- Метка строк: source = 'world:dynamics/dtech/10'. Числа изделия не заданы: сцены получают их через --set.

DELETE FROM rita_process WHERE source = 'world:dynamics/dtech/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dtech/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dtech/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dtech/10';
DELETE FROM rita_law WHERE source = 'world:dynamics/dtech/10';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dtech/10';
DELETE FROM rita_measure WHERE source = 'world:dynamics/dtech/10';

DELETE FROM rita_process_role WHERE process IN (
  'proc:engine_cycle', 'proc:engine_intake', 'proc:engine_compression', 'proc:engine_combustion', 'proc:engine_exhaust',
  'proc:car_braking', 'proc:car_acceleration', 'proc:pump_operation',
  'proc:engine_overheating', 'proc:refrigeration'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:engine_cycle', 'proc:engine_intake', 'proc:engine_compression', 'proc:engine_combustion', 'proc:engine_exhaust',
  'proc:car_braking', 'proc:car_acceleration', 'proc:pump_operation',
  'proc:engine_overheating', 'proc:refrigeration'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:engine_cycle', 'proc:engine_intake', 'proc:engine_compression', 'proc:engine_combustion', 'proc:engine_exhaust',
  'proc:car_braking', 'proc:car_acceleration', 'proc:pump_operation',
  'proc:engine_overheating', 'proc:refrigeration'
);

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:dtech_newton2', 'второй закон Ньютона', 'F = m*a', 'равнодействующая сила равна произведению массы на ускорение; учебник физики, раздел «Динамика»', 'world:dynamics/dtech/10'),
  ('law:dtech_friction', 'закон сухого трения', 'F_friction = mu*m*g', 'сила трения скольжения пропорциональна коэффициенту трения и нормальной нагрузке; закон Амонтона — Кулона, учебник физики', 'world:dynamics/dtech/10'),
  ('law:dtech_balance', 'уравнение баланса', 'q = q + (inflow - outflow)*dt', 'изменение запаса равно разности притока и оттока; закон сохранения', 'world:dynamics/dtech/10'),
  ('law:dtech_heat_capacity', 'нагрев тела', 'T = T + P/C*dt', 'изменение температуры равно подведённой энергии за время, делённой на теплоёмкость; учебник общей физики, раздел «Теплота»', 'world:dynamics/dtech/10');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:dtech_newton2', 1, 'obj:force', 'F', 'Н', 'world:dynamics/dtech/10'),
  ('law:dtech_friction', 1, 'obj:force', 'F_friction', 'Н', 'world:dynamics/dtech/10'),
  ('law:dtech_balance', 1, 'obj:physical_quantity', 'q', '', 'world:dynamics/dtech/10'),
  ('law:dtech_heat_capacity', 1, 'obj:temperature', 'T', 'К', 'world:dynamics/dtech/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:engine_cycle', 'цикл двигателя внутреннего сгорания', 'load', 'последовательность впуска, сжатия, рабочего хода и выпуска возвращает цилиндр к исходному состоянию', 'world:dynamics/dtech/10'),
  ('proc:engine_intake', 'впуск', 'load', 'топливная смесь или воздух поступает в цилиндр двигателя', 'world:dynamics/dtech/10'),
  ('proc:engine_compression', 'сжатие смеси', 'load', 'поршень уменьшает объём заряда в цилиндре', 'world:dynamics/dtech/10'),
  ('proc:engine_combustion', 'сгорание смеси', 'thermal', 'сгорание топлива повышает давление газа и приводит поршень в движение', 'world:dynamics/dtech/10'),
  ('proc:engine_exhaust', 'выпуск', 'load', 'продукты сгорания выходят из цилиндра', 'world:dynamics/dtech/10'),
  ('proc:car_braking', 'торможение автомобиля', 'motion', 'тормозная сила и трение уменьшают скорость автомобиля до остановки; пройденный путь является тормозным путём', 'world:dynamics/dtech/10'),
  ('proc:car_acceleration', 'разгон автомобиля', 'motion', 'сила двигателя создаёт ускорение автомобиля, пока скорость растёт', 'world:dynamics/dtech/10'),
  ('proc:pump_operation', 'работа насоса', 'load', 'насос сообщает жидкости поток и переносит её из источника к приёмнику', 'world:dynamics/dtech/10'),
  ('proc:engine_overheating', 'перегрев двигателя', 'thermal', 'подвод тепла повышает температуру двигателя; при превышении предела двигатель перегрет', 'world:dynamics/dtech/10'),
  ('proc:refrigeration', 'работа холодильника', 'thermal', 'холодильник переносит тепло из внутреннего объёма наружу, уменьшая запас тепла внутри', 'world:dynamics/dtech/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:engine_cycle', 'object', 'obj:internal_combustion_engine', 'двигатель'),
  ('proc:engine_intake', 'object', 'obj:internal_combustion_engine', 'двигатель'),
  ('proc:engine_compression', 'object', 'obj:piston', 'поршень'),
  ('proc:engine_combustion', 'object', 'obj:gas', 'газ в цилиндре'),
  ('proc:engine_exhaust', 'object', 'obj:internal_combustion_engine', 'двигатель'),
  ('proc:car_braking', 'agent', 'obj:brake', 'тормоз'),
  ('proc:car_braking', 'object', 'obj:car', 'автомобиль'),
  ('proc:car_braking', 'medium', 'obj:friction', 'трение'),
  ('proc:car_acceleration', 'agent', 'obj:engine', 'двигатель'),
  ('proc:car_acceleration', 'object', 'obj:car', 'автомобиль'),
  ('proc:car_acceleration', 'medium', 'obj:friction', 'сцепление с дорогой'),
  ('proc:pump_operation', 'agent', 'obj:pump', 'насос'),
  ('proc:pump_operation', 'object', 'obj:liquid', 'жидкость'),
  ('proc:pump_operation', 'medium', 'obj:pipeline', 'трубопровод'),
  ('proc:engine_overheating', 'agent', 'obj:engine', 'источник тепла'),
  ('proc:engine_overheating', 'object', 'obj:engine', 'двигатель'),
  ('proc:refrigeration', 'agent', 'obj:fridge', 'холодильник'),
  ('proc:refrigeration', 'object', 'obj:heat', 'тепло внутри камеры'),
  ('proc:refrigeration', 'medium', 'obj:air', 'наружный воздух');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:car_braking', 1, 'object.F_friction', 'object.mu * object.m * exec.g', 'Н', 'сила трения пропорциональна нормальной нагрузке: закон Амонтона — Кулона, учебник физики'),
  ('proc:car_braking', 2, 'object.a', '-(agent.F_brake + object.F_friction) / object.m', 'м/с²', 'второй закон Ньютона: тормозная и сила трения направлены против движения'),
  ('proc:car_braking', 3, 'object.v', 'max(0, object.v + object.a * dt)', 'м/с', 'скорость изменяется на ускорение за время: второй закон Ньютона'),
  ('proc:car_braking', 4, 'object.x', 'object.x + object.v * dt', 'м', 'путь равен скорости, умноженной на время'),
  ('proc:car_acceleration', 1, 'object.a', '(agent.F_drive - object.F_res) / object.m', 'м/с²', 'второй закон Ньютона: ускорение равно результирующей силе, делённой на массу'),
  ('proc:car_acceleration', 2, 'object.v', 'max(0, object.v + object.a * dt)', 'м/с', 'скорость изменяется на ускорение за время'),
  ('proc:car_acceleration', 3, 'object.x', 'object.x + object.v * dt', 'м', 'положение изменяется на скорость за время'),
  ('proc:pump_operation', 1, 'object.flow', 'agent.Q', 'м³/с', 'насос задаёт объёмный расход жидкости; уравнение баланса потока'),
  ('proc:pump_operation', 2, 'object.q', 'object.q + object.flow * dt', 'м³', 'объём в приёмнике увеличивается на приток; закон сохранения'),
  ('proc:engine_overheating', 1, 'object.T', 'object.T + agent.P_heat / object.C * dt', 'К', 'нагрев по мощности и теплоёмкости: учебник общей физики, раздел «Теплота»'),
  ('proc:refrigeration', 1, 'object.q', 'max(0, object.q - agent.Q * dt)', 'Дж', 'запас тепла внутри убывает на отвод; уравнение баланса'),
  ('proc:refrigeration', 2, 'medium.q', 'medium.q + agent.Q * dt', 'Дж', 'наружный воздух получает отведённое тепло; закон сохранения энергии');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:car_braking', 1, 'object.v <= 0', 'object', 'остановился', '', 1, 'автомобиль остановился: тормозной путь {object.x} м'),
  ('proc:car_acceleration', 1, 'object.v >= object.v_limit', 'object', 'разогнался', '', 1, 'автомобиль достиг скорости {object.v} м/с'),
  ('proc:engine_overheating', 1, 'object.T > object.T_limit', 'object', 'перегрет', '', 1, 'двигатель перегрет: температура {object.T} К выше предела {object.T_limit} К'),
  ('proc:pump_operation', 1, 'object.q >= object.q_limit', 'object', 'заполнен', '', 1, 'приёмник получил объём {object.q} м³'),
  ('proc:refrigeration', 1, 'object.q <= object.q_limit', 'object', 'охлаждён', '', 1, 'запас тепла внутри уменьшился до {object.q} Дж');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:engine_cycle', 'is_a', 'proc:a_cycle', 'последовательность тактов возвращает двигатель к исходному состоянию', 'world:dynamics/dtech/10'),
  ('proc:engine_cycle', 'concept', 'obj:internal_combustion_engine', NULL, 'world:dynamics/dtech/10'),
  ('proc:engine_intake', 'is_a', 'proc:a_transfer', 'заряд переносится в цилиндр', 'world:dynamics/dtech/10'),
  ('proc:engine_intake', 'part_of', 'proc:engine_cycle', NULL, 'world:dynamics/dtech/10'),
  ('proc:engine_compression', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dtech/10'),
  ('proc:engine_compression', 'part_of', 'proc:engine_cycle', NULL, 'world:dynamics/dtech/10'),
  ('proc:engine_combustion', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dtech/10'),
  ('proc:engine_combustion', 'part_of', 'proc:engine_cycle', NULL, 'world:dynamics/dtech/10'),
  ('proc:engine_compression', 'is_a', 'proc:compression', 'такт сжатия — сжатие газа поршнем (руководитель, при слиянии: адрес был общим со сжатием стойки dyn2)', 'world:dynamics/dtech/10'),
  ('proc:engine_combustion', 'is_a', 'proc:combustion', 'такт сгорания — горение топливной смеси в цилиндре (руководитель, при слиянии: адрес был общим с горением dch)', 'world:dynamics/dtech/10'),
  ('proc:engine_exhaust', 'is_a', 'proc:a_transfer', 'продукты сгорания переносятся наружу', 'world:dynamics/dtech/10'),
  ('proc:engine_exhaust', 'part_of', 'proc:engine_cycle', NULL, 'world:dynamics/dtech/10'),
  ('proc:car_braking', 'is_a', 'proc:a_depletion', 'скорость убывает до нуля', 'world:dynamics/dtech/10'),
  ('proc:car_braking', 'concept', 'obj:braking_distance', NULL, 'world:dynamics/dtech/10'),
  ('proc:car_braking', 'law', 'law:dtech_newton2', NULL, 'world:dynamics/dtech/10'),
  ('proc:car_braking', 'law', 'law:dtech_friction', NULL, 'world:dynamics/dtech/10'),
  ('proc:car_acceleration', 'is_a', 'proc:a_motion', 'положение и скорость растут под действием силы двигателя', 'world:dynamics/dtech/10'),
  ('proc:car_acceleration', 'causes', 'proc:car_braking', 'разгон создаёт начальную скорость для последующего торможения', 'world:dynamics/dtech/10'),
  ('proc:pump_operation', 'is_a', 'proc:a_transfer', 'насос переносит жидкость через трубопровод', 'world:dynamics/dtech/10'),
  ('proc:pump_operation', 'concept', 'obj:pump', NULL, 'world:dynamics/dtech/10'),
  ('proc:engine_overheating', 'is_a', 'proc:a_threshold', 'температура пересекает предел перегрева', 'world:dynamics/dtech/10'),
  ('proc:engine_overheating', 'concept', 'obj:engine', NULL, 'world:dynamics/dtech/10'),
  ('proc:engine_overheating', 'law', 'law:dtech_heat_capacity', NULL, 'world:dynamics/dtech/10'),
  ('proc:refrigeration', 'is_a', 'proc:a_transfer', 'тепло переносится из камеры в наружный воздух', 'world:dynamics/dtech/10'),
  ('proc:refrigeration', 'concept', 'obj:fridge', NULL, 'world:dynamics/dtech/10'),
  ('proc:refrigeration', 'opposite', 'proc:engine_overheating', 'нагрев и охлаждение имеют противоположное направление изменения температуры', 'world:dynamics/dtech/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:car_braking', 'proc:a_depletion', 'object.q', 'object.v', 'world:dynamics/dtech/10'),
  ('proc:car_acceleration', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dtech/10'),
  ('proc:pump_operation', 'proc:a_transfer', 'object.q', 'object.q', 'world:dynamics/dtech/10'),
  ('proc:engine_overheating', 'proc:a_threshold', 'object.q', 'object.T', 'world:dynamics/dtech/10'),
  ('proc:refrigeration', 'proc:a_transfer', 'agent.q', 'object.q', 'world:dynamics/dtech/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:internal_combustion_engine', 'впуск', 'сжатие', 'proc:engine_compression', 'поршень сжимает заряд в цилиндре', '', 0, 'world:dynamics/dtech/10'),
  ('obj:internal_combustion_engine', 'сжатие', 'рабочий ход', 'proc:engine_combustion', 'смесь воспламеняется и расширяющийся газ толкает поршень', '', 0, 'world:dynamics/dtech/10'),
  ('obj:internal_combustion_engine', 'рабочий ход', 'выпуск', 'proc:engine_exhaust', 'продукты сгорания вытесняются из цилиндра', '', 0, 'world:dynamics/dtech/10'),
  ('obj:internal_combustion_engine', 'выпуск', 'впуск', 'proc:engine_intake', 'цилиндр снова принимает заряд', '', 0, 'world:dynamics/dtech/10'),
  ('obj:car', 'движется', 'остановился', 'proc:car_braking', 'скорость автомобиля стала нулевой', 'self.v <= 0', 1, 'world:dynamics/dtech/10'),
  ('obj:engine', 'нормальный', 'перегрет', 'proc:engine_overheating', 'температура двигателя выше предела', 'self.T > self.T_limit', 0, 'world:dynamics/dtech/10'),
  ('obj:heat', 'есть в камере', 'отведено', 'proc:refrigeration', 'запас тепла достиг заданного нижнего предела', 'self.q <= self.q_limit', 1, 'world:dynamics/dtech/10');
