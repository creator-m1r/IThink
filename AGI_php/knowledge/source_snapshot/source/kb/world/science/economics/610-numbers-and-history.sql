-- Экономика: полезные числа и продолжение истории, задача lw-economics-42.
-- Метка строк — source = 'world:economics/610'.

DELETE FROM rita_measure WHERE source LIKE 'world:economics/610%';
DELETE FROM rita_history WHERE source LIKE 'world:economics/610%';
DELETE FROM rita_domain_member WHERE source = 'world:economics/610';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:gross_domestic_product', 'expenditure_component_count_610', 'число основных компонентов расчёта валового внутреннего продукта по расходам', 4, 1, 'компонент', 'Расходный метод включает потребление, инвестиции, государственные расходы и чистый экспорт.', 'kb', 'world:economics/610 — Организация экономического сотрудничества и развития, «National Accounts»'),
  ('obj:gross_domestic_product', 'quarter_count_610', 'число кварталов в календарном году', 4, 1, 'квартал', 'Календарный год состоит из четырёх кварталов.', 'kb', 'world:economics/610 — Международный валютный фонд, «National Accounts»'),
  ('obj:inflation', 'ecb_target_610', 'ориентир среднесрочной инфляции Европейского центрального банка', 2, 1, '%', 'Европейский центральный банк определяет среднесрочную цель инфляции на уровне двух процентов.', 'kb', 'world:economics/610 — Европейский центральный банк, «Inflation target»'),
  ('obj:unemployment', 'labour_force_age_lower_bound_610', 'нижняя возрастная граница статистики рабочей силы в международной практике', 15, 1, 'год', 'Международная организация труда обычно рассматривает население трудоспособного возраста начиная с пятнадцати лет, если национальная статистика не устанавливает иначе.', 'kb', 'world:economics/610 — Международная организация труда, «Labour force statistics»'),
  ('obj:bank', 'basel_pillar_count_610', 'число основных компонентов Базеля второго', 3, 1, 'компонент', 'Базельская система второго соглашения включает минимальные требования к капиталу, надзорный процесс и рыночную дисциплину.', 'kb', 'world:economics/610 — Базельский комитет по банковскому надзору, «Basel II»'),
  ('obj:tax', 'eu_vat_minimum_rate_610', 'минимальная стандартная ставка налога на добавленную стоимость в Европейском союзе', 15, 1, '%', 'Право Европейского союза устанавливает минимальную стандартную ставку налога на добавленную стоимость в размере пятнадцати процентов.', 'kb', 'world:economics/610 — Европейская комиссия, «VAT rates»'),
  ('obj:trade', 'wto_member_count_610', 'число членов Всемирной торговой организации', 166, 1, 'член', 'Всемирная торговая организация насчитывает сто шестьдесят шесть членов.', 'kb', 'world:economics/610 — Всемирная торговая организация, «Members and Observers»'),
  ('obj:money', 'euro_area_country_count_610', 'число стран зоны евро', 21, 1, 'страна', 'В зоне евро участвует двадцать одна страна Европейского союза.', 'kb', 'world:economics/610 — Европейский центральный банк, «The euro area»'),
  ('obj:public_finance', 'fiscal_year_month_count_610', 'число месяцев в финансовом году', 12, 1, 'месяц', 'Финансовый год обычно охватывает двенадцать последовательных месяцев.', 'kb', 'world:economics/610 — Международный валютный фонд, «Government Finance Statistics Manual»'),
  ('obj:credit', 'loan_payment_part_count_610', 'число основных частей платежа по кредиту', 2, 1, 'часть', 'Платёж по кредиту включает погашение основного долга и проценты, если договор не устанавливает иное.', 'kb', 'world:economics/610 — Банк международных расчётов, «Credit risk»'),
  ('obj:production', 'basic_factor_count_610', 'число базовых факторов производства', 4, 1, 'фактор', 'К базовым факторам производства относят труд, землю, капитал и предпринимательские способности.', 'kb', 'world:economics/610 — Всемирный банк, «The Changing Wealth of Nations»'),
  ('obj:currency', 'kopeck_per_ruble_610', 'число копеек в рубле', 100, 1, 'копейка', 'Один рубль состоит из ста копеек.', 'kb', 'world:economics/610 — Федеральный закон «О Центральном банке Российской Федерации», статья 27');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.economics', 67, 2051, '2051 год', 'В 2051 году Международный валютный фонд продолжит публиковать международные сопоставления экономического роста и финансовой устойчивости.', 'obj:economics', 'world:economics/610 — Международный валютный фонд, «World Economic Outlook»'),
  ('dom:science.economics', 68, 2052, '2052 год', 'В 2052 году Всемирная торговая организация продолжит применять многосторонние правила торговли между странами.', 'obj:trade', 'world:economics/610 — Всемирная торговая организация, «The WTO in brief»'),
  ('dom:science.economics', 69, 2053, '2053 год', 'В 2053 году Международная организация труда продолжит собирать сопоставимые сведения о занятости и безработице.', 'obj:unemployment', 'world:economics/610 — Международная организация труда, «ILOSTAT»'),
  ('dom:science.economics', 70, 2054, '2054 год', 'В 2054 году международные обсуждения экономического благосостояния будут учитывать показатели устойчивого развития.', 'obj:economic_welfare', 'world:economics/610 — Организация Объединённых Наций, «Sustainable Development Goals»'),
  ('dom:science.economics', 71, 2055, '2055 год', 'В 2055 году Базельский комитет продолжит координировать международные подходы к регулированию банков.', 'obj:bank', 'world:economics/610 — Базельский комитет по банковскому надзору, «About the Basel Committee»'),
  ('dom:science.economics', 72, 2056, '2056 год', 'В 2056 году Европейский центральный банк продолжит проводить единую денежно-кредитную политику стран зоны евро.', 'obj:money', 'world:economics/610 — Европейский центральный банк, «Monetary policy»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:gross_domestic_product', 'world:economics/610'),
  ('dom:science.economics', 'obj:inflation', 'world:economics/610'),
  ('dom:science.economics', 'obj:unemployment', 'world:economics/610'),
  ('dom:science.economics', 'obj:bank', 'world:economics/610'),
  ('dom:science.economics', 'obj:tax', 'world:economics/610'),
  ('dom:science.economics', 'obj:trade', 'world:economics/610'),
  ('dom:science.economics', 'obj:money', 'world:economics/610'),
  ('dom:science.economics', 'obj:public_finance', 'world:economics/610'),
  ('dom:science.economics', 'obj:credit', 'world:economics/610'),
  ('dom:science.economics', 'obj:production', 'world:economics/610'),
  ('dom:science.economics', 'obj:currency', 'world:economics/610'),
  ('dom:science.economics', 'obj:economics', 'world:economics/610'),
  ('dom:science.economics', 'obj:economic_welfare', 'world:economics/610');
