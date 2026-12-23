-- Текстиль и одежда: связи между материалами, операциями и свойствами, а также причины изменений при эксплуатации.
-- Новых понятий файл не создаёт: используются понятия файлов 10, 30, 70, 80, 110 и 120.
-- Метка строк — source = 'world:textile/130'. Источники: Большая российская энциклопедия,
-- статьи «Текстильные волокна», «Ткани», «Трикотаж» и «Отделка»; учебник «Материаловедение швейного производства».

DELETE FROM rita_relation WHERE source = 'world:textile/130';
DELETE FROM rita_event WHERE source = 'world:textile/130';
DELETE FROM rita_causal WHERE source = 'world:textile/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:cotton_fiber', 'used_for', 'act:process', NULL, 2, 'kb', 'world:textile/130', 'kb'),
  ('obj:wool_fiber', 'used_for', 'act:process', NULL, 3, 'kb', 'world:textile/130', 'kb'),
  ('obj:polyester_fiber', 'used_for', 'act:process', NULL, 4, 'kb', 'world:textile/130', 'kb'),
  ('obj:polyamide_fiber', 'used_for', 'act:process', NULL, 5, 'kb', 'world:textile/130', 'kb'),
  ('obj:textile_thread', 'made_from', 'obj:cotton_fiber', NULL, 7, 'kb', 'world:textile/130', 'kb'),
  ('obj:textile_thread', 'made_from', 'obj:wool_fiber', NULL, 8, 'kb', 'world:textile/130', 'kb'),
  ('obj:yarn', 'made_from', 'obj:cotton_fiber', NULL, 7, 'kb', 'world:textile/130', 'kb'),
  ('obj:yarn', 'made_from', 'obj:wool_fiber', NULL, 8, 'kb', 'world:textile/130', 'kb'),
  ('obj:yarn', 'made_from', 'obj:polyamide_fiber', NULL, 9, 'kb', 'world:textile/130', 'kb'),
  ('obj:plain_weave', 'used_for', 'act:process', NULL, 2, 'kb', 'world:textile/130', 'kb'),
  ('obj:twill_weave', 'used_for', 'act:process', NULL, 3, 'kb', 'world:textile/130', 'kb'),
  ('obj:satin_weave', 'used_for', 'act:process', NULL, 4, 'kb', 'world:textile/130', 'kb'),
  ('obj:denim', 'made_from', 'obj:cotton_fiber', NULL, 7, 'kb', 'world:textile/130', 'kb'),
  ('obj:denim', 'has_quality', 'obj:twill_weave', NULL, 1, 'kb', 'world:textile/130', 'kb'),
  ('obj:synthetic_fabric', 'made_from', 'obj:polyester_fiber', NULL, 7, 'kb', 'world:textile/130', 'kb'),
  ('obj:blended_fabric', 'made_from', 'obj:cotton_fiber', NULL, 2, 'kb', 'world:textile/130', 'kb'),
  ('obj:blended_fabric', 'made_from', 'obj:polyester_fiber', NULL, 3, 'kb', 'world:textile/130', 'kb'),
  ('obj:jersey_knit', 'made_from', 'obj:polyester_fiber', NULL, 2, 'kb', 'world:textile/130', 'kb'),
  ('obj:jersey_knit', 'has_part', 'obj:knit_loop', NULL, 1, 'kb', 'world:textile/130', 'kb'),
  ('obj:interlock_knit', 'has_part', 'obj:knit_loop', NULL, 1, 'kb', 'world:textile/130', 'kb'),
  ('obj:lining', 'part_of', 'obj:shirt', NULL, 1, 'kb', 'world:textile/130', 'kb'),
  ('obj:interlining', 'part_of', 'obj:shirt', NULL, 2, 'kb', 'world:textile/130', 'kb'),
  ('obj:collar', 'part_of', 'obj:shirt', NULL, 3, 'kb', 'world:textile/130', 'kb'),
  ('obj:sleeve', 'part_of', 'obj:shirt', NULL, 4, 'kb', 'world:textile/130', 'kb'),
  ('obj:pocket', 'part_of', 'obj:shirt', NULL, 5, 'kb', 'world:textile/130', 'kb'),
  ('obj:seam', 'part_of', 'obj:shirt', NULL, 6, 'kb', 'world:textile/130', 'kb'),
  ('obj:button', 'part_of', 'obj:shirt', NULL, 7, 'kb', 'world:textile/130', 'kb'),
  ('obj:zipper', 'part_of', 'obj:shirt', NULL, 8, 'kb', 'world:textile/130', 'kb'),
  ('obj:water_repellent_finish', 'used_for', 'act:process', NULL, 2, 'kb', 'world:textile/130', 'kb'),
  ('obj:lining', 'has_quality', 'obj:thermal_insulation', NULL, 1, 'kb', 'world:textile/130', 'kb'),
  ('obj:seam', 'has_quality', 'obj:seam_strength', NULL, 1, 'kb', 'world:textile/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:tex130_wash_blended', 'word:кто-то', 'sg', 'стирать', 'смесовый:acc_sg_f ткань:acc_sg', 0, NULL, 'world:textile/130'),
  ('ev:tex130_blended_shrinks', 'obj:blended_fabric', 'sg', 'садиться/сесть', '', 0, NULL, 'world:textile/130'),
  ('ev:tex130_sun_fades_color', 'obj:synthetic_fabric', 'sg', 'выгорать/выгореть', '', 0, NULL, 'world:textile/130'),
  ('ev:tex130_wool_rubbed', 'word:кто-то', 'sg', 'тереть', 'шерстяной:acc_sg_n волокно:acc_sg', 0, NULL, 'world:textile/130'),
  ('ev:tex130_wool_felts', 'obj:wool_fiber', 'sg', 'свойлачиваться', '', 0, NULL, 'world:textile/130'),
  ('ev:tex130_knit_stretches', 'obj:jersey_knit', 'sg', 'растягиваться/растянуться', '', 0, NULL, 'world:textile/130'),
  ('ev:tex130_water_repellent', 'obj:water_repellent_finish', 'sg', 'пропитывать/пропитать', 'ткань:acc_sg', 0, NULL, 'world:textile/130'),
  ('ev:tex130_fabric_repels', 'obj:denim', 'sg', 'защищать', 'от вода:gen_sg', 0, NULL, 'world:textile/130'),
  ('ev:tex130_thread_breaks', 'obj:textile_thread', 'sg', 'рваться/порваться', '', 0, NULL, 'world:textile/130'),
  ('ev:tex130_button_tears', 'obj:button', 'sg', 'отрываться/оторваться', '', 0, NULL, 'world:textile/130'),
  ('ev:tex130_pull_seam', 'word:кто-то', 'sg', 'тянуть', 'шов:acc_sg', 0, NULL, 'world:textile/130'),
  ('ev:tex130_seam_breaks', 'obj:seam', 'sg', 'рваться/порваться', '', 0, NULL, 'world:textile/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:tex130_wash_blended', 'ev:tex130_blended_shrinks', 1, 'world:textile/130'),
  ('ev:sun_shines', 'ev:tex130_sun_fades_color', 2, 'world:textile/130'),
  ('ev:tex130_wool_rubbed', 'ev:tex130_wool_felts', 3, 'world:textile/130'),
  ('ev:tex130_knit_stretches', 'ev:tex130_thread_breaks', 4, 'world:textile/130'),
  ('ev:tex130_water_repellent', 'ev:tex130_fabric_repels', 5, 'world:textile/130'),
  ('ev:tex130_thread_breaks', 'ev:tex130_button_tears', 6, 'world:textile/130'),
  ('ev:tex130_pull_seam', 'ev:tex130_seam_breaks', 7, 'world:textile/130'),
  ('ev:tex130_seam_breaks', 'ev:tex130_thread_breaks', 8, 'world:textile/130'),
  ('ev:tex130_wash_blended', 'ev:tex130_sun_fades_color', 9, 'world:textile/130'),
  ('ev:tex130_thread_breaks', 'ev:tex130_seam_breaks', 10, 'world:textile/130');
