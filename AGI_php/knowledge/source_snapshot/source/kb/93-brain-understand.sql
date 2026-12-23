-- Рита: понимание текста (Rita/docs/27-UNDERSTANDING.md) — схемы предложения, из которых следуют связи картины мира,
-- притяжательные местоимения, конструкции ответа «запомнила». Код — Rita/brain/language/understanding/RitaExtract.php: в нём порядок
-- разбора, а какой предлог и глагол дают какую связь — здесь.

DELETE FROM rita_extract_rule;
REPLACE INTO rita_extract_rule (scheme, head, prep, gram, rel, theme, ord, note_ru) VALUES
  -- Связка «X — это Y …»: предложные группы говорят о X.
  ('copula_attr', '', 'без', 'gen', 'lacks', 'left', 1, 'банкетка — скамья без спинки'),
  ('copula_attr', '', 'с', 'ins', 'has_part', 'left', 2, 'пуфик — сиденье с мягкой обивкой'),
  ('copula_attr', '', 'на', 'prep', 'has_part', 'left', 3, 'табурет — сиденье на ножках'),
  ('copula_attr', '', 'из', 'gen', 'made_of', 'left', 4, 'бокал — сосуд из стекла'),
  ('copula_attr', '', 'для', 'gen', 'used_for', 'left', 5, 'стеллаж — мебель для хранения'),
  -- «У X есть Y и Z», «у X четыре ножки»; «у X нет Y».
  ('owner', '', '', 'nom', 'has_part', 'owner', 1, 'у банкетки четыре ножки и мягкое сиденье'),
  ('owner_neg', '', '', 'gen', 'lacks', 'owner', 1, 'у табурета нет спинки'),
  -- Глагол и его зависимая группа.
  ('verb', 'состоять', 'из', 'gen', 'has_part', 'subj', 1, 'велосипед состоит из рамы и колёс'),
  ('verb', 'иметь', '', 'acc', 'has_part', 'subj', 2, 'кресло имеет подлокотники'),
  ('verb', 'включать', '', 'acc', 'has_part', 'subj', 3, 'набор включает отвёртку'),
  ('verb', 'делать', 'из', 'gen', 'made_of', 'obj', 4, 'пуфик делают из поролона'),
  ('verb', 'изготавливать', 'из', 'gen', 'made_of', 'obj', 5, NULL),
  ('verb', 'производить', 'из', 'gen', 'made_of', 'obj', 6, NULL),
  ('verb', 'шить', 'из', 'gen', 'made_of', 'obj', 7, NULL),
  ('verb', 'строить', 'из', 'gen', 'made_of', 'obj', 8, NULL),
  ('verb', 'делаться', 'из', 'gen', 'made_of', 'subj', 9, 'стекло делается из песка'),
  ('verb', 'изготавливаться', 'из', 'gen', 'made_of', 'subj', 10, NULL),
  ('verb', 'служить', 'для', 'gen', 'used_for', 'subj', 11, 'полка служит для хранения'),
  ('verb', 'использоваться', 'для', 'gen', 'used_for', 'subj', 12, NULL),
  ('verb', 'применяться', 'для', 'gen', 'used_for', 'subj', 13, NULL),
  ('verb', 'использовать', 'для', 'gen', 'used_for', 'obj', 14, 'дрель используют для сверления'),
  ('verb', 'жить', 'в', 'prep', 'lives_in', 'subj', 15, 'медведь живёт в лесу'),
  ('verb', 'обитать', 'в', 'prep', 'lives_in', 'subj', 16, NULL),
  ('verb', 'работать', '', 'ins', 'works_as', 'subj', 17, 'брат работает сварщиком'),
  ('verb', 'являться', '', 'ins', 'is_a', 'subj', 18, 'кит является млекопитающим'),
  ('verb', 'относиться', 'к', 'dat', 'is_a', 'subj', 19, 'кит относится к млекопитающим'),
  -- Обороты: «с помощью сварки» — орудие действия.
  ('phrase', 'помощь', 'с', 'ins', 'instrument', 'subj', 1, 'соединяет детали с помощью сварки'),
  ('phrase', 'помощь', 'при', 'prep', 'instrument', 'subj', 2, 'при помощи клея'),
  -- Любой другой глагол настоящего времени о роде («сварщик соединяет детали») — умение; творительный без
  -- предлога — орудие («режет ножом»).
  ('svo', '', '', 'acc', 'can', 'subj', 1, 'сварщик соединяет детали'),
  ('svo', '', '', 'ins', 'instrument', 'subj', 2, 'повар режет ножом'),
  -- Притяжательные: «мой брат» — личное собеседника, не общее знание о мире.
  ('possessive', 'мой', '', '', 'personal', 'subj', 1, 'мой брат работает сварщиком'),
  ('possessive', 'наш', '', '', 'personal', 'subj', 2, NULL);

-- Притяжательные местоимения — указатели на собеседника (без значения слово читалось бы как «мочь» или «мыть»).
REPLACE INTO rita_sense (lemma, n, concept, class, register, status, source, note_ru) VALUES
  ('мой', 1, 'ptr:my', 'property', 'common', 'kb', 'kb', 'принадлежит говорящему'),
  ('наш', 1, 'ptr:our', 'property', 'common', 'kb', 'kb', NULL),
  ('твой', 1, 'ptr:your', 'property', 'common', 'kb', 'kb', 'принадлежит Рите'),
  ('ваш', 1, 'ptr:your', 'property', 'common', 'kb', 'kb', NULL);

