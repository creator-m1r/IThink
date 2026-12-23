-- Геология: числа и связи для проверки ученика.
-- Новых понятий нет: используются владельцы предыдущих задач ветви.
-- Метка строк — source = 'world:geology/100'. Источники: Большая российская энциклопедия,
-- статьи «Земля», «Земная кора», «Мантия Земли», «Ядро Земли», «Тектоника плит»,
-- «Гранит», «Базальт», «Кварц», «Ледник»; школьный учебник географии.

DELETE FROM rita_relation WHERE source = 'world:geology/100';
DELETE FROM rita_measure WHERE source = 'world:geology/100';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:earth', 'has_part', 'obj:earth_crust', 1, 1, 'kb', 'world:geology/100', 'kb'),
  ('obj:earth', 'has_part', 'obj:earth_mantle', 1, 2, 'kb', 'world:geology/100', 'kb'),
  ('obj:earth', 'has_part', 'obj:earth_core', 1, 3, 'kb', 'world:geology/100', 'kb'),
  ('obj:earth_crust', 'has_part', 'obj:tectonic_plate', NULL, 4, 'kb', 'world:geology/100', 'kb'),
  ('obj:earth_mantle', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/100', 'kb'),
  ('obj:earth_core', 'used_for', 'act:learn', NULL, 2, 'kb', 'world:geology/100', 'kb'),
  ('obj:tectonic_plate', 'used_for', 'act:learn', NULL, 3, 'kb', 'world:geology/100', 'kb'),
  ('obj:volcano', 'has_part', 'obj:lava', NULL, 8, 'kb', 'world:geology/100', 'kb'),
  ('obj:glacier', 'has_part', 'obj:moraine', NULL, 5, 'kb', 'world:geology/100', 'kb'),
  ('obj:cave', 'has_part', 'obj:stalactite', NULL, 6, 'kb', 'world:geology/100', 'kb'),
  ('obj:basalt', 'used_for', 'act:design', NULL, 15, 'kb', 'world:geology/100', 'kb'),
  ('obj:sandstone', 'used_for', 'act:design', NULL, 16, 'kb', 'world:geology/100', 'kb'),
  ('obj:sedimentary_rock', 'has_part', 'obj:fossil', NULL, 2, 'kb', 'world:geology/100', 'kb'),
  ('obj:obsidian', 'used_for', 'act:design', NULL, 17, 'kb', 'world:geology/100', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:earth', 'radius', 'средний радиус Земли', 6371, 1, 'км', 'среднее значение, потому что Земля немного сплюснута у полюсов', 'kb', 'world:geology/100 — Большая российская энциклопедия, статья «Земля»'),
  ('obj:earth', 'age', 'возраст Земли', 4540, 1, 'млн лет', 'оценка возраста по радиометрическим данным метеоритов и древнейших минералов', 'kb', 'world:geology/100 — Большая российская энциклопедия, статья «Земля»'),
  ('obj:earth_crust', 'continental_thickness', 'максимальная толщина материковой земной коры', 75, 1, 'км', 'приблизительная оценка под крупными горными системами', 'kb', 'world:geology/100 — Большая российская энциклопедия, статья «Земная кора»'),
  ('obj:earth_crust', 'density', 'плотность земной коры', 2800, 1, 'кг/м³', 'ориентировочная средняя плотность; материковая и океаническая кора различаются', 'kb', 'world:geology/100 — школьный учебник географии, раздел «Строение Земли»'),
  ('obj:earth_mantle', 'temperature_upper', 'температура верхней мантии', 1000, 1, '°C', 'приблизительная оценка; температура увеличивается с глубиной', 'kb', 'world:geology/100 — Большая российская энциклопедия, статья «Мантия Земли»'),
  ('obj:earth_mantle', 'density', 'средняя плотность земной мантии', 4500, 1, 'кг/м³', 'ориентировочная оценка по данным о строении Земли', 'kb', 'world:geology/100 — школьный учебник географии, раздел «Строение Земли»'),
  ('obj:earth_core', 'inner_radius', 'радиус внутреннего ядра Земли', 1220, 1, 'км', 'приблизительная оценка по данным сейсмологии', 'kb', 'world:geology/100 — Большая российская энциклопедия, статья «Ядро Земли»'),
  ('obj:earth_core', 'density', 'средняя плотность земного ядра', 11000, 1, 'кг/м³', 'ориентировочная оценка; плотность внешнего и внутреннего ядра различается', 'kb', 'world:geology/100 — школьный учебник географии, раздел «Строение Земли»'),
  ('obj:tectonic_plate', 'motion_speed_max', 'максимальная скорость движения тектонической плиты', 15, 1, 'см/год', 'приблизительный верхний предел для современных плит', 'kb', 'world:geology/100 — Большая российская энциклопедия, статья «Тектоника плит»'),
  ('obj:glacier', 'ice_thickness_max', 'максимальная толщина ледника', 4000, 1, 'м', 'приблизительная величина для крупных ледниковых щитов', 'kb', 'world:geology/100 — Большая российская энциклопедия, статья «Ледник»'),
  ('obj:granite', 'density', 'плотность гранита', 2700, 1, 'кг/м³', 'типичное значение; зависит от минерального состава', 'kb', 'world:geology/100 — Большая российская энциклопедия, статья «Гранит»'),
  ('obj:basalt', 'porosity', 'пористость базальта', 10, 1, '%', 'ориентировочное значение для пористого базальта; зависит от условий образования', 'kb', 'world:geology/100 — Большая российская энциклопедия, статья «Базальт»'),
  ('obj:quartz', 'density', 'плотность кварца', 2650, 1, 'кг/м³', 'приблизительная плотность чистого кварца', 'kb', 'world:geology/100 — Большая российская энциклопедия, статья «Кварц»'),
  ('obj:fossil', 'age_oldest', 'возраст древнейших окаменелостей', 3500, 1, 'млн лет', 'порядок величины для древнейших известных следов жизни', 'kb', 'world:geology/100 — Большая российская энциклопедия, статья «Окаменелости»');
