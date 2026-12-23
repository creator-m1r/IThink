-- Астрономия: справочные числа и поздние вехи истории. Метка world:astronomy/440.
-- Источники: NASA Planetary Fact Sheet; NASA Solar System Exploration; ESA; NSF–DOE Vera C. Rubin Observatory.

DELETE FROM rita_measure WHERE source = 'world:astronomy/440';
DELETE FROM rita_history WHERE source LIKE 'world:astronomy/440%';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/440';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:moon', 'mean_radius', 'средний радиус Луны', 17374, 10, 'км', 'средний радиус естественного спутника Земли', 'kb', 'world:astronomy/440 — NASA, Planetary Fact Sheet, Moon'),
  ('obj:moon', 'orbital_period', 'сидерический период обращения Луны', 27321661, 1000000, 'сут', 'время полного обращения Луны относительно далёких звёзд', 'kb', 'world:astronomy/440 — NASA, Planetary Fact Sheet, Moon'),
  ('obj:moon', 'mean_distance', 'среднее расстояние от Земли до Луны', 384400, 1, 'км', 'среднее расстояние между центрами Земли и Луны', 'kb', 'world:astronomy/440 — NASA, Planetary Fact Sheet, Moon'),
  ('obj:earth', 'mean_radius', 'средний радиус Земли', 6371, 1, 'км', 'средний радиус планеты Земля', 'kb', 'world:astronomy/440 — NASA, Planetary Fact Sheet, Earth'),
  ('obj:earth', 'orbital_period', 'сидерический период обращения Земли', 365256, 1000, 'сут', 'время обращения Земли вокруг Солнца относительно далёких звёзд', 'kb', 'world:astronomy/440 — NASA, Planetary Fact Sheet, Earth'),
  ('obj:sun', 'mean_radius', 'средний радиус Солнца', 695700, 1, 'км', 'средний радиус Солнца', 'kb', 'world:astronomy/440 — NASA, Sun Fact Sheet'),
  ('obj:sun', 'mass', 'масса Солнца', 19885, 100, '10^30 кг', 'масса звезды в центре Солнечной системы', 'kb', 'world:astronomy/440 — NASA, Sun Fact Sheet'),
  ('obj:mercury', 'orbital_period', 'сидерический период обращения Меркурия', 87969, 1000, 'сут', 'время обращения Меркурия вокруг Солнца', 'kb', 'world:astronomy/440 — NASA, Planetary Fact Sheet, Mercury'),
  ('obj:venus', 'mass', 'масса Венеры', 48673, 10000, '10^24 кг', 'масса второй планеты от Солнца', 'kb', 'world:astronomy/440 — NASA, Planetary Fact Sheet, Venus'),
  ('obj:mars', 'mean_radius', 'средний радиус Марса', 33895, 10, 'км', 'средний радиус Марса', 'kb', 'world:astronomy/440 — NASA, Planetary Fact Sheet, Mars'),
  ('obj:jupiter', 'mean_radius', 'средний радиус Юпитера', 69911, 1, 'км', 'средний радиус крупнейшей планеты Солнечной системы', 'kb', 'world:astronomy/440 — NASA, Planetary Fact Sheet, Jupiter'),
  ('obj:neptune', 'orbital_period', 'сидерический период обращения Нептуна', 60190, 1, 'сут', 'время обращения Нептуна вокруг Солнца', 'kb', 'world:astronomy/440 — NASA, Planetary Fact Sheet, Neptune');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.astronomy', 55, 2026, '2026 год', 'В 2026 году аппарат «Психея» прошёл у Марса, чтобы за счёт его притяжения выйти на курс к астероиду Психея.', 'obj:spacecraft', 'world:astronomy/440 — NASA, обзор миссии Psyche, 2026'),
  ('dom:science.astronomy', 56, 2026, '2026 год', 'В 2026 году обсерватория имени Веры Рубин начала регулярный обзор южного неба.', 'obj:observatory', 'world:astronomy/440 — NSF–DOE Vera C. Rubin Observatory, обзор проекта, 2026'),
  ('dom:science.astronomy', 57, 2026, '2026 год', 'В 2026 году космический телескоп SPHEREx продолжил обзор всего неба.', 'obj:space_telescope', 'world:astronomy/440 — NASA, SPHEREx mission, 2026'),
  ('dom:science.astronomy', 58, 2026, '2026 год', 'В 2026 году аппарат Europa Clipper продолжил перелёт к Юпитеру.', 'obj:spacecraft', 'world:astronomy/440 — NASA, Europa Clipper mission, 2026'),
  ('dom:science.astronomy', 59, 2026, '2026 год', 'В 2026 году аппарат «БепиКоломбо» продолжил исследование Меркурия.', 'obj:spacecraft', 'world:astronomy/440 — ESA и JAXA, BepiColombo mission, 2026'),
  ('dom:science.astronomy', 60, 2026, '2026 год', 'В 2026 году космический телескоп «Джеймс Уэбб» продолжил наблюдения далёких галактик.', 'obj:space_telescope', 'world:astronomy/440 — NASA, James Webb Space Telescope, 2026');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:moon', 'world:astronomy/440'),
  ('dom:science.astronomy', 'obj:earth', 'world:astronomy/440'),
  ('dom:science.astronomy', 'obj:sun', 'world:astronomy/440'),
  ('dom:science.astronomy', 'obj:mercury', 'world:astronomy/440'),
  ('dom:science.astronomy', 'obj:venus', 'world:astronomy/440'),
  ('dom:science.astronomy', 'obj:mars', 'world:astronomy/440'),
  ('dom:science.astronomy', 'obj:jupiter', 'world:astronomy/440'),
  ('dom:science.astronomy', 'obj:neptune', 'world:astronomy/440'),
  ('dom:science.astronomy', 'obj:launch_vehicle', 'world:astronomy/440'),
  ('dom:science.astronomy', 'obj:spacecraft', 'world:astronomy/440'),
  ('dom:science.astronomy', 'obj:space_telescope', 'world:astronomy/440'),
  ('dom:science.astronomy', 'obj:observatory', 'world:astronomy/440'),
  ('dom:science.astronomy', 'obj:comet', 'world:astronomy/440');
