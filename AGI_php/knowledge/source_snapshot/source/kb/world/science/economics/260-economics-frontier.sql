-- Экономика: новые понятия микроэкономики, макроэкономики и международной экономики, задача lw-economics-7.
-- Метка строк — source = 'world:economics/260'.

DELETE FROM rita_concept WHERE source = 'world:economics/260';
DELETE FROM rita_relation WHERE source = 'world:economics/260';
DELETE FROM rita_essence WHERE source = 'world:economics/260';
DELETE FROM rita_domain_member WHERE source = 'world:economics/260';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:information_asymmetry', 'object', 'асимметрия', 'информационный', '', 'f', 'kb', 'world:economics/260', 'kb', NULL),
  ('obj:public_debt', 'object', 'долг', 'государственный', '', 'm', 'kb', 'world:economics/260', 'kb', NULL),
  ('obj:nominal_interest_rate', 'object', 'ставка', 'номинальный процентный', '', 'f', 'kb', 'world:economics/260', 'kb', NULL),
  ('obj:inflation_expectation', 'object', 'ожидание', 'инфляционный', '', 'n', 'kb', 'world:economics/260', 'kb', NULL),
  ('obj:tax_incidence', 'object', 'переложение', 'налоговый', '', 'n', 'kb', 'world:economics/260', 'kb', NULL),
  ('obj:transaction_cost', 'object', 'издержка', 'трансакционный', '', 'f', 'kb', 'world:economics/260', 'kb', NULL),
  ('obj:moral_hazard', 'object', 'риск', 'моральный', '', 'm', 'kb', 'world:economics/260', 'kb', NULL),
  ('obj:adverse_selection', 'object', 'отбор', 'неблагоприятный', '', 'm', 'kb', 'world:economics/260', 'kb', NULL),
  ('obj:natural_monopoly', 'object', 'монополия', 'естественный', '', 'f', 'kb', 'world:economics/260', 'kb', NULL),
  ('obj:cartel', 'object', 'картель', '', '', 'm', 'kb', 'world:economics/260', 'kb', NULL),
  ('obj:absolute_advantage', 'object', 'преимущество', 'абсолютный', '', 'n', 'kb', 'world:economics/260', 'kb', NULL),
  ('obj:economic_rent', 'object', 'рента', 'экономический', '', 'f', 'kb', 'world:economics/260', 'kb', NULL),
  ('obj:currency_union', 'object', 'союз', 'валютный', '', 'm', 'kb', 'world:economics/260', 'kb', NULL),
  ('obj:labor_productivity', 'object', 'производительность', 'трудовой', '', 'f', 'kb', 'world:economics/260', 'kb', NULL),
  ('obj:capital_stock', 'object', 'запас', 'капитальный', '', 'm', 'kb', 'world:economics/260', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:information_asymmetry', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:public_debt', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:nominal_interest_rate', 'is_a', 'obj:interest_rate', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:inflation_expectation', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:tax_incidence', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:transaction_cost', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:moral_hazard', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:adverse_selection', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:natural_monopoly', 'is_a', 'obj:monopoly', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:cartel', 'is_a', 'obj:market_structure', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:absolute_advantage', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:economic_rent', 'is_a', 'obj:income', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:currency_union', 'is_a', 'obj:currency', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:labor_productivity', 'is_a', 'obj:productivity', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:capital_stock', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:nominal_interest_rate', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:tax_incidence', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:transaction_cost', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:labor_productivity', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/260', 'kb'),
  ('obj:capital_stock', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/260', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:information_asymmetry', 1, 'essential', 'is_a', 'obj:notion', 'Информационная асимметрия — неравное распределение сведений о сделке между её участниками.', 'world:economics/260'),
  ('obj:public_debt', 1, 'essential', 'is_a', 'obj:quantity', 'Государственный долг — совокупность долговых обязательств государства.', 'world:economics/260'),
  ('obj:nominal_interest_rate', 1, 'essential', 'is_a', 'obj:interest_rate', 'Номинальная процентная ставка — процентная ставка без поправки на изменение уровня цен.', 'world:economics/260'),
  ('obj:inflation_expectation', 1, 'essential', 'is_a', 'obj:notion', 'Инфляционное ожидание — предполагаемое участниками экономики будущее изменение общего уровня цен.', 'world:economics/260'),
  ('obj:tax_incidence', 1, 'essential', 'is_a', 'obj:notion', 'Налоговое переложение — распределение фактического бремени налога между покупателями и продавцами.', 'world:economics/260'),
  ('obj:transaction_cost', 1, 'essential', 'is_a', 'obj:quantity', 'Трансакционная издержка — затрата ресурсов на поиск информации, заключение и исполнение сделки.', 'world:economics/260'),
  ('obj:moral_hazard', 1, 'essential', 'is_a', 'obj:notion', 'Моральный риск — изменение поведения участника после заключения договора из-за неполного наблюдения за его действиями.', 'world:economics/260'),
  ('obj:adverse_selection', 1, 'essential', 'is_a', 'obj:notion', 'Неблагоприятный отбор — возникновение состава участников сделки из-за неравной информации до заключения договора.', 'world:economics/260'),
  ('obj:natural_monopoly', 1, 'essential', 'is_a', 'obj:monopoly', 'Естественная монополия — монополия, при которой один поставщик обслуживает рынок с меньшими средними издержками, чем несколько поставщиков.', 'world:economics/260'),
  ('obj:cartel', 1, 'essential', 'is_a', 'obj:market_structure', 'Картель — соглашение независимых участников рынка о согласовании цен, объёмов или других условий конкуренции.', 'world:economics/260'),
  ('obj:absolute_advantage', 1, 'essential', 'is_a', 'obj:notion', 'Абсолютное преимущество — способность производить товар с меньшими затратами ресурсов, чем другой производитель.', 'world:economics/260'),
  ('obj:economic_rent', 1, 'essential', 'is_a', 'obj:income', 'Экономическая рента — доход сверх минимальной суммы, необходимой для привлечения ресурса к использованию.', 'world:economics/260'),
  ('obj:currency_union', 1, 'essential', 'is_a', 'obj:currency', 'Валютный союз — объединение стран с общей валютой или согласованной денежной системой.', 'world:economics/260'),
  ('obj:labor_productivity', 1, 'essential', 'is_a', 'obj:productivity', 'Трудовая производительность — объём выпуска продукции или услуг на единицу затраченного труда.', 'world:economics/260'),
  ('obj:capital_stock', 1, 'essential', 'is_a', 'obj:quantity', 'Капитальный запас — накопленный объём произведённых средств производства, используемых для выпуска товаров и услуг.', 'world:economics/260'),
  ('obj:information_asymmetry', 2, 'fact', 'fact', '', 'Информационная асимметрия может приводить к неблагоприятному отбору и моральному риску.', 'world:economics/260'),
  ('obj:public_debt', 2, 'fact', 'fact', '', 'Государственный долг возникает при накоплении обязательств государства перед кредиторами.', 'world:economics/260'),
  ('obj:nominal_interest_rate', 2, 'fact', 'fact', '', 'Реальная процентная ставка приблизительно равна номинальной ставке за вычетом инфляции.', 'world:economics/260'),
  ('obj:inflation_expectation', 2, 'fact', 'fact', '', 'Инфляционные ожидания влияют на решения о сбережениях, потреблении и установлении цен.', 'world:economics/260'),
  ('obj:tax_incidence', 2, 'fact', 'fact', '', 'Налоговое бремя может распределяться не так, как формально установлен получатель налога.', 'world:economics/260'),
  ('obj:transaction_cost', 2, 'fact', 'fact', '', 'Высокие трансакционные издержки могут препятствовать заключению взаимовыгодных сделок.', 'world:economics/260'),
  ('obj:moral_hazard', 2, 'fact', 'fact', '', 'Страхование может усиливать моральный риск, если застрахованный меньше заботится о предотвращении ущерба.', 'world:economics/260'),
  ('obj:adverse_selection', 2, 'fact', 'fact', '', 'Неблагоприятный отбор может приводить к преобладанию участников с более высоким риском.', 'world:economics/260'),
  ('obj:natural_monopoly', 2, 'fact', 'fact', '', 'Естественная монополия часто возникает в сетевых отраслях с большими постоянными издержками.', 'world:economics/260'),
  ('obj:cartel', 2, 'fact', 'fact', '', 'Картель ограничивает конкуренцию, если участники согласуют цены или объёмы выпуска.', 'world:economics/260'),
  ('obj:absolute_advantage', 2, 'fact', 'fact', '', 'Абсолютное преимущество не определяет выгоду от торговли без сравнения альтернативных издержек.', 'world:economics/260'),
  ('obj:economic_rent', 2, 'fact', 'fact', '', 'Экономическая рента исчезает, если предложение ресурса становится полностью эластичным.', 'world:economics/260'),
  ('obj:currency_union', 2, 'fact', 'fact', '', 'Валютный союз устраняет обменный курс между его участниками, использующими общую валюту.', 'world:economics/260'),
  ('obj:labor_productivity', 2, 'fact', 'fact', '', 'Трудовая производительность растёт, если выпуск увеличивается при неизменных затратах труда.', 'world:economics/260'),
  ('obj:capital_stock', 2, 'fact', 'fact', '', 'Капитальный запас увеличивается за счёт инвестиций и уменьшается из-за износа.', 'world:economics/260');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:information_asymmetry', 'world:economics/260'),
  ('dom:science.economics', 'obj:public_debt', 'world:economics/260'),
  ('dom:science.economics', 'obj:nominal_interest_rate', 'world:economics/260'),
  ('dom:science.economics', 'obj:inflation_expectation', 'world:economics/260'),
  ('dom:science.economics', 'obj:tax_incidence', 'world:economics/260'),
  ('dom:science.economics', 'obj:transaction_cost', 'world:economics/260'),
  ('dom:science.economics', 'obj:moral_hazard', 'world:economics/260'),
  ('dom:science.economics', 'obj:adverse_selection', 'world:economics/260'),
  ('dom:science.economics', 'obj:natural_monopoly', 'world:economics/260'),
  ('dom:science.economics', 'obj:cartel', 'world:economics/260'),
  ('dom:science.economics', 'obj:absolute_advantage', 'world:economics/260'),
  ('dom:science.economics', 'obj:economic_rent', 'world:economics/260'),
  ('dom:science.economics', 'obj:currency_union', 'world:economics/260'),
  ('dom:science.economics', 'obj:labor_productivity', 'world:economics/260'),
  ('dom:science.economics', 'obj:capital_stock', 'world:economics/260');
