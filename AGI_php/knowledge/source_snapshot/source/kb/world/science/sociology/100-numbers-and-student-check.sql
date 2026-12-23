-- Социология: числовые параметры населения, переписей и выборов, связи для обучения.
-- Новые понятия этой задачи: социологический показатель, респондент, анкета, генеральная совокупность.
-- Метка строк — source = 'world:sociology/100'. События и история в этой задаче не добавляются.
-- Источники чисел: ООН World Population Prospects 2024; национальные статистические службы;
-- ЦИК России; Конституция Российской Федерации; Electoral Commission; Pew Research Center.

DELETE FROM rita_concept WHERE source = 'world:sociology/100';
DELETE FROM rita_relation WHERE source = 'world:sociology/100';
DELETE FROM rita_essence WHERE source = 'world:sociology/100';
DELETE FROM rita_domain_member WHERE source = 'world:sociology/100';
DELETE FROM rita_measure WHERE source = 'world:sociology/100';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:sociological_indicator', 'object', 'показатель', 'социологический', '', 'm', 'kb', 'world:sociology/100', 'kb', NULL),
  ('obj:respondent', 'object', 'респондент', '', '', 'm', 'kb', 'world:sociology/100', 'kb', NULL),
  ('obj:general_population', 'object', 'совокупность', 'генеральный', '', 'f', 'kb', 'world:sociology/100', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:sociological_indicator', 'is_a', 'obj:quantity', NULL, 1, 'kb', 'world:sociology/100', 'kb'),
  ('obj:respondent', 'is_a', 'obj:human', NULL, 1, 'kb', 'world:sociology/100', 'kb'),
  ('obj:questionnaire', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:sociology/100', 'kb'),
  ('obj:general_population', 'is_a', 'obj:group_people', NULL, 1, 'kb', 'world:sociology/100', 'kb'),
  ('obj:sociological_indicator', 'used_for', 'act:count', NULL, 1, 'kb', 'world:sociology/100', 'kb'),
  ('obj:respondent', 'part_of', 'obj:sociological_survey', NULL, 1, 'kb', 'world:sociology/100', 'kb'),
  ('obj:questionnaire', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:sociology/100', 'kb'),
  ('obj:general_population', 'has_part', 'obj:population', NULL, 1, 'kb', 'world:sociology/100', 'kb'),
  ('obj:population', 'used_for', 'act:count', NULL, 4, 'kb', 'world:sociology/100', 'kb'),
  ('obj:census', 'has_part', 'obj:respondent', NULL, 1, 'kb', 'world:sociology/100', 'kb'),
  ('obj:social_group', 'used_for', 'act:count', NULL, 2, 'kb', 'world:sociology/100', 'kb'),
  ('obj:sociological_survey', 'has_part', 'obj:questionnaire', NULL, 1, 'kb', 'world:sociology/100', 'kb'),
  ('obj:sociological_interview', 'has_part', 'obj:respondent', NULL, 1, 'kb', 'world:sociology/100', 'kb'),
  ('obj:sociological_observation', 'used_for', 'act:learn', NULL, 4, 'kb', 'world:sociology/100', 'kb'),
  ('obj:sociological_content_analysis', 'used_for', 'act:count', NULL, 5, 'kb', 'world:sociology/100', 'kb'),
  ('obj:sociological_comparison', 'used_for', 'act:reason', NULL, 7, 'kb', 'world:sociology/100', 'kb'),
  ('obj:social_stratification', 'has_part', 'obj:social_group', NULL, 3, 'kb', 'world:sociology/100', 'kb'),
  ('obj:family_structure', 'has_part', 'obj:social_group', NULL, 2, 'kb', 'world:sociology/100', 'kb'),
  ('obj:urbanization', 'used_for', 'act:count', NULL, 6, 'kb', 'world:sociology/100', 'kb'),
  ('obj:election', 'used_for', 'act:count', NULL, 8, 'kb', 'world:sociology/100', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:sociological_indicator', 1, 'essential', 'is_a', 'obj:quantity', 'социологический показатель — измеряемая характеристика социального явления или процесса', 'world:sociology/100 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:respondent', 1, 'essential', 'is_a', 'obj:human', 'респондент — человек, который отвечает на вопросы социологического исследования', 'world:sociology/100 — учебник социологии под редакцией В. А. Ядова'),
  ('obj:general_population', 1, 'essential', 'is_a', 'obj:group_people', 'генеральная совокупность — все объекты, о которых исследователь хочет получить выводы', 'world:sociology/100 — учебник социологии под редакцией В. А. Ядова');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.sociology', 'obj:sociological_indicator', 'world:sociology/100'),
  ('dom:science.sociology', 'obj:respondent', 'world:sociology/100'),
  ('dom:science.sociology', 'obj:general_population', 'world:sociology/100');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:population', 'world_population_1950', 'численность населения Земли в 1950 году', 2493090000, 1, 'чел.', 'оценка на середину года', 'kb', 'world:sociology/100 — ООН, World Population Prospects 2024'),
  ('obj:population', 'world_population_2000', 'численность населения Земли в 2000 году', 6148890000, 1, 'чел.', 'оценка на середину года', 'kb', 'world:sociology/100 — ООН, World Population Prospects 2024'),
  ('obj:population', 'us_population_2020_census', 'население США по переписи 2020 года', 331449281, 1, 'чел.', 'итог переписи населения США', 'kb', 'world:sociology/100 — U.S. Census Bureau, 2020 Census'),
  ('obj:population', 'china_population_2020_census', 'население Китая по переписи 2020 года', 1411778724, 1, 'чел.', 'итог седьмой национальной переписи населения', 'kb', 'world:sociology/100 — National Bureau of Statistics of China, Seventh National Population Census'),
  ('obj:population', 'india_population_2011_census', 'население Индии по переписи 2011 года', 1210854977, 1, 'чел.', 'итог переписи населения Индии', 'kb', 'world:sociology/100 — Census of India 2011, final population totals'),
  ('obj:population', 'japan_population_2020_census', 'население Японии по переписи 2020 года', 126146099, 1, 'чел.', 'итог переписи населения Японии', 'kb', 'world:sociology/100 — Statistics Bureau of Japan, Population Census 2020'),
  ('obj:census', 'russia_census_2020_population', 'численность населения России по переписи 2020 года', 147182123, 1, 'чел.', 'итог Всероссийской переписи населения с учётом итогов переписи в Крыму', 'kb', 'world:sociology/100 — Росстат, Всероссийская перепись населения 2020 года'),
  ('obj:parliament', 'state_duma_deputies', 'число депутатов Государственной Думы России', 450, 1, 'депутат', 'конституционный состав Государственной Думы', 'kb', 'world:sociology/100 — Конституция Российской Федерации, статья 95'),
  ('obj:president', 'russia_president_term', 'срок полномочий президента России', 6, 1, 'год', 'один срок полномочий по Конституции Российской Федерации', 'kb', 'world:sociology/100 — Конституция Российской Федерации, статья 81'),
  ('obj:election', 'uk_general_turnout_2019', 'явка на всеобщих выборах в Великобритании 2019 года', 673, 10, '%', 'отношение проголосовавших к зарегистрированным избирателям', 'kb', 'world:sociology/100 — Electoral Commission, General Election 2019 results'),
  ('obj:election', 'us_presidential_turnout_2020', 'явка на выборах президента США 2020 года', 666, 10, '%', 'доля граждан избирательного возраста, принявших участие в голосовании', 'kb', 'world:sociology/100 — Pew Research Center, 2020 turnout report'),
  ('obj:election', 'france_presidential_turnout_2022', 'явка в первом туре президентских выборов Франции 2022 года', 737, 10, '%', 'явка зарегистрированных избирателей в первом туре', 'kb', 'world:sociology/100 — Ministere de l''Interieur, Resultats de l''election presidentielle 2022'),
  ('obj:population', 'world_population_1950_2024_growth', 'рост населения Земли с 1950 по 2024 год', 227, 100, '%', 'отношение прироста к численности населения 1950 года, округлённое до целого процента', 'kb', 'world:sociology/100 — расчёт по данным ООН, World Population Prospects 2024'),
  ('obj:urbanization', 'world_urban_share_1950', 'доля городского населения Земли в 1950 году', 30, 100, '%', 'оценка доли населения, живущего в городах', 'kb', 'world:sociology/100 — ООН, World Urbanization Prospects, 2018 revision');
