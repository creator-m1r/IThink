-- Смысловой план ответа (f9-3-1, Rita/ai-engineer/36, раздел 3.1; 08-GENERATION, раздел 8; 88-СМ-35/37):
-- что сказать и в каком порядке — главное → обоснование → детали → оговорки → следующий шаг. Вид ответа
-- (answer_kind) задаёт, какие утверждения попадают в какую часть; объём — по намерению и сложности вопроса.
-- Код RitaDiscoursePlan только читает строки; русские слова и правила живут только здесь.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('guard', 1, 206, 'discourse_plan', 'on', 'смысловой план ответа: части главное-обоснование-детали-оговорки-шаг'),
  ('discourse.part', 1, 10, 'main',   'main',   'главное: прямой ответ на вопрос'),
  ('discourse.part', 1, 20, 'reason', 'reason', 'обоснование: почему это так, на каком основании'),
  ('discourse.part', 1, 30, 'detail', 'detail', 'подробности: части, свойства, примеры, меры'),
  ('discourse.part', 1, 40, 'caveat', 'caveat', 'оговорки: догадка, допущение, незнание'),
  ('discourse.part', 1, 50, 'next',   'next',   'следующий шаг: предложение продолжить'),
  ('discourse.complexity', 1, 10, 'simple_max_claims', '1', 'до скольких утверждений вопрос простой'),
  ('discourse.complexity', 1, 20, 'normal_max_claims', '3', 'до скольких утверждений вопрос обычный'),
  ('discourse.complexity', 1, 30, 'simple_max_chars', '48', 'короткая реплика — короткий ответ'),
  ('discourse.complexity', 1, 40, 'normal_max_chars', '180', 'обычная длина вопроса'),
  ('discourse.detail_cue', 1, 10, 'подробно',         'detailed', 'просьба рассказать подробно'),
  ('discourse.detail_cue', 1, 20, 'подробнее',        'detailed', NULL),
  ('discourse.detail_cue', 1, 30, 'развёрнуто',       'detailed', NULL),
  ('discourse.detail_cue', 1, 40, 'как можно подробнее', 'detailed', NULL);

-- Вид вопроса → вид ответа: какие утверждения считать главным ответом. Незнакомый вид — значение * (default).
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('discourse.kind', 1, 10,  'isa_check',      'yesno',   'проверка рода — да или нет'),
  ('discourse.kind', 1, 20,  'can',            'yesno',   'может ли — да или нет'),
  ('discourse.kind', 1, 30,  'cannot',         'yesno',   'чего не может — да или нет'),
  ('discourse.kind', 1, 40,  'quant',          'yesno',   'все ли — да или нет'),
  ('discourse.kind', 1, 50,  'see_check',      'yesno',   'видно ли — да или нет'),
  ('discourse.kind', 1, 60,  'define',         'define',  'что такое — определение'),
  ('discourse.kind', 1, 70,  'isa',            'define',  'кто это — определение'),
  ('discourse.kind', 1, 80,  'describe',       'define',  'расскажи о понятии'),
  ('discourse.kind', 1, 90,  'measure',        'measure', 'мера и число'),
  ('discourse.kind', 1, 100, 'calc',           'measure', 'расчёт'),
  ('discourse.kind', 1, 110, 'math',           'measure', 'задача'),
  ('discourse.kind', 1, 120, 'measure_compare','compare', 'сравнение величин'),
  ('discourse.kind', 1, 130, 'compare',        'compare', 'сравнение понятий'),
  ('discourse.kind', 1, 140, 'why',            'explain', 'почему — объяснение'),
  ('discourse.kind', 1, 150, 'cause',          'explain', 'причина'),
  ('discourse.kind', 1, 160, 'mechanism',      'explain', 'как устроено'),
  ('discourse.kind', 1, 170, 'law',            'explain', 'закон и правило'),
  ('discourse.kind', 1, 180, 'count',          'list',    'сколько и перечень'),
  ('discourse.kind', 1, 190, 'has_part',       'list',    'из чего состоит — перечень'),
  ('discourse.kind', 1, 200, 'made_of',        'list',    'материалы — перечень'),
  ('discourse.kind', 1, 210, 'made_from',      'list',    'из чего сделано — перечень'),
  ('discourse.kind', 1, 220, 'decompose',      'list',    'разложение на части'),
  ('discourse.kind', 1, 230, 'lineage',        'list',    'родословная — перечень'),
  ('discourse.kind', 1, 240, 'place',          'list',    'места — перечень'),
  ('discourse.kind', 1, 250, 'unknown',        'refuse',  'незнание — что именно неизвестно'),
  ('discourse.kind', 1, 260, 'can_check',      'yesno',   'можно ли — да или нет'),
  ('discourse.kind', 1, 270, 'learn_isa',      'define',  'новое понятие — определение'),
  ('discourse.kind', 1, 280, 'clarify_gap',    'refuse',  'не хватает сведений — честный отказ'),
  ('discourse.kind', 1, 290, 'unknown_words',  'refuse',  'незнакомые слова — честное незнание'),
  ('discourse.kind', 1, 300, 'time_order',     'explain', 'порядок событий — объяснение'),
  ('discourse.kind', 1, 310, 'when_event',     'measure', 'время события — мера'),
  ('discourse.kind', 1, 320, 'imagine',        'explain', 'представление — объяснение'),
  ('discourse.kind', 1, 330, 'remove',         'explain', 'удаление и последствия — объяснение'),
  ('discourse.kind', 1, 340, 'weakness',       'list',    'слабые места — перечень'),
  ('discourse.kind', 1, 350, 'domain_of',      'list',    'что входит в область — перечень'),
  ('discourse.kind', 1, 360, 'domain_history', 'explain', 'история области — объяснение'),
  ('discourse.kind', 1, 370, 'transform',      'explain', 'превращение — объяснение'),
  ('discourse.kind', 1, 380, 'transform_goal', 'explain', 'цель превращения — объяснение'),
  ('discourse.kind', 1, 390, 'make',           'explain', 'как сделать — объяснение'),
  ('discourse.kind', 1, 400, 'lineage_more',   'list',    'продолжение родословной — перечень'),
  ('discourse.kind', 1, 410, 'likes_ask',      'list',    'что нравится — перечень'),
  ('discourse.kind', 1, 420, 'like_tell',      'list',    'рассказ о пристрастиях — перечень'),
  ('discourse.kind', 1, 430, 'reflect',        'explain', 'размышление — объяснение');

