-- Экономика: дополнительные значения и связи, задача lw-economics-51.
-- Источники: учебники макроэкономики, МВФ и ОЭСР.
-- Метка строк — source = 'world:economics/700'.

DELETE FROM rita_relation WHERE source = 'world:economics/700';
DELETE FROM rita_essence WHERE source = 'world:economics/700';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:producer_price_index', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:employment_rate', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:labor_force_participation_rate', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:total_factor_productivity', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:capital_productivity', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:consumption_function', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:saving_function', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:investment_function', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:multiplier_effect', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:accelerator_effect', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:balanced_growth', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:solow_model', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:taylor_rule', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:currency_crisis', 'used_for', 'act:compare', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:producer_price_index', 'has_prop', 'prop:property', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:employment_rate', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:total_factor_productivity', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/700', 'kb'),
  ('obj:currency_crisis', 'has_part', 'obj:currency', 1, 1, 'kb', 'world:economics/700', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:producer_price_index', 3, 'fact', 'fact', '', 'Индекс цен производителей может опережать изменение потребительских цен, если изменение издержек передаётся покупателям.', 'world:economics/700'),
  ('obj:employment_rate', 3, 'fact', 'fact', '', 'Уровень занятости растёт, если доля занятых в соответствующем населении увеличивается.', 'world:economics/700'),
  ('obj:labor_force_participation_rate', 3, 'fact', 'fact', '', 'Уровень участия в рабочей силе включает занятых и безработных, которые ищут работу.', 'world:economics/700'),
  ('obj:total_factor_productivity', 3, 'fact', 'fact', '', 'Совокупная факторная производительность не равна производительности одного отдельно взятого фактора.', 'world:economics/700'),
  ('obj:capital_productivity', 3, 'fact', 'fact', '', 'Капитальная производительность может повышаться при выпуске большего объёма продукции тем же запасом капитала.', 'world:economics/700'),
  ('obj:consumption_function', 3, 'fact', 'fact', '', 'Потребительская функция связывает расходы домохозяйств с их доходом и другими условиями выбора.', 'world:economics/700'),
  ('obj:saving_function', 3, 'fact', 'fact', '', 'Сберегательная функция показывает часть дохода, которая не направляется на текущее потребление.', 'world:economics/700'),
  ('obj:investment_function', 3, 'fact', 'fact', '', 'Инвестиционная функция описывает зависимость инвестиционных расходов от дохода, ставки и ожиданий.', 'world:economics/700'),
  ('obj:multiplier_effect', 3, 'fact', 'fact', '', 'Мультипликаторный эффект тем сильнее, чем большая доля дополнительного дохода возвращается в расходы.', 'world:economics/700'),
  ('obj:accelerator_effect', 3, 'fact', 'fact', '', 'Акселераторный эффект связывает изменение спроса или выпуска с изменением инвестиций.', 'world:economics/700'),
  ('obj:balanced_growth', 3, 'fact', 'fact', '', 'Сбалансированный рост предполагает согласованное расширение взаимозависимых отраслей и факторов производства.', 'world:economics/700'),
  ('obj:solow_model', 3, 'fact', 'fact', '', 'Модель Солоу различает вклад накопления капитала, роста труда и технологического прогресса в выпуск.', 'world:economics/700'),
  ('obj:taylor_rule', 3, 'fact', 'fact', '', 'Правило Тейлора не заменяет решение центрального банка и служит ориентиром для процентной ставки.', 'world:economics/700'),
  ('obj:currency_crisis', 3, 'fact', 'fact', '', 'Валютный кризис может вынудить центральный банк повышать ставку или расходовать международные резервы.', 'world:economics/700');
