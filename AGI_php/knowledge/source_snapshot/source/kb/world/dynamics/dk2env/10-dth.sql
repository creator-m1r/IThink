-- Океан и недра Земли: среды исполнения по глубине и применимость законов.
-- Источники: NOAA World Ocean Atlas 2018 (представительные профили температуры океана),
-- UNESCO International Oceanographic Tables; USGS, «The Interior of the Earth»;
-- PREM (Dziewonski and Anderson, 1981). Значения глубинных слоёв округлены как
-- представительные для слоя, а не как локальный профиль конкретной точки.

DELETE FROM rita_exec_env WHERE source = 'world:dynamics/dk2env/10';
DELETE FROM rita_exec_param WHERE source = 'world:dynamics/dk2env/10';
DELETE FROM rita_law_exec WHERE source = 'world:dynamics/dk2env/10';
DELETE FROM rita_law WHERE source = 'world:dynamics/dk2env/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2env/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2env/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2env/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2env/10';
DELETE FROM rita_measure WHERE source = 'world:dynamics/dk2env/10';

-- Поверхность и глубины океана. Отдельная цепочка нужна, чтобы температура
-- каждого требуемого уровня была собственной величиной этой темы; существующие
-- exec:seawater_* принадлежат владельцу dyn1/30 и не переопределяются.
REPLACE INTO rita_exec_env (id, parent, name_ru, note_ru, source) VALUES
  ('exec:ocean_0m', 'exec:underwater', 'океан, глубина 0 м', 'поверхность морской воды', 'world:dynamics/dk2env/10'),
  ('exec:ocean_200m', 'exec:ocean_0m', 'океан, глубина 200 м', 'представительный профиль открытого океана', 'world:dynamics/dk2env/10'),
  ('exec:ocean_1000m', 'exec:ocean_200m', 'океан, глубина 1000 м', 'глубоководный слой открытого океана', 'world:dynamics/dk2env/10'),
  ('exec:ocean_4000m', 'exec:ocean_1000m', 'океан, глубина 4000 м', 'глубоководный слой открытого океана', 'world:dynamics/dk2env/10'),
  ('exec:ocean_11000m', 'exec:ocean_4000m', 'океан, глубина 11000 м', 'глубоководный слой Марианской впадины', 'world:dynamics/dk2env/10'),
  ('exec:earth_crust', 'exec:earth', 'земная кора', 'представительные условия у основания континентальной коры', 'world:dynamics/dk2env/10'),
  ('exec:earth_mantle', 'exec:earth_crust', 'мантия Земли', 'представительные условия нижней мантии', 'world:dynamics/dk2env/10'),
  ('exec:earth_core', 'exec:earth_mantle', 'ядро Земли', 'представительные условия внутреннего ядра', 'world:dynamics/dk2env/10');

