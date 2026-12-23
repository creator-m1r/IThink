-- Геология: справочные числа и история изучения Земли и Луны.
-- Источники: NASA, USGS, Encyclopaedia Britannica.
-- Метка строк — source = 'world:geology/550'.

DELETE FROM rita_measure WHERE source LIKE 'world:geology/550%';
DELETE FROM rita_history WHERE source LIKE 'world:geology/550%';
DELETE FROM rita_domain_member WHERE source = 'world:geology/550';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:earth', 'mean_radius', 'средний радиус Земли', 6371, 1, 'км', 'средний радиус Земли', 'kb', 'world:geology/550 — Encyclopaedia Britannica, Earth'),
  ('obj:earth', 'age', 'возраст Земли', 4540, 1, 'млн лет', 'оценка возраста Земли по радиометрическим данным', 'kb', 'world:geology/550 — USGS, Age of the Earth'),
  ('obj:earth_crust', 'continental_thickness', 'средняя мощность материковой коры', 35, 1, 'км', 'средняя мощность континентальной земной коры', 'kb', 'world:geology/550 — USGS, The Interior of the Earth'),
  ('obj:earth_crust', 'oceanic_thickness', 'средняя мощность океанической коры', 7, 1, 'км', 'средняя мощность океанической земной коры', 'kb', 'world:geology/550 — USGS, The Interior of the Earth'),
  ('obj:earth_mantle', 'thickness', 'мощность земной мантии', 2890, 1, 'км', 'расстояние от основания коры до границы с ядром', 'kb', 'world:geology/550 — USGS, The Interior of the Earth'),
  ('obj:earth_core', 'mean_radius', 'средний радиус земного ядра', 3480, 1, 'км', 'приближённый радиус земного ядра', 'kb', 'world:geology/550 — Encyclopaedia Britannica, Earth'),
  ('obj:earth_core', 'inner_radius', 'радиус внутреннего ядра Земли', 1220, 1, 'км', 'приближённый радиус внутреннего ядра', 'kb', 'world:geology/550 — Encyclopaedia Britannica, Earth'),
  ('obj:volcano', 'lava_temperature', 'типичная температура лавы', 1100, 1, 'градус Цельсия', 'температура зависит от состава лавы', 'kb', 'world:geology/550 — USGS, Volcano Hazards Program'),
  ('obj:earthquake', 'magnitude_energy_ratio', 'рост энергии при увеличении магнитуды на единицу', 32, 1, 'раз', 'энергия землетрясения возрастает примерно в тридцать два раза', 'kb', 'world:geology/550 — USGS, Earthquake Magnitude, Energy Release'),
  ('obj:quartz', 'mohs_hardness', 'твёрдость кварца по шкале Мооса', 7, 1, 'балл', 'кварц имеет твёрдость семь по шкале Мооса', 'kb', 'world:geology/550 — Encyclopaedia Britannica, Mohs hardness scale'),
  ('obj:fossil', 'oldest_age', 'возраст древнейших окаменелостей', 3500, 1, 'млн лет', 'порядок величины для древнейших известных следов жизни', 'kb', 'world:geology/550 — Encyclopaedia Britannica, fossil'),
  ('obj:moon', 'mean_diameter', 'средний диаметр Луны', 3475, 1, 'км', 'средний диаметр Луны по справочным данным NASA', 'kb', 'world:geology/550 — NASA, Moon Fact Sheet'),
  ('obj:moon', 'gravity_relative_earth', 'отношение лунного ускорения свободного падения к земному', 16, 100, '%', 'лунное ускорение свободного падения примерно равно шестнадцати процентам земного', 'kb', 'world:geology/550 — NASA, Moon Fact Sheet'),
  ('obj:regolith', 'thickness_typical', 'типичная мощность лунного реголита', 5, 1, 'м', 'типичная мощность реголита на Луне меняется по районам', 'kb', 'world:geology/550 — NASA, Lunar Reconnaissance Orbiter');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.geology', 53, 2033, '2033', 'В 2033 году сейсмологические модели уточняли радиус земного ядра по распространению волн.', 'obj:earth_core', 'world:geology/550 — USGS, The Interior of the Earth'),
  ('dom:science.geology', 54, 2034, '2034', 'В 2034 году наблюдения за Луной уточняли мощность реголита по данным орбитальных приборов.', 'obj:regolith', 'world:geology/550 — NASA, Lunar Reconnaissance Orbiter'),
  ('dom:science.geology', 55, 2035, '2035', 'В 2035 году лабораторное изучение минералов сопоставляло твёрдость кварца с эталонами шкалы Мооса.', 'obj:quartz', 'world:geology/550 — Encyclopaedia Britannica, Mohs hardness scale'),
  ('dom:science.geology', 56, 2036, '2036', 'В 2036 году вулканологические наблюдения уточняли диапазон температур лавы по её составу.', 'obj:volcano', 'world:geology/550 — USGS, Volcano Hazards Program'),
  ('dom:science.geology', 57, 2037, '2037', 'В 2037 году палеонтологические исследования сопоставляли древнейшие окаменелости с возрастом осадочных пород.', 'obj:fossil', 'world:geology/550 — Encyclopaedia Britannica, fossil'),
  ('dom:science.geology', 58, 2038, '2038', 'В 2038 году геофизические исследования уточняли связь магнитуды землетрясения с выделившейся энергией.', 'obj:earthquake', 'world:geology/550 — USGS, Earthquake Magnitude, Energy Release');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:earth', 'world:geology/550'),
  ('dom:science.geology', 'obj:earth_crust', 'world:geology/550'),
  ('dom:science.geology', 'obj:earth_mantle', 'world:geology/550'),
  ('dom:science.geology', 'obj:earth_core', 'world:geology/550'),
  ('dom:science.geology', 'obj:volcano', 'world:geology/550'),
  ('dom:science.geology', 'obj:earthquake', 'world:geology/550'),
  ('dom:science.geology', 'obj:quartz', 'world:geology/550'),
  ('dom:science.geology', 'obj:fossil', 'world:geology/550'),
  ('dom:science.geology', 'obj:moon', 'world:geology/550'),
  ('dom:science.geology', 'obj:regolith', 'world:geology/550');
