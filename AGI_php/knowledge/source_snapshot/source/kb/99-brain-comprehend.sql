-- Понимание как конструкция (Rita/docs/39-COMPREHEND.md, решения D-250r…): коннекторы представлений, память
-- конструкций, разбор реплики на части-намерения, ответ «как поняла». Код — Rita/brain/language/understanding/RitaComprehend.php,
-- RitaConnect.php. Строки общих таблиц ветвлений — с последней цифрой исполнителя 7 (tools/integrate/executors.json).

-- Коннектор: сущность ↔ её представление в слое. Слой — язык (ru, en), символьная запись (sym), графическая (glyph).
CREATE TABLE IF NOT EXISTS rita_connector (
  concept VARCHAR(40) NOT NULL,     -- сущность: op:plus, op:eq, num:0, var:x
  layer   VARCHAR(12) NOT NULL,     -- ru | en | sym | glyph
  form    VARCHAR(60) NOT NULL,     -- запись в слое: «плюс», «plus», «+», «+»
  n       INTEGER NOT NULL DEFAULT 1,   -- порядок: первая форма слоя — основная
  note_ru TEXT,
  PRIMARY KEY (concept, layer, form)
);

-- Память конструкций: устройство понятого текста без чисел и имён и алгоритм, которым его решили.
CREATE TABLE IF NOT EXISTS rita_construct (
  sig      VARCHAR(16) NOT NULL PRIMARY KEY,   -- подпись устройства: назначения слов и роли по предложениям
  shape    TEXT NOT NULL,                      -- само устройство: «E:owner A N E:obj | ?q:howmany …»
  template TEXT NOT NULL,                      -- текст с переменными #1…, @имя
  plan     TEXT NOT NULL,                      -- JSON: сущности с ролями, связи, что значат числа
  solver   VARCHAR(80),                        -- алгоритм решения: algo:<рамка>, problem:<законы>, rule:<правило>, mind:<вид>
  seen     INTEGER NOT NULL DEFAULT 1,
  solved   INTEGER NOT NULL DEFAULT 0,
  source   VARCHAR(120),
  first_at VARCHAR(20),
  last_at  VARCHAR(20)
);

-- Самопроверка: какой алгоритм на какой конструкции какую проверку не прошёл (или человек сказал «неверно» — human).
CREATE TABLE IF NOT EXISTS rita_construct_issue (
  sig        VARCHAR(16) NOT NULL,
  solver     VARCHAR(80) NOT NULL,
  check_name VARCHAR(20) NOT NULL,   -- unexplained | stale | negative | fraction | disagree | human
  n          INTEGER NOT NULL DEFAULT 1,
  last_at    VARCHAR(20),
  PRIMARY KEY (sig, solver, check_name)
);

