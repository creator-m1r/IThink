-- Арбитр прочтений (f2-1-3, Rita/ai-engineer/02, 13): остальные восемь входных шлюзов и запрет обучения на вопросе.
-- Порядок n — прежний порядок ранних выходов RitaThinkEntry: абстракция и разбор текста — после произведения, план,
-- урок, человек, причина, масштаб, живое общение и рассуждение — после разбора текста. Шлюзы записи мира
-- (learn_isa, learnTogether, learnProcess, toldStore) названы в arbitrator.learn_gate; урок — ответ о знании, не запись.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('arbitrator.gate', 1, 75, 'abstract', 'world', 'абстракция процессов: аналогия, динамика, следствия, плеер'),
  ('arbitrator.gate', 1, 90, 'plan', 'world', 'план сложной задачи: порядок шагов и цель'),
  ('arbitrator.gate', 1, 100, 'teach', 'world', 'урок и обучение человека; шлюз записи'),
  ('arbitrator.gate', 1, 110, 'person', 'world', 'вопрос о собеседнике из карты человека'),
  ('arbitrator.gate', 1, 120, 'cause', 'world', 'причина из разговора: объяснение и вопрос «почему»'),
  ('arbitrator.gate', 1, 130, 'scale', 'world', 'реплика только о слое масштаба'),
  ('arbitrator.gate', 1, 140, 'live', 'world', 'живое общение: прощание, благодарность, вопрос о себе'),
  ('arbitrator.gate', 1, 150, 'deduce', 'world', 'рассуждение по посылкам реплики: вывод, да или нет');

-- Омонимы между клаузами (f2-3-1, Rita/ai-engineer/02, 13): обороты вопроса, порядковые случаи и шаблоны ответа.
-- Код RitaHomonymSense только читает эти строки; русские слова в PHP не пишутся.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('arbitrator.gate', 1, 145, 'homonym', 'deduce', 'омонимы: контрастные клаузы, смыслы по контексту и развилка уточнения');

CREATE TABLE IF NOT EXISTS rita_gist_link_cue (
  kind VARCHAR(16) NOT NULL,
  key_name VARCHAR(40) NOT NULL,
  n INT NOT NULL,
  forms TEXT NOT NULL,
  note_ru TEXT,
  PRIMARY KEY (kind, key_name)
);
REPLACE INTO rita_gist_link_cue (kind, key_name, n, forms, note_ru) VALUES
  ('condition', 'if', 1, 'если|при условии', 'условие перед последующим фактом'),
  ('time', 'when', 2, 'когда|после того как|до того как', 'временная последовательность фактов'),
  ('cause', 'because', 3, 'потому что|так как|поскольку|оттого что|из-за того что|ибо', 'причина после границы предложения'),
  ('effect', 'therefore', 4, 'поэтому|следовательно|оттого|из-за этого', 'следствие после причины');

CREATE TABLE IF NOT EXISTS rita_homonym (
  kind     VARCHAR(24) NOT NULL,
  key_name VARCHAR(40) NOT NULL,
  value    TEXT NOT NULL,
  note_ru  TEXT,
  PRIMARY KEY (kind, key_name)
);

REPLACE INTO rita_homonym (kind, key_name, value, note_ru) VALUES
  ('cue', 'identity', 'одно и то же|один и тот же|одна и та же|одни и те же|тождественн|одинаков|то же самое|различа|разн', 'вопрос о тождестве или различии смыслов'),
  ('cue', 'which', 'какой|каком|какая|какую|какое|какие|каких|каким|который|котором|которая|которое|которые|которым|которой', 'вопрос, какой из смыслов имеется в виду'),
  ('cue', 'case', 'случа|смысл|значени', 'разговор о случае, смысле или значении слова'),
  ('cue', 'ordinal.0', 'первый|первом|первого|первому|первым|первая|первой|первое|первые|первых|первыми', 'первый случай'),
  ('cue', 'ordinal.1', 'второй|втором|второго|второму|вторым|вторая|второй|второе|вторые|вторых|вторыми', 'второй случай'),
  ('say', 'ordinal_label.0', 'В первом', 'наречие первого случая'),
  ('say', 'ordinal_label.1', 'Во втором', 'наречие второго случая'),
  ('say', 'diff', 'В первом случае {first}, а во втором — {second}.', 'разные смыслы одного слова по своим клаузам'),
  ('say', 'diff_identity', 'Нет, это разные понятия (омонимы): в первом случае {first}, а во втором — {second}.', 'ответ на вопрос о тождестве при разных смыслах'),
  ('say', 'same', 'Это одно и то же понятие: {label}.', 'обе клаузы об одном смысле'),
  ('say', 'pick', '{ordinal} случае {sense}.', 'определение смысла выбранного случая'),
  ('say', 'fork', 'Уточни, что имеется в виду: {first_label} или {second_label}?', 'развилка уточнения при близких очках двух смыслов');

