-- Экономика: числа и продолжение истории, задача lw-economics-54.
-- Метка строк — source = 'world:economics/730'.

DELETE FROM rita_measure WHERE source = 'world:economics/730';
DELETE FROM rita_history WHERE source = 'world:economics/730';
DELETE FROM rita_domain_member WHERE source = 'world:economics/730';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:gross_domestic_product', 'calculation_method_count_730', 'число основных способов расчёта валового внутреннего продукта', 3, 1, 'способ', 'Валовой внутренний продукт рассчитывают по расходам, доходам и добавленной стоимости.', 'kb', 'world:economics/730 — Международный валютный фонд, «National Accounts»'),
  ('obj:gross_domestic_product', 'expenditure_component_count_730', 'число компонентов расчёта валового внутреннего продукта по расходам', 4, 1, 'компонент', 'Расходный метод включает потребление, инвестиции, государственные расходы и чистый экспорт.', 'kb', 'world:economics/730 — Организация экономического сотрудничества и развития, «National Accounts»'),
  ('obj:money', 'basic_function_count_730', 'число основных функций денег', 3, 1, 'функция', 'Деньги служат мерой стоимости, средством обращения и средством сбережения.', 'kb', 'world:economics/730 — учебник «Экономика», базовый курс'),
  ('obj:bank', 'main_function_count_730', 'число основных функций банка', 3, 1, 'функция', 'К основным функциям банка относят привлечение вкладов, кредитование и проведение платежей.', 'kb', 'world:economics/730 — Банк международных расчётов, «Annual Economic Report»'),
  ('obj:tax', 'tax_level_count_730', 'число уровней налогов в Российской Федерации', 3, 1, 'уровень', 'Налоги в Российской Федерации разделяют на федеральные, региональные и местные.', 'kb', 'world:economics/730 — Налоговый кодекс Российской Федерации, статья 12'),
  ('obj:trade', 'trade_direction_count_730', 'число основных направлений международной торговли', 2, 1, 'направление', 'Основные направления международной торговли — экспорт и импорт.', 'kb', 'world:economics/730 — Всемирная торговая организация, «The WTO in brief»'),
  ('obj:currency', 'kopeck_per_ruble_730', 'число копеек в одном рубле', 100, 1, 'копейка', 'Один рубль состоит из ста копеек.', 'kb', 'world:economics/730 — Федеральный закон «О Центральном банке Российской Федерации», статья 27'),
  ('obj:budget', 'budget_period_month_count_730', 'число месяцев в годовом бюджетном периоде', 12, 1, 'месяц', 'Годовой бюджетный период обычно охватывает двенадцать месяцев.', 'kb', 'world:economics/730 — Международный валютный фонд, «Government Finance Statistics Manual»'),
  ('obj:unemployment', 'labour_market_status_count_730', 'число основных состояний участия населения в рынке труда', 2, 1, 'состояние', 'Население по участию в рынке труда разделяют на рабочую силу и лиц вне рабочей силы.', 'kb', 'world:economics/730 — Международная организация труда, «Labour force statistics»'),
  ('obj:inflation', 'ecb_target_rate_730', 'ориентир среднесрочной инфляции Европейского центрального банка', 2, 1, '%', 'Европейский центральный банк устанавливает среднесрочную цель инфляции на уровне двух процентов.', 'kb', 'world:economics/730 — Европейский центральный банк, «Inflation target»'),
  ('obj:bank', 'basel_pillar_count_730', 'число основных компонентов Базеля второго', 3, 1, 'компонент', 'Базельская система второго соглашения включает требования к капиталу, надзорный процесс и рыночную дисциплину.', 'kb', 'world:economics/730 — Базельский комитет по банковскому надзору, «Basel II»'),
  ('obj:public_finance', 'budget_balance_part_count_730', 'число основных частей бюджетного баланса', 2, 1, 'часть', 'Бюджетный баланс сопоставляет доходы и расходы.', 'kb', 'world:economics/730 — Международный валютный фонд, «Government Finance Statistics Manual»');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.economics', 79, 2063, '2063 год', 'В 2063 году международные статистические организации продолжат сопоставлять данные о производстве и доходах стран.', 'obj:gross_domestic_product', 'world:economics/730 — Международный валютный фонд, «National Accounts»'),
  ('dom:science.economics', 80, 2064, '2064 год', 'В 2064 году Всемирная торговая организация продолжит координировать многосторонние правила международной торговли.', 'obj:trade', 'world:economics/730 — Всемирная торговая организация, «The WTO in brief»'),
  ('dom:science.economics', 81, 2065, '2065 год', 'В 2065 году Международная организация труда продолжит публиковать сопоставимые сведения о занятости и безработице.', 'obj:unemployment', 'world:economics/730 — Международная организация труда, «ILOSTAT»'),
  ('dom:science.economics', 82, 2066, '2066 год', 'В 2066 году центральные банки продолжат применять денежно-кредитную политику для поддержания ценовой устойчивости.', 'obj:bank', 'world:economics/730 — Банк международных расчётов, «Annual Economic Report»'),
  ('dom:science.economics', 83, 2067, '2067 год', 'В 2067 году международные организации продолжат развивать показатели экономического благосостояния и устойчивого развития.', 'obj:economic_welfare', 'world:economics/730 — Организация Объединённых Наций, «Sustainable Development Goals»'),
  ('dom:science.economics', 84, 2068, '2068 год', 'В 2068 году государственные органы продолжат публиковать данные о доходах и расходах публичных финансов.', 'obj:public_finance', 'world:economics/730 — Международный валютный фонд, «Government Finance Statistics Manual»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:gross_domestic_product', 'world:economics/730'),
  ('dom:science.economics', 'obj:money', 'world:economics/730'),
  ('dom:science.economics', 'obj:bank', 'world:economics/730'),
  ('dom:science.economics', 'obj:tax', 'world:economics/730'),
  ('dom:science.economics', 'obj:trade', 'world:economics/730'),
  ('dom:science.economics', 'obj:currency', 'world:economics/730'),
  ('dom:science.economics', 'obj:budget', 'world:economics/730'),
  ('dom:science.economics', 'obj:unemployment', 'world:economics/730'),
  ('dom:science.economics', 'obj:inflation', 'world:economics/730'),
  ('dom:science.economics', 'obj:public_finance', 'world:economics/730'),
  ('dom:science.economics', 'obj:economic_welfare', 'world:economics/730');
