-- Воображение Риты (Rita/docs/30-IMAGINATION.md, D-230m): на каждый образ реплики — каркас, на каждое действие —
-- движение каркаса, рядом — связи понятия в картине мира. Мозг решает, ЧТО представить (какой предмет, какой каркас по
-- роду, какие части каркаса — его части из графа, какое движение, с кем взаимодействие); руки на JavaScript решают, КАК
-- нарисовать (Rita/js/rita-imagine.mjs, каркасные линии главной страницы). Позже воображаемое сравнивается с увиденным:
-- зрение без обучения сверяет каркас образа со сценой кадра (26-VISION).

-- I1. Каркас понятия: строка у понятия или у его рода; понятие берёт каркас ближайшего рода (кошка → млекопитающее →
-- «четвероногое»). length/width/height — размер показа в мм, если у понятия нет rita_typical_size; place — где он в
-- сцене: ground — на земле, sky — в небе, далеко за сценой, water — в воде, air — в воздухе над землёй.
CREATE TABLE IF NOT EXISTS rita_wireframe (
  concept  VARCHAR(60) PRIMARY KEY,
  frame    VARCHAR(30) NOT NULL,
  length   INTEGER NOT NULL,
  width    INTEGER NOT NULL,
  height   INTEGER NOT NULL,
  place    VARCHAR(10) NOT NULL DEFAULT 'ground',
  note_ru  TEXT,
  source   VARCHAR(80) NOT NULL DEFAULT 'kb'
);

-- I2. Части каркаса: простые фигуры в долях габарита (x — длина, вперёд; y — высота, от земли 0…1; z — ширина).
-- prim: box (c — центр, s — размер), ell (эллипсоид), cyl (вертикальный цилиндр), cylx (вдоль длины), cone (вершиной
-- вверх), conex (вершиной вперёд), disc (колесо: диаметр sy, толщина sz), seg (отрезок от c на вектор s), tri (основание
-- sx вдоль длины, вершина в c + (0, sy, sz)), fin (из c раскрывается к c + (sx, ±sy/2, 0)), rays (лучи от радиуса sx до sy),
-- roof (двускатная крыша над прямоугольником sx × sz, высота sy), chain (гибкое тело из звеньев вдоль длины).
-- joint — роль в движении: leg_a / leg_b (шаг в противофазе), arm_a / arm_b, wing_l / wing_r (взмах), tail, fin, head,
-- wheel (вращение), rays (сияние), crown (качание), spin, wave (волна по звеньям), body (дыхание).
-- concept — часть картины мира, которой отвечает часть каркаса: если у предмета она есть (has_part), часть связана с
-- графом; если нет — часть формы, которой в картине мира пока нет (пробел знания, показывается блёкло).
CREATE TABLE IF NOT EXISTS rita_wireframe_part (
  frame    VARCHAR(30) NOT NULL,
  n        INTEGER NOT NULL,
  part     VARCHAR(40) NOT NULL,
  prim     VARCHAR(10) NOT NULL,
  cx REAL NOT NULL, cy REAL NOT NULL, cz REAL NOT NULL,
  sx REAL NOT NULL, sy REAL NOT NULL, sz REAL NOT NULL,
  joint    VARCHAR(12) NOT NULL DEFAULT '',
  concept  VARCHAR(60) NOT NULL DEFAULT '',
  PRIMARY KEY (frame, n)
);

-- I3. Движение по глаголу: какое движение каркаса представляет действие. target — по какой роли найти второго участника
-- (acc — дополнение, иначе предлог); with — какое движение, если участник есть («бежит за птицей» — погоня, «летит к
-- дому» — приближение, «сел на стол» — на него).
CREATE TABLE IF NOT EXISTS rita_motion (
  verb     VARCHAR(40) PRIMARY KEY,
  motion   VARCHAR(12) NOT NULL,
  target   VARCHAR(40) NOT NULL DEFAULT '',
  with_m   VARCHAR(12) NOT NULL DEFAULT '',
  note_ru  TEXT
);

