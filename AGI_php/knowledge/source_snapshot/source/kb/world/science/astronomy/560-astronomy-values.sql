-- Астрономия: справочные числа и будущие предсказуемые вехи. Метка world:astronomy/560.
-- Источники: NASA Planetary Fact Sheet; NASA Solar System Exploration; ESA LISA.

DELETE FROM rita_measure WHERE source = 'world:astronomy/560';
DELETE FROM rita_history WHERE source LIKE 'world:astronomy/560%';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/560';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:moon', 'mass', 'масса Луны', 7342, 100, '10^22 кг', 'масса естественного спутника Земли', 'kb', 'world:astronomy/560 — NASA, Moon Fact Sheet'),
  ('obj:moon', 'mean_distance_from_earth', 'среднее расстояние от Луны до Земли', 384400, 1, 'км', 'среднее расстояние между центрами Земли и Луны', 'kb', 'world:astronomy/560 — NASA, Moon Fact Sheet'),
  ('obj:moon', 'sidereal_period', 'сидерический период обращения Луны', 27322, 1000, 'сут', 'время обращения Луны вокруг Земли относительно далёких звёзд', 'kb', 'world:astronomy/560 — NASA, Moon Fact Sheet'),
  ('obj:moon', 'escape_velocity', 'вторая космическая скорость Луны', 2380, 1, 'м/с', 'минимальная скорость ухода с поверхности Луны без дальнейшей тяги', 'kb', 'world:astronomy/560 — NASA, Moon Fact Sheet'),
  ('obj:moon', 'synodic_period', 'синодический месяц', 295305, 10000, 'сут', 'средний промежуток между одинаковыми фазами Луны', 'kb', 'world:astronomy/560 — NASA, Moon Fact Sheet'),
  ('obj:earth', 'mass', 'масса Земли', 5972, 100, '10^24 кг', 'масса планеты Земля', 'kb', 'world:astronomy/560 — NASA, Planetary Fact Sheet, Earth'),
  ('obj:earth', 'orbital_period', 'сидерический период обращения Земли', 365256, 1000, 'сут', 'время обращения Земли вокруг Солнца относительно далёких звёзд', 'kb', 'world:astronomy/560 — NASA, Planetary Fact Sheet, Earth'),
  ('obj:sun', 'mean_radius', 'средний радиус Солнца', 695700, 1, 'км', 'средний радиус звезды Солнце', 'kb', 'world:astronomy/560 — NASA, Sun Fact Sheet'),
  ('obj:sun', 'luminosity', 'светимость Солнца', 3828, 100, '10^24 Вт', 'полная мощность излучения Солнца', 'kb', 'world:astronomy/560 — NASA, Sun Fact Sheet'),
  ('obj:mars', 'mass', 'масса Марса', 6417, 100, '10^23 кг', 'масса планеты Марс', 'kb', 'world:astronomy/560 — NASA, Planetary Fact Sheet, Mars'),
  ('obj:jupiter', 'mass', 'масса Юпитера', 1898, 1, '10^27 кг', 'масса крупнейшей планеты Солнечной системы', 'kb', 'world:astronomy/560 — NASA, Planetary Fact Sheet, Jupiter'),
  ('obj:saturn', 'mass', 'масса Сатурна', 5685, 100, '10^26 кг', 'масса планеты Сатурн', 'kb', 'world:astronomy/560 — NASA, Planetary Fact Sheet, Saturn');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.astronomy', 67, 2035, '2035 год', 'В 2035 году Европейское космическое агентство планирует запустить космическую обсерваторию LISA для регистрации гравитационных волн.', 'obj:space_telescope', 'world:astronomy/560 — ESA, LISA mission'),
  ('dom:science.astronomy', 68, 2040, '2040 год', 'В 2040-х годах NASA планирует вывести в космос обсерваторию Habitable Worlds Observatory для поиска признаков жизни у экзопланет.', 'obj:space_telescope', 'world:astronomy/560 — NASA, Habitable Worlds Observatory'),
  ('dom:science.astronomy', 69, 2045, '2045 год', 'В 2045 году ожидается полное солнечное затмение, видимое в Северной Америке.', 'obj:occultation', 'world:astronomy/560 — NASA, Solar Eclipses'),
  ('dom:science.astronomy', 70, 2061, '2061 год', 'В 2061 году комета Галлея должна вернуться к внутренним планетам и пройти перигелий.', 'obj:halley_comet', 'world:astronomy/560 — NASA, Halley’s Comet'),
  ('dom:science.astronomy', 71, 2063, '2063 год', 'В 2063 году ожидается полное солнечное затмение.', 'obj:occultation', 'world:astronomy/560 — NASA, Solar Eclipses'),
  ('dom:science.astronomy', 72, 2080, '2080 год', 'В 2080 году ожидается полное солнечное затмение.', 'obj:occultation', 'world:astronomy/560 — NASA, Solar Eclipses');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:moon', 'world:astronomy/560'),
  ('dom:science.astronomy', 'obj:earth', 'world:astronomy/560'),
  ('dom:science.astronomy', 'obj:sun', 'world:astronomy/560'),
  ('dom:science.astronomy', 'obj:mars', 'world:astronomy/560'),
  ('dom:science.astronomy', 'obj:jupiter', 'world:astronomy/560'),
  ('dom:science.astronomy', 'obj:saturn', 'world:astronomy/560'),
  ('dom:science.astronomy', 'obj:space_telescope', 'world:astronomy/560'),
  ('dom:science.astronomy', 'obj:occultation', 'world:astronomy/560'),
  ('dom:science.astronomy', 'obj:halley_comet', 'world:astronomy/560');
