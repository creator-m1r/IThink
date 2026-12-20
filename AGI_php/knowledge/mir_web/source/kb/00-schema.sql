-- Рита — база знаний. Схема (MySQL на сервере; тот же SQL читает SQLite при сборке снимка для приложения).
--
-- Рита — автономная ИИ-модель будущего, работающая по новым принципам: понимает размеры, собирает постройку,
-- проверяет правила и учится примерами; переводит речь и короткую команду («бр осн 200x150x12; отв 4 ø9 угл 15»)
-- в точные команды ядра САПР.
-- Это не нейросеть-«чёрный ящик», а сортировщик на базе данных:
--   знания      — команды ядра, их параметры, словарь (слова, сокращения, русский и английский), подсказки — здесь;
--   ход разбора — стадии (rita_stage) и их настройки (rita_param): что Рита делает с фразой и в каком порядке;
--   веса        — линейная модель «признак → цель» (rita_weight — заданные вручную, rita_weight_learn — выученные
--                 поправки): дообучается по примерам и журналу опыта на компьютере пользователя, без дата-центров;
--   вычисление  — JavaScript (Rita/js/): одно ядро в браузере, в приложении и на телефоне;
--   сервер      — PHP (Rita/brain/): отдаёт снимок базы, принимает примеры и поправки весов, хранит их в MySQL.
--
-- Совместимость MySQL и SQLite: ключи — VARCHAR(n), без AUTO_INCREMENT и без вторичных индексов (таблицы небольшие,
-- ядро JavaScript читает их целиком), данные — REPLACE INTO.

CREATE TABLE IF NOT EXISTS rita_meta (
  k VARCHAR(40) PRIMARY KEY,
  v TEXT
);

-- Команды языка Риты (RCL): что умеет ядро САПР через Риту.
CREATE TABLE IF NOT EXISTS rita_command (
  name     VARCHAR(20) PRIMARY KEY,   -- box, cylinder, hole…
  kind     VARCHAR(12) NOT NULL,      -- create | feature | combine | transform | scene | ui | none
  title_ru VARCHAR(60) NOT NULL,      -- «Брус»
  help_ru  TEXT NOT NULL,             -- что делает (для подсказки рассуждающей модели и лаборатории)
  kernel   VARCHAR(80),               -- операции ядра, в которые переводится (для справки)
  ord      INTEGER NOT NULL DEFAULT 0,-- порядок в справке
  example_ru  TEXT,                   -- образец фразы, которую Рита понимает наверняка (инструкция модели и агенту)
  example_rcl TEXT                    -- та же команда записью RCL
);

-- Типы значений параметров: как ядро читает значение.
CREATE TABLE IF NOT EXISTS rita_value_type (
  name    VARCHAR(20) PRIMARY KEY,    -- len, int, angle, vec2, vec3, pts, steps, thread, body, bodies, name, flag, enum:<набор>
  help_ru TEXT NOT NULL
);

-- Параметры команд.
CREATE TABLE IF NOT EXISTS rita_slot (
  command  VARCHAR(20) NOT NULL,
  slot     VARCHAR(20) NOT NULL,      -- d, h, size, body…
  type     VARCHAR(20) NOT NULL,      -- rita_value_type.name
  need     VARCHAR(10),               -- группа обязательности: из группы нужен хотя бы один (NULL — необязательный)
  dflt     VARCHAR(40),               -- значение по умолчанию (в записи RCL)
  ord      INTEGER NOT NULL DEFAULT 0,-- порядок: раньше — получает «голое» число первым
  title_ru VARCHAR(80) NOT NULL,
  PRIMARY KEY (command, slot)
);

-- Значения перечислений: face → top, bottom…
CREATE TABLE IF NOT EXISTS rita_enum_value (
  enum     VARCHAR(12) NOT NULL,      -- face, axis, layout, alayout, edges, open, plane, view, mat, flag
  value    VARCHAR(20) NOT NULL,
  title_ru VARCHAR(60) NOT NULL,
  PRIMARY KEY (enum, value)
);

-- Составные значения: одно значение фразы — сразу несколько параметров («Ø40×120» у цилиндра — d и h).
CREATE TABLE IF NOT EXISTS rita_slot_combo (
  command  VARCHAR(20) NOT NULL,
  val_kind VARCHAR(12) NOT NULL,      -- вид значения из разбора чисел: vec2, vec3, dlen…
  slots    VARCHAR(40) NOT NULL,      -- параметры через запятую, по порядку чисел значения
  w        REAL NOT NULL DEFAULT 1,
  PRIMARY KEY (command, val_kind)
);

-- Какой вид значения какому типу параметра подходит и насколько.
CREATE TABLE IF NOT EXISTS rita_type_fit (
  val_kind VARCHAR(12) NOT NULL,      -- num, int, vec2, vec3, pt2, pt3, pts, thread, count, angle, dlen
  type     VARCHAR(20) NOT NULL,
  w        REAL NOT NULL,
  PRIMARY KEY (val_kind, type)
);

