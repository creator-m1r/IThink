-- Биология: события жизни и их причины — прорастание семени, рост к свету, опыление цветка пчелой и созревание плодов,
-- линька животных весной и сон медведя зимой, охота хищника и бегство травоядных, размножение бактерий в тепле и
-- скисание молока, выделение кислорода растениями, всасывание воды корнем, увядание при недостатке воды и вскармливание
-- детёнышей молоком.
-- Метка строк — source = 'world:biology/30'.
-- Источники: Campbell Biology, разделы о прорастании, фототропизме и размножении цветковых; БРЭ, статьи «Линька», «Спячка».
-- Связи описывают возможные процессы, а не достаточные условия: прорастанию также нужны кислород и отсутствие покоя;
-- опыление не всегда приводит к оплодотворению, а сезонные реакции зависят от вида и условий среды.

DELETE FROM rita_event WHERE source = 'world:biology/30';
DELETE FROM rita_causal WHERE source = 'world:biology/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:seed_gets_water', 'obj:seed', 'sg', 'получать/получить', 'вода:acc_sg в тепло:prep_sg', 0, NULL, 'world:biology/30'),
  ('ev:seed_sprouts', 'obj:seed', 'sg', 'прорастать/прорасти', '', 0, NULL, 'world:biology/30'),
  ('ev:plant_reaches_light', 'obj:plant', 'pl', 'тянуться', 'к свет:dat_sg', 0, NULL, 'world:biology/30'),
  ('ev:bee_visits_flower', 'word:пчела', 'sg', 'переносить/перенести', 'пыльца:acc_sg на цветок:acc_sg', 0, NULL, 'world:biology/30'),
  ('ev:flower_pollinated', 'obj:flower', 'sg', 'опыляться/опылиться', 'пчела:ins_sg', 0, NULL, 'world:biology/30'),
  ('ev:flower_fertilized', 'obj:flower', 'sg', 'оплодотворяться/оплодотвориться', '', 0, NULL, 'world:biology/30'),
  ('ev:animal_sheds_spring', 'obj:animal', 'pl', 'линять/полинять', 'весной', 0, NULL, 'world:biology/30'),
  ('ev:bear_sleeps_winter', 'word:медведь', 'sg', 'засыпать/заснуть', 'зимой', 0, NULL, 'world:biology/30'),
  ('ev:predator_hunts', 'obj:predator', 'sg', 'охотиться', '', 0, NULL, 'world:biology/30'),
  ('ev:herbivores_run_away', 'obj:herbivore', 'pl', 'убегать/убежать', '', 0, NULL, 'world:biology/30'),
  ('ev:bacteria_multiply_warm', 'obj:bacteria', 'pl', 'размножаться', 'в тепло:prep_sg', 0, NULL, 'world:biology/30'),
  ('ev:plants_release_oxygen', 'obj:plant', 'pl', 'выделять/выделить', 'кислород:acc_sg', 0, NULL, 'world:biology/30'),
  ('ev:roots_absorb_water', 'obj:root', 'pl', 'всасывать/всосать', 'вода:acc_sg', 0, NULL, 'world:biology/30'),
  ('ev:plant_lacks_water', 'obj:plant', 'pl', 'терять/потерять', 'много вода:gen_sg', 0, NULL, 'world:biology/30'),
  ('ev:plant_wilts_autumn', 'obj:plant', 'pl', 'вянуть/завянуть', '', 0, 'вялый', 'world:biology/30'),
  ('ev:young_born', 'word:детёныш', 'pl', 'рождаться/родиться', '', 0, NULL, 'world:biology/30'),
  ('ev:mammal_feeds_milk', 'obj:mammal', 'sg', 'кормить/накормить', 'детёныш:acc_sg молоко:ins_sg', 0, NULL, 'world:biology/30'),
  ('ev:young_grow', 'word:детёныш', 'pl', 'расти', '', 0, NULL, 'world:biology/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:seed_gets_water', 'ev:seed_sprouts', 1, 'world:biology/30'),
  ('ev:seed_sprouts', 'ev:plants_grow', 1, 'world:biology/30'),
  ('ev:sun_shines', 'ev:plant_reaches_light', 1, 'world:biology/30'),
  ('ev:bee_visits_flower', 'ev:flower_pollinated', 1, 'world:biology/30'),
  ('ev:flower_pollinated', 'ev:flower_fertilized', 1, 'world:biology/30'),
  ('ev:flower_fertilized', 'ev:fruits_ripen', 1, 'world:biology/30'),
  ('ev:spring_comes', 'ev:animal_sheds_spring', 1, 'world:biology/30'),
  ('ev:winter_comes', 'ev:bear_sleeps_winter', 4, 'world:biology/30'),
  ('ev:predator_hunts', 'ev:herbivores_run_away', 1, 'world:biology/30'),
  ('ev:milk_warm', 'ev:bacteria_multiply_warm', 1, 'world:biology/30'),
  ('ev:bacteria_multiply_warm', 'ev:milk_sours', 1, 'world:biology/30'),
  ('ev:sun_shines', 'ev:plants_release_oxygen', 1, 'world:biology/30'),
  ('ev:roots_absorb_water', 'ev:plants_grow', 2, 'world:biology/30'),
  ('ev:plant_lacks_water', 'ev:plant_wilts_autumn', 1, 'world:biology/30'),
  ('ev:young_born', 'ev:mammal_feeds_milk', 1, 'world:biology/30'),
  ('ev:mammal_feeds_milk', 'ev:young_grow', 1, 'world:biology/30');
