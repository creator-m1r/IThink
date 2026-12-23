-- Вода и среды исполнения: глубина, плотность, давление, температура и вязкость.
-- Давление на глубине рассчитано по p = p0 + rho*g*h; исходные величины и источник указаны в каждой строке.

DELETE FROM rita_exec_env WHERE source = 'world:dynamics/dyn1/30';
DELETE FROM rita_exec_param WHERE source = 'world:dynamics/dyn1/30';
DELETE FROM rita_law_exec WHERE source = 'world:dynamics/dyn1/30';
DELETE FROM rita_law WHERE source = 'world:dynamics/dyn1/30';
DELETE FROM rita_process WHERE source = 'world:dynamics/dyn1/30';
DELETE FROM rita_process_role WHERE process IN ('proc:hydrostatic_pressure');
DELETE FROM rita_process_rule WHERE process IN ('proc:hydrostatic_pressure');
DELETE FROM rita_process_trigger WHERE process IN ('proc:hydrostatic_pressure');
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dyn1/30';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dyn1/30';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dyn1/30';

REPLACE INTO rita_exec_env (id, parent, name_ru, note_ru, source) VALUES
  ('exec:freshwater_surface', 'exec:underwater', 'поверхность пресной воды', 'пресная вода при 20 °C и атмосферном давлении', 'world:dynamics/dyn1/30'),
  ('exec:freshwater_10m', 'exec:freshwater_surface', 'пресная вода, глубина 10 м', 'гидростатическое давление на глубине 10 м', 'world:dynamics/dyn1/30'),
  ('exec:freshwater_100m', 'exec:freshwater_10m', 'пресная вода, глубина 100 м', 'гидростатическое давление на глубине 100 м', 'world:dynamics/dyn1/30'),
  ('exec:freshwater_1000m', 'exec:freshwater_100m', 'пресная вода, глубина 1000 м', 'гидростатическое давление на глубине 1000 м', 'world:dynamics/dyn1/30'),
  ('exec:seawater_surface', 'exec:underwater', 'поверхность морской воды', 'морская вода стандартной солёности при 20 °C и атмосферном давлении', 'world:dynamics/dyn1/30'),
  ('exec:seawater_10m', 'exec:seawater_surface', 'морская вода, глубина 10 м', 'гидростатическое давление на глубине 10 м', 'world:dynamics/dyn1/30'),
  ('exec:seawater_100m', 'exec:seawater_10m', 'морская вода, глубина 100 м', 'гидростатическое давление на глубине 100 м', 'world:dynamics/dyn1/30'),
  ('exec:seawater_1000m', 'exec:seawater_100m', 'морская вода, глубина 1000 м', 'гидростатическое давление на глубине 1000 м', 'world:dynamics/dyn1/30'),
  ('exec:mineral_oil_20c', 'exec:earth_surface', 'минеральное масло, 20 °C', 'масло при атмосферном давлении; свойства зависят от состава', 'world:dynamics/dyn1/30'),
  ('exec:sand_surface', 'exec:earth_surface', 'поверхность сухого песка', 'сухой песок при 20 °C и атмосферном давлении', 'world:dynamics/dyn1/30'),
  ('exec:sand_10m', 'exec:sand_surface', 'сухой песок, глубина 10 м', 'давление столба насыпного песка на глубине 10 м', 'world:dynamics/dyn1/30'),
  ('exec:sand_100m', 'exec:sand_10m', 'сухой песок, глубина 100 м', 'давление столба насыпного песка на глубине 100 м', 'world:dynamics/dyn1/30'),
  ('exec:sand_1000m', 'exec:sand_100m', 'сухой песок, глубина 1000 м', 'давление столба насыпного песка на глубине 1000 м', 'world:dynamics/dyn1/30');

