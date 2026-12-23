-- Астрономия: значения и связи для структур и методов исследования Луны.

DELETE FROM rita_relation WHERE source = 'world:astronomy/290';
DELETE FROM rita_essence WHERE source = 'world:astronomy/290';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/290';
DELETE FROM rita_wordform_exception WHERE note_ru = 'world:astronomy/290';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lunar_mascon', 'has_quality', 'obj:mass', NULL, 3, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_mascon', 'used_for', 'act:measure', NULL, 4, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_fault', 'can', 'act:move', NULL, 3, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_fault', 'used_for', 'act:learn_new', NULL, 4, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_scarp', 'has_quality', 'obj:height', NULL, 3, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_scarp', 'used_for', 'act:see', NULL, 4, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_breccia', 'used_for', 'act:learn_new', NULL, 3, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_breccia', 'has_prop', 'prop:property', NULL, 4, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_anorthosite', 'made_of', 'obj:mineral', NULL, 3, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_anorthosite', 'used_for', 'act:learn_new', NULL, 4, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_inner_core', 'made_of', 'obj:metal', NULL, 3, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_inner_core', 'has_quality', 'obj:temperature', NULL, 4, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_outer_core', 'made_of', 'obj:metal', NULL, 3, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_outer_core', 'has_quality', 'obj:temperature', NULL, 4, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_seismic_wave', 'can', 'act:move', NULL, 3, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_seismic_wave', 'used_for', 'act:measure', NULL, 4, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_seismic_network', 'has_part', 'obj:lunar_seismometer', 2, 4, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_seismic_network', 'can', 'act:measure', NULL, 5, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_laser_ranging', 'has_quality', 'obj:distance', NULL, 3, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_laser_ranging', 'used_for', 'act:learn_new', NULL, 4, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_retroreflector', 'made_of', 'obj:glass', NULL, 4, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_orbiter', 'can', 'act:move', NULL, 4, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_orbiter', 'used_for', 'act:measure', NULL, 5, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_sample_return', 'has_part', 'obj:lunar_sample', 1, 3, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_sample_return', 'used_for', 'act:measure', NULL, 4, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_hopper', 'made_of', 'obj:metal', NULL, 4, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_hopper', 'used_for', 'act:learn_new', NULL, 5, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_impact_melt', 'has_quality', 'obj:temperature', NULL, 4, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_breccia', 'disjoint', 'obj:lunar_anorthosite', NULL, 5, 'kb', 'world:astronomy/290', 'kb'),
  ('obj:lunar_inner_core', 'disjoint', 'obj:lunar_outer_core', NULL, 5, 'kb', 'world:astronomy/290', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:lunar_mascon', 2, 'fact', 'fact', '', 'Лунный маскон создаёт локальное усиление гравитационного поля.', 'world:astronomy/290'),
  ('obj:lunar_fault', 2, 'fact', 'fact', '', 'Лунный разлом может быть связан со смещением блоков коры.', 'world:astronomy/290'),
  ('obj:lunar_scarp', 2, 'fact', 'fact', '', 'Лунный уступ образует заметный перепад высот на поверхности.', 'world:astronomy/290'),
  ('obj:lunar_breccia', 2, 'fact', 'fact', '', 'Лунная брекчия состоит из сцементированных обломков пород.', 'world:astronomy/290'),
  ('obj:lunar_anorthosite', 2, 'fact', 'fact', '', 'Лунный анортозит особенно характерен для материковых районов Луны.', 'world:astronomy/290'),
  ('obj:lunar_inner_core', 2, 'fact', 'fact', '', 'Лунное внутреннее ядро является центральной частью ядра Луны.', 'world:astronomy/290'),
  ('obj:lunar_outer_core', 2, 'fact', 'fact', '', 'Лунное внешнее ядро окружает внутреннее ядро.', 'world:astronomy/290'),
  ('obj:lunar_seismic_wave', 2, 'fact', 'fact', '', 'Лунная сейсмическая волна переносит колебания через недра Луны.', 'world:astronomy/290'),
  ('obj:lunar_seismic_network', 2, 'fact', 'fact', '', 'Лунная сейсмическая сеть регистрирует колебания в нескольких местах.', 'world:astronomy/290'),
  ('obj:lunar_laser_ranging', 2, 'fact', 'fact', '', 'Лунное лазерное измерение определяет расстояние по времени возвращения импульса.', 'world:astronomy/290'),
  ('obj:lunar_retroreflector', 2, 'fact', 'fact', '', 'Лунный ретрорефлектор отражает лазерный луч обратно к источнику.', 'world:astronomy/290'),
  ('obj:lunar_orbiter', 2, 'fact', 'fact', '', 'Лунный орбитальный аппарат движется вокруг Луны и наблюдает её поверхность.', 'world:astronomy/290'),
  ('obj:lunar_sample_return', 2, 'fact', 'fact', '', 'Лунная доставка возвращает образцы лунного вещества на Землю.', 'world:astronomy/290'),
  ('obj:lunar_hopper', 2, 'fact', 'fact', '', 'Лунный прыгающий аппарат перемещается между удалёнными участками поверхности.', 'world:astronomy/290'),
  ('obj:lunar_impact_melt', 2, 'fact', 'fact', '', 'Лунный ударный расплав застывает после расплавления породы ударом.', 'world:astronomy/290');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:lunar_mascon', 'world:astronomy/290'),
  ('dom:science.astronomy', 'obj:lunar_fault', 'world:astronomy/290'),
  ('dom:science.astronomy', 'obj:lunar_scarp', 'world:astronomy/290'),
  ('dom:science.astronomy', 'obj:lunar_breccia', 'world:astronomy/290'),
  ('dom:science.astronomy', 'obj:lunar_anorthosite', 'world:astronomy/290'),
  ('dom:science.astronomy', 'obj:lunar_inner_core', 'world:astronomy/290'),
  ('dom:science.astronomy', 'obj:lunar_outer_core', 'world:astronomy/290'),
  ('dom:science.astronomy', 'obj:lunar_seismic_wave', 'world:astronomy/290'),
  ('dom:science.astronomy', 'obj:lunar_seismic_network', 'world:astronomy/290'),
  ('dom:science.astronomy', 'obj:lunar_laser_ranging', 'world:astronomy/290'),
  ('dom:science.astronomy', 'obj:lunar_retroreflector', 'world:astronomy/290'),
  ('dom:science.astronomy', 'obj:lunar_orbiter', 'world:astronomy/290'),
  ('dom:science.astronomy', 'obj:lunar_sample_return', 'world:astronomy/290'),
  ('dom:science.astronomy', 'obj:lunar_hopper', 'world:astronomy/290'),
  ('dom:science.astronomy', 'obj:lunar_impact_melt', 'world:astronomy/290');