-- Ответ на понятое: «Запомнила: …» и связи, для которых нет общей конструкции.
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n BETWEEN 420 AND 429;
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('understood', 'learned_lacks', 'learned_isa', 'learned_works', 'learned_lives', 'learned_personal', 'learned_word', 'learned_for');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 420, 'kind = understood', 'out:understood', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 421, 'kind = learned_lacks', 'out:learned_lacks', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 422, 'kind = learned_isa', 'out:learned_isa', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 423, 'kind = learned_works', 'out:learned_works', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 424, 'kind = learned_lives', 'out:learned_lives', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 425, 'kind = learned_personal', 'out:learned_personal', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 426, 'kind = learned_word', 'out:learned_word', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 427, 'kind = learned_for', 'out:learned_for', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'understood', 1, 'w:Запомнила', '', 'req', 'Запомнила'),
  ('ru', 'learned_lacks', 1, 'w:у', 'cap', 'req', 'У банкетки нет спинки'),
  ('ru', 'learned_lacks', 2, 'c:theme', 'case=gen', 'req', NULL),
  ('ru', 'learned_lacks', 3, 'w:нет', '', 'req', NULL),
  ('ru', 'learned_lacks', 4, 'l:items', 'case=gen num=auto', 'req', NULL),
  ('ru', 'learned_isa', 1, 'c:theme', 'case=nom cap', 'req', 'Импасто — техника живописи'),
  ('ru', 'learned_isa', 2, 'p:—', '', 'req', NULL),
  ('ru', 'learned_isa', 3, 'c:genus', 'case=nom mods=props', 'req', NULL),
  ('ru', 'learned_works', 1, 'c:theme', 'case=nom cap', 'req', 'Сварщик работает на заводе'),
  ('ru', 'learned_works', 2, 'v:работать', 'subj=theme', 'req', NULL),
  ('ru', 'learned_works', 3, 'c:role', 'case=ins', 'req', NULL),
  ('ru', 'learned_lives', 1, 'c:theme', 'case=nom cap', 'req', 'Медведь живёт в лесу'),
  ('ru', 'learned_lives', 2, 'v:жить', 'subj=theme', 'req', NULL),
  ('ru', 'learned_lives', 3, 'w:в', '', 'req', NULL),
  ('ru', 'learned_lives', 4, 'c:place', 'case=loc', 'req', NULL),
  ('ru', 'learned_for', 1, 'c:theme', 'case=acc cap', 'req', 'Стеллаж используют для хранения'),
  ('ru', 'learned_for', 2, 'x:использовать', 'gram=3p', 'req', NULL),
  ('ru', 'learned_for', 3, 'w:для', '', 'req', NULL),
  ('ru', 'learned_for', 4, 'l:items', 'case=gen', 'req', NULL),
  ('ru', 'learned_personal', 1, 'w:Запомню', '', 'req', 'Запомню про тебя: брат — Олег, работает сварщиком'),
  ('ru', 'learned_personal', 2, 'w:про', '', 'req', NULL),
  ('ru', 'learned_personal', 3, 'w:тебя', '', 'req', NULL),
  ('ru', 'learned_personal', 4, 'p::', '', 'req', NULL),
  ('ru', 'learned_personal', 5, 's:facts', '', 'req', NULL),
  ('ru', 'learned_word', 1, 'w:Новое', 'cap', 'req', 'Новое слово «банкетка» — запомню, как оно склоняется'),
  ('ru', 'learned_word', 2, 'w:слово', '', 'req', NULL),
  ('ru', 'learned_word', 3, 'q:word', '', 'req', NULL),
  ('ru', 'learned_word', 4, 'p:—', '', 'req', NULL),
  ('ru', 'learned_word', 5, 'w:запомню', '', 'req', NULL),
  ('ru', 'learned_word', 6, 'p:,', '', 'req', NULL),
  ('ru', 'learned_word', 7, 'w:как', '', 'req', NULL),
  ('ru', 'learned_word', 8, 'w:оно', '', 'req', NULL),
  ('ru', 'learned_word', 9, 'v:склоняться', 'subj=it', 'req', NULL);

-- «Чего нет у банкетки?» — выученное отсутствие частей.
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'think.query' AND n = 505;
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 505, 'qword = q:what and has(owner) and lemmas = нет', 'out:lacks', NULL, 'чего нет у банкетки?', 'human', NULL);
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 428;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'lacks_unknown';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 428, 'kind = lacks_unknown', 'out:lacks_unknown', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'lacks_unknown', 1, 'w:Не', '', 'req', 'Не знаю, чего нет у банкетки'),
  ('ru', 'lacks_unknown', 2, 'v:знать', 'subj=speaker', 'req', NULL),
  ('ru', 'lacks_unknown', 3, 'p:,', '', 'req', NULL),
  ('ru', 'lacks_unknown', 4, 'w:чего', '', 'req', NULL),
  ('ru', 'lacks_unknown', 5, 'w:нет', '', 'req', NULL),
  ('ru', 'lacks_unknown', 6, 'w:у', '', 'req', NULL),
  ('ru', 'lacks_unknown', 7, 'c:theme', 'case=gen', 'req', NULL);

-- Многозначность по связи: «из дерева» — материал (obj:wood), а не растение; «живёт в лесу» — место. Род, среди видов
-- которого ищется понятие зависимого слова.
DELETE FROM rita_order WHERE tbl = 'extract.obj_genus' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('extract.obj_genus', 1, 1, 'made_of', 'obj:material', 'из дерева — древесина'),
  ('extract.obj_genus', 1, 2, 'lacks', 'obj:part', NULL),
  ('extract.obj_genus', 1, 3, 'has_part', 'obj:part', 'у стула — ножка, а не ножка гриба: часть изделия, если такая есть');

-- Сказанное уже известно: «Да, это я знаю: …».
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 429;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'known_lead';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 429, 'kind = known_lead', 'out:known_lead', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'known_lead', 1, 'w:Да', 'cap', 'req', 'Да, это я знаю'),
  ('ru', 'known_lead', 2, 'p:,', '', 'req', NULL),
  ('ru', 'known_lead', 3, 'w:это', '', 'req', NULL),
  ('ru', 'known_lead', 4, 'w:я', '', 'req', NULL),
  ('ru', 'known_lead', 5, 'v:знать', 'subj=speaker', 'req', NULL);

-- Местный падеж после «в» и «на» («в лесу», «на полу»): частые слова — в 94-brain-classes.sql, здесь — дополнение;
-- остальные Рита запоминает из речи.
DELETE FROM rita_wordform_exception WHERE gram = 'loc_sg' AND note_ru = 'loc';
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('ряд', 'loc_sg', 'ряду', 'loc'),
  ('круг', 'loc_sg', 'кругу', 'loc'),
  ('бок', 'loc_sg', 'боку', 'loc'),
  ('нос', 'loc_sg', 'носу', 'loc'),
  ('рот', 'loc_sg', 'рту', 'loc'),
  ('глаз', 'loc_sg', 'глазу', 'loc'),
  ('мех', 'loc_sg', 'меху', 'loc'),
  ('дым', 'loc_sg', 'дыму', 'loc'),
  ('хлев', 'loc_sg', 'хлеву', 'loc'),
  ('аэропорт', 'loc_sg', 'аэропорту', 'loc'),
  ('цех', 'loc_sg', 'цеху', 'loc'),
  ('Крым', 'loc_sg', 'Крыму', 'loc');

