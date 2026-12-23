-- Текстиль и одежда, задача 3: события и причины. Связи «причина → следствие» об усадке хлопка в горячей воде,
-- свойлачивании шерсти, выгорании ткани и шёлка на солнце, рыхлом полотне из слабо натянутой нити, распускании шва
-- без закрепки, водоотталкивающей пропитке, растяжимости трикотажа, быстром высыхании синтетики, сминаемости льна,
-- износе джинсовой ткани, заедании молнии от грязи, отрыве пуговицы от слабой нити, разрыве шва под натяжением и
-- плавлении синтетической ткани при нагреве. Понятия задачи созданы в 10-concepts.sql; здесь только события и причины.
-- Метка строк — source = 'world:textile/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7; события картины мира
-- (ev:sun_shines) — из Rita/kb/89-brain-world-picture.sql. Источники сведений: Большая российская энциклопедия
-- (статьи «Текстильные волокна», «Трикотаж», «Шёлк», «Лён», «Синтетические волокна»); ГОСТ ISO 3758-2014
-- (маркировка изделий символами ухода); учебники «Технология» для основной школы, разделы о текстильных материалах
-- и швейных работах.

DELETE FROM rita_event WHERE source = 'world:textile/30';
DELETE FROM rita_causal WHERE source = 'world:textile/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:tex_wash_hot', 'word:кто-то', 'sg', 'стирать', 'хлопок:acc_sg в горячий:prep_sg_f вода:prep_sg', 0, NULL, 'world:textile/30'),
  ('ev:tex_cotton_shrinks', 'obj:cotton', 'sg', 'садиться/сесть', '', 0, NULL, 'world:textile/30'),
  ('ev:tex_rub_wool', 'word:кто-то', 'sg', 'тереть', 'шерсть:acc_sg', 0, NULL, 'world:textile/30'),
  ('ev:tex_wool_felts', 'obj:wool', 'sg', 'свойлачиваться', '', 0, NULL, 'world:textile/30'),
  ('ev:tex_fabric_fades', 'obj:fabric', 'sg', 'выгорать/выгореть', '', 0, NULL, 'world:textile/30'),
  ('ev:tex_silk_weakens', 'obj:silk', 'sg', 'терять/потерять', 'прочность:acc_sg', 0, NULL, 'world:textile/30'),
  ('ev:tex_thread_stretch_weak', 'obj:textile_thread', 'sg', 'натягиваться/натянуться', 'слабо', 0, NULL, 'world:textile/30'),
  ('ev:tex_fabric_loose', 'obj:fabric', 'sg', 'становиться/стать', 'рыхлый:ins_sg_f', 0, 'рыхлый', 'world:textile/30'),
  ('ev:tex_seam_no_anchor', 'word:закрепка', 'sg', 'отсутствовать', '', 1, NULL, 'world:textile/30'),
  ('ev:tex_seam_unravels', 'obj:seam', 'sg', 'распускаться/распуститься', '', 0, NULL, 'world:textile/30'),
  ('ev:tex_impregnate_fabric', 'word:кто-то', 'sg', 'пропитывать/пропитать', 'ткань:acc_sg', 0, NULL, 'world:textile/30'),
  ('ev:tex_fabric_repels_water', 'obj:fabric', 'sg', 'защищать', 'от вода:gen_sg', 0, NULL, 'world:textile/30'),
  ('ev:tex_knit_loops', 'word:кто-то', 'sg', 'вязать', 'петля:acc_pl', 0, NULL, 'world:textile/30'),
  ('ev:tex_tricot_stretches', 'obj:knitwear', 'sg', 'растягиваться/растянуться', '', 0, NULL, 'world:textile/30'),
  ('ev:tex_synthetic_absorbs_little', 'obj:synthetic_fabric', 'sg', 'впитывать', 'мало влага:gen_sg', 0, NULL, 'world:textile/30'),
  ('ev:tex_synthetic_dries', 'obj:synthetic_fabric', 'sg', 'сохнуть/высохнуть', 'быстро', 0, 'сухой', 'world:textile/30'),
  ('ev:tex_wash_linen', 'word:кто-то', 'sg', 'стирать', 'льняной:acc_sg_f ткань:acc_sg', 0, NULL, 'world:textile/30'),
  ('ev:tex_linen_wrinkles', 'obj:linen', 'sg', 'мяться/помяться', '', 0, 'мятый', 'world:textile/30'),
  ('ev:tex_wear_denim', 'word:кто-то', 'sg', 'носить', 'джинсовый:acc_sg_f ткань:acc_sg', 0, NULL, 'world:textile/30'),
  ('ev:tex_denim_wears', 'obj:denim', 'sg', 'изнашиваться/износиться', '', 0, 'старый', 'world:textile/30'),
  ('ev:tex_dirt_in_zipper', 'word:грязь', 'sg', 'попадать/попасть', 'в молния:acc_sg', 0, NULL, 'world:textile/30'),
  ('ev:tex_zipper_jams', 'obj:zipper', 'sg', 'заедать', '', 0, NULL, 'world:textile/30'),
  ('ev:tex_thread_weak', 'obj:textile_thread', 'sg', 'рваться/порваться', '', 0, NULL, 'world:textile/30'),
  ('ev:tex_button_tears', 'obj:button', 'sg', 'отрываться/оторваться', '', 0, NULL, 'world:textile/30'),
  ('ev:tex_pull_seam', 'word:кто-то', 'sg', 'тянуть', 'шов:acc_sg', 0, NULL, 'world:textile/30'),
  ('ev:tex_seam_breaks', 'obj:seam', 'sg', 'рваться/порваться', '', 0, NULL, 'world:textile/30'),
  ('ev:tex_heat_synthetic', 'word:кто-то', 'sg', 'нагревать', 'синтетический:acc_sg_f ткань:acc_sg', 0, NULL, 'world:textile/30'),
  ('ev:tex_synthetic_melts', 'obj:synthetic_fabric', 'sg', 'плавиться/расплавиться', '', 0, NULL, 'world:textile/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:tex_wash_hot', 'ev:tex_cotton_shrinks', 1, 'world:textile/30'),
  ('ev:tex_rub_wool', 'ev:tex_wool_felts', 2, 'world:textile/30'),
  ('ev:sun_shines', 'ev:tex_fabric_fades', 3, 'world:textile/30'),
  ('ev:sun_shines', 'ev:tex_silk_weakens', 4, 'world:textile/30'),
  ('ev:tex_thread_stretch_weak', 'ev:tex_fabric_loose', 5, 'world:textile/30'),
  ('ev:tex_seam_no_anchor', 'ev:tex_seam_unravels', 6, 'world:textile/30'),
  ('ev:tex_impregnate_fabric', 'ev:tex_fabric_repels_water', 7, 'world:textile/30'),
  ('ev:tex_knit_loops', 'ev:tex_tricot_stretches', 8, 'world:textile/30'),
  ('ev:tex_synthetic_absorbs_little', 'ev:tex_synthetic_dries', 9, 'world:textile/30'),
  ('ev:tex_wash_linen', 'ev:tex_linen_wrinkles', 10, 'world:textile/30'),
  ('ev:tex_wear_denim', 'ev:tex_denim_wears', 11, 'world:textile/30'),
  ('ev:tex_dirt_in_zipper', 'ev:tex_zipper_jams', 12, 'world:textile/30'),
  ('ev:tex_thread_weak', 'ev:tex_button_tears', 13, 'world:textile/30'),
  ('ev:tex_pull_seam', 'ev:tex_seam_breaks', 14, 'world:textile/30'),
  ('ev:tex_heat_synthetic', 'ev:tex_synthetic_melts', 15, 'world:textile/30');
