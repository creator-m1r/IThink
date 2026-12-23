-- Литература: герои эпоса и мифа, произведения мировой эпической традиции — роды, связи, суть и факты.
-- Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Метка строк — source = 'world:literature/120'.
-- Исполнитель дорожки «Эпос, мифы, легенды», задача 2.
-- Уже есть и здесь только упоминаются: obj:bogatyr, obj:myth_hero, obj:heracles, obj:ilya_muromets,
-- obj:epic, obj:poem, obj:folklore, obj:book (world:literature/110, /20, /10, kb:86).
-- Сведения: Большая российская энциклопедия, статьи «Былина», «Добрыня Никитич», «Алёша Попович»,
-- «Ахилл», «Гектор», «Ясон», «Песнь о Роланде», «Старшая Эдда», «Младшая Эдда», «Беовульф»,
-- «Махабхарата», «Рамаяна», «Песнь о нибелунгах»; учебник литературы для средней школы.

DELETE FROM rita_concept WHERE source = 'world:literature/120';
DELETE FROM rita_relation WHERE source = 'world:literature/120';
DELETE FROM rita_essence WHERE source = 'world:literature/120';
DELETE FROM rita_domain_member WHERE source = 'world:literature/120';
DELETE FROM rita_lemma_cand WHERE source = 'world:literature/120';