-- Словообразование: незнакомое слово понимается по строению (RitaDerive). Длинные суффиксы — раньше коротких.
DELETE FROM rita_wf_rule;
REPLACE INTO rita_wf_rule (suffix, kind, base_pos, base_ends, ord, note_ru) VALUES
  ('льщик', 'agent', 'VERB', 'ть', 1, 'сверлильщик — тот, кто сверлит'),
  ('щик', 'agent', 'VERB', 'ить|ать|ять|еть|ть', 2, 'сварщик — тот, кто сварит'),
  ('чик', 'agent', 'VERB', 'ить|ать|ять|ть', 3, 'переводчик — тот, кто переводит'),
  ('тель', 'agent', 'VERB', 'ть', 4, 'водитель — тот, кто водит; двигатель — то, что двигает'),
  ('лка', 'tool', 'VERB', 'ть', 5, 'точилка — то, чем точат'),
  ('ование', 'process', 'VERB', 'овать', 6, 'фрезерование — действие: фрезеровать'),
  ('ение', 'process', 'VERB', 'ить|еть', 7, 'сверление — действие: сверлить'),
  ('ание', 'process', 'VERB', 'ать', 8, 'шлифование — действие: шлифовать'),
  ('яние', 'process', 'VERB', 'ять', 9, NULL),
  ('ость', 'property', 'ADJ', 'ый|ий|ой', 10, 'водонепроницаемость — свойство: быть водонепроницаемым'),
  ('есть', 'property', 'ADJ', 'ый|ий', 11, NULL);

DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n BETWEEN 430 AND 434;
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('derive_agent', 'derive_tool', 'derive_process', 'derive_property');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 430, 'kind = derive_agent', 'out:derive_agent', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 431, 'kind = derive_tool', 'out:derive_tool', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 432, 'kind = derive_process', 'out:derive_process', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 433, 'kind = derive_property', 'out:derive_property', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'derive_agent', 1, 'w:Судя', '', 'req', 'Судя по строению слова, сверлильщик — тот, кто сверлит'),
  ('ru', 'derive_agent', 2, 'w:по', '', 'req', NULL),
  ('ru', 'derive_agent', 3, 'w:строению', '', 'req', NULL),
  ('ru', 'derive_agent', 4, 'w:слова', '', 'req', NULL),
  ('ru', 'derive_agent', 5, 'p:,', '', 'req', NULL),
  ('ru', 'derive_agent', 6, 's:word', '', 'req', NULL),
  ('ru', 'derive_agent', 7, 'p:—', '', 'req', NULL),
  ('ru', 'derive_agent', 8, 's:who', '', 'req', NULL),
  ('ru', 'derive_agent', 9, 'x:base', 'gram=3s', 'req', NULL),
  ('ru', 'derive_tool', 1, 'w:Судя', '', 'req', 'Судя по строению слова, точилка — то, чем точат'),
  ('ru', 'derive_tool', 2, 'w:по', '', 'req', NULL),
  ('ru', 'derive_tool', 3, 'w:строению', '', 'req', NULL),
  ('ru', 'derive_tool', 4, 'w:слова', '', 'req', NULL),
  ('ru', 'derive_tool', 5, 'p:,', '', 'req', NULL),
  ('ru', 'derive_tool', 6, 's:word', '', 'req', NULL),
  ('ru', 'derive_tool', 7, 'p:—', '', 'req', NULL),
  ('ru', 'derive_tool', 8, 'w:то', '', 'req', NULL),
  ('ru', 'derive_tool', 9, 'p:,', '', 'req', NULL),
  ('ru', 'derive_tool', 10, 'w:чем', '', 'req', NULL),
  ('ru', 'derive_tool', 11, 'x:base', 'gram=3p', 'req', NULL),
  ('ru', 'derive_process', 1, 'w:Судя', '', 'req', 'Судя по строению слова, сверление — действие: сверлить'),
  ('ru', 'derive_process', 2, 'w:по', '', 'req', NULL),
  ('ru', 'derive_process', 3, 'w:строению', '', 'req', NULL),
  ('ru', 'derive_process', 4, 'w:слова', '', 'req', NULL),
  ('ru', 'derive_process', 5, 'p:,', '', 'req', NULL),
  ('ru', 'derive_process', 6, 's:word', '', 'req', NULL),
  ('ru', 'derive_process', 7, 'p:—', '', 'req', NULL),
  ('ru', 'derive_process', 8, 'w:действие', '', 'req', NULL),
  ('ru', 'derive_process', 9, 'p::', '', 'req', NULL),
  ('ru', 'derive_process', 10, 'x:base', 'gram=inf', 'req', NULL),
  ('ru', 'derive_property', 1, 'w:Судя', '', 'req', 'Судя по строению слова, водонепроницаемость — свойство: быть водонепроницаемым'),
  ('ru', 'derive_property', 2, 'w:по', '', 'req', NULL),
  ('ru', 'derive_property', 3, 'w:строению', '', 'req', NULL),
  ('ru', 'derive_property', 4, 'w:слова', '', 'req', NULL),
  ('ru', 'derive_property', 5, 'p:,', '', 'req', NULL),
  ('ru', 'derive_property', 6, 's:word', '', 'req', NULL),
  ('ru', 'derive_property', 7, 'p:—', '', 'req', NULL),
  ('ru', 'derive_property', 8, 'w:свойство', '', 'req', NULL),
  ('ru', 'derive_property', 9, 'p::', '', 'req', NULL),
  ('ru', 'derive_property', 10, 'w:быть', '', 'req', NULL),
  ('ru', 'derive_property', 11, 'x:base', 'gram=ins_sg_m', 'req', NULL);

-- Роли вопроса (RitaRoles): слово вопроса → спрошенный участник действия и связь, где он записан.
DELETE FROM rita_role_ask;
REPLACE INTO rita_role_ask (word, prep, role, rel, prefer, ord, note_ru) VALUES
  ('чем', '', 'instrument', 'used_for', 'obj:tool|obj:device|obj:instrument', 1, 'чем режут хлеб? — нож'),
  ('кто', '', 'agent', 'can', 'obj:specialist|obj:human', 2, 'кто лечит людей? — врач'),
  ('что', 'из', 'product', 'made_of|made_from', '', 3, 'что делают из дерева? — сарай, мост, дверь');
DELETE FROM rita_order WHERE tbl = 'roles.modal' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('roles.modal', 1, 1, 'мочь', 'asc', 'что можно сделать — главный глагол «сделать»'),
  ('roles.modal', 1, 2, 'можно', 'asc', NULL), ('roles.modal', 1, 3, 'нужно', 'asc', NULL),
  ('roles.modal', 1, 4, 'надо', 'asc', NULL), ('roles.modal', 1, 5, 'уметь', 'asc', NULL),
  ('roles.modal', 1, 6, 'следовать', 'asc', NULL), ('roles.modal', 1, 7, 'быть', 'asc', NULL);

DELETE FROM rita_branch WHERE version = 1 AND tbl = 'think.query' AND n = 126;
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 126, 'has(ask_role)', 'out:ask_role', NULL, 'чем режут хлеб? кто лечит людей? что делают из дерева? — участник действия', 'human', NULL);

DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n BETWEEN 435 AND 439;
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('ask_instrument', 'ask_instrument_bare', 'ask_agent', 'ask_agent_bare', 'ask_product');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 435, 'kind = ask_instrument', 'out:ask_instrument', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 436, 'kind = ask_instrument_bare', 'out:ask_instrument_bare', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 437, 'kind = ask_agent', 'out:ask_agent', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 438, 'kind = ask_agent_bare', 'out:ask_agent_bare', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 439, 'kind = ask_product', 'out:ask_product', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'ask_instrument', 1, 's:patient', 'cap', 'req', 'Хлеб режут ножом'),
  ('ru', 'ask_instrument', 2, 's:vf', '', 'req', NULL),
  ('ru', 'ask_instrument', 3, 'l:items', 'case=ins conj=или', 'req', NULL),
  ('ru', 'ask_instrument_bare', 1, 's:vf', 'cap', 'req', 'Режут ножом или пилой'),
  ('ru', 'ask_instrument_bare', 2, 'l:items', 'case=ins conj=или', 'req', NULL),
  ('ru', 'ask_agent', 1, 's:patient', 'cap', 'req', 'Людей лечит врач'),
  ('ru', 'ask_agent', 2, 's:vf', '', 'req', NULL),
  ('ru', 'ask_agent', 3, 'l:items', 'case=nom', 'req', NULL),
  ('ru', 'ask_agent_bare', 1, 'l:items', 'case=nom cap', 'req', 'Сверлит сверлильщик'),
  ('ru', 'ask_agent_bare', 2, 's:vf', '', 'req', NULL),
  ('ru', 'ask_product', 1, 'w:Из', '', 'req', 'Из дерева делают сарай, мост и дверь'),
  ('ru', 'ask_product', 2, 'c:material', 'case=gen', 'req', NULL),
  ('ru', 'ask_product', 3, 'x:делать', 'gram=3p', 'req', NULL),
  ('ru', 'ask_product', 4, 'l:items', 'case=acc', 'req', NULL);

-- «Быть»: спряжение берётся из большого словаря (RitaWord::inflect), но в речи Риты 3-е лицо — будущее «будет».
REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('быть', '3s', 'будет', 'speech'), ('быть', '3p', 'будут', 'speech');

-- Цель и нужное (RitaRoles, RitaExtract): «чтобы повесить полку, нужны дрель и дюбели»; «кому нужен молоток?»;
-- «какие инструменты нужны строителю?»; орудие по родству слов: «пилить» — пила, «сверлить» — сверло.
DELETE FROM rita_order WHERE version = 1 AND tbl IN ('need.words', 'roles.tool_endings');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('need.words', 1, 1, 'нужный', 'asc', 'нужен, нужна, нужно, нужны'),
  ('need.words', 1, 2, 'нужен', 'asc', NULL), ('need.words', 1, 3, 'нужна', 'asc', NULL),
  ('need.words', 1, 4, 'нужно', 'asc', NULL), ('need.words', 1, 5, 'нужны', 'asc', NULL),
  ('need.words', 1, 6, 'необходимый', 'asc', NULL), ('need.words', 1, 7, 'надо', 'asc', NULL),
  ('need.words', 1, 8, 'требоваться', 'asc', NULL),
  ('roles.tool_endings', 1, 1, 'а', 'asc', 'пилить — пила'),
  ('roles.tool_endings', 1, 2, 'о', 'asc', 'сверлить — сверло'),
  ('roles.tool_endings', 1, 3, 'ло', 'asc', 'точить — точило'),
  ('roles.tool_endings', 1, 4, 'ка', 'asc', 'тёрка'),
  ('roles.tool_endings', 1, 5, 'ок', 'asc', 'молотить — молоток');

DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n BETWEEN 440 AND 444;
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('need_goal', 'need_unknown', 'need_for_whom', 'need_by_agent', 'learned_need');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 440, 'kind = need_goal', 'out:need_goal', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 441, 'kind = need_unknown', 'out:need_unknown', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 442, 'kind = need_for_whom', 'out:need_for_whom', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 443, 'kind = need_by_agent', 'out:need_by_agent', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 444, 'kind = learned_need', 'out:learned_need', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'need_goal', 1, 'w:Чтобы', '', 'req', 'Чтобы повесить полку, нужны дрель и дюбели'),
  ('ru', 'need_goal', 2, 's:goal', '', 'req', NULL),
  ('ru', 'need_goal', 3, 'p:,', '', 'req', NULL),
  ('ru', 'need_goal', 4, 's:need', '', 'req', NULL),
  ('ru', 'need_goal', 5, 'l:items', 'case=nom num=auto', 'req', NULL),
  ('ru', 'learned_need', 3, 'w:Чтобы', '', 'req', 'Чтобы повесить полку, нужны дрель и дюбели'),
  ('ru', 'learned_need', 4, 'c:goal', '', 'req', NULL),
  ('ru', 'learned_need', 5, 'p:,', '', 'req', NULL),
  ('ru', 'learned_need', 6, 's:need', '', 'req', NULL),
  ('ru', 'learned_need', 7, 'l:items', 'case=nom num=auto', 'req', NULL),
  ('ru', 'need_unknown', 1, 'w:Пока', '', 'req', 'Пока не знаю, что нужно, чтобы повесить полку. Расскажи — я запомню'),
  ('ru', 'need_unknown', 2, 'w:не', '', 'req', NULL),
  ('ru', 'need_unknown', 3, 'v:знать', 'subj=speaker', 'req', NULL),
  ('ru', 'need_unknown', 4, 'p:,', '', 'req', NULL),
  ('ru', 'need_unknown', 5, 'w:что', '', 'req', NULL),
  ('ru', 'need_unknown', 6, 'w:нужно', '', 'req', NULL),
  ('ru', 'need_unknown', 7, 'p:,', '', 'req', NULL),
  ('ru', 'need_unknown', 8, 'w:чтобы', '', 'req', NULL),
  ('ru', 'need_unknown', 9, 's:goal', '', 'req', NULL),
  ('ru', 'need_unknown', 10, 'p:.', '', 'req', NULL),
  ('ru', 'need_unknown', 11, 'w:Расскажи', '', 'req', NULL),
  ('ru', 'need_unknown', 12, 'p:—', '', 'req', NULL),
  ('ru', 'need_unknown', 13, 'w:я', '', 'req', NULL),
  ('ru', 'need_unknown', 14, 'w:запомню', '', 'req', NULL),
  ('ru', 'need_for_whom', 1, 'c:theme', 'case=nom cap', 'req', 'Молоток нужен строителю'),
  ('ru', 'need_for_whom', 2, 's:need', '', 'req', NULL),
  ('ru', 'need_for_whom', 3, 'l:items', 'case=dat', 'req', NULL),
  ('ru', 'need_by_agent', 1, 'c:agent', 'case=dat cap', 'req', 'Строителю нужны пила и рулетка'),
  ('ru', 'need_by_agent', 2, 's:need', '', 'req', NULL),
  ('ru', 'need_by_agent', 3, 'l:items', 'case=nom', 'req', NULL);

