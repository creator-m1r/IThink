-- Правила восприятия предложения (Rita/docs/39-COMPREHEND.md, раздел 2): как части речи связываются между собой.
-- Код — Rita/brain/language/understanding/RitaSyntax.php: применяет строки по порядку n, каждому слову — ближайшее главное слово, у
-- которого выполнены условия строки. Не хватает связи — новая строка, а не код.
DROP TABLE IF EXISTS rita_syntax_rule;
CREATE TABLE rita_syntax_rule (
  n       INTEGER NOT NULL PRIMARY KEY,
  dep     VARCHAR(30) NOT NULL,          -- часть речи зависимого: NOUN|PRON
  head    VARCHAR(30) NOT NULL,          -- часть речи главного
  link    VARCHAR(12) NOT NULL,          -- вид связи: case, amod, det, nummod, nsubj, obj, obl, nmod, advmod, neg, xcomp, conj, cc
  side    VARCHAR(6) NOT NULL DEFAULT 'any',   -- где главное: right (справа), left (слева), any
  win     INTEGER NOT NULL DEFAULT 3,    -- окно поиска в словах
  agree   VARCHAR(30) NOT NULL DEFAULT '',     -- согласование: cn (падеж и число одной формы), gender, number, case
  dcase   VARCHAR(30) NOT NULL DEFAULT '',     -- управление: падежи зависимого
  dform   VARCHAR(20) NOT NULL DEFAULT '',     -- форма зависимого глагола: inf, fin, past, imper
  hform   VARCHAR(20) NOT NULL DEFAULT '',     -- форма главного глагола
  dclass  VARCHAR(40) NOT NULL DEFAULT '',     -- смысловой класс зависимого (property — притяжательные, указательные)
  dprep   VARCHAR(3) NOT NULL DEFAULT '',      -- yes — у зависимого есть предлог, no — нет
  dlemma  VARCHAR(60) NOT NULL DEFAULT '',     -- лемма зависимого (служебные слова со своей ролью: «это» связки)
  hcase   VARCHAR(30) NOT NULL DEFAULT '',     -- падеж главного (приложение-имя — при именительном)
  once    VARCHAR(3) NOT NULL DEFAULT '',      -- yes — у главного только одно такое зависимое (подлежащее)
  dash    VARCHAR(3) NOT NULL DEFAULT '',      -- yes — только через тире (связка «X — Y»), any — можно, пусто — нельзя
  note_ru TEXT,
  example TEXT
);
DELETE FROM rita_syntax_rule;
INSERT INTO rita_syntax_rule (n, dep, head, link, side, win, agree, dcase, dform, hform, dclass, dprep, dlemma, dash, note_ru, example) VALUES
  (4, 'NUM', 'UNIT', 'nummod', 'right', 1, '', '', '', '', '', '', '', '', 'число — при единице справа: мера', '2 часа, 80 км'),
  (6, 'UNIT', 'UNIT', 'unit', 'left', 2, '', '', '', '', '', '', '', '', 'составная единица', 'км/ч'),
  (2, 'OP', 'NUM|UNIT|NOUN', 'op', 'right', 3, '', '', '', '', '', '', '', '', 'действие — при правом операнде', 'плюс тридцать'),
  (3, 'NUM', 'NUM', 'arg', 'left', 4, '', '', '', '', '', '', '', '', 'правый операнд — при левом через действие', 'двенадцать плюс тридцать'),
  (8, 'PROPN', 'NOUN', 'appos', 'left', 1, '', '', '', '', '', '', '', '', 'имя при нарицательном', 'кот Барсик'),
  (10, 'PREP', 'NOUN|PRON|PROPN|UNIT', 'case', 'right', 4, '', '', '', '', '', '', '', '', 'предлог — при своём существительном (через его признаки)', 'в густом лесу'),
  (11, 'PREP', 'NUM', 'case', 'right', 3, '', '', '', '', '', '', '', '', 'предлог при числе без существительного', 'на 12'),
  (15, 'ADV', 'NOUN|UNIT|X', 'qty', 'right', 3, '', '', '', '', 'question', '', '', '', 'вопрос о количестве — при сосчитанном', 'сколько мальчиков'),
  (20, 'ADJ', 'NOUN', 'amod', 'right', 3, 'cn,gender', '', '', '', '', '', '', '', 'прилагательное согласуется с существительным справа', 'мягкое сиденье'),
  (21, 'ADJ', 'NOUN|PRON', 'amod', 'left', 3, 'cn,gender', '', '', '', '', '', '', '', 'прилагательное после существительного', 'сиденье мягкое'),
  (25, 'PRON', 'NOUN', 'det', 'right', 3, 'cn,gender', '', '', '', 'property,question', '', '', '', 'притяжательное, указательное, вопросительное — при существительном', 'мой брат, какое расстояние'),
  (28, 'PART|PRON', 'NOUN|PRON|ADJ', 'cop', 'right', 3, '', '', '', '', '', '', 'это', 'any', 'связка «это»', 'банкетка — это скамья'),
  (30, 'NUM', 'NOUN', 'nummod', 'right', 3, '', '', '', '', '', '', '', '', 'число — при сосчитанном существительном', 'пять яблок'),
  (40, 'NOUN|PRON|PROPN', 'VERB', 'nsubj', 'rl', 8, 'number,gender', 'nom', '', 'fin,past', '', 'no', '', '', 'подлежащее: именительный, согласован с глаголом по числу и роду', 'машина ехала'),
  (42, 'NOUN|PRON', 'ADV|ADJ', 'nsubj', 'rl', 4, '', 'nom', '', 'comp', '', 'no', '', '', 'подлежащее при сравнительной степени', 'число больше'),
  (45, 'NOUN|PRON', 'NOUN|PRON', 'nsubj', 'right', 6, '', 'nom', '', '', '', 'no', '', 'yes', 'подлежащее связки «X — Y»', 'банкетка — скамья'),
  (50, 'NOUN|PRON|NUM|PROPN', 'VERB', 'obl', 'lr', 10, '', '', '', '', '', 'yes', '', '', 'обстоятельство: группа с предлогом при глаголе', 'ехала со скоростью'),
  (55, 'NOUN|PRON|UNIT', 'NOUN|UNIT', 'nmod', 'left', 3, '', '', '', '', '', 'yes', '', '', 'группа с предлогом при существительном', 'скамья без спинки'),
  (60, 'NOUN|PRON', 'VERB', 'obj', 'lr', 8, '', 'acc', '', '', '', 'no', '', '', 'дополнение: винительный без предлога', 'видит книгу'),
  (65, 'NOUN', 'NOUN', 'nmod', 'left', 1, '', 'gen', '', '', '', 'no', '', '', 'родительный при существительном', 'скорость поезда'),
  (70, 'NOUN|PRON|PROPN', 'VERB', 'obl', 'lr', 8, '', 'gen,dat,ins', '', '', '', 'no', '', '', 'косвенный падеж без предлога при глаголе', 'ехала два часа, отдала Пете'),
  (75, 'NOUN|PRON', 'NUM', 'nmod', 'left', 2, '', 'gen', '', '', '', 'no', '', '', 'сосчитанное после числа в косвенном падеже', 'из них 12 девочек'),
  (77, 'UNIT', 'VERB|NOUN', 'obl', 'lr', 16, '', '', '', '', '', '', '', '', 'мера (число с единицей) при глаголе', 'ехала 2 часа'),
  (76, 'NUM', 'ADV|ADJ', 'obl', 'any', 6, '', '', '', 'comp', '', '', '', '', 'сравниваемое — при сравнительной степени', 'больше: 0,7 или 0,65'),
  (78, 'NUM', 'VERB', 'obl', 'lr', 8, '', '', '', '', '', '', '', '', 'число без существительного при глаголе', 'будет 2 плюс 2'),
  (80, 'ADV', 'VERB|ADJ|ADV', 'advmod', 'rl', 4, '', '', '', '', '', '', '', '', 'наречие при глаголе или признаке', 'быстро едет'),
  (85, 'PART', 'VERB|ADJ|ADV|NOUN|PRON', 'neg', 'right', 2, '', '', '', '', '', '', '', '', 'частица — при следующем слове', 'не живёт'),
  (90, 'VERB', 'VERB', 'xcomp', 'left', 4, '', '', 'inf', '', '', '', '', '', 'инфинитив при глаголе', 'можешь посчитать'),
  (95, 'VERB', 'VERB', 'conj', 'left', 12, '', '', 'fin,past,imper', '', '', '', '', '', 'второе сказуемое через союз', 'съел и отдал'),
  (100, 'NOUN|ADJ|NUM|PRON', 'NOUN|ADJ|NUM|PRON', 'conj', 'left', 4, 'case', '', '', '', '', '', '', '', 'однородные через союз или запятую', 'яблони и груши'),
  (105, 'CONJ', '*', 'cc', 'right', 2, '', '', '', '', '', '', '', 'any', 'союз — при следующем однородном', 'и груши'),
  (110, 'VERB', 'NOUN|PRON', 'acl', 'left', 4, '', '', '', '', '', '', '', '', 'глагол при существительном (придаточное, оборот)', 'волк, который живёт'),
  (112, 'INTJ', '*', 'discourse', 'any', 12, '', '', '', '', '', '', '', 'any', 'вежливое слово, обращение, приветствие — при сказуемом', 'реши, пожалуйста'),
  (115, 'NOUN|PRON|ADJ|NUM|PROPN|X', 'NOUN|PRON|VERB', 'dep', 'any', 12, '', '', '', '', '', '', '', 'any', 'остальное — при ближайшем главном (слабая связь, видна в мере)', NULL);

