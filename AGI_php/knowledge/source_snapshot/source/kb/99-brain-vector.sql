-- Вектор сущности (RitaVector, Rita/docs/51-ENTITY-MODEL.md, этапы 4–5, D-273r): аналог эмбеддинга LLM, но каждая ось
-- названа. Ось — строка реестра; вес оси — данные (учится на этапе 11). Значение значимо обратно его распространённости
-- (как IDF): «унос вещества» говорит больше, чем «материя».
CREATE TABLE IF NOT EXISTS rita_vector_axis (
  id       VARCHAR(30) PRIMARY KEY,
  n        INTEGER NOT NULL,
  kind     VARCHAR(20) NOT NULL,     -- genus | class | frame | rel | layer | aspect
  arg      VARCHAR(30) NOT NULL DEFAULT '',   -- уровень класса, роль рамки (с уровнем: object:2), тип связи
  weight   REAL NOT NULL,
  about_ru TEXT NOT NULL
);
DELETE FROM rita_vector_axis;
INSERT INTO rita_vector_axis (id, n, kind, arg, weight, about_ru) VALUES
  ('genus', 1, 'genus', '', 2.0, 'все роды по is_a до корня (шаг обучения весов Риты №2, 02.11: 1 → 2, скрытые роли на отложенных 44,5 → 45,8 %)'),
  ('class1', 2, 'class', '1', 0.5, 'грубый класс (rita_cross_class, уровень 1)'),
  ('class2', 3, 'class', '2', 1.0, 'точный класс (уровень 2)'),
  ('change', 4, 'frame', 'change:1', 2.0, 'вид изменения рамки — точно'),
  ('change0', 5, 'frame', 'change:0', 1.0, 'вид изменения рамки — корень'),
  ('object', 6, 'frame', 'object:2', 1.5, 'с чем — точный класс'),
  ('agent', 7, 'frame', 'agent:2', 1.0, 'чем или от чего — точный класс'),
  ('result', 8, 'frame', 'result:2', 1.0, 'что получается'),
  ('scale', 9, 'frame', 'scale:1', 1.0, 'уровень организации'),
  ('property', 10, 'frame', 'property:2', 1.0, 'свойство'),
  ('has_part', 11, 'rel', 'has_part', 1.0, 'из чего состоит'),
  ('used_for', 12, 'rel', 'used_for', 1.5, 'для чего'),
  ('made_of', 13, 'rel', 'made_of', 1.0, 'из чего сделан'),
  ('can', 14, 'rel', 'can', 1.0, 'что умеет'),
  ('aspect', 16, 'aspect', '', 1.0, 'стороны явления: сущность и среды (RitaAspect, D-275r)'),
  ('layer', 15, 'layer', '', 1.0, 'слой знания (область) (шаг обучения весов Риты №1, 02.11: 0,5 → 1, скрытые роли на отложенных 43,0 → 44,5 %)');
-- Индекс векторов — вывод кода (RitaVector::ensure), пересчитывается, когда меняется память.
CREATE TABLE IF NOT EXISTS rita_vector (
  concept VARCHAR(60) NOT NULL,
  axis    VARCHAR(30) NOT NULL,
  value   VARCHAR(60) NOT NULL,
  PRIMARY KEY (concept, axis, value)
);
-- Сколько понятий с этим значением оси (IDF в sim) — точечным запросом, без чтения всего индекса в память (D-673m).
CREATE INDEX IF NOT EXISTS rita_vector_av ON rita_vector (axis, value);
-- Подпись понятия для пересчёта по изменившимся (D-292r): имя, связи, рамки, области, стороны одной строкой; новая подпись —
-- вектор пересчитывается у понятия и у его видов, остальной индекс не трогается.
CREATE TABLE IF NOT EXISTS rita_vector_sig (
  concept VARCHAR(60) NOT NULL PRIMARY KEY,
  sig     VARCHAR(200) NOT NULL
);
DELETE FROM rita_order WHERE tbl = 'vector.method' AND version = 1;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('vector.method', 1, 1, 'df_max', '0.2', 'значение у большей доли понятий — не различает, в сходстве не участвует'),
  ('vector.method', 1, 2, 'top', '10', 'сколько самых похожих показывать');