CREATE TABLE IF NOT EXISTS rita_discourse_plan (
  answer_kind VARCHAR(24) NOT NULL,
  part        VARCHAR(16) NOT NULL,
  n           INTEGER NOT NULL DEFAULT 100,
  kinds       TEXT NOT NULL,
  weight      INTEGER NOT NULL DEFAULT 0,
  enabled     INTEGER NOT NULL DEFAULT 1,
  marker      TEXT NOT NULL DEFAULT '',
  source      VARCHAR(120) NOT NULL,
  note_ru     TEXT,
  PRIMARY KEY (answer_kind, part)
);

-- Порядок частей по видам ответа. kinds — утверждения (вид или статус) через |; * — любое. Точное совпадение
-- вида ответа и явный вид утверждения сильнее общего правила; weight решает прочий спор.
REPLACE INTO rita_discourse_plan (answer_kind, part, n, kinds, weight, enabled, marker, source, note_ru) VALUES
  ('*', 'reason', 20, 'why|why_known|why_isa_essence|cause|because|reason|reasoning|proof|proof_text|law|law_const|derive|derived|effects|effect|explain|basis|justify|mechanism', 30, 1, '', 'kb:99-lang-compose', 'обоснование по отношению'),
  ('*', 'caveat', 40, 'hypothesis|assumed|guess|unknown|uncertain|not_understood|not_parsed|no_relation|clarify_gap|quarantine', 40, 1, '', 'kb:99-lang-compose', 'догадка, допущение, незнание, отговорка'),
  ('*', 'detail', 30, 'has_part|field_has_part|field_made_of|field_made_from|part_event|part_events|made_of|made_from|material|materials|members|property|properties|measure|measure_band|count|counted|list|place|places|siblings|together|role_life|world_place_pn|member', 10, 1, '', 'kb:99-lang-compose', 'подробности: части, свойства, примеры'),
  ('*', 'next', 50, 'offer|by_the_way|fact_of_day|ask_more|ask_color|ask_pet_name|ritual|suggest|continuation', 40, 1, '', 'kb:99-lang-compose', 'предложение продолжить'),
  ('*', 'main', 10, '*', 0, 1, '', 'kb:99-lang-compose', 'прочее — прямой ответ'),
  ('yesno', 'main', 10, 'isa_agree|isa_object|isa_no|isa_yes|yes|no|can_yes|can_no|cannot_yes|cannot_no|cannot_given|cannot_uncertain|quant.all_typical|quant.all_no|quant.all_none|quant.some_pos|quant.some_yes|quant.unknown|verdict|membership|word_known|corrected|learned_fix', 60, 1, '', 'kb:99-lang-compose', 'прямой ответ да или нет'),
  ('define', 'main', 10, 'define_genus|define|define_word|essence|isa_agree|isa_object|isa_no|fact|siblings|together|told_recall|corrected|learned_definition|learned_fix', 60, 1, '', 'kb:99-lang-compose', 'определение и суть'),
  ('measure', 'main', 10, 'measure|measure_band|measure_compare|calc|math|count|counted|value|result|number|unit|corrected', 60, 1, '', 'kb:99-lang-compose', 'мера, число, расчёт'),
  ('compare', 'main', 10, 'compare|cmp|measure_compare|diff|same|similar|common|only_a|only_b|corrected', 60, 1, '', 'kb:99-lang-compose', 'общее и разное'),
  ('explain', 'main', 10, 'why|why_known|why_isa_essence|cause|because|effects|effect|explain|explain_two|explain_check|law|mechanism|derive|derived|corrected', 60, 1, '', 'kb:99-lang-compose', 'причина и устройство'),
  ('list', 'main', 10, 'has_part|field_has_part|field_made_of|field_made_from|made_of|made_from|part_event|part_events|count|counted|members|member|decompose|lineage|lineage_more|siblings|together|place|world_place_pn|corrected', 60, 1, '', 'kb:99-lang-compose', 'перечень частей и мест'),
  ('refuse', 'main', 10, 'unknown|unknown_word|unknown_words|no_relation|not_parsed|not_understood|none|refuse|refuse_harm|empty', 60, 1, '', 'kb:99-lang-compose', 'честное незнание и отказ');

