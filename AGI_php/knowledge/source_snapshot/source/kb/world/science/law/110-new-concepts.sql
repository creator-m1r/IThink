-- Право: новые базовые понятия — субъекты, объекты и механизмы правового регулирования.
-- Метка строк — world:law/110. Источники: Большая российская энциклопедия и учебник обществознания для средней школы.

DELETE FROM rita_concept WHERE source = 'world:law/110';
DELETE FROM rita_relation WHERE source = 'world:law/110';
DELETE FROM rita_essence WHERE source = 'world:law/110';
DELETE FROM rita_domain_member WHERE source = 'world:law/110';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:legal_subject', 'object', 'субъект', 'правовой', '', 'm', 'kb', 'world:law/110', 'kb', NULL),
  ('obj:legal_object', 'object', 'объект', 'правовой', '', 'm', 'kb', 'world:law/110', 'kb', NULL),
  ('obj:legal_event', 'object', 'событие', 'юридический', '', 'n', 'kb', 'world:law/110', 'kb', NULL),
  ('obj:legal_action', 'object', 'действие', 'юридический', '', 'n', 'kb', 'world:law/110', 'kb', NULL),
  ('obj:legal_status', 'object', 'статус', 'правовой', '', 'm', 'kb', 'world:law/110', 'kb', NULL),
  ('obj:legal_regulation', 'object', 'регулирование', 'правовой', '', 'n', 'kb', 'world:law/110', 'kb', NULL),
  ('obj:legality', 'object', 'законность', '', '', 'f', 'kb', 'world:law/110', 'kb', NULL),
  ('obj:judicial_power', 'object', 'власть', 'судебный', '', 'f', 'kb', 'world:law/110', 'kb', NULL),
  ('obj:legal_dispute', 'object', 'спор', 'правовой', '', 'm', 'kb', 'world:law/110', 'kb', NULL),
  ('obj:legal_remedy', 'object', 'средство', 'правовой', '', 'n', 'kb', 'world:law/110', 'kb', NULL),
  ('obj:legal_sanction', 'object', 'санкция', 'правовой', '', 'f', 'kb', 'world:law/110', 'kb', NULL),
  ('obj:legal_personality', 'object', 'правосубъектность', '', '', 'f', 'kb', 'world:law/110', 'kb', NULL),
  ('obj:capacity_to_act', 'object', 'дееспособность', '', '', 'f', 'kb', 'world:law/110', 'kb', NULL),
  ('obj:legal_interest', 'object', 'интерес', 'законный', '', 'm', 'kb', 'world:law/110', 'kb', NULL),
  ('obj:legal_prescription', 'object', 'предписание', 'правовой', '', 'n', 'kb', 'world:law/110', 'kb', NULL),
  ('obj:legal_consequence', 'object', 'последствие', 'юридический', '', 'n', 'kb', 'world:law/110', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:legal_subject', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/110', 'kb'),
  ('obj:legal_object', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/110', 'kb'),
  ('obj:legal_event', 'is_a', 'obj:legal_fact', NULL, 1, 'kb', 'world:law/110', 'kb'),
  ('obj:legal_action', 'is_a', 'obj:legal_fact', NULL, 1, 'kb', 'world:law/110', 'kb'),
  ('obj:legal_status', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/110', 'kb'),
  ('obj:legal_regulation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:law/110', 'kb'),
  ('obj:legality', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/110', 'kb'),
  ('obj:judicial_power', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/110', 'kb'),
  ('obj:legal_dispute', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/110', 'kb'),
  ('obj:legal_remedy', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/110', 'kb'),
  ('obj:legal_sanction', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/110', 'kb'),
  ('obj:legal_personality', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/110', 'kb'),
  ('obj:capacity_to_act', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/110', 'kb'),
  ('obj:legal_interest', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/110', 'kb'),
  ('obj:legal_prescription', 'is_a', 'obj:legal_act', NULL, 1, 'kb', 'world:law/110', 'kb'),
  ('obj:legal_consequence', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/110', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:legal_subject', 1, 'essential', 'is_a', 'obj:notion', 'правовой субъект — участник правового отношения, имеющий права и обязанности', 'world:law/110 — Большая российская энциклопедия, статья «Субъект права»'),
  ('obj:legal_subject', 2, 'fact', 'fact', '', 'Правовыми субъектами бывают люди, организации и государство.', 'world:law/110 — учебник обществознания для средней школы'),
  ('obj:legal_object', 1, 'essential', 'is_a', 'obj:notion', 'правовой объект — то, по поводу чего возникает правовое отношение', 'world:law/110 — Большая российская энциклопедия, статья «Объект права»'),
  ('obj:legal_object', 2, 'fact', 'fact', '', 'Правовым объектом может быть вещь, действие, результат деятельности или нематериальное благо.', 'world:law/110 — учебник обществознания для средней школы'),
  ('obj:legal_event', 1, 'essential', 'is_a', 'obj:legal_fact', 'юридическое событие — событие, наступление которого влечёт правовые последствия независимо от воли людей', 'world:law/110 — Большая российская энциклопедия, статья «Юридический факт»'),
  ('obj:legal_action', 1, 'essential', 'is_a', 'obj:legal_fact', 'юридическое действие — действие человека, с которым закон связывает правовые последствия', 'world:law/110 — Большая российская энциклопедия, статья «Юридический факт»'),
  ('obj:legal_status', 1, 'essential', 'is_a', 'obj:notion', 'правовой статус — установленное законом положение человека или организации в системе права', 'world:law/110 — Большая российская энциклопедия, статья «Правовой статус»'),
  ('obj:legal_status', 2, 'fact', 'fact', '', 'Правовой статус включает права, обязанности и ответственность участника отношений.', 'world:law/110 — учебник обществознания для средней школы'),
  ('obj:legal_regulation', 1, 'essential', 'is_a', 'obj:activity', 'правовое регулирование — воздействие права на общественные отношения с помощью норм и юридических средств', 'world:law/110 — Большая российская энциклопедия, статья «Правовое регулирование»'),
  ('obj:legality', 1, 'essential', 'is_a', 'obj:notion', 'законность — режим точного и неуклонного соблюдения закона всеми участниками правовых отношений', 'world:law/110 — Большая российская энциклопедия, статья «Законность»'),
  ('obj:judicial_power', 1, 'essential', 'is_a', 'obj:notion', 'судебная власть — самостоятельная деятельность судов по осуществлению правосудия', 'world:law/110 — Большая российская энциклопедия, статья «Судебная власть»'),
  ('obj:legal_dispute', 1, 'essential', 'is_a', 'obj:notion', 'правовой спор — разногласие участников по поводу права, обязанности или юридического факта', 'world:law/110 — учебник обществознания для средней школы'),
  ('obj:legal_remedy', 1, 'essential', 'is_a', 'obj:notion', 'правовое средство — предусмотренный правом способ достижения юридической цели или защиты права', 'world:law/110 — Большая российская энциклопедия, статья «Правовые средства»'),
  ('obj:legal_sanction', 1, 'essential', 'is_a', 'obj:notion', 'правовая санкция — часть нормы права, устанавливающая последствия её нарушения', 'world:law/110 — Большая российская энциклопедия, статья «Санкция»'),
  ('obj:legal_personality', 1, 'essential', 'is_a', 'obj:notion', 'правосубъектность — способность быть участником права, иметь права и обязанности и осуществлять их', 'world:law/110 — Большая российская энциклопедия, статья «Правосубъектность»'),
  ('obj:capacity_to_act', 1, 'essential', 'is_a', 'obj:notion', 'дееспособность — способность человека своими действиями приобретать и осуществлять права и создавать обязанности', 'world:law/110 — Гражданский кодекс Российской Федерации, статья 21'),
  ('obj:legal_interest', 1, 'essential', 'is_a', 'obj:notion', 'законный интерес — признанное правом стремление лица получить благо или защитить его без прямого требования конкретного права', 'world:law/110 — Большая российская энциклопедия, статья «Законный интерес»'),
  ('obj:legal_prescription', 1, 'essential', 'is_a', 'obj:legal_act', 'правовое предписание — выраженное в правовом акте требование или разрешение, адресованное участникам отношений', 'world:law/110 — Большая российская энциклопедия, статья «Правовое предписание»'),
  ('obj:legal_consequence', 1, 'essential', 'is_a', 'obj:notion', 'юридическое последствие — изменение прав и обязанностей, наступающее из-за юридического факта', 'world:law/110 — Большая российская энциклопедия, статья «Юридический факт»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.law', 'obj:legal_subject', 'world:law/110'),
  ('dom:science.law', 'obj:legal_object', 'world:law/110'),
  ('dom:science.law', 'obj:legal_event', 'world:law/110'),
  ('dom:science.law', 'obj:legal_action', 'world:law/110'),
  ('dom:science.law', 'obj:legal_status', 'world:law/110'),
  ('dom:science.law', 'obj:legal_regulation', 'world:law/110'),
  ('dom:science.law', 'obj:legality', 'world:law/110'),
  ('dom:science.law', 'obj:judicial_power', 'world:law/110'),
  ('dom:science.law', 'obj:legal_dispute', 'world:law/110'),
  ('dom:science.law', 'obj:legal_remedy', 'world:law/110'),
  ('dom:science.law', 'obj:legal_sanction', 'world:law/110'),
  ('dom:science.law', 'obj:legal_personality', 'world:law/110'),
  ('dom:science.law', 'obj:capacity_to_act', 'world:law/110'),
  ('dom:science.law', 'obj:legal_interest', 'world:law/110'),
  ('dom:science.law', 'obj:legal_prescription', 'world:law/110'),
  ('dom:science.law', 'obj:legal_consequence', 'world:law/110');
