-- Луна: связи и причинная сеть. Метка world:astronomy/600.
-- Источники: NASA Solar System Exploration; Encyclopaedia Britannica.

DELETE FROM rita_relation WHERE source = 'world:astronomy/600';
DELETE FROM rita_essence WHERE source = 'world:astronomy/600';
DELETE FROM rita_event WHERE source = 'world:astronomy/600';
DELETE FROM rita_causal WHERE source = 'world:astronomy/600';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/600';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:moon', 'is_a', 'obj:satellite', NULL, 1, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:moon', 'part_of', 'obj:earth', NULL, 2, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:moon', 'has_part', 'obj:lunar_surface', 1, 3, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_regolith', NULL, 4, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_crater', NULL, 5, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_maria', NULL, 6, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_highland', NULL, 7, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_pole', 'has_part', 'obj:lunar_ice', NULL, 8, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_ice', 'part_of', 'obj:permanently_shadowed_region', NULL, 9, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:permanently_shadowed_region', 'part_of', 'obj:lunar_pole', NULL, 10, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:moon', 'has_quality', 'obj:gravity', NULL, 11, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_surface', 'has_quality', 'obj:temperature', NULL, 12, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_surface', 'made_of', 'obj:lunar_regolith', NULL, 13, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_crater', 'made_of', 'obj:rock', NULL, 14, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_regolith', 'made_of', 'obj:rock', NULL, 15, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_rover', 'is_a', 'obj:spacecraft', NULL, 1, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_rover', 'part_of', 'obj:moon', NULL, 16, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_rover', 'used_for', 'act:observe', NULL, 17, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_probe', 'used_for', 'act:observe', NULL, 18, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_probe', 'used_for', 'act:measure', NULL, 19, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_seismometer', 'used_for', 'act:measure', NULL, 20, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_seismic_wave', 'part_of', 'obj:moonquake', NULL, 21, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:moonquake', 'can', 'act:move', NULL, 22, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_laser_ranging', 'used_for', 'act:measure', NULL, 23, 'kb', 'world:astronomy/600', 'kb'),
  ('obj:lunar_retroreflector', 'used_for', 'act:measure', NULL, 24, 'kb', 'world:astronomy/600', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:moon_gravity_affects_surface_600', 'obj:moon', 'sg', 'притягивать', 'поверхность:acc_sg', 0, NULL, 'world:astronomy/600'),
  ('ev:moon_orbits_earth_600', 'obj:moon', 'sg', 'обращаться', 'по орбита:dat_sg', 0, NULL, 'world:astronomy/600'),
  ('ev:sun_illuminates_moon_600', 'obj:sun', 'sg', 'освещать', 'луна:acc_sg', 0, NULL, 'world:astronomy/600'),
  ('ev:moon_enters_shadow_600', 'obj:moon', 'sg', 'попадать', 'в тень:acc_sg земля:gen_sg', 0, NULL, 'world:astronomy/600'),
  ('ev:meteorite_impacts_moon_600', 'obj:meteorite', 'sg', 'ударять', 'в луна:acc_sg', 0, NULL, 'world:astronomy/600'),
  ('ev:regolith_accumulates_600', 'obj:lunar_regolith', 'sg', 'накапливаться/накопиться', 'на поверхность:prep_sg', 0, NULL, 'world:astronomy/600'),
  ('ev:lunar_surface_heats_600', 'obj:lunar_surface', 'sg', 'нагреваться/нагреться', 'от излучение:gen_sg солнце:gen_sg', 0, NULL, 'world:astronomy/600'),
  ('ev:lunar_surface_cools_600', 'obj:lunar_surface', 'sg', 'охлаждаться/охладиться', 'ночь:ins_sg', 0, NULL, 'world:astronomy/600'),
  ('ev:moonquake_releases_wave_600', 'obj:moonquake', 'sg', 'порождать/породить', 'волна:acc_sg', 0, NULL, 'world:astronomy/600'),
  ('ev:lunar_probe_measures_surface_600', 'obj:lunar_probe', 'sg', 'измерять/измерить', 'поверхность:acc_sg', 0, NULL, 'world:astronomy/600');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:moon_gravity_affects_surface_600', 'ev:moon_orbits_earth_600', 1, 'world:astronomy/600'),
  ('ev:moon_orbits_earth_600', 'ev:moon_enters_shadow_600', 2, 'world:astronomy/600'),
  ('ev:sun_illuminates_moon_600', 'ev:lunar_surface_heats_600', 3, 'world:astronomy/600'),
  ('ev:moon_enters_shadow_600', 'ev:lunar_surface_cools_600', 4, 'world:astronomy/600'),
  ('ev:meteorite_impacts_moon_600', 'ev:regolith_accumulates_600', 5, 'world:astronomy/600'),
  ('ev:meteorite_impacts_moon_600', 'ev:lunar_surface_heats_600', 6, 'world:astronomy/600'),
  ('ev:lunar_surface_cools_600', 'ev:lunar_surface_heats_600', 7, 'world:astronomy/600'),
  ('ev:moon_gravity_affects_surface_600', 'ev:moonquake_releases_wave_600', 8, 'world:astronomy/600'),
  ('ev:moonquake_releases_wave_600', 'ev:lunar_probe_measures_surface_600', 9, 'world:astronomy/600'),
  ('ev:meteorite_impacts_moon_600', 'ev:lunar_probe_measures_surface_600', 10, 'world:astronomy/600');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:moon', 'world:astronomy/600'),
  ('dom:science.astronomy', 'obj:lunar_surface', 'world:astronomy/600'),
  ('dom:science.astronomy', 'obj:lunar_regolith', 'world:astronomy/600'),
  ('dom:science.astronomy', 'obj:lunar_crater', 'world:astronomy/600'),
  ('dom:science.astronomy', 'obj:lunar_maria', 'world:astronomy/600'),
  ('dom:science.astronomy', 'obj:lunar_pole', 'world:astronomy/600'),
  ('dom:science.astronomy', 'obj:lunar_ice', 'world:astronomy/600'),
  ('dom:science.astronomy', 'obj:permanently_shadowed_region', 'world:astronomy/600'),
  ('dom:science.astronomy', 'obj:lunar_rover', 'world:astronomy/600'),
  ('dom:science.astronomy', 'obj:lunar_probe', 'world:astronomy/600'),
  ('dom:science.astronomy', 'obj:lunar_seismometer', 'world:astronomy/600'),
  ('dom:science.astronomy', 'obj:lunar_seismic_wave', 'world:astronomy/600'),
  ('dom:science.astronomy', 'obj:moonquake', 'world:astronomy/600'),
  ('dom:science.astronomy', 'obj:lunar_laser_ranging', 'world:astronomy/600'),
  ('dom:science.astronomy', 'obj:lunar_retroreflector', 'world:astronomy/600');