CREATE TABLE IF NOT EXISTS rita_discourse_volume (
  intention  VARCHAR(40) NOT NULL,
  complexity VARCHAR(16) NOT NULL,
  max_parts  INTEGER NOT NULL DEFAULT 0,
  max_sentences INTEGER NOT NULL DEFAULT 0,
  max_chars  INTEGER NOT NULL DEFAULT 0,
  source     VARCHAR(120) NOT NULL,
  PRIMARY KEY (intention, complexity)
);

-- Объём ответа по намерению и сложности: короткий вопрос — короткий ответ, «объясни подробно» — развёрнутый.
-- intention = * — договор по умолчанию; precision = * — любая сложность. 0 — без предела по этой границе.
REPLACE INTO rita_discourse_volume (intention, complexity, max_parts, max_sentences, max_chars, source) VALUES
  ('*', 'simple',   2, 1, 140, 'kb:99-lang-compose'),
  ('*', 'normal',   4, 3, 340, 'kb:99-lang-compose'),
  ('*', 'detailed', 5, 8, 1200, 'kb:99-lang-compose'),
  ('yesno', '*',    2, 2, 260, 'kb:99-lang-compose'),
  ('refuse', '*',   2, 2, 260, 'kb:99-lang-compose'),
  ('list', '*',     4, 6, 700, 'kb:99-lang-compose'),
  ('measure', '*',  3, 4, 520, 'kb:99-lang-compose');

