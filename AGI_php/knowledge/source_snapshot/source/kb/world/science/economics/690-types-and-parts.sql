-- Экономика: виды, части и методы, задача lw-economics-50.
-- Источники: МВФ, ОЭСР, Федеральная резервная система США, учебники макроэкономики.
-- Метка строк — source = 'world:economics/690'.

DELETE FROM rita_concept WHERE source = 'world:economics/690';
DELETE FROM rita_relation WHERE source = 'world:economics/690';
DELETE FROM rita_essence WHERE source = 'world:economics/690';
DELETE FROM rita_domain_member WHERE source = 'world:economics/690';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:producer_price_index', 'object', 'индекс', 'производительский ценовой', '', 'm', 'kb', 'world:economics/690', 'kb', NULL),
  ('obj:employment_rate', 'object', 'уровень', 'занятость', '', 'm', 'kb', 'world:economics/690', 'kb', NULL),
  ('obj:labor_force_participation_rate', 'object', 'уровень', 'участие рабочий сила', '', 'm', 'kb', 'world:economics/690', 'kb', NULL),
  ('obj:total_factor_productivity', 'object', 'производительность', 'совокупный факторный', '', 'f', 'kb', 'world:economics/690', 'kb', NULL),
  ('obj:capital_productivity', 'object', 'производительность', 'капитальный', '', 'f', 'kb', 'world:economics/690', 'kb', NULL),
  ('obj:consumption_function', 'object', 'функция', 'потребительский', '', 'f', 'kb', 'world:economics/690', 'kb', NULL),
  ('obj:saving_function', 'object', 'функция', 'сберегательный', '', 'f', 'kb', 'world:economics/690', 'kb', NULL),
  ('obj:investment_function', 'object', 'функция', 'инвестиционный', '', 'f', 'kb', 'world:economics/690', 'kb', NULL),
  ('obj:multiplier_effect', 'object', 'эффект', 'мультипликаторный', '', 'm', 'kb', 'world:economics/690', 'kb', NULL),
  ('obj:accelerator_effect', 'object', 'эффект', 'акселераторный', '', 'm', 'kb', 'world:economics/690', 'kb', NULL),
  ('obj:balanced_growth', 'object', 'рост', 'сбалансированный', '', 'm', 'kb', 'world:economics/690', 'kb', NULL),
  ('obj:solow_model', 'object', 'модель', 'солоу', '', 'f', 'kb', 'world:economics/690', 'kb', NULL),
  ('obj:okun_law', 'object', 'закон', 'окун', '', 'm', 'kb', 'world:economics/690', 'kb', NULL),
  ('obj:taylor_rule', 'object', 'правило', 'тейлора', '', 'n', 'kb', 'world:economics/690', 'kb', NULL),
  ('obj:currency_crisis', 'object', 'кризис', 'валютный', '', 'm', 'kb', 'world:economics/690', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:producer_price_index', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:producer_price_index', 'part_of', 'obj:production', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:employment_rate', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:employment_rate', 'part_of', 'obj:labor_market', NULL, 2, 'kb', 'world:economics/690', 'kb'),
  ('obj:labor_force_participation_rate', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:labor_force_participation_rate', 'part_of', 'obj:labor_market', NULL, 3, 'kb', 'world:economics/690', 'kb'),
  ('obj:total_factor_productivity', 'is_a', 'obj:productivity', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:total_factor_productivity', 'part_of', 'obj:production', NULL, 2, 'kb', 'world:economics/690', 'kb'),
  ('obj:capital_productivity', 'is_a', 'obj:productivity', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:capital_productivity', 'part_of', 'obj:production', NULL, 3, 'kb', 'world:economics/690', 'kb'),
  ('obj:consumption_function', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:consumption_function', 'part_of', 'obj:consumption', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:saving_function', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:saving_function', 'part_of', 'obj:economics', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:investment_function', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:investment_function', 'part_of', 'obj:investment', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:multiplier_effect', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:multiplier_effect', 'part_of', 'obj:aggregate_demand', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:accelerator_effect', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:accelerator_effect', 'part_of', 'obj:investment', NULL, 2, 'kb', 'world:economics/690', 'kb'),
  ('obj:balanced_growth', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:balanced_growth', 'part_of', 'obj:economics', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:solow_model', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:solow_model', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:okun_law', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:okun_law', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:taylor_rule', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:taylor_rule', 'part_of', 'obj:monetary_policy', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:currency_crisis', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/690', 'kb'),
  ('obj:currency_crisis', 'part_of', 'obj:currency', NULL, 1, 'kb', 'world:economics/690', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:producer_price_index', 1, 'essential', 'is_a', 'obj:quantity', 'производительский ценовой индекс — показатель среднего изменения цен, по которым производители продают товары и услуги.', 'world:economics/690'),
  ('obj:employment_rate', 1, 'essential', 'is_a', 'obj:quantity', 'занятость уровень — доля занятых в населении соответствующего трудоспособного возраста.', 'world:economics/690'),
  ('obj:labor_force_participation_rate', 1, 'essential', 'is_a', 'obj:quantity', 'участие рабочий сила уровень — доля занятых и безработных в населении трудоспособного возраста.', 'world:economics/690'),
  ('obj:total_factor_productivity', 1, 'essential', 'is_a', 'obj:productivity', 'совокупная факторная производительность — выпуск, получаемый на единицу совместного использования труда и капитала.', 'world:economics/690'),
  ('obj:capital_productivity', 1, 'essential', 'is_a', 'obj:productivity', 'капитальная производительность — выпуск, приходящийся на единицу используемого капитала.', 'world:economics/690'),
  ('obj:consumption_function', 1, 'essential', 'is_a', 'obj:notion', 'потребительская функция — зависимость расходов на потребление от дохода и других факторов.', 'world:economics/690'),
  ('obj:saving_function', 1, 'essential', 'is_a', 'obj:notion', 'сберегательная функция — зависимость сбережений от дохода и других факторов.', 'world:economics/690'),
  ('obj:investment_function', 1, 'essential', 'is_a', 'obj:notion', 'инвестиционная функция — зависимость расходов на инвестиции от дохода, процентной ставки и ожиданий.', 'world:economics/690'),
  ('obj:multiplier_effect', 1, 'essential', 'is_a', 'obj:notion', 'мультипликаторный эффект — увеличение совокупного дохода, превышающее первоначальное изменение расходов.', 'world:economics/690'),
  ('obj:accelerator_effect', 1, 'essential', 'is_a', 'obj:notion', 'акселераторный эффект — изменение инвестиций, вызванное изменением выпуска или спроса.', 'world:economics/690'),
  ('obj:balanced_growth', 1, 'essential', 'is_a', 'obj:notion', 'сбалансированный рост — рост экономики, при котором ключевые отрасли и макроэкономические показатели изменяются согласованно.', 'world:economics/690'),
  ('obj:solow_model', 1, 'essential', 'is_a', 'obj:notion', 'солоу модель — модель экономического роста, связывающая выпуск с капиталом, трудом и технологией.', 'world:economics/690'),
  ('obj:okun_law', 1, 'essential', 'is_a', 'obj:notion', 'окун закон — эмпирическая связь между изменением выпуска и изменением безработицы.', 'world:economics/690'),
  ('obj:taylor_rule', 1, 'essential', 'is_a', 'obj:notion', 'тейлора правило — ориентир для установления процентной ставки центральным банком с учётом инфляции и выпуска.', 'world:economics/690'),
  ('obj:currency_crisis', 1, 'essential', 'is_a', 'obj:activity', 'валютный кризис — резкое падение доверия к валюте, сопровождаемое сильным давлением на её обменный курс.', 'world:economics/690');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:producer_price_index', 2, 'fact', 'fact', '', 'Индекс цен производителей часто используют как ранний показатель изменения издержек и цен в экономике.', 'world:economics/690'),
  ('obj:employment_rate', 2, 'fact', 'fact', '', 'Уровень занятости отличается от уровня безработицы тем, что в его знаменателе учитывают население, а не только рабочую силу.', 'world:economics/690'),
  ('obj:labor_force_participation_rate', 2, 'fact', 'fact', '', 'Уровень участия в рабочей силе может снижаться даже при неизменном уровне безработицы, если люди прекращают искать работу.', 'world:economics/690'),
  ('obj:total_factor_productivity', 2, 'fact', 'fact', '', 'Рост совокупной факторной производительности обычно связывают с технологиями, организацией и качеством институтов.', 'world:economics/690'),
  ('obj:capital_productivity', 2, 'fact', 'fact', '', 'Капитальная производительность может изменяться при изменении загрузки оборудования и технологии.', 'world:economics/690'),
  ('obj:consumption_function', 2, 'fact', 'fact', '', 'Потребительская функция используется для анализа связи дохода домохозяйств и расходов на потребление.', 'world:economics/690'),
  ('obj:saving_function', 2, 'fact', 'fact', '', 'Сбережения равны части дохода, не потраченной на текущее потребление.', 'world:economics/690'),
  ('obj:investment_function', 2, 'fact', 'fact', '', 'Рост процентной ставки обычно уменьшает инвестиционные расходы при прочих равных условиях.', 'world:economics/690'),
  ('obj:multiplier_effect', 2, 'fact', 'fact', '', 'Мультипликаторный эффект возникает потому, что расходы одного участника становятся доходом другого.', 'world:economics/690'),
  ('obj:accelerator_effect', 2, 'fact', 'fact', '', 'Ускорение роста спроса может побуждать фирмы увеличивать инвестиции в производственные мощности.', 'world:economics/690'),
  ('obj:balanced_growth', 2, 'fact', 'fact', '', 'Сбалансированный рост уменьшает риск того, что ограничение одной отрасли остановит развитие других отраслей.', 'world:economics/690'),
  ('obj:solow_model', 2, 'fact', 'fact', '', 'В модели Солоу устойчивый рост выпуска на человека в долгом периоде связан с технологическим прогрессом.', 'world:economics/690'),
  ('obj:okun_law', 2, 'fact', 'fact', '', 'Связь по закону Оукена не является точным механическим правилом и различается между странами и периодами.', 'world:economics/690'),
  ('obj:taylor_rule', 2, 'fact', 'fact', '', 'Правило Тейлора учитывает отклонение инфляции от цели и выпуска от потенциального уровня.', 'world:economics/690'),
  ('obj:currency_crisis', 2, 'fact', 'fact', '', 'Валютный кризис может сопровождаться быстрым сокращением международных резервов и оттоком капитала.', 'world:economics/690');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:producer_price_index', 'world:economics/690'),
  ('dom:science.economics', 'obj:employment_rate', 'world:economics/690'),
  ('dom:science.economics', 'obj:labor_force_participation_rate', 'world:economics/690'),
  ('dom:science.economics', 'obj:total_factor_productivity', 'world:economics/690'),
  ('dom:science.economics', 'obj:capital_productivity', 'world:economics/690'),
  ('dom:science.economics', 'obj:consumption_function', 'world:economics/690'),
  ('dom:science.economics', 'obj:saving_function', 'world:economics/690'),
  ('dom:science.economics', 'obj:investment_function', 'world:economics/690'),
  ('dom:science.economics', 'obj:multiplier_effect', 'world:economics/690'),
  ('dom:science.economics', 'obj:accelerator_effect', 'world:economics/690'),
  ('dom:science.economics', 'obj:balanced_growth', 'world:economics/690'),
  ('dom:science.economics', 'obj:solow_model', 'world:economics/690'),
  ('dom:science.economics', 'obj:okun_law', 'world:economics/690'),
  ('dom:science.economics', 'obj:taylor_rule', 'world:economics/690'),
  ('dom:science.economics', 'obj:currency_crisis', 'world:economics/690');
