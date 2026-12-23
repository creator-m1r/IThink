-- Простые 3D-модели Риты (D-489m, Rita/ai-engineer/39 §4): предмет — набор простых тел, описанный данными.
-- Единицы — метры, ось Y вверх, земля — y = 0. Учитель (Квен) улучшает предметы, правя ЭТИ данные, а не готовые модели.
--   rita_shape_param — размеры предмета по умолчанию (переменные выражений частей);
--   rita_shape_part  — части: prim box|cylinder|cone|pyramid|sphere (pyramid — четырёхгранная); x,y,z — центр; sx,sy,sz — полные размеры (у cylinder,
--                      cone, sphere sx = sz = диаметр); rx,ry,rz — поворот в градусах; repeat_n — сколько раз повторить
--                      часть (в выражениях номер повтора i = 0…repeat_n−1); выражения — RitaExpression (+ − * / ^,
--                      min max round floor ceil abs sqrt sin cos; переменные — параметры, i, pi);
--   rita_shape_norm  — нормы настоящего предмета для мерила: what = height|width|depth|<параметр>, lo…hi.
CREATE TABLE IF NOT EXISTS rita_shape_param (concept VARCHAR(60) NOT NULL, param VARCHAR(30) NOT NULL, value REAL NOT NULL, note_ru TEXT, PRIMARY KEY(concept, param));
CREATE TABLE IF NOT EXISTS rita_shape_part (concept VARCHAR(60) NOT NULL, n INTEGER NOT NULL, part VARCHAR(30) NOT NULL, prim VARCHAR(12) NOT NULL,
  x TEXT, y TEXT, z TEXT, sx TEXT, sy TEXT, sz TEXT, color VARCHAR(9), rx TEXT, ry TEXT, rz TEXT, repeat_n TEXT, note_ru TEXT, PRIMARY KEY(concept, n));
CREATE TABLE IF NOT EXISTS rita_shape_norm (concept VARCHAR(60) NOT NULL, what VARCHAR(30) NOT NULL, lo REAL NOT NULL, hi REAL NOT NULL, note_ru TEXT, PRIMARY KEY(concept, what));

REPLACE INTO rita_shape_param (concept, param, value, note_ru) VALUES
  ('obj:stairs', 'steps', 10, 'число ступеней'), ('obj:stairs', 'step_h', 0.17, 'высота ступени'),
  ('obj:stairs', 'step_d', 0.28, 'глубина ступени'), ('obj:stairs', 'width', 1.0, 'ширина марша'),
  ('obj:tree', 'trunk_h', 2.5, 'высота ствола до кроны'), ('obj:tree', 'trunk_r', 0.18, 'радиус ствола'), ('obj:tree', 'crown_r', 1.6, 'радиус кроны'),
  ('obj:house', 'w', 8, 'ширина'), ('obj:house', 'd', 6, 'глубина'), ('obj:house', 'wall_h', 3, 'высота стен'), ('obj:house', 'roof_h', 2.5, 'высота крыши');

REPLACE INTO rita_shape_part (concept, n, part, prim, x, y, z, sx, sy, sz, color, rx, ry, rz, repeat_n, note_ru) VALUES
  ('obj:stairs', 1, 'step', 'box', '0', 'step_h*i + step_h/2', 'step_d*i + step_d/2', 'width', 'step_h', 'step_d', '#9a9a9a', '', '', '', 'steps', 'ступень'),
  ('obj:tree', 1, 'trunk', 'cylinder', '0', 'trunk_h/2', '0', 'trunk_r*2', 'trunk_h', 'trunk_r*2', '#6b4a2b', '', '', '', '', 'ствол'),
  ('obj:tree', 2, 'crown', 'sphere', '0', 'trunk_h + crown_r*0.8', '0', 'crown_r*2', 'crown_r*2', 'crown_r*2', '#2f7d32', '', '', '', '', 'крона'),
  ('obj:house', 1, 'walls', 'box', '0', 'wall_h/2', '0', 'w', 'wall_h', 'd', '#d8cfc0', '', '', '', '', 'стены'),
  ('obj:house', 2, 'roof', 'pyramid', '0', 'wall_h + roof_h/2', '0', 'w*1.2', 'roof_h', 'd*1.2', '#8b2e1f', '', '', '', '', 'крыша'),
  ('obj:house', 3, 'door', 'box', '0', '1.05', 'd/2 + 0.03', '1.0', '2.1', '0.06', '#5a3b22', '', '', '', '', 'дверь');

REPLACE INTO rita_shape_norm (concept, what, lo, hi, note_ru) VALUES
  ('obj:stairs', 'height', 0.5, 6, 'высота марша'), ('obj:stairs', 'step_h', 0.15, 0.19, 'удобная ступень'), ('obj:stairs', 'step_d', 0.25, 0.32, 'проступь'), ('obj:stairs', 'width', 0.8, 2.0, 'ширина марша'),
  ('obj:tree', 'height', 3, 25, 'высота дерева'), ('obj:tree', 'trunk_r', 0.05, 1.0, 'радиус ствола'),
  ('obj:house', 'height', 3, 12, 'высота одноэтажного-трёхэтажного дома'), ('obj:house', 'width', 4, 20, 'ширина дома');

-- Слова мерила (проблемы и оси) — данные plan.shape.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('plan.shape', 1, 1, 'ground', 'модель не стоит на земле: нижняя точка на высоте', 'ось земля'),
  ('plan.shape', 1, 2, 'floating', 'часть висит в воздухе', 'ось висящие части'),
  ('plan.shape', 1, 3, 'overlap', 'части сильно входят друг в друга', 'ось пронизывание'),
  ('plan.shape', 1, 4, 'norms', 'вне нормы настоящего предмета', 'ось нормы'),
  ('plan.shape', 1, 5, 'parts', 'часть нулевого или отрицательного размера', 'ось части'),
  ('plan.shape', 1, 6, 'unknown', 'Рита ещё не умеет проектировать этот предмет: нет частей в rita_shape_part для', 'нет знания'),
  ('plan.shape', 1, 7, 'notfound', 'нет понятия с таким названием', 'нет понятия'),
  ('plan.shape', 1, 8, 'score', 'счёт мерила', 'итог'),
  ('plan.shape', 1, 9, 'saved', 'модель записана', 'файл');