DELETE FROM rita_wireframe WHERE source = 'kb';
REPLACE INTO rita_wireframe (concept, frame, length, width, height, place, note_ru) VALUES
  ('obj:animal', 'quadruped', 600, 300, 400, 'ground', 'животное вообще — четвероногое'),
  ('obj:mammal', 'quadruped', 600, 300, 400, 'ground', NULL),
  ('obj:reptile', 'quadruped', 500, 250, 150, 'ground', NULL),
  ('obj:bird', 'bird', 300, 250, 250, 'ground', NULL),
  ('obj:fish', 'fish', 400, 120, 200, 'water', NULL),
  ('obj:whale', 'fish', 12000, 3000, 3000, 'water', 'кит — млекопитающее, но форма — рыбья: каркас по форме тела'),
  ('obj:dolphin', 'fish', 2500, 600, 800, 'water', NULL),
  ('obj:snake', 'snake', 1200, 80, 80, 'ground', NULL),
  ('obj:insect', 'insect', 40, 30, 20, 'ground', NULL),
  ('obj:human', 'human', 500, 300, 1750, 'ground', NULL),
  ('obj:living', 'blob', 300, 300, 300, 'ground', 'живое без своей формы — капля'),
  ('obj:tree', 'tree', 3000, 3000, 6000, 'ground', NULL),
  ('obj:plant', 'flower', 300, 300, 500, 'ground', NULL),
  ('obj:flower', 'flower', 200, 200, 400, 'ground', NULL),
  ('obj:star', 'star', 3000, 3000, 3000, 'sky', 'звезда и солнце — шар с лучами в небе'),
  ('obj:celestial_body', 'sphere', 2000, 2000, 2000, 'sky', NULL),
  ('obj:cloud', 'cloud', 4000, 2000, 1500, 'sky', NULL),
  ('obj:mountain', 'mountain', 20000, 20000, 12000, 'ground', NULL),
  ('obj:table', 'table', 1200, 800, 750, 'ground', NULL),
  ('obj:stool', 'table', 350, 350, 450, 'ground', NULL),
  ('obj:chair', 'chair', 450, 450, 900, 'ground', NULL),
  ('obj:seat', 'chair', 450, 450, 900, 'ground', NULL),
  ('obj:furniture', 'box', 800, 500, 800, 'ground', NULL),
  ('obj:car', 'car', 4500, 1800, 1500, 'ground', NULL),
  ('obj:bus', 'car', 11000, 2500, 3000, 'ground', NULL),
  ('obj:vehicle', 'car', 4000, 1800, 1500, 'ground', 'транспорт вообще — машина на колёсах'),
  ('obj:bicycle', 'bicycle', 1700, 600, 1000, 'ground', NULL),
  ('obj:airplane', 'airplane', 30000, 30000, 8000, 'air', NULL),
  ('obj:rocket', 'rocket', 4000, 4000, 40000, 'ground', NULL),
  ('obj:spacecraft', 'rocket', 4000, 4000, 20000, 'ground', NULL),
  ('obj:ship', 'ship', 30000, 6000, 8000, 'water', NULL),
  ('obj:building', 'house', 10000, 8000, 6000, 'ground', NULL),
  ('obj:ball', 'ball', 220, 220, 220, 'ground', NULL),
  ('obj:fruit', 'ball', 80, 80, 80, 'ground', NULL),
  ('obj:artifact', 'box', 300, 300, 300, 'ground', 'изделие без своей формы — коробка');

