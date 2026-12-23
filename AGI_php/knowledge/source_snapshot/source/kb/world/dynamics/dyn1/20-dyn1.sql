-- Атмосфера Земли по высотам, стратосфера, низкая орбита и вакуум.
-- Источник табличных атмосферных значений: NASA Glenn Research Center, Earth Atmosphere Model.

DELETE FROM rita_exec_env WHERE source = 'world:dynamics/dyn1/20';
DELETE FROM rita_exec_param WHERE source = 'world:dynamics/dyn1/20';
DELETE FROM rita_law_exec WHERE source = 'world:dynamics/dyn1/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dyn1/20';
DELETE FROM rita_process_role WHERE process IN ('proc:altitude_fall');
DELETE FROM rita_process_rule WHERE process IN ('proc:altitude_fall');
DELETE FROM rita_process_trigger WHERE process IN ('proc:altitude_fall');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dyn1/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dyn1/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dyn1/20';

REPLACE INTO rita_exec_env (id, parent, name_ru, note_ru, source) VALUES
  ('exec:earth_atm_0km', 'exec:earth_surface', 'атмосфера Земли, 0 км', 'средняя морская поверхность, стандартная атмосфера', 'world:dynamics/dyn1/20'),
  ('exec:earth_atm_5km', 'exec:earth_atm_0km', 'атмосфера Земли, 5 км', 'стандартная атмосфера на высоте 5 км', 'world:dynamics/dyn1/20'),
  ('exec:earth_atm_10km', 'exec:earth_atm_5km', 'атмосфера Земли, 10 км', 'стандартная атмосфера на высоте 10 км', 'world:dynamics/dyn1/20'),
  ('exec:earth_atm_20km', 'exec:earth_atm_10km', 'атмосфера Земли, 20 км', 'стандартная атмосфера на высоте 20 км', 'world:dynamics/dyn1/20'),
  ('exec:earth_atm_50km', 'exec:earth_atm_20km', 'атмосфера Земли, 50 км', 'стандартная атмосфера на высоте 50 км', 'world:dynamics/dyn1/20'),
  ('exec:earth_stratosphere', 'exec:earth_atm_20km', 'стратосфера Земли', 'диапазон высот, представленный нижней границей 20 км', 'world:dynamics/dyn1/20'),
  ('exec:leo_400km', 'exec:earth', 'низкая околоземная орбита, 400 км', 'свободное падение корабля вокруг Земли воспринимается как невесомость', 'world:dynamics/dyn1/20'),
  ('exec:open_space_vacuum', 'exec:universe', 'открытый космос, вакуум', 'идеализированная среда без атмосферы; гравитация не задана без указания тела', 'world:dynamics/dyn1/20');

