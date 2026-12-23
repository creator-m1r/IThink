-- Экономика: связи и причины рыночных и макроэкономических процессов, задача lw-economics-40.
-- Источники: Большая российская энциклопедия; учебник «Экономика»; материалы Банка России.

DELETE FROM rita_relation WHERE source = 'world:economics/590';
DELETE FROM rita_essence WHERE source = 'world:economics/590';
DELETE FROM rita_event WHERE source = 'world:economics/590';
DELETE FROM rita_causal WHERE source = 'world:economics/590';
DELETE FROM rita_domain_member WHERE source = 'world:economics/590';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:economic_firm', 'has_part', 'obj:production', NULL, 1, 'kb', 'world:economics/590', 'kb'),
  ('obj:economic_firm', 'has_part', 'obj:revenue', NULL, 2, 'kb', 'world:economics/590', 'kb'),
  ('obj:economic_firm', 'has_part', 'obj:economic_profit', NULL, 3, 'kb', 'world:economics/590', 'kb'),
  ('obj:economic_firm', 'has_part', 'obj:capital_economic', NULL, 4, 'kb', 'world:economics/590', 'kb'),
  ('obj:economic_household', 'has_part', 'obj:consumption', NULL, 1, 'kb', 'world:economics/590', 'kb'),
  ('obj:economic_household', 'has_part', 'obj:labor_supply', NULL, 2, 'kb', 'world:economics/590', 'kb'),
  ('obj:economic_household', 'has_part', 'obj:income', NULL, 3, 'kb', 'world:economics/590', 'kb'),
  ('obj:market', 'has_part', 'obj:demand', NULL, 1, 'kb', 'world:economics/590', 'kb'),
  ('obj:market', 'has_part', 'obj:supply', NULL, 2, 'kb', 'world:economics/590', 'kb'),
  ('obj:market', 'has_part', 'obj:price', NULL, 3, 'kb', 'world:economics/590', 'kb'),
  ('obj:perfect_competition', 'part_of', 'obj:market', NULL, 1, 'kb', 'world:economics/590', 'kb'),
  ('obj:oligopoly', 'part_of', 'obj:market', NULL, 2, 'kb', 'world:economics/590', 'kb'),
  ('obj:economic_competition', 'disjoint', 'obj:monopoly', NULL, 1, 'kb', 'world:economics/590', 'kb'),
  ('obj:investment', 'part_of', 'obj:capital_economic', NULL, 1, 'kb', 'world:economics/590', 'kb'),
  ('obj:consumption', 'part_of', 'obj:aggregate_demand', NULL, 1, 'kb', 'world:economics/590', 'kb'),
  ('obj:investment', 'part_of', 'obj:aggregate_demand', NULL, 2, 'kb', 'world:economics/590', 'kb'),
  ('obj:unemployment', 'part_of', 'obj:labor_market', NULL, 1, 'kb', 'world:economics/590', 'kb'),
  ('obj:employment', 'part_of', 'obj:labor_market', NULL, 2, 'kb', 'world:economics/590', 'kb'),
  ('obj:export', 'part_of', 'obj:trade', NULL, 1, 'kb', 'world:economics/590', 'kb'),
  ('obj:import', 'part_of', 'obj:trade', NULL, 2, 'kb', 'world:economics/590', 'kb'),
  ('obj:tax', 'part_of', 'obj:public_finance', NULL, 1, 'kb', 'world:economics/590', 'kb'),
  ('obj:public_expenditure', 'part_of', 'obj:public_finance', NULL, 2, 'kb', 'world:economics/590', 'kb'),
  ('obj:price', 'part_of', 'obj:market', NULL, 4, 'kb', 'world:economics/590', 'kb'),
  ('obj:economic_profit', 'part_of', 'obj:profit', NULL, 1, 'kb', 'world:economics/590', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:economic_firm', 4, 'fact', 'fact', '', 'Фирма объединяет ресурсы для производства товаров или услуг и их продажи.', 'world:economics/590'),
  ('obj:economic_household', 4, 'fact', 'fact', '', 'Домохозяйство одновременно потребляет блага и может предлагать труд.', 'world:economics/590'),
  ('obj:market', 4, 'fact', 'fact', '', 'Рынок связывает спрос покупателей и предложение продавцов.', 'world:economics/590'),
  ('obj:economic_competition', 4, 'fact', 'fact', '', 'Конкуренция побуждает продавцов учитывать спрос и улучшать условия предложения.', 'world:economics/590'),
  ('obj:investment', 4, 'fact', 'fact', '', 'Инвестиции увеличивают запас капитала или поддерживают его обновление.', 'world:economics/590'),
  ('obj:unemployment', 4, 'fact', 'fact', '', 'Спад производства может уменьшить спрос фирм на труд и увеличить безработицу.', 'world:economics/590'),
  ('obj:inflation', 4, 'fact', 'fact', '', 'Устойчивый рост общего уровня цен снижает покупательную способность денег.', 'world:economics/590'),
  ('obj:tax', 4, 'fact', 'fact', '', 'Налог перечисляется в публичные финансы по установленному правилу.', 'world:economics/590'),
  ('obj:export', 4, 'fact', 'fact', '', 'Экспорт связывает производство страны с внешним спросом.', 'world:economics/590'),
  ('obj:import', 4, 'fact', 'fact', '', 'Импорт расширяет доступ внутреннего рынка к товарам и услугам других стран.', 'world:economics/590');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:econ590_demand_falls', 'obj:demand', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:economics/590'),
  ('ev:econ590_price_rises', 'obj:price', 'sg', 'расти/вырасти', '', 0, 'высокий', 'world:economics/590'),
  ('ev:econ590_inflation_grows', 'obj:inflation', 'sg', 'расти/вырасти', '', 0, 'высокий', 'world:economics/590'),
  ('ev:econ590_interest_rises', 'obj:interest_rate', 'sg', 'расти/вырасти', '', 0, 'высокий', 'world:economics/590'),
  ('ev:econ590_credit_falls', 'obj:credit', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:economics/590'),
  ('ev:econ590_investment_falls', 'obj:investment', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:economics/590'),
  ('ev:econ590_production_falls', 'obj:production', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:economics/590'),
  ('ev:econ590_unemployment_grows', 'obj:unemployment', 'sg', 'расти/вырасти', '', 0, 'высокий', 'world:economics/590'),
  ('ev:econ590_competition_grows', 'obj:economic_competition', 'sg', 'усиливаться/усилиться', '', 0, 'высокий', 'world:economics/590'),
  ('ev:econ590_price_falls', 'obj:price', 'sg', 'снижаться/снизиться', '', 0, 'низкий', 'world:economics/590');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:econ590_demand_falls', 'ev:econ590_price_falls', 1, 'world:economics/590'),
  ('ev:econ590_price_rises', 'ev:econ590_inflation_grows', 1, 'world:economics/590'),
  ('ev:econ590_inflation_grows', 'ev:econ590_interest_rises', 1, 'world:economics/590'),
  ('ev:econ590_interest_rises', 'ev:econ590_credit_falls', 1, 'world:economics/590'),
  ('ev:econ590_credit_falls', 'ev:econ590_investment_falls', 1, 'world:economics/590'),
  ('ev:econ590_investment_falls', 'ev:econ590_production_falls', 1, 'world:economics/590'),
  ('ev:econ590_production_falls', 'ev:econ590_unemployment_grows', 1, 'world:economics/590'),
  ('ev:econ590_competition_grows', 'ev:econ590_price_falls', 2, 'world:economics/590'),
  ('ev:econ590_price_falls', 'ev:econ590_inflation_grows', 2, 'world:economics/590'),
  ('ev:econ590_investment_falls', 'ev:econ590_unemployment_grows', 2, 'world:economics/590');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:economic_firm', 'world:economics/590'),
  ('dom:science.economics', 'obj:economic_household', 'world:economics/590'),
  ('dom:science.economics', 'obj:market', 'world:economics/590'),
  ('dom:science.economics', 'obj:economic_competition', 'world:economics/590'),
  ('dom:science.economics', 'obj:investment', 'world:economics/590'),
  ('dom:science.economics', 'obj:unemployment', 'world:economics/590'),
  ('dom:science.economics', 'obj:inflation', 'world:economics/590'),
  ('dom:science.economics', 'obj:tax', 'world:economics/590'),
  ('dom:science.economics', 'obj:export', 'world:economics/590'),
  ('dom:science.economics', 'obj:import', 'world:economics/590');
