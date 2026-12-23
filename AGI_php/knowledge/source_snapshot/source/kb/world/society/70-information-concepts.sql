-- Общество: как отличать факт от мнения — понятия факта, мнения, первоисточника, сравнения источников,
-- даты публикации, автора, документа, очевидца, интервью, дезинформации, слуха, объективности, анонимности
-- и эксперта; связи с уже известными понятиями информации, достоверности и проверки фактов.
-- Метка строк — source = 'world:society/70'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия (статьи «Документ», «Интервью», «Дезинформация»); обществознание,
-- 8 класс; учебник информатики, раздел «Информация и её свойства». Нейтрально, без названий изданий и политики
-- (Rita/docs/23-SAFETY.md).

DELETE FROM rita_concept WHERE source = 'world:society/70';
DELETE FROM rita_relation WHERE source = 'world:society/70';
DELETE FROM rita_essence WHERE source = 'world:society/70';
DELETE FROM rita_domain_member WHERE source = 'world:society/70';
DELETE FROM rita_event WHERE source = 'world:society/70';
DELETE FROM rita_causal WHERE source = 'world:society/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:fact', 'object', 'факт', '', '', 'm', 'kb', 'world:society/70', 'kb', NULL),
  ('obj:opinion', 'object', 'мнение', '', '', 'n', 'kb', 'world:society/70', 'kb', NULL),
  ('obj:primary_source', 'object', 'первоисточник', '', '', 'm', 'kb', 'world:society/70', 'kb', NULL),
  ('obj:source_comparison', 'object', 'сравнение', '', 'источник:gen_pl', 'n', 'kb', 'world:society/70', 'kb', NULL),
  ('obj:publication_date', 'object', 'дата', '', 'публикация:gen_sg', 'f', 'kb', 'world:society/70', 'kb', NULL),
  ('obj:author', 'object', 'автор', '', '', 'm', 'kb', 'world:society/70', 'kb', NULL),
  ('obj:document', 'object', 'документ', '', '', 'm', 'kb', 'world:society/70', 'kb', NULL),
  ('obj:eyewitness', 'object', 'очевидец', '', '', 'm', 'kb', 'world:society/70', 'kb', NULL),
  ('obj:interview', 'object', 'интервью', '', '', 'n', 'kb', 'world:society/70', 'kb', NULL),
  ('obj:misinformation', 'object', 'дезинформация', '', '', 'f', 'kb', 'world:society/70', 'kb', NULL),
  ('obj:rumor', 'object', 'слух', '', '', 'm', 'kb', 'world:society/70', 'kb', NULL),
  ('obj:objectivity', 'object', 'объективность', '', '', 'f', 'kb', 'world:society/70', 'kb', NULL),
  ('obj:anonymity', 'object', 'анонимность', '', '', 'f', 'kb', 'world:society/70', 'kb', NULL),
  ('obj:expert', 'object', 'эксперт', '', '', 'm', 'kb', 'world:society/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:fact', 'is_a', 'obj:information', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:opinion', 'is_a', 'obj:information', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:primary_source', 'is_a', 'obj:information_source', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:source_comparison', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:publication_date', 'is_a', 'obj:time', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:author', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:document', 'is_a', 'obj:text', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:document', 'is_a', 'obj:information_source', NULL, 2, 'kb', 'world:society/70', 'kb'),
  ('obj:eyewitness', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:interview', 'is_a', 'obj:dialogue', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:misinformation', 'is_a', 'obj:information', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:rumor', 'is_a', 'obj:information', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:objectivity', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:anonymity', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:expert', 'is_a', 'obj:specialist', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:fact', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:opinion', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:primary_source', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:source_comparison', 'used_for', 'act:understand_essence', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:author', 'can', 'act:write', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:document', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:eyewitness', 'can', 'act:see', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:eyewitness', 'can', 'act:talk', NULL, 2, 'kb', 'world:society/70', 'kb'),
  ('obj:interview', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:misinformation', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:rumor', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:expert', 'can', 'act:reason', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:expert', 'used_for', 'act:understand_essence', NULL, 2, 'kb', 'world:society/70', 'kb'),
  ('obj:citation_link', 'has_part', 'obj:publication_date', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:fact_checking', 'has_part', 'obj:source_comparison', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:information_source', 'has_quality', 'obj:objectivity', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:information_source', 'has_quality', 'obj:anonymity', NULL, 2, 'kb', 'world:society/70', 'kb'),
  ('obj:news', 'has_quality', 'obj:reliability', NULL, 1, 'kb', 'world:society/70', 'kb'),
  ('obj:newspaper', 'has_quality', 'obj:reliability', NULL, 1, 'kb', 'world:society/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:fact', 1, 'essential', 'is_a', 'obj:information', 'факт — сведение о событии или обстоятельстве, которое можно проверить и подтвердить', 'world:society/70'),
  ('obj:fact', 2, 'fact', 'fact', '', 'Факт подтверждают наблюдением, измерением, документом или свидетельством очевидцев.', 'world:society/70'),
  ('obj:fact', 3, 'fact', 'fact', '', 'Чтобы отличить факт от мнения, проверяют, можно ли утверждение подтвердить независимо от того, кто его высказал.', 'world:society/70'),
  ('obj:opinion', 1, 'essential', 'is_a', 'obj:information', 'мнение — взгляд человека на что-либо, который выражает его оценку и не обязательно подтверждён фактами', 'world:society/70'),
  ('obj:opinion', 2, 'fact', 'fact', '', 'Мнение может быть верным или ошибочным, поэтому его сверяют с фактами и другими мнениями.', 'world:society/70'),
  ('obj:primary_source', 1, 'essential', 'is_a', 'obj:information_source', 'первоисточник — источник информации, который содержит сведения из первых рук: от автора, очевидца или из подлинного документа', 'world:society/70'),
  ('obj:primary_source', 2, 'fact', 'fact', '', 'Первоисточником считают оригинал документа, запись беседы или отчёт об исследовании, а не их пересказ.', 'world:society/70'),
  ('obj:source_comparison', 1, 'essential', 'is_a', 'obj:activity', 'сравнение источников — сопоставление сведений из разных источников, чтобы найти расхождения и проверить их', 'world:society/70'),
  ('obj:source_comparison', 2, 'fact', 'fact', '', 'При сравнении источников смотрят, совпадают ли даты, имена, числа и кто первым сообщил сведения.', 'world:society/70'),
  ('obj:publication_date', 1, 'essential', 'is_a', 'obj:time', 'дата публикации — день, когда текст, книга или новость стали доступны читателям', 'world:society/70'),
  ('obj:publication_date', 2, 'fact', 'fact', '', 'По дате публикации судят, насколько сведения новы и что было известно к этому времени.', 'world:society/70'),
  ('obj:author', 1, 'essential', 'is_a', 'obj:human', 'автор — человек, который создал текст, рисунок, музыку или другое произведение', 'world:society/70'),
  ('obj:author', 2, 'fact', 'fact', '', 'В научной и новостной публикации указывают автора, чтобы читатель мог проверить сведения.', 'world:society/70'),
  ('obj:document', 1, 'essential', 'is_a', 'obj:text', 'документ — запись сведений на носителе, которую можно опознать по автору, дате или другим признакам', 'world:society/70'),
  ('obj:document', 2, 'fact', 'fact', '', 'Документами считают справки, договоры, отчёты, письма и записи измерений.', 'world:society/70'),
  ('obj:eyewitness', 1, 'essential', 'is_a', 'obj:human', 'очевидец — человек, который сам видел событие', 'world:society/70'),
  ('obj:eyewitness', 2, 'fact', 'fact', '', 'Рассказ очевидца считают первичным свидетельством, но он может быть неточным.', 'world:society/70'),
  ('obj:interview', 1, 'essential', 'is_a', 'obj:dialogue', 'интервью — разговор, в котором один человек задаёт вопросы, а другой отвечает', 'world:society/70'),
  ('obj:interview', 2, 'fact', 'fact', '', 'Записанное интервью считают источником, если указано, кто и когда его провёл.', 'world:society/70'),
  ('obj:misinformation', 1, 'essential', 'is_a', 'obj:information', 'дезинформация — распространение заведомо ложных сведений, чтобы ввести людей в заблуждение', 'world:society/70'),
  ('obj:misinformation', 2, 'fact', 'fact', '', 'Дезинформацию отличают от честной ошибки: ложные сведения распространяют намеренно.', 'world:society/70'),
  ('obj:rumor', 1, 'essential', 'is_a', 'obj:information', 'слух — сведение, которое передают от человека к человеку без подтверждённого источника', 'world:society/70'),
  ('obj:rumor', 2, 'fact', 'fact', '', 'Слух проверяют по первоисточнику, прежде чем считать его фактом.', 'world:society/70'),
  ('obj:objectivity', 1, 'essential', 'is_a', 'obj:feature', 'объективность — свойство изложения передавать сведения без личной оценки и пристрастия', 'world:society/70'),
  ('obj:objectivity', 2, 'fact', 'fact', '', 'Объективное изложение отделяет факты от мнений и указывает источники.', 'world:society/70'),
  ('obj:anonymity', 1, 'essential', 'is_a', 'obj:feature', 'анонимность — отсутствие имени автора или источника сведений', 'world:society/70'),
  ('obj:anonymity', 2, 'fact', 'fact', '', 'Анонимный источник повышает риск ошибки, поэтому его сведения проверяют по другим источникам.', 'world:society/70'),
  ('obj:expert', 1, 'essential', 'is_a', 'obj:specialist', 'эксперт — специалист, который глубоко знает свою область и даёт заключения по её вопросам', 'world:society/70'),
  ('obj:expert', 2, 'fact', 'fact', '', 'Заключение эксперта остаётся мнением специалиста, пока не подтверждено фактами и проверкой.', 'world:society/70');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society', 'obj:fact', 'world:society/70'),
  ('dom:society', 'obj:opinion', 'world:society/70'),
  ('dom:society', 'obj:primary_source', 'world:society/70'),
  ('dom:society', 'obj:source_comparison', 'world:society/70'),
  ('dom:society', 'obj:publication_date', 'world:society/70'),
  ('dom:society', 'obj:author', 'world:society/70'),
  ('dom:society', 'obj:document', 'world:society/70'),
  ('dom:society', 'obj:eyewitness', 'world:society/70'),
  ('dom:society', 'obj:interview', 'world:society/70'),
  ('dom:society', 'obj:misinformation', 'world:society/70'),
  ('dom:society', 'obj:rumor', 'world:society/70'),
  ('dom:society', 'obj:objectivity', 'world:society/70'),
  ('dom:society', 'obj:anonymity', 'world:society/70'),
  ('dom:society', 'obj:expert', 'world:society/70');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:society70_human_compares_sources', 'obj:human', 'sg', 'сравнивать/сравнить', 'источник:acc_pl', 0, NULL, 'world:society/70'),
  ('ev:society70_human_checks_fact', 'obj:human', 'sg', 'проверять/проверить', 'факт:acc_sg', 0, NULL, 'world:society/70'),
  ('ev:society70_fact_confirmed', 'obj:fact', 'sg', 'подтверждаться/подтвердиться', 'документ:ins_pl', 0, NULL, 'world:society/70'),
  ('ev:society70_rumor_spreads', 'obj:rumor', 'sg', 'распространяться/распространиться', '', 0, NULL, 'world:society/70'),
  ('ev:society70_misinformation_detected', 'obj:misinformation', 'sg', 'обнаруживаться/обнаружиться', '', 0, NULL, 'world:society/70');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:society70_rumor_spreads', 'ev:society70_human_checks_fact', 1, 'world:society/70'),
  ('ev:society70_human_checks_fact', 'ev:society70_human_compares_sources', 2, 'world:society/70'),
  ('ev:society70_human_checks_fact', 'ev:society70_fact_confirmed', 3, 'world:society/70'),
  ('ev:society70_human_checks_fact', 'ev:society70_misinformation_detected', 4, 'world:society/70');
