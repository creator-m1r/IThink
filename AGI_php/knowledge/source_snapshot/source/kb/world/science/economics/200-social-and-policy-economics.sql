-- Экономика: социальные показатели, государственная политика и международные потоки.
-- Метка строк — source = 'world:economics/200'.
-- Источники: БРЭ; Всемирный банк; МВФ; ОЭСР; ПРООН.

DELETE FROM rita_concept WHERE source = 'world:economics/200';
DELETE FROM rita_relation WHERE source = 'world:economics/200';
DELETE FROM rita_essence WHERE source = 'world:economics/200';
DELETE FROM rita_domain_member WHERE source = 'world:economics/200';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:poverty', 'object', 'бедность', '', '', 'f', 'kb', 'world:economics/200', 'kb', NULL),
  ('obj:income_inequality', 'object', 'неравенство', 'доходный', '', 'n', 'kb', 'world:economics/200', 'kb', NULL),
  ('obj:gini_coefficient', 'object', 'коэффициент', 'джини', '', 'm', 'kb', 'world:economics/200', 'kb', NULL),
  ('obj:human_development_index', 'object', 'индекс', 'развитие человеческий', '', 'm', 'kb', 'world:economics/200', 'kb', NULL),
  ('obj:minimum_wage', 'object', 'зарплата', 'минимальный', '', 'f', 'kb', 'world:economics/200', 'kb', NULL),
  ('obj:price_discrimination', 'object', 'дискриминация', 'ценовой', '', 'f', 'kb', 'world:economics/200', 'kb', NULL),
  ('obj:deadweight_loss', 'object', 'потеря', 'безвозвратный', '', 'f', 'kb', 'world:economics/200', 'kb', NULL),
  ('obj:fiscal_multiplier', 'object', 'мультипликатор', 'бюджетный', '', 'm', 'kb', 'world:economics/200', 'kb', NULL),
  ('obj:automatic_stabilizer', 'object', 'стабилизатор', 'автоматический', '', 'm', 'kb', 'world:economics/200', 'kb', NULL),
  ('obj:current_account', 'object', 'счёт', 'текущий', '', 'm', 'kb', 'world:economics/200', 'kb', NULL),
  ('obj:capital_account', 'object', 'счёт', 'капитальный', '', 'm', 'kb', 'world:economics/200', 'kb', NULL),
  ('obj:foreign_direct_investment', 'object', 'инвестиция', 'прямой иностранный', '', 'f', 'kb', 'world:economics/200', 'kb', NULL),
  ('obj:venture_capital', 'object', 'капитал', 'венчурный', '', 'm', 'kb', 'world:economics/200', 'kb', NULL),
  ('obj:purchasing_power', 'object', 'способность', 'покупательный', '', 'f', 'kb', 'world:economics/200', 'kb', NULL),
  ('obj:economic_inequality', 'object', 'неравенство', 'экономический', '', 'n', 'kb', 'world:economics/200', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:poverty', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:income_inequality', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:gini_coefficient', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:human_development_index', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:minimum_wage', 'is_a', 'obj:wage', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:price_discrimination', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:deadweight_loss', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:fiscal_multiplier', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:automatic_stabilizer', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:current_account', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:capital_account', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:foreign_direct_investment', 'is_a', 'obj:investment', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:venture_capital', 'is_a', 'obj:capital_economic', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:purchasing_power', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:economic_inequality', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:gini_coefficient', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:human_development_index', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:foreign_direct_investment', 'part_of', 'obj:trade', NULL, 1, 'kb', 'world:economics/200', 'kb'),
  ('obj:venture_capital', 'used_for', 'act:buy', NULL, 1, 'kb', 'world:economics/200', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:poverty', 1, 'essential', 'is_a', 'obj:notion', 'Бедность — состояние, при котором доходов и ресурсов недостаточно для удовлетворения основных потребностей.', 'world:economics/200'),
  ('obj:income_inequality', 1, 'essential', 'is_a', 'obj:notion', 'Доходное неравенство — различие в распределении доходов между людьми или группами.', 'world:economics/200'),
  ('obj:gini_coefficient', 1, 'essential', 'is_a', 'obj:quantity', 'Джини коэффициент — числовая мера неравенства распределения доходов или другого признака.', 'world:economics/200'),
  ('obj:human_development_index', 1, 'essential', 'is_a', 'obj:quantity', 'Развитие человеческий индекс — составной показатель продолжительности жизни, образования и дохода.', 'world:economics/200'),
  ('obj:minimum_wage', 1, 'essential', 'is_a', 'obj:wage', 'Минимальная зарплата — установленный законом нижний предел оплаты труда.', 'world:economics/200'),
  ('obj:price_discrimination', 1, 'essential', 'is_a', 'obj:activity', 'Ценовая дискриминация — продажа одного товара или услуги разным покупателям по разным ценам не из-за различий в издержках.', 'world:economics/200'),
  ('obj:deadweight_loss', 1, 'essential', 'is_a', 'obj:quantity', 'Безвозвратная потеря — уменьшение общего излишка из-за сделки или распределения, препятствующего взаимовыгодному обмену.', 'world:economics/200'),
  ('obj:fiscal_multiplier', 1, 'essential', 'is_a', 'obj:quantity', 'Бюджетный мультипликатор — отношение изменения выпуска к первоначальному изменению государственных расходов или налогов.', 'world:economics/200'),
  ('obj:automatic_stabilizer', 1, 'essential', 'is_a', 'obj:notion', 'Автоматический стабилизатор — элемент бюджета, который смягчает колебания экономики без нового решения властей.', 'world:economics/200'),
  ('obj:current_account', 1, 'essential', 'is_a', 'obj:quantity', 'Текущий счёт — часть платёжного баланса, отражающая торговлю товарами и услугами, доходы и текущие трансферты.', 'world:economics/200'),
  ('obj:capital_account', 1, 'essential', 'is_a', 'obj:quantity', 'Капитальный счёт — часть платёжного баланса, отражающая капитальные трансферты и операции с нефинансовыми непроизводственными активами.', 'world:economics/200'),
  ('obj:foreign_direct_investment', 1, 'essential', 'is_a', 'obj:investment', 'Прямая иностранная инвестиция — вложение иностранного инвестора для длительного участия в предприятии другой страны.', 'world:economics/200'),
  ('obj:venture_capital', 1, 'essential', 'is_a', 'obj:capital_economic', 'Венчурный капитал — инвестиционный капитал для рискованных молодых компаний с возможностью быстрого роста.', 'world:economics/200'),
  ('obj:purchasing_power', 1, 'essential', 'is_a', 'obj:quantity', 'Покупательная способность — количество товаров и услуг, которое можно приобрести на данную сумму денег.', 'world:economics/200'),
  ('obj:economic_inequality', 1, 'essential', 'is_a', 'obj:notion', 'Экономическое неравенство — неодинаковое распределение доходов, богатства или доступа к ресурсам между субъектами.', 'world:economics/200');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:poverty', 2, 'fact', 'fact', '', 'Бедность измеряют по абсолютным и относительным порогам.', 'world:economics/200'),
  ('obj:gini_coefficient', 2, 'fact', 'fact', '', 'Коэффициент Джини равен нулю при полном равенстве и приближается к единице при большем неравенстве.', 'world:economics/200'),
  ('obj:human_development_index', 2, 'fact', 'fact', '', 'Индекс развития человеческого потенциала объединяет показатели здоровья, образования и материального уровня жизни.', 'world:economics/200'),
  ('obj:minimum_wage', 2, 'fact', 'fact', '', 'Минимальная заработная плата ограничивает оплату труда ниже установленного уровня.', 'world:economics/200'),
  ('obj:price_discrimination', 2, 'fact', 'fact', '', 'Ценовая дискриминация требует возможности различать покупателей и ограничивать перепродажу.', 'world:economics/200'),
  ('obj:fiscal_multiplier', 2, 'fact', 'fact', '', 'Бюджетный мультипликатор зависит от склонности тратить, налогов и импорта.', 'world:economics/200'),
  ('obj:automatic_stabilizer', 2, 'fact', 'fact', '', 'Прогрессивные налоги и пособия по безработице действуют как автоматические стабилизаторы.', 'world:economics/200'),
  ('obj:current_account', 2, 'fact', 'fact', '', 'Положительное сальдо текущего счёта означает, что поступления по его операциям превышают платежи.', 'world:economics/200'),
  ('obj:foreign_direct_investment', 2, 'fact', 'fact', '', 'Прямая иностранная инвестиция обычно предполагает влияние инвестора на управление предприятием.', 'world:economics/200'),
  ('obj:purchasing_power', 2, 'fact', 'fact', '', 'Покупательная способность денег снижается при росте общего уровня цен.', 'world:economics/200');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:poverty', 'world:economics/200'),
  ('dom:science.economics', 'obj:income_inequality', 'world:economics/200'),
  ('dom:science.economics', 'obj:gini_coefficient', 'world:economics/200'),
  ('dom:science.economics', 'obj:human_development_index', 'world:economics/200'),
  ('dom:science.economics', 'obj:minimum_wage', 'world:economics/200'),
  ('dom:science.economics', 'obj:price_discrimination', 'world:economics/200'),
  ('dom:science.economics', 'obj:deadweight_loss', 'world:economics/200'),
  ('dom:science.economics', 'obj:fiscal_multiplier', 'world:economics/200'),
  ('dom:science.economics', 'obj:automatic_stabilizer', 'world:economics/200'),
  ('dom:science.economics', 'obj:current_account', 'world:economics/200'),
  ('dom:science.economics', 'obj:capital_account', 'world:economics/200'),
  ('dom:science.economics', 'obj:foreign_direct_investment', 'world:economics/200'),
  ('dom:science.economics', 'obj:venture_capital', 'world:economics/200'),
  ('dom:science.economics', 'obj:purchasing_power', 'world:economics/200'),
  ('dom:science.economics', 'obj:economic_inequality', 'world:economics/200');
