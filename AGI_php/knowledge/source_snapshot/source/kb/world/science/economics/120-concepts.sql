-- Экономика: понятия следующего уровня, раунд 14, задача 2.
-- Метка строк — source = 'world:economics/120'. Источники: Большая российская
-- энциклопедия, статьи «Излишек потребителя», «Рынок», «Центральный банк»,
-- «Человеческий капитал», «Добавленная стоимость»; учебник «Обществознание», 8 класс.

DELETE FROM rita_concept WHERE source = 'world:economics/120';
DELETE FROM rita_relation WHERE source = 'world:economics/120';
DELETE FROM rita_essence WHERE source = 'world:economics/120';
DELETE FROM rita_domain_member WHERE source = 'world:economics/120';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:consumer_surplus', 'object', 'излишек', 'потребительский', '', 'm', 'kb', 'world:economics/120', 'kb', NULL),
  ('obj:producer_surplus', 'object', 'излишек', 'производительский', '', 'm', 'kb', 'world:economics/120', 'kb', NULL),
  ('obj:price_ceiling', 'object', 'предел', 'ценовой', '', 'm', 'kb', 'world:economics/120', 'kb', NULL),
  ('obj:price_floor', 'object', 'минимум', 'ценовой', '', 'm', 'kb', 'world:economics/120', 'kb', NULL),
  ('obj:market_failure', 'object', 'несостоятельность', 'рыночный', '', 'f', 'kb', 'world:economics/120', 'kb', NULL),
  ('obj:central_bank', 'object', 'банк', 'центральный', '', 'm', 'kb', 'world:economics/120', 'kb', NULL),
  ('obj:financial_market', 'object', 'рынок', 'финансовый', '', 'm', 'kb', 'world:economics/120', 'kb', NULL),
  ('obj:stock_exchange', 'object', 'биржа', 'фондовый', '', 'f', 'kb', 'world:economics/120', 'kb', NULL),
  ('obj:human_capital', 'object', 'капитал', 'человеческий', '', 'm', 'kb', 'world:economics/120', 'kb', NULL),
  ('obj:value_added', 'object', 'стоимость', 'добавленный', '', 'f', 'kb', 'world:economics/120', 'kb', NULL),
  ('obj:national_debt', 'object', 'долг', 'государственный', '', 'm', 'kb', 'world:economics/120', 'kb', NULL),
  ('obj:economic_sector', 'object', 'сектор', 'экономический', '', 'm', 'kb', 'world:economics/120', 'kb', NULL),
  ('obj:gross_national_product', 'object', 'продукт', 'валовой национальный', '', 'm', 'kb', 'world:economics/120', 'kb', NULL),
  ('obj:financial_asset', 'object', 'актив', 'финансовый', '', 'm', 'kb', 'world:economics/120', 'kb', NULL),
  ('obj:insurance', 'object', 'страхование', '', '', 'n', 'kb', 'world:economics/120', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:consumer_surplus', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:producer_surplus', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:price_ceiling', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:price_floor', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:market_failure', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:central_bank', 'is_a', 'obj:enterprise', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:financial_market', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:stock_exchange', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:human_capital', 'is_a', 'obj:capital_economic', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:value_added', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:national_debt', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:economic_sector', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:gross_national_product', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:financial_asset', 'is_a', 'obj:thing', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:insurance', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/120', 'kb');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:consumer_surplus', 'part_of', 'obj:market', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:producer_surplus', 'part_of', 'obj:market', NULL, 2, 'kb', 'world:economics/120', 'kb'),
  ('obj:price_ceiling', 'part_of', 'obj:market', NULL, 3, 'kb', 'world:economics/120', 'kb'),
  ('obj:price_floor', 'part_of', 'obj:market', NULL, 4, 'kb', 'world:economics/120', 'kb'),
  ('obj:market_failure', 'part_of', 'obj:economics', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:central_bank', 'part_of', 'obj:economics', NULL, 2, 'kb', 'world:economics/120', 'kb'),
  ('obj:financial_market', 'part_of', 'obj:market', NULL, 5, 'kb', 'world:economics/120', 'kb'),
  ('obj:stock_exchange', 'part_of', 'obj:financial_market', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:human_capital', 'part_of', 'obj:economics', NULL, 3, 'kb', 'world:economics/120', 'kb'),
  ('obj:value_added', 'part_of', 'obj:production', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:national_debt', 'part_of', 'obj:economics', NULL, 4, 'kb', 'world:economics/120', 'kb'),
  ('obj:economic_sector', 'part_of', 'obj:economics', NULL, 5, 'kb', 'world:economics/120', 'kb'),
  ('obj:gross_national_product', 'part_of', 'obj:economics', NULL, 6, 'kb', 'world:economics/120', 'kb'),
  ('obj:financial_asset', 'part_of', 'obj:financial_market', NULL, 2, 'kb', 'world:economics/120', 'kb'),
  ('obj:insurance', 'part_of', 'obj:economics', NULL, 7, 'kb', 'world:economics/120', 'kb'),
  ('obj:central_bank', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:stock_exchange', 'used_for', 'act:buy', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:human_capital', 'used_for', 'act:work', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:financial_asset', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:insurance', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:financial_market', 'has_part', 'obj:stock_exchange', NULL, 1, 'kb', 'world:economics/120', 'kb'),
  ('obj:financial_market', 'has_part', 'obj:financial_asset', NULL, 2, 'kb', 'world:economics/120', 'kb'),
  ('obj:gross_national_product', 'has_part', 'obj:value_added', NULL, 1, 'kb', 'world:economics/120', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:consumer_surplus', 1, 'essential', 'is_a', 'obj:quantity', 'потребительский излишек — разница между максимальной ценой, которую покупатель готов заплатить, и фактической ценой покупки', 'world:economics/120'),
  ('obj:consumer_surplus', 2, 'fact', 'fact', '', 'Потребительский излишек показывает выгоду покупателя от сделки по цене ниже его готовности платить.', 'world:economics/120'),
  ('obj:producer_surplus', 1, 'essential', 'is_a', 'obj:quantity', 'производительский излишек — разница между фактической ценой продажи и минимальной ценой, по которой продавец готов продать товар', 'world:economics/120'),
  ('obj:producer_surplus', 2, 'fact', 'fact', '', 'Производительский излишек показывает выгоду продавца от сделки по цене выше минимально приемлемой.', 'world:economics/120'),
  ('obj:price_ceiling', 1, 'essential', 'is_a', 'obj:quantity', 'ценовой предел — установленная верхняя граница цены товара или услуги', 'world:economics/120'),
  ('obj:price_ceiling', 2, 'fact', 'fact', '', 'Обязательный ценовой предел ниже равновесной цены может вызвать дефицит товара.', 'world:economics/120'),
  ('obj:price_floor', 1, 'essential', 'is_a', 'obj:quantity', 'ценовой минимум — установленная нижняя граница цены товара или услуги', 'world:economics/120'),
  ('obj:price_floor', 2, 'fact', 'fact', '', 'Обязательный ценовой минимум выше равновесной цены может вызвать избыток предложения.', 'world:economics/120'),
  ('obj:market_failure', 1, 'essential', 'is_a', 'obj:notion', 'рыночная несостоятельность — ситуация, в которой рынок не обеспечивает эффективное распределение ресурсов', 'world:economics/120'),
  ('obj:market_failure', 2, 'fact', 'fact', '', 'Внешние эффекты и общественные блага могут быть причинами рыночной несостоятельности.', 'world:economics/120'),
  ('obj:central_bank', 1, 'essential', 'is_a', 'obj:enterprise', 'центральный банк — учреждение, которое проводит денежно-кредитную политику и организует денежное обращение страны', 'world:economics/120'),
  ('obj:central_bank', 2, 'fact', 'fact', '', 'Центральный банк может устанавливать ключевую процентную ставку и выпускать деньги.', 'world:economics/120'),
  ('obj:financial_market', 1, 'essential', 'is_a', 'obj:place', 'финансовый рынок — рынок, на котором обращаются деньги и финансовые активы', 'world:economics/120'),
  ('obj:financial_market', 2, 'fact', 'fact', '', 'На финансовом рынке участники привлекают и размещают денежные средства.', 'world:economics/120'),
  ('obj:stock_exchange', 1, 'essential', 'is_a', 'obj:place', 'фондовая биржа — организованный рынок, на котором заключают сделки с ценными бумагами', 'world:economics/120'),
  ('obj:stock_exchange', 2, 'fact', 'fact', '', 'На фондовой бирже цена ценной бумаги изменяется под влиянием спроса и предложения.', 'world:economics/120'),
  ('obj:human_capital', 1, 'essential', 'is_a', 'obj:capital_economic', 'человеческий капитал — знания, навыки, опыт и здоровье человека, которые помогают создавать доход и результат', 'world:economics/120'),
  ('obj:human_capital', 2, 'fact', 'fact', '', 'Образование и опыт могут увеличивать человеческий капитал.', 'world:economics/120'),
  ('obj:value_added', 1, 'essential', 'is_a', 'obj:quantity', 'добавленная стоимость — стоимость, созданная на отдельной стадии производства сверх стоимости использованных промежуточных товаров', 'world:economics/120'),
  ('obj:value_added', 2, 'fact', 'fact', '', 'Сумма добавленной стоимости по отраслям используется при расчёте валового внутреннего продукта.', 'world:economics/120'),
  ('obj:national_debt', 1, 'essential', 'is_a', 'obj:quantity', 'государственный долг — совокупность долговых обязательств государства', 'world:economics/120'),
  ('obj:national_debt', 2, 'fact', 'fact', '', 'Государственный долг может возникать при заимствованиях для финансирования расходов бюджета.', 'world:economics/120'),
  ('obj:economic_sector', 1, 'essential', 'is_a', 'obj:notion', 'экономический сектор — часть экономики, объединяющая виды деятельности с общим назначением или результатом', 'world:economics/120'),
  ('obj:economic_sector', 2, 'fact', 'fact', '', 'К экономическим секторам относят сельское хозяйство, промышленность и услуги.', 'world:economics/120'),
  ('obj:gross_national_product', 1, 'essential', 'is_a', 'obj:quantity', 'валовой национальный продукт — стоимость конечных товаров и услуг, произведённых факторами производства страны за период', 'world:economics/120'),
  ('obj:gross_national_product', 2, 'fact', 'fact', '', 'Валовой национальный продукт учитывает доходы факторов производства страны, в том числе полученные за рубежом.', 'world:economics/120'),
  ('obj:financial_asset', 1, 'essential', 'is_a', 'obj:thing', 'финансовый актив — право или требование, от которого владелец ожидает денежный доход или другую экономическую выгоду', 'world:economics/120'),
  ('obj:financial_asset', 2, 'fact', 'fact', '', 'Деньги, акции и облигации относятся к финансовым активам.', 'world:economics/120'),
  ('obj:insurance', 1, 'essential', 'is_a', 'obj:activity', 'страхование — способ защиты имущественных интересов при наступлении предусмотренного события за счёт страховых взносов', 'world:economics/120'),
  ('obj:insurance', 2, 'fact', 'fact', '', 'Страхование распределяет финансовые последствия риска между участниками страховой системы.', 'world:economics/120');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:consumer_surplus', 'world:economics/120'),
  ('dom:science.economics', 'obj:producer_surplus', 'world:economics/120'),
  ('dom:science.economics', 'obj:price_ceiling', 'world:economics/120'),
  ('dom:science.economics', 'obj:price_floor', 'world:economics/120'),
  ('dom:science.economics', 'obj:market_failure', 'world:economics/120'),
  ('dom:science.economics', 'obj:central_bank', 'world:economics/120'),
  ('dom:science.economics', 'obj:financial_market', 'world:economics/120'),
  ('dom:science.economics', 'obj:stock_exchange', 'world:economics/120'),
  ('dom:science.economics', 'obj:human_capital', 'world:economics/120'),
  ('dom:science.economics', 'obj:value_added', 'world:economics/120'),
  ('dom:science.economics', 'obj:national_debt', 'world:economics/120'),
  ('dom:science.economics', 'obj:economic_sector', 'world:economics/120'),
  ('dom:science.economics', 'obj:gross_national_product', 'world:economics/120'),
  ('dom:science.economics', 'obj:financial_asset', 'world:economics/120'),
  ('dom:science.economics', 'obj:insurance', 'world:economics/120');
