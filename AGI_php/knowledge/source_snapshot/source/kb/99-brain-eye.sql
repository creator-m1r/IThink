-- Глаз-учитель (Rita/docs/30-IMAGINATION.md, раздел 10; D-232m): классы сегментирующей нейросети → понятия картины мира и
-- память увиденных контуров. Нейросеть — учитель: её разметка — гипотеза («глаз-учитель видит кошку»), а контур
-- запоминается как образ понятия, увиденный в реальности, и воображение рисует его вместо каркаса.

-- E1. Класс нейросети → понятие. Класса нет в таблице — Рита называет его незнакомым словом учителя.
CREATE TABLE IF NOT EXISTS rita_eye_class (
  model    VARCHAR(30) NOT NULL,
  label    VARCHAR(40) NOT NULL,
  concept  VARCHAR(60) NOT NULL,
  note_ru  TEXT,
  PRIMARY KEY (model, label)
);

-- E2. Увиденные контуры: точки в долях рамки (u вправо, v вверх, 0…1), JSON; aspect — ширина рамки к высоте; share —
-- доля кадра, %. Для понятия хранится несколько последних (rita_order eye.keep). Обратный ход: сеть собирает признаки,
-- мозг их хранит, а узнаёт Рита сама — сверяя кадр с увиденными контурами и с образом (mind/RitaRecognize.php).
CREATE TABLE IF NOT EXISTS rita_contour (
  concept  VARCHAR(60) NOT NULL,
  n        INTEGER NOT NULL,
  contour  TEXT NOT NULL,
  aspect   REAL NOT NULL,
  share    REAL NOT NULL,
  model    VARCHAR(30) NOT NULL,
  source   VARCHAR(120) NOT NULL,
  features TEXT,                    -- признаки силуэта (как у объекта кадра, JSON): по ним Рита потом узнаёт сама, без сети
  PRIMARY KEY (concept, n)
);

-- E2а. Текстура увиденного контура (D-234m): под маской снимка, JSON {w, h, rgba} — цвет восстановленной 3D-модели.
-- Отдельной таблицей: rita_contour уже развёрнута в памяти, а столбцы в развёрнутые таблицы не добавляются.
CREATE TABLE IF NOT EXISTS rita_contour_texture (
  concept  VARCHAR(60) NOT NULL,
  n        INTEGER NOT NULL,
  texture  TEXT NOT NULL,
  PRIMARY KEY (concept, n)
);

