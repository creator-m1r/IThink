-- Смысл текста в разговоре (D-392p, E-111; Rita/fable-vsemogushchiy, 01 — понимание по смыслу, а не по словам).
-- Слово владельца: Рита должна распознавать не только буквы, слова и конструкции слов, но и смысл — о чём предложение и
-- о чём текст. Текст, данный в разговоре, кодируется в базу смысла (RitaGist: кто, что сделал, с чем, где, зачем, почему,
-- чем кончилось) и на вопросы о нём Рита отвечает из смысла, а не из слов. Здесь только слова и правила — данные;
-- порядок — код: brain/core/think/mind/RitaThinkText.php, brain/language/understanding/RitaGist.php.
-- Откат одним признаком: UPDATE rita_order SET dir = 'off' WHERE tbl = 'guard' AND key_name = 'text'.

DELETE FROM rita_order WHERE version = 1 AND tbl = 'guard' AND key_name = 'text';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 ('guard', 1, 125, 'text', 'on', 'смысл текста в разговоре: текст → база смысла → ответы о нём (D-392p)');

DELETE FROM rita_order WHERE version = 1 AND tbl IN ('word.cause', 'prep.loc', 'gist.verb_any', 'gist.role', 'gist.why_role', 'gist.person', 'gist.adv_skip', 'word.effect', 'text.cue', 'text.ptr', 'text.set', 'text.own', 'text.qword', 'text.other');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
 -- придаточное причины: действие после этих слов — причина главного действия предложения
 ('word.cause', 1, 1, 'потому что', 'cause', 'первая строка — слово для речи'), ('word.cause', 1, 2, 'так как', 'cause', NULL),
 ('word.cause', 1, 3, 'поскольку', 'cause', NULL), ('word.cause', 1, 4, 'оттого что', 'cause', NULL), ('word.cause', 1, 5, 'ведь', 'cause', NULL),
 ('word.cause', 1, 6, 'из-за того что', 'cause', NULL), ('word.cause', 1, 7, 'ибо', 'cause', NULL),
 -- следствие: действие после этих слов — следствие главного действия предложения («…, поэтому снег тает»)
 ('word.effect', 1, 1, 'поэтому', 'effect', NULL), ('word.effect', 1, 2, 'потому', 'effect', '«и потому»'), ('word.effect', 1, 3, 'оттого', 'effect', NULL),
 ('word.effect', 1, 4, 'следовательно', 'effect', NULL), ('word.effect', 1, 5, 'из-за этого', 'effect', NULL),
 -- наречия рамки рассказа: содержания не несут и в смысл не идут
 ('gist.adv_skip', 1, 1, 'однажды', 'skip', NULL), ('gist.adv_skip', 1, 2, 'как-то', 'skip', NULL), ('gist.adv_skip', 1, 3, 'вот', 'skip', NULL), ('gist.adv_skip', 1, 4, 'тут', 'skip', NULL),
 -- лица текста: рассказчик («я», «мы») — слово для пересказа
 ('gist.person', 1, 1, 'ptr:speaker', 'рассказчик', '«я» рассказа в пересказе — не Рита'), ('gist.person', 1, 2, 'ptr:мы', 'рассказчики', NULL),
 -- предлоги, после которых предложный падеж — местный («в лесу», «на берегу»)
 ('prep.loc', 1, 1, 'в', 'loc', NULL), ('prep.loc', 1, 2, 'во', 'loc', NULL), ('prep.loc', 1, 3, 'на', 'loc', NULL),
 -- глаголы вопроса «о любом действии»: «что сделал заяц?», «что случилось с лодкой?» — действие не задано
 ('gist.verb_any', 1, 1, 'делать', 'any', NULL), ('gist.verb_any', 1, 2, 'сделать', 'any', NULL), ('gist.verb_any', 1, 3, 'происходить', 'any', NULL),
 ('gist.verb_any', 1, 4, 'произойти', 'any', NULL), ('gist.verb_any', 1, 5, 'случиться', 'any', NULL), ('gist.verb_any', 1, 6, 'случаться', 'any', NULL),
 ('gist.verb_any', 1, 7, 'быть', 'any', NULL), ('gist.verb_any', 1, 8, 'стать', 'any', 'что стало с …'),
 -- названия ролей смысла предложения (разбор «в чём смысл предложения»)
 ('gist.role', 1, 1, 'agent', 'кто или что', NULL), ('gist.role', 1, 2, 'act', 'действие', NULL), ('gist.role', 1, 3, 'patient', 'над чем или кем', NULL),
 ('gist.role', 1, 4, 'place', 'где', NULL), ('gist.role', 1, 5, 'dir', 'куда', NULL), ('gist.role', 1, 6, 'from', 'откуда', NULL),
 ('gist.role', 1, 7, 'time', 'когда', NULL), ('gist.role', 1, 8, 'purpose', 'зачем', NULL), ('gist.role', 1, 9, 'goal', 'зачем', 'придаточное цели'),
 ('gist.role', 1, 10, 'cause', 'почему', NULL), ('gist.role', 1, 11, 'instrument', 'чем', NULL), ('gist.role', 1, 12, 'with', 'с кем или с чем', NULL),
 ('gist.role', 1, 13, 'recipient', 'кому', NULL), ('gist.role', 1, 14, 'other', 'обстоятельство', NULL), ('gist.role', 1, 15, 'manner', 'как', 'наречие при действии'),
 -- роли обстоятельства, которые сами отвечают на «зачем» и «почему»: «пошёл за грибами», «дрожал от холода»
 ('gist.why_role', 1, 1, 'purpose', 'why', NULL), ('gist.why_role', 1, 2, 'cause', 'why', NULL),
 -- слова, по которым реплика несёт текст («Прочитай текст: …», «В чём смысл предложения: …»)
 ('text.cue', 1, 1, 'текст', 'text', NULL), ('text.cue', 1, 2, 'предложение', 'sentence', NULL), ('text.cue', 1, 3, 'фраза', 'sentence', NULL),
 ('text.cue', 1, 4, 'рассказ', 'text', NULL), ('text.cue', 1, 5, 'история', 'text', NULL), ('text.cue', 1, 6, 'сказка', 'text', NULL),
 ('text.cue', 1, 7, 'отрывок', 'text', NULL), ('text.cue', 1, 8, 'абзац', 'text', NULL), ('text.cue', 1, 9, 'прочитать', 'read', NULL),
 ('text.cue', 1, 10, 'прочесть', 'read', NULL), ('text.cue', 1, 11, 'смысл', 'sense', NULL), ('text.cue', 1, 12, 'послушать', 'read', NULL),
 ('text.cue', 1, 13, 'заметка', 'text', NULL), ('text.cue', 1, 14, 'случай', 'text', NULL), ('text.cue', 1, 15, 'слушать', 'read', NULL),
 -- указания на текст разговора в вопросе о нём («о чём это?», «чем всё закончилось?»)
 ('text.ptr', 1, 1, 'это', 'ptr', NULL), ('text.ptr', 1, 2, 'этот', 'ptr', NULL), ('text.ptr', 1, 3, 'тут', 'ptr', NULL), ('text.ptr', 1, 4, 'здесь', 'ptr', NULL),
 ('text.ptr', 1, 5, 'там', 'ptr', NULL), ('text.ptr', 1, 6, 'весь', 'ptr', '«чем всё закончилось»'), ('text.ptr', 1, 7, 'он', 'ptr', NULL), ('text.ptr', 1, 8, 'тот', 'ptr', NULL),
 -- слова намерений о тексте: вопрос только из них и из сущностей текста — вопрос о тексте, а не о мире
 ('text.own', 1, 1, 'герой', 'own', NULL), ('text.own', 1, 2, 'персонаж', 'own', NULL), ('text.own', 1, 3, 'конец', 'own', NULL), ('text.own', 1, 4, 'финал', 'own', NULL),
 ('text.own', 1, 5, 'тема', 'own', NULL), ('text.own', 1, 6, 'суть', 'own', NULL), ('text.own', 1, 7, 'вывод', 'own', NULL), ('text.own', 1, 8, 'мораль', 'own', NULL),
 ('text.own', 1, 9, 'пересказ', 'own', NULL), ('text.own', 1, 10, 'итог', 'own', NULL), ('text.own', 1, 11, 'слово', 'own', '«в двух словах»'), ('text.own', 1, 12, 'идея', 'own', NULL),
 -- вопросительные слова вопроса по ролям (вопрос без них — проверка «да или нет», её решает рассуждение)
 ('text.qword', 1, 1, 'кто', 'q', NULL), ('text.qword', 1, 2, 'что', 'q', NULL), ('text.qword', 1, 3, 'где', 'q', NULL), ('text.qword', 1, 4, 'куда', 'q', NULL),
 ('text.qword', 1, 5, 'откуда', 'q', NULL), ('text.qword', 1, 6, 'когда', 'q', NULL), ('text.qword', 1, 7, 'зачем', 'q', NULL), ('text.qword', 1, 8, 'почему', 'q', NULL),
 ('text.qword', 1, 9, 'сколько', 'q', NULL), ('text.qword', 1, 10, 'какой', 'q', NULL), ('text.qword', 1, 11, 'как', 'q', NULL), ('text.qword', 1, 12, 'чей', 'q', NULL),
 ('text.qword', 1, 13, 'который', 'q', NULL), ('text.qword', 1, 14, 'отчего', 'q', NULL),
 ('text.qword', 1, 15, 'скольких', 'q', 'формы «сколько», которых нет в словаре'), ('text.qword', 1, 16, 'скольким', 'q', NULL), ('text.qword', 1, 17, 'сколькими', 'q', NULL),
 -- обращения других ходов к тексту: «Разбери текст: …» — разбор на сущности, не чтение смысла
 ('text.other', 1, 1, 'разобрать', 'parse', NULL), ('text.other', 1, 2, 'разбирать', 'parse', NULL),
 -- числа слоя: сколько реплик текст остаётся предметом разговора; сколько слов в тексте и в обращении к нему
 ('text.set', 1, 1, 'ttl', '12', 'реплик после последнего обращения к тексту'), ('text.set', 1, 2, 'min_words', '3', 'слов в тексте не меньше'),
 ('text.set', 1, 3, 'head_max', '9', 'слов в обращении до двоеточия не больше'), ('text.set', 1, 4, 'ask_max', '8', 'слов в вопросе о тексте после рассказа не больше'),
 ('text.set', 1, 5, 'bare_min', '2', 'предложений рассказа без обращения не меньше');