-- Предобучение «предскажи скрытую роль» (RitaMask, этап 10): прогоны и мера на отложенных строках.
CREATE TABLE IF NOT EXISTS rita_mask_run (
  id      INTEGER PRIMARY KEY AUTOINCREMENT,
  at      VARCHAR(20) NOT NULL,
  rels    VARCHAR(120) NOT NULL,
  tasks   INTEGER NOT NULL,
  hit1    REAL NOT NULL,
  hit3    REAL NOT NULL,
  note    TEXT NOT NULL
);
DELETE FROM rita_order WHERE tbl = 'mask.method' AND version = 1;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('mask.method', 1, 1, 'rels', 'has_part,used_for,made_of,can', 'какие связи прятать'),
  ('mask.method', 1, 2, 'holdout_mod', '5', 'каждая пятая строка (по хешу адреса) — отложенная: на ней мера'),
  ('mask.method', 1, 3, 'neighbours', '8', 'похожих понятий для голосования'),
  ('mask.method', 1, 4, 'genus_vote', '1.0', 'вес голоса рода (наследование)');

-- Гипотезы по аналогии (RitaMask::hypothesize, этап 13): недостающая связь понятия, за которую уверенно голосуют роды и
-- похожие понятия. В мышление не идёт, пока её не подтвердит другой источник (вердикт: ok — связь в картину мира кандидатом).
CREATE TABLE IF NOT EXISTS rita_mask_hypothesis (
  subj    VARCHAR(60) NOT NULL,
  rel     VARCHAR(30) NOT NULL,
  obj     VARCHAR(60) NOT NULL,
  score   REAL NOT NULL,
  voters  INTEGER NOT NULL,
  proof   TEXT NOT NULL,          -- адреса строк-голосов (JSON)
  status  VARCHAR(12) NOT NULL,   -- hypothesis | ok | wrong
  why     TEXT,
  at      VARCHAR(20) NOT NULL,
  PRIMARY KEY (subj, rel, obj)
);
DELETE FROM rita_order WHERE tbl = 'mask.method' AND version = 1 AND n >= 5;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('mask.method', 1, 5, 'hyp_score', '1.5', 'гипотеза — догадка с суммой голосов не меньше'),
  ('mask.method', 1, 6, 'hyp_voters', '2', 'и не меньше стольких независимых голосов (строк-источников)');

