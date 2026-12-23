-- Экономика: дополнительные связи понятий и причинные цепочки.
-- Новых понятий нет: используются сущности предыдущих наборов экономики и общества.
-- Метка строк — source = 'world:economics/80'. Источники: учебник «Обществознание», 8 класс;
-- Большая российская энциклопедия, статьи «Экономический рост», «Безработица», «Конкуренция».

DELETE FROM rita_relation WHERE source = 'world:economics/80';
DELETE FROM rita_event WHERE source = 'world:economics/80';
DELETE FROM rita_causal WHERE source = 'world:economics/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:economic_system', 'has_part', 'obj:economic_agent', NULL, 1, 'kb', 'world:economics/80', 'kb'),
  ('obj:economic_system', 'has_part', 'obj:production', NULL, 2, 'kb', 'world:economics/80', 'kb'),
  ('obj:economic_system', 'has_part', 'obj:trade', NULL, 3, 'kb', 'world:economics/80', 'kb'),
  ('obj:economic_system', 'has_part', 'obj:consumer', NULL, 4, 'kb', 'world:economics/80', 'kb'),
  ('obj:economic_agent', 'has_part', 'obj:consumer', NULL, 1, 'kb', 'world:economics/80', 'kb'),
  ('obj:economic_agent', 'has_part', 'obj:producer', NULL, 2, 'kb', 'world:economics/80', 'kb'),
  ('obj:production', 'has_part', 'obj:economic_resource', NULL, 1, 'kb', 'world:economics/80', 'kb'),
  ('obj:production', 'has_part', 'obj:capital_economic', NULL, 2, 'kb', 'world:economics/80', 'kb'),
  ('obj:production', 'has_part', 'obj:producer', NULL, 3, 'kb', 'world:economics/80', 'kb'),
  ('obj:producer', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:economics/80', 'kb'),
  ('obj:consumer', 'used_for', 'act:live', NULL, 1, 'kb', 'world:economics/80', 'kb'),
  ('obj:investment', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:economics/80', 'kb'),
  ('obj:investment', 'part_of', 'obj:capital_economic', NULL, 1, 'kb', 'world:economics/80', 'kb'),
  ('obj:economic_growth', 'has_quality', 'obj:gross_domestic_product', NULL, 1, 'kb', 'world:economics/80', 'kb'),
  ('obj:business_cycle', 'has_part', 'obj:economic_growth', NULL, 1, 'kb', 'world:economics/80', 'kb'),
  ('obj:business_cycle', 'has_part', 'obj:recession', NULL, 2, 'kb', 'world:economics/80', 'kb'),
  ('obj:labor_market', 'has_part', 'obj:employment', NULL, 1, 'kb', 'world:economics/80', 'kb'),
  ('obj:labor_market', 'has_part', 'obj:unemployment', NULL, 2, 'kb', 'world:economics/80', 'kb'),
  ('obj:fiscal_policy', 'has_part', 'obj:subsidy', NULL, 3, 'kb', 'world:economics/80', 'kb'),
  ('obj:monetary_policy', 'has_part', 'obj:investment', NULL, 2, 'kb', 'world:economics/80', 'kb'),
  ('obj:budget_deficit', 'disjoint', 'obj:budget_surplus', NULL, 1, 'kb', 'world:economics/80', 'kb'),
  ('obj:monopoly', 'disjoint', 'obj:economic_competition', NULL, 1, 'kb', 'world:economics/80', 'kb'),
  ('obj:public_good', 'part_of', 'obj:economic_system', NULL, 1, 'kb', 'world:economics/80', 'kb'),
  ('obj:externality', 'part_of', 'obj:economic_system', NULL, 2, 'kb', 'world:economics/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:econ80_resource_limited', 'obj:economic_resource', 'sg', 'становиться/стать', '', 0, 'ограниченный', 'world:economics/80'),
  ('ev:econ80_investment_grows', 'obj:investment', 'sg', 'расти', '', 0, 'высокий', 'world:economics/80'),
  ('ev:econ80_productivity_grows', 'obj:productivity', 'sg', 'расти', '', 0, 'высокий', 'world:economics/80'),
  ('ev:econ80_growth_begins', 'obj:economic_growth', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:economics/80'),
  ('ev:econ80_employment_grows', 'obj:employment', 'sg', 'расти', '', 0, 'высокий', 'world:economics/80'),
  ('ev:econ80_unemployment_grows', 'obj:unemployment', 'sg', 'расти', '', 0, 'высокий', 'world:economics/80'),
  ('ev:econ80_monopoly_forms', 'obj:monopoly', 'sg', 'появляться', '', 1, NULL, 'world:economics/80'),
  ('ev:econ80_competition_falls', 'obj:economic_competition', 'sg', 'падать/упасть', '', 0, 'низкий', 'world:economics/80'),
  ('ev:econ80_deficit_grows', 'obj:budget_deficit', 'sg', 'расти', '', 0, 'высокий', 'world:economics/80'),
  ('ev:econ80_surplus_grows', 'obj:budget_surplus', 'sg', 'расти', '', 0, 'высокий', 'world:economics/80'),
  ('ev:econ80_recession_begins', 'obj:recession', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:economics/80'),
  ('ev:econ80_public_good_appears', 'obj:public_good', 'sg', 'появляться', '', 1, NULL, 'world:economics/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:econ80_resource_limited', 'ev:econ80_investment_grows', 1, 'world:economics/80'),
  ('ev:econ80_investment_grows', 'ev:econ80_productivity_grows', 1, 'world:economics/80'),
  ('ev:econ80_productivity_grows', 'ev:econ80_growth_begins', 1, 'world:economics/80'),
  ('ev:econ80_growth_begins', 'ev:econ80_employment_grows', 1, 'world:economics/80'),
  ('ev:econ80_recession_begins', 'ev:econ80_unemployment_grows', 1, 'world:economics/80'),
  ('ev:econ80_monopoly_forms', 'ev:econ80_competition_falls', 1, 'world:economics/80'),
  ('ev:econ80_deficit_grows', 'ev:econ80_recession_begins', 2, 'world:economics/80'),
  ('ev:econ80_surplus_grows', 'ev:econ80_deficit_grows', 1, 'world:economics/80'),
  ('ev:econ80_productivity_grows', 'ev:econ80_employment_grows', 2, 'world:economics/80'),
  ('ev:econ80_growth_begins', 'ev:econ80_unemployment_grows', 2, 'world:economics/80'),
  ('ev:econ80_surplus_grows', 'ev:econ80_public_good_appears', 2, 'world:economics/80'),
  ('ev:econ80_investment_grows', 'ev:econ80_growth_begins', 2, 'world:economics/80');
