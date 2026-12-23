-- Астрономия: значения наблюдательных понятий, приборов и небесных явлений. Метка world:astronomy/590.
-- Источники: Encyclopaedia Britannica; NASA Solar System Exploration; NASA Science.

DELETE FROM rita_relation WHERE source = 'world:astronomy/590';
DELETE FROM rita_essence WHERE source = 'world:astronomy/590';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/590';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:comet_nucleus', 'made_of', 'obj:ice', NULL, 2, 'kb', 'world:astronomy/590', 'kb'),
  ('obj:comet_tail', 'made_of', 'obj:cosmic_dust', NULL, 3, 'kb', 'world:astronomy/590', 'kb'),
  ('obj:bolometer', 'has_part', 'obj:sensor', 1, 2, 'kb', 'world:astronomy/590', 'kb'),
  ('obj:radio_interferometry', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/590', 'kb'),
  ('obj:stellar_spectroscopy', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/590', 'kb'),
  ('obj:redshift', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/590', 'kb'),
  ('obj:blueshift', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/590', 'kb'),
  ('obj:zodiacal_light', 'part_of', 'obj:sky', NULL, 2, 'kb', 'world:astronomy/590', 'kb'),
  ('obj:photographic_plate', 'made_of', 'obj:glass', NULL, 2, 'kb', 'world:astronomy/590', 'kb'),
  ('obj:star_tracker', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/590', 'kb'),
  ('obj:celestial_coordinate', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/590', 'kb'),
  ('obj:solar_corona', 'part_of', 'obj:sun', NULL, 2, 'kb', 'world:astronomy/590', 'kb'),
  ('obj:coronal_mass_ejection', 'part_of', 'obj:sun', NULL, 2, 'kb', 'world:astronomy/590', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:comet_nucleus', 3, 'fact', 'fact', '', 'Кометное ядро состоит изо льда, пыли и каменных частиц.', 'world:astronomy/590'),
  ('obj:comet_tail', 3, 'fact', 'fact', '', 'Кометный хвост возникает, когда солнечный ветер и излучение воздействуют на вещество кометы.', 'world:astronomy/590'),
  ('obj:bolometer', 2, 'fact', 'fact', '', 'Болометр измеряет энергию поглощённого излучения по нагреву поглотителя.', 'world:astronomy/590'),
  ('obj:radio_interferometry', 2, 'fact', 'fact', '', 'Радиоинтерферометрия объединяет сигналы нескольких радиотелескопов.', 'world:astronomy/590'),
  ('obj:stellar_spectroscopy', 2, 'fact', 'fact', '', 'Звёздная спектроскопия позволяет определять химический состав звезды по линиям её спектра.', 'world:astronomy/590'),
  ('obj:proper_motion', 2, 'fact', 'fact', '', 'Собственное движение показывает перемещение небесного тела по небесной сфере относительно далёких объектов.', 'world:astronomy/590'),
  ('obj:redshift', 2, 'fact', 'fact', '', 'Красное смещение означает сдвиг спектральных линий к большим длинам волн.', 'world:astronomy/590'),
  ('obj:blueshift', 2, 'fact', 'fact', '', 'Синее смещение означает сдвиг спектральных линий к меньшим длинам волн.', 'world:astronomy/590'),
  ('obj:zodiacal_light', 2, 'fact', 'fact', '', 'Зодиакальный свет возникает при рассеянии солнечного света межпланетной пылью.', 'world:astronomy/590'),
  ('obj:photographic_plate', 2, 'fact', 'fact', '', 'Фотографическая пластинка сохраняет изображение после воздействия света на светочувствительный слой.', 'world:astronomy/590'),
  ('obj:star_tracker', 2, 'fact', 'fact', '', 'Звёздный датчик определяет ориентацию космического аппарата по наблюдаемым звёздам.', 'world:astronomy/590'),
  ('obj:celestial_coordinate', 2, 'fact', 'fact', '', 'Небесная координата задаёт положение объекта на небесной сфере.', 'world:astronomy/590'),
  ('obj:apparent_magnitude', 2, 'fact', 'fact', '', 'Видимая величина описывает яркость небесного объекта для наблюдателя на Земле.', 'world:astronomy/590'),
  ('obj:solar_corona', 3, 'fact', 'fact', '', 'Солнечная корона является самой внешней разреженной частью атмосферы Солнца.', 'world:astronomy/590'),
  ('obj:coronal_mass_ejection', 3, 'fact', 'fact', '', 'Корональный массовый выброс выбрасывает из короны Солнца плазму и магнитное поле.', 'world:astronomy/590');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:comet_nucleus', 'world:astronomy/590'),
  ('dom:science.astronomy', 'obj:comet_tail', 'world:astronomy/590'),
  ('dom:science.astronomy', 'obj:bolometer', 'world:astronomy/590'),
  ('dom:science.astronomy', 'obj:radio_interferometry', 'world:astronomy/590'),
  ('dom:science.astronomy', 'obj:stellar_spectroscopy', 'world:astronomy/590'),
  ('dom:science.astronomy', 'obj:proper_motion', 'world:astronomy/590'),
  ('dom:science.astronomy', 'obj:redshift', 'world:astronomy/590'),
  ('dom:science.astronomy', 'obj:blueshift', 'world:astronomy/590'),
  ('dom:science.astronomy', 'obj:zodiacal_light', 'world:astronomy/590'),
  ('dom:science.astronomy', 'obj:photographic_plate', 'world:astronomy/590'),
  ('dom:science.astronomy', 'obj:star_tracker', 'world:astronomy/590'),
  ('dom:science.astronomy', 'obj:celestial_coordinate', 'world:astronomy/590'),
  ('dom:science.astronomy', 'obj:apparent_magnitude', 'world:astronomy/590'),
  ('dom:science.astronomy', 'obj:solar_corona', 'world:astronomy/590'),
  ('dom:science.astronomy', 'obj:coronal_mass_ejection', 'world:astronomy/590');
