-- Астрономия: связи и причинные события для Луны. Метка строк — world:astronomy/240.
-- Сведения: NASA Solar System Exploration; Большая российская энциклопедия, статьи «Луна» и «Лунная поверхность».

DELETE FROM rita_relation WHERE source = 'world:astronomy/240';
DELETE FROM rita_essence WHERE source = 'world:astronomy/240';
DELETE FROM rita_event WHERE source = 'world:astronomy/240';
DELETE FROM rita_causal WHERE source = 'world:astronomy/240';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/240';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lunar_surface', 'has_part', 'obj:lunar_highland', NULL, 5, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_maria', NULL, 6, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:impact_basin', NULL, 7, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_rille', NULL, 8, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_mountain', NULL, 9, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_lava_tube', NULL, 10, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_surface', 'made_of', 'obj:lunar_regolith', NULL, 11, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_pole', 'has_part', 'obj:lunar_ice', NULL, 3, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_ice', 'part_of', 'obj:lunar_pole', NULL, 2, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_probe', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_probe', 'used_for', 'act:learn_new', NULL, 4, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_probe', 'can', 'act:move', NULL, 5, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_seismometer', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_mapping', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_mapping', 'used_for', 'act:learn_new', NULL, 4, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_sample', 'used_for', 'act:learn_new', NULL, 3, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_far_side', 'part_of', 'obj:moon', NULL, 3, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_near_side', 'part_of', 'obj:moon', NULL, 3, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_day', 'part_of', 'obj:synodic_month', NULL, 3, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:lunar_night', 'part_of', 'obj:synodic_month', NULL, 3, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:terminator_line', 'part_of', 'obj:lunar_surface', NULL, 4, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:umbra', 'part_of', 'obj:lunar_eclipse', NULL, 3, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:penumbra', 'part_of', 'obj:lunar_eclipse', NULL, 3, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:apogee', 'disjoint', 'obj:perigee', NULL, 3, 'kb', 'world:astronomy/240', 'kb'),
  ('obj:libration', 'can', 'act:see', NULL, 3, 'kb', 'world:astronomy/240', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:lunar_surface', 12, 'fact', 'fact', '', 'Лунная поверхность изменяется ударами, извержениями древней лавы и воздействием космической среды.', 'world:astronomy/240'),
  ('obj:lunar_ice', 12, 'fact', 'fact', '', 'Лунный лёд сохраняется в постоянно затенённых полярных местах, где солнечный свет почти не нагревает поверхность.', 'world:astronomy/240'),
  ('obj:lunar_probe', 12, 'fact', 'fact', '', 'Лунный исследовательский аппарат получает сведения о Луне с орбиты или с её поверхности.', 'world:astronomy/240'),
  ('obj:lunar_seismometer', 12, 'fact', 'fact', '', 'Лунный сейсмометр регистрирует лунотрясения и удары метеороидов.', 'world:astronomy/240'),
  ('obj:lunar_mapping', 12, 'fact', 'fact', '', 'Лунное картографирование помогает выбирать места посадки и сравнивать участки поверхности.', 'world:astronomy/240');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:meteorite_hits_moon', 'obj:meteorite', 'sg', 'падать', 'на луна:acc_sg', 0, NULL, 'world:astronomy/240'),
  ('ev:lunar_crater_forms', 'obj:lunar_crater', 'sg', 'образовываться/образоваться', '', 1, NULL, 'world:astronomy/240'),
  ('ev:lunar_regolith_accumulates', 'obj:lunar_regolith', 'sg', 'накапливаться/накопиться', '', 1, NULL, 'world:astronomy/240'),
  ('ev:lunar_day_begins', 'obj:lunar_day', 'sg', 'начинаться/начаться', '', 1, NULL, 'world:astronomy/240'),
  ('ev:lunar_surface_heats', 'obj:lunar_surface', 'sg', 'нагреваться/нагреться', '', 0, NULL, 'world:astronomy/240'),
  ('ev:lunar_day_ends', 'obj:lunar_day', 'sg', 'заканчиваться/закончиться', '', 1, NULL, 'world:astronomy/240'),
  ('ev:lunar_night_begins', 'obj:lunar_night', 'sg', 'начинаться/начаться', '', 1, NULL, 'world:astronomy/240'),
  ('ev:lunar_surface_cools', 'obj:lunar_surface', 'sg', 'охлаждаться/охладиться', '', 0, NULL, 'world:astronomy/240'),
  ('ev:lunar_ice_remains', 'obj:lunar_ice', 'sg', 'сохраняться/сохраниться', 'на луна:prep_sg', 0, NULL, 'world:astronomy/240'),
  ('ev:lunar_probe_lands', 'obj:lunar_probe', 'sg', 'садиться/сесть', 'на луна:acc_sg', 0, NULL, 'world:astronomy/240'),
  ('ev:lunar_probe_maps', 'obj:lunar_probe', 'sg', 'картографировать', 'поверхность:acc_sg', 0, NULL, 'world:astronomy/240'),
  ('ev:lunar_seismometer_records', 'obj:lunar_seismometer', 'sg', 'регистрировать/зарегистрировать', 'сотрясение:acc_sg', 0, NULL, 'world:astronomy/240');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:meteorite_hits_moon', 'ev:lunar_crater_forms', 1, 'world:astronomy/240'),
  ('ev:lunar_crater_forms', 'ev:lunar_regolith_accumulates', 2, 'world:astronomy/240'),
  ('ev:lunar_day_begins', 'ev:lunar_surface_heats', 1, 'world:astronomy/240'),
  ('ev:lunar_day_ends', 'ev:lunar_night_begins', 1, 'world:astronomy/240'),
  ('ev:lunar_night_begins', 'ev:lunar_surface_cools', 1, 'world:astronomy/240'),
  ('ev:lunar_surface_cools', 'ev:lunar_ice_remains', 1, 'world:astronomy/240'),
  ('ev:lunar_probe_lands', 'ev:lunar_probe_maps', 1, 'world:astronomy/240'),
  ('ev:lunar_probe_maps', 'ev:lunar_seismometer_records', 2, 'world:astronomy/240'),
  ('ev:meteorite_hits_moon', 'ev:lunar_seismometer_records', 3, 'world:astronomy/240'),
  ('ev:lunar_surface_heats', 'ev:lunar_day_ends', 3, 'world:astronomy/240'),
  ('ev:lunar_probe_lands', 'ev:lunar_seismometer_records', 2, 'world:astronomy/240');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:lunar_surface', 'world:astronomy/240'),
  ('dom:science.astronomy', 'obj:lunar_ice', 'world:astronomy/240'),
  ('dom:science.astronomy', 'obj:lunar_probe', 'world:astronomy/240'),
  ('dom:science.astronomy', 'obj:lunar_seismometer', 'world:astronomy/240'),
  ('dom:science.astronomy', 'obj:lunar_mapping', 'world:astronomy/240');
