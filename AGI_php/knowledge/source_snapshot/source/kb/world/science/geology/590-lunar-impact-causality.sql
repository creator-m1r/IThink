-- Геология Луны: связи ударных процессов, поверхности и продуктов столкновений.
-- Источники: NASA Solar System Exploration, USGS Astrogeology и Britannica.

DELETE FROM rita_relation WHERE source = 'world:geology/590';
DELETE FROM rita_event WHERE source = 'world:geology/590';
DELETE FROM rita_causal WHERE source = 'world:geology/590';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:meteorite', 'can', 'act:move', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:impact_melt', 'part_of', 'obj:crater', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:ejecta_blanket', 'part_of', 'obj:crater', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:crater_chain', 'has_part', 'obj:crater', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:crater', 'has_part', 'obj:ejecta_blanket', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:lunar_breccia', 'part_of', 'obj:impact_melt', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:lunar_breccia', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:regolith', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:regolith', 'made_of', 'obj:lunar_breccia', NULL, 2, 'kb', 'world:geology/590', 'kb'),
  ('obj:volatile_deposit', 'part_of', 'obj:regolith', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:lunar_highland', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:anorthosite', 'part_of', 'obj:lunar_highland', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:mascon', 'part_of', 'obj:impact_basin', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:impact_basin', 'is_a', 'obj:crater', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:rayed_crater', 'has_part', 'obj:ejecta_blanket', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:micrometeorite', 'can', 'act:move', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:space_weathering', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:impact_gardening', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:lunar_scarp', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:lunar_swirl', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:pyroclastic_deposit', 'part_of', 'obj:lunar_surface', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:pyroclastic_deposit', 'made_of', 'obj:igneous_rock', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:space_weathering', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/590', 'kb'),
  ('obj:impact_basin', 'used_for', 'act:learn', NULL, 1, 'kb', 'world:geology/590', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:geology590_meteorite_impacts', 'obj:meteorite', 'sg', 'сталкиваться/столкнуться', 'с луна:ins_sg', 0, NULL, 'world:geology/590'),
  ('ev:geology590_impact_melt_forms', 'obj:impact_melt', 'sg', 'образоваться', '', 0, NULL, 'world:geology/590'),
  ('ev:geology590_crater_forms', 'obj:crater', 'sg', 'образоваться', '', 0, NULL, 'world:geology/590'),
  ('ev:geology590_ejecta_spreads', 'obj:ejecta_blanket', 'sg', 'распространяться/распространиться', 'вокруг кратер:gen_sg', 0, NULL, 'world:geology/590'),
  ('ev:geology590_breccia_forms', 'obj:lunar_breccia', 'sg', 'образоваться', '', 0, NULL, 'world:geology/590'),
  ('ev:geology590_regolith_mixes', 'obj:regolith', 'sg', 'перемешиваться/перемешаться', '', 0, NULL, 'world:geology/590'),
  ('ev:geology590_micrometeorite_strikes', 'obj:micrometeorite', 'sg', 'сталкиваться/столкнуться', 'с поверхность:ins_sg', 0, NULL, 'world:geology/590'),
  ('ev:geology590_surface_weathers', 'obj:space_weathering', 'sg', 'изменять', 'поверхность:acc_sg', 0, NULL, 'world:geology/590'),
  ('ev:geology590_mascon_forms', 'obj:mascon', 'sg', 'образоваться', '', 0, NULL, 'world:geology/590'),
  ('ev:geology590_scarp_forms', 'obj:lunar_scarp', 'sg', 'образоваться', '', 0, NULL, 'world:geology/590');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:geology590_meteorite_impacts', 'ev:geology590_impact_melt_forms', 1, 'world:geology/590'),
  ('ev:geology590_meteorite_impacts', 'ev:geology590_crater_forms', 2, 'world:geology/590'),
  ('ev:geology590_meteorite_impacts', 'ev:geology590_ejecta_spreads', 3, 'world:geology/590'),
  ('ev:geology590_impact_melt_forms', 'ev:geology590_breccia_forms', 1, 'world:geology/590'),
  ('ev:geology590_ejecta_spreads', 'ev:geology590_regolith_mixes', 1, 'world:geology/590'),
  ('ev:geology590_micrometeorite_strikes', 'ev:geology590_surface_weathers', 1, 'world:geology/590'),
  ('ev:geology590_regolith_mixes', 'ev:geology590_surface_weathers', 2, 'world:geology/590'),
  ('ev:geology590_crater_forms', 'ev:geology590_mascon_forms', 1, 'world:geology/590'),
  ('ev:geology590_crater_forms', 'ev:geology590_scarp_forms', 2, 'world:geology/590'),
  ('ev:geology590_meteorite_impacts', 'ev:geology590_regolith_mixes', 4, 'world:geology/590');