REPLACE INTO rita_exec_param (env, sym, title_ru, num, den, unit, source) VALUES
  ('exec:earth_atm_0km', 'g', 'ускорение свободного падения', 980665, 100000, 'м/с²', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model; справочник физических величин'),
  ('exec:earth_atm_0km', 'rho', 'плотность воздуха', 1225, 1000, 'кг/м³', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_0km', 'p', 'давление воздуха', 101325, 1, 'Па', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_0km', 'T', 'термодинамическая температура воздуха', 28815, 100, 'К', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_0km', 'mu_air', 'динамическая вязкость воздуха', 17894, 1000000000, 'Па·с', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_0km', 'c_sound', 'скорость звука в воздухе', 3403, 10, 'м/с', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_5km', 'g', 'ускорение свободного падения', 980665, 100000, 'м/с²', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_5km', 'rho', 'плотность воздуха', 1841, 2500, 'кг/м³', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_5km', 'p', 'давление воздуха', 54048, 1, 'Па', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_5km', 'T', 'термодинамическая температура воздуха', 25565, 100, 'К', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_10km', 'g', 'ускорение свободного падения', 980665, 100000, 'м/с²', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_10km', 'rho', 'плотность воздуха', 827, 2000, 'кг/м³', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_10km', 'p', 'давление воздуха', 26436, 1, 'Па', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_10km', 'T', 'термодинамическая температура воздуха', 22315, 100, 'К', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_20km', 'g', 'ускорение свободного падения', 980665, 100000, 'м/с²', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_20km', 'rho', 'плотность воздуха', 8891, 100000, 'кг/м³', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_20km', 'p', 'давление воздуха', 54749, 10, 'Па', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_20km', 'T', 'термодинамическая температура воздуха', 21665, 100, 'К', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_50km', 'g', 'ускорение свободного падения', 980665, 100000, 'м/с²', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_50km', 'rho', 'плотность воздуха', 1027, 1000000, 'кг/м³', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_50km', 'p', 'давление воздуха', 79779, 1000, 'Па', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_atm_50km', 'T', 'термодинамическая температура воздуха', 27065, 100, 'К', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_stratosphere', 'g', 'ускорение свободного падения', 980665, 100000, 'м/с²', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_stratosphere', 'rho', 'плотность воздуха на представительной высоте 20 км', 8891, 100000, 'кг/м³', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_stratosphere', 'p', 'давление воздуха на представительной высоте 20 км', 54749, 10, 'Па', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:earth_stratosphere', 'T', 'температура на представительной высоте 20 км', 21665, 100, 'К', 'world:dynamics/dyn1/20 — NASA Glenn Research Center, Earth Atmosphere Model'),
  ('exec:leo_400km', 'g', 'ускорение свободного падения', 87, 10, 'м/с²', 'world:dynamics/dyn1/20 — NASA Earth Fact Sheet; справочник физических величин'),
  ('exec:open_space_vacuum', 'rho', 'плотность идеализированного вакуума', 0, 1, 'кг/м³', 'world:dynamics/dyn1/20 — Большая российская энциклопедия, статья «Вакуум»; идеализированная модель'),
  ('exec:open_space_vacuum', 'p', 'давление идеализированного вакуума', 0, 1, 'Па', 'world:dynamics/dyn1/20 — Большая российская энциклопедия, статья «Вакуум»; идеализированная модель');

REPLACE INTO rita_law_exec (law, env, applies, note_ru, source) VALUES
  ('law:gravity', 'exec:earth_atm_0km', 1, 'гравитация действует', 'world:dynamics/dyn1/20'),
  ('law:gravity', 'exec:earth_atm_5km', 1, 'гравитация действует', 'world:dynamics/dyn1/20'),
  ('law:gravity', 'exec:earth_atm_10km', 1, 'гравитация действует', 'world:dynamics/dyn1/20'),
  ('law:gravity', 'exec:earth_atm_20km', 1, 'гравитация действует', 'world:dynamics/dyn1/20'),
  ('law:gravity', 'exec:earth_atm_50km', 1, 'гравитация действует', 'world:dynamics/dyn1/20'),
  ('law:gravity', 'exec:earth_stratosphere', 1, 'гравитация действует', 'world:dynamics/dyn1/20'),
  ('law:gravity', 'exec:leo_400km', 1, 'гравитация удерживает орбиту; свободное падение создаёт невесомость', 'world:dynamics/dyn1/20'),
  ('law:gravity', 'exec:open_space_vacuum', 0, 'без указания притягивающего тела применимость не определена', 'world:dynamics/dyn1/20'),
  ('law:air_drag', 'exec:earth_atm_0km', 1, 'атмосфера есть', 'world:dynamics/dyn1/20'),
  ('law:air_drag', 'exec:earth_atm_5km', 1, 'атмосфера есть', 'world:dynamics/dyn1/20'),
  ('law:air_drag', 'exec:earth_atm_10km', 1, 'атмосфера есть', 'world:dynamics/dyn1/20'),
  ('law:air_drag', 'exec:earth_atm_20km', 1, 'атмосфера есть', 'world:dynamics/dyn1/20'),
  ('law:air_drag', 'exec:earth_atm_50km', 1, 'разреженная атмосфера всё ещё действует', 'world:dynamics/dyn1/20'),
  ('law:air_drag', 'exec:earth_stratosphere', 1, 'в стратосфере есть воздух', 'world:dynamics/dyn1/20'),
  ('law:air_drag', 'exec:leo_400km', 0, 'сопротивление атмосферы не задано для орбиты', 'world:dynamics/dyn1/20'),
  ('law:air_drag', 'exec:open_space_vacuum', 0, 'нет атмосферы — сопротивление воздуха не действует', 'world:dynamics/dyn1/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:altitude_fall', 'падение на высоте', 'motion', 'тело падает в среде; плотность среды определяет сопротивление, а гравитация — ускорение', 'world:dynamics/dyn1/20');
REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:altitude_fall', 'object', 'obj:thing', 'падающее тело'),
  ('proc:altitude_fall', 'medium', 'obj:atmosphere', 'атмосферная среда');
REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:altitude_fall', 1, 'object.v', 'object.v + (exec.g - object.k_drag * exec.rho * object.v ^ 2 / object.m) * dt', 'м/с', 'второй закон Ньютона: тяжесть минус сопротивление среды'),
  ('proc:altitude_fall', 2, 'object.h', 'object.h - object.v * dt', 'м', 'высота уменьшается на пройденный путь');
REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:altitude_fall', 1, 'object.h <= 0', 'object', 'упало', '', 1, 'тело достигло поверхности со скоростью {object.v} м/с');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:altitude_fall', 'is_a', 'proc:a_motion', 'высота и скорость тела меняются во времени', 'world:dynamics/dyn1/20'),
  ('proc:altitude_fall', 'concept', 'obj:motion', 'падение — частный случай движения', 'world:dynamics/dyn1/20'),
  ('proc:altitude_fall', 'law', 'law:gravity', 'ускорение задаётся гравитацией среды', 'world:dynamics/dyn1/20'),
  ('proc:altitude_fall', 'law', 'law:air_drag', 'сопротивление определяется плотностью и применимостью закона', 'world:dynamics/dyn1/20');
REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:altitude_fall', 'proc:a_motion', 'object.x', 'object.h', 'world:dynamics/dyn1/20');
REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:thing', 'в покое', 'падает', 'proc:altitude_fall', 'тело выше поверхности и действует гравитация', 'self.h > 0 and exec.g > 0', 0, 'world:dynamics/dyn1/20');

-- Отчёт: записаны пять высот Земли, представительная стратосфера, низкая орбита 400 км и идеализированный вакуум;
-- для высот 0, 5, 10, 20 и 50 км записаны g, rho, p и T, на 0 км также mu_air и c_sound.
-- Сцена на 0 км: падение ускоряется при g = 9,80665 м/с², сопротивление действует при rho = 1,225 кг/м³.
-- Сцена на орбите 400 км: гравитация действует, но свободное падение корабля воспринимается как невесомость;
-- сопротивление воздуха не действует в этой модели. Не записаны mu_air и c_sound для высот 5–50 км и LEO:
-- их значения зависят от температуры/состава и не были подтверждены одним использованным источником.