-- Словарь: форма слова (или сочетание слов) → понятие с весом. Понятия различаются по началу имени:
--   cmd:<команда>  — слово команды («отверстие», «сверли», «отв»);
--   part:<лемма>   — название детали («плита», «стойка»): имя тела и подсказка команды (веса part:… → cmd:…);
--   cue:<…>        — подсказка параметра («диаметр», «высотой», «гл»): в какой параметр — rita_cue_slot;
--   cnt:<…>        — счётное слово после числа («3 ряда», «4 штуки»): тоже подсказка, но к числу перед ним;
--   shape:<…>      — форма-прилагательное («круглый», «прямоугольный»): подсказка команды, не опора;
--   dir:, lay:, axis:, plane:, view:, mat:, flag:, open: — значения перечислений (rita_enum_map);
--   prep:<роль>    — предлог: роль ссылки на тело («на», «с», «из») — rita_ref_role;
--   noise          — слово без смысла для построения («создай», «затем»).
-- mode: stem — совпадение основы (все падежи; основу считает ядро тем же разбором, что у фраз), prefix — слово
-- начинается с основы («сверл» — сверли, сверлим, сверловка), exact — слово целиком (сокращения, формы числа).
CREATE TABLE IF NOT EXISTS rita_lexeme (
  form    VARCHAR(60) NOT NULL,
  concept VARCHAR(40) NOT NULL,
  w       REAL NOT NULL DEFAULT 1,
  mode    VARCHAR(8) NOT NULL DEFAULT 'stem',
  lang    VARCHAR(4) NOT NULL DEFAULT 'ru', -- ru | en | abbr
  PRIMARY KEY (form, concept)
);

-- Подсказка → параметр команды: «длина» у бруса — l, у цилиндра — h; «толщина» у бруса — h, у оболочки — wall.
-- command '*' — у любой команды, у которой есть такой параметр.
CREATE TABLE IF NOT EXISTS rita_cue_slot (
  cue     VARCHAR(20) NOT NULL,       -- cue:<…>
  command VARCHAR(20) NOT NULL,
  slot    VARCHAR(20) NOT NULL,
  w       REAL NOT NULL,
  PRIMARY KEY (cue, command, slot)
);

-- Слово-перечисление → значение параметра: «сверху» (dir:top) у отверстия — face=top, у оболочки — open=top, у вида —
-- view=top, у скругления — edges=top. Какой параметр получит значение, решает команда.
CREATE TABLE IF NOT EXISTS rita_enum_map (
  concept VARCHAR(40) NOT NULL,
  enum    VARCHAR(12) NOT NULL,
  value   VARCHAR(20) NOT NULL,
  PRIMARY KEY (concept, enum)
);

-- Понятие, которое само задаёт значение параметра: «в начале координат» (cue:origin) — at=0,0,0.
CREATE TABLE IF NOT EXISTS rita_const (
  concept VARCHAR(40) NOT NULL,
  slot    VARCHAR(20) NOT NULL,
  value   VARCHAR(40) NOT NULL,
  PRIMARY KEY (concept, slot)
);

-- Роль ссылки на тело по предлогу перед ней: «на основание» у цилиндра — on, у отверстия — body; «с основанием» у
-- объединения — with; «из корпуса» у вычитания — body. command '*' — для всех команд.
CREATE TABLE IF NOT EXISTS rita_ref_role (
  command VARCHAR(20) NOT NULL,
  prep    VARCHAR(10) NOT NULL,       -- роль предлога (prep:<роль>) или none — без предлога
  slot    VARCHAR(20) NOT NULL,
  w       REAL NOT NULL,
  PRIMARY KEY (command, prep, slot)
);

-- Веса линейной модели: признак → цель (cmd:<команда> — выбор команды; slot:<команда>.<параметр> — выбор параметра
-- для значения). Счёт = Σ значение признака × (вес + выученная поправка).
CREATE TABLE IF NOT EXISTS rita_weight (
  feature VARCHAR(80) NOT NULL,
  target  VARCHAR(40) NOT NULL,
  w       REAL NOT NULL,
  PRIMARY KEY (feature, target)
);

-- Выученные поправки весов (дообучение по примерам и журналу). Отдельно от заданных вручную: обновление базы знаний
-- их не затирает. scope: global — общие для всех (сервер), device — этого компьютера.
CREATE TABLE IF NOT EXISTS rita_weight_learn (
  feature VARCHAR(80) NOT NULL,
  target  VARCHAR(40) NOT NULL,
  scope   VARCHAR(10) NOT NULL DEFAULT 'global',
  delta   REAL NOT NULL,
  n       INTEGER NOT NULL DEFAULT 0, -- сколько раз поправлялся
  at      VARCHAR(40),
  PRIMARY KEY (feature, target, scope)
);

-- Выученные слова (дообучение): отдельно от словаря базы знаний, как и поправки весов.
CREATE TABLE IF NOT EXISTS rita_lexeme_learn (
  form    VARCHAR(60) NOT NULL,
  concept VARCHAR(40) NOT NULL,
  w       REAL NOT NULL DEFAULT 1,
  mode    VARCHAR(8) NOT NULL DEFAULT 'stem',
  lang    VARCHAR(4) NOT NULL DEFAULT 'ru',
  scope   VARCHAR(10) NOT NULL DEFAULT 'global',
  at      VARCHAR(40),
  PRIMARY KEY (form, concept, scope)
);

