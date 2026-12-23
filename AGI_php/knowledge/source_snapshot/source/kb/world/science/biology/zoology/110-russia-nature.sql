-- Зоология: природа России — звери, птицы, рыбы и растения северных лесов, гор и болот.
-- Метка строк — source = 'world:zoology/110'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Понятия из общего списка дорожки, которые уже есть в других файлах, здесь не повторяются — только связи к ним:
--   лось (obj:moose), рысь (obj:lynx), глухарь (obj:capercaillie), щука (obj:pike) — файлы 20 и 70;
--   тигр (obj:tiger), медведь (obj:bear) — файл 10; белый медведь (obj:polar_bear) — файл 60;
--   берёза (obj:birch) — ботаника, 10-plants; тундра (obj:tundra) и тайга (obj:taiga) — география, 60.
-- Новые понятия этой задачи — соболь, бурый медведь, амурский тигр, снежный барс, снегирь, синица, осётр,
-- бурундук, рябчик, тетерев, косуля, кедр, лиственница, брусника, клюква, морошка.
-- Растения дополнительно записаны членами области ботаники (dom:science.biology.botany).
-- Сведения: Большая российская энциклопедия (статьи «Соболь», «Бурый медведь», «Тигр», «Ирбис», «Снегирь»,
-- «Синица», «Осетровые», «Бурундук», «Рябчик», «Тетерев», «Косуля», «Кедр», «Лиственница», «Брусника», «Клюква»,
-- «Морошка»), учебник биологии, разделы о млекопитающих, птицах, рыбах и растениях.

