-- Политология: избирательные механизмы, государственное устройство и политические участники.
-- Метка строк — source = 'world:sociology/120'. События, история и параметры в этой задаче не добавляются.
-- Источники: Большая российская энциклопедия, статьи «Избирательная система», «Государственное устройство»,
-- «Политическая элита», «Лоббизм»; учебник обществознания, 9 класс.

DELETE FROM rita_concept WHERE source = 'world:sociology/120';
DELETE FROM rita_relation WHERE source = 'world:sociology/120';
DELETE FROM rita_essence WHERE source = 'world:sociology/120';
DELETE FROM rita_domain_member WHERE source = 'world:sociology/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:majoritarian_system', 'object', 'система', 'мажоритарный', '', 'f', 'kb', 'world:sociology/120', 'kb', NULL),
  ('obj:proportional_system', 'object', 'система', 'пропорциональный', '', 'f', 'kb', 'world:sociology/120', 'kb', NULL),
  ('obj:electoral_district', 'object', 'округ', 'избирательный', '', 'm', 'kb', 'world:sociology/120', 'kb', NULL),
  ('obj:interest_group', 'object', 'группа', '', 'интерес:gen_pl', 'f', 'kb', 'world:sociology/120', 'kb', NULL),
  ('obj:lobbying', 'object', 'лоббизм', '', '', 'm', 'kb', 'world:sociology/120', 'kb', NULL),
  ('obj:public_administration', 'object', 'управление', 'публичный', '', 'n', 'kb', 'world:sociology/120', 'kb', NULL),
  ('obj:political_elite', 'object', 'элита', 'политический', '', 'f', 'kb', 'world:sociology/120', 'kb', NULL),
  ('obj:political_recruitment', 'object', 'отбор', 'политический', '', 'm', 'kb', 'world:sociology/120', 'kb', NULL),
  ('obj:unitary_state', 'object', 'государство', 'унитарный', '', 'n', 'kb', 'world:sociology/120', 'kb', NULL),
  ('obj:confederation', 'object', 'конфедерация', '', '', 'f', 'kb', 'world:sociology/120', 'kb', NULL),
  ('obj:parliamentary_republic', 'object', 'республика', 'парламентский', '', 'f', 'kb', 'world:sociology/120', 'kb', NULL),
  ('obj:presidential_republic', 'object', 'республика', 'президентский', '', 'f', 'kb', 'world:sociology/120', 'kb', NULL),
  ('obj:political_mobilization', 'object', 'мобилизация', 'политический', '', 'f', 'kb', 'world:sociology/120', 'kb', NULL),
  ('obj:political_accountability', 'object', 'ответственность', 'политический', '', 'f', 'kb', 'world:sociology/120', 'kb', NULL),
  ('obj:political_social_movement', 'object', 'движение', 'социальный политический', '', 'n', 'kb', 'world:sociology/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:majoritarian_system', 'is_a', 'obj:electoral_system', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:proportional_system', 'is_a', 'obj:electoral_system', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:electoral_district', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:interest_group', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:lobbying', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:public_administration', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:political_elite', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:political_recruitment', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:unitary_state', 'is_a', 'obj:state', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:confederation', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:parliamentary_republic', 'is_a', 'obj:republic', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:presidential_republic', 'is_a', 'obj:republic', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:political_mobilization', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:political_accountability', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:political_social_movement', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:majoritarian_system', 'used_for', 'act:choose', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:proportional_system', 'used_for', 'act:choose', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:electoral_district', 'part_of', 'obj:election', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:interest_group', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:lobbying', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:public_administration', 'part_of', 'obj:state', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:political_elite', 'part_of', 'obj:political_system', NULL, 1, 'kb', 'world:sociology/120', 'kb'),
  ('obj:political_social_movement', 'is_a', 'obj:political_movement', NULL, 2, 'kb', 'world:sociology/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:majoritarian_system', 1, 'essential', 'is_a', 'obj:electoral_system', 'мажоритарная система — избирательная система, при которой избранным считается кандидат, получивший установленное большинство голосов в округе', 'world:sociology/120 — Большая российская энциклопедия, статья «Мажоритарная система»'),
  ('obj:majoritarian_system', 2, 'fact', 'fact', '', 'Мажоритарная система связывает результат выборов с кандидатами и избирательными округами.', 'world:sociology/120 — учебник обществознания, 9 класс'),
  ('obj:proportional_system', 1, 'essential', 'is_a', 'obj:electoral_system', 'пропорциональная система — избирательная система, при которой мандаты распределяются между списками пропорционально полученным голосам', 'world:sociology/120 — Большая российская энциклопедия, статья «Пропорциональная система»'),
  ('obj:proportional_system', 2, 'fact', 'fact', '', 'Пропорциональная система обычно использует партийные списки кандидатов.', 'world:sociology/120 — учебник обществознания, 9 класс'),
  ('obj:electoral_district', 1, 'essential', 'is_a', 'obj:place', 'избирательный округ — территория, в пределах которой проводят выборы и определяют их результат', 'world:sociology/120 — Большая российская энциклопедия, статья «Избирательный округ»'),
  ('obj:electoral_district', 2, 'fact', 'fact', '', 'Избирательные округа могут различаться числом избираемых представителей.', 'world:sociology/120 — учебник обществознания, 9 класс'),
  ('obj:interest_group', 1, 'essential', 'is_a', 'obj:group_people', 'группа интересов — объединение людей или организаций, защищающее общие интересы в публичной сфере', 'world:sociology/120 — Большая российская энциклопедия, статья «Группы интересов»'),
  ('obj:interest_group', 2, 'fact', 'fact', '', 'Группа интересов может обращаться к органам власти и участвовать в публичном обсуждении решений.', 'world:sociology/120 — учебник обществознания, 9 класс'),
  ('obj:lobbying', 1, 'essential', 'is_a', 'obj:activity', 'лоббизм — представление и продвижение интересов определённой группы при принятии публичных решений', 'world:sociology/120 — Большая российская энциклопедия, статья «Лоббизм»'),
  ('obj:lobbying', 2, 'fact', 'fact', '', 'Лоббизм может осуществляться через встречи, экспертные заключения и публичные обращения.', 'world:sociology/120 — учебник обществознания, 9 класс'),
  ('obj:public_administration', 1, 'essential', 'is_a', 'obj:activity', 'публичное управление — деятельность органов власти по исполнению законов и организации общественных дел', 'world:sociology/120 — Большая российская энциклопедия, статья «Государственное управление»'),
  ('obj:public_administration', 2, 'fact', 'fact', '', 'Публичное управление включает планирование, исполнение решений и контроль их выполнения.', 'world:sociology/120 — учебник обществознания, 9 класс'),
  ('obj:political_elite', 1, 'essential', 'is_a', 'obj:group_people', 'политическая элита — относительно небольшая группа, занимающая ведущие позиции в принятии политических решений', 'world:sociology/120 — Большая российская энциклопедия, статья «Политическая элита»'),
  ('obj:political_elite', 2, 'fact', 'fact', '', 'Политическая элита может включать руководителей государства, партий и крупных общественных организаций.', 'world:sociology/120 — учебник обществознания, 9 класс'),
  ('obj:political_recruitment', 1, 'essential', 'is_a', 'obj:activity', 'политический отбор — отбор и продвижение людей на политические должности и роли', 'world:sociology/120 — Большая российская энциклопедия, статья «Политическое рекрутирование»'),
  ('obj:political_recruitment', 2, 'fact', 'fact', '', 'Политическое рекрутирование происходит через выборы, партии, государственную службу и общественные организации.', 'world:sociology/120 — учебник обществознания, 9 класс'),
  ('obj:unitary_state', 1, 'essential', 'is_a', 'obj:state', 'унитарное государство — государство, в котором основные полномочия органов власти имеют единый общегосударственный характер', 'world:sociology/120 — Большая российская энциклопедия, статья «Унитарное государство»'),
  ('obj:unitary_state', 2, 'fact', 'fact', '', 'В унитарном государстве административные территории не обладают признаками самостоятельных государств.', 'world:sociology/120 — учебник обществознания, 9 класс'),
  ('obj:confederation', 1, 'essential', 'is_a', 'obj:order', 'конфедерация — объединение государств, созданное для общих целей при сохранении их государственного суверенитета', 'world:sociology/120 — Большая российская энциклопедия, статья «Конфедерация»'),
  ('obj:confederation', 2, 'fact', 'fact', '', 'В конфедерации полномочия общих органов определяются соглашениями государств-участников.', 'world:sociology/120 — учебник обществознания, 9 класс'),
  ('obj:parliamentary_republic', 1, 'essential', 'is_a', 'obj:republic', 'парламентская республика — республика, в которой правительство формируется парламентским большинством и отвечает перед парламентом', 'world:sociology/120 — Большая российская энциклопедия, статья «Парламентская республика»'),
  ('obj:parliamentary_republic', 2, 'fact', 'fact', '', 'В парламентской республике парламент играет ключевую роль в формировании правительства.', 'world:sociology/120 — учебник обществознания, 9 класс'),
  ('obj:presidential_republic', 1, 'essential', 'is_a', 'obj:republic', 'президентская республика — республика, в которой президент избирается независимо от парламента и возглавляет исполнительную власть', 'world:sociology/120 — Большая российская энциклопедия, статья «Президентская республика»'),
  ('obj:presidential_republic', 2, 'fact', 'fact', '', 'В президентской республике полномочия президента и парламента разграничиваются конституцией.', 'world:sociology/120 — учебник обществознания, 9 класс'),
  ('obj:political_mobilization', 1, 'essential', 'is_a', 'obj:activity', 'политическая мобилизация — вовлечение людей в коллективные действия для достижения политической цели', 'world:sociology/120 — Большая российская энциклопедия, статья «Политическая мобилизация»'),
  ('obj:political_mobilization', 2, 'fact', 'fact', '', 'Политическая мобилизация может происходить во время выборов, общественных кампаний и массовых обсуждений.', 'world:sociology/120 — учебник обществознания, 9 класс'),
  ('obj:political_accountability', 1, 'essential', 'is_a', 'obj:notion', 'политическая ответственность — обязанность политического участника объяснять свои решения и отвечать за их последствия', 'world:sociology/120 — Большая российская энциклопедия, статья «Политическая ответственность»'),
  ('obj:political_accountability', 2, 'fact', 'fact', '', 'Политическая ответственность поддерживается выборами, контролем представительных органов и публичной отчётностью.', 'world:sociology/120 — учебник обществознания, 9 класс'),
  ('obj:political_social_movement', 1, 'essential', 'is_a', 'obj:political_movement', 'социальное политическое движение — добровольное объединение людей, добивающееся изменений в общественной и политической жизни', 'world:sociology/120 — Большая российская энциклопедия, статья «Общественные движения»'),
  ('obj:political_social_movement', 2, 'fact', 'fact', '', 'Социально-политическое движение может объединять участников вокруг одной проблемы или общей программы изменений.', 'world:sociology/120 — учебник обществознания, 9 класс');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.sociology', 'obj:majoritarian_system', 'world:sociology/120'),
  ('dom:science.sociology', 'obj:proportional_system', 'world:sociology/120'),
  ('dom:science.sociology', 'obj:electoral_district', 'world:sociology/120'),
  ('dom:science.sociology', 'obj:interest_group', 'world:sociology/120'),
  ('dom:science.sociology', 'obj:lobbying', 'world:sociology/120'),
  ('dom:science.sociology', 'obj:public_administration', 'world:sociology/120'),
  ('dom:science.sociology', 'obj:political_elite', 'world:sociology/120'),
  ('dom:science.sociology', 'obj:political_recruitment', 'world:sociology/120'),
  ('dom:science.sociology', 'obj:unitary_state', 'world:sociology/120'),
  ('dom:science.sociology', 'obj:confederation', 'world:sociology/120'),
  ('dom:science.sociology', 'obj:parliamentary_republic', 'world:sociology/120'),
  ('dom:science.sociology', 'obj:presidential_republic', 'world:sociology/120'),
  ('dom:science.sociology', 'obj:political_mobilization', 'world:sociology/120'),
  ('dom:science.sociology', 'obj:political_accountability', 'world:sociology/120'),
  ('dom:science.sociology', 'obj:political_social_movement', 'world:sociology/120');