DELETE FROM rita_wireframe_part;
REPLACE INTO rita_wireframe_part (frame, n, part, prim, cx, cy, cz, sx, sy, sz, joint, concept) VALUES
  -- четвероногое: голова вперёд (+x), лапы шагают по диагонали
  ('quadruped', 1, 'туловище', 'ell', -0.05, 0.55, 0, 0.8, 0.42, 0.8, 'body', ''),
  ('quadruped', 2, 'голова', 'ell', 0.34, 0.74, 0, 0.26, 0.36, 0.6, 'head', ''),
  ('quadruped', 3, 'глаз', 'ell', 0.43, 0.8, 0.15, 0.04, 0.06, 0.1, 'head', 'obj:eye'),
  ('quadruped', 4, 'глаз', 'ell', 0.43, 0.8, -0.15, 0.04, 0.06, 0.1, 'head', 'obj:eye'),
  ('quadruped', 5, 'лапа', 'box', 0.24, 0.21, 0.26, 0.08, 0.44, 0.14, 'leg_a', 'obj:paw'),
  ('quadruped', 6, 'лапа', 'box', 0.24, 0.21, -0.26, 0.08, 0.44, 0.14, 'leg_b', 'obj:paw'),
  ('quadruped', 7, 'лапа', 'box', -0.3, 0.21, 0.26, 0.08, 0.44, 0.14, 'leg_b', 'obj:paw'),
  ('quadruped', 8, 'лапа', 'box', -0.3, 0.21, -0.26, 0.08, 0.44, 0.14, 'leg_a', 'obj:paw'),
  ('quadruped', 9, 'хвост', 'seg', -0.38, 0.6, 0, -0.2, 0.28, 0, 'tail', ''),
  -- птица: крылья по бокам машут, ноги шагают
  ('bird', 1, 'туловище', 'ell', 0, 0.5, 0, 0.6, 0.4, 0.5, 'body', ''),
  ('bird', 2, 'голова', 'ell', 0.27, 0.72, 0, 0.24, 0.28, 0.4, 'head', ''),
  ('bird', 3, 'клюв', 'conex', 0.38, 0.74, 0, 0.14, 0.06, 0.06, 'head', ''),
  ('bird', 4, 'глаз', 'ell', 0.33, 0.77, 0.1, 0.03, 0.04, 0.05, 'head', 'obj:eye'),
  ('bird', 5, 'глаз', 'ell', 0.33, 0.77, -0.1, 0.03, 0.04, 0.05, 'head', 'obj:eye'),
  ('bird', 6, 'крыло', 'tri', 0, 0.62, 0.2, 0.45, 0.1, 1.0, 'wing_l', ''),
  ('bird', 7, 'крыло', 'tri', 0, 0.62, -0.2, 0.45, 0.1, -1.0, 'wing_r', ''),
  ('bird', 8, 'хвост', 'fin', -0.25, 0.5, 0, -0.25, 0.2, 0, 'tail', ''),
  ('bird', 9, 'нога', 'seg', 0.02, 0.32, 0.08, 0, -0.32, 0, 'leg_a', ''),
  ('bird', 10, 'нога', 'seg', 0.02, 0.32, -0.08, 0, -0.32, 0, 'leg_b', ''),
  -- рыба: хвостовой плавник машет, тело изгибается
  ('fish', 1, 'туловище', 'ell', 0.05, 0.5, 0, 0.8, 0.6, 1.0, 'body', ''),
  ('fish', 2, 'хвост', 'fin', -0.35, 0.5, 0, -0.3, 0.7, 0, 'fin', ''),
  ('fish', 3, 'плавник', 'fin', 0.05, 0.78, 0, -0.25, 0.3, 0, '', ''),
  ('fish', 4, 'глаз', 'ell', 0.33, 0.58, 0.3, 0.05, 0.08, 0.15, '', 'obj:eye'),
  ('fish', 5, 'глаз', 'ell', 0.33, 0.58, -0.3, 0.05, 0.08, 0.15, '', 'obj:eye'),
  -- змея: звенья, по которым бежит волна
  ('snake', 1, 'тело', 'chain', 0, 0.5, 0, 1, 0.9, 0.9, 'wave', ''),
  ('snake', 2, 'голова', 'ell', 0.53, 0.5, 0, 0.08, 1.2, 1.4, 'head', ''),
  -- насекомое: голова, грудь, брюшко, крылья, шесть ног
  ('insect', 1, 'голова', 'ell', 0.3, 0.5, 0, 0.2, 0.3, 0.35, 'head', ''),
  ('insect', 2, 'грудь', 'ell', 0.1, 0.5, 0, 0.26, 0.36, 0.4, 'body', ''),
  ('insect', 3, 'брюшко', 'ell', -0.25, 0.5, 0, 0.46, 0.42, 0.45, 'body', ''),
  ('insect', 4, 'крыло', 'tri', 0.08, 0.68, 0.1, 0.35, 0.2, 1.1, 'wing_l', ''),
  ('insect', 5, 'крыло', 'tri', 0.08, 0.68, -0.1, 0.35, 0.2, -1.1, 'wing_r', ''),
  ('insect', 6, 'нога', 'seg', 0.18, 0.4, 0.12, 0.08, -0.4, 0.4, 'leg_a', ''),
  ('insect', 7, 'нога', 'seg', 0.1, 0.4, -0.12, 0, -0.4, -0.45, 'leg_a', ''),
  ('insect', 8, 'нога', 'seg', 0.02, 0.4, 0.12, -0.08, -0.4, 0.4, 'leg_a', ''),
  ('insect', 9, 'нога', 'seg', 0.18, 0.4, -0.12, 0.08, -0.4, -0.4, 'leg_b', ''),
  ('insect', 10, 'нога', 'seg', 0.1, 0.4, 0.12, 0, -0.4, 0.45, 'leg_b', ''),
  ('insect', 11, 'нога', 'seg', 0.02, 0.4, -0.12, -0.08, -0.4, -0.4, 'leg_b', ''),
  ('insect', 12, 'усик', 'seg', 0.36, 0.6, 0.05, 0.2, 0.35, 0.2, 'head', ''),
  ('insect', 13, 'усик', 'seg', 0.36, 0.6, -0.05, 0.2, 0.35, -0.2, 'head', ''),
  -- человек: руки и ноги шагают в противофазе
  ('human', 1, 'туловище', 'box', 0, 0.6, 0, 0.45, 0.4, 1.2, 'body', ''),
  ('human', 2, 'голова', 'ell', 0, 0.87, 0, 0.42, 0.16, 0.7, 'head', ''),
  ('human', 3, 'рука', 'box', 0, 0.62, 0.68, 0.18, 0.32, 0.24, 'arm_a', 'obj:hand'),
  ('human', 4, 'рука', 'box', 0, 0.62, -0.68, 0.18, 0.32, 0.24, 'arm_b', 'obj:hand'),
  ('human', 5, 'нога', 'box', 0, 0.23, 0.26, 0.24, 0.46, 0.36, 'leg_b', ''),
  ('human', 6, 'нога', 'box', 0, 0.23, -0.26, 0.24, 0.46, 0.36, 'leg_a', ''),
  -- дерево: ствол, крона качается, корни
  ('tree', 1, 'ствол', 'cyl', 0, 0.3, 0, 0.12, 0.6, 0.12, '', ''),
  ('tree', 2, 'крона', 'ell', 0, 0.72, 0, 1, 0.5, 1, 'crown', 'obj:leaf'),
  ('tree', 3, 'корень', 'seg', 0, 0.02, 0, 0.3, -0.06, 0.15, '', 'obj:root'),
  ('tree', 4, 'корень', 'seg', 0, 0.02, 0, -0.25, -0.06, 0.2, '', 'obj:root'),
  ('tree', 5, 'корень', 'seg', 0, 0.02, 0, 0.05, -0.06, -0.3, '', 'obj:root'),
  -- цветок и растение
  ('flower', 1, 'стебель', 'seg', 0, 0, 0, 0, 0.72, 0, 'crown', 'obj:stem'),
  ('flower', 2, 'цветок', 'ell', 0, 0.8, 0, 0.6, 0.25, 0.6, 'crown', 'obj:flower'),
  ('flower', 3, 'лист', 'tri', 0, 0.3, 0.02, 0.15, 0.12, 0.55, 'crown', 'obj:leaf'),
  ('flower', 4, 'лист', 'tri', 0, 0.45, -0.02, 0.15, 0.12, -0.55, 'crown', 'obj:leaf'),
  -- звезда (солнце): шар и лучи
  ('star', 1, 'шар', 'ell', 0, 0.5, 0, 0.7, 0.7, 0.7, 'spin', ''),
  ('star', 2, 'луч', 'rays', 0, 0.5, 0, 0.3, 0.62, 0, 'rays', 'obj:ray'),
  ('sphere', 1, 'шар', 'ell', 0, 0.5, 0, 1, 1, 1, 'spin', ''),
  ('ball', 1, 'шар', 'ell', 0, 0.5, 0, 1, 1, 1, 'spin', ''),
  ('cloud', 1, 'облако', 'ell', 0, 0.45, 0, 0.6, 0.6, 0.6, 'body', ''),
  ('cloud', 2, 'облако', 'ell', 0.28, 0.4, 0.05, 0.45, 0.45, 0.5, 'body', ''),
  ('cloud', 3, 'облако', 'ell', -0.28, 0.4, -0.05, 0.45, 0.5, 0.5, 'body', ''),
  ('mountain', 1, 'склон', 'cone', 0, 0, 0, 1, 1, 1, '', ''),
  ('blob', 1, 'тело', 'ell', 0, 0.5, 0, 1, 1, 1, 'body', ''),
  ('box', 1, 'корпус', 'box', 0, 0.5, 0, 1, 1, 1, '', ''),
  -- стол и стул: части — те же, что в картине мира (столешница, ножки, спинка)
  ('table', 1, 'столешница', 'box', 0, 0.97, 0, 1, 0.06, 1, '', 'obj:tabletop'),
  ('table', 2, 'ножка', 'box', 0.45, 0.47, 0.43, 0.05, 0.94, 0.07, '', 'obj:leg'),
  ('table', 3, 'ножка', 'box', 0.45, 0.47, -0.43, 0.05, 0.94, 0.07, '', 'obj:leg'),
  ('table', 4, 'ножка', 'box', -0.45, 0.47, 0.43, 0.05, 0.94, 0.07, '', 'obj:leg'),
  ('table', 5, 'ножка', 'box', -0.45, 0.47, -0.43, 0.05, 0.94, 0.07, '', 'obj:leg'),
  ('chair', 1, 'сиденье', 'box', 0, 0.5, 0, 1, 0.05, 1, '', ''),
  ('chair', 2, 'спинка', 'box', -0.47, 0.76, 0, 0.06, 0.48, 1, '', 'obj:back'),
  ('chair', 3, 'ножка', 'box', 0.44, 0.24, 0.44, 0.07, 0.48, 0.07, '', 'obj:leg'),
  ('chair', 4, 'ножка', 'box', 0.44, 0.24, -0.44, 0.07, 0.48, 0.07, '', 'obj:leg'),
  ('chair', 5, 'ножка', 'box', -0.44, 0.24, 0.44, 0.07, 0.48, 0.07, '', 'obj:leg'),
  ('chair', 6, 'ножка', 'box', -0.44, 0.24, -0.44, 0.07, 0.48, 0.07, '', 'obj:leg'),
  -- автомобиль: колёса вращаются
  ('car', 1, 'кузов', 'box', 0, 0.4, 0, 1, 0.36, 1, '', ''),
  ('car', 2, 'кабина', 'box', -0.05, 0.75, 0, 0.5, 0.34, 0.9, '', 'obj:cabin'),
  ('car', 3, 'колесо', 'disc', 0.32, 0.2, 0.5, 0, 0.4, 0.12, 'wheel', 'obj:wheel'),
  ('car', 4, 'колесо', 'disc', 0.32, 0.2, -0.5, 0, 0.4, 0.12, 'wheel', 'obj:wheel'),
  ('car', 5, 'колесо', 'disc', -0.32, 0.2, 0.5, 0, 0.4, 0.12, 'wheel', 'obj:wheel'),
  ('car', 6, 'колесо', 'disc', -0.32, 0.2, -0.5, 0, 0.4, 0.12, 'wheel', 'obj:wheel'),
  ('car', 7, 'фара', 'ell', 0.5, 0.45, 0.32, 0.02, 0.08, 0.12, '', 'obj:headlight'),
  ('car', 8, 'фара', 'ell', 0.5, 0.45, -0.32, 0.02, 0.08, 0.12, '', 'obj:headlight'),
  ('bicycle', 1, 'колесо', 'disc', 0.33, 0.35, 0, 0, 0.7, 0.05, 'wheel', 'obj:wheel'),
  ('bicycle', 2, 'колесо', 'disc', -0.33, 0.35, 0, 0, 0.7, 0.05, 'wheel', 'obj:wheel'),
  ('bicycle', 3, 'рама', 'seg', -0.33, 0.35, 0, 0.3, 0.42, 0, '', 'obj:frame'),
  ('bicycle', 4, 'рама', 'seg', -0.03, 0.77, 0, 0.33, 0, 0, '', 'obj:frame'),
  ('bicycle', 5, 'рама', 'seg', -0.33, 0.35, 0, 0.33, 0, 0, '', 'obj:frame'),
  ('bicycle', 6, 'рама', 'seg', 0, 0.35, 0, 0.3, 0.42, 0, '', 'obj:frame'),
  ('bicycle', 7, 'вилка', 'seg', 0.33, 0.35, 0, -0.03, 0.55, 0, '', ''),
  ('bicycle', 8, 'педаль', 'disc', 0, 0.35, 0, 0, 0.18, 0.05, 'wheel', 'obj:pedal'),
  ('airplane', 1, 'фюзеляж', 'cylx', 0, 0.5, 0, 1, 0.3, 0.1, '', 'obj:fuselage'),
  ('airplane', 2, 'крыло', 'tri', 0.05, 0.5, 0.05, 0.3, 0, 0.5, '', 'obj:wing'),
  ('airplane', 3, 'крыло', 'tri', 0.05, 0.5, -0.05, 0.3, 0, -0.5, '', 'obj:wing'),
  ('airplane', 4, 'киль', 'fin', -0.45, 0.6, 0, 0.12, 0.5, 0, '', ''),
  ('rocket', 1, 'корпус', 'cyl', 0, 0.42, 0, 0.25, 0.76, 0.25, '', ''),
  ('rocket', 2, 'нос', 'cone', 0, 0.8, 0, 0.25, 0.2, 0.25, '', 'obj:nose'),
  ('rocket', 3, 'пламя', 'cone', 0, 0.04, 0, 0.2, -0.1, 0.2, 'rays', ''),
  ('ship', 1, 'корпус', 'box', 0, 0.2, 0, 1, 0.3, 0.9, '', 'obj:hull'),
  ('ship', 2, 'мачта', 'seg', 0, 0.35, 0, 0, 0.65, 0, '', 'obj:mast'),
  ('ship', 3, 'парус', 'tri', 0, 0.4, 0.01, 0.5, 0.55, 0, 'crown', 'obj:sail'),
  ('house', 1, 'стены', 'box', 0, 0.35, 0, 1, 0.7, 1, '', 'obj:wall'),
  ('house', 2, 'крыша', 'roof', 0, 0.7, 0, 1.06, 0.3, 1.06, '', 'obj:roof'),
  ('house', 3, 'дверь', 'box', 0.5, 0.18, 0.2, 0.01, 0.34, 0.16, '', 'obj:door'),
  ('house', 4, 'окно', 'box', 0.5, 0.45, -0.2, 0.01, 0.15, 0.2, '', 'obj:window');