-- «Что нужно, чтобы …?», «кому нужен …?», «какие … нужны …?» — до общих вопросов «что»; ответ ищет RitaRoles.
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'think.query' AND n = 113;
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 113, 'has(need_ask)', 'out:need_ask', NULL, 'что нужно, чтобы повесить полку? кому нужен молоток? какие инструменты нужны строителю?', 'human', NULL);

-- Вид глагола: «сварить» — совершенный от «варить»; действие картины мира ищется и по глаголу без приставки.
DELETE FROM rita_order WHERE tbl = 'aspect.prefixes' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('aspect.prefixes', 1, 1, 'с', 'asc', 'сварить — варить'), ('aspect.prefixes', 1, 2, 'по', 'asc', 'покрасить — красить'),
  ('aspect.prefixes', 1, 3, 'на', 'asc', 'написать — писать'), ('aspect.prefixes', 1, 4, 'за', 'asc', NULL),
  ('aspect.prefixes', 1, 5, 'вы', 'asc', 'выкопать — копать'), ('aspect.prefixes', 1, 6, 'при', 'asc', NULL),
  ('aspect.prefixes', 1, 7, 'про', 'asc', NULL), ('aspect.prefixes', 1, 8, 'у', 'asc', NULL),
  ('aspect.prefixes', 1, 9, 'о', 'asc', NULL), ('aspect.prefixes', 1, 10, 'от', 'asc', NULL),
  ('aspect.prefixes', 1, 11, 'раз', 'asc', NULL), ('aspect.prefixes', 1, 12, 'из', 'asc', NULL),
  ('aspect.prefixes', 1, 13, 'со', 'asc', 'согреть — греть (D-201l)');

-- Порядок действий (RitaLearn::steps, RitaRoles::how): «Чтобы повесить полку, сначала размечают стену, потом сверлят
-- отверстия, затем вставляют дюбели и вешают полку» → шаги при действии цели; «Как повесить полку?» — по шагам.
DELETE FROM rita_order WHERE tbl = 'steps.markers' AND version = 1;
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('steps.markers', 1, 1, 'сначала', 'asc', 'первый шаг'), ('steps.markers', 1, 2, 'вначале', 'asc', NULL),
  ('steps.markers', 1, 3, 'потом', 'asc', NULL), ('steps.markers', 1, 4, 'затем', 'asc', NULL),
  ('steps.markers', 1, 5, 'после этого', 'asc', NULL), ('steps.markers', 1, 6, 'после чего', 'asc', NULL),
  ('steps.markers', 1, 7, 'дальше', 'asc', NULL), ('steps.markers', 1, 8, 'далее', 'asc', NULL),
  ('steps.markers', 1, 9, 'в конце', 'asc', NULL), ('steps.markers', 1, 10, 'наконец', 'asc', NULL),
  ('steps.markers', 1, 11, 'и наконец', 'asc', NULL), ('steps.markers', 1, 12, 'а потом', 'asc', NULL),
  ('steps.markers', 1, 13, 'и потом', 'asc', NULL), ('steps.markers', 1, 14, 'и затем', 'asc', NULL);

DELETE FROM rita_branch WHERE version = 1 AND tbl = 'think.query' AND n IN (133, 153);
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('think.query', 1, 153, 'has(how_ask)', 'out:how_ask', NULL, 'как повесить полку? — порядок действий цели', 'human', NULL);

DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n BETWEEN 445 AND 447;
DELETE FROM rita_construction WHERE lang = 'ru' AND id IN ('how_steps', 'how_unknown');
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 445, 'kind = how_steps', 'out:how_steps', NULL, NULL, 'human', NULL),
  ('speak.construction', 1, 446, 'kind = how_unknown', 'out:how_unknown', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'how_steps', 1, 'w:Чтобы', '', 'req', 'Чтобы повесить полку, сначала размечают стену, потом сверлят отверстия и наконец вешают полку'),
  ('ru', 'how_steps', 2, 's:goal', '', 'req', NULL),
  ('ru', 'how_steps', 3, 'p:,', '', 'req', NULL),
  ('ru', 'how_steps', 4, 's:steps', '', 'req', NULL),
  ('ru', 'how_unknown', 1, 'w:Пока', '', 'req', 'Пока не знаю, как повесить полку. Расскажи по шагам — я запомню'),
  ('ru', 'how_unknown', 2, 'w:не', '', 'req', NULL),
  ('ru', 'how_unknown', 3, 'v:знать', 'subj=speaker', 'req', NULL),
  ('ru', 'how_unknown', 4, 'p:,', '', 'req', NULL),
  ('ru', 'how_unknown', 5, 'w:как', '', 'req', NULL),
  ('ru', 'how_unknown', 6, 's:goal', '', 'req', NULL),
  ('ru', 'how_unknown', 7, 'p:.', '', 'req', NULL),
  ('ru', 'how_unknown', 8, 'w:Расскажи', '', 'req', NULL),
  ('ru', 'how_unknown', 9, 'w:по', '', 'req', NULL),
  ('ru', 'how_unknown', 10, 'w:шагам', '', 'req', NULL),
  ('ru', 'how_unknown', 11, 'p:—', '', 'req', NULL),
  ('ru', 'how_unknown', 12, 'w:я', '', 'req', NULL),
  ('ru', 'how_unknown', 13, 'w:запомню', '', 'req', NULL);

-- «Для этого нужны дрель и дюбели» — нужное после шагов, без повтора цели.
DELETE FROM rita_branch WHERE version = 1 AND tbl = 'speak.construction' AND n = 448;
DELETE FROM rita_construction WHERE lang = 'ru' AND id = 'need_also';
REPLACE INTO rita_branch (tbl, version, n, cond, next, pass, note_ru, src, example) VALUES
  ('speak.construction', 1, 448, 'kind = need_also', 'out:need_also', NULL, NULL, 'human', NULL);
REPLACE INTO rita_construction (lang, id, n, slot, req, need, note_ru) VALUES
  ('ru', 'need_also', 1, 'w:Для', 'cap', 'req', 'Для этого нужны дрель и дюбели'),
  ('ru', 'need_also', 2, 'w:этого', '', 'req', NULL),
  ('ru', 'need_also', 3, 's:need', '', 'req', NULL),
  ('ru', 'need_also', 4, 'l:items', 'case=nom num=auto', 'req', NULL);

