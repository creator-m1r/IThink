-- Океаны и моря: события и причины в водах Мирового океана — притяжение Луны и приливы с отливами, подводное
-- землетрясение и цунами, откол льда и дрейф айсбергов, ветер и морские течения, тёплое течение и мягкая зима,
-- шторм и волны, нагрев воды и рост кораллов, морской лёд, солёность и планктон, маяк и путь корабля.
-- Метка строк — source = 'world:geography/130'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Связи с уже записанными событиями картины мира — ev:earthquake_occurs, ev:volcano_erupts, ev:air_warms, ev:wind_blows,
-- ev:sun_shines, ev:waves_rise, ev:sun_heats, ev:water_evaporates, ev:water_freezes, ev:flood_occurs, ev:night_comes.
-- Сведения: Большая российская энциклопедия, статьи «Приливы и отливы», «Цунами», «Айсберг», «Морские течения»,
-- «Шторм», «Коралловые рифы», «Морской лёд», «Солёность вод», «Планктон», «Маяк»; школьные учебники географии и физики.

DELETE FROM rita_event WHERE source = 'world:geography/130';
DELETE FROM rita_causal WHERE source = 'world:geography/130';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:moon_attracts_water', 'obj:moon', 'sg', 'притягивать', 'вода:acc_sg', 0, NULL, 'world:geography/130'),
  ('ev:tide_begins', 'obj:tide', 'sg', 'наступать/наступить', '', 0, NULL, 'world:geography/130'),
  ('ev:ebb_begins', 'obj:ebb', 'sg', 'наступать/наступить', '', 0, NULL, 'world:geography/130'),
  ('ev:water_recedes', 'obj:sea_water', 'sg', 'отступать/отступить', 'от берег:gen_sg', 0, NULL, 'world:geography/130'),
  ('ev:tsunami_rises', 'obj:tsunami', 'sg', 'возникать/возникнуть', '', 0, NULL, 'world:geography/130'),
  ('ev:tsunami_hits_coast', 'obj:tsunami', 'sg', 'обрушиваться/обрушиться', 'на берег:acc_sg', 0, NULL, 'world:geography/130'),
  ('ev:glacier_calves', 'obj:glacier', 'sg', 'откалываться/отколоться', '', 0, NULL, 'world:geography/130'),
  ('ev:iceberg_appears', 'obj:iceberg', 'sg', 'появляться/появиться', '', 0, NULL, 'world:geography/130'),
  ('ev:iceberg_drifts', 'obj:iceberg', 'sg', 'плыть', 'по океан:dat_sg', 0, NULL, 'world:geography/130'),
  ('ev:iceberg_melts', 'obj:iceberg', 'sg', 'таять', '', 0, NULL, 'world:geography/130'),
  ('ev:sea_current_flows', 'obj:sea_current', 'sg', 'двигаться', 'в океан:prep_sg', 0, NULL, 'world:geography/130'),
  ('ev:warm_current_carries_water', 'obj:sea_current', 'sg', 'нести/принести', 'тёплый:acc_sg_f вода:acc_sg к берег:dat_sg', 0, NULL, 'world:geography/130'),
  ('ev:winter_mild', 'obj:winter', 'sg', 'проходить/пройти', 'мягко', 0, 'мягкий', 'world:geography/130'),
  ('ev:sea_storm_begins', 'obj:sea_storm', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:geography/130'),
  ('ev:sea_water_warms', 'obj:sea_water', 'sg', 'нагреваться', '', 0, NULL, 'world:geography/130'),
  ('ev:coral_grows', 'obj:coral_reef', 'sg', 'расти', '', 0, NULL, 'world:geography/130'),
  ('ev:sea_ice_forms', 'obj:sea_ice', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:geography/130'),
  ('ev:sea_ice_melts', 'obj:sea_ice', 'sg', 'таять', '', 0, NULL, 'world:geography/130'),
  ('ev:salinity_rises', 'obj:salinity', 'sg', 'повышаться', '', 0, NULL, 'world:geography/130'),
  ('ev:plankton_grows', 'obj:plankton', 'sg', 'расти', '', 0, NULL, 'world:geography/130'),
  ('ev:lighthouse_shines', 'obj:lighthouse', 'sg', 'светить', '', 0, NULL, 'world:geography/130'),
  ('ev:ship_finds_way', 'obj:ship', 'sg', 'находить/найти', 'путь:acc_sg к берег:dat_sg', 0, NULL, 'world:geography/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:moon_attracts_water', 'ev:tide_begins', 1, 'world:geography/130'),
  ('ev:moon_attracts_water', 'ev:ebb_begins', 2, 'world:geography/130'),
  ('ev:ebb_begins', 'ev:water_recedes', 1, 'world:geography/130'),
  ('ev:earthquake_occurs', 'ev:tsunami_rises', 50, 'world:geography/130'),
  ('ev:volcano_erupts', 'ev:tsunami_rises', 51, 'world:geography/130'),
  ('ev:tsunami_rises', 'ev:tsunami_hits_coast', 1, 'world:geography/130'),
  ('ev:tsunami_hits_coast', 'ev:flood_occurs', 50, 'world:geography/130'),
  ('ev:air_warms', 'ev:glacier_calves', 50, 'world:geography/130'),
  ('ev:glacier_calves', 'ev:iceberg_appears', 1, 'world:geography/130'),
  ('ev:iceberg_appears', 'ev:iceberg_drifts', 1, 'world:geography/130'),
  ('ev:sea_current_flows', 'ev:iceberg_drifts', 2, 'world:geography/130'),
  ('ev:iceberg_drifts', 'ev:iceberg_melts', 2, 'world:geography/130'),
  ('ev:wind_blows', 'ev:sea_current_flows', 50, 'world:geography/130'),
  ('ev:sea_current_flows', 'ev:warm_current_carries_water', 1, 'world:geography/130'),
  ('ev:warm_current_carries_water', 'ev:winter_mild', 1, 'world:geography/130'),
  ('ev:wind_blows', 'ev:sea_storm_begins', 50, 'world:geography/130'),
  ('ev:sea_storm_begins', 'ev:waves_rise', 3, 'world:geography/130'),
  ('ev:sun_heats', 'ev:sea_water_warms', 50, 'world:geography/130'),
  ('ev:sea_water_warms', 'ev:coral_grows', 1, 'world:geography/130'),
  ('ev:sea_water_warms', 'ev:water_evaporates', 50, 'world:geography/130'),
  ('ev:water_freezes', 'ev:sea_ice_forms', 50, 'world:geography/130'),
  ('ev:air_warms', 'ev:sea_ice_melts', 50, 'world:geography/130'),
  ('ev:water_evaporates', 'ev:salinity_rises', 50, 'world:geography/130'),
  ('ev:sun_shines', 'ev:plankton_grows', 50, 'world:geography/130'),
  ('ev:night_comes', 'ev:lighthouse_shines', 50, 'world:geography/130'),
  ('ev:lighthouse_shines', 'ev:ship_finds_way', 1, 'world:geography/130');