DELETE FROM rita_motion;
REPLACE INTO rita_motion (verb, motion, target, with_m, note_ru) VALUES
  ('идти', 'walk', 'к,за,в,на', 'chase', 'идёт — шагает; «идёт к дому» — к нему'),
  ('ходить', 'walk', 'к,за,по', 'chase', NULL),
  ('шагать', 'walk', 'к', 'approach', NULL),
  ('гулять', 'walk', '', '', NULL),
  ('бежать', 'run', 'за,к', 'chase', '«бежит за птицей» — погоня'),
  ('бегать', 'run', 'за', 'chase', NULL),
  ('мчаться', 'run', 'за,к', 'chase', NULL),
  ('лететь', 'fly', 'к,за,на', 'approach', NULL),
  ('летать', 'fly', 'над,за', 'chase', '«птицы летают» — машут крыльями в воздухе'),
  ('полететь', 'fly', 'к,на', 'approach', NULL),
  ('плыть', 'swim', 'к,за', 'chase', NULL),
  ('плавать', 'swim', '', '', NULL),
  ('ехать', 'drive', 'к,за,в', 'approach', NULL),
  ('ездить', 'drive', '', '', NULL),
  ('катиться', 'roll', 'к', 'approach', NULL),
  ('прыгать', 'jump', 'на,через', 'land', NULL),
  ('прыгнуть', 'jump', 'на,через', 'land', NULL),
  ('скакать', 'jump', '', '', NULL),
  ('зайти', 'set', '', '', '«солнце зашло» — опускается за край земли'),
  ('заходить', 'set', '', '', NULL),
  ('садиться', 'set', 'на', 'land', NULL),
  ('сесть', 'land', 'на', 'land', NULL),
  ('опуститься', 'set', 'на', 'land', NULL),
  ('взойти', 'rise', '', '', '«солнце взошло» — поднимается из-за края земли'),
  ('всходить', 'rise', '', '', NULL),
  ('восходить', 'rise', '', '', NULL),
  ('подняться', 'rise', '', '', NULL),
  ('падать', 'fall', 'на', 'fall', NULL),
  ('упасть', 'fall', 'на', 'fall', NULL),
  ('сидеть', 'sit', 'на,в,под', 'rest', NULL),
  ('лежать', 'lie', 'на,в,под', 'rest', NULL),
  ('спать', 'lie', 'на,в', 'rest', NULL),
  ('стоять', 'stand', 'на,в,у,возле', 'rest', NULL),
  ('светить', 'shine', '', '', NULL),
  ('сиять', 'shine', '', '', NULL),
  ('греть', 'shine', '', '', NULL),
  ('расти', 'grow', '', '', NULL),
  ('ловить', 'chase', 'acc', 'chase', '«кошка ловит мышь» — погоня; убегает тот, кого ловят'),
  ('поймать', 'chase', 'acc', 'chase', NULL),
  ('догонять', 'chase', 'acc', 'chase', NULL),
  ('гнаться', 'chase', 'за', 'chase', NULL),
  ('охотиться', 'chase', 'на', 'chase', NULL),
  ('есть', 'eat', 'acc', 'eat', NULL),
  ('кушать', 'eat', 'acc', 'eat', NULL),
  ('крутиться', 'spin', '', '', NULL),
  ('вращаться', 'spin', 'вокруг', 'orbit', '«Земля вращается вокруг Солнца» — по кругу около него'),
  ('кружиться', 'spin', 'над,вокруг', 'orbit', NULL),
  ('качаться', 'sway', '', '', NULL),
  ('шуметь', 'sway', '', '', NULL);