-- Сверка утверждений (f2-3-2, Rita/ai-engineer/02, раздел 3; 00, цель 2, L-180, L-225): слои сверки с картиной мира.
-- Вид kind: verb_param — глагол процесса → параметры rita_measure по порядку предпочтения; unit — единица и перевод
-- в основную («основная числитель/знаменатель»); law_const — числа закона сохранения энергии. Код RitaVerifyClaim
-- только читает эти строки; русские слова в PHP не пишутся.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('arbitrator.gate', 1, 147, 'verify', 'deduce', 'сверка утверждений: сравнение величин, фазовые точки и закон сохранения энергии');

CREATE TABLE IF NOT EXISTS rita_verify (
  kind     VARCHAR(24) NOT NULL,
  key_name VARCHAR(60) NOT NULL,
  value    TEXT NOT NULL,
  note_ru  TEXT,
  PRIMARY KEY (kind, key_name)
);

REPLACE INTO rita_verify (kind, key_name, value, note_ru) VALUES
  ('verb_param', 'замерзать',   'melting_point|melting_temperature|freezing_point', 'вода замерзает — точка плавления (замерзания)'),
  ('verb_param', 'замёрзнуть',  'melting_point|melting_temperature|freezing_point', 'замёрзла — точка замерзания'),
  ('verb_param', 'замерзнуть',  'melting_point|melting_temperature|freezing_point', 'без ё'),
  ('verb_param', 'застывать',   'melting_point|melting_temperature|freezing_point', 'застывает — точка затвердевания'),
  ('verb_param', 'затвердевать','melting_point|melting_temperature|freezing_point', 'затвердевает — точка плавления'),
  ('verb_param', 'кипеть',      'boiling_point|boiling_temperature',                 'вода кипит — точка кипения'),
  ('verb_param', 'закипать',    'boiling_point|boiling_temperature',                 'закипает — точка кипения'),
  ('verb_param', 'вскипать',    'boiling_point|boiling_temperature',                 'вскипает — точка кипения'),
  ('verb_param', 'плавиться',   'melting_point|melting_temperature',                 'сталь плавится — точка плавления'),
  ('verb_param', 'расплавиться','melting_point|melting_temperature',                 'расплавилась — точка плавления'),
  ('unit', '°C',    '°C 1/1',       'градус Цельсия — как записано в rita_measure'),
  ('unit', 'C',     '°C 1/1',       'тот же градус без знака'),
  ('unit', 'градус',   '°C 1/1',    'температура словами: при ста градусах'),
  ('unit', 'градуса',  '°C 1/1',    'родительный падеж'),
  ('unit', 'градусах', '°C 1/1',    'предложный падеж'),
  ('unit', 'градусов', '°C 1/1',    'множественное число'),
  ('unit', 'кВт',   'Вт 1000/1',    'киловатт'),
  ('unit', 'МВт',   'Вт 1000000/1', 'мегаватт'),
  ('unit', 'ГВт',   'Вт 1000000000/1', 'гигаватт'),
  ('unit', 'т/ч',   'кг/с 5/18',    'тонна в час — расход поднимаемого груза'),
  ('unit', 'т/с',   'кг/с 1000/1',  'тонна в секунду'),
  ('unit', 'кг/с',  'кг/с 1/1',     'килограмм в секунду'),
  ('unit', 'ГПа',   'Па 1000000000/1', 'гигапаскаль'),
  ('law_const', 'g',   '9.81', 'ускорение свободного падения, м/с²'),
  ('law_const', 'eta', '0.95', 'КПД привода по умолчанию: доля полезной мощности'),
  ('base_role', 'кВт',   'power',  'мощность привода'),
  ('base_role', 'Вт',    'power',  'мощность привода'),
  ('base_role', 'т/ч',   'flow',   'производительность подъёма'),
  ('base_role', 'кг/с',  'flow',   'производительность подъёма'),
  ('base_role', 'м',     'height', 'высота подъёма');