-- Стадии разбора: что Рита делает с фразой и в каком порядке (их исполняет ядро JavaScript; описание — для
-- лаборатории и для того, кто будет менять ход разбора).
CREATE TABLE IF NOT EXISTS rita_stage (
  seq     INTEGER PRIMARY KEY,
  name    VARCHAR(30) NOT NULL,
  note_ru TEXT NOT NULL
);

-- Настройки разбора: пороги, затухание подсказки с расстоянием, скорость обучения. Меняются без правки кода.
CREATE TABLE IF NOT EXISTS rita_param (
  k       VARCHAR(40) PRIMARY KEY,
  v       REAL NOT NULL,
  note_ru TEXT
);

CREATE TABLE IF NOT EXISTS rita_param_override (
  k VARCHAR(80) PRIMARY KEY,
  v DOUBLE NOT NULL,
  revision INTEGER NOT NULL,
  actor VARCHAR(100) NOT NULL,
  updated_at VARCHAR(40) NOT NULL
);

-- Справочники для перевода в операции ядра.
CREATE TABLE IF NOT EXISTS rita_material (
  name     VARCHAR(20) PRIMARY KEY,   -- значение appearance ядра: steel, aluminum…
  title_ru VARCHAR(60) NOT NULL
);
CREATE TABLE IF NOT EXISTS rita_thread (
  size      VARCHAR(8) PRIMARY KEY,   -- M8
  clearance REAL NOT NULL,            -- отверстие под болт (ISO 273, средний ряд), мм
  tap       REAL NOT NULL             -- сверло под резьбу, мм
);
CREATE TABLE IF NOT EXISTS rita_unit (
  form   VARCHAR(20) PRIMARY KEY,     -- мм, см, m, in, дюйм…
  factor REAL NOT NULL                -- во сколько мм
);
CREATE TABLE IF NOT EXISTS rita_numword (
  form  VARCHAR(20) PRIMARY KEY,      -- «четыре», «четырьмя», «four»
  value REAL NOT NULL
);

-- Примеры: фраза → ожидаемые команды RCL (по одной в строке). Источник: kb (написаны вручную), journal (журнал опыта
-- Риты), agent, user. По ним учатся веса и меряется точность.
CREATE TABLE IF NOT EXISTS rita_example (
  id     VARCHAR(40) PRIMARY KEY,
  text   TEXT NOT NULL,
  expect TEXT NOT NULL,
  src    VARCHAR(12) NOT NULL DEFAULT 'kb',
  tags   VARCHAR(120),
  at     VARCHAR(40)
);

-- Журнал дообучения: каждое изменение веса — с примером и причиной (видно, чему и почему научилась Рита).
CREATE TABLE IF NOT EXISTS rita_learn_log (
  id      VARCHAR(40) PRIMARY KEY,
  at      VARCHAR(40) NOT NULL,
  example VARCHAR(40),
  feature VARCHAR(80) NOT NULL,
  target  VARCHAR(40) NOT NULL,
  delta   REAL NOT NULL,
  why     TEXT
);

-- Опыт пользователей сайта (сервер): оценки работы Риты, заметки (текст, голос, снимок сцены, ссылка), примеры — на разбор
-- человеком и агентом; status — new | seen | used (стало примером, словом, весом) | rejected.
CREATE TABLE IF NOT EXISTS rita_feedback (
  id         VARCHAR(40) PRIMARY KEY,
  at         VARCHAR(40) NOT NULL,
  user_id    VARCHAR(160),
  kind       VARCHAR(12) NOT NULL,     -- rating | note | example
  episode_at VARCHAR(40),
  request    TEXT,
  score      INTEGER,
  comment    TEXT,
  correction TEXT,                     -- верные команды RCL (исправление человека или пример)
  note_kind  VARCHAR(12),              -- text | voice | screenshot | link
  text       TEXT,
  url        TEXT,
  image      LONGTEXT,                 -- снимок сцены data:image/…;base64
  status     VARCHAR(12) NOT NULL DEFAULT 'new'
);

-- Какие оценки уже превратились в вопросы: фоновые отражения опыта не должны каждый час повторно накручивать счётчик.
CREATE TABLE IF NOT EXISTS rita_feedback_reflection (
  feedback_id VARCHAR(40) PRIMARY KEY,
  processed_at VARCHAR(40) NOT NULL,
  action      VARCHAR(12) NOT NULL DEFAULT 'question'
);