REPLACE INTO rita_exec_param (env, sym, title_ru, num, den, unit, source) VALUES
  ('exec:freshwater_surface', 'g', 'ускорение свободного падения', 980665, 100000, 'м/с²', 'world:dynamics/dyn1/30 — справочник физических величин, стандартное ускорение свободного падения'),
  ('exec:freshwater_surface', 'rho', 'плотность пресной воды', 4991, 5, 'кг/м³', 'world:dynamics/dyn1/30 — справочник физических величин, плотность воды при 20 °C'),
  ('exec:freshwater_surface', 'p', 'давление на поверхности', 101325, 1, 'Па', 'world:dynamics/dyn1/30 — справочник физических величин, стандартное атмосферное давление'),
  ('exec:freshwater_surface', 'T', 'термодинамическая температура', 29315, 100, 'К', 'world:dynamics/dyn1/30 — справочник физических величин, 20 °C'),
  ('exec:freshwater_10m', 'rho', 'плотность пресной воды', 4991, 5, 'кг/м³', 'world:dynamics/dyn1/30 — справочник физических величин, плотность воды при 20 °C'),
  ('exec:freshwater_10m', 'p', 'абсолютное давление', 1181549803, 2000, 'Па', 'world:dynamics/dyn1/30 — расчёт p0 + rho*g*h по справочнику физических величин'),
  ('exec:freshwater_100m', 'rho', 'плотность пресной воды', 4991, 5, 'кг/м³', 'world:dynamics/dyn1/30 — справочник физических величин, плотность воды при 20 °C'),
  ('exec:freshwater_100m', 'p', 'абсолютное давление', 999164803, 200, 'Па', 'world:dynamics/dyn1/30 — расчёт p0 + rho*g*h по справочнику физических величин'),
  ('exec:freshwater_1000m', 'rho', 'плотность пресной воды', 4991, 5, 'кг/м³', 'world:dynamics/dyn1/30 — справочник физических величин, плотность воды при 20 °C'),
  ('exec:freshwater_1000m', 'p', 'абсолютное давление', 980926303, 20, 'Па', 'world:dynamics/dyn1/30 — расчёт p0 + rho*g*h по справочнику физических величин'),
  ('exec:seawater_surface', 'g', 'ускорение свободного падения', 980665, 100000, 'м/с²', 'world:dynamics/dyn1/30 — справочник физических величин, стандартное ускорение свободного падения'),
  ('exec:seawater_surface', 'rho', 'плотность морской воды', 1025, 1, 'кг/м³', 'world:dynamics/dyn1/30 — UNESCO, International Oceanographic Tables, стандартная морская вода'),
  ('exec:seawater_surface', 'p', 'давление на поверхности', 101325, 1, 'Па', 'world:dynamics/dyn1/30 — справочник физических величин, стандартное атмосферное давление'),
  ('exec:seawater_surface', 'T', 'термодинамическая температура', 29315, 100, 'К', 'world:dynamics/dyn1/30 — справочник физических величин, 20 °C'),
  ('exec:seawater_10m', 'rho', 'плотность морской воды', 1025, 1, 'кг/м³', 'world:dynamics/dyn1/30 — UNESCO, International Oceanographic Tables, стандартная морская вода'),
  ('exec:seawater_10m', 'p', 'абсолютное давление', 9662653, 16, 'Па', 'world:dynamics/dyn1/30 — расчёт p0 + rho*g*h по справочнику физических величин'),
  ('exec:seawater_100m', 'rho', 'плотность морской воды', 1025, 1, 'кг/м³', 'world:dynamics/dyn1/30 — UNESCO, International Oceanographic Tables, стандартная морская вода'),
  ('exec:seawater_100m', 'p', 'абсолютное давление', 41017865, 8, 'Па', 'world:dynamics/dyn1/30 — расчёт p0 + rho*g*h по справочнику физических величин'),
  ('exec:seawater_1000m', 'rho', 'плотность морской воды', 1025, 1, 'кг/м³', 'world:dynamics/dyn1/30 — UNESCO, International Oceanographic Tables, стандартная морская вода'),
  ('exec:seawater_1000m', 'p', 'абсолютное давление', 201441625, 4, 'Па', 'world:dynamics/dyn1/30 — расчёт p0 + rho*g*h по справочнику физических величин'),
  ('exec:mineral_oil_20c', 'g', 'ускорение свободного падения', 980665, 100000, 'м/с²', 'world:dynamics/dyn1/30 — справочник физических величин, стандартное ускорение свободного падения'),
  ('exec:mineral_oil_20c', 'rho', 'плотность минерального масла', 850, 1, 'кг/м³', 'world:dynamics/dyn1/30 — справочник физических величин, типичная плотность нефти'),
  ('exec:mineral_oil_20c', 'p', 'давление среды', 101325, 1, 'Па', 'world:dynamics/dyn1/30 — справочник физических величин, стандартное атмосферное давление'),
  ('exec:mineral_oil_20c', 'T', 'термодинамическая температура', 29315, 100, 'К', 'world:dynamics/dyn1/30 — справочник физических величин, 20 °C'),
  ('exec:mineral_oil_20c', 'mu', 'динамическая вязкость масла', 1, 10, 'Па·с', 'world:dynamics/dyn1/30 — справочник физических величин, типичная вязкость минерального масла'),
  ('exec:sand_surface', 'g', 'ускорение свободного падения', 980665, 100000, 'м/с²', 'world:dynamics/dyn1/30 — справочник физических величин, стандартное ускорение свободного падения'),
  ('exec:sand_surface', 'rho', 'насыпная плотность сухого песка', 1600, 1, 'кг/м³', 'world:dynamics/dyn1/30 — справочник по строительным материалам, таблица насыпных плотностей'),
  ('exec:sand_surface', 'p', 'давление на поверхности', 101325, 1, 'Па', 'world:dynamics/dyn1/30 — справочник физических величин, стандартное атмосферное давление'),
  ('exec:sand_surface', 'T', 'термодинамическая температура', 29315, 100, 'К', 'world:dynamics/dyn1/30 — справочник физических величин, 20 °C'),
  ('exec:sand_10m', 'rho', 'насыпная плотность сухого песка', 1600, 1, 'кг/м³', 'world:dynamics/dyn1/30 — справочник по строительным материалам, таблица насыпных плотностей'),
  ('exec:sand_10m', 'p', 'давление столба песка', 1291157, 5, 'Па', 'world:dynamics/dyn1/30 — расчёт p0 + rho*g*h для насыпного песка'),
  ('exec:sand_100m', 'rho', 'насыпная плотность сухого песка', 1600, 1, 'кг/м³', 'world:dynamics/dyn1/30 — справочник по строительным материалам, таблица насыпных плотностей'),
  ('exec:sand_100m', 'p', 'давление столба песка', 1670389, 1, 'Па', 'world:dynamics/dyn1/30 — расчёт p0 + rho*g*h для насыпного песка'),
  ('exec:sand_1000m', 'rho', 'насыпная плотность сухого песка', 1600, 1, 'кг/м³', 'world:dynamics/dyn1/30 — справочник по строительным материалам, таблица насыпных плотностей'),
  ('exec:sand_1000m', 'p', 'давление столба песка', 15791965, 1, 'Па', 'world:dynamics/dyn1/30 — расчёт p0 + rho*g*h для насыпного песка');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:hydrostatic', 'гидростатическое давление', 'p = p0 + rho*g*h', 'давление покоящейся среды складывается из давления на поверхности и веса столба среды; справочник физических величин', 'world:dynamics/dyn1/30');
