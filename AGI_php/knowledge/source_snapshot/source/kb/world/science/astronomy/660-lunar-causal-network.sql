-- Луна: дополнительные связи и причины. Метка world:astronomy/660.
-- Источники: NASA Solar System Exploration; Encyclopaedia Britannica.

DELETE FROM rita_relation WHERE source = 'world:astronomy/660';
DELETE FROM rita_essence WHERE source = 'world:astronomy/660';
DELETE FROM rita_event WHERE source = 'world:astronomy/660';
DELETE FROM rita_causal WHERE source = 'world:astronomy/660';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/660';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:moon', 'has_part', 'obj:lunar_surface', NULL, 1, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:moon', 'has_part', 'obj:lunar_pole', NULL, 2, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_crater', NULL, 3, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_regolith', NULL, 4, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_maria', NULL, 5, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_highland', NULL, 6, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:lunar_crater', 'made_of', 'obj:rock', NULL, 7, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:lunar_regolith', 'made_of', 'obj:rock', NULL, 8, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:lunar_ice', 'part_of', 'obj:permanently_shadowed_region', NULL, 9, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:permanently_shadowed_region', 'part_of', 'obj:lunar_pole', NULL, 10, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:moon', 'has_quality', 'obj:gravity', NULL, 11, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:moon', 'used_for', 'act:observe', NULL, 12, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:moon', 'used_for', 'act:measure', NULL, 13, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:lunar_rover', 'used_for', 'act:observe', NULL, 14, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:lunar_rover', 'used_for', 'act:collect', NULL, 15, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:lunar_probe', 'used_for', 'act:measure', NULL, 16, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:lunar_seismometer', 'used_for', 'act:observe', NULL, 17, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:moonquake', 'has_part', 'obj:lunar_seismic_wave', NULL, 18, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:lunar_laser_ranging', 'used_for', 'act:measure', NULL, 19, 'kb', 'world:astronomy/660', 'kb'),
  ('obj:lunar_retroreflector', 'used_for', 'act:measure', NULL, 20, 'kb', 'world:astronomy/660', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:moon', 2, 'fact', 'fact', '', 'Луна отражает солнечный свет и видна с Земли благодаря этому отражению.', 'world:astronomy/660');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:moon_reflects_sunlight_660', 'obj:moon', 'sg', 'отражать/отразить', 'свет:acc_sg солнце:gen_sg', 0, NULL, 'world:astronomy/660'),
  ('ev:moon_rotates_axis_660', 'obj:moon', 'sg', 'вращаться', 'вокруг ось:gen_sg', 0, NULL, 'world:astronomy/660'),
  ('ev:moon_causes_tides_660', 'obj:moon', 'sg', 'вызывать/вызвать', 'прилив:acc_pl', 0, NULL, 'world:astronomy/660'),
  ('ev:meteorite_hits_moon_660', 'obj:meteorite', 'sg', 'ударять/ударить', 'в луна:acc_sg', 0, NULL, 'world:astronomy/660'),
  ('ev:impact_breaks_rock_660', 'obj:meteorite', 'sg', 'разрушать/разрушить', 'порода:acc_sg', 0, NULL, 'world:astronomy/660'),
  ('ev:regolith_forms_660', 'obj:lunar_regolith', 'sg', 'образовываться/образоваться', 'на поверхность:prep_sg луна:gen_sg', 0, NULL, 'world:astronomy/660'),
  ('ev:sun_heats_surface_660', 'obj:sun', 'sg', 'нагревать/нагреть', 'поверхность:acc_sg луна:gen_sg', 0, NULL, 'world:astronomy/660'),
  ('ev:moon_passes_between_660', 'obj:moon', 'sg', 'проходить/пройти', 'между солнце:ins_sg земля:ins_sg', 0, NULL, 'world:astronomy/660'),
  ('ev:earth_shadow_darkens_moon_660', 'obj:earth', 'sg', 'затемнять/затемнить', 'луна:acc_sg', 0, NULL, 'world:astronomy/660'),
  ('ev:seismometer_records_quake_660', 'obj:lunar_seismometer', 'sg', 'регистрировать/зарегистрировать', 'лунотрясение:acc_sg', 0, NULL, 'world:astronomy/660');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:moon_rotates_axis_660', 'ev:moon_reflects_sunlight_660', 1, 'world:astronomy/660'),
  ('ev:moon_reflects_sunlight_660', 'ev:sun_heats_surface_660', 2, 'world:astronomy/660'),
  ('ev:moon_causes_tides_660', 'ev:moon_rotates_axis_660', 3, 'world:astronomy/660'),
  ('ev:meteorite_hits_moon_660', 'ev:impact_breaks_rock_660', 4, 'world:astronomy/660'),
  ('ev:impact_breaks_rock_660', 'ev:regolith_forms_660', 5, 'world:astronomy/660'),
  ('ev:sun_heats_surface_660', 'ev:regolith_forms_660', 6, 'world:astronomy/660'),
  ('ev:moon_passes_between_660', 'ev:earth_shadow_darkens_moon_660', 7, 'world:astronomy/660'),
  ('ev:earth_shadow_darkens_moon_660', 'ev:moon_reflects_sunlight_660', 8, 'world:astronomy/660'),
  ('ev:moon_causes_tides_660', 'ev:moon_passes_between_660', 9, 'world:astronomy/660'),
  ('ev:moonquake_releases_wave_600', 'ev:seismometer_records_quake_660', 10, 'world:astronomy/660');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:moon', 'world:astronomy/660'),
  ('dom:science.astronomy', 'obj:lunar_surface', 'world:astronomy/660'),
  ('dom:science.astronomy', 'obj:lunar_regolith', 'world:astronomy/660'),
  ('dom:science.astronomy', 'obj:lunar_crater', 'world:astronomy/660'),
  ('dom:science.astronomy', 'obj:lunar_maria', 'world:astronomy/660'),
  ('dom:science.astronomy', 'obj:lunar_highland', 'world:astronomy/660'),
  ('dom:science.astronomy', 'obj:lunar_ice', 'world:astronomy/660'),
  ('dom:science.astronomy', 'obj:permanently_shadowed_region', 'world:astronomy/660'),
  ('dom:science.astronomy', 'obj:lunar_rover', 'world:astronomy/660'),
  ('dom:science.astronomy', 'obj:lunar_probe', 'world:astronomy/660'),
  ('dom:science.astronomy', 'obj:lunar_seismometer', 'world:astronomy/660'),
  ('dom:science.astronomy', 'obj:moonquake', 'world:astronomy/660'),
  ('dom:science.astronomy', 'obj:lunar_seismic_wave', 'world:astronomy/660'),
  ('dom:science.astronomy', 'obj:lunar_laser_ranging', 'world:astronomy/660'),
  ('dom:science.astronomy', 'obj:lunar_retroreflector', 'world:astronomy/660');
