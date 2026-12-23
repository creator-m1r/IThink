-- История: базовые понятия исторической науки и типы исторических процессов.
-- Метка строк — source = 'world:history/110'. Источники — Большая российская энциклопедия
-- и Encyclopaedia Britannica, статьи по соответствующим понятиям.

DELETE FROM rita_concept WHERE source = 'world:history/110';
DELETE FROM rita_relation WHERE source = 'world:history/110';
DELETE FROM rita_essence WHERE source = 'world:history/110';
DELETE FROM rita_domain_member WHERE source = 'world:history/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:historical_event', 'object', 'событие', 'исторический', '', 'n', 'kb', 'world:history/110', 'kb', NULL),
  ('obj:historical_process', 'object', 'процесс', 'исторический', '', 'm', 'kb', 'world:history/110', 'kb', NULL),
  ('obj:chronology', 'object', 'хронология', '', '', 'f', 'kb', 'world:history/110', 'kb', NULL),
  ('obj:periodization', 'object', 'периодизация', '', '', 'f', 'kb', 'world:history/110', 'kb', NULL),
  ('obj:historian', 'object', 'историк', '', '', 'm', 'kb', 'world:history/110', 'kb', NULL),
  ('obj:historical_source', 'object', 'источник', 'исторический', '', 'm', 'kb', 'world:history/110', 'kb', NULL),
  ('obj:historical_document', 'object', 'документ', 'исторический', '', 'm', 'kb', 'world:history/110', 'kb', NULL),
  ('obj:archive', 'object', 'архив', '', '', 'm', 'kb', 'world:history/110', 'kb', NULL),
  ('obj:archaeological_site', 'object', 'место', 'археологический', '', 'n', 'kb', 'world:history/110', 'kb', NULL),
  ('obj:historical_revolution', 'object', 'революция', 'исторический', '', 'f', 'kb', 'world:history/110', 'kb', NULL),
  ('obj:historical_war', 'object', 'война', 'исторический', '', 'f', 'kb', 'world:history/110', 'kb', NULL),
  ('obj:historical_migration', 'object', 'переселение', 'исторический', '', 'n', 'kb', 'world:history/110', 'kb', NULL),
  ('obj:historical_empire', 'object', 'империя', 'исторический', '', 'f', 'kb', 'world:history/110', 'kb', NULL),
  ('obj:historical_kingdom', 'object', 'царство', 'исторический', '', 'n', 'kb', 'world:history/110', 'kb', NULL),
  ('obj:historical_culture', 'object', 'культура', 'исторический', '', 'f', 'kb', 'world:history/110', 'kb', NULL),
  ('obj:historical_trade_route', 'object', 'путь', 'торговый исторический', '', 'm', 'kb', 'world:history/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:historical_event', 'is_a', 'obj:history', NULL, 1, 'kb', 'world:history/110', 'kb'),
  ('obj:historical_process', 'is_a', 'obj:history', NULL, 1, 'kb', 'world:history/110', 'kb'),
  ('obj:chronology', 'is_a', 'obj:history', NULL, 1, 'kb', 'world:history/110', 'kb'),
  ('obj:periodization', 'is_a', 'obj:history', NULL, 1, 'kb', 'world:history/110', 'kb'),
  ('obj:historian', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:history/110', 'kb'),
  ('obj:historical_source', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:history/110', 'kb'),
  ('obj:historical_document', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:history/110', 'kb'),
  ('obj:archive', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:history/110', 'kb'),
  ('obj:archaeological_site', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:history/110', 'kb'),
  ('obj:historical_revolution', 'is_a', 'obj:historical_event', NULL, 1, 'kb', 'world:history/110', 'kb'),
  ('obj:historical_war', 'is_a', 'obj:historical_event', NULL, 1, 'kb', 'world:history/110', 'kb'),
  ('obj:historical_migration', 'is_a', 'obj:historical_process', NULL, 1, 'kb', 'world:history/110', 'kb'),
  ('obj:historical_empire', 'is_a', 'obj:state', NULL, 1, 'kb', 'world:history/110', 'kb'),
  ('obj:historical_kingdom', 'is_a', 'obj:state', NULL, 1, 'kb', 'world:history/110', 'kb'),
  ('obj:historical_culture', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:history/110', 'kb'),
  ('obj:historical_trade_route', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:history/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:historical_event', 1, 'essential', 'is_a', 'obj:history', 'историческое событие — значимое происшествие в жизни людей, ограниченное временем и местом', 'world:history/110 — Большая российская энциклопедия, статья «Историческое событие»'),
  ('obj:historical_process', 1, 'essential', 'is_a', 'obj:history', 'исторический процесс — длительное изменение общества, состоящее из связанных событий и действий людей', 'world:history/110 — Большая российская энциклопедия, статья «Исторический процесс»'),
  ('obj:chronology', 1, 'essential', 'is_a', 'obj:history', 'хронология — порядок событий во времени и способ устанавливать их даты и последовательность', 'world:history/110 — Большая российская энциклопедия, статья «Хронология»'),
  ('obj:periodization', 1, 'essential', 'is_a', 'obj:history', 'периодизация — разделение истории на периоды по общим признакам и рубежам', 'world:history/110 — Большая российская энциклопедия, статья «Периодизация»'),
  ('obj:historian', 1, 'essential', 'is_a', 'obj:human', 'историк — человек, который изучает прошлое общества по историческим источникам', 'world:history/110 — Большая российская энциклопедия, статья «Историк»'),
  ('obj:historical_source', 1, 'essential', 'is_a', 'obj:artifact', 'исторический источник — всё, что сохранило сведения о прошлом и может быть изучено историком', 'world:history/110 — Большая российская энциклопедия, статья «Исторический источник»'),
  ('obj:historical_document', 1, 'essential', 'is_a', 'obj:artifact', 'исторический документ — созданная людьми запись, содержащая сведения о времени и обществе', 'world:history/110 — Большая российская энциклопедия, статья «Документ»'),
  ('obj:archive', 1, 'essential', 'is_a', 'obj:place', 'архив — учреждение или собрание, где хранят и описывают документы', 'world:history/110 — Большая российская энциклопедия, статья «Архив»'),
  ('obj:archaeological_site', 1, 'essential', 'is_a', 'obj:place', 'археологическое место — участок, где сохранились следы деятельности людей прошлого', 'world:history/110 — Encyclopaedia Britannica, статья «archaeological site»'),
  ('obj:historical_revolution', 1, 'essential', 'is_a', 'obj:historical_event', 'историческая революция — глубокое и быстрое изменение общественного строя и отношений', 'world:history/110 — Большая российская энциклопедия, статья «Революция»'),
  ('obj:historical_war', 1, 'essential', 'is_a', 'obj:historical_event', 'историческая война — вооружённое противоборство государств или других организованных групп', 'world:history/110 — Большая российская энциклопедия, статья «Война»'),
  ('obj:historical_migration', 1, 'essential', 'is_a', 'obj:historical_process', 'историческое переселение — перемещение групп людей из одного места в другое в прошлом', 'world:history/110 — Большая российская энциклопедия, статья «Миграция»'),
  ('obj:historical_empire', 1, 'essential', 'is_a', 'obj:state', 'историческая империя — государство, объединяющее разные территории и народы под одной верховной властью', 'world:history/110 — Encyclopaedia Britannica, статья «empire»'),
  ('obj:historical_kingdom', 1, 'essential', 'is_a', 'obj:state', 'историческое царство — государство, которым правит царь или король', 'world:history/110 — Большая российская энциклопедия, статья «Царство»'),
  ('obj:historical_culture', 1, 'essential', 'is_a', 'obj:group_people', 'историческая культура — созданный обществом прошлого комплекс знаний, норм, верований и способов деятельности', 'world:history/110 — Большая российская энциклопедия, статья «Культура»'),
  ('obj:historical_trade_route', 1, 'essential', 'is_a', 'obj:place', 'торговый исторический путь — маршрут, по которому в прошлом перевозили товары между местами обмена', 'world:history/110 — Encyclopaedia Britannica, статья «Silk Road»'),
  ('obj:historical_event', 2, 'fact', 'fact', '', 'Историческое событие имеет участников, место и время, но его значение оценивают по источникам.', 'world:history/110 — учебник истории, 5 класс'),
  ('obj:historical_process', 2, 'fact', 'fact', '', 'Исторические процессы могут продолжаться десятилетиями или столетиями.', 'world:history/110 — учебник истории, 5 класс'),
  ('obj:chronology', 2, 'fact', 'fact', '', 'Хронология использует календари и системы счёта лет.', 'world:history/110 — Большая российская энциклопедия, статья «Хронология»'),
  ('obj:periodization', 2, 'fact', 'fact', '', 'Границы исторических периодов зависят от выбранного признака и региона.', 'world:history/110 — учебник истории, 5 класс'),
  ('obj:historian', 2, 'fact', 'fact', '', 'Историк сопоставляет разные источники и отделяет подтверждённые сведения от предположений.', 'world:history/110 — учебник истории, 5 класс'),
  ('obj:historical_source', 2, 'fact', 'fact', '', 'К историческим источникам относят письменные, вещественные, устные и изобразительные свидетельства.', 'world:history/110 — Большая российская энциклопедия, статья «Исторический источник»'),
  ('obj:historical_document', 2, 'fact', 'fact', '', 'Исторические документы могут быть официальными, личными или хозяйственными записями.', 'world:history/110 — учебник истории, 5 класс'),
  ('obj:archive', 2, 'fact', 'fact', '', 'Архивы сохраняют документы для исследовательской и общественной работы.', 'world:history/110 — Большая российская энциклопедия, статья «Архив»'),
  ('obj:archaeological_site', 2, 'fact', 'fact', '', 'Археологические места изучают по слоям, находкам и взаимному расположению объектов.', 'world:history/110 — Encyclopaedia Britannica, статья «archaeology»'),
  ('obj:historical_revolution', 2, 'fact', 'fact', '', 'Революции меняют политические институты и общественные отношения за сравнительно короткое время.', 'world:history/110 — Большая российская энциклопедия, статья «Революция»'),
  ('obj:historical_war', 2, 'fact', 'fact', '', 'Войны влияют на население, границы государств, хозяйство и культуру.', 'world:history/110 — учебник истории, 5 класс'),
  ('obj:historical_migration', 2, 'fact', 'fact', '', 'Переселения распространяют языки, технологии и культурные формы между регионами.', 'world:history/110 — Encyclopaedia Britannica, статья «human migration»'),
  ('obj:historical_empire', 2, 'fact', 'fact', '', 'Империи обычно включают территории с разными народами и традициями управления.', 'world:history/110 — Encyclopaedia Britannica, статья «empire»'),
  ('obj:historical_kingdom', 2, 'fact', 'fact', '', 'Царства существовали в разные эпохи и имели разные формы управления и границы.', 'world:history/110 — учебник истории, 5 класс'),
  ('obj:historical_culture', 2, 'fact', 'fact', '', 'Историческую культуру изучают по языку, искусству, обычаям, памятникам и предметам быта.', 'world:history/110 — Большая российская энциклопедия, статья «Культура»'),
  ('obj:historical_trade_route', 2, 'fact', 'fact', '', 'Торговые пути связывали не только рынки, но и разные культуры и технологии.', 'world:history/110 — Encyclopaedia Britannica, статья «Silk Road»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.history', 'obj:historical_event', 'world:history/110'),
  ('dom:science.history', 'obj:historical_process', 'world:history/110'),
  ('dom:science.history', 'obj:chronology', 'world:history/110'),
  ('dom:science.history', 'obj:periodization', 'world:history/110'),
  ('dom:science.history', 'obj:historian', 'world:history/110'),
  ('dom:science.history', 'obj:historical_source', 'world:history/110'),
  ('dom:science.history', 'obj:historical_document', 'world:history/110'),
  ('dom:science.history', 'obj:archive', 'world:history/110'),
  ('dom:science.history', 'obj:archaeological_site', 'world:history/110'),
  ('dom:science.history', 'obj:historical_revolution', 'world:history/110'),
  ('dom:science.history', 'obj:historical_war', 'world:history/110'),
  ('dom:science.history', 'obj:historical_migration', 'world:history/110'),
  ('dom:science.history', 'obj:historical_empire', 'world:history/110'),
  ('dom:science.history', 'obj:historical_kingdom', 'world:history/110'),
  ('dom:science.history', 'obj:historical_culture', 'world:history/110'),
  ('dom:science.history', 'obj:historical_trade_route', 'world:history/110');
