-- Зоология: связи и события природы России — сезонные причины в жизни зверей, птиц, рыб и растений.
-- Осень и лето вызывают созревание ягод и кедровых орехов; орехи кормят соболя и бурундука, запасы помогают
-- бурундуку пережить зиму; зима заставляет глухаря ночевать под снегом, снегиря и синицу — держаться ближе к людям,
-- лося — кормиться корой; весной просыпается медведь, токует глухарь и нерестится осётр; тигр охотится на кабана,
-- и кабан убегает; белый медведь охотится на тюленя по льду.
-- Метка строк — world:zoology/130. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Понятия дорожки уже созданы в файлах 70, 110 и 120; здесь только события, их причины и связи к ним.
-- Сведения: Большая российская энциклопедия (статьи «Соболь», «Бурундук», «Кедр», «Глухарь», «Клюква»,
-- «Брусника», «Морошка», «Черника», «Голубика», «Снегирь», «Синица», «Осетровые», «Тигр», «Белый медведь»,
-- «Лось»), учебник биологии, разделы о млекопитающих, птицах, рыбах и растениях.

DELETE FROM rita_event WHERE source = 'world:zoology/130';
DELETE FROM rita_causal WHERE source = 'world:zoology/130';
DELETE FROM rita_relation WHERE source = 'world:zoology/130';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:cedar_gives_nuts', 'obj:cedar', 'sg', 'давать/дать', 'орех:acc_pl', 0, NULL, 'world:zoology/130'),
  ('ev:sable_feeds_on_nuts', 'obj:sable', 'sg', 'есть/съесть', 'орех:acc_pl', 0, NULL, 'world:zoology/130'),
  ('ev:chipmunk_stores_nuts', 'obj:chipmunk', 'sg', 'запасать', 'орех:acc_pl', 0, NULL, 'world:zoology/130'),
  ('ev:chipmunk_survives_winter', 'obj:chipmunk', 'sg', 'переживать/пережить', 'зима:acc_sg', 0, NULL, 'world:zoology/130'),
  ('ev:capercaillie_nights_under_snow', 'obj:capercaillie', 'sg', 'ночевать/переночевать', 'под снег:ins_sg', 0, NULL, 'world:zoology/130'),
  ('ev:capercaillie_lek', 'obj:capercaillie', 'sg', 'токовать', '', 0, NULL, 'world:zoology/130'),
  ('ev:bear_wakes_spring', 'obj:bear', 'sg', 'просыпаться/проснуться', '', 0, NULL, 'world:zoology/130'),
  ('ev:cranberry_ripens', 'obj:cranberry', 'sg', 'созревать/созреть', '', 0, NULL, 'world:zoology/130'),
  ('ev:lingonberry_ripens', 'obj:lingonberry', 'sg', 'созревать/созреть', '', 0, NULL, 'world:zoology/130'),
  ('ev:cloudberry_ripens', 'obj:cloudberry', 'sg', 'созревать/созреть', '', 0, NULL, 'world:zoology/130'),
  ('ev:bilberry_ripens', 'obj:bilberry', 'sg', 'созревать/созреть', '', 0, NULL, 'world:zoology/130'),
  ('ev:blueberry_ripens', 'obj:blueberry', 'sg', 'созревать/созреть', '', 0, NULL, 'world:zoology/130'),
  ('ev:bullfinch_flies_to_town', 'obj:bullfinch', 'sg', 'прилетать/прилететь', 'в город:acc_sg', 0, NULL, 'world:zoology/130'),
  ('ev:tit_flies_to_feeder', 'obj:tit', 'sg', 'прилетать/прилететь', 'к кормушка:dat_sg', 0, NULL, 'world:zoology/130'),
  ('ev:sturgeon_spawns', 'obj:sturgeon', 'sg', 'нереститься', '', 0, NULL, 'world:zoology/130'),
  ('ev:polar_bear_hunts_seal', 'obj:polar_bear', 'sg', 'охотиться', 'на тюлень:acc_sg', 0, NULL, 'world:zoology/130'),
  ('ev:amur_tiger_hunts_boar', 'obj:amur_tiger', 'sg', 'охотиться', 'на кабан:acc_sg', 0, NULL, 'world:zoology/130'),
  ('ev:boar_runs_away', 'obj:boar', 'sg', 'убегать/убежать', 'от тигр:gen_sg', 0, NULL, 'world:zoology/130'),
  ('ev:moose_eats_bark', 'obj:moose', 'sg', 'есть/съесть', 'кора:acc_sg', 0, NULL, 'world:zoology/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:autumn_comes', 'ev:cedar_gives_nuts', 1, 'world:zoology/130'),
  ('ev:cedar_gives_nuts', 'ev:sable_feeds_on_nuts', 1, 'world:zoology/130'),
  ('ev:cedar_gives_nuts', 'ev:chipmunk_stores_nuts', 2, 'world:zoology/130'),
  ('ev:chipmunk_stores_nuts', 'ev:chipmunk_survives_winter', 1, 'world:zoology/130'),
  ('ev:winter_comes', 'ev:capercaillie_nights_under_snow', 8, 'world:zoology/130'),
  ('ev:spring_comes', 'ev:capercaillie_lek', 8, 'world:zoology/130'),
  ('ev:spring_comes', 'ev:bear_wakes_spring', 9, 'world:zoology/130'),
  ('ev:autumn_comes', 'ev:cranberry_ripens', 9, 'world:zoology/130'),
  ('ev:autumn_comes', 'ev:lingonberry_ripens', 10, 'world:zoology/130'),
  ('ev:summer_comes', 'ev:cloudberry_ripens', 2, 'world:zoology/130'),
  ('ev:summer_comes', 'ev:bilberry_ripens', 3, 'world:zoology/130'),
  ('ev:summer_comes', 'ev:blueberry_ripens', 4, 'world:zoology/130'),
  ('ev:winter_comes', 'ev:bullfinch_flies_to_town', 9, 'world:zoology/130'),
  ('ev:winter_comes', 'ev:tit_flies_to_feeder', 10, 'world:zoology/130'),
  ('ev:spring_comes', 'ev:sturgeon_spawns', 10, 'world:zoology/130'),
  ('ev:ice_forms', 'ev:polar_bear_hunts_seal', 1, 'world:zoology/130'),
  ('ev:amur_tiger_hunts_boar', 'ev:boar_runs_away', 1, 'world:zoology/130'),
  ('ev:winter_comes', 'ev:moose_eats_bark', 11, 'world:zoology/130');

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:cedar', 'lives_in', 'obj:taiga', NULL, 1, 'kb', 'world:zoology/130', 'kb'),
  ('obj:larch', 'lives_in', 'obj:taiga', NULL, 1, 'kb', 'world:zoology/130', 'kb'),
  ('obj:lingonberry', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:zoology/130', 'kb'),
  ('obj:lingonberry', 'lives_in', 'obj:tundra', NULL, 2, 'kb', 'world:zoology/130', 'kb'),
  ('obj:cranberry', 'lives_in', 'obj:tundra', NULL, 1, 'kb', 'world:zoology/130', 'kb'),
  ('obj:cloudberry', 'lives_in', 'obj:tundra', NULL, 1, 'kb', 'world:zoology/130', 'kb'),
  ('obj:sable', 'lives_in', 'obj:forest', NULL, 2, 'kb', 'world:zoology/130', 'kb'),
  ('obj:sturgeon', 'lives_in', 'obj:sea', NULL, 2, 'kb', 'world:zoology/130', 'kb');
