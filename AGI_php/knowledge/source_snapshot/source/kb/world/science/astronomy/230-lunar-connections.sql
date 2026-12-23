-- Астрономия: дополнительные значения и связи понятий Луны. Метка строк — world:astronomy/230.
-- Сведения: NASA Solar System Exploration; Большая российская энциклопедия, статьи «Луна» и «Затмения».

DELETE FROM rita_relation WHERE source = 'world:astronomy/230';
DELETE FROM rita_essence WHERE source = 'world:astronomy/230';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lunar_crater', 'part_of', 'obj:lunar_surface', NULL, 2, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:lunar_crater', 'made_of', 'obj:lunar_regolith', NULL, 3, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:lunar_crater', 'used_for', 'act:learn_new', NULL, 4, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:lunar_maria', 'part_of', 'obj:lunar_surface', NULL, 2, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:lunar_maria', 'made_of', 'obj:rock', NULL, 3, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:lunar_maria', 'has_quality', 'obj:light', NULL, 4, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:lunar_regolith', 'part_of', 'obj:lunar_surface', NULL, 2, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:lunar_regolith', 'made_of', 'obj:rock', NULL, 3, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:lunar_regolith', 'used_for', 'act:learn_new', NULL, 4, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:libration', 'has_quality', 'obj:motion', NULL, 2, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:libration', 'used_for', 'act:see', NULL, 3, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:tidal_locking', 'has_part', 'obj:rotation', NULL, 2, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:tidal_locking', 'has_part', 'obj:orbit', NULL, 3, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:synodic_month', 'has_quality', 'obj:time', NULL, 2, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:sidereal_month', 'has_quality', 'obj:time', NULL, 2, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:apogee', 'has_quality', 'obj:distance', NULL, 2, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:apogee', 'disjoint', 'obj:perigee', NULL, 3, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:perigee', 'has_quality', 'obj:distance', NULL, 2, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:perigee', 'disjoint', 'obj:apogee', NULL, 3, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:umbra', 'disjoint', 'obj:penumbra', NULL, 2, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:umbra', 'used_for', 'act:learn_new', NULL, 3, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:penumbra', 'used_for', 'act:learn_new', NULL, 3, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:terminator_line', 'part_of', 'obj:lunar_surface', NULL, 2, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:terminator_line', 'used_for', 'act:see', NULL, 3, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:stellar_parallax', 'used_for', 'act:measure', NULL, 2, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:planetary_nebula', 'made_of', 'obj:gas', NULL, 2, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:planetary_nebula', 'disjoint', 'obj:planet', NULL, 3, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:event_horizon', 'part_of', 'obj:black_hole', NULL, 2, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:event_horizon', 'used_for', 'act:learn_new', NULL, 3, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_regolith', NULL, 3, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_crater', NULL, 4, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:lunar_sample', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:astronomy/230', 'kb'),
  ('obj:lunar_ice', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:astronomy/230', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:lunar_crater', 10, 'fact', 'fact', '', 'Лунный кратер сохраняет признаки удара намного дольше земного кратера.', 'world:astronomy/230'),
  ('obj:lunar_maria', 10, 'fact', 'fact', '', 'Лунные моря обычно расположены ниже окружающих нагорий.', 'world:astronomy/230'),
  ('obj:lunar_regolith', 10, 'fact', 'fact', '', 'Лунный реголит почти не изменяется дождём и ветром, потому что на Луне нет плотной атмосферы.', 'world:astronomy/230'),
  ('obj:libration', 10, 'fact', 'fact', '', 'Лунная либрация возникает из-за особенностей вращения и движения Луны по орбите.', 'world:astronomy/230'),
  ('obj:tidal_locking', 10, 'fact', 'fact', '', 'Приливный захват объясняет постоянную обращённость одной стороны Луны к Земле.', 'world:astronomy/230'),
  ('obj:synodic_month', 10, 'fact', 'fact', '', 'Синодический месяц задаёт последовательность повторения видимых фаз Луны.', 'world:astronomy/230'),
  ('obj:apogee', 10, 'fact', 'fact', '', 'В апогее расстояние между Луной и Землёй достигает максимума для данного обращения.', 'world:astronomy/230'),
  ('obj:perigee', 10, 'fact', 'fact', '', 'В перигее расстояние между Луной и Землёй достигает минимума для данного обращения.', 'world:astronomy/230'),
  ('obj:terminator_line', 10, 'fact', 'fact', '', 'Терминаторная линия разделяет освещённую и неосвещённую части лунной поверхности.', 'world:astronomy/230'),
  ('obj:stellar_parallax', 10, 'fact', 'fact', '', 'Звёздный параллакс используют для определения расстояния до близких звёзд.', 'world:astronomy/230'),
  ('obj:planetary_nebula', 10, 'fact', 'fact', '', 'Планетарная туманность образуется после сброса внешних слоёв старой звезды.', 'world:astronomy/230'),
  ('obj:event_horizon', 10, 'fact', 'fact', '', 'Событийный горизонт не позволяет удалённому наблюдателю получить сигнал изнутри чёрной дыры.', 'world:astronomy/230');
