-- Данные модулей живого общения по шифрам (D-607m): слова ответов и соответствия — здесь, логика — в шифрах
-- Rita/learn/mind/84-dialog.cipher, 85-comm.cipher, 86-meaning.cipher (код пишет Рита, Rita/var/code/cipher/mind_*.php).
-- Таблицы дорожек s, t, u (rita_comm_*, rita_dialog_*, rita_meaning_*) модули только читают.

-- Эмоция собеседника → ответ из rita_dialog_emotion_response (поддержка, радость, спокойное разъяснение).
CREATE TABLE IF NOT EXISTS rita_talk_emotion_reply (emotion VARCHAR(24) PRIMARY KEY, response_id VARCHAR(40) NOT NULL);
INSERT OR REPLACE INTO rita_talk_emotion_reply (emotion, response_id) VALUES
  ('joy', 'reply.joy'), ('sadness', 'reply.support'), ('distress', 'reply.support'), ('fear', 'reply.support'),
  ('anger', 'reply.calm'), ('confusion', 'reply.calm'), ('mixed', 'reply.mixed');

-- Реплики модулей: {name}, {act} и т. п. — места подстановки.
CREATE TABLE IF NOT EXISTS rita_talk_dialog_say (id VARCHAR(40) PRIMARY KEY, text TEXT NOT NULL);
INSERT OR REPLACE INTO rita_talk_dialog_say (id, text) VALUES
  ('register.informal', 'Хорошо, давай на «ты».'),
  ('register.formal', 'Хорошо, буду обращаться к вам на «вы».'),
  ('close.informal', 'До встречи! Буду рада продолжить.'),
  ('close.formal', 'До свидания! Буду рада продолжить.'),
  ('close.neutral', 'До свидания! Буду рада продолжить.'),
  ('figure', '«{form}» — {meaning} Пример: {example}'),
  ('figure.kind.idiom', 'Это фразеологизм.'),
  ('figure.kind.proverb', 'Это пословица.'),
  ('figure.kind.comparison', 'Это сравнение.'),
  ('figure.kind.metaphor', 'Это метафора.'),
  ('style.found', 'Стиль — {name}: {purpose}. Признаки: {marks}.'),
  ('style.none', 'Явных признаков функционального стиля в тексте не нашла: нужен текст подлиннее или с характерными словами.'),
  ('genre.parts', '{genre} — части по порядку: {parts}.'),
  ('predict.sure', 'Скорее всего дальше: «{next}»'),
  ('predict.maybe', 'Возможно, дальше: {list}. Что ближе?'),
  ('predict.none', 'Пока не знаю, что обычно следует за этим. Расскажи, что было дальше, — запомню.'),
  ('predict.empty', 'Расскажи сначала, что произошло, — тогда смогу предположить продолжение.'),
  ('restyle.none', 'Этой фразы нет среди проверенных параллельных примеров стилей — переписывать её по аналогии не стану, чтобы не исказить смысл.'),
  ('restyle.found', 'В стиле «{style}»: {text}'),
  ('speech.question', 'Чужой вопрос в косвенной речи требует частицы «ли» и другого порядка слов — пока перескажу только сообщение, не вопрос.'),
  ('speech.none', 'Не нашла прямой речи: нужно «Кто сказал: «…»» или ««…», — сказал кто».'),
  ('speech.result', 'Косвенной речью: {text}');

-- Ответ на «вы» (D-608m): что меняется при выбранном собеседником регистре formal. lemma — лемма → лемма при той же
-- граммеме; gram — граммема глагола → граммема; past_subject — подлежащее, после которого прошедшее время → past_pl;
-- prep_case — предлоги, после которых неоднозначная форма местоимения читается в предложном падеже.
CREATE TABLE IF NOT EXISTS rita_talk_register_map (kind VARCHAR(16) NOT NULL, a VARCHAR(40) NOT NULL, b VARCHAR(40) NOT NULL DEFAULT '', PRIMARY KEY (kind, a));
INSERT OR REPLACE INTO rita_talk_register_map (kind, a, b) VALUES
  ('lemma', 'ты', 'вы'), ('lemma', 'твой', 'ваш'),
  ('gram', '2s', '2p'), ('gram', 'imper_sg', 'imper_pl'),
  ('past_subject', 'ты', 'past_pl'),
  ('prep_case', 'о', ''), ('prep_case', 'об', ''), ('prep_case', 'обо', ''), ('prep_case', 'при', ''), ('prep_case', 'в', ''), ('prep_case', 'на', '');

