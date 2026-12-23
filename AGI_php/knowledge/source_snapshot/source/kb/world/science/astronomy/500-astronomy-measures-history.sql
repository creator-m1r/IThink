-- Астрономия: дополнительные справочные числа и планируемые вехи космических исследований. Метка world:astronomy/500.
-- Источники: NASA Planetary Fact Sheet; NASA mission pages; ESA mission pages.

DELETE FROM rita_measure WHERE source = 'world:astronomy/500';
DELETE FROM rita_history WHERE source LIKE 'world:astronomy/500%';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/500';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:moon', 'diameter', 'диаметр Луны', 34748, 1, 'км', 'средний диаметр Луны', 'kb', 'world:astronomy/500 — NASA, Planetary Fact Sheet, Moon'),
  ('obj:moon', 'surface_area', 'площадь поверхности Луны', 37900000, 1, 'км²', 'площадь всей поверхности естественного спутника Земли', 'kb', 'world:astronomy/500 — NASA, Moon Fact Sheet'),
  ('obj:earth', 'equatorial_circumference', 'экваториальная окружность Земли', 40075, 1, 'км', 'длина окружности Земли по экватору', 'kb', 'world:astronomy/500 — NASA, Planetary Fact Sheet, Earth'),
  ('obj:mars', 'mean_distance_from_sun', 'среднее расстояние от Марса до Солнца', 227900000, 1, 'км', 'среднее расстояние между центрами Марса и Солнца', 'kb', 'world:astronomy/500 — NASA, Planetary Fact Sheet, Mars'),
  ('obj:mars', 'orbital_period', 'сидерический период обращения Марса', 68698, 100, 'сут', 'время обращения Марса вокруг Солнца относительно далёких звёзд', 'kb', 'world:astronomy/500 — NASA, Planetary Fact Sheet, Mars'),
  ('obj:venus', 'mean_radius', 'средний радиус Венеры', 60518, 10, 'км', 'средний радиус второй планеты от Солнца', 'kb', 'world:astronomy/500 — NASA, Planetary Fact Sheet, Venus'),
  ('obj:mercury', 'mean_radius', 'средний радиус Меркурия', 24397, 10, 'км', 'средний радиус ближайшей к Солнцу планеты', 'kb', 'world:astronomy/500 — NASA, Planetary Fact Sheet, Mercury'),
  ('obj:jupiter', 'mass', 'масса Юпитера', 189813, 100, '10^24 кг', 'масса крупнейшей планеты Солнечной системы', 'kb', 'world:astronomy/500 — NASA, Planetary Fact Sheet, Jupiter'),
  ('obj:neptune', 'mean_radius', 'средний радиус Нептуна', 24622, 1, 'км', 'средний радиус восьмой планеты от Солнца', 'kb', 'world:astronomy/500 — NASA, Planetary Fact Sheet, Neptune'),
  ('obj:sun', 'age', 'возраст Солнца', 457, 1, '10^7 лет', 'оценка возраста Солнца по моделям звёздной эволюции', 'kb', 'world:astronomy/500 — NASA, Sun Fact Sheet'),
  ('obj:halley_comet', 'orbital_period', 'период обращения кометы Галлея', 753, 10, 'лет', 'средний период возвращения короткопериодической кометы к Солнцу', 'kb', 'world:astronomy/500 — Большая российская энциклопедия, статья «Комета Галлея»'),
  ('obj:space_telescope', 'primary_mirror_diameter', 'диаметр главного зеркала космического телескопа «Джеймс Уэбб»', 65, 10, 'м', 'размер составного главного зеркала телескопа', 'kb', 'world:astronomy/500 — NASA, James Webb Space Telescope mission page');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.astronomy', 61, 2027, '2027 год', 'В 2027 году NASA планирует запуск космического телескопа Nancy Grace Roman для изучения тёмной энергии и экзопланет.', 'obj:space_telescope', 'world:astronomy/500 — NASA, Roman Space Telescope mission page'),
  ('dom:science.astronomy', 62, 2027, '2027 год', 'В 2027 году NASA планирует запуск космического аппарата NEO Surveyor для поиска опасных для Земли околоземных объектов.', 'obj:spacecraft', 'world:astronomy/500 — NASA, NEO Surveyor mission page'),
  ('dom:science.astronomy', 63, 2027, '2027 год', 'В 2027 году NASA планирует миссию Artemis III с высадкой людей на поверхность Луны.', 'obj:moon', 'world:astronomy/500 — NASA, Artemis III mission page'),
  ('dom:science.astronomy', 64, 2030, '2030 год', 'В 2030 году аппарат Europa Clipper должен прибыть к Юпитеру и начать исследование Европы.', 'obj:spacecraft', 'world:astronomy/500 — NASA, Europa Clipper mission page'),
  ('dom:science.astronomy', 65, 2031, '2031 год', 'В 2031 году аппарат JUICE должен прибыть к Юпитеру для исследования планеты и её ледяных спутников.', 'obj:spacecraft', 'world:astronomy/500 — ESA, JUICE mission page'),
  ('dom:science.astronomy', 66, 2034, '2034 год', 'В 2034 году аппарат Dragonfly должен начать работу на поверхности спутника Сатурна Титана.', 'obj:spacecraft', 'world:astronomy/500 — NASA, Dragonfly mission page');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:moon', 'world:astronomy/500'),
  ('dom:science.astronomy', 'obj:earth', 'world:astronomy/500'),
  ('dom:science.astronomy', 'obj:mars', 'world:astronomy/500'),
  ('dom:science.astronomy', 'obj:venus', 'world:astronomy/500'),
  ('dom:science.astronomy', 'obj:mercury', 'world:astronomy/500'),
  ('dom:science.astronomy', 'obj:jupiter', 'world:astronomy/500'),
  ('dom:science.astronomy', 'obj:neptune', 'world:astronomy/500'),
  ('dom:science.astronomy', 'obj:sun', 'world:astronomy/500'),
  ('dom:science.astronomy', 'obj:halley_comet', 'world:astronomy/500'),
  ('dom:science.astronomy', 'obj:space_telescope', 'world:astronomy/500'),
  ('dom:science.astronomy', 'obj:spacecraft', 'world:astronomy/500');
