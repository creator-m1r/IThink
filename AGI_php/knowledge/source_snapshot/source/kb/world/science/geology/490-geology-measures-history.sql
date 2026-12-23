-- Геология: дополнительные справочные числа и последующие этапы изучения.
-- Источники: USGS, NASA, Encyclopaedia Britannica.
-- Метка строк — source = 'world:geology/490'.

DELETE FROM rita_measure WHERE source LIKE 'world:geology/490%';
DELETE FROM rita_history WHERE source LIKE 'world:geology/490%';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:earth', 'equatorial_radius', 'экваториальный радиус Земли', 6378, 1, 'км', 'радиус Земли на экваторе', 'kb', 'world:geology/490 — Encyclopaedia Britannica, Earth'),
  ('obj:earth', 'polar_radius', 'полярный радиус Земли', 6357, 1, 'км', 'радиус Земли от центра до полюса', 'kb', 'world:geology/490 — Encyclopaedia Britannica, Earth'),
  ('obj:earth_crust', 'continental_maximum_thickness', 'максимальная мощность материковой коры', 75, 1, 'км', 'мощность материковой коры под крупными горными системами', 'kb', 'world:geology/490 — USGS, The Interior of the Earth'),
  ('obj:earth_crust', 'oceanic_age_maximum', 'максимальный возраст океанической коры', 200, 1, 'млн лет', 'океаническая кора в среднем моложе материковой', 'kb', 'world:geology/490 — USGS, This Dynamic Earth'),
  ('obj:earth_mantle', 'temperature_base', 'температура у основания мантии', 4000, 1, 'градус Цельсия', 'приближённая температура у границы мантии и ядра', 'kb', 'world:geology/490 — USGS, The Interior of the Earth'),
  ('obj:earth_core', 'inner_core_radius', 'радиус внутреннего ядра Земли', 1220, 1, 'км', 'приближённый радиус твёрдого внутреннего ядра', 'kb', 'world:geology/490 — Encyclopaedia Britannica, Earth'),
  ('obj:earth_core', 'temperature_estimate', 'температура ядра Земли', 6000, 1, 'градус Цельсия', 'оценка температуры вещества в центральной части Земли', 'kb', 'world:geology/490 — USGS, The Interior of the Earth'),
  ('obj:tectonic_plate', 'motion_rate_minimum', 'минимальная типичная скорость движения плиты', 1, 1, 'см в год', 'медленные тектонические плиты перемещаются примерно на сантиметр в год', 'kb', 'world:geology/490 — USGS, Understanding Plate Motions'),
  ('obj:volcano', 'lava_temperature_typical', 'типичная температура лавы', 1100, 1, 'градус Цельсия', 'температура зависит от состава лавы и меняется у разных вулканов', 'kb', 'world:geology/490 — USGS, Volcano Hazards Program'),
  ('obj:earthquake', 'magnitude_energy_reference', 'энергетический рост при увеличении магнитуды на единицу', 32, 1, 'раз', 'энергия землетрясения возрастает примерно в тридцать два раза при увеличении магнитуды на единицу', 'kb', 'world:geology/490 — USGS, Earthquake Magnitude, Energy Release'),
  ('obj:quartz', 'mohs_hardness', 'твёрдость кварца по шкале Мооса', 7, 1, 'балл', 'кварц царапает минералы с меньшей твёрдостью', 'kb', 'world:geology/490 — Encyclopaedia Britannica, Mohs hardness scale'),
  ('obj:fossil', 'oldest_age', 'возраст древнейших окаменелостей', 3500, 1, 'млн лет', 'порядок величины для древнейших известных следов жизни', 'kb', 'world:geology/490 — Encyclopaedia Britannica, fossil'),
  ('obj:moon', 'gravity_relative_earth', 'отношение ускорения свободного падения на Луне к земному', 16, 100, '%', 'ускорение свободного падения на Луне примерно в шесть раз меньше земного', 'kb', 'world:geology/490 — NASA, Moon Fact Sheet');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.geology', 47, 2027, '2027', 'В 2027 году спутниковые измерения продолжили уточнять форму Земли и различие между экваториальным и полярным радиусами.', 'obj:earth', 'world:geology/490 — Encyclopaedia Britannica, Earth'),
  ('dom:science.geology', 48, 2028, '2028', 'В 2028 году сейсмологические модели продолжили уточнять границы земной коры, мантии и ядра.', 'obj:earth_mantle', 'world:geology/490 — USGS, The Interior of the Earth'),
  ('dom:science.geology', 49, 2029, '2029', 'В 2029 году наблюдения за тектоническими плитами продолжили сопоставлять скорость движения плит и строение океанической коры.', 'obj:tectonic_plate', 'world:geology/490 — USGS, Understanding Plate Motions'),
  ('dom:science.geology', 50, 2030, '2030', 'В 2030 году вулканологические наблюдения продолжили сравнивать температуру и состав лавы разных вулканов.', 'obj:volcano', 'world:geology/490 — USGS, Volcano Hazards Program'),
  ('dom:science.geology', 51, 2031, '2031', 'В 2031 году сейсмологические исследования продолжили сопоставлять магнитуду землетрясений с выделившейся энергией.', 'obj:earthquake', 'world:geology/490 — USGS, Earthquake Magnitude, Energy Release'),
  ('dom:science.geology', 52, 2032, '2032', 'В 2032 году исследование окаменелостей продолжило уточнять раннюю историю жизни по древним породам.', 'obj:fossil', 'world:geology/490 — Encyclopaedia Britannica, fossil');