-- Речь о тексте: шаблоны (слова — данные). {fact} — предложение факта, {ents} — сущности, {roles} — роли.
DELETE FROM rita_mind_say WHERE key_name LIKE 'text.%';
REPLACE INTO rita_mind_say (key_name, n, say, note_ru) VALUES
 ('text.about_story', 1, 'О том, как {fact}.', 'о чём рассказ: герой и завязка'),
 ('text.about_more',  1, 'Ещё в нём: {ents}.', 'другие главные сущности рассказа'),
 ('text.about_topic', 1, 'Тема — {ents}. {fact}', 'о чём описание: предмет и первое, что о нём сказано'),
 ('text.and',         1, ' и ', 'союз перечисления'),
 ('text.read',        1, 'Прочитала.', 'текст принят'),
 ('text.none',        1, 'Смысла я здесь не уловила: не нашла, кто и что делает.', 'ни одного факта'),
 ('text.no_fact',     1, 'В тексте об этом не сказано.', 'вопрос о тексте, факта нет'),
 ('text.why_prev',    1, 'Причина в тексте прямо не названа. Перед этим: {fact}', 'предположение о причине — предыдущее событие'),
 ('text.why_because', 1, 'Потому что {fact}.', 'причина названа словом следствия: «…, поэтому …»'),
 ('text.why_none',    1, 'Почему — в тексте не сказано.', NULL),
 ('text.sense',       1, 'Смысл: {fact} По ролям: {roles}.', 'смысл одного предложения'),
 ('text.role',        1, '{name} — {value}', 'одна роль'),
 ('text.role_sep',    1, '; ', NULL),
 ('text.which',       1, 'О каком тексте речь? Дай его после двоеточия — прочитаю и скажу, о чём он.', 'вопрос о тексте без текста');

