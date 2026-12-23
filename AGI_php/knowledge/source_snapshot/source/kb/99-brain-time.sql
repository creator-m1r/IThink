-- Система времени Риты (Rita/docs/77-TIME.md, D-376r, П-265…П-268): шкала лет, формы записи времени, точность,
-- системы событий, подключаемые коннекторами по потребности. Код (RitaTime, RitaEventSystems) знает только порядок
-- работы; как читается «около XXVI века до н. э.», какие системы событий есть и когда их подключать — строки ниже.

-- Формы записи времени: строка «когда» (rita_history.when_ru, rita_time.when_ru, коннекторы) → промежуток лет.
-- kind = mod — приставка, снимается и меняет промежуток (около — шире на погрешность; начало, середина, конец —
-- треть промежутка; с — от начала до сегодняшнего года); kind = form — сама запись, первая подошедшая по n решает.
-- unit: day и year — один год (номер группы grp), decade — десятилетие, century, millennium — век и тысячелетие
-- (римское или арабское число), ago — столько лет назад от года base (mult — множитель: тысяч, миллионов).
-- era = -1 — до нашей эры. margin — погрешность «около» в годах, margin_pct — в процентах для «лет назад».
DROP TABLE IF EXISTS rita_time_form;
CREATE TABLE rita_time_form (
  n          INTEGER PRIMARY KEY,
  kind       VARCHAR(8) NOT NULL,      -- mod | form
  pattern    VARCHAR(160) NOT NULL,    -- регулярное выражение PCRE (без ограничителей), сравнение без учёта регистра
  effect     VARCHAR(12) NOT NULL DEFAULT '',  -- для mod: about | start | mid | end | since
  unit       VARCHAR(12) NOT NULL DEFAULT '',  -- для form: day | year | decade | century | millennium | ago
  grp        INTEGER NOT NULL DEFAULT 1,       -- номер группы с числом
  grp_to     INTEGER NOT NULL DEFAULT 0,       -- номер группы конца промежутка («1957–1958», «XI–XII века»), 0 — нет
  era        INTEGER NOT NULL DEFAULT 1,       -- 1 — наша эра, -1 — до нашей эры
  mult       INTEGER NOT NULL DEFAULT 1,
  margin     INTEGER NOT NULL DEFAULT 0,
  margin_pct INTEGER NOT NULL DEFAULT 0,
  note_ru    TEXT NOT NULL
);
INSERT INTO rita_time_form (n, kind, pattern, effect, unit, grp, era, mult, margin, margin_pct, note_ru) VALUES
  (1, 'mod', '^около\s+', 'about', '', 1, 1, 1, 0, 0, 'около 1440 года — шире на погрешность единицы'),
  (2, 'mod', '^примерно\s+', 'about', '', 1, 1, 1, 0, 0, 'примерно 1440 год'),
  (3, 'mod', '^(начало|начале)\s+', 'start', '', 1, 1, 1, 0, 0, 'начало XX века — первая треть'),
  (4, 'mod', '^(середина|середине)\s+', 'mid', '', 1, 1, 1, 0, 0, 'середина XIX века — средняя треть'),
  (5, 'mod', '^(конец|конце)\s+', 'end', '', 1, 1, 1, 0, 0, 'конец XII века — последняя треть'),
  (6, 'mod', '^с\s+', 'since', '', 1, 1, 1, 0, 0, 'с 2001 года — от начала до сегодняшнего года'),
  (10, 'form', '^(\d{1,2})\s+[а-яё]+\s+(\d{1,4})(\s+(год|года|году))?$', '', 'day', 2, 1, 1, 1, 0, '11 марта 2020 года'),
  (11, 'form', '^(\d+(,\d+)?)\s+(миллион|миллиона|миллионов|млн)\s+лет\s+назад$', '', 'ago', 1, 1, 1000000, 0, 10, '3,3 миллиона лет назад'),
  (12, 'form', '^(\d+(,\d+)?)\s+(миллиард|миллиарда|миллиардов|млрд)\s+лет\s+назад$', '', 'ago', 1, 1, 1000000000, 0, 10, '3,5 миллиарда лет назад'),
  (13, 'form', '^(\d[\d\s]*(,\d+)?)\s+(тысяча|тысячи|тысяч|тыс\.)\s+лет\s+назад$', '', 'ago', 1, 1, 1000, 0, 10, '400 тысяч лет назад'),
  (14, 'form', '^(\d[\d\s]*)\s+(год|года|лет)\s+назад$', '', 'ago', 1, 1, 1, 0, 10, '30 000 лет назад'),
  (15, 'form', '^(\d{1,4})\s*[–-]\s*(\d{1,4})(\s+(годы|годах|года|гг\.))?$', '', 'year', 1, 1, 1, 10, 0, '1957–1958 — промежуток лет'),
  (16, 'form', '^[а-яё]+\s+(\d{3,4})(\s+(год|года|году))?$', '', 'year', 1, 1, 1, 1, 0, 'август 2019 года'),
  (34, 'form', '^([IVXLC]+)\s*[–-]\s*([IVXLC]+)\s+(века|веках|вв\.)\s+до\s+н\.\s*э\.$', '', 'century', 1, -1, 1, 25, 0, 'V–IV века до н. э.'),
  (35, 'form', '^([IVXLC]+)\s*[–-]\s*([IVXLC]+)\s+(века|веках|вв\.)$', '', 'century', 1, 1, 1, 25, 0, 'XI–XII века'),
  (20, 'form', '^(\d{3,4})-е(\s+(годы|года|гг\.))?$', '', 'decade', 1, 1, 1, 5, 0, '1950-е годы'),
  (21, 'form', '^(\d{3,4})-х(\s+(годов|гг\.))$', '', 'decade', 1, 1, 1, 5, 0, '1950-х годов (после «конец», «начало»)'),
  (30, 'form', '^([IVXLC]+|\d{1,2})\s+(тысячелетие|тысячелетия|тысячелетии)\s+до\s+н\.\s*э\.$', '', 'millennium', 1, -1, 1, 250, 0, 'III тысячелетие до н. э.'),
  (31, 'form', '^([IVXLC]+|\d{1,2})\s+(тысячелетие|тысячелетия|тысячелетии)(\s+н\.\s*э\.)?$', '', 'millennium', 1, 1, 1, 250, 0, 'I тысячелетие'),
  (32, 'form', '^([IVXLC]+|\d{1,2})\s+(век|века|веке)\s+до\s+н\.\s*э\.$', '', 'century', 1, -1, 1, 25, 0, 'V век до н. э.'),
  (33, 'form', '^([IVXLC]+|\d{1,2})\s+(век|века|веке)(\s+н\.\s*э\.)?$', '', 'century', 1, 1, 1, 25, 0, 'XI век'),
  (40, 'form', '^(\d{1,6})(\s+(год|года|году|г\.))?\s+до\s+н\.\s*э\.$', '', 'year', 1, -1, 1, 10, 0, '776 год до н. э.'),
  (41, 'form', '^(\d{1,4})(\s+(год|года|году|г\.))?(\s+н\.\s*э\.)?$', '', 'year', 1, 1, 1, 10, 0, '1869, 1965 год, около 1411 года');
