-- Экономика: значения и причинные связи, задача lw-economics-52.
-- Источники: учебники макроэкономики и микроэкономики; материалы ОЭСР.
-- Метка строк — source = 'world:economics/710'.

DELETE FROM rita_relation WHERE source = 'world:economics/710';
DELETE FROM rita_essence WHERE source = 'world:economics/710';
DELETE FROM rita_event WHERE source = 'world:economics/710';
DELETE FROM rita_causal WHERE source = 'world:economics/710';
DELETE FROM rita_domain_member WHERE source = 'world:economics/710';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:business_cycle', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:economics/710', 'kb'),
  ('obj:business_cycle', 'has_part', 'obj:economic_growth', 1, 1, 'kb', 'world:economics/710', 'kb'),
  ('obj:business_cycle', 'has_part', 'obj:recession', 1, 2, 'kb', 'world:economics/710', 'kb'),
  ('obj:economic_growth', 'part_of', 'obj:business_cycle', NULL, 1, 'kb', 'world:economics/710', 'kb'),
  ('obj:recession', 'part_of', 'obj:business_cycle', NULL, 2, 'kb', 'world:economics/710', 'kb'),
  ('obj:aggregate_demand', 'has_part', 'obj:consumption', 1, 1, 'kb', 'world:economics/710', 'kb'),
  ('obj:aggregate_demand', 'has_part', 'obj:investment', 1, 2, 'kb', 'world:economics/710', 'kb'),
  ('obj:aggregate_demand', 'has_part', 'obj:public_expenditure', 1, 3, 'kb', 'world:economics/710', 'kb'),
  ('obj:aggregate_demand', 'has_part', 'obj:export', 1, 4, 'kb', 'world:economics/710', 'kb'),
  ('obj:consumption', 'part_of', 'obj:aggregate_demand', NULL, 1, 'kb', 'world:economics/710', 'kb'),
  ('obj:investment', 'part_of', 'obj:aggregate_demand', NULL, 2, 'kb', 'world:economics/710', 'kb'),
  ('obj:public_expenditure', 'part_of', 'obj:aggregate_demand', NULL, 3, 'kb', 'world:economics/710', 'kb'),
  ('obj:export', 'part_of', 'obj:aggregate_demand', NULL, 4, 'kb', 'world:economics/710', 'kb'),
  ('obj:nominal_income', 'measured_in', 'obj:money', NULL, 1, 'kb', 'world:economics/710', 'kb'),
  ('obj:real_income', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/710', 'kb'),
  ('obj:labor_productivity', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:economics/710', 'kb'),
  ('obj:capital_productivity', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:economics/710', 'kb'),
  ('obj:interest_rate', 'has_quality', 'obj:price', NULL, 1, 'kb', 'world:economics/710', 'kb'),
  ('obj:inflation', 'has_quality', 'obj:price', NULL, 1, 'kb', 'world:economics/710', 'kb'),
  ('obj:tax', 'part_of', 'obj:public_finance', NULL, 1, 'kb', 'world:economics/710', 'kb'),
  ('obj:public_expenditure', 'part_of', 'obj:public_finance', NULL, 2, 'kb', 'world:economics/710', 'kb'),
  ('obj:exchange_rate', 'part_of', 'obj:trade', NULL, 1, 'kb', 'world:economics/710', 'kb'),
  ('obj:export', 'part_of', 'obj:trade', NULL, 2, 'kb', 'world:economics/710', 'kb'),
  ('obj:import', 'part_of', 'obj:trade', NULL, 3, 'kb', 'world:economics/710', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:aggregate_demand', 4, 'fact', 'fact', '', 'Совокупный спрос включает расходы на потребление, инвестиции, государственные закупки и чистый экспорт.', 'world:economics/710'),
  ('obj:real_income', 4, 'fact', 'fact', '', 'Реальный доход показывает покупательную способность дохода после учёта уровня цен.', 'world:economics/710'),
  ('obj:nominal_income', 4, 'fact', 'fact', '', 'Номинальный доход измеряют в текущих денежных единицах без поправки на изменение цен.', 'world:economics/710'),
  ('obj:labor_productivity', 4, 'fact', 'fact', '', 'Рост трудовой производительности позволяет производить больший выпуск при прежних затратах труда.', 'world:economics/710'),
  ('obj:interest_rate', 4, 'fact', 'fact', '', 'Рост процентной ставки повышает стоимость заёмных средств и может уменьшать инвестиционный спрос.', 'world:economics/710'),
  ('obj:public_expenditure', 4, 'fact', 'fact', '', 'Государственные расходы могут увеличивать совокупный спрос при прочих равных условиях.', 'world:economics/710'),
  ('obj:exchange_rate', 4, 'fact', 'fact', '', 'Изменение обменного курса меняет относительную цену отечественных и иностранных товаров.', 'world:economics/710');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:econ710_demand_falls', 'obj:aggregate_demand', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:economics/710'),
  ('ev:econ710_output_falls', 'obj:production', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:economics/710'),
  ('ev:econ710_recession_begins', 'obj:recession', 'sg', 'начинаться/начаться', '', 0, 'низкий', 'world:economics/710'),
  ('ev:econ710_unemployment_rises', 'obj:unemployment', 'sg', 'расти/вырасти', '', 0, 'высокий', 'world:economics/710'),
  ('ev:econ710_rate_rises', 'obj:interest_rate', 'sg', 'расти/вырасти', '', 0, 'высокий', 'world:economics/710'),
  ('ev:econ710_investment_falls', 'obj:investment', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:economics/710'),
  ('ev:econ710_productivity_rises', 'obj:labor_productivity', 'sg', 'расти/вырасти', '', 0, 'высокий', 'world:economics/710'),
  ('ev:econ710_output_rises', 'obj:production', 'sg', 'расти/вырасти', '', 0, 'высокий', 'world:economics/710'),
  ('ev:econ710_inflation_rises', 'obj:inflation', 'sg', 'расти/вырасти', '', 0, 'высокий', 'world:economics/710'),
  ('ev:econ710_real_income_falls', 'obj:real_income', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:economics/710');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:econ710_demand_falls', 'ev:econ710_output_falls', 1, 'world:economics/710'),
  ('ev:econ710_output_falls', 'ev:econ710_recession_begins', 1, 'world:economics/710'),
  ('ev:econ710_recession_begins', 'ev:econ710_unemployment_rises', 1, 'world:economics/710'),
  ('ev:econ710_rate_rises', 'ev:econ710_investment_falls', 1, 'world:economics/710'),
  ('ev:econ710_investment_falls', 'ev:econ710_output_falls', 2, 'world:economics/710'),
  ('ev:econ710_productivity_rises', 'ev:econ710_output_rises', 1, 'world:economics/710'),
  ('ev:econ710_output_rises', 'ev:econ710_unemployment_rises', 2, 'world:economics/710'),
  ('ev:econ710_inflation_rises', 'ev:econ710_real_income_falls', 1, 'world:economics/710'),
  ('ev:econ710_demand_falls', 'ev:econ710_investment_falls', 2, 'world:economics/710'),
  ('ev:econ710_output_rises', 'ev:econ710_inflation_rises', 2, 'world:economics/710');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:business_cycle', 'world:economics/710'),
  ('dom:science.economics', 'obj:process', 'world:economics/710'),
  ('dom:science.economics', 'obj:economic_growth', 'world:economics/710'),
  ('dom:science.economics', 'obj:recession', 'world:economics/710'),
  ('dom:science.economics', 'obj:aggregate_demand', 'world:economics/710'),
  ('dom:science.economics', 'obj:consumption', 'world:economics/710'),
  ('dom:science.economics', 'obj:investment', 'world:economics/710'),
  ('dom:science.economics', 'obj:public_expenditure', 'world:economics/710'),
  ('dom:science.economics', 'obj:export', 'world:economics/710'),
  ('dom:science.economics', 'obj:nominal_income', 'world:economics/710'),
  ('dom:science.economics', 'obj:money', 'world:economics/710'),
  ('dom:science.economics', 'obj:real_income', 'world:economics/710'),
  ('dom:science.economics', 'obj:quantity', 'world:economics/710'),
  ('dom:science.economics', 'obj:labor_productivity', 'world:economics/710'),
  ('dom:science.economics', 'obj:productivity', 'world:economics/710'),
  ('dom:science.economics', 'obj:capital_productivity', 'world:economics/710'),
  ('dom:science.economics', 'obj:interest_rate', 'world:economics/710'),
  ('dom:science.economics', 'obj:price', 'world:economics/710'),
  ('dom:science.economics', 'obj:inflation', 'world:economics/710'),
  ('dom:science.economics', 'obj:tax', 'world:economics/710'),
  ('dom:science.economics', 'obj:public_finance', 'world:economics/710'),
  ('dom:science.economics', 'obj:exchange_rate', 'world:economics/710'),
  ('dom:science.economics', 'obj:trade', 'world:economics/710'),
  ('dom:science.economics', 'obj:import', 'world:economics/710'),
  ('dom:science.economics', 'obj:production', 'world:economics/710'),
  ('dom:science.economics', 'obj:unemployment', 'world:economics/710');