-- Абзацы и связность (f9-3-2, Rita/ai-engineer/36, раздел 3.2; 08-GENERATION): одна мысль на абзац, связки между
-- частями по отношению (причина — поэтому, уступка — однако, пример — например, вывод — итак), без повторов, ритм
-- предложений и пунктуация правилами. Код RitaComposeText только читает строки; слова и нормы живут здесь.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('guard', 1, 208, 'discourse_compose', 'on', 'связность ответа: связки, без повторов, ритм, пунктуация'),
  ('discourse.repeat', 1, 10, 'max_share', '0.34', 'предел доли повторов слов в ответе'),
  ('discourse.repeat', 1, 20, 'min_len', '4', 'слова короче в повтор не считаются'),
  ('discourse.rhythm', 1, 10, 'short_chars', '28', 'короткое предложение — знаков'),
  ('discourse.rhythm', 1, 20, 'long_chars', '180', 'длинное предложение — знаков'),
  ('discourse.rhythm', 1, 30, 'max_monotone', '2', 'подряд предложений одной длины — предел'),
  ('discourse.rhythm', 1, 40, 'max_sentences', '8', 'предложений в ответе — предел ритма'),
  ('discourse.compose', 1, 10, 'paragraph_parts', '4', 'с скольких частей ответ делится на абзацы'),
  ('discourse.compose', 1, 20, 'link_parts', '3', 'с скольких частей между ними ставятся связки'),
  ('discourse.marker', 1, 10, 'итак',      '1', 'предложение уже начинается со связки — своей чужой не добавляем'),
  ('discourse.marker', 1, 20, 'кстати',    '1', NULL),
  ('discourse.marker', 1, 30, 'правда',    '1', NULL),
  ('discourse.marker', 1, 40, 'однако',    '1', NULL),
  ('discourse.marker', 1, 50, 'например',  '1', NULL),
  ('discourse.marker', 1, 60, 'ведь',      '1', NULL),
  ('discourse.marker', 1, 70, 'поэтому',   '1', NULL),
  ('discourse.marker', 1, 80, 'значит',    '1', NULL),
  ('discourse.marker', 1, 90, 'интересный','1', 'оборот «интересный факт» — уже зачин'),
  ('discourse.marker', 1, 100, 'наконец',  '1', NULL),
  ('discourse.marker', 1, 110, 'впрочем',  '1', NULL),
  ('discourse.marker', 1, 120, 'смотри',   '1', NULL);

CREATE TABLE IF NOT EXISTS rita_discourse_link (
  from_part VARCHAR(16) NOT NULL DEFAULT '*',
  to_part   VARCHAR(16) NOT NULL,
  n         INTEGER NOT NULL DEFAULT 100,
  link      VARCHAR(48) NOT NULL,
  intro     INTEGER NOT NULL DEFAULT 0,
  enabled   INTEGER NOT NULL DEFAULT 1,
  source    VARCHAR(120) NOT NULL,
  note_ru   TEXT,
  PRIMARY KEY (from_part, to_part)
);

-- Связка между частями: точная пара (from_part, to_part) сильнее общей по to_part. intro — вводное слово: после
-- связки ставится запятая. Здесь же «поэтому» (причина), «однако» (уступка), «например» (пример), «итак» (вывод).
REPLACE INTO rita_discourse_link (from_part, to_part, n, link, intro, enabled, source, note_ru) VALUES
  ('*',      'next',   10, 'итак',     1, 1, 'kb:99-lang-compose', 'вывод: следующий шаг после сути'),
  ('detail', 'next',   20, 'итак',     1, 1, 'kb:99-lang-compose', 'вывод после подробностей'),
  ('reason', 'next',   20, 'итак',     1, 1, 'kb:99-lang-compose', 'вывод после обоснования'),
  ('*',      'caveat', 10, 'правда',   1, 1, 'kb:99-lang-compose', 'уступка: оговорка после сути'),
  ('detail', 'caveat', 20, 'однако',   0, 1, 'kb:99-lang-compose', 'уступка после подробностей'),
  ('reason', 'detail', 10, 'поэтому',  0, 1, 'kb:99-lang-compose', 'причина: следствие из обоснования'),
  ('main',   'detail', 30, 'например', 1, 1, 'kb:99-lang-compose', 'пример: подробность после главного');

CREATE TABLE IF NOT EXISTS rita_discourse_punct (
  rule    VARCHAR(32) NOT NULL,
  n       INTEGER NOT NULL DEFAULT 100,
  enabled INTEGER NOT NULL DEFAULT 1,
  source  VARCHAR(120) NOT NULL,
  note_ru TEXT,
  PRIMARY KEY (rule)
);

-- Пунктуация правилами: порядок применения — по n; имя правила — код (порядок), набор включённых правил — данные.
REPLACE INTO rita_discourse_punct (rule, n, enabled, source, note_ru) VALUES
  ('intro_comma', 10, 1, 'kb:99-lang-compose', 'запятая после вводной связки'),
  ('space_before_punct', 20, 1, 'kb:99-lang-compose', 'пробел перед знаком препинания — убрать'),
  ('double_dot', 30, 1, 'kb:99-lang-compose', 'двойная точка — одна'),
  ('dash_space', 40, 1, 'kb:99-lang-compose', 'тире окружено пробелами');