-- Зрение Риты (Rita/docs/14-SKILLS.md): образцы «фото → эскиз», которые человек отправил для обучения.
-- Уменьшенное фото, настройки распознавания, итог (габарит, отверстия, предупреждения) и элементы эскиза; позже —
-- класс узла и исправления человека (этап Ф4: веса классов учатся по этим образцам).
CREATE TABLE IF NOT EXISTS rita_photo (
  id         VARCHAR(40) PRIMARY KEY,
  at         VARCHAR(40) NOT NULL,
  user_id    VARCHAR(160),
  name       VARCHAR(200),             -- имя файла фото
  summary    TEXT,                     -- «Деталь 300 × 200 мм: 4 прям., 0 дуг; отверстия: Ø40, Ø40»
  params     TEXT,                     -- JSON: известный размер, что это за размер, чувствительность, подробность
  result     TEXT,                     -- JSON: габарит, масштаб, контур, отверстия, предупреждения
  entities   LONGTEXT,                 -- JSON: элементы эскиза в мм
  label      VARCHAR(80),              -- класс узла (рама, двигатель, редуктор…) — ставит человек или Рита (Ф4)
  correction TEXT,                     -- исправление человека (JSON или текст)
  image      LONGTEXT,                 -- уменьшенное фото data:image/jpeg;base64
  status     VARCHAR(12) NOT NULL DEFAULT 'new'
);

-- ── Инженерное понимание (docs/ai-cad/autonomous/16-RITA.md, «Инженерная логика») ───────────────────────────────
-- Роль детали по её названию: как она стоит и на что опирается. По ролям Рита проверяет план любой модели:
-- столешница и полка лежат (тонкая сторона — по Z), боковина и стенка стоят, ножка и стойка — длинной стороной вверх;
-- столешница — на ножках, ножки — под ней, ничто не висит в воздухе и не протыкает соседа.
CREATE TABLE IF NOT EXISTS rita_part_role (
  part    VARCHAR(40) PRIMARY KEY,    -- название детали в именительном падеже: столешница, ножка, боковина
  role    VARCHAR(12) NOT NULL,       -- top (верх на опорах) | shelf (лежит) | side (стоит, тонкая — по X) | back (стоит,
                                      -- тонкая — по Y) | post (стойка, длинная — по Z) | beam (связь) | base (основание)
  note_ru TEXT
);

-- Изделия: человек называет изделие («стол 1200×800, высота 750») — Рита знает, из чего оно состоит, и строит его
-- по схеме сама, без модели. Схема — команды RCL с выражениями в {…} от параметров изделия; строка с « @k=0..{n-1}» —
-- одинаковые детали в точках (параметр k).
CREATE TABLE IF NOT EXISTS rita_product (
  name     VARCHAR(40) PRIMARY KEY,   -- стол, верстак, табурет…
  title_ru VARCHAR(80) NOT NULL,
  words    TEXT NOT NULL,             -- слова и сочетания, по которым узнаётся (точные формы через запятую)
  dims     VARCHAR(20) NOT NULL,      -- куда ложатся размеры «A×B×C» из фразы: L,W,H
  defaults TEXT NOT NULL,             -- параметры по умолчанию: L=1200;W=700;H=750;t=25
  template TEXT NOT NULL,             -- схема: команды RCL по строкам
  help_ru  TEXT
);

-- Параметры изделия, которые человек называет словами: «высота 750», «столешница 40 мм», «с четырьмя полками».
CREATE TABLE IF NOT EXISTS rita_product_param (
  product  VARCHAR(40) NOT NULL,
  param    VARCHAR(12) NOT NULL,
  cues     TEXT NOT NULL,             -- начала слов-подсказок через запятую: высот, столешниц
  pick     VARCHAR(8) NOT NULL DEFAULT 'after', -- after — число после подсказки, before — перед ней («четырьмя полками»)
  min_v    REAL,
  max_v    REAL,
  title_ru VARCHAR(80) NOT NULL,
  PRIMARY KEY (product, param)
);

-- Инженерный разум (D-30, docs/ai-cad/autonomous/16-RITA.md, «Мозг инженера»).
-- Род изделия: от кого наследует схему и параметры (стул — табурет со спинкой), семейство (ножки, короб, круглое…) и
-- назначение — по нему Рита узнаёт изделие, даже если его не назвали («где хранить книги» → стеллаж).
CREATE TABLE IF NOT EXISTS rita_product_kind (
  name    VARCHAR(40) PRIMARY KEY,    -- изделие из rita_product
  base    VARCHAR(40),                -- родитель: свои параметры и схема поверх его; «...» в схеме — схема родителя
  family  VARCHAR(20),                -- legs | carcass | bench | box | frame | round | form | machine
  purpose TEXT                        -- назначение: сочетания начал слов через запятую («хран книг,для книг»)
);

-- Модули изделия: «с ящиком», «на колёсах», «со спинкой». Подключаются словами из фразы («без …» — нет).
-- sets — параметры модуля и правка параметров изделия (выражения); template — строки схемы поверх изделия;
-- drop — детали схемы, которые модуль заменяет (имена через запятую); qty — параметр «сколько» («с двумя ящиками»).
CREATE TABLE IF NOT EXISTS rita_option (
  scope    VARCHAR(40) NOT NULL,      -- изделие (и все его потомки) или семейство
  name     VARCHAR(40) NOT NULL,
  words    TEXT NOT NULL,             -- начала слов и сочетаний через запятую
  sets     TEXT,                      -- k=выражение;… — до значений по умолчанию изделия
  template TEXT,
  drop_parts TEXT,
  qty      VARCHAR(12),
  help_ru  TEXT,
  PRIMARY KEY (scope, name)
);