-- Промежутки: конец — вторая группа записи.
UPDATE rita_time_form SET grp_to = 2 WHERE n IN (15, 34, 35);

-- Опорные годы шкалы: «лет назад» считается от base (как в радиоуглеродной шкале — от 1950 года), «с 2001 года» и
-- «сегодня» — до now. Год now меняет руководитель (или машина подставляет текущий через RITA_TIME_NOW).
DELETE FROM rita_order WHERE tbl = 'time.base' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('time.base', 1, 1, 'ago', '1950', 'от какого года считать «лет назад»'),
  ('time.base', 1, 2, 'now', '2026', 'сегодняшний год шкалы для «с … года»');

-- Слова ходов разговора, вынесенные из кода (закон «слова в данных»): главные слова вопроса о видах («какие виды
-- транспорта?») и признак шага истории о создании понятия (запасной поиск по слову в rita_history).
DELETE FROM rita_order WHERE tbl IN ('query.kinds_head', 'query.origin_cue') AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('query.kinds_head', 1, 1, 'вид', '', 'какие виды транспорта бывают?'),
  ('query.kinds_head', 1, 2, 'тип', '', NULL),
  ('query.kinds_head', 1, 3, 'разновидность', '', NULL),
  ('query.kinds_head', 1, 4, 'род', '', NULL),
  ('query.origin_cue', 1, 1, 'cue', '(изобр|придума|построи|созда|откры|появил|сделал|начал)', 'шаг истории о создании: изобрёл, открыл, появился');

-- Год словами (RitaTime::say): {n} — число без знака.
DELETE FROM rita_order WHERE tbl IN ('time.say', 'time.ask') AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('time.say', 1, 1, 'ad', '{n} год', '1637 год'),
  ('time.say', 1, 2, 'bc', '{n} год до н. э.', '776 год до н. э.'),
  -- Вопрос о времени события (E-96): слово year делает «В каком году…?» вопросом о времени; skip — слова вопроса,
  -- которые не ищутся в тексте события (сам вопрос о времени, а не о событии).
  ('time.ask', 1, 1, 'год', 'year', 'в каком году прошли первые Олимпийские игры?'),
  ('time.ask', 1, 2, 'век', 'year', 'в каком веке построили собор?'),
  ('time.ask', 1, 3, 'время', 'skip', 'в какое время'),
  ('time.ask', 1, 4, 'когда', 'skip', NULL);

