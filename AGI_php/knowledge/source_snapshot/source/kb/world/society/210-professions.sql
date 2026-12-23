-- Профессии: понятия области — мастера ремесла и дела, работники науки и искусства.
-- Метка строк — source = 'world:society/210'. Номера 110–150 в папке уже заняты дорожкой «Семья и праздники»,
-- поэтому дорожка «Профессии» пишет в свободный диапазон 210–250.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия (статьи «Профессия», «Пекарь», «Сварка», «Токарная обработка»,
-- «Архитектура», «Ветеринария», «Пожарная охрана»); толковые словари русского языка; обществознание, 6–8 класс.
-- Суть нейтральна: без политики, оценок государств и религий (Rita/docs/23-SAFETY.md).

DELETE FROM rita_concept WHERE source = 'world:society/210';
DELETE FROM rita_relation WHERE source = 'world:society/210';
DELETE FROM rita_essence WHERE source = 'world:society/210';
DELETE FROM rita_event WHERE source = 'world:society/210';
DELETE FROM rita_causal WHERE source = 'world:society/210';
DELETE FROM rita_domain_member WHERE source = 'world:society/210';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:artist', 'object', 'художник', '', '', 'm', 'kb', 'world:society/210', 'kb', NULL),
  ('obj:scientist', 'object', 'учёный', '', '', 'm', 'kb', 'world:society/210', 'kb', NULL),
  ('obj:baker', 'object', 'пекарь', '', '', 'm', 'kb', 'world:society/210', 'kb', NULL),
  ('obj:welder', 'object', 'сварщик', '', '', 'm', 'kb', 'world:society/210', 'kb', NULL),
  ('obj:turner', 'object', 'токарь', '', '', 'm', 'kb', 'world:society/210', 'kb', NULL),
  ('obj:design_engineer', 'object', 'конструктор', '', '', 'm', 'kb', 'world:society/210', 'kb', NULL),
  ('obj:architect', 'object', 'архитектор', '', '', 'm', 'kb', 'world:society/210', 'kb', NULL),
  ('obj:mariner', 'object', 'моряк', '', '', 'm', 'kb', 'world:society/210', 'kb', NULL),
  ('obj:farmer', 'object', 'фермер', '', '', 'm', 'kb', 'world:society/210', 'kb', NULL),
  ('obj:veterinarian', 'object', 'ветеринар', '', '', 'm', 'kb', 'world:society/210', 'kb', NULL),
  ('obj:firefighter', 'object', 'пожарный', '', '', 'm', 'kb', 'world:society/210', 'kb', NULL),
  ('obj:police_officer', 'object', 'полицейский', '', '', 'm', 'kb', 'world:society/210', 'kb', NULL),
  ('obj:salesperson', 'object', 'продавец', '', '', 'm', 'kb', 'world:society/210', 'kb', NULL),
  ('obj:librarian', 'object', 'библиотекарь', '', '', 'm', 'kb', 'world:society/210', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:artist', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:scientist', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:baker', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:welder', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:turner', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:design_engineer', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:architect', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:mariner', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:farmer', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:veterinarian', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:firefighter', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:police_officer', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:salesperson', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:librarian', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:baker', 'can', 'act:cook_food', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:welder', 'can', 'act:fasten', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:turner', 'can', 'act:process', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:design_engineer', 'can', 'act:design_machines', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:scientist', 'can', 'act:understand_essence', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:artist', 'can', 'act:make_things', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:farmer', 'can', 'act:grow', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:salesperson', 'can', 'act:talk_people', NULL, 1, 'kb', 'world:society/210', 'kb'),
  ('obj:librarian', 'can', 'act:read', NULL, 1, 'kb', 'world:society/210', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:artist', 1, 'essential', 'is_a', 'obj:specialist', 'художник — специалист, который создаёт произведения изобразительного искусства', 'world:society/210'),
  ('obj:artist', 2, 'fact', 'fact', '', 'Художник работает красками, карандашом, углём или другими материалами.', 'world:society/210'),
  ('obj:scientist', 1, 'essential', 'is_a', 'obj:specialist', 'учёный — специалист, который изучает природу, общество и человека и получает новые знания', 'world:society/210'),
  ('obj:scientist', 2, 'fact', 'fact', '', 'Учёный проверяет свои выводы опытом, наблюдением и расчётом.', 'world:society/210'),
  ('obj:baker', 1, 'essential', 'is_a', 'obj:specialist', 'пекарь — специалист, который печёт хлеб и хлебобулочные изделия', 'world:society/210'),
  ('obj:baker', 2, 'fact', 'fact', '', 'Пекарь замешивает тесто, даёт ему подняться и печёт изделия в печи.', 'world:society/210'),
  ('obj:welder', 1, 'essential', 'is_a', 'obj:specialist', 'сварщик — специалист, который соединяет металлические детали сваркой', 'world:society/210'),
  ('obj:welder', 2, 'fact', 'fact', '', 'Сварщик соединяет металлические детали, нагревая их до плавления.', 'world:society/210'),
  ('obj:turner', 1, 'essential', 'is_a', 'obj:specialist', 'токарь — специалист, который обрабатывает детали на токарном станке', 'world:society/210'),
  ('obj:turner', 2, 'fact', 'fact', '', 'Токарь снимает с вращающейся заготовки стружку резцом и получает деталь нужной формы.', 'world:society/210'),
  ('obj:design_engineer', 1, 'essential', 'is_a', 'obj:specialist', 'конструктор — специалист, который разрабатывает устройство машин, приборов и сооружений и рассчитывает их работу', 'world:society/210'),
  ('obj:design_engineer', 2, 'fact', 'fact', '', 'Конструктор учитывает назначение, прочность и удобство будущего изделия.', 'world:society/210'),
  ('obj:architect', 1, 'essential', 'is_a', 'obj:specialist', 'архитектор — специалист, который проектирует здания и их облик', 'world:society/210'),
  ('obj:architect', 2, 'fact', 'fact', '', 'Архитектор готовит чертежи и планы здания, по которым строители ведут работу.', 'world:society/210'),
  ('obj:mariner', 1, 'essential', 'is_a', 'obj:specialist', 'моряк — специалист, который работает на судне и участвует в плавании', 'world:society/210'),
  ('obj:mariner', 2, 'fact', 'fact', '', 'Моряк несёт вахту, обслуживает судно и выполняет команды капитана.', 'world:society/210'),
  ('obj:farmer', 1, 'essential', 'is_a', 'obj:specialist', 'фермер — специалист, который выращивает растения и разводит животных в сельском хозяйстве', 'world:society/210'),
  ('obj:farmer', 2, 'fact', 'fact', '', 'Фермер обрабатывает землю, сеет, ухаживает за посевами и собирает урожай.', 'world:society/210'),
  ('obj:veterinarian', 1, 'essential', 'is_a', 'obj:specialist', 'ветеринар — специалист, который лечит животных и заботится об их здоровье', 'world:society/210'),
  ('obj:veterinarian', 2, 'fact', 'fact', '', 'Ветеринар осматривает животных, помогает при болезнях и следит за их здоровьем.', 'world:society/210'),
  ('obj:firefighter', 1, 'essential', 'is_a', 'obj:specialist', 'пожарный — специалист, который тушит пожары и спасает людей и имущество', 'world:society/210'),
  ('obj:firefighter', 2, 'fact', 'fact', '', 'Пожарный выезжает на пожар, тушит огонь и выводит людей из опасного места.', 'world:society/210'),
  ('obj:police_officer', 1, 'essential', 'is_a', 'obj:specialist', 'полицейский — специалист, который следит за соблюдением правил и порядка и помогает людям', 'world:society/210'),
  ('obj:police_officer', 2, 'fact', 'fact', '', 'Полицейский помогает при происшествиях и следит за порядком на улицах.', 'world:society/210'),
  ('obj:salesperson', 1, 'essential', 'is_a', 'obj:specialist', 'продавец — специалист, который продаёт товары покупателям', 'world:society/210'),
  ('obj:salesperson', 2, 'fact', 'fact', '', 'Продавец показывает товар, называет цену и помогает покупателю выбрать покупку.', 'world:society/210'),
  ('obj:librarian', 1, 'essential', 'is_a', 'obj:specialist', 'библиотекарь — специалист, который хранит книги и помогает читателям находить нужные книги', 'world:society/210'),
  ('obj:librarian', 2, 'fact', 'fact', '', 'Библиотекарь расставляет книги по разделам и помогает читателю найти нужную книгу.', 'world:society/210');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:society210_artist_corrects_painting', 'obj:artist', 'sg', 'поправлять/поправить', 'картина:acc_sg', 0, NULL, 'world:society/210');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:ptg_linseed_oil_dries_slow', 'ev:society210_artist_corrects_painting', 1, 'world:society/210');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society', 'obj:artist', 'world:society/210'),
  ('dom:society', 'obj:scientist', 'world:society/210'),
  ('dom:society', 'obj:baker', 'world:society/210'),
  ('dom:society', 'obj:welder', 'world:society/210'),
  ('dom:society', 'obj:turner', 'world:society/210'),
  ('dom:society', 'obj:design_engineer', 'world:society/210'),
  ('dom:society', 'obj:architect', 'world:society/210'),
  ('dom:society', 'obj:mariner', 'world:society/210'),
  ('dom:society', 'obj:farmer', 'world:society/210'),
  ('dom:society', 'obj:veterinarian', 'world:society/210'),
  ('dom:society', 'obj:firefighter', 'world:society/210'),
  ('dom:society', 'obj:police_officer', 'world:society/210'),
  ('dom:society', 'obj:salesperson', 'world:society/210'),
  ('dom:society', 'obj:librarian', 'world:society/210'),
  ('dom:society', 'obj:musician', 'world:society/210'),
  ('dom:society', 'obj:writer', 'world:society/210'),
  ('dom:society', 'obj:tailor', 'world:society/210'),
  ('dom:society', 'obj:cook', 'world:society/210'),
  ('dom:society', 'obj:pilot', 'world:society/210'),
  ('dom:society', 'obj:programmer', 'world:society/210');
