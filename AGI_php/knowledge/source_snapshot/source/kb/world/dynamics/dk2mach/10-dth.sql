-- Динамика транспорта: разгон, торможение и разбег до отрыва.
-- Численные параметры конкретных поездов, самолётов и велосипедов не заданы:
-- сцена получает их через --set, чтобы не подменять паспортные данные оценкой.
-- Метка строк: source = 'world:dynamics/dk2mach/10'.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk2mach/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2mach/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2mach/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2mach/10';
DELETE FROM rita_process_role WHERE process IN (
  'proc:train_acceleration', 'proc:train_braking',
  'proc:airplane_takeoff', 'proc:airplane_braking', 'proc:bicycle_acceleration'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:train_acceleration', 'proc:train_braking',
  'proc:airplane_takeoff', 'proc:airplane_braking', 'proc:bicycle_acceleration'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:train_acceleration', 'proc:train_braking',
  'proc:airplane_takeoff', 'proc:airplane_braking', 'proc:bicycle_acceleration'
);

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:train_acceleration', 'разгон поезда', 'motion', 'тяговая сила локомотива сообщает поезду ускорение; сопротивление движению уменьшает результирующую силу', 'world:dynamics/dk2mach/10'),
  ('proc:train_braking', 'торможение поезда', 'motion', 'тормозная сила и сопротивление движению уменьшают скорость поезда до остановки', 'world:dynamics/dk2mach/10'),
  ('proc:airplane_takeoff', 'разбег самолёта', 'motion', 'тяга двигателей разгоняет самолёт по взлётной полосе; при достаточной подъёмной силе самолёт отрывается от земли', 'world:dynamics/dk2mach/10'),
  ('proc:airplane_braking', 'торможение самолёта после посадки', 'motion', 'тормоза и сопротивление движению уменьшают скорость самолёта по полосе до остановки', 'world:dynamics/dk2mach/10'),
  ('proc:bicycle_acceleration', 'разгон велосипеда', 'motion', 'сила велосипедиста через привод сообщает велосипеду ускорение; сопротивление движению уменьшает результирующую силу', 'world:dynamics/dk2mach/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:train_acceleration', 'agent', 'obj:engine', 'двигатель поезда'),
  ('proc:train_acceleration', 'object', 'obj:train', 'поезд'),
  ('proc:train_acceleration', 'medium', 'obj:surface', 'рельсовая опора'),
  ('proc:train_braking', 'agent', 'obj:brake', 'тормоз поезда'),
  ('proc:train_braking', 'object', 'obj:train', 'поезд'),
  ('proc:train_braking', 'medium', 'obj:surface', 'рельсовая опора'),
  ('proc:airplane_takeoff', 'agent', 'obj:engine', 'двигатель самолёта'),
  ('proc:airplane_takeoff', 'object', 'obj:airplane', 'самолёт'),
  ('proc:airplane_takeoff', 'medium', 'obj:air', 'воздух'),
  ('proc:airplane_braking', 'agent', 'obj:brake', 'тормоз самолёта'),
  ('proc:airplane_braking', 'object', 'obj:airplane', 'самолёт'),
  ('proc:airplane_braking', 'medium', 'obj:surface', 'взлётная полоса'),
  ('proc:bicycle_acceleration', 'agent', 'obj:human', 'велосипедист'),
  ('proc:bicycle_acceleration', 'object', 'obj:bicycle', 'велосипед'),
  ('proc:bicycle_acceleration', 'medium', 'obj:surface', 'дорожная опора');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:train_acceleration', 1, 'object.a', '(agent.F_drive - object.F_res) / object.m', 'м/с²', 'второй закон Ньютона: ускорение равно результирующей силе, делённой на массу'),
  ('proc:train_acceleration', 2, 'object.v', 'max(0, object.v + object.a * dt)', 'м/с', 'скорость изменяется на ускорение за время'),
  ('proc:train_acceleration', 3, 'object.x', 'object.x + object.v * dt', 'м', 'путь равен скорости, умноженной на время'),
  ('proc:train_braking', 1, 'object.a', '-(agent.F_brake + object.F_res) / object.m', 'м/с²', 'второй закон Ньютона: тормозная сила и сопротивление направлены против движения'),
  ('proc:train_braking', 2, 'object.v', 'max(0, object.v + object.a * dt)', 'м/с', 'скорость не может стать отрицательной'),
  ('proc:train_braking', 3, 'object.x', 'object.x + object.v * dt', 'м', 'пройденный тормозной путь накапливается по скорости'),
  ('proc:airplane_takeoff', 1, 'object.a', '(agent.F_thrust - object.F_drag) / object.m', 'м/с²', 'второй закон Ньютона для разбега по полосе'),
  ('proc:airplane_takeoff', 2, 'object.v', 'max(0, object.v + object.a * dt)', 'м/с', 'скорость разбега изменяется на ускорение за время'),
  ('proc:airplane_takeoff', 3, 'object.x', 'object.x + object.v * dt', 'м', 'самолёт проходит путь по полосе со своей скоростью'),
  ('proc:airplane_braking', 1, 'object.a', '-(agent.F_brake + object.F_drag) / object.m', 'м/с²', 'тормозная сила и сопротивление уменьшают скорость по второму закону Ньютона'),
  ('proc:airplane_braking', 2, 'object.v', 'max(0, object.v + object.a * dt)', 'м/с', 'скорость не может стать отрицательной'),
  ('proc:airplane_braking', 3, 'object.x', 'object.x + object.v * dt', 'м', 'путь торможения накапливается по скорости'),
  ('proc:bicycle_acceleration', 1, 'object.a', '(agent.F_drive - object.F_res) / object.m', 'м/с²', 'второй закон Ньютона для велосипеда с велосипедистом'),
  ('proc:bicycle_acceleration', 2, 'object.v', 'max(0, object.v + object.a * dt)', 'м/с', 'скорость изменяется на ускорение за время'),
  ('proc:bicycle_acceleration', 3, 'object.x', 'object.x + object.v * dt', 'м', 'положение изменяется на скорость за время');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:train_acceleration', 1, 'object.v >= object.v_limit', 'object', 'разогнался', '', 1, 'поезд достиг заданной скорости {object.v} м/с'),
  ('proc:train_braking', 1, 'object.v <= 0', 'object', 'остановился', '', 1, 'поезд остановился: тормозной путь {object.x} м'),
  ('proc:airplane_takeoff', 1, 'object.F_lift >= object.m * exec.g', 'object', 'оторвался от земли', '', 1, 'самолёт оторвался от земли: подъёмная сила {object.F_lift} Н достигла веса'),
  ('proc:airplane_braking', 1, 'object.v <= 0', 'object', 'остановился', '', 1, 'самолёт остановился на полосе: тормозной путь {object.x} м'),
  ('proc:bicycle_acceleration', 1, 'object.v >= object.v_limit', 'object', 'разогнался', '', 1, 'велосипед достиг заданной скорости {object.v} м/с');

