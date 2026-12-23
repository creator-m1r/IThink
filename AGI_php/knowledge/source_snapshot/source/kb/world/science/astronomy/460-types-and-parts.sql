-- Астрономия: виды, части, приборы, методы и явления. Метка world:astronomy/460.
-- Сведения: БРЭ, статьи «Скопления галактик», «Интерферометр», «Солнечная вспышка»,
-- «Солнечные пятна», «Планетные кольца»; NASA Science, материалы об астрономических наблюдениях.

DELETE FROM rita_concept WHERE source = 'world:astronomy/460';
DELETE FROM rita_relation WHERE source = 'world:astronomy/460';
DELETE FROM rita_essence WHERE source = 'world:astronomy/460';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/460';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:galaxy_cluster', 'object', 'скопление', 'галактический', '', 'n', 'kb', 'world:astronomy/460', 'kb', NULL),
  ('obj:interferometer', 'object', 'интерферометр', '', '', 'm', 'kb', 'world:astronomy/460', 'kb', NULL),
  ('obj:coronagraph', 'object', 'коронограф', '', '', 'm', 'kb', 'world:astronomy/460', 'kb', NULL),
  ('obj:photometer', 'object', 'фотометр', '', '', 'm', 'kb', 'world:astronomy/460', 'kb', NULL),
  ('obj:celestial_sphere', 'object', 'сфера', 'небесный', '', 'f', 'kb', 'world:astronomy/460', 'kb', NULL),
  ('obj:equatorial_mount', 'object', 'монтировка', 'экваториальный', '', 'f', 'kb', 'world:astronomy/460', 'kb', NULL),
  ('obj:star_chart', 'object', 'карта', 'звёздный', '', 'f', 'kb', 'world:astronomy/460', 'kb', NULL),
  ('obj:solar_prominence', 'object', 'протуберанец', 'солнечный', '', 'm', 'kb', 'world:astronomy/460', 'kb', NULL),
  ('obj:sunspot', 'object', 'пятно', 'солнечный', '', 'n', 'kb', 'world:astronomy/460', 'kb', NULL),
  ('obj:solar_flare', 'object', 'вспышка', 'солнечный', '', 'f', 'kb', 'world:astronomy/460', 'kb', NULL),
  ('obj:planetary_ring', 'object', 'кольцо', 'планетный', '', 'n', 'kb', 'world:astronomy/460', 'kb', NULL),
  ('obj:transit_method', 'object', 'метод', 'транзитный', '', 'm', 'kb', 'world:astronomy/460', 'kb', NULL),
  ('obj:radial_velocity_method', 'object', 'метод', 'лучевой', 'скорость:gen_sg', 'm', 'kb', 'world:astronomy/460', 'kb', NULL),
  ('obj:adaptive_optics', 'object', 'оптика', 'адаптивный', '', 'f', 'kb', 'world:astronomy/460', 'kb', NULL),
  ('obj:light_pollution', 'object', 'засветка', 'световой', '', 'f', 'kb', 'world:astronomy/460', 'kb', NULL),
  ('obj:stellar_wind', 'object', 'ветер', 'звёздный', '', 'm', 'kb', 'world:astronomy/460', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:galaxy_cluster', 'is_a', 'obj:celestial_body', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:galaxy_cluster', 'has_part', 'obj:galaxy', NULL, 2, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:interferometer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:interferometer', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:coronagraph', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:coronagraph', 'used_for', 'act:see', NULL, 2, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:photometer', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:photometer', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:celestial_sphere', 'is_a', 'obj:space', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:star_chart', 'is_a', 'obj:document', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:star_chart', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:equatorial_mount', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:equatorial_mount', 'part_of', 'obj:telescope', NULL, 2, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:solar_prominence', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:solar_prominence', 'part_of', 'obj:sun', NULL, 2, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:sunspot', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:sunspot', 'part_of', 'obj:sun', NULL, 2, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:solar_flare', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:solar_flare', 'part_of', 'obj:sun', NULL, 2, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:planetary_ring', 'is_a', 'obj:celestial_body', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:planetary_ring', 'part_of', 'obj:planet', NULL, 2, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:transit_method', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:transit_method', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:radial_velocity_method', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:radial_velocity_method', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:adaptive_optics', 'is_a', 'obj:method', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:adaptive_optics', 'used_for', 'act:see', NULL, 2, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:light_pollution', 'is_a', 'obj:phenomenon', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:stellar_wind', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:astronomy/460', 'kb'),
  ('obj:stellar_wind', 'has_quality', 'obj:energy', NULL, 2, 'kb', 'world:astronomy/460', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:galaxy_cluster', 1, 'essential', 'is_a', 'obj:celestial_body', 'галактическое скопление — система галактик, связанных взаимным тяготением', 'world:astronomy/460'),
  ('obj:interferometer', 1, 'essential', 'is_a', 'obj:device', 'интерферометр — прибор, объединяющий сигналы нескольких приёмников для измерения слабых различий', 'world:astronomy/460'),
  ('obj:coronagraph', 1, 'essential', 'is_a', 'obj:device', 'коронограф — прибор, закрывающий яркий диск звезды для наблюдения слабых объектов рядом с ним', 'world:astronomy/460'),
  ('obj:photometer', 1, 'essential', 'is_a', 'obj:device', 'фотометр — прибор для измерения яркости излучения', 'world:astronomy/460'),
  ('obj:celestial_sphere', 1, 'essential', 'is_a', 'obj:space', 'небесная сфера — воображаемая сфера, на которую мысленно проецируют небесные тела', 'world:astronomy/460'),
  ('obj:equatorial_mount', 1, 'essential', 'is_a', 'obj:device', 'экваториальная монтировка — опора телескопа, ось которой параллельна оси вращения Земли', 'world:astronomy/460'),
  ('obj:star_chart', 1, 'essential', 'is_a', 'obj:document', 'звёздная карта — документ, показывающий положения и обозначения звёзд на небе', 'world:astronomy/460'),
  ('obj:solar_prominence', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'солнечный протуберанец — дугообразное или волокнистое образование из плазмы над поверхностью Солнца', 'world:astronomy/460'),
  ('obj:sunspot', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'солнечное пятно — тёмная область на поверхности Солнца с более сильным магнитным полем', 'world:astronomy/460'),
  ('obj:solar_flare', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'солнечная вспышка — резкий выброс энергии в атмосфере Солнца', 'world:astronomy/460'),
  ('obj:planetary_ring', 1, 'essential', 'is_a', 'obj:celestial_body', 'планетное кольцо — плоская система частиц, обращающихся вокруг планеты', 'world:astronomy/460'),
  ('obj:transit_method', 1, 'essential', 'is_a', 'obj:method', 'транзитный метод — способ обнаружения планеты по периодическому ослаблению света её звезды', 'world:astronomy/460'),
  ('obj:radial_velocity_method', 1, 'essential', 'is_a', 'obj:method', 'лучевой метод скорости — способ обнаружения планеты по периодическому движению звезды к наблюдателю и от него', 'world:astronomy/460'),
  ('obj:adaptive_optics', 1, 'essential', 'is_a', 'obj:method', 'адаптивная оптика — метод исправления искажений изображения, вызванных атмосферой', 'world:astronomy/460'),
  ('obj:light_pollution', 1, 'essential', 'is_a', 'obj:phenomenon', 'световая засветка — избыточное искусственное освещение ночного неба', 'world:astronomy/460'),
  ('obj:stellar_wind', 1, 'essential', 'is_a', 'obj:substance', 'звёздный ветер — поток плазмы, истекающий от звезды в окружающее пространство', 'world:astronomy/460');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:galaxy_cluster', 'world:astronomy/460'),
  ('dom:science.astronomy', 'obj:interferometer', 'world:astronomy/460'),
  ('dom:science.astronomy', 'obj:coronagraph', 'world:astronomy/460'),
  ('dom:science.astronomy', 'obj:photometer', 'world:astronomy/460'),
  ('dom:science.astronomy', 'obj:celestial_sphere', 'world:astronomy/460'),
  ('dom:science.astronomy', 'obj:equatorial_mount', 'world:astronomy/460'),
  ('dom:science.astronomy', 'obj:star_chart', 'world:astronomy/460'),
  ('dom:science.astronomy', 'obj:solar_prominence', 'world:astronomy/460'),
  ('dom:science.astronomy', 'obj:sunspot', 'world:astronomy/460'),
  ('dom:science.astronomy', 'obj:solar_flare', 'world:astronomy/460'),
  ('dom:science.astronomy', 'obj:planetary_ring', 'world:astronomy/460'),
  ('dom:science.astronomy', 'obj:transit_method', 'world:astronomy/460'),
  ('dom:science.astronomy', 'obj:radial_velocity_method', 'world:astronomy/460'),
  ('dom:science.astronomy', 'obj:adaptive_optics', 'world:astronomy/460'),
  ('dom:science.astronomy', 'obj:light_pollution', 'world:astronomy/460'),
  ('dom:science.astronomy', 'obj:stellar_wind', 'world:astronomy/460');
