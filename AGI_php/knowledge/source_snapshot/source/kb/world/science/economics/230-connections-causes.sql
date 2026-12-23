-- Экономика: связи и причины экономических процессов.
-- Метка строк — source = 'world:economics/230'.

DELETE FROM rita_relation WHERE source = 'world:economics/230';
DELETE FROM rita_event WHERE source = 'world:economics/230';
DELETE FROM rita_causal WHERE source = 'world:economics/230';
DELETE FROM rita_essence WHERE source = 'world:economics/230';
DELETE FROM rita_domain_member WHERE source = 'world:economics/230';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:economic_need', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:economic_choice', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:economic_choice', 'has_quality', 'obj:opportunity_cost', NULL, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:economic_firm', 'has_part', 'obj:production', 1, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:economic_firm', 'has_part', 'obj:revenue', 1, 2, 'kb', 'world:economics/230', 'kb'),
  ('obj:economic_firm', 'has_part', 'obj:cost', 1, 3, 'kb', 'world:economics/230', 'kb'),
  ('obj:economic_household', 'has_part', 'obj:budget', 1, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:budget', 'has_part', 'obj:income', 1, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:budget', 'has_part', 'obj:expense', 1, 2, 'kb', 'world:economics/230', 'kb'),
  ('obj:price_signal', 'part_of', 'obj:market', NULL, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:price_signal', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:market_share', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:consumer_choice', 'part_of', 'obj:demand', NULL, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:producer_choice', 'part_of', 'obj:supply', NULL, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:economic_profit', 'made_of', 'obj:revenue', NULL, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:economic_profit', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:public_finance', 'has_part', 'obj:tax_revenue', 1, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:public_finance', 'has_part', 'obj:public_expenditure', 1, 2, 'kb', 'world:economics/230', 'kb'),
  ('obj:comparative_advantage', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:economic_forecast', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:economic_risk', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:budget_deficit', 'part_of', 'obj:public_finance', NULL, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:budget_surplus', 'part_of', 'obj:public_finance', NULL, 1, 'kb', 'world:economics/230', 'kb'),
  ('obj:market_structure', 'has_quality', 'obj:market_share', NULL, 1, 'kb', 'world:economics/230', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:economic_choice', 3, 'fact', 'fact', '', 'Экономический выбор распределяет ограниченные ресурсы между возможными вариантами.', 'world:economics/230'),
  ('obj:economic_profit', 3, 'fact', 'fact', '', 'Экономическая прибыль равна доходу предприятия за вычетом явных и альтернативных затрат.', 'world:economics/230'),
  ('obj:budget_deficit', 3, 'fact', 'fact', '', 'Бюджетный дефицит возникает, когда расходы бюджета превышают его доходы.', 'world:economics/230'),
  ('obj:price_signal', 3, 'fact', 'fact', '', 'Ценовой сигнал передаёт участникам рынка информацию о сравнительной редкости и востребованности товара.', 'world:economics/230');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:econ230_need_choice', 'obj:economic_need', 'sg', 'вызывать/вызвать', '', 0, NULL, 'world:economics/230'),
  ('ev:econ230_choice_cost', 'obj:economic_choice', 'sg', 'создавать/создать', '', 0, NULL, 'world:economics/230'),
  ('ev:econ230_productivity_grows', 'obj:productivity', 'sg', 'расти', '', 0, 'высокий', 'world:economics/230'),
  ('ev:econ230_production_grows', 'obj:production', 'sg', 'расти', '', 0, 'высокий', 'world:economics/230'),
  ('ev:econ230_revenue_grows', 'obj:revenue', 'sg', 'расти', '', 0, 'высокий', 'world:economics/230'),
  ('ev:econ230_profit_grows', 'obj:economic_profit', 'sg', 'расти', '', 0, 'высокий', 'world:economics/230'),
  ('ev:econ230_income_falls', 'obj:real_income', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/230'),
  ('ev:econ230_demand_falls', 'obj:demand', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/230'),
  ('ev:econ230_deficit_grows', 'obj:budget_deficit', 'sg', 'расти', '', 0, 'высокий', 'world:economics/230'),
  ('ev:econ230_public_debt_grows', 'obj:public_finance', 'sg', 'изменяться/измениться', '', 0, NULL, 'world:economics/230'),
  ('ev:econ230_trade_grows', 'obj:trade', 'sg', 'расти', '', 0, 'высокий', 'world:economics/230');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:econ230_need_choice', 'ev:econ230_choice_cost', 1, 'world:economics/230'),
  ('ev:econ230_productivity_grows', 'ev:econ230_production_grows', 1, 'world:economics/230'),
  ('ev:econ230_production_grows', 'ev:econ230_revenue_grows', 1, 'world:economics/230'),
  ('ev:econ230_revenue_grows', 'ev:econ230_profit_grows', 1, 'world:economics/230'),
  ('ev:econ230_income_falls', 'ev:econ230_demand_falls', 1, 'world:economics/230'),
  ('ev:econ230_deficit_grows', 'ev:econ230_public_debt_grows', 1, 'world:economics/230'),
  ('ev:econ230_choice_cost', 'ev:econ230_production_grows', 2, 'world:economics/230'),
  ('ev:econ230_productivity_grows', 'ev:econ230_profit_grows', 2, 'world:economics/230'),
  ('ev:econ230_demand_falls', 'ev:econ230_revenue_grows', 2, 'world:economics/230'),
  ('ev:econ230_trade_grows', 'ev:econ230_production_grows', 2, 'world:economics/230');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:economic_need', 'world:economics/230'),
  ('dom:science.economics', 'obj:economic_choice', 'world:economics/230'),
  ('dom:science.economics', 'obj:economic_firm', 'world:economics/230'),
  ('dom:science.economics', 'obj:economic_household', 'world:economics/230'),
  ('dom:science.economics', 'obj:budget', 'world:economics/230'),
  ('dom:science.economics', 'obj:price_signal', 'world:economics/230'),
  ('dom:science.economics', 'obj:market_share', 'world:economics/230'),
  ('dom:science.economics', 'obj:consumer_choice', 'world:economics/230'),
  ('dom:science.economics', 'obj:producer_choice', 'world:economics/230'),
  ('dom:science.economics', 'obj:economic_profit', 'world:economics/230'),
  ('dom:science.economics', 'obj:public_finance', 'world:economics/230'),
  ('dom:science.economics', 'obj:tax_revenue', 'world:economics/230'),
  ('dom:science.economics', 'obj:public_expenditure', 'world:economics/230'),
  ('dom:science.economics', 'obj:comparative_advantage', 'world:economics/230'),
  ('dom:science.economics', 'obj:economic_forecast', 'world:economics/230'),
  ('dom:science.economics', 'obj:economic_risk', 'world:economics/230'),
  ('dom:science.economics', 'obj:budget_deficit', 'world:economics/230'),
  ('dom:science.economics', 'obj:budget_surplus', 'world:economics/230'),
  ('dom:science.economics', 'obj:market_structure', 'world:economics/230');
