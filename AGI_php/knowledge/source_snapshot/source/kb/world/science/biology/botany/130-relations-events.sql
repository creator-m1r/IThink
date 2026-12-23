-- Ботаника: связи растений со средой и человеком и события их жизни с причинами и следствиями.
-- Где растут деревья, кустарники и травы (lives_in), что они дают (gives), для чего служат людям (used_for);
-- весеннее цветение и опыление, созревание жёлудей и запасы белки, полёт семян одуванчика и клёна, запас воды
-- кактусом, жгучие волоски крапивы, впитывание воды мхом и разворот листьев папоротника.
-- Понятия дорожки уже созданы в файлах 10, 20, 110 и 120, а также в ветви зоологии; здесь они не повторяются.
-- Метка строк — source = 'world:botany/130'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Большая российская энциклопедия, статьи «Дуб», «Клён», «Липа», «Ель», «Сосна», «Берёза», «Осина»,
-- «Рябина», «Черёмуха», «Ива», «Малина», «Земляника», «Смородина», «Черника», «Шиповник», «Кактусы», «Крапива»,
-- «Мхи», «Папоротники», «Одуванчик»; учебник биологии для 5–6 класса, разделы о растениях, их местах обитания и
-- приспособлениях; учебник биологии для 6 класса, раздел о цветении и опылении.
-- Связи указывают типичные места роста и возможное использование, а не единственные: растение может встречаться и
-- вне названного места, а урожай и свойства зависят от вида, погоды и ухода.

