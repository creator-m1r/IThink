-- История: понятия древних цивилизаций, их письменности, сооружений и идей.
-- Метка строк — source = 'world:history/60'. Источники: Большая российская энциклопедия,
-- Encyclopaedia Britannica и учебник истории для основной школы.

DELETE FROM rita_concept WHERE source = 'world:history/60';
DELETE FROM rita_relation WHERE source = 'world:history/60';
DELETE FROM rita_essence WHERE source = 'world:history/60';
DELETE FROM rita_domain_member WHERE source = 'world:history/60';
DELETE FROM rita_event WHERE source = 'world:history/60';
DELETE FROM rita_causal WHERE source = 'world:history/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:civilization', 'object', 'цивилизация', '', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:mesopotamia', 'object', 'область', '', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:ancient_egypt', 'object', 'цивилизация', '', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:ancient_greece', 'object', 'цивилизация', '', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:ancient_rome', 'object', 'цивилизация', '', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:ancient_china', 'object', 'цивилизация', '', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:ancient_india', 'object', 'цивилизация', '', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:sumer', 'object', 'цивилизация', '', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:akkadian_empire', 'object', 'держава', 'аккадский', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:babylonia', 'object', 'область', '', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:phoenicia', 'object', 'область', '', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:ancient_persia', 'object', 'цивилизация', '', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:minoan_civilization', 'object', 'цивилизация', 'минойский', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:mycenaean_civilization', 'object', 'цивилизация', 'микенский', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:maya_civilization', 'object', 'цивилизация', 'майя', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:inca_civilization', 'object', 'цивилизация', 'инкский', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:aztec_civilization', 'object', 'цивилизация', 'ацтекский', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:aqueduct', 'object', 'акведук', '', '', 'm', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:colosseum', 'object', 'амфитеатр', '', '', 'm', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:great_wall', 'object', 'стена', 'великий китайский', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:papyrus', 'object', 'папирус', '', '', 'm', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:parchment', 'object', 'пергамент', '', '', 'm', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:paper', 'object', 'бумага', '', '', 'f', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:compass', 'object', 'компас', '', '', 'm', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:gunpowder', 'object', 'порох', '', '', 'm', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:olympic_games', 'object', 'соревнование', '', '', 'n', 'kb', 'world:history/60', 'kb', NULL),
  ('obj:democracy', 'object', 'демократия', '', '', 'f', 'kb', 'world:history/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:civilization', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:mesopotamia', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:ancient_egypt', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:ancient_greece', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:ancient_rome', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:ancient_china', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:ancient_india', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:sumer', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:akkadian_empire', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:babylonia', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:phoenicia', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:ancient_persia', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:minoan_civilization', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:mycenaean_civilization', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:maya_civilization', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:inca_civilization', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:aztec_civilization', 'is_a', 'obj:civilization', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:aqueduct', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:colosseum', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:great_wall', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:papyrus', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:parchment', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:paper', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:compass', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:gunpowder', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:olympic_games', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:democracy', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:history/60', 'kb'),
  ('obj:olympic_games', 'part_of', 'obj:ancient_greece', NULL, 1, 'kb', 'world:history/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:civilization', 1, 'essential', 'is_a', 'obj:group_people', 'цивилизация — крупное общество с устойчивыми формами хозяйства, социальной организации, культуры и передачи знаний', 'world:history/60 — Большая российская энциклопедия, статья «Цивилизация»'),
  ('obj:mesopotamia', 1, 'essential', 'is_a', 'obj:civilization', 'область — Месопотамия между реками Тигр и Евфрат, где возникли ранние города и государства', 'world:history/60 — Encyclopaedia Britannica, статья «Mesopotamia»'),
  ('obj:ancient_egypt', 1, 'essential', 'is_a', 'obj:civilization', 'цивилизация — Древний Египет в долине Нила, существовавший в северо-восточной Африке в древности', 'world:history/60 — Encyclopaedia Britannica, статья «ancient Egypt»'),
  ('obj:ancient_greece', 1, 'essential', 'is_a', 'obj:civilization', 'цивилизация — Древняя Греция, совокупность греческих общин и государств древнего мира в Эгейском регионе и за его пределами', 'world:history/60 — Encyclopaedia Britannica, статья «ancient Greek civilization»'),
  ('obj:ancient_rome', 1, 'essential', 'is_a', 'obj:civilization', 'цивилизация — Древний Рим, сложившийся в Италии и распространившийся по значительной части Средиземноморья', 'world:history/60 — Encyclopaedia Britannica, статья «ancient Rome»'),
  ('obj:ancient_china', 1, 'essential', 'is_a', 'obj:civilization', 'цивилизация — Древний Китай, развивавшийся в бассейнах Хуанхэ и Янцзы и других районах Восточной Азии', 'world:history/60 — Encyclopaedia Britannica, статья «China»'),
  ('obj:ancient_india', 1, 'essential', 'is_a', 'obj:civilization', 'цивилизация — Древняя Индия, совокупность древних обществ и государств Индийского субконтинента', 'world:history/60 — Encyclopaedia Britannica, статья «India»'),
  ('obj:sumer', 1, 'essential', 'is_a', 'obj:civilization', 'цивилизация — Шумер в южной Месопотамии, известный ранними городами, клинописью и храмовыми комплексами', 'world:history/60 — Encyclopaedia Britannica, статья «Sumer»'),
  ('obj:akkadian_empire', 1, 'essential', 'is_a', 'obj:civilization', 'Аккадская держава — государство Месопотамии, существовавшее в конце третьего тысячелетия до н. э.', 'world:history/60 — Encyclopaedia Britannica, статья «Akkad»'),
  ('obj:babylonia', 1, 'essential', 'is_a', 'obj:civilization', 'область — Вавилония и государство в центральной и южной Месопотамии', 'world:history/60 — Encyclopaedia Britannica, статья «Babylonia»'),
  ('obj:phoenicia', 1, 'essential', 'is_a', 'obj:civilization', 'область — Финикия и совокупность городов восточного побережья Средиземного моря, известная морской торговлей', 'world:history/60 — Encyclopaedia Britannica, статья «Phoenicia»'),
  ('obj:ancient_persia', 1, 'essential', 'is_a', 'obj:civilization', 'цивилизация — Древняя Персия и государства иранского мира, включая державу Ахеменидов', 'world:history/60 — Encyclopaedia Britannica, статья «Persia»'),
  ('obj:minoan_civilization', 1, 'essential', 'is_a', 'obj:civilization', 'Минойская цивилизация — цивилизация бронзового века на острове Крит и соседних островах Эгейского моря', 'world:history/60 — Encyclopaedia Britannica, статья «Minoan civilization»'),
  ('obj:mycenaean_civilization', 1, 'essential', 'is_a', 'obj:civilization', 'Микенская цивилизация — цивилизация позднего бронзового века на материковой части Греции', 'world:history/60 — Encyclopaedia Britannica, статья «Mycenaean civilization»'),
  ('obj:maya_civilization', 1, 'essential', 'is_a', 'obj:civilization', 'майя цивилизация — цивилизация Мезоамерики, создавшая города, письменность и календарные системы', 'world:history/60 — Encyclopaedia Britannica, статья «Maya»'),
  ('obj:inca_civilization', 1, 'essential', 'is_a', 'obj:civilization', 'инкская цивилизация — государственная цивилизация Анд, существовавшая в западной части Южной Америки до испанского завоевания', 'world:history/60 — Encyclopaedia Britannica, статья «Inca»'),
  ('obj:aztec_civilization', 1, 'essential', 'is_a', 'obj:civilization', 'ацтекская цивилизация — цивилизация Центральной Мексики, центром которой был город Теночтитлан', 'world:history/60 — Encyclopaedia Britannica, статья «Aztec»'),
  ('obj:aqueduct', 1, 'essential', 'is_a', 'obj:artifact', 'акведук — сооружение для подачи воды по каналу или трубопроводу к месту её использования', 'world:history/60 — Большая российская энциклопедия, статья «Акведук»'),
  ('obj:colosseum', 1, 'essential', 'is_a', 'obj:artifact', 'амфитеатр — Колизей в Риме, построенный в первом веке н. э. при императорах династии Флавиев', 'world:history/60 — Encyclopaedia Britannica, статья «Colosseum»'),
  ('obj:great_wall', 1, 'essential', 'is_a', 'obj:artifact', 'Великая Китайская стена — система оборонительных сооружений на севере Китая, создававшаяся и перестраивавшаяся в разные эпохи', 'world:history/60 — Encyclopaedia Britannica, статья «Great Wall of China»'),
  ('obj:papyrus', 1, 'essential', 'is_a', 'obj:material', 'папирус — материал для письма, изготовлявшийся в древности из стеблей одноимённого растения', 'world:history/60 — Большая российская энциклопедия, статья «Папирус»'),
  ('obj:parchment', 1, 'essential', 'is_a', 'obj:material', 'пергамент — материал для письма, изготовленный из специально обработанной кожи животных', 'world:history/60 — Большая российская энциклопедия, статья «Пергамент»'),
  ('obj:paper', 1, 'essential', 'is_a', 'obj:material', 'бумага — тонкий листовой материал из волокон, соединённых преимущественно в виде полотна', 'world:history/60 — Большая российская энциклопедия, статья «Бумага»'),
  ('obj:compass', 1, 'essential', 'is_a', 'obj:device', 'компас — прибор для определения направления по магнитному или иному ориентиру', 'world:history/60 — Большая российская энциклопедия, статья «Компас»'),
  ('obj:gunpowder', 1, 'essential', 'is_a', 'obj:material', 'порох — смесь веществ, способная быстро сгорать с образованием большого количества газов и применявшаяся в огнестрельном оружии', 'world:history/60 — Большая российская энциклопедия, статья «Порох»'),
  ('obj:olympic_games', 1, 'essential', 'is_a', 'obj:activity', 'соревнование — Олимпийские игры, международные спортивные соревнования, исторически восходящие к играм в Древней Греции', 'world:history/60 — Encyclopaedia Britannica, статья «Olympic Games»'),
  ('obj:democracy', 1, 'essential', 'is_a', 'obj:order', 'демократия — форма политической организации, при которой народ участвует в осуществлении власти непосредственно или через представителей', 'world:history/60 — Большая российская энциклопедия, статья «Демократия»');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:mesopotamia', 2, 'fact', 'fact', '', 'В Месопотамии сформировались одни из древнейших городских обществ и систем письма.', 'world:history/60 — Encyclopaedia Britannica, статья «Mesopotamia»'),
  ('obj:ancient_egypt', 2, 'fact', 'fact', '', 'В Древнем Египте создавались монументальные каменные сооружения и использовалась иероглифическая письменность.', 'world:history/60 — Encyclopaedia Britannica, статья «ancient Egypt»'),
  ('obj:ancient_greece', 2, 'fact', 'fact', '', 'В Древней Греции развивались полисная организация, философия, театр и формы народного управления.', 'world:history/60 — Encyclopaedia Britannica, статьи «ancient Greek civilization» и «democracy»'),
  ('obj:ancient_rome', 2, 'fact', 'fact', '', 'Римляне строили дороги, мосты, акведуки и крупные общественные здания.', 'world:history/60 — Encyclopaedia Britannica, статья «ancient Rome»'),
  ('obj:ancient_china', 2, 'fact', 'fact', '', 'В Китае в древности применялись шёлк, бумага и ранние формы магнитного компаса.', 'world:history/60 — Encyclopaedia Britannica, статьи «China» и «compass»'),
  ('obj:ancient_india', 2, 'fact', 'fact', '', 'В древних обществах Индийского субконтинента развивались города, торговля, письменные традиции и математика.', 'world:history/60 — Encyclopaedia Britannica, статья «India»'),
  ('obj:papyrus', 2, 'fact', 'fact', '', 'Папирус широко использовали в Древнем Египте для записи текстов.', 'world:history/60 — Encyclopaedia Britannica, статья «papyrus»'),
  ('obj:paper', 2, 'fact', 'fact', '', 'Традицию изготовления бумаги связывают с Китаем эпохи Хань.', 'world:history/60 — Encyclopaedia Britannica, статья «paper»'),
  ('obj:olympic_games', 2, 'fact', 'fact', '', 'Первые известные Олимпийские игры древности состоялись в Олимпии в 776 году до н. э. по традиционной хронологии.', 'world:history/60 — Encyclopaedia Britannica, статья «Olympic Games»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.history', 'obj:civilization', 'world:history/60'),
  ('dom:science.history', 'obj:mesopotamia', 'world:history/60'),
  ('dom:science.history', 'obj:ancient_egypt', 'world:history/60'),
  ('dom:science.history', 'obj:ancient_greece', 'world:history/60'),
  ('dom:science.history', 'obj:ancient_rome', 'world:history/60'),
  ('dom:science.history', 'obj:ancient_china', 'world:history/60'),
  ('dom:science.history', 'obj:ancient_india', 'world:history/60'),
  ('dom:science.history', 'obj:sumer', 'world:history/60'),
  ('dom:science.history', 'obj:akkadian_empire', 'world:history/60'),
  ('dom:science.history', 'obj:babylonia', 'world:history/60'),
  ('dom:science.history', 'obj:phoenicia', 'world:history/60'),
  ('dom:science.history', 'obj:ancient_persia', 'world:history/60'),
  ('dom:science.history', 'obj:minoan_civilization', 'world:history/60'),
  ('dom:science.history', 'obj:mycenaean_civilization', 'world:history/60'),
  ('dom:science.history', 'obj:maya_civilization', 'world:history/60'),
  ('dom:science.history', 'obj:inca_civilization', 'world:history/60'),
  ('dom:science.history', 'obj:aztec_civilization', 'world:history/60'),
  ('dom:science.history', 'obj:aqueduct', 'world:history/60'),
  ('dom:science.history', 'obj:colosseum', 'world:history/60'),
  ('dom:science.history', 'obj:great_wall', 'world:history/60'),
  ('dom:science.history', 'obj:papyrus', 'world:history/60'),
  ('dom:science.history', 'obj:parchment', 'world:history/60'),
  ('dom:science.history', 'obj:paper', 'world:history/60'),
  ('dom:science.history', 'obj:compass', 'world:history/60'),
  ('dom:science.history', 'obj:gunpowder', 'world:history/60'),
  ('dom:science.history', 'obj:olympic_games', 'world:history/60'),
  ('dom:science.history', 'obj:democracy', 'world:history/60'),
  ('dom:science.history', 'obj:pyramid', 'world:history/60'),
  ('dom:science.history', 'obj:philosophy', 'world:history/60');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:paper_ignites_ancient', 'obj:paper', 'sg', 'загораться', '', 0, NULL, 'world:history/60');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:lens_focuses_light', 'ev:paper_ignites_ancient', 1, 'world:history/60');