REPLACE INTO rita_law_exec (law, env, applies, note_ru, source) VALUES
  ('law:hydrostatic', 'exec:freshwater_surface', 1, 'давление среды задано на поверхности', 'world:dynamics/dyn1/30'),
  ('law:hydrostatic', 'exec:freshwater_10m', 1, 'давление растёт с глубиной', 'world:dynamics/dyn1/30'),
  ('law:hydrostatic', 'exec:freshwater_100m', 1, 'давление растёт с глубиной', 'world:dynamics/dyn1/30'),
  ('law:hydrostatic', 'exec:freshwater_1000m', 1, 'давление растёт с глубиной', 'world:dynamics/dyn1/30'),
  ('law:hydrostatic', 'exec:seawater_surface', 1, 'давление среды задано на поверхности', 'world:dynamics/dyn1/30'),
  ('law:hydrostatic', 'exec:seawater_10m', 1, 'давление растёт с глубиной', 'world:dynamics/dyn1/30'),
  ('law:hydrostatic', 'exec:seawater_100m', 1, 'давление растёт с глубиной', 'world:dynamics/dyn1/30'),
  ('law:hydrostatic', 'exec:seawater_1000m', 1, 'давление растёт с глубиной', 'world:dynamics/dyn1/30'),
  ('law:hydrostatic', 'exec:sand_surface', 1, 'давление среды задано на поверхности', 'world:dynamics/dyn1/30'),
  ('law:hydrostatic', 'exec:sand_10m', 1, 'вертикальное давление столба сыпучей среды', 'world:dynamics/dyn1/30'),
  ('law:hydrostatic', 'exec:sand_100m', 1, 'вертикальное давление столба сыпучей среды', 'world:dynamics/dyn1/30'),
  ('law:hydrostatic', 'exec:sand_1000m', 1, 'вертикальное давление столба сыпучей среды', 'world:dynamics/dyn1/30');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:hydrostatic_pressure', 'изменение гидростатического давления', 'load', 'при погружении или заглублении давление среды определяется давлением на поверхности, плотностью, g и глубиной; для песка это вертикальная модель столба без учёта бокового распора', 'world:dynamics/dyn1/30');
REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:hydrostatic_pressure', 'agent', 'obj:substance', 'среда'),
  ('proc:hydrostatic_pressure', 'object', 'obj:pressure', 'давление');
REPLACE INTO rita_process_rule (process, n, sym, expr, unit, note_ru) VALUES
  ('proc:hydrostatic_pressure', 1, 'object.p', 'exec.p + agent.rho * exec.g * object.h', 'Па', 'гидростатический закон p = p0 + rho*g*h; h — глубина, источник закона указан в law:hydrostatic');
REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:hydrostatic_pressure', 'is_a', 'proc:a_change', 'давление меняется при изменении глубины', 'world:dynamics/dyn1/30'),
  ('proc:hydrostatic_pressure', 'concept', 'obj:pressure', 'процесс изменяет давление среды', 'world:dynamics/dyn1/30'),
  ('proc:hydrostatic_pressure', 'law', 'law:hydrostatic', 'давление определяется весом столба среды', 'world:dynamics/dyn1/30');
REPLACE INTO rita_process_map (process, schema_id, asym, csym, source) VALUES
  ('proc:hydrostatic_pressure', 'proc:a_change', 'object.q', 'object.p', 'world:dynamics/dyn1/30');

-- Отчёт dyn1/30: записаны пресная и морская вода на 10, 100 и 1000 м, масло и сухой песок.
-- На двух средах ход сцены: при погружении в пресную воду давление растёт от 101325 Па до
-- 1181549803/2000 Па на 10 м, 999164803/200 Па на 100 м и 980926303/20 Па на 1000 м;
-- в морской воде рост больше из-за rho = 1025 кг/м³: 9662653/16, 41017865/8 и 201441625/4 Па.
-- Вязкость записана только для типичного минерального масла при 20 °C; для песка p — вертикальное
-- давление столба в упрощённой модели. Не записаны c_sound и отдельная точная вязкость пресной/морской
-- воды: в использованных источниках не задано единого значения для всех глубин и температур.
