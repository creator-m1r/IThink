-- Самообучение (Rita/docs/43-SELF-LEARNING.md, D-258r): Рита сама выводит правила из текстов. Здесь — где она хранит
-- выведенное и методика, по которой она учится. Методику пишет руководитель; правила и знания — Рита.

CREATE TABLE IF NOT EXISTS rita_learn_rule (
  id       VARCHAR(160) NOT NULL,    -- ученик:ключ — construct:если|то, syntax:ADV>VERB:left:2
  learner  VARCHAR(20) NOT NULL,     -- construct | syntax
  body     TEXT NOT NULL,            -- правило (JSON): костяк и вид знания или строка rita_syntax_rule
  kind     VARCHAR(20),              -- вид знания конструкции: definition | rule | procedure | example | relation | pattern
  status   VARCHAR(12) NOT NULL DEFAULT 'candidate',   -- candidate | confirmed | rejected | question (вопрос учителю)
  support  INTEGER NOT NULL DEFAULT 0,                 -- примеров в учебной части
  files    INTEGER NOT NULL DEFAULT 0,                 -- в скольких текстах
  gain     INTEGER NOT NULL DEFAULT 0,                 -- прирост меры в песочнице (связанных слов, заполненных мест)
  harm     INTEGER NOT NULL DEFAULT 0,                 -- ущерб на проверочной части
  why      VARCHAR(400),             -- причина решения
  examples TEXT,                     -- до трёх цитат (JSON)
  run      INTEGER NOT NULL DEFAULT 0,
  PRIMARY KEY (id)
);
CREATE TABLE IF NOT EXISTS rita_learn_knowledge (
  id       INTEGER NOT NULL,         -- номер: следующий за наибольшим (без AUTO_INCREMENT — один SQL для MySQL и SQLite)
  kind     VARCHAR(20) NOT NULL,     -- definition | rule | procedure | example | relation
  subj     VARCHAR(120) NOT NULL,    -- о чём: леммы главного места («простой число»)
  head     VARCHAR(60),              -- главное слово места X («число»)
  genus    VARCHAR(120),             -- род определения леммами («греческий мера»): по нему понятие встаёт в картину мира
  term     VARCHAR(200),             -- место X словами текста («Простыми», «кривизна поверхности») — для речи
  rel      VARCHAR(60),              -- опора-связь: «называть», «если…то», глагол
  obj      TEXT,                     -- что о нём сказано: место Y словами текста
  quote    TEXT NOT NULL,            -- предложение целиком
  source   VARCHAR(160) NOT NULL,    -- self:lecture:<файл>:<номер предложения>
  rule_id  VARCHAR(160) NOT NULL,    -- какой конструкцией разобрано
  status   VARCHAR(12) NOT NULL DEFAULT 'self',
  run      INTEGER NOT NULL DEFAULT 0,
  PRIMARY KEY (id)
);
CREATE TABLE IF NOT EXISTS rita_learn_run (
  id       INTEGER NOT NULL,
  at       VARCHAR(30) NOT NULL,
  corpus   VARCHAR(200) NOT NULL,
  stats    TEXT NOT NULL,            -- мера до и после, число гипотез, принятых, отвергнутых (JSON)
  PRIMARY KEY (id)
);

