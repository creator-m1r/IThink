-- Политология: государство, политические режимы, права и международная политика.
-- Метка строк — source = 'world:sociology/110'. История, события и параметры в этой задаче не добавляются.
-- Источники: Большая российская энциклопедия, статьи «Государство», «Политический режим», «Суверенитет»,
-- «Гражданство», «Дипломатия», «Геополитика»; учебник обществознания, 9 класс.

DELETE FROM rita_concept WHERE source = 'world:sociology/110';
DELETE FROM rita_relation WHERE source = 'world:sociology/110';
DELETE FROM rita_essence WHERE source = 'world:sociology/110';
DELETE FROM rita_domain_member WHERE source = 'world:sociology/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:authoritarian_regime', 'object', 'режим', 'авторитарный', '', 'm', 'kb', 'world:sociology/110', 'kb', NULL),
  ('obj:totalitarian_regime', 'object', 'режим', 'тоталитарный', '', 'm', 'kb', 'world:sociology/110', 'kb', NULL),
  ('obj:constitutional_monarchy', 'object', 'монархия', 'конституционный', '', 'f', 'kb', 'world:sociology/110', 'kb', NULL),
  ('obj:political_sovereignty', 'object', 'суверенитет', 'политический', '', 'm', 'kb', 'world:sociology/110', 'kb', NULL),
  ('obj:citizenship', 'object', 'гражданство', '', '', 'n', 'kb', 'world:sociology/110', 'kb', NULL),
  ('obj:political_right', 'object', 'право', 'политический', '', 'n', 'kb', 'world:sociology/110', 'kb', NULL),
  ('obj:public_policy', 'object', 'политика', 'публичный', '', 'f', 'kb', 'world:sociology/110', 'kb', NULL),
  ('obj:political_institution', 'object', 'институт', 'политический', '', 'm', 'kb', 'world:sociology/110', 'kb', NULL),
  ('obj:political_communication', 'object', 'коммуникация', 'политический', '', 'f', 'kb', 'world:sociology/110', 'kb', NULL),
  ('obj:diplomacy', 'object', 'дипломатия', '', '', 'f', 'kb', 'world:sociology/110', 'kb', NULL),
  ('obj:international_relation', 'object', 'отношение', 'международный', '', 'n', 'kb', 'world:sociology/110', 'kb', NULL),
  ('obj:geopolitics', 'object', 'геополитика', '', '', 'f', 'kb', 'world:sociology/110', 'kb', NULL),
  ('obj:political_representation', 'object', 'представительство', 'политический', '', 'n', 'kb', 'world:sociology/110', 'kb', NULL),
  ('obj:political_decision', 'object', 'решение', 'политический', '', 'n', 'kb', 'world:sociology/110', 'kb', NULL),
  ('obj:political_agenda', 'object', 'повестка', 'политический', '', 'f', 'kb', 'world:sociology/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:authoritarian_regime', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:sociology/110', 'kb'),
  ('obj:totalitarian_regime', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:sociology/110', 'kb'),
  ('obj:constitutional_monarchy', 'is_a', 'obj:political_regime', NULL, 1, 'kb', 'world:sociology/110', 'kb'),
  ('obj:political_sovereignty', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/110', 'kb'),
  ('obj:citizenship', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/110', 'kb'),
  ('obj:political_right', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/110', 'kb'),
  ('obj:public_policy', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/110', 'kb'),
  ('obj:political_institution', 'is_a', 'obj:order', NULL, 1, 'kb', 'world:sociology/110', 'kb'),
  ('obj:political_communication', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/110', 'kb'),
  ('obj:diplomacy', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/110', 'kb'),
  ('obj:international_relation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/110', 'kb'),
  ('obj:geopolitics', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/110', 'kb'),
  ('obj:political_representation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:sociology/110', 'kb'),
  ('obj:political_decision', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/110', 'kb'),
  ('obj:political_agenda', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:sociology/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:authoritarian_regime', 1, 'essential', 'is_a', 'obj:order', 'авторитарный режим — политический порядок, при котором власть сосредоточена у одного лица или узкой группы, а политическое участие ограничено', 'world:sociology/110 — Большая российская энциклопедия, статья «Авторитаризм»'),
  ('obj:authoritarian_regime', 2, 'fact', 'fact', '', 'Авторитарный режим может сохранять отдельные общественные институты, не передавая им реальную власть.', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:totalitarian_regime', 1, 'essential', 'is_a', 'obj:order', 'тоталитарный режим — политический порядок, стремящийся полностью контролировать общественную и частную жизнь людей', 'world:sociology/110 — Большая российская энциклопедия, статья «Тоталитаризм»'),
  ('obj:totalitarian_regime', 2, 'fact', 'fact', '', 'Тоталитарный режим опирается на единую официальную идеологию и массовую политическую мобилизацию.', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:constitutional_monarchy', 1, 'essential', 'is_a', 'obj:political_regime', 'конституционная монархия — форма правления, при которой полномочия монарха ограничены конституцией и законами', 'world:sociology/110 — Большая российская энциклопедия, статья «Монархия»'),
  ('obj:constitutional_monarchy', 2, 'fact', 'fact', '', 'В конституционной монархии государственные органы действуют по установленным правовым правилам.', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:political_sovereignty', 1, 'essential', 'is_a', 'obj:notion', 'политический суверенитет — верховенство государственной власти внутри страны и независимость государства во внешних отношениях', 'world:sociology/110 — Большая российская энциклопедия, статья «Суверенитет»'),
  ('obj:political_sovereignty', 2, 'fact', 'fact', '', 'Суверенитет государства связан с территорией, населением и системой публичной власти.', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:citizenship', 1, 'essential', 'is_a', 'obj:notion', 'гражданство — устойчивая правовая связь человека с государством, выраженная во взаимных правах и обязанностях', 'world:sociology/110 — Большая российская энциклопедия, статья «Гражданство»'),
  ('obj:citizenship', 2, 'fact', 'fact', '', 'Гражданство обычно подтверждает принадлежность человека к государству и даёт ему политические права.', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:political_right', 1, 'essential', 'is_a', 'obj:notion', 'политическое право — закреплённая нормами возможность гражданина участвовать в политической жизни государства', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:political_right', 2, 'fact', 'fact', '', 'К политическим правам относят право избирать, быть избранным и участвовать в управлении делами государства.', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:public_policy', 1, 'essential', 'is_a', 'obj:activity', 'публичная политика — деятельность органов власти и общественных участников по формированию и выполнению решений, затрагивающих общество', 'world:sociology/110 — Большая российская энциклопедия, статья «Публичная политика»'),
  ('obj:public_policy', 2, 'fact', 'fact', '', 'Публичная политика включает обсуждение общественной проблемы, принятие решения и оценку его результатов.', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:political_institution', 1, 'essential', 'is_a', 'obj:order', 'политический институт — устойчивая организация или совокупность правил, регулирующих осуществление политической власти', 'world:sociology/110 — Большая российская энциклопедия, статья «Политические институты»'),
  ('obj:political_institution', 2, 'fact', 'fact', '', 'К политическим институтам относят государство, парламент, выборы и политические партии.', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:political_communication', 1, 'essential', 'is_a', 'obj:activity', 'политическая коммуникация — обмен сведениями и смыслами между участниками политической жизни', 'world:sociology/110 — Большая российская энциклопедия, статья «Политическая коммуникация»'),
  ('obj:political_communication', 2, 'fact', 'fact', '', 'Политическая коммуникация происходит через выступления, средства массовой информации, документы и цифровые сети.', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:diplomacy', 1, 'essential', 'is_a', 'obj:activity', 'дипломатия — деятельность представителей государств по ведению переговоров и поддержанию официальных отношений', 'world:sociology/110 — Большая российская энциклопедия, статья «Дипломатия»'),
  ('obj:diplomacy', 2, 'fact', 'fact', '', 'Дипломатия используется для переговоров, заключения международных соглашений и представления интересов государства.', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:international_relation', 1, 'essential', 'is_a', 'obj:notion', 'международное отношение — связь и взаимодействие государств, международных организаций и других участников мировой политики', 'world:sociology/110 — Большая российская энциклопедия, статья «Международные отношения»'),
  ('obj:international_relation', 2, 'fact', 'fact', '', 'Международные отношения включают сотрудничество, переговоры, соперничество и урегулирование конфликтов.', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:geopolitics', 1, 'essential', 'is_a', 'obj:notion', 'геополитика — область политического знания о влиянии пространства, территории и природных условий на мировую политику', 'world:sociology/110 — Большая российская энциклопедия, статья «Геополитика»'),
  ('obj:geopolitics', 2, 'fact', 'fact', '', 'Геополитический анализ учитывает положение государства, его ресурсы и связи с другими территориями.', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:political_representation', 1, 'essential', 'is_a', 'obj:activity', 'политическое представительство — деятельность избранных или назначенных лиц по выражению интересов граждан в органах власти', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:political_representation', 2, 'fact', 'fact', '', 'Политическое представительство связывает граждан с органами, принимающими публичные решения.', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:political_decision', 1, 'essential', 'is_a', 'obj:notion', 'политическое решение — обязательный для определённой группы выбор цели или способа действия в сфере власти', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:political_decision', 2, 'fact', 'fact', '', 'Политическое решение принимается уполномоченным участником и может затрагивать интересы всего общества.', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:political_agenda', 1, 'essential', 'is_a', 'obj:notion', 'политическая повестка — круг проблем и вопросов, которые участники политики считают важными для обсуждения и решения', 'world:sociology/110 — учебник обществознания, 9 класс'),
  ('obj:political_agenda', 2, 'fact', 'fact', '', 'Политическая повестка меняется под влиянием общественных проблем, событий и действий участников политики.', 'world:sociology/110 — учебник обществознания, 9 класс');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.sociology', 'obj:authoritarian_regime', 'world:sociology/110'),
  ('dom:science.sociology', 'obj:totalitarian_regime', 'world:sociology/110'),
  ('dom:science.sociology', 'obj:constitutional_monarchy', 'world:sociology/110'),
  ('dom:science.sociology', 'obj:political_sovereignty', 'world:sociology/110'),
  ('dom:science.sociology', 'obj:citizenship', 'world:sociology/110'),
  ('dom:science.sociology', 'obj:political_right', 'world:sociology/110'),
  ('dom:science.sociology', 'obj:public_policy', 'world:sociology/110'),
  ('dom:science.sociology', 'obj:political_institution', 'world:sociology/110'),
  ('dom:science.sociology', 'obj:political_communication', 'world:sociology/110'),
  ('dom:science.sociology', 'obj:diplomacy', 'world:sociology/110'),
  ('dom:science.sociology', 'obj:international_relation', 'world:sociology/110'),
  ('dom:science.sociology', 'obj:geopolitics', 'world:sociology/110'),
  ('dom:science.sociology', 'obj:political_representation', 'world:sociology/110'),
  ('dom:science.sociology', 'obj:political_decision', 'world:sociology/110'),
  ('dom:science.sociology', 'obj:political_agenda', 'world:sociology/110');