-- Сборка гипотез вывода связей (RitaPredict, Rita/docs/52-HYPOTHESES.md, D-274r): веса гипотез в сумме — данные; правила путей
-- выведены шагом обучения ×2 (учебные hit@3 52,2 → 54,0 %, отложенные 49,5 → 49,7 %), частое в классе ×2 — отвергнуто.
DELETE FROM rita_order WHERE tbl = 'predict.weights' AND version = 1;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('predict.weights', 1, 1, 'genus', '1', 'наследование по родам'),
  ('predict.weights', 1, 2, 'vector', '1', 'похожие по вектору — сильнейшая гипотеза (42,2 % отдельно)'),
  ('predict.weights', 1, 3, 'rules', '2', 'правила путей AMIE/AnyBURL — второй по вкладу (без них −4,3 пункта)'),
  ('predict.weights', 1, 4, 'prior', '0.5', 'частое в классе — сильно для made_of (72 %), слабо для has_part'),
  ('predict.weights', 1, 5, 'frame', '0.5', 'аналогия по рамке — мало данных (покрытие 11,8 %, L-22)'),
  -- По типу связи («связь:гипотеза»), шагом с проверкой на отложенных (D-274r): общая мера 49,8 → 51,0 % (hit@3).
  ('predict.weights', 1, 6, 'has_part:rules', '4', 'строение — по правилам путей (отложенные 35,5 → 35,7 %)'),
  ('predict.weights', 1, 7, 'has_part:genus', '0.25', 'строение рода — шум для вида (35,7 → 37,5 %)'),
  ('predict.weights', 1, 8, 'can:vector', '1', 'умения — по похожим (46,4 → 47,8 %; при внимании — 1, D-289r)'),
  -- Интуиция — внимание на сущностях (H6 attend, D-282r): ландшафт цепочки, принято только подтверждённое на отложенных.
  ('predict.weights', 1, 9, 'attend', '0', 'по умолчанию внимание не участвует — вес по типу связи'),
  ('predict.weights', 1, 10, 'used_for:attend', '2', 'назначение — интуиция внимания (отложенные 70,3 → 75,0 %, важность 21,3 %)'),
  ('predict.weights', 1, 11, 'used_for:vector', '0', 'назначение — вектор полностью перекрыт вниманием (тот же шаг)'),
  ('predict.weights', 1, 12, 'translate', '0', 'направление связи (H7, D-288r): по умолчанию не участвует — вес по испытанию'),
  ('predict.weights', 1, 13, 'plane', '0', 'плоскость — пары признаков (H8, D-288r): по умолчанию не участвует — вес по испытанию'),
  -- Ландшафт цепочки после Т3, направления и плоскости (D-287r, D-288r): принято только выросшее на отложенных (300 задач).
  ('predict.weights', 1, 14, 'can:attend', '2', 'умения — интуиция внимания (отложенные 53,1 → 60,8 %)'),
  ('predict.weights', 1, 15, 'has_part:attend', '1', 'строение — внимание (28,3 → 30,3 %; по проверочной части — 1: экзамен 27,7 → 29,0 %, D-289r)'),
  ('predict.weights', 1, 16, 'has_part:prior', '0', 'строение — частое в классе мешает вниманию (тот же шаг)'),
  ('predict.weights', 1, 17, 'used_for:plane', '2', 'назначение — плоскость пар признаков (72,0 → 72,3 %: слабо, одна задача из 300)'),
  ('predict.weights', 1, 18, 'used_for:rules', '0.5', 'назначение — правила путей ослаблены при плоскости (тот же шаг)'),
  -- Решение по проверочной части, экзамен не тронут (L-48, D-289r).
  ('predict.weights', 1, 19, 'made_of:attend', '1', 'материалы — внимание (экзамен 63,5 → 68,9 %)'),
  ('predict.weights', 1, 20, 'can:genus', '0', 'умения — род перекрыт вниманием (экзамен 57,7 → 58,5 %, с can:vector 1)');

-- Внимание на сущностях (H6 attend, D-282r): трансформер в духе HittER на парах «связь — сосед». Параметры — данные.
DELETE FROM rita_order WHERE tbl = 'attend.method' AND version = 1;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('attend.method', 1, 1, 'tau', '0.3', 'температура softmax: меньше — внимание острее'),
  ('attend.method', 1, 2, 'beta', '1', 'вес содержания (сходство соседа) рядом с весом вида связи (позиция)'),
  ('attend.method', 1, 3, 'hops', '2', 'шагов: соседи и соседи рода'),
  ('attend.method', 1, 4, 'max_tokens', '60', 'токенов на запрос — самые весомые'),
  ('attend.method', 1, 5, 'l2', '0', 'вес второго слоя (Т3): по умолчанию выключен, по типу связи — rita_attn param l2'),
  ('attend.method', 1, 6, 'l2_max', '8', 'соседей без связи во втором слое — не больше');

-- История догадок (RitaGuess, Т4, D-290r): связь предлагается, только если она обычна для класса сущности.
DELETE FROM rita_order WHERE tbl = 'guess.method' AND version = 1;
INSERT INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('guess.method', 1, 1, 'min_class_share', '0.3', 'доля членов точного класса, у которых связь есть: меньше — связь неприменима, догадка не предлагается');
