-- Пищевое производство: связи операций технологического процесса и причинные цепочки.
-- Новых понятий файл не создаёт. Метка строк — source = 'world:food/130'.
-- Источники: учебник «Технология пищевых производств»; учебник «Технология молока и молочных продуктов»;
-- Codex Alimentarius, General Principles of Food Hygiene; Большая российская энциклопедия, статьи
-- «Пищевая промышленность», «Консервирование» и «Ферментация».

DELETE FROM rita_relation WHERE source = 'world:food/130';
DELETE FROM rita_event WHERE source = 'world:food/130';
DELETE FROM rita_causal WHERE source = 'world:food/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_washing', 'part_of', 'obj:food_process', NULL, 1, 'kb', 'world:food/130', 'kb'),
  ('obj:food_sorting', 'part_of', 'obj:food_process', NULL, 2, 'kb', 'world:food/130', 'kb'),
  ('obj:food_inspection', 'part_of', 'obj:food_process', NULL, 3, 'kb', 'world:food/130', 'kb'),
  ('obj:food_dosing', 'part_of', 'obj:food_process', NULL, 4, 'kb', 'world:food/130', 'kb'),
  ('obj:food_mixing', 'part_of', 'obj:food_process', NULL, 5, 'kb', 'world:food/130', 'kb'),
  ('obj:food_grinding', 'part_of', 'obj:food_process', NULL, 6, 'kb', 'world:food/130', 'kb'),
  ('obj:food_freezing', 'part_of', 'obj:food_process', NULL, 7, 'kb', 'world:food/130', 'kb'),
  ('obj:food_dehydration', 'part_of', 'obj:food_process', NULL, 8, 'kb', 'world:food/130', 'kb'),
  ('obj:food_filtration', 'part_of', 'obj:food_process', NULL, 9, 'kb', 'world:food/130', 'kb'),
  ('obj:food_roasting', 'part_of', 'obj:food_process', NULL, 10, 'kb', 'world:food/130', 'kb'),
  ('obj:food_canning', 'part_of', 'obj:food_process', NULL, 11, 'kb', 'world:food/130', 'kb'),
  ('obj:food_labeling', 'part_of', 'obj:food_process', NULL, 12, 'kb', 'world:food/130', 'kb'),
  ('obj:food_membrane_filtration', 'part_of', 'obj:food_process', NULL, 13, 'kb', 'world:food/130', 'kb'),
  ('obj:food_evaporation', 'part_of', 'obj:food_process', NULL, 14, 'kb', 'world:food/130', 'kb'),
  ('obj:food_crystallization', 'part_of', 'obj:food_process', NULL, 15, 'kb', 'world:food/130', 'kb'),
  ('obj:food_maturation', 'part_of', 'obj:food_process', NULL, 16, 'kb', 'world:food/130', 'kb'),
  ('obj:food_inoculation', 'part_of', 'obj:food_process', NULL, 17, 'kb', 'world:food/130', 'kb'),
  ('obj:food_marination', 'part_of', 'obj:food_process', NULL, 18, 'kb', 'world:food/130', 'kb'),
  ('obj:food_smoking', 'part_of', 'obj:food_process', NULL, 19, 'kb', 'world:food/130', 'kb'),
  ('obj:food_lyophilization', 'part_of', 'obj:food_process', NULL, 20, 'kb', 'world:food/130', 'kb'),
  ('obj:food_centrifugation', 'part_of', 'obj:food_process', NULL, 21, 'kb', 'world:food/130', 'kb'),
  ('obj:food_evaporation', 'used_for', 'act:process', NULL, 24, 'kb', 'world:food/130', 'kb'),
  ('obj:food_maturation', 'used_for', 'act:process', NULL, 25, 'kb', 'world:food/130', 'kb'),
  ('obj:food_smoking', 'used_for', 'act:process', NULL, 26, 'kb', 'world:food/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:food130_raw_washed', 'obj:food_washing', 'sg', 'мыть/помыть', 'сырьё:acc_sg', 0, NULL, 'world:food/130'),
  ('ev:food130_raw_sorted', 'obj:food_sorting', 'sg', 'сортировать/отсортировать', 'сырьё:acc_sg', 0, NULL, 'world:food/130'),
  ('ev:food130_raw_inspected', 'obj:food_inspection', 'sg', 'проверять/проверить', 'сырьё:acc_sg', 0, NULL, 'world:food/130'),
  ('ev:food130_components_dosed', 'obj:food_dosing', 'sg', 'дозировать/дозировать', 'сырьё:acc_sg', 0, NULL, 'world:food/130'),
  ('ev:food130_components_mixed', 'obj:food_mixing', 'sg', 'смешивать/смешать', 'компонент:acc_pl', 0, NULL, 'world:food/130'),
  ('ev:food130_raw_ground', 'obj:food_grinding', 'sg', 'измельчать/измельчить', 'сырьё:acc_sg', 0, NULL, 'world:food/130'),
  ('ev:food130_product_frozen', 'obj:food_freezing', 'sg', 'замораживать/заморозить', 'продукт:acc_sg', 0, NULL, 'world:food/130'),
  ('ev:food130_product_dehydrated', 'obj:food_dehydration', 'sg', 'обезвоживать/обезводить', 'продукт:acc_sg', 0, NULL, 'world:food/130'),
  ('ev:food130_product_filtered', 'obj:food_membrane_filtration', 'sg', 'фильтровать/отфильтровать', 'продукт:acc_sg', 0, NULL, 'world:food/130'),
  ('ev:food130_product_matured', 'obj:food_maturation', 'sg', 'созревать/созреть', 'продукт:nom_sg', 0, NULL, 'world:food/130'),
  ('ev:food130_product_smoked', 'obj:food_smoking', 'sg', 'коптить/закоптить', 'продукт:acc_sg', 0, NULL, 'world:food/130'),
  ('ev:food130_product_dried', 'obj:food_lyophilization', 'sg', 'сушить/высушить', 'продукт:acc_sg', 0, NULL, 'world:food/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:food130_raw_washed', 'ev:food130_raw_sorted', 1, 'world:food/130'),
  ('ev:food130_raw_sorted', 'ev:food130_raw_inspected', 1, 'world:food/130'),
  ('ev:food130_raw_inspected', 'ev:food130_components_dosed', 1, 'world:food/130'),
  ('ev:food130_components_dosed', 'ev:food130_components_mixed', 1, 'world:food/130'),
  ('ev:food130_components_mixed', 'ev:food130_raw_ground', 1, 'world:food/130'),
  ('ev:food130_raw_ground', 'ev:food130_product_frozen', 1, 'world:food/130'),
  ('ev:food130_product_frozen', 'ev:food130_product_dehydrated', 1, 'world:food/130'),
  ('ev:food130_product_dehydrated', 'ev:food130_product_filtered', 1, 'world:food/130'),
  ('ev:food130_product_filtered', 'ev:food130_product_matured', 1, 'world:food/130'),
  ('ev:food130_product_matured', 'ev:food130_product_smoked', 1, 'world:food/130'),
  ('ev:food130_product_smoked', 'ev:food130_product_dried', 1, 'world:food/130');