REPLACE INTO rita_mind_say (key_name, n, say, note_ru) VALUES
  ('verify.isa_agree',    1, 'Да, {subj_label} — это {genus_label}. Так и записано: {proof}.', 'род подтверждён записью'),
  ('verify.isa_object',   1, 'Нет, {subj_label} — не {genus_label}, а {real_label}. Это доказано записями: {proof}.', 'род противоречит записи о несовместимости'),
  ('verify.measure_agree', 1, 'Да, {subj_label} {word} {obj_gen}: {title} — {va} и {vb} ({unit}).', 'сравнение величин подтверждено'),
  ('verify.measure_object', 1, 'Нет, не так: {title} — {va} и {vb} ({unit}). Значит, {win_label} {word} {lose_gen}.', 'сравнение величин опровергнуто'),
  ('verify.measure_equal', 1, 'Нет: по величине «{title}» оба равны — {va} ({unit}).', 'величины равны, утверждение о превосходстве неверно'),
  ('verify.phase_agree',  1, 'Да, {subj_label} {verb} при {said} {said_unit}: так и записано — {true_val} {true_unit}. Основание: {proof}.', 'точка перехода подтверждена'),
  ('verify.phase_object', 1, 'Нет, {subj_label} {verb} при {true_val} {true_unit}, а не при {said} {said_unit}. Это записано: {proof}.', 'ложная точка перехода'),
  ('verify.law_agree',    1, 'Да, проверка проходит: для такого подъёма нужно {need} Вт полезной мощности, а привод даёт {have} Вт. Закон сохранения энергии не нарушен ({proof}).', 'энергии достаточно'),
  ('verify.law_object',   1, 'Нет, так быть не может: чтобы поднимать с такой производительностью и на такую высоту, нужно {need} Вт полезной мощности, а {have} Вт недостаточно. Нарушен закон сохранения энергии ({proof}).', 'полезная мощность больше возможной');

-- Шкалы агрегатных состояний и числовые признаки родов (f2-3-3, Rita/ai-engineer/11, модуль 12; 12-ROADMAP ra2-1):
-- состояние вещества — место на шкале (твёрдое < жидкое < газообразное), знание одного состояния исключает другое;
-- признак рода — число (число сторон фигуры берётся из rita_measure, если в реплике его нет). Видо-временные формы
-- глаголов сведены таблицей deduce.form (99-brain-deduce.sql). Код RitaDeduceFrames только читает эти строки; русские
-- слова в PHP не пишутся.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('arbitrator.gate', 1, 148, 'frames', 'deduce', 'шкалы агрегатных состояний и числовые признаки родов'),
  ('deduce.state', 1, 5, 'твёрдый', 'agg:0', 'твёрдое состояние — начало шкалы'),
  ('deduce.state', 1, 10, 'жидкий', 'agg:1', 'жидкое состояние — середина шкалы'),
  ('deduce.state', 1, 15, 'газообразный', 'agg:2', 'газообразное состояние — конец шкалы'),
  ('deduce.state', 1, 20, 'жидкость', 'agg:1', 'жидкость — вещество в жидком состоянии'),
  ('deduce.state', 1, 25, 'газ', 'agg:2', 'газ — вещество в газообразном состоянии'),
  ('deduce.state', 1, 30, 'твёрдое_тело', 'agg:0', 'твёрдое тело — вещество в твёрдом состоянии'),
  ('deduce.feature', 1, 5, 'сторона', 'sides', 'число сторон фигуры — параметр rita_measure sides'),
  ('deduce.feature', 1, 10, 'угол', 'angles', 'число углов фигуры — параметр rita_measure angles'),
  ('deduce.frame', 1, 5, 'сколько', 'count', 'вопрос о числе признака рода'),
  ('deduce.frame', 1, 10, 'больше', 'more', 'признак больше у первого предмета'),
  ('deduce.frame', 1, 15, 'меньше', 'less', 'признак меньше у первого предмета'),
  ('deduce.frame', 1, 20, 'чем', 'than', 'второй предмет сравнения'),
  ('deduce.frame', 1, 25, 'ли', 'ask', 'вопрос да или нет'),
  ('deduce.frame', 1, 30, 'состояние', 'state', 'вопрос о состоянии вещества'),
  ('deduce.frame', 1, 35, 'вид', 'state', 'вопрос о виде вещества'),
  ('deduce.frame', 1, 40, 'что', 'wh', 'вопрос об имени или определении'),
  ('deduce.frame', 1, 45, 'кто', 'wh', NULL),
  ('deduce.frame', 1, 50, 'как', 'wh', NULL),
  ('deduce.frame', 1, 55, 'почему', 'wh', NULL),
  ('deduce.frame', 1, 60, 'где', 'wh', NULL),
  ('deduce.frame', 1, 65, 'когда', 'wh', NULL),
  ('deduce.frame', 1, 70, 'зачем', 'wh', NULL);

