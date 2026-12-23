-- Ботаника: связи органов растения и причинные цепи процессов.
-- Метка строк — source = 'world:botany/640'.
-- Источники: Большая российская энциклопедия, статьи «Растение», «Корень», «Фотосинтез», «Опыление», «Семя».

DELETE FROM rita_relation WHERE source = 'world:botany/640';
DELETE FROM rita_event WHERE source = 'world:botany/640';
DELETE FROM rita_causal WHERE source = 'world:botany/640';
DELETE FROM rita_essence WHERE source = 'world:botany/640';
DELETE FROM rita_domain_member WHERE source = 'world:botany/640';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:root', 'has_part', 'obj:root_hair', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:root_hair', 'part_of', 'obj:root', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:root', 'has_part', 'obj:root_system', NULL, 2, 'kb', 'world:botany/640', 'kb'),
  ('obj:root_system', 'part_of', 'obj:plant', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:stem', 'has_part', 'obj:vascular_bundle', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:vascular_bundle', 'has_part', 'obj:xylem', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:vascular_bundle', 'has_part', 'obj:phloem', NULL, 2, 'kb', 'world:botany/640', 'kb'),
  ('obj:xylem', 'part_of', 'obj:vascular_bundle', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:phloem', 'part_of', 'obj:vascular_bundle', NULL, 2, 'kb', 'world:botany/640', 'kb'),
  ('obj:leaf', 'has_part', 'obj:stoma', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:stoma', 'part_of', 'obj:leaf', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:stoma', 'has_part', 'obj:guard_cell', 2, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:guard_cell', 'part_of', 'obj:stoma', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:leaf', 'has_part', 'obj:chlorophyll', NULL, 2, 'kb', 'world:botany/640', 'kb'),
  ('obj:chlorophyll', 'part_of', 'obj:leaf', NULL, 2, 'kb', 'world:botany/640', 'kb'),
  ('obj:flower', 'has_part', 'obj:stamen', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:flower', 'has_part', 'obj:pistil', NULL, 2, 'kb', 'world:botany/640', 'kb'),
  ('obj:stamen', 'has_part', 'obj:pollen', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:pistil', 'has_part', 'obj:ovule', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:pollen', 'part_of', 'obj:stamen', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:ovule', 'part_of', 'obj:pistil', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:seed', 'has_part', 'obj:seed_coat', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:seed', 'has_part', 'obj:plant_embryo', NULL, 2, 'kb', 'world:botany/640', 'kb'),
  ('obj:seed', 'has_part', 'obj:endosperm', NULL, 3, 'kb', 'world:botany/640', 'kb'),
  ('obj:meristem', 'can', 'act:grow', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:root', 'can', 'act:grow', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:xylem', 'can', 'act:flow', NULL, 1, 'kb', 'world:botany/640', 'kb'),
  ('obj:phloem', 'can', 'act:flow', NULL, 2, 'kb', 'world:botany/640', 'kb'),
  ('obj:leaf', 'can', 'act:breathe', NULL, 1, 'kb', 'world:botany/640', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:xylem', 6, 'fact', 'fact', '', 'Ксилема переносит воду и минеральные вещества от корней вверх по растению.', 'world:botany/640'),
  ('obj:root', 6, 'fact', 'fact', '', 'Корень поглощает воду, чтобы растение получало воду и минеральные вещества.', 'world:botany/640'),
  ('obj:leaf', 6, 'fact', 'fact', '', 'Лист осуществляет фотосинтез, газообмен и испарение воды.', 'world:botany/640'),
  ('obj:lamina', 1, 'essential', 'is_a', 'obj:plant_organ', 'Листовая пластинка — расширенная плоская часть листа, в которой обычно происходит фотосинтез.', 'world:botany/640'),
  ('obj:lamina', 6, 'fact', 'fact', '', 'Листовая пластинка улавливает свет и осуществляет фотосинтез.', 'world:botany/640'),
  ('obj:rhizoid', 1, 'essential', 'is_a', 'obj:plant_organ', 'Ризоид — нитевидный вырост мха, который прикрепляет растение к субстрату.', 'world:botany/640'),
  ('obj:rhizoid', 6, 'fact', 'fact', '', 'Ризоид нужен мху, чтобы прикрепляться к субстрату.', 'world:botany/640'),
  ('obj:starch_grain', 1, 'essential', 'is_a', 'obj:material', 'Крахмальное зерно — частица запаса крахмала внутри растительной клетки.', 'world:botany/640'),
  ('obj:starch_grain', 6, 'fact', 'fact', '', 'Крахмальное зерно хранит запас крахмала внутри растительной клетки.', 'world:botany/640'),
  ('obj:flower', 6, 'fact', 'fact', '', 'Цветок состоит из лепестков, чашелистиков, тычинок, пестика, нектарника и цветоножки.', 'world:botany/640'),
  ('obj:chlorophyll', 6, 'fact', 'fact', '', 'Хлорофилл поглощает свет и благодаря этому обеспечивает фотосинтез.', 'world:botany/640'),
  ('obj:mycorrhiza', 3, 'fact', 'fact', '', 'При микоризе корни растения живут во взаимовыгодном сожительстве с грибом.', 'world:botany/640');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:botany640_root_hair_absorbs_water', 'obj:root_hair', 'pl', 'поглощать/поглотить', 'вода:acc_sg', 0, NULL, 'world:botany/640'),
  ('ev:botany640_root_absorbs_water', 'obj:root', 'sg', 'поглощать/поглотить', 'вода:acc_sg', 0, NULL, 'world:botany/640'),
  ('ev:botany640_root_absorbs_minerals', 'obj:root', 'sg', 'поглощать/поглотить', 'минеральное вещество:acc_pl', 0, NULL, 'world:botany/640'),
  ('ev:botany640_xylem_transports_water', 'obj:xylem', 'sg', 'переносить/перенести', 'вода:acc_sg', 0, NULL, 'world:botany/640'),
  ('ev:botany640_chlorophyll_absorbs_light', 'obj:chlorophyll', 'sg', 'поглощать/поглотить', 'свет:acc_sg', 0, NULL, 'world:botany/640'),
  ('ev:botany640_stoma_opens', 'obj:stoma', 'sg', 'открываться/открыться', '', 0, NULL, 'world:botany/640'),
  ('ev:botany640_leaf_receives_carbon_dioxide', 'obj:leaf', 'sg', 'получать/получить', 'углекислый газ:acc_sg', 0, NULL, 'world:botany/640'),
  ('ev:botany640_leaf_photosynthesizes', 'obj:leaf', 'sg', 'осуществлять/осуществить', 'фотосинтез:acc_sg', 0, NULL, 'world:botany/640'),
  ('ev:botany640_phloem_transports_sugars', 'obj:phloem', 'sg', 'переносить/перенести', 'сахар:acc_pl', 0, NULL, 'world:botany/640'),
  ('ev:botany640_meristem_divides', 'obj:meristem', 'sg', 'делиться/разделиться', '', 0, NULL, 'world:botany/640'),
  ('ev:botany640_plant_grows', 'obj:plant', 'sg', 'расти', '', 0, NULL, 'world:botany/640'),
  ('ev:botany640_pollen_reaches_pistil', 'obj:pollen', 'sg', 'попадать/попасть', 'на рыльце:acc_sg', 0, NULL, 'world:botany/640'),
  ('ev:botany640_ovule_forms_seed', 'obj:ovule', 'sg', 'становиться/стать', 'семя:ins_sg', 0, NULL, 'world:botany/640'),
  ('ev:botany640_seed_germinates', 'obj:seed', 'sg', 'прорастать/прорасти', '', 0, NULL, 'world:botany/640');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:botany640_root_hair_absorbs_water', 'ev:botany640_xylem_transports_water', 1, 'world:botany/640'),
  ('ev:botany640_root_absorbs_water', 'ev:botany640_xylem_transports_water', 1, 'world:botany/640'),
  ('ev:botany640_root_absorbs_minerals', 'ev:botany640_leaf_photosynthesizes', 1, 'world:botany/640'),
  ('ev:botany640_xylem_transports_water', 'ev:botany640_leaf_photosynthesizes', 2, 'world:botany/640'),
  ('ev:botany640_stoma_opens', 'ev:botany640_leaf_receives_carbon_dioxide', 1, 'world:botany/640'),
  ('ev:botany640_leaf_receives_carbon_dioxide', 'ev:botany640_leaf_photosynthesizes', 1, 'world:botany/640'),
  ('ev:botany640_chlorophyll_absorbs_light', 'ev:botany640_leaf_photosynthesizes', 1, 'world:botany/640'),
  ('ev:botany460_chlorophyll_absorbs_light', 'ev:botany640_leaf_photosynthesizes', 2, 'world:botany/640'),
  ('ev:botany640_leaf_photosynthesizes', 'ev:botany640_phloem_transports_sugars', 1, 'world:botany/640'),
  ('ev:botany640_phloem_transports_sugars', 'ev:botany640_meristem_divides', 1, 'world:botany/640'),
  ('ev:botany640_meristem_divides', 'ev:botany640_plant_grows', 1, 'world:botany/640'),
  ('ev:botany640_pollen_reaches_pistil', 'ev:botany640_ovule_forms_seed', 1, 'world:botany/640'),
  ('ev:botany640_ovule_forms_seed', 'ev:botany640_seed_germinates', 1, 'world:botany/640'),
  ('ev:botany640_seed_germinates', 'ev:botany640_meristem_divides', 1, 'world:botany/640');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:root', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:root_hair', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:root_system', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:plant', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:stem', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:vascular_bundle', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:xylem', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:phloem', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:leaf', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:stoma', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:guard_cell', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:chlorophyll', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:flower', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:stamen', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:pollen', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:pistil', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:ovule', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:seed', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:seed_coat', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:plant_embryo', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:endosperm', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:meristem', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:mycorrhiza', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:lamina', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:rhizoid', 'world:botany/640'),
  ('dom:science.biology.botany', 'obj:starch_grain', 'world:botany/640');
