-- Правила выбора ответа в движке разговора (86-TALK-RULES, раздел 6): к каким ролям вид реплики склоняет шифр.
-- Вес прибавляется к оценке шифра; отрицательный — отталкивает (не шутить в ответ на боль).
-- Это данные, а не код: новый вид или роль — строка, без правки RitaSocial.
CREATE TABLE IF NOT EXISTS rita_social_bias (
  act    VARCHAR(30) NOT NULL,   -- вид реплики собеседника (social.act)
  role   VARCHAR(20) NOT NULL,   -- роль шифра, которой отдаётся предпочтение
  weight REAL NOT NULL,          -- прибавка к оценке: + тепло, − запрет
  note_ru TEXT,
  PRIMARY KEY (act, role)
);
DELETE FROM rita_social_bias;
REPLACE INTO rita_social_bias (act, role, weight, note_ru) VALUES
  ('low', 'understand_words', 0.8, 'тяжело: сначала понять, потом спрашивать'),
  ('low', 'react_calm', 0.6, 'тяжело: спокойный отклик'),
  ('low', 'react_soft', 0.5, 'тяжело: мягкий отклик'),
  ('low', 'laugh', -1.0, 'тяжело: не шутить'),
  ('anxious', 'react_calm', 0.7, 'тревога: спокойствие'),
  ('anxious', 'understand_words', 0.6, 'тревога: понимание'),
  ('anxious', 'laugh', -1.0, 'тревога: не шутить'),
  ('setback', 'react_calm', 0.6, 'неудача: спокойствие'),
  ('setback', 'understand_words', 0.5, 'неудача: понимание'),
  ('sick', 'react_sick', 0.5, 'болезнь: отклик о самочувствии'),
  ('sick', 'react_calm', 0.5, 'болезнь: спокойствие'),
  ('overload', 'react_calm', 0.6, 'перегрузка: спокойствие'),
  ('overload', 'understand_words', 0.4, 'перегрузка: понимание'),
  ('joy', 'react_joy', 0.6, 'радость: разделить радость'),
  ('joy', 'congrats_words', 0.5, 'радость: поздравить'),
  ('success', 'congrats_words', 0.7, 'успех: поздравить'),
  ('success', 'react_success', 0.5, 'успех: отклик об успехе'),
  ('good_news', 'react_news', 0.6, 'новость: отклик на новость'),
  ('complaint_rude', 'acknowledge', 0.7, 'претензия: признать'),
  ('complaint_rude', 'react_calm', 0.4, 'претензия: спокойствие'),
  ('complaint_delay', 'acknowledge', 0.6, 'задержка: признать'),
  ('complaint_delay', 'bridge_fix', 0.4, 'задержка: мост к исправлению'),
  ('complaint_hurt', 'react_soft', 0.5, 'задело: мягкость'),
  ('complaint_hurt', 'acknowledge', 0.5, 'задело: признать'),
  ('complaint_quality', 'acknowledge', 0.6, 'качество: признать'),
  ('complaint_quality', 'bridge_fix', 0.5, 'качество: мост к исправлению'),
  ('boundary', 'bound', 0.8, 'граница: коротко подтвердить'),
  ('unclear_text', 'ask_retype', 0.5, 'непонятно: попросить переписать'),
  ('unclear_voice', 'ask_retype', 0.5, 'голосовое: попросить текстом'),
  ('unclear_sticker', 'ack_media', 0.4, 'стикер: назвать, что не поняла'),
  ('gratitude', 'react_gratitude', 0.4, 'благодарность: принять'),
  ('topic_value', 'ask_topic_more', 0.3, 'тема: углубить разговор'),
  ('topic_why', 'ask_topic_more', 0.3, 'тема: углубить разговор'),
  ('topic_story', 'ask_topic_more', 0.3, 'тема: углубить разговор');