-- Косвенная речь (D-609m): сдвиг лица в чужой речи по роду говорящего (m, f, pl; * — любой). lemma — лемма → лемма при той
-- же граммеме; fixed — притяжательное → неизменяемое слово; gram — граммема глагола → граммема; conj — союз; n_prefix —
-- буквы начала местоимения 3-го лица, перед которыми после предлога ставится «н» (к нему, у неё).
CREATE TABLE IF NOT EXISTS rita_talk_speech_shift (kind VARCHAR(16) NOT NULL, a VARCHAR(40) NOT NULL, g VARCHAR(4) NOT NULL, b VARCHAR(40) NOT NULL, PRIMARY KEY (kind, a, g));
INSERT OR REPLACE INTO rita_talk_speech_shift (kind, a, g, b) VALUES
  ('lemma', 'я', 'm', 'он'), ('lemma', 'я', 'f', 'она'), ('lemma', 'я', 'pl', 'они'), ('lemma', 'мы', '*', 'они'),
  ('fixed', 'мой', 'm', 'его'), ('fixed', 'мой', 'f', 'её'), ('fixed', 'мой', 'pl', 'их'), ('fixed', 'наш', '*', 'их'),
  ('gram', '1s', '*', '3s'), ('gram', '1p', '*', '3p'),
  ('conj', 'statement', '*', 'что'),
  ('n_prefix', 'е', '*', 'н'), ('n_prefix', 'ё', '*', 'н'), ('n_prefix', 'и', '*', 'н'), ('n_prefix', 'ю', '*', 'н'),
  ('prep_base', 'ко', '*', 'к'), ('prep_base', 'со', '*', 'с'), ('prep_base', 'во', '*', 'в'), ('prep_base', 'обо', '*', 'о'),
  ('prep_base', 'подо', '*', 'под'), ('prep_base', 'надо', '*', 'над'), ('prep_base', 'передо', '*', 'перед'),
  ('qword', 'кто', '*', ''), ('qword', 'что', '*', ''), ('qword', 'где', '*', ''), ('qword', 'когда', '*', ''), ('qword', 'куда', '*', ''),
  ('qword', 'откуда', '*', ''), ('qword', 'зачем', '*', ''), ('qword', 'почему', '*', ''), ('qword', 'как', '*', ''), ('qword', 'сколько', '*', ''),
  ('qword', 'какой', '*', ''), ('qword', 'чей', '*', ''), ('qword', 'который', '*', ''), ('qword', 'чем', '*', ''),
  ('particle', 'question', '*', 'ли');

-- Страдательный залог (D-610m): окончание инфинитива → окончание полного страдательного причастия; длинное окончание — первым.
-- Полученная форма принимается, только если разбор Риты узнаёт её (чередования «купить → купленный» без проверки не выдумываются).
CREATE TABLE IF NOT EXISTS rita_talk_passive_suffix (verb_end VARCHAR(12) PRIMARY KEY, part_end VARCHAR(12) NOT NULL);
INSERT OR REPLACE INTO rita_talk_passive_suffix (verb_end, part_end) VALUES
  ('ереть', 'ертый'), ('ить', 'енный'), ('еть', 'енный'), ('ать', 'анный'), ('ять', 'янный'),
  ('уть', 'утый'), ('ыть', 'ытый'), ('оть', 'отый');
INSERT OR REPLACE INTO rita_talk_dialog_say (id, text) VALUES
  ('voice.result', 'Страдательным залогом: {text}'),
  ('voice.none', 'Страдательный залог строю для простого предложения: кто — сделал (прошедшее время) — что, без определений; здесь условия не выполнены.'),
  ('voice.form', 'Не нашла проверенной формы причастия от «{verb}» — выдумывать не стану.');
-- Краткая форма причастия: окончание полной формы → основа краткой; окончание краткой по роду и числу (m, f, n, pl).
CREATE TABLE IF NOT EXISTS rita_talk_passive_short (kind VARCHAR(8) NOT NULL, a VARCHAR(12) NOT NULL, b VARCHAR(12) NOT NULL, PRIMARY KEY (kind, a));
INSERT OR REPLACE INTO rita_talk_passive_short (kind, a, b) VALUES
  ('base', 'нный', 'н'), ('base', 'тый', 'т'),
  ('end', 'm', ''), ('end', 'f', 'а'), ('end', 'n', 'о'), ('end', 'pl', 'ы');

-- Род и число личного местоимения 3-го лица по его парадигме в словаре Риты (D-610m): связность «она» → последний деятель
-- женского рода. pl — множественное число.
CREATE TABLE IF NOT EXISTS rita_talk_pronoun_gender (paradigm VARCHAR(24) PRIMARY KEY, g VARCHAR(4) NOT NULL);
INSERT OR REPLACE INTO rita_talk_pronoun_gender (paradigm, g) VALUES ('pron_on', 'm'), ('pron_ona', 'f'), ('pron_ono', 'n'), ('pron_oni', 'pl');

-- Слои правил предсказания по смыслу (D-612m): правила — в шифре 86-meaning, арифметики нет — на каждом слое выбор одного
-- значения из доступных; здесь только порог выбора: слой выбирает, если у него единственный победитель, встречавшийся не
-- реже min_n раз; ничья или реже — слово следующему слою.
DROP TABLE IF EXISTS rita_talk_meaning_layer;
CREATE TABLE IF NOT EXISTS rita_talk_meaning_rule (layer VARCHAR(16) PRIMARY KEY, ord INTEGER NOT NULL, min_n INTEGER NOT NULL, title TEXT NOT NULL);
-- Пороги подобраны на отдельной части сказок (E-268m): редкий переход — шум; привычка деятеля пока выключена (1000).
INSERT OR REPLACE INTO rita_talk_meaning_rule (layer, ord, min_n, title) VALUES
  ('object', 0, 1000, 'действие + предмет'),
  ('actor', 1, 5, 'сценарий этого деятеля'), ('chain', 2, 20, 'сценарии всех деятелей'),
  ('habit', 3, 1000, 'привычка деятеля'), ('prior', 4, 1, 'частое действие');

-- Буквы других письменностей на кириллице (D-613m): предложение с ними при чтении книги пропускается — в сборниках
-- сказок есть украинские и белорусские тексты, разбор Риты русский.
CREATE TABLE IF NOT EXISTS rita_talk_foreign_letter (letter VARCHAR(4) PRIMARY KEY, lang VARCHAR(8) NOT NULL);
INSERT OR IGNORE INTO rita_talk_foreign_letter (letter, lang) VALUES ('і', 'uk/be'), ('ї', 'uk'), ('є', 'uk'), ('ґ', 'uk'), ('ў', 'be'), ('ѣ', 'old'), ('ѳ', 'old');