-- Глаголы, которые зовут воображение, а не движение («представь», «вообрази»), и опорные («умеет», «может») — движение
-- берётся у следующего за ними инфинитива.
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('imagine.cue', 'imagine.skip', 'imagine.place', 'imagine.links', 'imagine.flee', 'imagine.stage');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('imagine.cue', 1, 1, 'представить', 'cue', NULL),
  ('imagine.cue', 1, 2, 'вообразить', 'cue', NULL),
  ('imagine.cue', 1, 3, 'пофантазировать', 'cue', NULL),
  ('imagine.cue', 1, 4, 'фантазировать', 'cue', NULL),
  ('imagine.cue', 1, 5, 'помечтать', 'cue', NULL),
  ('imagine.cue', 1, 6, 'нарисовать', 'cue', NULL),
  ('imagine.skip', 1, 1, 'уметь', 'modal', NULL),
  ('imagine.skip', 1, 2, 'мочь', 'modal', NULL),
  ('imagine.skip', 1, 3, 'быть', 'modal', NULL),
  ('imagine.skip', 1, 4, 'хотеть', 'modal', NULL),
  ('imagine.skip', 1, 5, 'начать', 'modal', NULL),
  ('imagine.skip', 1, 6, 'любить', 'modal', NULL),
  -- Место без движения: «кошка на столе» — сверху.
  ('imagine.place', 1, 1, 'на', 'on', NULL),
  ('imagine.place', 1, 2, 'под', 'under', NULL),
  ('imagine.place', 1, 3, 'над', 'above', NULL),
  ('imagine.place', 1, 4, 'в', 'in', NULL),
  ('imagine.place', 1, 5, 'у', 'beside', NULL),
  ('imagine.place', 1, 6, 'возле', 'beside', NULL),
  ('imagine.place', 1, 7, 'около', 'beside', NULL),
  ('imagine.place', 1, 8, 'рядом', 'beside', NULL),
  ('imagine.place', 1, 9, 'за', 'behind', NULL),
  ('imagine.place', 1, 10, 'перед', 'front', NULL),
  -- Связи картины мира, которые видны в сцене, по порядку; dir — подпись линии.
  ('imagine.links', 1, 1, 'is_a', 'род', 'кошка → животное'),
  ('imagine.links', 1, 2, 'has_part', 'часть', 'связь ведёт к части каркаса'),
  ('imagine.links', 1, 3, 'can', 'умеет', NULL),
  ('imagine.links', 1, 4, 'lives_in', 'живёт', NULL),
  ('imagine.links', 1, 5, 'eats', 'ест', NULL),
  ('imagine.links', 1, 6, 'made_of', 'из', NULL),
  ('imagine.links', 1, 7, 'used_for', 'для', NULL),
  ('imagine.links', 1, 8, 'needs', 'нужно', NULL),
  ('imagine.links', 1, 9, 'gives', 'даёт', NULL),
  -- Как убегает тот, за кем гонятся: по его умениям в картине мире (птица улетает, рыба уплывает).
  ('imagine.flee', 1, 1, 'act:fly', 'fly', NULL),
  ('imagine.flee', 1, 2, 'act:swim', 'swim', NULL),
  ('imagine.flee', 1, 3, 'act:run', 'run', NULL),
  ('imagine.flee', 1, 4, 'act:walk', 'run', NULL),
  -- Подписи тактов мысли для человека: стадия следа → что сейчас делает мысль.
  ('imagine.stage', 1, 1, 'sentence', 'разбираю фразу', NULL),
  ('imagine.stage', 1, 2, 'compete', 'понимаю, о чём речь', NULL),
  ('imagine.stage', 1, 3, 'think', 'ищу в картине мира', NULL),
  ('imagine.stage', 1, 4, 'mind', 'размышляю', NULL),
  ('imagine.stage', 1, 5, 'speak', 'складываю ответ', NULL);