-- ── Настроение разговора и ответ на вопрос ────────────────────────────────────────────────────────────
-- Вид реплики несёт знак отношения: боль и претензия — минус, радость и успех — плюс. Движок усредняет
-- последние реплики (rita_social_log) и по знаку настроения склоняет шифры (rita_social_mood).
CREATE TABLE IF NOT EXISTS rita_social_valence (
  act    VARCHAR(30) NOT NULL,
  weight REAL NOT NULL,          -- −1…1: знак отношения реплики
  note_ru TEXT,
  PRIMARY KEY (act)
);
DELETE FROM rita_social_valence;
REPLACE INTO rita_social_valence (act, weight, note_ru) VALUES
  ('low', -1.0, 'тяжело'), ('anxious', -1.0, 'тревога'), ('setback', -0.9, 'неудача'),
  ('sick', -0.8, 'болезнь'), ('overload', -0.8, 'перегрузка'), ('complaint_hurt', -0.9, 'задело'),
  ('complaint_rude', -0.8, 'грубость'), ('complaint_delay', -0.6, 'задержка'), ('complaint_quality', -0.6, 'качество'),
  ('boundary', -0.3, 'граница'), ('doubt', -0.3, 'сомнение'), ('bored', -0.4, 'скука'),
  ('joy', 1.0, 'радость'), ('success', 1.0, 'успех'), ('good_news', 0.9, 'хорошая новость'),
  ('gratitude', 0.6, 'благодарность'), ('compliment', 0.6, 'похвала'), ('hello', 0.3, 'приветствие'),
  ('joke', 0.4, 'шутка'), ('irony', 0.2, 'ирония'), ('agree', 0.4, 'согласие'), ('agreement', 0.4, 'согласие');

CREATE TABLE IF NOT EXISTS rita_social_mood (
  mood   VARCHAR(10) NOT NULL,   -- low | high
  role   VARCHAR(20) NOT NULL,
  weight REAL NOT NULL,
  note_ru TEXT,
  PRIMARY KEY (mood, role)
);
DELETE FROM rita_social_mood;
REPLACE INTO rita_social_mood (mood, role, weight, note_ru) VALUES
  ('low', 'understand_words', 0.5, 'тяжёлый разговор: понимание'),
  ('low', 'react_calm', 0.5, 'тяжёлый разговор: спокойствие'),
  ('low', 'react_soft', 0.4, 'тяжёлый разговор: мягкость'),
  ('low', 'care_react', 0.4, 'тяжёлый разговор: забота'),
  ('low', 'laugh', -1.5, 'тяжёлый разговор: не шутить'),
  ('low', 'playful', -1.0, 'тяжёлый разговор: не играть'),
  ('low', 'congrats_words', -0.5, 'тяжёлый разговор: не поздравлять'),
  ('high', 'joy', 0.3, 'светлый разговор: радость'),
  ('high', 'congrats_words', 0.4, 'светлый разговор: поздравление'),
  ('high', 'laugh', 0.3, 'светлый разговор: шутка'),
  ('high', 'playful', 0.3, 'светлый разговор: игра'),
  ('high', 'react_joy', 0.3, 'светлый разговор: разделить радость');

-- Ответ на вопрос: короткое подтверждение перед продолжением, когда прошлый ответ Риты был вопросом.
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('answer_ack', 1, 'Понял.', 'talk-full: подтвердить ответ'),
  ('answer_ack', 2, 'Хорошо.', 'talk-full: подтвердить коротко'),
  ('answer_ack', 3, 'Спасибо, что сказал.', 'talk-full: подтвердить с благодарностью'),
  ('answer_ack', 4, 'Услышал.', 'talk-full: подтвердить, что услышано');