-- Одно подлежащее у глагола и у связки.
UPDATE rita_syntax_rule SET once = 'yes' WHERE link IN ('nsubj', 'cop');
UPDATE rita_syntax_rule SET hcase = 'nom' WHERE link = 'appos';

-- Сравнительная степень по суффиксу (морфология): -ее, -ей, -ше, -же («быстрее», «больше», «уже»).
DELETE FROM rita_order WHERE tbl = 'syntax.comparative' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('syntax.comparative', 1, 1, 'ее', 'comp', 'быстрее'), ('syntax.comparative', 1, 2, 'ей', 'comp', 'быстрей'),
  ('syntax.comparative', 1, 3, 'ше', 'comp', 'больше, меньше, раньше'), ('syntax.comparative', 1, 4, 'же', 'comp', 'хуже, дороже');

-- Направление сравнения по сравнительной степени: less — спрошено меньшее.
DELETE FROM rita_order WHERE tbl = 'compare.direction' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('compare.direction', 1, 1, 'меньше', 'less', NULL), ('compare.direction', 1, 2, 'дешевле', 'less', NULL),
  ('compare.direction', 1, 3, 'короче', 'less', NULL), ('compare.direction', 1, 4, 'легче', 'less', NULL),
  ('compare.direction', 1, 5, 'медленнее', 'less', NULL), ('compare.direction', 1, 6, 'ниже', 'less', NULL);