-- Регистр и стиль (f9-3-3, Rita/ai-engineer/36, раздел 3.4): обращение на «ты» (правило владельца), разговорный или
-- технический тон по теме, термины с пояснением при первом упоминании, единицы СИ и числа по правилам. Код
-- RitaComposeStyle только применяет строки; русские слова и нормы живут здесь.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('guard', 1, 210, 'discourse_style', 'on', 'регистр и стиль: на «ты», тон по теме, термины, числа и единицы'),
  ('style.number', 1, 10, 'talk_max', '10', 'в разговоре числа до этого — словом'),
  ('style.number', 1, 20, 'calc_max', '0', 'в расчёте все числа цифрами');

CREATE TABLE IF NOT EXISTS rita_style_rule (
  kind      VARCHAR(24) NOT NULL,
  key_name  VARCHAR(64) NOT NULL,
  val       VARCHAR(200) NOT NULL,
  extra     VARCHAR(32) NOT NULL DEFAULT '',
  n         INTEGER NOT NULL DEFAULT 100,
  enabled   INTEGER NOT NULL DEFAULT 1,
  source    VARCHAR(120) NOT NULL,
  note_ru   TEXT,
  PRIMARY KEY (kind, key_name)
);

-- Обращение на «ты» (kind address): форма второго лица множественного числа → форма «ты». Сохранение заглавной буквы —
-- в коде; здесь только пары слов.
REPLACE INTO rita_style_rule (kind, key_name, val, extra, n, enabled, source, note_ru) VALUES
  ('address', 'вы',       'ты',      '', 10, 1, 'kb:99-lang-compose', 'обращение владельца — на «ты»'),
  ('address', 'вас',      'тебя',    '', 20, 1, 'kb:99-lang-compose', NULL),
  ('address', 'вам',      'тебе',    '', 30, 1, 'kb:99-lang-compose', NULL),
  ('address', 'вами',     'тобой',   '', 40, 1, 'kb:99-lang-compose', NULL),
  ('address', 'ваш',      'твой',    '', 50, 1, 'kb:99-lang-compose', NULL),
  ('address', 'ваша',     'твоя',    '', 60, 1, 'kb:99-lang-compose', NULL),
  ('address', 'ваше',     'твоё',    '', 70, 1, 'kb:99-lang-compose', NULL),
  ('address', 'ваши',     'твои',    '', 80, 1, 'kb:99-lang-compose', NULL),
  ('address', 'вашего',   'твоего',  '', 90, 1, 'kb:99-lang-compose', NULL),
  ('address', 'вашему',   'твоему',  '', 100, 1, 'kb:99-lang-compose', NULL),
  ('address', 'вашим',    'твоим',   '', 110, 1, 'kb:99-lang-compose', NULL),
  ('address', 'вашей',    'твоей',   '', 120, 1, 'kb:99-lang-compose', NULL),
  ('address', 'ваших',    'твоих',   '', 130, 1, 'kb:99-lang-compose', NULL),
  ('address', 'вашем',    'твоём',   '', 140, 1, 'kb:99-lang-compose', NULL),
  ('address', 'вашу',     'твою',    '', 150, 1, 'kb:99-lang-compose', NULL),
  ('address', 'вашими',   'твоими',  '', 160, 1, 'kb:99-lang-compose', NULL),
  ('address', 'знаете',   'знаешь',  '', 200, 1, 'kb:99-lang-compose', 'второе лицо множественного — к «ты»'),
  ('address', 'думаете',  'думаешь', '', 210, 1, 'kb:99-lang-compose', NULL),
  ('address', 'хотите',   'хочешь',  '', 220, 1, 'kb:99-lang-compose', NULL),
  ('address', 'можете',   'можешь',  '', 230, 1, 'kb:99-lang-compose', NULL),
  ('address', 'говорите', 'говоришь','', 240, 1, 'kb:99-lang-compose', NULL),
  ('address', 'видите',   'видишь',  '', 250, 1, 'kb:99-lang-compose', NULL),
  ('address', 'любите',   'любишь',  '', 260, 1, 'kb:99-lang-compose', NULL),
  ('address', 'помните',  'помнишь', '', 270, 1, 'kb:99-lang-compose', NULL),
  ('address', 'понимаете','понимаешь','',280, 1, 'kb:99-lang-compose', NULL),
  ('address', 'живёте',   'живёшь',  '', 290, 1, 'kb:99-lang-compose', NULL),
  ('address', 'скажете',  'скажешь', '', 300, 1, 'kb:99-lang-compose', NULL),
  ('address', 'ответите', 'ответишь','', 310, 1, 'kb:99-lang-compose', NULL),
  ('address', 'скажите',  'скажи',   '', 400, 1, 'kb:99-lang-compose', 'повелительное наклонение множественного — к «ты»'),
  ('address', 'посмотрите','посмотри','',410, 1, 'kb:99-lang-compose', NULL),
  ('address', 'расскажите','расскажи','',420, 1, 'kb:99-lang-compose', NULL),
  ('address', 'подумайте', 'подумай', '', 430, 1, 'kb:99-lang-compose', NULL),
  ('address', 'ответьте',  'ответь',  '', 440, 1, 'kb:99-lang-compose', NULL),
  ('address', 'помогите',  'помоги',  '', 450, 1, 'kb:99-lang-compose', NULL);

