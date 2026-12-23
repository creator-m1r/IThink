-- История: как люди преобразовывали мир — занятия и изобретения (source = 'world:history/20'). Земледелие,
-- скотоводство, ремесло, торговля и деньги — занятия и вещи древности; книгопечатание, паровая машина,
-- промышленная революция, электрификация и космонавтика — темы истории техники. Государство дано
-- нейтрально, без оценок. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_concept WHERE source = 'world:history/20';
DELETE FROM rita_relation WHERE source = 'world:history/20';
DELETE FROM rita_essence WHERE source LIKE 'world:history/20%';
DELETE FROM rita_domain_member WHERE source = 'world:history/20';
DELETE FROM rita_event WHERE source = 'world:history/20';
DELETE FROM rita_causal WHERE source = 'world:history/20';
DELETE FROM rita_history WHERE source LIKE 'world:history/20%';
DELETE FROM rita_lemma_cand WHERE source = 'world:history/20';
DELETE FROM rita_wordform_exception WHERE lemma = 'деньги';

-- Словарь знает только множественную основу «деньга», а живое слово — «деньги»; заводим лемму и её формы явно.
REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('деньги', 'NOUN', 'lx_2d45a9d100', 'f', 0, 'confirmed', 'world:history/20', 'kb');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('деньги', 'nom_sg', 'деньги', NULL),
  ('деньги', 'gen_sg', 'денег', NULL),
  ('деньги', 'dat_sg', 'деньгам', NULL),
  ('деньги', 'acc_sg', 'деньги', NULL),
  ('деньги', 'ins_sg', 'деньгами', NULL),
  ('деньги', 'prep_sg', 'деньгах', NULL),
  ('деньги', 'nom_pl', 'деньги', NULL),
  ('деньги', 'gen_pl', 'денег', NULL),
  ('деньги', 'dat_pl', 'деньгам', NULL),
  ('деньги', 'acc_pl', 'деньги', NULL),
  ('деньги', 'ins_pl', 'деньгами', NULL),
  ('деньги', 'prep_pl', 'деньгах', NULL);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:agriculture', 'object', 'земледелие', '', '', 'n', 'kb', 'world:history/20', 'kb', NULL),
  ('obj:cattle_breeding', 'object', 'скотоводство', '', '', 'n', 'kb', 'world:history/20', 'kb', NULL),
  ('obj:craft', 'object', 'ремесло', '', '', 'n', 'kb', 'world:history/20', 'kb', NULL),
  ('obj:trade', 'object', 'торговля', '', '', 'f', 'kb', 'world:history/20', 'kb', NULL),
  ('obj:money', 'object', 'деньги', '', '', 'f', 'kb', 'world:history/20', 'kb', NULL),
  ('obj:printing', 'object', 'книгопечатание', '', '', 'n', 'kb', 'world:history/20', 'kb', NULL),
  ('obj:steam_engine', 'object', 'машина', 'паровой', '', 'f', 'kb', 'world:history/20', 'kb', NULL),
  ('obj:industrial_revolution', 'object', 'революция', 'промышленный', '', 'f', 'kb', 'world:history/20', 'kb', NULL),
  ('obj:electrification', 'object', 'электрификация', '', '', 'f', 'kb', 'world:history/20', 'kb', NULL),
  ('obj:cosmonautics', 'object', 'космонавтика', '', '', 'f', 'kb', 'world:history/20', 'kb', NULL),
  ('obj:state', 'object', 'государство', '', '', 'n', 'kb', 'world:history/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:agriculture', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:cattle_breeding', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:craft', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:trade', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:money', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:printing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:steam_engine', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:industrial_revolution', 'is_a', 'obj:era', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:electrification', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:cosmonautics', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:state', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:craft', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:printing', 'used_for', 'act:read', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:printing', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:history/20', 'kb'),
  ('obj:steam_engine', 'used_for', 'act:work', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:electrification', 'used_for', 'act:light', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:cosmonautics', 'used_for', 'act:fly', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:city', 'used_for', 'act:work', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:city', 'used_for', 'act:live', NULL, 2, 'kb', 'world:history/20', 'kb'),
  ('obj:internet', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:internet', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:history/20', 'kb'),
  ('obj:writing', 'used_for', 'act:write', NULL, 1, 'kb', 'world:history/20', 'kb'),
  ('obj:writing', 'used_for', 'act:read', NULL, 2, 'kb', 'world:history/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:agriculture', 1, 'essential', 'is_a', 'obj:activity', 'земледелие — выращивание культурных растений для получения пищи и сырья', 'world:history/20 — Большая российская энциклопедия, статья «Земледелие»'),
  ('obj:cattle_breeding', 1, 'essential', 'is_a', 'obj:activity', 'скотоводство — разведение домашних животных для получения мяса, молока, шерсти и работы', 'world:history/20 — Большая российская энциклопедия, статья «Скотоводство»'),
  ('obj:craft', 1, 'essential', 'is_a', 'obj:activity', 'ремесло — изготовление вещей ручным трудом с помощью простых инструментов', 'world:history/20 — Большая российская энциклопедия, статья «Ремесло»'),
  ('obj:trade', 1, 'essential', 'is_a', 'obj:activity', 'торговля — деятельность по купле и продаже товаров и услуг', 'world:history/20 — Большая российская энциклопедия, статья «Торговля»'),
  ('obj:money', 1, 'essential', 'is_a', 'obj:thing', 'деньги — общепринятое средство обмена, платежа и измерения стоимости', 'world:history/20 — Большая российская энциклопедия, статья «Деньги»'),
  ('obj:printing', 1, 'essential', 'is_a', 'obj:activity', 'книгопечатание — изготовление книг путём многократного воспроизведения текста и изображений печатью', 'world:history/20 — Большая российская энциклопедия, статья «Книгопечатание»'),
  ('obj:steam_engine', 1, 'essential', 'is_a', 'obj:machine', 'паровая машина — двигатель, который превращает энергию пара в движение', 'world:history/20 — Большая российская энциклопедия, статья «Паровая машина»'),
  ('obj:industrial_revolution', 1, 'essential', 'is_a', 'obj:era', 'промышленная революция — переход от преимущественно ручного производства к машинному и фабричной системе', 'world:history/20 — Большая российская энциклопедия, статья «Промышленная революция»'),
  ('obj:electrification', 1, 'essential', 'is_a', 'obj:activity', 'электрификация — внедрение электричества в производство, быт и транспорт', 'world:history/20 — Большая российская энциклопедия, статья «Электрификация»'),
  ('obj:cosmonautics', 1, 'essential', 'is_a', 'obj:activity', 'космонавтика — область деятельности по освоению космического пространства и полётам за пределами Земли', 'world:history/20 — Большая российская энциклопедия, статья «Космонавтика»'),
  ('obj:state', 1, 'essential', 'is_a', 'obj:group_people', 'государство — организация публичной власти, действующая на определённой территории и устанавливающая общеобязательные правила', 'world:history/20 — Большая российская энциклопедия, статья «Государство»'),
  ('obj:money', 2, 'fact', 'fact', '', 'Первые монеты начали чеканить в Лидии около седьмого века до н. э.', 'world:history/20 — учебник истории, 5 класс'),
  ('obj:printing', 2, 'fact', 'fact', '', 'Книгопечатание с наборным шрифтом в Европе начал Иоганн Гутенберг около 1440 года.', 'world:history/20 — учебник истории, 6 класс'),
  ('obj:steam_engine', 2, 'fact', 'fact', '', 'Первые паровые машины откачивали воду из шахт.', 'world:history/20 — учебник физики, 8 класс');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.history', 'obj:agriculture', 'world:history/20'),
  ('dom:science.history', 'obj:cattle_breeding', 'world:history/20'),
  ('dom:science.history', 'obj:craft', 'world:history/20'),
  ('dom:science.history', 'obj:trade', 'world:history/20'),
  ('dom:science.history', 'obj:money', 'world:history/20'),
  ('dom:science.history', 'obj:printing', 'world:history/20'),
  ('dom:science.history', 'obj:steam_engine', 'world:history/20'),
  ('dom:science.history', 'obj:industrial_revolution', 'world:history/20'),
  ('dom:science.history', 'obj:electrification', 'world:history/20'),
  ('dom:science.history', 'obj:cosmonautics', 'world:history/20'),
  ('dom:science.history', 'obj:state', 'world:history/20'),
  ('dom:science.history', 'obj:city', 'world:history/20'),
  ('dom:science.history', 'obj:internet', 'world:history/20');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:printing_books', 'word:кто-то', 'sg', 'печатать', 'книга:acc_pl', 0, NULL, 'world:history/20'),
  ('ev:books_available', 'obj:book', 'pl', 'появляться', '', 0, NULL, 'world:history/20'),
  ('ev:steam_engine_works', 'obj:steam_engine', 'sg', 'работать', '', 0, NULL, 'world:history/20'),
  ('ev:steam_machine_moves', 'obj:machine', 'sg', 'двигаться', '', 0, NULL, 'world:history/20');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:printing_books', 'ev:books_available', 1, 'world:history/20'),
  ('ev:steam_engine_works', 'ev:steam_machine_moves', 1, 'world:history/20');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.history', 13, 1961, '1961', 'В 1961 году Юрий Гагарин совершил первый полёт человека в космос.', 'obj:cosmonautics', 'world:history/20 — Большая российская энциклопедия, статья «Космонавтика»'),
  ('dom:science.history', 14, 1969, '1969', 'В 1969 году была создана сеть ARPANET, из которой вырос интернет.', 'obj:internet', 'world:history/20 — Большая российская энциклопедия, статья «Интернет»'),
  ('dom:science.history', 15, 1991, '1991', 'В 1991 году Тим Бернерс-Ли сделал проект Всемирной паутины общедоступным в интернете.', 'obj:internet', 'world:history/20 — CERN, The birth of the Web');
