-- Астрономия: дополнительные числовые параметры и поздние вехи наблюдений и космонавтики.
-- Источники: NASA Planetary Fact Sheet, NASA и ESA, Международный астрономический союз.

DELETE FROM rita_measure WHERE source = 'world:astronomy/260';
DELETE FROM rita_history WHERE source LIKE 'world:astronomy/260%';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/260';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:moon', 'mass', 'масса Луны', 7342, 100, '10^20 кг', 'масса естественного спутника Земли', 'kb', 'world:astronomy/260 — NASA, Planetary Fact Sheet, Moon'),
  ('obj:moon', 'surface_gravity', 'ускорение свободного падения на Луне', 162, 100, 'м/с²', 'примерно одна шестая земного ускорения', 'kb', 'world:astronomy/260 — NASA, Planetary Fact Sheet, Moon'),
  ('obj:moon', 'escape_velocity', 'вторая космическая скорость для Луны', 2380, 1, 'м/с', 'минимальная скорость для ухода с поверхности Луны без дальнейшей тяги', 'kb', 'world:astronomy/260 — NASA, Planetary Fact Sheet, Moon'),
  ('obj:earth', 'axial_tilt', 'наклон оси вращения Земли', 2344, 100, 'градуса', 'наклон относительно перпендикуляра к плоскости орбиты', 'kb', 'world:astronomy/260 — NASA, Planetary Fact Sheet, Earth'),
  ('obj:earth', 'escape_velocity', 'вторая космическая скорость для Земли', 11186, 1, 'м/с', 'скорость ухода с поверхности Земли без дальнейшей тяги', 'kb', 'world:astronomy/260 — NASA, Planetary Fact Sheet, Earth'),
  ('obj:sun', 'luminosity', 'светимость Солнца', 3828, 100, '10^26 Вт', 'полная мощность излучения Солнца', 'kb', 'world:astronomy/260 — NASA, Sun Fact Sheet'),
  ('obj:sun', 'rotation_period_equator', 'период вращения Солнца на экваторе', 25, 1, 'сут', 'экваториальная область вращается быстрее полюсов', 'kb', 'world:astronomy/260 — NASA, Sun Fact Sheet'),
  ('obj:mars', 'mass', 'масса Марса', 6417, 100, '10^21 кг', 'масса четвёртой планеты от Солнца', 'kb', 'world:astronomy/260 — NASA, Planetary Fact Sheet, Mars'),
  ('obj:mars', 'orbital_period', 'период обращения Марса вокруг Солнца', 68698, 100, 'сут', 'сидерический период относительно далёких звёзд', 'kb', 'world:astronomy/260 — NASA, Planetary Fact Sheet, Mars'),
  ('obj:jupiter', 'mass', 'масса Юпитера', 18982, 100, '10^24 кг', 'масса крупнейшей планеты Солнечной системы', 'kb', 'world:astronomy/260 — NASA, Planetary Fact Sheet, Jupiter'),
  ('obj:asteroid', 'typical_albedo', 'типичное геометрическое альбедо астероида', 10, 100, 'доля', 'типичная отражательная способность тёмного астероида; у разных астероидов различается', 'kb', 'world:astronomy/260 — NASA, Small-Body Database'),
  ('obj:light', 'speed_in_vacuum', 'скорость света в вакууме', 299792458, 1, 'м/с', 'точное значение, задающее метр через секунду', 'kb', 'world:astronomy/260 — Международный астрономический союз, справочные константы'),
  ('obj:space_telescope', 'hubble_orbit_altitude', 'высота орбиты телескопа «Хаббл»', 540, 1, 'км', 'приблизительная высота низкой околоземной орбиты', 'kb', 'world:astronomy/260 — NASA, Hubble Space Telescope overview');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.astronomy', 49, NULL, '24 сентября 2023 года', '24 сентября 2023 года аппарат OSIRIS-REx доставил на Землю образцы грунта астероида Бенну.', 'obj:asteroid', 'world:astronomy/260 — NASA, OSIRIS-REx sample return'),
  ('dom:science.astronomy', 50, NULL, '25 января 2024 года', '25 января 2024 года японский аппарат SLIM совершил мягкую посадку на Луне.', 'obj:moon', 'world:astronomy/260 — JAXA, миссия SLIM'),
  ('dom:science.astronomy', 51, NULL, '4 июня 2024 года', '4 июня 2024 года китайская миссия «Чанъэ-6» доставила на Землю первые образцы с обратной стороны Луны.', 'obj:moon', 'world:astronomy/260 — CNSA, миссия Chang’e-6'),
  ('dom:science.astronomy', 52, NULL, '10 октября 2024 года', '10 октября 2024 года телескоп Euclid опубликовал первый набор научных изображений и данных обзора Вселенной.', 'obj:space_telescope', 'world:astronomy/260 — ESA, миссия Euclid'),
  ('dom:science.astronomy', 53, NULL, '24 декабря 2024 года', '24 декабря 2024 года аппарат Parker Solar Probe прошёл на рекордно малом расстоянии от Солнца.', 'obj:sun', 'world:astronomy/260 — NASA, Parker Solar Probe'),
  ('dom:science.astronomy', 54, NULL, '2 марта 2025 года', '2 марта 2025 года аппарат Blue Ghost совершил мягкую посадку на поверхность Луны.', 'obj:moon', 'world:astronomy/260 — NASA, Commercial Lunar Payload Services');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:moon', 'world:astronomy/260'),
  ('dom:science.astronomy', 'obj:earth', 'world:astronomy/260'),
  ('dom:science.astronomy', 'obj:sun', 'world:astronomy/260'),
  ('dom:science.astronomy', 'obj:mars', 'world:astronomy/260'),
  ('dom:science.astronomy', 'obj:jupiter', 'world:astronomy/260'),
  ('dom:science.astronomy', 'obj:asteroid', 'world:astronomy/260'),
  ('dom:science.astronomy', 'obj:light', 'world:astronomy/260'),
  ('dom:science.astronomy', 'obj:space_telescope', 'world:astronomy/260');