-- Инженерные правила: условие (выражение от параметров изделия) больше нуля — замечание и совет. Так Рита оценивает
-- свою конструкцию: прогиб полок, место для ног, тонкие ножки, край фланца. В тексте {выражение} — значение.
CREATE TABLE IF NOT EXISTS rita_rule (
  id        VARCHAR(40) PRIMARY KEY,
  scope     VARCHAR(40) NOT NULL,     -- изделие (и потомки), семейство или модуль «opt:<имя>»
  cond      TEXT NOT NULL,
  level     VARCHAR(8) NOT NULL DEFAULT 'warn', -- warn — замечание, info — пояснение
  msg_ru    TEXT NOT NULL,
  advice_ru TEXT
);

-- ── Разум Риты на сервере (D-32, Rita/brain/learning/RitaMind.php): самообучение и оценка опыта ─────────────────────
-- Изделия, которые Рита выучила из построек и ответов людей и агентов. Оценка опытом: «верно» / «не то» по запросам
-- с этим изделием; проверенное (trusted) уходит в снимок базы всем, отклонённое (rejected) — нет.
CREATE TABLE IF NOT EXISTS rita_product_learn (
  name     VARCHAR(40) PRIMARY KEY,
  title_ru VARCHAR(80) NOT NULL,
  words    TEXT NOT NULL,
  dims     VARCHAR(20) NOT NULL,
  defaults TEXT NOT NULL,
  template TEXT NOT NULL,             -- «...» — схема родителя (base)
  help_ru  TEXT,
  base     VARCHAR(40),
  family   VARCHAR(20),
  purpose  TEXT,
  src      VARCHAR(12) NOT NULL DEFAULT 'user',   -- user | agent | answer | model | web (найдено Ритой, D-34)
  author   VARCHAR(160),
  at       VARCHAR(40) NOT NULL,
  good     INTEGER NOT NULL DEFAULT 0,  -- «верно» по запросам с этим изделием
  bad      INTEGER NOT NULL DEFAULT 0,  -- «не то»
  confirms INTEGER NOT NULL DEFAULT 1,  -- сколько раз разные люди и агенты учили то же изделие
  status   VARCHAR(12) NOT NULL DEFAULT 'new'     -- new | trusted | rejected
);

-- Вопросы Риты — пробелы в знаниях: незнакомое изделие или слово, запрос, построенный не так. Одинаковые вопросы
-- копятся (n); ответить может любой вошедший — ответ «как табурет, высота 420» становится изделием.
CREATE TABLE IF NOT EXISTS rita_question (
  id       VARCHAR(80) PRIMARY KEY,   -- kind:subject
  at       VARCHAR(40) NOT NULL,
  kind     VARCHAR(20) NOT NULL,      -- unknown_product | unknown_word | failed | size
  subject  VARCHAR(160) NOT NULL,
  ask_ru   TEXT NOT NULL,
  options  TEXT,                      -- JSON: варианты ответа
  request  TEXT,                      -- последний запрос, где возник вопрос
  n        INTEGER NOT NULL DEFAULT 1,
  answer   TEXT,
  answered_by VARCHAR(160),
  answered_at VARCHAR(40),
  status   VARCHAR(12) NOT NULL DEFAULT 'open'    -- open | answered | closed
);

-- Журнал разума: что Рита решила сама — выучила, доверила всем, отклонила, спросила.
CREATE TABLE IF NOT EXISTS rita_mind_log (
  id      VARCHAR(40) PRIMARY KEY,
  at      VARCHAR(40) NOT NULL,
  action  VARCHAR(20) NOT NULL,       -- learn | confirm | trust | reject | ask | answer | reflect
  subject VARCHAR(160),
  detail  TEXT
);

-- Исправление по правилу (D-30): сработало правило — Рита может сама поправить параметры изделия (sets — выражения
-- от параметров, как в rita_option.sets) и пересобрать схему, пока замечаний не останется («улучшить»).
CREATE TABLE IF NOT EXISTS rita_rule_fix (
  id   VARCHAR(40) PRIMARY KEY,         -- rita_rule.id
  sets TEXT NOT NULL                    -- k=выражение;… — новые значения параметров
);

-- Автономная работа Риты (D-33, Rita/js/rita-auto.mjs, Rita/brain/api/RitaTasks.php): задача и дерево хода.
-- Задачу исполняют страница (приложение, сайт) и Rita/tools/worker.mjs; сервер хранит. place — server | device.
CREATE TABLE IF NOT EXISTS rita_task (
  id          VARCHAR(60) PRIMARY KEY,
  owner_id    VARCHAR(160),
  text        TEXT NOT NULL,
  status      VARCHAR(12) NOT NULL DEFAULT 'queued', -- queued | running | paused | waiting | done | failed | stopped
  limits_json TEXT,                        -- { minutes, variants, patience, ideas }
  state_json  LONGTEXT,                    -- состояние исполнителя: очередь вариантов, лучший, сколько времени ушло
  best_json   TEXT,                        -- { node, score }
  result_json LONGTEXT,                    -- { rcl, node, score, variants, minutes } или { error }
  at          VARCHAR(40) NOT NULL,
  updated_at  VARCHAR(40) NOT NULL,
  place       VARCHAR(10) NOT NULL DEFAULT 'server',
  project     VARCHAR(80),
  executor    VARCHAR(80),                 -- кто исполняет (страница, рабочий процесс)
  executor_token VARCHAR(128)              -- секрет аренды исполнителя; не выдаётся в task
);
CREATE TABLE IF NOT EXISTS rita_task_node (
  id        VARCHAR(80) PRIMARY KEY,       -- <задача>-<номер>
  task_id   VARCHAR(60) NOT NULL,
  parent_id VARCHAR(80),
  seq       INTEGER NOT NULL,
  at        VARCHAR(40) NOT NULL,
  kind      VARCHAR(12) NOT NULL,          -- intake | variant | idea | question | result | note
  title     TEXT,
  status    VARCHAR(12),
  score     REAL,
  data_json LONGTEXT
);
CREATE INDEX IF NOT EXISTS rita_task_owner ON rita_task(owner_id, status);
CREATE INDEX IF NOT EXISTS rita_task_node_task ON rita_task_node(task_id, seq);

