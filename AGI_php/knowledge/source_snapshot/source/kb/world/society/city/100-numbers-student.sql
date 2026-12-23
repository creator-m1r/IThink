-- Город, задача 100: городские числа, статистика и проверка ученика.
-- Новые понятия получают части и назначения, чтобы Рита могла объяснять их в уроке.
-- Метка строк — source = 'world:city/100'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: UN DESA World Urbanization Prospects 2018; Росстат; INSEE; U.S. Census Bureau;
-- Office for National Statistics; Encyclopaedia Britannica; Transport for London; RATP.

DELETE FROM rita_concept WHERE source = 'world:city/100';
DELETE FROM rita_relation WHERE source = 'world:city/100';
DELETE FROM rita_essence WHERE source = 'world:city/100';
DELETE FROM rita_domain_member WHERE source = 'world:city/100';
DELETE FROM rita_measure WHERE source LIKE 'world:city/100%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:city_population', 'object', 'население', 'городской', '', 'n', 'kb', 'world:city/100', 'kb', NULL),
  ('obj:urban_area', 'object', 'территория', 'городской', '', 'f', 'kb', 'world:city/100', 'kb', NULL),
  ('obj:city_density', 'object', 'плотность', 'городской', '', 'f', 'kb', 'world:city/100', 'kb', NULL),
  ('obj:city_school', 'object', 'школа', 'городской', '', 'f', 'kb', 'world:city/100', 'kb', NULL),
  ('obj:city_classroom', 'object', 'класс', 'учебный городской', '', 'm', 'kb', 'world:city/100', 'kb', NULL),
  ('obj:student_group', 'object', 'группа', 'учебный', '', 'f', 'kb', 'world:city/100', 'kb', NULL),
  ('obj:city_indicator', 'object', 'показатель', 'городской', '', 'm', 'kb', 'world:city/100', 'kb', NULL),
  ('obj:city_statistic', 'object', 'статистика', 'городской', '', 'f', 'kb', 'world:city/100', 'kb', NULL),
  ('obj:city_survey', 'object', 'опрос', 'городской', '', 'm', 'kb', 'world:city/100', 'kb', NULL),
  ('obj:student_answer', 'object', 'ответ', 'ученический', '', 'm', 'kb', 'world:city/100', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:city_population', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:city/100', 'kb'),
  ('obj:urban_area', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:city/100', 'kb'),
  ('obj:city_density', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:city/100', 'kb'),
  ('obj:city_school', 'is_a', 'obj:building', NULL, 1, 'kb', 'world:city/100', 'kb'),
  ('obj:city_classroom', 'is_a', 'obj:premises', NULL, 1, 'kb', 'world:city/100', 'kb'),
  ('obj:student_group', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:city/100', 'kb'),
  ('obj:city_indicator', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:city/100', 'kb'),
  ('obj:city_statistic', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/100', 'kb'),
  ('obj:city_survey', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:city/100', 'kb'),
  ('obj:student_answer', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:city/100', 'kb'),
  ('obj:city', 'has_part', 'obj:city_population', NULL, 43, 'kb', 'world:city/100', 'kb'),
  ('obj:city', 'has_part', 'obj:urban_area', NULL, 44, 'kb', 'world:city/100', 'kb'),
  ('obj:city', 'has_part', 'obj:city_school', NULL, 45, 'kb', 'world:city/100', 'kb'),
  ('obj:city', 'has_part', 'obj:city_indicator', NULL, 46, 'kb', 'world:city/100', 'kb'),
  ('obj:city', 'has_part', 'obj:city_statistic', NULL, 47, 'kb', 'world:city/100', 'kb'),
  ('obj:urban_area', 'has_part', 'obj:district', NULL, 1, 'kb', 'world:city/100', 'kb'),
  ('obj:city_school', 'has_part', 'obj:city_classroom', NULL, 1, 'kb', 'world:city/100', 'kb'),
  ('obj:city_school', 'has_part', 'obj:student_group', NULL, 2, 'kb', 'world:city/100', 'kb'),
  ('obj:student_answer', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:city/100', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:city_population', 1, 'essential', 'is_a', 'obj:group_people', 'городское население — люди, постоянно живущие в городе', 'world:city/100'),
  ('obj:urban_area', 1, 'essential', 'is_a', 'obj:place', 'городская территория — пространство, занятое городом, его улицами, зданиями и зелёными зонами', 'world:city/100'),
  ('obj:city_density', 1, 'essential', 'is_a', 'obj:feature', 'городская плотность — число жителей, приходящееся на единицу площади города', 'world:city/100'),
  ('obj:city_school', 1, 'essential', 'is_a', 'obj:building', 'городская школа — здание и учреждение, где дети учатся и получают общее образование', 'world:city/100'),
  ('obj:city_classroom', 1, 'essential', 'is_a', 'obj:premises', 'учебный городской класс — помещение школы, где учитель и ученики проводят занятия', 'world:city/100'),
  ('obj:student_group', 1, 'essential', 'is_a', 'obj:group_people', 'учебная группа — несколько учеников, которые вместе занимаются', 'world:city/100'),
  ('obj:city_indicator', 1, 'essential', 'is_a', 'obj:feature', 'городской показатель — число или характеристика, по которым описывают состояние города', 'world:city/100'),
  ('obj:city_statistic', 1, 'essential', 'is_a', 'obj:notion', 'городская статистика — собранные и обработанные сведения о населении, территории и жизни города', 'world:city/100'),
  ('obj:city_survey', 1, 'essential', 'is_a', 'obj:activity', 'городской опрос — сбор ответов жителей по заранее подготовленным вопросам', 'world:city/100'),
  ('obj:student_answer', 1, 'essential', 'is_a', 'obj:notion', 'ученический ответ — сообщение ученика, которым он отвечает на вопрос или задачу', 'world:city/100');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:society.city', 'obj:city_population', 'world:city/100'),
  ('dom:society.city', 'obj:urban_area', 'world:city/100'),
  ('dom:society.city', 'obj:city_density', 'world:city/100'),
  ('dom:society.city', 'obj:city_school', 'world:city/100'),
  ('dom:society.city', 'obj:city_classroom', 'world:city/100'),
  ('dom:society.city', 'obj:student_group', 'world:city/100'),
  ('dom:society.city', 'obj:city_indicator', 'world:city/100'),
  ('dom:society.city', 'obj:city_statistic', 'world:city/100'),
  ('dom:society.city', 'obj:city_survey', 'world:city/100'),
  ('dom:society.city', 'obj:student_answer', 'world:city/100');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:city_population', 'moscow_population', 'население Москвы', 13149000, 1, 'чел.', 'постоянное население на 1 января 2024 года', 'kb', 'world:city/100 — Росстат, оценка численности постоянного населения Москвы на 1 января 2024 года'),
  ('obj:city_population', 'london_population', 'население Лондона', 8866180, 1, 'чел.', 'население Greater London по переписи 2021 года', 'kb', 'world:city/100 — Office for National Statistics, Census 2021, London population'),
  ('obj:city_population', 'paris_population', 'население Парижа', 2102650, 1, 'чел.', 'население муниципалитета Парижа на 1 января 2023 года', 'kb', 'world:city/100 — INSEE, populations légales 2023, Paris'),
  ('obj:city_population', 'new_york_population', 'население Нью-Йорка', 8258035, 1, 'чел.', 'оценка населения города на 1 июля 2023 года', 'kb', 'world:city/100 — U.S. Census Bureau, Annual Estimates of the Resident Population 2023'),
  ('obj:urban_area', 'moscow_area', 'площадь Москвы', 2511, 1, 'км²', 'площадь города в административных границах', 'kb', 'world:city/100 — Encyclopaedia Britannica, статья «Moscow»'),
  ('obj:urban_area', 'london_area', 'площадь Большого Лондона', 1572, 1, 'км²', 'площадь административного региона Greater London', 'kb', 'world:city/100 — Encyclopaedia Britannica, статья «London»'),
  ('obj:urban_area', 'paris_area', 'площадь Парижа', 105, 1, 'км²', 'площадь муниципалитета Парижа, округлённо', 'kb', 'world:city/100 — Encyclopaedia Britannica, статья «Paris»'),
  ('obj:urban_area', 'new_york_area', 'площадь Нью-Йорка', 778, 1, 'км²', 'площадь суши пяти районов города, округлённо', 'kb', 'world:city/100 — U.S. Census Bureau, QuickFacts New York city'),
  ('obj:city_indicator', 'urban_share_2018', 'доля городского населения мира в 2018 году', 55, 1, '%', 'округлённое значение оценки Организации Объединённых Наций', 'kb', 'world:city/100 — UN DESA, World Urbanization Prospects 2018'),
  ('obj:city_indicator', 'urban_share_2050', 'прогноз доли городского населения мира в 2050 году', 68, 1, '%', 'округлённое значение прогноза Организации Объединённых Наций', 'kb', 'world:city/100 — UN DESA, World Urbanization Prospects 2018'),
  ('obj:city_statistic', 'london_underground_length', 'длина линий метро Лондона', 402, 1, 'км', 'общая длина сети лондонского метро', 'kb', 'world:city/100 — Transport for London, London Underground facts and figures'),
  ('obj:city_statistic', 'paris_metro_length', 'длина линий метро Парижа', 245, 1, 'км', 'общая длина сети парижского метро', 'kb', 'world:city/100 — RATP, Paris metro network facts');
