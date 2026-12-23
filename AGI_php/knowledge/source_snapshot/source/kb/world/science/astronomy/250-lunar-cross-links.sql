-- Астрономия: перекрёстные связи Луны с веществами, приборами, местами и людьми.
-- Метка строк — world:astronomy/250.

DELETE FROM rita_relation WHERE source = 'world:astronomy/250';
DELETE FROM rita_domain_member WHERE source = 'world:astronomy/250';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:lunar_regolith', 'made_of', 'obj:rock', NULL, 1, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:lunar_ice', 'is_a', 'obj:ice', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:lunar_sample', 'made_of', 'obj:material', NULL, 1, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:lunar_rover', 'is_a', 'obj:machine', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:lunar_rover', 'made_of', 'obj:metal', NULL, 3, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:lunar_rover', 'used_for', 'act:measure', NULL, 4, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:space_telescope', 'is_a', 'obj:device', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:radio_telescope', 'is_a', 'obj:device', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:spectrograph', 'is_a', 'obj:device', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:observatory', 'part_of', 'obj:place', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:planetarium', 'part_of', 'obj:place', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:astronaut', 'is_a', 'obj:human', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:cosmic_dust', 'is_a', 'obj:substance', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:interstellar_medium', 'is_a', 'obj:substance', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:solar_wind', 'has_quality', 'obj:motion', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:aurora', 'has_quality', 'obj:light', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:space_weather', 'has_quality', 'obj:motion', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:meteor', 'made_of', 'obj:rock', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:meteoroid', 'made_of', 'obj:rock', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:lunar_crater', 'made_of', 'obj:rock', NULL, 4, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:lunar_surface', 'is_a', 'obj:surface', NULL, 2, 'kb', 'world:astronomy/250', 'kb'),
  ('obj:libration', 'has_quality', 'obj:motion', NULL, 4, 'kb', 'world:astronomy/250', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.astronomy', 'obj:rock', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:ice', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:material', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:machine', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:metal', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:device', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:place', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:human', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:substance', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:gas', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:motion', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:light', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:surface', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:lunar_regolith', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:lunar_ice', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:lunar_sample', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:lunar_rover', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:space_telescope', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:meteor', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:meteoroid', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:solar_wind', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:aurora', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:space_weather', 'world:astronomy/250'),
  ('dom:science.astronomy', 'obj:interstellar_medium', 'world:astronomy/250');
