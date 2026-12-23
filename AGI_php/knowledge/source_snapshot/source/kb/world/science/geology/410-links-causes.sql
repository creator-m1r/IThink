-- Геология: связи и причинные цепочки землетрясений, склоновых процессов и вулканизма.
-- Источник: Большая российская энциклопедия и учебные материалы по общей геологии.

DELETE FROM rita_relation WHERE source = 'world:geology/410';
DELETE FROM rita_essence WHERE source = 'world:geology/410';
DELETE FROM rita_domain_member WHERE source = 'world:geology/410';
DELETE FROM rita_event WHERE source = 'world:geology/410';
DELETE FROM rita_causal WHERE source = 'world:geology/410';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:tectonic_plate', 'part_of', 'obj:lithosphere', NULL, 1, 'kb', 'world:geology/410', 'kb'),
  ('obj:subduction_zone', 'has_part', 'obj:tectonic_plate', 2, 1, 'kb', 'world:geology/410', 'kb'),
  ('obj:earthquake', 'has_part', 'obj:hypocenter', NULL, 1, 'kb', 'world:geology/410', 'kb'),
  ('obj:earthquake', 'has_part', 'obj:epicenter', NULL, 2, 'kb', 'world:geology/410', 'kb'),
  ('obj:earthquake', 'has_part', 'obj:seismic_wave', NULL, 3, 'kb', 'world:geology/410', 'kb'),
  ('obj:seismic_wave', 'can', 'act:move', NULL, 1, 'kb', 'world:geology/410', 'kb'),
  ('obj:landslide', 'can', 'act:move', NULL, 1, 'kb', 'world:geology/410', 'kb'),
  ('obj:debris_flow', 'can', 'act:move', NULL, 1, 'kb', 'world:geology/410', 'kb'),
  ('obj:landslide', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:geology/410', 'kb'),
  ('obj:debris_flow', 'has_part', 'obj:sediment', NULL, 1, 'kb', 'world:geology/410', 'kb'),
  ('obj:denudation', 'has_part', 'obj:weathering', NULL, 1, 'kb', 'world:geology/410', 'kb'),
  ('obj:denudation', 'can', 'act:move', NULL, 1, 'kb', 'world:geology/410', 'kb'),
  ('obj:magma', 'part_of', 'obj:earth_mantle', NULL, 1, 'kb', 'world:geology/410', 'kb'),
  ('obj:magma', 'has_quality', 'obj:temperature', NULL, 1, 'kb', 'world:geology/410', 'kb'),
  ('obj:igneous_rock', 'made_of', 'obj:mineral', NULL, 1, 'kb', 'world:geology/410', 'kb'),
  ('obj:sedimentary_rock', 'made_of', 'obj:sediment', NULL, 1, 'kb', 'world:geology/410', 'kb'),
  ('obj:sediment', 'part_of', 'obj:sedimentary_rock', NULL, 1, 'kb', 'world:geology/410', 'kb'),
  ('obj:seismometer', 'used_for', 'act:measure', NULL, 1, 'kb', 'world:geology/410', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:earthquake', 3, 'fact', 'fact', '', 'Землетрясение вызывает сейсмические волны при внезапном разрушении или смещении пород.', 'world:geology/410'),
  ('obj:hypocenter', 3, 'fact', 'fact', '', 'Очаг землетрясения находится в недрах Земли и является местом начала разрыва.', 'world:geology/410'),
  ('obj:epicenter', 3, 'fact', 'fact', '', 'Эпицентр находится на поверхности Земли над очагом землетрясения.', 'world:geology/410'),
  ('obj:seismic_wave', 3, 'fact', 'fact', '', 'Сейсмическая волна распространяет колебания от очага землетрясения.', 'world:geology/410'),
  ('obj:aftershock', 3, 'fact', 'fact', '', 'Повторный толчок возникает после главного землетрясения при продолжающейся перестройке разлома.', 'world:geology/410'),
  ('obj:debris_flow', 3, 'fact', 'fact', '', 'Селевой поток переносит воду вместе с обломками грунта и горных пород.', 'world:geology/410'),
  ('obj:denudation', 3, 'fact', 'fact', '', 'Денудация уменьшает высоту поверхности разрушением и сносом горных пород.', 'world:geology/410'),
  ('obj:volcano', 3, 'fact', 'fact', '', 'Вулкан извергает лаву, газы и обломочный материал через канал, связанный с магматическим очагом.', 'world:geology/410');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.geology', 'obj:earthquake', 'world:geology/410'),
  ('dom:science.geology', 'obj:hypocenter', 'world:geology/410'),
  ('dom:science.geology', 'obj:epicenter', 'world:geology/410'),
  ('dom:science.geology', 'obj:seismic_wave', 'world:geology/410'),
  ('dom:science.geology', 'obj:aftershock', 'world:geology/410'),
  ('dom:science.geology', 'obj:landslide', 'world:geology/410'),
  ('dom:science.geology', 'obj:debris_flow', 'world:geology/410'),
  ('dom:science.geology', 'obj:denudation', 'world:geology/410'),
  ('dom:science.geology', 'obj:uplift', 'world:geology/410'),
  ('dom:science.geology', 'obj:subsidence', 'world:geology/410'),
  ('dom:science.geology', 'obj:magma', 'world:geology/410'),
  ('dom:science.geology', 'obj:volcano', 'world:geology/410'),
  ('dom:science.geology', 'obj:lava', 'world:geology/410'),
  ('dom:science.geology', 'obj:sediment', 'world:geology/410'),
  ('dom:science.geology', 'obj:sedimentary_rock', 'world:geology/410');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:geology410_plate_moves', 'obj:tectonic_plate', 'sg', 'двигаться/двинуться', '', 0, NULL, 'world:geology/410'),
  ('ev:geology410_stress_accumulates', 'obj:tectonic_plate', 'sg', 'накапливать/накопить', 'напряжение:acc_sg', 0, NULL, 'world:geology/410'),
  ('ev:geology410_fault_slips', 'obj:fault', 'sg', 'смещаться/сместиться', '', 0, NULL, 'world:geology/410'),
  ('ev:geology410_earthquake_occurs', 'obj:earthquake', 'sg', 'происходить/произойти', '', 0, NULL, 'world:geology/410'),
  ('ev:geology410_wave_propagates', 'obj:seismic_wave', 'sg', 'распространяться/распространиться', '', 0, NULL, 'world:geology/410'),
  ('ev:geology410_aftershock_occurs', 'obj:aftershock', 'sg', 'происходить/произойти', '', 0, NULL, 'world:geology/410'),
  ('ev:geology410_slope_fails', 'obj:landslide', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:geology/410'),
  ('ev:geology410_magma_rises', 'obj:magma', 'sg', 'подниматься/подняться', '', 0, NULL, 'world:geology/410'),
  ('ev:geology410_volcano_erupts', 'obj:volcano', 'sg', 'извергаться/извергнуться', '', 0, NULL, 'world:geology/410'),
  ('ev:geology410_lava_cools', 'obj:lava', 'sg', 'застывать/застыть', '', 0, NULL, 'world:geology/410'),
  ('ev:geology410_sediment_deposits', 'obj:sediment', 'sg', 'откладываться/отложиться', '', 0, NULL, 'world:geology/410'),
  ('ev:geology410_sediment_compacts', 'obj:sediment', 'sg', 'уплотняться/уплотниться', '', 0, NULL, 'world:geology/410'),
  ('ev:geology410_sedimentary_forms', 'obj:sedimentary_rock', 'sg', 'образоваться', '', 0, NULL, 'world:geology/410');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:geology410_plate_moves', 'ev:geology410_stress_accumulates', 1, 'world:geology/410'),
  ('ev:geology410_stress_accumulates', 'ev:geology410_fault_slips', 1, 'world:geology/410'),
  ('ev:geology410_fault_slips', 'ev:geology410_earthquake_occurs', 1, 'world:geology/410'),
  ('ev:geology410_earthquake_occurs', 'ev:geology410_wave_propagates', 1, 'world:geology/410'),
  ('ev:geology410_earthquake_occurs', 'ev:geology410_aftershock_occurs', 2, 'world:geology/410'),
  ('ev:geology410_wave_propagates', 'ev:geology410_slope_fails', 1, 'world:geology/410'),
  ('ev:geology410_magma_rises', 'ev:geology410_volcano_erupts', 1, 'world:geology/410'),
  ('ev:geology410_volcano_erupts', 'ev:geology410_lava_cools', 1, 'world:geology/410'),
  ('ev:geology410_sediment_deposits', 'ev:geology410_sediment_compacts', 1, 'world:geology/410'),
  ('ev:geology410_sediment_compacts', 'ev:geology410_sedimentary_forms', 1, 'world:geology/410');
