-- Геология: дополнительные числа и связи для проверки ученика.
-- Новых понятий нет: используются владельцы предыдущих задач ветви.
-- Метка строк — source = 'world:geology/190'. Источники: Большая российская
-- энциклопедия, статьи «Земля», «Земная кора», «Мантия Земли», «Ядро Земли»,
-- «Тектоника плит», «Вулканизм», «Геотермический градиент», «Ледник»,
-- «Материковый шельф» и «Многолетняя мерзлота»; школьный учебник географии.

DELETE FROM rita_relation WHERE source = 'world:geology/190';
DELETE FROM rita_measure WHERE source = 'world:geology/190';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:earth', 'has_part', 'obj:earth_crust', 1, 1, 'kb', 'world:geology/190', 'kb'),
  ('obj:earth_mantle', 'has_part', 'obj:magma', NULL, 2, 'kb', 'world:geology/190', 'kb'),
  ('obj:volcano', 'has_part', 'obj:lava', NULL, 3, 'kb', 'world:geology/190', 'kb'),
  ('obj:glacier', 'has_part', 'obj:moraine', NULL, 4, 'kb', 'world:geology/190', 'kb'),
  ('obj:cave', 'has_part', 'obj:stalactite', NULL, 5, 'kb', 'world:geology/190', 'kb'),
  ('obj:sedimentary_rock', 'has_part', 'obj:fossil', NULL, 6, 'kb', 'world:geology/190', 'kb'),
  ('obj:geological_map', 'used_for', 'act:learn', NULL, 7, 'kb', 'world:geology/190', 'kb'),
  ('obj:geological_drilling', 'used_for', 'act:learn', NULL, 8, 'kb', 'world:geology/190', 'kb'),
  ('obj:seismic_station', 'used_for', 'act:learn', NULL, 9, 'kb', 'world:geology/190', 'kb'),
  ('obj:rock_sample', 'used_for', 'act:learn', NULL, 10, 'kb', 'world:geology/190', 'kb'),
  ('obj:geochronology', 'used_for', 'act:learn', NULL, 11, 'kb', 'world:geology/190', 'kb'),
  ('obj:petrography', 'used_for', 'act:learn', NULL, 12, 'kb', 'world:geology/190', 'kb'),
  ('obj:granite', 'used_for', 'act:design', NULL, 13, 'kb', 'world:geology/190', 'kb'),
  ('obj:basalt', 'used_for', 'act:design', NULL, 14, 'kb', 'world:geology/190', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:earth_crust', 'oceanic_thickness', 'средняя толщина океанической земной коры', 7, 1, 'км', 'типичная величина; толщина меняется в разных районах океанского дна', 'kb', 'world:geology/190 — Большая российская энциклопедия, статья «Земная кора»'),
  ('obj:earth_mantle', 'thickness', 'толщина земной мантии', 2900, 1, 'км', 'приблизительная величина от подошвы земной коры до границы с ядром', 'kb', 'world:geology/190 — Большая российская энциклопедия, статья «Мантия Земли»'),
  ('obj:earth_core', 'outer_radius', 'радиус внешнего ядра Земли', 3480, 1, 'км', 'приблизительная оценка по сейсмологическим данным', 'kb', 'world:geology/190 — Большая российская энциклопедия, статья «Ядро Земли»'),
  ('obj:tectonic_plate', 'motion_speed_typical', 'типичная скорость движения тектонической плиты', 5, 1, 'см/год', 'порядок величины для современных плит; скорости различаются', 'kb', 'world:geology/190 — Большая российская энциклопедия, статья «Тектоника плит»'),
  ('obj:magma', 'temperature', 'температура магмы', 1200, 1, '°C', 'приблизительная величина; зависит от состава магмы', 'kb', 'world:geology/190 — Большая российская энциклопедия, статья «Вулканизм»'),
  ('obj:volcano', 'lava_temperature', 'температура лавы при излиянии', 1000, 1, '°C', 'приблизительная величина; зависит от химического состава лавы', 'kb', 'world:geology/190 — Большая российская энциклопедия, статья «Вулканизм»'),
  ('obj:glacier', 'motion_speed', 'скорость движения ледника', 30, 1, 'м/год', 'типичный порядок величины для медленно движущегося ледника; скорость меняется', 'kb', 'world:geology/190 — Большая российская энциклопедия, статья «Ледник»'),
  ('obj:continental_shelf', 'depth_max', 'максимальная глубина материкового шельфа', 200, 1, 'м', 'приблизительная граница перед материковым склоном', 'kb', 'world:geology/190 — Большая российская энциклопедия, статья «Материковый шельф»'),
  ('obj:permafrost', 'duration_min', 'минимальная длительность многолетней мерзлоты', 2, 1, 'года', 'грунт сохраняет температуру ниже нуля не менее двух лет подряд', 'kb', 'world:geology/190 — Большая российская энциклопедия, статья «Многолетняя мерзлота»'),
  ('obj:geothermal_gradient', 'temperature_increase', 'повышение температуры с глубиной', 30, 1, '°C/км', 'средняя оценка для земной коры; в разных районах значение различается', 'kb', 'world:geology/190 — Большая российская энциклопедия, статья «Геотермический градиент»'),
  ('obj:granite', 'density_typical', 'типичная плотность гранита', 2700, 1, 'кг/м³', 'ориентировочная величина; зависит от минерального состава', 'kb', 'world:geology/190 — Большая российская энциклопедия, статья «Гранит»'),
  ('obj:basalt', 'density_typical', 'типичная плотность базальта', 3000, 1, 'кг/м³', 'ориентировочная величина; зависит от пористости и состава', 'kb', 'world:geology/190 — Большая российская энциклопедия, статья «Базальт»'),
  ('obj:sedimentary_rock', 'porosity_typical', 'типичная пористость осадочной породы', 20, 1, '%', 'ориентировочная величина; пористость зависит от состава и уплотнения', 'kb', 'world:geology/190 — Большая российская энциклопедия, статья «Осадочные породы»'),
  ('obj:soil_profile', 'depth_typical', 'типичная глубина почвенного профиля', 2, 1, 'м', 'ориентировочная величина; глубина зависит от климата, рельефа и породы', 'kb', 'world:geology/190 — школьный учебник географии, раздел «Почва»');
