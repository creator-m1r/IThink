-- Экономика: дополнительные связи и причинные цепочки, раунд 14, задача 3.
-- Новых понятий нет: используются понятия предыдущих задач экономики.
-- Метка строк — source = 'world:economics/130'. Источники: учебник «Обществознание», 8 класс;
-- Большая российская энциклопедия, статьи «Экономический цикл», «Инфляция», «Рынок труда»,
-- «Торговый баланс» и «Денежно-кредитная политика».

DELETE FROM rita_relation WHERE source = 'world:economics/130';
DELETE FROM rita_event WHERE source = 'world:economics/130';
DELETE FROM rita_causal WHERE source = 'world:economics/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:market_equilibrium', 'has_part', 'obj:demand', NULL, 1, 'kb', 'world:economics/130', 'kb'),
  ('obj:market_equilibrium', 'has_part', 'obj:supply', NULL, 2, 'kb', 'world:economics/130', 'kb'),
  ('obj:fiscal_policy', 'has_part', 'obj:tax', NULL, 1, 'kb', 'world:economics/130', 'kb'),
  ('obj:fiscal_policy', 'has_part', 'obj:budget_deficit', NULL, 2, 'kb', 'world:economics/130', 'kb'),
  ('obj:monetary_policy', 'has_part', 'obj:interest_rate', NULL, 1, 'kb', 'world:economics/130', 'kb'),
  ('obj:monetary_policy', 'has_part', 'obj:credit', NULL, 2, 'kb', 'world:economics/130', 'kb'),
  ('obj:economic_growth', 'has_quality', 'obj:gross_domestic_product', NULL, 1, 'kb', 'world:economics/130', 'kb'),
  ('obj:economic_growth', 'has_quality', 'obj:productivity', NULL, 2, 'kb', 'world:economics/130', 'kb'),
  ('obj:recession', 'has_quality', 'obj:unemployment', NULL, 1, 'kb', 'world:economics/130', 'kb'),
  ('obj:recession', 'has_quality', 'obj:production', NULL, 2, 'kb', 'world:economics/130', 'kb'),
  ('obj:trade_balance', 'has_part', 'obj:export', NULL, 1, 'kb', 'world:economics/130', 'kb'),
  ('obj:trade_balance', 'has_part', 'obj:import', NULL, 2, 'kb', 'world:economics/130', 'kb'),
  ('obj:financial_market', 'has_part', 'obj:financial_asset', NULL, 1, 'kb', 'world:economics/130', 'kb'),
  ('obj:financial_market', 'has_part', 'obj:stock_exchange', NULL, 2, 'kb', 'world:economics/130', 'kb'),
  ('obj:consumer_surplus', 'part_of', 'obj:market', NULL, 1, 'kb', 'world:economics/130', 'kb'),
  ('obj:producer_surplus', 'part_of', 'obj:market', NULL, 2, 'kb', 'world:economics/130', 'kb'),
  ('obj:price_ceiling', 'part_of', 'obj:market', NULL, 3, 'kb', 'world:economics/130', 'kb'),
  ('obj:price_floor', 'part_of', 'obj:market', NULL, 4, 'kb', 'world:economics/130', 'kb'),
  ('obj:economic_growth', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/130', 'kb'),
  ('obj:recession', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/130', 'kb'),
  ('obj:trade_balance', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/130', 'kb'),
  ('obj:exchange_rate', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/130', 'kb'),
  ('obj:tariff', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/130', 'kb'),
  ('obj:subsidy', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:economics/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:econ130_demand_falls', 'obj:demand', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/130'),
  ('ev:econ130_price_falls', 'obj:price', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/130'),
  ('ev:econ130_supply_falls', 'obj:supply', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/130'),
  ('ev:econ130_production_falls', 'obj:production', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/130'),
  ('ev:econ130_unemployment_grows', 'obj:unemployment', 'sg', 'расти', '', 0, 'высокий', 'world:economics/130'),
  ('ev:econ130_recession_begins', 'obj:recession', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:economics/130'),
  ('ev:econ130_inflation_grows', 'obj:inflation', 'sg', 'расти', '', 0, 'высокий', 'world:economics/130'),
  ('ev:econ130_investment_grows', 'obj:investment', 'sg', 'расти', '', 0, 'высокий', 'world:economics/130'),
  ('ev:econ130_production_grows', 'obj:production', 'sg', 'расти', '', 0, 'высокий', 'world:economics/130'),
  ('ev:econ130_export_grows', 'obj:export', 'sg', 'расти', '', 0, 'высокий', 'world:economics/130'),
  ('ev:econ130_trade_balance_grows', 'obj:trade_balance', 'sg', 'расти', '', 0, 'высокий', 'world:economics/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:econ130_demand_falls', 'ev:econ130_price_falls', 1, 'world:economics/130'),
  ('ev:econ130_price_falls', 'ev:econ130_supply_falls', 1, 'world:economics/130'),
  ('ev:econ130_supply_falls', 'ev:econ130_production_falls', 1, 'world:economics/130'),
  ('ev:econ130_production_falls', 'ev:econ130_unemployment_grows', 1, 'world:economics/130'),
  ('ev:econ130_unemployment_grows', 'ev:econ130_recession_begins', 1, 'world:economics/130'),
  ('ev:econ130_inflation_grows', 'ev:econ130_investment_grows', 1, 'world:economics/130'),
  ('ev:econ130_investment_grows', 'ev:econ130_production_grows', 1, 'world:economics/130'),
  ('ev:econ130_production_grows', 'ev:econ130_export_grows', 1, 'world:economics/130'),
  ('ev:econ130_export_grows', 'ev:econ130_trade_balance_grows', 1, 'world:economics/130'),
  ('ev:econ130_recession_begins', 'ev:econ130_production_falls', 2, 'world:economics/130');
