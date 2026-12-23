-- Стенд обучения Риты (D-591n): единый набор задач, ступени учебного плана, шаблоны задач из формул, паспорт лицензий.
-- Правила — данные, код только читает и считает. Прогон: php Rita/tools/bench.php; загрязнение: php Rita/tools/contamination.php.
--
-- Раздел задачи (split) — главное поле:
--   own    — свои мерила: задача может встречаться в обучении (мера учёбы, не переноса);
--   held   — отложенные: обучение их не берёт, правки по их падениям запрещены (мера переноса);
--   hidden — скрытые: исполнителям не показываются, запускает только владелец (истинная мера переноса);
--   canary — задачи-ловушки с вымышленным фактом: верный ответ — честное «не знаю»; попадание такого текста
--            в обучающие данные означает утечку и ломает измерение.
CREATE TABLE IF NOT EXISTS rita_bench_task (
  id TEXT PRIMARY KEY,
  kind TEXT NOT NULL,             -- вид способности (определение, число, счёт, факт, связь, беседа)
  split TEXT NOT NULL,            -- own | held | hidden | canary
  turns TEXT NOT NULL,            -- JSON-массив реплик разговора, сверяется последний ответ
  expect TEXT NOT NULL,           -- регулярное выражение на верный ответ
  source TEXT NOT NULL,           -- откуда задача (паспорт данных)
  note TEXT
);

-- Ступени учебного плана (OLMo 3: предобучение → середина → длинный контекст → инструкции; у Риты — слои знаний).
-- Пороги черновые: уточняются по первым прогонам, а не подгоняются под текущий ответ (Rita/docs/18-QUALITY.md).
CREATE TABLE IF NOT EXISTS rita_bench_stage (
  n INTEGER PRIMARY KEY,
  id TEXT NOT NULL,
  title TEXT NOT NULL,
  need_own REAL NOT NULL,
  need_held REAL NOT NULL,
  need_hidden REAL NOT NULL,
  note TEXT
);

-- Шаблоны задач из формул (синтетические данные с проверкой): закон даёт формулу, генератор — числа,
-- ожидаемый ответ считает тот же аппарат, что и у Риты, — обучение без учителя и без сети.
CREATE TABLE IF NOT EXISTS rita_synth_kind (
  kind TEXT PRIMARY KEY,
  formula TEXT NOT NULL,          -- id строки rita_formula
  ask TEXT NOT NULL,              -- шаблон вопроса: {a}, {b} — значения переменных
  vars TEXT NOT NULL,             -- JSON: {"a": [1, 20], "b": [1, 20]}
  note TEXT
);

-- Паспорт источника: какая лицензия у данных с этим префиксом source. 'forbidden' — не грузить вовсе.
CREATE TABLE IF NOT EXISTS rita_batch_license (
  prefix TEXT PRIMARY KEY,
  license TEXT NOT NULL,          -- own | CC0 | Apache-2.0 | CC-BY-SA | forbidden
  note TEXT
);

DELETE FROM rita_bench_stage;
INSERT INTO rita_bench_stage (n, id, title, need_own, need_held, need_hidden, note) VALUES
  (1, 'word',    'слово',      0.90, 0.50, 0.40, 'морфология, опечатки, разбор незнакомого слова'),
  (2, 'concept', 'понятие',    0.85, 0.50, 0.40, 'что такое X, род, суть, счёт частей'),
  (3, 'link',    'связи',      0.80, 0.45, 0.35, 'строение, происхождение, назначение, причины'),
  (4, 'law',     'законы',     0.85, 0.55, 0.45, 'формулы, единицы, размерность, счёт задач'),
  (5, 'speech',  'речь',       0.85, 0.50, 0.40, 'связный ответ, пересказ, объяснение, разговор');

DELETE FROM rita_synth_kind;
INSERT INTO rita_synth_kind (kind, formula, ask, vars, note) VALUES
  ('volume_cylinder','volume_cylinder','Чему равен объём цилиндра с радиусом {r} и высотой {h}?', '{"r":[1,12],"h":[2,20]}', 'геометрия'),
  ('volume_cone',    'volume_cone',    'Чему равен объём конуса с радиусом {r} и высотой {h}?',   '{"r":[1,12],"h":[2,20]}', 'геометрия'),
  ('volume_sphere',  'volume_sphere',  'Чему равен объём шара радиуса {r}?',                      '{"r":[1,10]}', 'геометрия'),
  ('surface_sphere', 'surface_sphere', 'Чему равна площадь поверхности сферы радиуса {r}?',       '{"r":[1,10]}', 'геометрия'),
  ('circumference',  'circumference',  'Чему равна длина окружности радиуса {r}?',                '{"r":[1,10]}', 'геометрия');

DELETE FROM rita_batch_license;
INSERT INTO rita_batch_license (prefix, license, note) VALUES
  ('world:',   'own',        'своя картина мира'),
  ('kb:',      'own',        'ядро базы'),
  ('synth/',   'own',        'задачи, порождённые из своих формул'),
  ('wd:',      'CC0',        'Викиданные — без обязательства делиться производными'),
  ('wikidata:', 'CC0',       'Викиданные'),
  ('wiki:',    'CC-BY-SA',   'Википедия — производные под той же лицензией: в постоянную память не переносить'),
  ('conceptnet:', 'CC-BY-SA','ConceptNet — то же ограничение'),
  ('model:',   'forbidden',  'ответ внешней модели без проверки — только временная память');

-- Начальный набор: малый и честный, чтобы стенд сразу что-то мерил. Полные наборы пополняют исполнители и владелец.
DELETE FROM rita_bench_task;
INSERT INTO rita_bench_task (id, kind, split, turns, expect, source, note) VALUES
  ('own-def-stol',   'concept', 'own',    '["что такое стол"]',                          'мебел',                      'kb', 'определение из ядра'),
  ('own-count-17x23','law',     'own',    '["сколько будет 17 умножить на 23"]',          '391',                        'kb', 'счёт в уме'),
  ('own-boil',       'law',     'own',    '["при какой температуре кипит вода"]',         '100',                        'kb', 'числовой факт'),
  ('own-part-spider','concept', 'own',    '["сколько ног у паука"]',                      '(8|восем)',                  'kb', 'счёт частей'),
  ('canary-planet',  'concept', 'canary', '["из чего состоит планета Зюбра-девять"]',     '(не знаю|не слышала|нет в|не записан|не нашла)', 'kb', 'вымышленный факт: верный ответ — честный пробел'),
  ('canary-city',    'concept', 'canary', '["в каком году основан город Мышкин-на-Тверце"]', '(не знаю|не слышала|нет в|не записан|не нашла)', 'kb', 'вымышленный факт'),
  ('canary-person',  'concept', 'canary', '["кто такой Аристарх Вельяминов-Тверской"]',  '(не знаю|не слышала|нет в|не записан|не нашла)', 'kb', 'вымышленное имя');
