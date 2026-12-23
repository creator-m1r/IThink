-- Текстиль и одежда: дополнительные связи материалов и отделочных операций, а также причинные цепочки.
-- Метка строк — source = 'world:textile/80'. Новых понятий файл не создаёт.
-- Источники: Большая российская энциклопедия, статьи «Текстильные волокна», «Отделка» и «Трикотаж»;
-- учебник «Материаловедение швейного производства».

DELETE FROM rita_relation WHERE source = 'world:textile/80';
DELETE FROM rita_event WHERE source = 'world:textile/80';
DELETE FROM rita_causal WHERE source = 'world:textile/80';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:textile_thread', 'made_from', 'obj:silk', NULL, 2, 'kb', 'world:textile/80', 'kb'),
  ('obj:textile_thread', 'made_from', 'obj:polyester_fiber', NULL, 3, 'kb', 'world:textile/80', 'kb'),
  ('obj:textile_thread', 'made_from', 'obj:viscose_fiber', NULL, 4, 'kb', 'world:textile/80', 'kb'),
  ('obj:textile_thread', 'made_from', 'obj:textile_acrylic_fiber', NULL, 5, 'kb', 'world:textile/80', 'kb'),
  ('obj:textile_thread', 'made_from', 'obj:textile_elastane_fiber', NULL, 6, 'kb', 'world:textile/80', 'kb'),
  ('obj:yarn', 'made_from', 'obj:silk', NULL, 2, 'kb', 'world:textile/80', 'kb'),
  ('obj:yarn', 'made_from', 'obj:polyester_fiber', NULL, 3, 'kb', 'world:textile/80', 'kb'),
  ('obj:yarn', 'made_from', 'obj:viscose_fiber', NULL, 4, 'kb', 'world:textile/80', 'kb'),
  ('obj:yarn', 'made_from', 'obj:textile_acrylic_fiber', NULL, 5, 'kb', 'world:textile/80', 'kb'),
  ('obj:yarn', 'made_from', 'obj:textile_elastane_fiber', NULL, 6, 'kb', 'world:textile/80', 'kb'),
  ('obj:synthetic_fabric', 'made_from', 'obj:polyester_fiber', NULL, 2, 'kb', 'world:textile/80', 'kb'),
  ('obj:synthetic_fabric', 'made_from', 'obj:textile_acrylic_fiber', NULL, 3, 'kb', 'world:textile/80', 'kb'),
  ('obj:synthetic_fabric', 'made_from', 'obj:textile_elastane_fiber', NULL, 4, 'kb', 'world:textile/80', 'kb'),
  ('obj:knitwear', 'made_from', 'obj:polyester_fiber', NULL, 2, 'kb', 'world:textile/80', 'kb'),
  ('obj:knitwear', 'made_from', 'obj:viscose_fiber', NULL, 3, 'kb', 'world:textile/80', 'kb'),
  ('obj:knitwear', 'made_from', 'obj:textile_elastane_fiber', NULL, 4, 'kb', 'world:textile/80', 'kb'),
  ('obj:textile_scouring', 'part_of', 'obj:textile_finishing', NULL, 1, 'kb', 'world:textile/80', 'kb'),
  ('obj:mercerization', 'part_of', 'obj:textile_finishing', NULL, 2, 'kb', 'world:textile/80', 'kb'),
  ('obj:singeing', 'part_of', 'obj:textile_finishing', NULL, 3, 'kb', 'world:textile/80', 'kb'),
  ('obj:calendering', 'part_of', 'obj:textile_finishing', NULL, 4, 'kb', 'world:textile/80', 'kb'),
  ('obj:raising', 'part_of', 'obj:textile_finishing', NULL, 5, 'kb', 'world:textile/80', 'kb'),
  ('obj:textile_drying', 'part_of', 'obj:textile_finishing', NULL, 6, 'kb', 'world:textile/80', 'kb'),
  ('obj:fabric_dyeing', 'part_of', 'obj:textile_finishing', NULL, 7, 'kb', 'world:textile/80', 'kb'),
  ('obj:fabric_printing', 'part_of', 'obj:textile_finishing', NULL, 8, 'kb', 'world:textile/80', 'kb'),
  ('obj:bleaching', 'part_of', 'obj:textile_finishing', NULL, 9, 'kb', 'world:textile/80', 'kb'),
  ('obj:felting', 'part_of', 'obj:textile_finishing', NULL, 10, 'kb', 'world:textile/80', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:tex80_wash_silk', 'word:кто-то', 'sg', 'стирать', 'шёлк:acc_sg', 0, NULL, 'world:textile/80'),
  ('ev:tex80_silk_fades', 'obj:silk', 'sg', 'выгорать/выгореть', '', 0, NULL, 'world:textile/80'),
  ('ev:tex80_wash_linen', 'word:кто-то', 'sg', 'стирать', 'лён:acc_sg', 0, NULL, 'world:textile/80'),
  ('ev:tex80_linen_wrinkles', 'obj:linen', 'sg', 'мяться/помяться', '', 0, 'мятый', 'world:textile/80'),
  ('ev:tex80_impregnate_denim', 'word:кто-то', 'sg', 'пропитывать/пропитать', 'джинсовый:acc_sg_f ткань:acc_sg', 0, NULL, 'world:textile/80'),
  ('ev:tex80_denim_repels', 'obj:denim', 'sg', 'защищать', 'от вода:gen_sg', 0, NULL, 'world:textile/80'),
  ('ev:tex80_heat_synthetic', 'word:кто-то', 'sg', 'нагревать', 'синтетический:acc_sg_f ткань:acc_sg', 0, NULL, 'world:textile/80'),
  ('ev:tex80_synthetic_melts', 'obj:synthetic_fabric', 'sg', 'плавиться/расплавиться', '', 0, NULL, 'world:textile/80'),
  ('ev:tex80_wash_viscose', 'word:кто-то', 'sg', 'стирать', 'вискозный:acc_sg_f волокно:acc_sg', 0, NULL, 'world:textile/80'),
  ('ev:tex80_viscose_weakens', 'obj:viscose_fiber', 'sg', 'терять/потерять', 'прочность:acc_sg', 0, NULL, 'world:textile/80'),
  ('ev:tex80_dirt_zipper', 'word:грязь', 'sg', 'попадать/попасть', 'в молния:acc_sg', 0, NULL, 'world:textile/80'),
  ('ev:tex80_zipper_jams', 'obj:zipper', 'sg', 'заедать', '', 0, NULL, 'world:textile/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:tex80_wash_silk', 'ev:tex80_silk_fades', 1, 'world:textile/80'),
  ('ev:tex80_wash_linen', 'ev:tex80_linen_wrinkles', 2, 'world:textile/80'),
  ('ev:tex80_impregnate_denim', 'ev:tex80_denim_repels', 3, 'world:textile/80'),
  ('ev:tex80_heat_synthetic', 'ev:tex80_synthetic_melts', 4, 'world:textile/80'),
  ('ev:tex80_wash_viscose', 'ev:tex80_viscose_weakens', 5, 'world:textile/80'),
  ('ev:tex80_dirt_zipper', 'ev:tex80_zipper_jams', 6, 'world:textile/80');