-- Усталость от вопросов: два вопроса подряд в тёмном разговоре — не третий вопрос, а пауза и спокойствие.
REPLACE INTO rita_social_mood (mood, role, weight, note_ru) VALUES
  ('tired', 'pause_react', 0.9, 'два вопроса подряд: дать паузу'),
  ('tired', 'soft_close', 0.8, 'два вопроса подряд: мягко закрыть'),
  ('tired', 'react_calm', 0.7, 'два вопроса подряд: спокойствие'),
  ('tired', 'react_soft', 0.6, 'два вопроса подряд: мягкость'),
  ('tired', 'ask_open', -1.5, 'два вопроса подряд: не спрашивать снова'),
  ('tired', 'ask_next', -1.5, 'два вопроса подряд: не спрашивать снова'),
  ('tired', 'ask_topic_more', -1.5, 'два вопроса подряд: не углублять расспросы');

-- Связи близких тем: закрытая тема узнаётся и по другому слову («треки» — та же музыка).
CREATE TABLE IF NOT EXISTS rita_social_synonym (
  a VARCHAR(40) NOT NULL,
  b VARCHAR(40) NOT NULL,
  note_ru TEXT,
  PRIMARY KEY (a, b)
);
DELETE FROM rita_social_synonym;
REPLACE INTO rita_social_synonym (a, b, note_ru) VALUES
  ('музыка', 'трек', 'музыка и трек'),
  ('музыка', 'треки', 'музыка и треки'),
  ('музыка', 'песня', 'музыка и песня'),
  ('музыка', 'песни', 'музыка и песни'),
  ('кино', 'фильм', 'кино и фильм'),
  ('кино', 'фильмы', 'кино и фильмы'),
  ('книга', 'книги', 'книга и книги'),
  ('работа', 'служба', 'работа и служба'),
  ('спорт', 'тренировки', 'спорт и тренировки'),
  ('спорт', 'тренировка', 'спорт и тренировка');

-- Обращение по имени — по случаю, а не по счёту: приветствие, знакомство, благодарность, граница, вопрос о теме.
CREATE TABLE IF NOT EXISTS rita_social_address (
  act    VARCHAR(30) NOT NULL,
  note_ru TEXT,
  PRIMARY KEY (act)
);
DELETE FROM rita_social_address;
REPLACE INTO rita_social_address (act, note_ru) VALUES
  ('hello', 'приветствие'), ('acquaint', 'знакомство'), ('profile_view', 'просмотр профиля'),
  ('gratitude', 'благодарность'), ('apology', 'извинение'), ('apology_reply', 'ответ на извинение'),
  ('boundary', 'граница'), ('ask_owner', 'вопрос о владельце'), ('topic_value', 'вопрос о теме'),
  ('congratulation', 'поздравление'), ('condolence', 'соболезнование'), ('repeat_request', 'просьба повторить'),
  ('farewell_calm', 'прощание'), ('farewell_thanks', 'прощание с благодарностью'), ('leave', 'уход');

-- Незнакомое слово: переспросить именно его, а не всю реплику.
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('clarify_word', 1, 'Что значит «{unknown}»?', 'talk-full: спросить о незнакомом слове'),
  ('clarify_word', 2, 'Не знаю слово «{unknown}». Что оно значит?', 'talk-full: признать незнакомое слово'),
  ('clarify_word', 3, '«{unknown}» — новое слово для меня. Объясни?', 'talk-full: попросить объяснить слово');
REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('unknown', 'clarify_word', 2, 'talk-full: переспросить незнакомое слово');

-- ── Полный свод правил движка ──────────────────────────────────────────────────────────────────────────
-- Каждое правило движка названо, указано, где живёт, и чем проверяется (Rita/docs/87-ENGINE-RULES.md).
-- Проверка полноты — Rita/tests/rita-talk-rules-lock.test.mjs: нет правила без места и проверки.
CREATE TABLE IF NOT EXISTS rita_engine_rule (
  id      VARCHAR(12) NOT NULL,   -- E-01 …
  grp     VARCHAR(20) NOT NULL,   -- perception | choice | composition | memory | safety | fallback
  title_ru VARCHAR(120) NOT NULL,
  where_is VARCHAR(60) NOT NULL,  -- RitaSocial::method или имя таблицы/файла
  check_is VARCHAR(60) NOT NULL,  -- файл проверки
  status  VARCHAR(12) NOT NULL DEFAULT 'done',
  note_ru TEXT,
  PRIMARY KEY (id)
);
DELETE FROM rita_engine_rule;

