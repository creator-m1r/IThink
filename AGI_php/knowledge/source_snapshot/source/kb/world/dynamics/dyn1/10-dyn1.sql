DELETE FROM rita_exec_env WHERE source = 'world:dynamics/dyn1/10';
DELETE FROM rita_exec_param WHERE source = 'world:dynamics/dyn1/10';
DELETE FROM rita_law_exec WHERE source = 'world:dynamics/dyn1/10';
DELETE FROM rita_law WHERE source = 'world:dynamics/dyn1/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dyn1/10';
DELETE FROM rita_process_role WHERE process IN ('proc:surface_fall');
DELETE FROM rita_process_rule WHERE process IN ('proc:surface_fall');
DELETE FROM rita_process_trigger WHERE process IN ('proc:surface_fall');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dyn1/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dyn1/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dyn1/10';

REPLACE INTO rita_exec_env (id, parent, name_ru, note_ru, source) VALUES
  ('exec:mercury_surface', 'exec:universe', 'поверхность Меркурия', 'практически вакуум; температура поверхности усреднена по планете', 'world:dynamics/dyn1/10'),
  ('exec:venus_surface', 'exec:universe', 'поверхность Венеры', 'плотная углекислотная атмосфера; средние условия у поверхности', 'world:dynamics/dyn1/10'),
  ('exec:earth_surface', 'exec:earth', 'поверхность Земли', 'воздух, нормальные условия', 'world:dynamics/dyn1/10'),
  ('exec:mars_surface', 'exec:universe', 'поверхность Марса', 'разреженная углекислотная атмосфера; средние условия у поверхности', 'world:dynamics/dyn1/10'),
  ('exec:jupiter_cloud', 'exec:universe', 'облачный слой Юпитера', 'уровень видимой облачной поверхности; поверхность в твёрдом смысле отсутствует', 'world:dynamics/dyn1/10'),
  ('exec:titan_surface', 'exec:universe', 'поверхность Титана', 'плотная азотная атмосфера; средние условия у поверхности', 'world:dynamics/dyn1/10'),
  ('exec:europa_surface', 'exec:universe', 'поверхность Европы', 'практически вакуум; ледяная поверхность', 'world:dynamics/dyn1/10'),
  ('exec:moon_surface', 'exec:universe', 'поверхность Луны', 'практически вакуум; средняя температура поверхности', 'world:dynamics/dyn1/10');

