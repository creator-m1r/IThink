-- Ботаника: связи органов растения и причинные цепи питания, транспорта и размножения.
-- Метка строк — source = 'world:botany/460'.
-- Источник: Большая российская энциклопедия, статьи «Растение», «Корень», «Фотосинтез», «Опыление», «Семя».

DELETE FROM rita_relation WHERE source = 'world:botany/460';
DELETE FROM rita_event WHERE source = 'world:botany/460';
DELETE FROM rita_causal WHERE source = 'world:botany/460';
DELETE FROM rita_domain_member WHERE source = 'world:botany/460';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:root_hair', 'part_of', 'obj:root', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:root', 'has_part', 'obj:root_hair', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:root', 'has_part', 'obj:xylem', NULL, 2, 'kb', 'world:botany/460', 'kb'),
  ('obj:root', 'has_part', 'obj:phloem', NULL, 3, 'kb', 'world:botany/460', 'kb'),
  ('obj:stem', 'has_part', 'obj:vascular_bundle', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:vascular_bundle', 'has_part', 'obj:xylem', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:vascular_bundle', 'has_part', 'obj:phloem', NULL, 2, 'kb', 'world:botany/460', 'kb'),
  ('obj:xylem', 'part_of', 'obj:vascular_bundle', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:phloem', 'part_of', 'obj:vascular_bundle', NULL, 2, 'kb', 'world:botany/460', 'kb'),
  ('obj:leaf', 'has_part', 'obj:stoma', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:leaf', 'has_part', 'obj:chlorophyll', NULL, 2, 'kb', 'world:botany/460', 'kb'),
  ('obj:stoma', 'part_of', 'obj:leaf', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:chlorophyll', 'part_of', 'obj:leaf', NULL, 2, 'kb', 'world:botany/460', 'kb'),
  ('obj:flower', 'has_part', 'obj:stamen', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:flower', 'has_part', 'obj:pistil', NULL, 2, 'kb', 'world:botany/460', 'kb'),
  ('obj:stamen', 'has_part', 'obj:pollen', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:pistil', 'has_part', 'obj:ovule', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:pollen', 'part_of', 'obj:stamen', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:ovule', 'part_of', 'obj:pistil', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:seed', 'is_a', 'obj:plant', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:meristem', 'part_of', 'obj:plant', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:meristem', 'can', 'act:grow', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:root', 'can', 'act:grow', NULL, 2, 'kb', 'world:botany/460', 'kb'),
  ('obj:leaf', 'can', 'act:breathe', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:xylem', 'can', 'act:flow', NULL, 1, 'kb', 'world:botany/460', 'kb'),
  ('obj:phloem', 'can', 'act:flow', NULL, 2, 'kb', 'world:botany/460', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:botany460_root_hair_absorbs_water', 'obj:root_hair', 'pl', 'поглощать/поглотить', 'вода:acc_sg', 0, NULL, 'world:botany/460'),
  ('ev:botany460_root_absorbs_minerals', 'obj:root', 'sg', 'поглощать/поглотить', 'минеральное вещество:acc_pl', 0, NULL, 'world:botany/460'),
  ('ev:botany460_xylem_transports_water', 'obj:xylem', 'sg', 'переносить/перенести', 'вода:acc_sg', 0, NULL, 'world:botany/460'),
  ('ev:botany460_stoma_opens', 'obj:stoma', 'sg', 'открываться/открыться', '', 0, NULL, 'world:botany/460'),
  ('ev:botany460_leaf_receives_carbon_dioxide', 'obj:leaf', 'sg', 'получать/получить', 'углекислый газ:acc_sg', 0, NULL, 'world:botany/460'),
  ('ev:botany460_chlorophyll_absorbs_light', 'obj:chlorophyll', 'sg', 'поглощать/поглотить', 'свет:acc_sg', 0, NULL, 'world:botany/460'),
  ('ev:botany460_leaf_photosynthesizes', 'obj:leaf', 'sg', 'осуществлять/осуществить', 'фотосинтез:acc_sg', 0, NULL, 'world:botany/460'),
  ('ev:botany460_phloem_transports_sugars', 'obj:phloem', 'sg', 'переносить/перенести', 'сахар:acc_pl', 0, NULL, 'world:botany/460'),
  ('ev:botany460_meristem_divides', 'obj:meristem', 'sg', 'делиться/разделиться', '', 0, NULL, 'world:botany/460'),
  ('ev:botany460_plant_grows', 'obj:plant', 'sg', 'расти', '', 0, NULL, 'world:botany/460'),
  ('ev:botany460_pollen_reaches_ovule', 'obj:pollen', 'sg', 'попадать/попасть', 'на рыльце:acc_sg', 0, NULL, 'world:botany/460'),
  ('ev:botany460_ovule_forms_seed', 'obj:ovule', 'sg', 'становиться/стать', 'семя:ins_sg', 0, NULL, 'world:botany/460');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:botany460_root_hair_absorbs_water', 'ev:botany460_xylem_transports_water', 1, 'world:botany/460'),
  ('ev:botany460_root_absorbs_minerals', 'ev:botany460_leaf_photosynthesizes', 2, 'world:botany/460'),
  ('ev:botany460_xylem_transports_water', 'ev:botany460_leaf_receives_carbon_dioxide', 1, 'world:botany/460'),
  ('ev:botany460_stoma_opens', 'ev:botany460_leaf_receives_carbon_dioxide', 2, 'world:botany/460'),
  ('ev:botany460_chlorophyll_absorbs_light', 'ev:botany460_leaf_photosynthesizes', 1, 'world:botany/460'),
  ('ev:botany460_leaf_receives_carbon_dioxide', 'ev:botany460_leaf_photosynthesizes', 2, 'world:botany/460'),
  ('ev:botany460_leaf_photosynthesizes', 'ev:botany460_phloem_transports_sugars', 1, 'world:botany/460'),
  ('ev:botany460_phloem_transports_sugars', 'ev:botany460_meristem_divides', 1, 'world:botany/460'),
  ('ev:botany460_meristem_divides', 'ev:botany460_plant_grows', 1, 'world:botany/460'),
  ('ev:botany460_pollen_reaches_ovule', 'ev:botany460_ovule_forms_seed', 1, 'world:botany/460'),
  ('ev:botany460_plant_grows', 'ev:plants_grow', 1, 'world:botany/460');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:root_hair', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:root', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:xylem', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:phloem', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:vascular_bundle', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:stem', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:leaf', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:stoma', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:chlorophyll', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:flower', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:stamen', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:pollen', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:pistil', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:ovule', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:seed', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:meristem', 'world:botany/460'),
  ('dom:science.biology.botany', 'obj:plant', 'world:botany/460');