DELETE FROM rita_connector;
INSERT INTO rita_connector (concept, layer, form, n, note_ru) VALUES
  ('op:plus', 'ru', 'плюс', 1, 'сложение'), ('op:plus', 'ru', 'прибавить', 2, NULL), ('op:plus', 'ru', 'сложить с', 3, NULL),
  ('op:plus', 'en', 'plus', 1, NULL), ('op:plus', 'en', 'add', 2, NULL), ('op:plus', 'sym', '+', 1, NULL), ('op:plus', 'glyph', '+', 1, NULL),
  ('op:minus', 'ru', 'минус', 1, 'вычитание'), ('op:minus', 'ru', 'отнять', 2, NULL), ('op:minus', 'ru', 'вычесть', 3, NULL),
  ('op:minus', 'en', 'minus', 1, NULL), ('op:minus', 'sym', '-', 1, NULL), ('op:minus', 'glyph', '−', 1, NULL),
  ('op:mul', 'ru', 'умножить на', 1, 'умножение'), ('op:mul', 'ru', 'умноженное на', 2, NULL), ('op:mul', 'ru', 'помножить на', 3, NULL), ('op:mul', 'ru', 'умножить', 4, NULL),
  ('op:mul', 'en', 'times', 1, NULL), ('op:mul', 'en', 'multiplied by', 2, NULL), ('op:mul', 'sym', '*', 1, NULL), ('op:mul', 'glyph', '·', 1, NULL),
  ('op:div', 'ru', 'разделить на', 1, 'деление'), ('op:div', 'ru', 'поделить на', 2, NULL), ('op:div', 'ru', 'деленное на', 3, NULL), ('op:div', 'ru', 'разделенное на', 4, NULL),
  ('op:div', 'en', 'divided by', 1, NULL), ('op:div', 'sym', '/', 1, NULL), ('op:div', 'glyph', '÷', 1, NULL),
  ('op:pow2', 'ru', 'в квадрате', 1, 'вторая степень'), ('op:pow2', 'en', 'squared', 1, NULL), ('op:pow2', 'sym', '^2', 1, NULL), ('op:pow2', 'glyph', '²', 1, NULL),
  ('op:pow3', 'ru', 'в кубе', 1, 'третья степень'), ('op:pow3', 'en', 'cubed', 1, NULL), ('op:pow3', 'sym', '^3', 1, NULL), ('op:pow3', 'glyph', '³', 1, NULL),
  ('op:pow', 'ru', 'в степени', 1, 'степень'), ('op:pow', 'en', 'to the power of', 1, NULL), ('op:pow', 'sym', '^', 1, NULL), ('op:pow', 'glyph', '^', 1, NULL),
  ('op:eq', 'ru', 'равно', 1, 'равенство'), ('op:eq', 'ru', 'равен', 2, NULL), ('op:eq', 'ru', 'равна', 3, NULL), ('op:eq', 'ru', 'равняется', 4, NULL),
  ('op:eq', 'en', 'equals', 1, NULL), ('op:eq', 'en', 'is equal to', 2, NULL), ('op:eq', 'sym', '=', 1, NULL), ('op:eq', 'glyph', '=', 1, NULL),
  ('op:lp', 'sym', '(', 1, 'открывающая скобка'), ('op:lp', 'glyph', '(', 1, NULL), ('op:lp', 'ru', 'скобка открывается', 1, NULL),
  ('op:rp', 'sym', ')', 1, 'закрывающая скобка'), ('op:rp', 'glyph', ')', 1, NULL), ('op:rp', 'ru', 'скобка закрывается', 1, NULL),
  ('num:0', 'ru', 'ноль', 1, 'число ноль'), ('num:0', 'ru', 'нуль', 2, NULL), ('num:0', 'ru', 'нулю', 3, NULL), ('num:0', 'ru', 'нуля', 4, NULL), ('num:0', 'ru', 'нулем', 5, NULL),
  ('num:0', 'en', 'zero', 1, NULL),
  ('num:1', 'en', 'one', 1, NULL), ('num:2', 'en', 'two', 1, NULL), ('num:3', 'en', 'three', 1, NULL), ('num:4', 'en', 'four', 1, NULL), ('num:5', 'en', 'five', 1, NULL),
  ('num:6', 'en', 'six', 1, NULL), ('num:7', 'en', 'seven', 1, NULL), ('num:8', 'en', 'eight', 1, NULL), ('num:9', 'en', 'nine', 1, NULL), ('num:10', 'en', 'ten', 1, NULL),
  ('var:x', 'ru', 'икс', 1, 'неизвестное'), ('var:x', 'ru', 'х', 2, NULL), ('var:x', 'en', 'x', 1, NULL), ('var:x', 'sym', 'x', 1, NULL), ('var:x', 'glyph', 'x', 1, NULL);

-- Часть реплики — намерение: по устройству части (числа, вопрос, повелительное, ритуал, формула, сущности).
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'comprehend.part';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('comprehend.part', 1, 7, 'has(ritual) and nums = 0 and entities = 0', 'out:ritual', NULL, 'приветствие, благодарность, прощание без сути', 'human', 'Привет!'),
  ('comprehend.part', 1, 17, 'formula = yes', 'out:task', NULL, 'формула или уравнение речью', 'human', 'x в квадрате минус 9 равно нулю'),
  ('comprehend.part', 1, 27, 'nums >= 1 and question = yes', 'out:task', NULL, 'вопрос с числами — задача', 'human', 'Сколько будет 2 плюс 2?'),
  ('comprehend.part', 1, 37, 'nums >= 1 and imper = yes', 'out:task', NULL, 'просьба с числами — задача', 'human', 'Найди площадь прямоугольника 4 на 5'),
  ('comprehend.part', 1, 47, 'nums >= 1', 'out:condition', NULL, 'сведения с числами — условие задачи', 'human', 'У Маши было 5 яблок.'),
  ('comprehend.part', 1, 57, 'question = yes', 'out:question', NULL, 'вопрос без чисел', 'human', 'Что такое стол?'),
  ('comprehend.part', 1, 67, 'imper = yes', 'out:command', NULL, 'просьба без чисел', 'human', 'Построй стол'),
  ('comprehend.part', 1, 77, '*', 'out:statement', NULL, 'повествование', 'human', 'Банкетка — скамья без спинки.');