DELETE FROM rita_relation WHERE source = 'world:botany/130';
DELETE FROM rita_event WHERE source = 'world:botany/130';
DELETE FROM rita_causal WHERE source = 'world:botany/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:oak', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:maple', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:linden', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:aspen', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:birch', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:rowan', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:bird_cherry', 'lives_in', 'obj:river', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:pine', 'lives_in', 'obj:taiga', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:spruce', 'lives_in', 'obj:taiga', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:willow', 'lives_in', 'obj:river', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:fern', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:moss', 'lives_in', 'obj:tundra', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:strawberry', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:raspberry', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:currant', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:bilberry', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:rosehip', 'lives_in', 'obj:forest', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:cactus', 'lives_in', 'obj:desert', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:dandelion', 'lives_in', 'obj:field', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:cornflower', 'lives_in', 'obj:field', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:plantain', 'lives_in', 'obj:field', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:tulip', 'lives_in', 'obj:steppe', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:daisy', 'lives_in', 'obj:field', NULL, 1, 'kb', 'world:botany/130', 'kb'),

  ('obj:sunflower', 'gives', 'obj:seed', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:raspberry', 'gives', 'obj:berry', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:strawberry', 'gives', 'obj:berry', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:currant', 'gives', 'obj:berry', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:bilberry', 'gives', 'obj:berry', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:cranberry', 'gives', 'obj:berry', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:rosehip', 'gives', 'obj:fruit', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:rowan', 'gives', 'obj:fruit', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:bird_cherry', 'gives', 'obj:fruit', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:oak', 'gives', 'obj:acorn', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:maple', 'gives', 'obj:seed', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:pine', 'gives', 'obj:seed', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:spruce', 'gives', 'obj:seed', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:dandelion', 'gives', 'obj:seed', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:linden', 'gives', 'obj:seed', NULL, 1, 'kb', 'world:botany/130', 'kb'),

  ('obj:willow', 'used_for', 'act:weave', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:bamboo', 'used_for', 'act:weave', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:linden', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:nettle', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:rosehip', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:currant', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:bilberry', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:botany/130', 'kb'),
  ('obj:cranberry', 'used_for', 'act:cook_food', NULL, 1, 'kb', 'world:botany/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:botany130_bee_pollinates_flower', 'obj:bee', 'sg', 'опылять/опылить', 'цветок:acc_sg', 0, NULL, 'world:botany/130'),
  ('ev:botany130_apple_tree_blooms', 'obj:apple_tree', 'sg', 'цвести/зацвести', '', 0, NULL, 'world:botany/130'),
  ('ev:botany130_linden_blooms', 'obj:linden', 'sg', 'цвести/зацвести', '', 0, NULL, 'world:botany/130'),
  ('ev:botany130_strawberry_blooms', 'obj:strawberry', 'sg', 'цвести/зацвести', '', 0, NULL, 'world:botany/130'),
  ('ev:botany130_dandelion_seeds_fly', 'obj:seed', 'pl', 'разлетаться/разлететься', 'от ветер:gen_sg', 0, NULL, 'world:botany/130'),
  ('ev:botany130_maple_drops_seeds', 'obj:maple', 'sg', 'ронять/уронить', 'семя:acc_pl', 0, NULL, 'world:botany/130'),
  ('ev:botany130_acorns_ripen', 'obj:acorn', 'pl', 'созревать/созреть', '', 0, NULL, 'world:botany/130'),
  ('ev:botany130_cactus_stores_water', 'obj:cactus', 'sg', 'запасать', 'вода:acc_sg', 0, NULL, 'world:botany/130'),
  ('ev:botany130_cactus_stays_alive', 'obj:cactus', 'sg', 'оставаться/остаться', 'живой:ins_sg_m', 0, 'живой', 'world:botany/130'),
  ('ev:botany130_human_touches_nettle', 'obj:human', 'sg', 'трогать/тронуть', 'крапива:acc_sg', 0, NULL, 'world:botany/130'),
  ('ev:botany130_nettle_stings_skin', 'obj:nettle', 'sg', 'обжигать/обжечь', 'кожа:acc_sg', 0, NULL, 'world:botany/130'),
  ('ev:botany130_skin_reddens', 'obj:skin', 'sg', 'краснеть/покраснеть', '', 0, 'красный', 'world:botany/130'),
  ('ev:botany130_moss_absorbs_water', 'obj:moss', 'sg', 'впитывать/впитать', 'вода:acc_sg', 0, NULL, 'world:botany/130'),
  ('ev:botany130_moss_stays_wet', 'obj:moss', 'sg', 'оставаться/остаться', 'влажный:ins_sg_m', 0, 'влажный', 'world:botany/130'),
  ('ev:botany130_fern_unfurls', 'obj:fern', 'sg', 'разворачивать/развернуть', 'лист:acc_pl', 0, NULL, 'world:botany/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:spring_comes', 'ev:botany130_apple_tree_blooms', 1, 'world:botany/130'),
  ('ev:botany130_apple_tree_blooms', 'ev:botany130_bee_pollinates_flower', 1, 'world:botany/130'),
  ('ev:spring_comes', 'ev:botany130_linden_blooms', 2, 'world:botany/130'),
  ('ev:spring_comes', 'ev:botany130_strawberry_blooms', 3, 'world:botany/130'),
  ('ev:wind_blows', 'ev:botany130_dandelion_seeds_fly', 1, 'world:botany/130'),
  ('ev:botany130_dandelion_seeds_fly', 'ev:seed_falls', 1, 'world:botany/130'),
  ('ev:autumn_comes', 'ev:botany130_maple_drops_seeds', 1, 'world:botany/130'),
  ('ev:botany130_maple_drops_seeds', 'ev:seed_falls', 2, 'world:botany/130'),
  ('ev:summer_comes', 'ev:botany130_acorns_ripen', 1, 'world:botany/130'),
  ('ev:botany130_cactus_stores_water', 'ev:botany130_cactus_stays_alive', 1, 'world:botany/130'),
  ('ev:botany130_human_touches_nettle', 'ev:botany130_nettle_stings_skin', 1, 'world:botany/130'),
  ('ev:botany130_nettle_stings_skin', 'ev:botany130_skin_reddens', 1, 'world:botany/130'),
  ('ev:botany130_moss_absorbs_water', 'ev:botany130_moss_stays_wet', 1, 'world:botany/130'),
  ('ev:spring_comes', 'ev:botany130_fern_unfurls', 4, 'world:botany/130'),
  ('ev:botany130_fern_unfurls', 'ev:leaf_unfolds', 1, 'world:botany/130');