-- E3. Ядро образов (D-233m, mind/RitaShapeCore.php): средняя форма каждой позы каждой стороны понятия из всех увиденных
-- контуров — 64 точки (Rita/js/rita-shape.mjs), n — сколько снимков вошло, средние признаки и рамка, последние палитра
-- (#rrggbb) и текстура (RGBA base64, прозрачная вне маски). Позы стороны — ключевые кадры анимации, стороны — объём.
CREATE TABLE IF NOT EXISTS rita_shape_core (
  concept  VARCHAR(60) NOT NULL,
  view     VARCHAR(8) NOT NULL,
  pose     INTEGER NOT NULL,
  n        INTEGER NOT NULL,
  shape    TEXT NOT NULL,
  aspect   REAL NOT NULL,
  features TEXT,
  palette  TEXT,
  texture  TEXT,
  source   VARCHAR(120) NOT NULL,
  PRIMARY KEY (concept, view, pose)
);

DELETE FROM rita_eye_class WHERE model = 'deeplab_v3';
REPLACE INTO rita_eye_class (model, label, concept, note_ru) VALUES
  ('deeplab_v3', 'aeroplane', 'obj:airplane', NULL),
  ('deeplab_v3', 'bicycle', 'obj:bicycle', NULL),
  ('deeplab_v3', 'bird', 'obj:bird', NULL),
  ('deeplab_v3', 'boat', 'obj:boat', NULL),
  ('deeplab_v3', 'bus', 'obj:bus', NULL),
  ('deeplab_v3', 'car', 'obj:car', NULL),
  ('deeplab_v3', 'cat', 'obj:cat', NULL),
  ('deeplab_v3', 'chair', 'obj:chair', NULL),
  ('deeplab_v3', 'cow', 'obj:cow', NULL),
  ('deeplab_v3', 'dining table', 'obj:table', NULL),
  ('deeplab_v3', 'dog', 'obj:dog', NULL),
  ('deeplab_v3', 'horse', 'obj:horse', NULL),
  ('deeplab_v3', 'motorbike', 'obj:motorcycle', NULL),
  ('deeplab_v3', 'person', 'obj:human', NULL),
  ('deeplab_v3', 'potted plant', 'obj:houseplant', NULL),
  ('deeplab_v3', 'sheep', 'obj:sheep', NULL),
  ('deeplab_v3', 'train', 'obj:train', NULL),
  ('deeplab_v3', 'tv', 'obj:television_set', NULL);

DELETE FROM rita_order WHERE version = 1 AND tbl IN ('eye.keep', 'eye.pose', 'eye.views');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('eye.keep', 1, 1, 'contours', '12', 'сколько последних увиденных контуров помнить у понятия: из них — реконструкция 3D (D-234m)'),
  ('eye.pose', 1, 1, 'split', '0.07', 'форма дальше этого (среднее расстояние точек в долях рамки) от всех поз — новая поза'),
  ('eye.pose', 1, 2, 'max', '6', 'больше поз на сторону не заводить — дальше уточнять ближайшую'),
  ('eye.pose', 1, 3, 'aspect', '0.1', 'вес разницы пропорций рамки (модуль логарифма): лежит вытянуто — другая поза, чем сидит'),
  ('eye.views', 1, 1, 'side', 'photo', 'стороны, с которых обычно снимают: сбоку'),
  ('eye.views', 1, 2, 'front', 'photo', 'спереди');

-- Ответы: что видит глаз-учитель. Строки — с цифрой 8 (руководитель в main).
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (608, 618, 628, 638);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('see_eye', 'see_eye_unknown', 'see_eye_yes', 'see_eye_other');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 608, 'kind = see_eye', 'out:see_eye', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 618, 'kind = see_eye_unknown', 'out:see_eye_unknown', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 628, 'kind = see_eye_yes', 'out:see_eye_yes', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 638, 'kind = see_eye_other', 'out:see_eye_other', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'see_eye', 1, 'w:Глаз-учитель', '', 'req', 'Глаз-учитель видит на снимке кошку — запомню её контур'),
  ('ru', 'see_eye', 2, 'w:видит', '', 'req', NULL),
  ('ru', 'see_eye', 3, 'w:на', '', 'req', NULL),
  ('ru', 'see_eye', 4, 'w:снимке', '', 'req', NULL),
  ('ru', 'see_eye', 5, 'l:items', 'case=acc', 'req', NULL),
  ('ru', 'see_eye', 6, 'p:—', '', 'req', NULL),
  ('ru', 'see_eye', 7, 'w:запомню', '', 'req', NULL),
  ('ru', 'see_eye', 8, 'w:контур', '', 'req', NULL),
  ('ru', 'see_eye', 9, 'w:как', '', 'req', NULL),
  ('ru', 'see_eye', 10, 'w:образ', '', 'req', NULL),
  ('ru', 'see_eye_unknown', 1, 'w:Ещё', '', 'req', 'Ещё он видит то, чего я пока не знаю: «bottle»'),
  ('ru', 'see_eye_unknown', 2, 'w:он', '', 'req', NULL),
  ('ru', 'see_eye_unknown', 3, 'w:видит', '', 'req', NULL),
  ('ru', 'see_eye_unknown', 4, 'w:то', '', 'req', NULL),
  ('ru', 'see_eye_unknown', 5, 'p:,', '', 'req', NULL),
  ('ru', 'see_eye_unknown', 6, 'w:чего', '', 'req', NULL),
  ('ru', 'see_eye_unknown', 7, 'w:я', '', 'req', NULL),
  ('ru', 'see_eye_unknown', 8, 'w:пока', '', 'req', NULL),
  ('ru', 'see_eye_unknown', 9, 'w:не', '', 'req', NULL),
  ('ru', 'see_eye_unknown', 10, 'w:знаю', '', 'req', NULL),
  ('ru', 'see_eye_unknown', 11, 'p::', '', 'req', NULL),
  ('ru', 'see_eye_unknown', 12, 'q:labels', '', 'req', NULL),
  ('ru', 'see_eye_yes', 1, 'w:Глаз-учитель', '', 'req', 'Глаз-учитель тоже видит кошку'),
  ('ru', 'see_eye_yes', 2, 'w:тоже', '', 'req', NULL),
  ('ru', 'see_eye_yes', 3, 'w:видит', '', 'req', NULL),
  ('ru', 'see_eye_yes', 4, 'c:theme', 'case=acc', 'req', NULL),
  ('ru', 'see_eye_other', 1, 'w:А', '', 'req', 'А глаз-учитель видит собаку'),
  ('ru', 'see_eye_other', 2, 'w:глаз-учитель', '', 'req', NULL),
  ('ru', 'see_eye_other', 3, 'w:видит', '', 'req', NULL),
  ('ru', 'see_eye_other', 4, 'l:items', 'case=acc', 'req', NULL);