-- Источник выученного знания (D-34, Rita/js/rita-research.mjs, RitaMind.php): откуда Рита взяла знание —
-- статья, найденная ею самой и подтверждённая человеком, или ссылка агента. kind — product | word | rule.
CREATE TABLE IF NOT EXISTS rita_knowledge_source (
  kind        VARCHAR(12) NOT NULL,
  name        VARCHAR(160) NOT NULL,
  source_name VARCHAR(80),                 -- «Википедия», «страница»
  title       VARCHAR(300),
  url         TEXT NOT NULL,
  quote       TEXT,                        -- выписка, по которой выучено (до 600 знаков)
  author      VARCHAR(160),                -- кто подтвердил
  at          VARCHAR(40) NOT NULL,
  PRIMARY KEY (kind, name)
);

-- Родовые слова определений (D-34, rita-research.mjs): «Кушетка — ложе на ножках…» → на что похоже: кровать. Слово
-- в начальной форме (выписка ищет и его формы); w — сила подсказки (изделие, названное прямо, сильнее).
CREATE TABLE IF NOT EXISTS rita_genus (
  word    VARCHAR(40) NOT NULL,
  product VARCHAR(40) NOT NULL,
  w       REAL NOT NULL DEFAULT 1,
  PRIMARY KEY (word, product)
);

-- Реестр описывает только идентификаторы доверенных обработчиков, определённых в PHP.
-- Путь к коду и исполняемый код в базе не хранятся.
CREATE TABLE IF NOT EXISTS rita_algorithm (
  id VARCHAR(80) PRIMARY KEY,
  kind VARCHAR(40) NOT NULL,
  title_ru VARCHAR(200) NOT NULL,
  description TEXT NOT NULL
);

-- Каждая пара алгоритм/версия сохраняется отдельно; публикация не означает активацию.
CREATE TABLE IF NOT EXISTS rita_algorithm_version (
  algorithm_id VARCHAR(80) NOT NULL,
  version VARCHAR(40) NOT NULL,
  hash VARCHAR(64) NOT NULL,
  source TEXT NOT NULL,
  author VARCHAR(160) NOT NULL,
  created_at VARCHAR(40) NOT NULL,
  state VARCHAR(20) NOT NULL,
  data_json TEXT NOT NULL,
  checks_json TEXT NOT NULL,
  PRIMARY KEY (algorithm_id, version),
  FOREIGN KEY (algorithm_id) REFERENCES rita_algorithm(id)
);

CREATE TABLE IF NOT EXISTS rita_algorithm_dependency (
  algorithm_id VARCHAR(80) NOT NULL,
  version VARCHAR(40) NOT NULL,
  dependency_id VARCHAR(80) NOT NULL,
  dependency_version VARCHAR(40) NOT NULL,
  PRIMARY KEY (algorithm_id, version, dependency_id, dependency_version),
  FOREIGN KEY (algorithm_id, version) REFERENCES rita_algorithm_version(algorithm_id, version),
  FOREIGN KEY (dependency_id, dependency_version) REFERENCES rita_algorithm_version(algorithm_id, version)
);

-- События хранятся отдельными строками, включая события одной версии в разное время.
CREATE TABLE IF NOT EXISTS rita_algorithm_audit (
  id VARCHAR(80) PRIMARY KEY,
  algorithm_id VARCHAR(80) NOT NULL,
  version VARCHAR(40),
  action VARCHAR(40) NOT NULL,
  actor VARCHAR(160) NOT NULL,
  occurred_at VARCHAR(40) NOT NULL,
  detail_json TEXT NOT NULL,
  FOREIGN KEY (algorithm_id) REFERENCES rita_algorithm(id),
  FOREIGN KEY (algorithm_id, version) REFERENCES rita_algorithm_version(algorithm_id, version)
);

