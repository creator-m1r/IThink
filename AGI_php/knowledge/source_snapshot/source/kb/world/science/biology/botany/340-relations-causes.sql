-- Ботаника: дополнительные связи органов растения и причины процессов питания,
-- транспорта веществ, опыления, образования семян и роста.
-- Метка строк — source = 'world:botany/340'.
-- Источники: Большая российская энциклопедия, статьи «Фотосинтез», «Ксилема»,
-- «Флоэма», «Устьице», «Опыление», «Семя»; учебник биологии для 6 класса.

DELETE FROM rita_relation WHERE source = 'world:botany/340';
DELETE FROM rita_event WHERE source = 'world:botany/340';
DELETE FROM rita_causal WHERE source = 'world:botany/340';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:root', 'has_part', 'obj:root_hair', NULL, 1, 'kb', 'world:botany/340', 'kb'),
  ('obj:root', 'has_part', 'obj:xylem', NULL, 2, 'kb', 'world:botany/340', 'kb'),
  ('obj:root', 'has_part', 'obj:phloem', NULL, 3, 'kb', 'world:botany/340', 'kb'),
  ('obj:stem', 'has_part', 'obj:xylem', NULL, 3, 'kb', 'world:botany/340', 'kb'),
  ('obj:stem', 'has_part', 'obj:phloem', NULL, 4, 'kb', 'world:botany/340', 'kb'),
  ('obj:stem', 'has_part', 'obj:epidermis', NULL, 5, 'kb', 'world:botany/340', 'kb'),
  ('obj:leaf', 'has_part', 'obj:stoma', NULL, 1, 'kb', 'world:botany/340', 'kb'),
  ('obj:leaf', 'has_part', 'obj:xylem', NULL, 2, 'kb', 'world:botany/340', 'kb'),
  ('obj:leaf', 'has_part', 'obj:phloem', NULL, 3, 'kb', 'world:botany/340', 'kb'),
  ('obj:leaf', 'has_part', 'obj:chlorophyll', NULL, 4, 'kb', 'world:botany/340', 'kb'),
  ('obj:inflorescence', 'has_part', 'obj:flower', NULL, 1, 'kb', 'world:botany/340', 'kb'),
  ('obj:stamen', 'has_part', 'obj:pollen', NULL, 1, 'kb', 'world:botany/340', 'kb'),
  ('obj:pistil', 'has_part', 'obj:ovule', NULL, 1, 'kb', 'world:botany/340', 'kb'),
  ('obj:root_hair', 'can', 'act:grow', NULL, 1, 'kb', 'world:botany/340', 'kb'),
  ('obj:leaf', 'can', 'act:breathe', NULL, 1, 'kb', 'world:botany/340', 'kb'),
  ('obj:rhizome', 'has_part', 'obj:bud', NULL, 1, 'kb', 'world:botany/340', 'kb'),
  ('obj:bulb', 'has_part', 'obj:bud', NULL, 1, 'kb', 'world:botany/340', 'kb'),
  ('obj:tuber', 'has_part', 'obj:bud', NULL, 1, 'kb', 'world:botany/340', 'kb'),
  ('obj:seedling', 'has_part', 'obj:root', NULL, 1, 'kb', 'world:botany/340', 'kb'),
  ('obj:seedling', 'has_part', 'obj:stem', NULL, 2, 'kb', 'world:botany/340', 'kb'),
  ('obj:seedling', 'has_part', 'obj:leaf', NULL, 3, 'kb', 'world:botany/340', 'kb'),
  ('obj:vascular_bundle', 'has_part', 'obj:xylem', NULL, 1, 'kb', 'world:botany/340', 'kb'),
  ('obj:vascular_bundle', 'has_part', 'obj:phloem', NULL, 2, 'kb', 'world:botany/340', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:botany340_root_absorbs_water', 'obj:root', 'sg', 'поглощать/поглотить', 'вода:acc_sg', 0, NULL, 'world:botany/340'),
  ('ev:botany340_xylem_carries_water', 'obj:xylem', 'sg', 'переносить/перенести', 'вода:acc_sg', 0, NULL, 'world:botany/340'),
  ('ev:botany340_leaf_transpires', 'obj:leaf', 'sg', 'испарять/испарить', 'вода:acc_sg', 0, NULL, 'world:botany/340'),
  ('ev:botany340_stoma_opens', 'obj:stoma', 'sg', 'открываться/открыться', '', 0, NULL, 'world:botany/340'),
  ('ev:botany340_leaf_photosynthesizes', 'obj:leaf', 'sg', 'осуществлять/осуществить', 'фотосинтез:acc_sg', 0, NULL, 'world:botany/340'),
  ('ev:botany340_plant_releases_oxygen', 'obj:plant', 'pl', 'выделять/выделить', 'кислород:acc_sg', 0, NULL, 'world:botany/340'),
  ('ev:botany340_stamen_forms_pollen', 'obj:stamen', 'sg', 'образовывать/образовать', 'пыльца:acc_sg', 0, NULL, 'world:botany/340'),
  ('ev:botany340_pollination_occurs', 'obj:pollination', 'sg', 'происходить/произойти', '', 0, NULL, 'world:botany/340'),
  ('ev:botany340_ovule_fertilizes', 'obj:ovule', 'sg', 'оплодотворяться/оплодотвориться', '', 0, NULL, 'world:botany/340'),
  ('ev:botany340_seed_forms', 'obj:seed', 'sg', 'образовываться/образоваться', '', 0, NULL, 'world:botany/340'),
  ('ev:botany340_seed_germinates', 'obj:seed', 'sg', 'прорастать/прорасти', '', 0, NULL, 'world:botany/340'),
  ('ev:botany340_meristem_divides', 'obj:meristem', 'sg', 'делиться/разделиться', '', 0, NULL, 'world:botany/340'),
  ('ev:botany340_cambium_forms_tissue', 'obj:cambium', 'sg', 'образовывать/образовать', 'ткань:acc_sg', 0, NULL, 'world:botany/340');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:botany340_root_absorbs_water', 'ev:botany340_xylem_carries_water', 1, 'world:botany/340'),
  ('ev:botany340_leaf_transpires', 'ev:botany340_xylem_carries_water', 2, 'world:botany/340'),
  ('ev:botany340_stoma_opens', 'ev:botany340_leaf_transpires', 1, 'world:botany/340'),
  ('ev:sun_shines', 'ev:botany340_stoma_opens', 1, 'world:botany/340'),
  ('ev:sun_shines', 'ev:botany340_leaf_photosynthesizes', 2, 'world:botany/340'),
  ('ev:sun_shines', 'ev:botany340_plant_releases_oxygen', 3, 'world:botany/340'),
  ('ev:botany340_stamen_forms_pollen', 'ev:botany340_pollination_occurs', 1, 'world:botany/340'),
  ('ev:botany340_pollination_occurs', 'ev:botany340_ovule_fertilizes', 1, 'world:botany/340'),
  ('ev:botany340_ovule_fertilizes', 'ev:botany340_seed_forms', 1, 'world:botany/340'),
  ('ev:seed_gets_water', 'ev:botany340_seed_germinates', 1, 'world:botany/340'),
  ('ev:botany340_meristem_divides', 'ev:plants_grow', 1, 'world:botany/340'),
  ('ev:botany340_cambium_forms_tissue', 'ev:plants_grow', 2, 'world:botany/340');
