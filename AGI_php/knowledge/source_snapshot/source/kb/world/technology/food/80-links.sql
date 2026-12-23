-- Пищевое производство: связи операций в технологическом процессе и их причины.
-- Метка строк — source = 'world:food/80'. Новых понятий файл не создаёт.
-- Источники: учебник «Технология пищевых производств»; Codex Alimentarius, General Principles of Food Hygiene;
-- Большая российская энциклопедия, статьи «Пищевая промышленность» и «Консервирование».

DELETE FROM rita_relation WHERE source = 'world:food/80';
DELETE FROM rita_event WHERE source = 'world:food/80';
DELETE FROM rita_causal WHERE source = 'world:food/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:food_process', 'has_part', 'obj:food_washing', NULL, 1, 'kb', 'world:food/80', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_sorting', NULL, 2, 'kb', 'world:food/80', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_inspection', NULL, 3, 'kb', 'world:food/80', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_dosing', NULL, 4, 'kb', 'world:food/80', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_mixing', NULL, 5, 'kb', 'world:food/80', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_grinding', NULL, 6, 'kb', 'world:food/80', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_freezing', NULL, 7, 'kb', 'world:food/80', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_dehydration', NULL, 8, 'kb', 'world:food/80', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_filtration', NULL, 9, 'kb', 'world:food/80', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_roasting', NULL, 10, 'kb', 'world:food/80', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_canning', NULL, 11, 'kb', 'world:food/80', 'kb'),
  ('obj:food_process', 'has_part', 'obj:food_labeling', NULL, 12, 'kb', 'world:food/80', 'kb'),
  ('obj:food_washing', 'used_for', 'act:process', NULL, 2, 'kb', 'world:food/80', 'kb'),
  ('obj:food_sorting', 'used_for', 'act:process', NULL, 3, 'kb', 'world:food/80', 'kb'),
  ('obj:food_inspection', 'used_for', 'act:process', NULL, 4, 'kb', 'world:food/80', 'kb'),
  ('obj:food_dosing', 'used_for', 'act:process', NULL, 5, 'kb', 'world:food/80', 'kb'),
  ('obj:food_mixing', 'used_for', 'act:process', NULL, 6, 'kb', 'world:food/80', 'kb'),
  ('obj:food_grinding', 'used_for', 'act:process', NULL, 7, 'kb', 'world:food/80', 'kb'),
  ('obj:food_freezing', 'used_for', 'act:process', NULL, 8, 'kb', 'world:food/80', 'kb'),
  ('obj:food_dehydration', 'used_for', 'act:process', NULL, 9, 'kb', 'world:food/80', 'kb'),
  ('obj:food_filtration', 'used_for', 'act:process', NULL, 10, 'kb', 'world:food/80', 'kb'),
  ('obj:food_roasting', 'used_for', 'act:cook_food', NULL, 11, 'kb', 'world:food/80', 'kb'),
  ('obj:food_canning', 'used_for', 'act:process', NULL, 12, 'kb', 'world:food/80', 'kb'),
  ('obj:food_batch', 'has_quality', 'obj:shelf_life', NULL, 2, 'kb', 'world:food/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:food80_raw_material_accepted', 'obj:food_raw_material', 'sg', 'принимать/принять', '', 0, NULL, 'world:food/80'),
  ('ev:food80_raw_material_washed', 'obj:food_washing', 'sg', 'мыть/помыть', 'сырьё:acc_sg', 0, NULL, 'world:food/80'),
  ('ev:food80_raw_material_sorted', 'obj:food_sorting', 'sg', 'сортировать/отсортировать', 'сырьё:acc_sg', 0, NULL, 'world:food/80'),
  ('ev:food80_raw_material_inspected', 'obj:food_inspection', 'sg', 'проверять/проверить', 'сырьё:acc_sg', 0, NULL, 'world:food/80'),
  ('ev:food80_components_dosed', 'obj:food_dosing', 'sg', 'дозировать/дозировать', 'сырьё:acc_sg', 0, NULL, 'world:food/80'),
  ('ev:food80_components_mixed', 'obj:food_mixing', 'sg', 'смешивать/смешать', 'компонент:acc_pl', 0, NULL, 'world:food/80'),
  ('ev:food80_raw_material_ground', 'obj:food_grinding', 'sg', 'измельчать/измельчить', 'сырьё:acc_sg', 0, NULL, 'world:food/80'),
  ('ev:food80_product_frozen', 'obj:food_freezing', 'sg', 'замораживать/заморозить', 'продукт:acc_sg', 0, NULL, 'world:food/80'),
  ('ev:food80_product_dehydrated', 'obj:food_dehydration', 'sg', 'обезвоживать/обезводить', 'продукт:acc_sg', 0, NULL, 'world:food/80'),
  ('ev:food80_product_filtered', 'obj:food_filtration', 'sg', 'фильтровать/отфильтровать', 'продукт:acc_sg', 0, NULL, 'world:food/80'),
  ('ev:food80_product_roasted', 'obj:food_roasting', 'sg', 'обжаривать/обжарить', 'продукт:acc_sg', 0, NULL, 'world:food/80'),
  ('ev:food80_product_canned', 'obj:food_canning', 'sg', 'консервировать/законсервировать', 'продукт:acc_sg', 0, NULL, 'world:food/80'),
  ('ev:food80_product_labeled', 'obj:food_labeling', 'sg', 'маркировать/промаркировать', 'продукт:acc_sg', 0, NULL, 'world:food/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:food80_raw_material_accepted', 'ev:food80_raw_material_washed', 1, 'world:food/80'),
  ('ev:food80_raw_material_washed', 'ev:food80_raw_material_sorted', 1, 'world:food/80'),
  ('ev:food80_raw_material_sorted', 'ev:food80_raw_material_inspected', 1, 'world:food/80'),
  ('ev:food80_raw_material_inspected', 'ev:food80_components_dosed', 1, 'world:food/80'),
  ('ev:food80_components_dosed', 'ev:food80_components_mixed', 1, 'world:food/80'),
  ('ev:food80_components_mixed', 'ev:food80_raw_material_ground', 1, 'world:food/80'),
  ('ev:food80_raw_material_ground', 'ev:food80_product_frozen', 1, 'world:food/80'),
  ('ev:food80_product_frozen', 'ev:food80_product_dehydrated', 1, 'world:food/80'),
  ('ev:food80_product_dehydrated', 'ev:food80_product_filtered', 1, 'world:food/80'),
  ('ev:food80_product_filtered', 'ev:food80_product_roasted', 1, 'world:food/80'),
  ('ev:food80_product_roasted', 'ev:food80_product_canned', 1, 'world:food/80'),
  ('ev:food80_product_canned', 'ev:food80_product_labeled', 1, 'world:food/80');