-- Тон по теме (kind tone): технический (technical) для мер, расчётов и устройства; разговорный (talk) для прочего.
-- Ключ * — договор по умолчанию.
REPLACE INTO rita_style_rule (kind, key_name, val, extra, n, enabled, source, note_ru) VALUES
  ('tone', '*',              'talk',      '', 10, 1, 'kb:99-lang-compose', 'договор: разговорный тон'),
  ('tone', 'measure',        'technical', '', 20, 1, 'kb:99-lang-compose', 'мера и число — технический тон'),
  ('tone', 'calc',           'technical', '', 30, 1, 'kb:99-lang-compose', NULL),
  ('tone', 'math',           'technical', '', 40, 1, 'kb:99-lang-compose', NULL),
  ('tone', 'when_event',     'technical', '', 50, 1, 'kb:99-lang-compose', NULL),
  ('tone', 'mechanism',      'technical', '', 60, 1, 'kb:99-lang-compose', NULL),
  ('tone', 'law',            'technical', '', 70, 1, 'kb:99-lang-compose', NULL),
  ('tone', 'make',           'technical', '', 80, 1, 'kb:99-lang-compose', NULL),
  ('tone', 'transform',      'technical', '', 90, 1, 'kb:99-lang-compose', NULL),
  ('tone', 'transform_goal', 'technical', '', 100, 1, 'kb:99-lang-compose', NULL),
  ('tone', 'define',         'talk',      '', 150, 1, 'kb:99-lang-compose', 'определение и беседа — разговорный тон'),
  ('tone', 'isa',            'talk',      '', 160, 1, 'kb:99-lang-compose', NULL),
  ('tone', 'describe',       'talk',      '', 170, 1, 'kb:99-lang-compose', NULL),
  ('tone', 'why',            'talk',      '', 180, 1, 'kb:99-lang-compose', NULL),
  ('tone', 'place',          'talk',      '', 190, 1, 'kb:99-lang-compose', NULL),
  ('tone', 'history',        'talk',      '', 200, 1, 'kb:99-lang-compose', NULL),
  ('tone', 'domain_history', 'talk',      '', 210, 1, 'kb:99-lang-compose', NULL),
  ('tone', 'has_part',       'talk',      '', 220, 1, 'kb:99-lang-compose', NULL),
  ('tone', 'list',           'talk',      '', 230, 1, 'kb:99-lang-compose', NULL);

-- Термины с пояснением при первом упоминании (kind term): ключ — основа термина, значение — пояснение без скобок.
REPLACE INTO rita_style_rule (kind, key_name, val, extra, n, enabled, source, note_ru) VALUES
  ('term', 'подшипник',     'опора вращающегося вала',          '', 10, 1, 'kb:99-lang-compose', NULL),
  ('term', 'редуктор',      'механизм, понижающий частоту вращения', '', 20, 1, 'kb:99-lang-compose', NULL),
  ('term', 'шпонка',        'деталь, передающая момент от вала', '', 30, 1, 'kb:99-lang-compose', NULL),
  ('term', 'шероховатость', 'мера неровностей поверхности',      '', 40, 1, 'kb:99-lang-compose', NULL),
  ('term', 'кавитация',     'образование пузырьков в жидкости',  '', 50, 1, 'kb:99-lang-compose', NULL),
  ('term', 'концентратор',  'место, где напряжение растёт',      '', 60, 1, 'kb:99-lang-compose', NULL),
  ('term', 'полиспаст',     'система блоков для подъёма груза',  '', 70, 1, 'kb:99-lang-compose', NULL),
  ('term', 'фланец',        'плоский выступ для соединения',     '', 80, 1, 'kb:99-lang-compose', NULL);

