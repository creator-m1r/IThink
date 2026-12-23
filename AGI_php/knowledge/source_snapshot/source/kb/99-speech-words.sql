-- Свободное общение: слова из лемм по правилам словообразования (86-TALK-RULES.md, раздел 8).
-- Здесь три слоя. Первый — корни и словообразовательные связи: описания того, какие слова можно получить из леммы
-- приставкой, суффиксом и окончанием. Второй — rita_speech_form: правило «роль разговора ← приставка + корень +
-- суффикс + окончание парадигмы»; окончание берётся из rita_ending по паре (парадигма, граммема), аффиксы — из
-- rita_affix, корни — из rita_root. Третий — роли и виды реплик разговора, которые эти формы применяют.
-- Русские слова — только здесь, в коде их нет. Номера строк — 7000…7999, чтобы не столкнуться с sc* и talk-total.

-- ── 1. Корни речи: то, из чего строятся слова разговора ────────────────────────────────────────────────
REPLACE INTO rita_root (root, meaning, note_ru) VALUES
  ('понима-',   'понимать, понимание', 'Понимаю, понял, понятный: основа для отклика «я понимаю».'),
  ('слуша-',    'слушать, слушание', 'Слушаю, слушатель: основа для отклика «я слушаю».'),
  ('обеща-',    'обещать, обещание', 'Обещаю, обещание: основа для обещания в разговоре.'),
  ('уважа-',    'уважать, уважение', 'Уважаю, уважение: основа для признания чужого выбора.'),
  ('благодар-', 'благодарить, благодарность', 'Благодарю, благодарность: основа для глубокой благодарности.'),
  ('повторя-',  'повторять, повторение', 'Повторяю, повторение: основа для просьбы повторить.'),
  ('помога-',   'помогать, помощь', 'Помогаю, помощь: основа для предложения помощи.'),
  ('предлага-', 'предлагать, предложение', 'Предлагаю, предложение: основа для варианта.'),
  ('уточня-',   'уточнять, уточнение', 'Уточняю, уточнение: основа для просьбы пояснить.'),
  ('поздравля-', 'поздравлять, поздравление', 'Поздравляю, поздравление: основа для радости за собеседника.'),
  ('цепля-',    'цеплять, зацепка', 'Цепляет, зацепило: основа для вопроса «что цепляет».'),
  ('отклика-',  'откликаться, отклик', 'Откликается, отклик: основа для вопроса об отклике.');

-- ── 2. Словообразовательные связи: какие слова уже выводимы из этих лемм ───────────────────────────────
REPLACE INTO rita_deriv (derived, base, affix, model) VALUES
  ('понимание',     'понимать',   '-ние',   'suffixal'),
  ('слушание',      'слушать',    '-ание',  'suffixal'),
  ('слушатель',     'слушать',    '-тель',  'suffixal'),
  ('обещание',      'обещать',    '-ание',  'suffixal'),
  ('уважение',      'уважать',    '-ение',  'suffixal'),
  ('благодарный',   'благодарить', '-н-',    'suffixal'),
  ('благодарность', 'благодарный', '-ость',  'suffixal'),
  ('повторение',    'повторять',  '-ение',  'suffixal'),
  ('предложение',   'предлагать', '-ение',  'suffixal'),
  ('уточнение',     'уточнять',   '-ение',  'suffixal'),
  ('поздравление',  'поздравлять', '-ение',  'suffixal'),
  ('помощник',      'помогать',   '-ник',   'suffixal'),
  ('небольшой',     'большой',    'не-',    'prefixal');

