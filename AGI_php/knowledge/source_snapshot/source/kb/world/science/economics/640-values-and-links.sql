-- Экономика: дополнительные значения и связи, задача lw-economics-45.
-- Метка строк — source = 'world:economics/640'.

DELETE FROM rita_relation WHERE source = 'world:economics/640';
DELETE FROM rita_essence WHERE source = 'world:economics/640';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:policy_rate', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/640', 'kb'),
  ('obj:tax_expenditure', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/640', 'kb'),
  ('obj:public_procurement', 'can', 'act:buy', NULL, 1, 'kb', 'world:economics/640', 'kb'),
  ('obj:resource_allocation', 'can', 'act:plan', NULL, 1, 'kb', 'world:economics/640', 'kb'),
  ('obj:cost_effectiveness_analysis', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/640', 'kb'),
  ('obj:velocity_money', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/640', 'kb'),
  ('obj:search_unemployment', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/640', 'kb'),
  ('obj:discouraged_worker', 'part_of', 'obj:unemployment', NULL, 2, 'kb', 'world:economics/640', 'kb'),
  ('obj:discouraged_worker', 'can', 'act:work', NULL, 1, 'kb', 'world:economics/640', 'kb'),
  ('obj:working_poor', 'part_of', 'obj:poverty', NULL, 3, 'kb', 'world:economics/640', 'kb'),
  ('obj:working_poor', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/640', 'kb'),
  ('obj:income_mobility', 'part_of', 'obj:income', NULL, 1, 'kb', 'world:economics/640', 'kb'),
  ('obj:income_mobility', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/640', 'kb'),
  ('obj:tax_progressivity', 'part_of', 'obj:tax', NULL, 2, 'kb', 'world:economics/640', 'kb'),
  ('obj:tax_progressivity', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/640', 'kb'),
  ('obj:tariff_quota', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/640', 'kb'),
  ('obj:bilateral_trade_agreement', 'can', 'act:carry', NULL, 1, 'kb', 'world:economics/640', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:policy_rate', 3, 'fact', 'fact', '', 'Политическая ставка влияет на стоимость краткосрочного заимствования.', 'world:economics/640'),
  ('obj:tax_expenditure', 3, 'fact', 'fact', '', 'Налоговый расход уменьшает потенциальные бюджетные доходы по сравнению с обычным правилом налогообложения.', 'world:economics/640'),
  ('obj:public_procurement', 3, 'fact', 'fact', '', 'Государственная закупка может использовать конкурсный отбор поставщиков.', 'world:economics/640'),
  ('obj:resource_allocation', 3, 'fact', 'fact', '', 'Распределение ресурсов зависит от ограниченности ресурсов и выбранных целей.', 'world:economics/640'),
  ('obj:cost_effectiveness_analysis', 3, 'fact', 'fact', '', 'Затратно-результативный анализ сравнивает варианты по затратам на единицу результата.', 'world:economics/640'),
  ('obj:velocity_money', 3, 'fact', 'fact', '', 'Скорость обращения денег рассчитывают по потоку расходов и запасу денег за один период.', 'world:economics/640'),
  ('obj:search_unemployment', 3, 'fact', 'fact', '', 'Поисковая безработица обычно сокращается после нахождения подходящей работы.', 'world:economics/640'),
  ('obj:discouraged_worker', 3, 'fact', 'fact', '', 'Отчаявшийся работник не входит в рабочую силу, если не ищет работу и не готов приступить к ней.', 'world:economics/640'),
  ('obj:working_poor', 3, 'fact', 'fact', '', 'Работающая бедность может возникать при низкой оплате труда или недостаточной занятости.', 'world:economics/640'),
  ('obj:income_mobility', 3, 'fact', 'fact', '', 'Доходную мобильность сравнивают между периодами или поколениями.', 'world:economics/640'),
  ('obj:tax_progressivity', 3, 'fact', 'fact', '', 'Налоговая прогрессивность означает, что доля дохода, уплачиваемая в виде налога, растёт с доходом.', 'world:economics/640'),
  ('obj:tariff_quota', 3, 'fact', 'fact', '', 'Тарифная квота одновременно ограничивает объём импорта и устанавливает разные ставки пошлины.', 'world:economics/640'),
  ('obj:bilateral_trade_agreement', 3, 'fact', 'fact', '', 'Двустороннее торговое соглашение действует между двумя сторонами.', 'world:economics/640');
