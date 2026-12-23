-- Социология, раунд 150: дополнительные числа и связи для проверки ученика.
-- Новых понятий, событий и шагов истории нет: используются понятия предыдущих файлов ветви.
-- Метка строк — source = 'world:sociology/150'.
-- Источники: национальные статистические службы; Всемирный банк; избирательные комиссии.

DELETE FROM rita_relation WHERE source = 'world:sociology/150';
DELETE FROM rita_measure WHERE source LIKE 'world:sociology/150%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:sociology', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:sociology/150', 'kb'),
  ('obj:political_science', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:sociology/150', 'kb'),
  ('obj:population', 'has_part', 'obj:human', NULL, 2, 'kb', 'world:sociology/150', 'kb'),
  ('obj:census', 'has_part', 'obj:respondent', NULL, 2, 'kb', 'world:sociology/150', 'kb'),
  ('obj:social_group', 'has_part', 'obj:social_status', NULL, 3, 'kb', 'world:sociology/150', 'kb'),
  ('obj:social_mobility', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:sociology/150', 'kb'),
  ('obj:social_integration', 'used_for', 'act:talk', NULL, 2, 'kb', 'world:sociology/150', 'kb'),
  ('obj:social_stratification', 'has_part', 'obj:social_stratum', NULL, 3, 'kb', 'world:sociology/150', 'kb'),
  ('obj:urbanization', 'used_for', 'act:count', NULL, 7, 'kb', 'world:sociology/150', 'kb'),
  ('obj:sociological_survey', 'has_part', 'obj:respondent', NULL, 2, 'kb', 'world:sociology/150', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:population', 'brazil_population_2022_census', 'население Бразилии по переписи 2022 года', 203080756, 1, 'чел.', 'итог переписи населения Бразилии', 'kb', 'world:sociology/150 — Instituto Brasileiro de Geografia e Estatistica, Censo Demografico 2022'),
  ('obj:population', 'australia_population_2021_census', 'население Австралии по переписи 2021 года', 25422788, 1, 'чел.', 'итог переписи населения Австралии', 'kb', 'world:sociology/150 — Australian Bureau of Statistics, Census of Population and Housing 2021'),
  ('obj:population', 'canada_population_2021_census', 'население Канады по переписи 2021 года', 36991981, 1, 'чел.', 'итог переписи населения Канады', 'kb', 'world:sociology/150 — Statistics Canada, 2021 Census of Population'),
  ('obj:population', 'uk_population_2021_census', 'население Соединённого Королевства по переписи 2021 года', 67026292, 1, 'чел.', 'сумма итогов переписей Англии, Уэльса, Шотландии и Северной Ирландии', 'kb', 'world:sociology/150 — Office for National Statistics, Census 2021'),
  ('obj:population', 'germany_population_2022_census', 'население Германии по переписи 2022 года', 84358845, 1, 'чел.', 'итог переписи населения Германии', 'kb', 'world:sociology/150 — Statistisches Bundesamt, Zensus 2022'),
  ('obj:population', 'south_korea_population_2020_census', 'население Республики Корея по переписи 2020 года', 51829023, 1, 'чел.', 'итог переписи населения Республики Корея', 'kb', 'world:sociology/150 — Statistics Korea, Population and Housing Census 2020'),
  ('obj:election', 'canada_federal_turnout_2021', 'явка на федеральных выборах Канады 2021 года', 626, 10, '%', 'доля зарегистрированных избирателей, принявших участие в голосовании', 'kb', 'world:sociology/150 — Elections Canada, Official Voting Results 2021'),
  ('obj:election', 'australia_federal_turnout_2022', 'явка на федеральных выборах Австралии 2022 года', 8982, 100, '%', 'доля зарегистрированных избирателей, принявших участие в голосовании', 'kb', 'world:sociology/150 — Australian Electoral Commission, Federal Election 2022 Results'),
  ('obj:election', 'germany_federal_turnout_2021', 'явка на выборах в Бундестаг Германии 2021 года', 7657, 100, '%', 'доля избирателей, принявших участие в голосовании', 'kb', 'world:sociology/150 — Der Bundeswahlleiter, Bundestagswahl 2021'),
  ('obj:urbanization', 'world_urban_share_2022', 'доля городского населения Земли в 2022 году', 568, 10, '%', 'доля населения, живущего в городах', 'kb', 'world:sociology/150 — Всемирный банк, показатель Urban population (% of total population), 2022'),
  ('obj:population', 'world_population_growth_2022', 'годовой прирост населения Земли в 2022 году', 8, 10, '%', 'оценка годового изменения численности населения', 'kb', 'world:sociology/150 — Всемирный банк, показатель Population growth (annual %), 2022'),
  ('obj:sociological_indicator', 'world_fertility_rate_2022', 'суммарный коэффициент рождаемости в мире в 2022 году', 23, 10, 'рожд./женщину', 'среднее число рождений на одну женщину за репродуктивный период', 'kb', 'world:sociology/150 — Всемирный банк, показатель Fertility rate, total (births per woman), 2022');
