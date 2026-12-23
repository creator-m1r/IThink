-- Биология: события групп живого и их причины — теплорегуляция теплокровных и холоднокровных животных, поведение
-- холоднокровных на солнце и в холоде, зимовка земноводных, сохранение хвои хвойными и сбрасывание листьев
-- лиственными деревьями, отмирание травянистых растений осенью, зимовка древесных растений, питание автотрофов и
-- гетеротрофов, жизнь паразита в организме хозяина, рост многоклеточного организма делением клеток.
-- Метка строк — source = 'world:biology/130'.
-- Источники: Большая российская энциклопедия, статьи «Теплокровные животные», «Холоднокровные животные»,
-- «Зимовка животных», «Хвойные растения», «Лиственные леса», «Травянистые растения», «Паразитизм»; учебник биологии,
-- 6–7 класс, разделы о теплорегуляции животных, зимних изменениях в жизни растений и питании организмов.
-- Связи описывают возможные процессы, а не достаточные условия: сроки и глубина зимнего покоя зависят от вида и
-- погоды, а сохранение хвои и сбрасывание листьев — от группы растения.

DELETE FROM rita_event WHERE source = 'world:biology/130';
DELETE FROM rita_causal WHERE source = 'world:biology/130';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:warmblooded_keep_warm_in_frost', 'obj:warm_blooded', 'pl', 'сохранять/сохранить', 'температура:acc_sg на мороз:prep_sg', 0, 'тёплый', 'world:biology/130'),
  ('ev:warmblooded_active_winter', 'obj:warm_blooded', 'pl', 'двигаться', 'зимой', 0, 'активный', 'world:biology/130'),
  ('ev:bird_stays_active_winter', 'obj:bird', 'pl', 'переживать/пережить', 'зима:acc_sg', 0, 'активный', 'world:biology/130'),
  ('ev:coldblooded_warm_in_sun', 'obj:cold_blooded', 'pl', 'греться', 'на солнце:prep_sg', 0, 'тёплый', 'world:biology/130'),
  ('ev:lizard_basks_in_sun', 'obj:lizard', 'sg', 'греться', 'на солнце:prep_sg', 0, 'тёплый', 'world:biology/130'),
  ('ev:coldblooded_becomes_active', 'obj:cold_blooded', 'pl', 'двигаться', 'в тепло:prep_sg', 0, 'активный', 'world:biology/130'),
  ('ev:coldblooded_slow_in_cold', 'obj:cold_blooded', 'pl', 'замирать', 'в холод:prep_sg', 0, NULL, 'world:biology/130'),
  ('ev:coldblooded_cools_winter', 'obj:cold_blooded', 'pl', 'охлаждаться', 'зимой', 0, 'холодный', 'world:biology/130'),
  ('ev:frog_hibernates_winter', 'obj:frog', 'sg', 'засыпать/заснуть', 'зимой', 0, NULL, 'world:biology/130'),
  ('ev:conifer_keeps_needles_winter', 'obj:conifer', 'pl', 'сохранять/сохранить', 'хвоя:acc_sg зимой', 0, 'зелёный', 'world:biology/130'),
  ('ev:deciduous_tree_sheds_leaves', 'obj:deciduous_tree', 'pl', 'сбрасывать/сбросить', 'лист:acc_pl', 0, 'голый', 'world:biology/130'),
  ('ev:herbaceous_plant_dies_back_autumn', 'obj:herbaceous_plant', 'pl', 'отмирать', 'осенью', 0, 'увядший', 'world:biology/130'),
  ('ev:woody_plant_survives_winter', 'obj:woody_plant', 'pl', 'переживать/пережить', 'зима:acc_sg', 0, 'живой', 'world:biology/130'),
  ('ev:autotroph_makes_food_in_light', 'obj:autotroph', 'pl', 'образовывать/образовать', 'вещество:acc_pl на свет:prep_sg', 0, NULL, 'world:biology/130'),
  ('ev:heterotroph_gets_ready_food', 'obj:heterotroph', 'pl', 'получать/получить', 'пища:acc_sg из среда:gen_sg', 0, NULL, 'world:biology/130'),
  ('ev:parasite_lives_in_host', 'obj:parasite', 'sg', 'жить', 'в организм:prep_sg', 0, NULL, 'world:biology/130'),
  ('ev:multicellular_grows_by_division', 'obj:multicellular', 'pl', 'расти', '', 0, NULL, 'world:biology/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:winter_comes', 'ev:warmblooded_keep_warm_in_frost', 21, 'world:biology/130'),
  ('ev:warmblooded_keep_warm_in_frost', 'ev:warmblooded_active_winter', 1, 'world:biology/130'),
  ('ev:winter_comes', 'ev:bird_stays_active_winter', 22, 'world:biology/130'),
  ('ev:sun_shines', 'ev:coldblooded_warm_in_sun', 1, 'world:biology/130'),
  ('ev:coldblooded_warm_in_sun', 'ev:coldblooded_becomes_active', 1, 'world:biology/130'),
  ('ev:sun_shines', 'ev:lizard_basks_in_sun', 2, 'world:biology/130'),
  ('ev:lizard_basks_in_sun', 'ev:coldblooded_becomes_active', 2, 'world:biology/130'),
  ('ev:winter_comes', 'ev:coldblooded_slow_in_cold', 23, 'world:biology/130'),
  ('ev:winter_comes', 'ev:coldblooded_cools_winter', 24, 'world:biology/130'),
  ('ev:winter_comes', 'ev:frog_hibernates_winter', 25, 'world:biology/130'),
  ('ev:winter_comes', 'ev:conifer_keeps_needles_winter', 26, 'world:biology/130'),
  ('ev:autumn_comes', 'ev:deciduous_tree_sheds_leaves', 21, 'world:biology/130'),
  ('ev:autumn_comes', 'ev:herbaceous_plant_dies_back_autumn', 22, 'world:biology/130'),
  ('ev:winter_comes', 'ev:woody_plant_survives_winter', 27, 'world:biology/130'),
  ('ev:sun_shines', 'ev:autotroph_makes_food_in_light', 1, 'world:biology/130'),
  ('ev:autotroph_makes_food_in_light', 'ev:plants_grow', 1, 'world:biology/130'),
  ('ev:heterotroph_gets_ready_food', 'ev:cell_gets_energy80', 1, 'world:biology/130'),
  ('ev:parasite_lives_in_host', 'ev:immune_cell_recognizes80', 1, 'world:biology/130'),
  ('ev:cell_divides80', 'ev:multicellular_grows_by_division', 1, 'world:biology/130');
