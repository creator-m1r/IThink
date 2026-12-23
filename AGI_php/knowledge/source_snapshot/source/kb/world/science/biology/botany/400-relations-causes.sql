-- Ботаника: связи и причины поглощения воды, фотосинтеза, роста и размножения.
-- Метка строк — source = 'world:botany/400'.
-- Источники: Большая российская энциклопедия, статьи «Растение», «Корень»,
-- «Фотосинтез», «Опыление», «Семя»; учебник биологии для 6 класса.

DELETE FROM rita_relation WHERE source = 'world:botany/400';
DELETE FROM rita_event WHERE source = 'world:botany/400';
DELETE FROM rita_causal WHERE source = 'world:botany/400';
DELETE FROM rita_domain_member WHERE source = 'world:botany/400';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:root', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:stem', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:leaf', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:flower', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:seed', 'is_a', 'obj:plant', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:root', 'has_part', 'obj:root_hair', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:stem', 'has_part', 'obj:xylem', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:stem', 'has_part', 'obj:phloem', NULL, 2, 'kb', 'world:botany/400', 'kb'),
  ('obj:leaf', 'has_part', 'obj:stoma', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:leaf', 'has_part', 'obj:chlorophyll', NULL, 2, 'kb', 'world:botany/400', 'kb'),
  ('obj:flower', 'has_part', 'obj:stamen', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:flower', 'has_part', 'obj:pistil', NULL, 2, 'kb', 'world:botany/400', 'kb'),
  ('obj:stamen', 'has_part', 'obj:pollen', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:pistil', 'has_part', 'obj:ovule', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:root_hair', 'part_of', 'obj:root', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:xylem', 'part_of', 'obj:stem', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:phloem', 'part_of', 'obj:stem', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:stoma', 'part_of', 'obj:leaf', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:chlorophyll', 'part_of', 'obj:leaf', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:root', 'can', 'act:grow', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:xylem', 'can', 'act:flow', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:leaf', 'can', 'act:breathe', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:stoma', 'can', 'act:breathe', NULL, 1, 'kb', 'world:botany/400', 'kb'),
  ('obj:seed', 'can', 'act:grow', NULL, 1, 'kb', 'world:botany/400', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:botany400_root_absorbs_water', 'obj:root', 'sg', 'поглощать/поглотить', 'вода:acc_sg', 0, NULL, 'world:botany/400'),
  ('ev:botany400_xylem_moves_water', 'obj:xylem', 'sg', 'переносить/перенести', 'вода:acc_sg', 0, NULL, 'world:botany/400'),
  ('ev:botany400_leaf_receives_water', 'obj:leaf', 'sg', 'получать/получить', 'вода:acc_sg', 0, NULL, 'world:botany/400'),
  ('ev:botany400_stoma_opens', 'obj:stoma', 'sg', 'открываться/открыться', '', 0, NULL, 'world:botany/400'),
  ('ev:botany400_leaf_photosynthesizes', 'obj:leaf', 'sg', 'осуществлять/осуществить', 'фотосинтез:acc_sg', 0, NULL, 'world:botany/400'),
  ('ev:botany400_phloem_moves_sugars', 'obj:phloem', 'sg', 'переносить/перенести', 'сахар:acc_pl', 0, NULL, 'world:botany/400'),
  ('ev:botany400_meristem_divides', 'obj:meristem', 'sg', 'делиться/разделиться', '', 0, NULL, 'world:botany/400'),
  ('ev:botany400_plant_grows', 'obj:plant', 'sg', 'расти', '', 0, NULL, 'world:botany/400'),
  ('ev:botany400_pollen_reaches_pistil', 'obj:pollen', 'sg', 'попадать/попасть', 'на рыльце:acc_sg', 0, NULL, 'world:botany/400'),
  ('ev:botany400_ovule_becomes_seed', 'obj:ovule', 'sg', 'становиться/стать', 'семя:ins_sg', 0, NULL, 'world:botany/400');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:botany400_root_absorbs_water', 'ev:botany400_xylem_moves_water', 1, 'world:botany/400'),
  ('ev:botany400_xylem_moves_water', 'ev:botany400_leaf_receives_water', 1, 'world:botany/400'),
  ('ev:botany400_stoma_opens', 'ev:botany400_leaf_photosynthesizes', 1, 'world:botany/400'),
  ('ev:sun_shines', 'ev:botany400_leaf_photosynthesizes', 2, 'world:botany/400'),
  ('ev:botany400_leaf_receives_water', 'ev:botany400_leaf_photosynthesizes', 3, 'world:botany/400'),
  ('ev:botany400_leaf_photosynthesizes', 'ev:botany400_phloem_moves_sugars', 1, 'world:botany/400'),
  ('ev:botany400_meristem_divides', 'ev:botany400_plant_grows', 1, 'world:botany/400'),
  ('ev:botany400_phloem_moves_sugars', 'ev:botany400_plant_grows', 2, 'world:botany/400'),
  ('ev:botany400_pollen_reaches_pistil', 'ev:botany400_ovule_becomes_seed', 1, 'world:botany/400'),
  ('ev:botany400_plant_grows', 'ev:plants_grow', 1, 'world:botany/400');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:root', 'world:botany/400'),
  ('dom:science.biology.botany', 'obj:stem', 'world:botany/400'),
  ('dom:science.biology.botany', 'obj:leaf', 'world:botany/400'),
  ('dom:science.biology.botany', 'obj:flower', 'world:botany/400'),
  ('dom:science.biology.botany', 'obj:seed', 'world:botany/400'),
  ('dom:science.biology.botany', 'obj:root_hair', 'world:botany/400'),
  ('dom:science.biology.botany', 'obj:xylem', 'world:botany/400'),
  ('dom:science.biology.botany', 'obj:phloem', 'world:botany/400'),
  ('dom:science.biology.botany', 'obj:stoma', 'world:botany/400'),
  ('dom:science.biology.botany', 'obj:chlorophyll', 'world:botany/400'),
  ('dom:science.biology.botany', 'obj:stamen', 'world:botany/400'),
  ('dom:science.biology.botany', 'obj:pistil', 'world:botany/400'),
  ('dom:science.biology.botany', 'obj:pollen', 'world:botany/400'),
  ('dom:science.biology.botany', 'obj:ovule', 'world:botany/400'),
  ('dom:science.biology.botany', 'obj:meristem', 'world:botany/400'),
  ('dom:science.biology.botany', 'obj:plant', 'world:botany/400');