REPLACE INTO rita_branch_active (tbl, version) VALUES ('comprehend.part', 1);

-- Ответ «как поняла»: намерение, сущности, величины, алгоритм — у каждого решения задачи.
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 4877;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'math_understood';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 4877, 'kind = math_understood', 'out:math_understood', NULL, 'как поняла задачу: намерение, величины, алгоритм', 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'math_understood', 1, 'w:Как', 'cap', 'req', 'Как поняла: величины: время — 2 часа; скорость — 80 км/ч; искомое: путь'),
  ('ru', 'math_understood', 2, 'w:поняла', '', 'req', NULL),
  ('ru', 'math_understood', 3, 'p::', '', 'req', NULL),
  ('ru', 'math_understood', 4, 's:text', '', 'req', NULL);

-- Оценка человеком последнего решения: слово оценки → wrong | right. Короткая реплика с таким словом после решения —
-- отзыв: «неверно» — алгоритм помечается ошибочным для этой конструкции и задача перерешивается без него.
DELETE FROM rita_order WHERE tbl = 'comprehend.verdict' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('comprehend.verdict', 1, 1, 'неверно', 'wrong', NULL), ('comprehend.verdict', 1, 2, 'неправильно', 'wrong', NULL),
  ('comprehend.verdict', 1, 3, 'ошибка', 'wrong', NULL), ('comprehend.verdict', 1, 4, 'ошиблась', 'wrong', NULL),
  ('comprehend.verdict', 1, 5, 'неправда', 'wrong', NULL), ('comprehend.verdict', 1, 6, 'перепроверь', 'wrong', NULL),
  ('comprehend.verdict', 1, 7, 'wrong', 'wrong', NULL),
  ('comprehend.verdict', 1, 11, 'верно', 'right', NULL), ('comprehend.verdict', 1, 12, 'правильно', 'right', NULL),
  ('comprehend.verdict', 1, 13, 'точно', 'right', NULL), ('comprehend.verdict', 1, 14, 'correct', 'right', NULL);

-- «Перепроверила» — перед ответом, решённым заново после отзыва «неверно».
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 4887;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'math_recheck';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 4887, 'kind = math_recheck', 'out:math_recheck', NULL, 'перерешено после отзыва «неверно»', 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'math_recheck', 1, 'w:Перепроверила', 'cap', 'req', 'Перепроверила другим способом');

-- «Верно» после решения: способ подтверждён.
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'math_confirmed';
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'math_confirmed', 1, 'w:Спасибо', 'cap', 'req', 'Спасибо, запомню этот способ'),
  ('ru', 'math_confirmed', 2, 'p:,', '', 'req', NULL),
  ('ru', 'math_confirmed', 3, 'w:запомню', '', 'req', NULL),
  ('ru', 'math_confirmed', 4, 'w:этот', '', 'req', NULL),
  ('ru', 'math_confirmed', 5, 'w:способ', '', 'req', NULL);

-- Лист разбора реплик (RitaBoard): разобранное и выводы блоков за всю переписку — основа контекста. Живая база
-- собеседника: в SQL-ветку не выгружается, не удаляется.
CREATE TABLE IF NOT EXISTS rita_board (
  session VARCHAR(80) NOT NULL,
  turn    INTEGER NOT NULL,
  n       INTEGER NOT NULL,
  kind    VARCHAR(40) NOT NULL,     -- sit | intent | segments | construct | solution | block:<блок>
  text    TEXT,                     -- текст части
  body    TEXT,                     -- разбор или вывод (JSON)
  at      VARCHAR(20),
  PRIMARY KEY (session, turn, n)
);