REPLACE INTO rita_exec_param (env, sym, title_ru, num, den, unit, source) VALUES
  ('exec:ocean_0m', 'rho', 'плотность морской воды', 1025, 1, 'кг/м³', 'world:dynamics/dk2env/10 — UNESCO International Oceanographic Tables, стандартная морская вода'),
  ('exec:ocean_0m', 'p', 'абсолютное давление', 101325, 1, 'Па', 'world:dynamics/dk2env/10 — стандартное атмосферное давление на поверхности океана'),
  ('exec:ocean_0m', 'T', 'представительная температура морской воды', 29315, 100, 'К', 'world:dynamics/dk2env/10 — NOAA World Ocean Atlas 2018, профиль температуры океана, округлённое представительное значение'),
  ('exec:ocean_200m', 'rho', 'плотность морской воды', 1025, 1, 'кг/м³', 'world:dynamics/dk2env/10 — UNESCO International Oceanographic Tables, стандартная морская вода'),
  ('exec:ocean_200m', 'p', 'абсолютное давление', 8446753, 4, 'Па', 'world:dynamics/dk2env/10 — расчёт p0 + rho*g*h по UNESCO International Oceanographic Tables и стандартному g'),
  ('exec:ocean_200m', 'T', 'представительная температура морской воды', 28815, 100, 'К', 'world:dynamics/dk2env/10 — NOAA World Ocean Atlas 2018, профиль температуры океана, округлённое представительное значение'),
  ('exec:ocean_1000m', 'rho', 'плотность морской воды', 1025, 1, 'кг/м³', 'world:dynamics/dk2env/10 — UNESCO International Oceanographic Tables, стандартная морская вода'),
  ('exec:ocean_1000m', 'p', 'абсолютное давление', 201441625, 4, 'Па', 'world:dynamics/dk2env/10 — расчёт p0 + rho*g*h по UNESCO International Oceanographic Tables и стандартному g'),
  ('exec:ocean_1000m', 'T', 'представительная температура морской воды', 27715, 100, 'К', 'world:dynamics/dk2env/10 — NOAA World Ocean Atlas 2018, профиль температуры океана, округлённое представительное значение'),
  ('exec:ocean_4000m', 'rho', 'плотность морской воды', 1025, 1, 'кг/м³', 'world:dynamics/dk2env/10 — UNESCO International Oceanographic Tables, стандартная морская вода'),
  ('exec:ocean_4000m', 'p', 'абсолютное давление', 40207265, 1, 'Па', 'world:dynamics/dk2env/10 — расчёт p0 + rho*g*h по UNESCO International Oceanographic Tables и стандартному g'),
  ('exec:ocean_4000m', 'T', 'представительная температура морской воды', 27515, 100, 'К', 'world:dynamics/dk2env/10 — NOAA World Ocean Atlas 2018, профиль температуры океана, округлённое представительное значение'),
  ('exec:ocean_11000m', 'rho', 'плотность морской воды', 1025, 1, 'кг/м³', 'world:dynamics/dk2env/10 — UNESCO International Oceanographic Tables, стандартная морская вода'),
  ('exec:ocean_11000m', 'p', 'абсолютное давление', 442685215, 4, 'Па', 'world:dynamics/dk2env/10 — расчёт p0 + rho*g*h по UNESCO International Oceanographic Tables и стандартному g'),
  ('exec:ocean_11000m', 'T', 'представительная температура морской воды', 27415, 100, 'К', 'world:dynamics/dk2env/10 — NOAA World Ocean Atlas 2018, профиль температуры океана, округлённое представительное значение'),
  ('exec:earth_crust', 'p', 'представительное давление', 1000000000, 1, 'Па', 'world:dynamics/dk2env/10 — USGS, The Interior of the Earth; представительное значение у основания коры'),
  ('exec:earth_crust', 'T', 'представительная температура', 1200, 1, 'К', 'world:dynamics/dk2env/10 — USGS, The Interior of the Earth; представительное значение у основания коры'),
  ('exec:earth_mantle', 'p', 'представительное давление', 140000000000, 1, 'Па', 'world:dynamics/dk2env/10 — PREM, Dziewonski and Anderson, 1981; представительное значение нижней мантии'),
  ('exec:earth_mantle', 'T', 'представительная температура', 4000, 1, 'К', 'world:dynamics/dk2env/10 — USGS, The Interior of the Earth; представительное значение нижней мантии'),
  ('exec:earth_core', 'p', 'представительное давление', 360000000000, 1, 'Па', 'world:dynamics/dk2env/10 — PREM, Dziewonski and Anderson, 1981; представительное значение ядра'),
  ('exec:earth_core', 'T', 'представительная температура', 5700, 1, 'К', 'world:dynamics/dk2env/10 — USGS, The Interior of the Earth; оценка температуры ядра по геофизическим моделям');