-- ── Методика ────────────────────────────────────────────────────────────────────────────────────────────────────
-- learn.method: параметры цикла (key_name — параметр, dir — значение).
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('learn.method', 'learn.anchor', 'learn.kind', 'learn.slot', 'learn.anchor_skip', 'learn.boundary', 'learn.role', 'learn.term_skip', 'learn.stem_end');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('learn.method', 1, 1, 'holdout', '5', 'каждый пятый текст (по порядку имён) — проверочный: на нём не учатся, на нём меряют'),
  ('learn.method', 1, 2, 'min_support', '3', 'гипотеза выдвигается, если пример встретился не меньше трёх раз'),
  ('learn.method', 1, 3, 'min_files', '2', 'и не меньше чем в двух текстах — не особенность одного автора'),
  ('learn.method', 1, 4, 'confirm_support', '8', 'принятое становится подтверждённым при восьми примерах'),
  ('learn.method', 1, 5, 'max_anchors', '4', 'костяк — не больше четырёх опор: длиннее — частный случай, а не правило'),
  ('learn.method', 1, 6, 'syntax_max_harm', '0', 'строка связи слов не должна менять ни одной связи на проверочной части'),
  ('learn.method', 1, 7, 'fill_ratio', '0.6', 'конструкция принята, если её места заполнены в 60 % её примеров'),
  ('learn.method', 1, 9, 'term_no_prep', 'yes', 'термин определения — не обстоятельство с предлогом: «в руке — тростинка» не определение руки'),
  ('learn.method', 1, 10, 'verb_slot_with_marker', 'yes', 'при метке вида знания главный глагол — место: «если …, засыхает» и «если …, голодают» — одна конструкция'),
  ('learn.method', 1, 11, 'term_max_words', '4', 'термин короткий: длинное место перед тире — суждение или пример, а не термин'),
  ('learn.method', 1, 12, 'definition_no_neg', 'yes', '«киты — не рыбы» — отрицательное суждение, а не определение'),
  ('learn.method', 1, 13, 'unglue', 'yes', 'правило чтения: склеенное незнакомое слово из двух знакомых — два слова («называетсяэнтимемой»)'),
  ('learn.method', 1, 14, 'chunk_chars', '100000', 'сплошная книга длиннее — части по абзацам, чтобы в ней были проверочные'),
  ('learn.method', 1, 15, 'punct_min', '20', 'правило запятой — не меньше двадцати случаев слова'),
  ('learn.method', 1, 16, 'punct_ratio', '0.9', 'и запятая перед словом почти всегда: в 90 % случаев'),
  ('learn.method', 1, 17, 'wordform_min', '8', 'суффикс — не меньше восьми разных пар слов'),
  ('learn.method', 1, 18, 'lex_min_forms', '2', 'слово признаётся по двум и больше разным формам, сходящимся к одной основе и парадигме'),
  ('learn.method', 1, 19, 'lex_min', '100', 'парадигмы для догадки — частые в большом словаре (не меньше ста лемм)'),
  ('learn.method', 1, 20, 'lex_apply', 'no', 'догадка о слове не встраивается в ядро, пока ученик путает краткие причастия с существительными («связан, связана, связаны») — вопрос учителю'),
  ('learn.method', 1, 8, 'definition_genus', 'nom', 'у определения есть род — существительное в именительном: «стадий — греческая мера длины»'),
  -- learn.anchor: что в предложении — опора костяка (часть речи слова дерева или знак), остальное — места.
  ('learn.anchor', 1, 1, 'CONJ', 'pos', 'союзы: «если», «то», «когда», «чтобы», «и»'),
  ('learn.anchor', 1, 3, '—', 'punct', 'тире-связка: «тринадцать — простое число»'),
  ('learn.anchor', 1, 5, 'root', 'verb', 'главный глагол предложения: «называть», «делиться»'),
  ('learn.anchor', 1, 6, 'это', 'lemma', '«это» в определении'),
  -- learn.kind: опора → вид знания конструкции (первая подходящая; глагол без метки — связь X глагол Y).
  ('learn.kind', 1, 1, 'называть', 'definition', NULL), ('learn.kind', 1, 2, 'называться', 'definition', NULL),
  ('learn.kind', 1, 3, 'это', 'definition', NULL), ('learn.kind', 1, 4, '—', 'definition', NULL),
  ('learn.kind', 1, 5, 'являться', 'definition', NULL), ('learn.kind', 1, 6, 'означать', 'definition', NULL),
  ('learn.kind', 1, 7, 'если', 'rule', NULL), ('learn.kind', 1, 8, 'когда', 'rule', NULL),
  ('learn.kind', 1, 9, 'чтобы', 'procedure', NULL), ('learn.kind', 1, 10, 'сначала', 'procedure', NULL),
  ('learn.kind', 1, 11, 'затем', 'procedure', NULL), ('learn.kind', 1, 12, 'потом', 'procedure', NULL),
  ('learn.kind', 1, 13, 'например', 'example', NULL),
  -- learn.slot: что не должно быть местом X определения (местоимение, служебное): «это», «он» — не предмет знания.
  ('learn.slot', 1, 1, 'PRON', 'skip', 'место из одного местоимения — не о чём'), ('learn.slot', 1, 2, 'CONJ', 'skip', NULL),
  -- Правка методики после первого прохода (отчёт: костяки дробились на «и», «но»; термин сливался с придаточным;
  -- «называть» читалось по порядку слов). Сочинительные союзы — не опоры; запятая, точка с запятой, двоеточие —
  -- границы мест; роль мест определения — по опоре: перед опорой или по падежу.
  ('learn.anchor_skip', 1, 1, 'и', 'skip', 'однородные — не костяк'), ('learn.anchor_skip', 1, 2, 'а', 'skip', NULL),
  ('learn.anchor_skip', 1, 3, 'но', 'skip', NULL), ('learn.anchor_skip', 1, 4, 'или', 'skip', NULL), ('learn.anchor_skip', 1, 5, 'да', 'skip', NULL),
  ('learn.anchor_skip', 1, 6, 'как', 'skip', 'сравнение внутри места'),
  ('learn.boundary', 1, 1, ',', 'clause', NULL), ('learn.boundary', 1, 2, ';', 'clause', NULL), ('learn.boundary', 1, 3, ':', 'clause', NULL),
  -- learn.role: опора определения → где термин. before — место прямо перед опорой («синус — это …»);
  -- ins — слова в творительном («простыми называют числа …», «… называется простым»).
  ('learn.role', 1, 1, '—', 'before', NULL), ('learn.role', 1, 2, 'это', 'before', NULL), ('learn.role', 1, 3, 'являться', 'ins', NULL),
  ('learn.role', 1, 4, 'называть', 'ins', NULL), ('learn.role', 1, 5, 'называться', 'ins', NULL), ('learn.role', 1, 6, 'означать', 'before', NULL);