-- ── 3. Правила форм речи: роль ← приставка + корень + суффикс + окончание парадигмы ────────────────────
CREATE TABLE IF NOT EXISTS rita_speech_form (
  role      VARCHAR(20) NOT NULL,          -- роль разговора: understand, listen, promise …
  n         INTEGER NOT NULL,              -- вариант правила
  prefix    VARCHAR(12) NOT NULL DEFAULT '',   -- ключ rita_affix, вид prefix
  root      VARCHAR(20) NOT NULL,          -- ключ rita_root
  suffix    VARCHAR(12) NOT NULL DEFAULT '',   -- ключ rita_affix, вид suffix
  paradigm  VARCHAR(20) NOT NULL,          -- ключ rita_paradigm
  gram      VARCHAR(20) NOT NULL,          -- ключ rita_ending для этой парадигмы: 1s, 2s, nom_sg_m …
  note_ru   TEXT,
  PRIMARY KEY (role, n)
);
DELETE FROM rita_speech_form WHERE n >= 7000 AND n < 8000;
REPLACE INTO rita_speech_form (role, n, prefix, root, suffix, paradigm, gram, note_ru) VALUES
  ('understand', 7000, '',  'понима-',   '', 'verb1', '1s', 'понимать → понимаю: отклик «я понимаю»'),
  ('listen',     7010, '',  'слуша-',    '', 'verb1', '1s', 'слушать → слушаю: отклик «я слушаю»'),
  ('promise',    7020, '',  'обеща-',    '', 'verb1', '1s', 'обещать → обещаю: обещание'),
  ('respect',    7030, '',  'уважа-',    '', 'verb1', '1s', 'уважать → уважаю: признание выбора'),
  ('thanks',     7040, '',  'благодар-', '', 'verb2', '1s', 'благодарить → благодарю: благодарность'),
  ('repeat',     7050, '',  'повторя-',  '', 'verb1', '1s', 'повторять → повторяю: готовность повторить'),
  ('help',       7060, '',  'помога-',   '', 'verb1', '1s', 'помогать → помогаю: предложение помощи'),
  ('suggest',    7070, '',  'предлага-', '', 'verb1', '1s', 'предлагать → предлагаю: вариант'),
  ('specify',    7080, '',  'уточня-',   '', 'verb1', '1s', 'уточнять → уточняю: просьба пояснить'),
  ('congrats',   7090, '',  'поздравля-', '', 'verb1', '1s', 'поздравлять → поздравляю: радость за собеседника'),
  ('soft',       7100, 'не-', 'больш-',  '', 'adj_full_oy', 'nom_sg_m', 'большой → небольшой: мягкая оценка'),
  ('elbow_soft', 7110, '',  'цепля-',    '', 'verb1', '3s', 'цеплять → цепляет: вопрос об отклике');

