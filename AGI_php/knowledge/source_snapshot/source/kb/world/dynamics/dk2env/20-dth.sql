-- Околосолнечная и межзвёздная среда: фотосфера, солнечный ветер,
-- межпланетное и межзвёздное пространство, а также поверхности Венеры и Титана.
-- Источники постоянных: NASA Sun Fact Sheet, NASA Solar System Exploration
-- (Venus и Titan), NASA Heliophysics; значения среды заданы только там,
-- где источник даёт представительную величину.
-- Метка строк: world:dynamics/dk2env/20.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2env/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2env/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk2env/20';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk2env/20';
DELETE FROM rita_exec_env WHERE source = 'world:dynamics/dk2env/20';
DELETE FROM rita_exec_param WHERE source = 'world:dynamics/dk2env/20';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk2env/20';
DELETE FROM rita_law_term WHERE source = 'world:dynamics/dk2env/20';
DELETE FROM rita_law_exec WHERE source = 'world:dynamics/dk2env/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2env/20';
DELETE FROM rita_process_role WHERE process IN ('proc:solar_wind_flow', 'proc:surface_thermal_adjustment');
DELETE FROM rita_process_rule WHERE process IN ('proc:solar_wind_flow', 'proc:surface_thermal_adjustment');
DELETE FROM rita_process_trigger WHERE process IN ('proc:solar_wind_flow', 'proc:surface_thermal_adjustment');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2env/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2env/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2env/20';
DELETE FROM rita_measure WHERE source = 'world:dynamics/dk2env/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:photosphere', 'object', 'фотосфера', '', '', 'f', 'kb', 'world:dynamics/dk2env/20', 'kb', 'фотосфера — видимый слой атмосферы Солнца, из которого выходит большая часть наблюдаемого света'),
  ('obj:titan', 'object', 'титан', '', '', 'm', 'kb', 'world:dynamics/dk2env/20', 'kb', 'Титан — спутник Сатурна с плотной азотной атмосферой и холодной поверхностью');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:photosphere', 'is_a', 'obj:surface', NULL, 1, 'kb', 'world:dynamics/dk2env/20', 'kb'),
  ('obj:titan', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:dynamics/dk2env/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:photosphere', 1, 'essential', 'is_a', 'obj:surface', 'фотосфера — видимый слой атмосферы Солнца, из которого выходит большая часть наблюдаемого света', 'world:dynamics/dk2env/20'),
  ('obj:titan', 1, 'essential', 'is_a', 'obj:satellite', 'титан — спутник Сатурна с плотной азотной атмосферой и холодной поверхностью', 'world:dynamics/dk2env/20');

REPLACE INTO rita_exec_env (id, parent, name_ru, note_ru, source) VALUES
  ('exec:solar_photosphere', 'exec:universe', 'фотосфера Солнца', 'видимый слой Солнца; температура приведена как эффективная температура', 'world:dynamics/dk2env/20'),
  ('exec:solar_wind', 'exec:universe', 'солнечный ветер', 'поток разреженной плазмы от Солнца', 'world:dynamics/dk2env/20'),
  ('exec:interplanetary_space', 'exec:universe', 'межпланетное пространство', 'пространство между телами Солнечной системы; плотность не задана одной постоянной', 'world:dynamics/dk2env/20'),
  ('exec:interstellar_space', 'exec:universe', 'межзвёздное пространство', 'разреженная среда между звёздами; состав и плотность меняются по области', 'world:dynamics/dk2env/20');

REPLACE INTO rita_exec_param (env, sym, title_ru, num, den, unit, source) VALUES
  ('exec:solar_photosphere', 'T', 'эффективная температура фотосферы', 5778, 1, 'К', 'world:dynamics/dk2env/20 — NASA Sun Fact Sheet, Effective Temperature'),
  ('exec:solar_wind', 'v', 'типичная скорость солнечного ветра', 400000, 1, 'м/с', 'world:dynamics/dk2env/20 — NASA Heliophysics, typical solar-wind speed 400 km/s');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:solar_wind_motion', 'движение потока солнечного ветра', 'x = x0 + v*t', 'координата потока меняется со скоростью потока; NASA Heliophysics описывает солнечный ветер как непрерывно исходящий поток заряженных частиц', 'world:dynamics/dk2env/20'),
  ('law:newton_cooling', 'охлаждение и нагревание к среде', 'dT/dt = -k*(T - T_env)', 'скорость изменения температуры пропорциональна разности температур тела и среды; закон охлаждения Ньютона, справочник физики', 'world:dynamics/dk2env/20');

REPLACE INTO rita_law_exec (law, env, applies, note_ru, source) VALUES
  ('law:solar_wind_motion', 'exec:earth_surface', 1, 'поток задан сценой как внешний источник частиц', 'world:dynamics/dk2env/20'),
  ('law:solar_wind_motion', 'exec:moon_surface', 1, 'поток достигает поверхности без плотной атмосферы', 'world:dynamics/dk2env/20'),
  ('law:newton_cooling', 'exec:earth_surface', 1, 'температура среды задана для поверхности Земли', 'world:dynamics/dk2env/20'),
  ('law:newton_cooling', 'exec:moon_surface', 1, 'температура среды задана для поверхности Луны', 'world:dynamics/dk2env/20'),
  ('law:newton_cooling', 'exec:venus_surface', 1, 'приближение к температуре плотной атмосферы Венеры', 'world:dynamics/dk2env/20'),
  ('law:newton_cooling', 'exec:titan_surface', 1, 'приближение к температуре атмосферы Титана', 'world:dynamics/dk2env/20');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:photosphere', 'effective_temperature', 'эффективная температура фотосферы', 5778, 1, 'К', 'температура излучающего слоя Солнца', 'kb', 'world:dynamics/dk2env/20 — NASA Sun Fact Sheet');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:solar_wind_flow', 'течение солнечного ветра', 'motion', 'заряженные частицы непрерывно удаляются от Солнца и перемещаются через межпланетное пространство', 'world:dynamics/dk2env/20'),
  ('proc:surface_thermal_adjustment', 'тепловое приближение поверхности к среде', 'thermal', 'температура поверхности изменяется в сторону температуры окружающей среды; конкретная скорость задаётся свойствами тела', 'world:dynamics/dk2env/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:solar_wind_flow', 'agent', 'obj:sun', 'Солнце'),
  ('proc:solar_wind_flow', 'object', 'obj:solar_wind', 'поток солнечного ветра'),
  ('proc:solar_wind_flow', 'medium', 'obj:space', 'космическое пространство'),
  ('proc:surface_thermal_adjustment', 'object', 'obj:surface', 'поверхность'),
  ('proc:surface_thermal_adjustment', 'medium', 'obj:atmosphere', 'окружающая среда');

REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:solar_wind_flow', 1, 'object.x', 'object.x + object.v * dt', 'м', 'путь потока равен скорости, умноженной на время; кинематическое определение скорости, источник: law:solar_wind_motion'),
  ('proc:surface_thermal_adjustment', 1, 'object.T', 'object.T - object.k * (object.T - exec.T) * dt', 'К', 'температура приближается к температуре среды по закону охлаждения Ньютона, источник: law:newton_cooling');

REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:solar_wind_flow', 1, 'object.x >= object.distance', 'object', 'достиг среды', '', 1, 'поток солнечного ветра прошёл {object.x} м и достиг заданной области'),
  ('proc:surface_thermal_adjustment', 1, 'abs(object.T - exec.T) <= object.epsilon', 'object', 'тепловое равновесие', '', 1, 'поверхность достигла теплового равновесия: {object.T} К при температуре среды {exec.T} К');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:solar_wind_flow', 'is_a', 'proc:a_motion', 'координата потока меняется во времени', 'world:dynamics/dk2env/20'),
  ('proc:solar_wind_flow', 'is_a', 'proc:a_transfer', 'поток частиц переносится от Солнца через пространство', 'world:dynamics/dk2env/20'),
  ('proc:solar_wind_flow', 'concept', 'obj:solar_wind', 'процесс движения солнечного ветра', 'world:dynamics/dk2env/20'),
  ('proc:solar_wind_flow', 'law', 'law:solar_wind_motion', NULL, 'world:dynamics/dk2env/20'),
  ('proc:surface_thermal_adjustment', 'is_a', 'proc:a_equilibrium', 'разность температур поверхности и среды уменьшается', 'world:dynamics/dk2env/20'),
  ('proc:surface_thermal_adjustment', 'is_a', 'proc:a_decay', 'разность температур затухает', 'world:dynamics/dk2env/20'),
  ('proc:surface_thermal_adjustment', 'concept', 'obj:temperature', 'изменяется температура поверхности', 'world:dynamics/dk2env/20'),
  ('proc:surface_thermal_adjustment', 'law', 'law:newton_cooling', NULL, 'world:dynamics/dk2env/20'),
  ('proc:surface_thermal_adjustment', 'enables', 'proc:solar_wind_flow', 'солнечный ветер переносит энергию и частицы через межпланетное пространство', 'world:dynamics/dk2env/20');

REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:solar_wind_flow', 'proc:a_motion', 'object.x', 'object.x', 'world:dynamics/dk2env/20'),
  ('proc:solar_wind_flow', 'proc:a_transfer', 'medium.flow', 'object.v', 'world:dynamics/dk2env/20'),
  ('proc:surface_thermal_adjustment', 'proc:a_equilibrium', 'object.q', 'object.T', 'world:dynamics/dk2env/20'),
  ('proc:surface_thermal_adjustment', 'proc:a_equilibrium', 'object.q_eq', 'medium.T', 'world:dynamics/dk2env/20'),
  ('proc:surface_thermal_adjustment', 'proc:a_decay', 'object.rate', 'object.k', 'world:dynamics/dk2env/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:surface', 'неравновесная', 'тепловое равновесие', 'proc:surface_thermal_adjustment', 'температура поверхности сравнялась с температурой среды', 'abs(self.T - exec.T) <= self.epsilon', 1, 'world:dynamics/dk2env/20');

-- Сцены для проверки на двух требуемых средах:
-- php Rita/tools/dynamics.php --process=proc:solar_wind_flow --env=exec:earth_surface --roles=agent:obj:sun,object:obj:solar_wind,medium:obj:space --set=object.x:0,object.v:400000,object.distance:1200000
-- php Rita/tools/dynamics.php --process=proc:solar_wind_flow --env=exec:moon_surface --roles=agent:obj:sun,object:obj:solar_wind,medium:obj:space --set=object.x:0,object.v:400000,object.distance:1200000
-- php Rita/tools/dynamics.php --process=proc:surface_thermal_adjustment --env=exec:earth_surface --roles=object:obj:surface,medium:obj:atmosphere --set=object.T:400,object.k:0.1,object.epsilon:1
-- php Rita/tools/dynamics.php --process=proc:surface_thermal_adjustment --env=exec:moon_surface --roles=object:obj:surface,medium:obj:atmosphere --set=object.T:400,object.k:0.1,object.epsilon:1
