-- Социология и политология: числовые параметры населения и выборов, а также связи назначения.
-- Понятия созданы в 10-concepts.sql и 20-concepts.sql; этот файл не дублирует их.
-- Метка строк — source = 'world:sociology/50'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: ООН, World Population Prospects 2024; Всемирный банк, Urban population;
-- Росстат, оценка численности населения; ЦИК России; Конституция Российской Федерации;
-- Федеральный закон «О выборах депутатов Государственной Думы»; рекомендации ООН по переписям населения.

DELETE FROM rita_relation WHERE source = 'world:sociology/50';
DELETE FROM rita_measure WHERE source = 'world:sociology/50';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:population', 'used_for', 'act:count', NULL, 1, 'kb', 'world:sociology/50', 'kb'),
  ('obj:social_group', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:sociology/50', 'kb'),
  ('obj:census', 'used_for', 'act:count', NULL, 2, 'kb', 'world:sociology/50', 'kb'),
  ('obj:political_power', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:sociology/50', 'kb'),
  ('obj:election', 'used_for', 'act:count', NULL, 3, 'kb', 'world:sociology/50', 'kb'),
  ('obj:political_party', 'used_for', 'act:talk', NULL, 2, 'kb', 'world:sociology/50', 'kb'),
  ('obj:parliament', 'used_for', 'act:reason', NULL, 3, 'kb', 'world:sociology/50', 'kb'),
  ('obj:government', 'used_for', 'act:reason', NULL, 4, 'kb', 'world:sociology/50', 'kb'),
  ('obj:democracy', 'used_for', 'act:talk', NULL, 3, 'kb', 'world:sociology/50', 'kb'),
  ('obj:monarchy', 'used_for', 'act:reason', NULL, 5, 'kb', 'world:sociology/50', 'kb'),
  ('obj:republic', 'used_for', 'act:reason', NULL, 6, 'kb', 'world:sociology/50', 'kb'),
  ('obj:citizen', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:sociology/50', 'kb'),
  ('obj:city', 'used_for', 'act:live', NULL, 1, 'kb', 'world:sociology/50', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:population', 'world_population_2024', 'численность населения Земли в 2024 году', 8161972572, 1, 'чел.', 'оценка на середину 2024 года', 'kb', 'world:sociology/50 — ООН, World Population Prospects 2024'),
  ('obj:population', 'russia_population_2024', 'численность населения России на начало 2024 года', 146150789, 1, 'чел.', 'оценка постоянного населения на 1 января 2024 года', 'kb', 'world:sociology/50 — Росстат, оценка численности постоянного населения на 1 января 2024 года'),
  ('obj:population', 'world_urban_share_2023', 'доля городского населения Земли в 2023 году', 573, 10, '%', 'доля населения, живущего в городах, по оценке Всемирного банка', 'kb', 'world:sociology/50 — Всемирный банк, показатель Urban population (% of total population), 2023'),
  ('obj:population', 'russia_urban_share_2020', 'доля городского населения России по переписи 2020 года', 748, 10, '%', 'доля населения, отнесённого к городскому, по Всероссийской переписи населения 2020 года', 'kb', 'world:sociology/50 — Росстат, Всероссийская перепись населения 2020 года'),
  ('obj:election', 'russia_presidential_turnout_2024', 'явка на выборах президента России в 2024 году', 7753, 100, '%', 'отношение числа проголосовавших к числу избирателей, включённых в списки', 'kb', 'world:sociology/50 — ЦИК России, сведения о выборах Президента Российской Федерации 15–17 марта 2024 года'),
  ('obj:election', 'russia_duma_turnout_2021', 'явка на выборах депутатов Государственной Думы в 2021 году', 5172, 100, '%', 'итоговая явка избирателей на федеральных выборах 17–19 сентября 2021 года', 'kb', 'world:sociology/50 — ЦИК России, сведения о выборах депутатов Государственной Думы 2021 года'),
  ('obj:president', 'term_russia', 'срок полномочий президента России', 6, 1, 'год', 'один срок полномочий по Конституции Российской Федерации', 'kb', 'world:sociology/50 — Конституция Российской Федерации, статья 81'),
  ('obj:parliament', 'state_duma_term', 'срок полномочий Государственной Думы России', 5, 1, 'год', 'срок полномочий депутатов Государственной Думы по Конституции Российской Федерации', 'kb', 'world:sociology/50 — Конституция Российской Федерации, статья 96'),
  ('obj:citizen', 'voting_age_russia', 'возраст приобретения активного избирательного права в России', 18, 1, 'год', 'гражданин получает право голосовать по достижении восемнадцати лет', 'kb', 'world:sociology/50 — Конституция Российской Федерации, статья 32; Федеральный закон «Об основных гарантиях избирательных прав»'),
  ('obj:census', 'recommended_interval', 'рекомендуемый интервал между переписями населения', 10, 1, 'год', 'рекомендация проводить переписи населения не реже одного раза в десять лет', 'kb', 'world:sociology/50 — ООН, Principles and Recommendations for Population and Housing Censuses, Revision 3'),
  ('obj:parliament', 'state_duma_chamber_count', 'число палат Государственной Думы России', 1, 1, 'палата', 'Государственная Дума является одной из двух палат Федерального Собрания; параметр относится к Государственной Думе', 'kb', 'world:sociology/50 — Конституция Российской Федерации, статья 95'),
  ('obj:election', 'russia_presidential_voting_days_2024', 'продолжительность голосования на выборах президента России в 2024 году', 3, 1, 'день', 'голосование проходило 15, 16 и 17 марта 2024 года', 'kb', 'world:sociology/50 — ЦИК России, календарь выборов Президента Российской Федерации 2024 года');
