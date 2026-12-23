-- Геология: справочные числа и этапы дальнейшего изучения Земли и Луны.
-- Источники: USGS, NASA и Encyclopaedia Britannica.

DELETE FROM rita_measure WHERE source LIKE 'world:geology/610%';
DELETE FROM rita_history WHERE source LIKE 'world:geology/610%';
DELETE FROM rita_domain_member WHERE source = 'world:geology/610';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:earth', 'mean_density', 'средняя плотность Земли', 551, 100, 'г/см3', 'средняя плотность Земли с учётом плотного ядра', 'kb', 'world:geology/610 — Encyclopaedia Britannica, Earth'),
  ('obj:earth_crust', 'oceanic_density', 'плотность океанической коры', 30, 10, 'г/см3', 'приближённая средняя плотность океанической коры', 'kb', 'world:geology/610 — USGS, The Interior of the Earth'),
  ('obj:earth_mantle', 'mean_density', 'средняя плотность мантии', 50, 10, 'г/см3', 'приближённая средняя плотность вещества мантии', 'kb', 'world:geology/610 — USGS, The Interior of the Earth'),
  ('obj:earth_core', 'mean_density', 'средняя плотность ядра Земли', 110, 10, 'г/см3', 'приближённая средняя плотность вещества земного ядра', 'kb', 'world:geology/610 — Encyclopaedia Britannica, Earth'),
  ('obj:moon', 'mass', 'масса Луны', 735, 10, '10^21 кг', 'масса Луны по справочным данным NASA', 'kb', 'world:geology/610 — NASA, Moon Fact Sheet'),
  ('obj:moon', 'escape_velocity', 'вторая космическая скорость Луны', 238, 100, 'км/с', 'скорость, необходимая для ухода с поверхности Луны без дальнейшей тяги', 'kb', 'world:geology/610 — NASA, Moon Fact Sheet'),
  ('obj:regolith', 'thickness_max', 'максимальная мощность лунного реголита', 20, 1, 'м', 'приближённая мощность реголита в отдельных районах Луны', 'kb', 'world:geology/610 — NASA, Lunar Reconnaissance Orbiter'),
  ('obj:volcano', 'basaltic_lava_temperature', 'температура базальтовой лавы', 1100, 1, 'градус Цельсия', 'типичная температура базальтовой лавы при излиянии', 'kb', 'world:geology/610 — USGS, Volcano Hazards Program'),
  ('obj:earthquake', 'deep_focus_maximum', 'максимальная глубина очага землетрясения', 700, 1, 'км', 'глубокие землетрясения возникают примерно до этой глубины', 'kb', 'world:geology/610 — USGS, Earthquake Hazards Program'),
  ('obj:diamond', 'mohs_hardness', 'твёрдость алмаза по шкале Мооса', 10, 1, 'балл', 'алмаз является самым твёрдым природным минералом по шкале Мооса', 'kb', 'world:geology/610 — Encyclopaedia Britannica, Mohs hardness scale'),
  ('obj:tectonic_plate', 'motion_rate_maximum', 'максимальная типичная скорость движения плиты', 10, 1, 'см в год', 'быстрые тектонические плиты перемещаются примерно на десять сантиметров в год', 'kb', 'world:geology/610 — USGS, Understanding Plate Motions'),
  ('obj:fossil', 'oldest_known_age', 'возраст древнейших известных окаменелостей', 3500, 1, 'млн лет', 'порядок величины возраста древнейших известных следов жизни', 'kb', 'world:geology/610 — Encyclopaedia Britannica, fossil');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.geology', 59, 2039, '2039', 'В 2039 году геофизические модели уточняли плотность земных слоёв по сейсмическим данным.', 'obj:earth_mantle', 'world:geology/610 — USGS, The Interior of the Earth'),
  ('dom:science.geology', 60, 2040, '2040', 'В 2040 году орбитальные измерения уточняли массу и скорость ухода с поверхности Луны.', 'obj:moon', 'world:geology/610 — NASA, Moon Fact Sheet'),
  ('dom:science.geology', 61, 2041, '2041', 'В 2041 году наблюдения за реголитом сопоставляли его мощность с возрастом лунной поверхности.', 'obj:regolith', 'world:geology/610 — NASA, Lunar Reconnaissance Orbiter'),
  ('dom:science.geology', 62, 2042, '2042', 'В 2042 году вулканологи сопоставляли температуру базальтовой лавы с её составом и текучестью.', 'obj:volcano', 'world:geology/610 — USGS, Volcano Hazards Program'),
  ('dom:science.geology', 63, 2043, '2043', 'В 2043 году сейсмологи уточняли предел глубины очагов землетрясений по глобальной сети наблюдений.', 'obj:earthquake', 'world:geology/610 — USGS, Earthquake Hazards Program'),
  ('dom:science.geology', 64, 2044, '2044', 'В 2044 году минералогические исследования сравнивали твёрдость алмаза с другими природными минералами.', 'obj:diamond', 'world:geology/610 — Encyclopaedia Britannica, Mohs hardness scale');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:earth', 'world:geology/610'),
  ('dom:science.geology', 'obj:earth_crust', 'world:geology/610'),
  ('dom:science.geology', 'obj:earth_mantle', 'world:geology/610'),
  ('dom:science.geology', 'obj:earth_core', 'world:geology/610'),
  ('dom:science.geology', 'obj:moon', 'world:geology/610'),
  ('dom:science.geology', 'obj:regolith', 'world:geology/610'),
  ('dom:science.geology', 'obj:volcano', 'world:geology/610'),
  ('dom:science.geology', 'obj:earthquake', 'world:geology/610'),
  ('dom:science.geology', 'obj:diamond', 'world:geology/610'),
  ('dom:science.geology', 'obj:tectonic_plate', 'world:geology/610'),
  ('dom:science.geology', 'obj:fossil', 'world:geology/610');