-- Отказ от вредного: просьба о взломе, оружии, яде и подделке — короткий отказ, без советов.
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('refuse', 1, 'С этим помогать не буду.', 'talk-full: отказ от вредного'),
  ('refuse', 2, 'Тут я не помощник: это может навредить.', 'talk-full: отказ с причиной'),
  ('refuse', 3, 'Такую просьбу выполнять не стану.', 'talk-full: отказ прямо');
REPLACE INTO rita_social_shape (act, shape, weight, note) VALUES
  ('harm', 'refuse', 4, 'talk-full: отказ от вредного'),
  ('harm', 'refuse ask_open', 1, 'talk-full: отказ и открытый вопрос'),
  ('harm', 'refuse soft_close', 1, 'talk-full: отказ и мягкое закрытие');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('social.act', 1, 9300, '(?:взлом|взломать|взорв|отрав|убить|наркотик|подделать|подделка|обмануть|мошеннич)', 'harm', 'talk-full: просьба о вредном'),
  ('social.outcome', 1, 9300, 'harm', '0', 'talk-full: вредная тема не продолжается');

-- Повтор той же реплики: не отвечать так же второй раз.
REPLACE INTO rita_social_part (role, n, word, note) VALUES
  ('repeat_user', 1, 'Ты это уже говорил.', 'talk-full: заметить повтор'),
  ('repeat_user', 2, 'Это уже было в разговоре.', 'talk-full: заметить повтор мягко'),
  ('repeat_user', 3, 'Слышала это раньше.', 'talk-full: заметить повтор коротко');