-- Карта человека (RitaPersonMap): рефлексия в свободное время по всей переписке — кто он, когда приходит, что ему нужно,
-- темы, как пишет, насколько понят, вероятные следующие запросы. Живая база, в SQL-ветку не выгружается.
CREATE TABLE IF NOT EXISTS rita_person_map (
  session VARCHAR(80) NOT NULL,
  k       VARCHAR(20) NOT NULL,     -- who | times | needs | topics | style | understood | expect
  v       TEXT NOT NULL,            -- JSON
  at      VARCHAR(20),
  PRIMARY KEY (session, k)
);

-- Индекс словоформ своего словаря (RitaWord): главная копия в базе, рабочая — одна на процесс в PHP; ключ состава —
-- rita_meta form_index_key, сверка — RitaWord::verifyIndex.
CREATE TABLE IF NOT EXISTS rita_form_index (
  form     VARCHAR(80) NOT NULL,
  n        INTEGER NOT NULL,
  lemma    VARCHAR(80) NOT NULL,
  pos      VARCHAR(8),
  gram     VARCHAR(20),
  paradigm VARCHAR(40),
  status   VARCHAR(16),
  gender   VARCHAR(4),
  PRIMARY KEY (form, n)
);

-- Понятия доли целого: спрошено одно из них (или его вид) — правило доли («какая часть бассейна наполнится»).
DELETE FROM rita_order WHERE tbl = 'comprehend.share' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('comprehend.share', 1, 1, 'obj:part_of_whole', 'share', NULL), ('comprehend.share', 1, 2, 'obj:share', 'share', NULL),
  ('comprehend.share', 1, 3, 'obj:part_notion', 'share', NULL);

-- Задача того же вида (D-253r): просьба — лемма каждой роли (task — что, give — действие): «дай ещё задачу», «придумай
-- похожую задачу», «составь такую же задачу».
DELETE FROM rita_order WHERE tbl = 'quiz.ask' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('quiz.ask', 1, 1, 'задача', 'task', NULL), ('quiz.ask', 1, 2, 'пример', 'task', NULL),
  ('quiz.ask', 1, 11, 'дать', 'give', NULL), ('quiz.ask', 1, 12, 'придумать', 'give', NULL), ('quiz.ask', 1, 13, 'составить', 'give', NULL),
  ('quiz.ask', 1, 14, 'задать', 'give', NULL), ('quiz.ask', 1, 15, 'хотеть', 'give', NULL), ('quiz.ask', 1, 16, 'давать', 'give', NULL);
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (5027, 5037, 4947, 4957);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('quiz_task', 'quiz_right', 'quiz_wrong', 'quiz_none');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 5027, 'kind = quiz_task', 'out:quiz_task', NULL, 'задача того же вида с другими условиями', 'human', NULL),
  ('speak.construction', 1, 5037, 'kind = quiz_right', 'out:quiz_right', NULL, 'ответ человека верный', 'human', NULL),
  ('speak.construction', 1, 4947, 'kind = quiz_wrong', 'out:quiz_wrong', NULL, 'ответ человека неверный', 'human', NULL),
  ('speak.construction', 1, 4957, 'kind = quiz_none', 'out:quiz_none', NULL, 'нет решённой задачи для образца', 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'quiz_task', 1, 'w:Задача', 'cap', 'req', 'Задача того же вида: … Реши сам — я проверю'),
  ('ru', 'quiz_task', 2, 'w:того', '', 'req', NULL), ('ru', 'quiz_task', 3, 'w:же', '', 'req', NULL), ('ru', 'quiz_task', 4, 'w:вида', '', 'req', NULL),
  ('ru', 'quiz_task', 5, 'p::', '', 'req', NULL), ('ru', 'quiz_task', 6, 's:task', '', 'req', NULL),
  ('ru', 'quiz_task', 7, 'w:Реши', 'cap', 'req', NULL), ('ru', 'quiz_task', 8, 'w:сам', '', 'req', NULL), ('ru', 'quiz_task', 9, 'p:—', '', 'req', NULL),
  ('ru', 'quiz_task', 10, 'w:я', '', 'req', NULL), ('ru', 'quiz_task', 11, 'w:проверю', '', 'req', NULL),
  ('ru', 'quiz_right', 1, 'w:Верно', 'cap', 'req', 'Верно! Ответ: …'), ('ru', 'quiz_right', 2, 'p:!', '', 'req', NULL),
  ('ru', 'quiz_right', 3, 'w:Ответ', 'cap', 'req', NULL), ('ru', 'quiz_right', 4, 'p::', '', 'req', NULL), ('ru', 'quiz_right', 5, 's:answer', '', 'req', NULL),
  ('ru', 'quiz_wrong', 1, 'w:Неверно', 'cap', 'req', 'Неверно. Правильно: …'), ('ru', 'quiz_wrong', 2, 'p:.', '', 'req', NULL),
  ('ru', 'quiz_wrong', 3, 'w:Правильно', 'cap', 'req', NULL), ('ru', 'quiz_wrong', 4, 'p::', '', 'req', NULL), ('ru', 'quiz_wrong', 5, 's:answer', '', 'req', NULL),
  ('ru', 'quiz_none', 1, 'w:Сначала', 'cap', 'req', 'Сначала дай мне задачу — я решу её и составлю похожую'),
  ('ru', 'quiz_none', 2, 'w:дай', '', 'req', NULL), ('ru', 'quiz_none', 3, 'w:мне', '', 'req', NULL), ('ru', 'quiz_none', 4, 'w:задачу', '', 'req', NULL),
  ('ru', 'quiz_none', 5, 'p:—', '', 'req', NULL), ('ru', 'quiz_none', 6, 'w:я', '', 'req', NULL), ('ru', 'quiz_none', 7, 'w:решу', '', 'req', NULL),
  ('ru', 'quiz_none', 8, 'w:её', '', 'req', NULL), ('ru', 'quiz_none', 9, 'w:и', '', 'req', NULL), ('ru', 'quiz_none', 10, 'w:составлю', '', 'req', NULL), ('ru', 'quiz_none', 11, 'w:похожую', '', 'req', NULL);