DELETE FROM rita_concept WHERE source = 'world:zoology/110';
DELETE FROM rita_relation WHERE source = 'world:zoology/110';
DELETE FROM rita_essence WHERE source = 'world:zoology/110';
DELETE FROM rita_domain_member WHERE source = 'world:zoology/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:sable', 'object', 'соболь', '', '', 'm', 'kb', 'world:zoology/110', 'kb', NULL),
  ('obj:brown_bear', 'object', 'медведь', 'бурый', '', 'm', 'kb', 'world:zoology/110', 'kb', NULL),
  ('obj:amur_tiger', 'object', 'тигр', 'амурский', '', 'm', 'kb', 'world:zoology/110', 'kb', NULL),
  ('obj:snow_leopard', 'object', 'барс', 'снежный', '', 'm', 'kb', 'world:zoology/110', 'kb', NULL),
  ('obj:bullfinch', 'object', 'снегирь', '', '', 'm', 'kb', 'world:zoology/110', 'kb', NULL),
  ('obj:tit', 'object', 'синица', '', '', 'f', 'kb', 'world:zoology/110', 'kb', NULL),
  ('obj:sturgeon', 'object', 'осётр', '', '', 'm', 'kb', 'world:zoology/110', 'kb', NULL),
  ('obj:chipmunk', 'object', 'бурундук', '', '', 'm', 'kb', 'world:zoology/110', 'kb', NULL),
  ('obj:hazel_grouse', 'object', 'рябчик', '', '', 'm', 'kb', 'world:zoology/110', 'kb', NULL),
  ('obj:black_grouse', 'object', 'тетерев', '', '', 'm', 'kb', 'world:zoology/110', 'kb', NULL),
  ('obj:roe_deer', 'object', 'косуля', '', '', 'f', 'kb', 'world:zoology/110', 'kb', NULL),
  ('obj:cedar', 'object', 'кедр', '', '', 'm', 'kb', 'world:zoology/110', 'kb', NULL),
  ('obj:larch', 'object', 'лиственница', '', '', 'f', 'kb', 'world:zoology/110', 'kb', NULL),
  ('obj:lingonberry', 'object', 'брусника', '', '', 'f', 'kb', 'world:zoology/110', 'kb', NULL),
  ('obj:cranberry', 'object', 'клюква', '', '', 'f', 'kb', 'world:zoology/110', 'kb', NULL),
  ('obj:cloudberry', 'object', 'морошка', '', '', 'f', 'kb', 'world:zoology/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:sable', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:sable', 'is_a', 'obj:predator', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:sable', 'is_a', 'obj:wild_animal', NULL, 3, 'kb', 'world:zoology/110', 'kb'),
  ('obj:sable', 'has_part', 'obj:paw', 4, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:sable', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:sable', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/110', 'kb'),
  ('obj:sable', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:sable', 'lives_in', 'obj:taiga', NULL, 1, 'kb', 'world:zoology/110', 'kb'),

  ('obj:brown_bear', 'is_a', 'obj:bear', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:brown_bear', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:brown_bear', 'has_part', 'obj:paw', 4, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:brown_bear', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:brown_bear', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/110', 'kb'),
  ('obj:brown_bear', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:brown_bear', 'can', 'act:swim', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:brown_bear', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:brown_bear', 'lives_in', 'obj:taiga', NULL, 2, 'kb', 'world:zoology/110', 'kb'),

  ('obj:amur_tiger', 'is_a', 'obj:tiger', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:amur_tiger', 'is_a', 'obj:predator', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:amur_tiger', 'is_a', 'obj:wild_animal', NULL, 3, 'kb', 'world:zoology/110', 'kb'),
  ('obj:amur_tiger', 'has_part', 'obj:paw', 4, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:amur_tiger', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:amur_tiger', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/110', 'kb'),
  ('obj:amur_tiger', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:amur_tiger', 'can', 'act:swim', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:amur_tiger', 'lives_in', 'obj:taiga', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:amur_tiger', 'lives_in', 'obj:forest', NULL, 2, 'kb', 'world:zoology/110', 'kb'),

  ('obj:snow_leopard', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:snow_leopard', 'is_a', 'obj:predator', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:snow_leopard', 'is_a', 'obj:wild_animal', NULL, 3, 'kb', 'world:zoology/110', 'kb'),
  ('obj:snow_leopard', 'has_part', 'obj:paw', 4, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:snow_leopard', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:snow_leopard', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/110', 'kb'),
  ('obj:snow_leopard', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:snow_leopard', 'lives_in', 'obj:mountain', NULL, 1, 'kb', 'world:zoology/110', 'kb'),

  ('obj:bullfinch', 'is_a', 'obj:bird', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:bullfinch', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:bullfinch', 'has_part', 'obj:wing', 2, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:bullfinch', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:bullfinch', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:bullfinch', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:bullfinch', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:zoology/110', 'kb'),

  ('obj:tit', 'is_a', 'obj:bird', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:tit', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:tit', 'has_part', 'obj:wing', 2, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:tit', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:tit', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:tit', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:tit', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:zoology/110', 'kb'),

  ('obj:sturgeon', 'is_a', 'obj:fish', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:sturgeon', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:sturgeon', 'has_part', 'obj:eye', 2, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:sturgeon', 'can', 'act:swim', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:sturgeon', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:sturgeon', 'lives_in', 'obj:river', NULL, 1, 'kb', 'world:zoology/110', 'kb'),

  ('obj:chipmunk', 'is_a', 'obj:mammal', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:chipmunk', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:chipmunk', 'has_part', 'obj:paw', 4, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:chipmunk', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:chipmunk', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/110', 'kb'),
  ('obj:chipmunk', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:chipmunk', 'lives_in', 'obj:taiga', NULL, 1, 'kb', 'world:zoology/110', 'kb'),

  ('obj:hazel_grouse', 'is_a', 'obj:bird', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:hazel_grouse', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:hazel_grouse', 'has_part', 'obj:wing', 2, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:hazel_grouse', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:hazel_grouse', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:hazel_grouse', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:hazel_grouse', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:zoology/110', 'kb'),

  ('obj:black_grouse', 'is_a', 'obj:bird', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:black_grouse', 'is_a', 'obj:wild_animal', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:black_grouse', 'has_part', 'obj:wing', 2, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:black_grouse', 'has_part', 'obj:eye', 2, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:black_grouse', 'can', 'act:fly', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:black_grouse', 'can', 'act:eat', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:black_grouse', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:zoology/110', 'kb'),

  ('obj:roe_deer', 'is_a', 'obj:deer', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:roe_deer', 'is_a', 'obj:herbivore', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:roe_deer', 'is_a', 'obj:wild_animal', NULL, 3, 'kb', 'world:zoology/110', 'kb'),
  ('obj:roe_deer', 'has_part', 'obj:leg', 4, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:roe_deer', 'has_part', 'obj:fur', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:roe_deer', 'has_part', 'obj:eye', 2, 3, 'kb', 'world:zoology/110', 'kb'),
  ('obj:roe_deer', 'can', 'act:eat', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:roe_deer', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:zoology/110', 'kb'),

  ('obj:cedar', 'is_a', 'obj:conifer', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:cedar', 'is_a', 'obj:tree', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:cedar', 'has_part', 'obj:stem', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:cedar', 'has_part', 'obj:leaf', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:cedar', 'has_part', 'obj:seed', NULL, 3, 'kb', 'world:zoology/110', 'kb'),
  ('obj:cedar', 'has_part', 'obj:root', NULL, 4, 'kb', 'world:zoology/110', 'kb'),

  ('obj:larch', 'is_a', 'obj:conifer', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:larch', 'is_a', 'obj:tree', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:larch', 'has_part', 'obj:stem', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:larch', 'has_part', 'obj:leaf', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:larch', 'has_part', 'obj:root', NULL, 3, 'kb', 'world:zoology/110', 'kb'),

  ('obj:lingonberry', 'is_a', 'obj:shrub', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:lingonberry', 'has_part', 'obj:leaf', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:lingonberry', 'has_part', 'obj:berry', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:lingonberry', 'has_part', 'obj:root', NULL, 3, 'kb', 'world:zoology/110', 'kb'),

  ('obj:cranberry', 'is_a', 'obj:shrub', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:cranberry', 'has_part', 'obj:leaf', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:cranberry', 'has_part', 'obj:berry', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:cranberry', 'has_part', 'obj:root', NULL, 3, 'kb', 'world:zoology/110', 'kb'),

  ('obj:cloudberry', 'is_a', 'obj:flowering_plant', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:cloudberry', 'has_part', 'obj:leaf', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:cloudberry', 'has_part', 'obj:berry', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:cloudberry', 'has_part', 'obj:root', NULL, 3, 'kb', 'world:zoology/110', 'kb'),

  ('obj:moose', 'lives_in', 'obj:taiga', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:lynx', 'lives_in', 'obj:taiga', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:capercaillie', 'lives_in', 'obj:taiga', NULL, 2, 'kb', 'world:zoology/110', 'kb'),
  ('obj:polar_bear', 'lives_in', 'obj:tundra', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:pike', 'lives_in', 'obj:river', NULL, 1, 'kb', 'world:zoology/110', 'kb'),
  ('obj:pike', 'lives_in', 'obj:lake', NULL, 2, 'kb', 'world:zoology/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:sable', 1, 'essential', 'is_a', 'obj:mammal', 'соболь — хищное млекопитающее семейства куньих с пушистым мехом и длинным хвостом, которое живёт в тайге', 'world:zoology/110 — Большая российская энциклопедия, статья «Соболь»'),
  ('obj:sable', 2, 'fact', 'fact', '', 'Соболь — один из самых ценных пушных зверей России.', 'world:zoology/110 — Большая российская энциклопедия, статья «Соболь»'),
  ('obj:sable', 3, 'fact', 'fact', '', 'Соболь питается мелкими грызунами, птицами, ягодами и кедровыми орехами.', 'world:zoology/110 — учебник биологии, раздел о млекопитающих'),

  ('obj:brown_bear', 1, 'essential', 'is_a', 'obj:bear', 'бурый медведь — крупное всеядное млекопитающее семейства медвежьих с густой бурой шерстью', 'world:zoology/110 — Большая российская энциклопедия, статья «Бурый медведь»'),
  ('obj:brown_bear', 2, 'fact', 'fact', '', 'Бурый медведь живёт в лесах Евразии и Северной Америки.', 'world:zoology/110 — Большая российская энциклопедия, статья «Бурый медведь»'),
  ('obj:brown_bear', 3, 'fact', 'fact', '', 'На зиму бурый медведь устраивает берлогу и впадает в спячку.', 'world:zoology/110 — учебник биологии, раздел о млекопитающих'),

  ('obj:amur_tiger', 1, 'essential', 'is_a', 'obj:tiger', 'амурский тигр — подвид тигра, который живёт на Дальнем Востоке России, преимущественно в Уссурийской тайге', 'world:zoology/110 — Большая российская энциклопедия, статья «Тигр»'),
  ('obj:amur_tiger', 2, 'fact', 'fact', '', 'Амурский тигр — один из самых крупных подвидов тигра.', 'world:zoology/110 — Большая российская энциклопедия, статья «Тигр»'),
  ('obj:amur_tiger', 3, 'fact', 'fact', '', 'Амурский тигр охотится на кабана, изюбра и других копытных.', 'world:zoology/110 — учебник биологии, раздел о млекопитающих'),

  ('obj:snow_leopard', 1, 'essential', 'is_a', 'obj:mammal', 'снежный барс — хищное млекопитающее семейства кошачьих с дымчатым мехом и длинным хвостом, которое живёт в горах Центральной Азии, включая Алтай и Саяны', 'world:zoology/110 — Большая российская энциклопедия, статья «Ирбис»'),
  ('obj:snow_leopard', 2, 'fact', 'fact', '', 'Снежного барса также называют ирбисом.', 'world:zoology/110 — Большая российская энциклопедия, статья «Ирбис»'),
  ('obj:snow_leopard', 3, 'fact', 'fact', '', 'Снежный барс охотится на горных козлов, баранов и мелких животных.', 'world:zoology/110 — учебник биологии, раздел о млекопитающих'),

  ('obj:bullfinch', 1, 'essential', 'is_a', 'obj:bird', 'снегирь — небольшая птица семейства вьюрковых с ярко-красной грудью у самца', 'world:zoology/110 — Большая российская энциклопедия, статья «Снегирь»'),
  ('obj:bullfinch', 2, 'fact', 'fact', '', 'Снегири питаются семенами, почками и ягодами.', 'world:zoology/110 — учебник биологии, раздел о птицах'),
  ('obj:bullfinch', 3, 'fact', 'fact', '', 'Зимой снегирей часто видят в городах и парках.', 'world:zoology/110 — Большая российская энциклопедия, статья «Снегирь»'),

  ('obj:tit', 1, 'essential', 'is_a', 'obj:bird', 'синица — небольшая птица с жёлтой грудью и синевато-серой спиной, которая живёт в лесах и парках', 'world:zoology/110 — Большая российская энциклопедия, статья «Синица»'),
  ('obj:tit', 2, 'fact', 'fact', '', 'Большая синица остаётся зимовать и часто прилетает к кормушкам.', 'world:zoology/110 — учебник биологии, раздел о птицах'),
  ('obj:tit', 3, 'fact', 'fact', '', 'Синицы питаются насекомыми и их личинками, а зимой — семенами.', 'world:zoology/110 — Большая российская энциклопедия, статья «Синица»'),

  ('obj:sturgeon', 1, 'essential', 'is_a', 'obj:fish', 'осётр — рыба семейства осетровых с удлинённым телом и костяными жучками вместо чешуи', 'world:zoology/110 — Большая российская энциклопедия, статья «Осетровые»'),
  ('obj:sturgeon', 2, 'fact', 'fact', '', 'Многие осетры живут в морях, а на нерест поднимаются в реки.', 'world:zoology/110 — Большая российская энциклопедия, статья «Осетровые»'),
  ('obj:sturgeon', 3, 'fact', 'fact', '', 'Из икры осетра получают чёрную икру.', 'world:zoology/110 — учебник биологии, раздел о рыбах'),

  ('obj:chipmunk', 1, 'essential', 'is_a', 'obj:mammal', 'бурундук — небольшой грызун семейства беличьих с тёмными полосами на спине', 'world:zoology/110 — Большая российская энциклопедия, статья «Бурундук»'),
  ('obj:chipmunk', 2, 'fact', 'fact', '', 'Бурундук живёт в тайге Сибири и на Дальнем Востоке.', 'world:zoology/110 — Большая российская энциклопедия, статья «Бурундук»'),
  ('obj:chipmunk', 3, 'fact', 'fact', '', 'Бурундук делает запасы кедровых орехов и семян на зиму.', 'world:zoology/110 — учебник биологии, раздел о млекопитающих'),

  ('obj:hazel_grouse', 1, 'essential', 'is_a', 'obj:bird', 'рябчик — птица семейства тетеревиных с пёстрым оперением, которая живёт в хвойных и смешанных лесах', 'world:zoology/110 — Большая российская энциклопедия, статья «Рябчик»'),
  ('obj:hazel_grouse', 2, 'fact', 'fact', '', 'Рябчик питается почками, ягодами и семенами.', 'world:zoology/110 — учебник биологии, раздел о птицах'),
  ('obj:hazel_grouse', 3, 'fact', 'fact', '', 'Рябчик — обычная птица таёжных лесов.', 'world:zoology/110 — Большая российская энциклопедия, статья «Рябчик»'),

  ('obj:black_grouse', 1, 'essential', 'is_a', 'obj:bird', 'тетерев — птица семейства тетеревиных с чёрным оперением у самцов и пёстрым у самок', 'world:zoology/110 — Большая российская энциклопедия, статья «Тетерев»'),
  ('obj:black_grouse', 2, 'fact', 'fact', '', 'Тетерев живёт в лесах и лесостепях, а зимой питается берёзовыми почками и серёжками.', 'world:zoology/110 — Большая российская энциклопедия, статья «Тетерев»'),
  ('obj:black_grouse', 3, 'fact', 'fact', '', 'Весной самцы тетерева токуют на открытых местах.', 'world:zoology/110 — учебник биологии, раздел о птицах'),

  ('obj:roe_deer', 1, 'essential', 'is_a', 'obj:deer', 'косуля — небольшой олень с ветвистыми рогами у самцов, который живёт в лесах и лесостепях', 'world:zoology/110 — Большая российская энциклопедия, статья «Косуля»'),
  ('obj:roe_deer', 2, 'fact', 'fact', '', 'Косуля питается травой, побегами и листьями кустарников.', 'world:zoology/110 — учебник биологии, раздел о млекопитающих'),
  ('obj:roe_deer', 3, 'fact', 'fact', '', 'Косуля — один из самых мелких оленей Евразии.', 'world:zoology/110 — Большая российская энциклопедия, статья «Косуля»'),

  ('obj:cedar', 1, 'essential', 'is_a', 'obj:conifer', 'кедр — хвойное дерево с прочной древесиной; в лесах России кедром называют сосну кедровую сибирскую', 'world:zoology/110 — Большая российская энциклопедия, статья «Кедр»'),
  ('obj:cedar', 2, 'fact', 'fact', '', 'Сибирский кедр — это сосна кедровая сибирская, а её семена называют кедровыми орешками.', 'world:zoology/110 — Большая российская энциклопедия, статья «Сосна кедровая»'),
  ('obj:cedar', 3, 'fact', 'fact', '', 'Кедровые орешки служат кормом для белок, бурундуков и птиц.', 'world:zoology/110 — учебник биологии, раздел о растениях'),

  ('obj:larch', 1, 'essential', 'is_a', 'obj:conifer', 'лиственница — хвойное дерево с мягкой хвоей, которая опадает на зиму', 'world:zoology/110 — Большая российская энциклопедия, статья «Лиственница»'),
  ('obj:larch', 2, 'fact', 'fact', '', 'Лиственница сбрасывает хвою на зиму, а весной у неё вырастает новая.', 'world:zoology/110 — Большая российская энциклопедия, статья «Лиственница»'),
  ('obj:larch', 3, 'fact', 'fact', '', 'Древесина лиственницы прочна и используется в строительстве.', 'world:zoology/110 — учебник биологии, раздел о растениях'),

  ('obj:lingonberry', 1, 'essential', 'is_a', 'obj:shrub', 'брусника — небольшой вечнозелёный кустарник с красными съедобными ягодами', 'world:zoology/110 — Большая российская энциклопедия, статья «Брусника»'),
  ('obj:lingonberry', 2, 'fact', 'fact', '', 'Брусника растёт в хвойных лесах, на болотах и в тундре.', 'world:zoology/110 — Большая российская энциклопедия, статья «Брусника»'),
  ('obj:lingonberry', 3, 'fact', 'fact', '', 'Ягоды брусники используют в пищу свежими, мочёными и в виде варенья.', 'world:zoology/110 — учебник биологии, раздел о растениях'),

  ('obj:cranberry', 1, 'essential', 'is_a', 'obj:shrub', 'клюква — стелющийся кустарник с красными кислыми ягодами, который растёт на болотах', 'world:zoology/110 — Большая российская энциклопедия, статья «Клюква»'),
  ('obj:cranberry', 2, 'fact', 'fact', '', 'Клюква растёт на сфагновых болотах в северных районах.', 'world:zoology/110 — Большая российская энциклопедия, статья «Клюква»'),
  ('obj:cranberry', 3, 'fact', 'fact', '', 'Ягоды клюквы хорошо сохраняются благодаря кислоте и используются в пищу и для напитков.', 'world:zoology/110 — учебник биологии, раздел о растениях'),

  ('obj:cloudberry', 1, 'essential', 'is_a', 'obj:flowering_plant', 'морошка — травянистое растение с жёлто-оранжевыми ягодами, которое растёт на болотах и в тундре', 'world:zoology/110 — Большая российская энциклопедия, статья «Морошка»'),
  ('obj:cloudberry', 2, 'fact', 'fact', '', 'Морошка созревает в северное лето и встречается в тундре и тайге.', 'world:zoology/110 — Большая российская энциклопедия, статья «Морошка»'),
  ('obj:cloudberry', 3, 'fact', 'fact', '', 'Ягоды морошки едят свежими и заготавливают на зиму.', 'world:zoology/110 — учебник биологии, раздел о растениях');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.zoology', 'obj:sable', 'world:zoology/110'),
  ('dom:science.biology.zoology', 'obj:brown_bear', 'world:zoology/110'),
  ('dom:science.biology.zoology', 'obj:amur_tiger', 'world:zoology/110'),
  ('dom:science.biology.zoology', 'obj:snow_leopard', 'world:zoology/110'),
  ('dom:science.biology.zoology', 'obj:bullfinch', 'world:zoology/110'),
  ('dom:science.biology.zoology', 'obj:tit', 'world:zoology/110'),
  ('dom:science.biology.zoology', 'obj:sturgeon', 'world:zoology/110'),
  ('dom:science.biology.zoology', 'obj:chipmunk', 'world:zoology/110'),
  ('dom:science.biology.zoology', 'obj:hazel_grouse', 'world:zoology/110'),
  ('dom:science.biology.zoology', 'obj:black_grouse', 'world:zoology/110'),
  ('dom:science.biology.zoology', 'obj:roe_deer', 'world:zoology/110'),
  ('dom:science.biology.zoology', 'obj:cedar', 'world:zoology/110'),
  ('dom:science.biology.zoology', 'obj:larch', 'world:zoology/110'),
  ('dom:science.biology.zoology', 'obj:lingonberry', 'world:zoology/110'),
  ('dom:science.biology.zoology', 'obj:cranberry', 'world:zoology/110'),
  ('dom:science.biology.zoology', 'obj:cloudberry', 'world:zoology/110'),
  ('dom:science.biology.botany', 'obj:cedar', 'world:zoology/110'),
  ('dom:science.biology.botany', 'obj:larch', 'world:zoology/110'),
  ('dom:science.biology.botany', 'obj:lingonberry', 'world:zoology/110'),
  ('dom:science.biology.botany', 'obj:cranberry', 'world:zoology/110'),
  ('dom:science.biology.botany', 'obj:cloudberry', 'world:zoology/110');
