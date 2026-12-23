-- Экономика: связи и причины движения спроса, кредита, инвестиций и занятости, задача lw-economics-46.
-- Источники: учебник «Экономика»; Всемирный банк; Международная организация труда.

DELETE FROM rita_relation WHERE source = 'world:economics/650';
DELETE FROM rita_essence WHERE source = 'world:economics/650';
DELETE FROM rita_event WHERE source = 'world:economics/650';
DELETE FROM rita_causal WHERE source = 'world:economics/650';
DELETE FROM rita_domain_member WHERE source = 'world:economics/650';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:market', 'has_part', 'obj:demand', NULL, 1, 'kb', 'world:economics/650', 'kb'),
  ('obj:market', 'has_part', 'obj:supply', NULL, 2, 'kb', 'world:economics/650', 'kb'),
  ('obj:market', 'has_part', 'obj:price', NULL, 3, 'kb', 'world:economics/650', 'kb'),
  ('obj:demand', 'part_of', 'obj:market', NULL, 1, 'kb', 'world:economics/650', 'kb'),
  ('obj:supply', 'part_of', 'obj:market', NULL, 2, 'kb', 'world:economics/650', 'kb'),
  ('obj:price', 'part_of', 'obj:market', NULL, 3, 'kb', 'world:economics/650', 'kb'),
  ('obj:consumption', 'part_of', 'obj:aggregate_demand', NULL, 1, 'kb', 'world:economics/650', 'kb'),
  ('obj:investment', 'part_of', 'obj:aggregate_demand', NULL, 2, 'kb', 'world:economics/650', 'kb'),
  ('obj:investment', 'part_of', 'obj:capital_economic', NULL, 1, 'kb', 'world:economics/650', 'kb'),
  ('obj:capital_formation', 'part_of', 'obj:investment', NULL, 1, 'kb', 'world:economics/650', 'kb'),
  ('obj:unemployment', 'part_of', 'obj:labor_market', NULL, 1, 'kb', 'world:economics/650', 'kb'),
  ('obj:employment', 'part_of', 'obj:labor_market', NULL, 2, 'kb', 'world:economics/650', 'kb'),
  ('obj:tax', 'part_of', 'obj:public_finance', NULL, 1, 'kb', 'world:economics/650', 'kb'),
  ('obj:public_expenditure', 'part_of', 'obj:public_finance', NULL, 2, 'kb', 'world:economics/650', 'kb'),
  ('obj:export', 'part_of', 'obj:trade', NULL, 1, 'kb', 'world:economics/650', 'kb'),
  ('obj:import', 'part_of', 'obj:trade', NULL, 2, 'kb', 'world:economics/650', 'kb'),
  ('obj:inflation', 'has_quality', 'obj:price', NULL, 1, 'kb', 'world:economics/650', 'kb'),
  ('obj:interest_rate', 'has_quality', 'obj:price', NULL, 1, 'kb', 'world:economics/650', 'kb'),
  ('obj:real_income', 'has_quality', 'obj:price', NULL, 1, 'kb', 'world:economics/650', 'kb'),
  ('obj:nominal_income', 'measured_in', 'obj:money', NULL, 1, 'kb', 'world:economics/650', 'kb'),
  ('obj:revenue', 'part_of', 'obj:income', NULL, 1, 'kb', 'world:economics/650', 'kb'),
  ('obj:economic_profit', 'part_of', 'obj:income', NULL, 2, 'kb', 'world:economics/650', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:market', 5, 'fact', 'fact', '', 'Рынок связывает спрос покупателей с предложением продавцов.', 'world:economics/650'),
  ('obj:price', 5, 'fact', 'fact', '', 'Цена обычно растёт при увеличении спроса при неизменном предложении.', 'world:economics/650'),
  ('obj:interest_rate', 5, 'fact', 'fact', '', 'Высокая процентная ставка увеличивает стоимость заёмных средств.', 'world:economics/650'),
  ('obj:investment', 5, 'fact', 'fact', '', 'Инвестиции увеличивают запас капитала и поддерживают будущую производительность.', 'world:economics/650'),
  ('obj:production', 5, 'fact', 'fact', '', 'Падение производства обычно уменьшает спрос фирм на труд.', 'world:economics/650'),
  ('obj:unemployment', 5, 'fact', 'fact', '', 'Рост безработицы означает увеличение доли рабочей силы без работы и поиска работы.', 'world:economics/650'),
  ('obj:inflation', 5, 'fact', 'fact', '', 'Инфляция снижает покупательную способность денежного дохода при неизменной сумме денег.', 'world:economics/650'),
  ('obj:tax', 5, 'fact', 'fact', '', 'Налог уменьшает располагаемый доход плательщика и пополняет публичные финансы.', 'world:economics/650'),
  ('obj:economic_competition', 5, 'fact', 'fact', '', 'Конкуренция побуждает продавцов снижать издержки и улучшать условия предложения.', 'world:economics/650'),
  ('obj:export', 5, 'fact', 'fact', '', 'Рост экспорта увеличивает внешний спрос на товары и услуги страны.', 'world:economics/650');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:econ650_demand_grows', 'obj:demand', 'sg', 'расти/вырасти', 'товар:gen_sg', 0, 'высокий', 'world:economics/650'),
  ('ev:econ650_price_rises', 'obj:price', 'sg', 'расти/вырасти', '', 0, 'высокий', 'world:economics/650'),
  ('ev:econ650_interest_rises', 'obj:interest_rate', 'sg', 'расти/вырасти', '', 0, 'высокий', 'world:economics/650'),
  ('ev:econ650_credit_falls', 'obj:credit', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:economics/650'),
  ('ev:econ650_investment_falls', 'obj:investment', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:economics/650'),
  ('ev:econ650_production_falls', 'obj:production', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:economics/650'),
  ('ev:econ650_unemployment_grows', 'obj:unemployment', 'sg', 'расти/вырасти', '', 0, 'высокий', 'world:economics/650'),
  ('ev:econ650_inflation_grows', 'obj:inflation', 'sg', 'расти/вырасти', '', 0, 'высокий', 'world:economics/650'),
  ('ev:econ650_real_income_falls', 'obj:real_income', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:economics/650'),
  ('ev:econ650_competition_grows', 'obj:economic_competition', 'sg', 'усиливаться/усилиться', '', 0, 'высокий', 'world:economics/650'),
  ('ev:econ650_price_falls', 'obj:price', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:economics/650');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:econ650_demand_grows', 'ev:econ650_price_rises', 1, 'world:economics/650'),
  ('ev:econ650_price_rises', 'ev:econ650_inflation_grows', 1, 'world:economics/650'),
  ('ev:econ650_inflation_grows', 'ev:econ650_real_income_falls', 1, 'world:economics/650'),
  ('ev:econ650_interest_rises', 'ev:econ650_credit_falls', 1, 'world:economics/650'),
  ('ev:econ650_credit_falls', 'ev:econ650_investment_falls', 1, 'world:economics/650'),
  ('ev:econ650_investment_falls', 'ev:econ650_production_falls', 1, 'world:economics/650'),
  ('ev:econ650_production_falls', 'ev:econ650_unemployment_grows', 1, 'world:economics/650'),
  ('ev:econ650_competition_grows', 'ev:econ650_price_falls', 2, 'world:economics/650'),
  ('ev:econ650_investment_falls', 'ev:econ650_unemployment_grows', 2, 'world:economics/650'),
  ('ev:econ650_inflation_grows', 'ev:econ650_interest_rises', 2, 'world:economics/650');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:market', 'world:economics/650'),
  ('dom:science.economics', 'obj:demand', 'world:economics/650'),
  ('dom:science.economics', 'obj:supply', 'world:economics/650'),
  ('dom:science.economics', 'obj:price', 'world:economics/650'),
  ('dom:science.economics', 'obj:consumption', 'world:economics/650'),
  ('dom:science.economics', 'obj:aggregate_demand', 'world:economics/650'),
  ('dom:science.economics', 'obj:investment', 'world:economics/650'),
  ('dom:science.economics', 'obj:capital_economic', 'world:economics/650'),
  ('dom:science.economics', 'obj:credit', 'world:economics/650'),
  ('dom:science.economics', 'obj:interest_rate', 'world:economics/650'),
  ('dom:science.economics', 'obj:production', 'world:economics/650'),
  ('dom:science.economics', 'obj:unemployment', 'world:economics/650'),
  ('dom:science.economics', 'obj:labor_market', 'world:economics/650'),
  ('dom:science.economics', 'obj:inflation', 'world:economics/650'),
  ('dom:science.economics', 'obj:real_income', 'world:economics/650'),
  ('dom:science.economics', 'obj:tax', 'world:economics/650'),
  ('dom:science.economics', 'obj:public_finance', 'world:economics/650'),
  ('dom:science.economics', 'obj:export', 'world:economics/650'),
  ('dom:science.economics', 'obj:import', 'world:economics/650'),
  ('dom:science.economics', 'obj:trade', 'world:economics/650'),
  ('dom:science.economics', 'obj:income', 'world:economics/650'),
  ('dom:science.economics', 'obj:nominal_income', 'world:economics/650'),
  ('dom:science.economics', 'obj:revenue', 'world:economics/650'),
  ('dom:science.economics', 'obj:economic_profit', 'world:economics/650'),
  ('dom:science.economics', 'obj:economic_competition', 'world:economics/650');