-- Единицы СИ (kind unit): ключ — как единица может стоять в тексте, значение — русский канон. extra = 0 — единица
-- пишется слитно с числом (процент), иначе между числом и единицей пробел.
REPLACE INTO rita_style_rule (kind, key_name, val, extra, n, enabled, source, note_ru) VALUES
  ('unit', 'kg',    'кг',  '1', 10, 1, 'kb:99-lang-compose', 'латиница — русский канон'),
  ('unit', 'mm',    'мм',  '1', 20, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'km',    'км',  '1', 30, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'cm',    'см',  '1', 40, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'm',     'м',   '1', 50, 1, 'kb:99-lang-compose', NULL),
  ('unit', 's',     'с',   '1', 60, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'N',     'Н',   '1', 70, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'kN',    'кН',  '1', 80, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'Pa',    'Па',  '1', 90, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'kPa',   'кПа', '1', 100, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'MPa',   'МПа', '1', 110, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'W',     'Вт',  '1', 120, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'J',     'Дж',  '1', 130, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'кг',    'кг',  '1', 200, 1, 'kb:99-lang-compose', 'русский канон'),
  ('unit', 'г',     'г',   '1', 210, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'т',     'т',   '1', 220, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'мм',    'мм',  '1', 230, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'см',    'см',  '1', 240, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'дм',    'дм',  '1', 250, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'км',    'км',  '1', 260, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'м',     'м',   '1', 270, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'с',     'с',   '1', 280, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'мин',   'мин', '1', 290, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'ч',     'ч',   '1', 300, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'Н',     'Н',   '1', 310, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'кН',    'кН',  '1', 320, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'Па',    'Па',  '1', 330, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'кПа',   'кПа', '1', 340, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'МПа',   'МПа', '1', 350, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'Вт',    'Вт',  '1', 360, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'кВт',   'кВт', '1', 370, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'Дж',    'Дж',  '1', 380, 1, 'kb:99-lang-compose', NULL),
  ('unit', '°C',    '°C',  '1', 390, 1, 'kb:99-lang-compose', NULL),
  ('unit', 'об/мин','об/мин','1',400, 1, 'kb:99-lang-compose', NULL),
  ('unit', '%',     '%',   '0', 500, 1, 'kb:99-lang-compose', 'процент пишется слитно с числом');

-- Числа по правилам (kind number): до порога в разговоре число пишется словом (talk_max в rita_order style.number).
REPLACE INTO rita_style_rule (kind, key_name, val, extra, n, enabled, source, note_ru) VALUES
  ('number', '1',  'один',    '', 10, 1, 'kb:99-lang-compose', NULL),
  ('number', '2',  'два',     '', 20, 1, 'kb:99-lang-compose', NULL),
  ('number', '3',  'три',     '', 30, 1, 'kb:99-lang-compose', NULL),
  ('number', '4',  'четыре',  '', 40, 1, 'kb:99-lang-compose', NULL),
  ('number', '5',  'пять',    '', 50, 1, 'kb:99-lang-compose', NULL),
  ('number', '6',  'шесть',   '', 60, 1, 'kb:99-lang-compose', NULL),
  ('number', '7',  'семь',    '', 70, 1, 'kb:99-lang-compose', NULL),
  ('number', '8',  'восемь',  '', 80, 1, 'kb:99-lang-compose', NULL),
  ('number', '9',  'девять',  '', 90, 1, 'kb:99-lang-compose', NULL),
  ('number', '10', 'десять',  '', 100, 1, 'kb:99-lang-compose', NULL);

-- Обратная проверка собранного текста против плана (f9-3-4, Rita/ai-engineer/36, раздел 3.5; 13, ловушка 3): каждое
-- утверждение плана должно читаться в ответе (100 %), а формы — согласоваться по rita_agree. Код RitaComposeVerify
-- только читает строки; порог и включение слоя живут здесь.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('guard', 1, 212, 'discourse_verify', 'on', 'обратная проверка текста: 100 % утверждений плана и согласование форм'),
  ('verify.overlap', 1, 10, 'min_share', '0.6', 'доля содержательных слов утверждения, найденных в ответе');