-- Цепочка задач (RitaComprehend::chain): связки шагов и ссылки на ответ прошлого шага.
DELETE FROM rita_order WHERE tbl IN ('chain.word', 'chain.ref') AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('chain.word', 1, 1, 'а потом', 'next', NULL), ('chain.word', 1, 2, 'потом', 'next', NULL), ('chain.word', 1, 3, 'а затем', 'next', NULL),
  ('chain.word', 1, 4, 'затем', 'next', NULL), ('chain.word', 1, 5, 'после этого', 'next', NULL), ('chain.word', 1, 6, 'and then', 'next', NULL),
  ('chain.ref', 1, 1, 'полученное число', 'answer', NULL), ('chain.ref', 1, 2, 'это число', 'answer', NULL), ('chain.ref', 1, 3, 'результат', 'answer', NULL),
  ('chain.ref', 1, 4, 'ответ', 'answer', NULL);

-- Действие перед числами (RitaConnect::prefixOps): «раздели 36 на 4», «вычти 3 из 10» (из, к — операнды меняются местами).
INSERT INTO rita_connector (concept, layer, form, n, note_ru) VALUES
  ('op:div', 'ru_verb', 'раздели', 1, 'раздели A на B'), ('op:div', 'ru_verb', 'подели', 2, NULL),
  ('op:mul', 'ru_verb', 'умножь', 1, 'умножь A на B'), ('op:mul', 'ru_verb', 'помножь', 2, NULL),
  ('op:plus', 'ru_verb', 'прибавь', 1, 'прибавь A к B'), ('op:plus', 'ru_verb', 'сложи', 2, NULL),
  ('op:minus', 'ru_verb', 'вычти', 1, 'вычти A из B'), ('op:minus', 'ru_verb', 'отними', 2, NULL),
  ('op:minus', 'ru_swap', 'из', 1, 'вычти A из B — B − A'), ('op:plus', 'ru_swap', 'к', 1, 'прибавь A к B — B + A');