-- Причастие вне словаря (D-186l): суффикс им. ед. м. → окончания основы глагола; склонение — как у словарных слов с тем
-- же суффиксом. «Плавающая» — «плавающий» от «плавать».
DELETE FROM rita_order WHERE version = 1 AND tbl = 'word.participle';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.participle', 1, 1, 'ающий', 'ать', 'плавающий — тот, кто плавает'),
  ('word.participle', 1, 2, 'яющий', 'ять', 'стреляющий'),
  ('word.participle', 1, 3, 'ующий', 'овать|евать|уть', 'рисующий'),
  ('word.participle', 1, 4, 'ящий', 'ить|еть|ять', 'режущий — нет; горящий, стоящий'),
  ('word.participle', 1, 5, 'ащий', 'ать|ить|еть', 'лежащий, кричащий'),
  ('word.participle', 1, 6, 'ущий', 'ти|ть', 'несущий'),
  ('word.participle', 1, 7, 'авший', 'ать', 'упавший'),
  ('word.participle', 1, 8, 'явший', 'ять', NULL),
  ('word.participle', 1, 9, 'ивший', 'ить', 'остывший — нет; сваривший'),
  ('word.participle', 1, 10, 'евший', 'еть', 'сгоревший'),
  ('word.participle', 1, 11, 'ованный', 'овать', 'нарисованный'),
  ('word.participle', 1, 12, 'анный', 'ать', 'нарезанный — тот, который нарезали'),
  ('word.participle', 1, 13, 'янный', 'ять', NULL),
  ('word.participle', 1, 14, 'ённый', 'ить', 'сварённый — нет; сушённый'),
  ('word.participle', 1, 15, 'енный', 'ить|еть', 'покрашенный — нет; заморозить → замороженный не по основе'),
  ('word.participle', 1, 16, 'еный', 'ить', 'жареный'),
  ('word.participle', 1, 17, 'ёный', 'ить', 'варёный'),
  ('word.participle', 1, 18, 'емый', 'ать|ять|еть', 'читаемый'),
  ('word.participle', 1, 19, 'имый', 'ить|еть', 'видимый'),
  ('word.participle', 1, 20, 'тый', 'ть', 'открытый, разбитый'),
  ('word.participle', 1, 21, 'еющий', 'еть', 'имеющий, умеющий'), ('word.participle', 1, 22, 'ющийся', 'ться', NULL);

-- Незнакомое прилагательное по окончанию (Т6, D-291r; RitaWord::guessAdjective): end — окончания формы, по которым
-- слово может быть прилагательным; suf — конец основы (суффиксы прилагательных). Склонение — по образцу словаря.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'word.adj_guess';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.adj_guess', 1, 1, 'ый', 'end', NULL), ('word.adj_guess', 1, 2, 'ий', 'end', NULL), ('word.adj_guess', 1, 3, 'ой', 'end', NULL),
  ('word.adj_guess', 1, 4, 'ая', 'end', NULL), ('word.adj_guess', 1, 5, 'яя', 'end', NULL), ('word.adj_guess', 1, 6, 'ое', 'end', NULL),
  ('word.adj_guess', 1, 7, 'ее', 'end', NULL), ('word.adj_guess', 1, 8, 'ую', 'end', NULL), ('word.adj_guess', 1, 9, 'юю', 'end', NULL),
  ('word.adj_guess', 1, 10, 'ого', 'end', NULL), ('word.adj_guess', 1, 11, 'его', 'end', NULL), ('word.adj_guess', 1, 12, 'ому', 'end', NULL),
  ('word.adj_guess', 1, 13, 'ему', 'end', NULL), ('word.adj_guess', 1, 14, 'ым', 'end', NULL), ('word.adj_guess', 1, 15, 'им', 'end', NULL),
  ('word.adj_guess', 1, 16, 'ых', 'end', NULL), ('word.adj_guess', 1, 17, 'их', 'end', NULL), ('word.adj_guess', 1, 18, 'ыми', 'end', NULL),
  ('word.adj_guess', 1, 19, 'ими', 'end', NULL), ('word.adj_guess', 1, 20, 'ые', 'end', NULL), ('word.adj_guess', 1, 21, 'ие', 'end', NULL),
  ('word.adj_guess', 1, 45, 'ов', 'oy', 'ударное -ой: пульсовой'), ('word.adj_guess', 1, 46, 'ев', 'oy', 'поршневой'), ('word.adj_guess', 1, 47, 'ск', 'oy', 'городской'), ('word.adj_guess', 1, 48, 'цк', 'oy', NULL),
  ('word.adj_guess', 1, 41, 'ом', 'end', 'предл. ед. м.: «режекторном»'), ('word.adj_guess', 1, 42, 'ем', 'end', NULL), ('word.adj_guess', 1, 43, 'ою', 'end', NULL),
  ('word.adj_guess', 1, 22, 'н', 'suf', 'режекторный, экосистемный'), ('word.adj_guess', 1, 23, 'ск', 'suf', 'бернуллиевский'),
  ('word.adj_guess', 1, 24, 'цк', 'suf', NULL), ('word.adj_guess', 1, 25, 'ов', 'suf', 'поршневой'), ('word.adj_guess', 1, 26, 'ев', 'suf', NULL),
  ('word.adj_guess', 1, 27, 'ив', 'suf', 'экспрессивный — нет; активный'), ('word.adj_guess', 1, 28, 'ист', 'suf', NULL),
  ('word.adj_guess', 1, 29, 'чат', 'suf', NULL), ('word.adj_guess', 1, 30, 'ическ', 'suf', NULL), ('word.adj_guess', 1, 31, 'ичн', 'suf', NULL),
  ('word.adj_guess', 1, 32, 'ящ', 'suf', 'причастие наст. вр.'), ('word.adj_guess', 1, 33, 'ющ', 'suf', NULL), ('word.adj_guess', 1, 34, 'ащ', 'suf', NULL),
  ('word.adj_guess', 1, 35, 'ущ', 'suf', NULL), ('word.adj_guess', 1, 36, 'вш', 'suf', 'причастие прош. вр.'), ('word.adj_guess', 1, 37, 'ем', 'suf', 'видимый'),
  ('word.adj_guess', 1, 38, 'им', 'suf', NULL), ('word.adj_guess', 1, 39, 'ал', 'suf', 'аксиальный'), ('word.adj_guess', 1, 40, 'ел', 'suf', NULL);

