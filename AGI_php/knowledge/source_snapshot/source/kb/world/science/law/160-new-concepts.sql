-- Право: новые учебные понятия публичного, уголовного, гражданского и международного права.
-- Метка строк — world:law/160. Источники: Большая российская энциклопедия,
-- Конституция Российской Федерации, Гражданский и Уголовный кодексы Российской Федерации.

DELETE FROM rita_concept WHERE source = 'world:law/160';
DELETE FROM rita_relation WHERE source = 'world:law/160';
DELETE FROM rita_essence WHERE source = 'world:law/160';
DELETE FROM rita_domain_member WHERE source = 'world:law/160';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:legal_source', 'object', 'источник', 'правовой', '', 'm', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:international_treaty', 'object', 'договор', 'международный', '', 'm', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:humanitarian_law', 'object', 'право', 'международный гуманитарный', '', 'n', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:constitutional_principle', 'object', 'принцип', 'конституционный', '', 'm', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:separation_powers', 'object', 'разделение', '', 'власть:gen_pl', 'n', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:local_government', 'object', 'самоуправление', 'местный', '', 'n', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:electoral_right', 'object', 'право', 'избирательный', '', 'n', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:taxpayer', 'object', 'налогоплательщик', '', '', 'm', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:budget_law', 'object', 'право', 'бюджетный', '', 'n', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:consumer_right', 'object', 'право', 'потребительский', '', 'n', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:employment_contract', 'object', 'договор', 'трудовой', '', 'm', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:criminal_intent', 'object', 'умысел', 'преступный', '', 'm', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:criminal_negligence', 'object', 'неосторожность', 'преступный', '', 'f', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:attempt_crime', 'object', 'покушение', '', 'на преступление:acc_sg', 'n', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:necessary_defense', 'object', 'оборона', 'необходимый', '', 'f', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:legal_presumption', 'object', 'презумпция', 'правовой', '', 'f', 'kb', 'world:law/160', 'kb', NULL),
  ('obj:legal_aid', 'object', 'помощь', 'юридический', '', 'f', 'kb', 'world:law/160', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:legal_source', 'is_a', 'obj:legal_act', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:international_treaty', 'is_a', 'obj:legal_act', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:humanitarian_law', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:constitutional_principle', 'is_a', 'obj:legal_principle', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:separation_powers', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:local_government', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:electoral_right', 'is_a', 'obj:human_right', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:taxpayer', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:budget_law', 'is_a', 'obj:law', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:consumer_right', 'is_a', 'obj:human_right', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:employment_contract', 'is_a', 'obj:contract', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:criminal_intent', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:criminal_negligence', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:attempt_crime', 'is_a', 'obj:crime', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:necessary_defense', 'is_a', 'obj:legal_action', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:legal_presumption', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/160', 'kb'),
  ('obj:legal_aid', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:law/160', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:legal_source', 1, 'essential', 'is_a', 'obj:legal_act', 'правовой источник — официальная форма, в которой выражается и действует норма права', 'world:law/160 — Большая российская энциклопедия, статья «Источники права»'),
  ('obj:international_treaty', 1, 'essential', 'is_a', 'obj:legal_act', 'международный договор — соглашение государств или иных субъектов международного права, регулируемое международным правом', 'world:law/160 — Большая российская энциклопедия, статья «Международный договор»'),
  ('obj:humanitarian_law', 1, 'essential', 'is_a', 'obj:law', 'международное гуманитарное право — совокупность норм, ограничивающих средства войны и защищающих людей во время вооружённых конфликтов', 'world:law/160 — Международный комитет Красного Креста, «Что такое международное гуманитарное право?»'),
  ('obj:constitutional_principle', 1, 'essential', 'is_a', 'obj:legal_principle', 'конституционный принцип — основополагающее правило, закреплённое конституцией и определяющее устройство государства и права человека', 'world:law/160 — Конституция Российской Федерации'),
  ('obj:separation_powers', 1, 'essential', 'is_a', 'obj:notion', 'разделение властей — принцип распределения государственной власти между законодательной, исполнительной и судебной ветвями', 'world:law/160 — Большая российская энциклопедия, статья «Разделение властей»'),
  ('obj:local_government', 1, 'essential', 'is_a', 'obj:activity', 'местное самоуправление — самостоятельное решение населением вопросов местного значения', 'world:law/160 — Конституция Российской Федерации, статья 130'),
  ('obj:electoral_right', 1, 'essential', 'is_a', 'obj:human_right', 'избирательное право — право гражданина избирать и быть избранным в органы публичной власти на установленных законом условиях', 'world:law/160 — Большая российская энциклопедия, статья «Избирательное право»'),
  ('obj:taxpayer', 1, 'essential', 'is_a', 'obj:human', 'налогоплательщик — лицо, на котором лежит обязанность уплачивать налоги', 'world:law/160 — Налоговый кодекс Российской Федерации, статья 19'),
  ('obj:budget_law', 1, 'essential', 'is_a', 'obj:law', 'бюджетное право — совокупность норм, регулирующих составление, утверждение и исполнение бюджетов', 'world:law/160 — Большая российская энциклопедия, статья «Бюджетное право»'),
  ('obj:consumer_right', 1, 'essential', 'is_a', 'obj:human_right', 'потребительское право — право потребителя на безопасность товара, информацию о нём и защиту своих законных интересов', 'world:law/160 — Закон Российской Федерации «О защите прав потребителей»'),
  ('obj:employment_contract', 1, 'essential', 'is_a', 'obj:contract', 'трудовой договор — соглашение работника и работодателя о работе, условиях труда и взаимных обязанностях', 'world:law/160 — Трудовой кодекс Российской Федерации, статья 56'),
  ('obj:criminal_intent', 1, 'essential', 'is_a', 'obj:notion', 'преступный умысел — форма вины, при которой человек осознаёт характер деяния и желает его совершить или сознательно допускает последствия', 'world:law/160 — Уголовный кодекс Российской Федерации, статья 25'),
  ('obj:criminal_negligence', 1, 'essential', 'is_a', 'obj:notion', 'преступная неосторожность — форма вины, при которой человек легкомысленно рассчитывает предотвратить вред или не предвидит его при необходимой внимательности', 'world:law/160 — Уголовный кодекс Российской Федерации, статья 26'),
  ('obj:attempt_crime', 1, 'essential', 'is_a', 'obj:crime', 'покушение на преступление — умышленное действие, непосредственно направленное на совершение преступления, которое не доведено до конца по независящим обстоятельствам', 'world:law/160 — Уголовный кодекс Российской Федерации, статья 30'),
  ('obj:necessary_defense', 1, 'essential', 'is_a', 'obj:legal_action', 'необходимая оборона — правомерная защита себя или другого лица от общественно опасного посягательства', 'world:law/160 — Уголовный кодекс Российской Федерации, статья 37'),
  ('obj:legal_presumption', 1, 'essential', 'is_a', 'obj:notion', 'правовая презумпция — предположение, признаваемое верным, пока не доказано обратное или пока закон не устанавливает иное', 'world:law/160 — Большая российская энциклопедия, статья «Презумпция»'),
  ('obj:legal_aid', 1, 'essential', 'is_a', 'obj:activity', 'юридическая помощь — деятельность по разъяснению права, составлению документов и защите интересов лица', 'world:law/160 — Федеральный закон «Об адвокатской деятельности и адвокатуре»');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:international_treaty', 2, 'fact', 'fact', '', 'Международные договоры заключают в письменной форме и применяют по правилам международного права.', 'world:law/160 — Венская конвенция о праве международных договоров'),
  ('obj:taxpayer', 2, 'fact', 'fact', '', 'Налогоплательщиками могут быть организации и физические лица.', 'world:law/160 — Налоговый кодекс Российской Федерации, статья 19'),
  ('obj:employment_contract', 2, 'fact', 'fact', '', 'В трудовом договоре указывают трудовую функцию, условия работы и оплату труда.', 'world:law/160 — Трудовой кодекс Российской Федерации, статья 57');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.law', 'obj:legal_source', 'world:law/160'),
  ('dom:science.law', 'obj:international_treaty', 'world:law/160'),
  ('dom:science.law', 'obj:humanitarian_law', 'world:law/160'),
  ('dom:science.law', 'obj:constitutional_principle', 'world:law/160'),
  ('dom:science.law', 'obj:separation_powers', 'world:law/160'),
  ('dom:science.law', 'obj:local_government', 'world:law/160'),
  ('dom:science.law', 'obj:electoral_right', 'world:law/160'),
  ('dom:science.law', 'obj:taxpayer', 'world:law/160'),
  ('dom:science.law', 'obj:budget_law', 'world:law/160'),
  ('dom:science.law', 'obj:consumer_right', 'world:law/160'),
  ('dom:science.law', 'obj:employment_contract', 'world:law/160'),
  ('dom:science.law', 'obj:criminal_intent', 'world:law/160'),
  ('dom:science.law', 'obj:criminal_negligence', 'world:law/160'),
  ('dom:science.law', 'obj:attempt_crime', 'world:law/160'),
  ('dom:science.law', 'obj:necessary_defense', 'world:law/160'),
  ('dom:science.law', 'obj:legal_presumption', 'world:law/160'),
  ('dom:science.law', 'obj:legal_aid', 'world:law/160'),
  ('dom:science.law', 'obj:legal_entity', 'world:law/160');
