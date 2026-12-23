-- Право: понятия следующего уровня — процессуальные действия, документы, договоры и частные права.
-- Метка строк — world:law/170. Источники: Большая российская энциклопедия,
-- Гражданский, Уголовно-процессуальный и Гражданский процессуальный кодексы Российской Федерации.

DELETE FROM rita_concept WHERE source = 'world:law/170';
DELETE FROM rita_relation WHERE source = 'world:law/170';
DELETE FROM rita_essence WHERE source = 'world:law/170';
DELETE FROM rita_domain_member WHERE source = 'world:law/170';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:cassation', 'object', 'кассация', '', '', 'f', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:forensic_examination', 'object', 'экспертиза', 'судебный', '', 'f', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:accusation', 'object', 'обвинение', '', '', 'n', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:legal_defense', 'object', 'защита', 'правовой', '', 'f', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:prosecution', 'object', 'обвинение', 'государственный', '', 'n', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:investigation', 'object', 'расследование', 'уголовный', '', 'n', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:indictment', 'object', 'заключение', 'обвинительный', '', 'n', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:constitutional_complaint', 'object', 'жалоба', 'конституционный', '', 'f', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:property_right', 'object', 'право', 'вещный', '', 'n', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:civil_obligation', 'object', 'обязательство', 'гражданский', '', 'n', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:lease_contract', 'object', 'договор', 'арендный', '', 'm', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:sale_contract', 'object', 'договор', 'купля-продажа', '', 'm', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:power_of_attorney', 'object', 'доверенность', '', '', 'f', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:notarial_act', 'object', 'акт', 'нотариальный', '', 'm', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:legal_audit', 'object', 'аудит', 'правовой', '', 'm', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:conciliation_agreement', 'object', 'соглашение', 'примирительный', '', 'n', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:administrative_claim', 'object', 'иск', 'административный', '', 'm', 'kb', 'world:law/170', 'kb', NULL),
  ('obj:legal_protection', 'object', 'защита', 'судебный', '', 'f', 'kb', 'world:law/170', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:cassation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:forensic_examination', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:accusation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:legal_defense', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:prosecution', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:investigation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:indictment', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:constitutional_complaint', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:property_right', 'is_a', 'obj:human_right', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:civil_obligation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:lease_contract', 'is_a', 'obj:contract', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:sale_contract', 'is_a', 'obj:contract', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:power_of_attorney', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:notarial_act', 'is_a', 'obj:legal_act', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:legal_audit', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:conciliation_agreement', 'is_a', 'obj:contract', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:administrative_claim', 'is_a', 'obj:claim', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:legal_protection', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:investigation', 'has_part', 'obj:accusation', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:legal_defense', 'has_part', 'obj:legal_representative', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:lease_contract', 'has_part', 'obj:civil_obligation', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:sale_contract', 'has_part', 'obj:civil_obligation', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:conciliation_agreement', 'has_part', 'obj:civil_obligation', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:forensic_examination', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:legal_audit', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:legal_protection', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:cassation', 'part_of', 'obj:legal_proceeding', NULL, 1, 'kb', 'world:law/170', 'kb'),
  ('obj:administrative_claim', 'part_of', 'obj:legal_proceeding', NULL, 1, 'kb', 'world:law/170', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:cassation', 1, 'essential', 'is_a', 'obj:activity', 'кассация — проверка вступившего в силу судебного постановления судом кассационной инстанции', 'world:law/170 — Большая российская энциклопедия, статья «Кассация»'),
  ('obj:forensic_examination', 1, 'essential', 'is_a', 'obj:activity', 'судебная экспертиза — исследование специалистом объектов и обстоятельств для ответа на вопросы по делу', 'world:law/170 — Федеральный закон «О государственной судебно-экспертной деятельности»'),
  ('obj:accusation', 1, 'essential', 'is_a', 'obj:notion', 'обвинение — утверждение о совершении лицом деяния, запрещённого уголовным законом', 'world:law/170 — Уголовно-процессуальный кодекс Российской Федерации, статья 5'),
  ('obj:legal_defense', 1, 'essential', 'is_a', 'obj:activity', 'правовая защита — деятельность по охране и восстановлению нарушенных прав и законных интересов', 'world:law/170 — Большая российская энциклопедия, статья «Защита права»'),
  ('obj:prosecution', 1, 'essential', 'is_a', 'obj:activity', 'государственное обвинение — процессуальная деятельность прокурора по обоснованию обвинения в суде', 'world:law/170 — Уголовно-процессуальный кодекс Российской Федерации, статья 5'),
  ('obj:investigation', 1, 'essential', 'is_a', 'obj:activity', 'уголовный расследование — деятельность по собиранию и проверке доказательств преступления', 'world:law/170 — Уголовно-процессуальный кодекс Российской Федерации'),
  ('obj:indictment', 1, 'essential', 'is_a', 'obj:document', 'обвинительное заключение — процессуальный документ, в котором следователь формулирует обвинение и выводы расследования', 'world:law/170 — Уголовно-процессуальный кодекс Российской Федерации, статья 220'),
  ('obj:constitutional_complaint', 1, 'essential', 'is_a', 'obj:document', 'конституционная жалоба — обращение с просьбой проверить конституционность закона, применённого в конкретном деле', 'world:law/170 — Федеральный конституционный закон «О Конституционном Суде Российской Федерации»'),
  ('obj:property_right', 1, 'essential', 'is_a', 'obj:human_right', 'вещное право — право лица непосредственно владеть, пользоваться или распоряжаться вещью', 'world:law/170 — Большая российская энциклопедия, статья «Вещное право»'),
  ('obj:civil_obligation', 1, 'essential', 'is_a', 'obj:notion', 'гражданское обязательство — отношение, в котором одно лицо должно совершить действие или воздержаться от него в пользу другого лица', 'world:law/170 — Гражданский кодекс Российской Федерации, статья 307'),
  ('obj:lease_contract', 1, 'essential', 'is_a', 'obj:contract', 'арендный договор — соглашение, по которому имущество передают во временное владение или пользование за плату', 'world:law/170 — Гражданский кодекс Российской Федерации, статья 606'),
  ('obj:sale_contract', 1, 'essential', 'is_a', 'obj:contract', 'купля-продажа договор — соглашение, по которому продавец передаёт вещь в собственность покупателю за плату', 'world:law/170 — Гражданский кодекс Российской Федерации, статья 454'),
  ('obj:power_of_attorney', 1, 'essential', 'is_a', 'obj:document', 'доверенность — письменное уполномочие, выдаваемое одним лицом другому для представительства перед третьими лицами', 'world:law/170 — Гражданский кодекс Российской Федерации, статья 185'),
  ('obj:notarial_act', 1, 'essential', 'is_a', 'obj:legal_act', 'нотариальный акт — документ, оформляющий нотариальное действие и его юридический результат', 'world:law/170 — Основы законодательства Российской Федерации о нотариате'),
  ('obj:legal_audit', 1, 'essential', 'is_a', 'obj:activity', 'правовой аудит — проверка документов и деятельности организации на соответствие праву', 'world:law/170 — учебник правоведения'),
  ('obj:conciliation_agreement', 1, 'essential', 'is_a', 'obj:contract', 'примирительное соглашение — договор участников спора об условиях его прекращения', 'world:law/170 — Гражданский процессуальный кодекс Российской Федерации, статья 153.8'),
  ('obj:administrative_claim', 1, 'essential', 'is_a', 'obj:claim', 'административный иск — требование к суду о защите прав в отношениях с публичным органом или должностным лицом', 'world:law/170 — Кодекс административного судопроизводства Российской Федерации, статья 124'),
  ('obj:legal_protection', 1, 'essential', 'is_a', 'obj:activity', 'судебная защита — рассмотрение судом требования о восстановлении нарушенного права или интереса', 'world:law/170 — Конституция Российской Федерации, статья 46');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:cassation', 2, 'fact', 'fact', '', 'Кассационный суд проверяет законность судебного постановления в пределах своих полномочий.', 'world:law/170 — Гражданский процессуальный кодекс Российской Федерации'),
  ('obj:forensic_examination', 2, 'fact', 'fact', '', 'Заключение эксперта является одним из доказательств по делу и оценивается вместе с другими доказательствами.', 'world:law/170 — Гражданский процессуальный кодекс Российской Федерации, статья 86'),
  ('obj:lease_contract', 2, 'fact', 'fact', '', 'По договору аренды арендатор обязан вносить плату за пользование имуществом.', 'world:law/170 — Гражданский кодекс Российской Федерации, статья 614'),
  ('obj:sale_contract', 2, 'fact', 'fact', '', 'По договору купли-продажи покупатель обязан принять вещь и уплатить за неё цену.', 'world:law/170 — Гражданский кодекс Российской Федерации, статья 454'),
  ('obj:power_of_attorney', 2, 'fact', 'fact', '', 'Доверенность может быть выдана для совершения представителем определённых юридических действий.', 'world:law/170 — Гражданский кодекс Российской Федерации, статья 185');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.law', 'obj:cassation', 'world:law/170'),
  ('dom:science.law', 'obj:forensic_examination', 'world:law/170'),
  ('dom:science.law', 'obj:accusation', 'world:law/170'),
  ('dom:science.law', 'obj:legal_defense', 'world:law/170'),
  ('dom:science.law', 'obj:prosecution', 'world:law/170'),
  ('dom:science.law', 'obj:investigation', 'world:law/170'),
  ('dom:science.law', 'obj:indictment', 'world:law/170'),
  ('dom:science.law', 'obj:constitutional_complaint', 'world:law/170'),
  ('dom:science.law', 'obj:property_right', 'world:law/170'),
  ('dom:science.law', 'obj:civil_obligation', 'world:law/170'),
  ('dom:science.law', 'obj:lease_contract', 'world:law/170'),
  ('dom:science.law', 'obj:sale_contract', 'world:law/170'),
  ('dom:science.law', 'obj:power_of_attorney', 'world:law/170'),
  ('dom:science.law', 'obj:notarial_act', 'world:law/170'),
  ('dom:science.law', 'obj:legal_audit', 'world:law/170'),
  ('dom:science.law', 'obj:conciliation_agreement', 'world:law/170'),
  ('dom:science.law', 'obj:administrative_claim', 'world:law/170'),
  ('dom:science.law', 'obj:legal_protection', 'world:law/170');