-- О собеседнике (RitaThink::aboutPerson): глаголы вопроса и фразы разделов карты человека.
DELETE FROM rita_order WHERE tbl IN ('person.ask_verb', 'person.say') AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('person.ask_verb', 1, 1, 'знать', 'know', NULL), ('person.ask_verb', 1, 2, 'помнить', 'know', NULL), ('person.ask_verb', 1, 3, 'запомнить', 'know', NULL),
  ('person.say', 1, 1, 'who.name', 'тебя зовут {v}', NULL), ('person.say', 1, 2, 'who.works_as', 'ты работаешь: {v}', NULL),
  ('person.say', 1, 3, 'tasks', 'задачи от тебя — {v}', NULL), ('person.say', 1, 4, 'topics', 'мы говорили о: {v}', NULL),
  ('person.say', 1, 5, 'turns', 'всего реплик в нашем разговоре: {v}', NULL);
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (4967, 4977);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('person_know', 'person_none');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 4967, 'kind = person_know', 'out:person_know', NULL, 'что Рита знает о собеседнике', 'human', NULL),
  ('speak.construction', 1, 4977, 'kind = person_none', 'out:person_none', NULL, 'о собеседнике пока ничего', 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'person_know', 1, 'w:О', 'cap', 'req', 'О тебе я знаю: тебя зовут Анна; …'), ('ru', 'person_know', 2, 'w:тебе', '', 'req', NULL),
  ('ru', 'person_know', 3, 'w:я', '', 'req', NULL), ('ru', 'person_know', 4, 'v:знать', 'subj=speaker', 'req', NULL), ('ru', 'person_know', 5, 'p::', '', 'req', NULL),
  ('ru', 'person_know', 6, 's:facts', '', 'req', NULL),
  ('ru', 'person_none', 1, 'w:О', 'cap', 'req', 'О тебе я пока ничего не знаю — расскажи'), ('ru', 'person_none', 2, 'w:тебе', '', 'req', NULL),
  ('ru', 'person_none', 3, 'w:я', '', 'req', NULL), ('ru', 'person_none', 4, 'w:пока', '', 'req', NULL), ('ru', 'person_none', 5, 'w:ничего', '', 'req', NULL),
  ('ru', 'person_none', 6, 'w:не', '', 'req', NULL), ('ru', 'person_none', 7, 'v:знать', 'subj=speaker', 'req', NULL), ('ru', 'person_none', 8, 'p:—', '', 'req', NULL),
  ('ru', 'person_none', 9, 'w:расскажи', '', 'req', NULL);

-- Названия видов задач для карты человека.
DELETE FROM rita_order WHERE tbl = 'person.task_kind' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('person.task_kind', 1, 1, 'mind:equation', 'уравнения', NULL), ('person.task_kind', 1, 2, 'mind:expr', 'вычисления', NULL),
  ('person.task_kind', 1, 3, 'mind:state', 'задачи о предметах', NULL), ('person.task_kind', 1, 4, 'mind:total', 'задачи на сумму', NULL),
  ('person.task_kind', 1, 5, 'mind:rate', 'цена и количество', NULL), ('person.task_kind', 1, 6, 'rule:compare', 'сравнение чисел', NULL),
  ('person.task_kind', 1, 7, 'rule:genus_sum', 'род и вид', NULL), ('person.task_kind', 1, 8, 'rule:whole_rest', 'целое и часть', NULL),
  ('person.task_kind', 1, 9, 'rule:share', 'доли', NULL), ('person.task_kind', 1, 10, 'chain', 'цепочки задач', NULL),
  ('person.task_kind', 1, 11, 'problem', 'задачи о величинах', NULL), ('person.task_kind', 1, 12, 'algo', 'задачи по рамкам', NULL);

-- Разговорные формы — знание языка: как пишут в чате и говорят вслух.
DELETE FROM rita_order WHERE tbl = 'word.colloquial' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.colloquial', 1, 1, 'скока', 'сколько', NULL), ('word.colloquial', 1, 2, 'скоко', 'сколько', NULL), ('word.colloquial', 1, 3, 'скольк', 'сколько', NULL),
  ('word.colloquial', 1, 4, 'щас', 'сейчас', NULL), ('word.colloquial', 1, 5, 'чё', 'что', NULL), ('word.colloquial', 1, 6, 'че', 'что', NULL),
  ('word.colloquial', 1, 7, 'ваще', 'вообще', NULL), ('word.colloquial', 1, 8, 'тыща', 'тысяча', NULL), ('word.colloquial', 1, 9, 'полтыщи', 'пятьсот', NULL),
  ('word.colloquial', 1, 10, 'чо', 'что', NULL), ('word.colloquial', 1, 11, 'када', 'когда', NULL), ('word.colloquial', 1, 12, 'ничё', 'ничего', NULL);