REPLACE INTO rita_mind_say (key_name, n, say, note_ru) VALUES
  ('frames.state_yes',     1, 'Да, {subj} {state}.', 'состояние подтверждено сказанным'),
  ('frames.state_no',      1, 'Нет, {subj} {state}.', 'состояние противоречит сказанному'),
  ('frames.state_which',   1, '{subj} {state}.', 'назвать состояние предмета'),
  ('frames.state_unknown', 1, 'Из сказанного это не следует.', 'состояние предмета не названо'),
  ('frames.feature_count', 1, 'Число {feature} у {subj} — {num}.', 'число сторон или углов рода'),
  ('frames.feature_more',  1, 'Да, число {feature} у {subj} — {num}, у {obj} — {other}.', 'признак рода у первого больше'),
  ('frames.feature_less',  1, 'Нет, число {feature} у {subj} — {num}, у {obj} — {other}.', 'признак рода у первого не больше'),
  ('frames.feature_unknown', 1, 'Из сказанного это не следует.', 'признак рода не назван');

CREATE TABLE IF NOT EXISTS rita_speech_plan (
  id VARCHAR(80) NOT NULL PRIMARY KEY,
  audience VARCHAR(24) NOT NULL,
  form VARCHAR(24) NOT NULL,
  query VARCHAR(80) NOT NULL,
  kind VARCHAR(80) NOT NULL,
  weight INTEGER NOT NULL DEFAULT 0,
  enabled INTEGER NOT NULL DEFAULT 1,
  marker TEXT NOT NULL DEFAULT '',
  source VARCHAR(120) NOT NULL
);

-- План речи (f2-4-1, Rita/ai-engineer/02, раздел 5): вес уместности утверждения для адресата и формы ответа.
-- kind: вид утверждения или статус знания; query: вид вопроса (или *); marker: явный языковой маркер допущения.
-- Строка вида утверждения (fact, measure, essence) даёт вес уместности содержания; строка статуса
-- (hypothesis, assumed) даёт языковой маркер: догадка или допущение никогда не выходят без своего слова.
-- enabled = 0 — утверждение этого вида адресату не показывается. Код RitaSpeechPlan только читает строки.
REPLACE INTO rita_speech_plan (id, audience, form, query, kind, weight, enabled, marker, source) VALUES
 ('general.define', 'general', '*', '*', 'define_genus', 95, 1, '', 'kb:99-speech-plan'),
 ('general.define_word', 'general', '*', '*', 'define', 90, 1, '', 'kb:99-speech-plan'),
 ('general.essence', 'general', '*', '*', 'essence', 80, 1, '', 'kb:99-speech-plan'),
 ('general.fact', 'general', '*', '*', 'fact', 60, 1, '', 'kb:99-speech-plan'),
 ('general.measure', 'general', '*', '*', 'measure', 55, 1, '', 'kb:99-speech-plan'),
 ('general.hypothesis', 'general', '*', '*', 'hypothesis', 50, 1, 'hypothesis', 'kb:99-speech-plan'),
 ('general.assumed', 'general', '*', '*', 'assumed', 45, 1, 'assumed', 'kb:99-speech-plan'),
 ('general.offer', 'general', '*', '*', 'offer', 10, 1, '', 'kb:99-speech-plan'),
 ('general.describe', 'general', '*', 'describe', 'describe', -20, 0, '', 'kb:99-speech-plan'),
 ('engineer.measure', 'engineer', '*', '*', 'measure', 110, 1, '', 'kb:99-speech-plan'),
 ('engineer.fact', 'engineer', '*', '*', 'fact', 100, 1, '', 'kb:99-speech-plan'),
 ('engineer.define', 'engineer', '*', '*', 'define_genus', 95, 1, '', 'kb:99-speech-plan'),
 ('engineer.define_word', 'engineer', '*', '*', 'define', 90, 1, '', 'kb:99-speech-plan'),
 ('engineer.assumed', 'engineer', '*', '*', 'assumed', 85, 1, 'assumed', 'kb:99-speech-plan'),
 ('engineer.hypothesis', 'engineer', '*', '*', 'hypothesis', 80, 1, 'hypothesis', 'kb:99-speech-plan'),
 ('engineer.essence', 'engineer', '*', '*', 'essence', 70, 1, '', 'kb:99-speech-plan'),
 ('engineer.offer', 'engineer', '*', '*', 'offer', 5, 1, '', 'kb:99-speech-plan'),
 ('engineer.describe', 'engineer', '*', 'describe', 'describe', -20, 0, '', 'kb:99-speech-plan'),
 ('school.define', 'schoolchild', '*', '*', 'define_genus', 115, 1, '', 'kb:99-speech-plan'),
 ('school.define_word', 'schoolchild', '*', '*', 'define', 110, 1, '', 'kb:99-speech-plan'),
 ('school.essence', 'schoolchild', '*', '*', 'essence', 105, 1, '', 'kb:99-speech-plan'),
 ('school.fact', 'schoolchild', '*', '*', 'fact', 30, 1, '', 'kb:99-speech-plan'),
 ('school.hypothesis', 'schoolchild', '*', '*', 'hypothesis', 75, 1, 'hypothesis', 'kb:99-speech-plan'),
 ('school.assumed', 'schoolchild', '*', '*', 'assumed', 70, 1, 'assumed', 'kb:99-speech-plan'),
 ('school.measure', 'schoolchild', '*', '*', 'measure', 35, 1, '', 'kb:99-speech-plan'),
 ('school.offer', 'schoolchild', '*', '*', 'offer', -20, 0, '', 'kb:99-speech-plan'),
 ('school.describe', 'schoolchild', '*', 'describe', 'describe', -20, 0, '', 'kb:99-speech-plan');