-- Активный указатель: одна подтверждённая версия на алгоритм. Переключение выполняется одной транзакцией
-- вместе с состояниями версий и событием аудита; при отказе записи прежний указатель остаётся.
CREATE TABLE IF NOT EXISTS rita_algorithm_active (
  algorithm_id VARCHAR(80) PRIMARY KEY,
  version VARCHAR(40) NOT NULL,
  version_hash VARCHAR(64) NOT NULL,
  handler_version VARCHAR(40) NOT NULL,
  handler_hash VARCHAR(64) NOT NULL,
  generation INTEGER NOT NULL,
  previous_version VARCHAR(40),
  actor VARCHAR(160) NOT NULL,
  activated_at VARCHAR(40) NOT NULL,
  FOREIGN KEY (algorithm_id) REFERENCES rita_algorithm(id),
  FOREIGN KEY (algorithm_id, version) REFERENCES rita_algorithm_version(algorithm_id, version)
);

CREATE TABLE IF NOT EXISTS rita_algorithm_draft (
  algorithm_id VARCHAR(128) NOT NULL,
  version VARCHAR(40) NOT NULL,
  content TEXT NOT NULL,
  content_hash VARCHAR(64) NOT NULL,
  author VARCHAR(160) NOT NULL,
  created_at VARCHAR(32) NOT NULL,
  PRIMARY KEY (algorithm_id, version)
);

CREATE TABLE IF NOT EXISTS rita_algorithm_example_run (
  id VARCHAR(32) PRIMARY KEY,
  algorithm_id VARCHAR(128) NOT NULL,
  version VARCHAR(40) NOT NULL,
  draft_hash VARCHAR(64) NOT NULL,
  handler_version VARCHAR(40) NOT NULL,
  handler_hash VARCHAR(64) NOT NULL,
  result_json TEXT NOT NULL
);

-- Реестр версий админ-панели (этап 42, Rita/brain/knowledge/registry/RitaVersions.php): алгоритм или настройка с версией,
-- состоянием, hash, источником и автором. Изменение состояния всегда оставляет строку в rita_version_log.
CREATE TABLE IF NOT EXISTS rita_version (
  id         VARCHAR(60) PRIMARY KEY,
  kind       VARCHAR(16) NOT NULL,        -- algorithm | setting
  name       VARCHAR(160) NOT NULL,       -- имя алгоритма или настройки
  label      VARCHAR(40) NOT NULL,        -- версия (1.4.0)
  state      VARCHAR(16) NOT NULL,        -- draft | active | retired
  hash       VARCHAR(64) NOT NULL,
  source     VARCHAR(300) NOT NULL,       -- файл, коммит или правило, откуда версия
  author     VARCHAR(160) NOT NULL,
  at         VARCHAR(40) NOT NULL,
  updated_at VARCHAR(40) NOT NULL
);

