-- Действия ума и дела: понятия-действия, которыми человек думает и трудится, — планирование, сравнение,
-- проверка, выбор, наблюдение, объяснение, доказательство, описание, испытание, сортировка, а также копание,
-- сев, сбор, хранение, плавка, ковка, плетение и лепка.
-- Метка строк — source = 'world:society/170'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Новые понятия — действия (class = action, адрес act:…), род — act:action (kb:89). Уже существующие действия
-- (act:measure, act:invent, act:research, act:design, act:cut, act:process, act:build_houses, act:teach_people,
-- act:treat_people, act:count, act:swim, act:help_people) заново не создаются.
-- Связи used_for ведут к уже существующим предметам (молоток, ткацкий станок, глина, домна), ковка связана
-- с кузнецом; понятия этих ветвей не создаются заново.
-- Суть дана нейтрально, общепринято; сведения — толковые словари русского языка и школьные учебники
-- («Окружающий мир», «Технология»). Без оценок и политики (Rita/docs/23-SAFETY.md).

DELETE FROM rita_concept WHERE source = 'world:society/170';
DELETE FROM rita_relation WHERE source = 'world:society/170';
DELETE FROM rita_essence WHERE source = 'world:society/170';
DELETE FROM rita_domain_member WHERE source = 'world:society/170';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('act:plan', 'action', 'планировать', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:compare', 'action', 'сравнивать', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:check', 'action', 'проверять', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:choose', 'action', 'выбирать', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:observe', 'action', 'наблюдать', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:explain', 'action', 'объяснять', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:prove', 'action', 'доказывать', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:describe', 'action', 'описывать', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:test', 'action', 'испытывать', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:sort', 'action', 'сортировать', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:dig', 'action', 'копать', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:sow', 'action', 'сеять', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:collect', 'action', 'собирать', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:store', 'action', 'хранить', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:melt', 'action', 'плавить', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:forge', 'action', 'ковать', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:weave', 'action', 'плести', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL),
  ('act:sculpt', 'action', 'лепить', '', '', NULL, 'kb', 'world:society/170', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('act:plan', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:compare', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:check', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:choose', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:observe', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:explain', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:prove', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:describe', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:test', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:sort', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:dig', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:sow', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:collect', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:store', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:melt', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:forge', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:weave', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('act:sculpt', 'is_a', 'act:action', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('obj:blacksmith', 'can', 'act:forge', NULL, 2, 'kb', 'world:society/170', 'kb'),
  ('obj:hammer', 'used_for', 'act:forge', NULL, 2, 'kb', 'world:society/170', 'kb'),
  ('obj:loom', 'used_for', 'act:weave', NULL, 2, 'kb', 'world:society/170', 'kb'),
  ('obj:clay', 'used_for', 'act:sculpt', NULL, 1, 'kb', 'world:society/170', 'kb'),
  ('obj:blast_furnace', 'used_for', 'act:melt', NULL, 1, 'kb', 'world:society/170', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('act:plan', 1, 'essential', 'is_a', 'act:action', 'планировать — заранее намечать порядок действий и сроки для достижения цели', 'world:society/170'),
  ('act:plan', 2, 'fact', 'fact', '', 'План указывает, что сделать, в каком порядке и к какому сроку.', 'world:society/170'),
  ('act:compare', 1, 'essential', 'is_a', 'act:action', 'сравнивать — сопоставлять предметы или величины, чтобы найти их сходство и различие', 'world:society/170'),
  ('act:compare', 2, 'fact', 'fact', '', 'Сравнивать можно только величины одной природы, приведённые к одной единице.', 'world:society/170'),
  ('act:check', 1, 'essential', 'is_a', 'act:action', 'проверять — выяснять, верно ли выполнено действие или соответствует ли вещь требованиям', 'world:society/170'),
  ('act:check', 2, 'fact', 'fact', '', 'Проверку повторяют, чтобы найти случайную ошибку.', 'world:society/170'),
  ('act:choose', 1, 'essential', 'is_a', 'act:action', 'выбирать — брать один из нескольких вариантов по какому-либо признаку', 'world:society/170'),
  ('act:choose', 2, 'fact', 'fact', '', 'Выбор становится точнее, когда варианты сравнены по важным признакам.', 'world:society/170'),
  ('act:observe', 1, 'essential', 'is_a', 'act:action', 'наблюдать — внимательно следить за предметом или явлением, замечая его изменения', 'world:society/170'),
  ('act:observe', 2, 'fact', 'fact', '', 'Наблюдение — начало исследования: сначала замечают, что происходит, затем ищут причину.', 'world:society/170'),
  ('act:explain', 1, 'essential', 'is_a', 'act:action', 'объяснять — делать понятной причину или устройство чего-либо', 'world:society/170'),
  ('act:explain', 2, 'fact', 'fact', '', 'Объяснение отвечает на вопрос «почему» или «как это устроено».', 'world:society/170'),
  ('act:prove', 1, 'essential', 'is_a', 'act:action', 'доказывать — приводить доводы, из которых с необходимостью следует утверждение', 'world:society/170'),
  ('act:prove', 2, 'fact', 'fact', '', 'В математике доказательство выводит утверждение из уже принятых положений.', 'world:society/170'),
  ('act:describe', 1, 'essential', 'is_a', 'act:action', 'описывать — перечислять признаки предмета или ход явления словами', 'world:society/170'),
  ('act:describe', 2, 'fact', 'fact', '', 'Описание отвечает на вопрос «какой» и не обязано объяснять причину.', 'world:society/170'),
  ('act:test', 1, 'essential', 'is_a', 'act:action', 'испытывать — проверять работу вещи или устройства в деле', 'world:society/170'),
  ('act:test', 2, 'fact', 'fact', '', 'Испытание показывает, выдерживает ли вещь нагрузку и работает ли она как задумано.', 'world:society/170'),
  ('act:sort', 1, 'essential', 'is_a', 'act:action', 'сортировать — раскладывать предметы на группы по общему признаку', 'world:society/170'),
  ('act:sort', 2, 'fact', 'fact', '', 'Сортировка облегчает поиск нужного предмета.', 'world:society/170'),
  ('act:dig', 1, 'essential', 'is_a', 'act:action', 'копать — разрыхлять и вынимать землю или грунт, делая углубление', 'world:society/170'),
  ('act:dig', 2, 'fact', 'fact', '', 'Копают лопатой, киркой или землеройной машиной.', 'world:society/170'),
  ('act:sow', 1, 'essential', 'is_a', 'act:action', 'сеять — разбрасывать семена по подготовленной земле для выращивания растений', 'world:society/170'),
  ('act:sow', 2, 'fact', 'fact', '', 'Семена заделывают в почву на небольшую глубину, чтобы они проросли.', 'world:society/170'),
  ('act:collect', 1, 'essential', 'is_a', 'act:action', 'собирать — соединять предметы вместе или убирать урожай с поля', 'world:society/170'),
  ('act:collect', 2, 'fact', 'fact', '', 'Урожай собирают в пору созревания, чтобы он не пропал.', 'world:society/170'),
  ('act:store', 1, 'essential', 'is_a', 'act:action', 'хранить — держать вещь или запас в подходящем месте, чтобы они не пропали', 'world:society/170'),
  ('act:store', 2, 'fact', 'fact', '', 'Продукты хранят в прохладном и сухом месте или в холоде.', 'world:society/170'),
  ('act:melt', 1, 'essential', 'is_a', 'act:action', 'плавить — нагревать вещество до перехода в жидкое состояние', 'world:society/170'),
  ('act:melt', 2, 'fact', 'fact', '', 'У кристаллических веществ плавление идёт при постоянной температуре.', 'world:society/170'),
  ('act:forge', 1, 'essential', 'is_a', 'act:action', 'ковать — придавать раскалённому металлу форму ударами молота или пресса', 'world:society/170'),
  ('act:forge', 2, 'fact', 'fact', '', 'Нагретый металл становится мягче и легче принимает нужную форму.', 'world:society/170'),
  ('act:weave', 1, 'essential', 'is_a', 'act:action', 'плести — переплетать нити, прутья или полосы в изделие', 'world:society/170'),
  ('act:weave', 2, 'fact', 'fact', '', 'При плетении нити или полосы проходят попеременно то над, то под другими.', 'world:society/170'),
  ('act:sculpt', 1, 'essential', 'is_a', 'act:action', 'лепить — создавать объёмное изделие из мягкого материала руками или инструментом', 'world:society/170'),
  ('act:sculpt', 2, 'fact', 'fact', '', 'Для лепки используют глину, пластилин, воск и другие мягкие материалы.', 'world:society/170');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society', 'act:plan', 'world:society/170'),
  ('dom:society', 'act:compare', 'world:society/170'),
  ('dom:society', 'act:check', 'world:society/170'),
  ('dom:society', 'act:choose', 'world:society/170'),
  ('dom:society', 'act:observe', 'world:society/170'),
  ('dom:society', 'act:explain', 'world:society/170'),
  ('dom:society', 'act:prove', 'world:society/170'),
  ('dom:society', 'act:describe', 'world:society/170'),
  ('dom:society', 'act:test', 'world:society/170'),
  ('dom:society', 'act:sort', 'world:society/170'),
  ('dom:society', 'act:dig', 'world:society/170'),
  ('dom:society', 'act:sow', 'world:society/170'),
  ('dom:society', 'act:collect', 'world:society/170'),
  ('dom:society', 'act:store', 'world:society/170'),
  ('dom:society', 'act:melt', 'world:society/170'),
  ('dom:society', 'act:forge', 'world:society/170'),
  ('dom:society', 'act:weave', 'world:society/170'),
  ('dom:society', 'act:sculpt', 'world:society/170');
