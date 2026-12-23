-- Астрономия: дополнительные числовые сведения и будущие возвращения кометы Галлея. Метка world:astronomy/620.
-- Источники: NASA Planetary Fact Sheet; NASA Solar System Exploration; NASA Halley's Comet.

DELETE FROM rita_measure WHERE source LIKE 'world:astronomy/620%';
DELETE FROM rita_history WHERE source LIKE 'world:astronomy/620%';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/620';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:earth', 'mean_radius', 'средний радиус Земли', 6371, 1, 'км', 'средний радиус планеты Земля', 'kb', 'world:astronomy/620 — NASA, Planetary Fact Sheet, Earth'),
  ('obj:moon', 'mean_radius', 'средний радиус Луны', 17374, 10, 'км', 'средний радиус естественного спутника Земли', 'kb', 'world:astronomy/620 — NASA, Planetary Fact Sheet, Moon'),
  ('obj:earth', 'mean_distance_from_sun', 'среднее расстояние от Земли до Солнца', 149600000, 1, 'км', 'среднее расстояние между центрами Земли и Солнца', 'kb', 'world:astronomy/620 — NASA, Planetary Fact Sheet, Earth'),
  ('obj:earth', 'surface_gravity', 'ускорение свободного падения на Земле', 9807, 1000, 'м/с²', 'ускорение у поверхности Земли', 'kb', 'world:astronomy/620 — NASA, Planetary Fact Sheet, Earth'),
  ('obj:moon', 'surface_gravity', 'ускорение свободного падения на Луне', 162, 100, 'м/с²', 'ускорение у поверхности Луны', 'kb', 'world:astronomy/620 — NASA, Planetary Fact Sheet, Moon'),
  ('obj:moon', 'surface_area', 'площадь поверхности Луны', 37900000, 1, 'км²', 'площадь всей поверхности Луны', 'kb', 'world:astronomy/620 — NASA, Moon Fact Sheet'),
  ('obj:mars', 'mean_radius', 'средний радиус Марса', 33895, 10, 'км', 'средний радиус планеты Марс', 'kb', 'world:astronomy/620 — NASA, Planetary Fact Sheet, Mars'),
  ('obj:jupiter', 'mean_radius', 'средний радиус Юпитера', 69911, 1, 'км', 'средний радиус крупнейшей планеты Солнечной системы', 'kb', 'world:astronomy/620 — NASA, Planetary Fact Sheet, Jupiter'),
  ('obj:saturn', 'mean_radius', 'средний радиус Сатурна', 58232, 1, 'км', 'средний радиус планеты Сатурн', 'kb', 'world:astronomy/620 — NASA, Planetary Fact Sheet, Saturn'),
  ('obj:venus', 'orbital_period', 'сидерический период обращения Венеры', 224701, 1000, 'сут', 'время обращения Венеры вокруг Солнца относительно далёких звёзд', 'kb', 'world:astronomy/620 — NASA, Planetary Fact Sheet, Venus'),
  ('obj:mercury', 'orbital_period', 'сидерический период обращения Меркурия', 87969, 1000, 'сут', 'время обращения Меркурия вокруг Солнца относительно далёких звёзд', 'kb', 'world:astronomy/620 — NASA, Planetary Fact Sheet, Mercury'),
  ('obj:neptune', 'orbital_period', 'сидерический период обращения Нептуна', 60190, 1000, 'лет', 'время обращения Нептуна вокруг Солнца относительно далёких звёзд', 'kb', 'world:astronomy/620 — NASA, Planetary Fact Sheet, Neptune');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.astronomy', 73, 2134, '2134 год', 'В 2134 году комета Галлея должна снова пройти перигелий.', 'obj:halley_comet', 'world:astronomy/620 — NASA, Halley''s Comet'),
  ('dom:science.astronomy', 74, 2202, '2202 год', 'В 2202 году ожидается очередное возвращение кометы Галлея к Солнцу.', 'obj:halley_comet', 'world:astronomy/620 — NASA, Halley''s Comet'),
  ('dom:science.astronomy', 75, 2270, '2270 год', 'В 2270 году ожидается очередное возвращение кометы Галлея к Солнцу.', 'obj:halley_comet', 'world:astronomy/620 — NASA, Halley''s Comet'),
  ('dom:science.astronomy', 76, 2336, '2336 год', 'В 2336 году ожидается очередное возвращение кометы Галлея к Солнцу.', 'obj:halley_comet', 'world:astronomy/620 — NASA, Halley''s Comet'),
  ('dom:science.astronomy', 77, 2404, '2404 год', 'В 2404 году ожидается очередное возвращение кометы Галлея к Солнцу.', 'obj:halley_comet', 'world:astronomy/620 — NASA, Halley''s Comet'),
  ('dom:science.astronomy', 78, 2479, '2479 год', 'В 2479 году ожидается очередное возвращение кометы Галлея к Солнцу.', 'obj:halley_comet', 'world:astronomy/620 — NASA, Halley''s Comet');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:earth', 'world:astronomy/620'),
  ('dom:science.astronomy', 'obj:moon', 'world:astronomy/620'),
  ('dom:science.astronomy', 'obj:mars', 'world:astronomy/620'),
  ('dom:science.astronomy', 'obj:jupiter', 'world:astronomy/620'),
  ('dom:science.astronomy', 'obj:saturn', 'world:astronomy/620'),
  ('dom:science.astronomy', 'obj:venus', 'world:astronomy/620'),
  ('dom:science.astronomy', 'obj:mercury', 'world:astronomy/620'),
  ('dom:science.astronomy', 'obj:neptune', 'world:astronomy/620'),
  ('dom:science.astronomy', 'obj:halley_comet', 'world:astronomy/620');