-- Как узнать адресата и форму ответа по словам просьбы (f2-4-1): forms — список оборотов через |.
-- Совпадение ищется целыми словами; больший вес решает спор двух оборотов. Слова живут только здесь.
CREATE TABLE IF NOT EXISTS rita_speech_cue (
  kind VARCHAR(16) NOT NULL,
  key_name VARCHAR(40) NOT NULL,
  forms TEXT NOT NULL,
  weight INTEGER NOT NULL DEFAULT 0,
  note_ru TEXT,
  source VARCHAR(120) NOT NULL,
  PRIMARY KEY (kind, key_name)
);

REPLACE INTO rita_speech_cue (kind, key_name, forms, weight, note_ru, source) VALUES
  ('audience', 'engineer', 'для инженера|инженеру|как инженер|для главного инженера|для специалиста|по-инженерному|с числами|с расчётом', 30, 'просит технический ответ', 'kb:99-speech-plan'),
  ('audience', 'schoolchild', 'для школьника|школьнику|как школьник|для ребёнка|ребёнку|для детей|простыми словами|объясни просто|попроще|на пальцах', 30, 'просит простой ответ', 'kb:99-speech-plan'),
  ('form', 'two_sentences', 'в двух предложениях|два предложения|двумя предложениями|в двух фразах', 20, 'ответ в двух предложениях', 'kb:99-speech-plan'),
  ('form', 'one_word', 'одним словом|одно слово|в двух словах|коротко|покороче', 20, 'ответ одним словом', 'kb:99-speech-plan'),
  ('form', 'normal', 'подробно|подробнее|развёрнуто|расскажи всё|как можно подробнее', 10, 'подробный ответ', 'kb:99-speech-plan');

CREATE TABLE IF NOT EXISTS rita_speech_volume (
  key_name VARCHAR(40) NOT NULL PRIMARY KEY,
  max_claims INTEGER NOT NULL DEFAULT 0,
  max_sentences INTEGER NOT NULL DEFAULT 0,
  max_chars INTEGER NOT NULL DEFAULT 0,
  source VARCHAR(120) NOT NULL
);

REPLACE INTO rita_speech_volume (key_name, max_claims, max_sentences, max_chars, source) VALUES
  ('one_word', 1, 1, 90, 'kb:99-speech-plan'),
  ('two_sentences', 2, 2, 240, 'kb:99-speech-plan'),
  ('normal', 0, 0, 0, 'kb:99-speech-plan');

