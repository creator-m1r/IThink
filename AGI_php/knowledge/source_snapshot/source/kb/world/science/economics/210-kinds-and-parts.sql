-- Экономика: виды и части экономических явлений.
-- Метка строк — source = 'world:economics/210'.
-- Источники: БРЭ; учебник «Обществознание», 8 класс; Налоговый кодекс РФ.

DELETE FROM rita_concept WHERE source = 'world:economics/210';
DELETE FROM rita_relation WHERE source = 'world:economics/210';
DELETE FROM rita_essence WHERE source = 'world:economics/210';
DELETE FROM rita_domain_member WHERE source = 'world:economics/210';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:tax_base', 'object', 'база', 'налоговый', '', 'f', 'kb', 'world:economics/210', 'kb', NULL),
  ('obj:income_tax', 'object', 'налог', 'подоходный', '', 'm', 'kb', 'world:economics/210', 'kb', NULL),
  ('obj:corporate_tax', 'object', 'налог', 'корпоративный', '', 'm', 'kb', 'world:economics/210', 'kb', NULL),
  ('obj:public_expenditure', 'object', 'расход', 'государственный', '', 'm', 'kb', 'world:economics/210', 'kb', NULL),
  ('obj:trade_barrier', 'object', 'барьер', 'торговый', '', 'm', 'kb', 'world:economics/210', 'kb', NULL),
  ('obj:exchange_rate_regime', 'object', 'режим', 'валютный', '', 'm', 'kb', 'world:economics/210', 'kb', NULL),
  ('obj:real_interest_rate', 'object', 'ставка', 'реальный процентный', '', 'f', 'kb', 'world:economics/210', 'kb', NULL),
  ('obj:inflation_target', 'object', 'уровень', 'целевой инфляционный', '', 'm', 'kb', 'world:economics/210', 'kb', NULL),
  ('obj:market_structure', 'object', 'структура', 'рыночный', '', 'f', 'kb', 'world:economics/210', 'kb', NULL),
  ('obj:monopolistic_competition', 'object', 'конкуренция', 'монополистический', '', 'f', 'kb', 'world:economics/210', 'kb', NULL),
  ('obj:price_signal', 'object', 'сигнал', 'ценовой', '', 'm', 'kb', 'world:economics/210', 'kb', NULL),
  ('obj:market_share', 'object', 'доля', 'рыночный', '', 'f', 'kb', 'world:economics/210', 'kb', NULL),
  ('obj:consumer_choice', 'object', 'выбор', 'потребительский', '', 'm', 'kb', 'world:economics/210', 'kb', NULL),
  ('obj:producer_choice', 'object', 'выбор', 'производственный', '', 'm', 'kb', 'world:economics/210', 'kb', NULL),
  ('obj:economic_profit', 'object', 'прибыль', 'экономический', '', 'f', 'kb', 'world:economics/210', 'kb', NULL),
  ('obj:auction', 'object', 'аукцион', '', '', 'm', 'kb', 'world:economics/210', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:tax_base', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:income_tax', 'is_a', 'obj:tax', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:corporate_tax', 'is_a', 'obj:tax', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:public_expenditure', 'is_a', 'obj:expense', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:trade_barrier', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:exchange_rate_regime', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:real_interest_rate', 'is_a', 'obj:interest_rate', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:inflation_target', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:market_structure', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:monopolistic_competition', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:price_signal', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:market_share', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:consumer_choice', 'is_a', 'obj:economic_choice', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:producer_choice', 'is_a', 'obj:economic_choice', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:economic_profit', 'is_a', 'obj:income', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:auction', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:public_expenditure', 'part_of', 'obj:public_finance', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:trade_barrier', 'part_of', 'obj:trade', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:exchange_rate_regime', 'part_of', 'obj:monetary_policy', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:market_structure', 'part_of', 'obj:market', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:monopolistic_competition', 'part_of', 'obj:market', NULL, 2, 'kb', 'world:economics/210', 'kb'),
  ('obj:market_share', 'has_quality', 'obj:quantity', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:consumer_choice', 'used_for', 'act:buy', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:producer_choice', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:tax_base', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:market_share', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/210', 'kb'),
  ('obj:auction', 'used_for', 'act:buy', NULL, 1, 'kb', 'world:economics/210', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:tax_base', 1, 'essential', 'is_a', 'obj:quantity', 'Налоговая база — величина, к которой применяют налоговую ставку для расчёта налога.', 'world:economics/210'),
  ('obj:income_tax', 1, 'essential', 'is_a', 'obj:tax', 'Подоходный налог — налог на доход физического лица или организации.', 'world:economics/210'),
  ('obj:corporate_tax', 1, 'essential', 'is_a', 'obj:tax', 'Корпоративный налог — налог на прибыль или доход организации.', 'world:economics/210'),
  ('obj:public_expenditure', 1, 'essential', 'is_a', 'obj:expense', 'Государственный расход — расход публичного бюджета на выполнение государственных функций и обязательств.', 'world:economics/210'),
  ('obj:trade_barrier', 1, 'essential', 'is_a', 'obj:notion', 'Торговый барьер — мера, которая ограничивает или удорожает международный обмен товарами и услугами.', 'world:economics/210'),
  ('obj:exchange_rate_regime', 1, 'essential', 'is_a', 'obj:notion', 'Валютный режим — установленный порядок формирования и регулирования обменного курса валюты.', 'world:economics/210'),
  ('obj:real_interest_rate', 1, 'essential', 'is_a', 'obj:interest_rate', 'Реальная процентная ставка — процентная ставка с поправкой на изменение уровня цен.', 'world:economics/210'),
  ('obj:inflation_target', 1, 'essential', 'is_a', 'obj:quantity', 'Целевой инфляционный уровень — желаемое значение темпа роста общего уровня цен, установленное денежными властями.', 'world:economics/210'),
  ('obj:market_structure', 1, 'essential', 'is_a', 'obj:notion', 'Рыночная структура — устройство рынка по числу продавцов, покупателей и степени конкуренции.', 'world:economics/210'),
  ('obj:monopolistic_competition', 1, 'essential', 'is_a', 'obj:activity', 'Монополистическая конкуренция — модель рынка с множеством продавцов дифференцированных товаров.', 'world:economics/210'),
  ('obj:price_signal', 1, 'essential', 'is_a', 'obj:notion', 'Ценовой сигнал — информация об относительной редкости товара и условиях его обмена, выраженная через цену.', 'world:economics/210'),
  ('obj:market_share', 1, 'essential', 'is_a', 'obj:quantity', 'Рыночная доля — часть общего объёма продаж или выпуска рынка, приходящаяся на участника.', 'world:economics/210'),
  ('obj:consumer_choice', 1, 'essential', 'is_a', 'obj:economic_choice', 'Потребительский выбор — решение потребителя о наборе товаров и услуг при ограниченном доходе.', 'world:economics/210'),
  ('obj:producer_choice', 1, 'essential', 'is_a', 'obj:economic_choice', 'Производственный выбор — решение производителя о товаре, технологии и объёме выпуска при ограниченных ресурсах.', 'world:economics/210'),
  ('obj:economic_profit', 1, 'essential', 'is_a', 'obj:income', 'Экономическая прибыль — доход от деятельности за вычетом явных и неявных издержек.', 'world:economics/210'),
  ('obj:auction', 1, 'essential', 'is_a', 'obj:activity', 'Аукцион — способ продажи, при котором цена определяется конкурентными предложениями участников.', 'world:economics/210'),
  ('obj:tax_base', 2, 'fact', 'fact', '', 'Налоговую базу умножают на налоговую ставку для расчёта суммы налога.', 'world:economics/210'),
  ('obj:real_interest_rate', 2, 'fact', 'fact', '', 'Реальная процентная ставка может быть ниже номинальной при положительной инфляции.', 'world:economics/210'),
  ('obj:monopolistic_competition', 2, 'fact', 'fact', '', 'При монополистической конкуренции продавцы различают товары маркой, качеством или местом продажи.', 'world:economics/210'),
  ('obj:market_share', 2, 'fact', 'fact', '', 'Рыночную долю рассчитывают как отношение продаж участника к общему объёму рынка.', 'world:economics/210'),
  ('obj:economic_profit', 2, 'fact', 'fact', '', 'Экономическая прибыль положительна, когда доход превышает сумму явных и неявных издержек.', 'world:economics/210'),
  ('obj:auction', 2, 'fact', 'fact', '', 'На аукционе победителем обычно становится участник с наиболее выгодным допустимым предложением.', 'world:economics/210');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:tax_base', 'world:economics/210'),
  ('dom:science.economics', 'obj:income_tax', 'world:economics/210'),
  ('dom:science.economics', 'obj:corporate_tax', 'world:economics/210'),
  ('dom:science.economics', 'obj:public_expenditure', 'world:economics/210'),
  ('dom:science.economics', 'obj:trade_barrier', 'world:economics/210'),
  ('dom:science.economics', 'obj:exchange_rate_regime', 'world:economics/210'),
  ('dom:science.economics', 'obj:real_interest_rate', 'world:economics/210'),
  ('dom:science.economics', 'obj:inflation_target', 'world:economics/210'),
  ('dom:science.economics', 'obj:market_structure', 'world:economics/210'),
  ('dom:science.economics', 'obj:monopolistic_competition', 'world:economics/210'),
  ('dom:science.economics', 'obj:price_signal', 'world:economics/210'),
  ('dom:science.economics', 'obj:market_share', 'world:economics/210'),
  ('dom:science.economics', 'obj:consumer_choice', 'world:economics/210'),
  ('dom:science.economics', 'obj:producer_choice', 'world:economics/210'),
  ('dom:science.economics', 'obj:economic_profit', 'world:economics/210'),
  ('dom:science.economics', 'obj:auction', 'world:economics/210');