-- «Представь, что кошка умеет летать» — ответ о представленном и сцена воображения.
DELETE FROM rita_branch WHERE version = 1 AND ((tbl = 'think.query' AND n = 98) OR (tbl = 'speak.construction' AND n IN (508, 518, 528, 538, 548)));
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('imagine_see', 'imagine_see_pl', 'imagine_obj', 'imagine_gap', 'imagine_none');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 98, 'imagine_cue = yes', 'out:imagine', NULL, 'представь, что кошка умеет летать; вообрази солнце — каркас и движение', 'human', NULL),
  ('speak.construction', 1, 508, 'kind = imagine_see', 'out:imagine_see', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 518, 'kind = imagine_see_pl', 'out:imagine_see_pl', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 528, 'kind = imagine_obj', 'out:imagine_obj', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 538, 'kind = imagine_gap', 'out:imagine_gap', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 548, 'kind = imagine_none', 'out:imagine_none', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'imagine_see', 1, 'w:Представляю', '', 'req', 'Представляю: кошка летает'),
  ('ru', 'imagine_see', 2, 'p::', '', 'req', NULL),
  ('ru', 'imagine_see', 3, 'c:subj', 'case=nom', 'req', NULL),
  ('ru', 'imagine_see', 4, 'v:verb', 'subj=subj', 'req', NULL),
  ('ru', 'imagine_see_pl', 1, 'w:Представляю', '', 'req', 'Представляю: птицы летают'),
  ('ru', 'imagine_see_pl', 2, 'p::', '', 'req', NULL),
  ('ru', 'imagine_see_pl', 3, 'c:subj', 'case=nom num=pl', 'req', NULL),
  ('ru', 'imagine_see_pl', 4, 'v:verb', 'subj=subj num=pl', 'req', NULL),
  ('ru', 'imagine_obj', 1, 'w:Представляю', '', 'req', 'Представляю стол — вот его каркас и связи в картине мира'),
  ('ru', 'imagine_obj', 2, 'l:items', 'case=acc', 'req', NULL),
  ('ru', 'imagine_obj', 3, 'p:—', '', 'req', NULL),
  ('ru', 'imagine_obj', 4, 'w:вот', '', 'req', NULL),
  ('ru', 'imagine_obj', 5, 'w:каркас', '', 'req', NULL),
  ('ru', 'imagine_obj', 6, 'w:и', '', 'req', NULL),
  ('ru', 'imagine_obj', 7, 'w:связи', '', 'req', NULL),
  ('ru', 'imagine_obj', 8, 'w:в', '', 'req', NULL),
  ('ru', 'imagine_obj', 9, 'w:картине', '', 'req', NULL),
  ('ru', 'imagine_obj', 10, 'w:мира', '', 'req', NULL),
  ('ru', 'imagine_gap', 1, 'w:Части', '', 'req', 'Части формы, которых нет в моей картине мира: клюв, крыло — суть о них говорит, а связей нет'),
  ('ru', 'imagine_gap', 2, 'w:формы', '', 'req', NULL),
  ('ru', 'imagine_gap', 3, 'p:,', '', 'req', NULL),
  ('ru', 'imagine_gap', 4, 'w:которых', '', 'req', NULL),
  ('ru', 'imagine_gap', 5, 'w:нет', '', 'req', NULL),
  ('ru', 'imagine_gap', 6, 'w:в', '', 'req', NULL),
  ('ru', 'imagine_gap', 7, 'w:моей', '', 'req', NULL),
  ('ru', 'imagine_gap', 8, 'w:картине', '', 'req', NULL),
  ('ru', 'imagine_gap', 9, 'w:мира', '', 'req', NULL),
  ('ru', 'imagine_gap', 10, 'p::', '', 'req', NULL),
  ('ru', 'imagine_gap', 11, 's:parts', '', 'req', NULL),
  ('ru', 'imagine_none', 1, 'w:Пока', '', 'req', 'Пока не могу это представить: у меня нет образа для этого'),
  ('ru', 'imagine_none', 2, 'w:не', '', 'req', NULL),
  ('ru', 'imagine_none', 3, 'w:могу', '', 'req', NULL),
  ('ru', 'imagine_none', 4, 'w:это', '', 'req', NULL),
  ('ru', 'imagine_none', 5, 'w:представить', '', 'req', NULL),
  ('ru', 'imagine_none', 6, 'p::', '', 'req', NULL),
  ('ru', 'imagine_none', 7, 'w:у', '', 'req', NULL),
  ('ru', 'imagine_none', 8, 'w:меня', '', 'req', NULL),
  ('ru', 'imagine_none', 9, 'w:нет', '', 'req', NULL),
  ('ru', 'imagine_none', 10, 'w:образа', '', 'req', NULL),
  ('ru', 'imagine_none', 11, 'w:для', '', 'req', NULL),
  ('ru', 'imagine_none', 12, 'w:этого', '', 'req', NULL);