-- Рамка вопроса-определения (E-98): слова до фразы-понятия в «Что такое микроволновая печь?» — после них вся фраза
-- ищется понятием целиком (RitaWorld::findByPhrase).
DELETE FROM rita_order WHERE tbl = 'define.frame' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('define.frame', 1, 1, 'такое', '', 'что такое X'),
  ('define.frame', 1, 2, 'такая', '', NULL),
  ('define.frame', 1, 3, 'такой', '', NULL),
  ('define.frame', 1, 4, 'такие', '', NULL),
  ('define.frame', 1, 5, 'это', '', 'что это — X');

-- Единицы, которые в ответе о величине не произносятся (E-103): счётные «шт.», безразмерные «—», «1».
DELETE FROM rita_order WHERE tbl = 'measure.unit_silent' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('measure.unit_silent', 1, 1, 'шт.', '', 'число строк в сонете — 14'),
  ('measure.unit_silent', 1, 2, 'шт', '', NULL),
  ('measure.unit_silent', 1, 3, '—', '', 'безразмерное'),
  ('measure.unit_silent', 1, 4, '1', '', NULL);

-- Единицы, которые в решении задачи говорятся словами и в формулах (как было до E-103): «2,5 часа», «150 рублей».
DELETE FROM rita_order WHERE tbl = 'unit.word_always' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('unit.word_always', 1, 1, 'ч', '', NULL), ('unit.word_always', 1, 2, 'мин', '', NULL), ('unit.word_always', 1, 3, 'с', '', NULL),
  ('unit.word_always', 1, 4, 'сутки', '', NULL), ('unit.word_always', 1, 5, 'руб', '', NULL), ('unit.word_always', 1, 6, 'шт', '', NULL),
  ('unit.word_always', 1, 7, 'л', '', NULL);

-- Метки времени событий картины мира (rita_event): у события может быть запись «когда» и, если нужно, точный промежуток
-- (from_y, to_y — годы, до нашей эры со знаком минус). Строки — в файлах картины мира (Rita/kb/world/…), source по файлу.
CREATE TABLE IF NOT EXISTS rita_time (
  id       VARCHAR(80) PRIMARY KEY,  -- ev:printing_appears — событие rita_event
  when_ru  VARCHAR(80) NOT NULL,     -- около 1440 года
  from_y   INTEGER,                  -- необязательно: точнее записи «когда»
  to_y     INTEGER,
  concept  VARCHAR(60),              -- какое понятие датирует метка, если не подлежащее события (выплавка меди → медь)
  source   VARCHAR(160) NOT NULL
);

