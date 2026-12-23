-- Астрономия: дополнительные виды, части, приборы, методы и явления. Метка world:astronomy/580.
-- Источники: NASA Solar System Exploration; Encyclopaedia Britannica, статьи о кометах и спектроскопии.

DELETE FROM rita_concept WHERE source = 'world:astronomy/580';
DELETE FROM rita_relation WHERE source = 'world:astronomy/580';
DELETE FROM rita_essence WHERE source = 'world:astronomy/580';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/580';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:comet_nucleus', 'object', 'ядро', 'кометный', '', 'n', 'kb', 'world:astronomy/580', 'kb', NULL),
  ('obj:comet_tail', 'object', 'хвост', 'кометный', '', 'm', 'kb', 'world:astronomy/580', 'kb', NULL),
  ('obj:bolometer', 'object', 'болометр', '', '', 'm', 'kb', 'world:astronomy/580', 'kb', NULL),
  ('obj:radio_interferometry', 'object', 'метод', 'радиоинтерферометрический', '', 'm', 'kb', 'world:astronomy/580', 'kb', NULL),
  ('obj:stellar_spectroscopy', 'object', 'спектроскопия', 'звёздный', '', 'f', 'kb', 'world:astronomy/580', 'kb', NULL),
  ('obj:proper_motion', 'object', 'движение', 'собственный', '', 'n', 'kb', 'world:astronomy/580', 'kb', NULL),
  ('obj:redshift', 'object', 'смещение', 'красный', '', 'n', 'kb', 'world:astronomy/580', 'kb', NULL),
  ('obj:blueshift', 'object', 'смещение', 'синий', '', 'n', 'kb', 'world:astronomy/580', 'kb', NULL),
  ('obj:zodiacal_light', 'object', 'свет', 'зодиакальный', '', 'm', 'kb', 'world:astronomy/580', 'kb', NULL),
  ('obj:photographic_plate', 'object', 'пластинка', 'фотографический', '', 'f', 'kb', 'world:astronomy/580', 'kb', NULL),
  ('obj:star_tracker', 'object', 'датчик', 'звёздный', '', 'm', 'kb', 'world:astronomy/580', 'kb', NULL),
  ('obj:celestial_coordinate', 'object', 'координата', 'небесный', '', 'f', 'kb', 'world:astronomy/580', 'kb', NULL),
  ('obj:apparent_magnitude', 'object', 'величина', 'видимый', '', 'f', 'kb', 'world:astronomy/580', 'kb', NULL),
  ('obj:solar_corona', 'object', 'корона', 'солнечный', '', 'f', 'kb', 'world:astronomy/580', 'kb', NULL),
  ('obj:coronal_mass_ejection', 'object', 'выброс', 'корональный массовый', '', 'm', 'kb', 'world:astronomy/580', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:comet_nucleus', 'is_a', 'obj:celestial_body', NULL, 1, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:comet_nucleus', 'part_of', 'obj:comet', NULL, 2, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:comet_tail', 'is_a', 'obj:space', NULL, 1, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:comet_tail', 'part_of', 'obj:comet', NULL, 2, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:bolometer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:bolometer', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:radio_interferometry', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:radio_interferometry', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:stellar_spectroscopy', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:stellar_spectroscopy', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:proper_motion', 'is_a', 'obj:motion', NULL, 1, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:proper_motion', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:redshift', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:redshift', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:blueshift', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:blueshift', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:zodiacal_light', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:zodiacal_light', 'part_of', 'obj:sky', NULL, 2, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:photographic_plate', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:photographic_plate', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:star_tracker', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:star_tracker', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:celestial_coordinate', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:celestial_coordinate', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:apparent_magnitude', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:apparent_magnitude', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:solar_corona', 'is_a', 'obj:space', NULL, 1, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:solar_corona', 'part_of', 'obj:sun', NULL, 2, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:coronal_mass_ejection', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:astronomy/580', 'kb'),
  ('obj:coronal_mass_ejection', 'part_of', 'obj:sun', NULL, 2, 'kb', 'world:astronomy/580', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:comet_nucleus', 1, 'essential', 'is_a', 'obj:celestial_body', 'кометное ядро — твёрдое тело изо льда, пыли и каменных частиц в центре кометы', 'world:astronomy/580'),
  ('obj:comet_nucleus', 2, 'fact', 'fact', '', 'При приближении кометы к Солнцу лёд на кометном ядре испаряется.', 'world:astronomy/580'),
  ('obj:comet_tail', 1, 'essential', 'is_a', 'obj:space', 'кометный хвост — вытянутая оболочка из газа и пыли, образующаяся у кометы под действием Солнца', 'world:astronomy/580'),
  ('obj:comet_tail', 2, 'fact', 'fact', '', 'Кометный хвост направлен от Солнца под действием солнечного ветра и излучения.', 'world:astronomy/580'),
  ('obj:bolometer', 1, 'essential', 'is_a', 'obj:device', 'болометр — прибор для измерения энергии поглощённого излучения по нагреву поглотителя', 'world:astronomy/580'),
  ('obj:radio_interferometry', 1, 'essential', 'is_a', 'obj:method', 'радиоинтерферометрический метод — метод наблюдения, объединяющий сигналы нескольких радиотелескопов', 'world:astronomy/580'),
  ('obj:stellar_spectroscopy', 1, 'essential', 'is_a', 'obj:method', 'звёздная спектроскопия — метод изучения звезды по спектру её излучения', 'world:astronomy/580'),
  ('obj:proper_motion', 1, 'essential', 'is_a', 'obj:motion', 'собственное движение — видимое перемещение небесного тела относительно далёких объектов неба', 'world:astronomy/580'),
  ('obj:redshift', 1, 'essential', 'is_a', 'obj:phenomenon', 'красное смещение — смещение спектральных линий источника к большим длинам волн', 'world:astronomy/580'),
  ('obj:blueshift', 1, 'essential', 'is_a', 'obj:phenomenon', 'синее смещение — смещение спектральных линий источника к меньшим длинам волн', 'world:astronomy/580'),
  ('obj:zodiacal_light', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'зодиакальный свет — слабое свечение ночного неба, рассеянное межпланетной пылью', 'world:astronomy/580'),
  ('obj:photographic_plate', 1, 'essential', 'is_a', 'obj:device', 'фотографическая пластинка — светочувствительная пластинка для записи изображения небесных объектов', 'world:astronomy/580'),
  ('obj:star_tracker', 1, 'essential', 'is_a', 'obj:device', 'звёздный датчик — прибор, определяющий ориентацию космического аппарата по изображениям звёзд', 'world:astronomy/580'),
  ('obj:celestial_coordinate', 1, 'essential', 'is_a', 'obj:physical_quantity', 'небесная координата — величина, задающая положение объекта на небесной сфере', 'world:astronomy/580'),
  ('obj:apparent_magnitude', 1, 'essential', 'is_a', 'obj:physical_quantity', 'видимая величина — числовая мера видимой яркости небесного объекта для наблюдателя', 'world:astronomy/580'),
  ('obj:solar_corona', 1, 'essential', 'is_a', 'obj:space', 'солнечная корона — самая внешняя разреженная часть атмосферы Солнца', 'world:astronomy/580'),
  ('obj:solar_corona', 2, 'fact', 'fact', '', 'Солнечная корона во время полного затмения видна как светлая оболочка вокруг диска Солнца.', 'world:astronomy/580'),
  ('obj:coronal_mass_ejection', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'корональный массовый выброс — выброс большого облака плазмы из короны Солнца в космос', 'world:astronomy/580'),
  ('obj:coronal_mass_ejection', 2, 'fact', 'fact', '', 'Корональный выброс массы может вызвать магнитные возмущения у Земли.', 'world:astronomy/580');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:comet_nucleus', 'world:astronomy/580'),
  ('dom:science.astronomy', 'obj:comet_tail', 'world:astronomy/580'),
  ('dom:science.astronomy', 'obj:bolometer', 'world:astronomy/580'),
  ('dom:science.astronomy', 'obj:radio_interferometry', 'world:astronomy/580'),
  ('dom:science.astronomy', 'obj:stellar_spectroscopy', 'world:astronomy/580'),
  ('dom:science.astronomy', 'obj:proper_motion', 'world:astronomy/580'),
  ('dom:science.astronomy', 'obj:redshift', 'world:astronomy/580'),
  ('dom:science.astronomy', 'obj:blueshift', 'world:astronomy/580'),
  ('dom:science.astronomy', 'obj:zodiacal_light', 'world:astronomy/580'),
  ('dom:science.astronomy', 'obj:photographic_plate', 'world:astronomy/580'),
  ('dom:science.astronomy', 'obj:star_tracker', 'world:astronomy/580'),
  ('dom:science.astronomy', 'obj:celestial_coordinate', 'world:astronomy/580'),
  ('dom:science.astronomy', 'obj:apparent_magnitude', 'world:astronomy/580'),
  ('dom:science.astronomy', 'obj:solar_corona', 'world:astronomy/580'),
  ('dom:science.astronomy', 'obj:coronal_mass_ejection', 'world:astronomy/580');
