-- Экономика: связи экономических понятий и события с причинами.
-- Понятия принадлежат 10-concepts.sql и ветви общества; этот файл добавляет только связи,
-- события и причинные переходы. Метка строк — source = 'world:economics/30'.
-- Источники: обществознание, 8 класс; Большая российская энциклопедия, статьи
-- «Спрос и предложение», «Инфляция», «Кредит», «Заработная плата», «Прибыль».

DELETE FROM rita_relation WHERE source = 'world:economics/30';
DELETE FROM rita_event WHERE source = 'world:economics/30';
DELETE FROM rita_causal WHERE source = 'world:economics/30';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:economics', 'has_part', 'obj:money', NULL, 1, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:market', NULL, 2, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:goods', NULL, 3, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:service', NULL, 4, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:price', NULL, 5, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:demand', NULL, 6, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:supply', NULL, 7, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:tax', NULL, 8, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:family_budget', NULL, 9, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:bank', NULL, 10, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:wage', NULL, 11, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:profit', NULL, 12, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:enterprise', NULL, 13, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:trade', NULL, 14, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:credit', NULL, 15, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:interest_rate', NULL, 16, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:inflation', NULL, 17, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:expense', NULL, 18, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:income', NULL, 19, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:production', NULL, 20, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:currency', NULL, 21, 'kb', 'world:economics/30', 'kb'),
  ('obj:economics', 'has_part', 'obj:economic_competition', NULL, 22, 'kb', 'world:economics/30', 'kb'),
  ('obj:enterprise', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:economics/30', 'kb'),
  ('obj:bank', 'used_for', 'act:work', NULL, 1, 'kb', 'world:economics/30', 'kb'),
  ('obj:trade', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:economics/30', 'kb'),
  ('obj:family_budget', 'used_for', 'act:live', NULL, 1, 'kb', 'world:economics/30', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:econ30_demand_grows', 'obj:demand', 'sg', 'расти', '', 0, 'высокий', 'world:economics/30'),
  ('ev:econ30_price_rises', 'obj:price', 'sg', 'расти', '', 0, 'высокий', 'world:economics/30'),
  ('ev:econ30_supply_grows', 'obj:supply', 'sg', 'расти', '', 0, 'высокий', 'world:economics/30'),
  ('ev:econ30_price_falls', 'obj:price', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/30'),
  ('ev:econ30_inflation_grows', 'obj:inflation', 'sg', 'расти', '', 0, 'высокий', 'world:economics/30'),
  ('ev:econ30_currency_falls', 'obj:currency', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/30'),
  ('ev:econ30_wage_grows', 'obj:wage', 'sg', 'расти', '', 0, 'высокий', 'world:economics/30'),
  ('ev:econ30_income_grows', 'obj:income', 'sg', 'расти', '', 0, 'высокий', 'world:economics/30'),
  ('ev:econ30_expense_grows', 'obj:expense', 'sg', 'расти', '', 0, 'высокий', 'world:economics/30'),
  ('ev:econ30_budget_falls', 'obj:family_budget', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/30'),
  ('ev:econ30_interest_grows', 'obj:interest_rate', 'sg', 'расти', '', 0, 'высокий', 'world:economics/30'),
  ('ev:econ30_credit_grows', 'obj:credit', 'sg', 'расти', '', 0, 'дорогой', 'world:economics/30'),
  ('ev:econ30_competition_grows', 'obj:economic_competition', 'sg', 'расти', '', 0, 'высокий', 'world:economics/30'),
  ('ev:econ30_profit_grows', 'obj:profit', 'sg', 'расти', '', 0, 'высокий', 'world:economics/30'),
  ('ev:econ30_production_grows', 'obj:production', 'sg', 'расти', '', 0, 'высокий', 'world:economics/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:econ30_demand_grows', 'ev:econ30_price_rises', 1, 'world:economics/30'),
  ('ev:econ30_price_rises', 'ev:econ30_supply_grows', 1, 'world:economics/30'),
  ('ev:econ30_supply_grows', 'ev:econ30_price_falls', 1, 'world:economics/30'),
  ('ev:econ30_inflation_grows', 'ev:econ30_currency_falls', 1, 'world:economics/30'),
  ('ev:econ30_wage_grows', 'ev:econ30_income_grows', 1, 'world:economics/30'),
  ('ev:econ30_expense_grows', 'ev:econ30_budget_falls', 1, 'world:economics/30'),
  ('ev:econ30_interest_grows', 'ev:econ30_credit_grows', 1, 'world:economics/30'),
  ('ev:econ30_competition_grows', 'ev:econ30_price_falls', 2, 'world:economics/30'),
  ('ev:econ30_price_rises', 'ev:econ30_profit_grows', 2, 'world:economics/30'),
  ('ev:econ30_profit_grows', 'ev:econ30_production_grows', 1, 'world:economics/30'),
  ('ev:econ30_credit_grows', 'ev:econ30_production_grows', 2, 'world:economics/30'),
  ('ev:econ30_production_grows', 'ev:econ30_supply_grows', 2, 'world:economics/30');