-- Согласие на память о человеке (RitaConsent, D-261r): уровень по собеседнику, когда спрошено и выбрано.
CREATE TABLE IF NOT EXISTS rita_memory_consent (
  session   VARCHAR(80) NOT NULL PRIMARY KEY,
  level     VARCHAR(10),            -- full | medium | minimal | none; NULL — спрошено, не выбрано
  asked_at  VARCHAR(20),
  chosen_at VARCHAR(20)
);
-- Команды о памяти — в любой момент (dir: уровень, forget — забыть всё, ask — спросить уровень заново).
DELETE FROM rita_order WHERE tbl IN ('memory.level', 'memory.answer', 'memory.say') AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('memory.level', 1, 1, 'забудь всё обо мне', 'forget', NULL), ('memory.level', 1, 2, 'забудь все обо мне', 'forget', NULL),
  ('memory.level', 1, 3, 'забудь меня', 'forget', NULL), ('memory.level', 1, 4, 'удали всё обо мне', 'forget', NULL),
  ('memory.level', 1, 5, 'не запоминай меня', 'none', NULL), ('memory.level', 1, 6, 'ничего обо мне не запоминай', 'none', NULL), ('memory.level', 1, 7, 'не запоминай ничего', 'none', NULL),
  ('memory.level', 1, 8, 'запоминай всё', 'full', NULL), ('memory.level', 1, 9, 'помни всё', 'full', NULL),
  ('memory.level', 1, 10, 'помни только интересы', 'medium', NULL), ('memory.level', 1, 11, 'помни только цели', 'minimal', NULL),
  ('memory.level', 1, 12, 'уровень памяти', 'ask', NULL), ('memory.level', 1, 13, 'смени уровень памяти', 'ask', NULL), ('memory.level', 1, 14, 'что ты запоминаешь', 'ask', NULL),
  ('memory.answer', 1, 1, 'полный', 'full', NULL), ('memory.answer', 1, 2, 'всё', 'full', NULL), ('memory.answer', 1, 3, 'все', 'full', NULL),
  ('memory.answer', 1, 4, 'средний', 'medium', NULL), ('memory.answer', 1, 5, 'интересы', 'medium', NULL),
  ('memory.answer', 1, 6, 'минимальный', 'minimal', NULL), ('memory.answer', 1, 7, 'минимум', 'minimal', NULL), ('memory.answer', 1, 8, 'только цели', 'minimal', NULL),
  ('memory.answer', 1, 9, 'ничего', 'none', NULL), ('memory.answer', 1, 10, 'нет', 'none', NULL),
  ('memory.say', 1, 1, 'ask', 'Я запоминаю наш разговор, чтобы лучше понимать тебя и помогать. Выбери, сколько мне помнить: 1 — всё (тексты, интересы, сведения о тебе); 2 — интересы, цели, задачи и общие сведения, без самих текстов; 3 — только направление целей и намерения; 4 — ничего. Ответь цифрой или словом. Сменить можно в любой момент: «уровень памяти»; «забудь всё обо мне» — сотру всё.', NULL),
  ('memory.say', 1, 2, 'set.full', 'Хорошо: помню всё — тексты, интересы и сведения о тебе. Сменить — «уровень памяти», стереть — «забудь всё обо мне».', NULL),
  ('memory.say', 1, 3, 'set.medium', 'Хорошо: помню твои интересы, цели, задачи и общие сведения, без самих текстов. Сменить — «уровень памяти».', NULL),
  ('memory.say', 1, 4, 'set.minimal', 'Хорошо: помню только направление твоих целей и намерения, без текстов и сведений о тебе. Сменить — «уровень памяти».', NULL),
  ('memory.say', 1, 5, 'set.none', 'Хорошо: ничего о тебе не запоминаю. Сменить — «уровень памяти».', NULL),
  ('memory.say', 1, 6, 'forgot', 'Стёрла всё, что помнила о тебе, и больше ничего не запоминаю. Сменить — «уровень памяти».', NULL);
