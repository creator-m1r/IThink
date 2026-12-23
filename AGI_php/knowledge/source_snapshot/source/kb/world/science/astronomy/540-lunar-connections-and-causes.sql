-- Астрономия: связи и причинные события Луны. Метка world:astronomy/540.

DELETE FROM rita_relation WHERE source = 'world:astronomy/540';
DELETE FROM rita_event WHERE source = 'world:astronomy/540';
DELETE FROM rita_causal WHERE source = 'world:astronomy/540';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lunar_orbit', 'used_for', 'act:observe', NULL, 3, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_orbit', 'used_for', 'act:measure', NULL, 4, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_gravity', 'has_quality', 'obj:strength', NULL, 3, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_eclipse', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_eclipse', 'has_part', 'obj:umbra', NULL, 3, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_eclipse', 'has_part', 'obj:penumbra', NULL, 4, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:moon_phase', 'has_quality', 'obj:duration', NULL, 3, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:moon_phase', 'part_of', 'obj:synodic_month', NULL, 2, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_crater', NULL, 3, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_surface', 'has_part', 'obj:lunar_regolith', NULL, 4, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_surface', 'has_quality', 'obj:temperature', NULL, 5, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_surface', 'used_for', 'act:observe', NULL, 6, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:moon', 'used_for', 'act:observe', NULL, 4, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:moon', 'used_for', 'act:measure', NULL, 5, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:moonquake', 'has_part', 'obj:lunar_seismic_wave', NULL, 3, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_seismic_wave', 'part_of', 'obj:moonquake', NULL, 2, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_ice', 'part_of', 'obj:permanently_shadowed_region', NULL, 2, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:permanently_shadowed_region', 'part_of', 'obj:lunar_pole', NULL, 2, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_probe', 'used_for', 'act:observe', NULL, 6, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_probe', 'used_for', 'act:measure', NULL, 7, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_lander', 'used_for', 'act:measure', NULL, 3, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_mapping', 'part_of', 'obj:lunar_mission', NULL, 2, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_sample', 'part_of', 'obj:lunar_mission', NULL, 2, 'kb', 'world:astronomy/540', 'kb'),
  ('obj:lunar_magnetic_field', 'has_quality', 'obj:strength', NULL, 3, 'kb', 'world:astronomy/540', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:earth_attracts_moon_540', 'obj:earth', 'sg', 'притягивать', 'луна:acc_sg', 0, NULL, 'world:astronomy/540'),
  ('ev:moon_orbits_earth_540', 'obj:moon', 'sg', 'обращаться', 'вокруг земля:gen_sg', 0, NULL, 'world:astronomy/540'),
  ('ev:sun_illuminates_moon_540', 'obj:sun', 'sg', 'освещать', 'луна:acc_sg', 0, NULL, 'world:astronomy/540'),
  ('ev:moon_phase_changes_540', 'obj:moon_phase', 'sg', 'сменяться/смениться', '', 1, NULL, 'world:astronomy/540'),
  ('ev:moon_enters_earth_shadow_540', 'obj:moon', 'sg', 'попадать/попасть', 'в тень:acc_sg земля:gen_sg', 0, NULL, 'world:astronomy/540'),
  ('ev:lunar_eclipse_occurs_540', 'obj:lunar_eclipse', 'sg', 'происходить/произойти', '', 1, NULL, 'world:astronomy/540'),
  ('ev:meteorite_forms_lunar_crater_540', 'obj:meteorite', 'sg', 'ударять/ударить', 'в луна:acc_sg', 0, NULL, 'world:astronomy/540'),
  ('ev:lunar_surface_changes_540', 'obj:lunar_surface', 'sg', 'изменяться/измениться', '', 0, NULL, 'world:astronomy/540'),
  ('ev:lunar_probe_collects_sample_540', 'obj:lunar_probe', 'sg', 'собирать/собрать', 'образец:acc_sg', 0, NULL, 'world:astronomy/540'),
  ('ev:moonquake_releases_wave_540', 'obj:moonquake', 'sg', 'порождать/породить', 'волна:acc_sg', 0, NULL, 'world:astronomy/540'),
  ('ev:lunar_surface_cools_540', 'obj:lunar_surface', 'sg', 'охлаждаться/охладиться', '', 0, NULL, 'world:astronomy/540');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:earth_attracts_moon_540', 'ev:moon_orbits_earth_540', 1, 'world:astronomy/540'),
  ('ev:sun_illuminates_moon_540', 'ev:moon_phase_changes_540', 1, 'world:astronomy/540'),
  ('ev:moon_orbits_earth_540', 'ev:moon_phase_changes_540', 2, 'world:astronomy/540'),
  ('ev:moon_enters_earth_shadow_540', 'ev:lunar_eclipse_occurs_540', 1, 'world:astronomy/540'),
  ('ev:meteorite_forms_lunar_crater_540', 'ev:lunar_surface_changes_540', 1, 'world:astronomy/540'),
  ('ev:lunar_probe_collects_sample_540', 'ev:lunar_surface_changes_540', 2, 'world:astronomy/540'),
  ('ev:moonquake_releases_wave_540', 'ev:lunar_surface_changes_540', 3, 'world:astronomy/540'),
  ('ev:lunar_surface_cools_540', 'ev:lunar_surface_changes_540', 4, 'world:astronomy/540'),
  ('ev:moon_orbits_earth_540', 'ev:earth_attracts_moon_540', 5, 'world:astronomy/540'),
  ('ev:sun_illuminates_moon_540', 'ev:moon_enters_earth_shadow_540', 6, 'world:astronomy/540');
