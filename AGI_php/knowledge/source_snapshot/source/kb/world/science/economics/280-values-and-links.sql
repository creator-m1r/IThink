-- Экономика: значения и связи для дополнения понятий, задача lw-economics-9.
-- Метка строк — source = 'world:economics/280'.

DELETE FROM rita_relation WHERE source = 'world:economics/280';
DELETE FROM rita_essence WHERE source = 'world:economics/280';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:average_cost', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/280', 'kb'),
  ('obj:average_cost', 'used_for', 'act:count', NULL, 2, 'kb', 'world:economics/280', 'kb'),
  ('obj:total_cost', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/280', 'kb'),
  ('obj:total_cost', 'used_for', 'act:count', NULL, 2, 'kb', 'world:economics/280', 'kb'),
  ('obj:production_possibility_frontier', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/280', 'kb'),
  ('obj:quantitative_easing', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/280', 'kb'),
  ('obj:exchange_control', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/280', 'kb'),
  ('obj:capital_formation', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/280', 'kb'),
  ('obj:economic_depreciation', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/280', 'kb'),
  ('obj:economic_depreciation', 'used_for', 'act:count', NULL, 2, 'kb', 'world:economics/280', 'kb'),
  ('obj:real_gdp', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/280', 'kb'),
  ('obj:real_gdp', 'used_for', 'act:count', NULL, 2, 'kb', 'world:economics/280', 'kb'),
  ('obj:nominal_gdp', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/280', 'kb'),
  ('obj:nominal_gdp', 'used_for', 'act:count', NULL, 2, 'kb', 'world:economics/280', 'kb'),
  ('obj:consumer_confidence', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/280', 'kb'),
  ('obj:savings_rate', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/280', 'kb'),
  ('obj:savings_rate', 'used_for', 'act:plan', NULL, 2, 'kb', 'world:economics/280', 'kb'),
  ('obj:labor_force_participation', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/280', 'kb'),
  ('obj:labor_force_participation', 'used_for', 'act:count', NULL, 2, 'kb', 'world:economics/280', 'kb'),
  ('obj:wealth_distribution', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/280', 'kb'),
  ('obj:loan', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/280', 'kb'),
  ('obj:financial_intermediation', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/280', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:average_cost', 3, 'fact', 'fact', '', 'Средняя стоимость используется для сравнения затрат на единицу выпуска.', 'world:economics/280'),
  ('obj:total_cost', 3, 'fact', 'fact', '', 'Общая стоимость включает постоянные и переменные затраты.', 'world:economics/280'),
  ('obj:production_possibility_frontier', 3, 'fact', 'fact', '', 'Производственная возможностная граница показывает компромисс между альтернативными сочетаниями выпуска.', 'world:economics/280'),
  ('obj:quantitative_easing', 3, 'fact', 'fact', '', 'Количественное смягчение проводится центральным банком через покупку финансовых активов.', 'world:economics/280'),
  ('obj:exchange_control', 3, 'fact', 'fact', '', 'Валютный контроль устанавливает правила проведения валютных операций.', 'world:economics/280'),
  ('obj:capital_formation', 3, 'fact', 'fact', '', 'Капитальное формирование увеличивает производственный капитал через инвестиции.', 'world:economics/280'),
  ('obj:economic_depreciation', 3, 'fact', 'fact', '', 'Экономический износ может возникать из-за технологического устаревания актива.', 'world:economics/280'),
  ('obj:real_gdp', 3, 'fact', 'fact', '', 'Реальный внутренний продукт сопоставляет выпуск без непосредственного влияния изменения текущих цен.', 'world:economics/280'),
  ('obj:nominal_gdp', 3, 'fact', 'fact', '', 'Номинальный внутренний продукт оценивает выпуск по ценам соответствующего периода.', 'world:economics/280'),
  ('obj:consumer_confidence', 3, 'fact', 'fact', '', 'Потребительская уверенность отражает ожидания домохозяйств о будущем экономическом положении.', 'world:economics/280'),
  ('obj:savings_rate', 3, 'fact', 'fact', '', 'Норма сбережений растёт, когда доля дохода, направленная на сбережения, увеличивается.', 'world:economics/280'),
  ('obj:labor_force_participation', 3, 'fact', 'fact', '', 'Участие в рабочей силе измеряет долю населения, работающего или ищущего работу.', 'world:economics/280'),
  ('obj:wealth_distribution', 3, 'fact', 'fact', '', 'Имущественное распределение может быть неравномерным между группами населения.', 'world:economics/280'),
  ('obj:loan', 3, 'fact', 'fact', '', 'Заём создаёт для заёмщика обязательство вернуть полученные средства или имущество.', 'world:economics/280'),
  ('obj:financial_intermediation', 3, 'fact', 'fact', '', 'Финансовое посредничество направляет сбережения к заёмщикам через финансовые организации.', 'world:economics/280');