-- Имён и названий из эпических произведений нет в большом словаре или там они записаны личными именами:
-- заводим слова-кандидаты, чтобы разбор читал их как понятия картины мира. «Никитич» — по образцу «поповича»
-- из словаря, «Эдда», «Махабхарата», «Рамаяна» — женского рода на -а, «песнь» — мягкая основа на -ь.
REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES
  ('никитич', 'NOUN', 'noun_m', 'm', 1, 'confirmed', 'world:literature/120', 'kb'),
  ('беовульф', 'NOUN', 'noun_m', 'm', 1, 'confirmed', 'world:literature/120', 'kb'),
  ('ахилл', 'NOUN', 'noun_m', 'm', 1, 'confirmed', 'world:literature/120', 'kb'),
  ('гектор', 'NOUN', 'noun_m', 'm', 1, 'confirmed', 'world:literature/120', 'kb'),
  ('ясон', 'NOUN', 'noun_m', 'm', 1, 'confirmed', 'world:literature/120', 'kb'),
  ('эдда', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:literature/120', 'kb'),
  ('махабхарата', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:literature/120', 'kb'),
  ('рамаяна', 'NOUN', 'noun_f', 'f', 0, 'confirmed', 'world:literature/120', 'kb'),
  ('нибелунг', 'NOUN', 'noun_m', 'm', 1, 'confirmed', 'world:literature/120', 'kb'),
  ('песнь', 'NOUN', 'noun_f_soft', 'f', 0, 'confirmed', 'world:literature/120', 'kb');

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:dobrynya_nikitch', 'object', 'добрыня', '', 'никитич:nom_sg', 'm', 'kb', 'world:literature/120', 'kb', NULL),
  ('obj:alysha_popovich', 'object', 'алёша', '', 'попович:nom_sg', 'm', 'kb', 'world:literature/120', 'kb', NULL),
  ('obj:achilles', 'object', 'ахилл', '', '', 'm', 'kb', 'world:literature/120', 'kb', NULL),
  ('obj:hector', 'object', 'гектор', '', '', 'm', 'kb', 'world:literature/120', 'kb', NULL),
  ('obj:jason', 'object', 'ясон', '', '', 'm', 'kb', 'world:literature/120', 'kb', NULL),
  ('obj:song_of_roland', 'object', 'песнь', '', 'о Роланде', 'f', 'kb', 'world:literature/120', 'kb', NULL),
  ('obj:elder_edda', 'object', 'эдда', 'старший', '', 'f', 'kb', 'world:literature/120', 'kb', NULL),
  ('obj:younger_edda', 'object', 'эдда', 'младший', '', 'f', 'kb', 'world:literature/120', 'kb', NULL),
  ('obj:beowulf', 'object', 'беовульф', '', '', 'm', 'kb', 'world:literature/120', 'kb', NULL),
  ('obj:mahabharata', 'object', 'махабхарата', '', '', 'f', 'kb', 'world:literature/120', 'kb', NULL),
  ('obj:ramayana', 'object', 'рамаяна', '', '', 'f', 'kb', 'world:literature/120', 'kb', NULL),
  ('obj:song_of_nibelungs', 'object', 'песнь', '', 'о Нибелунгах', 'f', 'kb', 'world:literature/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:dobrynya_nikitch', 'is_a', 'obj:bogatyr', NULL, 1, 'kb', 'world:literature/120', 'kb'),
  ('obj:dobrynya_nikitch', 'is_a', 'obj:myth_hero', NULL, 2, 'kb', 'world:literature/120', 'kb'),
  ('obj:alysha_popovich', 'is_a', 'obj:bogatyr', NULL, 1, 'kb', 'world:literature/120', 'kb'),
  ('obj:alysha_popovich', 'is_a', 'obj:myth_hero', NULL, 2, 'kb', 'world:literature/120', 'kb'),
  ('obj:achilles', 'is_a', 'obj:myth_hero', NULL, 1, 'kb', 'world:literature/120', 'kb'),
  ('obj:hector', 'is_a', 'obj:myth_hero', NULL, 1, 'kb', 'world:literature/120', 'kb'),
  ('obj:jason', 'is_a', 'obj:myth_hero', NULL, 1, 'kb', 'world:literature/120', 'kb'),
  ('obj:song_of_roland', 'is_a', 'obj:poem', NULL, 1, 'kb', 'world:literature/120', 'kb'),
  ('obj:song_of_roland', 'is_a', 'obj:epic', NULL, 2, 'kb', 'world:literature/120', 'kb'),
  ('obj:song_of_roland', 'used_for', 'act:read', NULL, 3, 'kb', 'world:literature/120', 'kb'),
  ('obj:elder_edda', 'is_a', 'obj:epic', NULL, 1, 'kb', 'world:literature/120', 'kb'),
  ('obj:elder_edda', 'is_a', 'obj:book', NULL, 2, 'kb', 'world:literature/120', 'kb'),
  ('obj:elder_edda', 'used_for', 'act:read', NULL, 3, 'kb', 'world:literature/120', 'kb'),
  ('obj:younger_edda', 'is_a', 'obj:book', NULL, 1, 'kb', 'world:literature/120', 'kb'),
  ('obj:younger_edda', 'is_a', 'obj:literature', NULL, 2, 'kb', 'world:literature/120', 'kb'),
  ('obj:younger_edda', 'used_for', 'act:read', NULL, 3, 'kb', 'world:literature/120', 'kb'),
  ('obj:beowulf', 'is_a', 'obj:poem', NULL, 1, 'kb', 'world:literature/120', 'kb'),
  ('obj:beowulf', 'is_a', 'obj:epic', NULL, 2, 'kb', 'world:literature/120', 'kb'),
  ('obj:beowulf', 'used_for', 'act:read', NULL, 3, 'kb', 'world:literature/120', 'kb'),
  ('obj:mahabharata', 'is_a', 'obj:epic', NULL, 1, 'kb', 'world:literature/120', 'kb'),
  ('obj:mahabharata', 'is_a', 'obj:poem', NULL, 2, 'kb', 'world:literature/120', 'kb'),
  ('obj:mahabharata', 'used_for', 'act:read', NULL, 3, 'kb', 'world:literature/120', 'kb'),
  ('obj:ramayana', 'is_a', 'obj:epic', NULL, 1, 'kb', 'world:literature/120', 'kb'),
  ('obj:ramayana', 'is_a', 'obj:poem', NULL, 2, 'kb', 'world:literature/120', 'kb'),
  ('obj:ramayana', 'used_for', 'act:read', NULL, 3, 'kb', 'world:literature/120', 'kb'),
  ('obj:song_of_nibelungs', 'is_a', 'obj:epic', NULL, 1, 'kb', 'world:literature/120', 'kb'),
  ('obj:song_of_nibelungs', 'is_a', 'obj:poem', NULL, 2, 'kb', 'world:literature/120', 'kb'),
  ('obj:song_of_nibelungs', 'used_for', 'act:read', NULL, 3, 'kb', 'world:literature/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:dobrynya_nikitch', 1, 'essential', 'is_a', 'obj:bogatyr', 'добрыня никитич — богатырь русских былин, один из трёх главных защитников русской земли', 'world:literature/120'),
  ('obj:dobrynya_nikitch', 2, 'fact', 'fact', '', 'В былинах Добрыня Никитич вместе с Ильёй Муромцем и Алёшей Поповичем защищает русскую землю.', 'world:literature/120'),
  ('obj:dobrynya_nikitch', 3, 'fact', 'fact', '', 'Добрыня Никитич побеждает в былине змея и освобождает захваченных людей.', 'world:literature/120'),
  ('obj:alysha_popovich', 1, 'essential', 'is_a', 'obj:bogatyr', 'алёша попович — богатырь русских былин, младший из трёх главных богатырей', 'world:literature/120'),
  ('obj:alysha_popovich', 2, 'fact', 'fact', '', 'В былинах Алёша Попович побеждает Тугарина Змеевича.', 'world:literature/120'),
  ('obj:achilles', 1, 'essential', 'is_a', 'obj:myth_hero', 'ахилл — мифический герой древнегреческих сказаний и один из главных героев «Илиады»', 'world:literature/120'),
  ('obj:achilles', 2, 'fact', 'fact', '', 'Ахилл убивает Гектора в поединке под Троей.', 'world:literature/120'),
  ('obj:achilles', 3, 'fact', 'fact', '', 'По преданию, Ахилла можно было ранить только в пятку.', 'world:literature/120'),
  ('obj:hector', 1, 'essential', 'is_a', 'obj:myth_hero', 'гектор — мифический герой «Илиады», царевич Трои и защитник города', 'world:literature/120'),
  ('obj:hector', 2, 'fact', 'fact', '', 'Гектор погибает в поединке с Ахиллом.', 'world:literature/120'),
  ('obj:jason', 1, 'essential', 'is_a', 'obj:myth_hero', 'ясон — мифический герой древнегреческих сказаний, вождь аргонавтов', 'world:literature/120'),
  ('obj:jason', 2, 'fact', 'fact', '', 'Ясон отправился на корабле «Арго» за золотым руном.', 'world:literature/120'),
  ('obj:song_of_roland', 1, 'essential', 'is_a', 'obj:poem', 'песнь о роланде — французский героический эпос о гибели Роланда в Ронсевальском ущелье', 'world:literature/120'),
  ('obj:song_of_roland', 2, 'fact', 'fact', '', '«Песнь о Роланде» записана в начале двенадцатого века.', 'world:literature/120'),
  ('obj:elder_edda', 1, 'essential', 'is_a', 'obj:epic', 'старшая эдда — сборник древнескандинавских мифологических и героических песен', 'world:literature/120'),
  ('obj:elder_edda', 2, 'fact', 'fact', '', '«Старшая Эдда» сохранилась в рукописи тринадцатого века.', 'world:literature/120'),
  ('obj:younger_edda', 1, 'essential', 'is_a', 'obj:book', 'младшая эдда — сборник древнескандинавских сказаний о богах и руководство по поэтическому искусству, написанное Снорри Стурлусоном', 'world:literature/120'),
  ('obj:younger_edda', 2, 'fact', 'fact', '', '«Младшая Эдда» создана в тринадцатом веке.', 'world:literature/120'),
  ('obj:beowulf', 1, 'essential', 'is_a', 'obj:poem', 'беовульф — англосаксонская эпическая поэма о герое Беовульфе', 'world:literature/120'),
  ('obj:beowulf', 2, 'fact', 'fact', '', 'Беовульф побеждает чудовище Гренделя и его мать.', 'world:literature/120'),
  ('obj:beowulf', 3, 'fact', 'fact', '', 'Поэма «Беовульф» дошла до нас в единственной рукописи, созданной около тысячного года.', 'world:literature/120'),
  ('obj:mahabharata', 1, 'essential', 'is_a', 'obj:epic', 'махабхарата — древнеиндийский эпос о борьбе родов Кауравов и Пандавов', 'world:literature/120'),
  ('obj:mahabharata', 2, 'fact', 'fact', '', '«Махабхарата» состоит из восемнадцати книг.', 'world:literature/120'),
  ('obj:mahabharata', 3, 'fact', 'fact', '', '«Махабхарата» — одна из самых больших эпических поэм мира.', 'world:literature/120'),
  ('obj:ramayana', 1, 'essential', 'is_a', 'obj:epic', 'рамаяна — древнеиндийский эпос о царевиче Раме и его жене Сите', 'world:literature/120'),
  ('obj:ramayana', 2, 'fact', 'fact', '', '«Рамаяна» приписывается древнеиндийскому поэту Вальмики.', 'world:literature/120'),
  ('obj:song_of_nibelungs', 1, 'essential', 'is_a', 'obj:epic', 'песнь о нибелунгах — немецкий героический эпос о Зигфриде и гибели бургундов', 'world:literature/120'),
  ('obj:song_of_nibelungs', 2, 'fact', 'fact', '', '«Песнь о Нибелунгах» записана около 1200 года.', 'world:literature/120');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.literature', 'obj:dobrynya_nikitch', 'world:literature/120'),
  ('dom:culture.literature', 'obj:alysha_popovich', 'world:literature/120'),
  ('dom:culture.literature', 'obj:achilles', 'world:literature/120'),
  ('dom:culture.literature', 'obj:hector', 'world:literature/120'),
  ('dom:culture.literature', 'obj:jason', 'world:literature/120'),
  ('dom:culture.literature', 'obj:song_of_roland', 'world:literature/120'),
  ('dom:culture.literature', 'obj:elder_edda', 'world:literature/120'),
  ('dom:culture.literature', 'obj:younger_edda', 'world:literature/120'),
  ('dom:culture.literature', 'obj:beowulf', 'world:literature/120'),
  ('dom:culture.literature', 'obj:mahabharata', 'world:literature/120'),
  ('dom:culture.literature', 'obj:ramayana', 'world:literature/120'),
  ('dom:culture.literature', 'obj:song_of_nibelungs', 'world:literature/120');