-- Намерения о тексте разговора (RitaIntentCode, область text): свой набор, чтобы не менять выбор для книг (область gist).
DELETE FROM rita_intent_frame WHERE domain = 'text';
REPLACE INTO rita_intent_frame (domain, intent, axis, val, w, need) VALUES
 ('text', 'about', 'q', 'q:about', 1.6, 0), ('text', 'about', 'obj', 'word:тема', 1.2, 0),
 ('text', 'sense', 'obj', 'word:смысл', 1.4, 0), ('text', 'sense', 'act', 'verb:значить', 1.4, 0), ('text', 'sense', 'act', 'verb:означать', 1.4, 0),
 ('text', 'sense', 'obj', 'word:значение', 1.2, 0),
 ('text', 'tell', 'act', 'verb:пересказать', 1.4, 0), ('text', 'tell', 'act', 'verb:пересказывать', 1.4, 0), ('text', 'tell', 'obj', 'word:пересказ', 1.4, 0),
 ('text', 'tell', 'obj', 'word:суть', 1.2, 0), ('text', 'tell', 'act', 'verb:изложить', 1.2, 0),
 ('text', 'hero', 'obj', 'word:герой', 1.2, 0), ('text', 'hero', 'obj', 'word:персонаж', 1.2, 0),
 ('text', 'end', 'act', 'verb:кончиться', 1.2, 0), ('text', 'end', 'act', 'verb:закончиться', 1.2, 0), ('text', 'end', 'act', 'verb:кончаться', 1.2, 0),
 ('text', 'end', 'act', 'verb:завершиться', 1.2, 0), ('text', 'end', 'act', 'verb:заканчиваться', 1.2, 0),
 ('text', 'end', 'obj', 'word:конец', 1.2, 0), ('text', 'end', 'obj', 'word:финал', 1.2, 0), ('text', 'end', 'obj', 'word:итог', 1.2, 0),
 ('text', 'lesson', 'obj', 'word:мораль', 1.2, 0), ('text', 'lesson', 'obj', 'word:вывод', 1.2, 0), ('text', 'lesson', 'obj', 'word:идея', 1.2, 0),
 ('text', 'why', 'q', 'q:why', 1.2, 0),
 ('text', 'read', 'act', 'verb:прочитать', 1.0, 0), ('text', 'read', 'act', 'verb:прочесть', 1.0, 0), ('text', 'read', 'act', 'verb:послушать', 1.0, 0),
 ('text', 'read', 'act', 'verb:слушать', 1.0, 0), ('text', 'read', 'act', 'verb:запомнить', 1.0, 0);
