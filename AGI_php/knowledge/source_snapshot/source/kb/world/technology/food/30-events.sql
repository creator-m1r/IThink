-- Пищевое производство: события технологических линий и причинные связи между ними.
-- Метка строк — source = 'world:food/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: Большая российская энциклопедия, статьи «Пастеризация», «Стерилизация», «Сепаратор»,
-- «Гомогенизация», «Кефир», «Сыр»; учебники «Технология молока и молочных продуктов» и «Технология
-- хлебопекарного производства», разделы о тепловой обработке, сепарировании, брожении и выпечке.

DELETE FROM rita_event WHERE source = 'world:food/30';
DELETE FROM rita_causal WHERE source = 'world:food/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:food_plant_accepts_milk', 'obj:dairy_plant', 'sg', 'принимать/принять', 'молоко:acc_sg', 0, NULL, 'world:food/30'),
  ('ev:food_cooler_cools', 'obj:cooler', 'sg', 'охлаждать/охладить', 'молоко:acc_sg', 0, NULL, 'world:food/30'),
  ('ev:food_bacteria_slow', 'obj:bacteria', 'pl', 'размножаться', 'медленно', 0, NULL, 'world:food/30'),
  ('ev:food_separator_spins', 'obj:separator', 'sg', 'вращаться', '', 0, NULL, 'world:food/30'),
  ('ev:food_separation_separates', 'obj:separation', 'sg', 'разделять/разделить', 'молоко:acc_sg', 0, NULL, 'world:food/30'),
  ('ev:food_cream_separates', 'obj:cream', 'pl', 'отделяться/отделиться', 'от молоко:gen_sg', 0, NULL, 'world:food/30'),
  ('ev:food_homogenizer_presses', 'obj:homogenizer', 'sg', 'продавливать/продавить', 'молоко:acc_sg', 0, NULL, 'world:food/30'),
  ('ev:food_homogenization_crushes', 'obj:homogenization', 'sg', 'измельчать/измельчить', 'капля:acc_pl жир:gen_sg', 0, NULL, 'world:food/30'),
  ('ev:food_milk_homogeneous', 'obj:milk', 'sg', 'становиться/стать', 'однородный:ins_sg_m', 0, 'однородный', 'world:food/30'),
  ('ev:food_fermentation_sours', 'obj:fermentation', 'sg', 'сквашивать/сквасить', 'молоко:acc_sg', 0, NULL, 'world:food/30'),
  ('ev:food_kefir_forms', 'obj:kefir', 'sg', 'получаться/получиться', 'из молоко:gen_sg', 0, NULL, 'world:food/30'),
  ('ev:food_yogurt_forms', 'obj:yogurt', 'sg', 'получаться/получиться', 'из молоко:gen_sg', 0, NULL, 'world:food/30'),
  ('ev:food_milk_curdles', 'obj:milk', 'sg', 'свёртываться/свернуться', '', 0, NULL, 'world:food/30'),
  ('ev:food_cottage_cheese_forms', 'obj:cottage_cheese', 'sg', 'получаться/получиться', 'из молоко:gen_sg', 0, NULL, 'world:food/30'),
  ('ev:food_cheese_forms', 'obj:cheese', 'sg', 'получаться/получиться', 'из молоко:gen_sg', 0, NULL, 'world:food/30'),
  ('ev:food_cheese_ripens', 'obj:cheese', 'sg', 'созревать/созреть', '', 0, NULL, 'world:food/30'),
  ('ev:food_cream_churns', 'obj:cream', 'pl', 'сбиваться/сбиться', '', 0, NULL, 'world:food/30'),
  ('ev:food_butter_forms', 'obj:butter', 'sg', 'получаться/получиться', 'из сливки:gen_pl', 0, NULL, 'world:food/30'),
  ('ev:food_mill_grinds', 'obj:mill', 'sg', 'молоть/смолоть', 'зерно:acc_sg', 0, NULL, 'world:food/30'),
  ('ev:food_flour_forms', 'obj:flour', 'sg', 'получаться/получиться', 'из зерно:gen_sg', 0, NULL, 'world:food/30'),
  ('ev:food_dough_mixer_kneads', 'obj:dough_mixer', 'sg', 'замешивать/замесить', 'тесто:acc_sg', 0, NULL, 'world:food/30'),
  ('ev:food_dough_proofs', 'obj:dough', 'sg', 'подходить/подойти', '', 0, NULL, 'world:food/30'),
  ('ev:food_dough_rises', 'obj:dough', 'sg', 'подниматься/подняться', '', 0, NULL, 'world:food/30'),
  ('ev:food_proofing_raises', 'obj:proofing', 'sg', 'поднимать/поднять', 'тесто:acc_sg', 0, NULL, 'world:food/30'),
  ('ev:food_oven_bakes', 'obj:baking_oven', 'sg', 'выпекать/выпечь', 'хлеб:acc_sg', 0, NULL, 'world:food/30'),
  ('ev:food_pasteurization_heats', 'obj:pasteurization', 'sg', 'нагревать/нагреть', 'молоко:acc_sg', 0, NULL, 'world:food/30'),
  ('ev:food_bacteria_die', 'obj:bacteria', 'pl', 'гибнуть/погибнуть', '', 0, NULL, 'world:food/30'),
  ('ev:food_milk_keeps', 'obj:milk', 'sg', 'храниться', 'дольше', 0, NULL, 'world:food/30'),
  ('ev:food_sterilization_kills', 'obj:sterilization', 'sg', 'убивать/убить', 'бактерия:acc_pl', 0, NULL, 'world:food/30'),
  ('ev:food_packaging_protects', 'obj:packaging_machine', 'sg', 'защищать/защитить', 'продукт:acc_sg', 0, NULL, 'world:food/30'),
  ('ev:food_product_fresh', 'word:продукт', 'sg', 'оставаться/остаться', '', 0, 'свежий', 'world:food/30'),
  ('ev:food_pump_moves', 'obj:pump', 'sg', 'перекачивать/перекачать', 'молоко:acc_sg', 0, NULL, 'world:food/30'),
  ('ev:food_milk_flows', 'obj:milk', 'sg', 'течь', 'по трубопровод:dat_sg', 0, NULL, 'world:food/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:food_plant_accepts_milk', 'ev:food_cooler_cools', 1, 'world:food/30'),
  ('ev:food_cooler_cools', 'ev:food_bacteria_slow', 1, 'world:food/30'),
  ('ev:food_separator_spins', 'ev:food_cream_separates', 1, 'world:food/30'),
  ('ev:food_separation_separates', 'ev:food_cream_separates', 1, 'world:food/30'),
  ('ev:food_homogenizer_presses', 'ev:food_homogenization_crushes', 1, 'world:food/30'),
  ('ev:food_homogenization_crushes', 'ev:food_milk_homogeneous', 1, 'world:food/30'),
  ('ev:food_fermentation_sours', 'ev:food_kefir_forms', 1, 'world:food/30'),
  ('ev:food_fermentation_sours', 'ev:food_yogurt_forms', 1, 'world:food/30'),
  ('ev:food_fermentation_sours', 'ev:food_milk_curdles', 1, 'world:food/30'),
  ('ev:food_milk_curdles', 'ev:food_cottage_cheese_forms', 1, 'world:food/30'),
  ('ev:food_milk_curdles', 'ev:food_cheese_forms', 1, 'world:food/30'),
  ('ev:food_cheese_forms', 'ev:food_cheese_ripens', 1, 'world:food/30'),
  ('ev:food_cream_churns', 'ev:food_butter_forms', 1, 'world:food/30'),
  ('ev:food_mill_grinds', 'ev:food_flour_forms', 1, 'world:food/30'),
  ('ev:food_dough_mixer_kneads', 'ev:food_dough_proofs', 1, 'world:food/30'),
  ('ev:food_dough_proofs', 'ev:food_dough_rises', 1, 'world:food/30'),
  ('ev:food_dough_rises', 'ev:food_oven_bakes', 1, 'world:food/30'),
  ('ev:food_proofing_raises', 'ev:food_oven_bakes', 1, 'world:food/30'),
  ('ev:food_pasteurization_heats', 'ev:food_bacteria_die', 1, 'world:food/30'),
  ('ev:food_bacteria_die', 'ev:food_milk_keeps', 1, 'world:food/30'),
  ('ev:food_milk_keeps', 'ev:milk_sours', 1, 'world:food/30'),
  ('ev:food_sterilization_kills', 'ev:food_milk_keeps', 2, 'world:food/30'),
  ('ev:food_packaging_protects', 'ev:food_product_fresh', 1, 'world:food/30'),
  ('ev:food_pump_moves', 'ev:food_milk_flows', 1, 'world:food/30');