-- Типичные размеры животных для образа (мм): без них каркас берёт размер показа рода.
REPLACE INTO rita_typical_size (concept, length, width, height, shape, note_ru, source) VALUES
  ('obj:mouse', 100, 40, 50, 'box', 'мышь', 'kb:imagine'),
  ('obj:bird', 250, 200, 200, 'box', 'птица средней величины', 'kb:imagine'),
  ('obj:horse', 2400, 600, 1600, 'box', 'лошадь', 'kb:imagine'),
  ('obj:cow', 2400, 800, 1400, 'box', 'корова', 'kb:imagine'),
  ('obj:fish', 400, 120, 200, 'box', 'рыба', 'kb:imagine'),
  ('obj:tree', 4000, 4000, 8000, 'box', 'дерево', 'kb:imagine');

-- Сверка увиденного с воображаемым (D-231m, Rita/docs/30-IMAGINATION.md, раздел 8): «на снимке кошка?» — силуэт объекта
-- кадра против подписи силуэта образа (rita_wireframe_sign, Rita/kb/99-brain-imagine-signs.sql). Веса признаков в
-- расстоянии и порог «похоже» — данные.
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('see.sign', 'see.sign.limit');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('see.sign', 1, 1, 'aspect', '1.0', 'вытянутость рамки — по логарифму отношения'),
  ('see.sign', 1, 2, 'elongation', '0.6', 'вытянутость по моментам'),
  ('see.sign', 1, 3, 'extent', '2.0', 'заполнение рамки: у стола на ножках мало, у коробки много'),
  ('see.sign', 1, 4, 'circularity', '1.5', NULL),
  ('see.sign', 1, 5, 'convexity', '1.5', 'выпуклость: ножки и лапы делают силуэт невыпуклым'),
  ('see.sign', 1, 6, 'symmetry', '0.5', NULL),
  ('see.sign', 1, 7, 'holes', '1.0', NULL),
  ('see.sign', 1, 8, 'corners', '0.4', 'число углов — по логарифму'),
  ('see.sign.limit', 1, 1, 'like', '55', 'совпадение не ниже этого, % — «похоже»'),
  ('see.sign.limit', 1, 2, 'margin', '20', 'другой образ лучше на столько процентов — «больше похоже на него»');
