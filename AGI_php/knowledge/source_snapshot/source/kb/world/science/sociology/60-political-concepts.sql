-- Политология: новые базовые понятия политических систем, процессов и участия.
-- Метка строк — source = 'world:sociology/60'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Политическая система общества», «Политический процесс»,
-- «Политическая культура», «Политическая социализация», «Легитимность», «Политическая оппозиция», «Политическое движение»,
-- «Избирательная система», «Федерация»; учебник обществознания, 9 класс.

DELETE FROM rita_concept WHERE source = 'world:sociology/60';
DELETE FROM rita_relation WHERE source = 'world:sociology/60';
DELETE FROM rita_essence WHERE source = 'world:sociology/60';
DELETE FROM rita_domain_member WHERE source = 'world:sociology/60';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:political_system', 'object', 'система', 'политический', '', 'f', 'kb', 'world:sociology/60', 'kb', NULL),
  ('obj:political_process', 'object', 'процесс', 'политический', '', 'm', 'kb', 'world:sociology/60', 'kb', NULL),
  ('obj:political_participation', 'object', 'участие', 'политический', '', 'n', 'kb', 'world:sociology/60', 'kb', NULL),
  ('obj:political_culture', 'object', 'культура', 'политический', '', 'f', 'kb', 'world:sociology/60', 'kb', NULL),
  ('obj:political_socialization', 'object', 'социализация', 'политический', '', 'f', 'kb', 'world:sociology/60', 'kb', NULL),
  ('obj:political_legitimacy', 'object', 'легитимность', 'политический', '', 'f', 'kb', 'world:sociology/60', 'kb', NULL),
  ('obj:political_conflict', 'object', 'конфликт', 'политический', '', 'm', 'kb', 'world:sociology/60', 'kb', NULL),
  ('obj:political_opposition', 'object', 'оппозиция', 'политический', '', 'f', 'kb', 'world:sociology/60', 'kb', NULL),
  ('obj:political_movement', 'object', 'движение', 'политический', '', 'n', 'kb', 'world:sociology/60', 'kb', NULL),
  ('obj:political_program', 'object', 'программа', 'политический', '', 'f', 'kb', 'world:sociology/60', 'kb', NULL),
  ('obj:electoral_campaign', 'object', 'кампания', 'избирательный', '', 'f', 'kb', 'world:sociology/60', 'kb', NULL),
  ('obj:political_coalition', 'object', 'коалиция', 'политический', '', 'f', 'kb', 'world:sociology/60', 'kb', NULL),
  ('obj:electoral_system', 'object', 'система', 'избирательный', '', 'f', 'kb', 'world:sociology/60', 'kb', NULL),
  ('obj:federation', 'object', 'федерация', '', '', 'f', 'kb', 'world:sociology/60', 'kb', NULL),
  ('obj:separation_of_powers', 'object', 'разделение', '', 'власть:gen_pl', 'n', 'kb', 'world:sociology/60', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:political_system', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:sociology/60', 'kb'),
  ('obj:political_process', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/60', 'kb'),
  ('obj:political_participation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/60', 'kb'),
  ('obj:political_culture', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/60', 'kb'),
  ('obj:political_socialization', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/60', 'kb'),
  ('obj:political_legitimacy', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/60', 'kb'),
  ('obj:political_conflict', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/60', 'kb'),
  ('obj:political_opposition', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:sociology/60', 'kb'),
  ('obj:political_movement', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:sociology/60', 'kb'),
  ('obj:political_program', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/60', 'kb'),
  ('obj:electoral_campaign', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/60', 'kb'),
  ('obj:political_coalition', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:sociology/60', 'kb'),
  ('obj:electoral_system', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:sociology/60', 'kb'),
  ('obj:federation', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:sociology/60', 'kb'),
  ('obj:separation_of_powers', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/60', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:political_system', 1, 'essential', 'is_a', 'obj:order', 'политическая система — порядок взаимодействия государства, политических организаций и граждан в осуществлении власти', 'world:sociology/60 — Большая российская энциклопедия, статья «Политическая система общества»'),
  ('obj:political_system', 2, 'fact', 'fact', '', 'Политическая система включает государственные органы, политические партии и нормы политической жизни.', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:political_process', 1, 'essential', 'is_a', 'obj:activity', 'политический процесс — последовательность действий и взаимодействий участников политики при принятии и осуществлении решений', 'world:sociology/60 — Большая российская энциклопедия, статья «Политический процесс»'),
  ('obj:political_process', 2, 'fact', 'fact', '', 'Политический процесс включает выборы, принятие решений и исполнение государственной политики.', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:political_participation', 1, 'essential', 'is_a', 'obj:activity', 'политическое участие — действия граждан, с помощью которых они влияют на политические решения и деятельность власти', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:political_participation', 2, 'fact', 'fact', '', 'К политическому участию относят голосование, участие в партиях и обращение в органы власти.', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:political_culture', 1, 'essential', 'is_a', 'obj:notion', 'политическая культура — совокупность знаний, ценностей и способов поведения людей в политической сфере', 'world:sociology/60 — Большая российская энциклопедия, статья «Политическая культура»'),
  ('obj:political_culture', 2, 'fact', 'fact', '', 'Политическая культура влияет на отношение граждан к власти, законам и участию в выборах.', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:political_socialization', 1, 'essential', 'is_a', 'obj:notion', 'политическая социализация — процесс усвоения человеком политических знаний, ценностей и норм поведения', 'world:sociology/60 — Большая российская энциклопедия, статья «Политическая социализация»'),
  ('obj:political_socialization', 2, 'fact', 'fact', '', 'Политическая социализация начинается в семье и продолжается через образование, общение и участие в общественной жизни.', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:political_legitimacy', 1, 'essential', 'is_a', 'obj:notion', 'политическая легитимность — признание обществом права власти принимать обязательные решения', 'world:sociology/60 — Большая российская энциклопедия, статья «Легитимность»'),
  ('obj:political_legitimacy', 2, 'fact', 'fact', '', 'Легитимность власти отличается от простого принуждения согласием общества с её правом управлять.', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:political_conflict', 1, 'essential', 'is_a', 'obj:notion', 'политический конфликт — столкновение интересов и целей участников политической жизни', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:political_conflict', 2, 'fact', 'fact', '', 'Политический конфликт может возникать из-за различий в интересах, ценностях и способах распределения власти.', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:political_opposition', 1, 'essential', 'is_a', 'obj:group_people', 'политическая оппозиция — группа или объединение, выступающие против проводимого властью политического курса', 'world:sociology/60 — Большая российская энциклопедия, статья «Политическая оппозиция»'),
  ('obj:political_opposition', 2, 'fact', 'fact', '', 'Оппозиция может критиковать решения власти и предлагать другую политическую программу.', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:political_movement', 1, 'essential', 'is_a', 'obj:group_people', 'политическое движение — добровольное объединение людей, добивающееся общих политических целей', 'world:sociology/60 — Большая российская энциклопедия, статья «Политическое движение»'),
  ('obj:political_movement', 2, 'fact', 'fact', '', 'Политическое движение может объединять людей без единой партийной организации.', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:political_program', 1, 'essential', 'is_a', 'obj:notion', 'политическая программа — изложение целей и способов действий политической организации или кандидата', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:political_program', 2, 'fact', 'fact', '', 'Политическая программа помогает избирателям сравнивать предложения партий и кандидатов.', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:electoral_campaign', 1, 'essential', 'is_a', 'obj:activity', 'избирательная кампания — совокупность мероприятий по подготовке и проведению выборов', 'world:sociology/60 — Большая российская энциклопедия, статья «Избирательная кампания»'),
  ('obj:electoral_campaign', 2, 'fact', 'fact', '', 'Во время избирательной кампании кандидаты и партии представляют избирателям свои программы.', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:political_coalition', 1, 'essential', 'is_a', 'obj:group_people', 'политическая коалиция — временное объединение политических сил для достижения общей цели', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:political_coalition', 2, 'fact', 'fact', '', 'Коалиция может объединять партии для участия в выборах или формирования органов власти.', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:electoral_system', 1, 'essential', 'is_a', 'obj:order', 'избирательная система — установленный правилами порядок организации выборов и определения их результатов', 'world:sociology/60 — Большая российская энциклопедия, статья «Избирательная система»'),
  ('obj:electoral_system', 2, 'fact', 'fact', '', 'К основным видам избирательных систем относят мажоритарную и пропорциональную.', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:federation', 1, 'essential', 'is_a', 'obj:order', 'федерация — форма государственного устройства, при которой государство состоит из территорий с определённой самостоятельностью', 'world:sociology/60 — Большая российская энциклопедия, статья «Федерация»'),
  ('obj:federation', 2, 'fact', 'fact', '', 'Полномочия федерации и её территорий распределяются конституцией и законами.', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:separation_of_powers', 1, 'essential', 'is_a', 'obj:notion', 'разделение властей — принцип распределения государственной власти между законодательной, исполнительной и судебной ветвями', 'world:sociology/60 — учебник обществознания, 9 класс'),
  ('obj:separation_of_powers', 2, 'fact', 'fact', '', 'Разделение властей позволяет ветвям государственной власти контролировать и уравновешивать друг друга.', 'world:sociology/60 — учебник обществознания, 9 класс');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.sociology', 'obj:political_system', 'world:sociology/60'),
  ('dom:science.sociology', 'obj:political_process', 'world:sociology/60'),
  ('dom:science.sociology', 'obj:political_participation', 'world:sociology/60'),
  ('dom:science.sociology', 'obj:political_culture', 'world:sociology/60'),
  ('dom:science.sociology', 'obj:political_socialization', 'world:sociology/60'),
  ('dom:science.sociology', 'obj:political_legitimacy', 'world:sociology/60'),
  ('dom:science.sociology', 'obj:political_conflict', 'world:sociology/60'),
  ('dom:science.sociology', 'obj:political_opposition', 'world:sociology/60'),
  ('dom:science.sociology', 'obj:political_movement', 'world:sociology/60'),
  ('dom:science.sociology', 'obj:political_program', 'world:sociology/60'),
  ('dom:science.sociology', 'obj:electoral_campaign', 'world:sociology/60'),
  ('dom:science.sociology', 'obj:political_coalition', 'world:sociology/60'),
  ('dom:science.sociology', 'obj:electoral_system', 'world:sociology/60'),
  ('dom:science.sociology', 'obj:federation', 'world:sociology/60'),
  ('dom:science.sociology', 'obj:separation_of_powers', 'world:sociology/60');
