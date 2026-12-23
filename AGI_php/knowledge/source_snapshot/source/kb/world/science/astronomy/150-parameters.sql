-- Астрономия: числовые параметры планет и малых тел — расстояние от Солнца в астрономических единицах, периоды
-- обращения, число известных спутников с годом, средние радиусы и плотности, температуры поверхности и облачного
-- слоя, давление у поверхности Венеры, параметры Плутона и Цереры. Значения — точной дробью с единицей, условием и
-- источником. Метка строк — world:astronomy/150. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Понятия дорожки уже созданы в файлах 10 и 110; этот файл добавляет только параметры rita_measure и не повторяет
-- числа из файлов 50 и 100 (там уже есть радиусы Земли, Солнца, Луны, Меркурия, Марса и Юпитера, периоды обращения
-- Земли, Юпитера и Нептуна, температура поверхности Венеры).
-- Сведения: NASA, Planetary Fact Sheet (Mercury, Venus, Earth, Mars, Jupiter, Saturn, Uranus, Neptune, Pluto, Ceres);
-- NASA, Planetary Satellite Discovery Circumstances; Большая российская энциклопедия, статьи «Меркурий», «Венера»,
-- «Марс», «Юпитер», «Сатурн», «Уран», «Нептун», «Плутон», «Церера»; учебник астрономии для средней школы.

