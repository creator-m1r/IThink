-- Экономика: финансовые институты и инструменты, задача lw-economics-43.
-- Метка строк — source = 'world:economics/620'.

DELETE FROM rita_concept WHERE source = 'world:economics/620';
DELETE FROM rita_relation WHERE source = 'world:economics/620';
DELETE FROM rita_essence WHERE source = 'world:economics/620';
DELETE FROM rita_domain_member WHERE source = 'world:economics/620';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:deposit_insurance', 'object', 'страхование', 'вклад', '', 'n', 'kb', 'world:economics/620', 'kb', NULL),
  ('obj:capital_adequacy', 'object', 'достаточность', 'капитальный', '', 'f', 'kb', 'world:economics/620', 'kb', NULL),
  ('obj:systemic_risk', 'object', 'риск', 'системный', '', 'm', 'kb', 'world:economics/620', 'kb', NULL),
  ('obj:yield_curve', 'object', 'кривая', 'доходный', '', 'f', 'kb', 'world:economics/620', 'kb', NULL),
  ('obj:bond_security', 'object', 'бумага', 'облигационный ценный', '', 'f', 'kb', 'world:economics/620', 'kb', NULL),
  ('obj:share_security', 'object', 'бумага', 'долевой ценный', '', 'f', 'kb', 'world:economics/620', 'kb', NULL),
  ('obj:derivative_security', 'object', 'инструмент', 'производный финансовый', '', 'm', 'kb', 'world:economics/620', 'kb', NULL),
  ('obj:insurance_market', 'object', 'рынок', 'страховой', '', 'm', 'kb', 'world:economics/620', 'kb', NULL),
  ('obj:maturity_transformation', 'object', 'преобразование', 'срочный', '', 'n', 'kb', 'world:economics/620', 'kb', NULL),
  ('obj:shadow_banking', 'object', 'посредничество', 'теневой финансовый', '', 'n', 'kb', 'world:economics/620', 'kb', NULL),
  ('obj:financial_inclusion', 'object', 'включённость', 'финансовый', '', 'f', 'kb', 'world:economics/620', 'kb', NULL),
  ('obj:sovereign_bond', 'object', 'облигация', 'государственный', '', 'f', 'kb', 'world:economics/620', 'kb', NULL),
  ('obj:private_equity', 'object', 'капитал', 'частный инвестиционный', '', 'm', 'kb', 'world:economics/620', 'kb', NULL),
  ('obj:crowdfunding', 'object', 'финансирование', 'краудфандинговый', '', 'n', 'kb', 'world:economics/620', 'kb', NULL),
  ('obj:banking_crisis', 'object', 'кризис', 'банковский', '', 'm', 'kb', 'world:economics/620', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:deposit_insurance', 'is_a', 'obj:insurance', NULL, 1, 'kb', 'world:economics/620', 'kb'),
  ('obj:capital_adequacy', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/620', 'kb'),
  ('obj:systemic_risk', 'is_a', 'obj:risk', NULL, 1, 'kb', 'world:economics/620', 'kb'),
  ('obj:yield_curve', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/620', 'kb'),
  ('obj:bond_security', 'is_a', 'obj:financial_asset', NULL, 1, 'kb', 'world:economics/620', 'kb'),
  ('obj:share_security', 'is_a', 'obj:financial_asset', NULL, 1, 'kb', 'world:economics/620', 'kb'),
  ('obj:derivative_security', 'is_a', 'obj:financial_asset', NULL, 1, 'kb', 'world:economics/620', 'kb'),
  ('obj:insurance_market', 'is_a', 'obj:market', NULL, 1, 'kb', 'world:economics/620', 'kb'),
  ('obj:maturity_transformation', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/620', 'kb'),
  ('obj:shadow_banking', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/620', 'kb'),
  ('obj:financial_inclusion', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/620', 'kb'),
  ('obj:sovereign_bond', 'is_a', 'obj:bond_security', NULL, 1, 'kb', 'world:economics/620', 'kb'),
  ('obj:private_equity', 'is_a', 'obj:capital_economic', NULL, 1, 'kb', 'world:economics/620', 'kb'),
  ('obj:crowdfunding', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/620', 'kb'),
  ('obj:banking_crisis', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/620', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:deposit_insurance', 1, 'essential', 'is_a', 'obj:insurance', 'страхование вкладов — система защиты вкладчиков от потери застрахованной суммы при неплатёжеспособности банка.', 'world:economics/620'),
  ('obj:deposit_insurance', 2, 'fact', 'fact', '', 'Страхование вкладов может уменьшать риск массового изъятия вкладов.', 'world:economics/620'),
  ('obj:capital_adequacy', 1, 'essential', 'is_a', 'obj:quantity', 'Капитальная достаточность — отношение капитала банка к его взвешенным по риску активам.', 'world:economics/620'),
  ('obj:capital_adequacy', 2, 'fact', 'fact', '', 'Более высокая капитальная достаточность увеличивает способность банка покрывать убытки.', 'world:economics/620'),
  ('obj:systemic_risk', 1, 'essential', 'is_a', 'obj:risk', 'Системный риск — риск нарушения работы финансовой системы с последствиями для многих её участников.', 'world:economics/620'),
  ('obj:systemic_risk', 2, 'fact', 'fact', '', 'Проблемы крупного финансового посредника могут распространяться на другие организации.', 'world:economics/620'),
  ('obj:yield_curve', 1, 'essential', 'is_a', 'obj:quantity', 'Кривая доходности — график зависимости доходности долговых инструментов от срока до погашения.', 'world:economics/620'),
  ('obj:yield_curve', 2, 'fact', 'fact', '', 'Наклон кривой доходности показывает различие доходностей кратких и длительных сроков.', 'world:economics/620'),
  ('obj:bond_security', 1, 'essential', 'is_a', 'obj:financial_asset', 'Облигационная ценная бумага — долговой инструмент, подтверждающий обязательство эмитента перед владельцем.', 'world:economics/620'),
  ('obj:bond_security', 2, 'fact', 'fact', '', 'Владелец облигации обычно получает выплаты по условиям выпуска.', 'world:economics/620'),
  ('obj:share_security', 1, 'essential', 'is_a', 'obj:financial_asset', 'Долевая ценная бумага — инструмент, удостоверяющий долю владельца в капитале организации.', 'world:economics/620'),
  ('obj:share_security', 2, 'fact', 'fact', '', 'Доход владельца долевой ценной бумаги может зависеть от прибыли и рыночной цены.', 'world:economics/620'),
  ('obj:derivative_security', 1, 'essential', 'is_a', 'obj:financial_asset', 'Производный финансовый инструмент — инструмент, стоимость которого зависит от базового актива или показателя.', 'world:economics/620'),
  ('obj:derivative_security', 2, 'fact', 'fact', '', 'Производные инструменты используют для страхования ценового риска и для спекулятивных сделок.', 'world:economics/620'),
  ('obj:insurance_market', 1, 'essential', 'is_a', 'obj:market', 'Страховой рынок — рынок, на котором страховщики и страхователи заключают договоры защиты от рисков.', 'world:economics/620'),
  ('obj:insurance_market', 2, 'fact', 'fact', '', 'Страхователь уплачивает взнос в обмен на право на страховую выплату при предусмотренном событии.', 'world:economics/620'),
  ('obj:maturity_transformation', 1, 'essential', 'is_a', 'obj:activity', 'Преобразование сроков — деятельность посредника по финансированию долгих требований краткосрочными обязательствами.', 'world:economics/620'),
  ('obj:maturity_transformation', 2, 'fact', 'fact', '', 'Преобразование сроков создаёт риск, если краткосрочные обязательства требуют погашения раньше долгих активов.', 'world:economics/620'),
  ('obj:shadow_banking', 1, 'essential', 'is_a', 'obj:activity', 'Теневое финансовое посредничество — предоставление финансовых услуг организациями вне обычной банковской системы.', 'world:economics/620'),
  ('obj:shadow_banking', 2, 'fact', 'fact', '', 'Теневое финансовое посредничество может выполнять функции кредитования и перераспределения риска.', 'world:economics/620'),
  ('obj:financial_inclusion', 1, 'essential', 'is_a', 'obj:notion', 'Финансовая включённость — доступ людей и предприятий к полезным и доступным финансовым услугам.', 'world:economics/620'),
  ('obj:financial_inclusion', 2, 'fact', 'fact', '', 'Финансовая включённость облегчает использование платежей, сбережений и кредитов.', 'world:economics/620'),
  ('obj:sovereign_bond', 1, 'essential', 'is_a', 'obj:bond_security', 'Государственная облигация — облигационная ценная бумага, выпущенная государством для привлечения заёмных средств.', 'world:economics/620'),
  ('obj:sovereign_bond', 2, 'fact', 'fact', '', 'Доходность государственной облигации зависит от срока, условий выпуска и оценки риска государства.', 'world:economics/620'),
  ('obj:private_equity', 1, 'essential', 'is_a', 'obj:capital_economic', 'Частный инвестиционный капитал — средства, вложенные в долю компании, акции которой не обращаются на открытом рынке.', 'world:economics/620'),
  ('obj:private_equity', 2, 'fact', 'fact', '', 'Инвестор частного капитала обычно участвует в управлении или изменении стратегии компании.', 'world:economics/620'),
  ('obj:crowdfunding', 1, 'essential', 'is_a', 'obj:activity', 'Краудфандинговое финансирование — привлечение небольших взносов от большого числа участников через специальную платформу.', 'world:economics/620'),
  ('obj:crowdfunding', 2, 'fact', 'fact', '', 'Краудфандинг может финансировать проекты через пожертвования, займы или долевое участие.', 'world:economics/620'),
  ('obj:banking_crisis', 1, 'essential', 'is_a', 'obj:notion', 'Банковский кризис — состояние банковской системы с массовыми проблемами ликвидности или платёжеспособности.', 'world:economics/620'),
  ('obj:banking_crisis', 2, 'fact', 'fact', '', 'Банковский кризис может сокращать кредитование и ухудшать экономическую активность.', 'world:economics/620');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:deposit_insurance', 'world:economics/620'),
  ('dom:science.economics', 'obj:capital_adequacy', 'world:economics/620'),
  ('dom:science.economics', 'obj:systemic_risk', 'world:economics/620'),
  ('dom:science.economics', 'obj:yield_curve', 'world:economics/620'),
  ('dom:science.economics', 'obj:bond_security', 'world:economics/620'),
  ('dom:science.economics', 'obj:share_security', 'world:economics/620'),
  ('dom:science.economics', 'obj:derivative_security', 'world:economics/620'),
  ('dom:science.economics', 'obj:insurance_market', 'world:economics/620'),
  ('dom:science.economics', 'obj:maturity_transformation', 'world:economics/620'),
  ('dom:science.economics', 'obj:shadow_banking', 'world:economics/620'),
  ('dom:science.economics', 'obj:financial_inclusion', 'world:economics/620'),
  ('dom:science.economics', 'obj:sovereign_bond', 'world:economics/620'),
  ('dom:science.economics', 'obj:private_equity', 'world:economics/620'),
  ('dom:science.economics', 'obj:crowdfunding', 'world:economics/620'),
  ('dom:science.economics', 'obj:banking_crisis', 'world:economics/620');
