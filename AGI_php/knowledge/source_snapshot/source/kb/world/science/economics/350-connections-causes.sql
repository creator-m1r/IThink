-- Экономика: связи и причинные цепочки о работе рынка и макроэкономике, задача lw-economics-16.
-- Используются понятия предыдущих задач экономики.
-- Источники: Большая российская энциклопедия, статьи «Спрос и предложение», «Инфляция», «Безработица»;
-- учебник «Экономика», 10–11 классы.

DELETE FROM rita_relation WHERE source = 'world:economics/350';
DELETE FROM rita_event WHERE source = 'world:economics/350';
DELETE FROM rita_causal WHERE source = 'world:economics/350';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:market', 'has_part', 'obj:demand', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:market', 'has_part', 'obj:supply', NULL, 2, 'kb', 'world:economics/350', 'kb'),
  ('obj:market', 'has_part', 'obj:price', NULL, 3, 'kb', 'world:economics/350', 'kb'),
  ('obj:demand', 'has_quality', 'obj:price', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:supply', 'has_quality', 'obj:price', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:producer', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:consumer', 'used_for', 'act:buy', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:production', 'has_quality', 'obj:productivity', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:investment', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:employment', 'has_quality', 'obj:wage', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:labor_market', 'has_part', 'obj:labor_demand', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:labor_market', 'has_part', 'obj:labor_supply', NULL, 2, 'kb', 'world:economics/350', 'kb'),
  ('obj:labor_demand', 'has_quality', 'obj:wage', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:labor_supply', 'has_quality', 'obj:wage', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:inflation', 'has_quality', 'obj:price', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:inflation', 'has_quality', 'obj:real_income', NULL, 2, 'kb', 'world:economics/350', 'kb'),
  ('obj:economic_growth', 'has_quality', 'obj:production', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:economic_growth', 'has_quality', 'obj:productivity', NULL, 2, 'kb', 'world:economics/350', 'kb'),
  ('obj:economic_welfare', 'has_quality', 'obj:real_income', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:economic_welfare', 'has_quality', 'obj:employment', NULL, 2, 'kb', 'world:economics/350', 'kb'),
  ('obj:tax', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:subsidy', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:export', 'part_of', 'obj:trade_balance', NULL, 1, 'kb', 'world:economics/350', 'kb'),
  ('obj:import', 'part_of', 'obj:trade_balance', NULL, 2, 'kb', 'world:economics/350', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:econ350_demand_grows', 'obj:demand', 'sg', 'расти', '', 0, 'высокий', 'world:economics/350'),
  ('ev:econ350_price_grows', 'obj:price', 'sg', 'расти', '', 0, 'высокий', 'world:economics/350'),
  ('ev:econ350_supply_grows', 'obj:supply', 'sg', 'расти', '', 0, 'высокий', 'world:economics/350'),
  ('ev:econ350_production_grows', 'obj:production', 'sg', 'расти', '', 0, 'высокий', 'world:economics/350'),
  ('ev:econ350_investment_grows', 'obj:investment', 'sg', 'расти', '', 0, 'высокий', 'world:economics/350'),
  ('ev:econ350_productivity_grows', 'obj:productivity', 'sg', 'расти', '', 0, 'высокий', 'world:economics/350'),
  ('ev:econ350_employment_grows', 'obj:employment', 'sg', 'расти', '', 0, 'высокий', 'world:economics/350'),
  ('ev:econ350_unemployment_falls', 'obj:unemployment', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/350'),
  ('ev:econ350_inflation_grows', 'obj:inflation', 'sg', 'расти', '', 0, 'высокий', 'world:economics/350'),
  ('ev:econ350_real_income_falls', 'obj:real_income', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/350'),
  ('ev:econ350_export_grows', 'obj:export', 'sg', 'расти', '', 0, 'высокий', 'world:economics/350'),
  ('ev:econ350_trade_balance_grows', 'obj:trade_balance', 'sg', 'расти', '', 0, 'высокий', 'world:economics/350');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:econ350_demand_grows', 'ev:econ350_price_grows', 1, 'world:economics/350'),
  ('ev:econ350_price_grows', 'ev:econ350_supply_grows', 1, 'world:economics/350'),
  ('ev:econ350_supply_grows', 'ev:econ350_production_grows', 1, 'world:economics/350'),
  ('ev:econ350_investment_grows', 'ev:econ350_production_grows', 1, 'world:economics/350'),
  ('ev:econ350_productivity_grows', 'ev:econ350_production_grows', 2, 'world:economics/350'),
  ('ev:econ350_production_grows', 'ev:econ350_employment_grows', 1, 'world:economics/350'),
  ('ev:econ350_employment_grows', 'ev:econ350_unemployment_falls', 1, 'world:economics/350'),
  ('ev:econ350_price_grows', 'ev:econ350_inflation_grows', 1, 'world:economics/350'),
  ('ev:econ350_inflation_grows', 'ev:econ350_real_income_falls', 1, 'world:economics/350'),
  ('ev:econ350_export_grows', 'ev:econ350_trade_balance_grows', 1, 'world:economics/350'),
  ('ev:econ350_production_grows', 'ev:econ350_export_grows', 2, 'world:economics/350'),
  ('ev:econ350_real_income_falls', 'ev:econ350_demand_grows', 2, 'world:economics/350');