-- Определители именной группы (Т6, D-291r; RitaSentence::determiner): указание и количество — не свойство сущности, в имя
-- понятия не входят («каждый знак» — знак). relative — относительное слово придаточного; quantifier — сколько из множества;
-- identity — какой из (тот же, другой, свой); degree — степень признака («самый большой»).
DELETE FROM rita_order WHERE version = 1 AND tbl = 'word.determiner';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.determiner', 1, 1, 'который', 'relative', 'число, которое делится'), ('word.determiner', 1, 2, 'каждый', 'quantifier', NULL),
  ('word.determiner', 1, 3, 'любой', 'quantifier', NULL), ('word.determiner', 1, 4, 'всякий', 'quantifier', NULL),
  ('word.determiner', 1, 5, 'весь', 'quantifier', NULL), ('word.determiner', 1, 6, 'некоторый', 'quantifier', NULL),
  ('word.determiner', 1, 7, 'многий', 'quantifier', NULL), ('word.determiner', 1, 8, 'несколький', 'quantifier', NULL),
  ('word.determiner', 1, 9, 'другой', 'identity', NULL), ('word.determiner', 1, 10, 'иной', 'identity', NULL),
  ('word.determiner', 1, 11, 'свой', 'identity', NULL), ('word.determiner', 1, 12, 'тот', 'identity', NULL),
  ('word.determiner', 1, 13, 'этот', 'identity', NULL), ('word.determiner', 1, 14, 'такой', 'identity', NULL),
  ('word.determiner', 1, 15, 'сам', 'identity', NULL), ('word.determiner', 1, 16, 'самый', 'degree', 'самый большой'),
  ('word.determiner', 1, 17, 'никакой', 'quantifier', NULL), ('word.determiner', 1, 18, 'какой-то', 'identity', NULL),
  ('word.determiner', 1, 19, 'чей', 'relative', NULL), ('word.determiner', 1, 20, 'один', 'identity', 'один из; число — в num');

-- Видовые пары глаголов (Т6, D-291r; RitaWorld::verbMeaning): конец совершенного вида → конец несовершенного, чтобы
-- «вычислить» понималось через «вычислять», «доказать» — через «доказывать». Правило строения, без списка слов.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'verb.aspect_pair';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('verb.aspect_pair', 1, 1, 'ить', 'ять', 'вычислить — вычислять'), ('verb.aspect_pair', 1, 2, 'ить', 'ать', 'решить — решать'),
  ('verb.aspect_pair', 1, 3, 'ать', 'ывать', 'доказать — доказывать'), ('verb.aspect_pair', 1, 4, 'ать', 'ивать', NULL),
  ('verb.aspect_pair', 1, 5, 'ить', 'ивать', 'устроить — устраивать'), ('verb.aspect_pair', 1, 6, 'ить', 'ывать', NULL),
  ('verb.aspect_pair', 1, 7, 'нуть', 'гать', 'двинуть — двигать'), ('verb.aspect_pair', 1, 8, 'ять', 'имать', NULL),
  ('verb.aspect_pair', 1, 9, 'ести', 'одить', 'ввести — вводить'), ('verb.aspect_pair', 1, 10, 'ти', 'ходить', 'прийти — приходить'),
  ('verb.aspect_pair', 1, 11, 'йти', 'ходить', 'выйти — выходить'), ('verb.aspect_pair', 1, 12, 'ать', 'авать', 'дать — давать'),
  ('verb.aspect_pair', 1, 13, 'ить', 'аться', NULL), ('verb.aspect_pair', 1, 14, 'ить', 'ать', NULL);

-- Деепричастия (Т6, D-291r; RitaWord::gerund): конец деепричастия → конец инфинитива (варианты через |), глагол — из
-- словаря. «Начиная» — начинать, «рисуя» — рисовать, «увидев» — увидеть, «вернувшись» — вернуться.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'word.gerund';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.gerund', 1, 1, 'вшись', 'ться', 'вернувшись'), ('word.gerund', 1, 2, 'ясь', 'яться|иться|еться', 'улыбаясь — нет; стремясь'),
  ('word.gerund', 1, 3, 'аясь', 'аться', 'стараясь'), ('word.gerund', 1, 4, 'уясь', 'оваться', 'пользуясь'),
  ('word.gerund', 1, 5, 'вши', 'ть', 'увидевши'), ('word.gerund', 1, 6, 'в', 'ть', 'увидев, сделав'),
  ('word.gerund', 1, 7, 'уя', 'овать', 'рисуя'), ('word.gerund', 1, 8, 'юя', 'евать|овать', 'воюя'),
  ('word.gerund', 1, 9, 'ая', 'ать', 'начиная'), ('word.gerund', 1, 10, 'яя', 'ять', 'стреляя'),
  ('word.gerund', 1, 11, 'ывая', 'ывать', NULL), ('word.gerund', 1, 12, 'я', 'ить|еть|ять|ать', 'говоря, сидя, стоя'),
  ('word.gerund', 1, 13, 'а', 'ать', 'держа — нет (держать); слыша'), ('word.gerund', 1, 14, 'учи', 'ыть|уть', NULL);

-- Чередование согласных в причастиях (Т6, D-291r; RitaWord::participle): конец основы причастия → конец основы глагола;
-- после «/» — свои окончания инфинитива. «Брошенный» — бросить, «составленный» — составить, «защищённый» — защитить,
-- «найденный» — найти, «пройденный» — пройти, «введённый» — ввести.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'word.alternation';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.alternation', 1, 1, 'вл', 'в', 'составленный'), ('word.alternation', 1, 2, 'бл', 'б', 'употреблённый'),
  ('word.alternation', 1, 3, 'пл', 'п', 'купленный'), ('word.alternation', 1, 4, 'мл', 'м', 'сломленный'),
  ('word.alternation', 1, 5, 'фл', 'ф', NULL), ('word.alternation', 1, 6, 'ш', 'с', 'брошенный'),
  ('word.alternation', 1, 7, 'ж', 'з', 'выраженный'), ('word.alternation', 1, 8, 'ж', 'д', 'рождённый'),
  ('word.alternation', 1, 9, 'щ', 'т', 'защищённый'), ('word.alternation', 1, 10, 'щ', 'ст', 'упрощённый'),
  ('word.alternation', 1, 11, 'ч', 'т', 'оплаченный'), ('word.alternation', 1, 12, 'жд', 'д', 'утверждённый'),
  ('word.alternation', 1, 13, 'йд', 'й/ти', 'найденный, пройденный'), ('word.alternation', 1, 14, 'д', '/сти', 'введённый — ввести'),
  ('word.alternation', 1, 15, 'т', '/сти', 'приобретённый — приобрести'), ('word.alternation', 1, 17, 'ж', 'г', 'движется — двигаться'), ('word.alternation', 1, 16, 'ч', 'к', 'увлечённый — увлечь — нет; испечённый');

-- Притяжательные — тоже определители (чей): «нашей эры», «своего города» — не свойство сущности.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.determiner', 1, 21, 'наш', 'possessive', 'нашей эры'), ('word.determiner', 1, 22, 'ваш', 'possessive', NULL),
  ('word.determiner', 1, 23, 'мой', 'possessive', NULL), ('word.determiner', 1, 24, 'твой', 'possessive', NULL),
  ('word.determiner', 1, 25, 'их', 'possessive', NULL), ('word.determiner', 1, 26, 'её', 'possessive', NULL);