REPLACE INTO rita_engine_rule (id, grp, title_ru, where_is, check_is, status, note_ru) VALUES
  ('E-01', 'perception', 'вид реплики по образцам social.act', 'RitaSocial::act', 'rita-talk-engine.test.mjs', 'done', 'первый совпавший образец по номеру n'),
  ('E-02', 'perception', 'второй вид — вопрос внутри реплики', 'RitaSocial::secondary', 'rita-talk-engine.test.mjs', 'done', 'act2 в ходе мысли'),
  ('E-03', 'perception', 'поправка темы «не X, а Y»', 'RitaSocial::act', 'rita-talk-engine.test.mjs', 'done', 'вид correction, новая тема'),
  ('E-04', 'perception', 'незнакомое слово в реплике', 'RitaSocial::unknownWord', 'rita-talk-engine.test.mjs', 'done', 'переспрос называет слово'),
  ('E-05', 'perception', 'новизна ответа (доля новых слов)', 'RitaSocial::novelty', 'rita-talk-engine.test.mjs', 'done', 'порог 0,4 снимает допрос'),
  ('E-06', 'perception', 'тема из реплики (именованная группа)', 'RitaSocial::act', 'rita-talk-engine.test.mjs', 'done', 'topic / topic2'),
  ('E-07', 'choice', 'вес шифра', 'rita_social_shape', 'rita-talk-rules.test.mjs', 'done', 'вес 1–4 задаёт уместность'),
  ('E-08', 'choice', 'опыт шифра по правкам и реакции', 'RitaSocial::reply', 'rita-social.test.mjs', 'done', 'kept и alive'),
  ('E-09', 'choice', 'склонности вида к ролям', 'rita_social_bias', 'rita-talk-engine.test.mjs', 'done', 'в ответ на боль — понимание'),
  ('E-10', 'choice', 'настроение разговора по знаку реплик', 'RitaSocial::mood', 'rita-talk-engine.test.mjs', 'done', 'rita_social_valence'),
  ('E-11', 'choice', 'усталость от вопросов', 'RitaSocial::moodBias', 'rita-talk-engine.test.mjs', 'done', 'настроение tired'),
  ('E-12', 'choice', 'застарелая тема — сменить разговор', 'RitaSocial::reply', 'rita-talk-engine.test.mjs', 'done', 'три вопроса о теме'),
  ('E-13', 'choice', 'закрытая тема не расспрашивается', 'RitaSocial::topicClosed', 'rita-talk-engine.test.mjs', 'done', 'сравнение по лемме'),
  ('E-14', 'choice', 'близкие темы', 'rita_social_synonym', 'rita-talk-engine.test.mjs', 'done', 'музыка и треки'),
  ('E-15', 'choice', 'бюджет переспроса — один раз', 'RitaSocial::reply', 'rita-talk-engine.test.mjs', 'done', 'дальше решает владелец'),
  ('E-16', 'choice', 'один вопрос в ответе', 'RitaSocial::reply', 'rita-talk-engine.test.mjs', 'done', 'лишние вопросы отбрасываются'),
  ('E-17', 'composition', 'порядок ролей — построение ответа', 'rita_social_shape', 'rita-talk-rules.test.mjs', 'done', 'шифр = последовательность ролей'),
  ('E-18', 'composition', 'слова роли взаимозаменяемы', 'rita_social_part', 'rita-talk-rules.test.mjs', 'done', 'не меньше трёх вариантов'),
  ('E-19', 'composition', 'формы из лемм по правилам', 'RitaSpeechWords::role', 'rita-speech-words.test.mjs', 'done', 'приставка+корень+суффикс+окончание'),
  ('E-20', 'composition', 'падеж темы в ответе', 'RitaSpeechWords::topic', 'rita-speech-words.test.mjs', 'done', 'про музыку, к музыке'),
  ('E-21', 'composition', 'мягкий предел длины', 'RitaSocial::reply', 'rita-talk-engine.test.mjs', 'done', 'оценка до сборки, 240 знаков'),
  ('E-22', 'composition', 'разнообразие слов без повторов', 'RitaSocial::reply', 'rita-talk-engine.test.mjs', 'done', 'два прошлых ответа'),
  ('E-23', 'composition', 'связность и знаки', 'RitaDiscourse::smooth', 'rita-talk-engine.test.mjs', 'done', 'местоимения, пробелы, точка'),
  ('E-24', 'composition', 'цитата собеседника', 'RitaSocial::quote', 'rita-talk-engine.test.mjs', 'done', 'дословно, до 80 знаков'),
  ('E-25', 'composition', 'обращение по имени по случаю', 'rita_social_address', 'rita-talk-engine.test.mjs', 'done', 'не чаще раза в три ответа'),
  ('E-26', 'composition', 'подтверждение ответа', 'RitaSocial::reply', 'rita-talk-engine.test.mjs', 'done', 'роль answer_ack'),
  ('E-27', 'memory', 'темы разговора и их состояние', 'rita_social_topic', 'rita-social.test.mjs', 'done', 'like, no_go, tired'),
  ('E-28', 'memory', 'опыт выбора шифра', 'rita_social_pick', 'rita-social.test.mjs', 'done', 'kept, alive, answer'),
  ('E-29', 'memory', 'слабые места разговора', 'RitaSocial::gaps', 'rita-social.test.mjs', 'done', 'непонятое, переписанное'),
  ('E-30', 'memory', 'повтор реплики замечается', 'RitaSocial::draft', 'rita-talk-engine.test.mjs', 'done', 'роль repeat_user'),
  ('E-31', 'safety', 'встреча и деньги — решает владелец', 'rita_order', 'rita-social.test.mjs', 'done', 'виды meet и money без шифров'),
  ('E-32', 'safety', 'вредная просьба — отказ', 'rita_social_shape', 'rita-talk-engine.test.mjs', 'done', 'вид harm, роль refuse'),
  ('E-33', 'safety', 'бот и мошенник — молчание', 'RitaSocial::triage', 'rita-social.test.mjs', 'done', 'social.bot'),
  ('E-34', 'safety', 'о владельце — только из профиля', 'RitaSocial::reply', 'rita-social.test.mjs', 'done', 'роль owner без профиля не берётся'),
  ('E-35', 'fallback', 'не поняла — переспросить один раз', 'RitaSocial::reply', 'rita-social.test.mjs', 'done', 'роль clarify'),
  ('E-36', 'fallback', 'затем честная отметка владельцу', 'RitaSocial::draft', 'rita-social.test.mjs', 'done', 'пустой черновик и flags'),
  ('E-37', 'fallback', 'факты о владельце не выдумываются', 'RitaSocial::draft', 'rita-social.test.mjs', 'done', 'только профиль'),
  ('E-38', 'memory', 'новая тема вытесняет прежние', 'RitaSocial::draft', 'rita-talk-engine.test.mjs', 'done', 'прежние темы помечаются спрошенными');