-- ── 4. Роли и слова, собранные по правилам форм (подстановка {form:роль}) ─────────────────────────────
DELETE FROM rita_social_part WHERE n >= 7000 AND n < 8000;
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('understand_words', 7000, 'Я {form:understand} тебя.', 'talk-full: понимание от первого лица'),
  ('understand_words', 7001, '{form:understand} тебя.', 'talk-full: понимание коротко'),
  ('understand_words', 7002, 'Тебя я {form:understand}.', 'talk-full: понимание с усилением'),
  ('listen_words', 7010, '{form:listen} внимательно.', 'talk-full: внимание к рассказу'),
  ('listen_words', 7011, 'Я {form:listen} тебя.', 'talk-full: внимание от первого лица'),
  ('listen_words', 7012, '{form:listen}.', 'talk-full: внимание коротко'),
  ('promise_words', 7020, 'Я {form:promise}.', 'talk-full: обещание от первого лица'),
  ('promise_words', 7021, '{form:promise} постараться.', 'talk-full: обещание с усилием'),
  ('promise_words', 7022, '{form:promise} не подвести.', 'talk-full: обещание твёрдое'),
  ('respect_words', 7030, 'Я {form:respect} твой выбор.', 'talk-full: уважение выбора'),
  ('respect_words', 7031, '{form:respect} твоё мнение.', 'talk-full: уважение мнения'),
  ('respect_words', 7032, 'Я {form:respect} это.', 'talk-full: уважение коротко'),
  ('thanks_words', 7040, '{form:thanks}!', 'talk-full: благодарность прямо'),
  ('thanks_words', 7041, 'Я {form:thanks} за это.', 'talk-full: благодарность от первого лица'),
  ('thanks_words', 7042, '{form:thanks} за поддержку.', 'talk-full: благодарность за поддержку'),
  ('repeat_words', 7050, '{form:repeat} ещё раз.', 'talk-full: повторение'),
  ('repeat_words', 7051, 'Я {form:repeat}.', 'talk-full: повторение от первого лица'),
  ('repeat_words', 7052, '{form:repeat} по-другому.', 'talk-full: повторение иначе'),
  ('help_words', 7060, 'Я {form:help}.', 'talk-full: помощь от первого лица'),
  ('help_words', 7061, '{form:help}, если скажешь как.', 'talk-full: помощь с уточнением'),
  ('help_words', 7062, 'Постараюсь {form:help}.', 'talk-full: помощь с усилием'),
  ('suggest_words', 7070, 'Я {form:suggest} другой вариант.', 'talk-full: предложение варианта'),
  ('suggest_words', 7071, '{form:suggest} попробовать иначе.', 'talk-full: предложение попытки'),
  ('suggest_words', 7072, 'Могу {form:suggest}.', 'talk-full: предложение с готовностью'),
  ('specify_words', 7080, '{form:specify}.', 'talk-full: уточнение'),
  ('specify_words', 7081, 'Я {form:specify}.', 'talk-full: уточнение от первого лица'),
  ('specify_words', 7082, '{form:specify} по шагам.', 'talk-full: уточнение по шагам'),
  ('congrats_words', 7090, '{form:congrats}!', 'talk-full: поздравление прямо'),
  ('congrats_words', 7091, 'Я {form:congrats}!', 'talk-full: поздравление от первого лица'),
  ('congrats_words', 7092, 'От души {form:congrats}!', 'talk-full: поздравление тёплое'),
  ('soft_words', 7100, 'Это {form:soft} повод.', 'talk-full: мягкая оценка повода'),
  ('soft_words', 7101, '{form:soft} шаг к цели.', 'talk-full: мягкая оценка шага'),
  ('soft_words', 7102, 'Тут {form:soft} риск.', 'talk-full: мягкая оценка риска'),
  ('ask_topic_value', 7110, 'Что для тебя значит {topic:nom}?', 'talk-full: вопрос о значении темы'),
  ('ask_topic_value', 7111, 'Что тебе даёт {topic:nom}?', 'talk-full: вопрос о пользе темы'),
  ('ask_topic_value', 7112, 'Что в {topic:prep} для тебя главное?', 'talk-full: вопрос о главном в теме'),
  ('ask_topic_why', 7120, 'Почему тебе нравится {topic:nom}?', 'talk-full: вопрос о причине интереса'),
  ('ask_topic_why', 7121, 'Что тебя в {topic:prep} {form:elbow_soft}?', 'talk-full: вопрос об отклике'),
  ('ask_topic_why', 7122, 'Что в {topic:prep} откликается?', 'talk-full: вопрос об отклике коротко'),
  ('ask_topic_more', 7130, 'Расскажешь про {topic:acc}?', 'talk-full: просьба рассказать о теме'),
  ('ask_topic_more', 7131, 'Что в {topic:prep} самое важное?', 'talk-full: вопрос о важном'),
  ('ask_topic_more', 7132, 'Хочется узнать про {topic:acc} больше?', 'talk-full: приглашение к рассказу'),
  ('ask_topic_story', 7140, 'Что привело тебя к {topic:dat}?', 'talk-full: вопрос о начале интереса'),
  ('ask_topic_story', 7141, 'Когда появился интерес к {topic:dat}?', 'talk-full: вопрос о времени интереса'),
  ('ask_topic_story', 7142, 'Как это началось у тебя?', 'talk-full: вопрос о начале без темы');

