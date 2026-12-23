-- Астрономия: значения и связи для дополнения картины мира. Метка world:astronomy/470.
-- Сведения: БРЭ, статьи «Солнечные пятна», «Солнечная вспышка», «Планетные кольца»;
-- NASA Science, материалы о наблюдениях Солнца и галактик.

DELETE FROM rita_relation WHERE source = 'world:astronomy/470';
DELETE FROM rita_essence WHERE source = 'world:astronomy/470';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:interferometer', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/470', 'kb'),
  ('obj:coronagraph', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/470', 'kb'),
  ('obj:celestial_sphere', 'used_for', 'act:observe', NULL, 2, 'kb', 'world:astronomy/470', 'kb'),
  ('obj:equatorial_mount', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/470', 'kb'),
  ('obj:star_chart', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/470', 'kb'),
  ('obj:solar_prominence', 'has_quality', 'obj:energy', NULL, 3, 'kb', 'world:astronomy/470', 'kb'),
  ('obj:solar_flare', 'has_quality', 'obj:energy', NULL, 3, 'kb', 'world:astronomy/470', 'kb'),
  ('obj:planetary_ring', 'made_of', 'obj:particle', NULL, 3, 'kb', 'world:astronomy/470', 'kb'),
  ('obj:transit_method', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/470', 'kb'),
  ('obj:radial_velocity_method', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/470', 'kb'),
  ('obj:adaptive_optics', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/470', 'kb'),
  ('obj:stellar_wind', 'made_of', 'obj:particle', NULL, 3, 'kb', 'world:astronomy/470', 'kb'),
  ('obj:method', 'disjoint', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:astronomy/470', 'kb'),
  ('obj:device', 'disjoint', 'obj:celestial_body', NULL, 1, 'kb', 'world:astronomy/470', 'kb'),
  ('obj:document', 'disjoint', 'obj:substance', NULL, 1, 'kb', 'world:astronomy/470', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:galaxy_cluster', 2, 'fact', 'fact', '', 'Галактическое скопление содержит множество галактик, связанных тяготением.', 'world:astronomy/470'),
  ('obj:interferometer', 2, 'fact', 'fact', '', 'Интерферометр сравнивает сигналы, поступающие от разных приёмников.', 'world:astronomy/470'),
  ('obj:coronagraph', 2, 'fact', 'fact', '', 'Коронаграф позволяет наблюдать слабые объекты рядом с яркой звездой.', 'world:astronomy/470'),
  ('obj:photometer', 2, 'fact', 'fact', '', 'Фотометр измеряет поток или яркость излучения.', 'world:astronomy/470'),
  ('obj:celestial_sphere', 2, 'fact', 'fact', '', 'Небесная сфера является геометрической моделью видимого неба.', 'world:astronomy/470'),
  ('obj:equatorial_mount', 2, 'fact', 'fact', '', 'Экваториальная монтировка компенсирует суточное вращение неба одним основным движением.', 'world:astronomy/470'),
  ('obj:star_chart', 2, 'fact', 'fact', '', 'Звёздная карта показывает положения небесных объектов на выбранном участке неба.', 'world:astronomy/470'),
  ('obj:solar_prominence', 2, 'fact', 'fact', '', 'Солнечный протуберанец удерживается магнитным полем в атмосфере Солнца.', 'world:astronomy/470'),
  ('obj:sunspot', 2, 'fact', 'fact', '', 'Солнечные пятна обычно холоднее окружающей фотосферы и поэтому выглядят тёмными.', 'world:astronomy/470'),
  ('obj:solar_flare', 2, 'fact', 'fact', '', 'Солнечная вспышка сопровождается быстрым усилением излучения Солнца.', 'world:astronomy/470'),
  ('obj:planetary_ring', 2, 'fact', 'fact', '', 'Планетные кольца состоят главным образом из льда и каменных частиц.', 'world:astronomy/470'),
  ('obj:transit_method', 2, 'fact', 'fact', '', 'Транзитный метод выявляет планету по повторяющемуся уменьшению блеска звезды.', 'world:astronomy/470'),
  ('obj:radial_velocity_method', 2, 'fact', 'fact', '', 'Лучевой метод скорости выявляет движение звезды под действием притяжения планеты.', 'world:astronomy/470'),
  ('obj:adaptive_optics', 2, 'fact', 'fact', '', 'Адаптивная оптика изменяет форму зеркала, чтобы уменьшить влияние атмосферных искажений.', 'world:astronomy/470'),
  ('obj:light_pollution', 2, 'fact', 'fact', '', 'Световая засветка уменьшает видимость слабых небесных объектов.', 'world:astronomy/470'),
  ('obj:stellar_wind', 2, 'fact', 'fact', '', 'Звёздный ветер переносит частицы от звезды в окружающее пространство.', 'world:astronomy/470');