-- Обратная самопроверка речи (f2-4-3, Rita/ai-engineer/02, раздел 5; 11, модуль 17): ответ читается заново и
-- сверяется с планом. Код RitaReverseVerify только читает эти строки; русские слова в PHP не пишутся.
-- kind unit — известные формы единиц (кроме мировых rita_si_unit); hedge — оборот догадки по умолчанию;
-- defect — пояснение расхождения для журнала rita_error.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('guard', 1, 200, 'reverse_verify', 'on', 'обратная смысловая проверка своего ответа перед выпуском');

CREATE TABLE IF NOT EXISTS rita_reverse_verify (
  kind     VARCHAR(24) NOT NULL,
  key_name VARCHAR(60) NOT NULL,
  value    TEXT NOT NULL,
  note_ru  TEXT,
  source   VARCHAR(120) NOT NULL,
  PRIMARY KEY (kind, key_name)
);

REPLACE INTO rita_reverse_verify (kind, key_name, value, note_ru, source) VALUES
  ('unit', '°C',   '°C',   'градус Цельсия', 'kb:99-speech-plan'),
  ('unit', 'Н',    'Н',    'ньютон', 'kb:99-speech-plan'),
  ('unit', 'Вт',   'Вт',   'ватт', 'kb:99-speech-plan'),
  ('unit', 'Дж',   'Дж',   'джоуль', 'kb:99-speech-plan'),
  ('unit', 'Па',   'Па',   'паскаль', 'kb:99-speech-plan'),
  ('unit', 'м/с',  'м/с',  'метр в секунду', 'kb:99-speech-plan'),
  ('unit', 'кг/м³','кг/м³','килограмм на кубический метр', 'kb:99-speech-plan'),
  ('hedge', 'hypothesis', 'наверное', 'оборот догадки по умолчанию', 'kb:99-speech-plan'),
  ('hedge', 'assumed',    'обычно',   'оборот допущения по умолчанию', 'kb:99-speech-plan'),
  ('hedge', 'unknown',    'не знаю',  'прямое незнание', 'kb:99-speech-plan'),
  ('defect', 'statement_lost', 'утверждение плана не найдено в ответе', 'утрата утверждения', 'kb:99-speech-plan'),
  ('defect', 'number_lost',    'число утверждения не найдено в ответе', 'потеря числа (trap 3)', 'kb:99-speech-plan'),
  ('defect', 'unit_lost',      'единица утверждения не найдена в ответе', 'потеря единицы (trap 3)', 'kb:99-speech-plan'),
  ('defect', 'number_extra',   'в ответе число, которого нет в плане', 'подмена числа', 'kb:99-speech-plan'),
  ('defect', 'marker_lost',    'маркер допущения снят', 'догадка без своего слова', 'kb:99-speech-plan'),
  ('defect', 'subject_swap',   'подлежащее подменено', 'подмена субъекта', 'kb:99-speech-plan'),
  ('pronoun', 'он',  '1', 'местоимение — не подмена подлежащего', 'kb:99-speech-plan'),
  ('pronoun', 'она', '1', NULL, 'kb:99-speech-plan'),
  ('pronoun', 'оно', '1', NULL, 'kb:99-speech-plan'),
  ('pronoun', 'они', '1', NULL, 'kb:99-speech-plan'),
  ('pronoun', 'это', '1', NULL, 'kb:99-speech-plan'),
  ('pronoun', 'этот', '1', NULL, 'kb:99-speech-plan'),
  ('pronoun', 'эта', '1', NULL, 'kb:99-speech-plan'),
  ('pronoun', 'тот', '1', NULL, 'kb:99-speech-plan'),
  ('pronoun', 'та',  '1', NULL, 'kb:99-speech-plan'),
  ('pronoun', 'то',  '1', NULL, 'kb:99-speech-plan'),
  ('pronoun', 'его', '1', NULL, 'kb:99-speech-plan'),
  ('pronoun', 'её',  '1', NULL, 'kb:99-speech-plan'),
  ('pronoun', 'их',  '1', NULL, 'kb:99-speech-plan'),
  ('pronoun', 'свой', '1', NULL, 'kb:99-speech-plan'),
  ('pronoun', 'сам', '1', NULL, 'kb:99-speech-plan'),
  ('pronoun', 'весь', '1', NULL, 'kb:99-speech-plan'),
  ('pronoun', 'каждый', '1', NULL, 'kb:99-speech-plan');