-- Отглагольное понятие (Т6, D-291r; RitaWorld::verbMeaning): конец инфинитива → конец существительного-процесса.
-- Глагол понят через понятие картины мира с этим именем: «вычислить» — вычисление, «открыть» — открытие.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'verb.nominal';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('verb.nominal', 1, 1, 'овать', 'ование', 'существовать — существование'), ('verb.nominal', 1, 2, 'ировать', 'ирование', NULL),
  ('verb.nominal', 1, 3, 'ить', 'ение|ка', 'вычислить — вычисление; заточить — заточка'), ('verb.nominal', 1, 4, 'ать', 'ание|ение|ка', 'изучать — изучение'),
  ('verb.nominal', 1, 5, 'ять', 'яние|ение', 'умножать — нет; влиять — влияние'), ('verb.nominal', 1, 6, 'еть', 'ение|ание', 'зрение — нет; кипеть — кипение'),
  ('verb.nominal', 1, 7, 'ыть', 'ытие', 'открыть — открытие'), ('verb.nominal', 1, 8, 'уть', 'утие|ание', 'развернуть — развёртывание — нет'),
  ('verb.nominal', 1, 9, 'ывать', 'ывание|ение', 'складывать — сложение — нет'), ('verb.nominal', 1, 10, 'ивать', 'ивание|ение', NULL),
  ('verb.nominal', 1, 11, 'нуть', 'новение', 'возникнуть — возникновение'), ('verb.nominal', 1, 12, 'ти', 'тие|дение', 'найти — нахождение — нет');

-- Глаголы-связки (Т6, D-291r; RitaWorld::verbMeaning): закрытый класс — сказуемое из связки и признака или рода
-- («число оказалось простым»). dir — связь, которую несёт связка (is_a — род или признак; has_prop — признак).
DELETE FROM rita_order WHERE version = 1 AND tbl = 'verb.link';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('verb.link', 1, 1, 'оказаться', 'is_a', 'оказался простым'), ('verb.link', 1, 2, 'оказываться', 'is_a', NULL),
  ('verb.link', 1, 3, 'казаться', 'has_prop', 'кажется трудным — видимость'), ('verb.link', 1, 4, 'показаться', 'has_prop', NULL),
  ('verb.link', 1, 5, 'получиться', 'is_a', 'получилось число'), ('verb.link', 1, 6, 'получаться', 'is_a', NULL),
  ('verb.link', 1, 7, 'остаться', 'has_prop', 'остался прежним'), ('verb.link', 1, 8, 'оставаться', 'has_prop', NULL),
  ('verb.link', 1, 9, 'считаться', 'is_a', 'считается лучшим'), ('verb.link', 1, 10, 'выглядеть', 'has_prop', NULL),
  ('verb.link', 1, 11, 'становиться', 'is_a', NULL), ('verb.link', 1, 12, 'представлять', 'is_a', 'представляет собой'),
  ('verb.link', 1, 13, 'служить', 'is_a', 'служит мерой'), ('verb.link', 1, 14, 'называться', 'is_a', NULL),
  ('verb.link', 1, 15, 'означать', 'is_a', NULL), ('verb.link', 1, 16, 'бывать', 'has_prop', NULL),
  ('verb.link', 1, 17, 'существовать', 'has_prop', 'есть в мире'), ('verb.link', 1, 18, 'иметься', 'has_prop', NULL);

-- Формы вне большого словаря (Т6, D-291r; RitaWord::formByRule): конец формы → «часть речи:граммема:концы начальной
-- формы через |». Начальная форма проверяется словарём (или правилом причастий для краткого причастия).
DELETE FROM rita_order WHERE version = 1 AND tbl = 'word.form';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.form', 1, 1, 'ее', 'ADJ:comp:ый|ий|ой', 'быстрее — быстрый'), ('word.form', 1, 2, 'ей', 'ADJ:comp:ый|ий|ой', 'быстрей'),
  ('word.form', 1, 3, 'ана', 'ADJ:short_f:анный', 'связана — связанный'), ('word.form', 1, 4, 'ано', 'ADJ:short_n:анный', NULL),
  ('word.form', 1, 5, 'аны', 'ADJ:short_pl:анный', NULL), ('word.form', 1, 6, 'ан', 'ADJ:short_m:анный', NULL),
  ('word.form', 1, 7, 'ена', 'ADJ:short_f:енный', 'решена — решенный'), ('word.form', 1, 8, 'ено', 'ADJ:short_n:енный', NULL),
  ('word.form', 1, 9, 'ены', 'ADJ:short_pl:енный', NULL), ('word.form', 1, 10, 'ен', 'ADJ:short_m:енный|ный', 'должен — должный'),
  ('word.form', 1, 11, 'та', 'ADJ:short_f:тый', 'открыта'), ('word.form', 1, 12, 'ты', 'ADJ:short_pl:тый', NULL),
  ('word.form', 1, 13, 'на', 'ADJ:short_f:ный', 'должна, видна'), ('word.form', 1, 14, 'ны', 'ADJ:short_pl:ный', NULL),
  ('word.form', 1, 15, 'но', 'ADJ:short_n:ный', 'должно, видно'), ('word.form', 1, 16, 'ка', 'ADJ:short_f:кий', 'близка'),
  ('word.form', 1, 17, 'ется', 'VERB:3s:аться|яться|еться', 'движется — двигаться'), ('word.form', 1, 18, 'ет', 'VERB:3s:ать|ять|еть', 'движет — двигать'),
  ('word.form', 1, 19, 'утся', 'VERB:3p:аться', NULL), ('word.form', 1, 20, 'ут', 'VERB:3p:ать', 'пишут — писать'),
  ('word.form', 1, 21, 'ит', 'VERB:3s:ить|еть', NULL), ('word.form', 1, 22, 'ится', 'VERB:3s:иться|еться', NULL),
  ('word.form', 1, 23, 'ше', 'ADJ:comp:кий|окий|ий', NULL), ('word.form', 1, 25, 'льше', 'ADJ:comp:лёкий|льний', 'дальше — далёкий'), ('word.form', 1, 24, 'же', 'ADJ:comp:кий|окий|зкий', 'ниже, уже');

-- Обратные видовые пары (несовершенный → совершенный): «рассказывать» — рассказать, «давать» — дать, «решать» — решить.
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('verb.aspect_pair', 1, 21, 'ывать', 'ать', 'рассказывать — рассказать'), ('verb.aspect_pair', 1, 22, 'ивать', 'ать', NULL),
  ('verb.aspect_pair', 1, 23, 'авать', 'ать', 'давать — дать'), ('verb.aspect_pair', 1, 24, 'ять', 'ить', 'вычислять — вычислить'),
  ('verb.aspect_pair', 1, 25, 'ать', 'ить', 'решать — решить'), ('verb.aspect_pair', 1, 26, 'ходить', 'йти', 'находить — найти'),
  ('verb.aspect_pair', 1, 27, 'ывать', 'ить', 'устраивать — нет; спрашивать — спросить'), ('verb.aspect_pair', 1, 28, 'ться', 'ть', NULL);
