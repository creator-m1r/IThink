-- Геология: числовые параметры строения Земли, движения плит и твёрдости минералов.
-- Понятия созданы в задачах 10–20; этот файл добавляет измерения и учебные связи.
-- Метка строк — source = 'world:geology/50'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Земная кора», «Мантия Земли», «Ядро Земли»,
-- «Тектоника плит», «Кварц», «Полевой шпат»; школьный учебник географии, раздел «Строение Земли».

DELETE FROM rita_measure WHERE source = 'world:geology/50';
DELETE FROM rita_relation WHERE source = 'world:geology/50';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:earth_crust', 'has_part', 'obj:rock', NULL, 6, 'kb', 'world:geology/50', 'kb'),
  ('obj:volcano', 'has_part', 'obj:magma', NULL, 2, 'kb', 'world:geology/50', 'kb'),
  ('obj:rock', 'used_for', 'act:learn', NULL, 7, 'kb', 'world:geology/50', 'kb'),
  ('obj:mineral', 'used_for', 'act:learn', NULL, 8, 'kb', 'world:geology/50', 'kb'),
  ('obj:granite', 'used_for', 'act:learn', NULL, 9, 'kb', 'world:geology/50', 'kb'),
  ('obj:basalt', 'used_for', 'act:learn', NULL, 10, 'kb', 'world:geology/50', 'kb'),
  ('obj:limestone', 'used_for', 'act:learn', NULL, 11, 'kb', 'world:geology/50', 'kb'),
  ('obj:sandstone', 'used_for', 'act:learn', NULL, 12, 'kb', 'world:geology/50', 'kb'),
  ('obj:quartz', 'used_for', 'act:learn', NULL, 13, 'kb', 'world:geology/50', 'kb'),
  ('obj:feldspar', 'used_for', 'act:learn', NULL, 14, 'kb', 'world:geology/50', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:earth_crust', 'continental_thickness', 'толщина материковой земной коры', 35000, 1, 'м', 'средняя оценка; толщина материковой коры меняется в разных районах', 'kb', 'world:geology/50 — Большая российская энциклопедия, статья «Земная кора»'),
  ('obj:earth_crust', 'oceanic_thickness', 'толщина океанической земной коры', 7000, 1, 'м', 'средняя оценка океанической коры', 'kb', 'world:geology/50 — Большая российская энциклопедия, статья «Земная кора»'),
  ('obj:earth_mantle', 'thickness', 'толщина земной мантии', 2900, 1, 'км', 'приблизительная толщина слоя между земной корой и ядром', 'kb', 'world:geology/50 — Большая российская энциклопедия, статья «Мантия Земли»'),
  ('obj:earth_core', 'temperature', 'температура земного ядра', 6000, 1, '°C', 'оценка температуры во внутренней части ядра; прямое измерение невозможно', 'kb', 'world:geology/50 — Большая российская энциклопедия, статья «Ядро Земли»'),
  ('obj:earth_core', 'radius', 'радиус земного ядра', 3500, 1, 'км', 'приблизительный радиус ядра Земли', 'kb', 'world:geology/50 — школьный учебник географии, раздел «Строение Земли»'),
  ('obj:tectonic_plate', 'motion_speed', 'скорость движения тектонической плиты', 1, 20, 'м/год', 'типичная оценка; разные плиты движутся с разной скоростью', 'kb', 'world:geology/50 — Большая российская энциклопедия, статья «Тектоника плит»'),
  ('obj:quartz', 'hardness_mohs', 'твёрдость кварца по шкале Мооса', 7, 1, 'балл', 'шкала Мооса; твёрдость минерала сравнивают с эталонами шкалы', 'kb', 'world:geology/50 — Большая российская энциклопедия, статья «Кварц»'),
  ('obj:feldspar', 'hardness_mohs', 'твёрдость полевого шпата по шкале Мооса', 6, 1, 'балл', 'обычный диапазон для полевых шпатов; шкала Мооса относительная', 'kb', 'world:geology/50 — Большая российская энциклопедия, статья «Полевой шпат»'),
  ('obj:magma', 'temperature', 'температура магмы', 1200, 1, '°C', 'ориентировочная температура силикатного расплава; зависит от состава и глубины', 'kb', 'world:geology/50 — Большая российская энциклопедия, статья «Магма»'),
  ('obj:lava', 'temperature', 'температура лавы', 1100, 1, '°C', 'ориентировочная температура базальтовой лавы при излиянии', 'kb', 'world:geology/50 — Большая российская энциклопедия, статья «Лава»'),
  ('obj:earthquake', 'maximum_recorded_magnitude', 'магнитуда сильнейшего зарегистрированного землетрясения', 19, 2, 'балл', 'магнитуда девять целых пять десятых у землетрясения в Чили в 1960 году по моментной шкале', 'kb', 'world:geology/50 — Большая российская энциклопедия, статья «Землетрясение»'),
  ('obj:earth_mantle', 'pressure_lower_boundary', 'давление у нижней границы мантии', 140, 1, 'ГПа', 'приблизительная оценка давления у границы мантии и ядра', 'kb', 'world:geology/50 — школьный учебник географии, раздел «Строение Земли»'),
  ('obj:earth_core', 'pressure_outer_boundary', 'давление у внешней границы ядра', 360, 1, 'ГПа', 'приблизительная оценка давления у границы ядра и мантии', 'kb', 'world:geology/50 — школьный учебник географии, раздел «Строение Земли»');
