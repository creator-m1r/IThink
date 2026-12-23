-- Геология: справочные числа и поздние этапы изучения Земли.
-- Источники: USGS, NASA Earth Observatory, Encyclopaedia Britannica.
-- Метка строк — source = 'world:geology/430'.

DELETE FROM rita_measure WHERE source LIKE 'world:geology/430%';
DELETE FROM rita_history WHERE source LIKE 'world:geology/430%';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:earth', 'age', 'возраст Земли', 454, 100, 'млрд лет', 'оценка возраста Земли по радиометрическим данным метеоритов и земных образцов', 'kb', 'world:geology/430 — USGS, Age of the Earth'),
  ('obj:earth', 'mean_radius', 'средний радиус Земли', 6371, 1, 'км', 'средний радиус планеты', 'kb', 'world:geology/430 — Encyclopaedia Britannica, Earth'),
  ('obj:earth_crust', 'continental_thickness', 'средняя мощность континентальной коры', 35, 1, 'км', 'приближённая средняя мощность континентальной земной коры', 'kb', 'world:geology/430 — USGS, The Interior of the Earth'),
  ('obj:earth_crust', 'oceanic_thickness', 'средняя мощность океанической коры', 7, 1, 'км', 'приближённая средняя мощность океанической земной коры', 'kb', 'world:geology/430 — USGS, The Interior of the Earth'),
  ('obj:earth_mantle', 'thickness', 'мощность мантии Земли', 2890, 1, 'км', 'расстояние от основания коры до границы с ядром', 'kb', 'world:geology/430 — USGS, The Interior of the Earth'),
  ('obj:earth_core', 'mean_radius', 'средний радиус ядра Земли', 3480, 1, 'км', 'приближённый радиус земного ядра', 'kb', 'world:geology/430 — Encyclopaedia Britannica, Earth'),
  ('obj:earth', 'surface_water_fraction', 'доля поверхности Земли, покрытая водой', 71, 100, '%', 'около семи десятых поверхности планеты покрыто океанами и морями', 'kb', 'world:geology/430 — NASA Earth Observatory, How Much Water Is on Earth?'),
  ('obj:tectonic_plate', 'motion_rate_max', 'максимальная типичная скорость движения тектонической плиты', 10, 1, 'см в год', 'скорость отдельных плит достигает примерно десяти сантиметров в год', 'kb', 'world:geology/430 — USGS, Understanding Plate Motions'),
  ('obj:quartz', 'mohs_hardness', 'твёрдость кварца по шкале Мооса', 7, 1, 'балл', 'кварц имеет твёрдость семь по шкале Мооса', 'kb', 'world:geology/430 — Encyclopaedia Britannica, Mohs hardness scale'),
  ('obj:basalt', 'density', 'плотность базальта', 30, 10, 'г на кубический сантиметр', 'типичное значение плотности базальта', 'kb', 'world:geology/430 — Encyclopaedia Britannica, basalt'),
  ('obj:granite', 'density', 'плотность гранита', 27, 10, 'г на кубический сантиметр', 'типичное значение плотности гранита', 'kb', 'world:geology/430 — Encyclopaedia Britannica, granite'),
  ('obj:geothermal_gradient', 'mean_rate', 'средний геотермический градиент', 25, 1, 'градус Цельсия на километр', 'средняя оценка увеличения температуры с глубиной в земной коре', 'kb', 'world:geology/430 — USGS, Geothermal Gradient');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.geology', 41, 2026, '2026', 'В 2026 году радиометрическое датирование продолжило уточнять возраст древнейших земных минералов и пород.', 'obj:geochronology', 'world:geology/430 — USGS, Age of the Earth'),
  ('dom:science.geology', 42, 2026, '2026', 'В 2026 году сейсмологические модели продолжили уточнять строение земной коры, мантии и ядра.', 'obj:earth', 'world:geology/430 — USGS, The Interior of the Earth'),
  ('dom:science.geology', 43, 2026, '2026', 'В 2026 году наблюдения за движением тектонических плит продолжили сопоставлять спутниковые и геологические данные.', 'obj:tectonic_plate', 'world:geology/430 — USGS, Understanding Plate Motions'),
  ('dom:science.geology', 44, 2026, '2026', 'В 2026 году изучение землетрясений продолжило уточнять свойства разломов и распространение сейсмических волн.', 'obj:earthquake', 'world:geology/430 — USGS, Earthquake Hazards Program'),
  ('dom:science.geology', 45, 2026, '2026', 'В 2026 году геотермальные исследования продолжили измерять распределение тепла в земной коре.', 'obj:geothermal_gradient', 'world:geology/430 — USGS, Geothermal Resources'),
  ('dom:science.geology', 46, 2026, '2026', 'В 2026 году минералогические исследования продолжили сопоставлять состав и физические свойства распространённых горных пород.', 'obj:mineral', 'world:geology/430 — Encyclopaedia Britannica, mineral');
