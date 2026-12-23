-- Экономика: числовые параметры и связи для проверки ученика.
-- Новых понятий нет: используются понятия, уже принадлежащие ветви экономики.
-- Метка строк — source = 'world:economics/100'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник «Обществознание», 8 класс; Налоговый кодекс Российской Федерации;
-- Большая российская энциклопедия, статьи «Деньги», «Банк», «Валовой внутренний продукт».

DELETE FROM rita_relation WHERE source = 'world:economics/100';
DELETE FROM rita_measure WHERE source = 'world:economics/100';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:consumer', 'used_for', 'act:buy', NULL, 1, 'kb', 'world:economics/100', 'kb'),
  ('obj:economic_resource', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/100', 'kb'),
  ('obj:capital_economic', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:economics/100', 'kb'),
  ('obj:savings', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/100', 'kb'),
  ('obj:employment', 'used_for', 'act:work', NULL, 1, 'kb', 'world:economics/100', 'kb'),
  ('obj:productivity', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/100', 'kb'),
  ('obj:economic_growth', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/100', 'kb'),
  ('obj:economic_system', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/100', 'kb'),
  ('obj:economic_agent', 'used_for', 'act:work', NULL, 1, 'kb', 'world:economics/100', 'kb'),
  ('obj:public_good', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:economics/100', 'kb'),
  ('obj:budget_deficit', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/100', 'kb'),
  ('obj:gross_domestic_product', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/100', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:money', 'function_count', 'число основных функций денег', 3, 1, 'шт.', 'мера стоимости, средство обращения и средство сбережения в базовом курсе экономики', 'kb', 'world:economics/100 — учебник «Обществознание», 8 класс'),
  ('obj:economic_resource', 'factor_count', 'число основных факторов производства', 4, 1, 'шт.', 'труд, земля, капитал и предпринимательские способности в школьной классификации', 'kb', 'world:economics/100 — учебник «Обществознание», 8 класс'),
  ('obj:economic_system', 'basic_question_count', 'число основных вопросов экономики', 3, 1, 'шт.', 'что производить, как производить и для кого производить', 'kb', 'world:economics/100 — учебник «Обществознание», 8 класс'),
  ('obj:economic_agent', 'main_group_count', 'число основных групп экономических субъектов', 3, 1, 'шт.', 'домохозяйства, предприятия и государство в базовой модели экономики', 'kb', 'world:economics/100 — учебник «Обществознание», 8 класс'),
  ('obj:gross_domestic_product', 'calculation_method_count', 'число основных способов расчёта валового внутреннего продукта', 3, 1, 'шт.', 'по расходам, по доходам и по добавленной стоимости; методы описывают один показатель с разных сторон', 'kb', 'world:economics/100 — Большая российская энциклопедия, статья «Валовой внутренний продукт»'),
  ('obj:bank', 'main_function_count', 'число основных функций банка', 3, 1, 'шт.', 'привлечение вкладов, кредитование и проведение платежей в базовом учебном описании', 'kb', 'world:economics/100 — учебник «Обществознание», 8 класс'),
  ('obj:tax', 'level_count_rf', 'число уровней налогов в Российской Федерации', 3, 1, 'шт.', 'федеральные, региональные и местные налоги согласно Налоговому кодексу Российской Федерации', 'kb', 'world:economics/100 — Налоговый кодекс Российской Федерации, статья 12'),
  ('obj:trade', 'direction_count', 'число основных направлений внешней торговли', 2, 1, 'шт.', 'экспорт и импорт как вывоз товаров и ввоз товаров', 'kb', 'world:economics/100 — учебник «Обществознание», 8 класс'),
  ('obj:goods', 'basic_type_count', 'число основных видов экономических благ по назначению', 2, 1, 'шт.', 'потребительские блага и средства производства в базовой классификации', 'kb', 'world:economics/100 — учебник «Обществознание», 8 класс'),
  ('obj:consumer', 'main_choice_constraint_count', 'число основных ограничений выбора потребителя', 2, 1, 'шт.', 'доход потребителя и цены товаров ограничивают набор доступных покупок', 'kb', 'world:economics/100 — учебник «Обществознание», 8 класс'),
  ('obj:production', 'basic_factor_count_100', 'число основных факторов производства', 4, 1, 'шт.', 'труд, земля, капитал и предпринимательские способности; параметр приведён для повторения темы производства', 'kb', 'world:economics/100 — учебник «Обществознание», 8 класс'),
  ('obj:income', 'main_source_count', 'число основных источников дохода', 3, 1, 'шт.', 'заработная плата, прибыль и доход от собственности в базовом учебном перечислении', 'kb', 'world:economics/100 — учебник «Обществознание», 8 класс'),
  ('obj:expense', 'main_type_count_100', 'число основных видов расходов предприятия', 2, 1, 'шт.', 'постоянные и переменные расходы в базовой экономической модели', 'kb', 'world:economics/100 — учебник «Обществознание», 8 класс'),
  ('obj:currency', 'exchange_pair_currency_count', 'число валют в валютной паре', 2, 1, 'шт.', 'обменный курс выражает стоимость одной валюты в единицах другой валюты', 'kb', 'world:economics/100 — Большая российская энциклопедия, статья «Валютный курс»'),
  ('obj:family_budget', 'balance_side_count_100', 'число сторон баланса семейного бюджета', 2, 1, 'шт.', 'доходы и расходы сопоставляют при составлении бюджета семьи', 'kb', 'world:economics/100 — учебник «Обществознание», 8 класс');
