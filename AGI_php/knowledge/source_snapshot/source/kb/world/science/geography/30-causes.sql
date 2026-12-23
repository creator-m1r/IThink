-- География и геология: события и причины в природе Земли — движение плит и землетрясения, подъём магмы и извержение
-- вулкана, выветривание пород и образование песка, накопление остатков растений и образование угля, размывание берега
-- рекой и образование долины, таяние ледника и подъём моря. Метка строк — source = 'world:geography/30'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7. Связи с уже записанными событиями картины мира —
-- ev:rain_falls, ev:wind_blows, ev:plants_grow, ev:air_warms.
-- Сведения: Большая российская энциклопедия, статьи «Землетрясение», «Вулкан», «Выветривание», «Уголь», «Ледник»,
-- «Река», «Долина»; учебники географии для 5–6 классов и геологии.

DELETE FROM rita_event WHERE source = 'world:geography/30';
DELETE FROM rita_causal WHERE source = 'world:geography/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:plates_move', 'word:плита', 'sg', 'двигаться', '', 0, NULL, 'world:geography/30'),
  ('ev:earthquake_occurs', 'obj:earthquake', 'sg', 'происходить/произойти', '', 0, NULL, 'world:geography/30'),
  ('ev:mountains_form', 'obj:mountain', 'pl', 'образоваться', '', 0, NULL, 'world:geography/30'),
  ('ev:magma_rises', 'word:магма', 'sg', 'подниматься', '', 0, NULL, 'world:geography/30'),
  ('ev:volcano_erupts', 'obj:volcano', 'sg', 'извергаться', '', 0, NULL, 'world:geography/30'),
  ('ev:lava_flows', 'word:лава', 'sg', 'течь', 'по склон:dat_sg', 0, NULL, 'world:geography/30'),
  ('ev:wind_erodes_rock', 'obj:wind', 'sg', 'разрушать', 'порода:acc_sg', 0, NULL, 'world:geography/30'),
  ('ev:water_erodes_rock', 'obj:water', 'sg', 'разрушать', 'порода:acc_sg', 0, NULL, 'world:geography/30'),
  ('ev:sand_forms', 'obj:sand', 'sg', 'образоваться', '', 0, NULL, 'world:geography/30'),
  ('ev:plants_die', 'obj:plant', 'pl', 'отмирать/отмереть', '', 0, NULL, 'world:geography/30'),
  ('ev:coal_forms', 'obj:coal', 'sg', 'образоваться', 'под давление:ins_sg', 0, NULL, 'world:geography/30'),
  ('ev:river_erodes_bank', 'obj:river', 'sg', 'размывать/размыть', 'берег:acc_sg', 0, NULL, 'world:geography/30'),
  ('ev:valley_forms', 'obj:valley', 'sg', 'образоваться', '', 0, NULL, 'world:geography/30'),
  ('ev:glacier_melts', 'obj:glacier', 'sg', 'таять', '', 0, NULL, 'world:geography/30'),
  ('ev:sea_rises', 'obj:sea', 'sg', 'подниматься', '', 0, NULL, 'world:geography/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:plates_move', 'ev:earthquake_occurs', 1, 'world:geography/30'),
  ('ev:plates_move', 'ev:mountains_form', 2, 'world:geography/30'),
  ('ev:magma_rises', 'ev:volcano_erupts', 1, 'world:geography/30'),
  ('ev:volcano_erupts', 'ev:lava_flows', 1, 'world:geography/30'),
  ('ev:wind_blows', 'ev:wind_erodes_rock', 4, 'world:geography/30'),
  ('ev:rain_falls', 'ev:water_erodes_rock', 8, 'world:geography/30'),
  ('ev:wind_erodes_rock', 'ev:sand_forms', 1, 'world:geography/30'),
  ('ev:water_erodes_rock', 'ev:sand_forms', 2, 'world:geography/30'),
  ('ev:water_erodes_rock', 'ev:valley_forms', 2, 'world:geography/30'),
  ('ev:plants_grow', 'ev:plants_die', 1, 'world:geography/30'),
  ('ev:plants_die', 'ev:coal_forms', 1, 'world:geography/30'),
  ('ev:rain_falls', 'ev:river_erodes_bank', 9, 'world:geography/30'),
  ('ev:river_erodes_bank', 'ev:valley_forms', 1, 'world:geography/30'),
  ('ev:air_warms', 'ev:glacier_melts', 1, 'world:geography/30'),
  ('ev:glacier_melts', 'ev:sea_rises', 1, 'world:geography/30');