REPLACE INTO rita_param_sym (sym, param, title_ru, unit, mult) VALUES
  ('F_drive', 'traction_force', 'сила тяги', 'Н', 1),
  ('F_brake', 'braking_force', 'тормозная сила', 'Н', 1),
  ('F_res', 'motion_resistance', 'сопротивление движению', 'Н', 1),
  ('F_thrust', 'thrust_force', 'тяга двигателя', 'Н', 1),
  ('F_drag', 'aerodynamic_drag', 'аэродинамическое сопротивление', 'Н', 1),
  ('F_lift', 'lift_force', 'подъёмная сила', 'Н', 1),
  ('v_limit', 'target_speed', 'заданная скорость', 'м/с', 1);

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:train_acceleration', 'is_a', 'proc:a_motion', 'тяга изменяет скорость и положение поезда', 'world:dynamics/dk2mach/10'),
  ('proc:train_acceleration', 'is_a', 'proc:a_threshold', 'разгон заканчивается при достижении заданной скорости', 'world:dynamics/dk2mach/10'),
  ('proc:train_acceleration', 'concept', 'obj:motion', 'поезд совершает движение', 'world:dynamics/dk2mach/10'),
  ('proc:train_acceleration', 'law', 'law:newton2', 'ускорение определяется результирующей силой и массой', 'world:dynamics/dk2mach/10'),
  ('proc:train_braking', 'is_a', 'proc:a_depletion', 'скорость поезда убывает до нуля', 'world:dynamics/dk2mach/10'),
  ('proc:train_braking', 'is_a', 'proc:a_accumulation', 'тормозной путь накапливается во времени', 'world:dynamics/dk2mach/10'),
  ('proc:train_braking', 'opposite', 'proc:train_acceleration', 'торможение противоположно разгону', 'world:dynamics/dk2mach/10'),
  ('proc:airplane_takeoff', 'is_a', 'proc:a_threshold', 'самолёт переходит порог подъёмной силы и состояния опоры', 'world:dynamics/dk2mach/10'),
  ('proc:airplane_takeoff', 'is_a', 'proc:a_accumulation', 'скорость и путь накапливаются во время разбега', 'world:dynamics/dk2mach/10'),
  ('proc:airplane_takeoff', 'concept', 'obj:motion', 'разбег является движением самолёта', 'world:dynamics/dk2mach/10'),
  ('proc:airplane_takeoff', 'law', 'law:newton2', 'разбег определяется результирующей силой и массой', 'world:dynamics/dk2mach/10'),
  ('proc:airplane_braking', 'is_a', 'proc:a_depletion', 'скорость самолёта убывает до нуля', 'world:dynamics/dk2mach/10'),
  ('proc:airplane_braking', 'is_a', 'proc:a_accumulation', 'тормозной путь накапливается во времени', 'world:dynamics/dk2mach/10'),
  ('proc:airplane_braking', 'opposite', 'proc:airplane_takeoff', 'торможение противоположно разбегу', 'world:dynamics/dk2mach/10'),
  ('proc:bicycle_acceleration', 'is_a', 'proc:a_motion', 'сила велосипедиста изменяет скорость и положение велосипеда', 'world:dynamics/dk2mach/10'),
  ('proc:bicycle_acceleration', 'is_a', 'proc:a_threshold', 'разгон заканчивается при достижении заданной скорости', 'world:dynamics/dk2mach/10'),
  ('proc:bicycle_acceleration', 'concept', 'obj:motion', 'велосипед совершает движение', 'world:dynamics/dk2mach/10'),
  ('proc:bicycle_acceleration', 'law', 'law:newton2', 'ускорение определяется результирующей силой и массой', 'world:dynamics/dk2mach/10');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:train_acceleration', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk2mach/10'),
  ('proc:train_braking', 'proc:a_depletion', 'object.q', 'object.v', 'world:dynamics/dk2mach/10'),
  ('proc:airplane_takeoff', 'proc:a_threshold', 'object.q', 'object.F_lift', 'world:dynamics/dk2mach/10'),
  ('proc:airplane_takeoff', 'proc:a_threshold', 'object.q_limit', 'object.m * exec.g', 'world:dynamics/dk2mach/10'),
  ('proc:airplane_braking', 'proc:a_depletion', 'object.q', 'object.v', 'world:dynamics/dk2mach/10'),
  ('proc:bicycle_acceleration', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk2mach/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:train', 'покой', 'движется', 'proc:train_acceleration', 'тяга больше сопротивления движению', 'self.F_drive > self.F_res', 1, 'world:dynamics/dk2mach/10'),
  ('obj:train', 'движется', 'остановился', 'proc:train_braking', 'скорость стала равна нулю при торможении', 'self.v <= 0', 1, 'world:dynamics/dk2mach/10'),
  ('obj:airplane', 'на земле', 'в воздухе', 'proc:airplane_takeoff', 'подъёмная сила достигла веса самолёта', 'self.F_lift >= self.m * exec.g', 1, 'world:dynamics/dk2mach/10'),
  ('obj:airplane', 'движется по полосе', 'остановился', 'proc:airplane_braking', 'скорость стала равна нулю после посадки', 'self.v <= 0', 1, 'world:dynamics/dk2mach/10'),
  ('obj:bicycle', 'покой', 'движется', 'proc:bicycle_acceleration', 'сила велосипедиста больше сопротивления движению', 'self.F_drive > self.F_res', 1, 'world:dynamics/dk2mach/10');