-- Незнакомый глагол по окончанию (морфология): слово вне словаря с окончанием личной формы — глагол.
DELETE FROM rita_order WHERE tbl = 'syntax.verb_ending' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('syntax.verb_ending', 1, 1, 'ется', '3s', 'движется'), ('syntax.verb_ending', 1, 2, 'ится', '3s', 'вертится'),
  ('syntax.verb_ending', 1, 3, 'ются', '3p', 'движутся'), ('syntax.verb_ending', 1, 4, 'утся', '3p', NULL), ('syntax.verb_ending', 1, 5, 'ятся', '3p', NULL),
  ('syntax.verb_ending', 1, 6, 'ает', '3s', 'барражирует'), ('syntax.verb_ending', 1, 7, 'яет', '3s', NULL), ('syntax.verb_ending', 1, 8, 'ует', '3s', NULL),
  ('syntax.verb_ending', 1, 9, 'ают', '3p', NULL), ('syntax.verb_ending', 1, 10, 'уют', '3p', NULL);

-- Связность текста (RitaComprehend::discourse): союз или связка в начале части → отношение между ситуациями.
-- side: prev — отношение части к предыдущей («…, потому что …» — причина предыдущего), next — к следующей («если …, то …»).
DROP TABLE IF EXISTS rita_conj;
CREATE TABLE rita_conj (
  form    VARCHAR(40) NOT NULL PRIMARY KEY,   -- «потому что», «поэтому», «но»
  rel     VARCHAR(20) NOT NULL,               -- cause | effect | contrast | condition | concession | time | purpose | and | elaboration
  side    VARCHAR(4) NOT NULL DEFAULT 'prev',
  note_ru TEXT
);
INSERT INTO rita_conj (form, rel, side, note_ru) VALUES
  ('потому что', 'cause', 'prev', 'часть — причина предыдущей'), ('так как', 'cause', 'prev', NULL), ('из-за того что', 'cause', 'prev', NULL), ('ведь', 'cause', 'prev', NULL),
  ('поэтому', 'effect', 'prev', 'часть — следствие предыдущей'), ('так что', 'effect', 'prev', NULL), ('значит', 'effect', 'prev', NULL), ('следовательно', 'effect', 'prev', NULL),
  ('но', 'contrast', 'prev', NULL), ('однако', 'contrast', 'prev', NULL), ('а', 'contrast', 'prev', NULL),
  ('если', 'condition', 'next', 'часть — условие следующей'), ('хотя', 'concession', 'next', NULL), ('несмотря на то что', 'concession', 'next', NULL),
  ('когда', 'time', 'next', NULL), ('после того как', 'time', 'next', NULL), ('пока', 'time', 'next', NULL), ('потом', 'time', 'prev', 'часть — после предыдущей'), ('затем', 'time', 'prev', NULL),
  ('чтобы', 'purpose', 'prev', 'часть — цель предыдущей'), ('для того чтобы', 'purpose', 'prev', NULL),
  ('то', 'then', 'prev', 'следствие условия: «если …, то …»'), ('и', 'and', 'prev', NULL), ('кроме того', 'and', 'prev', NULL), ('то есть', 'elaboration', 'prev', NULL), ('например', 'elaboration', 'prev', NULL);

