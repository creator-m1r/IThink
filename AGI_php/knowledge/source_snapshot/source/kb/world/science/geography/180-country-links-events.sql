-- География: связи и события природы материков и стран. Река поднимается в Египте и оставляет плодородный ил;
-- муссон дует в Индии и приносит дожди, реки разливаются; ветер приносит влагу, горы задерживают облака;
-- тёплое течение согревает берега Европы и смягчает климат; пустыня нагревается; лес удерживает почву;
-- река питает лес; Антарктида покрывается льдом; море нагревает воздух; горы охлаждают воздух; река несёт ил.
-- Метка строк — source = 'world:geography/180'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Связи с уже записанными событиями картины мира — ev:rain_falls, ev:sun_heats, ev:water_evaporates, ev:clouds_gather,
-- ev:warm_current_carries_water, ev:sea_water_warms, ev:plants_grow, ev:water_freezes, ev:rivers_flood,
-- ev:river_erodes_bank, ev:egyptian_soil_fertile, ev:winter_mild, ev:air_warms, ev:wind_blows, ev:air_cools.
-- Сведения: Большая российская энциклопедия, статьи «Нил», «Муссон», «Гольфстрим», «Пустыня», «Лес», «Антарктида»,
-- «Климат»; школьные учебники географии.

DELETE FROM rita_relation WHERE source = 'world:geography/180';
DELETE FROM rita_event WHERE source = 'world:geography/180';
DELETE FROM rita_causal WHERE source = 'world:geography/180';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:africa', 'has_part', 'obj:desert', 1, 1, 'kb', 'world:geography/180', 'kb'),
  ('obj:asia', 'has_part', 'obj:mountain', 1, 1, 'kb', 'world:geography/180', 'kb'),
  ('obj:brazil', 'has_part', 'obj:forest', 1, 1, 'kb', 'world:geography/180', 'kb'),
  ('obj:brazil', 'has_part', 'obj:river', 1, 2, 'kb', 'world:geography/180', 'kb'),
  ('obj:russia', 'has_part', 'obj:forest', 1, 1, 'kb', 'world:geography/180', 'kb'),
  ('obj:russia', 'has_part', 'obj:river', 1, 2, 'kb', 'world:geography/180', 'kb'),
  ('obj:china', 'has_part', 'obj:river', 1, 1, 'kb', 'world:geography/180', 'kb'),
  ('obj:india', 'has_part', 'obj:river', 1, 1, 'kb', 'world:geography/180', 'kb'),
  ('obj:japan', 'has_part', 'obj:island', 1, 1, 'kb', 'world:geography/180', 'kb'),
  ('obj:italy', 'has_part', 'obj:mountain', 1, 1, 'kb', 'world:geography/180', 'kb'),
  ('obj:france', 'has_part', 'obj:river', 1, 1, 'kb', 'world:geography/180', 'kb'),
  ('obj:germany', 'has_part', 'obj:river', 1, 1, 'kb', 'world:geography/180', 'kb'),
  ('obj:egypt', 'has_part', 'obj:desert', 1, 1, 'kb', 'world:geography/180', 'kb'),
  ('obj:egypt', 'has_part', 'obj:river', 1, 2, 'kb', 'world:geography/180', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:geo180_nile_flood', 'obj:river', 'sg', 'подниматься/подняться', 'в египет:prep_sg', 0, NULL, 'world:geography/180'),
  ('ev:geo180_monsoon_blows', 'obj:monsoon', 'sg', 'дуть/подуть', 'в индия:prep_sg', 1, NULL, 'world:geography/180'),
  ('ev:geo180_monsoon_brings_rain', 'obj:monsoon', 'sg', 'приносить/принести', 'дождь:acc_pl в индия:acc_sg', 0, NULL, 'world:geography/180'),
  ('ev:geo180_india_rainy_season', 'obj:season', 'sg', 'наступать/наступить', 'в индия:prep_sg', 1, 'дождливый', 'world:geography/180'),
  ('ev:geo180_wind_brings_moisture', 'obj:wind', 'sg', 'приносить/принести', 'влага:acc_sg', 0, NULL, 'world:geography/180'),
  ('ev:geo180_mountains_block_clouds', 'obj:mountain', 'pl', 'задерживать/задержать', 'облако:acc_pl', 0, NULL, 'world:geography/180'),
  ('ev:geo180_gulfstream_warms_europe', 'obj:sea_current', 'sg', 'согревать/согреть', 'берег:acc_pl европа:gen_sg', 0, NULL, 'world:geography/180'),
  ('ev:geo180_sea_softens_climate', 'obj:sea', 'sg', 'смягчать/смягчить', 'климат:acc_sg', 0, NULL, 'world:geography/180'),
  ('ev:geo180_desert_heats', 'obj:desert', 'sg', 'нагреваться/нагреться', '', 0, NULL, 'world:geography/180'),
  ('ev:geo180_forest_holds_soil', 'obj:forest', 'sg', 'удерживать/удержать', 'почва:acc_sg', 0, NULL, 'world:geography/180'),
  ('ev:geo180_river_feeds_forest', 'obj:river', 'sg', 'питать', 'лес:acc_sg', 0, NULL, 'world:geography/180'),
  ('ev:geo180_antarctica_covers_ice', 'obj:antarctica', 'sg', 'покрываться/покрыться', 'лёд:ins_sg', 0, NULL, 'world:geography/180'),
  ('ev:geo180_sea_warms_air', 'obj:sea', 'sg', 'нагревать/нагреть', 'воздух:acc_sg', 0, NULL, 'world:geography/180'),
  ('ev:geo180_mountains_cool_air', 'obj:mountain', 'pl', 'охлаждать/охладить', 'воздух:acc_sg', 0, NULL, 'world:geography/180'),
  ('ev:geo180_river_carries_silt', 'obj:river', 'sg', 'нести/принести', 'ил:acc_sg', 0, NULL, 'world:geography/180');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:rain_falls', 'ev:geo180_nile_flood', 50, 'world:geography/180'),
  ('ev:geo180_nile_flood', 'ev:egyptian_soil_fertile', 1, 'world:geography/180'),
  ('ev:sun_heats', 'ev:geo180_monsoon_blows', 1, 'world:geography/180'),
  ('ev:geo180_monsoon_blows', 'ev:geo180_monsoon_brings_rain', 1, 'world:geography/180'),
  ('ev:geo180_monsoon_brings_rain', 'ev:geo180_india_rainy_season', 1, 'world:geography/180'),
  ('ev:geo180_monsoon_brings_rain', 'ev:rivers_flood', 50, 'world:geography/180'),
  ('ev:water_evaporates', 'ev:geo180_wind_brings_moisture', 1, 'world:geography/180'),
  ('ev:geo180_wind_brings_moisture', 'ev:clouds_gather', 50, 'world:geography/180'),
  ('ev:clouds_gather', 'ev:geo180_mountains_block_clouds', 50, 'world:geography/180'),
  ('ev:warm_current_carries_water', 'ev:geo180_gulfstream_warms_europe', 1, 'world:geography/180'),
  ('ev:geo180_gulfstream_warms_europe', 'ev:winter_mild', 50, 'world:geography/180'),
  ('ev:sea_water_warms', 'ev:geo180_sea_softens_climate', 1, 'world:geography/180'),
  ('ev:geo180_sea_softens_climate', 'ev:winter_mild', 51, 'world:geography/180'),
  ('ev:sun_heats', 'ev:geo180_desert_heats', 2, 'world:geography/180'),
  ('ev:geo180_desert_heats', 'ev:air_warms', 50, 'world:geography/180'),
  ('ev:plants_grow', 'ev:geo180_forest_holds_soil', 1, 'world:geography/180'),
  ('ev:rain_falls', 'ev:geo180_river_feeds_forest', 50, 'world:geography/180'),
  ('ev:geo180_river_feeds_forest', 'ev:plants_grow', 50, 'world:geography/180'),
  ('ev:water_freezes', 'ev:geo180_antarctica_covers_ice', 1, 'world:geography/180'),
  ('ev:sea_water_warms', 'ev:geo180_sea_warms_air', 2, 'world:geography/180'),
  ('ev:geo180_sea_warms_air', 'ev:wind_blows', 50, 'world:geography/180'),
  ('ev:geo180_mountains_cool_air', 'ev:air_cools', 50, 'world:geography/180'),
  ('ev:river_erodes_bank', 'ev:geo180_river_carries_silt', 1, 'world:geography/180'),
  ('ev:geo180_river_carries_silt', 'ev:egyptian_soil_fertile', 2, 'world:geography/180');
