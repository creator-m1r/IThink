-- География: погода — события и причины. Ночью воздух остывает и выпадает роса или иней, влажный воздух охлаждается и
-- образуется туман, из мощного облака выпадает град; оттепель после мороза и дождь дают гололёд, сильный ветер со
-- снегом — метель; прекращение дождей и жара сушат землю, наступает засуха и растения вянут; ливень и таяние снега поднимают воду,
-- река выходит из берегов и случается наводнение; тёплый воздух и грозовое облако порождают ураган и смерч. Метка
-- строк — source = 'world:geography/80'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Связи с уже записанными событиями картины мира — ev:sun_sets, ev:night_comes, ev:sun_heats, ev:air_warms,
-- ev:water_evaporates, ev:clouds_gather, ev:rain_falls, ev:snow_falls, ev:snow_melts, ev:wind_blows, ev:rivers_flood.
-- Сведения: Большая российская энциклопедия, статьи «Роса», «Иней», «Туман», «Град», «Гололёд», «Метель», «Засуха»,
-- «Наводнение», «Ураган», «Смерч»; школьные учебники географии и физики.

DELETE FROM rita_event WHERE source = 'world:geography/80';
DELETE FROM rita_causal WHERE source = 'world:geography/80';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:air_cools', 'obj:air', 'sg', 'охлаждаться', '', 0, NULL, 'world:geography/80'),
  ('ev:dew_forms', 'obj:dew', 'sg', 'выпадать', '', 0, NULL, 'world:geography/80'),
  ('ev:fog_forms', 'obj:fog', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:geography/80'),
  ('ev:hoarfrost_forms', 'obj:hoarfrost', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:geography/80'),
  ('ev:hail_forms', 'obj:hail', 'sg', 'выпадать', '', 0, NULL, 'world:geography/80'),
  ('ev:glaze_ice_forms', 'obj:glaze_ice', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:geography/80'),
  ('ev:blizzard_begins', 'obj:blizzard', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:geography/80'),
  ('ev:soil_dries_up', 'obj:soil', 'sg', 'высыхать', '', 0, NULL, 'world:geography/80'),
  ('ev:rain_stops', 'obj:rain', 'sg', 'прекращаться/прекратиться', '', 0, NULL, 'world:geography/80'),
  ('ev:drought_begins', 'obj:drought', 'sg', 'наступать/наступить', '', 1, NULL, 'world:geography/80'),
  ('ev:downpour_falls', 'obj:downpour', 'sg', 'идти', '', 1, NULL, 'world:geography/80'),
  ('ev:river_overflows', 'obj:river', 'sg', 'выходить/выйти', 'из берег:gen_pl', 0, NULL, 'world:geography/80'),
  ('ev:flood_occurs', 'obj:flood', 'sg', 'происходить/произойти', '', 0, NULL, 'world:geography/80'),
  ('ev:hurricane_begins', 'obj:hurricane', 'sg', 'начинаться/начаться', '', 0, NULL, 'world:geography/80'),
  ('ev:tornado_begins', 'obj:tornado', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:geography/80'),
  ('ev:thaw_begins', 'obj:thaw', 'sg', 'наступать/наступить', '', 1, NULL, 'world:geography/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:sun_sets', 'ev:air_cools', 50, 'world:geography/80'),
  ('ev:night_comes', 'ev:air_cools', 51, 'world:geography/80'),
  ('ev:air_cools', 'ev:dew_forms', 1, 'world:geography/80'),
  ('ev:air_cools', 'ev:fog_forms', 1, 'world:geography/80'),
  ('ev:water_evaporates', 'ev:fog_forms', 50, 'world:geography/80'),
  ('ev:air_cools', 'ev:hoarfrost_forms', 3, 'world:geography/80'),
  ('ev:clouds_gather', 'ev:hail_forms', 52, 'world:geography/80'),
  ('ev:thaw_begins', 'ev:glaze_ice_forms', 1, 'world:geography/80'),
  ('ev:rain_falls', 'ev:glaze_ice_forms', 50, 'world:geography/80'),
  ('ev:wind_blows', 'ev:blizzard_begins', 50, 'world:geography/80'),
  ('ev:snow_falls', 'ev:blizzard_begins', 51, 'world:geography/80'),
  ('ev:sun_heats', 'ev:soil_dries_up', 50, 'world:geography/80'),
  ('ev:rain_stops', 'ev:soil_dries_up', 51, 'world:geography/80'),
  ('ev:soil_dries_up', 'ev:drought_begins', 1, 'world:geography/80'),
  ('ev:drought_begins', 'ev:plant_withers', 50, 'world:geography/80'),
  ('ev:clouds_gather', 'ev:downpour_falls', 50, 'world:geography/80'),
  ('ev:downpour_falls', 'ev:river_overflows', 1, 'world:geography/80'),
  ('ev:rain_falls', 'ev:river_overflows', 50, 'world:geography/80'),
  ('ev:snow_melts', 'ev:river_overflows', 51, 'world:geography/80'),
  ('ev:river_overflows', 'ev:rivers_flood', 1, 'world:geography/80'),
  ('ev:rivers_flood', 'ev:flood_occurs', 50, 'world:geography/80'),
  ('ev:river_overflows', 'ev:flood_occurs', 2, 'world:geography/80'),
  ('ev:air_warms', 'ev:hurricane_begins', 50, 'world:geography/80'),
  ('ev:clouds_gather', 'ev:tornado_begins', 51, 'world:geography/80'),
  ('ev:air_warms', 'ev:thaw_begins', 51, 'world:geography/80'),
  ('ev:thaw_begins', 'ev:snow_melts', 50, 'world:geography/80');
