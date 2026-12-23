-- Экология, раунд 18, задача 5: числа для экологической грамотности и связи
-- понятий с действиями, полезными при проверке знаний ученика.
-- Метка строк — source = 'world:ecology/150'.
-- Источники: учебник биологии для 9 класса; Большая российская энциклопедия;
-- FAO, Global Forest Resources Assessment 2020; Global Carbon Project,
-- Global Carbon Budget 2023; NOAA Global Monitoring Laboratory; IPCC AR6;
-- Protected Planet Report 2024; Catalogue of Life.

DELETE FROM rita_relation WHERE source = 'world:ecology/150';
DELETE FROM rita_measure WHERE source = 'world:ecology/150';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:ecosystem', 'used_for', 'act:understand_essence', NULL, 20, 'kb', 'world:ecology/150', 'kb'),
  ('obj:biodiversity', 'used_for', 'act:learn_new', NULL, 20, 'kb', 'world:ecology/150', 'kb'),
  ('obj:ecological_model', 'used_for', 'act:understand_essence', NULL, 20, 'kb', 'world:ecology/150', 'kb'),
  ('obj:ecological_forecast', 'used_for', 'act:learn_new', NULL, 20, 'kb', 'world:ecology/150', 'kb'),
  ('obj:ecological_restoration', 'used_for', 'act:help_people', NULL, 20, 'kb', 'world:ecology/150', 'kb'),
  ('obj:greenhouse_effect', 'used_for', 'act:understand_essence', NULL, 20, 'kb', 'world:ecology/150', 'kb'),
  ('obj:water', 'used_for', 'act:learn_new', NULL, 20, 'kb', 'world:ecology/150', 'kb'),
  ('obj:nature_protection', 'used_for', 'act:help_people', NULL, 20, 'kb', 'world:ecology/150', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:water', 'freshwater_share', 'доля пресной воды в гидросфере', 25, 10, '%', 'округлённая доля всей воды Земли; большая часть пресной воды связана в ледниках и подземных водах', 'kb', 'world:ecology/150 — Большая российская энциклопедия, статья «Пресные воды»'),
  ('obj:water', 'freshwater_ice_share', 'доля пресной воды в ледниках и снежном покрове', 687, 1000, '%', 'доля мировых запасов пресной воды, заключённая в ледниках и постоянном снежном покрове', 'kb', 'world:ecology/150 — учебник географии, раздел «Гидросфера»'),
  ('obj:air', 'co2_concentration', 'концентрация углекислого газа в атмосфере', 420, 1, 'ppm', 'примерное глобальное значение в 2023 году; концентрация меняется по времени и месту', 'kb', 'world:ecology/150 — NOAA Global Monitoring Laboratory, Annual Greenhouse Gas Index'),
  ('obj:air', 'methane_concentration', 'концентрация метана в атмосфере', 1922, 1, 'ppb', 'примерное глобальное значение в 2023 году; концентрация меняется по времени и месту', 'kb', 'world:ecology/150 — NOAA Global Monitoring Laboratory, Trends in Atmospheric Methane'),
  ('obj:forest', 'forest_area', 'площадь лесов Земли', 4060, 1, 'млн га', 'оценка на 2020 год; включает леса всех климатических зон', 'kb', 'world:ecology/150 — FAO, Global Forest Resources Assessment 2020'),
  ('obj:forest', 'land_cover_share', 'доля лесов в площади суши', 31, 1, '%', 'округлённая глобальная оценка на 2020 год без учёта внутренних вод', 'kb', 'world:ecology/150 — FAO, Global Forest Resources Assessment 2020'),
  ('obj:carbon_footprint', 'global_fossil_co2', 'выбросы углекислого газа от ископаемого топлива', 368, 10, 'млрд т CO2/год', 'оценка глобальных выбросов за 2023 год без учёта изменения землепользования', 'kb', 'world:ecology/150 — Global Carbon Project, Global Carbon Budget 2023'),
  ('obj:greenhouse_effect', 'co2_forcing', 'радиационное воздействие углекислого газа', 216, 100, 'Вт/м²', 'оценка за 2019 год относительно доиндустриального уровня', 'kb', 'world:ecology/150 — IPCC, Sixth Assessment Report, Working Group I'),
  ('obj:nature_protection', 'terrestrial_protected_share', 'доля охраняемых наземных и пресноводных территорий', 164, 10, '%', 'глобальная оценка охраняемых и сохранённых территорий на 2023 год', 'kb', 'world:ecology/150 — Protected Planet Report 2024'),
  ('obj:nature_protection', 'marine_protected_share', 'доля охраняемых морских территорий', 82, 10, '%', 'глобальная оценка морских охраняемых и сохранённых территорий на 2023 год', 'kb', 'world:ecology/150 — Protected Planet Report 2024'),
  ('obj:biodiversity', 'catalogued_species', 'описанные виды живых организмов', 2160000, 1, 'вид', 'приблизительное число видов, учтённых в глобальном каталоге; каталог постоянно обновляется', 'kb', 'world:ecology/150 — Catalogue of Life, Annual Checklist 2024'),
  ('obj:ecological_population', 'minimum_viable_population_example', 'пример минимальной жизнеспособной численности', 500, 1, 'особей', 'ориентир для учебного примера; порог зависит от вида, генетики и условий среды и не является универсальным законом', 'kb', 'world:ecology/150 — учебник биологии для 9 класса, раздел «Популяции»');
