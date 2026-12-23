-- Город, задача 150: городские данные, числа и проверка ученика.
-- Новые понятия связаны с частями и назначениями для урока и проверки.
-- Метка строк — source = 'world:city/150'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: UN DESA World Urbanization Prospects 2022; UN DESA World Urbanization Prospects 2018;
-- UN DESA World Urbanization Prospects 2018, таблица мегаполисов; Росстат; INSEE;
-- Office for National Statistics; U.S. Census Bureau.

DELETE FROM rita_concept WHERE source = 'world:city/150';
DELETE FROM rita_relation WHERE source = 'world:city/150';
DELETE FROM rita_essence WHERE source = 'world:city/150';
DELETE FROM rita_domain_member WHERE source = 'world:city/150';
DELETE FROM rita_measure WHERE source LIKE 'world:city/150%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:city_budget', 'object', 'бюджет', 'городской', '', 'm', 'kb', 'world:city/150', 'kb', NULL),
  ('obj:city_budget_revenue', 'object', 'доход', 'городской бюджетный', '', 'm', 'kb', 'world:city/150', 'kb', NULL),
  ('obj:city_budget_expense', 'object', 'расход', 'городской бюджетный', '', 'm', 'kb', 'world:city/150', 'kb', NULL),
  ('obj:city_data', 'object', 'сведение', 'городской', '', 'n', 'kb', 'world:city/150', 'kb', NULL),
  ('obj:city_data_source', 'object', 'источник', 'городской', 'данные:gen_pl', 'm', 'kb', 'world:city/150', 'kb', NULL),
  ('obj:city_comparison', 'object', 'сравнение', 'городской', '', 'n', 'kb', 'world:city/150', 'kb', NULL),
  ('obj:city_question', 'object', 'вопрос', 'городской учебный', '', 'm', 'kb', 'world:city/150', 'kb', NULL),
  ('obj:city_quiz', 'object', 'проверка', 'городской учебный', '', 'f', 'kb', 'world:city/150', 'kb', NULL),
  ('obj:city_score', 'object', 'оценка', 'городской учебный', '', 'f', 'kb', 'world:city/150', 'kb', NULL),
  ('obj:city_progress', 'object', 'прогресс', 'городской учебный', '', 'm', 'kb', 'world:city/150', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:city_budget', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_budget_revenue', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_budget_expense', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_data', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_data_source', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_comparison', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_question', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_quiz', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_score', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_progress', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_budget', 'has_part', 'obj:city_budget_revenue', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_budget', 'has_part', 'obj:city_budget_expense', NULL, 2, 'kb', 'world:city/150', 'kb'),
  ('obj:city_budget', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_budget_revenue', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_budget_expense', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_data', 'has_part', 'obj:city_data_source', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_data', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_data_source', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_comparison', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_question', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_quiz', 'has_part', 'obj:city_question', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_quiz', 'has_part', 'obj:city_score', NULL, 2, 'kb', 'world:city/150', 'kb'),
  ('obj:city_quiz', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_score', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:city/150', 'kb'),
  ('obj:city_progress', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:city/150', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:city_budget', 1, 'essential', 'is_a', 'obj:notion', 'городской бюджет — план доходов и расходов муниципального образования на определённый период', 'world:city/150'),
  ('obj:city_budget_revenue', 1, 'essential', 'is_a', 'obj:notion', 'городской бюджетный доход — денежное поступление, которое муниципальное образование планирует получить', 'world:city/150'),
  ('obj:city_budget_expense', 1, 'essential', 'is_a', 'obj:notion', 'городской бюджетный расход — денежное направление, на которое муниципальное образование планирует потратить средства', 'world:city/150'),
  ('obj:city_data', 1, 'essential', 'is_a', 'obj:notion', 'городское сведение — данные о населении, территории, услугах и процессах города', 'world:city/150'),
  ('obj:city_data_source', 1, 'essential', 'is_a', 'obj:notion', 'городской источник данных — организация, документ или наблюдение, откуда получают сведения о городе', 'world:city/150'),
  ('obj:city_comparison', 1, 'essential', 'is_a', 'obj:notion', 'городское сравнение — сопоставление городов или их показателей по одному или нескольким признакам', 'world:city/150'),
  ('obj:city_question', 1, 'essential', 'is_a', 'obj:notion', 'городской учебный вопрос — вопрос о городе, на который ученик должен ответить по известным данным', 'world:city/150'),
  ('obj:city_quiz', 1, 'essential', 'is_a', 'obj:activity', 'городская учебная проверка — последовательность вопросов, по которым проверяют знание городских понятий и чисел', 'world:city/150'),
  ('obj:city_score', 1, 'essential', 'is_a', 'obj:feature', 'городская учебная оценка — числовой или словесный результат проверки ответа ученика', 'world:city/150'),
  ('obj:city_progress', 1, 'essential', 'is_a', 'obj:feature', 'городской учебный прогресс — изменение знаний ученика о городе по мере занятий и проверок', 'world:city/150');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society.city', 'obj:city_budget', 'world:city/150'),
  ('dom:society.city', 'obj:city_budget_revenue', 'world:city/150'),
  ('dom:society.city', 'obj:city_budget_expense', 'world:city/150'),
  ('dom:society.city', 'obj:city_data', 'world:city/150'),
  ('dom:society.city', 'obj:city_data_source', 'world:city/150'),
  ('dom:society.city', 'obj:city_comparison', 'world:city/150'),
  ('dom:society.city', 'obj:city_question', 'world:city/150'),
  ('dom:society.city', 'obj:city_quiz', 'world:city/150'),
  ('dom:society.city', 'obj:city_score', 'world:city/150'),
  ('dom:society.city', 'obj:city_progress', 'world:city/150');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:city_indicator', 'urban_share_2022', 'доля городского населения мира в 2022 году', 573, 10, '%', 'оценка населения мира, живущего в городских районах', 'kb', 'world:city/150 — UN DESA, World Urbanization Prospects 2022'),
  ('obj:city_indicator', 'urban_share_2050_revision', 'прогноз доли городского населения мира в 2050 году', 684, 10, '%', 'средний вариант прогноза', 'kb', 'world:city/150 — UN DESA, World Urbanization Prospects 2022'),
  ('obj:city_indicator', 'urban_population_2022', 'городское население мира в 2022 году', 4560000000, 1, 'чел.', 'округлённая оценка', 'kb', 'world:city/150 — UN DESA, World Urbanization Prospects 2022'),
  ('obj:city_indicator', 'urban_population_2050', 'городское население мира в 2050 году', 6800000000, 1, 'чел.', 'округлённый средний вариант прогноза', 'kb', 'world:city/150 — UN DESA, World Urbanization Prospects 2022'),
  ('obj:city_statistic', 'world_megacities_2018', 'число мегаполисов мира в 2018 году', 33, 1, 'города', 'агломерации с населением не менее десяти миллионов человек', 'kb', 'world:city/150 — UN DESA, World Urbanization Prospects 2018'),
  ('obj:city_statistic', 'world_megacities_2030', 'прогноз числа мегаполисов мира в 2030 году', 43, 1, 'города', 'агломерации с населением не менее десяти миллионов человек', 'kb', 'world:city/150 — UN DESA, World Urbanization Prospects 2018'),
  ('obj:city_density', 'moscow_density_2024', 'плотность населения Москвы', 13149000, 2511, 'чел./км²', 'расчёт по населению на 1 января 2024 года и площади города', 'kb', 'world:city/150 — Росстат; Encyclopaedia Britannica, статья «Moscow»'),
  ('obj:city_density', 'london_density_2021', 'плотность населения Greater London', 8866180, 1572, 'чел./км²', 'расчёт по переписи 2021 года и площади административного региона', 'kb', 'world:city/150 — Office for National Statistics, Census 2021; Encyclopaedia Britannica, статья «London»'),
  ('obj:city_density', 'paris_density_2023', 'плотность населения Парижа', 2102650, 105, 'чел./км²', 'расчёт по населению муниципалитета и его площади', 'kb', 'world:city/150 — INSEE, populations légales 2023; Encyclopaedia Britannica, статья «Paris»'),
  ('obj:city_density', 'new_york_density_2023', 'плотность населения Нью-Йорка', 8258035, 778, 'чел./км²', 'расчёт по оценке населения и площади суши пяти районов', 'kb', 'world:city/150 — U.S. Census Bureau, Annual Estimates 2023; QuickFacts New York city'),
  ('obj:city_indicator', 'urban_share_2018', 'доля городского населения мира в 2018 году, повторная оценка', 55, 1, '%', 'округлённое значение для сравнения с оценкой 2022 года', 'kb', 'world:city/150 — UN DESA, World Urbanization Prospects 2018'),
  ('obj:city_comparison', 'comparison_cities_in_example', 'число городов в учебном сравнении', 4, 1, 'города', 'Москва, Лондон, Париж и Нью-Йорк', 'kb', 'world:city/150 — учебный пример на основе Росстата, INSEE, Office for National Statistics и U.S. Census Bureau');
