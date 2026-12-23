-- Право: участники дела, доказательства, решения и правовая ответственность.
-- Метка строк — world:law/20. Понятие суда уже хранится в kb:96-brain-systems.
-- Сведения: Большая российская энциклопедия, статьи «Свидетель», «Иск», «Доказательство»,
-- «Апелляция», «Юридическая ответственность»; учебник обществознания для средней школы.

DELETE FROM rita_concept WHERE source = 'world:law/20';
DELETE FROM rita_relation WHERE source = 'world:law/20';
DELETE FROM rita_essence WHERE source = 'world:law/20';
DELETE FROM rita_domain_member WHERE source = 'world:law/20';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:witness', 'object', 'свидетель', '', '', 'm', 'kb', 'world:law/20', 'kb', NULL),
  ('obj:plaintiff', 'object', 'истец', '', '', 'm', 'kb', 'world:law/20', 'kb', NULL),
  ('obj:defendant', 'object', 'ответчик', '', '', 'm', 'kb', 'world:law/20', 'kb', NULL),
  ('obj:verdict', 'object', 'приговор', '', '', 'm', 'kb', 'world:law/20', 'kb', NULL),
  ('obj:legal_evidence', 'object', 'доказательство', 'юридический', '', 'n', 'kb', 'world:law/20', 'kb', NULL),
  ('obj:claim', 'object', 'иск', '', '', 'm', 'kb', 'world:law/20', 'kb', NULL),
  ('obj:appeal', 'object', 'апелляция', '', '', 'f', 'kb', 'world:law/20', 'kb', NULL),
  ('obj:legal_proceeding', 'object', 'производство', 'судебный', '', 'n', 'kb', 'world:law/20', 'kb', NULL),
  ('obj:legal_responsibility', 'object', 'ответственность', 'юридический', '', 'f', 'kb', 'world:law/20', 'kb', NULL),
  ('obj:heir', 'object', 'наследник', '', '', 'm', 'kb', 'world:law/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:witness', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:plaintiff', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:defendant', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:verdict', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:legal_evidence', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:claim', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:appeal', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:legal_proceeding', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:legal_responsibility', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:heir', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:court', 'has_part', 'obj:judge', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:court', 'has_part', 'obj:lawyer', NULL, 2, 'kb', 'world:law/20', 'kb'),
  ('obj:court', 'has_part', 'obj:prosecutor', NULL, 3, 'kb', 'world:law/20', 'kb'),
  ('obj:legal_proceeding', 'has_part', 'obj:court', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:legal_proceeding', 'has_part', 'obj:witness', NULL, 2, 'kb', 'world:law/20', 'kb'),
  ('obj:legal_proceeding', 'has_part', 'obj:legal_evidence', NULL, 3, 'kb', 'world:law/20', 'kb'),
  ('obj:legal_proceeding', 'has_part', 'obj:verdict', NULL, 4, 'kb', 'world:law/20', 'kb'),
  ('obj:witness', 'part_of', 'obj:legal_proceeding', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:plaintiff', 'part_of', 'obj:legal_proceeding', NULL, 2, 'kb', 'world:law/20', 'kb'),
  ('obj:defendant', 'part_of', 'obj:legal_proceeding', NULL, 3, 'kb', 'world:law/20', 'kb'),
  ('obj:crime', 'has_quality', 'obj:legal_responsibility', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:offense', 'has_quality', 'obj:legal_responsibility', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:inheritance', 'has_part', 'obj:heir', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:claim', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:appeal', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/20', 'kb'),
  ('obj:legal_evidence', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:witness', 1, 'essential', 'is_a', 'obj:human', 'свидетель — человек, которому известны обстоятельства дела и который сообщает о них уполномоченному органу', 'world:law/20'),
  ('obj:witness', 2, 'fact', 'fact', '', 'Свидетель сообщает сведения об обстоятельствах, которые он воспринимал лично.', 'world:law/20'),
  ('obj:plaintiff', 1, 'essential', 'is_a', 'obj:human', 'истец — участник дела, который обращается в суд для защиты своего права или интереса', 'world:law/20'),
  ('obj:plaintiff', 2, 'fact', 'fact', '', 'Истец излагает в иске своё требование к ответчику.', 'world:law/20'),
  ('obj:defendant', 1, 'essential', 'is_a', 'obj:human', 'ответчик — участник дела, к которому истец предъявляет требование', 'world:law/20'),
  ('obj:defendant', 2, 'fact', 'fact', '', 'Ответчик может представить суду возражения и доказательства.', 'world:law/20'),
  ('obj:verdict', 1, 'essential', 'is_a', 'obj:document', 'приговор — решение суда по уголовному делу о виновности или невиновности подсудимого и о последствиях этого решения', 'world:law/20'),
  ('obj:verdict', 2, 'fact', 'fact', '', 'Приговор выносит суд после рассмотрения доказательств и доводов участников дела.', 'world:law/20'),
  ('obj:legal_evidence', 1, 'essential', 'is_a', 'obj:thing', 'юридическое доказательство — сведения или предмет, с помощью которого устанавливают обстоятельства дела', 'world:law/20'),
  ('obj:legal_evidence', 2, 'fact', 'fact', '', 'Суд оценивает относимость, допустимость и достоверность юридических доказательств.', 'world:law/20'),
  ('obj:claim', 1, 'essential', 'is_a', 'obj:notion', 'иск — требование заинтересованного лица к суду о защите нарушенного или оспариваемого права', 'world:law/20'),
  ('obj:claim', 2, 'fact', 'fact', '', 'В иске указывают требование истца и обстоятельства, на которых оно основано.', 'world:law/20'),
  ('obj:appeal', 1, 'essential', 'is_a', 'obj:activity', 'апелляция — обжалование решения суда в суде вышестоящей инстанции до его окончательного пересмотра', 'world:law/20'),
  ('obj:appeal', 2, 'fact', 'fact', '', 'Апелляция позволяет проверить решение суда и доводы участников дела.', 'world:law/20'),
  ('obj:legal_proceeding', 1, 'essential', 'is_a', 'obj:activity', 'судебное производство — установленный законом порядок рассмотрения дела судом', 'world:law/20'),
  ('obj:legal_proceeding', 2, 'fact', 'fact', '', 'Судебное производство включает рассмотрение требований, доказательств и решения суда.', 'world:law/20'),
  ('obj:legal_responsibility', 1, 'essential', 'is_a', 'obj:notion', 'юридическая ответственность — обязанность нарушителя претерпеть предусмотренные законом неблагоприятные последствия', 'world:law/20'),
  ('obj:legal_responsibility', 2, 'fact', 'fact', '', 'Юридическая ответственность наступает при наличии правонарушения и применяется по правилам закона.', 'world:law/20'),
  ('obj:heir', 1, 'essential', 'is_a', 'obj:human', 'наследник — человек или организация, к которым переходит наследство', 'world:law/20'),
  ('obj:heir', 2, 'fact', 'fact', '', 'Наследник приобретает наследство по завещанию или по закону.', 'world:law/20');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.law', 'obj:witness', 'world:law/20'),
  ('dom:science.law', 'obj:plaintiff', 'world:law/20'),
  ('dom:science.law', 'obj:defendant', 'world:law/20'),
  ('dom:science.law', 'obj:verdict', 'world:law/20'),
  ('dom:science.law', 'obj:legal_evidence', 'world:law/20'),
  ('dom:science.law', 'obj:claim', 'world:law/20'),
  ('dom:science.law', 'obj:appeal', 'world:law/20'),
  ('dom:science.law', 'obj:legal_proceeding', 'world:law/20'),
  ('dom:science.law', 'obj:legal_responsibility', 'world:law/20'),
  ('dom:science.law', 'obj:heir', 'world:law/20');