DELETE FROM rita_branch WHERE version = 1 AND ((tbl = 'think.query' AND n = 28) OR (tbl = 'speak.construction' AND n IN (558, 568, 578, 588)));
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('see_like_yes', 'see_like_no', 'see_like_other', 'see_like_none');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 28, 'vision != none and has(see_concept)', 'out:see_check', NULL, 'на снимке кошка? это стол? — силуэт против образа', 'human', NULL),
  ('speak.construction', 1, 558, 'kind = see_like_yes', 'out:see_like_yes', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 568, 'kind = see_like_no', 'out:see_like_no', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 578, 'kind = see_like_other', 'out:see_like_other', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 588, 'kind = see_like_none', 'out:see_like_none', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'see_like_yes', 1, 'w:Похоже', '', 'req', 'Похоже на кошку: силуэт совпадает с моим образом на 81 %'),
  ('ru', 'see_like_yes', 2, 'w:на', '', 'req', NULL),
  ('ru', 'see_like_yes', 3, 'c:theme', 'case=acc', 'req', NULL),
  ('ru', 'see_like_yes', 4, 'p::', '', 'req', NULL),
  ('ru', 'see_like_yes', 5, 'w:силуэт', '', 'req', NULL),
  ('ru', 'see_like_yes', 6, 'w:совпадает', '', 'req', NULL),
  ('ru', 'see_like_yes', 7, 'w:с', '', 'req', NULL),
  ('ru', 'see_like_yes', 8, 'w:моим', '', 'req', NULL),
  ('ru', 'see_like_yes', 9, 'w:образом', '', 'req', NULL),
  ('ru', 'see_like_yes', 10, 'w:на', '', 'req', NULL),
  ('ru', 'see_like_yes', 11, 's:score', '', 'req', NULL),
  ('ru', 'see_like_no', 1, 'w:Не', '', 'req', 'Не похоже на кошку: силуэт совпадает с моим образом только на 23 %'),
  ('ru', 'see_like_no', 2, 'w:похоже', '', 'req', NULL),
  ('ru', 'see_like_no', 3, 'w:на', '', 'req', NULL),
  ('ru', 'see_like_no', 4, 'c:theme', 'case=acc', 'req', NULL),
  ('ru', 'see_like_no', 5, 'p::', '', 'req', NULL),
  ('ru', 'see_like_no', 6, 'w:силуэт', '', 'req', NULL),
  ('ru', 'see_like_no', 7, 'w:совпадает', '', 'req', NULL),
  ('ru', 'see_like_no', 8, 'w:с', '', 'req', NULL),
  ('ru', 'see_like_no', 9, 'w:моим', '', 'req', NULL),
  ('ru', 'see_like_no', 10, 'w:образом', '', 'req', NULL),
  ('ru', 'see_like_no', 11, 'w:только', '', 'req', NULL),
  ('ru', 'see_like_no', 12, 'w:на', '', 'req', NULL),
  ('ru', 'see_like_no', 13, 's:score', '', 'req', NULL),
  ('ru', 'see_like_other', 1, 'w:Больше', '', 'req', 'Больше похоже на стол — 74 %'),
  ('ru', 'see_like_other', 2, 'w:похоже', '', 'req', NULL),
  ('ru', 'see_like_other', 3, 'w:на', '', 'req', NULL),
  ('ru', 'see_like_other', 4, 'c:theme', 'case=acc', 'req', NULL),
  ('ru', 'see_like_other', 5, 'p:—', '', 'req', NULL),
  ('ru', 'see_like_other', 6, 's:score', '', 'req', NULL),
  ('ru', 'see_like_none', 1, 'w:На', '', 'req', 'На снимке я не вижу предметов — сравнивать не с чем'),
  ('ru', 'see_like_none', 2, 'w:снимке', '', 'req', NULL),
  ('ru', 'see_like_none', 3, 'w:я', '', 'req', NULL),
  ('ru', 'see_like_none', 4, 'w:не', '', 'req', NULL),
  ('ru', 'see_like_none', 5, 'w:вижу', '', 'req', NULL),
  ('ru', 'see_like_none', 6, 'w:предметов', '', 'req', NULL),
  ('ru', 'see_like_none', 7, 'p:—', '', 'req', NULL),
  ('ru', 'see_like_none', 8, 'w:сравнивать', '', 'req', NULL),
  ('ru', 'see_like_none', 9, 'w:не', '', 'req', NULL),
  ('ru', 'see_like_none', 10, 'w:с', '', 'req', NULL),
  ('ru', 'see_like_none', 11, 'w:чем', '', 'req', NULL);

-- «Что на изображении?» — фигура сложной формы называется образом, если её силуэт явно ближе к одному образу (D-231m).
DELETE FROM rita_order WHERE version = 1 AND (tbl = 'see.sign.shapes' OR (tbl = 'see.sign.limit' AND key_name = 'name_margin'));
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('see.sign.shapes', 1, 1, 'obj:geometric_figure', 'complex', 'фигура сложной формы — её сверяют с образами'),
  ('see.sign.shapes', 1, 2, 'obj:polygon', 'complex', NULL),
  ('see.sign.limit', 1, 3, 'name_margin', '10', 'назвать образ без вопроса — если он лучше второго на столько процентов');
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 598;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'see_form';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 598, 'kind = see_form', 'out:see_form', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'see_form', 1, 'w:По', '', 'req', 'По силуэту чёрная геометрическая фигура — как животное: совпадение с моим образом 74 %'),
  ('ru', 'see_form', 2, 'w:силуэту', '', 'req', NULL),
  ('ru', 'see_form', 3, 's:a', '', 'req', NULL),
  ('ru', 'see_form', 4, 'p:—', '', 'req', NULL),
  ('ru', 'see_form', 5, 'w:как', '', 'req', NULL),
  ('ru', 'see_form', 6, 'c:like', 'case=nom', 'req', NULL),
  ('ru', 'see_form', 7, 'p::', '', 'req', NULL),
  ('ru', 'see_form', 8, 'w:совпадение', '', 'req', NULL),
  ('ru', 'see_form', 9, 'w:с', '', 'req', NULL),
  ('ru', 'see_form', 10, 'w:моим', '', 'req', NULL),
  ('ru', 'see_form', 11, 'w:образом', '', 'req', NULL),
  ('ru', 'see_form', 12, 's:score', '', 'req', NULL);