DELETE FROM rita_measure WHERE source = 'world:astronomy/150';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:planet_mercury', 'distance_from_sun_au', 'среднее расстояние от Меркурия до Солнца', 387, 1000, 'а. е.', 'среднее расстояние по большой полуоси орбиты', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Mercury; Большая российская энциклопедия, статья «Меркурий»'),
  ('obj:venus', 'distance_from_sun_au', 'среднее расстояние от Венеры до Солнца', 723, 1000, 'а. е.', 'среднее расстояние по большой полуоси орбиты', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Venus; Большая российская энциклопедия, статья «Венера»'),
  ('obj:earth', 'distance_from_sun_au', 'среднее расстояние от Земли до Солнца', 1, 1, 'а. е.', 'одна астрономическая единица по определению', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Earth; Большая российская энциклопедия, статья «Земля»'),
  ('obj:mars', 'distance_from_sun_au', 'среднее расстояние от Марса до Солнца', 1524, 1000, 'а. е.', 'среднее расстояние по большой полуоси орбиты', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Mars; Большая российская энциклопедия, статья «Марс»'),
  ('obj:jupiter', 'distance_from_sun_au', 'среднее расстояние от Юпитера до Солнца', 5203, 1000, 'а. е.', 'среднее расстояние по большой полуоси орбиты', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Jupiter; Большая российская энциклопедия, статья «Юпитер»'),
  ('obj:saturn', 'distance_from_sun_au', 'среднее расстояние от Сатурна до Солнца', 9537, 1000, 'а. е.', 'среднее расстояние по большой полуоси орбиты', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Saturn; Большая российская энциклопедия, статья «Сатурн»'),
  ('obj:uranus', 'distance_from_sun_au', 'среднее расстояние от Урана до Солнца', 1919, 100, 'а. е.', 'среднее расстояние по большой полуоси орбиты', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Uranus; Большая российская энциклопедия, статья «Уран»'),
  ('obj:neptune', 'distance_from_sun_au', 'среднее расстояние от Нептуна до Солнца', 3007, 100, 'а. е.', 'среднее расстояние по большой полуоси орбиты', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Neptune; Большая российская энциклопедия, статья «Нептун»'),
  ('obj:pluto', 'distance_from_sun_au', 'среднее расстояние от Плутона до Солнца', 3948, 100, 'а. е.', 'среднее расстояние по большой полуоси орбиты', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Pluto; Большая российская энциклопедия, статья «Плутон»'),
  ('obj:ceres', 'distance_from_sun_au', 'среднее расстояние от Цереры до Солнца', 277, 100, 'а. е.', 'среднее расстояние по большой полуоси орбиты', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Ceres; Большая российская энциклопедия, статья «Церера»'),

  ('obj:planet_mercury', 'orbital_period', 'период обращения Меркурия вокруг Солнца', 87969, 1000, 'сут', 'сидерический период относительно звёзд', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Mercury; Большая российская энциклопедия, статья «Меркурий»'),
  ('obj:venus', 'orbital_period', 'период обращения Венеры вокруг Солнца', 224701, 1000, 'сут', 'сидерический период относительно звёзд', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Venus; Большая российская энциклопедия, статья «Венера»'),
  ('obj:mars', 'orbital_period', 'период обращения Марса вокруг Солнца', 686980, 1000, 'сут', 'сидерический период относительно звёзд', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Mars; Большая российская энциклопедия, статья «Марс»'),
  ('obj:saturn', 'orbital_period', 'период обращения Сатурна вокруг Солнца', 29457, 1000, 'лет', 'сидерический период относительно звёзд', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Saturn; Большая российская энциклопедия, статья «Сатурн»'),
  ('obj:uranus', 'orbital_period', 'период обращения Урана вокруг Солнца', 84011, 1000, 'лет', 'сидерический период относительно звёзд', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Uranus; Большая российская энциклопедия, статья «Уран»'),
  ('obj:pluto', 'orbital_period', 'период обращения Плутона вокруг Солнца', 24794, 100, 'лет', 'сидерический период относительно звёзд', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Pluto; Большая российская энциклопедия, статья «Плутон»'),
  ('obj:ceres', 'orbital_period', 'период обращения Цереры вокруг Солнца', 46, 10, 'лет', 'сидерический период относительно звёзд', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Ceres; Большая российская энциклопедия, статья «Церера»'),

  ('obj:planet_mercury', 'known_satellites', 'число известных спутников Меркурия', 0, 1, 'шт.', 'по состоянию на 2023 год; у Меркурия спутников нет', 'kb', 'world:astronomy/150 — NASA, Planetary Satellite Discovery Circumstances; Международный астрономический союз'),
  ('obj:venus', 'known_satellites', 'число известных спутников Венеры', 0, 1, 'шт.', 'по состоянию на 2023 год; у Венеры спутников нет', 'kb', 'world:astronomy/150 — NASA, Planetary Satellite Discovery Circumstances; Международный астрономический союз'),
  ('obj:earth', 'known_satellites', 'число известных спутников Земли', 1, 1, 'шт.', 'по состоянию на 2023 год; единственный спутник — Луна', 'kb', 'world:astronomy/150 — NASA, Planetary Satellite Discovery Circumstances; Международный астрономический союз'),
  ('obj:mars', 'known_satellites', 'число известных спутников Марса', 2, 1, 'шт.', 'по состоянию на 2023 год; спутники Фобос и Деймос', 'kb', 'world:astronomy/150 — NASA, Planetary Satellite Discovery Circumstances; Международный астрономический союз'),
  ('obj:jupiter', 'known_satellites', 'число известных спутников Юпитера', 95, 1, 'шт.', 'по состоянию на 2023 год; число подтверждённых спутников', 'kb', 'world:astronomy/150 — NASA, Planetary Satellite Discovery Circumstances; Международный астрономический союз'),
  ('obj:saturn', 'known_satellites', 'число известных спутников Сатурна', 146, 1, 'шт.', 'по состоянию на 2023 год; число подтверждённых спутников', 'kb', 'world:astronomy/150 — NASA, Planetary Satellite Discovery Circumstances; Международный астрономический союз'),
  ('obj:uranus', 'known_satellites', 'число известных спутников Урана', 28, 1, 'шт.', 'по состоянию на 2024 год; число подтверждённых спутников', 'kb', 'world:astronomy/150 — NASA, Planetary Satellite Discovery Circumstances; Международный астрономический союз'),
  ('obj:neptune', 'known_satellites', 'число известных спутников Нептуна', 16, 1, 'шт.', 'по состоянию на 2024 год; число подтверждённых спутников', 'kb', 'world:astronomy/150 — NASA, Planetary Satellite Discovery Circumstances; Международный астрономический союз'),
  ('obj:pluto', 'known_satellites', 'число известных спутников Плутона', 5, 1, 'шт.', 'по состоянию на 2023 год; спутники Харон, Никта, Гидра, Кербер и Стикс', 'kb', 'world:astronomy/150 — NASA, Planetary Satellite Discovery Circumstances; Международный астрономический союз'),

  ('obj:venus', 'mean_radius', 'средний радиус Венеры', 60518, 10, 'км', 'среднее значение для всей поверхности', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Venus; Большая российская энциклопедия, статья «Венера»'),
  ('obj:uranus', 'equatorial_radius', 'экваториальный радиус Урана', 25559, 1, 'км', 'радиус на уровне видимой облачной поверхности', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Uranus; Большая российская энциклопедия, статья «Уран»'),
  ('obj:neptune', 'equatorial_radius', 'экваториальный радиус Нептуна', 24764, 1, 'км', 'радиус на уровне видимой облачной поверхности', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Neptune; Большая российская энциклопедия, статья «Нептун»'),
  ('obj:pluto', 'mean_radius', 'средний радиус Плутона', 11883, 10, 'км', 'среднее значение для всей поверхности', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Pluto; Большая российская энциклопедия, статья «Плутон»'),
  ('obj:ceres', 'mean_radius', 'средний радиус Цереры', 4697, 10, 'км', 'среднее значение для всей поверхности', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Ceres; Большая российская энциклопедия, статья «Церера»'),

  ('obj:venus', 'mean_density', 'средняя плотность Венеры', 5243, 1, 'кг/м³', 'средняя плотность всего объёма планеты', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Venus; Большая российская энциклопедия, статья «Венера»'),
  ('obj:mars', 'mean_density', 'средняя плотность Марса', 3933, 1, 'кг/м³', 'средняя плотность всего объёма планеты', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Mars; Большая российская энциклопедия, статья «Марс»'),
  ('obj:jupiter', 'mean_density', 'средняя плотность Юпитера', 1326, 1, 'кг/м³', 'средняя плотность всего объёма планеты', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Jupiter; Большая российская энциклопедия, статья «Юпитер»'),
  ('obj:saturn', 'mean_density', 'средняя плотность Сатурна', 687, 1, 'кг/м³', 'средняя плотность всего объёма планеты', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Saturn; Большая российская энциклопедия, статья «Сатурн»'),
  ('obj:uranus', 'mean_density', 'средняя плотность Урана', 1271, 1, 'кг/м³', 'средняя плотность всего объёма планеты', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Uranus; Большая российская энциклопедия, статья «Уран»'),
  ('obj:neptune', 'mean_density', 'средняя плотность Нептуна', 1638, 1, 'кг/м³', 'средняя плотность всего объёма планеты', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Neptune; Большая российская энциклопедия, статья «Нептун»'),
  ('obj:pluto', 'mean_density', 'средняя плотность Плутона', 1854, 1, 'кг/м³', 'средняя плотность всего объёма тела', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Pluto; Большая российская энциклопедия, статья «Плутон»'),
  ('obj:ceres', 'mean_density', 'средняя плотность Цереры', 2162, 1, 'кг/м³', 'средняя плотность всего объёма тела', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Ceres; Большая российская энциклопедия, статья «Церера»'),

  ('obj:planet_mercury', 'surface_temperature', 'средняя температура поверхности Меркурия', 440, 1, 'К', 'средняя по поверхности при сильно различающихся дневной и ночной температурах', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Mercury; Большая российская энциклопедия, статья «Меркурий»'),
  ('obj:mars', 'surface_temperature', 'средняя температура поверхности Марса', 210, 1, 'К', 'средняя по поверхности', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Mars; Большая российская энциклопедия, статья «Марс»'),
  ('obj:jupiter', 'cloud_top_temperature', 'температура облачного слоя Юпитера', 165, 1, 'К', 'на уровне видимой облачной поверхности', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Jupiter; Большая российская энциклопедия, статья «Юпитер»'),
  ('obj:saturn', 'cloud_top_temperature', 'температура облачного слоя Сатурна', 134, 1, 'К', 'на уровне видимой облачной поверхности', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Saturn; Большая российская энциклопедия, статья «Сатурн»'),
  ('obj:uranus', 'cloud_top_temperature', 'температура облачного слоя Урана', 76, 1, 'К', 'на уровне видимой облачной поверхности', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Uranus; Большая российская энциклопедия, статья «Уран»'),
  ('obj:neptune', 'cloud_top_temperature', 'температура облачного слоя Нептуна', 72, 1, 'К', 'на уровне видимой облачной поверхности', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Neptune; Большая российская энциклопедия, статья «Нептун»'),
  ('obj:pluto', 'surface_temperature', 'средняя температура поверхности Плутона', 44, 1, 'К', 'средняя по поверхности', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Pluto; Большая российская энциклопедия, статья «Плутон»'),

  ('obj:venus', 'surface_pressure', 'давление у поверхности Венеры', 92, 1, 'бар', 'примерно в девяносто раз больше давления у поверхности Земли', 'kb', 'world:astronomy/150 — NASA, Planetary Fact Sheet, Venus; Большая российская энциклопедия, статья «Венера»');
