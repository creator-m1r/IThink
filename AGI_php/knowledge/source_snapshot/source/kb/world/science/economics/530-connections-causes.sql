-- Экономика: связи и причины кредитных, денежных и внешнеторговых процессов, задача lw-economics-34.
-- Источники: Большая российская энциклопедия; учебник «Экономика»; материалы Банка России.

DELETE FROM rita_relation WHERE source = 'world:economics/530';
DELETE FROM rita_essence WHERE source = 'world:economics/530';
DELETE FROM rita_event WHERE source = 'world:economics/530';
DELETE FROM rita_causal WHERE source = 'world:economics/530';
DELETE FROM rita_domain_member WHERE source = 'world:economics/530';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:credit', 'has_part', 'obj:loan', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:credit', 'has_quality', 'obj:interest_rate', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:bank', 'has_part', 'obj:loan', NULL, 2, 'kb', 'world:economics/530', 'kb'),
  ('obj:bank', 'has_part', 'obj:deposit', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:interest_rate', 'has_quality', 'obj:price', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:investment', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:investment', 'part_of', 'obj:aggregate_demand', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:consumption', 'part_of', 'obj:aggregate_demand', NULL, 2, 'kb', 'world:economics/530', 'kb'),
  ('obj:money_supply', 'has_quality', 'obj:inflation', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:inflation', 'has_quality', 'obj:real_income', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:tax', 'part_of', 'obj:public_finance', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:public_expenditure', 'part_of', 'obj:public_finance', NULL, 2, 'kb', 'world:economics/530', 'kb'),
  ('obj:budget_deficit', 'has_quality', 'obj:public_debt', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:export', 'part_of', 'obj:trade', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:import', 'part_of', 'obj:trade', NULL, 2, 'kb', 'world:economics/530', 'kb'),
  ('obj:trade', 'has_quality', 'obj:production', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:productivity', 'has_quality', 'obj:production', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:employment', 'has_quality', 'obj:wage', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:unemployment', 'has_quality', 'obj:real_income', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:demand', 'has_quality', 'obj:price', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:supply', 'has_quality', 'obj:price', NULL, 1, 'kb', 'world:economics/530', 'kb'),
  ('obj:price', 'part_of', 'obj:market', NULL, 1, 'kb', 'world:economics/530', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:econ530_rate_grows', 'obj:interest_rate', 'sg', 'расти', '', 0, 'высокий', 'world:economics/530'),
  ('ev:econ530_credit_falls', 'obj:credit', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/530'),
  ('ev:econ530_investment_falls', 'obj:investment', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/530'),
  ('ev:econ530_production_falls', 'obj:production', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/530'),
  ('ev:econ530_money_grows', 'obj:money_supply', 'sg', 'расти', '', 0, 'высокий', 'world:economics/530'),
  ('ev:econ530_inflation_grows', 'obj:inflation', 'sg', 'расти', '', 0, 'высокий', 'world:economics/530'),
  ('ev:econ530_real_income_falls', 'obj:real_income', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/530'),
  ('ev:econ530_deficit_grows', 'obj:budget_deficit', 'sg', 'расти', '', 0, 'высокий', 'world:economics/530'),
  ('ev:econ530_debt_grows', 'obj:public_debt', 'sg', 'расти', '', 0, 'высокий', 'world:economics/530'),
  ('ev:econ530_export_grows', 'obj:export', 'sg', 'расти', '', 0, 'высокий', 'world:economics/530'),
  ('ev:econ530_production_grows', 'obj:production', 'sg', 'расти', '', 0, 'высокий', 'world:economics/530'),
  ('ev:econ530_unemployment_grows', 'obj:unemployment', 'sg', 'расти', '', 0, 'высокий', 'world:economics/530');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:econ530_rate_grows', 'ev:econ530_credit_falls', 1, 'world:economics/530'),
  ('ev:econ530_credit_falls', 'ev:econ530_investment_falls', 1, 'world:economics/530'),
  ('ev:econ530_investment_falls', 'ev:econ530_production_falls', 1, 'world:economics/530'),
  ('ev:econ530_money_grows', 'ev:econ530_inflation_grows', 1, 'world:economics/530'),
  ('ev:econ530_inflation_grows', 'ev:econ530_real_income_falls', 1, 'world:economics/530'),
  ('ev:econ530_deficit_grows', 'ev:econ530_debt_grows', 1, 'world:economics/530'),
  ('ev:econ530_export_grows', 'ev:econ530_production_grows', 1, 'world:economics/530'),
  ('ev:econ530_production_falls', 'ev:econ530_unemployment_grows', 1, 'world:economics/530'),
  ('ev:econ530_real_income_falls', 'ev:econ530_investment_falls', 2, 'world:economics/530'),
  ('ev:econ530_rate_grows', 'ev:econ530_investment_falls', 2, 'world:economics/530'),
  ('ev:econ530_credit_falls', 'ev:econ530_production_falls', 2, 'world:economics/530'),
  ('ev:econ530_inflation_grows', 'ev:econ530_unemployment_grows', 2, 'world:economics/530');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:credit', 'world:economics/530'),
  ('dom:science.economics', 'obj:interest_rate', 'world:economics/530'),
  ('dom:science.economics', 'obj:investment', 'world:economics/530'),
  ('dom:science.economics', 'obj:money_supply', 'world:economics/530'),
  ('dom:science.economics', 'obj:inflation', 'world:economics/530'),
  ('dom:science.economics', 'obj:budget_deficit', 'world:economics/530'),
  ('dom:science.economics', 'obj:public_debt', 'world:economics/530'),
  ('dom:science.economics', 'obj:export', 'world:economics/530'),
  ('dom:science.economics', 'obj:production', 'world:economics/530'),
  ('dom:science.economics', 'obj:unemployment', 'world:economics/530');
