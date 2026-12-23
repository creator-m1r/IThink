-- Экономика: числа и продолжение истории, задача lw-economics-48.
-- Метка строк — source = 'world:economics/670'.

DELETE FROM rita_measure WHERE source = 'world:economics/670';
DELETE FROM rita_history WHERE source = 'world:economics/670';
DELETE FROM rita_domain_member WHERE source = 'world:economics/670';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:gross_domestic_product', 'calculation_method_count_670', 'число основных способов расчёта валового внутреннего продукта', 3, 1, 'способ', 'Валовой внутренний продукт рассчитывают по расходам, доходам и добавленной стоимости.', 'kb', 'world:economics/670'),
  ('obj:gross_domestic_product', 'expenditure_component_count_670', 'число компонентов расчёта валового внутреннего продукта по расходам', 4, 1, 'компонент', 'Расходный метод включает потребление, инвестиции, государственные расходы и чистый экспорт.', 'kb', 'world:economics/670'),
  ('obj:money', 'basic_function_count_670', 'число основных функций денег', 3, 1, 'функция', 'Деньги служат мерой стоимости, средством обращения и средством сбережения.', 'kb', 'world:economics/670'),
  ('obj:bank', 'main_function_count_670', 'число основных функций банка', 3, 1, 'функция', 'К основным функциям банка относят привлечение вкладов, кредитование и проведение платежей.', 'kb', 'world:economics/670'),
  ('obj:tax', 'tax_level_count_670', 'число уровней налогов в Российской Федерации', 3, 1, 'уровень', 'Налоги в Российской Федерации разделяют на федеральные, региональные и местные.', 'kb', 'world:economics/670'),
  ('obj:trade', 'trade_direction_count_670', 'число основных направлений международной торговли', 2, 1, 'направление', 'Основные направления международной торговли — экспорт и импорт.', 'kb', 'world:economics/670'),
  ('obj:currency', 'kopeck_per_ruble_670', 'число копеек в одном рубле', 100, 1, 'копейка', 'Один рубль состоит из ста копеек.', 'kb', 'world:economics/670'),
  ('obj:budget', 'budget_period_month_count_670', 'число месяцев в годовом бюджетном периоде', 12, 1, 'месяц', 'Годовой бюджетный период обычно охватывает двенадцать месяцев.', 'kb', 'world:economics/670'),
  ('obj:unemployment', 'labour_market_status_count_670', 'число основных состояний участия населения в рынке труда', 2, 1, 'состояние', 'Население по участию в рынке труда разделяют на рабочую силу и лиц вне рабочей силы.', 'kb', 'world:economics/670'),
  ('obj:inflation', 'ecb_target_rate_670', 'ориентир среднесрочной инфляции Европейского центрального банка', 2, 1, '%', 'Европейский центральный банк устанавливает среднесрочную цель инфляции на уровне двух процентов.', 'kb', 'world:economics/670'),
  ('obj:bank', 'basel_pillar_count_670', 'число основных компонентов Базеля второго', 3, 1, 'компонент', 'Базельская система второго соглашения включает требования к капиталу, надзорный процесс и рыночную дисциплину.', 'kb', 'world:economics/670'),
  ('obj:public_finance', 'budget_balance_part_count_670', 'число основных частей бюджетного баланса', 2, 1, 'часть', 'Бюджетный баланс сопоставляет доходы и расходы.', 'kb', 'world:economics/670');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.economics', 73, 2057, '2057 год', 'В 2057 году Международный валютный фонд продолжит публиковать сопоставимые данные о производстве, доходах и расходах стран.', 'obj:gross_domestic_product', 'world:economics/670 — Международный валютный фонд, «National Accounts»'),
  ('dom:science.economics', 74, 2058, '2058 год', 'В 2058 году Всемирная торговая организация продолжит применять многосторонние правила международной торговли.', 'obj:trade', 'world:economics/670 — Всемирная торговая организация, «The WTO in brief»'),
  ('dom:science.economics', 75, 2059, '2059 год', 'В 2059 году Международная организация труда продолжит собирать сопоставимые сведения о занятости и безработице.', 'obj:unemployment', 'world:economics/670 — Международная организация труда, «ILOSTAT»'),
  ('dom:science.economics', 76, 2060, '2060 год', 'В 2060 году центральные банки продолжат использовать денежно-кредитную политику для поддержания ценовой и финансовой устойчивости.', 'obj:bank', 'world:economics/670 — Банк международных расчётов, «Annual Economic Report»'),
  ('dom:science.economics', 77, 2061, '2061 год', 'В 2061 году международные статистические организации продолжат развивать сопоставимые показатели экономического благосостояния.', 'obj:economic_welfare', 'world:economics/670 — Организация Объединённых Наций, «Sustainable Development Goals»'),
  ('dom:science.economics', 78, 2062, '2062 год', 'В 2062 году государственные органы продолжат публиковать данные о доходах и расходах публичных финансов.', 'obj:public_finance', 'world:economics/670 — Международный валютный фонд, «Government Finance Statistics Manual»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:gross_domestic_product', 'world:economics/670'),
  ('dom:science.economics', 'obj:money', 'world:economics/670'),
  ('dom:science.economics', 'obj:bank', 'world:economics/670'),
  ('dom:science.economics', 'obj:tax', 'world:economics/670'),
  ('dom:science.economics', 'obj:trade', 'world:economics/670'),
  ('dom:science.economics', 'obj:currency', 'world:economics/670'),
  ('dom:science.economics', 'obj:budget', 'world:economics/670'),
  ('dom:science.economics', 'obj:unemployment', 'world:economics/670'),
  ('dom:science.economics', 'obj:inflation', 'world:economics/670'),
  ('dom:science.economics', 'obj:public_finance', 'world:economics/670'),
  ('dom:science.economics', 'obj:economic_welfare', 'world:economics/670');