-- Реестр связей: from зависит от to. critical — зависимость критична; state — закрыта ли сверка (open | closed).
-- to может отсутствовать в реестре: impact покажет это как missing и запретит изменение до устранения.
CREATE TABLE IF NOT EXISTS rita_version_link (
  id       VARCHAR(60) PRIMARY KEY,
  from_id  VARCHAR(60) NOT NULL,
  to_id    VARCHAR(60) NOT NULL,
  kind     VARCHAR(16) NOT NULL,          -- depends | uses | extends
  critical INTEGER NOT NULL DEFAULT 0,
  state    VARCHAR(16) NOT NULL DEFAULT 'open',
  note     VARCHAR(400),
  author   VARCHAR(160) NOT NULL,
  at       VARCHAR(40) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_version_log (
  id      VARCHAR(60) PRIMARY KEY,
  at      VARCHAR(40) NOT NULL,
  action  VARCHAR(24) NOT NULL,           -- create | link | link-state | change | bulk-apply | bulk-rejected
  subject VARCHAR(60),
  detail  TEXT,
  author  VARCHAR(160) NOT NULL
);

-- Индексы реестра (этап 51): страницы версий и связей и обход большого графа влияния читают по ключу, а не
-- сканируют всю таблицу. Порядок в индексах совпадает с ORDER BY at, id, поэтому выдача страниц устойчива.
CREATE INDEX IF NOT EXISTS rita_version_at ON rita_version(at, id);
CREATE INDEX IF NOT EXISTS rita_version_kind_state ON rita_version(kind, state, at);
CREATE INDEX IF NOT EXISTS rita_version_name ON rita_version(name, label);
CREATE INDEX IF NOT EXISTS rita_version_link_to ON rita_version_link(to_id, at, id);
CREATE INDEX IF NOT EXISTS rita_version_link_from ON rita_version_link(from_id, at, id);
CREATE INDEX IF NOT EXISTS rita_version_link_triplet ON rita_version_link(from_id, to_id, kind);
CREATE INDEX IF NOT EXISTS rita_version_link_critical ON rita_version_link(critical, state, to_id);
CREATE INDEX IF NOT EXISTS rita_version_log_subject ON rita_version_log(subject, at, id);
CREATE INDEX IF NOT EXISTS rita_version_log_at ON rita_version_log(at, id);

-- Manifest доверенных артефактов (этап 43, Rita/brain/knowledge/registry/RitaDrift.php): файл относительно корня, sha256 его
-- содержимого, версия, состояние и источник. Drift считается сравнением записи с настоящим файлом (и живой
-- инвентаризацией обработчиков); при расхождении активный manifest не переписывается молча — только rebaseline.
CREATE TABLE IF NOT EXISTS rita_manifest (
  id         VARCHAR(60) PRIMARY KEY,
  kind       VARCHAR(16) NOT NULL,        -- artifact | handler
  name       VARCHAR(160) NOT NULL,       -- имя артефакта или Класс::метод
  version    VARCHAR(40) NOT NULL,        -- версия вида 1.4.0
  file       VARCHAR(300) NOT NULL,       -- путь относительно корня репозитория
  hash       VARCHAR(64) NOT NULL,        -- sha256 зафиксированного файла
  state      VARCHAR(16) NOT NULL DEFAULT 'draft', -- draft | active | retired
  source     VARCHAR(300) NOT NULL,       -- коммит, релиз или правило, откуда доверие
  author     VARCHAR(160) NOT NULL,
  at         VARCHAR(40) NOT NULL,
  updated_at VARCHAR(40) NOT NULL
);

CREATE TABLE IF NOT EXISTS rita_manifest_log (
  id      VARCHAR(60) PRIMARY KEY,
  at      VARCHAR(40) NOT NULL,
  action  VARCHAR(24) NOT NULL,           -- register | activate | rebaseline | retire | check | schedule-*
  subject VARCHAR(60),
  detail  TEXT,
  author  VARCHAR(160) NOT NULL
);

-- Плановые проверки целостности (этап 44, Rita/brain/knowledge/registry/RitaIntegrity.php): прогон сверки manifest с настоящими
-- файлами. Запускает вызывающий (человек, cron, планировщик) через API; сервер фоновый процесс не поднимает.
-- run_key — ключ идемпотентности: повтор с тем же ключом возвращает записанный прогон, а не создаёт новый.
CREATE TABLE IF NOT EXISTS rita_integrity_run (
  id           VARCHAR(60) PRIMARY KEY,
  seq          INTEGER NOT NULL,
  at           VARCHAR(40) NOT NULL,
  trigger_kind VARCHAR(16) NOT NULL,      -- manual | schedule
  scope        VARCHAR(16) NOT NULL,      -- active | draft | retired | all
  run_key      VARCHAR(120) UNIQUE,
  fingerprint  VARCHAR(64) NOT NULL,      -- sha256 сверенных записей и фактических hash
  status       VARCHAR(16) NOT NULL,      -- match | drift | missing
  checked      INTEGER NOT NULL,
  matched      INTEGER NOT NULL,
  drifted      INTEGER NOT NULL,
  missing      INTEGER NOT NULL,
  source       VARCHAR(300) NOT NULL,
  author       VARCHAR(160) NOT NULL,
  schedule_id  VARCHAR(60)
);
CREATE INDEX IF NOT EXISTS rita_integrity_run_at ON rita_integrity_run(at);
CREATE INDEX IF NOT EXISTS rita_integrity_run_scope ON rita_integrity_run(scope);

CREATE TABLE IF NOT EXISTS rita_integrity_item (
  id            VARCHAR(60) PRIMARY KEY,
  run_id        VARCHAR(60) NOT NULL,
  manifest_id   VARCHAR(60),
  kind          VARCHAR(16) NOT NULL,
  name          VARCHAR(160) NOT NULL,
  version       VARCHAR(40) NOT NULL,
  file          VARCHAR(300) NOT NULL,
  recorded_hash VARCHAR(64),
  actual_hash   VARCHAR(64),
  status        VARCHAR(16) NOT NULL,     -- match | drift | missing
  reasons       TEXT,
  at            VARCHAR(40) NOT NULL
);
CREATE INDEX IF NOT EXISTS rita_integrity_item_run ON rita_integrity_item(run_id);

CREATE TABLE IF NOT EXISTS rita_integrity_schedule (
  id               VARCHAR(60) PRIMARY KEY,
  name             VARCHAR(160) NOT NULL UNIQUE,
  scope            VARCHAR(16) NOT NULL DEFAULT 'active',
  interval_minutes INTEGER NOT NULL,
  enabled          INTEGER NOT NULL DEFAULT 1,
  next_due_at      VARCHAR(40) NOT NULL,
  last_run_at      VARCHAR(40),
  last_run_id      VARCHAR(60),
  author           VARCHAR(160) NOT NULL,
  at               VARCHAR(40) NOT NULL,
  updated_at       VARCHAR(40) NOT NULL
);
CREATE INDEX IF NOT EXISTS rita_integrity_schedule_due ON rita_integrity_schedule(enabled, next_due_at);

-- Журнал миграции схемы реестра (этап 58, Rita/brain/infra/RitaSchema.php): каждый прогон, который что-то добавил
-- или сменил hash файла схемы, оставляет hash, источник, автора, время и список действий. Повтор с тем же hash
-- строку не добавляет — миграция идемпотентна, данные и выученный слой не пересоздаются.
CREATE TABLE IF NOT EXISTS rita_schema_migration (
  id      VARCHAR(60) PRIMARY KEY,
  version INTEGER NOT NULL,
  name    VARCHAR(80) NOT NULL,
  hash    VARCHAR(64) NOT NULL,
  source  VARCHAR(300) NOT NULL,
  author  VARCHAR(160) NOT NULL,
  at      VARCHAR(40) NOT NULL,
  detail  TEXT
);
