-- Политология: дополнительные числа и связи для проверки ученика.
-- Новых понятий, событий и шагов истории нет; используются понятия предыдущих файлов ветви.
-- Метка строк — source = 'world:sociology/200'.
-- Источники чисел: конституции государств и официальные сведения парламентов.

DELETE FROM rita_relation WHERE source = 'world:sociology/200';
DELETE FROM rita_measure WHERE source LIKE 'world:sociology/200%';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:democratic_regime', 'used_for', 'act:reason', NULL, 1, 'kb', 'world:sociology/200', 'kb'),
  ('obj:constitutionalism', 'used_for', 'act:reason', NULL, 2, 'kb', 'world:sociology/200', 'kb'),
  ('obj:rule_of_law', 'used_for', 'act:reason', NULL, 3, 'kb', 'world:sociology/200', 'kb'),
  ('obj:nation_state', 'has_part', 'obj:citizen', NULL, 1, 'kb', 'world:sociology/200', 'kb'),
  ('obj:political_pluralism', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:sociology/200', 'kb'),
  ('obj:political_ideology', 'used_for', 'act:reason', NULL, 4, 'kb', 'world:sociology/200', 'kb'),
  ('obj:political_protest', 'used_for', 'act:talk', NULL, 2, 'kb', 'world:sociology/200', 'kb'),
  ('obj:political_consensus', 'used_for', 'act:talk', NULL, 3, 'kb', 'world:sociology/200', 'kb'),
  ('obj:political_compromise', 'used_for', 'act:talk', NULL, 4, 'kb', 'world:sociology/200', 'kb'),
  ('obj:political_patronage', 'used_for', 'act:reason', NULL, 5, 'kb', 'world:sociology/200', 'kb'),
  ('obj:political_corruption', 'used_for', 'act:reason', NULL, 6, 'kb', 'world:sociology/200', 'kb'),
  ('obj:political_public_sphere', 'used_for', 'act:reason', NULL, 7, 'kb', 'world:sociology/200', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:parliament', 'us_senate_members', 'число сенаторов США', 100, 1, 'чел.', 'установленный Конституцией США состав Сената', 'kb', 'world:sociology/200 — Конституция США, статья I, раздел 3'),
  ('obj:parliament', 'us_house_members', 'число членов Палаты представителей США', 435, 1, 'чел.', 'установленный законом состав Палаты представителей', 'kb', 'world:sociology/200 — United States Code, Title 2, section 2a'),
  ('obj:parliament', 'uk_commons_members', 'число членов Палаты общин Великобритании', 650, 1, 'чел.', 'число парламентских округов и избираемых членов Палаты общин', 'kb', 'world:sociology/200 — UK Parliament, сведения о Палате общин'),
  ('obj:parliament', 'france_national_assembly_members', 'число депутатов Национального собрания Франции', 577, 1, 'чел.', 'состав Национального собрания по Конституции Франции', 'kb', 'world:sociology/200 — Конституция Франции, статья 24'),
  ('obj:parliament', 'india_lok_sabha_members', 'число членов Народной палаты Индии', 543, 1, 'чел.', 'число избираемых мест в действующем составе Народной палаты', 'kb', 'world:sociology/200 — Parliament of India, Lok Sabha, сведения о палате'),
  ('obj:parliament', 'germany_bundestag_minimum_members', 'минимальный установленный состав Бундестага Германии', 598, 1, 'чел.', 'минимальное число мест по федеральному избирательному закону', 'kb', 'world:sociology/200 — Bundeswahlgesetz, section 1'),
  ('obj:president', 'us_president_term', 'срок полномочий президента США', 4, 1, 'год', 'один срок полномочий по Конституции США', 'kb', 'world:sociology/200 — Конституция США, статья II и двадцать вторая поправка'),
  ('obj:president', 'france_president_term', 'срок полномочий президента Франции', 5, 1, 'год', 'один срок полномочий по Конституции Франции', 'kb', 'world:sociology/200 — Конституция Франции, статья 6'),
  ('obj:state', 'us_states_count', 'число штатов США', 50, 1, 'штат', 'число штатов в составе США', 'kb', 'world:sociology/200 — United States Department of State, сведения о США'),
  ('obj:state', 'india_states_count', 'число штатов Индии', 28, 1, 'штат', 'число штатов Индии по административному устройству', 'kb', 'world:sociology/200 — Government of India, States and Union Territories'),
  ('obj:state', 'germany_lander_count', 'число земель Германии', 16, 1, 'земля', 'число земель Федеративной Республики Германия', 'kb', 'world:sociology/200 — Bundesregierung, сведения о федеративных землях'),
  ('obj:state', 'switzerland_cantons_count', 'число кантонов Швейцарии', 26, 1, 'кантон', 'число кантонов Швейцарской Конфедерации', 'kb', 'world:sociology/200 — Swiss Confederation, сведения о кантонах');
