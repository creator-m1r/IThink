-- Экономика: числовые параметры и связи, по которым Рита задаёт вопросы ученику.
-- Все понятия принадлежат предыдущим задачам или ветви общества; новых владельцев здесь нет.
-- Метка строк — source = 'world:economics/50'. Договор: Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Налоговый кодекс РФ, Трудовой кодекс РФ, Росстат, ВТО, Всемирный банк,
-- Банк России и учебник обществознания, 8 класс.

DELETE FROM rita_relation WHERE source = 'world:economics/50';
DELETE FROM rita_measure WHERE source = 'world:economics/50';
DELETE FROM rita_domain_member WHERE source = 'world:economics/50';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:economics', 'has_part', 'obj:money', NULL, 1, 'kb', 'world:economics/50', 'kb'),
  ('obj:economics', 'has_part', 'obj:market', NULL, 2, 'kb', 'world:economics/50', 'kb'),
  ('obj:economics', 'has_part', 'obj:goods', NULL, 3, 'kb', 'world:economics/50', 'kb'),
  ('obj:economics', 'has_part', 'obj:service', NULL, 4, 'kb', 'world:economics/50', 'kb'),
  ('obj:economics', 'has_part', 'obj:tax', NULL, 5, 'kb', 'world:economics/50', 'kb'),
  ('obj:economics', 'has_part', 'obj:family_budget', NULL, 6, 'kb', 'world:economics/50', 'kb'),
  ('obj:economics', 'has_part', 'obj:bank', NULL, 7, 'kb', 'world:economics/50', 'kb'),
  ('obj:economics', 'has_part', 'obj:trade', NULL, 8, 'kb', 'world:economics/50', 'kb'),
  ('obj:economics', 'has_part', 'obj:enterprise', NULL, 9, 'kb', 'world:economics/50', 'kb'),
  ('obj:economics', 'has_part', 'obj:production', NULL, 10, 'kb', 'world:economics/50', 'kb'),
  ('obj:market', 'used_for', 'act:work', NULL, 1, 'kb', 'world:economics/50', 'kb'),
  ('obj:goods', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:economics/50', 'kb'),
  ('obj:service', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:economics/50', 'kb'),
  ('obj:price', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/50', 'kb'),
  ('obj:demand', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/50', 'kb'),
  ('obj:supply', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/50', 'kb'),
  ('obj:wage', 'used_for', 'act:live', NULL, 1, 'kb', 'world:economics/50', 'kb'),
  ('obj:income', 'used_for', 'act:live', NULL, 1, 'kb', 'world:economics/50', 'kb'),
  ('obj:profit', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:economics/50', 'kb'),
  ('obj:tax', 'used_for', 'act:help_people', NULL, 1, 'kb', 'world:economics/50', 'kb'),
  ('obj:family_budget', 'used_for', 'act:plan', NULL, 1, 'kb', 'world:economics/50', 'kb'),
  ('obj:money', 'used_for', 'act:count', NULL, 1, 'kb', 'world:economics/50', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:economics', 'basic_process_count', 'число основных процессов экономики', 4, 1, 'шт.', 'производство, распределение, обмен и потребление; школьное определение состава экономики', 'kb', 'world:economics/50 — учебник «Обществознание», 8 класс'),
  ('obj:market', 'participant_side_count', 'число основных сторон рынка', 2, 1, 'шт.', 'покупатели и продавцы; стороны рынка в базовой учебной модели', 'kb', 'world:economics/50 — учебник «Обществознание», 8 класс'),
  ('obj:family_budget', 'component_count', 'число основных частей бюджета семьи', 2, 1, 'шт.', 'доходы и расходы семьи; срок бюджета может быть любым', 'kb', 'world:economics/50 — учебник «Обществознание», 8 класс'),
  ('obj:tax', 'main_type_count', 'число основных видов налогов', 2, 1, 'шт.', 'прямые и косвенные налоги в школьной классификации', 'kb', 'world:economics/50 — учебник «Обществознание», 8 класс'),
  ('obj:money', 'kopeck_per_ruble', 'число копеек в одном рубле', 100, 1, 'коп.', 'денежная единица Российской Федерации; один рубль состоит из ста копеек', 'kb', 'world:economics/50 — Федеральный закон «О Центральном банке Российской Федерации», статья 27'),
  ('obj:currency', 'kopeck_per_ruble', 'число копеек в одном рубле', 100, 1, 'коп.', 'для российского рубля; валюты разных стран имеют разные денежные единицы', 'kb', 'world:economics/50 — Федеральный закон «О Центральном банке Российской Федерации», статья 27'),
  ('obj:inflation', 'bank_of_russia_target', 'цель по инфляции Банка России', 4, 1, '%', 'цель для среднесрочного периода; фактическая инфляция может отличаться', 'kb', 'world:economics/50 — Банк России, Основные направления единой государственной денежно-кредитной политики'),
  ('obj:wage', 'minimum_monthly_wage_2025', 'минимальный размер оплаты труда с 2025 года', 22440, 1, '₽/мес', 'значение в Российской Федерации с 1 января 2025 года; региональные соглашения могут устанавливать более высокий размер', 'kb', 'world:economics/50 — Федеральный закон от 29 октября 2024 года № 365-ФЗ'),
  ('obj:trade', 'wto_member_count_2024', 'число членов Всемирной торговой организации', 166, 1, 'страна или таможенная территория', 'число членов после присоединения Комор и Тимора-Лешти в 2024 году', 'kb', 'world:economics/50 — Всемирная торговая организация, Members and Observers, 2024'),
  ('obj:bank', 'world_bank_member_count_2025', 'число стран — членов Всемирного банка', 189, 1, 'страна', 'число стран — членов Международного банка реконструкции и развития в 2025 году', 'kb', 'world:economics/50 — Всемирный банк, Member Countries, 2025'),
  ('obj:enterprise', 'small_enterprise_employee_limit', 'предельная численность работников малого предприятия', 100, 1, 'чел.', 'верхняя граница для малого предприятия в Российской Федерации; микропредприятие имеет меньшую границу', 'kb', 'world:economics/50 — Федеральный закон № 209-ФЗ, статья 4'),
  ('obj:credit', 'party_count', 'число основных сторон кредитного договора', 2, 1, 'шт.', 'кредитор передаёт средства, а заёмщик обязан их вернуть на условиях договора', 'kb', 'world:economics/50 — Гражданский кодекс Российской Федерации, статья 819'),
  ('obj:production', 'basic_factor_count', 'число основных факторов производства', 4, 1, 'шт.', 'труд, земля, капитал и предпринимательские способности в школьной классификации', 'kb', 'world:economics/50 — учебник «Обществознание», 8 класс'),
  ('obj:family_budget', 'food_expense_share_2023', 'доля расходов домашних хозяйств на продукты питания в 2023 году', 297, 10, '%', 'средняя доля по Российской Федерации; зависит от дохода и состава семьи', 'kb', 'world:economics/50 — Росстат, «Доходы, расходы и потребление домашних хозяйств», 2023');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.economics', 'obj:economics', 'world:economics/50'),
  ('dom:science.economics', 'obj:money', 'world:economics/50'),
  ('dom:science.economics', 'obj:market', 'world:economics/50'),
  ('dom:science.economics', 'obj:goods', 'world:economics/50'),
  ('dom:science.economics', 'obj:service', 'world:economics/50'),
  ('dom:science.economics', 'obj:tax', 'world:economics/50'),
  ('dom:science.economics', 'obj:family_budget', 'world:economics/50'),
  ('dom:science.economics', 'obj:bank', 'world:economics/50'),
  ('dom:science.economics', 'obj:trade', 'world:economics/50'),
  ('dom:science.economics', 'obj:enterprise', 'world:economics/50'),
  ('dom:science.economics', 'obj:production', 'world:economics/50'),
  ('dom:science.economics', 'obj:currency', 'world:economics/50'),
  ('dom:science.economics', 'obj:inflation', 'world:economics/50'),
  ('dom:science.economics', 'obj:wage', 'world:economics/50'),
  ('dom:science.economics', 'obj:credit', 'world:economics/50');