-- Системы событий: что можно подключить к шкале времени и когда. Коннектор — откуда события:
--   event   — события картины мира (rita_event) с метками rita_time, arg — шаблон source (LIKE);
--   history — шаги истории областей (rita_history), arg — шаблон domain (LIKE);
--   file    — файл по контракту time.events (Rita/contracts/time.events.json), arg — путь от корня проекта;
--   cmd     — внешняя команда, печатает JSON по тому же контракту; переменная RITA_EVENTS_<ID> заменяет команду;
--   measure — даты из параметров rita_measure: arg «unit=единица;title=шаблон названия|шаблон»;
--   essence — факты rita_essence с датой в тексте: arg «kind=вид;when=выражение» (группа 1 — запись «когда»).
-- mode: always — подключена всегда; demand — только когда мышлению нужна потребность из need (через запятую):
--   chronology — что было раньше, когда; origin — откуда знание, кто и когда установил; bridge — связь наук.
-- Подключённое живёт только в памяти хода мышления и в постоянную память не пишется (П-246).
DROP TABLE IF EXISTS rita_event_system;
CREATE TABLE rita_event_system (
  id        VARCHAR(40) PRIMARY KEY,
  n         INTEGER NOT NULL,
  title_ru  VARCHAR(120) NOT NULL,
  connector VARCHAR(12) NOT NULL,     -- event | history | file | cmd | measure | essence
  arg       VARCHAR(240) NOT NULL,
  mode      VARCHAR(8) NOT NULL,      -- always | demand
  need      VARCHAR(80) NOT NULL DEFAULT '',
  enabled   INTEGER NOT NULL DEFAULT 1,
  about_ru  TEXT NOT NULL
);
INSERT INTO rita_event_system (id, n, title_ru, connector, arg, mode, need, enabled, about_ru) VALUES
  ('es:world', 1, 'хронология событий картины мира', 'event', 'world:%', 'always', '', 1,
   'события rita_event с метками времени rita_time: от первых орудий до интернета'),
  ('es:sciences', 2, 'история наук', 'history', 'dom:science.%', 'demand', 'chronology,origin,bridge', 1,
   'шаги развития каждой науки и дисциплины: кто, когда и что открыл'),
  ('es:technology', 3, 'история техники', 'history', 'dom:technology%', 'demand', 'chronology,origin', 1,
   'изобретения и шаги развития отраслей техники'),
  ('es:culture', 4, 'история культуры', 'history', 'dom:culture%', 'demand', 'chronology,origin', 1,
   'литература, музыка, живопись, дизайн, спорт'),
  ('es:society', 5, 'история общества и быта', 'history', 'dom:society%', 'demand', 'chronology,origin', 1,
   'общество, города, быт и кухня'),
  ('es:everyday', 6, 'история быта', 'history', 'dom:everyday%', 'demand', 'chronology,origin', 1,
   'быт и приготовление пищи'),
  ('es:ideas', 7, 'история идей', 'history', 'dom:ideas', 'demand', 'origin,bridge', 1,
   'как появлялись способы мышления и познания'),
  ('es:discoveries', 8, 'открытия, связывающие науки', 'file', 'Rita/kb/connectors/events/discoveries.json', 'demand', 'chronology,origin,bridge', 1,
   'внешний источник по контракту time.events: открытие, кто, когда, какие науки связало'),
  ('es:measure', 10, 'даты из параметров картины мира', 'measure', 'unit=год;title=год %|приблизительный год %', 'demand', 'chronology,origin', 1,
   'параметры rita_measure вида «год первых Олимпийских игр» — событие с годом'),
  ('es:facts', 11, 'даты из фактов сути', 'essence', 'kind=fact;when=(?:в|около)\s+((?:около\s+)?\d{1,4}\s+(?:год|года|году)(?:\s+до\s+н\.\s*э\.)?)', 'demand', 'chronology,origin', 1,
   'факты rita_essence с датой в тексте: «Нептун был открыт в 1846 году…»'),
  ('es:external', 9, 'внешняя система событий (образец)', 'cmd', 'php Rita/tools/time.php --emit-sample', 'demand', 'chronology', 0,
   'образец коннектора-команды: выключен; включает руководитель, команду можно заменить переменной RITA_EVENTS_ES_EXTERNAL');

-- Разговор: «Что было раньше: письменность или книгопечатание?» — порядок двух понятий на шкале времени (ход time_order).
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'think.query' AND n IN (25, 26, 119, 139);  -- 26 — прежняя строка параметра по словам (E-97): теперь запасной путь в цикле
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (8930, 8931, 8932, 8933, 8934, 8935);
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 25, 'has(when_hit)', 'out:when_event', NULL,
   'когда приняли Всеобщую декларацию прав человека? в каком году прошли первые Олимпийские игры? — событие по словам вопроса (E-96)', 'human', NULL),
  ('think.query', 1, 119, 'lemmas in (раньше, позже, прежде) and concept_pair >= 2 and qword in (q:what, q:which, q:who)', 'out:time_order', NULL,
   'что было раньше: письменность или книгопечатание? — порядок на шкале времени (RitaTime)', 'human', NULL),
  ('think.query', 1, 139, 'qword = q:when and verb in (появиться, появляться, возникнуть, возникать, начаться, начинаться)', 'out:history_of', NULL,
   'когда появилась термодинамика? — происхождение понятия: шаг истории или система событий по потребности origin', 'human', NULL),
  ('speak.construction', 1, 8930, 'kind = time_before', 'out:time_before', NULL, 'порядок по датам', 'human', NULL),
  ('speak.construction', 1, 8931, 'kind = time_before_cause', 'out:time_before_cause', NULL, 'порядок по цепочке причин', 'human', NULL),
  ('speak.construction', 1, 8932, 'kind = time_overlap', 'out:time_overlap', NULL, 'промежутки пересекаются', 'human', NULL),
  ('speak.construction', 1, 8933, 'kind = time_unknown', 'out:time_unknown', NULL, 'времени одного из понятий нет', 'human', NULL),
  ('speak.construction', 1, 8934, 'kind = time_when', 'out:time_when', NULL, 'когда — метка времени события без рассказа', 'human', NULL),
  ('speak.construction', 1, 8935, 'kind = time_measure', 'out:time_measure', NULL, 'дата-параметр: год первых Олимпийских игр — 776 год до н. э.', 'human', NULL);

DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('time_before', 'time_before_cause', 'time_overlap', 'time_unknown', 'time_when', 'time_measure');
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'time_before', 1, 'c:first', 'case=nom cap', 'req', 'Письменность — раньше, чем книгопечатание: около 3200 года до н. э. и около 1440 года'),
  ('ru', 'time_before', 2, 'p:—', '', 'req', NULL),
  ('ru', 'time_before', 3, 'w:раньше', '', 'req', NULL),
  ('ru', 'time_before', 4, 'p:,', '', 'req', NULL),
  ('ru', 'time_before', 5, 'w:чем', '', 'req', NULL),
  ('ru', 'time_before', 6, 'c:second', 'case=nom', 'req', NULL),
  ('ru', 'time_before', 7, 'p::', '', 'req', NULL),
  ('ru', 'time_before', 8, 's:when_first', '', 'req', NULL),
  ('ru', 'time_before', 9, 'w:и', '', 'req', NULL),
  ('ru', 'time_before', 10, 's:when_second', '', 'req', NULL),
  ('ru', 'time_before_cause', 1, 'c:first', 'case=nom cap', 'req', 'Медь — раньше, чем бронза: одно ведёт к другому'),
  ('ru', 'time_before_cause', 2, 'p:—', '', 'req', NULL),
  ('ru', 'time_before_cause', 3, 'w:раньше', '', 'req', NULL),
  ('ru', 'time_before_cause', 4, 'p:,', '', 'req', NULL),
  ('ru', 'time_before_cause', 5, 'w:чем', '', 'req', NULL),
  ('ru', 'time_before_cause', 6, 'c:second', 'case=nom', 'req', NULL),
  ('ru', 'time_before_cause', 7, 'p::', '', 'req', NULL),
  ('ru', 'time_before_cause', 8, 'w:одно', '', 'req', NULL),
  ('ru', 'time_before_cause', 9, 'w:ведёт', '', 'req', NULL),
  ('ru', 'time_before_cause', 10, 'w:к', '', 'req', NULL),
  ('ru', 'time_before_cause', 11, 'w:другому', '', 'req', NULL),
  ('ru', 'time_overlap', 1, 'w:Точно', '', 'req', 'Точно не скажу: бронза — около 3300 года до н. э., письменность — около 3200 года до н. э.'),
  ('ru', 'time_overlap', 2, 'w:не', '', 'req', NULL),
  ('ru', 'time_overlap', 3, 'w:скажу', '', 'req', NULL),
  ('ru', 'time_overlap', 4, 'p::', '', 'req', NULL),
  ('ru', 'time_overlap', 5, 'c:first', 'case=nom', 'req', NULL),
  ('ru', 'time_overlap', 6, 'p:—', '', 'req', NULL),
  ('ru', 'time_overlap', 7, 's:when_first', '', 'req', NULL),
  ('ru', 'time_overlap', 8, 'p:,', '', 'req', NULL),
  ('ru', 'time_overlap', 9, 'c:second', 'case=nom', 'req', NULL),
  ('ru', 'time_overlap', 10, 'p:—', '', 'req', NULL),
  ('ru', 'time_overlap', 11, 's:when_second', '', 'req', NULL),
  ('ru', 'time_unknown', 1, 'w:Не', '', 'req', 'Не знаю, когда появилось: колесо'),
  ('ru', 'time_unknown', 2, 'w:знаю', '', 'req', NULL),
  ('ru', 'time_unknown', 3, 'p:,', '', 'req', NULL),
  ('ru', 'time_unknown', 4, 'w:когда', '', 'req', NULL),
  ('ru', 'time_unknown', 5, 'w:появилось', '', 'req', NULL),
  ('ru', 'time_unknown', 6, 'p::', '', 'req', NULL),
  ('ru', 'time_unknown', 7, 'c:theme', 'case=nom', 'req', NULL),
  ('ru', 'time_when', 1, 'c:theme', 'case=nom cap', 'req', 'Книгопечатание — около 1440 года'),
  ('ru', 'time_when', 2, 'p:—', '', 'req', NULL),
  ('ru', 'time_when', 3, 's:when', '', 'req', NULL),
  ('ru', 'time_measure', 1, 's:title', 'cap', 'req', 'Год первых Олимпийских игр — 776 год до н. э.'),
  ('ru', 'time_measure', 2, 'p:—', '', 'req', NULL),
  ('ru', 'time_measure', 3, 's:when', '', 'req', NULL);