-- Ответ выученным определением (RitaThink: понятия нет в картине мира, а в лекции оно определено).
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n IN (5207);
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 5207, 'kind = learned_definition', 'out:learned_definition', NULL, 'определение, вычитанное Ритой в лекции', 'human', NULL);
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'learned_definition';
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'learned_definition', 1, 's:term', 'cap', 'req', 'Функция — правило, по которому … Так я вычитала в лекции «…»'),
  ('ru', 'learned_definition', 2, 'p:—', '', 'req', NULL),
  ('ru', 'learned_definition', 3, 's:def', '', 'req', NULL),
  ('ru', 'learned_definition', 4, 'p:.', '', 'req', NULL),
  ('ru', 'learned_definition', 5, 'w:Так я вычитала в лекции', '', 'req', NULL),
  ('ru', 'learned_definition', 6, 'q:lecture', '', 'req', NULL);

REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  -- Правка методики после учебника логики: примеры суждений («Некоторые депутаты — юристы», «Такой силлогизм
  -- называется соритом») — не определения. Квантор или указатель в начале термина — суждение о членах класса или ссылка.
  ('learn.term_skip', 1, 1, 'некоторый', 'skip', NULL), ('learn.term_skip', 1, 2, 'всякий', 'skip', NULL),
  ('learn.term_skip', 1, 3, 'весь', 'skip', 'все'), ('learn.term_skip', 1, 4, 'каждый', 'skip', NULL),
  ('learn.term_skip', 1, 5, 'любой', 'skip', NULL), ('learn.term_skip', 1, 6, 'такой', 'skip', NULL),
  ('learn.term_skip', 1, 7, 'этот', 'skip', NULL), ('learn.term_skip', 1, 8, 'тот', 'skip', NULL),
  ('learn.term_skip', 1, 9, 'подобный', 'skip', NULL), ('learn.term_skip', 1, 10, 'другой', 'skip', NULL),
  ('learn.term_skip', 1, 11, 'один', 'skip', '«один стадий — …» — мера, «ни один» — квантор'), ('learn.term_skip', 1, 12, 'многие', 'skip', NULL),
  -- learn.stem_end: окончания, которые снимаются с основы при поиске суффиксов (dir — часть речи основы).
  ('learn.stem_end', 1, 1, 'ый', 'ADJ', NULL), ('learn.stem_end', 1, 2, 'ий', 'ADJ', NULL), ('learn.stem_end', 1, 3, 'ой', 'ADJ', NULL),
  ('learn.stem_end', 1, 4, 'ться', 'VERB', NULL), ('learn.stem_end', 1, 5, 'ть', 'VERB', NULL), ('learn.stem_end', 1, 6, 'ти', 'VERB', NULL),
  ('learn.stem_end', 1, 7, 'чь', 'VERB', NULL);