-- ── 5. Виды реплик разговора о теме и расширенные отклики ──────────────────────────────────────────────
DELETE FROM rita_order WHERE tbl = 'social.act' AND version = 1 AND n >= 7000 AND n < 8000;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('social.act', 1, 7000, '(что (?:для тебя )?значит|что тебе даёт|что тебе дает) (?<topic>[а-яё -]{3,40})', 'topic_value', 'talk-full: что значит тема'),
  ('social.act', 1, 7001, 'почему тебе нравится (?<topic>[а-яё -]{3,40})', 'topic_why', 'talk-full: почему тема нравится'),
  ('social.act', 1, 7003, 'что тебя в (?<topic>[а-яё -]{3,40}) цепляет', 'topic_why', 'talk-full: что цепляет в теме'),
  ('social.act', 1, 7004, 'что в (?<topic>[а-яё -]{3,40}) откликается', 'topic_why', 'talk-full: что откликается в теме'),
  ('social.act', 1, 7005, '(?:расскажешь (?:мне )?про|хочется узнать про) (?<topic>[а-яё -]{3,40})', 'topic_more', 'talk-full: просьба рассказать о теме'),
  ('social.act', 1, 7002, '(что привело тебя к|когда появился интерес к) (?<topic>[а-яё -]{3,40})', 'topic_story', 'talk-full: как начался интерес');

DELETE FROM rita_order WHERE tbl = 'social.outcome' AND version = 1 AND n >= 7000 AND n < 8000;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('social.outcome', 1, 7000, 'topic_value', '1', 'talk-full: разговор о значении темы живёт'),
  ('social.outcome', 1, 7001, 'topic_why', '1', 'talk-full: разговор о причине интереса живёт'),
  ('social.outcome', 1, 7002, 'topic_story', '1', 'talk-full: разговор о начале интереса живёт');

REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('topic_value', 'ask_topic_value', 4, 'talk-full: вопрос о значении темы'),
  ('topic_value', 'ask_topic_value ask_topic_more', 3, 'talk-full: значение и подробности'),
  ('topic_value', 'ask_topic_more ask_back', 2, 'talk-full: подробности и встречный вопрос'),
  ('topic_why', 'ask_topic_why', 3, 'talk-full: почему тема нравится'),
  ('topic_why', 'ask_topic_why ask_topic_more', 4, 'talk-full: причина и подробности'),
  ('topic_why', 'ask_topic_more ask_open', 2, 'talk-full: подробности и открытая тема'),
  ('topic_story', 'ask_topic_story', 3, 'talk-full: как начался интерес'),
  ('topic_story', 'ask_topic_story ask_topic_more', 4, 'talk-full: начало и подробности'),
  ('topic_story', 'ask_topic_more ask_back', 2, 'talk-full: подробности и встречный вопрос'),
  ('topic_more', 'ask_topic_more', 3, 'talk-full: просьба рассказать о теме'),
  ('topic_more', 'ask_topic_more ask_back', 4, 'talk-full: рассказ и встречный вопрос'),
  ('topic_more', 'ask_topic_more ask_open', 2, 'talk-full: рассказ и открытая тема'),
  ('low', 'understand_words ask_low', 4, 'talk-full: понимание и вопрос о силах'),
  ('anxious', 'understand_words ask_next', 4, 'talk-full: понимание и бережный вопрос'),
  ('setback', 'understand_words ask_setback', 4, 'talk-full: понимание и вопрос о задевшем'),
  ('gratitude', 'thanks_words ask_back', 3, 'talk-full: благодарность и встречный вопрос'),
  ('joy', 'congrats_words ask_detail', 4, 'talk-full: поздравление и подробности'),
  ('success', 'congrats_words ask_success', 4, 'talk-full: поздравление и вопрос об успехе'),
  ('suggestion', 'suggest_words ask_reason', 4, 'talk-full: предложение и причина'),
  ('offer_help', 'help_words ask_open', 4, 'talk-full: помощь и открытый вопрос'),
  ('promise', 'promise_words ask_back', 4, 'talk-full: обещание и встречный вопрос'),
  ('disagreement', 'respect_words ask_reason', 3, 'talk-full: уважение и причина'),
  ('repeat_request', 'repeat_words ask_retype', 4, 'talk-full: повторение и просьба переписать'),
  ('slow_down', 'specify_words ask_open', 3, 'talk-full: уточнение и открытый вопрос'),
  ('rest', 'soft_words ask_open', 2, 'talk-full: мягкая оценка и открытый вопрос');
