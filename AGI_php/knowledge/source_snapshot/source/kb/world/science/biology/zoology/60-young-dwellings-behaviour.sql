-- Зоология: детёныши и их родители, жилища животных, группы и поведение, а также морские и лесные звери
-- (source = 'world:zoology/60'). Метка строк — world:zoology/60.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия (статьи о детёнышах, норах, гнёздах, берлогах, ульях, муравейниках,
-- стаях и стадах, миграции, спячке, линьке, маскировке, охоте, морских звёздах, тюленях, моржах, белых медведях,
-- дятлах, ежах, белках и бобрах), учебник биологии, раздел о животных.

DELETE FROM rita_concept WHERE source = 'world:zoology/60';
DELETE FROM rita_relation WHERE source = 'world:zoology/60';
DELETE FROM rita_essence WHERE source = 'world:zoology/60';
DELETE FROM rita_domain_member WHERE source = 'world:zoology/60';
DELETE FROM rita_wordform_exception WHERE lemma = 'охота';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:young', 'object', 'детёныш', '', '', 'm', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:puppy', 'object', 'щенок', '', '', 'm', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:kitten', 'object', 'котёнок', '', '', 'm', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:calf', 'object', 'телёнок', '', '', 'm', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:foal', 'object', 'жеребёнок', '', '', 'm', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:chick', 'object', 'цыплёнок', '', '', 'm', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:burrow', 'object', 'нора', '', '', 'f', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:nest', 'object', 'гнездо', '', '', 'n', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:den', 'object', 'берлога', '', '', 'f', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:hive', 'object', 'улей', '', '', 'm', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:anthill', 'object', 'муравейник', '', '', 'm', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:lair', 'object', 'логово', '', '', 'n', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:pack', 'object', 'стая', '', '', 'f', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:herd', 'object', 'стадо', '', '', 'n', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:swarm', 'object', 'рой', '', '', 'm', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:migration', 'object', 'миграция', '', '', 'f', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:hibernation', 'object', 'спячка', '', '', 'f', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:molt', 'object', 'линька', '', '', 'f', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:camouflage', 'object', 'маскировка', '', '', 'f', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:hunting', 'object', 'охота', '', '', 'f', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:starfish', 'object', 'звезда', 'морской', '', 'f', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:seal', 'object', 'тюлень', '', '', 'm', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:walrus', 'object', 'морж', '', '', 'm', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:polar_bear', 'object', 'медведь', 'белый', '', 'm', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:woodpecker', 'object', 'дятел', '', '', 'm', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:hedgehog', 'object', 'ёж', '', '', 'm', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:squirrel', 'object', 'белка', '', '', 'f', 'kb', 'world:zoology/60', 'kb', NULL),
  ('obj:beaver', 'object', 'бобёр', '', '', 'm', 'kb', 'world:zoology/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:young', 'is_a', 'obj:animal', NULL, 1, 'kb', 'world:zoology/60', 'kb'),

  ('obj:puppy', 'is_a', 'obj:young', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:puppy', 'is_a', 'obj:animal', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:puppy', 'lives_with', 'obj:dog', NULL, 1, 'kb', 'world:zoology/60', 'kb'),

  ('obj:kitten', 'is_a', 'obj:young', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:kitten', 'is_a', 'obj:animal', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:kitten', 'lives_with', 'obj:cat', NULL, 1, 'kb', 'world:zoology/60', 'kb'),

  ('obj:calf', 'is_a', 'obj:young', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:calf', 'is_a', 'obj:animal', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:calf', 'lives_with', 'obj:cow', NULL, 1, 'kb', 'world:zoology/60', 'kb'),

  ('obj:foal', 'is_a', 'obj:young', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:foal', 'is_a', 'obj:animal', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:foal', 'lives_with', 'obj:horse', NULL, 1, 'kb', 'world:zoology/60', 'kb'),

  ('obj:chick', 'is_a', 'obj:young', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:chick', 'is_a', 'obj:bird', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:chick', 'is_a', 'obj:animal', NULL, 3, 'kb', 'world:zoology/60', 'kb'),
  ('obj:chick', 'lives_with', 'obj:chicken', NULL, 1, 'kb', 'world:zoology/60', 'kb'),

  ('obj:burrow', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:nest', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:den', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:hive', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:anthill', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:lair', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:zoology/60', 'kb'),

  ('obj:pack', 'is_a', 'obj:nat_community', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:herd', 'is_a', 'obj:nat_community', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:swarm', 'is_a', 'obj:nat_community', NULL, 1, 'kb', 'world:zoology/60', 'kb'),

  ('obj:migration', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:hibernation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:molt', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:camouflage', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:hunting', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:zoology/60', 'kb'),

  ('obj:starfish', 'is_a', 'obj:invertebrate', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:starfish', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:starfish', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/60', 'kb'),

  ('obj:seal', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:seal', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:seal', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:seal', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:seal', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/60', 'kb'),

  ('obj:walrus', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:walrus', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:walrus', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:walrus', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:walrus', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/60', 'kb'),

  ('obj:polar_bear', 'is_a', 'obj:bear', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:polar_bear', 'is_a', 'obj:mammal', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:polar_bear', 'is_a', 'obj:predator', NULL, 3, 'kb', 'world:zoology/60', 'kb'),
  ('obj:polar_bear', 'is_a', 'obj:wild_animal', NULL, 4, 'kb', 'world:zoology/60', 'kb'),
  ('obj:polar_bear', 'has_part', 'obj:paw', 4, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:polar_bear', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:polar_bear', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/60', 'kb'),
  ('obj:polar_bear', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:polar_bear', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/60', 'kb'),

  ('obj:woodpecker', 'is_a', 'obj:bird', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:woodpecker', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:woodpecker', 'has_part', 'obj:wing', 2, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:woodpecker', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:woodpecker', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:woodpecker', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/60', 'kb'),

  ('obj:hedgehog', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:hedgehog', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:hedgehog', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:hedgehog', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:hedgehog', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/60', 'kb'),

  ('obj:squirrel', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:squirrel', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:squirrel', 'is_a', 'obj:herbivore', NULL, 3, 'kb', 'world:zoology/60', 'kb'),
  ('obj:squirrel', 'has_part', 'obj:paw', 4, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:squirrel', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:squirrel', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/60', 'kb'),
  ('obj:squirrel', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/60', 'kb'),

  ('obj:beaver', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:beaver', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:beaver', 'is_a', 'obj:herbivore', NULL, 3, 'kb', 'world:zoology/60', 'kb'),
  ('obj:beaver', 'has_part', 'obj:paw', 4, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:beaver', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/60', 'kb'),
  ('obj:beaver', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/60', 'kb'),
  ('obj:beaver', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/60', 'kb'),
  ('obj:beaver', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:young', 1, 'essential', 'is_a', 'obj:animal', 'детёныш — молодое животное, которое ещё не выросло и нуждается в заботе родителей', 'world:zoology/60 — Большая российская энциклопедия, статья «Детёныш»'),
  ('obj:young', 2, 'fact', 'fact', '', 'Детёныши млекопитающих питаются молоком матери.', 'world:zoology/60 — учебник биологии, раздел о млекопитающих'),

  ('obj:puppy', 1, 'essential', 'is_a', 'obj:young', 'щенок — детёныш собаки', 'world:zoology/60 — Большая российская энциклопедия, статья «Собака»'),
  ('obj:puppy', 2, 'fact', 'fact', '', 'Щенки рождаются слепыми и открывают глаза примерно через одну-две недели.', 'world:zoology/60 — учебник биологии, раздел о млекопитающих'),

  ('obj:kitten', 1, 'essential', 'is_a', 'obj:young', 'котёнок — детёныш кошки', 'world:zoology/60 — Большая российская энциклопедия, статья «Кошка домашняя»'),
  ('obj:kitten', 2, 'fact', 'fact', '', 'Котята рождаются слепыми и начинают видеть примерно через неделю.', 'world:zoology/60 — учебник биологии, раздел о млекопитающих'),

  ('obj:calf', 1, 'essential', 'is_a', 'obj:young', 'телёнок — детёныш коровы', 'world:zoology/60 — Большая российская энциклопедия, статья «Корова»'),
  ('obj:calf', 2, 'fact', 'fact', '', 'Телёнок питается молоком матери, а потом начинает есть траву.', 'world:zoology/60 — учебник биологии, раздел о млекопитающих'),

  ('obj:foal', 1, 'essential', 'is_a', 'obj:young', 'жеребёнок — детёныш лошади', 'world:zoology/60 — Большая российская энциклопедия, статья «Лошадь»'),
  ('obj:foal', 2, 'fact', 'fact', '', 'Жеребёнок встаёт на ноги вскоре после рождения.', 'world:zoology/60 — учебник биологии, раздел о млекопитающих'),

  ('obj:chick', 1, 'essential', 'is_a', 'obj:young', 'цыплёнок — детёныш курицы, который выходит из яйца', 'world:zoology/60 — Большая российская энциклопедия, статья «Курица»'),
  ('obj:chick', 2, 'fact', 'fact', '', 'Цыплёнок выходит из яйца и вскоре начинает ходить и клевать корм.', 'world:zoology/60 — учебник биологии, раздел о птицах'),

  ('obj:burrow', 1, 'essential', 'is_a', 'obj:place', 'нора — углубление в земле, которое животное выкапывает для укрытия и выведения потомства', 'world:zoology/60 — Большая российская энциклопедия, статья «Нора»'),
  ('obj:burrow', 2, 'fact', 'fact', '', 'Нору роют лиса, барсук, крот и другие животные.', 'world:zoology/60 — учебник биологии, раздел о млекопитающих'),

  ('obj:nest', 1, 'essential', 'is_a', 'obj:place', 'гнездо — постройка, которую птица устраивает для откладки яиц и выращивания птенцов', 'world:zoology/60 — Большая российская энциклопедия, статья «Гнездо»'),
  ('obj:nest', 2, 'fact', 'fact', '', 'Птицы строят гнёзда из веток, травы и другого материала.', 'world:zoology/60 — учебник биологии, раздел о птицах'),

  ('obj:den', 1, 'essential', 'is_a', 'obj:place', 'берлога — убежище, в котором медведь проводит зимнюю спячку', 'world:zoology/60 — Большая российская энциклопедия, статья «Берлога»'),
  ('obj:den', 2, 'fact', 'fact', '', 'Берлогу медведь устраивает в яме, под выворотнем или в густом ельнике.', 'world:zoology/60 — учебник биологии, раздел о млекопитающих'),

  ('obj:hive', 1, 'essential', 'is_a', 'obj:place', 'улей — жилище пчёл, в котором они хранят мёд и выращивают потомство', 'world:zoology/60 — Большая российская энциклопедия, статья «Улей»'),
  ('obj:hive', 2, 'fact', 'fact', '', 'В улье пчёлы хранят мёд и выращивают потомство.', 'world:zoology/60 — учебник биологии, раздел о насекомых'),

  ('obj:anthill', 1, 'essential', 'is_a', 'obj:place', 'муравейник — постройка муравьёв из хвои, веточек и земли, внутри которой живёт их семья', 'world:zoology/60 — Большая российская энциклопедия, статья «Муравьи»'),
  ('obj:anthill', 2, 'fact', 'fact', '', 'Муравейник строят из хвои, веточек и земли, а внутри него живёт семья муравьёв.', 'world:zoology/60 — учебник биологии, раздел о насекомых'),

  ('obj:lair', 1, 'essential', 'is_a', 'obj:place', 'логово — место, где зверь отдыхает и выращивает детёнышей', 'world:zoology/60 — Большая российская энциклопедия, статья «Логово»'),
  ('obj:lair', 2, 'fact', 'fact', '', 'Логово волка — место, где стая отдыхает и выращивает щенков.', 'world:zoology/60 — учебник биологии, раздел о млекопитающих'),

  ('obj:pack', 1, 'essential', 'is_a', 'obj:nat_community', 'стая — группа животных одного вида, которые держатся вместе', 'world:zoology/60 — Большая российская энциклопедия, статья «Стая»'),
  ('obj:pack', 2, 'fact', 'fact', '', 'Стаями живут волки, многие птицы и рыбы.', 'world:zoology/60 — учебник биологии, раздел о животных'),

  ('obj:herd', 1, 'essential', 'is_a', 'obj:nat_community', 'стадо — группа копытных животных, которые держатся вместе и обычно движутся в одном направлении', 'world:zoology/60 — Большая российская энциклопедия, статья «Стадо»'),
  ('obj:herd', 2, 'fact', 'fact', '', 'Стада образуют олени, лошади, коровы и другие копытные животные.', 'world:zoology/60 — учебник биологии, раздел о млекопитающих'),

  ('obj:swarm', 1, 'essential', 'is_a', 'obj:nat_community', 'рой — множество пчёл, которые покидают улей и основывают новую семью', 'world:zoology/60 — Большая российская энциклопедия, статья «Рой»'),
  ('obj:swarm', 2, 'fact', 'fact', '', 'Рой покидает улей вместе с маткой и поселяется в новом месте.', 'world:zoology/60 — учебник биологии, раздел о насекомых'),

  ('obj:migration', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'миграция — регулярное перемещение животных на большие расстояния, связанное со сменой сезонов или поиском пищи', 'world:zoology/60 — Большая российская энциклопедия, статья «Миграция животных»'),
  ('obj:migration', 2, 'fact', 'fact', '', 'Птицы и некоторые млекопитающие совершают миграции на большие расстояния.', 'world:zoology/60 — учебник биологии, раздел о животных'),

  ('obj:hibernation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'спячка — состояние длительного покоя у животного, при котором снижаются обмен веществ, частота дыхания и температура тела', 'world:zoology/60 — Большая российская энциклопедия, статья «Спячка»'),
  ('obj:hibernation', 2, 'fact', 'fact', '', 'Во время спячки животное расходует запасы энергии медленнее, чем в активном состоянии.', 'world:zoology/60 — учебник биологии, раздел о физиологии животных'),

  ('obj:molt', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'линька — смена старого волосяного покрова, перьев или кожи на новые', 'world:zoology/60 — Большая российская энциклопедия, статья «Линька»'),
  ('obj:molt', 2, 'fact', 'fact', '', 'При линьке старый волосяной покров или перья заменяются новыми.', 'world:zoology/60 — учебник биологии, раздел о животных'),

  ('obj:camouflage', 1, 'essential', 'is_a', 'obj:feature', 'маскировка — приспособление животного, при котором его окраска и форма делают его незаметным на фоне окружающих предметов', 'world:zoology/60 — Большая российская энциклопедия, статья «Маскировка»'),
  ('obj:camouflage', 2, 'fact', 'fact', '', 'Маскировка помогает животному оставаться незаметным для добычи или хищника.', 'world:zoology/60 — учебник биологии, раздел о животных'),

  ('obj:hunting', 1, 'essential', 'is_a', 'obj:activity', 'охота — поведение хищника, при котором он находит, подстерегает или догоняет добычу', 'world:zoology/60 — Большая российская энциклопедия, статья «Хищничество»'),
  ('obj:hunting', 2, 'fact', 'fact', '', 'Хищники охотятся по-разному: одни подстерегают добычу, другие догоняют её.', 'world:zoology/60 — учебник биологии, раздел о животных'),

  ('obj:starfish', 1, 'essential', 'is_a', 'obj:invertebrate', 'морская звезда — морское беспозвоночное животное с телом в форме звезды, у которого обычно пять лучей', 'world:zoology/60 — Большая российская энциклопедия, статья «Морские звёзды»'),
  ('obj:starfish', 2, 'fact', 'fact', '', 'Морская звезда передвигается по дну с помощью многочисленных трубчатых ножек на нижней стороне тела.', 'world:zoology/60 — учебник биологии, раздел о беспозвоночных'),

  ('obj:seal', 1, 'essential', 'is_a', 'obj:mammal', 'тюлень — морское млекопитающее с обтекаемым телом и ластами, которое большую часть жизни проводит в воде', 'world:zoology/60 — Большая российская энциклопедия, статья «Тюлени»'),
  ('obj:seal', 2, 'fact', 'fact', '', 'Тюлень хорошо плавает и ныряет, а на суше отдыхает и размножается.', 'world:zoology/60 — учебник биологии, раздел о млекопитающих'),

  ('obj:walrus', 1, 'essential', 'is_a', 'obj:mammal', 'морж — крупное морское млекопитающее с длинными клыками-бивнями, которое живёт в северных морях', 'world:zoology/60 — Большая российская энциклопедия, статья «Морж»'),
  ('obj:walrus', 2, 'fact', 'fact', '', 'Морж использует бивни, чтобы выбираться на лёд и раскапывать дно в поисках корма.', 'world:zoology/60 — учебник биологии, раздел о млекопитающих'),

  ('obj:polar_bear', 1, 'essential', 'is_a', 'obj:bear', 'белый медведь — хищное млекопитающее семейства медвежьих, которое живёт в Арктике и охотится на тюленей', 'world:zoology/60 — Большая российская энциклопедия, статья «Белый медведь»'),
  ('obj:polar_bear', 2, 'fact', 'fact', '', 'Белый медведь хорошо плавает и переносит сильный холод благодаря густой шерсти и толстому слою жира.', 'world:zoology/60 — учебник биологии, раздел о млекопитающих'),

  ('obj:woodpecker', 1, 'essential', 'is_a', 'obj:bird', 'дятел — птица с крепким клювом, которая долбит кору деревьев и достаёт насекомых', 'world:zoology/60 — Большая российская энциклопедия, статья «Дятлы»'),
  ('obj:woodpecker', 2, 'fact', 'fact', '', 'Дятел долбит ствол дерева и достаёт из-под коры личинок насекомых.', 'world:zoology/60 — учебник биологии, раздел о птицах'),

  ('obj:hedgehog', 1, 'essential', 'is_a', 'obj:mammal', 'ёж — небольшое млекопитающее, спина которого покрыта колючими иглами', 'world:zoology/60 — Большая российская энциклопедия, статья «Ежи»'),
  ('obj:hedgehog', 2, 'fact', 'fact', '', 'При опасности ёж сворачивается в клубок и выставляет колючие иглы.', 'world:zoology/60 — учебник биологии, раздел о млекопитающих'),

  ('obj:squirrel', 1, 'essential', 'is_a', 'obj:mammal', 'белка — небольшое древесное млекопитающее с пушистым хвостом, которое питается семенами, орехами и грибами', 'world:zoology/60 — Большая российская энциклопедия, статья «Белки»'),
  ('obj:squirrel', 2, 'fact', 'fact', '', 'Белка делает запасы на зиму и прячет их в дуплах и под корнями деревьев.', 'world:zoology/60 — учебник биологии, раздел о млекопитающих'),

  ('obj:beaver', 1, 'essential', 'is_a', 'obj:mammal', 'бобёр — крупный грызун, который строит на реках плотины и хатки', 'world:zoology/60 — Большая российская энциклопедия, статья «Бобры»'),
  ('obj:beaver', 2, 'fact', 'fact', '', 'Бобёр валит деревья зубами и строит из веток и земли плотину.', 'world:zoology/60 — учебник биологии, раздел о млекопитающих');

REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES
  ('охота', 'gen_sg', 'охоты', NULL);

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.zoology', 'obj:young', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:puppy', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:kitten', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:calf', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:foal', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:chick', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:burrow', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:nest', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:den', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:hive', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:anthill', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:lair', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:pack', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:herd', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:swarm', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:migration', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:hibernation', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:molt', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:camouflage', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:hunting', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:starfish', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:seal', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:walrus', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:polar_bear', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:woodpecker', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:hedgehog', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:squirrel', 'world:zoology/60'),
  ('dom:science.biology.zoology', 'obj:beaver', 'world:zoology/60');