-- Гидростатический закон наследуется от dyn1/30; кипение меняет порог с давлением.
-- В глубинных средах горение без поставленного окислителя не поддерживается.
REPLACE INTO rita_law_exec (law, env, applies, note_ru, source) VALUES
  ('law:hydrostatic', 'exec:ocean_0m', 1, 'давление среды задано на поверхности', 'world:dynamics/dk2env/10'),
  ('law:hydrostatic', 'exec:ocean_200m', 1, 'давление растёт с глубиной', 'world:dynamics/dk2env/10'),
  ('law:hydrostatic', 'exec:ocean_1000m', 1, 'давление растёт с глубиной', 'world:dynamics/dk2env/10'),
  ('law:hydrostatic', 'exec:ocean_4000m', 1, 'давление растёт с глубиной', 'world:dynamics/dk2env/10'),
  ('law:hydrostatic', 'exec:ocean_11000m', 1, 'давление растёт с глубиной', 'world:dynamics/dk2env/10'),
  ('law:hydrostatic', 'exec:earth_crust', 1, 'давление определяется толщей пород в модели слоя', 'world:dynamics/dk2env/10'),
  ('law:hydrostatic', 'exec:earth_mantle', 1, 'давление определяется толщей вещества Земли', 'world:dynamics/dk2env/10'),
  ('law:hydrostatic', 'exec:earth_core', 1, 'давление определяется внутренним строением Земли', 'world:dynamics/dk2env/10'),
  ('law:boiling_pressure', 'exec:ocean_0m', 1, 'порог определяется давлением на поверхности', 'world:dynamics/dk2env/10'),
  ('law:boiling_pressure', 'exec:ocean_200m', 1, 'повышенное давление повышает температуру кипения', 'world:dynamics/dk2env/10'),
  ('law:boiling_pressure', 'exec:ocean_1000m', 1, 'высокое давление повышает температуру кипения', 'world:dynamics/dk2env/10'),
  ('law:boiling_pressure', 'exec:ocean_4000m', 1, 'высокое давление меняет порог кипения', 'world:dynamics/dk2env/10'),
  ('law:boiling_pressure', 'exec:ocean_11000m', 1, 'очень высокое давление меняет порог кипения', 'world:dynamics/dk2env/10'),
  ('law:boiling_pressure', 'exec:earth_crust', 1, 'давление среды влияет на порог фазового перехода', 'world:dynamics/dk2env/10'),
  ('law:boiling_pressure', 'exec:earth_mantle', 1, 'при высоком давлении кипение не описывается нормальной температурой кипения', 'world:dynamics/dk2env/10'),
  ('law:boiling_pressure', 'exec:earth_core', 1, 'при экстремальном давлении обычная модель кипения недостаточна', 'world:dynamics/dk2env/10'),
  ('law:combustion', 'exec:earth_crust', 0, 'в среде слоя кислород не задан; без окислителя горение не идёт', 'world:dynamics/dk2env/10'),
  ('law:combustion', 'exec:earth_mantle', 0, 'в среде слоя кислород не задан; без окислителя горение не идёт', 'world:dynamics/dk2env/10'),
  ('law:combustion', 'exec:earth_core', 0, 'в среде слоя кислород не задан; без окислителя горение не идёт', 'world:dynamics/dk2env/10');

-- Сцены используют процессы, владельцы которых находятся в dyn1/dyn2/dch/dth:
-- php Rita/tools/dynamics.php --process=proc:boiling --env=exec:ocean_200m --roles=agent:obj:heat,object:obj:liquid,medium:obj:substance --set=object.T:100,object.T_boil:101,object.rate:1,object.m:1,object.L_vap:2260000
-- php Rita/tools/dynamics.php --process=proc:boiling --env=exec:earth_mantle --roles=agent:obj:heat,object:obj:liquid,medium:obj:substance --set=object.T:100,object.T_boil:101,object.rate:1,object.m:1,object.L_vap:2260000
-- proc:combustion в exec:earth_mantle должен завершиться состоянием «не горит», если oxidizer.O2 = 0.

-- Недостаёт численной зависимости T_boil(p) для морской воды и состава фаз в мантии;
-- поэтому конкретные температуры кипения не выдуманы и задаются сценой.
