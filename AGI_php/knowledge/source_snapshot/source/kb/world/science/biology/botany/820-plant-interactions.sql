-- Ботаника: связи процессов растения и причинные цепи его питания, газообмена и размножения.
-- Метка строк — source = 'world:botany/820'.
-- Источник: Большая российская энциклопедия, статьи «Растение», «Фотосинтез», «Транспирация», «Опыление».

DELETE FROM rita_relation WHERE source = 'world:botany/820';
DELETE FROM rita_essence WHERE source = 'world:botany/820';
DELETE FROM rita_event WHERE source = 'world:botany/820';
DELETE FROM rita_causal WHERE source = 'world:botany/820';
DELETE FROM rita_domain_member WHERE source = 'world:botany/820';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:plant', 'has_part', 'obj:root', NULL, 1, 'kb', 'world:botany/820', 'kb'),
  ('obj:plant', 'has_part', 'obj:stem', NULL, 2, 'kb', 'world:botany/820', 'kb'),
  ('obj:plant', 'has_part', 'obj:leaf', NULL, 3, 'kb', 'world:botany/820', 'kb'),
  ('obj:plant', 'has_part', 'obj:flower', NULL, 4, 'kb', 'world:botany/820', 'kb'),
  ('obj:root', 'part_of', 'obj:plant', NULL, 1, 'kb', 'world:botany/820', 'kb'),
  ('obj:stem', 'part_of', 'obj:plant', NULL, 2, 'kb', 'world:botany/820', 'kb'),
  ('obj:leaf', 'part_of', 'obj:plant', NULL, 3, 'kb', 'world:botany/820', 'kb'),
  ('obj:flower', 'part_of', 'obj:plant', NULL, 4, 'kb', 'world:botany/820', 'kb'),
  ('obj:root', 'can', 'act:grow', NULL, 1, 'kb', 'world:botany/820', 'kb'),
  ('obj:leaf', 'can', 'act:breathe', NULL, 1, 'kb', 'world:botany/820', 'kb'),
  ('obj:leaf', 'can', 'act:grow', NULL, 2, 'kb', 'world:botany/820', 'kb'),
  ('obj:stoma', 'can', 'act:breathe', NULL, 1, 'kb', 'world:botany/820', 'kb'),
  ('obj:stoma', 'used_for', 'act:breathe', NULL, 2, 'kb', 'world:botany/820', 'kb'),
  ('obj:xylem', 'can', 'act:move', NULL, 1, 'kb', 'world:botany/820', 'kb'),
  ('obj:phloem', 'can', 'act:move', NULL, 1, 'kb', 'world:botany/820', 'kb'),
  ('obj:root', 'has_part', 'obj:root_hair', NULL, 3, 'kb', 'world:botany/820', 'kb'),
  ('obj:leaf', 'has_part', 'obj:chlorophyll', NULL, 4, 'kb', 'world:botany/820', 'kb'),
  ('obj:leaf', 'has_part', 'obj:xylem', NULL, 5, 'kb', 'world:botany/820', 'kb'),
  ('obj:leaf', 'has_part', 'obj:phloem', NULL, 6, 'kb', 'world:botany/820', 'kb'),
  ('obj:stamen', 'has_part', 'obj:pollen', NULL, 1, 'kb', 'world:botany/820', 'kb'),
  ('obj:pistil', 'has_part', 'obj:ovule', NULL, 1, 'kb', 'world:botany/820', 'kb'),
  ('obj:ovule', 'part_of', 'obj:pistil', NULL, 1, 'kb', 'world:botany/820', 'kb'),
  ('obj:pollen', 'part_of', 'obj:stamen', NULL, 1, 'kb', 'world:botany/820', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:stoma', 20, 'fact', 'fact', '', 'Устьица обеспечивают газообмен листа и регулируют испарение воды.', 'world:botany/820'),
  ('obj:leaf', 20, 'fact', 'fact', '', 'Лист получает свет, поглощает углекислый газ и образует органические вещества при фотосинтезе.', 'world:botany/820'),
  ('obj:root', 20, 'fact', 'fact', '', 'Корень поглощает воду и минеральные вещества из почвы.', 'world:botany/820'),
  ('obj:xylem', 20, 'fact', 'fact', '', 'Ксилема переносит воду и минеральные вещества от корня к надземным органам.', 'world:botany/820'),
  ('obj:phloem', 20, 'fact', 'fact', '', 'Флоэма переносит растворённые продукты фотосинтеза от листьев к другим органам.', 'world:botany/820'),
  ('obj:chlorophyll', 20, 'fact', 'fact', '', 'Хлорофилл поглощает энергию света для фотосинтеза.', 'world:botany/820'),
  ('obj:flower', 20, 'fact', 'fact', '', 'Цветок содержит органы полового размножения покрытосеменного растения.', 'world:botany/820'),
  ('obj:seed', 20, 'fact', 'fact', '', 'Семя развивается из семязачатка после оплодотворения.', 'world:botany/820');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:botany820_root_absorbs_water', 'obj:root', 'sg', 'поглощать/поглотить', 'вода:acc_sg', 0, NULL, 'world:botany/820'),
  ('ev:botany820_root_absorbs_minerals', 'obj:root', 'sg', 'поглощать/поглотить', 'минеральное вещество:acc_pl', 0, NULL, 'world:botany/820'),
  ('ev:botany820_xylem_carries_water', 'obj:xylem', 'sg', 'переносить/перенести', 'вода:acc_sg', 0, NULL, 'world:botany/820'),
  ('ev:botany820_stoma_opens', 'obj:stoma', 'sg', 'открываться/открыться', '', 0, NULL, 'world:botany/820'),
  ('ev:botany820_leaf_absorbs_light', 'obj:leaf', 'sg', 'поглощать/поглотить', 'свет:acc_sg', 0, NULL, 'world:botany/820'),
  ('ev:botany820_leaf_photosynthesizes', 'obj:leaf', 'sg', 'осуществлять/осуществить', 'фотосинтез:acc_sg', 0, NULL, 'world:botany/820'),
  ('ev:botany820_phloem_carries_sugars', 'obj:phloem', 'sg', 'переносить/перенести', 'сахар:acc_pl', 0, NULL, 'world:botany/820'),
  ('ev:botany820_flower_is_pollinated', 'obj:flower', 'sg', 'опыляться/опылиться', '', 0, NULL, 'world:botany/820'),
  ('ev:botany820_ovule_is_fertilized', 'obj:ovule', 'sg', 'оплодотворяться/оплодотвориться', '', 0, NULL, 'world:botany/820'),
  ('ev:botany820_seed_germinates', 'obj:seed', 'sg', 'прорастать/прорасти', '', 0, NULL, 'world:botany/820'),
  ('ev:botany820_leaf_loses_water', 'obj:leaf', 'sg', 'терять/потерять', 'вода:acc_sg', 0, NULL, 'world:botany/820'),
  ('ev:botany820_plant_wilts', 'obj:plant', 'sg', 'вянуть/завянуть', '', 0, NULL, 'world:botany/820');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:botany820_root_absorbs_water', 'ev:botany820_xylem_carries_water', 1, 'world:botany/820'),
  ('ev:botany820_root_absorbs_minerals', 'ev:botany820_xylem_carries_water', 2, 'world:botany/820'),
  ('ev:botany820_xylem_carries_water', 'ev:botany820_leaf_photosynthesizes', 1, 'world:botany/820'),
  ('ev:botany820_stoma_opens', 'ev:botany820_leaf_loses_water', 1, 'world:botany/820'),
  ('ev:botany820_leaf_absorbs_light', 'ev:botany820_leaf_photosynthesizes', 1, 'world:botany/820'),
  ('ev:botany820_leaf_photosynthesizes', 'ev:botany820_phloem_carries_sugars', 1, 'world:botany/820'),
  ('ev:botany820_flower_is_pollinated', 'ev:botany820_ovule_is_fertilized', 1, 'world:botany/820'),
  ('ev:botany820_ovule_is_fertilized', 'ev:botany820_seed_germinates', 1, 'world:botany/820'),
  ('ev:botany820_leaf_loses_water', 'ev:botany820_plant_wilts', 1, 'world:botany/820'),
  ('ev:botany820_root_absorbs_water', 'ev:botany820_plant_wilts', 2, 'world:botany/820'),
  ('ev:sun_shines', 'ev:botany820_leaf_absorbs_light', 1, 'world:botany/820'),
  ('ev:seed_gets_water', 'ev:botany820_seed_germinates', 1, 'world:botany/820');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:plant', 'world:botany/820'),
  ('dom:science.biology.botany', 'obj:root', 'world:botany/820'),
  ('dom:science.biology.botany', 'obj:stem', 'world:botany/820'),
  ('dom:science.biology.botany', 'obj:leaf', 'world:botany/820'),
  ('dom:science.biology.botany', 'obj:flower', 'world:botany/820'),
  ('dom:science.biology.botany', 'obj:stoma', 'world:botany/820'),
  ('dom:science.biology.botany', 'obj:xylem', 'world:botany/820'),
  ('dom:science.biology.botany', 'obj:phloem', 'world:botany/820'),
  ('dom:science.biology.botany', 'obj:chlorophyll', 'world:botany/820'),
  ('dom:science.biology.botany', 'obj:stamen', 'world:botany/820'),
  ('dom:science.biology.botany', 'obj:pistil', 'world:botany/820'),
  ('dom:science.biology.botany', 'obj:pollen', 'world:botany/820'),
  ('dom:science.biology.botany', 'obj:ovule', 'world:botany/820'),
  ('dom:science.biology.botany', 'obj:seed', 'world:botany/820');
