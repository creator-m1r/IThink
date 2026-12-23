-- Экономика: связи и причинные цепочки, раунд 21, задача 3.
-- Новых понятий нет: используются понятия предыдущих задач экономики.
-- Источники: Большая российская энциклопедия, статьи «Спрос и предложение»,
-- «Инфляция», «Безработица», «Экономический рост»; учебник «Экономика», 10–11 классы.
-- Метка строк — source = 'world:economics/170'.

DELETE FROM rita_relation WHERE source = 'world:economics/170';
DELETE FROM rita_event WHERE source = 'world:economics/170';
DELETE FROM rita_causal WHERE source = 'world:economics/170';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:economic_equilibrium', 'has_part', 'obj:aggregate_demand', NULL, 1, 'kb', 'world:economics/170', 'kb'),
  ('obj:economic_equilibrium', 'has_part', 'obj:aggregate_supply', NULL, 2, 'kb', 'world:economics/170', 'kb'),
  ('obj:economic_equilibrium', 'has_part', 'obj:demand_elasticity', NULL, 3, 'kb', 'world:economics/170', 'kb'),
  ('obj:economic_equilibrium', 'has_part', 'obj:supply_elasticity', NULL, 4, 'kb', 'world:economics/170', 'kb'),
  ('obj:aggregate_demand', 'has_part', 'obj:real_income', NULL, 2, 'kb', 'world:economics/170', 'kb'),
  ('obj:aggregate_demand', 'has_part', 'obj:money_supply', NULL, 3, 'kb', 'world:economics/170', 'kb'),
  ('obj:aggregate_demand', 'has_part', 'obj:export', NULL, 4, 'kb', 'world:economics/170', 'kb'),
  ('obj:aggregate_supply', 'has_part', 'obj:production', NULL, 2, 'kb', 'world:economics/170', 'kb'),
  ('obj:aggregate_supply', 'has_part', 'obj:productivity', NULL, 3, 'kb', 'world:economics/170', 'kb'),
  ('obj:aggregate_supply', 'has_part', 'obj:employment', NULL, 4, 'kb', 'world:economics/170', 'kb'),
  ('obj:capital_market', 'has_part', 'obj:economic_bond', NULL, 1, 'kb', 'world:economics/170', 'kb'),
  ('obj:capital_market', 'has_part', 'obj:share', NULL, 2, 'kb', 'world:economics/170', 'kb'),
  ('obj:capital_market', 'has_part', 'obj:credit', NULL, 3, 'kb', 'world:economics/170', 'kb'),
  ('obj:capital_market', 'has_part', 'obj:investment', NULL, 4, 'kb', 'world:economics/170', 'kb'),
  ('obj:factor_market', 'has_part', 'obj:labor', NULL, 1, 'kb', 'world:economics/170', 'kb'),
  ('obj:factor_market', 'has_part', 'obj:wage', NULL, 2, 'kb', 'world:economics/170', 'kb'),
  ('obj:factor_market', 'has_part', 'obj:capital_economic', NULL, 3, 'kb', 'world:economics/170', 'kb'),
  ('obj:factor_market', 'has_part', 'obj:productivity', NULL, 4, 'kb', 'world:economics/170', 'kb'),
  ('obj:economic_welfare', 'has_quality', 'obj:real_income', NULL, 1, 'kb', 'world:economics/170', 'kb'),
  ('obj:economic_welfare', 'has_quality', 'obj:employment', NULL, 2, 'kb', 'world:economics/170', 'kb'),
  ('obj:economic_welfare', 'has_quality', 'obj:utility', NULL, 3, 'kb', 'world:economics/170', 'kb'),
  ('obj:inflation_rate', 'has_quality', 'obj:consumer_price_index', NULL, 1, 'kb', 'world:economics/170', 'kb'),
  ('obj:unemployment_rate', 'has_quality', 'obj:unemployment', NULL, 1, 'kb', 'world:economics/170', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:econ170_demand_grows', 'obj:aggregate_demand', 'sg', 'расти', '', 0, 'высокий', 'world:economics/170'),
  ('ev:econ170_supply_grows', 'obj:aggregate_supply', 'sg', 'расти', '', 0, 'высокий', 'world:economics/170'),
  ('ev:econ170_equilibrium_forms', 'obj:economic_equilibrium', 'sg', 'образоваться', '', 0, NULL, 'world:economics/170'),
  ('ev:econ170_inflation_grows', 'obj:inflation_rate', 'sg', 'расти', '', 0, 'высокий', 'world:economics/170'),
  ('ev:econ170_prices_grow', 'obj:consumer_price_index', 'sg', 'расти', '', 0, 'высокий', 'world:economics/170'),
  ('ev:econ170_real_income_falls', 'obj:real_income', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/170'),
  ('ev:econ170_investment_grows', 'obj:investment', 'sg', 'расти', '', 0, 'высокий', 'world:economics/170'),
  ('ev:econ170_production_grows', 'obj:production', 'sg', 'расти', '', 0, 'высокий', 'world:economics/170'),
  ('ev:econ170_employment_grows', 'obj:employment', 'sg', 'расти', '', 0, 'высокий', 'world:economics/170'),
  ('ev:econ170_unemployment_grows', 'obj:unemployment', 'sg', 'расти', '', 0, 'высокий', 'world:economics/170'),
  ('ev:econ170_welfare_grows', 'obj:economic_welfare', 'sg', 'расти', '', 0, 'высокий', 'world:economics/170'),
  ('ev:econ170_recession_begins', 'obj:recession', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:economics/170');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:econ170_demand_grows', 'ev:econ170_prices_grow', 1, 'world:economics/170'),
  ('ev:econ170_supply_grows', 'ev:econ170_equilibrium_forms', 1, 'world:economics/170'),
  ('ev:econ170_demand_grows', 'ev:econ170_equilibrium_forms', 2, 'world:economics/170'),
  ('ev:econ170_prices_grow', 'ev:econ170_inflation_grows', 1, 'world:economics/170'),
  ('ev:econ170_inflation_grows', 'ev:econ170_real_income_falls', 1, 'world:economics/170'),
  ('ev:econ170_investment_grows', 'ev:econ170_production_grows', 1, 'world:economics/170'),
  ('ev:econ170_production_grows', 'ev:econ170_employment_grows', 1, 'world:economics/170'),
  ('ev:econ170_production_grows', 'ev:econ170_unemployment_grows', 2, 'world:economics/170'),
  ('ev:econ170_unemployment_grows', 'ev:econ170_recession_begins', 1, 'world:economics/170'),
  ('ev:econ170_employment_grows', 'ev:econ170_welfare_grows', 1, 'world:economics/170'),
  ('ev:econ170_real_income_falls', 'ev:econ170_welfare_grows', 2, 'world:economics/170'),
  ('ev:econ170_recession_begins', 'ev:econ170_production_grows', 2, 'world:economics/170');