-- Причины из разговора: «Запомнила: трава мокрая, потому что ночью шёл дождь»; «Потому что ночью шёл дождь — так было в нашем разговоре».
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (4987, 4997);
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('cause_learned', 'cause_recall');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 4987, 'kind = cause_learned', 'out:cause_learned', NULL, 'объяснение человека запомнено', 'human', NULL),
  ('speak.construction', 1, 4997, 'kind = cause_recall', 'out:cause_recall', NULL, 'причина из разговора', 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'cause_learned', 1, 'w:Запомнила', 'cap', 'req', 'Запомнила: трава мокрая, потому что ночью шёл дождь'), ('ru', 'cause_learned', 2, 'p::', '', 'req', NULL),
  ('ru', 'cause_learned', 3, 's:effect', '', 'req', NULL), ('ru', 'cause_learned', 4, 'p:,', '', 'req', NULL), ('ru', 'cause_learned', 5, 'w:потому', '', 'req', NULL),
  ('ru', 'cause_learned', 6, 'w:что', '', 'req', NULL), ('ru', 'cause_learned', 7, 's:cause', '', 'req', NULL),
  ('ru', 'cause_recall', 1, 'w:Потому', 'cap', 'req', 'Потому что ночью шёл дождь — так было в нашем разговоре'), ('ru', 'cause_recall', 2, 'w:что', '', 'req', NULL),
  ('ru', 'cause_recall', 3, 's:cause', '', 'req', NULL), ('ru', 'cause_recall', 4, 'p:—', '', 'req', NULL), ('ru', 'cause_recall', 5, 'w:так', '', 'req', NULL),
  ('ru', 'cause_recall', 6, 'w:было', '', 'req', NULL), ('ru', 'cause_recall', 7, 'w:в', '', 'req', NULL), ('ru', 'cause_recall', 8, 'w:нашем', '', 'req', NULL),
  ('ru', 'cause_recall', 9, 'w:разговоре', '', 'req', NULL);
