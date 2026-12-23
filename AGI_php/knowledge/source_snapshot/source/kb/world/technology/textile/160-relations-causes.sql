-- Текстиль и одежда: производственные связи и причины изменений материала.
-- Новых понятий файл не создаёт; используются сущности предыдущих задач ветви.
-- Метка строк — source = 'world:textile/160'.
-- Источники: Большая российская энциклопедия, статьи «Ткачество», «Текстильная отделка»
-- и «Швейное производство»; учебник «Материаловедение швейного производства».

DELETE FROM rita_relation WHERE source = 'world:textile/160';
DELETE FROM rita_event WHERE source = 'world:textile/160';
DELETE FROM rita_causal WHERE source = 'world:textile/160';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:textile_warping', 'part_of', 'obj:garment_production', NULL, 1, 'kb', 'world:textile/160', 'kb'),
  ('obj:textile_sizing', 'part_of', 'obj:garment_production', NULL, 2, 'kb', 'world:textile/160', 'kb'),
  ('obj:textile_winding', 'part_of', 'obj:garment_production', NULL, 3, 'kb', 'world:textile/160', 'kb'),
  ('obj:textile_stacking', 'part_of', 'obj:garment_production', NULL, 4, 'kb', 'world:textile/160', 'kb'),
  ('obj:fabric_inspection', 'part_of', 'obj:textile_quality_control', NULL, 1, 'kb', 'world:textile/160', 'kb'),
  ('obj:fabric_control', 'part_of', 'obj:textile_quality_control', NULL, 2, 'kb', 'world:textile/160', 'kb'),
  ('obj:stencil_printing', 'part_of', 'obj:textile_finishing', NULL, 1, 'kb', 'world:textile/160', 'kb'),
  ('obj:calendering', 'part_of', 'obj:textile_finishing', NULL, 2, 'kb', 'world:textile/160', 'kb'),
  ('obj:fabric_dyeing', 'part_of', 'obj:textile_finishing', NULL, 3, 'kb', 'world:textile/160', 'kb'),
  ('obj:textile_recycling', 'part_of', 'obj:garment_production', NULL, 5, 'kb', 'world:textile/160', 'kb'),
  ('obj:sewn_garment', 'made_from', 'obj:jersey_knit', NULL, 2, 'kb', 'world:textile/160', 'kb'),
  ('obj:sewn_garment', 'made_from', 'obj:blended_fabric', NULL, 3, 'kb', 'world:textile/160', 'kb'),
  ('obj:sewn_garment', 'has_part', 'obj:lining', NULL, 4, 'kb', 'world:textile/160', 'kb'),
  ('obj:sewn_garment', 'has_part', 'obj:care_label', NULL, 5, 'kb', 'world:textile/160', 'kb'),
  ('obj:garment_construction', 'used_for', 'act:process', NULL, 2, 'kb', 'world:textile/160', 'kb'),
  ('obj:garment_fitting', 'used_for', 'act:process', NULL, 3, 'kb', 'world:textile/160', 'kb'),
  ('obj:pressing', 'used_for', 'act:process', NULL, 4, 'kb', 'world:textile/160', 'kb'),
  ('obj:textile_dye', 'used_for', 'act:process', NULL, 2, 'kb', 'world:textile/160', 'kb'),
  ('obj:textile_stencil', 'used_for', 'act:process', NULL, 3, 'kb', 'world:textile/160', 'kb'),
  ('obj:calender_machine', 'used_for', 'act:process', NULL, 2, 'kb', 'world:textile/160', 'kb'),
  ('obj:jersey_knit', 'has_quality', 'obj:air_permeability', NULL, 2, 'kb', 'world:textile/160', 'kb'),
  ('obj:lining', 'has_quality', 'obj:thermal_insulation', NULL, 2, 'kb', 'world:textile/160', 'kb'),
  ('obj:blended_fabric', 'has_quality', 'obj:colorfastness', NULL, 2, 'kb', 'world:textile/160', 'kb'),
  ('obj:seam', 'has_quality', 'obj:tear_resistance', NULL, 2, 'kb', 'world:textile/160', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:tex160_warping', 'word:кто-то', 'sg', 'сновать', 'нить:acc_sg', 0, NULL, 'world:textile/160'),
  ('ev:tex160_size_warp', 'word:кто-то', 'sg', 'шлихтовать', 'нить:acc_pl', 0, NULL, 'world:textile/160'),
  ('ev:tex160_cut_stack', 'word:кто-то', 'sg', 'раскраивать', 'настил:acc_sg', 0, NULL, 'world:textile/160'),
  ('ev:tex160_join_details', 'word:кто-то', 'sg', 'соединять', 'деталь:acc_pl', 0, NULL, 'world:textile/160'),
  ('ev:tex160_fit_garment', 'word:кто-то', 'sg', 'примерять', 'изделие:acc_sg', 0, NULL, 'world:textile/160'),
  ('ev:tex160_press_garment', 'word:кто-то', 'sg', 'гладить', 'изделие:acc_sg', 0, NULL, 'world:textile/160'),
  ('ev:tex160_dye_fabric', 'word:кто-то', 'sg', 'красить', 'ткань:acc_sg', 0, NULL, 'world:textile/160'),
  ('ev:tex160_print_pattern', 'word:кто-то', 'sg', 'печатать', 'рисунок:acc_sg', 0, NULL, 'world:textile/160'),
  ('ev:tex160_calender_fabric', 'obj:calender_machine', 'sg', 'уплотнять', 'полотно:acc_sg', 0, NULL, 'world:textile/160'),
  ('ev:tex160_inspect_fabric', 'word:кто-то', 'sg', 'проверять', 'ткань:acc_sg', 0, NULL, 'world:textile/160'),
  ('ev:tex160_fabric_shrinks', 'obj:blended_fabric', 'sg', 'садиться/сесть', '', 0, NULL, 'world:textile/160'),
  ('ev:tex160_seam_tears', 'obj:seam', 'sg', 'рваться/порваться', '', 0, NULL, 'world:textile/160');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:tex160_warping', 'ev:tex160_size_warp', 1, 'world:textile/160'),
  ('ev:tex160_size_warp', 'ev:tex160_join_details', 2, 'world:textile/160'),
  ('ev:tex160_cut_stack', 'ev:tex160_join_details', 3, 'world:textile/160'),
  ('ev:tex160_join_details', 'ev:tex160_fit_garment', 4, 'world:textile/160'),
  ('ev:tex160_fit_garment', 'ev:tex160_press_garment', 5, 'world:textile/160'),
  ('ev:tex160_dye_fabric', 'ev:tex160_print_pattern', 6, 'world:textile/160'),
  ('ev:tex160_print_pattern', 'ev:tex160_calender_fabric', 7, 'world:textile/160'),
  ('ev:tex160_inspect_fabric', 'ev:tex160_cut_stack', 8, 'world:textile/160'),
  ('ev:tex130_wash_blended', 'ev:tex160_fabric_shrinks', 9, 'world:textile/160'),
  ('ev:tex130_pull_seam', 'ev:tex160_seam_tears', 10, 'world:textile/160'),
  ('ev:tex160_fabric_shrinks', 'ev:tex160_fit_garment', 11, 'world:textile/160'),
  ('ev:tex160_seam_tears', 'ev:tex130_thread_breaks', 12, 'world:textile/160');
