-- Астрономия: значения и связи для ранее созданных понятий. Метка world:astronomy/530.

DELETE FROM rita_relation WHERE source = 'world:astronomy/530';
DELETE FROM rita_essence WHERE source = 'world:astronomy/530';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:active_galactic_nucleus', 'has_part', 'obj:black_hole', NULL, 2, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:active_galactic_nucleus', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:habitable_zone', 'part_of', 'obj:solar_system', NULL, 2, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:habitable_zone', 'has_quality', 'obj:temperature', NULL, 3, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:asteroid_family', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:trojan_asteroid', 'part_of', 'obj:solar_system', NULL, 2, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:trojan_asteroid', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:trans_neptunian_object', 'part_of', 'obj:solar_system', NULL, 2, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:trans_neptunian_object', 'has_quality', 'obj:mass', NULL, 3, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:occultation', 'used_for', 'act:observe', NULL, 2, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:occultation', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:stellar_nucleosynthesis', 'part_of', 'obj:star', NULL, 2, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:stellar_nucleosynthesis', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:roche_limit', 'has_quality', 'obj:distance', NULL, 2, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:roche_limit', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:wormhole', 'disjoint', 'obj:celestial_body', NULL, 3, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:star_formation', 'part_of', 'obj:stellar_evolution', NULL, 2, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:star_formation', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:stellar_evolution', 'part_of', 'obj:star', NULL, 2, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:stellar_evolution', 'has_quality', 'obj:duration', NULL, 3, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:gamma_ray_burst', 'part_of', 'obj:star', NULL, 2, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:gamma_ray_burst', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:supercluster', 'disjoint', 'obj:star', NULL, 3, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:gravitational_lens', 'part_of', 'obj:gravity', NULL, 2, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:gravitational_lens', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:exobiology', 'used_for', 'act:observe', NULL, 2, 'kb', 'world:astronomy/530', 'kb'),
  ('obj:exobiology', 'disjoint', 'obj:celestial_body', NULL, 3, 'kb', 'world:astronomy/530', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:active_galactic_nucleus', 4, 'fact', 'fact', '', 'Активное галактическое ядро наблюдают по сильному излучению и быстрым изменениям яркости.', 'world:astronomy/530'),
  ('obj:habitable_zone', 4, 'fact', 'fact', '', 'Обитаемая зона находится ближе к более тусклой звезде и дальше от более яркой звезды.', 'world:astronomy/530'),
  ('obj:asteroid_family', 4, 'fact', 'fact', '', 'Астероидное семейство распознают по сходству орбит и спектральных свойств его членов.', 'world:astronomy/530'),
  ('obj:trojan_asteroid', 4, 'fact', 'fact', '', 'Троянский астероид движется в устойчивой области около точки Лагранжа.', 'world:astronomy/530'),
  ('obj:trans_neptunian_object', 4, 'fact', 'fact', '', 'Транснептуновый объект получает от Солнца мало света из-за большой удалённости.', 'world:astronomy/530'),
  ('obj:occultation', 4, 'fact', 'fact', '', 'Астрономическое покрытие может временно уменьшить видимый блеск закрытого тела.', 'world:astronomy/530'),
  ('obj:stellar_nucleosynthesis', 4, 'fact', 'fact', '', 'Звёздный нуклеосинтез идёт при высоких температурах и плотностях внутри звёзд.', 'world:astronomy/530'),
  ('obj:roche_limit', 4, 'fact', 'fact', '', 'Предел Роша задают расстоянием от центра массивного тела.', 'world:astronomy/530'),
  ('obj:wormhole', 4, 'fact', 'fact', '', 'Червоточина остаётся теоретической возможностью без подтверждённого наблюдения.', 'world:astronomy/530'),
  ('obj:star_formation', 4, 'fact', 'fact', '', 'Звездообразование начинается с гравитационного сжатия плотного участка межзвёздного облака.', 'world:astronomy/530'),
  ('obj:stellar_evolution', 4, 'fact', 'fact', '', 'Звёздная эволюция заканчивается состоянием, зависящим от массы звезды.', 'world:astronomy/530'),
  ('obj:gamma_ray_burst', 4, 'fact', 'fact', '', 'Гамма-всплеск наблюдают как краткий поток гамма-излучения из далёкого космоса.', 'world:astronomy/530'),
  ('obj:supercluster', 4, 'fact', 'fact', '', 'Сверхскопление может включать несколько скоплений и групп галактик.', 'world:astronomy/530'),
  ('obj:gravitational_lens', 4, 'fact', 'fact', '', 'Гравитационная линза создаёт несколько изображений одного далёкого источника.', 'world:astronomy/530'),
  ('obj:exobiology', 4, 'fact', 'fact', '', 'Экзобиология использует астрономические наблюдения для поиска условий, пригодных для жизни.', 'world:astronomy/530');