REPLACE INTO rita_exec_param (env, sym, title_ru, num, den, unit, source) VALUES
  ('exec:mercury_surface', 'g', 'ускорение свободного падения', 370, 100, 'м/с²', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Mercury'),
  ('exec:mercury_surface', 'rho', 'плотность атмосферы', 0, 1, 'кг/м³', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Mercury; справочник физических величин'),
  ('exec:mercury_surface', 'p', 'давление атмосферы', 0, 1, 'Па', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Mercury'),
  ('exec:mercury_surface', 'T', 'средняя температура поверхности', 440, 1, 'К', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Mercury'),
  ('exec:venus_surface', 'g', 'ускорение свободного падения', 887, 100, 'м/с²', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Venus'),
  ('exec:venus_surface', 'rho', 'плотность атмосферы', 65, 1, 'кг/м³', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Venus; справочник физических величин'),
  ('exec:venus_surface', 'p', 'давление атмосферы', 9200000, 1, 'Па', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Venus'),
  ('exec:venus_surface', 'T', 'средняя температура поверхности', 735, 1, 'К', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Venus'),
  ('exec:earth_surface', 'g', 'ускорение свободного падения', 981, 100, 'м/с²', 'world:dynamics/dyn1/10 — справочник физических величин'),
  ('exec:earth_surface', 'rho', 'плотность атмосферы', 1225, 1000, 'кг/м³', 'world:dynamics/dyn1/10 — справочник физических величин'),
  ('exec:earth_surface', 'p', 'давление атмосферы', 101325, 1, 'Па', 'world:dynamics/dyn1/10 — справочник физических величин'),
  ('exec:earth_surface', 'T', 'средняя температура поверхности', 288, 1, 'К', 'world:dynamics/dyn1/10 — справочник физических величин'),
  ('exec:mars_surface', 'g', 'ускорение свободного падения', 371, 100, 'м/с²', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Mars'),
  ('exec:mars_surface', 'rho', 'плотность атмосферы', 20, 1000, 'кг/м³', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Mars; справочник физических величин'),
  ('exec:mars_surface', 'p', 'давление атмосферы', 610, 1, 'Па', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Mars'),
  ('exec:mars_surface', 'T', 'средняя температура поверхности', 210, 1, 'К', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Mars'),
  ('exec:jupiter_cloud', 'g', 'ускорение свободного падения', 2479, 100, 'м/с²', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Jupiter'),
  ('exec:jupiter_cloud', 'rho', 'плотность атмосферы', 16, 100, 'кг/м³', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Jupiter; справочник физических величин'),
  ('exec:jupiter_cloud', 'p', 'давление атмосферы', 100000, 1, 'Па', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Jupiter'),
  ('exec:jupiter_cloud', 'T', 'температура облачного слоя', 165, 1, 'К', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Jupiter'),
  ('exec:titan_surface', 'g', 'ускорение свободного падения', 135, 100, 'м/с²', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Titan'),
  ('exec:titan_surface', 'rho', 'плотность атмосферы', 53, 10, 'кг/м³', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Titan; справочник физических величин'),
  ('exec:titan_surface', 'p', 'давление атмосферы', 146700, 1, 'Па', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Titan'),
  ('exec:titan_surface', 'T', 'средняя температура поверхности', 94, 1, 'К', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Titan'),
  ('exec:europa_surface', 'g', 'ускорение свободного падения', 1315, 1000, 'м/с²', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Europa'),
  ('exec:europa_surface', 'rho', 'плотность атмосферы', 0, 1, 'кг/м³', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Europa; справочник физических величин'),
  ('exec:europa_surface', 'p', 'давление атмосферы', 0, 1, 'Па', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Europa'),
  ('exec:europa_surface', 'T', 'средняя температура поверхности', 102, 1, 'К', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Europa'),
  ('exec:moon_surface', 'g', 'ускорение свободного падения', 162, 100, 'м/с²', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Moon'),
  ('exec:moon_surface', 'rho', 'плотность атмосферы', 0, 1, 'кг/м³', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Moon; справочник физических величин'),
  ('exec:moon_surface', 'p', 'давление атмосферы', 0, 1, 'Па', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Moon'),
  ('exec:moon_surface', 'T', 'средняя температура поверхности', 250, 1, 'К', 'world:dynamics/dyn1/10 — NASA Planetary Fact Sheet, Moon');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:air_drag', 'сопротивление атмосферы', 'F_drag = k_drag*rho*v^2', 'сила сопротивления движению зависит от плотности атмосферы и квадрата скорости; справочник физических величин', 'world:dynamics/dyn1/10');
REPLACE INTO rita_law_exec (law, env, applies, note_ru, source) VALUES
  ('law:gravity', 'exec:mercury_surface', 1, 'гравитация действует', 'world:dynamics/dyn1/10'), ('law:gravity', 'exec:venus_surface', 1, 'гравитация действует', 'world:dynamics/dyn1/10'),
  ('law:gravity', 'exec:earth_surface', 1, 'гравитация действует', 'world:dynamics/dyn1/10'), ('law:gravity', 'exec:mars_surface', 1, 'гравитация действует', 'world:dynamics/dyn1/10'),
  ('law:gravity', 'exec:jupiter_cloud', 1, 'гравитация действует на уровне облаков', 'world:dynamics/dyn1/10'), ('law:gravity', 'exec:titan_surface', 1, 'гравитация действует', 'world:dynamics/dyn1/10'),
  ('law:gravity', 'exec:europa_surface', 1, 'гравитация действует', 'world:dynamics/dyn1/10'), ('law:gravity', 'exec:moon_surface', 1, 'гравитация действует', 'world:dynamics/dyn1/10'),
  ('law:air_drag', 'exec:mercury_surface', 0, 'атмосферы практически нет', 'world:dynamics/dyn1/10'), ('law:air_drag', 'exec:venus_surface', 1, 'плотная атмосфера', 'world:dynamics/dyn1/10'),
  ('law:air_drag', 'exec:earth_surface', 1, 'есть атмосфера', 'world:dynamics/dyn1/10'), ('law:air_drag', 'exec:mars_surface', 1, 'разреженная атмосфера всё же создаёт сопротивление', 'world:dynamics/dyn1/10'),
  ('law:air_drag', 'exec:jupiter_cloud', 1, 'есть атмосфера', 'world:dynamics/dyn1/10'), ('law:air_drag', 'exec:titan_surface', 1, 'плотная атмосфера', 'world:dynamics/dyn1/10'),
  ('law:air_drag', 'exec:europa_surface', 0, 'атмосферы практически нет', 'world:dynamics/dyn1/10'), ('law:air_drag', 'exec:moon_surface', 0, 'атмосферы практически нет', 'world:dynamics/dyn1/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:surface_fall', 'падение в среде', 'motion', 'тело падает под действием тяжести; сопротивление атмосферы учитывается только в средах, где действует соответствующий закон', 'world:dynamics/dyn1/10');
REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:surface_fall', 'object', 'obj:thing', 'падающее тело');
REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:surface_fall', 1, 'object.v', 'object.v + (exec.g - object.k_drag * exec.rho * object.v ^ 2 / object.m) * dt', 'м/с', 'второй закон Ньютона; сопротивление атмосферы задаётся коэффициентом k_drag'),
  ('proc:surface_fall', 2, 'object.h', 'object.h - object.v * dt', 'м', 'высота уменьшается на пройденный путь');
REPLACE INTO rita_process_trigger (process, n, cond, role, state, next, stop, say_ru) VALUES
  ('proc:surface_fall', 1, 'object.h <= 0', 'object', 'упало', '', 1, 'тело достигает поверхности со скоростью {object.v} м/с');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:surface_fall', 'is_a', 'proc:a_motion', 'положение тела меняется во времени', 'world:dynamics/dyn1/10'),
  ('proc:surface_fall', 'concept', 'obj:motion', 'падение — частный случай движения', 'world:dynamics/dyn1/10'),
  ('proc:surface_fall', 'law', 'law:gravity', 'ускорение задаётся гравитацией среды', 'world:dynamics/dyn1/10'),
  ('proc:surface_fall', 'law', 'law:air_drag', 'сопротивление зависит от применимости закона в среде', 'world:dynamics/dyn1/10');
REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:surface_fall', 'proc:a_motion', 'object.x', 'object.h', 'world:dynamics/dyn1/10');
REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:thing', 'в покое', 'падает', 'proc:surface_fall', 'тело находится выше поверхности и действует гравитация', 'self.h > 0 and exec.g > 0', 0, 'world:dynamics/dyn1/10');

-- Отчёт dyn1: записаны восемь сред, их g, rho, p и T, применимость гравитации и сопротивления атмосферы,
-- а также процесс падения с родом, понятием, законами, отображением величин и переходом состояния.
-- Сцена на Земле: тело ускоряется при g = 9,81 м/с², сопротивление действует при rho = 1,225 кг/м³.
-- Сцена на Луне: тело ускоряется при g = 1,62 м/с², сопротивление атмосферы не действует (rho = 0).
-- Не записаны mu_air и c_sound: для этой темы они не нужны процессу падения, а единое подтверждённое значение
-- для всех восьми уровней в использованных источниках не установлено.
