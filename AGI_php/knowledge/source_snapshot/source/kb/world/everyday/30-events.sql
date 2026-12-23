-- Быт: повседневные события и причинные связи — хранение продуктов, приготовление еды,
-- стирка, уборка, уход за зубами и одежда по погоде.
-- Метка строк — source = 'world:everyday/30'. Источник: бытовые процессы описаны
-- нейтрально по общим сведениям из школьных учебников естествознания и бытовой техники.

DELETE FROM rita_event WHERE source = 'world:everyday/30';
DELETE FROM rita_causal WHERE source = 'world:everyday/30';
DELETE FROM rita_domain_member WHERE source = 'world:everyday/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:fridge_cools', 'obj:fridge', 'sg', 'охлаждать', 'продукт:acc_pl', 0, NULL, 'world:everyday/30'),
  ('ev:food_stays_fresh', 'word:продукты', 'pl', 'оставаться', '', 0, 'свежий', 'world:everyday/30'),
  ('ev:stove_heats_pot', 'obj:stove', 'sg', 'нагревать', 'кастрюля:acc_sg', 0, NULL, 'world:everyday/30'),
  ('ev:laundry_washed', 'word:бельё', 'sg', 'стирать', '', 0, NULL, 'world:everyday/30'),
  ('ev:clothes_clean', 'obj:clothing', 'sg', 'становиться', 'чистый:ins_sg_f', 0, 'чистый', 'world:everyday/30'),
  ('ev:child_eats_sweets', 'obj:child', 'sg', 'есть', '', 0, NULL, 'world:everyday/30'),
  ('ev:child_skips_brushing', 'obj:child', 'sg', 'пропускать', 'чистка:acc_sg', 0, NULL, 'world:everyday/30'),
  ('ev:teeth_decay', 'word:зубы', 'pl', 'портиться', '', 0, 'плохой', 'world:everyday/30'),
  ('ev:soap_washes_microbes', 'obj:soap', 'sg', 'смывать', 'микроб:acc_pl', 0, NULL, 'world:everyday/30'),
  ('ev:brush_cleans_teeth', 'obj:toothbrush', 'sg', 'чистить', 'зуб:acc_pl', 0, NULL, 'world:everyday/30'),
  ('ev:microbes_removed', 'obj:microbe', 'pl', 'смываться', '', 0, NULL, 'world:everyday/30'),
  ('ev:vacuum_cleans', 'obj:vacuum_cleaner', 'sg', 'убирать', 'пыль:acc_sg', 0, NULL, 'world:everyday/30'),
  ('ev:floor_clean', 'word:пол', 'sg', 'становиться', 'чистый:ins_sg_m', 0, 'чистый', 'world:everyday/30'),
  ('ev:iron_smooths_clothes', 'obj:clothes_iron', 'sg', 'разглаживать', 'одежда:acc_sg', 0, NULL, 'world:everyday/30'),
  ('ev:recipe_guides_cooking', 'obj:recipe', 'sg', 'помогать', 'готовить:inf', 0, NULL, 'world:everyday/30'),
  ('ev:human_buys_food', 'obj:human', 'sg', 'покупать', 'продукт:acc_pl', 0, NULL, 'world:everyday/30'),
  ('ev:human_puts_on_jacket', 'obj:human', 'sg', 'надевать', 'куртка:acc_sg', 0, NULL, 'world:everyday/30'),
  ('ev:dishes_washed', 'word:посуда', 'sg', 'мыть', '', 0, NULL, 'world:everyday/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:fridge_cools', 'ev:food_stays_fresh', 1, 'world:everyday/30'),
  ('ev:food_stays_fresh', 'ev:milk_sours', 1, 'world:everyday/30'),
  ('ev:stove_heats_pot', 'ev:water_boils', 1, 'world:everyday/30'),
  ('ev:water_boils', 'ev:soup_cooks', 3, 'world:everyday/30'),
  ('ev:laundry_washed', 'ev:clothes_clean', 1, 'world:everyday/30'),
  ('ev:child_eats_sweets', 'ev:teeth_decay', 1, 'world:everyday/30'),
  ('ev:child_skips_brushing', 'ev:teeth_decay', 2, 'world:everyday/30'),
  ('ev:soap_washes_microbes', 'ev:microbes_removed', 1, 'world:everyday/30'),
  ('ev:brush_cleans_teeth', 'ev:microbes_removed', 2, 'world:everyday/30'),
  ('ev:vacuum_cleans', 'ev:floor_clean', 1, 'world:everyday/30'),
  ('ev:iron_smooths_clothes', 'ev:clothes_clean', 2, 'world:everyday/30'),
  ('ev:recipe_guides_cooking', 'ev:cook_cooks', 1, 'world:everyday/30'),
  ('ev:human_buys_food', 'ev:human_eats', 1, 'world:everyday/30'),
  ('ev:human_cold', 'ev:human_puts_on_jacket', 1, 'world:everyday/30'),
  ('ev:human_puts_on_jacket', 'ev:human_dresses', 2, 'world:everyday/30'),
  ('ev:dishes_washed', 'ev:clothes_clean', 3, 'world:everyday/30'),
  ('ev:laundry_washed', 'ev:iron_smooths_clothes', 2, 'world:everyday/30'),
  ('ev:human_eats', 'ev:dishes_washed', 1, 'world:everyday/30');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:everyday', 'obj:fridge', 'world:everyday/30'),
  ('dom:everyday', 'obj:stove', 'world:everyday/30'),
  ('dom:everyday', 'obj:washer', 'world:everyday/30'),
  ('dom:everyday', 'obj:soap', 'world:everyday/30'),
  ('dom:everyday', 'obj:toothbrush', 'world:everyday/30'),
  ('dom:everyday', 'obj:vacuum_cleaner', 'world:everyday/30'),
  ('dom:everyday', 'obj:clothes_iron', 'world:everyday/30'),
  ('dom:everyday', 'obj:recipe', 'world:everyday/30'),
  ('dom:everyday', 'obj:shop', 'world:everyday/30'),
  ('dom:everyday', 'obj:jacket', 'world:everyday/30');