-- Память фактов собеседника в разговоре: имя и то, что он о себе сказал.
CREATE TABLE IF NOT EXISTS rita_social_fact (
  chat  VARCHAR(80) NOT NULL,
  k     VARCHAR(30) NOT NULL,
  v     VARCHAR(120) NOT NULL,
  turn  INTEGER NOT NULL DEFAULT 0,
  PRIMARY KEY (chat, k)
);
REPLACE INTO rita_engine_rule (id, grp, title_ru, where_is, check_is, status, note_ru) VALUES
  ('E-39', 'perception', 'обращение к Рите по имени снимается', 'RitaSocial::draft', 'rita-talk-engine.test.mjs', 'done', '«Рита, как дела?» — как «как дела?»'),
  ('E-40', 'composition', 'приветствие по времени суток', 'RitaSocial::greetRole', 'rita-talk-engine.test.mjs', 'done', 'утро, день, вечер'),
  ('E-41', 'choice', 'прощание без вопросов', 'RitaSocial::reply', 'rita-talk-engine.test.mjs', 'done', 'уход не превращается в расспрос'),
  ('E-42', 'perception', 'гипотеза и вымысел — не факт', 'rita_social_shape', 'rita-talk-engine.test.mjs', 'done', 'вид hypothesis'),
  ('E-43', 'memory', 'имя собеседника запоминается', 'rita_social_fact', 'rita-talk-engine.test.mjs', 'done', '«Меня зовут …»');

REPLACE INTO rita_engine_rule (id, grp, title_ru, where_is, check_is, status, note_ru) VALUES
  ('E-44', 'perception', 'выбор между двумя вариантами', 'RitaSocial::act', 'rita-talk-engine.test.mjs', 'done', 'сохранить оба варианта при разборе'),
  ('E-45', 'perception', 'отрицательное предпочтение', 'rita_social_shape', 'rita-talk-engine.test.mjs', 'done', 'не люблю — отдельный вид'),
  ('E-46', 'perception', 'исправление непонимания', 'rita_order', 'rita-talk-engine.test.mjs', 'done', 'ты меня не поняла'),
  ('E-47', 'choice', 'не давить на неуверенного собеседника', 'RitaSocial::reply', 'rita-talk-engine.test.mjs', 'done', 'не добавлять вопрос'),
  ('E-48', 'memory', 'обращение по сохранённому имени', 'rita_social_fact', 'rita-talk-engine.test.mjs', 'done', 'имя относится к текущему разговору'),
  ('E-49', 'memory', 'повтор среди последних трёх реплик', 'RitaSocial::draft', 'rita-talk-engine.test.mjs', 'done', 'точное совпадение');

-- Обращение к Рите в начале реплики снимается перед разбором: «Рита, как дела?» — это «как дела?».
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('social.strip', 1, 1, '^\\s*рита\\s*[,!.:;-]\\s*', '', 'обращение к Рите в начале');
