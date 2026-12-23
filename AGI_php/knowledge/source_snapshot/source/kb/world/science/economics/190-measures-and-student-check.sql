-- Экономика: числа и связи для проверки ученика, раунд 21, задача 5.
-- Новых понятий, событий и шагов истории нет: используются понятия экономики.
-- Метка строк — source = 'world:economics/190'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: учебник «Обществознание», 8 класс; БРЭ; Налоговый кодекс РФ;
-- Федеральный закон «О Центральном банке Российской Федерации»; ВТО; Всемирный банк.

DELETE FROM rita_relation WHERE source = 'world:economics/190';
DELETE FROM rita_measure WHERE source = 'world:economics/190';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:budget', 'has_part', 'obj:income', NULL, 1, 'kb', 'world:economics/190', 'kb'),
  ('obj:budget', 'has_part', 'obj:expense', NULL, 2, 'kb', 'world:economics/190', 'kb'),
  ('obj:public_finance', 'has_part', 'obj:tax_revenue', NULL, 1, 'kb', 'world:economics/190', 'kb'),
  ('obj:public_finance', 'has_part', 'obj:budget_deficit', NULL, 2, 'kb', 'world:economics/190', 'kb'),
  ('obj:balance_of_payments', 'has_part', 'obj:trade_balance', NULL, 1, 'kb', 'world:economics/190', 'kb'),
  ('obj:balance_of_payments', 'has_part', 'obj:currency', NULL, 2, 'kb', 'world:economics/190', 'kb'),
  ('obj:economic_model', 'has_part', 'obj:economic_forecast', NULL, 1, 'kb', 'world:economics/190', 'kb'),
  ('obj:economic_model', 'has_part', 'obj:economic_risk', NULL, 2, 'kb', 'world:economics/190', 'kb'),
  ('obj:economic_welfare', 'has_part', 'obj:real_income', NULL, 1, 'kb', 'world:economics/190', 'kb'),
  ('obj:economic_welfare', 'has_part', 'obj:employment', NULL, 2, 'kb', 'world:economics/190', 'kb'),
  ('obj:aggregate_demand', 'has_part', 'obj:consumer', NULL, 1, 'kb', 'world:economics/190', 'kb'),
  ('obj:aggregate_demand', 'has_part', 'obj:investment', NULL, 2, 'kb', 'world:economics/190', 'kb'),
  ('obj:aggregate_supply', 'has_part', 'obj:production', NULL, 1, 'kb', 'world:economics/190', 'kb'),
  ('obj:aggregate_supply', 'has_part', 'obj:productivity', NULL, 2, 'kb', 'world:economics/190', 'kb'),
  ('obj:capital_market', 'used_for', 'act:buy', NULL, 1, 'kb', 'world:economics/190', 'kb'),
  ('obj:factor_market', 'used_for', 'act:work', NULL, 1, 'kb', 'world:economics/190', 'kb'),
  ('obj:economic_forecast', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/190', 'kb'),
  ('obj:economic_risk', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/190', 'kb'),
  ('obj:money_supply', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/190', 'kb'),
  ('obj:price_index', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/190', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:money', 'function_count_190', 'число основных функций денег', 3, 1, 'шт.', 'мера стоимости, средство обращения и средство сбережения в базовом курсе экономики', 'kb', 'world:economics/190 — учебник «Обществознание», 8 класс'),
  ('obj:economic_resource', 'factor_count_190', 'число основных факторов производства', 4, 1, 'шт.', 'труд, земля, капитал и предпринимательские способности в школьной классификации', 'kb', 'world:economics/190 — учебник «Обществознание», 8 класс'),
  ('obj:economic_system', 'basic_question_count_190', 'число основных вопросов экономики', 3, 1, 'шт.', 'что производить, как производить и для кого производить', 'kb', 'world:economics/190 — учебник «Обществознание», 8 класс'),
  ('obj:economic_agent', 'main_group_count_190', 'число основных групп экономических субъектов', 3, 1, 'шт.', 'домохозяйства, предприятия и государство в базовой модели экономики', 'kb', 'world:economics/190 — учебник «Обществознание», 8 класс'),
  ('obj:gross_domestic_product', 'calculation_method_count_190', 'число основных способов расчёта валового внутреннего продукта', 3, 1, 'шт.', 'по расходам, по доходам и по добавленной стоимости', 'kb', 'world:economics/190 — Большая российская энциклопедия, статья «Валовой внутренний продукт»'),
  ('obj:bank', 'main_function_count_190', 'число основных функций банка', 3, 1, 'шт.', 'привлечение вкладов, кредитование и проведение платежей в базовом учебном описании', 'kb', 'world:economics/190 — учебник «Обществознание», 8 класс'),
  ('obj:tax', 'level_count_rf_190', 'число уровней налогов в Российской Федерации', 3, 1, 'шт.', 'федеральные, региональные и местные налоги согласно Налоговому кодексу Российской Федерации', 'kb', 'world:economics/190 — Налоговый кодекс Российской Федерации, статья 12'),
  ('obj:trade', 'direction_count_190', 'число основных направлений внешней торговли', 2, 1, 'шт.', 'экспорт и импорт как вывоз товаров и ввоз товаров', 'kb', 'world:economics/190 — учебник «Обществознание», 8 класс'),
  ('obj:goods', 'basic_type_count_190', 'число основных видов экономических благ по назначению', 2, 1, 'шт.', 'потребительские блага и средства производства в базовой классификации', 'kb', 'world:economics/190 — учебник «Обществознание», 8 класс'),
  ('obj:consumer', 'main_choice_constraint_count_190', 'число основных ограничений выбора потребителя', 2, 1, 'шт.', 'доход потребителя и цены товаров ограничивают набор доступных покупок', 'kb', 'world:economics/190 — учебник «Обществознание», 8 класс'),
  ('obj:currency', 'kopeck_per_ruble_190', 'число копеек в одном рубле', 100, 1, 'коп.', 'один рубль состоит из ста копеек', 'kb', 'world:economics/190 — Федеральный закон «О Центральном банке Российской Федерации», статья 27'),
  ('obj:trade', 'wto_member_count_190', 'число членов Всемирной торговой организации', 166, 1, 'страна или таможенная территория', 'число членов после присоединения Комор и Тимора-Лешти в 2024 году', 'kb', 'world:economics/190 — Всемирная торговая организация, Members and Observers, 2024');
